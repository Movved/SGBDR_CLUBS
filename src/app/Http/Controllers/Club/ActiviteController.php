<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use App\Models\Notification;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ActiviteController extends Controller
{
    public function index(Request $request)
    {
        $mandat = $request->user()->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        $statut = $request->query('statut');

        $query = Activite::with(['reservations.salle', 'bilan'])
            ->where('id_mandat', $mandat->id_mandat)
            ->orderByDesc('date_creation');

        if ($statut) {
            $query->where('statut', $statut);
        }

        $activites = $query->get();

        return view('club.activites.index', compact('mandat', 'activites', 'statut'));
    }

    public function create(Request $request)
    {
        $mandat = $request->user()->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        return view('club.activites.create', compact('mandat'));
    }

    public function store(Request $request)
    {
        $mandat = $request->user()->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        $data = $this->validerActivite($request);

        try {
            $activite = Activite::create([
                'id_mandat' => $mandat->id_mandat,
                'titre' => $data['titre'],
                'objectif' => $data['objectif'] ?? null,
                'description' => $data['description'] ?? null,
                'date_debut' => $data['date_debut'],
                'date_fin' => $data['date_fin'],
                'nb_participants_prevus' => $data['nb_participants_prevus'],
                'budget' => $data['budget'],
                'statut' => 'BROUILLON',
                'affiche' => $this->sauvegarderAffiche($request),
            ]);
        } catch (QueryException $e) {
            return $this->retourErreurPg($e);
        }

        return redirect()
            ->route('club.activites.show', $activite->id_activite)
            ->with('ok', 'Activité enregistrée en brouillon. Vous pouvez ajouter une salle puis la déposer.');
    }

    public function show(Request $request, int $id)
    {
        $mandat = $request->user()->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        $activite = Activite::with([
            'mandat.organisation.parrain.utilisateur',
            'decisions' => fn ($q) => $q->orderBy('date_decision'),
            'decisions.personnel.utilisateur',
            'reservations' => fn ($q) => $q->orderBy('date_utilisation')->orderBy('heure_debut'),
            'reservations.salle',
            'reservations.confirmeur.utilisateur',
            'bilan',
            'historiques' => fn ($q) => $q->orderByDesc('date_action'),
            'historiques.utilisateur',
        ])
            ->where('id_mandat', $mandat->id_mandat)
            ->findOrFail($id);

        return view('club.activites.show', compact('activite', 'mandat'));
    }

    public function edit(Request $request, int $id)
    {
        $mandat = $request->user()->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        $activite = Activite::where('id_mandat', $mandat->id_mandat)->findOrFail($id);

        if ($activite->statut !== 'BROUILLON') {
            return redirect()
                ->route('club.activites.show', $activite->id_activite)
                ->with('erreur', 'Seule une activité en brouillon peut être modifiée.');
        }

        return view('club.activites.edit', compact('activite', 'mandat'));
    }

    public function update(Request $request, int $id)
    {
        $mandat = $request->user()->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        $activite = Activite::where('id_mandat', $mandat->id_mandat)->findOrFail($id);

        if ($activite->statut !== 'BROUILLON') {
            return redirect()
                ->route('club.activites.show', $activite->id_activite)
                ->with('erreur', 'Seule une activité en brouillon peut être modifiée.');
        }

        $data = $this->validerActivite($request);

        try {
            $payload = [
                'titre' => $data['titre'],
                'objectif' => $data['objectif'] ?? null,
                'description' => $data['description'] ?? null,
                'date_debut' => $data['date_debut'],
                'date_fin' => $data['date_fin'],
                'nb_participants_prevus' => $data['nb_participants_prevus'],
                'budget' => $data['budget'],
            ];

            $nouvelleAffiche = $this->sauvegarderAffiche($request, $activite->affiche);
            if ($nouvelleAffiche !== null) {
                $payload['affiche'] = $nouvelleAffiche;
            }

            $activite->update($payload);
        } catch (QueryException $e) {
            return $this->retourErreurPg($e);
        }

        return redirect()
            ->route('club.activites.show', $activite->id_activite)
            ->with('ok', 'Brouillon mis à jour.');
    }

    public function deposer(Request $request, int $id)
    {
        $user = $request->user();
        $mandat = $user->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        $activite = Activite::with('mandat.organisation')
            ->where('id_mandat', $mandat->id_mandat)
            ->findOrFail($id);

        if ($activite->statut !== 'BROUILLON') {
            return back()->with('erreur', 'Cette activité a déjà été déposée.');
        }

        try {
            DB::transaction(function () use ($activite, $user) {
                // Le trigger PostgreSQL R6 vérifie que le déposant est le président en exercice et renseigne date_depot.
                $activite->update([
                    'statut' => 'SOUMISE',
                    'id_deposant' => $user->id_utilisateur,
                ]);

                $idParrain = $activite->mandat?->organisation?->id_parrain;
                if ($idParrain) {
                    Notification::create([
                        'id_destinataire' => $idParrain,
                        'id_activite' => $activite->id_activite,
                        'message' => "Nouvelle demande déposée par {$activite->mandat->organisation->nom} : « {$activite->titre} ».",
                    ]);
                }
            });
        } catch (QueryException $e) {
            return $this->retourErreurPg($e);
        }

        return redirect()
            ->route('club.activites.show', $activite->id_activite)
            ->with('ok', 'Demande déposée et transmise à votre parrain pour validation.');
    }

    private function validerActivite(Request $request): array
    {
        return $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'objectif' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:4000'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'nb_participants_prevus' => ['required', 'integer', 'min:1', 'max:5000'],
            'budget' => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'affiche' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'date_fin.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
            'affiche.max' => 'L\'affiche ne doit pas dépasser 4 Mo.',
        ]);
    }

    private function sauvegarderAffiche(Request $request, ?string $ancienne = null): ?string
    {
        if (! $request->hasFile('affiche')) {
            return null;
        }

        $dir = public_path('uploads/affiches');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        if ($ancienne && str_starts_with($ancienne, 'uploads/affiches/')) {
            $cheminAncien = public_path($ancienne);
            if (File::exists($cheminAncien)) {
                File::delete($cheminAncien);
            }
        }

        $ext = $request->file('affiche')->getClientOriginalExtension();
        $nom = 'affiche-'.Str::random(12).'.'.$ext;
        $request->file('affiche')->move($dir, $nom);

        return 'uploads/affiches/'.$nom;
    }
}
