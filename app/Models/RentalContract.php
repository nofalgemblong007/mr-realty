<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class RentalContract extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $appends = ['remaining_days', 'expiry_status'];

    public function property() { return $this->belongsTo(Property::class); }
    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function agent() { return $this->belongsTo(User::class, 'agent_id'); }
    public function notificationLogs() { return $this->hasMany(NotificationLog::class); }

    // Hitung Sisa Hari
    public function getRemainingDaysAttribute()
    {
        $endDate = Carbon::parse($this->end_date);
        $now = Carbon::now()->startOfDay();
        return (int) $now->diffInDays($endDate, false);
    }

    // Tentukan Status & Warna Badge
    public function getExpiryStatusAttribute()
    {
        $days = $this->remaining_days;

        if ($days < 0) {
            return ['label' => 'Expired', 'color' => 'bg-red-600', 'text' => 'text-white'];
        } elseif ($days <= 7) {
            return ['label' => 'Sangat Mendesak', 'color' => 'bg-red-500', 'text' => 'text-white'];
        } elseif ($days <= 30) {
            return ['label' => 'Segera Habis', 'color' => 'bg-yellow-500', 'text' => 'text-gray-900'];
        } else {
            return ['label' => 'Aman', 'color' => 'bg-green-500', 'text' => 'text-white'];
        }
    }
}
