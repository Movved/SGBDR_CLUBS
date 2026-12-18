<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organisation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Gestion des clubs et de l'ADE par l'administrateur (règle R1).
 *
 * Règles garanties par PostgreSQL et vérifiées côté serveur :
 * - Un CLUB possède exactement un parrain/marraine (rôle PARRAIN, unique par club et par parrain).
 * - L'ADE ne possède pas de parrain, et il ne peut exister qu'une seule ADE.
 * - Pas de suppression physique (les mandats référencent l'organisation) : on désactive.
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

    public function store(Request $request)
    {
        $this->nettoyerChampsTexte($request);

        $adeExiste = $this->adeExiste();
        $validatedType = $request->validate([
            'type_organisation' => [
                'required',
                Rule::in(['CLUB', 'ADE']),
                function (string $attribute, mixed $value, \Closure $fail) use ($adeExiste) {
                    if ($value === 'ADE' && $adeExiste) {
                        $fail('Une organisation de type ADE existe déjà (règle R1 : une seule ADE autorisée).');
                    }
                },
            ],
        ], $this->messages());

        $type = $validatedType['type_organisation'];
        $data = $request->validate($this->rules($type), $this->messages());

        $organisation = DB::transaction(function () use ($request, $data, $type) {
            $org = Organisation::create([
                'nom' => $data['nom'],
                'type_organisation' => $type,
                'description' => ($data['description'] ?? null) ?: null,
                'date_creation' => ($data['date_creation'] ?? null) ?: null,
                'actif' => $request->has('actif') ? $request->boolean('actif') : true,
                'id_parrain' => $type === 'CLUB' ? (int) $data['id_parrain'] : null,
            ]);

            if ($request->hasFile('logo')) {
                $org->logo = $this->enregistrerLogo($request, $org);
                $org->save();
            }

            return $org;
        });

        $libelle = $type === 'ADE' ? 'ADE' : 'Club';

        return redirect()
            ->route('admin.organisations.index')
            ->with('ok', $libelle.' « '.$organisation->nom.' » créé(e).');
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
        $data = $request->validate($this->rules($type, $organisation), $this->messages());

        $etaitActive = $organisation->actif;
        $ancienParrainId = $organisation->id_parrain;
        $nouveauParrainId = $type === 'CLUB' ? (int) $data['id_parrain'] : null;
        $nouvelEtatActif = $request->has('actif') ? $request->boolean('actif') : $organisation->actif;

        DB::transaction(function () use ($request, $organisation, $data, $nouveauParrainId, $nouvelEtatActif) {
            $organisation->fill([
                'nom' => $data['nom'],
                'description' => ($data['description'] ?? null) ?: null,
                'date_creation' => ($data['date_creation'] ?? null) ?: null,
                'actif' => $nouvelEtatActif,
                'id_parrain' => $nouveauParrainId,
            ]);

            if ($request->hasFile('logo')) {
                $organisation->logo = $this->enregistrerLogo($request, $organisation);
            } elseif ($request->boolean('supprimer_logo')) {
                $this->supprimerAncienLogo($organisation);
                $organisation->logo = null;
            }

            $organisation->save();
        });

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

    private function enregistrerLogo(Request $request, Organisation $organisation): string
    {
        $dir = public_path('uploads/logos');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $this->supprimerAncienLogo($organisation);

        $ext = $request->file('logo')->getClientOriginalExtension();
        $nomFichier = 'org-'.$organisation->id_organisation.'-'.Str::random(8).'.'.$ext;
        $request->file('logo')->move($dir, $nomFichier);

        return 'uploads/logos/'.$nomFichier;
    }

    private function supprimerAncienLogo(Organisation $organisation): void
    {
        if ($organisation->logo && str_starts_with($organisation->logo, 'uploads/logos/')) {
            $ancien = public_path($organisation->logo);
            if (File::exists($ancien)) {
                File::delete($ancien);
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

    private function rules(string $type, ?Organisation $organisation = null): array
    {
        $rules = [
            'nom' => [
                'required',
                'string',
                'max:120',
                function (string $attribute, mixed $value, \Closure $fail) use ($organisation) {
                    $existe = DB::table('organisations')
                        ->whereRaw('LOWER(nom) = ?', [mb_strtolower((string) $value)])
                        ->when($organisation, fn ($q) => $q->where('id_organisation', '!=', $organisation->id_organisation))
                        ->exists();

                    if ($existe) {
                        $fail('Une organisation porte déjà ce nom.');
                    }
                },
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'date_creation' => ['nullable', 'date'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'supprimer_logo' => ['sometimes', 'boolean'],
            'actif' => ['sometimes', 'boolean'],
        ];

        if ($type === 'CLUB') {
            $rules['id_parrain'] = [
                'required',
                'integer',
                function (string $attribute, mixed $value, \Closure $fail) use ($organisation) {
                    $user = User::with(['role', 'personnel.organisationParrainee'])->find($value);

                    if (! $user || ! $user->personnel) {
                        $fail('Le parrain sélectionné est introuvable.');

                        return;
                    }

                    if (! $user->aLeRole('PARRAIN')) {
                        $fail('Le parrain ou la marraine d\'un club doit avoir le rôle PARRAIN (règle R1).');

                        return;
                    }

                    $clubExistant = $user->personnel->organisationParrainee;
                    if ($clubExistant && (! $organisation || (int) $clubExistant->id_organisation !== (int) $organisation->id_organisation)) {
                        $fail('Ce parrain est déjà associé au club « '.$clubExistant->nom.' » (un seul club par parrain).');

                        return;
                    }

                    $estParrainActuel = $organisation && (int) $organisation->id_parrain === (int) $user->id_utilisateur;
                    if (! $user->actif && ! $estParrainActuel) {
                        $fail('Ce compte parrain est désactivé. Réactivez-le ou choisissez un autre parrain.');
                    }
                },
            ];
        } else {
            $rules['id_parrain'] = ['nullable'];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'nom.required' => 'Le nom de l\'organisation est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 120 caractères.',
            'type_organisation.required' => 'Veuillez choisir le type d\'organisation.',
            'type_organisation.in' => 'Le type d\'organisation doit être CLUB ou ADE.',
            'id_parrain.required' => 'Veuillez associer un parrain ou une marraine à ce club (règle R1).',
            'date_creation.date' => 'La date de création n\'est pas valide.',
            'logo.image' => 'Le logo doit être une image.',
            'logo.mimes' => 'Formats acceptés pour le logo : JPG, PNG ou WebP.',
            'logo.max' => 'Le logo ne doit pas dépasser 2 Mo.',
        ];
    }
}
