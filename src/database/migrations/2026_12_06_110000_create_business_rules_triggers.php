<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Règles de gestion portées par la base (R1, R3, R5, R6, R7, R9, R10, R11, R12 + XT de l'héritage).
 * Le nom de la fonction « Président » doit rester identique à celui du FonctionSeeder.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---------- R12 : historique automatique ----------
        DB::unprepared(<<<'SQL'
CREATE OR REPLACE FUNCTION fn_historique_activite() RETURNS trigger AS $$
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
$$ LANGUAGE plpgsql;
SQL);
        DB::unprepared("CREATE TRIGGER trg_historique_activite AFTER INSERT OR UPDATE OF statut ON activites
            FOR EACH ROW EXECUTE FUNCTION fn_historique_activite()");

        // ---------- R5 / R6 : proposition et dépôt d'une activité ----------
        DB::unprepared(<<<'SQL'
CREATE OR REPLACE FUNCTION fn_verifier_activite() RETURNS trigger AS $$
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
$$ LANGUAGE plpgsql;
SQL);
        DB::unprepared("CREATE TRIGGER trg_verifier_activite BEFORE INSERT OR UPDATE ON activites
            FOR EACH ROW EXECUTE FUNCTION fn_verifier_activite()");

        // ---------- R7 : circuit de validation ----------
        // Statuts : SOUMISE -> VALIDEE_PARRAIN -> VALIDEE_RESPONSABLE -> VALIDEE (ou REFUSEE à tout moment)
        DB::unprepared(<<<'SQL'
CREATE OR REPLACE FUNCTION fn_verifier_decision() RETURNS trigger AS $$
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
$$ LANGUAGE plpgsql;
SQL);
        DB::unprepared("CREATE TRIGGER trg_verifier_decision BEFORE INSERT ON decisions
            FOR EACH ROW EXECUTE FUNCTION fn_verifier_decision()");

        DB::unprepared(<<<'SQL'
CREATE OR REPLACE FUNCTION fn_avancer_statut() RETURNS trigger AS $$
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
$$ LANGUAGE plpgsql;
SQL);
        DB::unprepared("CREATE TRIGGER trg_avancer_statut AFTER INSERT ON decisions
            FOR EACH ROW EXECUTE FUNCTION fn_avancer_statut()");

        // ---------- R9 / R10 : réservations ----------
        DB::unprepared(<<<'SQL'
CREATE OR REPLACE FUNCTION fn_verifier_reservation() RETURNS trigger AS $$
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
$$ LANGUAGE plpgsql;
SQL);
        DB::unprepared("CREATE TRIGGER trg_verifier_reservation BEFORE INSERT OR UPDATE ON reservations
            FOR EACH ROW EXECUTE FUNCTION fn_verifier_reservation()");

        // ---------- R3 : bureau (dates dans le mandat, une fonction à la fois, un seul président) ----------
        DB::unprepared(<<<'SQL'
CREATE OR REPLACE FUNCTION fn_verifier_occupation() RETURNS trigger AS $$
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
$$ LANGUAGE plpgsql;
SQL);
        DB::unprepared("CREATE TRIGGER trg_verifier_occupation BEFORE INSERT OR UPDATE ON occupations
            FOR EACH ROW EXECUTE FUNCTION fn_verifier_occupation()");

        // ---------- R1 : le parrain d'un club a le rôle PARRAIN ----------
        DB::unprepared(<<<'SQL'
CREATE OR REPLACE FUNCTION fn_verifier_organisation() RETURNS trigger AS $$
BEGIN
    IF NEW.id_parrain IS NOT NULL AND NOT EXISTS (
        SELECT 1 FROM utilisateurs u JOIN roles r ON r.id_role = u.id_role
        WHERE u.id_utilisateur = NEW.id_parrain AND r.libelle = 'PARRAIN'
    ) THEN
        RAISE EXCEPTION 'R1 : le parrain d un club doit avoir le role PARRAIN';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;
SQL);
        DB::unprepared("CREATE TRIGGER trg_verifier_organisation BEFORE INSERT OR UPDATE ON organisations
            FOR EACH ROW EXECUTE FUNCTION fn_verifier_organisation()");

        // ---------- R11 : bilan seulement pour une activité validée et passée ----------
        DB::unprepared(<<<'SQL'
CREATE OR REPLACE FUNCTION fn_verifier_bilan() RETURNS trigger AS $$
DECLARE
    v_statut text; v_fin timestamp;
BEGIN
    SELECT statut, date_fin INTO v_statut, v_fin FROM activites WHERE id_activite = NEW.id_activite;
    IF v_statut NOT IN ('VALIDEE', 'REALISEE', 'ARCHIVEE') OR v_fin > now() THEN
        RAISE EXCEPTION 'R11 : le bilan n est possible que pour une activite validee et terminee';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;
SQL);
        DB::unprepared("CREATE TRIGGER trg_verifier_bilan BEFORE INSERT ON bilans
            FOR EACH ROW EXECUTE FUNCTION fn_verifier_bilan()");

        // ---------- Héritage exclusif et total (XT) + cohérence avec le rôle ----------
        // Contrôle différé : à la fin de la transaction, l'utilisateur doit avoir exactement une ligne
        // dans ETUDIANT (rôle ETUDIANT) ou dans PERSONNEL (tous les autres rôles). Insérer l'utilisateur
        // et sa spécialisation dans la même transaction.
        DB::unprepared(<<<'SQL'
CREATE OR REPLACE FUNCTION fn_xt_utilisateur() RETURNS trigger AS $$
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
$$ LANGUAGE plpgsql;
SQL);
        foreach (['utilisateurs', 'etudiants', 'personnels'] as $table) {
            DB::unprepared("CREATE CONSTRAINT TRIGGER trg_xt_{$table} AFTER INSERT ON {$table}
                DEFERRABLE INITIALLY DEFERRED FOR EACH ROW EXECUTE FUNCTION fn_xt_utilisateur()");
        }
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_xt_utilisateurs ON utilisateurs');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_xt_etudiants ON etudiants');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_xt_personnels ON personnels');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_verifier_bilan ON bilans');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_verifier_organisation ON organisations');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_verifier_occupation ON occupations');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_verifier_reservation ON reservations');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_avancer_statut ON decisions');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_verifier_decision ON decisions');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_verifier_activite ON activites');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_historique_activite ON activites');
        foreach ([
            'fn_xt_utilisateur', 'fn_verifier_bilan', 'fn_verifier_organisation', 'fn_verifier_occupation',
            'fn_verifier_reservation', 'fn_avancer_statut', 'fn_verifier_decision', 'fn_verifier_activite',
            'fn_historique_activite',
        ] as $fn) {
            DB::unprepared("DROP FUNCTION IF EXISTS {$fn}()");
        }
    }
};
