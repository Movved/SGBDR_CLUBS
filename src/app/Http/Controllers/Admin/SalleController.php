<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Gestion des salles par l'administrateur.
 *
 * Les salles référencées par des réservations ne sont jamais supprimées physiquement :
 * on les désactive (actif = false).
 */
class SalleController extends Controller
{
    private const TYPES_SUGGERES = [
        'Amphithéâtre',
        'Salle informatique',
        'Salle de réunion',
        'Espace polyvalent',
        'Salle de cours',
        'Salle de conférence',
    ];

    public function index(Request $request)
    {
        $aujourdHui = today()->toDateString();

        $query = Salle::query()->withCount([
            'reservations as reservations_a_venir_count' => fn ($q) => $q
                ->whereDate('date_utilisation', '>=', $aujourdHui)
                ->whereIn('statut', ['EN_ATTENTE', 'CONFIRMEE']),
            'reservations as reservations_confirmees_a_venir_count' => fn ($q) => $q
                ->whereDate('date_utilisation', '>=', $aujourdHui)
                ->where('statut', 'CONFIRMEE'),
            'reservations as reservations_total_count',
        ]);

        if ($request->filled('q')) {
            $terme = '%'.mb_strtolower(trim((string) $request->query('q'))).'%';
            $query->where(function ($sub) use ($terme) {
                $sub->whereRaw('LOWER(nom) LIKE ?', [$terme])
                    ->orWhereRaw("LOWER(COALESCE(localisation, '')) LIKE ?", [$terme])
                    ->orWhereRaw("LOWER(COALESCE(equipements, '')) LIKE ?", [$terme])
                    ->orWhereRaw('LOWER(type_salle) LIKE ?', [$terme]);
            });
        }

        if ($request->filled('type_salle')) {
            $query->where('type_salle', (string) $request->query('type_salle'));
        }

        if ($request->filled('capacite_min') && is_numeric($request->query('capacite_min'))) {
            $capaciteMin = max(0, (int) $request->query('capacite_min'));
            $query->where('capacite', '>=', $capaciteMin);
        }

        if ($request->filled('actif') && in_array($request->query('actif'), ['0', '1'], true)) {
            $query->where('actif', $request->query('actif') === '1');
        }

        match ($request->query('tri')) {
            'capacite_asc' => $query->orderBy('capacite')->orderBy('nom'),
            'capacite_desc' => $query->orderByDesc('capacite')->orderBy('nom'),
            'type_salle' => $query->orderBy('type_salle')->orderBy('nom'),
            default => $query->orderBy('nom'),
        };

        $salles = $query->paginate(20)->withQueryString();
        $typesFiltres = Salle::query()
            ->select('type_salle')
            ->distinct()
            ->orderBy('type_salle')
            ->pluck('type_salle');

        $statsRow = DB::table('salles')->selectRaw(
            'COUNT(*) AS total, '.
            'SUM(CASE WHEN actif THEN 1 ELSE 0 END) AS actives, '.
            'SUM(CASE WHEN NOT actif THEN 1 ELSE 0 END) AS inactives, '.
            'COALESCE(SUM(CASE WHEN actif THEN capacite ELSE 0 END), 0) AS capacite_totale'
        )->first();

        $stats = [
            'total' => (int) ($statsRow->total ?? 0),
            'actives' => (int) ($statsRow->actives ?? 0),
            'inactives' => (int) ($statsRow->inactives ?? 0),
            'capacite_totale' => (int) ($statsRow->capacite_totale ?? 0),
        ];

        return view('admin.salles.index', compact('salles', 'typesFiltres', 'stats'));
    }

    public function create()
    {
        return view('admin.salles.form', [
            'salle' => new Salle(['actif' => true]),
            'typesSalles' => $this->typesDisponibles(),
            'reservationsAVenir' => collect(),
        ]);
    }

    public function store(Request $request)
    {
        $this->nettoyerChampsTexte($request);
        $data = $request->validate($this->rules(), $this->messages());

        Salle::create([
            'nom' => $data['nom'],
            'type_salle' => $data['type_salle'],
            'capacite' => (int) $data['capacite'],
            'localisation' => ($data['localisation'] ?? null) ?: null,
            'equipements' => ($data['equipements'] ?? null) ?: null,
            'actif' => $request->has('actif') ? $request->boolean('actif') : true,
        ]);

        return redirect()->route('admin.salles.index')->with('ok', 'Salle « '.$data['nom'].' » ajoutée.');
    }

    public function edit(Salle $salle)
    {
        $reservationsAVenir = $salle->reservations()
            ->with('activite.mandat.organisation')
            ->whereDate('date_utilisation', '>=', today())
            ->whereIn('statut', ['EN_ATTENTE', 'CONFIRMEE'])
            ->orderBy('date_utilisation')
            ->orderBy('heure_debut')
            ->get();

        return view('admin.salles.form', [
            'salle' => $salle,
            'typesSalles' => $this->typesDisponibles(),
            'reservationsAVenir' => $reservationsAVenir,
        ]);
    }

    public function update(Request $request, Salle $salle)
    {
        $this->nettoyerChampsTexte($request);
        $data = $request->validate($this->rules($salle), $this->messages());

        $nouvelleCapacite = (int) $data['capacite'];
        $alerteCapacite = '';

        if ($nouvelleCapacite < $salle->capacite) {
            $alerteCapacite = $this->verifierCapaciteReservations($salle, $nouvelleCapacite);
        }

        $etaitActive = $salle->actif;
        $nouvelEtatActif = $request->has('actif') ? $request->boolean('actif') : $salle->actif;

        $salle->fill([
            'nom' => $data['nom'],
            'type_salle' => $data['type_salle'],
            'capacite' => $nouvelleCapacite,
            'localisation' => ($data['localisation'] ?? null) ?: null,
            'equipements' => ($data['equipements'] ?? null) ?: null,
            'actif' => $nouvelEtatActif,
        ]);
        $salle->save();

        $message = 'Salle « '.$salle->nom.' » mise à jour.'.$alerteCapacite;
        if ($etaitActive && ! $nouvelEtatActif) {
            $message .= $this->alerteReservationsAVenir($salle);
        }

        return redirect()->route('admin.salles.index')->with('ok', $message);
    }

    /**
     * Désactive une salle (les réservations existantes sont conservées en base).
     */
    public function desactiver(Salle $salle)
    {
        if (! $salle->actif) {
            return back()->with('ok', 'Cette salle est déjà désactivée.');
        }

        $salle->actif = false;
        $salle->save();

        $message = 'Salle « '.$salle->nom.' » désactivée.'.$this->alerteReservationsAVenir($salle);

        return back()->with('ok', $message);
    }

    /**
     * Réactive une salle précédemment désactivée.
     */
    public function reactiver(Salle $salle)
    {
        if ($salle->actif) {
            return back()->with('ok', 'Cette salle est déjà active.');
        }

        $salle->actif = true;
        $salle->save();

        return back()->with('ok', 'Salle « '.$salle->nom.' » réactivée.');
    }

    /**
     * Règle R9 : interdit de réduire la capacité en dessous des participants prévus d'une réservation
     * confirmée à venir, et avertit s'il existe des demandes en attente dépassant la nouvelle capacité.
     */
    private function verifierCapaciteReservations(Salle $salle, int $nouvelleCapacite): string
    {
        $aujourdHui = today()->toDateString();

        $conflitsConfirmes = DB::table('reservations as r')
            ->join('activites as a', 'a.id_activite', '=', 'r.id_activite')
            ->where('r.id_salle', $salle->id_salle)
            ->where('r.statut', 'CONFIRMEE')
            ->whereDate('r.date_utilisation', '>=', $aujourdHui)
            ->where('a.nb_participants_prevus', '>', $nouvelleCapacite)
            ->orderBy('r.date_utilisation')
            ->get(['a.titre', 'a.nb_participants_prevus', 'r.date_utilisation']);

        if ($conflitsConfirmes->isNotEmpty()) {
            $premier = $conflitsConfirmes->first();
            $nb = $conflitsConfirmes->count();
            $date = Carbon::parse($premier->date_utilisation)->format('d/m/Y');

            throw ValidationException::withMessages([
                'capacite' => "Impossible de réduire la capacité à {$nouvelleCapacite} places : {$nb} réservation(s) confirmée(s) à venir dépasse(nt) ce seuil (ex. « {$premier->titre} » le {$date}, {$premier->nb_participants_prevus} participants prévus).",
            ]);
        }

        $nbEnAttenteDepassant = DB::table('reservations as r')
            ->join('activites as a', 'a.id_activite', '=', 'r.id_activite')
            ->where('r.id_salle', $salle->id_salle)
            ->where('r.statut', 'EN_ATTENTE')
            ->whereDate('r.date_utilisation', '>=', $aujourdHui)
            ->where('a.nb_participants_prevus', '>', $nouvelleCapacite)
            ->count();

        if ($nbEnAttenteDepassant > 0) {
            return " Attention : {$nbEnAttenteDepassant} demande(s) de réservation en attente prévoient plus de {$nouvelleCapacite} participants (règle R9).";
        }

        return '';
    }

    private function alerteReservationsAVenir(Salle $salle): string
    {
        $aujourdHui = today()->toDateString();

        $nbConfirmees = $salle->reservations()
            ->whereDate('date_utilisation', '>=', $aujourdHui)
            ->where('statut', 'CONFIRMEE')
            ->count();

        $nbEnAttente = $salle->reservations()
            ->whereDate('date_utilisation', '>=', $aujourdHui)
            ->where('statut', 'EN_ATTENTE')
            ->count();

        if ($nbConfirmees === 0 && $nbEnAttente === 0) {
            return '';
        }

        $details = [];
        if ($nbConfirmees > 0) {
            $details[] = $nbConfirmees.' confirmée(s)';
        }
        if ($nbEnAttente > 0) {
            $details[] = $nbEnAttente.' en attente';
        }

        return ' Attention : cette salle possède encore des réservations à venir ('.implode(', ', $details).').';
    }

    private function typesDisponibles(): Collection
    {
        $typesExistants = Salle::query()
            ->select('type_salle')
            ->distinct()
            ->pluck('type_salle');

        return collect(self::TYPES_SUGGERES)
            ->merge($typesExistants)
            ->unique()
            ->sort()
            ->values();
    }

    private function nettoyerChampsTexte(Request $request): void
    {
        $request->merge([
            'nom' => is_string($request->input('nom')) ? trim($request->input('nom')) : $request->input('nom'),
            'type_salle' => is_string($request->input('type_salle')) ? trim($request->input('type_salle')) : $request->input('type_salle'),
            'localisation' => is_string($request->input('localisation')) ? trim($request->input('localisation')) : $request->input('localisation'),
            'equipements' => is_string($request->input('equipements')) ? trim($request->input('equipements')) : $request->input('equipements'),
        ]);
    }

    private function rules(?Salle $salle = null): array
    {
        return [
            'nom' => [
                'required',
                'string',
                'max:100',
                function (string $attribute, mixed $value, \Closure $fail) use ($salle) {
                    $existe = DB::table('salles')
                        ->whereRaw('LOWER(nom) = ?', [mb_strtolower((string) $value)])
                        ->when($salle, fn ($q) => $q->where('id_salle', '!=', $salle->id_salle))
                        ->exists();

                    if ($existe) {
                        $fail('Une salle porte déjà ce nom.');
                    }
                },
            ],
            'type_salle' => ['required', 'string', 'max:100'],
            'capacite' => ['required', 'integer', 'min:1', 'max:10000'],
            'localisation' => ['nullable', 'string', 'max:255'],
            'equipements' => ['nullable', 'string', 'max:2000'],
            'actif' => ['sometimes', 'boolean'],
        ];
    }

    private function messages(): array
    {
        return [
            'nom.required' => 'Le nom de la salle est obligatoire.',
            'nom.max' => 'Le nom de la salle ne doit pas dépasser 100 caractères.',
            'type_salle.required' => 'Le type de salle est obligatoire.',
            'capacite.required' => 'La capacité est obligatoire.',
            'capacite.integer' => 'La capacité doit être un nombre entier.',
            'capacite.min' => 'La capacité doit être d\'au moins 1 place.',
            'capacite.max' => 'La capacité ne peut pas dépasser 10 000 places.',
            'localisation.max' => 'La localisation ne doit pas dépasser 255 caractères.',
            'equipements.max' => 'La liste des équipements ne doit pas dépasser 2 000 caractères.',
        ];
    }
}
