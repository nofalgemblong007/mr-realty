<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $stats = [
            'total_tenants' => Tenant::where('marketing_id', $user->id)->count(),
            'active_contracts' => Contract::whereHas('tenant', function ($q) use ($user) {
                $q->where('marketing_id', $user->id);
            })->where('status', 'active')->count(),
            'expiring_contracts' => Contract::whereHas('tenant', function ($q) use ($user) {
                $q->where('marketing_id', $user->id);
            })->where('status', 'expiring')->count(),
            'urgent_contracts' => Contract::whereHas('tenant', function ($q) use ($user) {
                $q->where('marketing_id', $user->id);
            })->where('status', 'urgent')->count(),
            'expired_contracts' => Contract::whereHas('tenant', function ($q) use ($user) {
                $q->where('marketing_id', $user->id);
            })->where('status', 'expired')->count(),
        ];

        $statusFilter = $request->get('status');
        
        $contracts = Contract::with(['tenant', 'property'])
            ->whereHas('tenant', function ($q) use ($user) {
                $q->where('marketing_id', $user->id);
            })
            ->when($statusFilter, function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->orderBy('end_date', 'asc')
            ->paginate(10);

        $expiringContracts = Contract::with(['tenant', 'property'])
            ->whereHas('tenant', function ($q) use ($user) {
                $q->where('marketing_id', $user->id);
            })
            ->whereIn('status', ['expiring', 'urgent'])
            ->orderBy('end_date', 'asc')
            ->take(5)
            ->get();

        return view('marketing.dashboard', compact('stats', 'contracts', 'expiringContracts', 'statusFilter'));
    }

    public function myTenants(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');
        $status = $request->get('status');

        $tenants = Tenant::with(['activeContract', 'activeContract.property'])
            ->where('marketing_id', $user->id)
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('marketing.tenants.index', compact('tenants', 'search', 'status'));
    }
}