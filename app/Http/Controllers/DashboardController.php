<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\ExpenseCategory;
use App\Models\TravelExpense;
use App\Models\TravelRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $travelsQuery = TravelRequest::query()
            ->when($request->user()->isCollaborator(), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('user_id', $request->user()->id)
                        ->orWhereHas('participants', fn ($participants) => $participants->where('user_id', $request->user()->id));
                });
            });

        return view('dashboard', [
            'totalTravels' => (clone $travelsQuery)->count(),
            'pendingTravels' => (clone $travelsQuery)->whereIn('status', ['rascunho', 'enviada', 'prestacao', 'correcao'])->count(),
            'totalExpenses' => TravelExpense::whereIn('travel_request_id', (clone $travelsQuery)->select('id'))->sum('amount'),
            'companies' => Company::count(),
            'categories' => ExpenseCategory::where('active', true)->count(),
            'recentTravels' => (clone $travelsQuery)->with(['company', 'expenses'])->latest()->take(6)->get(),
        ]);
    }
}
