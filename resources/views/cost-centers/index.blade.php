<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold">Centros de custo</h1>
            <p class="mt-1 text-sm text-slate-500">Organize despesas por area ou projeto.</p>
        </div>
    </x-slot>

    <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="flex justify-between gap-3 border-b border-slate-200 p-5">
            <h2 class="text-base font-semibold">Lista de centros</h2>
            <a href="{{ route('cost-centers.create') }}" class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Novo centro</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr><th class="px-5 py-3">Código</th><th class="px-5 py-3">Nome</th><th class="px-5 py-3">Empresa</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Ações</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($costCenters as $costCenter)
                        <tr>
                            <td class="px-5 py-4 font-semibold">{{ $costCenter->code }}</td>
                            <td class="px-5 py-4">{{ $costCenter->name }}</td>
                            <td class="px-5 py-4">{{ $costCenter->company?->name }}</td>
                            <td class="px-5 py-4">{{ $costCenter->active ? 'Ativo' : 'Inativo' }}</td>
                            <td class="px-5 py-4 text-right"><a href="{{ route('cost-centers.edit', $costCenter) }}" class="text-sm font-semibold text-red-800 hover:text-red-950">Editar</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Nenhum centro cadastrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-5">{{ $costCenters->links() }}</div>
    </section>
</x-app-layout>

