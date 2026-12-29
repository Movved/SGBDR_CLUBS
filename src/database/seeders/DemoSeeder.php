<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Données réalistes ENSET Mohammedia (mot de passe de tous les comptes : « password »).
 * Rejouable : chaque enregistrement n'est créé que s'il n'existe pas déjà.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // ---- Personnel administratif & Direction ----
            $this->utilisateur('Admin', 'Système', 'admin@enset.ma', 'ADMINISTRATEUR', ['departement' => 'Administration']);
            $responsable = $this->utilisateur('Benali', 'Samira', 'responsable@enset.ma', 'RESPONSABLE_VIE_ESTUDIANTINE', ['departement' => 'Ingénierie des Compétences, Management et Communication']);
            $vd = $this->utilisateur('El Mansouri', 'Rachid', 'vicedirecteur@enset.ma', 'VICE_DIRECTEUR', ['departement' => 'Direction']);
            $sg = $this->utilisateur('Berrada', 'Khadija', 'secretaire@enset.ma', 'SECRETAIRE_GENERALE', ['departement' => 'Direction']);

            // ---- Parrains (un parrain unique par club — règle R1) ----
            $parrainGdg = $this->utilisateur('Tazi', 'Youssef', 'parrain.gdg@enset.ma', 'PARRAIN', ['departement' => 'Mathématiques et Informatique']);
            $parrainN7Geeks = $this->utilisateur('El Fassi', 'Mohamed', 'parrain.n7geeks@enset.ma', 'PARRAIN', ['departement' => 'Mathématiques et Informatique']);
            $parrainAws = $this->utilisateur('Chraibi', 'Salwa', 'parrain.aws@enset.ma', 'PARRAIN', ['departement' => 'Mathématiques et Informatique']);
            $parrainMecha = $this->utilisateur('Bennani', 'Karim', 'parrain.robotique@enset.ma', 'PARRAIN', ['departement' => 'Génie Électrique']);
            $parrainEnactus = $this->utilisateur('Fassi', 'Nadia', 'parrain.theatre@enset.ma', 'PARRAIN', ['departement' => 'Génie Économie et Gestion']);
            $parrainSport = $this->utilisateur('Alami', 'Driss', 'parrain.sport@enset.ma', 'PARRAIN', ['departement' => 'Génie Mécanique']);

            // ---- Étudiants : GDG on Campus ENSET Mohammedia ----
            $ahmed = $this->utilisateur('Ez-Zahery', 'Ahmed Amine', 'ahmed.ezzahery@enset.ma', 'ETUDIANT', ['cne' => 'G130001', 'filiere' => 'GLSID']);
            $mohammedB = $this->utilisateur('Bellatrach', 'Mohammed', 'mohammed.bellatrach@enset.ma', 'ETUDIANT', ['cne' => 'G130002', 'filiere' => 'GLSID']);
            $hasna = $this->utilisateur('Latrach', 'Hasna', 'hasna.latrach@enset.ma', 'ETUDIANT', ['cne' => 'G130003', 'filiere' => 'II-BDCC']);
            $youssefA = $this->utilisateur('Abou Eljihad', 'Youssef', 'youssef.aboueljihad@enset.ma', 'ETUDIANT', ['cne' => 'G130004', 'filiere' => 'II-CCN']);

            // ---- Étudiants : N7 GEEKS ----
            $ayman = $this->utilisateur('Janati', 'Ayman', 'ayman.janati@enset.ma', 'ETUDIANT', ['cne' => 'G130011', 'filiere' => 'GLSID']);
            $anasH = $this->utilisateur('El Haouss', 'Anas', 'anas.elhaouss@enset.ma', 'ETUDIANT', ['cne' => 'G130012', 'filiere' => 'II-BDCC']);
            $abdelbasset = $this->utilisateur('Bouziti', 'Abdelbasset', 'abdelbasset.bouziti@enset.ma', 'ETUDIANT', ['cne' => 'G130013', 'filiere' => 'GLSID']);
            $anasJ = $this->utilisateur('Jarmouni', 'Anas', 'anas.jarmouni@enset.ma', 'ETUDIANT', ['cne' => 'G130014', 'filiere' => 'SDIA']);

            // ---- Étudiants : AWS Cloud Club ENSET Mohammedia ----
            $salma = $this->utilisateur('Chrayah', 'Salma', 'salma.chrayah@enset.ma', 'ETUDIANT', ['cne' => 'G130021', 'filiere' => 'II-BDCC']);
            $imaneH = $this->utilisateur('Hadi', 'Imane', 'imane.hadi@enset.ma', 'ETUDIANT', ['cne' => 'G130022', 'filiere' => 'II-BDCC']);
            $omayma = $this->utilisateur('Sakouti', 'Omayma', 'omayma.sakouti@enset.ma', 'ETUDIANT', ['cne' => 'G130023', 'filiere' => 'GLSID']);
            $reda = $this->utilisateur('Jdaini', 'Mohammed Reda', 'reda.jdaini@enset.ma', 'ETUDIANT', ['cne' => 'G130024', 'filiere' => 'II-CCN']);

            // ---- Étudiants : MECHATRONIQUE, ENACTUS, SPORTIF & ADE (comptes de test conservés) ----
            $sara = $this->utilisateur('Alaoui', 'Sara', 'sara.alaoui@enset.ma', 'ETUDIANT', ['cne' => 'R100001', 'filiere' => 'GECSI']);
            $omar = $this->utilisateur('Idrissi', 'Omar', 'omar.idrissi@enset.ma', 'ETUDIANT', ['cne' => 'R100002', 'filiere' => 'GEER']);
            $lina = $this->utilisateur('Tazi', 'Lina', 'lina.tazi@enset.ma', 'ETUDIANT', ['cne' => 'R100003', 'filiere' => 'GMSI']);
            $yassine = $this->utilisateur('Amrani', 'Yassine', 'yassine.amrani@enset.ma', 'ETUDIANT', ['cne' => 'R100004', 'filiere' => 'GIL']);
            $imane = $this->utilisateur('Chraibi', 'Imane', 'imane.chraibi@enset.ma', 'ETUDIANT', ['cne' => 'R100005', 'filiere' => 'ICMD']);
            $hamza = $this->utilisateur('Berrada', 'Hamza', 'hamza.berrada@enset.ma', 'ETUDIANT', ['cne' => 'R100006', 'filiere' => 'GECSI']);
            $othmane = $this->utilisateur('Kabbaj', 'Othmane', 'othmane.kabbaj@enset.ma', 'ETUDIANT', ['cne' => 'G130031', 'filiere' => 'GMSI']);
            $mehdi = $this->utilisateur('Sabri', 'Mehdi', 'mehdi.sabri@enset.ma', 'ETUDIANT', ['cne' => 'G130032', 'filiere' => 'GIL']);

            // ---- Organisations ENSET Mohammedia ----
            $ade = $this->organisation('ADE ENSET Mohammedia', 'ADE', null, 'Association des Étudiants de l\'ENSET Mohammedia');
            $gdg = $this->organisation('GDG on Campus ENSET', 'CLUB', $parrainGdg, 'Google Developer Group On Campus — Développement, Cloud, IA et ENSET Challenge.');
            $n7geeks = $this->organisation('N7 GEEKS', 'CLUB', $parrainN7Geeks, 'Club informatique généraliste : développement, compétitions et workshops techniques.');
            $aws = $this->organisation('AWS Cloud Club ENSET', 'CLUB', $parrainAws, 'Club dédié au cloud computing et aux services Amazon Web Services.');
            $mecha = $this->organisation('MECHATRONIQUE', 'CLUB', $parrainMecha, 'Robotique, systèmes embarqués et défis industriels (fondé en 2014).');
            $enactus = $this->organisation('ENACTUS ENSET', 'CLUB', $parrainEnactus, 'Entrepreneuriat social et projets à impact durable.');
            $sportif = $this->organisation('Club Sportif ENSET', 'CLUB', $parrainSport, 'Organisation des tournois et activités sportives sur le campus.');

            // ---- Mandats : année universitaire en cours et précédente ----
            $annee = (int) now()->format('n') >= 9 ? (int) now()->format('Y') : (int) now()->format('Y') - 1;
            $courant = [($annee).'-09-01', ($annee + 1).'-08-31'];
            $precedent = [($annee - 1).'-09-01', ($annee).'-08-31'];

            $mAde = $this->mandat($ade, ...$courant);
            $mGdg = $this->mandat($gdg, ...$courant);
            $mN7Geeks = $this->mandat($n7geeks, ...$courant);
            $mAws = $this->mandat($aws, ...$courant);
            $mMechaPrec = $this->mandat($mecha, ...$precedent);
            $mMecha = $this->mandat($mecha, ...$courant);
            $mEnactus = $this->mandat($enactus, ...$courant);
            $mSportif = $this->mandat($sportif, ...$courant);

            // ---- Bureaux en cours ----
            $this->occupation($hamza, $mAde, 'Président', $courant[0]);

            $this->occupation($ahmed, $mGdg, 'Président', $courant[0]);
            $this->occupation($mohammedB, $mGdg, 'Vice-président', $courant[0]);
            $this->occupation($hasna, $mGdg, 'Secrétaire', $courant[0]);
            $this->occupation($youssefA, $mGdg, 'Trésorier', $courant[0]);

            $this->occupation($ayman, $mN7Geeks, 'Président', $courant[0]);
            $this->occupation($anasH, $mN7Geeks, 'Vice-président', $courant[0]);
            $this->occupation($abdelbasset, $mN7Geeks, 'Secrétaire', $courant[0]);
            $this->occupation($anasJ, $mN7Geeks, 'Trésorier', $courant[0]);

            $this->occupation($salma, $mAws, 'Président', $courant[0]);
            $this->occupation($imaneH, $mAws, 'Vice-président', $courant[0]);
            $this->occupation($omayma, $mAws, 'Secrétaire', $courant[0]);
            $this->occupation($reda, $mAws, 'Trésorier', $courant[0]);

            $this->occupation($omar, $mMechaPrec, 'Président', $precedent[0]);
            $this->occupation($sara, $mMechaPrec, 'Trésorier', $precedent[0]);
            $this->occupation($sara, $mMecha, 'Président', $courant[0]);
            $this->occupation($omar, $mMecha, 'Vice-président', $courant[0]);
            $this->occupation($lina, $mMecha, 'Trésorier', $courant[0]);

            $this->occupation($yassine, $mEnactus, 'Président', $courant[0]);
            $this->occupation($imane, $mEnactus, 'Secrétaire', $courant[0]);

            $this->occupation($othmane, $mSportif, 'Président', $courant[0]);
            $this->occupation($mehdi, $mSportif, 'Vice-président', $courant[0]);

            // ---- 1. Activités RÉALISÉES (passées, avec bilan et prix) ----
            $this->seedActiviteComplete(
                $mGdg, $ahmed, $parrainGdg, $responsable, $vd, $sg,
                'Big Bang — Kick Off GDG 2026-2027',
                'Lancement officiel de la saison GDG on Campus ENSET Mohammedia (« Three Worlds. One Beginning. »).',
                'Présenter la vision annuelle, les tracks techniques et accueillir les nouveaux membres.',
                now()->subDays(30)->setTime(14, 0), now()->subDays(30)->setTime(18, 0),
                250, 4500, 'Grand Amphi', 'REALISEE',
                ['nb_participants_reels' => 285, 'nb_prix' => 2, 'resume' => 'Forte affluence des étudiants GLSID, II-BDCC et II-CCN. Lancement réussi des équipes Cloud, IA et Mobile.', 'difficultes' => 'Gestion du flux à l\'entrée du Grand Amphi.', 'liens_medias' => 'https://gdg.community.dev']
            );

            $this->seedActiviteComplete(
                $mGdg, $ahmed, $parrainGdg, $responsable, $vd, $sg,
                'SILICON RALLY — Integration Day Tech Challenge',
                'Aventure gamifiée d\'intégration combinant cybersécurité, cryptographie et travail d\'équipe.',
                'Intégrer les nouveaux étudiants de 1re année autour de défis ludiques.',
                now()->subDays(60)->setTime(9, 0), now()->subDays(60)->setTime(17, 0),
                150, 3200, 'Amphi 1', 'REALISEE',
                ['nb_participants_reels' => 162, 'nb_prix' => 3, 'resume' => 'Trois équipes primées sur les épreuves de cryptographie et détection de phishing.', 'difficultes' => null, 'liens_medias' => null]
            );

            // ---- 2. Activités VALIDÉES (à venir — visibles sur le calendrier global) ----
            $this->seedActiviteComplete(
                $mAws, $salma, $parrainAws, $responsable, $vd, $sg,
                'AWS Cloud Day & Hands-on Lab',
                'Atelier pratique d\'architecture serverless, déploiement EC2/S3 et préparation aux certifications AWS.',
                'Initier les élèves ingénieurs au Cloud Computing sur AWS.',
                now()->addDays(10)->setTime(9, 30), now()->addDays(10)->setTime(16, 30),
                120, 2800, 'Amphi 2', 'VALIDEE'
            );

            $this->seedActiviteComplete(
                $mSportif, $othmane, $parrainSport, $responsable, $vd, $sg,
                'Tournoi Inter-Filières de Football ENSET',
                'Compétition amicale réunissant les équipes des 7 filières du cycle ingénieur.',
                'Renforcer la cohésion inter-filières et promouvoir le sport universitaire.',
                now()->addDays(18)->setTime(14, 0), now()->addDays(18)->setTime(18, 30),
                90, 1800, 'Terrain de Football 1', 'VALIDEE'
            );

            // ---- 3. Activité VALIDEE_RESPONSABLE (en attente de confirmation salle + double signature Direction) ----
            $this->seedActiviteComplete(
                $mGdg, $ahmed, $parrainGdg, $responsable, $vd, $sg,
                'ENSET CHALLENGE 2027 — Hackathon & CTF',
                'Compétition nationale de 48h : Hackathon Agentic AI et épreuve Capture The Flag.',
                'Positionner l\'ENSET Mohammedia comme pôle d\'innovation IA et cybersécurité.',
                now()->addDays(35)->setTime(9, 0), now()->addDays(36)->setTime(18, 0),
                300, 18000, 'Grand Amphi', 'VALIDEE_RESPONSABLE'
            );

            // ---- 4. Activité VALIDEE_PARRAIN (en attente d'examen par le Responsable Vie Estudiantine) ----
            $this->seedActiviteComplete(
                $mN7Geeks, $ayman, $parrainN7Geeks, $responsable, $vd, $sg,
                'N7 GEEKS Coding Bootcamp & Web Workshop',
                'Formation pratique full-stack Laravel & Git destinée aux étudiants de 1re et 2e année.',
                'Accompagner la montée en compétences en développement web moderne.',
                now()->addDays(22)->setTime(14, 0), now()->addDays(22)->setTime(18, 0),
                45, 1200, 'Salle 1', 'VALIDEE_PARRAIN'
            );

            // ---- 5. Activité SOUMISE (en attente d'examen par le Parrain) ----
            $this->seedActiviteComplete(
                $mMecha, $sara, $parrainMecha, $responsable, $vd, $sg,
                'Journée Portes Ouvertes Mécatronique & Robotique',
                'Démonstrations de robots autonomes, systèmes embarqués et ateliers d\'initiation Arduino/STM32.',
                'Faire connaître le club MECHATRONIQUE et présenter les projets industriels.',
                now()->addDays(26)->setTime(9, 0), now()->addDays(26)->setTime(17, 0),
                120, 3500, 'Amphi 3', 'SOUMISE'
            );

            // ---- 6. Activité REFUSÉE (avec motif — visible dans l'historique) ----
            $this->seedActiviteComplete(
                $mN7Geeks, $ayman, $parrainN7Geeks, $responsable, $vd, $sg,
                'Nuit du Gaming Non Encadrée',
                'Tournoi e-sport nocturne ouvert au campus jusqu\'à 3h du matin.',
                'Animer la vie associative autour du jeu vidéo.',
                now()->addDays(15)->setTime(21, 0), now()->addDays(16)->setTime(3, 0),
                40, 900, 'Salle 2', 'REFUSEE'
            );

            // ---- 7. Activités en BROUILLON ----
            $this->seedActiviteComplete(
                $mGdg, $ahmed, $parrainGdg, $responsable, $vd, $sg,
                'Engineers in Action — Session Hiver',
                'Panel d\'échange avec d\'anciens membres du Core Team sur les stages PFE et l\'insertion professionnelle.',
                'Préparer les élèves ingénieurs aux entretiens et stages.',
                now()->addDays(42)->setTime(15, 0), now()->addDays(42)->setTime(17, 30),
                110, 1000, 'Amphi 4', 'BROUILLON'
            );

            $this->seedActiviteComplete(
                $mEnactus, $yassine, $parrainEnactus, $responsable, $vd, $sg,
                'Forum Entrepreneuriat Social ENACTUS',
                'Présentation des projets à impact durable et atelier de pitch devant un jury.',
                'Sensibiliser les étudiants à l\'entrepreneuriat social.',
                now()->addDays(48)->setTime(10, 0), now()->addDays(48)->setTime(16, 0),
                100, 2500, 'Amphi 5', 'BROUILLON'
            );
        });
    }

    private function seedActiviteComplete(
        int $mandatId,
        int $presidentId,
        int $parrainId,
        int $responsableId,
        int $vdId,
        int $sgId,
        string $titre,
        string $description,
        string $objectif,
        \Carbon\Carbon $debut,
        \Carbon\Carbon $fin,
        int $participants,
        float $budget,
        string $nomSalle,
        string $statutCible,
        ?array $bilanData = null
    ): void {
        if (DB::table('activites')->where('titre', $titre)->exists()) {
            return;
        }

        $idActivite = (int) DB::table('activites')->insertGetId([
            'id_mandat' => $mandatId,
            'titre' => $titre,
            'description' => $description,
            'objectif' => $objectif,
            'date_debut' => $debut->format('Y-m-d H:i:s'),
            'date_fin' => $fin->format('Y-m-d H:i:s'),
            'nb_participants_prevus' => $participants,
            'budget' => $budget,
            'statut' => 'BROUILLON',
        ], 'id_activite');

        if ($statutCible === 'BROUILLON') {
            return;
        }

        // Dépôt par le président (trigger R6)
        DB::table('activites')->where('id_activite', $idActivite)->update([
            'statut' => 'SOUMISE',
            'id_deposant' => $presidentId,
        ]);

        // Demande de salle associée (trigger R9)
        $idSalle = DB::table('salles')->where('nom', $nomSalle)->value('id_salle');
        $idReservation = null;
        if ($idSalle) {
            $hFin = $fin->format('H:i') > $debut->format('H:i') ? $fin->format('H:i') : '23:30';
            $idReservation = (int) DB::table('reservations')->insertGetId([
                'id_activite' => $idActivite,
                'id_salle' => $idSalle,
                'date_utilisation' => $debut->format('Y-m-d'),
                'heure_debut' => $debut->format('H:i'),
                'heure_fin' => $hFin,
                'statut' => 'EN_ATTENTE',
            ], 'id_reservation');
        }

        if ($statutCible === 'SOUMISE') {
            return;
        }

        // Étape 1 : Validation Parrain (trigger R7 -> VALIDEE_PARRAIN)
        DB::table('decisions')->insert([
            'id_activite' => $idActivite,
            'id_personnel' => $parrainId,
            'etape' => 'PARRAIN',
            'resultat' => 'VALIDEE',
            'motif' => 'Activité cohérente avec les objectifs du club.',
        ]);

        if ($statutCible === 'VALIDEE_PARRAIN') {
            return;
        }

        if ($statutCible === 'REFUSEE') {
            DB::table('decisions')->insert([
                'id_activite' => $idActivite,
                'id_personnel' => $responsableId,
                'etape' => 'RESPONSABLE',
                'resultat' => 'REFUSEE',
                'motif' => 'Horaires nocturnes non autorisés sur le campus sans dispositif de sécurité dédié.',
            ]);

            return;
        }

        // Étape 2 : Validation Responsable Vie Estudiantine (trigger R7 -> VALIDEE_RESPONSABLE)
        DB::table('decisions')->insert([
            'id_activite' => $idActivite,
            'id_personnel' => $responsableId,
            'etape' => 'RESPONSABLE',
            'resultat' => 'VALIDEE',
            'motif' => 'Dossier administratif complet et conforme.',
        ]);

        if ($statutCible === 'VALIDEE_RESPONSABLE') {
            return;
        }

        // Confirmation de la salle par le Vice-Directeur (trigger R10)
        if ($idReservation) {
            DB::table('reservations')->where('id_reservation', $idReservation)->update([
                'statut' => 'CONFIRMEE',
                'id_confirmeur' => $vdId,
            ]);
        }

        // Étape 3 : Double signature finale (VD + SG -> VALIDEE)
        DB::table('decisions')->insert([
            'id_activite' => $idActivite,
            'id_personnel' => $vdId,
            'etape' => 'VICE_DIRECTEUR',
            'resultat' => 'VALIDEE',
            'motif' => 'Accord favorable.',
        ]);
        DB::table('decisions')->insert([
            'id_activite' => $idActivite,
            'id_personnel' => $sgId,
            'etape' => 'SECRETAIRE_GENERALE',
            'resultat' => 'VALIDEE',
            'motif' => 'Salle et logistique validées.',
        ]);

        if ($statutCible === 'REALISEE' && $bilanData) {
            DB::table('bilans')->insert([
                'id_activite' => $idActivite,
                'nb_participants_reels' => $bilanData['nb_participants_reels'],
                'nb_prix' => $bilanData['nb_prix'],
                'resume' => $bilanData['resume'],
                'difficultes' => $bilanData['difficultes'],
                'date_bilan' => $fin->copy()->addDays(2)->format('Y-m-d'),
                'liens_medias' => $bilanData['liens_medias'],
            ]);
            DB::table('activites')->where('id_activite', $idActivite)->update(['statut' => 'REALISEE']);
        }
    }

    private function utilisateur(string $nom, string $prenom, string $email, string $role, array $specialisation): int
    {
        $id = DB::table('utilisateurs')->where('email', $email)->value('id_utilisateur');
        if ($id) {
            return (int) $id;
        }
        $id = DB::table('utilisateurs')->insertGetId([
            'nom' => $nom, 'prenom' => $prenom, 'email' => $email,
            'password' => Hash::make('password'), 'actif' => true,
            'id_role' => DB::table('roles')->where('libelle', $role)->value('id_role'),
            'created_at' => now(), 'updated_at' => now(),
        ], 'id_utilisateur');
        DB::table($role === 'ETUDIANT' ? 'etudiants' : 'personnels')
            ->insert(['id_utilisateur' => $id] + $specialisation);

        return (int) $id;
    }

    private function organisation(string $nom, string $type, ?int $parrain, string $description): int
    {
        $id = DB::table('organisations')->where('nom', $nom)->value('id_organisation');
        if ($id) {
            return (int) $id;
        }

        return (int) DB::table('organisations')->insertGetId([
            'nom' => $nom, 'type_organisation' => $type, 'id_parrain' => $parrain,
            'description' => $description, 'date_creation' => '2020-09-01', 'actif' => true,
        ], 'id_organisation');
    }

    private function mandat(int $organisation, string $debut, string $fin): int
    {
        $id = DB::table('mandats')->where(['id_organisation' => $organisation, 'date_debut' => $debut])->value('id_mandat');
        if ($id) {
            return (int) $id;
        }

        return (int) DB::table('mandats')->insertGetId([
            'id_organisation' => $organisation, 'date_debut' => $debut, 'date_fin' => $fin,
        ], 'id_mandat');
    }

    private function occupation(int $etudiant, int $mandat, string $fonction, string $debut): void
    {
        $idFonction = DB::table('fonctions')->where('libelle', $fonction)->value('id_fonction');
        $existe = DB::table('occupations')->where([
            'id_etudiant' => $etudiant, 'id_mandat' => $mandat, 'id_fonction' => $idFonction, 'date_debut' => $debut,
        ])->exists();
        if (! $existe) {
            DB::table('occupations')->insert([
                'id_etudiant' => $etudiant, 'id_mandat' => $mandat, 'id_fonction' => $idFonction, 'date_debut' => $debut,
            ]);
        }
    }
}
