{{-- Bloc inclus dans demande.blade.php. Aucun envoi tant que decider() ne persiste pas les décisions. --}}
<section class="panel no-print space-y-4">
    <h2>Votre décision</h2>
    @if($statut($item)==='VALIDEE_PARRAIN')
        <p role="status" class="rounded-lg bg-[#FEF3C7] p-4 text-[#92400E]">Consultation uniquement. L’enregistrement des décisions est indisponible.</p>
        <div class="flex gap-3 opacity-60">
            <button type="button" class="action" disabled>Valider</button>
            <button type="button" class="border border-red-200 text-[#991B1B]" disabled>Refuser</button>
        </div>
    @else
        <p>Cette demande a déjà dépassé l’étape du responsable.</p>
    @endif
</section>
