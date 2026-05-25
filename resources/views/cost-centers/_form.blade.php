@csrf

<div class="grid gap-5 sm:grid-cols-2">
    <label class="block sm:col-span-2">
        <span class="text-sm font-medium text-slate-700">Empresa <x-ui.field-help text="Empresa à qual o centro de custo pertence." /></span>
        <select name="company_id" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
            <option value="">Selecione</option>
            @foreach ($companies as $company)
                <option value="{{ $company->id }}" @selected(old('company_id', $costCenter->company_id) == $company->id)>{{ $company->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="block">
        <span class="text-sm font-medium text-slate-700">Código <x-ui.field-help text="Código interno do centro de custo." /></span>
        <input name="code" value="{{ old('code', $costCenter->code) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>
    <label class="block">
        <span class="text-sm font-medium text-slate-700">Nome <x-ui.field-help text="Descrição do centro de custo." /></span>
        <input name="name" value="{{ old('name', $costCenter->name) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>
    <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
        <input type="checkbox" name="active" value="1" @checked(old('active', $costCenter->exists ? $costCenter->active : true)) class="rounded border-slate-300 text-red-800 focus:ring-red-800">
        Centro ativo
    </label>
</div>

<div class="mt-6 flex items-center gap-3">
    <button class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Salvar</button>
    <a href="{{ route('cost-centers.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cancelar</a>
</div>

