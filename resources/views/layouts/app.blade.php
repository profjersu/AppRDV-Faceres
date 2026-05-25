<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Despesas de Viagem') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 font-sans text-slate-900 antialiased">
        <div class="min-h-screen lg:flex">
            <aside class="border-b border-slate-200 bg-white lg:fixed lg:inset-y-0 lg:left-0 lg:w-72 lg:border-b-0 lg:border-r">
                <div class="flex h-16 items-center justify-between px-5 lg:h-20">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-lg bg-red-900 text-sm font-bold text-white">DV</span>
                        <span>
                            <span class="block text-sm font-bold">Despesas de Viagem</span>
                            <span class="block text-xs text-slate-500">{{ auth()->user()?->canApproveTravelers() ? 'Área de aprovação' : 'Área do colaborador' }}</span>
                        </span>
                    </a>
                </div>

                @php
                    $links = [
                        ['route' => 'dashboard', 'label' => 'Dashboard'],
                        ['route' => 'travels.index', 'label' => 'Viagens'],
                        ['route' => 'travelers.index', 'label' => 'Viajantes'],
                        ['route' => 'help', 'label' => 'Ajuda'],
                    ];

                    if (auth()->user()->isAdmin()) {
                        array_splice($links, 2, 0, [
                            ['route' => 'companies.index', 'label' => 'Empresas'],
                            ['route' => 'cost-centers.index', 'label' => 'Centros de custo'],
                            ['route' => 'expense-categories.index', 'label' => 'Categorias'],
                        ]);
                    }
                @endphp

                <nav class="flex gap-2 overflow-x-auto px-4 pb-4 lg:block lg:space-y-1 lg:overflow-visible lg:px-3">
                    @foreach ($links as $link)
                        <a href="{{ route($link['route']) }}" class="block whitespace-nowrap rounded-lg px-4 py-2.5 text-sm font-medium {{ request()->routeIs($link['route']) || (str_contains($link['route'], '.') && request()->routeIs(str($link['route'])->before('.').'.*')) ? 'bg-red-50 text-red-800' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-950' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            <div class="min-h-screen flex-1 lg:pl-72">
                <header class="sticky top-0 z-10 border-b border-slate-200 bg-white/90 backdrop-blur">
                    <div class="flex min-h-16 items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
                        <div>
                            @isset($header)
                                {{ $header }}
                            @else
                                <h1 class="text-xl font-semibold">Painel</h1>
                            @endisset
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="hidden text-right sm:block">
                                <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                                <p class="text-xs capitalize text-slate-500">{{ auth()->user()->role }}</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Sair</button>
                            </form>
                        </div>
                    </div>
                </header>

                <main class="px-4 py-6 sm:px-6 lg:px-8">
                    @if (session('success'))
                        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-900">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                            <p class="font-semibold">Revise os campos destacados.</p>
                            <ul class="mt-2 list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>

