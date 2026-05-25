<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold">Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">Visão geral das viagens, despesas e cadastros.</p>
        </div>
    </x-slot>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ([
            ['label' => 'Viagens', 'value' => $totalTravels],
            ['label' => 'Pendentes', 'value' => $pendingTravels],
            ['label' => 'Total gasto', 'value' => 'R$ '.number_format($totalExpenses, 2, ',', '.')],
            ['label' => 'Empresas', 'value' => $companies],
            ['label' => 'Categorias', 'value' => $categories],
        ] as $card)
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                <p class="mt-3 text-2xl font-bold tracking-normal text-slate-950">{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>

    <section class="mt-6 rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col justify-between gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-base font-semibold">Viagens recentes</h2>
                <p class="mt-1 text-sm text-slate-500">Últimos lançamentos com totais calculados.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('travels.create') }}" class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Nova viagem</a>
                @else
                    <a href="{{ route('expenses.quick-create') }}" class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Cadastrar NF/Cupom</a>
                    <a href="{{ route('expenses.qr-code') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Ler QR Code</a>
                @endif
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Destino</th>
                        <th class="px-5 py-3">Empresa</th>
                        <th class="px-5 py-3">Período</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Gasto</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentTravels as $travel)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <a href="{{ route('travels.show', $travel) }}" class="font-medium text-slate-950 hover:text-red-800">{{ $travel->destination }}</a>
                                <p class="text-xs text-slate-500">{{ $travel->purpose }}</p>
                            </td>
                            <td class="px-5 py-4">{{ $travel->company?->name }}</td>
                            <td class="px-5 py-4">{{ $travel->starts_at?->format('d/m/Y') }} a {{ $travel->ends_at?->format('d/m/Y') }}</td>
                            <td class="px-5 py-4"><x-ui.status-badge :status="$travel->status" :labels="\App\Models\TravelRequest::STATUSES" /></td>
                            <td class="px-5 py-4 text-right font-semibold">R$ {{ number_format($travel->expenses->sum('amount'), 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Nenhuma viagem cadastrada ainda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>

