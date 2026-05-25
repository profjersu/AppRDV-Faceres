<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold">Viajantes</h1>
            <p class="mt-1 text-sm text-slate-500">{{ auth()->user()->canApproveTravelers() ? 'Aprove ou reprove viajantes cadastrados.' : 'Cadastre viajantes para aprovação do financeiro.' }}</p>
        </div>
    </x-slot>

    <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col justify-between gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center">
            <form method="GET" class="flex flex-col gap-2 sm:flex-row">
                <select name="status" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-red-800 focus:ring-red-800">
                    <option value="">Todos</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>

                @if (auth()->user()->canApproveTravelers())
                    <select name="purpose" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-red-800 focus:ring-red-800">
                        <option value="">Todos os motivos</option>
                        @foreach ($purposes as $purpose)
                            <option value="{{ $purpose }}" @selected(request('purpose') === $purpose)>{{ $purpose }}</option>
                        @endforeach
                    </select>
                @endif

                <button class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold hover:bg-slate-100">Filtrar</button>
            </form>

            <a href="{{ route('travelers.create') }}" class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Novo viajante</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Viajante</th>
                        <th class="px-5 py-3">Contato</th>
                        <th class="px-5 py-3">Pix</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Solicitado por</th>
                        <th class="px-5 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($travelers as $traveler)
                        <tr class="align-top">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-950">{{ $traveler->name }}</p>
                                <p class="text-xs text-slate-500">{{ $traveler->document ?: 'CPF não informado' }}</p>
                                <p class="text-xs text-slate-500">{{ $traveler->position ?: 'Cargo não informado' }} {{ $traveler->department ? '- '.$traveler->department : '' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p>{{ $traveler->email ?: '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $traveler->phone ?: '-' }}</p>
                            </td>
                            <td class="px-5 py-4">{{ $traveler->pix_key ?: '-' }}</td>
                            <td class="px-5 py-4"><x-ui.status-badge :status="$traveler->status" :labels="$statuses" /></td>
                            <td class="px-5 py-4">{{ $traveler->creator?->name ?: '-' }}</td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('travelers.edit', $traveler) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">Editar</a>

                                    @if (auth()->user()->canApproveTravelers() && $traveler->status !== 'aprovado')
                                        <form method="POST" action="{{ route('travelers.approve', $traveler) }}">
                                            @csrf
                                            <button class="rounded-lg bg-red-900 px-3 py-2 text-xs font-semibold text-white hover:bg-red-800">Aprovar</button>
                                        </form>
                                    @endif

                                    @if (auth()->user()->canApproveTravelers() && $traveler->status !== 'reprovado')
                                        <form method="POST" action="{{ route('travelers.reject', $traveler) }}">
                                            @csrf
                                            <button class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-800 hover:bg-red-50">Reprovar</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">Nenhum viajante cadastrado ainda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 p-5">{{ $travelers->links() }}</div>
    </section>
</x-app-layout>
