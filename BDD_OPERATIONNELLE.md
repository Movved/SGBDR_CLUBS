# Base de données opérationnelle — Plannit (ENSET Mohammedia)

- **SGBDR :** PostgreSQL 17 (`postgres:17-alpine`)
- **Extension activée :** `btree_gist` (pour les contraintes d'exclusion temporelles `EXCLUDE USING gist`)
- **Nombre de tables métier :** 15 tables (migrations dans `src/database/migrations/`)

---

## 1. Schéma relationnel (ER)

```mermaid
erDiagram
    ROLES ||--o{ UTILISATEURS : "attribue"
    UTILISATEURS ||--o| ETUDIANTS : "specialise (XT)"
    UTILISATEURS ||--o| PERSONNELS : "specialise (XT)"
    PERSONNELS ||--o| ORGANISATIONS : "parraine (0,1)"
    ORGANISATIONS ||--o{ MANDATS : "possede"
    ETUDIANTS ||--o{ OCCUPATIONS : "occupe"
    MANDATS ||--o{ OCCUPATIONS : "compose"
    FONCTIONS ||--o{ OCCUPATIONS : "definit"
    MANDATS ||--o{ ACTIVITES : "propose"
    ETUDIANTS ||--o{ ACTIVITES : "depose"
    ACTIVITES ||--o{ DECISIONS : "fait_objet"
    PERSONNELS ||--o{ DECISIONS : "prend"
    ACTIVITES ||--o{ RESERVATIONS : "necessite"
    SALLES ||--o{ RESERVATIONS : "reserve"
    PERSONNELS ||--o{ RESERVATIONS : "confirme"
    ACTIVITES ||--o| BILANS : "a_bilan"
    UTILISATEURS ||--o{ NOTIFICATIONS : "recoit"
    ACTIVITES ||--o{ NOTIFICATIONS : "concerne"
    ACTIVITES ||--o{ HISTORIQUES : "trace"
    UTILISATEURS ||--o{ HISTORIQUES : "agit"
```

---

## 2. Les 15 tables opérationnelles

### A. Utilisateurs, rôles et héritage exclusif/total (`XT`)

| Table | Clé primaire (PK) | Clés étrangères (FK) | Colonnes & contraintes principales |
|---|---|---|---|
| **`roles`** | `id_role` | — | `libelle` (`UNIQUE` : `ADMINISTRATEUR`, `RESPONSABLE_VIE_ESTUDIANTINE`, `VICE_DIRECTEUR`, `SECRETAIRE_GENERALE`, `PARRAIN`, `ETUDIANT`) |
| **`utilisateurs`** | `id_utilisateur` | `id_role` → `roles(id_role)` | `nom`, `prenom`, `email` (`UNIQUE`), `password`, `photo`, `telephone`, `actif` (`DEFAULT true`), `remember_token`, `created_at`, `updated_at` |
| **`etudiants`** | `id_utilisateur` | `id_utilisateur` → `utilisateurs(id_utilisateur)` `CASCADE` | `cne` (`UNIQUE`), `filiere` |
| **`personnels`** | `id_utilisateur` | `id_utilisateur` → `utilisateurs(id_utilisateur)` `CASCADE` | `departement` (`NULLABLE`) |

### B. Organisations, mandats et bureaux

| Table | Clé primaire (PK) | Clés étrangères (FK) | Colonnes & contraintes principales |
|---|---|---|---|
| **`organisations`** | `id_organisation` | `id_parrain` (`UNIQUE`, `NULLABLE`) → `personnels(id_utilisateur)` | `nom` (`UNIQUE`), `type_organisation` (`CHECK IN ('CLUB','ADE')`), `description`, `logo`, `date_creation`, `actif` (`DEFAULT true`). Contraintes `chk_parrain_selon_type` et index unique partiel `une_seule_ade`. |
| **`fonctions`** | `id_fonction` | — | `libelle` (`UNIQUE` : `Président`, `Vice-président`, `Secrétaire`, `Trésorier`) |
| **`mandats`** | `id_mandat` | `id_organisation` → `organisations(id_organisation)` | `date_debut`, `date_fin` (`CHECK date_fin > date_debut`), `EXCLUDE USING gist` `mandats_sans_chevauchement` |
| **`occupations`** | `(id_etudiant, id_mandat, id_fonction, date_debut)` | `id_etudiant` → `etudiants(id_utilisateur)`, `id_mandat` → `mandats(id_mandat)`, `id_fonction` → `fonctions(id_fonction)` | `date_debut`, `date_fin` (`NULLABLE`). Table associative de la ternaire `OCCUPER`. |

### C. Activités, validations, salles et bilans

| Table | Clé primaire (PK) | Clés étrangères (FK) | Colonnes & contraintes principales |
|---|---|---|---|
| **`activites`** | `id_activite` | `id_mandat` → `mandats(id_mandat)`, `id_deposant` (`NULLABLE`) → `etudiants(id_utilisateur)` | `titre`, `description`, `objectif`, `date_debut`, `date_fin` (`CHECK date_fin >= date_debut`), `nb_participants_prevus`, `budget`, `statut` (`BROUILLON`, `SOUMISE`, `VALIDEE_PARRAIN`, `VALIDEE_RESPONSABLE`, `VALIDEE`, `REFUSEE`, `REALISEE`, `ARCHIVEE`), `affiche`, `date_creation`, `date_depot` |
| **`decisions`** | `id_decision` | `id_activite` → `activites(id_activite)` `CASCADE`, `id_personnel` → `personnels(id_utilisateur)` | `etape` (`PARRAIN`, `RESPONSABLE`, `VICE_DIRECTEUR`, `SECRETAIRE_GENERALE`), `resultat` (`VALIDEE`, `REFUSEE`), `motif` (obligatoire si `REFUSEE`), `date_decision`, `UNIQUE(id_activite, etape)` |
| **`salles`** | `id_salle` | — | `nom` (`UNIQUE`), `type_salle`, `capacite`, `localisation`, `equipements`, `actif` (`DEFAULT true`) |
| **`reservations`** | `id_reservation` | `id_activite` → `activites(id_activite)` `CASCADE`, `id_salle` → `salles(id_salle)`, `id_confirmeur` (`NULLABLE`) → `personnels(id_utilisateur)` | `date_utilisation`, `heure_debut`, `heure_fin` (`CHECK heure_fin > heure_debut`), `statut` (`EN_ATTENTE`, `CONFIRMEE`, `REFUSEE`), `EXCLUDE USING gist` `pas_de_conflit_salle` (`WHERE statut = 'CONFIRMEE'`) |
| **`bilans`** | `id_bilan` | `id_activite` (`UNIQUE`) → `activites(id_activite)` `CASCADE` | `nb_participants_reels`, `nb_prix` (`DEFAULT 0`), `resume`, `difficultes`, `date_bilan`, `liens_medias` |

### D. Notifications et historique

| Table | Clé primaire (PK) | Clés étrangères (FK) | Colonnes & contraintes principales |
|---|---|---|---|
| **`notifications`** | `id_notification` | `id_destinataire` → `utilisateurs(id_utilisateur)` `CASCADE`, `id_activite` (`NULLABLE`) → `activites(id_activite)` `CASCADE` | `message`, `lue` (`DEFAULT false`), `date_envoi` |
| **`historiques`** | `id_historique` | `id_activite` → `activites(id_activite)` `CASCADE`, `id_utilisateur` (`NULLABLE`) → `utilisateurs(id_utilisateur)` | `action` (`CREATION`, `CHANGEMENT_STATUT`), `ancien_statut`, `nouveau_statut`, `date_action` |

---

## 3. Synthèse des relations et cardinalités

| Relation | Tables reliées | Cardinalités | Implémentation |
|---|---|---|---|
| **Avoir rôle** | `roles` — `utilisateurs` | `1,N` / `1,1` | `utilisateurs.id_role` |
| **Héritage XT** | `utilisateurs` — `etudiants` / `personnels` | `1,1` exclusif et total | `id_utilisateur` (PK = FK) + triggers déférés `trg_xt_*` |
| **Parrainer** | `personnels` — `organisations` | `0,1` / `0,1` | `organisations.id_parrain` (`UNIQUE NULLABLE`) |
| **Avoir mandat** | `organisations` — `mandats` | `1,N` / `1,1` | `mandats.id_organisation` |
| **Occuper (Bureau)** | `etudiants` × `mandats` × `fonctions` | Ternaire `N,N,N` | Table associative `occupations` |
| **Proposer** | `mandats` — `activites` | `0,N` / `1,1` | `activites.id_mandat` |
| **Déposer** | `etudiants` — `activites` | `0,N` / `0,1` | `activites.id_deposant` |
| **Faire l'objet / Prendre** | `activites`, `personnels` — `decisions` | `0,N` / `1,1` | `decisions.id_activite`, `decisions.id_personnel` |
| **Nécessiter / Réserver / Confirmer** | `activites`, `salles`, `personnels` — `reservations` | `0,N` / `1,1` (`0,1` confirmeur) | `id_activite`, `id_salle`, `id_confirmeur` |
| **Avoir bilan** | `activites` — `bilans` | `0,1` / `1,1` | `bilans.id_activite` (`UNIQUE`) |
| **Recevoir / Concerner** | `utilisateurs`, `activites` — `notifications` | `0,N` / `1,1` (`0,1` activité) | `id_destinataire`, `id_activite` |
| **Tracer / Agir** | `activites`, `utilisateurs` — `historiques` | `1,N` / `1,1` (`0,1` acteur) | `id_activite`, `id_utilisateur` |

---

## 4. Règles de gestion portées par PostgreSQL

Implémentées dans `src/database/migrations/2026_12_06_110000_create_business_rules_triggers.php` :

| Règle | Description | Mécanisme PostgreSQL |
|---|---|---|
| **XT** | Chaque utilisateur est exclusivement `ETUDIANT` (rôle `ETUDIANT`) ou `PERSONNEL` (autres rôles) | Triggers contrainte déférés `trg_xt_utilisateurs`, `trg_xt_etudiants`, `trg_xt_personnels` |
| **R1** | Un `CLUB` a exactement un parrain (rôle `PARRAIN`), l'`ADE` aucun, une seule `ADE` | `CHECK` + index unique partiel `une_seule_ade` + trigger `trg_verifier_organisation` |
| **R2** | Pas de chevauchement de mandats pour une même organisation (`date_fin > date_debut`) | `CHECK` + contrainte `EXCLUDE USING gist` (`mandats_sans_chevauchement`) |
| **R3** | Dates d'occupation incluses dans le mandat, une seule fonction à la fois par étudiant, un seul `Président` actif par mandat | Trigger `trg_verifier_occupation` |
| **R5 / R6** | Seul un mandat d'un `CLUB` propose une activité ; seul son `Président` en exercice peut la déposer (`SOUMISE`) | Trigger `trg_verifier_activite` |
| **R7** | Circuit séquentiel (`PARRAIN` → `RESPONSABLE` → `VICE_DIRECTEUR` + `SECRETAIRE_GENERALE`), motif obligatoire si refus, mise à jour automatique de `activites.statut` | `UNIQUE(id_activite, etape)`, `CHECK motif_si_refus`, triggers `trg_verifier_decision` et `trg_avancer_statut` |
| **R9** | Aucun conflit horaire de salle confirmée ; capacité de la salle ≥ `nb_participants_prevus` | `EXCLUDE USING gist` (`pas_de_conflit_salle`) + trigger `trg_verifier_reservation` |
| **R10** | Confirmation de salle réservée à `VICE_DIRECTEUR` ou `SECRETAIRE_GENERALE` après accord Parrain + Responsable ; une activité `VALIDEE` exige au moins une réservation `CONFIRMEE` | Triggers `trg_verifier_reservation` et `trg_avancer_statut` |
| **R11** | Dépôt de bilan autorisé uniquement pour une activité validée et terminée (`date_fin <= now()`) | Trigger `trg_verifier_bilan` |
| **R12** | Journalisation automatique de toute création ou changement de statut d'activité (avec l'utilisateur transmis via `app.user_id`) | Trigger `trg_historique_activite` + middleware `SetDbUser` |
