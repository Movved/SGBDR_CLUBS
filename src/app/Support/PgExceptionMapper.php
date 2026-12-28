<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Traduit les erreurs de contraintes et triggers PostgreSQL en messages métier
 * compréhensibles pour l'utilisateur, sans exposer de détails techniques ou SQL.
 */
class PgExceptionMapper
{
    public static function toValidationException(QueryException $exception, string $champParDefaut = 'erreur'): ValidationException
    {
        [$field, $message] = self::map($exception, $champParDefaut);

        return ValidationException::withMessages([$field => $message]);
    }

    /**
     * @return array{0: string, 1: string}
     */
    public static function map(QueryException $exception, string $champParDefaut = 'erreur'): array
    {
        $sqlState = (string) ($exception->errorInfo[0] ?? $exception->getCode());
        $raw = mb_strtolower($exception->getMessage());

        if (str_contains($raw, 'une_seule_ade')) {
            return ['type_organisation', 'Une organisation de type ADE existe déjà (une seule ADE est autorisée).'];
        }

        if (str_contains($raw, 'organisations_id_parrain_unique')) {
            return ['id_parrain', 'Ce parrain ou cette marraine est déjà associé(e) à un autre club (un seul club par parrain).'];
        }

        if (str_contains($raw, 'organisations_nom_unique')) {
            return ['nom', 'Une organisation porte déjà ce nom.'];
        }

        if (str_contains($raw, 'chk_type_organisation')) {
            return ['type_organisation', 'Le type d\'organisation doit être CLUB ou ADE.'];
        }

        if (str_contains($raw, 'chk_parrain_selon_type')) {
            return ['id_parrain', 'Un club doit obligatoirement avoir un parrain ou une marraine, et l\'ADE ne doit pas en avoir.'];
        }

        if (str_contains($raw, 'organisations_id_parrain_foreign')) {
            return ['id_parrain', 'Le parrain ou la marraine sélectionné(e) n\'est pas un membre du personnel valide.'];
        }

        if (str_contains($raw, 'le parrain d un club doit avoir le role parrain')) {
            return ['id_parrain', 'Le parrain ou la marraine d\'un club doit avoir le rôle PARRAIN.'];
        }

        if (str_contains($raw, 'mandats_sans_chevauchement') || $sqlState === '23P01') {
            return ['date_debut', 'La période du mandat chevauche un autre mandat existant pour cette organisation.'];
        }

        if (str_contains($raw, 'chk_mandat_dates')) {
            return ['date_fin', 'La date de fin du mandat doit être strictement postérieure à la date de début.'];
        }

        if (str_contains($raw, 'seul un mandat d un club peut proposer une activite')) {
            return ['id_mandat', 'Un mandat rattaché à l\'ADE ne peut pas être utilisé pour proposer une activité.'];
        }

        Log::error('Erreur PostgreSQL non mappée', [
            'sqlstate' => $sqlState,
            'message' => $exception->getMessage(),
        ]);

        return match ($sqlState) {
            '23505' => [$champParDefaut, 'Cet enregistrement entre en conflit avec une donnée déjà existante.'],
            '23503' => [$champParDefaut, 'Une référence associée est invalide ou inexistante.'],
            '23514' => [$champParDefaut, 'Les données saisies ne respectent pas les règles de validation.'],
            default => [$champParDefaut, 'L\'opération n\'a pas pu être enregistrée en raison d\'une contrainte métier.'],
        };
    }
}
