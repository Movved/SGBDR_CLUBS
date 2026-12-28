<div class="card no-print">
    <h2>Votre décision</h2>
    @if($statut($item) === 'VALIDEE_PARRAIN')
        <form method="POST" action="{{ route('responsable.demandes.decider', $item->getKey()) }}">
            @csrf
            <label for="motif">Commentaire / Motif (obligatoire en cas de refus)</label>
            <textarea id="motif" name="motif" rows="3" placeholder="Précisez un commentaire ou le motif du refus...">{{ old('motif') }}</textarea>
            @error('motif') <div class="erreur">{{ $message }}</div> @enderror

            <div class="flex-row" style="margin-top:1rem">
                <button type="submit" name="resultat" value="VALIDEE">Valider et transmettre à la Direction</button>
                <button type="submit" name="resultat" value="REFUSEE" class="btn-danger">Refuser la demande</button>
            </div>
        </form>
    @else
        <p class="legende" style="margin:0">Cette demande a déjà dépassé l'étape du responsable.</p>
    @endif
</div>
