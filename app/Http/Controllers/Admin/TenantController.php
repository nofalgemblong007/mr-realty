<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTenantRequest;
use App\Http\Requests\UpdateTenantRequest;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $marketingId = $request->get('marketing_id');

        $tenants = Tenant::with(['marketing', 'activeContract', 'activeContract.property'])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })
            ->when($marketingId, function ($query) use ($marketingId) {
                $query->where('marketing_id', $marketingId);
            })
            ->latest()
            ->paginate(10);

        $marketings = User::where('role', 'marketing')->get();

        return view('admin.tenants.index', compact('tenants', 'marketings', 'search', 'marketingId'));
    }

    public function create()
    {
        $marketings = User::where('role', 'marketing')->get();
        return view('admin.tenants.create', compact('marketings'));
    }

    public function store(StoreTenantRequest $request)
    {
        Tenant::create($request->validated());

        return redirect()->route('admin.tenants.index')
            ->with('success', 'Tenant berhasil ditambahkan.');
    }

    public function show(Tenant $tenant)
    {
        $tenant->load(['marketing', 'contracts', 'contracts.property']);
        return view('admin.tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant)
    {
        $marketings = User::where('role', 'marketing')->get();
        return view('admin.tenants.edit', compact('tenant', 'marketings'));
    }

    public function update(UpdateTenantRequest $request, Tenant $tenant)
    {
        $tenant->update($request->validated());

        return redirect()->route('admin.tenants.index')
            ->with('success', 'Tenant berhasil diperbarui.');
    }

    public function destroy(Tenant $tenant)
    {
        $tenant->delete();
        return redirect()->route('admin.tenants.index')
            ->with('success', 'Tenant berhasil dihapus.');
    }
}