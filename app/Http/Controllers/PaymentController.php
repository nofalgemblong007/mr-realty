<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('rentalContract.tenant', 'rentalContract.property')
            ->latest()
            ->paginate(10);
        return view('modules.payments.index', compact('payments'));
    }

    public function create()
    {
        $contracts = \App\Models\RentalContract::with(['tenant', 'property'])->where('status', 'active')->get();
        return view('modules.payments.create', compact('contracts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rental_contract_id' => 'required|exists:rental_contracts,id',
            'amount' => 'required|numeric|max:999999999999',
            'period_month' => 'required|integer',
            'paid_date' => 'required|date',
            'payment_method' => 'required|in:cash,transfer,check,other',
        ]);

        $contract = \App\Models\RentalContract::find($request->rental_contract_id);
        
        $validated['invoice_number'] = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
        $validated['period_start'] = now()->startOfMonth();
        $validated['period_end'] = now()->endOfMonth();
        $validated['due_date'] = now()->toDateString();
        $validated['total_amount'] = $request->amount;
        $validated['status'] = 'paid';

        \App\Models\Payment::create($validated);

        return redirect()->route('payments.index')->with('success', 'Pembayaran berhasil dicatat');
    }
}
