@csrf

<div class="grid gap-5 sm:grid-cols-2">
    <label class="block">
        <span class="text-sm font-medium text-slate-700">Nome <x-ui.field-help text="Nome curto da empresa exibido nas telas." /></span>
        <input name="name" value="{{ old('name', $company->name) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>

    <label class="block">
        <span class="text-sm font-medium text-slate-700">CNPJ/Documento <x-ui.field-help text="Documento fiscal da empresa, se necessário." /></span>
        <input name="document" value="{{ old('document', $company->document) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>

    <label class="block sm:col-span-2">
        <span class="text-sm font-medium text-slate-700">Razão social <x-ui.field-help text="Nome legal completo da empresa." /></span>
        <input name="legal_name" value="{{ old('legal_name', $company->legal_name) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>

    <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
        <input type="checkbox" name="active" value="1" @checked(old('active', $company->exists ? $company->active : true)) class="rounded border-slate-300 text-red-800 focus:ring-red-800">
        Empresa ativa
    </label>
</div>

<div class="mt-6 flex items-center gap-3">
    <button class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Salvar</button>
    <a href="{{ route('companies.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cancelar</a>
</div>

