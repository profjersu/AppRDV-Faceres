<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold">Editar viajante</h1>
            <p class="mt-1 text-sm text-slate-500">Atualize os dados cadastrais do viajante.</p>
        </div>
    </x-slot>

    <form method="POST" action="{{ route('travelers.update', $traveler) }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @method('PUT')
        @include('travelers._form')
    </form>
</x-app-layout>
