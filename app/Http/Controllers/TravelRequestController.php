<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTravelRequestRequest;
use App\Http\Requests\UpdateTravelRequestRequest;
use App\Models\Company;
use App\Models\CostCenter;
use App\Models\ExpenseCategory;
use App\Models\TravelExpense;
use App\Models\TravelRequest;
use App\Models\Traveler;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TravelRequestController extends Controller
{
    public function index(Request $request): View
    {
        $travels = TravelRequest::query()
            ->with(['company', 'user', 'expenses', 'participants'])
            ->when($request->user()->isCollaborator(), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('user_id', $request->user()->id)
                        ->orWhereHas('participants', fn ($participants) => $participants->where('user_id', $request->user()->id));
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('travels.index', [
            'travels' => $travels,
            'statuses' => TravelRequest::STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        return view('travels.create', [
            'travel' => new TravelRequest([
                'collaborator_name' => '',
                'advance_amount' => 0,
            ]),
            'companies' => Company::where('active', true)->orderBy('name')->get(),
            'costCenters' => CostCenter::where('active', true)->with('company')->orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
            'travelers' => Traveler::where('status', 'aprovado')->orderBy('name')->get(),
            'statuses' => TravelRequest::STATUSES,
        ]);
    }

    public function store(StoreTravelRequestRequest $request): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validated();
        $participants = $validated['participants'] ?? [];
        unset($validated['participants']);

        $travel = TravelRequest::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'status' => $request->input('status', 'rascunho'),
        ]);

        $this->syncParticipants($travel, $participants);

        return redirect()->route('travels.show', $travel)->with('success', 'Viagem criada com sucesso.');
    }

    public function show(TravelRequest $travel): View
    {
        abort_unless($this->canAccessTravel(request(), $travel), 403);

        $travel->load(['company', 'costCenter', 'user', 'participants.user', 'expenses.category', 'expenses.attachments']);

        return view('travels.show', [
            'travel' => $travel,
            'categories' => ExpenseCategory::where('active', true)->orderBy('name')->get(),
            'travelStatuses' => TravelRequest::STATUSES,
            'expenseStatuses' => TravelExpense::STATUSES,
        ]);
    }

    public function edit(Request $request, TravelRequest $travel): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $travel->load('participants');

        return view('travels.edit', [
            'travel' => $travel,
            'companies' => Company::where('active', true)->orderBy('name')->get(),
            'costCenters' => CostCenter::where('active', true)->with('company')->orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
            'travelers' => Traveler::where('status', 'aprovado')->orderBy('name')->get(),
            'statuses' => TravelRequest::STATUSES,
        ]);
    }

    public function update(UpdateTravelRequestRequest $request, TravelRequest $travel): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validated();
        $participants = $validated['participants'] ?? [];
        unset($validated['participants']);

        $travel->update($validated);
        $this->syncParticipants($travel, $participants);

        return redirect()->route('travels.show', $travel)->with('success', 'Viagem atualizada com sucesso.');
    }

    public function destroy(Request $request, TravelRequest $travel): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $travel->delete();

        return redirect()->route('travels.index')->with('success', 'Viagem removida com sucesso.');
    }

    public function submit(TravelRequest $travel): RedirectResponse
    {
        abort_unless(request()->user()->isAdmin(), 403);

        $travel->update([
            'status' => 'enviada',
            'submitted_at' => now(),
        ]);

        return back()->with('success', 'Viagem enviada para aprovação.');
    }

    public function approve(TravelRequest $travel): RedirectResponse
    {
        abort_unless(request()->user()->isAdmin(), 403);

        $travel->update([
            'status' => 'aprovada',
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Viagem aprovada.');
    }

    public function startAccounting(TravelRequest $travel): RedirectResponse
    {
        abort_unless(request()->user()->isAdmin(), 403);

        $travel->update(['status' => 'prestacao']);

        return back()->with('success', 'Prestação de contas iniciada.');
    }

    public function finish(TravelRequest $travel): RedirectResponse
    {
        abort_unless(request()->user()->isAdmin(), 403);

        $travel->update(['status' => 'finalizada']);

        return back()->with('success', 'Prestação finalizada.');
    }

    private function syncParticipants(TravelRequest $travel, array $participants): void
    {
        $travel->participants()->delete();

        foreach ($participants as $participant) {
            $traveler = filled($participant['traveler_id'] ?? null) ? Traveler::where('status', 'aprovado')->find($participant['traveler_id']) : null;
            $user = filled($participant['user_id'] ?? null) ? User::find($participant['user_id']) : null;
            $name = $participant['name'] ?? $traveler?->name ?? $user?->name;

            if (blank($name)) {
                continue;
            }

            $travel->participants()->create([
                'user_id' => $user?->id,
                'traveler_id' => $traveler?->id,
                'name' => $name,
                'position' => $participant['position'] ?? $traveler?->position ?? $user?->position,
                'document' => $participant['document'] ?? $traveler?->document ?? $user?->document,
                'pix_key' => $participant['pix_key'] ?? $traveler?->pix_key ?? $user?->pix_key,
                'notes' => $participant['notes'] ?? null,
            ]);
        }
    }

    private function canAccessTravel(Request $request, TravelRequest $travel): bool
    {
        return ! $request->user()->isCollaborator()
            || $travel->user_id === $request->user()->id
            || $travel->participants()->where('user_id', $request->user()->id)->exists();
    }
}
