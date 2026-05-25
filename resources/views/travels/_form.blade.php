@csrf

@php
    $participants = old('participants', $travel->exists ? $travel->participants->toArray() : []);
    $participants = array_pad($participants, auth()->user()->isAdmin() ? 5 : 1, []);
@endphp

@if (auth()->user()->isAdmin())
    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-950">
        <strong>Modo administrador:</strong> você pode cadastrar a viagem em nome de um colaborador e informar o Pix dos envolvidos.
    </div>
@endif

<div class="grid gap-5 lg:grid-cols-3">
    <label class="block">
        <span class="text-sm font-medium text-slate-700">Empresa <x-ui.field-help text="Empresa responsável pela viagem." /></span>
        <select name="company_id" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
            <option value="">Selecione</option>
            @foreach ($companies as $company)
                <option value="{{ $company->id }}" @selected(old('company_id', $travel->company_id) == $company->id)>{{ $company->name }}</option>
            @endforeach
        </select>
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Centro de custo <x-ui.field-help text="Centro de custo que receberá a despesa." /></span>
        <select name="cost_center_id" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
            <option value="">Sem centro</option>
            @foreach ($costCenters as $costCenter)
                <option value="{{ $costCenter->id }}" @selected(old('cost_center_id', $travel->cost_center_id) == $costCenter->id)>{{ $costCenter->code }} - {{ $costCenter->name }}</option>
            @endforeach
        </select>
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Status <x-ui.field-help text="Etapa atual da solicitação." /></span>
        <select name="status" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $travel->status ?: 'rascunho') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Colaborador principal <x-ui.field-help text="Pessoa responsável pela prestação de contas." /></span>
        <input name="collaborator_name" value="{{ old('collaborator_name', $travel->collaborator_name) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Cargo <x-ui.field-help text="Cargo do colaborador principal." /></span>
        <input name="position" value="{{ old('position', $travel->position) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Chave Pix principal <x-ui.field-help text="Pix usado para reembolso do responsável pela viagem." /></span>
        <input name="pix_key" value="{{ old('pix_key', $travel->pix_key) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Local/Destino <x-ui.field-help text="Cidade, unidade ou local onde ocorrerá a viagem." /></span>
        <input name="destination" value="{{ old('destination', $travel->destination) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Meio de transporte <x-ui.field-help text="Exemplo: carro, avião, ônibus, táxi ou aplicativo." /></span>
        <input name="transport_mode" value="{{ old('transport_mode', $travel->transport_mode) }}" placeholder="Carro, avião, ônibus..." class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Conta contábil / OI <x-ui.field-help text="Conta contábil ou ordem de investimento vinculada à viagem." /></span>
        <input name="accounting_account" value="{{ old('accounting_account', $travel->accounting_account) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>

    <label class="block lg:col-span-3">
        <span class="text-sm font-medium text-slate-700">Finalidade da viagem <x-ui.field-help text="Motivo da viagem para aprovação e relatório." /></span>
        <input name="purpose" value="{{ old('purpose', $travel->purpose) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Data de saída <x-ui.field-help text="Primeiro dia da viagem." /></span>
        <input type="date" name="starts_at" value="{{ old('starts_at', optional($travel->starts_at)->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Data de retorno <x-ui.field-help text="Último dia da viagem." /></span>
        <input type="date" name="ends_at" value="{{ old('ends_at', optional($travel->ends_at)->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Valor do adiantamento <x-ui.field-help text="Valor liberado antes da viagem." /></span>
        <input type="number" step="0.01" min="0" name="advance_amount" value="{{ old('advance_amount', $travel->advance_amount ?? 0) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Data do adiantamento <x-ui.field-help text="Data prevista ou solicitada do adiantamento." /></span>
        <input type="date" name="advance_date" value="{{ old('advance_date', optional($travel->advance_date)->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Liberação do adiantamento <x-ui.field-help text="Data em que o financeiro liberou o valor." /></span>
        <input type="date" name="advance_released_at" value="{{ old('advance_released_at', optional($travel->advance_released_at)->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>
</div>

@if (auth()->user()->isAdmin())
    <section class="mt-8 rounded-lg border border-slate-200 bg-slate-50 p-5">
        <div class="mb-4">
            <h2 class="text-base font-semibold">Envolvidos na viagem</h2>
            <p class="mt-1 text-sm text-slate-500">Informe os participantes e suas chaves Pix para facilitar a conferência do financeiro.</p>
        </div>

        <div class="space-y-4">
            @foreach ($participants as $index => $participant)
                <div class="grid gap-3 rounded-lg border border-slate-200 bg-white p-4 lg:grid-cols-6">
                    <label class="block">
                        <span class="text-xs font-semibold text-slate-600">Viajante aprovado <x-ui.field-help text="Selecione um viajante já aprovado pelo administrador." /></span>
                        <select name="participants[{{ $index }}][traveler_id]" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-red-800 focus:ring-red-800">
                            <option value="">Selecionar</option>
                            @foreach ($travelers as $approvedTraveler)
                                <option value="{{ $approvedTraveler->id }}" @selected(($participant['traveler_id'] ?? null) == $approvedTraveler->id)>{{ $approvedTraveler->name }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="block">
                        <span class="text-xs font-semibold text-slate-600">Usuário <x-ui.field-help text="Opcional: vincula este participante a um usuário cadastrado." /></span>
                        <select name="participants[{{ $index }}][user_id]" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-red-800 focus:ring-red-800">
                            <option value="">Sem vínculo</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected(($participant['user_id'] ?? null) == $user->id)>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block">
                        <span class="text-xs font-semibold text-slate-600">Nome <x-ui.field-help text="Nome do participante." /></span>
                        <input name="participants[{{ $index }}][name]" value="{{ $participant['name'] ?? '' }}" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-red-800 focus:ring-red-800">
                    </label>
                    <label class="block">
                        <span class="text-xs font-semibold text-slate-600">Cargo <x-ui.field-help text="Cargo ou função do participante." /></span>
                        <input name="participants[{{ $index }}][position]" value="{{ $participant['position'] ?? '' }}" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-red-800 focus:ring-red-800">
                    </label>
                    <label class="block">
                        <span class="text-xs font-semibold text-slate-600">CPF <x-ui.field-help text="CPF para conferência." /></span>
                        <input name="participants[{{ $index }}][document]" value="{{ $participant['document'] ?? '' }}" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-red-800 focus:ring-red-800">
                    </label>
                    <label class="block">
                        <span class="text-xs font-semibold text-slate-600">Pix <x-ui.field-help text="Chave Pix do participante." /></span>
                        <input name="participants[{{ $index }}][pix_key]" value="{{ $participant['pix_key'] ?? '' }}" class="mt-1 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-red-800 focus:ring-red-800">
                    </label>
                </div>
            @endforeach
        </div>
    </section>
@endif

<div class="mt-6 flex items-center gap-3">
    <button class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Salvar viagem</button>
    <a href="{{ route('travels.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cancelar</a>
</div>

