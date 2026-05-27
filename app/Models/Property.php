<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'type',
        'property_type',
        'price',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(PropertyImage::class)->where('is_primary', true);
    }

    public function activeContract()
    {
        return $this->hasOne(Contract::class)->where('status', '!=', 'expired');
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getTypeLabelAttribute()
    {
        $types = [
            'rumah' => 'Rumah',
            'apartemen' => 'Apartemen',
            'ruko' => 'Ruko',
            'kios' => 'Kios',
            'office' => 'Office',
            'gudang' => 'Gudang',
            'tanah' => 'Tanah',
            'villa' => 'Villa',
            'condotel' => 'Condotel',
            'commercial' => 'Commercial Space',
        ];
        return $types[$this->type] ?? $this->type;
    }

    public function getPicWhatsappUrlAttribute()
    {
        // If there's an active contract, use that marketing's phone
        if ($this->activeContract && $this->activeContract->tenant->marketing) {
            return $this->activeContract->tenant->marketing->whatsapp_url;
        }

        // Fallback to general admin whatsapp
        return Setting::getAdminWhatsappUrl("Halo, saya tertarik dengan properti: " . $this->name);
    }
    }