<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Personnel;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Gestion des comptes par l'administrateur (pas d'inscription publique). */
class UtilisateurController extends Controller
{
    public function index()
    {
        $users = User::with('role')->orderBy('nom')->orderBy('prenom')->paginate(20);

        return view('admin.utilisateurs.index', compact('users'));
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
        $role = Role::findOrFail($request->input('id_role'));
        $data = $request->validate($this->rules($role->libelle) + [
            'password' => ['required', 'string', 'min:8'],
            'id_role' => ['required', 'exists:roles,id_role'],
        ]);

        // Une seule transaction : le contrôle XT (ETUDIANT ou PERSONNEL) est vérifié au COMMIT.
        DB::transaction(function () use ($data, $role) {
            $user = User::create([
                'nom' => $data['nom'], 'prenom' => $data['prenom'], 'email' => $data['email'],
                'telephone' => $data['telephone'] ?? null, 'password' => $data['password'],
                'id_role' => $role->id_role, 'actif' => $data['actif'] ?? true,
            ]);
            $this->enregistrerSpecialisation($user, $role->libelle, $data);
        });

        return redirect()->route('admin.utilisateurs.index')->with('ok', 'Utilisateur créé.');
    }

    public function edit(User $utilisateur)
    {
        return view('admin.utilisateurs.form', [
            'user' => $utilisateur->load(['role', 'etudiant', 'personnel']),
            'roles' => Role::orderBy('id_role')->get(),
        ]);
    }

    public function update(Request $request, User $utilisateur)
    {
        $libelle = $utilisateur->role->libelle;
        $data = $request->validate($this->rules($libelle, $utilisateur) + [
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        DB::transaction(function () use ($data, $utilisateur, $libelle, $request) {
            $utilisateur->fill([
                'nom' => $data['nom'], 'prenom' => $data['prenom'], 'email' => $data['email'],
                'telephone' => $data['telephone'] ?? null,
                // un administrateur ne peut pas se désactiver lui-même
                'actif' => $utilisateur->is($request->user()) ? true : $request->boolean('actif'),
            ]);
            if (! empty($data['password'])) {
                $utilisateur->password = $data['password'];
            }
            $utilisateur->save();
            $this->enregistrerSpecialisation($utilisateur, $libelle, $data);
        });

        return redirect()->route('admin.utilisateurs.index')->with('ok', 'Utilisateur mis à jour.');
    }

    private function rules(string $libelleRole, ?User $user = null): array
    {
        $rules = [
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255',
                Rule::unique('utilisateurs', 'email')->ignore($user?->id_utilisateur, 'id_utilisateur')],
            'telephone' => ['nullable', 'string', 'max:30'],
            'actif' => ['sometimes', 'boolean'],
        ];

        if ($libelleRole === 'ETUDIANT') {
            $rules['cne'] = ['required', 'string', 'max:30',
                Rule::unique('etudiants', 'cne')->ignore($user?->id_utilisateur, 'id_utilisateur')];
            $rules['filiere'] = ['required', 'string', 'max:100'];
        } else {
            $rules['departement'] = ['nullable', 'string', 'max:100'];
        }

        return $rules;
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
