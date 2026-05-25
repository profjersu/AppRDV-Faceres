@props(['status', 'labels' => []])

@php
    $colors = [
        'rascunho' => 'bg-slate-100 text-slate-700',
        'enviada' => 'bg-blue-100 text-blue-700',
        'aprovada' => 'bg-green-100 text-green-700',
        'prestacao' => 'bg-cyan-100 text-cyan-700',
        'correcao' => 'bg-amber-100 text-amber-800',
        'finalizada' => 'bg-violet-100 text-violet-700',
        'reembolsada' => 'bg-teal-100 text-teal-700',
        'cancelada' => 'bg-red-100 text-red-700',
        'pendente' => 'bg-amber-100 text-amber-800',
        'aprovado' => 'bg-green-100 text-green-700',
        'reprovado' => 'bg-red-100 text-red-700',
        'reprovada' => 'bg-red-100 text-red-700',
        'sem_comprovante' => 'bg-orange-100 text-orange-800',
    ];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $colors[$status] ?? 'bg-slate-100 text-slate-700' }}">
    {{ $labels[$status] ?? str($status)->replace('_', ' ')->title() }}
</span>
