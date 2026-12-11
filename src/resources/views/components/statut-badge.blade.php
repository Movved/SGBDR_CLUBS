@props(['statut'])

@php
    $config = match ($statut) {
        'BROUILLON' => ['classe' => 'statut-brouillon', 'libelle' => 'Brouillon'],
        'SOUMISE' => ['classe' => 'statut-attente', 'libelle' => 'En attente de validation (Parrain)'],
        'VALIDEE_PARRAIN' => ['classe' => 'statut-attente', 'libelle' => 'En attente de validation (Responsable)'],
        'VALIDEE_RESPONSABLE' => ['classe' => 'statut-attente', 'libelle' => 'En attente de validation (Direction)'],
        'VALIDEE' => ['classe' => 'statut-validee', 'libelle' => 'Validée'],
        'REFUSEE' => ['classe' => 'statut-refusee', 'libelle' => 'Refusée'],
        'REALISEE' => ['classe' => 'statut-realisee', 'libelle' => 'Réalisée'],
        'ARCHIVEE' => ['classe' => 'statut-archivee', 'libelle' => 'Archivée'],
        default => ['classe' => 'statut-brouillon', 'libelle' => $statut],
    };
@endphp

<span class="badge {{ $config['classe'] }}">{{ $config['libelle'] }}</span>
