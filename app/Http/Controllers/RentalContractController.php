<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalContractController extends Controller
{
    public function index()
    {
        $contracts = DB::table('rental_contracts')
            ->join('properties', 'rental_contracts.property_id', '=', 'properties.id')
            ->join('tenants', 'rental_contracts.tenant_id', '=', 'tenants.id')
            ->select('rental_contracts.*', 'properties.name as property_name', 'tenants.name as tenant_name')
            ->latest()
            ->paginate(10);
        return view('modules.contracts.index', compact('contracts'));
    }

    public function create()
    {
        $properties = \App\Models\Property::where('status', 'available')->get();
        $tenants = \App\Models\Tenant::all();
        return view('modules.contracts.create', compact('properties', 'tenants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'tenant_id' => 'required|exists:tenants,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'monthly_rent' => 'required|numeric|max:999999999999',
            'payment_term' => 'required|in:monthly,quarterly,semi_annually,yearly',
        ]);

        $user = \App\Models\User::first();
        if (!$user) {
            $user = \App\Models\User::create([
                'name' => 'Admin Marketing',
                'email' => 'admin@mrrealty.com',
                'password' => bcrypt('password'),
                'role' => 'agent'
            ]);
        }

        $validated['contract_number'] = 'CTR-' . strtoupper(uniqid());
        $validated['agent_id'] = auth()->id() ?? $user->id;
        $validated['status'] = 'active';

        \App\Models\RentalContract::create($validated);
        
        // Update status properti menjadi rented
        \App\Models\Property::where('id', $request->property_id)->update(['status' => 'rented']);

        return redirect()->route('contracts.index')->with('success', 'Kontrak berhasil dibuat');
    }
}
