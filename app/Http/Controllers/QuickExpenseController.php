<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTravelExpenseRequest;
use App\Models\Attachment;
use App\Models\ExpenseCategory;
use App\Models\TravelExpense;
use App\Models\TravelRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class QuickExpenseController extends Controller
{
    public function create(Request $request): View
    {
        return view('expenses.quick-create', [
            'travels' => $this->availableTravels($request),
            'expense' => new TravelExpense([
                'spent_at' => now(),
                'document_type' => 'cupom_fiscal',
            ]),
            'categories' => ExpenseCategory::where('active', true)->orderBy('name')->get(),
            'statuses' => TravelExpense::STATUSES,
            'documentTypes' => TravelExpense::DOCUMENT_TYPES,
            'qrContent' => $request->string('qr')->toString(),
            'travel' => null,
        ]);
    }

    public function store(StoreTravelExpenseRequest $request): RedirectResponse
    {
        $validated = $request->validate([
            'travel_request_id' => ['required', 'exists:travel_requests,id'],
        ]);

        $travel = TravelRequest::findOrFail($validated['travel_request_id']);
        abort_unless($this->canAccessTravel($request, $travel), 403);

        $expense = $travel->expenses()->create([
            ...$request->safe()->except('receipt'),
            'status' => $request->input('status', $request->hasFile('receipt') ? 'pendente' : 'sem_comprovante'),
        ]);

        $this->storeReceipt($request, $travel, $expense);

        return redirect()->route('travels.show', $travel)->with('success', 'NF/Cupom cadastrado com sucesso.');
    }

    public function qr(): View
    {
        return view('expenses.qr-code');
    }

    private function availableTravels(Request $request)
    {
        return TravelRequest::query()
            ->with('company')
            ->when(! $request->user()->isAdmin(), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('user_id', $request->user()->id)
                        ->orWhereHas('participants', fn ($participants) => $participants->where('user_id', $request->user()->id));
                });
            })
            ->whereNotIn('status', ['cancelada', 'finalizada', 'reembolsada'])
            ->latest()
            ->get();
    }

    private function canAccessTravel(Request $request, TravelRequest $travel): bool
    {
        return $request->user()->isAdmin()
            || $travel->user_id === $request->user()->id
            || $travel->participants()->where('user_id', $request->user()->id)->exists();
    }

    private function storeReceipt(StoreTravelExpenseRequest $request, TravelRequest $travel, TravelExpense $expense): void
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
