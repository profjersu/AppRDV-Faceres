@csrf

<div class="grid gap-5 sm:grid-cols-2">
    <label class="block sm:col-span-2">
        <span class="text-sm font-medium text-slate-700">Nome <x-ui.field-help text="Nome da categoria que será usada nas despesas." /></span>
        <input name="name" value="{{ old('name', $category->name) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>
    <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
        <input type="checkbox" name="requires_receipt" value="1" @checked(old('requires_receipt', $category->exists ? $category->requires_receipt : true)) class="rounded border-slate-300 text-red-800 focus:ring-red-800">
        Exige comprovante
    </label>
    <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
        <input type="checkbox" name="active" value="1" @checked(old('active', $category->exists ? $category->active : true)) class="rounded border-slate-300 text-red-800 focus:ring-red-800">
        Categoria ativa
    </label>
</div>

<div class="mt-6 flex items-center gap-3">
    <button class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Salvar</button>
    <a href="{{ route('expense-categories.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cancelar</a>
</div>

