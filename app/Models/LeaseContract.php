<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class LeaseContract extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'property_id',
        'start_date',
        'end_date',
        'lease_price',
        'notes',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'lease_price' => 'decimal:2',
    ];

    // Status constants
    const STATUS_ACTIVE = 'active';
    const STATUS_EXPIRED = 'expired';
    const STATUS_TERMINATED = 'terminated';

    // Relationships
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    // Status constants - Calculate remaining days
    public function getRemainingDaysAttribute(): int
    {
        $endDate = Carbon::parse($this->end_date);
        $now = Carbon::now()->startOfDay();
        return (int) $now->diffInDays($endDate, false);
    }

    // Calculate expiry status
    public function getExpiryStatusAttribute(): array
    {
        $days = $this->remaining_days;

        if ($days < 0) {
            return ['label' => 'Expired', 'color' => 'danger', 'status' => 'expired'];
        } elseif ($days <= 7) {
            return ['label' => 'Urgent', 'color' => 'danger', 'status' => 'urgent'];
        } elseif ($days <= 30) {
            return ['label' => 'Near Expired', 'color' => 'warning', 'status' => 'near_expired'];
        } else {
            return ['label' => 'Safe', 'color' => 'success', 'status' => 'safe'];
        }
    }

    // Helper to get status label
    public function getStatusLabelAttribute(): string
    {
        return $this->expiry_status['label'] ?? 'Unknown';
    }

    // Helper to get status color (Bootstrap badge)
    public function getStatusColorAttribute(): string
    {
        return $this->expiry_status['color'] ?? 'secondary';
    }

    // Format lease price
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->lease_price, 0, ',', '.');
    }

    // Check if expired
    public function isExpired(): bool
    {
        return $this->remaining_days < 0;
    }

    // Check if urgent (<=7 days)
    public function isUrgent(): bool
    {
        return $this->remaining_days >= 0 && $this->remaining_days <= 7;
    }

    // Check if near expired (<=30 days)
    public function isNearExpired(): bool
    {
        return $this->remaining_days > 7 && $this->remaining_days <= 30;
    }

    // Check if safe (>30 days)
    public function isSafe(): bool
    {
        return $this->remaining_days > 30;
    }

    // Scope for active contracts
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }
}