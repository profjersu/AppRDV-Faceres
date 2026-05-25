@props(['text'])

<span {{ $attributes->merge(['class' => 'ml-1 inline-flex h-5 w-5 items-center justify-center rounded-full border border-slate-300 text-xs font-bold text-slate-500']) }} title="{{ $text }}">
    ?
</span>

