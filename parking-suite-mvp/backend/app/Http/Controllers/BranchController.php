<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        $companyId = $request->user()->company_id;
        return Branch::where('company_id', $companyId)->orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $companyId = $request->user()->company_id;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        return Branch::create([
            'company_id' => $companyId,
            'name' => $data['name'],
            'address' => $data['address'] ?? null,
        ]);
    }
}
