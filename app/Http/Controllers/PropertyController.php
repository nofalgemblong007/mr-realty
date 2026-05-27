<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    // List all properties
    public function index()
    {
        $properties = Property::latest()->paginate(10);
        return view('properties.index', compact('properties'));
    }

    // Show create form
    public function create()
    {
        return view('properties.create');
    }

    // Store new property
    public function store(Request $request)
    {
        $request->validate([
            'property_name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:20',
            'unit_number' => 'nullable|string|max:20',
            'rental_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Property::create($request->all());

        return redirect()->route('properties.index')->with('success', 'Property created successfully.');
    }

    // Show property details
    public function show(Property $property)
    {
        $property->load('leaseContracts.tenant');
        return view('properties.show', compact('property'));
    }

    // Show edit form
    public function edit(Property $property)
    {
        return view('properties.edit', compact('property'));
    }

    // Update property
    public function update(Request $request, Property $property)
    {
        $request->validate([
            'property_name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:20',
            'unit_number' => 'nullable|string|max:20',
            'rental_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $property->update($request->all());

        return redirect()->route('properties.index')->with('success', 'Property updated successfully.');
    }

    // Delete property
    public function destroy(Property $property)
    {
        $property->delete();

        return redirect()->route('properties.index')->with('success', 'Property deleted successfully.');
    }
}