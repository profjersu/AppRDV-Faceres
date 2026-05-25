<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(): View
    {
        return view('companies.index', [
            'companies' => Company::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('companies.create', ['company' => new Company()]);
    }

    public function store(StoreCompanyRequest $request): RedirectResponse
    {
        Company::create($request->safe()->merge([
            'active' => $request->boolean('active', true),
        ])->all());

        return redirect()->route('companies.index')->with('success', 'Empresa cadastrada.');
    }

    public function show(Company $company): RedirectResponse
    {
        return redirect()->route('companies.edit', $company);
    }

    public function edit(Company $company): View
    {
        return view('companies.edit', compact('company'));
    }

    public function update(StoreCompanyRequest $request, Company $company): RedirectResponse
    {
        $company->update($request->safe()->merge([
            'active' => $request->boolean('active'),
        ])->all());

        return redirect()->route('companies.index')->with('success', 'Empresa atualizada.');
    }

    public function destroy(Company $company): RedirectResponse
    {
        $company->delete();

        return redirect()->route('companies.index')->with('success', 'Empresa removida.');
    }
}
