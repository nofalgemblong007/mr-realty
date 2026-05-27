<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\User;
use App\Mail\ContractExpiringMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NotificationController extends Controller
{
    public function sendReminder(Request $request)
    {
        $request->validate([
            'contract_id' => 'required|exists:contracts,id',
        ]);

        $contract = Contract::with(['tenant', 'property', 'tenant.marketing'])->find($request->contract_id);
        
        if (!$contract->tenant->marketing) {
            return back()->with('error', 'Tenant tidak memiliki PIC marketing.');
        }

        $marketing = $contract->tenant->marketing;
        
        Mail::to($marketing->email)->send(new ContractExpiringMail($contract));

        return back()->with('success', 'Email reminder berhasil dikirim ke ' . $marketing->email);
    }

    public function sendBulkReminder(Request $request)
    {
        $request->validate([
            'status' => 'required|in:expiring,urgent',
        ]);

        $contracts = Contract::with(['tenant', 'property', 'tenant.marketing'])
            ->where('status', $request->status)
            ->whereHas('tenant', function ($q) {
                $q->whereNotNull('marketing_id');
            })
            ->get();

        $sentCount = 0;
        
        foreach ($contracts as $contract) {
            if ($contract->tenant->marketing) {
                Mail::to($contract->tenant->marketing->email)->send(new ContractExpiringMail($contract));
                $sentCount++;
            }
        }

        return back()->with('success', "Email reminder berhasil dikirim ke {$sentCount} marketing.");
    }

    public function sendDailyReminder()
    {
        // Kirim reminder untuk kontrak yang akan habis dalam 7 hari
        $contracts = Contract::with(['tenant', 'property', 'tenant.marketing'])
            ->whereIn('status', ['expiring', 'urgent'])
            ->whereHas('tenant', function ($q) {
                $q->whereNotNull('marketing_id');
            })
            ->get();

        $sentCount = 0;
        
        foreach ($contracts as $contract) {
            if ($contract->tenant->marketing) {
                Mail::to($contract->tenant->marketing->email)->send(new ContractExpiringMail($contract));
                $sentCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "{$sentCount} email reminder berhasil dikirim.",
        ]);
    }
}