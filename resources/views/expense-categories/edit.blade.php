<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">Editar categoria</h1></x-slot>
    <form method="POST" action="{{ route('expense-categories.update', $category) }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @method('PUT')
        @include('expense-categories._form')
    </form>
</x-app-layout>

