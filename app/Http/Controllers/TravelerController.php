<?php

namespace App\Http\Controllers;

use App\Models\Traveler;
use App\Models\TravelRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TravelerController extends Controller
{
    public function index(Request $request): View
    {
        $travelers = Traveler::query()
            ->with(['creator', 'approver'])
            ->when(! $request->user()->canApproveTravelers(), fn ($query) => $query->where('created_by', $request->user()->id))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->user()->canApproveTravelers() && $request->filled('purpose'), function ($query) use ($request) {
                $query->whereHas('travelParticipants.travelRequest', fn ($travelQuery) => $travelQuery->where('purpose', $request->string('purpose')));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('travelers.index', [
            'travelers' => $travelers,
            'statuses' => Traveler::STATUSES,
            'purposes' => $this->travelPurposes(),
        ]);
    }

    public function create(): View
    {
        return view('travelers.create', [
            'traveler' => new Traveler(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $traveler = Traveler::create([
            ...$this->validated($request),
            'created_by' => $request->user()->id,
            'status' => 'pendente',
        ]);

        return redirect()->route('travelers.index')->with('success', "Viajante {$traveler->name} cadastrado e aguardando aprovação.");
    }

    public function edit(Request $request, Traveler $traveler): View
    {
        abort_unless($this->canEdit($request, $traveler), 403);

        return view('travelers.edit', compact('traveler'));
    }

    public function update(Request $request, Traveler $traveler): RedirectResponse
    {
        abort_unless($this->canEdit($request, $traveler), 403);

        $traveler->update($this->validated($request));

        if (! $request->user()->canApproveTravelers()) {
            $traveler->update([
                'status' => 'pendente',
                'approved_by' => null,
                'decided_at' => null,
            ]);
        }

        return redirect()->route('travelers.index')->with('success', 'Viajante atualizado com sucesso.');
    }

    public function approve(Request $request, Traveler $traveler): RedirectResponse
    {
        abort_unless($request->user()->canApproveTravelers(), 403);

        $traveler->update([
            'status' => 'aprovado',
            'approved_by' => $request->user()->id,
            'decided_at' => now(),
        ]);

        $this->syncUserAccess($traveler, 'aprovado');

        return back()->with('success', "Viajante {$traveler->name} aprovado. O acesso ao sistema foi liberado.");
    }

    public function reject(Request $request, Traveler $traveler): RedirectResponse
    {
        abort_unless($request->user()->canApproveTravelers(), 403);

        $data = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $traveler->update([
            'status' => 'reprovado',
            'approved_by' => $request->user()->id,
            'decided_at' => now(),
            'notes' => $data['notes'] ?? $traveler->notes,
        ]);

        $this->syncUserAccess($traveler, 'reprovado');

        return back()->with('success', "Viajante {$traveler->name} reprovado. O acesso ao sistema não foi liberado.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'document' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:30'],
            'position' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'pix_key' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    private function canEdit(Request $request, Traveler $traveler): bool
    {
        return $request->user()->canApproveTravelers()
            || ($traveler->created_by === $request->user()->id && $traveler->status !== 'aprovado');
    }

    private function syncUserAccess(Traveler $traveler, string $status): void
    {
        $user = $traveler->creator;

        if (! $user || $user->email !== $traveler->email) {
            return;
        }

        $user->update([
            'name' => $traveler->name,
            'position' => $traveler->position,
            'phone' => $traveler->phone,
            'document' => $traveler->document,
            'department' => $traveler->department,
            'pix_key' => $traveler->pix_key,
            'access_status' => $status,
            'access_approved_at' => $status === 'aprovado' ? now() : null,
            'access_rejected_at' => $status === 'reprovado' ? now() : null,
        ]);
    }

    private function travelPurposes(): array
    {
        return TravelRequest::query()
            ->whereNotNull('purpose')
            ->select('purpose')
            ->distinct()
            ->orderBy('purpose')
            ->pluck('purpose')
            ->all();
    }
}
