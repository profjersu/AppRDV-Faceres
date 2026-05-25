<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">Nova empresa</h1></x-slot>
    <form method="POST" action="{{ route('companies.store') }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @include('companies._form')
    </form>
</x-app-layout>

