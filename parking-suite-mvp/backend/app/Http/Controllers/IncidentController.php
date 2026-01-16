<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        $companyId = $request->user()->company_id;
        $q = Incident::where('company_id', $companyId);

        if ($branchId = $request->query('branch_id')) $q->where('branch_id', $branchId);
        if ($status = $request->query('status')) $q->where('status', $status);

        return $q->orderByDesc('created_at')->paginate(20);
    }

    public function store(Request $request)
    {
        $companyId = $request->user()->company_id;

        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'parking_session_id' => ['nullable', 'exists:parking_sessions,id'],
            'type' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:2000'],
        ]);

        return Incident::create([
            'company_id' => $companyId,
            'branch_id' => $data['branch_id'],
            'parking_session_id' => $data['parking_session_id'] ?? null,
            'type' => $data['type'],
            'description' => $data['description'],
            'status' => 'OPEN',
        ]);
    }

    public function resolve(Request $request, int $id)
    {
        $companyId = $request->user()->company_id;
        $incident = Incident::where('company_id', $companyId)->findOrFail($id);
        $incident->update(['status' => 'RESOLVED']);
        return $incident;
    }
}
