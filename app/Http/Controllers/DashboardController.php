<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Tenant;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_properties' => Property::count(),
            'total_tenants' => Tenant::count(),
            'active_contracts' => DB::table('rental_contracts')->where('status', 'active')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
        ];

        $recent_properties = Property::latest()->take(5)->get();
        $recent_payments = Payment::with('rentalContract.tenant', 'rentalContract.property')->latest()->take(5)->get();

        // Simulate a logged in agent for notification display demo if no one is logged in
        $user = auth()->user() ?? \App\Models\User::where('role', 'agent')->first();
        $notifications = $user ? $user->unreadNotifications : collect();

        // Ambil daftar kontrak yang akan berakhir dalam 30 hari ke depan untuk user ini
        $expiring_contracts = collect();
        if ($user) {
            $expiring_contracts = \App\Models\RentalContract::with(['tenant', 'property'])
                ->where('agent_id', $user->id)
                ->where('status', 'active')
                ->whereBetween('end_date', [now()->toDateString(), now()->addDays(30)->toDateString()])
                ->orderBy('end_date', 'asc')
                ->get();
        }

        return view('dashboard', compact('stats', 'recent_properties', 'recent_payments', 'notifications', 'expiring_contracts'));
    }

    public function markAsRead($id)
    {
        $user = auth()->user() ?? \App\Models\User::where('role', 'agent')->first();
        if ($user) {
            $user->unreadNotifications->where('id', $id)->markAsRead();
        }
        return back();
    }
}
