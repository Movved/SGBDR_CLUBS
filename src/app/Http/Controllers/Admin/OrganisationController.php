<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mandat;
use App\Models\Organisation;
use App\Models\User;
use App\Support\PgExceptionMapper;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Gestion des clubs et de l'ADE par l'administrateur.
 *
 * Les règles métier (chk_type_organisation, chk_parrain_selon_type, une_seule_ade,
 * trg_verifier_organisation, unicité de id_parrain, mandats_sans_chevauchement)
 * sont appliquées directement par PostgreSQL ; les exceptions SQL sont traduites
 * proprement par PgExceptionMapper sans exposer de détails techniques.
 */
class OrganisationController extends Controller
{
    public function index(Request $request)
    {
        $aujourdHui = today()->toDateString();

        $query = Organisation::query()
            ->with('parrain.utilisateur')
            ->withCount([
                'mandats',
                'mandats as mandats_en_cours_count' => fn ($q) => $q
                    ->whereDate('date_debut', '<=', $aujourdHui)
                    ->whereDate('date_fin', '>=', $aujourdHui),
            ]);

        if ($request->filled('q')) {
            $terme = '%'.mb_strtolower(trim((string) $request->query('q'))).'%';
            $query->where(function ($sub) use ($terme) {
                $sub->whereRaw('LOWER(nom) LIKE ?', [$terme])
                    ->orWhereRaw("LOWER(COALESCE(description, '')) LIKE ?", [$terme])
                    ->orWhereHas('parrain.utilisateur', function ($pq) use ($terme) {
                        $pq->whereRaw('LOWER(nom) LIKE ?', [$terme])
                            ->orWhereRaw('LOWER(prenom) LIKE ?', [$terme])
                            ->orWhereRaw('LOWER(email) LIKE ?', [$terme]);
                    });
            });
        }

        if ($request->filled('type_organisation') && in_array($request->query('type_organisation'), ['CLUB', 'ADE'], true)) {
            $query->where('type_organisation', $request->query('type_organisation'));
        }

        if ($request->filled('actif') && in_array($request->query('actif'), ['0', '1'], true)) {
            $query->where('actif', $request->query('actif') === '1');
        }

        $organisations = $query
            ->orderBy('type_organisation')
            ->orderBy('nom')
            ->paginate(20)
            ->withQueryString();

        $statsRow = DB::table('organisations')->selectRaw(
            'COUNT(*) AS total, '.
            "SUM(CASE WHEN type_organisation = 'CLUB' AND actif THEN 1 ELSE 0 END) AS clubs_actifs, ".
            "SUM(CASE WHEN type_organisation = 'CLUB' AND NOT actif THEN 1 ELSE 0 END) AS clubs_inactifs, ".
            "SUM(CASE WHEN type_organisation = 'ADE' THEN 1 ELSE 0 END) AS nb_ade"
        )->first();

        $stats = [
            'total' => (int) ($statsRow->total ?? 0),
            'clubs_actifs' => (int) ($statsRow->clubs_actifs ?? 0),
            'clubs_inactifs' => (int) ($statsRow->clubs_inactifs ?? 0),
            'ade_existe' => (int) ($statsRow->nb_ade ?? 0) > 0,
            'parrains_disponibles' => $this->parrainsDisponibles()->count(),
        ];

        return view('admin.organisations.index', compact('organisations', 'stats'));
    }

    public function create()
    {
        return view('admin.organisations.form', [
            'organisation' => new Organisation(['type_organisation' => 'CLUB', 'actif' => true]),
            'adeExiste' => $this->adeExiste(),
            'parrainsDisponibles' => $this->parrainsDisponibles(),
        ]);
    }

    /**
     * Crée une organisation (CLUB ou ADE) et son premier mandat annuel dans une seule transaction.
     */
    public function store(Request $request)
    {
        $this->nettoyerChampsTexte($request);

        $data = $request->validate($this->rules(creation: true), $this->messages());
        $type = $data['type_organisation'];
        $idParrain = $request->filled('id_parrain') ? (int) $data['id_parrain'] : null;

        // Calcul côté serveur du premier mandat (expire le 01/09 de l'année suivante, date_fin > date_debut).
        $dateDebut = ! empty($data['date_creation'])
            ? Carbon::parse($data['date_creation'])->startOfDay()
            : today();
        $dateFin = Carbon::create($dateDebut->year + 1, 9, 1)->startOfDay();

        $nouveauLogo = null;

        try {
            [$organisation, $mandat] = DB::transaction(function () use ($request, $data, $type, $idParrain, $dateDebut, $dateFin, &$nouveauLogo) {
                $org = Organisation::create([
                    'nom' => $data['nom'],
                    'type_organisation' => $type,
                    'description' => ($data['description'] ?? null) ?: null,
                    'date_creation' => ($data['date_creation'] ?? null) ?: null,
                    'actif' => $request->has('actif') ? $request->boolean('actif') : true,
                    'id_parrain' => $idParrain,
                ]);

                $mandat = Mandat::create([
                    'id_organisation' => $org->id_organisation,
                    'date_debut' => $dateDebut->toDateString(),
                    'date_fin' => $dateFin->toDateString(),
                ]);

                if ($request->hasFile('logo')) {
                    $nouveauLogo = $this->enregistrerLogo($request, $org);
                    $org->logo = $nouveauLogo;
                    $org->save();
                }

                return [$org, $mandat];
            });
        } catch (QueryException $e) {
            if ($nouveauLogo) {
                $this->supprimerFichierLogo($nouveauLogo);
            }
            throw PgExceptionMapper::toValidationException($e);
        } catch (\Throwable $e) {
            if ($nouveauLogo) {
                $this->supprimerFichierLogo($nouveauLogo);
            }
            throw $e;
        }

        $libelle = $type === 'ADE' ? 'ADE' : 'Club';
        $periode = $mandat->date_debut->format('d/m/Y').' au '.$mandat->date_fin->format('d/m/Y');

        return redirect()
            ->route('admin.organisations.index')
            ->with('ok', $libelle.' « '.$organisation->nom.' » créé(e) avec son premier mandat (du '.$periode.').');
    }

    public function edit(Organisation $organisation)
    {
        $organisation->load([
            'parrain.utilisateur',
            'mandats' => fn ($q) => $q->orderByDesc('date_debut')->withCount('occupations'),
        ]);

        return view('admin.organisations.form', [
            'organisation' => $organisation,
            'adeExiste' => $this->adeExiste(),
            'parrainsDisponibles' => $this->parrainsDisponibles($organisation),
        ]);
    }

    public function update(Request $request, Organisation $organisation)
    {
        $organisation->loadMissing('parrain.utilisateur');

        if ($request->filled('type_organisation') && $request->input('type_organisation') !== $organisation->type_organisation) {
            throw ValidationException::withMessages([
                'type_organisation' => 'Impossible de modifier le type d\'une organisation existante (CLUB ↔ ADE).',
            ]);
        }

        $this->nettoyerChampsTexte($request);
        $type = $organisation->type_organisation;
        $data = $request->validate($this->rules(creation: false), $this->messages());

        $etaitActive = $organisation->actif;
        $ancienParrainId = $organisation->id_parrain;
        $nouveauParrainId = $request->filled('id_parrain') ? (int) $data['id_parrain'] : null;
        $nouvelEtatActif = $request->has('actif') ? $request->boolean('actif') : $organisation->actif;

        $ancienLogo = $organisation->logo;
        $nouveauLogo = null;
        $doitSupprimerAncienLogo = false;

        try {
            DB::transaction(function () use ($request, $organisation, $data, $nouveauParrainId, $nouvelEtatActif, &$nouveauLogo, &$doitSupprimerAncienLogo) {
                $organisation->fill([
                    'nom' => $data['nom'],
                    'description' => ($data['description'] ?? null) ?: null,
                    'date_creation' => ($data['date_creation'] ?? null) ?: null,
                    'actif' => $nouvelEtatActif,
                    'id_parrain' => $nouveauParrainId,
                ]);

                if ($request->hasFile('logo')) {
                    $nouveauLogo = $this->enregistrerLogo($request, $organisation, supprimerAncien: false);
                    $organisation->logo = $nouveauLogo;
                    $doitSupprimerAncienLogo = true;
                } elseif ($request->boolean('supprimer_logo')) {
                    $organisation->logo = null;
                    $doitSupprimerAncienLogo = true;
                }

                $organisation->save();
            });
        } catch (QueryException $e) {
            if ($nouveauLogo) {
                $this->supprimerFichierLogo($nouveauLogo);
            }
            throw PgExceptionMapper::toValidationException($e);
        } catch (\Throwable $e) {
            if ($nouveauLogo) {
                $this->supprimerFichierLogo($nouveauLogo);
            }
            throw $e;
        }

        if ($doitSupprimerAncienLogo && $ancienLogo && $ancienLogo !== $nouveauLogo) {
            $this->supprimerFichierLogo($ancienLogo);
        }

        $message = 'Organisation « '.$organisation->nom.' » mise à jour.';

        if ($type === 'CLUB' && (int) $ancienParrainId !== (int) $nouveauParrainId) {
            $parrainUser = User::find($nouveauParrainId);
            if ($parrainUser) {
                $message .= ' Nouveau parrain/marraine : '.$parrainUser->nom_complet.'.';
            }
        }

        if ($etaitActive && ! $nouvelEtatActif) {
            $message .= $this->alerteDesactivation($organisation);
        }

        return redirect()->route('admin.organisations.index')->with('ok', $message);
    }

    /**
     * Désactive un club ou l'ADE (les mandats et activités restent conservés).
     */
    public function desactiver(Organisation $organisation)
    {
        if (! $organisation->actif) {
            return back()->with('ok', 'Cette organisation est déjà désactivée.');
        }

        $organisation->actif = false;
        $organisation->save();

        $message = 'Organisation « '.$organisation->nom.' » désactivée.'.$this->alerteDesactivation($organisation);

        return back()->with('ok', $message);
    }

    /**
     * Réactive un club ou l'ADE précédemment désactivé.
     */
    public function reactiver(Organisation $organisation)
    {
        if ($organisation->actif) {
            return back()->with('ok', 'Cette organisation est déjà active.');
        }

        $organisation->actif = true;
        $organisation->save();

        return back()->with('ok', 'Organisation « '.$organisation->nom.' » réactivée.');
    }

    /**
     * Retourne les utilisateurs PARRAIN actifs libres, plus (en édition) le parrain actuel du club.
     */
    private function parrainsDisponibles(?Organisation $organisation = null): Collection
    {
        $idParrainActuel = $organisation?->id_parrain;

        return User::query()
            ->with(['role', 'personnel.organisationParrainee'])
            ->whereHas('role', fn ($q) => $q->where('libelle', 'PARRAIN'))
            ->whereHas('personnel')
            ->where(function ($q) use ($idParrainActuel) {
                $q->where(function ($libre) {
                    $libre->where('actif', true)
                        ->whereDoesntHave('personnel.organisationParrainee');
                });

                if ($idParrainActuel) {
                    $q->orWhere('id_utilisateur', $idParrainActuel);
                }
            })
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();
    }

    private function adeExiste(): bool
    {
        return Organisation::where('type_organisation', 'ADE')->exists();
    }

    private function alerteDesactivation(Organisation $organisation): string
    {
        $aujourdHui = today()->toDateString();
        $mandatActif = $organisation->mandats()
            ->whereDate('date_debut', '<=', $aujourdHui)
            ->whereDate('date_fin', '>=', $aujourdHui)
            ->exists();

        $messages = [];
        if ($mandatActif) {
            $messages[] = 'un mandat est actuellement en cours';
        }
        if ($organisation->type_organisation === 'CLUB') {
            $messages[] = 'son parrain reste rattaché à ce club (règle R1)';
        }

        return empty($messages)
            ? ''
            : ' Note : '.implode(' et ', $messages).'.';
    }

    private function enregistrerLogo(Request $request, Organisation $organisation, bool $supprimerAncien = true): string
    {
        $dir = public_path('uploads/logos');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        if ($supprimerAncien && $organisation->logo) {
            $this->supprimerFichierLogo($organisation->logo);
        }

        $ext = strtolower($request->file('logo')->getClientOriginalExtension());
        $nomFichier = 'org-'.$organisation->id_organisation.'-'.Str::random(8).'.'.$ext;
        $request->file('logo')->move($dir, $nomFichier);

        return 'uploads/logos/'.$nomFichier;
    }

    private function supprimerFichierLogo(string $cheminRelatif): void
    {
        if (str_starts_with($cheminRelatif, 'uploads/logos/')) {
            $chemin = public_path($cheminRelatif);
            if (File::exists($chemin)) {
                File::delete($chemin);
            }
        }
    }

    private function nettoyerChampsTexte(Request $request): void
    {
        $request->merge([
            'nom' => is_string($request->input('nom')) ? trim($request->input('nom')) : $request->input('nom'),
            'description' => is_string($request->input('description')) ? trim($request->input('description')) : $request->input('description'),
        ]);
    }

    /**
     * Validation syntaxique uniquement : les règles métier (unicité du nom, type valide,
     * parrain selon type, une seule ADE, rôle PARRAIN) sont appliquées par PostgreSQL.
     */
    private function rules(bool $creation): array
    {
        $rules = [
            'nom' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'date_creation' => ['nullable', 'date'],
            'id_parrain' => ['nullable', 'integer'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'supprimer_logo' => ['sometimes', 'boolean'],
            'actif' => ['sometimes', 'boolean'],
        ];

        if ($creation) {
            $rules['type_organisation'] = ['required', 'string', 'max:20'];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'nom.required' => 'Le nom de l\'organisation est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 120 caractères.',
            'type_organisation.required' => 'Veuillez choisir le type d\'organisation.',
            'id_parrain.integer' => 'Le parrain sélectionné est invalide.',
            'date_creation.date' => 'La date de création n\'est pas valide.',
            'logo.image' => 'Le logo doit être une image.',
            'logo.mimes' => 'Formats acceptés pour le logo : JPG, PNG ou WebP.',
            'logo.max' => 'Le logo ne doit pas dépasser 2 Mo.',
        ];
    }
}
