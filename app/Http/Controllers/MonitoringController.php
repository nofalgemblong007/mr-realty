<?php

namespace App\Http\Controllers;

use App\Models\LeaseContract;
use App\Models\Tenant;
use App\Models\Property;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MonitoringController extends Controller
{
    // Main monitoring dashboard
    public function dashboard()
    {
        $contracts = LeaseContract::with(['tenant', 'property'])
            ->where('status', 'active')
            ->orderBy('end_date')
            ->paginate(20);

        return view('marketing.dashboard', compact('contracts'));
    }

    // Expired leases (remaining_days <= 0)
    public function expired()
    {
        $contracts = LeaseContract::with(['tenant', 'property'])
            ->where('status', 'active')
            ->get()
            ->filter(function ($contract) {
                return $contract->remaining_days <= 0;
            });

        return view('marketing.expired', compact('contracts'));
    }

    // Urgent leases (remaining_days <= 7)
    public function urgent()
    {
        $contracts = LeaseContract::with(['tenant', 'property'])
            ->where('status', 'active')
            ->get()
            ->filter(function ($contract) {
                return $contract->remaining_days >= 0 && $contract->remaining_days <= 7;
            });

        return view('marketing.urgent', compact('contracts'));
    }

    // Near expired leases (remaining_days <= 30)
    public function nearExpired()
    {
        $contracts = LeaseContract::with(['tenant', 'property'])
            ->where('status', 'active')
            ->get()
            ->filter(function ($contract) {
                return $contract->remaining_days > 7 && $contract->remaining_days <= 30;
            });

        return view('marketing.near_expired', compact('contracts'));
    }

    // View tenant detail
    public function tenantDetail(Tenant $tenant)
    {
        $tenant->load('leaseContracts.property');
        return view('marketing.tenant_detail', compact('tenant'));
    }

    // View property detail
    public function propertyDetail(Property $property)
    {
        $property->load('leaseContracts.tenant');
        return view('marketing.property_detail', compact('property'));
    }

    // Get WhatsApp URL
    public function whatsapp(Request $request)
    {
        $phone = $request->input('phone');
        $tenantName = $request->input('tenant_name', 'Tenant');
        
        // Format phone number (remove non-digit characters)
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // If starts with 0, replace with 62 (Indonesia country code)
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $message = "Halo {$tenantName}, ini adalah pengingat dari MR Realty bahwa kontrak sewa Anda akan segera berakhir. Silakan hubungi kami untuk informasi lebih lanjut.";

        $whatsappUrl = "https://wa.me/{$phone}?text=" . urlencode($message);

        return response()->json(['url' => $whatsappUrl]);
    }
}