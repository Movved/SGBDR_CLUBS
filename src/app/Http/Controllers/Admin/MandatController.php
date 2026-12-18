<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mandat;
use App\Models\Organisation;
use App\Support\PgExceptionMapper;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Actions minimales sur les mandats depuis la fiche d'une organisation
 * (renouvellement, modification et clôture). Le premier mandat est créé
 * automatiquement lors de la création de l'organisation.
 */
class MandatController extends Controller
{
    /**
     * Renouvelle / ajoute un mandat pour une organisation.
     * Les contraintes chk_mandat_dates et mandats_sans_chevauchement sont appliquées par PostgreSQL.
     */
    public function store(Request $request, Organisation $organisation)
    {
        $data = $request->validate([
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'date'],
        ], [
            'date_debut.required' => 'La date de début du mandat est obligatoire.',
            'date_debut.date' => 'La date de début n\'est pas valide.',
            'date_fin.date' => 'La date de fin n\'est pas valide.',
        ]);

        $dateDebut = Carbon::parse($data['date_debut'])->startOfDay();
        $dateFin = ! empty($data['date_fin'])
            ? Carbon::parse($data['date_fin'])->startOfDay()
            : $dateDebut->copy()->addYear();

        try {
            $mandat = DB::transaction(fn () => Mandat::create([
                'id_organisation' => $organisation->id_organisation,
                'date_debut' => $dateDebut->toDateString(),
                'date_fin' => $dateFin->toDateString(),
            ]));
        } catch (QueryException $e) {
            throw PgExceptionMapper::toValidationException($e);
        }

        return redirect()
            ->route('admin.organisations.edit', $organisation)
            ->with('ok', 'Nouveau mandat créé du '.$mandat->date_debut->format('d/m/Y').' au '.$mandat->date_fin->format('d/m/Y').'.');
    }

    /**
     * Modifie les dates d'un mandat existant depuis la fiche d'une organisation.
     * Les contraintes chk_mandat_dates et mandats_sans_chevauchement sont appliquées par PostgreSQL.
     */
    public function update(Request $request, Organisation $organisation, Mandat $mandat)
    {
        abort_unless((int) $mandat->id_organisation === (int) $organisation->id_organisation, 404);

        $data = $request->validate([
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date'],
        ], [
            'date_debut.required' => 'La date de début du mandat est obligatoire.',
            'date_debut.date' => 'La date de début n\'est pas valide.',
            'date_fin.required' => 'La date de fin du mandat est obligatoire.',
            'date_fin.date' => 'La date de fin n\'est pas valide.',
        ]);

        $dateDebut = Carbon::parse($data['date_debut'])->toDateString();
        $dateFin = Carbon::parse($data['date_fin'])->toDateString();

        try {
            DB::transaction(function () use ($mandat, $dateDebut, $dateFin) {
                $mandat->fill([
                    'date_debut' => $dateDebut,
                    'date_fin' => $dateFin,
                ]);
                $mandat->save();
            });
        } catch (QueryException $e) {
            throw PgExceptionMapper::toValidationException($e);
        }

        return redirect()
            ->route('admin.organisations.edit', $organisation)
            ->with('ok', 'Mandat mis à jour (du '.$mandat->date_debut->format('d/m/Y').' au '.$mandat->date_fin->format('d/m/Y').').');
    }

    /**
     * Clôture un mandat existant à la date fournie (par défaut aujourd'hui).
     * Les contraintes chk_mandat_dates et mandats_sans_chevauchement sont appliquées par PostgreSQL.
     */
    public function cloturer(Request $request, Organisation $organisation, Mandat $mandat)
    {
        abort_unless((int) $mandat->id_organisation === (int) $organisation->id_organisation, 404);

        $data = $request->validate([
            'date_fin' => ['nullable', 'date'],
        ], [
            'date_fin.date' => 'La date de clôture n\'est pas valide.',
        ]);

        $dateCloture = ! empty($data['date_fin'])
            ? Carbon::parse($data['date_fin'])->toDateString()
            : today()->toDateString();

        try {
            DB::transaction(function () use ($mandat, $dateCloture) {
                $mandat->date_fin = $dateCloture;
                $mandat->save();
            });
        } catch (QueryException $e) {
            throw PgExceptionMapper::toValidationException($e);
        }

        return redirect()
            ->route('admin.organisations.edit', $organisation)
            ->with('ok', 'Mandat clôturé au '.$mandat->date_fin->format('d/m/Y').'.');
    }
}
