<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">Editar viagem</h1></x-slot>
    <form method="POST" action="{{ route('travels.update', $travel) }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @method('PUT')
        @include('travels._form')
    </form>
</x-app-layout>

