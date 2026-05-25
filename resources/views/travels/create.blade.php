<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">Nova viagem</h1></x-slot>
    <form method="POST" action="{{ route('travels.store') }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @include('travels._form')
    </form>
</x-app-layout>

