<?php

namespace App\Mail;

use App\Models\RentalContract;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContractReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contract;

    public function __construct(RentalContract $contract)
    {
        $this->contract = $contract;
    }

    public function build()
    {
        return $this->subject('Peringatan Masa Sewa Tenant Akan Berakhir')
                    ->view('emails.contract_reminder');
    }
}
