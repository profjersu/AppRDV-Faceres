<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold">Editar despesa</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $travel->destination }}</p>
        </div>
    </x-slot>
    <form method="POST" action="{{ route('travels.expenses.update', [$travel, $expense]) }}" enctype="multipart/form-data" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @method('PUT')
        @include('expenses._form')
    </form>
</x-app-layout>

