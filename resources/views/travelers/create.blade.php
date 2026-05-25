<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold">Novo viajante</h1>
            <p class="mt-1 text-sm text-slate-500">Cadastre os dados do viajante para análise do administrador.</p>
        </div>
    </x-slot>

    <form method="POST" action="{{ route('travelers.store') }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @include('travelers._form')
    </form>
</x-app-layout>
