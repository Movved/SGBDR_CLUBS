@php
    $colors = match($code) {
        'VALIDEE'=>'bg-[#DCFCE7] text-[#166534]',
        'REFUSEE'=>'bg-[#FEE2E2] text-[#991B1B]',
        'REALISEE'=>'bg-[#DBEAFE] text-[#1E40AF]',
        'ARCHIVEE'=>'bg-[#F4F4F5] text-[#52525B]',
        'BROUILLON'=>'bg-[#F1F5F9] text-[#475569]',
        default=>'bg-[#FEF3C7] text-[#92400E]',
    };
    $label = match($code) {
        'VALIDEE'=>'Validée','REALISEE'=>'Réalisée','REFUSEE'=>'Refusée',
        'ARCHIVEE'=>'Archivée','BROUILLON'=>'Brouillon',default=>'En attente de validation',
    };
@endphp
<span class="inline-flex items-center gap-2 whitespace-nowrap rounded-full px-3 py-1 text-sm font-medium {{ $colors }}">
    <span class="h-2 w-2 rounded-full bg-current"></span>{{ $label }}
</span>
