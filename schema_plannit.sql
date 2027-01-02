-- =========================================================================
-- Script SQL de création de la base de données Plannit (ENSET Mohammedia)
-- SGBDR : PostgreSQL 17
-- 15 tables métier + contraintes d'intégrité (PK, FK, CHECK, UNIQUE, EXCLUDE)
-- =========================================================================

CREATE EXTENSION IF NOT EXISTS btree_gist;

-- -------------------------------------------------------------------------
-- 1. Utilisateurs, rôles et spécialisation (ETUDIANT / PERSONNEL)
-- -------------------------------------------------------------------------

CREATE TABLE roles (
    id_role BIGSERIAL PRIMARY KEY,
    libelle VARCHAR(255) NOT NULL UNIQUE
);

CREATE TABLE utilisateurs (
    id_utilisateur BIGSERIAL PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    photo VARCHAR(255),
    telephone VARCHAR(255),
    actif BOOLEAN NOT NULL DEFAULT TRUE,
    id_role BIGINT NOT NULL REFERENCES roles(id_role),
    remember_token VARCHAR(100),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

CREATE TABLE etudiants (
    id_utilisateur BIGINT PRIMARY KEY REFERENCES utilisateurs(id_utilisateur) ON DELETE CASCADE,
    cne VARCHAR(255) NOT NULL UNIQUE,
    filiere VARCHAR(255) NOT NULL
);

CREATE TABLE personnels (
    id_utilisateur BIGINT PRIMARY KEY REFERENCES utilisateurs(id_utilisateur) ON DELETE CASCADE,
    departement VARCHAR(255)
);

-- -------------------------------------------------------------------------
-- 2. Organisations (Clubs & ADE), fonctions, mandats et bureaux
-- -------------------------------------------------------------------------

CREATE TABLE organisations (
    id_organisation BIGSERIAL PRIMARY KEY,
    nom VARCHAR(255) NOT NULL UNIQUE,
    type_organisation VARCHAR(255) NOT NULL,
    description TEXT,
    logo VARCHAR(255),
    date_creation DATE,
    actif BOOLEAN NOT NULL DEFAULT TRUE,
    id_parrain BIGINT UNIQUE REFERENCES personnels(id_utilisateur),
    CONSTRAINT chk_type_organisation CHECK (type_organisation IN ('CLUB', 'ADE')),
    CONSTRAINT chk_parrain_selon_type CHECK ((type_organisation = 'CLUB') = (id_parrain IS NOT NULL))
);

CREATE UNIQUE INDEX une_seule_ade
    ON organisations (type_organisation)
    WHERE type_organisation = 'ADE';

CREATE TABLE fonctions (
    id_fonction BIGSERIAL PRIMARY KEY,
    libelle VARCHAR(255) NOT NULL UNIQUE
);

CREATE TABLE mandats (
    id_mandat BIGSERIAL PRIMARY KEY,
    id_organisation BIGINT NOT NULL REFERENCES organisations(id_organisation),
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    CONSTRAINT chk_mandat_dates CHECK (date_fin > date_debut),
    CONSTRAINT mandats_sans_chevauchement
        EXCLUDE USING gist (
            id_organisation WITH =,
            daterange(date_debut, date_fin, '[]') WITH &&
        )
);

CREATE TABLE occupations (
    id_etudiant BIGINT NOT NULL REFERENCES etudiants(id_utilisateur),
    id_mandat BIGINT NOT NULL REFERENCES mandats(id_mandat),
    id_fonction BIGINT NOT NULL REFERENCES fonctions(id_fonction),
    date_debut DATE NOT NULL,
    date_fin DATE,
    PRIMARY KEY (id_etudiant, id_mandat, id_fonction, date_debut)
);

-- -------------------------------------------------------------------------
-- 3. Activités, décisions de validation, salles, réservations et bilans
-- -------------------------------------------------------------------------

CREATE TABLE activites (
    id_activite BIGSERIAL PRIMARY KEY,
    id_mandat BIGINT NOT NULL REFERENCES mandats(id_mandat),
    id_deposant BIGINT REFERENCES etudiants(id_utilisateur),
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    objectif TEXT,
    date_debut TIMESTAMP NOT NULL,
    date_fin TIMESTAMP NOT NULL,
    nb_participants_prevus INTEGER NOT NULL DEFAULT 0 CHECK (nb_participants_prevus >= 0),
    budget NUMERIC(10, 2) NOT NULL DEFAULT 0,
    statut VARCHAR(255) NOT NULL DEFAULT 'BROUILLON',
    affiche VARCHAR(255),
    date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_depot TIMESTAMP,
    CONSTRAINT chk_activite_dates CHECK (date_fin >= date_debut),
    CONSTRAINT chk_activite_statut CHECK (statut IN (
        'BROUILLON', 'SOUMISE', 'VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE',
        'VALIDEE', 'REFUSEE', 'REALISEE', 'ARCHIVEE'
    ))
);

CREATE TABLE decisions (
    id_decision BIGSERIAL PRIMARY KEY,
    id_activite BIGINT NOT NULL REFERENCES activites(id_activite) ON DELETE CASCADE,
    id_personnel BIGINT NOT NULL REFERENCES personnels(id_utilisateur),
    etape VARCHAR(255) NOT NULL,
    resultat VARCHAR(255) NOT NULL,
    motif TEXT,
    date_decision TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (id_activite, etape),
    CONSTRAINT chk_etape CHECK (etape IN ('PARRAIN', 'RESPONSABLE', 'VICE_DIRECTEUR', 'SECRETAIRE_GENERALE')),
    CONSTRAINT chk_resultat CHECK (resultat IN ('VALIDEE', 'REFUSEE')),
    CONSTRAINT motif_si_refus CHECK (resultat <> 'REFUSEE' OR (motif IS NOT NULL AND length(trim(motif)) > 0))
);

CREATE TABLE salles (
    id_salle BIGSERIAL PRIMARY KEY,
    nom VARCHAR(255) NOT NULL UNIQUE,
    type_salle VARCHAR(255) NOT NULL,
    capacite INTEGER NOT NULL CHECK (capacite >= 0),
    localisation VARCHAR(255),
    equipements TEXT,
    actif BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE reservations (
    id_reservation BIGSERIAL PRIMARY KEY,
    id_activite BIGINT NOT NULL REFERENCES activites(id_activite) ON DELETE CASCADE,
    id_salle BIGINT NOT NULL REFERENCES salles(id_salle),
    id_confirmeur BIGINT REFERENCES personnels(id_utilisateur),
    date_utilisation DATE NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    statut VARCHAR(255) NOT NULL DEFAULT 'EN_ATTENTE',
    CONSTRAINT chk_reservation_heures CHECK (heure_fin > heure_debut),
    CONSTRAINT chk_reservation_statut CHECK (statut IN ('EN_ATTENTE', 'CONFIRMEE', 'REFUSEE')),
    CONSTRAINT pas_de_conflit_salle
        EXCLUDE USING gist (
            id_salle WITH =,
            tsrange(date_utilisation + heure_debut, date_utilisation + heure_fin) WITH &&
        ) WHERE (statut = 'CONFIRMEE')
);

CREATE TABLE bilans (
    id_bilan BIGSERIAL PRIMARY KEY,
    id_activite BIGINT NOT NULL UNIQUE REFERENCES activites(id_activite) ON DELETE CASCADE,
    nb_participants_reels INTEGER NOT NULL CHECK (nb_participants_reels >= 0),
    nb_prix INTEGER NOT NULL DEFAULT 0 CHECK (nb_prix >= 0),
    resume TEXT,
    difficultes TEXT,
    date_bilan DATE,
    liens_medias TEXT
);

-- -------------------------------------------------------------------------
-- 4. Notifications et historique automatique
-- -------------------------------------------------------------------------

CREATE TABLE notifications (
    id_notification BIGSERIAL PRIMARY KEY,
    id_destinataire BIGINT NOT NULL REFERENCES utilisateurs(id_utilisateur) ON DELETE CASCADE,
    id_activite BIGINT REFERENCES activites(id_activite) ON DELETE CASCADE,
    message TEXT NOT NULL,
    lue BOOLEAN NOT NULL DEFAULT FALSE,
    date_envoi TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE historiques (
    id_historique BIGSERIAL PRIMARY KEY,
    id_activite BIGINT NOT NULL REFERENCES activites(id_activite) ON DELETE CASCADE,
    id_utilisateur BIGINT REFERENCES utilisateurs(id_utilisateur),
    action VARCHAR(255) NOT NULL,
    ancien_statut VARCHAR(255),
    nouveau_statut VARCHAR(255),
    date_action TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
