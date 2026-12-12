<?php

namespace App\Http\Controllers\Partage;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use App\Models\Notification;
use App\Models\Organisation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PartageController extends Controller
{
    /**
     * Détail en lecture seule d'une activité (infos, décisions, réservations, bilan, historique).
     */
    public function activite(Request $request, int $id)
    {
        $activite = Activite::with([
            'mandat.organisation.parrain.utilisateur',
            'deposant.utilisateur',
            'decisions' => fn ($q) => $q->orderBy('date_decision'),
            'decisions.personnel.utilisateur',
            'reservations' => fn ($q) => $q->orderBy('date_utilisation')->orderBy('heure_debut'),
            'reservations.salle',
            'reservations.confirmeur.utilisateur',
            'bilan',
            'historiques' => fn ($q) => $q->orderByDesc('date_action'),
            'historiques.utilisateur',
        ])->findOrFail($id);

        abort_unless(
            $this->peutConsulterActivite($request->user(), $activite),
            403,
            'Vous n\'êtes pas autorisé à consulter cette activité à ce stade.'
        );

        return view('partage.activite-detail', compact('activite'));
    }

    /**
     * Contrôle de visibilité séquentielle d'une activité selon le rôle et l'étape du circuit.
     */
    private function peutConsulterActivite(User $user, Activite $activite): bool
    {
        if (in_array($activite->statut, ['VALIDEE', 'REALISEE', 'ARCHIVEE'], true)) {
            return true;
        }

        if ($user->aLeRole('ADMINISTRATEUR')) {
            return true;
        }

        $org = $activite->mandat?->organisation;
        $estMembreDeCeClub = $org && $user->occupationsActives()->contains('id_organisation', $org->id_organisation);

        if ($estMembreDeCeClub) {
            return true;
        }

        // Un brouillon reste strictement privé au club qui le rédige.
        if ($activite->statut === 'BROUILLON') {
            return false;
        }

        $estParrainDeCeClub = $org
            && $user->aLeRole('PARRAIN')
            && (int) $org->id_parrain === (int) $user->id_utilisateur;

        if ($estParrainDeCeClub || $user->estMembreAde()) {
            return true;
        }

        // Le Responsable ne voit la demande qu'après validation du parrain.
        if ($user->aLeRole('RESPONSABLE_VIE_ESTUDIANTINE')) {
            if (in_array($activite->statut, ['VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE'], true)) {
                return true;
            }

            return $activite->statut === 'REFUSEE'
                && $activite->decisions->contains(fn ($d) => $d->etape === 'RESPONSABLE' || ($d->etape === 'PARRAIN' && $d->resultat === 'VALIDEE'));
        }

        // La Direction (Vice-Directeur / Secrétaire Générale) ne voit la demande qu'après validation du Responsable.
        if ($user->aLeRole('VICE_DIRECTEUR', 'SECRETAIRE_GENERALE')) {
            if ($activite->statut === 'VALIDEE_RESPONSABLE') {
                return true;
            }

            return $activite->statut === 'REFUSEE'
                && $activite->decisions->contains(fn ($d) => in_array($d->etape, ['VICE_DIRECTEUR', 'SECRETAIRE_GENERALE'], true)
                    || ($d->etape === 'RESPONSABLE' && $d->resultat === 'VALIDEE'));
        }

        return false;
    }

    /**
     * Calendrier mensuel global avec filtre par club.
     */
    public function calendrier(Request $request)
    {
        $moisParam = $request->query('mois');
        try {
            $debutMois = $moisParam && preg_match('/^\d{4}-\d{2}$/', $moisParam)
                ? Carbon::createFromFormat('Y-m-d', $moisParam.'-01')->startOfDay()
                : now()->startOfMonth();
        } catch (\Throwable) {
            $debutMois = now()->startOfMonth();
        }

        $finMois = $debutMois->copy()->endOfMonth();
        $idOrganisation = $request->integer('organisation') ?: null;

        $clubs = Organisation::where('actif', true)
            ->where('type_organisation', 'CLUB')
            ->orderBy('nom')
            ->get();

        // Le calendrier global n'affiche que les activités confirmées (validées ou réalisées).
        $query = Activite::with('mandat.organisation')
            ->whereIn('statut', ['VALIDEE', 'REALISEE'])
            ->where('date_debut', '<=', $finMois)
            ->where('date_fin', '>=', $debutMois)
            ->orderBy('date_debut');

        if ($idOrganisation) {
            $query->whereHas('mandat', fn ($q) => $q->where('id_organisation', $idOrganisation));
        }

        $activites = $query->get();

        // Indexer les activités par jour (YYYY-MM-DD) pour la grille du mois
        $parJour = [];
        foreach ($activites as $act) {
            $d = Carbon::parse($act->date_debut)->startOfDay();
            $f = Carbon::parse($act->date_fin)->startOfDay();
            if ($d->lt($debutMois)) {
                $d = $debutMois->copy();
            }
            if ($f->gt($finMois)) {
                $f = $finMois->copy();
            }
            while ($d->lte($f)) {
                $parJour[$d->format('Y-m-d')][] = $act;
                $d->addDay();
            }
        }

        // Construire les cases du calendrier (du lundi de la 1re semaine au dimanche de la dernière)
        $debutGrille = $debutMois->copy()->startOfWeek(Carbon::MONDAY);
        $finGrille = $finMois->copy()->endOfWeek(Carbon::SUNDAY);
        $jours = [];
        $curseur = $debutGrille->copy();
        while ($curseur->lte($finGrille)) {
            $jours[] = $curseur->copy();
            $curseur->addDay();
        }

        $moisNoms = [
            1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
            5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
            9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre',
        ];
        $libelleMois = $moisNoms[$debutMois->month].' '.$debutMois->year;

        return view('partage.calendrier', [
            'debutMois' => $debutMois,
            'libelleMois' => $libelleMois,
            'moisPrecedent' => $debutMois->copy()->subMonth()->format('Y-m'),
            'moisSuivant' => $debutMois->copy()->addMonth()->format('Y-m'),
            'jours' => $jours,
            'parJour' => $parJour,
            'activites' => $activites,
            'clubs' => $clubs,
            'idOrganisation' => $idOrganisation,
        ]);
    }

    /**
     * Trombinoscope du bureau en cours d'une organisation (imprimable / PDF).
     */
    public function trombinoscope(int $id)
    {
        $organisation = Organisation::with('parrain.utilisateur')->findOrFail($id);
        $organisations = Organisation::where('actif', true)->orderBy('nom')->get();

        // Mandat en cours (couvrant aujourd'hui), ou le dernier mandat connu
        $mandat = $organisation->mandats()
            ->whereRaw('CURRENT_DATE BETWEEN date_debut AND date_fin')
            ->first()
            ?? $organisation->mandats()->orderByDesc('date_debut')->first();

        $membres = collect();
        if ($mandat) {
            $membres = DB::table('occupations as oc')
                ->join('fonctions as f', 'f.id_fonction', '=', 'oc.id_fonction')
                ->join('etudiants as e', 'e.id_utilisateur', '=', 'oc.id_etudiant')
                ->join('utilisateurs as u', 'u.id_utilisateur', '=', 'e.id_utilisateur')
                ->where('oc.id_mandat', $mandat->id_mandat)
                ->whereRaw("CURRENT_DATE BETWEEN oc.date_debut AND COALESCE(oc.date_fin, DATE '9999-12-31')")
                ->select(
                    'u.id_utilisateur',
                    'u.nom',
                    'u.prenom',
                    'u.email',
                    'u.telephone',
                    'u.photo',
                    'e.cne',
                    'e.filiere',
                    'f.libelle as fonction',
                    'oc.date_debut',
                    'oc.date_fin'
                )
                ->orderByRaw("CASE f.libelle
                    WHEN 'Président' THEN 1
                    WHEN 'Vice-président' THEN 2
                    WHEN 'Secrétaire' THEN 3
                    WHEN 'Trésorier' THEN 4
                    ELSE 5 END")
                ->orderBy('u.nom')
                ->get();
        }

        return view('partage.trombinoscope', compact('organisation', 'organisations', 'mandat', 'membres'));
    }

    /**
     * Liste des notifications de l'utilisateur connecté.
     */
    public function notifications(Request $request)
    {
        $user = $request->user();
        $notifications = Notification::with('activite')
            ->where('id_destinataire', $user->id_utilisateur)
            ->orderByDesc('date_envoi')
            ->paginate(20);

        $nbNonLues = Notification::where('id_destinataire', $user->id_utilisateur)
            ->where('lue', false)
            ->count();

        return view('partage.notifications', compact('notifications', 'nbNonLues'));
    }

    /**
     * Marquer une notification comme lue.
     */
    public function marquerLue(Request $request, int $id)
    {
        $notification = Notification::where('id_notification', $id)
            ->where('id_destinataire', $request->user()->id_utilisateur)
            ->firstOrFail();

        $notification->update(['lue' => true]);

        return back()->with('ok', 'Notification marquée comme lue.');
    }

    /**
     * Marquer toutes les notifications de l'utilisateur comme lues.
     */
    public function marquerToutesLues(Request $request)
    {
        Notification::where('id_destinataire', $request->user()->id_utilisateur)
            ->where('lue', false)
            ->update(['lue' => true]);

        return back()->with('ok', 'Toutes les notifications ont été marquées comme lues.');
    }

    /**
     * Formulaire "Mon profil" (téléphone, photo, mot de passe).
     */
    public function profil(Request $request)
    {
        $user = $request->user()->load(['role', 'etudiant', 'personnel']);
        $occupations = $user->occupationsActives();

        return view('partage.profil', compact('user', 'occupations'));
    }

    /**
     * Mise à jour du profil de l'utilisateur connecté.
     */
    public function updateProfil(Request $request)
    {
        $user = $request->user();

        $rules = [
            'telephone' => ['nullable', 'string', 'max:30'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        if ($request->filled('password')) {
            $rules['mot_de_passe_actuel'] = ['required', 'current_password'];
        }

        $data = $request->validate($rules, [
            'mot_de_passe_actuel.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.confirmed' => 'La confirmation du nouveau mot de passe ne correspond pas.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
        ]);

        $user->telephone = $data['telephone'] ?? null;

        if ($request->hasFile('photo')) {
            $dir = public_path('uploads/avatars');
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }

            if ($user->photo && str_starts_with($user->photo, 'uploads/avatars/')) {
                $ancien = public_path($user->photo);
                if (File::exists($ancien)) {
                    File::delete($ancien);
                }
            }

            $ext = $request->file('photo')->getClientOriginalExtension();
            $nomFichier = 'user-'.$user->id_utilisateur.'-'.Str::random(8).'.'.$ext;
            $request->file('photo')->move($dir, $nomFichier);
            $user->photo = 'uploads/avatars/'.$nomFichier;
        }

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return redirect()->route('profil.edit')->with('ok', 'Votre profil a été mis à jour.');
    }
}
