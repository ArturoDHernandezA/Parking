<?php

namespace App\Http\Controllers;

use App\Models\ParkingSession;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ParkingSessionController extends Controller
{
    public function index(Request $request)
    {
        $companyId = $request->user()->company_id;

        $q = ParkingSession::where('company_id', $companyId);

        if ($branchId = $request->query('branch_id')) $q->where('branch_id', $branchId);
        if ($status = $request->query('status')) $q->where('status', $status);
        if ($plate = $request->query('plate')) $q->where('plate', 'like', "%$plate%");

        return $q->orderByDesc('entered_at')->paginate(20);
    }

    public function store(Request $request)
    {
        $companyId = $request->user()->company_id;

        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'plate' => ['required', 'string', 'max:20'],
            'vehicle_type' => ['required', 'string', 'max:20'],
            'entered_at' => ['nullable', 'date'],
        ]);

        return ParkingSession::create([
            'company_id' => $companyId,
            'branch_id' => $data['branch_id'],
            'plate' => strtoupper(trim($data['plate'])),
            'vehicle_type' => $data['vehicle_type'],
            'entered_at' => isset($data['entered_at']) ? Carbon::parse($data['entered_at']) : now(),
            'status' => 'OPEN',
        ]);
    }

    public function close(Request $request, int $id)
    {
        $companyId = $request->user()->company_id;

        $data = $request->validate([
            'exited_at' => ['nullable', 'date'],
            'rate_per_hour' => ['required', 'numeric', 'min:0'],
        ]);

        $session = ParkingSession::where('company_id', $companyId)->findOrFail($id);
        if ($session->status === 'CLOSED') return response()->json(['message' => 'Already closed'], 409);

        $exit = isset($data['exited_at']) ? Carbon::parse($data['exited_at']) : now();
        $minutes = max(1, $session->entered_at->diffInMinutes($exit));
        $hours = (int) ceil($minutes / 60);

        $amount = $hours * (float) $data['rate_per_hour'];

        $session->update([
            'exited_at' => $exit,
            'total_minutes' => $minutes,
            'amount' => $amount,
            'status' => 'CLOSED',
        ]);

        return $session;
    }
}
