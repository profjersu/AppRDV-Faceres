<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCostCenterRequest;
use App\Models\Company;
use App\Models\CostCenter;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CostCenterController extends Controller
{
    public function index(): View
    {
        return view('cost-centers.index', [
            'costCenters' => CostCenter::with('company')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('cost-centers.create', [
            'costCenter' => new CostCenter(),
            'companies' => Company::orderBy('name')->get(),
        ]);
    }

    public function store(StoreCostCenterRequest $request): RedirectResponse
    {
        CostCenter::create($request->safe()->merge([
            'active' => $request->boolean('active', true),
        ])->all());

        return redirect()->route('cost-centers.index')->with('success', 'Centro de custo cadastrado.');
    }

    public function show(CostCenter $costCenter): RedirectResponse
    {
        return redirect()->route('cost-centers.edit', $costCenter);
    }

    public function edit(CostCenter $costCenter): View
    {
        return view('cost-centers.edit', [
            'costCenter' => $costCenter,
            'companies' => Company::orderBy('name')->get(),
        ]);
    }

    public function update(StoreCostCenterRequest $request, CostCenter $costCenter): RedirectResponse
    {
        $costCenter->update($request->safe()->merge([
            'active' => $request->boolean('active'),
        ])->all());

        return redirect()->route('cost-centers.index')->with('success', 'Centro de custo atualizado.');
    }

    public function destroy(CostCenter $costCenter): RedirectResponse
    {
        $costCenter->delete();

        return redirect()->route('cost-centers.index')->with('success', 'Centro de custo removido.');
    }
}
