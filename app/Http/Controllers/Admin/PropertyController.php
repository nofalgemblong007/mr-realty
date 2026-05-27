<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $type = $request->get('type');
        $propertyType = $request->get('property_type');
        $status = $request->get('status');

        $properties = Property::with(['primaryImage'])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            })
            ->when($type, function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->when($propertyType, function ($query) use ($propertyType) {
                $query->where('property_type', $propertyType);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('admin.properties.index', compact('properties', 'search', 'type', 'propertyType', 'status'));
    }

    public function create()
    {
        return view('admin.properties.create');
    }

    public function store(StorePropertyRequest $request)
    {
        $property = Property::create($request->validated());

        if ($request->hasFile('images')) {
            $this->uploadImages($property, $request->file('images'));
        }

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property berhasil ditambahkan.');
    }

    public function show(Property $property)
    {
        $property->load(['contracts', 'contracts.tenant', 'images']);
        $customWaUrl = $property->pic_whatsapp_url;
        $customWaTooltip = "Tanya PIC Properti";
        return view('admin.properties.show', compact('property', 'customWaUrl', 'customWaTooltip'));
    }

    public function edit(Property $property)
    {
        $property->load('images');
        return view('admin.properties.edit', compact('property'));
    }

    public function update(UpdatePropertyRequest $request, Property $property)
    {
        $property->update($request->validated());

        if ($request->hasFile('images')) {
            $this->uploadImages($property, $request->file('images'));
        }

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property berhasil diperbarui.');
    }

    public function destroy(Property $property)
    {
        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->file_path);
        }
        $property->delete();
        return redirect()->route('admin.properties.index')
            ->with('success', 'Property berhasil dihapus.');
    }

    public function deleteImage(PropertyImage $image)
    {
        Storage::disk('public')->delete($image->file_path);
        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }

    private function uploadImages(Property $property, array $files)
    {
        foreach ($files as $index => $file) {
            $filename = time() . '_' . uniqid() . '.webp';
            $path = 'properties/' . $filename;

            // Optimization using Intervention Image
            $img = Image::read($file);
            $img->scale(width: 1200); // Max width 1200px
            $encoded = $img->toWebp(quality: 80);

            Storage::disk('public')->put($path, (string) $encoded);

            $isPrimary = !$property->images()->exists() && $index === 0;

            $property->images()->create([
                'file_path' => $path,
                'is_primary' => $isPrimary,
                'sort_order' => $property->images()->count() + 1
            ]);
        }
    }
}