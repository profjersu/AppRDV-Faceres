<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">Nova categoria</h1></x-slot>
    <form method="POST" action="{{ route('expense-categories.store') }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @include('expense-categories._form')
    </form>
</x-app-layout>

