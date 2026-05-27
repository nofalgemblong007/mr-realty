<?php

namespace App\Http\Controllers;

use App\Models\LeaseContract;
use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LeaseContractController extends Controller
{
    // List all lease contracts
    public function index()
    {
        $contracts = LeaseContract::with(['tenant', 'property'])
            ->latest()
            ->paginate(10);
        return view('contracts.index', compact('contracts'));
    }

    // Show create form
    public function create()
    {
        $properties = Property::all();
        $tenants = Tenant::all();
        return view('contracts.create', compact('properties', 'tenants'));
    }

    // Store new lease contract
    public function store(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'property_id' => 'required|exists:properties,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'lease_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        LeaseContract::create([
            'tenant_id' => $request->tenant_id,
            'property_id' => $request->property_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'lease_price' => $request->lease_price,
            'notes' => $request->notes,
            'status' => 'active',
        ]);

        return redirect()->route('contracts.index')->with('success', 'Lease contract created successfully.');
    }

    // Show contract details
    public function show(LeaseContract $contract)
    {
        $contract->load(['tenant', 'property']);
        return view('contracts.show', compact('contract'));
    }

    // Show edit form
    public function edit(LeaseContract $contract)
    {
        $properties = Property::all();
        $tenants = Tenant::all();
        return view('contracts.edit', compact('contract', 'properties', 'tenants'));
    }

    // Update lease contract
    public function update(Request $request, LeaseContract $contract)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'property_id' => 'required|exists:properties,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'lease_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,expired,terminated',
        ]);

        $contract->update($request->all());

        return redirect()->route('contracts.index')->with('success', 'Lease contract updated successfully.');
    }

    // Delete lease contract
    public function destroy(LeaseContract $contract)
    {
        $contract->delete();

        return redirect()->route('contracts.index')->with('success', 'Lease contract deleted successfully.');
    }
}