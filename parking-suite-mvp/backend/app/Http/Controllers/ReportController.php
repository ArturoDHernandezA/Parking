<?php

namespace App\Http\Controllers;

use App\Models\ParkingSession;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function daily(Request $request)
    {
        $companyId = $request->user()->company_id;

        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'date' => ['required', 'date'],
        ]);

        $date = $data['date'];

        $sessions = ParkingSession::where('company_id', $companyId)
            ->where('branch_id', $data['branch_id'])
            ->whereDate('entered_at', $date)
            ->get();

        $total = $sessions->where('status', 'CLOSED')->sum('amount');

        return response()->json([
            'date' => $date,
            'branch_id' => $data['branch_id'],
            'count_open' => $sessions->where('status', 'OPEN')->count(),
            'count_closed' => $sessions->where('status', 'CLOSED')->count(),
            'total_amount' => round($total, 2),
        ]);
    }
}
