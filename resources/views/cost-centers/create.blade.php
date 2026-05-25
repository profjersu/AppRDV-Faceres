<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">Novo centro de custo</h1></x-slot>
    <form method="POST" action="{{ route('cost-centers.store') }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @include('cost-centers._form')
    </form>
</x-app-layout>

