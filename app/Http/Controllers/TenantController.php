<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    // List all tenants
    public function index()
    {
        $tenants = Tenant::latest()->paginate(10);
        return view('tenants.index', compact('tenants'));
    }

    // Show create form
    public function create()
    {
        return view('tenants.create');
    }

    // Store new tenant
    public function store(Request $request)
    {
        $request->validate([
            'tenant_name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:tenants,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        Tenant::create($request->all());

        return redirect()->route('tenants.index')->with('success', 'Tenant created successfully.');
    }

    // Show tenant details
    public function show(Tenant $tenant)
    {
        $tenant->load('leaseContracts.property');
        return view('tenants.show', compact('tenant'));
    }

    // Show edit form
    public function edit(Tenant $tenant)
    {
        return view('tenants.edit', compact('tenant'));
    }

    // Update tenant
    public function update(Request $request, Tenant $tenant)
    {
        $request->validate([
            'tenant_name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:tenants,email,' . $tenant->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $tenant->update($request->all());

        return redirect()->route('tenants.index')->with('success', 'Tenant updated successfully.');
    }

    // Delete tenant
    public function destroy(Tenant $tenant)
    {
        $tenant->delete();

        return redirect()->route('tenants.index')->with('success', 'Tenant deleted successfully.');
    }
}