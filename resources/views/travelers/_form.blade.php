@csrf

<div class="grid gap-5 lg:grid-cols-3">
    <label class="block">
        <span class="text-sm font-medium text-slate-700">Nome completo <x-ui.field-help text="Nome do viajante que poderá ser vinculado a uma viagem." /></span>
        <input name="name" value="{{ old('name', $traveler->name) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">E-mail <x-ui.field-help text="E-mail de contato do viajante." /></span>
        <input type="email" name="email" value="{{ old('email', $traveler->email) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">CPF <x-ui.field-help text="CPF usado na conferência de comprovantes." /></span>
        <input name="document" value="{{ old('document', $traveler->document) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Telefone <x-ui.field-help text="Contato para dúvidas sobre viagens e comprovantes." /></span>
        <input name="phone" value="{{ old('phone', $traveler->phone) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Cargo <x-ui.field-help text="Cargo ou função do viajante." /></span>
        <input name="position" value="{{ old('position', $traveler->position) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">Departamento <x-ui.field-help text="Área ou setor do viajante." /></span>
        <input name="department" value="{{ old('department', $traveler->department) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>

    <label class="block lg:col-span-3">
        <span class="text-sm font-medium text-slate-700">Chave Pix <x-ui.field-help text="Chave Pix que poderá ser usada em reembolsos." /></span>
        <input name="pix_key" value="{{ old('pix_key', $traveler->pix_key) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>

    <label class="block lg:col-span-3">
        <span class="text-sm font-medium text-slate-700">Observações <x-ui.field-help text="Informações complementares para análise do administrador." /></span>
        <textarea name="notes" rows="4" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">{{ old('notes', $traveler->notes) }}</textarea>
    </label>
</div>

<div class="mt-6 flex items-center gap-3">
    <button class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Salvar viajante</button>
    <a href="{{ route('travelers.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cancelar</a>
</div>
