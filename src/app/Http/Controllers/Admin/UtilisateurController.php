<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Notification;
use App\Models\Personnel;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Gestion des comptes par l'administrateur (pas d'inscription publique).
 *
 * Remarque sur le modèle de données :
 * - Les rôles stockés dans la table `roles` sont : ADMINISTRATEUR,
 *   RESPONSABLE_VIE_ESTUDIANTINE, VICE_DIRECTEUR, SECRETAIRE_GENERALE, PARRAIN, ETUDIANT.
 * - Un « Président de club » ou un membre de l'« ADE » est un utilisateur de rôle ETUDIANT
 *   dont la fonction est définie dans la table `occupations` (liée à un mandat d'organisation).
 */
class UtilisateurController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['role', 'etudiant', 'personnel.organisationParrainee']);

        if ($request->filled('q')) {
            $terme = '%'.mb_strtolower(trim((string) $request->query('q'))).'%';
            $query->where(function ($sub) use ($terme) {
                $sub->whereRaw('LOWER(nom) LIKE ?', [$terme])
                    ->orWhereRaw('LOWER(prenom) LIKE ?', [$terme])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$terme]);
            });
        }

        if ($request->filled('id_role')) {
            $query->where('id_role', $request->integer('id_role'));
        }

        if ($request->filled('actif') && in_array($request->query('actif'), ['0', '1'], true)) {
            $query->where('actif', $request->query('actif') === '1');
        }

        $users = $query->orderBy('nom')->orderBy('prenom')->paginate(20)->withQueryString();
        $roles = Role::orderBy('id_role')->get();

        return view('admin.utilisateurs.index', compact('users', 'roles'));
    }

    public function create()
    {
        return view('admin.utilisateurs.form', [
            'user' => new User(['actif' => true]),
            'roles' => Role::orderBy('id_role')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validatedRole = $request->validate([
            'id_role' => ['required', 'integer', 'exists:roles,id_role'],
        ], [
            'id_role.required' => 'Veuillez choisir un rôle.',
            'id_role.exists' => 'Le rôle sélectionné est invalide.',
        ]);

        $role = Role::findOrFail($validatedRole['id_role']);
        $data = $request->validate($this->rules($role->libelle) + [
            'password' => ['required', 'string', 'min:8'],
        ], $this->messages());

        // Une seule transaction : le contrôle XT (ETUDIANT ou PERSONNEL) est vérifié au COMMIT.
        DB::transaction(function () use ($data, $role, $request) {
            $user = User::create([
                'nom' => $data['nom'],
                'prenom' => $data['prenom'],
                'email' => $data['email'],
                'telephone' => $data['telephone'] ?? null,
                'password' => $data['password'],
                'id_role' => $role->id_role,
                'actif' => $request->has('actif') ? $request->boolean('actif') : true,
            ]);
            $this->enregistrerSpecialisation($user, $role->libelle, $data);
        });

        return redirect()->route('admin.utilisateurs.index')->with('ok', 'Utilisateur créé.');
    }

    public function edit(User $utilisateur)
    {
        return view('admin.utilisateurs.form', [
            'user' => $utilisateur->load(['role', 'etudiant', 'personnel.organisationParrainee']),
            'roles' => Role::orderBy('id_role')->get(),
        ]);
    }

    public function update(Request $request, User $utilisateur)
    {
        $utilisateur->loadMissing(['role', 'etudiant', 'personnel.organisationParrainee']);
        $ancienRole = $utilisateur->role;
        $nouveauRole = $this->resoudreNouveauRole($request, $utilisateur, $ancienRole);

        $data = $request->validate($this->rules($nouveauRole->libelle, $utilisateur) + [
            'password' => ['nullable', 'string', 'min:8'],
        ], $this->messages());

        $etaitActif = $utilisateur->actif;
        // Un administrateur ne peut pas se désactiver lui-même.
        $nouvelEtatActif = $utilisateur->is($request->user())
            ? true
            : ($request->has('actif') ? $request->boolean('actif') : $utilisateur->actif);

        DB::transaction(function () use ($data, $utilisateur, $nouveauRole, $etaitActif, $nouvelEtatActif) {
            $utilisateur->fill([
                'nom' => $data['nom'],
                'prenom' => $data['prenom'],
                'email' => $data['email'],
                'telephone' => $data['telephone'] ?? null,
                'id_role' => $nouveauRole->id_role,
                'actif' => $nouvelEtatActif,
            ]);

            $motDePasseModifie = ! empty($data['password']);
            if ($motDePasseModifie) {
                $utilisateur->password = $data['password'];
            }

            if ($motDePasseModifie || ($etaitActif && ! $nouvelEtatActif)) {
                $utilisateur->setRememberToken(Str::random(60));
            }

            $utilisateur->save();
            $this->enregistrerSpecialisation($utilisateur, $nouveauRole->libelle, $data);
        });

        $message = 'Utilisateur mis à jour.';
        if ($etaitActif && ! $nouvelEtatActif) {
            $message .= $this->alerteParrainage($utilisateur);
        }

        return redirect()->route('admin.utilisateurs.index')->with('ok', $message);
    }

    /**
     * Désactive un compte utilisateur et révoque son jeton "Se souvenir de moi".
     */
    public function desactiver(Request $request, User $utilisateur)
    {
        if ($utilisateur->is($request->user())) {
            return back()->with('erreur', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        if (! $utilisateur->actif) {
            return back()->with('ok', 'Ce compte est déjà désactivé.');
        }

        $utilisateur->loadMissing('personnel.organisationParrainee');
        $utilisateur->actif = false;
        $utilisateur->setRememberToken(Str::random(60));
        $utilisateur->save();

        $message = 'Compte de '.$utilisateur->nom_complet.' désactivé.';
        $message .= $this->alerteParrainage($utilisateur);

        return back()->with('ok', $message);
    }

    /**
     * Réactive un compte utilisateur précédemment désactivé.
     */
    public function reactiver(User $utilisateur)
    {
        if ($utilisateur->actif) {
            return back()->with('ok', 'Ce compte est déjà actif.');
        }

        $utilisateur->actif = true;
        $utilisateur->save();

        return back()->with('ok', 'Compte de '.$utilisateur->nom_complet.' réactivé.');
    }

    /**
     * Réinitialise le mot de passe d'un compte (mot de passe choisi ou généré automatiquement).
     */
    public function resetPassword(Request $request, User $utilisateur)
    {
        $generer = $request->boolean('generer');

        if ($generer) {
            $nouveauMotDePasse = Str::password(12);
        } else {
            $data = $request->validate([
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ], $this->messages());
            $nouveauMotDePasse = $data['password'];
        }

        DB::transaction(function () use ($request, $utilisateur, $nouveauMotDePasse) {
            // Le cast 'hashed' du modèle User hache automatiquement le mot de passe.
            $utilisateur->password = $nouveauMotDePasse;
            $utilisateur->setRememberToken(Str::random(60));
            $utilisateur->save();

            if (! $utilisateur->is($request->user())) {
                Notification::create([
                    'id_destinataire' => $utilisateur->id_utilisateur,
                    'id_activite' => null,
                    'message' => 'Votre mot de passe a été réinitialisé par un administrateur. Pensez à le modifier depuis votre profil.',
                    'lue' => false,
                ]);
            }
        });

        $redirect = back()->with('ok', 'Mot de passe de '.$utilisateur->nom_complet.' réinitialisé.');

        if ($generer) {
            $redirect->with('mot_de_passe_temporaire', $nouveauMotDePasse);
        }

        return $redirect;
    }

    /**
     * Valide un éventuel changement de rôle tout en préservant l'héritage XT et la règle R1.
     */
    private function resoudreNouveauRole(Request $request, User $utilisateur, Role $ancienRole): Role
    {
        if (! $request->filled('id_role')) {
            return $ancienRole;
        }

        $validated = $request->validate([
            'id_role' => ['integer', 'exists:roles,id_role'],
        ], [
            'id_role.exists' => 'Le rôle sélectionné est invalide.',
        ]);

        $nouveauRole = Role::findOrFail($validated['id_role']);
        if ($nouveauRole->id_role === $ancienRole->id_role) {
            return $ancienRole;
        }

        // Un administrateur ne peut pas retirer son propre rôle ADMINISTRATEUR.
        if ($utilisateur->is($request->user()) && $nouveauRole->libelle !== 'ADMINISTRATEUR') {
            throw ValidationException::withMessages([
                'id_role' => 'Vous ne pouvez pas modifier votre propre rôle ADMINISTRATEUR.',
            ]);
        }

        // Cohérence avec l'héritage exclusif et total (XT) ETUDIANT / PERSONNEL.
        if (($ancienRole->libelle === 'ETUDIANT') !== ($nouveauRole->libelle === 'ETUDIANT')) {
            throw ValidationException::withMessages([
                'id_role' => 'Impossible de basculer un compte entre ETUDIANT et un rôle du personnel.',
            ]);
        }

        // R1 : un parrain rattaché à un club doit conserver le rôle PARRAIN tant qu'il n'est pas remplacé.
        $club = $utilisateur->personnel?->organisationParrainee;
        if ($ancienRole->libelle === 'PARRAIN' && $club) {
            throw ValidationException::withMessages([
                'id_role' => 'Impossible de modifier le rôle de cet utilisateur : il est actuellement parrain de « '.$club->nom.' ». Réassignez d\'abord un autre parrain à ce club.',
            ]);
        }

        return $nouveauRole;
    }

    private function alerteParrainage(User $utilisateur): string
    {
        $club = $utilisateur->personnel?->organisationParrainee;
        if ($club && $club->actif) {
            return ' Attention : cet utilisateur est toujours parrain du club « '.$club->nom.' », pensez à lui assigner un nouveau parrain.';
        }

        return '';
    }

    private function rules(string $libelleRole, ?User $user = null): array
    {
        $rules = [
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('utilisateurs', 'email')->ignore($user?->id_utilisateur, 'id_utilisateur'),
            ],
            'telephone' => ['nullable', 'string', 'max:30'],
            'actif' => ['sometimes', 'boolean'],
        ];

        if ($libelleRole === 'ETUDIANT') {
            $rules['cne'] = [
                'required', 'string', 'max:30',
                Rule::unique('etudiants', 'cne')->ignore($user?->id_utilisateur, 'id_utilisateur'),
            ];
            $rules['filiere'] = ['required', 'string', 'max:100'];
        } else {
            $rules['departement'] = ['nullable', 'string', 'max:100'];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'cne.unique' => 'Ce CNE est déjà associé à un autre étudiant.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ];
    }

    private function enregistrerSpecialisation(User $user, string $libelleRole, array $data): void
    {
        if ($libelleRole === 'ETUDIANT') {
            Etudiant::updateOrCreate(
                ['id_utilisateur' => $user->id_utilisateur],
                ['cne' => $data['cne'], 'filiere' => $data['filiere']]
            );
        } else {
            Personnel::updateOrCreate(
                ['id_utilisateur' => $user->id_utilisateur],
                ['departement' => $data['departement'] ?? null]
            );
        }
    }
}
