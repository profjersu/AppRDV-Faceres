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
        <div class="flex min-h-screen flex-col items-center justify-center px-4 py-8">
            <div class="mb-6 text-center">
                <a href="/" class="mx-auto grid h-14 w-14 place-items-center rounded-xl bg-red-900 text-lg font-bold text-white">DV</a>
                <h1 class="mt-4 text-2xl font-bold">Despesas de Viagem</h1>
                <p class="mt-1 text-sm text-slate-500">Controle de viagens, comprovantes e reembolsos.</p>
            </div>

            <div class="w-full max-w-md rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>

