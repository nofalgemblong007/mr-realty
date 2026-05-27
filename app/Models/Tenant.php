<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\HasWhatsapp;

class Tenant extends Model
{
    use HasFactory, HasWhatsapp;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'marketing_id',
    ];

    public function marketing()
    {
        return $this->belongsTo(User::class, 'marketing_id');
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function activeContract()
    {
        return $this->hasOne(Contract::class)->where('status', '!=', 'expired');
    }
    }