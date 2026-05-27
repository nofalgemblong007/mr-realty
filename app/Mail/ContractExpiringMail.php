<?php

namespace App\Mail;

use App\Models\Contract;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContractExpiringMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contract;

    public function __construct(Contract $contract)
    {
        $this->contract = $contract;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🔔 Notifikasi: Kontrak Tenant Akan Segera Berakhir - MR Realty',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.contracts.expiring',
            with: [
                'tenantName' => $this->contract->tenant->name,
                'propertyName' => $this->contract->property->name,
                'endDate' => $this->contract->formatted_end_date,
                'remainingDays' => $this->contract->remaining_days,
                'whatsappUrl' => $this->contract->tenant->whatsapp_url,
                'phone' => $this->contract->tenant->phone,
            ],
        );
    }
}