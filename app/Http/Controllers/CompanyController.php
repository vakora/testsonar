<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\ProductGroup;
use Illuminate\Http\Request;

class CompanyController extends Controller
{

    public function show(Company $company)
    {
        return view('front.companies.show', compact('company'));
    }

    public function byCategory($slug)
    {
        $category = ProductGroup::where('slug', $slug)->firstOrFail();
        $companies = $category->companies()->paginate(12);

        return view('companies.by-category', compact('category', 'companies'));
    }
}
