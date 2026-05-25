<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">Editar empresa</h1></x-slot>
    <form method="POST" action="{{ route('companies.update', $company) }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @method('PUT')
        @include('companies._form')
    </form>
</x-app-layout>

