<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseCategoryRequest;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ExpenseCategoryController extends Controller
{
    public function index(): View
    {
        return view('expense-categories.index', [
            'categories' => ExpenseCategory::orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('expense-categories.create', ['category' => new ExpenseCategory()]);
    }

    public function store(StoreExpenseCategoryRequest $request): RedirectResponse
    {
        ExpenseCategory::create([
            ...$request->safe()->except(['requires_receipt', 'active']),
            'slug' => Str::slug($request->string('name')),
            'requires_receipt' => $request->boolean('requires_receipt', true),
            'active' => $request->boolean('active', true),
        ]);

        return redirect()->route('expense-categories.index')->with('success', 'Categoria cadastrada.');
    }

    public function show(ExpenseCategory $expenseCategory): RedirectResponse
    {
        return redirect()->route('expense-categories.edit', $expenseCategory);
    }

    public function edit(ExpenseCategory $expenseCategory): View
    {
        return view('expense-categories.edit', ['category' => $expenseCategory]);
    }

    public function update(StoreExpenseCategoryRequest $request, ExpenseCategory $expenseCategory): RedirectResponse
    {
        $expenseCategory->update([
            ...$request->safe()->except(['requires_receipt', 'active']),
            'slug' => Str::slug($request->string('name')),
            'requires_receipt' => $request->boolean('requires_receipt'),
            'active' => $request->boolean('active'),
        ]);

        return redirect()->route('expense-categories.index')->with('success', 'Categoria atualizada.');
    }

    public function destroy(ExpenseCategory $expenseCategory): RedirectResponse
    {
        $expenseCategory->delete();

        return redirect()->route('expense-categories.index')->with('success', 'Categoria removida.');
    }
}
