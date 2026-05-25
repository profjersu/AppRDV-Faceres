@csrf

<div class="grid gap-5 lg:grid-cols-3">
    <label class="block">
        <span class="text-sm font-medium text-slate-700">Data da despesa <x-ui.field-help text="Data em que o gasto ocorreu." /></span>
        <input type="date" name="spent_at" value="{{ old('spent_at', optional($expense->spent_at)->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>
    <label class="block">
        <span class="text-sm font-medium text-slate-700">Categoria <x-ui.field-help text="Classificação do gasto: alimentação, combustível, hospedagem etc." /></span>
        <select name="expense_category_id" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
            <option value="">Selecione</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('expense_category_id', $expense->expense_category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="block">
        <span class="text-sm font-medium text-slate-700">Status <x-ui.field-help text="Situação atual da conferência da despesa." /></span>
        <select name="status" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $expense->status ?: 'pendente') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label class="block">
        <span class="text-sm font-medium text-slate-700">Tipo de documento <x-ui.field-help text="O colaborador pode lançar Nota Fiscal, Cupom fiscal, recibo ou outro comprovante." /></span>
        <select name="document_type" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
            @foreach ($documentTypes as $value => $label)
                <option value="{{ $value }}" @selected(old('document_type', $expense->document_type ?: 'cupom_fiscal') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label class="block">
        <span class="text-sm font-medium text-slate-700">Número do documento <x-ui.field-help text="Número da NF, cupom fiscal, recibo ou comprovante." /></span>
        <input name="document_number" value="{{ old('document_number', $expense->document_number) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>
    <label class="block">
        <span class="text-sm font-medium text-slate-700">Valor <x-ui.field-help text="Valor total da despesa." /></span>
        <input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount', $expense->amount) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>
    <label class="block">
        <span class="text-sm font-medium text-slate-700">Forma de pagamento <x-ui.field-help text="Exemplo: Pix, cartão corporativo, cartão pessoal ou dinheiro." /></span>
        <input name="payment_method" value="{{ old('payment_method', $expense->payment_method) }}" placeholder="Pix, cartão, dinheiro..." class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>
    <label class="block">
        <span class="text-sm font-medium text-slate-700">CPF no comprovante <x-ui.field-help text="CPF/CNPJ que aparece no documento fiscal, se houver." /></span>
        <input name="receipt_cpf" value="{{ old('receipt_cpf', $expense->receipt_cpf) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>
    <label class="block">
        <span class="text-sm font-medium text-slate-700">Comprovante <x-ui.field-help text="Anexe PDF, JPG, PNG ou WEBP até 5 MB." /></span>
        <input type="file" name="receipt" accept=".pdf,.jpg,.jpeg,.png,.webp" class="mt-1 w-full rounded-lg border border-slate-300 bg-white p-2 text-sm shadow-sm focus:border-red-800 focus:ring-red-800">
    </label>
    <label class="block lg:col-span-3">
        <span class="text-sm font-medium text-slate-700">Descrição <x-ui.field-help text="Explique rapidamente o motivo do gasto." /></span>
        <input name="description" value="{{ old('description', $expense->description) }}" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
    </label>
</div>

<div class="mt-6 flex items-center gap-3">
    <button class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Salvar despesa</button>
    <a href="{{ $travel ? route('travels.show', $travel) : route('dashboard') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cancelar</a>
</div>

