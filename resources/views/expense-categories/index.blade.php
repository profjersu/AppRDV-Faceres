<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold">Categorias de despesas</h1>
            <p class="mt-1 text-sm text-slate-500">Classifique os gastos da prestacao de contas.</p>
        </div>
    </x-slot>

    <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="flex justify-between gap-3 border-b border-slate-200 p-5">
            <h2 class="text-base font-semibold">Lista de categorias</h2>
            <a href="{{ route('expense-categories.create') }}" class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Nova categoria</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr><th class="px-5 py-3">Nome</th><th class="px-5 py-3">Comprovante</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Ações</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="px-5 py-4 font-medium">{{ $category->name }}</td>
                            <td class="px-5 py-4">{{ $category->requires_receipt ? 'Obrigatório' : 'Opcional' }}</td>
                            <td class="px-5 py-4">{{ $category->active ? 'Ativa' : 'Inativa' }}</td>
                            <td class="px-5 py-4 text-right"><a href="{{ route('expense-categories.edit', $category) }}" class="text-sm font-semibold text-red-800 hover:text-red-950">Editar</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">Nenhuma categoria cadastrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-5">{{ $categories->links() }}</div>
    </section>
</x-app-layout>

