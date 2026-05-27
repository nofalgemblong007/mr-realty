<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\HasWhatsapp;

class Setting extends Model
{
    use HasWhatsapp;
    protected $fillable = ['key', 'value', 'group'];

    public static function getValue($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function getAdminWhatsappUrl($customMessage = null)
    {
        $setting = self::where('key', 'admin_whatsapp')->first();
        return $setting ? $setting->getWhatsappUrl($customMessage) : null;
    }
}
