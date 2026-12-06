<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Comptes et données de test (mot de passe de tous les comptes : « password »).
 * Rejouable : chaque enregistrement n'est créé que s'il n'existe pas déjà.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // ---- Personnel ----
            $this->utilisateur('Admin', 'Système', 'admin@enset.ma', 'ADMINISTRATEUR', ['departement' => 'Administration']);
            $this->utilisateur('Responsable', 'Vie Estudiantine', 'responsable@enset.ma', 'RESPONSABLE_VIE_ESTUDIANTINE', ['departement' => 'Vie estudiantine']);
            $this->utilisateur('Directeur', 'Vice', 'vicedirecteur@enset.ma', 'VICE_DIRECTEUR', ['departement' => 'Direction']);
            $this->utilisateur('Générale', 'Secrétaire', 'secretaire@enset.ma', 'SECRETAIRE_GENERALE', ['departement' => 'Direction']);
            $parrainRobotique = $this->utilisateur('Bennani', 'Karim', 'parrain.robotique@enset.ma', 'PARRAIN', ['departement' => 'Génie électrique']);
            $parrainTheatre = $this->utilisateur('Fassi', 'Nadia', 'parrain.theatre@enset.ma', 'PARRAIN', ['departement' => 'Lettres et langues']);

            // ---- Étudiants ----
            $sara = $this->utilisateur('Alaoui', 'Sara', 'sara.alaoui@enset.ma', 'ETUDIANT', ['cne' => 'R100001', 'filiere' => 'Génie informatique']);
            $omar = $this->utilisateur('Idrissi', 'Omar', 'omar.idrissi@enset.ma', 'ETUDIANT', ['cne' => 'R100002', 'filiere' => 'Génie électrique']);
            $lina = $this->utilisateur('Tazi', 'Lina', 'lina.tazi@enset.ma', 'ETUDIANT', ['cne' => 'R100003', 'filiere' => 'Génie informatique']);
            $yassine = $this->utilisateur('Amrani', 'Yassine', 'yassine.amrani@enset.ma', 'ETUDIANT', ['cne' => 'R100004', 'filiere' => 'Génie industriel']);
            $imane = $this->utilisateur('Chraibi', 'Imane', 'imane.chraibi@enset.ma', 'ETUDIANT', ['cne' => 'R100005', 'filiere' => 'Génie informatique']);
            $hamza = $this->utilisateur('Berrada', 'Hamza', 'hamza.berrada@enset.ma', 'ETUDIANT', ['cne' => 'R100006', 'filiere' => 'Génie électrique']);

            // ---- Organisations ----
            $ade = $this->organisation('ADE ENSET', 'ADE', null, 'Association des étudiants');
            $robotique = $this->organisation('Club Robotique', 'CLUB', $parrainRobotique, 'Robotique et électronique embarquée');
            $theatre = $this->organisation('Club Théâtre', 'CLUB', $parrainTheatre, 'Théâtre et expression scénique');

            // ---- Mandats : année universitaire en cours et précédente ----
            $annee = (int) now()->format('n') >= 9 ? (int) now()->format('Y') : (int) now()->format('Y') - 1;
            $courant = [($annee).'-09-01', ($annee + 1).'-08-31'];
            $precedent = [($annee - 1).'-09-01', ($annee).'-08-31'];

            $mRobotiquePrec = $this->mandat($robotique, ...$precedent);
            $mRobotique = $this->mandat($robotique, ...$courant);
            $mTheatre = $this->mandat($theatre, ...$courant);
            $mAde = $this->mandat($ade, ...$courant);

            // ---- Bureaux ----
            $this->occupation($omar, $mRobotiquePrec, 'Président', $precedent[0]);
            $this->occupation($sara, $mRobotiquePrec, 'Trésorier', $precedent[0]);
            $this->occupation($sara, $mRobotique, 'Président', $courant[0]);
            $this->occupation($omar, $mRobotique, 'Vice-président', $courant[0]);
            $this->occupation($lina, $mRobotique, 'Trésorier', $courant[0]);
            $this->occupation($yassine, $mTheatre, 'Président', $courant[0]);
            $this->occupation($imane, $mTheatre, 'Secrétaire', $courant[0]);
            $this->occupation($hamza, $mAde, 'Président', $courant[0]);

            // ---- Une activité soumise, avec une demande de salle ----
            $titre = 'Journée portes ouvertes Robotique';
            if (! DB::table('activites')->where('titre', $titre)->exists()) {
                $idActivite = DB::table('activites')->insertGetId([
                    'id_mandat' => $mRobotique,
                    'titre' => $titre,
                    'description' => 'Démonstrations de robots et ateliers d\'initiation.',
                    'objectif' => 'Faire connaître le club et recruter de nouveaux étudiants.',
                    'date_debut' => ($annee + 1).'-01-20 09:00:00',
                    'date_fin' => ($annee + 1).'-01-20 17:00:00',
                    'nb_participants_prevus' => 100,
                    'budget' => 3000,
                    'statut' => 'BROUILLON',
                ], 'id_activite');

                // Dépôt par la présidente : le trigger vérifie que Sara est bien présidente.
                DB::table('activites')->where('id_activite', $idActivite)
                    ->update(['statut' => 'SOUMISE', 'id_deposant' => $sara]);

                DB::table('reservations')->insert([
                    'id_activite' => $idActivite,
                    'id_salle' => DB::table('salles')->where('nom', 'Amphi B')->value('id_salle'),
                    'date_utilisation' => ($annee + 1).'-01-20',
                    'heure_debut' => '09:00', 'heure_fin' => '17:00',
                    'statut' => 'EN_ATTENTE',
                ]);
            }

            // ---- Une activité en brouillon pour le club Théâtre ----
            $titre2 = 'Soirée théâtre de fin de semestre';
            if (! DB::table('activites')->where('titre', $titre2)->exists()) {
                DB::table('activites')->insert([
                    'id_mandat' => $mTheatre,
                    'titre' => $titre2,
                    'description' => 'Représentation des pièces préparées pendant le semestre.',
                    'date_debut' => ($annee + 1).'-02-12 18:00:00',
                    'date_fin' => ($annee + 1).'-02-12 21:00:00',
                    'nb_participants_prevus' => 70,
                    'budget' => 1500,
                    'statut' => 'BROUILLON',
                ]);
            }
        });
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
            'id_etudiant' => $etudiant, 'id_mandat' => $mandat,
            'id_fonction' => $idFonction, 'date_debut' => $debut,
        ])->exists();
        if (! $existe) {
            DB::table('occupations')->insert([
                'id_etudiant' => $etudiant, 'id_mandat' => $mandat,
                'id_fonction' => $idFonction, 'date_debut' => $debut, 'date_fin' => null,
            ]);
        }
    }
}
