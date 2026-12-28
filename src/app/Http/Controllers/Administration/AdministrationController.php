<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use App\Models\Decision;
use App\Models\Notification;
use App\Models\Occupation;
use App\Models\Reservation;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdministrationController extends Controller
{
    /**
     * Retourne l'étape de décision correspondant au rôle connecté (VICE_DIRECTEUR ou SECRETAIRE_GENERALE).
     */
    private function etapeUtilisateur(User $user): string
    {
        return $user->aLeRole('VICE_DIRECTEUR') ? 'VICE_DIRECTEUR' : 'SECRETAIRE_GENERALE';
    }

    /**
     * Extrait un message d'erreur lisible depuis une exception PostgreSQL (triggers R7/R9/R10 ou contraintes).
     */
    private function messageErreurBase(QueryException $e, string $fallback): string
    {
        $sqlState = $e->errorInfo[0] ?? null;
        $raw = $e->errorInfo[2] ?? $e->getMessage();

        if ($sqlState === '23P01' || str_contains($raw, 'pas_de_conflit_salle')) {
            return 'Conflit de salle : cette salle est déjà confirmée sur ce créneau horaire.';
        }

        if ($sqlState === '23505' || str_contains($raw, 'decisions_id_activite_etape_unique')) {
            return 'Votre décision a déjà été enregistrée pour cette demande.';
        }

        if (preg_match('/(R\d+\s*:[^\n]+)/u', $raw, $matches)) {
            return trim($matches[1]);
        }

        return $fallback;
    }

    /**
     * Vérifie si la Direction est autorisée à consulter cette activité à ce stade du circuit.
     */
    private function activiteVisiblePourAdministration(Activite $activite): bool
    {
        if (in_array($activite->statut, ['VALIDEE_RESPONSABLE', 'VALIDEE', 'REALISEE', 'ARCHIVEE'], true)) {
            return true;
        }

        return $activite->statut === 'REFUSEE'
            && $activite->decisions->contains(fn ($d) => in_array($d->etape, ['VICE_DIRECTEUR', 'SECRETAIRE_GENERALE'], true)
                || ($d->etape === 'RESPONSABLE' && $d->resultat === 'VALIDEE'));
    }

    /**
     * Tableau de bord de l'administration : demandes en attente de validation finale.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $maEtape = $this->etapeUtilisateur($user);
        $autreEtape = $maEtape === 'VICE_DIRECTEUR' ? 'SECRETAIRE_GENERALE' : 'VICE_DIRECTEUR';

        // Demandes validées par le Parrain et le Responsable, en attente de double signature.
        $demandes = Activite::with([
            'mandat.organisation',
            'decisions.personnel.utilisateur',
            'reservations.salle',
        ])
            ->where('statut', 'VALIDEE_RESPONSABLE')
            ->orderByDesc('date_depot')
            ->get();

        $demandesTraitees = Activite::with([
            'mandat.organisation',
            'decisions.personnel.utilisateur',
            'reservations.salle',
        ])
            ->whereIn('statut', ['VALIDEE', 'REALISEE', 'ARCHIVEE'])
            ->orderByDesc('date_debut')
            ->limit(10)
            ->get();

        $stats = [
            'demandes_en_attente' => $demandes->count(),
            'a_ma_signature' => $demandes->filter(fn ($a) => ! $a->decisions->contains('etape', $maEtape))->count(),
            'reservations_en_attente' => Reservation::where('statut', 'EN_ATTENTE')
                ->whereHas('activite', fn ($q) => $q->whereIn('statut', ['VALIDEE_RESPONSABLE', 'VALIDEE']))
                ->count(),
            'validees' => Activite::where('statut', 'VALIDEE')->count(),
            'realisees' => Activite::where('statut', 'REALISEE')->count(),
        ];

        return view('administration.index', compact('user', 'maEtape', 'autreEtape', 'stats', 'demandes', 'demandesTraitees'));
    }

    /**
     * Gestion des réservations de salles et disponibilité des salles.
     */
    public function reservations(Request $request)
    {
        $statut = $request->query('statut');
        $salleId = $request->integer('salle') ?: null;

        // Statuts autorisés pour le filtre
        if ($statut && ! in_array($statut, ['EN_ATTENTE', 'CONFIRMEE', 'REFUSEE'], true)) {
            $statut = null;
        }

        $query = Reservation::with([
            'activite.mandat.organisation',
            'salle',
            'confirmeur.utilisateur',
        ])
            ->whereHas('activite', function ($q) {
                $q->whereIn('statut', ['VALIDEE_RESPONSABLE', 'VALIDEE', 'REALISEE', 'ARCHIVEE'])
                    ->orWhere(function ($q2) {
                        $q2->where('statut', 'REFUSEE')
                            ->whereHas('decisions', fn ($d) => $d->whereIn('etape', ['VICE_DIRECTEUR', 'SECRETAIRE_GENERALE'])
                                ->orWhere(fn ($d2) => $d2->where('etape', 'RESPONSABLE')->where('resultat', 'VALIDEE')));
                    });
            })
            ->orderByRaw("CASE reservations.statut WHEN 'EN_ATTENTE' THEN 1 WHEN 'CONFIRMEE' THEN 2 ELSE 3 END")
            ->orderBy('date_utilisation')
            ->orderBy('heure_debut');

        if ($statut) {
            $query->where('statut', $statut);
        }

        if ($salleId) {
            $query->where('id_salle', $salleId);
        }

        $reservations = $query->get();

        // Indexer toutes les réservations confirmées pour détecter les chevauchements potentiels.
        $confirmees = Reservation::with('activite')
            ->where('statut', 'CONFIRMEE')
            ->get();

        $conflitsIds = [];
        foreach ($reservations as $res) {
            if ($res->statut !== 'EN_ATTENTE') {
                continue;
            }
            $dateRes = substr((string) $res->date_utilisation, 0, 10);
            $debRes = substr((string) $res->heure_debut, 0, 5);
            $finRes = substr((string) $res->heure_fin, 0, 5);

            foreach ($confirmees as $c) {
                if ((int) $c->id_salle !== (int) $res->id_salle) {
                    continue;
                }
                $dateC = substr((string) $c->date_utilisation, 0, 10);
                if ($dateC !== $dateRes) {
                    continue;
                }
                $debC = substr((string) $c->heure_debut, 0, 5);
                $finC = substr((string) $c->heure_fin, 0, 5);

                if ($debRes < $finC && $finRes > $debC) {
                    $conflitsIds[$res->id_reservation] = $c->activite?->titre ?? 'Autre activité';
                    break;
                }
            }
        }

        $salles = Salle::with([
            'reservations' => fn ($q) => $q->with('activite.mandat.organisation')
                ->where('statut', 'CONFIRMEE')
                ->whereDate('date_utilisation', '>=', now()->toDateString())
                ->orderBy('date_utilisation')
                ->orderBy('heure_debut'),
        ])
            ->where('actif', true)
            ->orderBy('nom')
            ->get();

        $stats = [
            'en_attente' => Reservation::where('statut', 'EN_ATTENTE')
                ->whereHas('activite', fn ($q) => $q->whereIn('statut', ['VALIDEE_RESPONSABLE', 'VALIDEE']))
                ->count(),
            'confirmees' => Reservation::where('statut', 'CONFIRMEE')->count(),
            'refusees' => Reservation::where('statut', 'REFUSEE')->count(),
            'salles' => $salles->count(),
        ];

        return view('administration.reservations', compact(
            'reservations',
            'conflitsIds',
            'salles',
            'stats',
            'statut',
            'salleId'
        ));
    }

    /**
     * Confirme ou refuse une demande de réservation de salle (règles R9 et R10 en base).
     */
    public function deciderReservation(Request $request, int $id)
    {
        $data = $request->validate([
            'statut' => ['required', 'in:CONFIRMEE,REFUSEE'],
        ]);

        $user = $request->user();

        $reservation = Reservation::with(['activite', 'salle'])
            ->where('statut', 'EN_ATTENTE')
            ->findOrFail($id);

        if ($data['statut'] === 'CONFIRMEE' && ! in_array($reservation->activite?->statut, ['VALIDEE_RESPONSABLE', 'VALIDEE'], true)) {
            return back()->with('erreur', 'La confirmation exige que l\'activité ait été validée par le parrain et le responsable.');
        }

        try {
            DB::transaction(function () use ($reservation, $user, $data) {
                $reservation->update([
                    'statut' => $data['statut'],
                    'id_confirmeur' => $user->id_utilisateur,
                ]);

                if ($reservation->activite?->id_deposant) {
                    $salleNom = $reservation->salle?->nom ?? 'Salle';
                    $dateFmt = \Carbon\Carbon::parse($reservation->date_utilisation)->format('d/m/Y');
                    $horaire = substr((string) $reservation->heure_debut, 0, 5).' - '.substr((string) $reservation->heure_fin, 0, 5);
                    $verbe = $data['statut'] === 'CONFIRMEE' ? 'confirmée' : 'refusée';

                    Notification::create([
                        'id_destinataire' => $reservation->activite->id_deposant,
                        'id_activite' => $reservation->id_activite,
                        'message' => "Votre réservation de la salle « {$salleNom} » ({$dateFmt}, {$horaire}) pour l'activité « {$reservation->activite->titre} » a été {$verbe}.",
                    ]);
                }
            });
        } catch (QueryException $e) {
            return back()->with('erreur', $this->messageErreurBase($e, 'Impossible de mettre à jour cette réservation.'));
        }

        $message = $data['statut'] === 'CONFIRMEE'
            ? 'Réservation confirmée avec succès.'
            : 'Réservation refusée.';

        return back()->with('ok', $message);
    }

    /**
     * Détail d'une demande d'activité en vue de la validation finale (double signature VD + SG).
     */
    public function showDemande(Request $request, int $id)
    {
        $user = $request->user();
        $maEtape = $this->etapeUtilisateur($user);
        $autreEtape = $maEtape === 'VICE_DIRECTEUR' ? 'SECRETAIRE_GENERALE' : 'VICE_DIRECTEUR';

        $activite = Activite::with([
            'mandat.organisation.parrain.utilisateur',
            'deposant.utilisateur',
            'decisions' => fn ($q) => $q->orderBy('date_decision'),
            'decisions.personnel.utilisateur',
            'reservations' => fn ($q) => $q->orderBy('date_utilisation')->orderBy('heure_debut'),
            'reservations.salle',
            'reservations.confirmeur.utilisateur',
            'historiques' => fn ($q) => $q->orderByDesc('date_action'),
            'historiques.utilisateur',
        ])->findOrFail($id);

        abort_unless(
            $this->activiteVisiblePourAdministration($activite),
            403,
            'Cette demande n\'est pas encore accessible à la Direction.'
        );

        $maDecision = $activite->decisions->firstWhere('etape', $maEtape);
        $autreDecision = $activite->decisions->firstWhere('etape', $autreEtape);
        $aReservationConfirmee = $activite->reservations->contains('statut', 'CONFIRMEE');

        return view('administration.demande', compact(
            'activite',
            'maEtape',
            'autreEtape',
            'maDecision',
            'autreDecision',
            'aReservationConfirmee'
        ));
    }

    /**
     * Enregistre la décision finale du Vice-Directeur ou de la Secrétaire Générale.
     * Les triggers PostgreSQL vérifient R7/R10 et avancent automatiquement activites.statut.
     */
    public function deciderDemande(Request $request, int $id)
    {
        $data = $request->validate([
            'resultat' => ['required', 'in:VALIDEE,REFUSEE'],
            'motif' => ['nullable', 'required_if:resultat,REFUSEE', 'string', 'max:1000'],
        ], [
            'motif.required_if' => 'Le motif est obligatoire en cas de refus.',
        ]);

        $user = $request->user();
        $maEtape = $this->etapeUtilisateur($user);
        $autreEtape = $maEtape === 'VICE_DIRECTEUR' ? 'SECRETAIRE_GENERALE' : 'VICE_DIRECTEUR';
        $libelleMaEtape = $maEtape === 'VICE_DIRECTEUR' ? 'le Vice-Directeur' : 'la Secrétaire Générale';

        $activite = Activite::with(['mandat.organisation', 'decisions'])
            ->where('statut', 'VALIDEE_RESPONSABLE')
            ->findOrFail($id);

        if ($activite->decisions->contains('etape', $maEtape)) {
            return back()->with('erreur', 'Vous avez déjà enregistré votre décision pour cette demande.');
        }

        $motif = isset($data['motif']) && trim($data['motif']) !== '' ? trim($data['motif']) : null;

        try {
            $nouveauStatut = DB::transaction(function () use ($activite, $user, $maEtape, $autreEtape, $libelleMaEtape, $data, $motif) {
                Decision::create([
                    'id_activite' => $activite->id_activite,
                    'id_personnel' => $user->id_utilisateur,
                    'etape' => $maEtape,
                    'resultat' => $data['resultat'],
                    'motif' => $motif,
                ]);

                $activite->refresh();

                if ($data['resultat'] === 'REFUSEE') {
                    if ($activite->id_deposant) {
                        Notification::create([
                            'id_destinataire' => $activite->id_deposant,
                            'id_activite' => $activite->id_activite,
                            'message' => "Votre demande « {$activite->titre} » a été refusée par {$libelleMaEtape}. Motif : {$motif}",
                        ]);
                    }

                    $parrainId = $activite->mandat?->organisation?->id_parrain;
                    if ($parrainId) {
                        Notification::create([
                            'id_destinataire' => $parrainId,
                            'id_activite' => $activite->id_activite,
                            'message' => "L'activité « {$activite->titre} » a été refusée par {$libelleMaEtape}. Motif : {$motif}",
                        ]);
                    }

                    $autresSignataires = User::where('actif', true)
                        ->whereHas('role', fn ($q) => $q->where('libelle', $autreEtape))
                        ->get();
                    foreach ($autresSignataires as $sig) {
                        Notification::create([
                            'id_destinataire' => $sig->id_utilisateur,
                            'id_activite' => $activite->id_activite,
                            'message' => "La demande « {$activite->titre} » a été refusée par {$libelleMaEtape}. Motif : {$motif}",
                        ]);
                    }
                } elseif ($activite->statut === 'VALIDEE') {
                    // Les deux signatures finales sont réunies : l'activité est définitivement validée.
                    if ($activite->id_deposant) {
                        Notification::create([
                            'id_destinataire' => $activite->id_deposant,
                            'id_activite' => $activite->id_activite,
                            'message' => "Félicitations : votre activité « {$activite->titre} » a été définitivement validée par la Direction.",
                        ]);
                    }

                    $parrainId = $activite->mandat?->organisation?->id_parrain;
                    if ($parrainId) {
                        Notification::create([
                            'id_destinataire' => $parrainId,
                            'id_activite' => $activite->id_activite,
                            'message' => "L'activité « {$activite->titre} » a été définitivement validée par la Direction.",
                        ]);
                    }

                    $rves = User::where('actif', true)
                        ->whereHas('role', fn ($q) => $q->where('libelle', 'RESPONSABLE_VIE_ESTUDIANTINE'))
                        ->get();
                    foreach ($rves as $rve) {
                        Notification::create([
                            'id_destinataire' => $rve->id_utilisateur,
                            'id_activite' => $activite->id_activite,
                            'message' => "L'activité « {$activite->titre} » a reçu la validation finale de la Direction.",
                        ]);
                    }

                    $adeUserIds = Occupation::whereHas('mandat.organisation', fn ($q) => $q->where('type_organisation', 'ADE'))
                        ->whereRaw("CURRENT_DATE BETWEEN date_debut AND COALESCE(date_fin, DATE '9999-12-31')")
                        ->pluck('id_etudiant')
                        ->unique();
                    foreach ($adeUserIds as $adeUserId) {
                        Notification::create([
                            'id_destinataire' => $adeUserId,
                            'id_activite' => $activite->id_activite,
                            'message' => "Avis ADE : l'activité « {$activite->titre} » est définitivement validée.",
                        ]);
                    }
                } else {
                    // Première des deux signatures finales : prévenir l'autre signataire et le déposant.
                    if ($activite->id_deposant) {
                        Notification::create([
                            'id_destinataire' => $activite->id_deposant,
                            'id_activite' => $activite->id_activite,
                            'message' => "Votre demande « {$activite->titre} » a été validée par {$libelleMaEtape}. En attente de la seconde signature finale.",
                        ]);
                    }

                    $autresSignataires = User::where('actif', true)
                        ->whereHas('role', fn ($q) => $q->where('libelle', $autreEtape))
                        ->get();
                    foreach ($autresSignataires as $sig) {
                        Notification::create([
                            'id_destinataire' => $sig->id_utilisateur,
                            'id_activite' => $activite->id_activite,
                            'message' => "La demande « {$activite->titre} » a été validée par {$libelleMaEtape} et attend votre signature finale.",
                        ]);
                    }
                }

                return $activite->statut;
            });
        } catch (QueryException $e) {
            return back()->with('erreur', $this->messageErreurBase($e, 'Impossible d\'enregistrer cette décision.'));
        }

        if ($data['resultat'] === 'REFUSEE') {
            $msg = 'Demande refusée avec motif.';
        } elseif ($nouveauStatut === 'VALIDEE') {
            $msg = 'Double signature complète : l\'activité est définitivement validée.';
        } else {
            $autreLabel = $autreEtape === 'VICE_DIRECTEUR' ? 'du Vice-Directeur' : 'de la Secrétaire Générale';
            $msg = "Votre validation a été enregistrée. En attente de la signature {$autreLabel}.";
        }

        return redirect()->route('administration.demandes.show', $activite->id_activite)->with('ok', $msg);
    }

    /**
     * Historique des décisions administratives (Vice-Directeur et Secrétaire Générale) et des réservations traitées.
     */
    public function historique(Request $request)
    {
        $etape = $request->query('etape');
        $resultat = $request->query('resultat');

        if ($etape && ! in_array($etape, ['VICE_DIRECTEUR', 'SECRETAIRE_GENERALE'], true)) {
            $etape = null;
        }
        if ($resultat && ! in_array($resultat, ['VALIDEE', 'REFUSEE'], true)) {
            $resultat = null;
        }

        $query = Decision::with(['activite.mandat.organisation', 'personnel.utilisateur'])
            ->whereIn('etape', ['VICE_DIRECTEUR', 'SECRETAIRE_GENERALE'])
            ->orderByDesc('date_decision');

        if ($etape) {
            $query->where('etape', $etape);
        }
        if ($resultat) {
            $query->where('resultat', $resultat);
        }

        $decisions = $query->paginate(15)->withQueryString();

        $reservationsTraitees = Reservation::with(['activite.mandat.organisation', 'salle', 'confirmeur.utilisateur'])
            ->whereIn('statut', ['CONFIRMEE', 'REFUSEE'])
            ->orderByDesc('id_reservation')
            ->limit(20)
            ->get();

        $baseQuery = Decision::whereIn('etape', ['VICE_DIRECTEUR', 'SECRETAIRE_GENERALE']);
        $stats = [
            'total' => (clone $baseQuery)->count(),
            'validees' => (clone $baseQuery)->where('resultat', 'VALIDEE')->count(),
            'refusees' => (clone $baseQuery)->where('resultat', 'REFUSEE')->count(),
            'mes_decisions' => (clone $baseQuery)->where('id_personnel', $request->user()->id_utilisateur)->count(),
        ];

        return view('administration.historique', compact(
            'decisions',
            'reservationsTraitees',
            'stats',
            'etape',
            'resultat'
        ));
    }
}
