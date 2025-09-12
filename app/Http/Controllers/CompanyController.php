<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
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

        $validated['submitter_id'] = Auth::id(); 
        Company::create($validated);

        return redirect()->route('companies.index')->with('success', 'Company has been added!');
    }
    public function index(Request $request)
    {
        // Search function
        $query = Company::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('company_name', 'like', "%{$search}%");
        }
        
        //Pagination function
        $companies = $query->orderBy('id','desc')->paginate(10);

        return view('companies.index', compact('companies'));
    }
}
