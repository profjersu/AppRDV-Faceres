<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold">Empresas</h1>
            <p class="mt-1 text-sm text-slate-500">Cadastre as empresas usadas nas solicitacoes.</p>
        </div>
    </x-slot>

    <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="flex justify-between gap-3 border-b border-slate-200 p-5">
            <h2 class="text-base font-semibold">Lista de empresas</h2>
            <a href="{{ route('companies.create') }}" class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Nova empresa</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr><th class="px-5 py-3">Nome</th><th class="px-5 py-3">Documento</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Ações</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($companies as $company)
                        <tr>
                            <td class="px-5 py-4 font-medium">{{ $company->name }}<p class="text-xs font-normal text-slate-500">{{ $company->legal_name }}</p></td>
                            <td class="px-5 py-4">{{ $company->document ?: '-' }}</td>
                            <td class="px-5 py-4">{{ $company->active ? 'Ativa' : 'Inativa' }}</td>
                            <td class="px-5 py-4 text-right"><a href="{{ route('companies.edit', $company) }}" class="text-sm font-semibold text-red-800 hover:text-red-950">Editar</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">Nenhuma empresa cadastrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-5">{{ $companies->links() }}</div>
    </section>
</x-app-layout>

