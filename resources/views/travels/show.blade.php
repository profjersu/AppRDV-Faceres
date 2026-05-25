<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold">{{ $travel->destination }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $travel->purpose }}</p>
        </div>
    </x-slot>

    @php
        $total = $travel->expenses->sum('amount');
        $balance = $travel->advance_amount - $total;
    @endphp

    <div class="grid gap-4 lg:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Adiantamento</p>
            <p class="mt-2 text-2xl font-bold">R$ {{ number_format($travel->advance_amount, 2, ',', '.') }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total gasto</p>
            <p class="mt-2 text-2xl font-bold">R$ {{ number_format($total, 2, ',', '.') }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">{{ $balance >= 0 ? 'Restituir a empresa' : 'Restituir colaborador' }}</p>
            <p class="mt-2 text-2xl font-bold {{ $balance >= 0 ? 'text-red-800' : 'text-amber-700' }}">R$ {{ number_format(abs($balance), 2, ',', '.') }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Status</p>
            <p class="mt-3"><x-ui.status-badge :status="$travel->status" :labels="$travelStatuses" /></p>
        </div>
    </div>

    <section class="mt-6 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-start">
            <div class="grid flex-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-3">
                <p><span class="block text-slate-500">Empresa</span><strong>{{ $travel->company?->name }}</strong></p>
                <p><span class="block text-slate-500">Colaborador</span><strong>{{ $travel->collaborator_name }}</strong></p>
                <p><span class="block text-slate-500">Cargo</span><strong>{{ $travel->position ?: '-' }}</strong></p>
                <p><span class="block text-slate-500">Período</span><strong>{{ $travel->starts_at?->format('d/m/Y') }} a {{ $travel->ends_at?->format('d/m/Y') }}</strong></p>
                <p><span class="block text-slate-500">Transporte</span><strong>{{ $travel->transport_mode }}</strong></p>
                <p><span class="block text-slate-500">Centro de custo</span><strong>{{ $travel->costCenter?->code }} {{ $travel->costCenter?->name }}</strong></p>
                <p><span class="block text-slate-500">Pix</span><strong>{{ $travel->pix_key ?: '-' }}</strong></p>
                <p><span class="block text-slate-500">Conta contábil / OI</span><strong>{{ $travel->accounting_account ?: '-' }}</strong></p>
            </div>
            @if (auth()->user()->isAdmin())
                <div class="flex flex-wrap gap-2 lg:justify-end">
                    <a href="{{ route('travels.edit', $travel) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold hover:bg-slate-100">Editar</a>
                    <form method="POST" action="{{ route('travels.submit', $travel) }}">@csrf<button class="rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-700">Enviar</button></form>
                    <form method="POST" action="{{ route('travels.approve', $travel) }}">@csrf<button class="rounded-lg bg-red-900 px-3 py-2 text-sm font-semibold text-white hover:bg-red-800">Aprovar</button></form>
                    <form method="POST" action="{{ route('travels.start-accounting', $travel) }}">@csrf<button class="rounded-lg bg-cyan-600 px-3 py-2 text-sm font-semibold text-white hover:bg-cyan-700">Prestação</button></form>
                    <form method="POST" action="{{ route('travels.finish', $travel) }}">@csrf<button class="rounded-lg bg-violet-600 px-3 py-2 text-sm font-semibold text-white hover:bg-violet-700">Finalizar</button></form>
                </div>
            @endif
        </div>
    </section>

    @if ($travel->participants->isNotEmpty())
        <section class="mt-6 rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 p-5">
                <h2 class="text-base font-semibold">Envolvidos na viagem</h2>
                <p class="mt-1 text-sm text-slate-500">Participantes e chaves Pix cadastradas pelo administrador.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                        <tr><th class="px-5 py-3">Nome</th><th class="px-5 py-3">Cargo</th><th class="px-5 py-3">CPF</th><th class="px-5 py-3">Pix</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($travel->participants as $participant)
                            <tr>
                                <td class="px-5 py-4 font-medium">{{ $participant->name }}</td>
                                <td class="px-5 py-4">{{ $participant->position ?: '-' }}</td>
                                <td class="px-5 py-4">{{ $participant->document ?: '-' }}</td>
                                <td class="px-5 py-4">{{ $participant->pix_key ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <section class="mt-6 rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col justify-between gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-base font-semibold">Despesas da viagem</h2>
                <p class="mt-1 text-sm text-slate-500">Lançamentos, comprovantes e status de conferência.</p>
            </div>
            <a href="{{ route('travels.expenses.create', $travel) }}" class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Nova despesa</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr><th class="px-5 py-3">Data</th><th class="px-5 py-3">Categoria</th><th class="px-5 py-3">Descrição</th><th class="px-5 py-3">Comprovante</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Valor</th><th class="px-5 py-3 text-right">Ações</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($travel->expenses as $expense)
                        <tr>
                            <td class="px-5 py-4">{{ $expense->spent_at?->format('d/m/Y') }}</td>
                            <td class="px-5 py-4">{{ $expense->category?->name }}</td>
                            <td class="px-5 py-4"><span class="font-medium">{{ $expense->description }}</span><p class="text-xs text-slate-500">{{ \App\Models\TravelExpense::DOCUMENT_TYPES[$expense->document_type] ?? 'Documento' }} {{ $expense->document_number ? 'nº '.$expense->document_number : '' }} · {{ $expense->payment_method }}</p></td>
                            <td class="px-5 py-4">
                                @forelse ($expense->attachments as $attachment)
                                    <a href="{{ asset('storage/'.$attachment->path) }}" target="_blank" class="block text-red-800 hover:text-red-950">{{ $attachment->original_name }}</a>
                                @empty
                                    <span class="text-slate-400">Sem arquivo</span>
                                @endforelse
                            </td>
                            <td class="px-5 py-4"><x-ui.status-badge :status="$expense->status" :labels="$expenseStatuses" /></td>
                            <td class="px-5 py-4 text-right font-semibold">R$ {{ number_format($expense->amount, 2, ',', '.') }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('travels.expenses.edit', [$travel, $expense]) }}" class="font-semibold text-red-800 hover:text-red-950">Editar</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">Nenhuma despesa lançada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>

