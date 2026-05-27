<?php

namespace App\Traits;

trait HasWhatsapp
{
    /**
     * Format phone number and return WhatsApp URL
     * 
     * @param string|null $customMessage
     * @return string|null
     */
    public function getWhatsappUrl($customMessage = null)
    {
        $phone = $this->phone ?? ($this->value ?? null);
        if (!$phone) return null;

        // Clean non-numeric
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Handle Indonesian format
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '8')) {
            $phone = '62' . $phone;
        }

        $message = urlencode($customMessage ?? "Halo, saya tertarik dengan properti di MR Realty.");
        return "https://wa.me/{$phone}?text={$message}";
    }

    /**
     * Accessor for whatsapp_url
     */
    public function getWhatsappUrlAttribute()
    {
        return $this->getWhatsappUrl();
    }
}
