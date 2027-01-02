--
-- PostgreSQL database dump
--

\restrict za2ebfxwbn2gPTcCo1K5CvgWSF5iIGt6Q8bFfw09NGDsPl62gZE2TxlkH0l2OqB

-- Dumped from database version 17.12
-- Dumped by pg_dump version 19.0

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

ALTER TABLE IF EXISTS ONLY public.utilisateurs DROP CONSTRAINT IF EXISTS utilisateurs_id_role_foreign;
ALTER TABLE IF EXISTS ONLY public.reservations DROP CONSTRAINT IF EXISTS reservations_id_salle_foreign;
ALTER TABLE IF EXISTS ONLY public.reservations DROP CONSTRAINT IF EXISTS reservations_id_confirmeur_foreign;
ALTER TABLE IF EXISTS ONLY public.reservations DROP CONSTRAINT IF EXISTS reservations_id_activite_foreign;
ALTER TABLE IF EXISTS ONLY public.personnels DROP CONSTRAINT IF EXISTS personnels_id_utilisateur_foreign;
ALTER TABLE IF EXISTS ONLY public.organisations DROP CONSTRAINT IF EXISTS organisations_id_parrain_foreign;
ALTER TABLE IF EXISTS ONLY public.occupations DROP CONSTRAINT IF EXISTS occupations_id_mandat_foreign;
ALTER TABLE IF EXISTS ONLY public.occupations DROP CONSTRAINT IF EXISTS occupations_id_fonction_foreign;
ALTER TABLE IF EXISTS ONLY public.occupations DROP CONSTRAINT IF EXISTS occupations_id_etudiant_foreign;
ALTER TABLE IF EXISTS ONLY public.notifications DROP CONSTRAINT IF EXISTS notifications_id_destinataire_foreign;
ALTER TABLE IF EXISTS ONLY public.notifications DROP CONSTRAINT IF EXISTS notifications_id_activite_foreign;
ALTER TABLE IF EXISTS ONLY public.mandats DROP CONSTRAINT IF EXISTS mandats_id_organisation_foreign;
ALTER TABLE IF EXISTS ONLY public.historiques DROP CONSTRAINT IF EXISTS historiques_id_utilisateur_foreign;
ALTER TABLE IF EXISTS ONLY public.historiques DROP CONSTRAINT IF EXISTS historiques_id_activite_foreign;
ALTER TABLE IF EXISTS ONLY public.etudiants DROP CONSTRAINT IF EXISTS etudiants_id_utilisateur_foreign;
ALTER TABLE IF EXISTS ONLY public.decisions DROP CONSTRAINT IF EXISTS decisions_id_personnel_foreign;
ALTER TABLE IF EXISTS ONLY public.decisions DROP CONSTRAINT IF EXISTS decisions_id_activite_foreign;
ALTER TABLE IF EXISTS ONLY public.bilans DROP CONSTRAINT IF EXISTS bilans_id_activite_foreign;
ALTER TABLE IF EXISTS ONLY public.activites DROP CONSTRAINT IF EXISTS activites_id_mandat_foreign;
ALTER TABLE IF EXISTS ONLY public.activites DROP CONSTRAINT IF EXISTS activites_id_deposant_foreign;
DROP TRIGGER IF EXISTS trg_xt_utilisateurs ON public.utilisateurs;
DROP TRIGGER IF EXISTS trg_xt_personnels ON public.personnels;
DROP TRIGGER IF EXISTS trg_xt_etudiants ON public.etudiants;
DROP TRIGGER IF EXISTS trg_verifier_reservation ON public.reservations;
DROP TRIGGER IF EXISTS trg_verifier_organisation ON public.organisations;
DROP TRIGGER IF EXISTS trg_verifier_occupation ON public.occupations;
DROP TRIGGER IF EXISTS trg_verifier_decision ON public.decisions;
DROP TRIGGER IF EXISTS trg_verifier_bilan ON public.bilans;
DROP TRIGGER IF EXISTS trg_verifier_activite ON public.activites;
DROP TRIGGER IF EXISTS trg_historique_activite ON public.activites;
DROP TRIGGER IF EXISTS trg_avancer_statut ON public.decisions;
DROP INDEX IF EXISTS public.une_seule_ade;
DROP INDEX IF EXISTS public.jobs_queue_index;
DROP INDEX IF EXISTS public.failed_jobs_connection_queue_failed_at_index;
DROP INDEX IF EXISTS public.cache_locks_expiration_index;
DROP INDEX IF EXISTS public.cache_expiration_index;
ALTER TABLE IF EXISTS ONLY public.utilisateurs DROP CONSTRAINT IF EXISTS utilisateurs_pkey;
ALTER TABLE IF EXISTS ONLY public.utilisateurs DROP CONSTRAINT IF EXISTS utilisateurs_email_unique;
ALTER TABLE IF EXISTS ONLY public.salles DROP CONSTRAINT IF EXISTS salles_pkey;
ALTER TABLE IF EXISTS ONLY public.salles DROP CONSTRAINT IF EXISTS salles_nom_unique;
ALTER TABLE IF EXISTS ONLY public.roles DROP CONSTRAINT IF EXISTS roles_pkey;
ALTER TABLE IF EXISTS ONLY public.roles DROP CONSTRAINT IF EXISTS roles_libelle_unique;
ALTER TABLE IF EXISTS ONLY public.reservations DROP CONSTRAINT IF EXISTS reservations_pkey;
ALTER TABLE IF EXISTS ONLY public.personnels DROP CONSTRAINT IF EXISTS personnels_pkey;
ALTER TABLE IF EXISTS ONLY public.reservations DROP CONSTRAINT IF EXISTS pas_de_conflit_salle;
ALTER TABLE IF EXISTS ONLY public.organisations DROP CONSTRAINT IF EXISTS organisations_pkey;
ALTER TABLE IF EXISTS ONLY public.organisations DROP CONSTRAINT IF EXISTS organisations_nom_unique;
ALTER TABLE IF EXISTS ONLY public.organisations DROP CONSTRAINT IF EXISTS organisations_id_parrain_unique;
ALTER TABLE IF EXISTS ONLY public.occupations DROP CONSTRAINT IF EXISTS occupations_pkey;
ALTER TABLE IF EXISTS ONLY public.notifications DROP CONSTRAINT IF EXISTS notifications_pkey;
ALTER TABLE IF EXISTS ONLY public.migrations DROP CONSTRAINT IF EXISTS migrations_pkey;
ALTER TABLE IF EXISTS ONLY public.mandats DROP CONSTRAINT IF EXISTS mandats_sans_chevauchement;
ALTER TABLE IF EXISTS ONLY public.mandats DROP CONSTRAINT IF EXISTS mandats_pkey;
ALTER TABLE IF EXISTS ONLY public.jobs DROP CONSTRAINT IF EXISTS jobs_pkey;
ALTER TABLE IF EXISTS ONLY public.job_batches DROP CONSTRAINT IF EXISTS job_batches_pkey;
ALTER TABLE IF EXISTS ONLY public.historiques DROP CONSTRAINT IF EXISTS historiques_pkey;
ALTER TABLE IF EXISTS ONLY public.fonctions DROP CONSTRAINT IF EXISTS fonctions_pkey;
ALTER TABLE IF EXISTS ONLY public.fonctions DROP CONSTRAINT IF EXISTS fonctions_libelle_unique;
ALTER TABLE IF EXISTS ONLY public.failed_jobs DROP CONSTRAINT IF EXISTS failed_jobs_uuid_unique;
ALTER TABLE IF EXISTS ONLY public.failed_jobs DROP CONSTRAINT IF EXISTS failed_jobs_pkey;
ALTER TABLE IF EXISTS ONLY public.etudiants DROP CONSTRAINT IF EXISTS etudiants_pkey;
ALTER TABLE IF EXISTS ONLY public.etudiants DROP CONSTRAINT IF EXISTS etudiants_cne_unique;
ALTER TABLE IF EXISTS ONLY public.decisions DROP CONSTRAINT IF EXISTS decisions_pkey;
ALTER TABLE IF EXISTS ONLY public.decisions DROP CONSTRAINT IF EXISTS decisions_id_activite_etape_unique;
ALTER TABLE IF EXISTS ONLY public.cache DROP CONSTRAINT IF EXISTS cache_pkey;
ALTER TABLE IF EXISTS ONLY public.cache_locks DROP CONSTRAINT IF EXISTS cache_locks_pkey;
ALTER TABLE IF EXISTS ONLY public.bilans DROP CONSTRAINT IF EXISTS bilans_pkey;
ALTER TABLE IF EXISTS ONLY public.bilans DROP CONSTRAINT IF EXISTS bilans_id_activite_unique;
ALTER TABLE IF EXISTS ONLY public.activites DROP CONSTRAINT IF EXISTS activites_pkey;
ALTER TABLE IF EXISTS public.utilisateurs ALTER COLUMN id_utilisateur DROP DEFAULT;
ALTER TABLE IF EXISTS public.salles ALTER COLUMN id_salle DROP DEFAULT;
ALTER TABLE IF EXISTS public.roles ALTER COLUMN id_role DROP DEFAULT;
ALTER TABLE IF EXISTS public.reservations ALTER COLUMN id_reservation DROP DEFAULT;
ALTER TABLE IF EXISTS public.organisations ALTER COLUMN id_organisation DROP DEFAULT;
ALTER TABLE IF EXISTS public.notifications ALTER COLUMN id_notification DROP DEFAULT;
ALTER TABLE IF EXISTS public.migrations ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.mandats ALTER COLUMN id_mandat DROP DEFAULT;
ALTER TABLE IF EXISTS public.jobs ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.historiques ALTER COLUMN id_historique DROP DEFAULT;
ALTER TABLE IF EXISTS public.fonctions ALTER COLUMN id_fonction DROP DEFAULT;
ALTER TABLE IF EXISTS public.failed_jobs ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.decisions ALTER COLUMN id_decision DROP DEFAULT;
ALTER TABLE IF EXISTS public.bilans ALTER COLUMN id_bilan DROP DEFAULT;
ALTER TABLE IF EXISTS public.activites ALTER COLUMN id_activite DROP DEFAULT;
DROP SEQUENCE IF EXISTS public.utilisateurs_id_utilisateur_seq;
DROP TABLE IF EXISTS public.utilisateurs;
DROP SEQUENCE IF EXISTS public.salles_id_salle_seq;
DROP TABLE IF EXISTS public.salles;
DROP SEQUENCE IF EXISTS public.roles_id_role_seq;
DROP TABLE IF EXISTS public.roles;
DROP SEQUENCE IF EXISTS public.reservations_id_reservation_seq;
DROP TABLE IF EXISTS public.reservations;
DROP TABLE IF EXISTS public.personnels;
DROP SEQUENCE IF EXISTS public.organisations_id_organisation_seq;
DROP TABLE IF EXISTS public.organisations;
DROP TABLE IF EXISTS public.occupations;
DROP SEQUENCE IF EXISTS public.notifications_id_notification_seq;
DROP TABLE IF EXISTS public.notifications;
DROP SEQUENCE IF EXISTS public.migrations_id_seq;
DROP TABLE IF EXISTS public.migrations;
DROP SEQUENCE IF EXISTS public.mandats_id_mandat_seq;
DROP TABLE IF EXISTS public.mandats;
DROP SEQUENCE IF EXISTS public.jobs_id_seq;
DROP TABLE IF EXISTS public.jobs;
DROP TABLE IF EXISTS public.job_batches;
DROP SEQUENCE IF EXISTS public.historiques_id_historique_seq;
DROP TABLE IF EXISTS public.historiques;
DROP SEQUENCE IF EXISTS public.fonctions_id_fonction_seq;
DROP TABLE IF EXISTS public.fonctions;
DROP SEQUENCE IF EXISTS public.failed_jobs_id_seq;
DROP TABLE IF EXISTS public.failed_jobs;
DROP TABLE IF EXISTS public.etudiants;
DROP SEQUENCE IF EXISTS public.decisions_id_decision_seq;
DROP TABLE IF EXISTS public.decisions;
DROP TABLE IF EXISTS public.cache_locks;
DROP TABLE IF EXISTS public.cache;
DROP SEQUENCE IF EXISTS public.bilans_id_bilan_seq;
DROP TABLE IF EXISTS public.bilans;
DROP SEQUENCE IF EXISTS public.activites_id_activite_seq;
DROP TABLE IF EXISTS public.activites;
DROP FUNCTION IF EXISTS public.fn_xt_utilisateur();
DROP FUNCTION IF EXISTS public.fn_verifier_reservation();
DROP FUNCTION IF EXISTS public.fn_verifier_organisation();
DROP FUNCTION IF EXISTS public.fn_verifier_occupation();
DROP FUNCTION IF EXISTS public.fn_verifier_decision();
DROP FUNCTION IF EXISTS public.fn_verifier_bilan();
DROP FUNCTION IF EXISTS public.fn_verifier_activite();
DROP FUNCTION IF EXISTS public.fn_historique_activite();
DROP FUNCTION IF EXISTS public.fn_avancer_statut();
DROP EXTENSION IF EXISTS btree_gist;
--
-- Name: btree_gist; Type: EXTENSION; Schema: -; Owner: -
--

CREATE EXTENSION IF NOT EXISTS btree_gist WITH SCHEMA public;


--
-- Name: EXTENSION btree_gist; Type: COMMENT; Schema: -; Owner: -
--

COMMENT ON EXTENSION btree_gist IS 'support for indexing common datatypes in GiST';


--
-- Name: fn_avancer_statut(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_avancer_statut() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
DECLARE
    v_nouveau text; v_nb int;
BEGIN
    IF NEW.resultat = 'REFUSEE' THEN
        v_nouveau := 'REFUSEE';
    ELSIF NEW.etape = 'PARRAIN' THEN
        v_nouveau := 'VALIDEE_PARRAIN';
    ELSIF NEW.etape = 'RESPONSABLE' THEN
        v_nouveau := 'VALIDEE_RESPONSABLE';
    ELSE
        SELECT count(*) INTO v_nb FROM decisions
        WHERE id_activite = NEW.id_activite
          AND etape IN ('VICE_DIRECTEUR', 'SECRETAIRE_GENERALE')
          AND resultat = 'VALIDEE';
        IF v_nb = 2 THEN
            IF NOT EXISTS (SELECT 1 FROM reservations
                           WHERE id_activite = NEW.id_activite AND statut = 'CONFIRMEE') THEN
                RAISE EXCEPTION 'R10 : une activite validee doit avoir au moins une reservation confirmee';
            END IF;
            v_nouveau := 'VALIDEE';
        END IF;
    END IF;

    IF v_nouveau IS NOT NULL THEN
        UPDATE activites SET statut = v_nouveau WHERE id_activite = NEW.id_activite;
    END IF;
    RETURN NEW;
END;
$$;


--
-- Name: fn_historique_activite(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_historique_activite() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
BEGIN
    IF TG_OP = 'INSERT' THEN
        INSERT INTO historiques (id_activite, id_utilisateur, action, ancien_statut, nouveau_statut)
        VALUES (NEW.id_activite, NULLIF(current_setting('app.user_id', true), '')::bigint,
                'CREATION', NULL, NEW.statut);
    ELSIF NEW.statut IS DISTINCT FROM OLD.statut THEN
        INSERT INTO historiques (id_activite, id_utilisateur, action, ancien_statut, nouveau_statut)
        VALUES (NEW.id_activite, NULLIF(current_setting('app.user_id', true), '')::bigint,
                'CHANGEMENT_STATUT', OLD.statut, NEW.statut);
    END IF;
    RETURN NEW;
END;
$$;


--
-- Name: fn_verifier_activite(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_verifier_activite() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
BEGIN
    IF TG_OP = 'INSERT' THEN
        IF NOT EXISTS (SELECT 1 FROM mandats m JOIN organisations o USING (id_organisation)
                       WHERE m.id_mandat = NEW.id_mandat AND o.type_organisation = 'CLUB') THEN
            RAISE EXCEPTION 'R5 : seul un mandat d un CLUB peut proposer une activite';
        END IF;
    END IF;

    IF NEW.statut = 'SOUMISE' AND (TG_OP = 'INSERT' OR OLD.statut IS DISTINCT FROM 'SOUMISE') THEN
        IF NEW.id_deposant IS NULL OR NOT EXISTS (
            SELECT 1 FROM occupations oc JOIN fonctions f USING (id_fonction)
            WHERE oc.id_mandat = NEW.id_mandat
              AND oc.id_etudiant = NEW.id_deposant
              AND f.libelle = 'Président'
              AND CURRENT_DATE BETWEEN oc.date_debut AND COALESCE(oc.date_fin, DATE '9999-12-31')
        ) THEN
            RAISE EXCEPTION 'R6 : le deposant doit etre le president en exercice du mandat';
        END IF;
        NEW.date_depot := COALESCE(NEW.date_depot, now());
    END IF;
    RETURN NEW;
END;
$$;


--
-- Name: fn_verifier_bilan(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_verifier_bilan() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
DECLARE
    v_statut text; v_fin timestamp;
BEGIN
    SELECT statut, date_fin INTO v_statut, v_fin FROM activites WHERE id_activite = NEW.id_activite;
    IF v_statut NOT IN ('VALIDEE', 'REALISEE', 'ARCHIVEE') OR v_fin > now() THEN
        RAISE EXCEPTION 'R11 : le bilan n est possible que pour une activite validee et terminee';
    END IF;
    RETURN NEW;
END;
$$;


--
-- Name: fn_verifier_decision(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_verifier_decision() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
DECLARE
    v_statut text; v_parrain bigint; v_role text; v_role_attendu text; v_statut_attendu text;
BEGIN
    SELECT a.statut, o.id_parrain INTO v_statut, v_parrain
    FROM activites a
    JOIN mandats m ON m.id_mandat = a.id_mandat
    JOIN organisations o ON o.id_organisation = m.id_organisation
    WHERE a.id_activite = NEW.id_activite;

    SELECT r.libelle INTO v_role
    FROM utilisateurs u JOIN roles r ON r.id_role = u.id_role
    WHERE u.id_utilisateur = NEW.id_personnel;

    v_role_attendu := CASE NEW.etape
        WHEN 'PARRAIN' THEN 'PARRAIN'
        WHEN 'RESPONSABLE' THEN 'RESPONSABLE_VIE_ESTUDIANTINE'
        ELSE NEW.etape END;
    v_statut_attendu := CASE NEW.etape
        WHEN 'PARRAIN' THEN 'SOUMISE'
        WHEN 'RESPONSABLE' THEN 'VALIDEE_PARRAIN'
        ELSE 'VALIDEE_RESPONSABLE' END;

    IF v_role IS DISTINCT FROM v_role_attendu THEN
        RAISE EXCEPTION 'R7 : l etape % doit etre traitee par le profil %', NEW.etape, v_role_attendu;
    END IF;
    IF NEW.etape = 'PARRAIN' AND v_parrain IS DISTINCT FROM NEW.id_personnel THEN
        RAISE EXCEPTION 'R7 : seul le parrain du club peut decider a l etape PARRAIN';
    END IF;
    IF v_statut IS DISTINCT FROM v_statut_attendu THEN
        RAISE EXCEPTION 'R7 : etape % impossible, statut actuel de l activite : %', NEW.etape, v_statut;
    END IF;
    RETURN NEW;
END;
$$;


--
-- Name: fn_verifier_occupation(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_verifier_occupation() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
DECLARE
    v_debut date; v_fin date; v_fin_occ date; v_libelle text;
BEGIN
    SELECT date_debut, date_fin INTO v_debut, v_fin FROM mandats WHERE id_mandat = NEW.id_mandat;
    v_fin_occ := COALESCE(NEW.date_fin, v_fin);

    IF NEW.date_debut < v_debut OR v_fin_occ > v_fin OR v_fin_occ < NEW.date_debut THEN
        RAISE EXCEPTION 'R3 : les dates doivent etre comprises dans celles du mandat';
    END IF;

    IF EXISTS (
        SELECT 1 FROM occupations o
        WHERE o.id_etudiant = NEW.id_etudiant AND o.id_mandat = NEW.id_mandat
          AND NOT (o.id_fonction = NEW.id_fonction AND o.date_debut = NEW.date_debut)
          AND daterange(o.date_debut, COALESCE(o.date_fin, v_fin), '[]')
              && daterange(NEW.date_debut, v_fin_occ, '[]')
    ) THEN
        RAISE EXCEPTION 'R3 : un etudiant n a qu une fonction a la fois dans un bureau';
    END IF;

    SELECT libelle INTO v_libelle FROM fonctions WHERE id_fonction = NEW.id_fonction;
    IF v_libelle = 'Président' AND EXISTS (
        SELECT 1 FROM occupations o JOIN fonctions f USING (id_fonction)
        WHERE o.id_mandat = NEW.id_mandat AND f.libelle = 'Président'
          AND NOT (o.id_etudiant = NEW.id_etudiant AND o.id_fonction = NEW.id_fonction AND o.date_debut = NEW.date_debut)
          AND daterange(o.date_debut, COALESCE(o.date_fin, v_fin), '[]')
              && daterange(NEW.date_debut, v_fin_occ, '[]')
    ) THEN
        RAISE EXCEPTION 'R3 : un seul president a la fois par mandat';
    END IF;
    RETURN NEW;
END;
$$;


--
-- Name: fn_verifier_organisation(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_verifier_organisation() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
BEGIN
    IF NEW.id_parrain IS NOT NULL AND NOT EXISTS (
        SELECT 1 FROM utilisateurs u JOIN roles r ON r.id_role = u.id_role
        WHERE u.id_utilisateur = NEW.id_parrain AND r.libelle = 'PARRAIN'
    ) THEN
        RAISE EXCEPTION 'R1 : le parrain d un club doit avoir le role PARRAIN';
    END IF;
    RETURN NEW;
END;
$$;


--
-- Name: fn_verifier_reservation(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_verifier_reservation() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
DECLARE
    v_capacite int; v_prevus int; v_statut text; v_role text;
BEGIN
    SELECT s.capacite, a.nb_participants_prevus, a.statut INTO v_capacite, v_prevus, v_statut
    FROM salles s, activites a
    WHERE s.id_salle = NEW.id_salle AND a.id_activite = NEW.id_activite;

    IF v_capacite < v_prevus THEN
        RAISE EXCEPTION 'R9 : capacite de la salle (%) inferieure au nombre de participants prevus (%)',
            v_capacite, v_prevus;
    END IF;

    IF NEW.statut = 'CONFIRMEE' AND (TG_OP = 'INSERT' OR OLD.statut IS DISTINCT FROM 'CONFIRMEE') THEN
        SELECT r.libelle INTO v_role
        FROM utilisateurs u JOIN roles r ON r.id_role = u.id_role
        WHERE u.id_utilisateur = NEW.id_confirmeur;
        IF v_role IS NULL OR v_role NOT IN ('VICE_DIRECTEUR', 'SECRETAIRE_GENERALE') THEN
            RAISE EXCEPTION 'R10 : seul le vice-directeur ou la secretaire generale confirme une reservation';
        END IF;
        IF v_statut NOT IN ('VALIDEE_RESPONSABLE', 'VALIDEE') THEN
            RAISE EXCEPTION 'R10 : la confirmation exige les decisions du parrain et du responsable (statut : %)', v_statut;
        END IF;
    END IF;
    RETURN NEW;
END;
$$;


--
-- Name: fn_xt_utilisateur(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.fn_xt_utilisateur() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
DECLARE
    v_role text; v_etu int; v_per int;
BEGIN
    SELECT r.libelle INTO v_role
    FROM utilisateurs u JOIN roles r ON r.id_role = u.id_role
    WHERE u.id_utilisateur = NEW.id_utilisateur;
    SELECT count(*) INTO v_etu FROM etudiants WHERE id_utilisateur = NEW.id_utilisateur;
    SELECT count(*) INTO v_per FROM personnels WHERE id_utilisateur = NEW.id_utilisateur;

    IF v_etu + v_per <> 1 THEN
        RAISE EXCEPTION 'XT : l utilisateur % doit etre exactement ETUDIANT ou PERSONNEL', NEW.id_utilisateur;
    END IF;
    IF (v_role = 'ETUDIANT' AND v_etu = 0) OR (v_role <> 'ETUDIANT' AND v_per = 0) THEN
        RAISE EXCEPTION 'XT : le role % ne correspond pas a la specialisation de l utilisateur %', v_role, NEW.id_utilisateur;
    END IF;
    RETURN NULL;
END;
$$;


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: activites; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.activites (
    id_activite bigint NOT NULL,
    id_mandat bigint NOT NULL,
    id_deposant bigint,
    titre character varying(255) NOT NULL,
    description text,
    objectif text,
    date_debut timestamp(0) without time zone NOT NULL,
    date_fin timestamp(0) without time zone NOT NULL,
    nb_participants_prevus integer DEFAULT 0 NOT NULL,
    budget numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    statut character varying(255) DEFAULT 'BROUILLON'::character varying NOT NULL,
    affiche character varying(255),
    date_creation timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    date_depot timestamp(0) without time zone,
    CONSTRAINT chk_activite_dates CHECK ((date_fin >= date_debut)),
    CONSTRAINT chk_activite_statut CHECK (((statut)::text = ANY ((ARRAY['BROUILLON'::character varying, 'SOUMISE'::character varying, 'VALIDEE_PARRAIN'::character varying, 'VALIDEE_RESPONSABLE'::character varying, 'VALIDEE'::character varying, 'REFUSEE'::character varying, 'REALISEE'::character varying, 'ARCHIVEE'::character varying])::text[])))
);


--
-- Name: activites_id_activite_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.activites_id_activite_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: activites_id_activite_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.activites_id_activite_seq OWNED BY public.activites.id_activite;


--
-- Name: bilans; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.bilans (
    id_bilan bigint NOT NULL,
    id_activite bigint NOT NULL,
    nb_participants_reels integer NOT NULL,
    nb_prix integer DEFAULT 0 NOT NULL,
    resume text,
    difficultes text,
    date_bilan date,
    liens_medias text
);


--
-- Name: bilans_id_bilan_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.bilans_id_bilan_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: bilans_id_bilan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.bilans_id_bilan_seq OWNED BY public.bilans.id_bilan;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: decisions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.decisions (
    id_decision bigint NOT NULL,
    id_activite bigint NOT NULL,
    id_personnel bigint NOT NULL,
    etape character varying(255) NOT NULL,
    resultat character varying(255) NOT NULL,
    motif text,
    date_decision timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    CONSTRAINT chk_etape CHECK (((etape)::text = ANY ((ARRAY['PARRAIN'::character varying, 'RESPONSABLE'::character varying, 'VICE_DIRECTEUR'::character varying, 'SECRETAIRE_GENERALE'::character varying])::text[]))),
    CONSTRAINT chk_resultat CHECK (((resultat)::text = ANY ((ARRAY['VALIDEE'::character varying, 'REFUSEE'::character varying])::text[]))),
    CONSTRAINT motif_si_refus CHECK ((((resultat)::text <> 'REFUSEE'::text) OR ((motif IS NOT NULL) AND (length(TRIM(BOTH FROM motif)) > 0))))
);


--
-- Name: decisions_id_decision_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.decisions_id_decision_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: decisions_id_decision_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.decisions_id_decision_seq OWNED BY public.decisions.id_decision;


--
-- Name: etudiants; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.etudiants (
    id_utilisateur bigint NOT NULL,
    cne character varying(255) NOT NULL,
    filiere character varying(255) NOT NULL
);


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection character varying(255) NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: fonctions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.fonctions (
    id_fonction bigint NOT NULL,
    libelle character varying(255) NOT NULL
);


--
-- Name: fonctions_id_fonction_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.fonctions_id_fonction_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: fonctions_id_fonction_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.fonctions_id_fonction_seq OWNED BY public.fonctions.id_fonction;


--
-- Name: historiques; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.historiques (
    id_historique bigint NOT NULL,
    id_activite bigint NOT NULL,
    id_utilisateur bigint,
    action character varying(255) NOT NULL,
    ancien_statut character varying(255),
    nouveau_statut character varying(255),
    date_action timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: historiques_id_historique_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.historiques_id_historique_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: historiques_id_historique_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.historiques_id_historique_seq OWNED BY public.historiques.id_historique;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


--
-- Name: jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: mandats; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.mandats (
    id_mandat bigint NOT NULL,
    id_organisation bigint NOT NULL,
    date_debut date NOT NULL,
    date_fin date NOT NULL,
    CONSTRAINT chk_mandat_dates CHECK ((date_fin > date_debut))
);


--
-- Name: mandats_id_mandat_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.mandats_id_mandat_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: mandats_id_mandat_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.mandats_id_mandat_seq OWNED BY public.mandats.id_mandat;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: notifications; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.notifications (
    id_notification bigint NOT NULL,
    id_destinataire bigint NOT NULL,
    id_activite bigint,
    message text NOT NULL,
    lue boolean DEFAULT false NOT NULL,
    date_envoi timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: notifications_id_notification_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.notifications_id_notification_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: notifications_id_notification_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.notifications_id_notification_seq OWNED BY public.notifications.id_notification;


--
-- Name: occupations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.occupations (
    id_etudiant bigint NOT NULL,
    id_mandat bigint NOT NULL,
    id_fonction bigint NOT NULL,
    date_debut date NOT NULL,
    date_fin date
);


--
-- Name: organisations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.organisations (
    id_organisation bigint NOT NULL,
    nom character varying(255) NOT NULL,
    type_organisation character varying(255) NOT NULL,
    description text,
    logo character varying(255),
    date_creation date,
    actif boolean DEFAULT true NOT NULL,
    id_parrain bigint,
    CONSTRAINT chk_parrain_selon_type CHECK ((((type_organisation)::text = 'CLUB'::text) = (id_parrain IS NOT NULL))),
    CONSTRAINT chk_type_organisation CHECK (((type_organisation)::text = ANY ((ARRAY['CLUB'::character varying, 'ADE'::character varying])::text[])))
);


--
-- Name: organisations_id_organisation_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.organisations_id_organisation_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: organisations_id_organisation_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.organisations_id_organisation_seq OWNED BY public.organisations.id_organisation;


--
-- Name: personnels; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.personnels (
    id_utilisateur bigint NOT NULL,
    departement character varying(255)
);


--
-- Name: reservations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.reservations (
    id_reservation bigint NOT NULL,
    id_activite bigint NOT NULL,
    id_salle bigint NOT NULL,
    id_confirmeur bigint,
    date_utilisation date NOT NULL,
    heure_debut time(0) without time zone NOT NULL,
    heure_fin time(0) without time zone NOT NULL,
    statut character varying(255) DEFAULT 'EN_ATTENTE'::character varying NOT NULL,
    CONSTRAINT chk_reservation_heures CHECK ((heure_fin > heure_debut)),
    CONSTRAINT chk_reservation_statut CHECK (((statut)::text = ANY ((ARRAY['EN_ATTENTE'::character varying, 'CONFIRMEE'::character varying, 'REFUSEE'::character varying])::text[])))
);


--
-- Name: reservations_id_reservation_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.reservations_id_reservation_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: reservations_id_reservation_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.reservations_id_reservation_seq OWNED BY public.reservations.id_reservation;


--
-- Name: roles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.roles (
    id_role bigint NOT NULL,
    libelle character varying(255) NOT NULL
);


--
-- Name: roles_id_role_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.roles_id_role_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: roles_id_role_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.roles_id_role_seq OWNED BY public.roles.id_role;


--
-- Name: salles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.salles (
    id_salle bigint NOT NULL,
    nom character varying(255) NOT NULL,
    type_salle character varying(255) NOT NULL,
    capacite integer NOT NULL,
    localisation character varying(255),
    equipements text,
    actif boolean DEFAULT true NOT NULL
);


--
-- Name: salles_id_salle_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.salles_id_salle_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: salles_id_salle_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.salles_id_salle_seq OWNED BY public.salles.id_salle;


--
-- Name: utilisateurs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.utilisateurs (
    id_utilisateur bigint NOT NULL,
    nom character varying(255) NOT NULL,
    prenom character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    password character varying(255) NOT NULL,
    photo character varying(255),
    telephone character varying(255),
    actif boolean DEFAULT true NOT NULL,
    id_role bigint NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: utilisateurs_id_utilisateur_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.utilisateurs_id_utilisateur_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: utilisateurs_id_utilisateur_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.utilisateurs_id_utilisateur_seq OWNED BY public.utilisateurs.id_utilisateur;


--
-- Name: activites id_activite; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.activites ALTER COLUMN id_activite SET DEFAULT nextval('public.activites_id_activite_seq'::regclass);


--
-- Name: bilans id_bilan; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bilans ALTER COLUMN id_bilan SET DEFAULT nextval('public.bilans_id_bilan_seq'::regclass);


--
-- Name: decisions id_decision; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.decisions ALTER COLUMN id_decision SET DEFAULT nextval('public.decisions_id_decision_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: fonctions id_fonction; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fonctions ALTER COLUMN id_fonction SET DEFAULT nextval('public.fonctions_id_fonction_seq'::regclass);


--
-- Name: historiques id_historique; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.historiques ALTER COLUMN id_historique SET DEFAULT nextval('public.historiques_id_historique_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: mandats id_mandat; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mandats ALTER COLUMN id_mandat SET DEFAULT nextval('public.mandats_id_mandat_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: notifications id_notification; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications ALTER COLUMN id_notification SET DEFAULT nextval('public.notifications_id_notification_seq'::regclass);


--
-- Name: organisations id_organisation; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.organisations ALTER COLUMN id_organisation SET DEFAULT nextval('public.organisations_id_organisation_seq'::regclass);


--
-- Name: reservations id_reservation; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reservations ALTER COLUMN id_reservation SET DEFAULT nextval('public.reservations_id_reservation_seq'::regclass);


--
-- Name: roles id_role; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles ALTER COLUMN id_role SET DEFAULT nextval('public.roles_id_role_seq'::regclass);


--
-- Name: salles id_salle; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.salles ALTER COLUMN id_salle SET DEFAULT nextval('public.salles_id_salle_seq'::regclass);


--
-- Name: utilisateurs id_utilisateur; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.utilisateurs ALTER COLUMN id_utilisateur SET DEFAULT nextval('public.utilisateurs_id_utilisateur_seq'::regclass);


--
-- Data for Name: activites; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.activites VALUES (1, 2, 11, 'Big Bang — Kick Off GDG 2026-2027', 'Lancement officiel de la saison GDG on Campus ENSET Mohammedia (« Three Worlds. One Beginning. »).', 'Présenter la vision annuelle, les tracks techniques et accueillir les nouveaux membres.', '2026-11-29 14:00:00', '2026-11-29 18:00:00', 250, 4500.00, 'REALISEE', NULL, '2026-12-29 01:20:09', '2026-12-29 01:20:09');
INSERT INTO public.activites VALUES (2, 2, 11, 'SILICON RALLY — Integration Day Tech Challenge', 'Aventure gamifiée d''intégration combinant cybersécurité, cryptographie et travail d''équipe.', 'Intégrer les nouveaux étudiants de 1re année autour de défis ludiques.', '2026-10-30 09:00:00', '2026-10-30 17:00:00', 150, 3200.00, 'REALISEE', NULL, '2026-12-29 01:20:09', '2026-12-29 01:20:09');
INSERT INTO public.activites VALUES (3, 4, 19, 'AWS Cloud Day & Hands-on Lab', 'Atelier pratique d''architecture serverless, déploiement EC2/S3 et préparation aux certifications AWS.', 'Initier les élèves ingénieurs au Cloud Computing sur AWS.', '2027-01-08 09:30:00', '2027-01-08 16:30:00', 120, 2800.00, 'VALIDEE', NULL, '2026-12-29 01:20:09', '2026-12-29 01:20:09');
INSERT INTO public.activites VALUES (4, 8, 29, 'Tournoi Inter-Filières de Football ENSET', 'Compétition amicale réunissant les équipes des 7 filières du cycle ingénieur.', 'Renforcer la cohésion inter-filières et promouvoir le sport universitaire.', '2027-01-16 14:00:00', '2027-01-16 18:30:00', 90, 1800.00, 'VALIDEE', NULL, '2026-12-29 01:20:09', '2026-12-29 01:20:09');
INSERT INTO public.activites VALUES (5, 2, 11, 'ENSET CHALLENGE 2027 — Hackathon & CTF', 'Compétition nationale de 48h : Hackathon Agentic AI et épreuve Capture The Flag.', 'Positionner l''ENSET Mohammedia comme pôle d''innovation IA et cybersécurité.', '2027-02-02 09:00:00', '2027-02-03 18:00:00', 300, 18000.00, 'VALIDEE_RESPONSABLE', NULL, '2026-12-29 01:20:09', '2026-12-29 01:20:09');
INSERT INTO public.activites VALUES (6, 3, 15, 'N7 GEEKS Coding Bootcamp & Web Workshop', 'Formation pratique full-stack Laravel & Git destinée aux étudiants de 1re et 2e année.', 'Accompagner la montée en compétences en développement web moderne.', '2027-01-20 14:00:00', '2027-01-20 18:00:00', 45, 1200.00, 'VALIDEE_PARRAIN', NULL, '2026-12-29 01:20:09', '2026-12-29 01:20:09');
INSERT INTO public.activites VALUES (7, 6, 23, 'Journée Portes Ouvertes Mécatronique & Robotique', 'Démonstrations de robots autonomes, systèmes embarqués et ateliers d''initiation Arduino/STM32.', 'Faire connaître le club MECHATRONIQUE et présenter les projets industriels.', '2027-01-24 09:00:00', '2027-01-24 17:00:00', 120, 3500.00, 'SOUMISE', NULL, '2026-12-29 01:20:09', '2026-12-29 01:20:09');
INSERT INTO public.activites VALUES (8, 3, 15, 'Nuit du Gaming Non Encadrée', 'Tournoi e-sport nocturne ouvert au campus jusqu''à 3h du matin.', 'Animer la vie associative autour du jeu vidéo.', '2027-01-13 21:00:00', '2027-01-14 03:00:00', 40, 900.00, 'REFUSEE', NULL, '2026-12-29 01:20:09', '2026-12-29 01:20:09');
INSERT INTO public.activites VALUES (9, 2, NULL, 'Engineers in Action — Session Hiver', 'Panel d''échange avec d''anciens membres du Core Team sur les stages PFE et l''insertion professionnelle.', 'Préparer les élèves ingénieurs aux entretiens et stages.', '2027-02-09 15:00:00', '2027-02-09 17:30:00', 110, 1000.00, 'BROUILLON', NULL, '2026-12-29 01:20:09', NULL);
INSERT INTO public.activites VALUES (10, 7, NULL, 'Forum Entrepreneuriat Social ENACTUS', 'Présentation des projets à impact durable et atelier de pitch devant un jury.', 'Sensibiliser les étudiants à l''entrepreneuriat social.', '2027-02-15 10:00:00', '2027-02-15 16:00:00', 100, 2500.00, 'BROUILLON', NULL, '2026-12-29 01:20:09', NULL);


--
-- Data for Name: bilans; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.bilans VALUES (1, 1, 285, 2, 'Forte affluence des étudiants GLSID, II-BDCC et II-CCN. Lancement réussi des équipes Cloud, IA et Mobile.', 'Gestion du flux à l''entrée du Grand Amphi.', '2026-12-01', 'https://gdg.community.dev');
INSERT INTO public.bilans VALUES (2, 2, 162, 3, 'Trois équipes primées sur les épreuves de cryptographie et détection de phishing.', NULL, '2026-11-01', NULL);


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: decisions; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.decisions VALUES (1, 1, 5, 'PARRAIN', 'VALIDEE', 'Activité cohérente avec les objectifs du club.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (2, 1, 2, 'RESPONSABLE', 'VALIDEE', 'Dossier administratif complet et conforme.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (3, 1, 3, 'VICE_DIRECTEUR', 'VALIDEE', 'Accord favorable.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (4, 1, 4, 'SECRETAIRE_GENERALE', 'VALIDEE', 'Salle et logistique validées.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (5, 2, 5, 'PARRAIN', 'VALIDEE', 'Activité cohérente avec les objectifs du club.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (6, 2, 2, 'RESPONSABLE', 'VALIDEE', 'Dossier administratif complet et conforme.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (7, 2, 3, 'VICE_DIRECTEUR', 'VALIDEE', 'Accord favorable.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (8, 2, 4, 'SECRETAIRE_GENERALE', 'VALIDEE', 'Salle et logistique validées.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (9, 3, 7, 'PARRAIN', 'VALIDEE', 'Activité cohérente avec les objectifs du club.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (10, 3, 2, 'RESPONSABLE', 'VALIDEE', 'Dossier administratif complet et conforme.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (11, 3, 3, 'VICE_DIRECTEUR', 'VALIDEE', 'Accord favorable.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (12, 3, 4, 'SECRETAIRE_GENERALE', 'VALIDEE', 'Salle et logistique validées.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (13, 4, 10, 'PARRAIN', 'VALIDEE', 'Activité cohérente avec les objectifs du club.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (14, 4, 2, 'RESPONSABLE', 'VALIDEE', 'Dossier administratif complet et conforme.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (15, 4, 3, 'VICE_DIRECTEUR', 'VALIDEE', 'Accord favorable.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (16, 4, 4, 'SECRETAIRE_GENERALE', 'VALIDEE', 'Salle et logistique validées.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (17, 5, 5, 'PARRAIN', 'VALIDEE', 'Activité cohérente avec les objectifs du club.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (18, 5, 2, 'RESPONSABLE', 'VALIDEE', 'Dossier administratif complet et conforme.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (19, 6, 6, 'PARRAIN', 'VALIDEE', 'Activité cohérente avec les objectifs du club.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (20, 8, 6, 'PARRAIN', 'VALIDEE', 'Activité cohérente avec les objectifs du club.', '2026-12-29 01:20:09');
INSERT INTO public.decisions VALUES (21, 8, 2, 'RESPONSABLE', 'REFUSEE', 'Horaires nocturnes non autorisés sur le campus sans dispositif de sécurité dédié.', '2026-12-29 01:20:09');


--
-- Data for Name: etudiants; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.etudiants VALUES (11, 'G130001', 'GLSID');
INSERT INTO public.etudiants VALUES (13, 'G130003', 'II-BDCC');
INSERT INTO public.etudiants VALUES (14, 'G130004', 'II-CCN');
INSERT INTO public.etudiants VALUES (15, 'G130011', 'GLSID');
INSERT INTO public.etudiants VALUES (16, 'G130012', 'II-BDCC');
INSERT INTO public.etudiants VALUES (18, 'G130014', 'SDIA');
INSERT INTO public.etudiants VALUES (19, 'G130021', 'II-BDCC');
INSERT INTO public.etudiants VALUES (20, 'G130022', 'II-BDCC');
INSERT INTO public.etudiants VALUES (21, 'G130023', 'GLSID');
INSERT INTO public.etudiants VALUES (22, 'G130024', 'II-CCN');
INSERT INTO public.etudiants VALUES (23, 'R100001', 'GECSI');
INSERT INTO public.etudiants VALUES (24, 'R100002', 'GEER');
INSERT INTO public.etudiants VALUES (25, 'R100003', 'GMSI');
INSERT INTO public.etudiants VALUES (26, 'R100004', 'GIL');
INSERT INTO public.etudiants VALUES (27, 'R100005', 'ICMD');
INSERT INTO public.etudiants VALUES (28, 'R100006', 'GECSI');
INSERT INTO public.etudiants VALUES (29, 'G130031', 'GMSI');
INSERT INTO public.etudiants VALUES (30, 'G130032', 'GIL');
INSERT INTO public.etudiants VALUES (17, 'G130013', 'II-BDCC');
INSERT INTO public.etudiants VALUES (12, 'G130002', 'II-BDCC');


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: fonctions; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.fonctions VALUES (1, 'Président');
INSERT INTO public.fonctions VALUES (2, 'Vice-président');
INSERT INTO public.fonctions VALUES (3, 'Secrétaire');
INSERT INTO public.fonctions VALUES (4, 'Trésorier');


--
-- Data for Name: historiques; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.historiques VALUES (1, 1, NULL, 'CREATION', NULL, 'BROUILLON', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (2, 1, NULL, 'CHANGEMENT_STATUT', 'BROUILLON', 'SOUMISE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (3, 1, NULL, 'CHANGEMENT_STATUT', 'SOUMISE', 'VALIDEE_PARRAIN', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (4, 1, NULL, 'CHANGEMENT_STATUT', 'VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (5, 1, NULL, 'CHANGEMENT_STATUT', 'VALIDEE_RESPONSABLE', 'VALIDEE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (6, 1, NULL, 'CHANGEMENT_STATUT', 'VALIDEE', 'REALISEE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (7, 2, NULL, 'CREATION', NULL, 'BROUILLON', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (8, 2, NULL, 'CHANGEMENT_STATUT', 'BROUILLON', 'SOUMISE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (9, 2, NULL, 'CHANGEMENT_STATUT', 'SOUMISE', 'VALIDEE_PARRAIN', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (10, 2, NULL, 'CHANGEMENT_STATUT', 'VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (11, 2, NULL, 'CHANGEMENT_STATUT', 'VALIDEE_RESPONSABLE', 'VALIDEE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (12, 2, NULL, 'CHANGEMENT_STATUT', 'VALIDEE', 'REALISEE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (13, 3, NULL, 'CREATION', NULL, 'BROUILLON', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (14, 3, NULL, 'CHANGEMENT_STATUT', 'BROUILLON', 'SOUMISE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (15, 3, NULL, 'CHANGEMENT_STATUT', 'SOUMISE', 'VALIDEE_PARRAIN', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (16, 3, NULL, 'CHANGEMENT_STATUT', 'VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (17, 3, NULL, 'CHANGEMENT_STATUT', 'VALIDEE_RESPONSABLE', 'VALIDEE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (18, 4, NULL, 'CREATION', NULL, 'BROUILLON', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (19, 4, NULL, 'CHANGEMENT_STATUT', 'BROUILLON', 'SOUMISE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (20, 4, NULL, 'CHANGEMENT_STATUT', 'SOUMISE', 'VALIDEE_PARRAIN', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (21, 4, NULL, 'CHANGEMENT_STATUT', 'VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (22, 4, NULL, 'CHANGEMENT_STATUT', 'VALIDEE_RESPONSABLE', 'VALIDEE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (23, 5, NULL, 'CREATION', NULL, 'BROUILLON', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (24, 5, NULL, 'CHANGEMENT_STATUT', 'BROUILLON', 'SOUMISE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (25, 5, NULL, 'CHANGEMENT_STATUT', 'SOUMISE', 'VALIDEE_PARRAIN', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (26, 5, NULL, 'CHANGEMENT_STATUT', 'VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (27, 6, NULL, 'CREATION', NULL, 'BROUILLON', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (28, 6, NULL, 'CHANGEMENT_STATUT', 'BROUILLON', 'SOUMISE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (29, 6, NULL, 'CHANGEMENT_STATUT', 'SOUMISE', 'VALIDEE_PARRAIN', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (30, 7, NULL, 'CREATION', NULL, 'BROUILLON', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (31, 7, NULL, 'CHANGEMENT_STATUT', 'BROUILLON', 'SOUMISE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (32, 8, NULL, 'CREATION', NULL, 'BROUILLON', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (33, 8, NULL, 'CHANGEMENT_STATUT', 'BROUILLON', 'SOUMISE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (34, 8, NULL, 'CHANGEMENT_STATUT', 'SOUMISE', 'VALIDEE_PARRAIN', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (35, 8, NULL, 'CHANGEMENT_STATUT', 'VALIDEE_PARRAIN', 'REFUSEE', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (36, 9, NULL, 'CREATION', NULL, 'BROUILLON', '2026-12-29 01:20:09');
INSERT INTO public.historiques VALUES (37, 10, NULL, 'CREATION', NULL, 'BROUILLON', '2026-12-29 01:20:09');


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: mandats; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.mandats VALUES (1, 1, '2026-09-01', '2027-08-31');
INSERT INTO public.mandats VALUES (2, 2, '2026-09-01', '2027-08-31');
INSERT INTO public.mandats VALUES (3, 3, '2026-09-01', '2027-08-31');
INSERT INTO public.mandats VALUES (4, 4, '2026-09-01', '2027-08-31');
INSERT INTO public.mandats VALUES (5, 5, '2025-09-01', '2026-08-31');
INSERT INTO public.mandats VALUES (6, 5, '2026-09-01', '2027-08-31');
INSERT INTO public.mandats VALUES (7, 6, '2026-09-01', '2027-08-31');
INSERT INTO public.mandats VALUES (8, 7, '2026-09-01', '2027-08-31');


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.migrations VALUES (1, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO public.migrations VALUES (2, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO public.migrations VALUES (3, '2026_12_06_100000_enable_btree_gist_extension', 1);
INSERT INTO public.migrations VALUES (4, '2026_12_06_100100_create_roles_table', 1);
INSERT INTO public.migrations VALUES (5, '2026_12_06_100200_create_utilisateurs_table', 1);
INSERT INTO public.migrations VALUES (6, '2026_12_06_100300_create_etudiants_and_personnels_tables', 1);
INSERT INTO public.migrations VALUES (7, '2026_12_06_100400_create_organisations_table', 1);
INSERT INTO public.migrations VALUES (8, '2026_12_06_100500_create_fonctions_table', 1);
INSERT INTO public.migrations VALUES (9, '2026_12_06_100600_create_mandats_table', 1);
INSERT INTO public.migrations VALUES (10, '2026_12_06_100700_create_occupations_table', 1);
INSERT INTO public.migrations VALUES (11, '2026_12_06_100800_create_activites_table', 1);
INSERT INTO public.migrations VALUES (12, '2026_12_06_100900_create_decisions_table', 1);
INSERT INTO public.migrations VALUES (13, '2026_12_06_101000_create_salles_table', 1);
INSERT INTO public.migrations VALUES (14, '2026_12_06_101100_create_reservations_table', 1);
INSERT INTO public.migrations VALUES (15, '2026_12_06_101200_create_bilans_table', 1);
INSERT INTO public.migrations VALUES (16, '2026_12_06_101300_create_notifications_table', 1);
INSERT INTO public.migrations VALUES (17, '2026_12_06_101400_create_historiques_table', 1);
INSERT INTO public.migrations VALUES (18, '2026_12_06_110000_create_business_rules_triggers', 1);


--
-- Data for Name: notifications; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: occupations; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.occupations VALUES (28, 1, 1, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (11, 2, 1, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (12, 2, 2, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (13, 2, 3, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (14, 2, 4, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (15, 3, 1, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (16, 3, 2, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (17, 3, 3, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (18, 3, 4, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (19, 4, 1, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (20, 4, 2, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (21, 4, 3, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (22, 4, 4, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (24, 5, 1, '2025-09-01', NULL);
INSERT INTO public.occupations VALUES (23, 5, 4, '2025-09-01', NULL);
INSERT INTO public.occupations VALUES (23, 6, 1, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (24, 6, 2, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (25, 6, 4, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (26, 7, 1, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (27, 7, 3, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (29, 8, 1, '2026-09-01', NULL);
INSERT INTO public.occupations VALUES (30, 8, 2, '2026-09-01', NULL);


--
-- Data for Name: organisations; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.organisations VALUES (1, 'ADE ENSET Mohammedia', 'ADE', 'Association des Étudiants de l''ENSET Mohammedia', NULL, '2020-09-01', true, NULL);
INSERT INTO public.organisations VALUES (2, 'GDG on Campus ENSET', 'CLUB', 'Google Developer Group On Campus — Développement, Cloud, IA et ENSET Challenge.', NULL, '2020-09-01', true, 5);
INSERT INTO public.organisations VALUES (3, 'N7 GEEKS', 'CLUB', 'Club informatique généraliste : développement, compétitions et workshops techniques.', NULL, '2020-09-01', true, 6);
INSERT INTO public.organisations VALUES (4, 'AWS Cloud Club ENSET', 'CLUB', 'Club dédié au cloud computing et aux services Amazon Web Services.', NULL, '2020-09-01', true, 7);
INSERT INTO public.organisations VALUES (5, 'MECHATRONIQUE', 'CLUB', 'Robotique, systèmes embarqués et défis industriels (fondé en 2014).', NULL, '2020-09-01', true, 8);
INSERT INTO public.organisations VALUES (6, 'ENACTUS ENSET', 'CLUB', 'Entrepreneuriat social et projets à impact durable.', NULL, '2020-09-01', true, 9);
INSERT INTO public.organisations VALUES (7, 'Club Sportif ENSET', 'CLUB', 'Organisation des tournois et activités sportives sur le campus.', NULL, '2020-09-01', true, 10);


--
-- Data for Name: personnels; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.personnels VALUES (1, 'Administration');
INSERT INTO public.personnels VALUES (2, 'Ingénierie des Compétences, Management et Communication');
INSERT INTO public.personnels VALUES (3, 'Direction');
INSERT INTO public.personnels VALUES (4, 'Direction');
INSERT INTO public.personnels VALUES (5, 'Mathématiques et Informatique');
INSERT INTO public.personnels VALUES (6, 'Mathématiques et Informatique');
INSERT INTO public.personnels VALUES (7, 'Mathématiques et Informatique');
INSERT INTO public.personnels VALUES (8, 'Génie Électrique');
INSERT INTO public.personnels VALUES (9, 'Génie Économie et Gestion');
INSERT INTO public.personnels VALUES (10, 'Génie Mécanique');


--
-- Data for Name: reservations; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.reservations VALUES (1, 1, 1, 3, '2026-11-29', '14:00:00', '18:00:00', 'CONFIRMEE');
INSERT INTO public.reservations VALUES (2, 2, 2, 3, '2026-10-30', '09:00:00', '17:00:00', 'CONFIRMEE');
INSERT INTO public.reservations VALUES (3, 3, 3, 3, '2027-01-08', '09:30:00', '16:30:00', 'CONFIRMEE');
INSERT INTO public.reservations VALUES (4, 4, 15, 3, '2027-01-16', '14:00:00', '18:30:00', 'CONFIRMEE');
INSERT INTO public.reservations VALUES (5, 5, 1, NULL, '2027-02-02', '09:00:00', '18:00:00', 'EN_ATTENTE');
INSERT INTO public.reservations VALUES (6, 6, 8, NULL, '2027-01-20', '14:00:00', '18:00:00', 'EN_ATTENTE');
INSERT INTO public.reservations VALUES (7, 7, 4, NULL, '2027-01-24', '09:00:00', '17:00:00', 'EN_ATTENTE');
INSERT INTO public.reservations VALUES (8, 8, 9, NULL, '2027-01-13', '21:00:00', '23:30:00', 'EN_ATTENTE');


--
-- Data for Name: roles; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.roles VALUES (1, 'ADMINISTRATEUR');
INSERT INTO public.roles VALUES (2, 'RESPONSABLE_VIE_ESTUDIANTINE');
INSERT INTO public.roles VALUES (3, 'VICE_DIRECTEUR');
INSERT INTO public.roles VALUES (4, 'SECRETAIRE_GENERALE');
INSERT INTO public.roles VALUES (5, 'PARRAIN');
INSERT INTO public.roles VALUES (6, 'ETUDIANT');


--
-- Data for Name: salles; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.salles VALUES (1, 'Grand Amphi', 'Amphithéâtre', 350, 'Bâtiment principal, RDC', 'Vidéoprojecteur HD, sonorisation, scène, climatisation', true);
INSERT INTO public.salles VALUES (2, 'Amphi 1', 'Amphithéâtre', 180, 'Bloc Amphithéâtres, RDC', 'Vidéoprojecteur, sonorisation, tableau blanc', true);
INSERT INTO public.salles VALUES (3, 'Amphi 2', 'Amphithéâtre', 160, 'Bloc Amphithéâtres, RDC', 'Vidéoprojecteur, sonorisation', true);
INSERT INTO public.salles VALUES (4, 'Amphi 3', 'Amphithéâtre', 150, 'Bloc Amphithéâtres, 1er étage', 'Vidéoprojecteur, sonorisation', true);
INSERT INTO public.salles VALUES (5, 'Amphi 4', 'Amphithéâtre', 140, 'Bloc Amphithéâtres, 1er étage', 'Vidéoprojecteur', true);
INSERT INTO public.salles VALUES (6, 'Amphi 5', 'Amphithéâtre', 120, 'Bloc Amphithéâtres, 2e étage', 'Vidéoprojecteur', true);
INSERT INTO public.salles VALUES (7, 'Amphi 6', 'Amphithéâtre', 120, 'Bloc Amphithéâtres, 2e étage', 'Vidéoprojecteur', true);
INSERT INTO public.salles VALUES (8, 'Salle 1', 'Salle de cours', 50, 'Bâtiment Mathématiques & Informatique', 'Vidéoprojecteur, tableau blanc, Wi-Fi', true);
INSERT INTO public.salles VALUES (9, 'Salle 2', 'Salle de cours', 50, 'Bâtiment Mathématiques & Informatique', 'Vidéoprojecteur, tableau blanc, Wi-Fi', true);
INSERT INTO public.salles VALUES (10, 'Salle 3', 'Salle de cours', 45, 'Bâtiment Génie Électrique', 'Vidéoprojecteur, prises électriques', true);
INSERT INTO public.salles VALUES (11, 'Salle 4', 'Salle de cours', 45, 'Bâtiment Génie Mécanique', 'Vidéoprojecteur, tableau blanc', true);
INSERT INTO public.salles VALUES (12, 'Salle 5', 'Salle de cours', 40, 'Bâtiment Génie Économie & Gestion', 'Vidéoprojecteur, tableau blanc', true);
INSERT INTO public.salles VALUES (13, 'Salle 6', 'Salle de réunion', 35, 'Bâtiment Communication & Management', 'Écran interactif, visioconférence', true);
INSERT INTO public.salles VALUES (14, 'La Cour de l''École', 'Espace extérieur', 500, 'Campus ENSET Mohammedia', 'Espace ouvert pour stands, forums et journées d''intégration', true);
INSERT INTO public.salles VALUES (15, 'Terrain de Football 1', 'Terrain sportif', 100, 'Complexe sportif ENSET', 'Gazon synthétique, éclairage nocturne', true);
INSERT INTO public.salles VALUES (16, 'Terrain de Football 2', 'Terrain sportif', 100, 'Complexe sportif ENSET', 'Gazon synthétique', true);
INSERT INTO public.salles VALUES (17, 'Terrain de Volleyball', 'Terrain sportif', 60, 'Complexe sportif ENSET', 'Filet réglementaire, marquage extérieur', true);
INSERT INTO public.salles VALUES (18, 'Terrain de Basketball', 'Terrain sportif', 60, 'Complexe sportif ENSET', 'Panneaux réglementaires, revêtement extérieur', true);


--
-- Data for Name: utilisateurs; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.utilisateurs VALUES (1, 'Admin', 'Système', 'admin@enset.ma', '$2y$12$0MMUMXwmL9CkH63on2fRI.8hqEn803Qt6OCw/MxqJZVi9P3cHFd0S', NULL, NULL, true, 1, NULL, '2026-12-29 01:20:08', '2026-12-29 01:20:08');
INSERT INTO public.utilisateurs VALUES (2, 'Benali', 'Samira', 'responsable@enset.ma', '$2y$12$bkapQyUlWEQNi3Wx/MddLuJS0.ogx3iYlz9eS/CTHkQhZNk1.ygLy', NULL, NULL, true, 2, NULL, '2026-12-29 01:20:09', '2026-12-29 01:20:09');
INSERT INTO public.utilisateurs VALUES (3, 'El Mansouri', 'Rachid', 'vicedirecteur@enset.ma', '$2y$12$84RAzPHnZ9HCdIZx8Pw2NeO7qG5kGyebPtJgvhIIMPMRHJInb8sLW', NULL, NULL, true, 3, NULL, '2026-12-29 01:20:09', '2026-12-29 01:20:09');
INSERT INTO public.utilisateurs VALUES (4, 'Berrada', 'Khadija', 'secretaire@enset.ma', '$2y$12$N019oghOUGTfy1v.3Ocifu8oM37ra/6hdxcl2JEn/2fqRuPCR0Aba', NULL, NULL, true, 4, NULL, '2026-12-29 01:20:09', '2026-12-29 01:20:09');
INSERT INTO public.utilisateurs VALUES (5, 'Tazi', 'Youssef', 'parrain.gdg@enset.ma', '$2y$12$qRcNsfEmM0T0r7H63JYO3OCax3d0OWfU9kt.KGaypj4dZQb75vlCe', NULL, NULL, true, 5, NULL, '2026-12-29 01:20:09', '2026-12-29 01:20:09');
INSERT INTO public.utilisateurs VALUES (6, 'El Fassi', 'Mohamed', 'parrain.n7geeks@enset.ma', '$2y$12$uEZLEzWdcOMkou1xpaMgquYTGPX.4viFwLybTSBiI2pTcpV7MEt.2', NULL, NULL, true, 5, NULL, '2026-12-29 01:20:10', '2026-12-29 01:20:10');
INSERT INTO public.utilisateurs VALUES (7, 'Chraibi', 'Salwa', 'parrain.aws@enset.ma', '$2y$12$guoqJ9aNOLaUyI/B3V7fMuy7HOYyxgbTvhDz2Al4BVYfjj/r1MJ2K', NULL, NULL, true, 5, NULL, '2026-12-29 01:20:10', '2026-12-29 01:20:10');
INSERT INTO public.utilisateurs VALUES (8, 'Bennani', 'Karim', 'parrain.robotique@enset.ma', '$2y$12$5RV37zSMpfitDdij7ljqK.RzFXPE.RCytYWbr7LY5YQ1/An5EsgZy', NULL, NULL, true, 5, NULL, '2026-12-29 01:20:10', '2026-12-29 01:20:10');
INSERT INTO public.utilisateurs VALUES (9, 'Fassi', 'Nadia', 'parrain.theatre@enset.ma', '$2y$12$WMJlyfQ.JwO3g8oA2CIfveFJXJWqy40t6X5OQWWW4j/jqn.mF7HyC', NULL, NULL, true, 5, NULL, '2026-12-29 01:20:10', '2026-12-29 01:20:10');
INSERT INTO public.utilisateurs VALUES (10, 'Alami', 'Driss', 'parrain.sport@enset.ma', '$2y$12$GrQtGqYCY9TeNJPwYFvuwuaj/38bqXp.dmZpdEoMLZfKmaT2nHK8i', NULL, NULL, true, 5, NULL, '2026-12-29 01:20:11', '2026-12-29 01:20:11');
INSERT INTO public.utilisateurs VALUES (11, 'Ez-Zahery', 'Ahmed Amine', 'ahmed.ezzahery@enset.ma', '$2y$12$omVMnYDh/PXj2.gPO3SmT.1SgpvfSe/7RAa6igHPFkNXj5tsyUNwC', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:11', '2026-12-29 01:20:11');
INSERT INTO public.utilisateurs VALUES (12, 'Bellatrach', 'Mohammed', 'mohammed.bellatrach@enset.ma', '$2y$12$R6bHe7j6Cja4/39dK.EXtuynQef4YyKxxOrk5PdAAGGTYl9EEz5M.', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:11', '2026-12-29 01:20:11');
INSERT INTO public.utilisateurs VALUES (13, 'Latrach', 'Hasna', 'hasna.latrach@enset.ma', '$2y$12$R8ZsFRhwY1n4PDCPQb8af.o6jtvGFTpBOY67PhbOTDmRI1Nu9Ieq2', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:11', '2026-12-29 01:20:11');
INSERT INTO public.utilisateurs VALUES (14, 'Abou Eljihad', 'Youssef', 'youssef.aboueljihad@enset.ma', '$2y$12$.3dmdzAk4yoqQ3PpwvgQg.ykj8TtbkbVQTXn5A1JpLI3JU0DYa.AS', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:11', '2026-12-29 01:20:11');
INSERT INTO public.utilisateurs VALUES (15, 'Janati', 'Ayman', 'ayman.janati@enset.ma', '$2y$12$Kbg4WmTfdvYzj6Kec7UTPuAbiYQzPrg36qiPXDF./hGyXAoECIAsi', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:12', '2026-12-29 01:20:12');
INSERT INTO public.utilisateurs VALUES (16, 'El Haouss', 'Anas', 'anas.elhaouss@enset.ma', '$2y$12$PV/yVmFw39l8sdY3NXazjOECnJIPYwYBK7IAatcB8.zd5jHBs6fmi', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:12', '2026-12-29 01:20:12');
INSERT INTO public.utilisateurs VALUES (17, 'Bouziti', 'Abdelbasset', 'abdelbasset.bouziti@enset.ma', '$2y$12$mP6FQREUIabqtRsizFgm8e69/0hycv8ksAGaovgsVlsS/YSiAG4m6', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:12', '2026-12-29 01:20:12');
INSERT INTO public.utilisateurs VALUES (18, 'Jarmouni', 'Anas', 'anas.jarmouni@enset.ma', '$2y$12$sxCHQFS/QiFiEE84IFOWhOHd7Agkqlcxc93sx.DAWvzGfC8c8nOT.', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:12', '2026-12-29 01:20:12');
INSERT INTO public.utilisateurs VALUES (19, 'Chrayah', 'Salma', 'salma.chrayah@enset.ma', '$2y$12$2EZp9Q0Hf.cMBPed/LbfDe6MQbvF5JJ4TgYzgNlM2T2l1tyAksDoK', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:13', '2026-12-29 01:20:13');
INSERT INTO public.utilisateurs VALUES (20, 'Hadi', 'Imane', 'imane.hadi@enset.ma', '$2y$12$a23nQC9/skdweyvZp9TD2uam1JT.kHyzOJkxLpGvW5rkKTw1LC8Xu', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:13', '2026-12-29 01:20:13');
INSERT INTO public.utilisateurs VALUES (21, 'Sakouti', 'Omayma', 'omayma.sakouti@enset.ma', '$2y$12$Ui27ZVusQSVRNIDmuu4ZYeXQoAK6PwQsIsRCLAulWT3XeelJecA5m', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:13', '2026-12-29 01:20:13');
INSERT INTO public.utilisateurs VALUES (22, 'Jdaini', 'Mohammed Reda', 'reda.jdaini@enset.ma', '$2y$12$y0C4fLgi232hlb17u1pSdO1RrzQGsyzaGhN25zxfUD9pJX979ec3y', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:13', '2026-12-29 01:20:13');
INSERT INTO public.utilisateurs VALUES (23, 'Alaoui', 'Sara', 'sara.alaoui@enset.ma', '$2y$12$wmtIoVGe2HDRW83JpxbajeBn1S9VxO4DA5qG..IJ2Q2VzlCf/sQSW', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:14', '2026-12-29 01:20:14');
INSERT INTO public.utilisateurs VALUES (24, 'Idrissi', 'Omar', 'omar.idrissi@enset.ma', '$2y$12$2.NEzmXf4AU2GjFvcQPNJeh5X3dArGnWKi3c0NQdi..S3hbnEwpBe', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:14', '2026-12-29 01:20:14');
INSERT INTO public.utilisateurs VALUES (25, 'Tazi', 'Lina', 'lina.tazi@enset.ma', '$2y$12$FNwqU1.W0jB.Y35fgTfz6.ygAuW7VJrbH9uyiLe2swP4qu8jg4f6.', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:14', '2026-12-29 01:20:14');
INSERT INTO public.utilisateurs VALUES (26, 'Amrani', 'Yassine', 'yassine.amrani@enset.ma', '$2y$12$zzvG7VGYZGUvG4afHGhtveRMvtEbbVqFGwzbDtSKDxnqAIJJlQNaK', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:14', '2026-12-29 01:20:14');
INSERT INTO public.utilisateurs VALUES (27, 'Chraibi', 'Imane', 'imane.chraibi@enset.ma', '$2y$12$tinSpryyglmyjo1J7K3rxuKFWmgt7j9EVoALstba8IjcFGhf/5rpS', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:14', '2026-12-29 01:20:14');
INSERT INTO public.utilisateurs VALUES (28, 'Berrada', 'Hamza', 'hamza.berrada@enset.ma', '$2y$12$Pc7SSfCaqgBuOuW9XGBP1eN4p2eq7lZama8n6JavpfUTmfL9OYGaS', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:15', '2026-12-29 01:20:15');
INSERT INTO public.utilisateurs VALUES (29, 'Kabbaj', 'Othmane', 'othmane.kabbaj@enset.ma', '$2y$12$z8wwWEo4UdctWz3/XrkgmO6Ff7WKkO5SX/tPO.OlDsis1mhnVggUi', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:15', '2026-12-29 01:20:15');
INSERT INTO public.utilisateurs VALUES (30, 'Sabri', 'Mehdi', 'mehdi.sabri@enset.ma', '$2y$12$K4esCRsr5179pk8EDMmmCeVwqyU9MMC070u7QgZpM68NmPg3GhfIK', NULL, NULL, true, 6, NULL, '2026-12-29 01:20:15', '2026-12-29 01:20:15');


--
-- Name: activites_id_activite_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.activites_id_activite_seq', 10, true);


--
-- Name: bilans_id_bilan_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.bilans_id_bilan_seq', 2, true);


--
-- Name: decisions_id_decision_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.decisions_id_decision_seq', 21, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: fonctions_id_fonction_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.fonctions_id_fonction_seq', 4, true);


--
-- Name: historiques_id_historique_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.historiques_id_historique_seq', 37, true);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: mandats_id_mandat_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.mandats_id_mandat_seq', 8, true);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 18, true);


--
-- Name: notifications_id_notification_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.notifications_id_notification_seq', 1, false);


--
-- Name: organisations_id_organisation_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.organisations_id_organisation_seq', 7, true);


--
-- Name: reservations_id_reservation_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.reservations_id_reservation_seq', 8, true);


--
-- Name: roles_id_role_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.roles_id_role_seq', 6, true);


--
-- Name: salles_id_salle_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.salles_id_salle_seq', 18, true);


--
-- Name: utilisateurs_id_utilisateur_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.utilisateurs_id_utilisateur_seq', 30, true);


--
-- Name: activites activites_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.activites
    ADD CONSTRAINT activites_pkey PRIMARY KEY (id_activite);


--
-- Name: bilans bilans_id_activite_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bilans
    ADD CONSTRAINT bilans_id_activite_unique UNIQUE (id_activite);


--
-- Name: bilans bilans_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bilans
    ADD CONSTRAINT bilans_pkey PRIMARY KEY (id_bilan);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: decisions decisions_id_activite_etape_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.decisions
    ADD CONSTRAINT decisions_id_activite_etape_unique UNIQUE (id_activite, etape);


--
-- Name: decisions decisions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.decisions
    ADD CONSTRAINT decisions_pkey PRIMARY KEY (id_decision);


--
-- Name: etudiants etudiants_cne_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.etudiants
    ADD CONSTRAINT etudiants_cne_unique UNIQUE (cne);


--
-- Name: etudiants etudiants_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.etudiants
    ADD CONSTRAINT etudiants_pkey PRIMARY KEY (id_utilisateur);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: fonctions fonctions_libelle_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fonctions
    ADD CONSTRAINT fonctions_libelle_unique UNIQUE (libelle);


--
-- Name: fonctions fonctions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fonctions
    ADD CONSTRAINT fonctions_pkey PRIMARY KEY (id_fonction);


--
-- Name: historiques historiques_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.historiques
    ADD CONSTRAINT historiques_pkey PRIMARY KEY (id_historique);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: mandats mandats_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mandats
    ADD CONSTRAINT mandats_pkey PRIMARY KEY (id_mandat);


--
-- Name: mandats mandats_sans_chevauchement; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mandats
    ADD CONSTRAINT mandats_sans_chevauchement EXCLUDE USING gist (id_organisation WITH =, daterange(date_debut, date_fin, '[]'::text) WITH &&);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: notifications notifications_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications
    ADD CONSTRAINT notifications_pkey PRIMARY KEY (id_notification);


--
-- Name: occupations occupations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.occupations
    ADD CONSTRAINT occupations_pkey PRIMARY KEY (id_etudiant, id_mandat, id_fonction, date_debut);


--
-- Name: organisations organisations_id_parrain_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.organisations
    ADD CONSTRAINT organisations_id_parrain_unique UNIQUE (id_parrain);


--
-- Name: organisations organisations_nom_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.organisations
    ADD CONSTRAINT organisations_nom_unique UNIQUE (nom);


--
-- Name: organisations organisations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.organisations
    ADD CONSTRAINT organisations_pkey PRIMARY KEY (id_organisation);


--
-- Name: reservations pas_de_conflit_salle; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reservations
    ADD CONSTRAINT pas_de_conflit_salle EXCLUDE USING gist (id_salle WITH =, tsrange((date_utilisation + heure_debut), (date_utilisation + heure_fin)) WITH &&) WHERE (((statut)::text = 'CONFIRMEE'::text));


--
-- Name: personnels personnels_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personnels
    ADD CONSTRAINT personnels_pkey PRIMARY KEY (id_utilisateur);


--
-- Name: reservations reservations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reservations
    ADD CONSTRAINT reservations_pkey PRIMARY KEY (id_reservation);


--
-- Name: roles roles_libelle_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_libelle_unique UNIQUE (libelle);


--
-- Name: roles roles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_pkey PRIMARY KEY (id_role);


--
-- Name: salles salles_nom_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.salles
    ADD CONSTRAINT salles_nom_unique UNIQUE (nom);


--
-- Name: salles salles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.salles
    ADD CONSTRAINT salles_pkey PRIMARY KEY (id_salle);


--
-- Name: utilisateurs utilisateurs_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.utilisateurs
    ADD CONSTRAINT utilisateurs_email_unique UNIQUE (email);


--
-- Name: utilisateurs utilisateurs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.utilisateurs
    ADD CONSTRAINT utilisateurs_pkey PRIMARY KEY (id_utilisateur);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: failed_jobs_connection_queue_failed_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX failed_jobs_connection_queue_failed_at_index ON public.failed_jobs USING btree (connection, queue, failed_at);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: une_seule_ade; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX une_seule_ade ON public.organisations USING btree (type_organisation) WHERE ((type_organisation)::text = 'ADE'::text);


--
-- Name: decisions trg_avancer_statut; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_avancer_statut AFTER INSERT ON public.decisions FOR EACH ROW EXECUTE FUNCTION public.fn_avancer_statut();


--
-- Name: activites trg_historique_activite; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_historique_activite AFTER INSERT OR UPDATE OF statut ON public.activites FOR EACH ROW EXECUTE FUNCTION public.fn_historique_activite();


--
-- Name: activites trg_verifier_activite; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_verifier_activite BEFORE INSERT OR UPDATE ON public.activites FOR EACH ROW EXECUTE FUNCTION public.fn_verifier_activite();


--
-- Name: bilans trg_verifier_bilan; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_verifier_bilan BEFORE INSERT ON public.bilans FOR EACH ROW EXECUTE FUNCTION public.fn_verifier_bilan();


--
-- Name: decisions trg_verifier_decision; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_verifier_decision BEFORE INSERT ON public.decisions FOR EACH ROW EXECUTE FUNCTION public.fn_verifier_decision();


--
-- Name: occupations trg_verifier_occupation; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_verifier_occupation BEFORE INSERT OR UPDATE ON public.occupations FOR EACH ROW EXECUTE FUNCTION public.fn_verifier_occupation();


--
-- Name: organisations trg_verifier_organisation; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_verifier_organisation BEFORE INSERT OR UPDATE ON public.organisations FOR EACH ROW EXECUTE FUNCTION public.fn_verifier_organisation();


--
-- Name: reservations trg_verifier_reservation; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trg_verifier_reservation BEFORE INSERT OR UPDATE ON public.reservations FOR EACH ROW EXECUTE FUNCTION public.fn_verifier_reservation();


--
-- Name: etudiants trg_xt_etudiants; Type: TRIGGER; Schema: public; Owner: -
--

CREATE CONSTRAINT TRIGGER trg_xt_etudiants AFTER INSERT ON public.etudiants DEFERRABLE INITIALLY DEFERRED FOR EACH ROW EXECUTE FUNCTION public.fn_xt_utilisateur();


--
-- Name: personnels trg_xt_personnels; Type: TRIGGER; Schema: public; Owner: -
--

CREATE CONSTRAINT TRIGGER trg_xt_personnels AFTER INSERT ON public.personnels DEFERRABLE INITIALLY DEFERRED FOR EACH ROW EXECUTE FUNCTION public.fn_xt_utilisateur();


--
-- Name: utilisateurs trg_xt_utilisateurs; Type: TRIGGER; Schema: public; Owner: -
--

CREATE CONSTRAINT TRIGGER trg_xt_utilisateurs AFTER INSERT ON public.utilisateurs DEFERRABLE INITIALLY DEFERRED FOR EACH ROW EXECUTE FUNCTION public.fn_xt_utilisateur();


--
-- Name: activites activites_id_deposant_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.activites
    ADD CONSTRAINT activites_id_deposant_foreign FOREIGN KEY (id_deposant) REFERENCES public.etudiants(id_utilisateur);


--
-- Name: activites activites_id_mandat_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.activites
    ADD CONSTRAINT activites_id_mandat_foreign FOREIGN KEY (id_mandat) REFERENCES public.mandats(id_mandat);


--
-- Name: bilans bilans_id_activite_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bilans
    ADD CONSTRAINT bilans_id_activite_foreign FOREIGN KEY (id_activite) REFERENCES public.activites(id_activite) ON DELETE CASCADE;


--
-- Name: decisions decisions_id_activite_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.decisions
    ADD CONSTRAINT decisions_id_activite_foreign FOREIGN KEY (id_activite) REFERENCES public.activites(id_activite) ON DELETE CASCADE;


--
-- Name: decisions decisions_id_personnel_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.decisions
    ADD CONSTRAINT decisions_id_personnel_foreign FOREIGN KEY (id_personnel) REFERENCES public.personnels(id_utilisateur);


--
-- Name: etudiants etudiants_id_utilisateur_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.etudiants
    ADD CONSTRAINT etudiants_id_utilisateur_foreign FOREIGN KEY (id_utilisateur) REFERENCES public.utilisateurs(id_utilisateur) ON DELETE CASCADE;


--
-- Name: historiques historiques_id_activite_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.historiques
    ADD CONSTRAINT historiques_id_activite_foreign FOREIGN KEY (id_activite) REFERENCES public.activites(id_activite) ON DELETE CASCADE;


--
-- Name: historiques historiques_id_utilisateur_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.historiques
    ADD CONSTRAINT historiques_id_utilisateur_foreign FOREIGN KEY (id_utilisateur) REFERENCES public.utilisateurs(id_utilisateur);


--
-- Name: mandats mandats_id_organisation_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mandats
    ADD CONSTRAINT mandats_id_organisation_foreign FOREIGN KEY (id_organisation) REFERENCES public.organisations(id_organisation);


--
-- Name: notifications notifications_id_activite_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications
    ADD CONSTRAINT notifications_id_activite_foreign FOREIGN KEY (id_activite) REFERENCES public.activites(id_activite) ON DELETE CASCADE;


--
-- Name: notifications notifications_id_destinataire_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications
    ADD CONSTRAINT notifications_id_destinataire_foreign FOREIGN KEY (id_destinataire) REFERENCES public.utilisateurs(id_utilisateur) ON DELETE CASCADE;


--
-- Name: occupations occupations_id_etudiant_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.occupations
    ADD CONSTRAINT occupations_id_etudiant_foreign FOREIGN KEY (id_etudiant) REFERENCES public.etudiants(id_utilisateur);


--
-- Name: occupations occupations_id_fonction_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.occupations
    ADD CONSTRAINT occupations_id_fonction_foreign FOREIGN KEY (id_fonction) REFERENCES public.fonctions(id_fonction);


--
-- Name: occupations occupations_id_mandat_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.occupations
    ADD CONSTRAINT occupations_id_mandat_foreign FOREIGN KEY (id_mandat) REFERENCES public.mandats(id_mandat);


--
-- Name: organisations organisations_id_parrain_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.organisations
    ADD CONSTRAINT organisations_id_parrain_foreign FOREIGN KEY (id_parrain) REFERENCES public.personnels(id_utilisateur);


--
-- Name: personnels personnels_id_utilisateur_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personnels
    ADD CONSTRAINT personnels_id_utilisateur_foreign FOREIGN KEY (id_utilisateur) REFERENCES public.utilisateurs(id_utilisateur) ON DELETE CASCADE;


--
-- Name: reservations reservations_id_activite_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reservations
    ADD CONSTRAINT reservations_id_activite_foreign FOREIGN KEY (id_activite) REFERENCES public.activites(id_activite) ON DELETE CASCADE;


--
-- Name: reservations reservations_id_confirmeur_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reservations
    ADD CONSTRAINT reservations_id_confirmeur_foreign FOREIGN KEY (id_confirmeur) REFERENCES public.personnels(id_utilisateur);


--
-- Name: reservations reservations_id_salle_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reservations
    ADD CONSTRAINT reservations_id_salle_foreign FOREIGN KEY (id_salle) REFERENCES public.salles(id_salle);


--
-- Name: utilisateurs utilisateurs_id_role_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.utilisateurs
    ADD CONSTRAINT utilisateurs_id_role_foreign FOREIGN KEY (id_role) REFERENCES public.roles(id_role);


--
-- PostgreSQL database dump complete
--

\unrestrict za2ebfxwbn2gPTcCo1K5CvgWSF5iIGt6Q8bFfw09NGDsPl62gZE2TxlkH0l2OqB

