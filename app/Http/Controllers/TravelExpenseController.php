<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTravelExpenseRequest;
use App\Http\Requests\UpdateTravelExpenseRequest;
use App\Models\Attachment;
use App\Models\ExpenseCategory;
use App\Models\TravelExpense;
use App\Models\TravelRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TravelExpenseController extends Controller
{
    public function create(Request $request, TravelRequest $travel): View
    {
        abort_unless($this->canAccessTravel($request, $travel), 403);

        return view('expenses.create', [
            'travel' => $travel,
            'expense' => new TravelExpense([
                'spent_at' => now(),
                'document_type' => 'cupom_fiscal',
            ]),
            'categories' => ExpenseCategory::where('active', true)->orderBy('name')->get(),
            'statuses' => TravelExpense::STATUSES,
            'documentTypes' => TravelExpense::DOCUMENT_TYPES,
        ]);
    }

    public function store(StoreTravelExpenseRequest $request, TravelRequest $travel): RedirectResponse
    {
        abort_unless($this->canAccessTravel($request, $travel), 403);

        $expense = $travel->expenses()->create([
            ...$request->safe()->except('receipt'),
            'status' => $request->input('status', $request->hasFile('receipt') ? 'pendente' : 'sem_comprovante'),
        ]);

        $this->storeReceipt($request, $travel, $expense);

        return redirect()->route('travels.show', $travel)->with('success', 'Despesa lançada com sucesso.');
    }

    public function edit(Request $request, TravelRequest $travel, TravelExpense $expense): View
    {
        abort_unless($this->canAccessTravel($request, $travel), 403);

        return view('expenses.edit', [
            'travel' => $travel,
            'expense' => $expense,
            'categories' => ExpenseCategory::where('active', true)->orderBy('name')->get(),
            'statuses' => TravelExpense::STATUSES,
            'documentTypes' => TravelExpense::DOCUMENT_TYPES,
        ]);
    }

    public function update(UpdateTravelExpenseRequest $request, TravelRequest $travel, TravelExpense $expense): RedirectResponse
    {
        abort_unless($this->canAccessTravel($request, $travel), 403);

        $expense->update($request->safe()->except('receipt'));
        $this->storeReceipt($request, $travel, $expense);

        return redirect()->route('travels.show', $travel)->with('success', 'Despesa atualizada com sucesso.');
    }

    public function destroy(Request $request, TravelRequest $travel, TravelExpense $expense): RedirectResponse
    {
        abort_unless($this->canAccessTravel($request, $travel), 403);

        foreach ($expense->attachments as $attachment) {
            Storage::disk('public')->delete($attachment->path);
        }

        $expense->delete();

        return redirect()->route('travels.show', $travel)->with('success', 'Despesa removida com sucesso.');
    }

    private function canAccessTravel(Request $request, TravelRequest $travel): bool
    {
        return $request->user()->isAdmin()
            || $travel->user_id === $request->user()->id
            || $travel->participants()->where('user_id', $request->user()->id)->exists();
    }

    private function storeReceipt($request, TravelRequest $travel, TravelExpense $expense): void
    {
        if (! $request->hasFile('receipt')) {
            return;
        }

        $file = $request->file('receipt');
        $path = $file->store("receipts/travel-{$travel->id}", 'public');

        Attachment::create([
            'travel_expense_id' => $expense->id,
            'travel_request_id' => $travel->id,
            'uploaded_by' => $request->user()->id,
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);
    }
}
