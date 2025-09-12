<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Services\CompanyService;

class CompanyController extends Controller
{
    protected CompanyService $companyService;

    public function __construct(CompanyService $companyService)
    {
        $this->companyService = $companyService;
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'manager_first_name' => 'required|string|max:255',
            'manager_last_name' => 'required|string|max:255',
            'manager_first_name_furigana' => 'nullable|string|max:255',
            'manager_last_name_furigana' => 'nullable|string|max:255',
            'phone_number' => 'nullable|regex:/^[0-9+\-() ]+$/',
            'email' => 'required|email|max:255',
        ]);

        $this->companyService->createCompany($validated);

        return redirect()->route('companies.index')->with('success', 'Company has been added!');
    }

    public function index(Request $request)
    {
        $companies = $this->companyService->getCompaniesWithSearch(
            $request->input('search')
        );

        return view('companies.index', compact('companies'));
    }
}
