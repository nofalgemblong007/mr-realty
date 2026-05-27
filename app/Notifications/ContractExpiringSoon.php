<?php

namespace App\Notifications;

use App\Models\RentalContract;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContractExpiringSoon extends Notification
{
    use Queueable;

    protected $contract;

    /**
     * Create a new notification instance.
     */
    public function __construct(RentalContract $contract)
    {
        $this->contract = $contract;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Peringatan: Masa Sewa Tenant Segera Berakhir')
                    ->greeting('Halo, ' . $notifiable->name)
                    ->line('Ini adalah pengingat otomatis bahwa kontrak berikut akan segera berakhir dalam 30 hari:')
                    ->line('Nomor Kontrak: ' . $this->contract->contract_number)
                    ->line('Nama Tenant: ' . $this->contract->tenant->name)
                    ->line('Properti: ' . $this->contract->property->name)
                    ->line('Tanggal Berakhir: ' . \Carbon\Carbon::parse($this->contract->end_date)->format('d M Y'))
                    ->action('Lihat Dashboard', url('/dashboard'))
                    ->line('Mohon segera hubungi tenant untuk proses perpanjangan.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'contract_id' => $this->contract->id,
            'contract_number' => $this->contract->contract_number,
            'tenant_name' => $this->contract->tenant->name,
            'property_name' => $this->contract->property->name,
            'end_date' => $this->contract->end_date,
            'message' => "Contract {$this->contract->contract_number} for {$this->contract->tenant->name} is expiring on {$this->contract->end_date}.",
        ];
    }
}
