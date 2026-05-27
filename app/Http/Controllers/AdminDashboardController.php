<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Tenant;
use App\Models\LeaseContract;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    // Admin dashboard
    public function index()
    {
        // Check if admin is logged in, redirect to login if not
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();
        
        // Redirect marketing to their dashboard
        if ($user->isMarketing()) {
            return redirect('/marketing/dashboard');
        }

        // Admin stats
        $stats = [
            'total_properties' => Property::count(),
            'total_tenants' => Tenant::count(),
            'active_contracts' => LeaseContract::where('status', 'active')->count(),
            'total_agents' => User::where('role', 'marketing')->count(),
        ];

        // Expiring contracts for dashboard
        $allContracts = LeaseContract::with(['tenant', 'property'])
            ->where('status', 'active')
            ->get();

        $expired = $allContracts->filter(fn($c) => $c->remaining_days <= 0)->count();
        $urgent = $allContracts->filter(fn($c) => $c->remaining_days >= 0 && $c->remaining_days <= 7)->count();
        $nearExp = $allContracts->filter(fn($c) => $c->remaining_days > 7 && $c->remaining_days <= 30)->count();

        $recentTenants = Tenant::latest()->take(5)->get();
        $recentProperties = Property::latest()->take(5)->get();
        $recentContracts = LeaseContract::with(['tenant', 'property'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'expired', 'urgent', 'nearExp', 'recentTenants', 'recentProperties', 'recentContracts'));
    }
}