<?php

namespace App\Http\Controllers;

use App\Models\ValetTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ValetController extends Controller
{
    public function index(Request $request)
    {
        $companyId = $request->user()->company_id;
        $q = ValetTicket::where('company_id', $companyId);

        if ($branchId = $request->query('branch_id')) $q->where('branch_id', $branchId);
        if ($status = $request->query('status')) $q->where('status', $status);

        return $q->orderByDesc('received_at')->paginate(20);
    }

    public function createTicket(Request $request)
    {
        $companyId = $request->user()->company_id;

        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'plate' => ['required', 'string', 'max:20'],
            'received_by' => ['required', 'string', 'max:120'],
        ]);

        $code = 'VT-' . strtoupper(Str::random(6));

        return ValetTicket::create([
            'company_id' => $companyId,
            'branch_id' => $data['branch_id'],
            'ticket_code' => $code,
            'plate' => strtoupper(trim($data['plate'])),
            'received_by' => $data['received_by'],
            'received_at' => now(),
            'status' => 'HOLDING',
        ]);
    }

    public function deliver(Request $request, int $id)
    {
        $companyId = $request->user()->company_id;

        $data = $request->validate([
            'delivered_by' => ['required', 'string', 'max:120'],
        ]);

        $ticket = ValetTicket::where('company_id', $companyId)->findOrFail($id);
        if ($ticket->status === 'DELIVERED') return response()->json(['message' => 'Already delivered'], 409);

        $ticket->update([
            'delivered_by' => $data['delivered_by'],
            'delivered_at' => now(),
            'status' => 'DELIVERED',
        ]);

        return $ticket;
    }
}
