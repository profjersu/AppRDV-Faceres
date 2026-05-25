<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold">Viagens</h1>
            <p class="mt-1 text-sm text-slate-500">Solicitações e prestações de contas.</p>
        </div>
    </x-slot>

    <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col justify-between gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center">
            <form method="GET" class="flex gap-2">
                <select name="status" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-red-800 focus:ring-red-800">
                    <option value="">Todos os status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold hover:bg-slate-100">Filtrar</button>
            </form>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('travels.create') }}" class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Nova viagem</a>
            @else
                <a href="{{ route('expenses.quick-create') }}" class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Cadastrar NF/Cupom</a>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr><th class="px-5 py-3">Viagem</th><th class="px-5 py-3">Colaborador</th><th class="px-5 py-3">Período</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Saldo</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($travels as $travel)
                        @php($total = $travel->expenses->sum('amount'))
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4"><a href="{{ route('travels.show', $travel) }}" class="font-semibold hover:text-red-800">{{ $travel->destination }}</a><p class="text-xs text-slate-500">{{ $travel->company?->name }}</p></td>
                            <td class="px-5 py-4">{{ $travel->collaborator_name }}</td>
                            <td class="px-5 py-4">{{ $travel->starts_at?->format('d/m/Y') }} a {{ $travel->ends_at?->format('d/m/Y') }}</td>
                            <td class="px-5 py-4"><x-ui.status-badge :status="$travel->status" :labels="$statuses" /></td>
                            <td class="px-5 py-4 text-right">
                                <span class="font-semibold">R$ {{ number_format($travel->advance_amount - $total, 2, ',', '.') }}</span>
                                <p class="text-xs text-slate-500">Gasto: R$ {{ number_format($total, 2, ',', '.') }}</p>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Nenhuma viagem cadastrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-5">{{ $travels->links() }}</div>
    </section>
</x-app-layout>

