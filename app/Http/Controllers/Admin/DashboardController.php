<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_properties' => Property::count(),
            'total_tenants' => Tenant::count(),
            'total_marketing' => User::where('role', 'marketing')->count(),
            'active_contracts' => Contract::where('status', 'active')->count(),
            'expiring_contracts' => Contract::where('status', 'expiring')->count(),
            'urgent_contracts' => Contract::where('status', 'urgent')->count(),
            'expired_contracts' => Contract::where('status', 'expired')->count(),
        ];

        $recentContracts = Contract::with(['tenant', 'property'])
            ->latest()
            ->take(10)
            ->get();

        $expiringContracts = Contract::with(['tenant', 'property'])
            ->whereIn('status', ['expiring', 'urgent'])
            ->orderBy('end_date', 'asc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentContracts', 'expiringContracts'));
    }

    public function marketing()
    {
        $marketings = User::where('role', 'marketing')
            ->withCount('tenants')
            ->latest()
            ->paginate(10);

        return view('admin.marketing.index', compact('marketings'));
    }

    public function createMarketing()
    {
        return view('admin.marketing.create');
    }

    public function storeMarketing(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string|max:20',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'phone' => $request->phone,
            'role' => 'marketing',
        ]);

        return redirect()->route('admin.marketing.index')->with('success', 'Marketing berhasil ditambahkan.');
    }

    public function editMarketing(User $marketing)
    {
        return view('admin.marketing.edit', compact('marketing'));
    }

    public function updateMarketing(Request $request, User $marketing)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $marketing->id,
            'password' => 'nullable|string|min:8',
            'phone' => 'nullable|string|max:20',
        ]);

        $data = $request->only(['name', 'email', 'phone']);
        
        if ($request->password) {
            $data['password'] = $request->password;
        }

        $marketing->update($data);

        return redirect()->route('admin.marketing.index')->with('success', 'Marketing berhasil diperbarui.');
    }

    public function destroyMarketing(User $marketing)
    {
        $marketing->delete();

        return redirect()->route('admin.marketing.index')->with('success', 'Marketing berhasil dihapus.');
    }
}