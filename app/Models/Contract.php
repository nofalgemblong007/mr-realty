<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'property_id',
        'start_date',
        'end_date',
        'price',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'price' => 'decimal:2',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function getMarketingAttribute()
    {
        return $this->tenant?->marketing;
    }

    public function getRemainingDaysAttribute(): int
    {
        $endDate = Carbon::parse($this->end_date);
        $today = Carbon::now()->startOfDay();
        return $today->diffInDays($endDate, false);
    }

    public function getStatusWarningAttribute(): string
    {
        $remaining = $this->remaining_days;

        if ($remaining < 0) {
            return 'expired';
        } elseif ($remaining <= 7) {
            return 'urgent';
        } elseif ($remaining <= 30) {
            return 'expiring';
        } else {
            return 'active';
        }
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedEndDateAttribute()
    {
        return Carbon::parse($this->end_date)->format('d M Y');
    }

    public function getDaysRemainingLabelAttribute(): string
    {
        $remaining = $this->remaining_days;

        if ($remaining < 0) {
            return 'Expired ' . abs($remaining) . ' hari';
        } elseif ($remaining == 0) {
            return 'Berakhir hari ini';
        } else {
            return $remaining . ' hari lagi';
        }
    }

    public static function calculateStatus(string $endDate): string
    {
        $end = Carbon::parse($endDate);
        $today = Carbon::now()->startOfDay();
        $remaining = $today->diffInDays($end, false);

        if ($remaining < 0) {
            return 'expired';
        } elseif ($remaining <= 7) {
            return 'urgent';
        } elseif ($remaining <= 30) {
            return 'expiring';
        } else {
            return 'active';
        }
    }

    public function updateStatusBasedOnDate(): void
    {
        $this->status = $this->status_warning;
        $this->save();
    }
}