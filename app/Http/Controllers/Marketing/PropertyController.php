<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $type = $request->get('type');
        $status = $request->get('status');

        $properties = Property::with(['primaryImage'])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            })
            ->when($type, function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(12);

        return view('marketing.properties.index', compact('properties', 'search', 'type', 'status'));
    }

    public function show(Property $property)
    {
        $property->load(['images', 'activeContract', 'activeContract.tenant']);
        $customWaUrl = $property->pic_whatsapp_url;
        $customWaTooltip = "Chat Marketing PIC";
        return view('marketing.properties.show', compact('property', 'customWaUrl', 'customWaTooltip'));
    }
}
