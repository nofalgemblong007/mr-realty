<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContractRequest;
use App\Http\Requests\UpdateContractRequest;
use App\Models\Contract;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $marketingId = $request->get('marketing_id');

        $contracts = Contract::with(['tenant', 'property', 'tenant.marketing'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('tenant', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($marketingId, function ($query) use ($marketingId) {
                $query->whereHas('tenant', function ($q) use ($marketingId) {
                    $q->where('marketing_id', $marketingId);
                });
            })
            ->latest()
            ->paginate(10);

        $marketings = User::where('role', 'marketing')->get();

        return view('admin.contracts.index', compact('contracts', 'marketings', 'search', 'status', 'marketingId'));
    }

    public function create()
    {
        $tenants = Tenant::with('marketing')->get();
        $properties = Property::where('status', 'available')->get();
        return view('admin.contracts.create', compact('tenants', 'properties'));
    }

    public function store(StoreContractRequest $request)
    {
        $status = \App\Models\Contract::calculateStatus($request->end_date);

        Contract::create([
            'tenant_id' => $request->tenant_id,
            'property_id' => $request->property_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'price' => $request->price,
            'status' => $status,
            'notes' => $request->notes,
        ]);

        // Update property status
        Property::where('id', $request->property_id)->update(['status' => 'rented']);

        return redirect()->route('admin.contracts.index')
            ->with('success', 'Kontrak berhasil ditambahkan.');
    }

    public function show(Contract $contract)
    {
        $contract->load(['tenant', 'property', 'tenant.marketing']);
        return view('admin.contracts.show', compact('contract'));
    }

    public function edit(Contract $contract)
    {
        $tenants = Tenant::with('marketing')->get();
        $properties = Property::all();
        return view('admin.contracts.edit', compact('contract', 'tenants', 'properties'));
    }

    public function update(UpdateContractRequest $request, Contract $contract)
    {
        $status = \App\Models\Contract::calculateStatus($request->end_date);

        $contract->update(array_merge($request->validated(), ['status' => $status]));

        return redirect()->route('admin.contracts.index')
            ->with('success', 'Kontrak berhasil diperbarui.');
    }

    public function destroy(Contract $contract)
    {
        // Update property status back to available
        Property::where('id', $contract->property_id)->update(['status' => 'available']);
        
        $contract->delete();

        return redirect()->route('admin.contracts.index')
            ->with('success', 'Kontrak berhasil dihapus.');
    }

    public function updateStatus(Contract $contract)
    {
        $contract->updateStatusBasedOnDate();
        return back()->with('success', 'Status kontrak diperbarui.');
    }
}