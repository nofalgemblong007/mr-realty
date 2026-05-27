<?php

namespace App\Console\Commands;

use App\Models\RentalContract;
use App\Models\NotificationLog;
use App\Mail\ContractReminderMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class CheckExpiringContracts extends Command
{
    protected $signature = 'contracts:check-expiring';
    protected $description = 'Cek kontrak berakhir <= 30 hari dan kirim email ke marketing';

    public function handle()
    {
        $contracts = RentalContract::with(['agent', 'tenant', 'property'])
            ->where('status', 'active')
            ->get();

        foreach ($contracts as $contract) {
            $daysLeft = $contract->remaining_days;

            // Jika sisa hari <= 30 hari
            if ($daysLeft <= 30 && $daysLeft >= 0) {
                
                // Cek apakah sudah pernah kirim email untuk kontrak ini dalam bulan ini (mencegah spam harian)
                $alreadyNotified = NotificationLog::where('rental_contract_id', $contract->id)
                    ->where('notification_type', '30_days_warning')
                    ->where('sent_at', '>', Carbon::now()->subDays(25))
                    ->exists();

                if (!$alreadyNotified && $contract->agent && $contract->agent->email) {
                    try {
                        Mail::to($contract->agent->email)->send(new ContractReminderMail($contract));
                        
                        NotificationLog::create([
                            'rental_contract_id' => $contract->id,
                            'notification_type' => '30_days_warning',
                            'sent_at' => Carbon::now(),
                        ]);

                        $this->info("Email dikirim ke {$contract->agent->name} untuk tenant {$contract->tenant->name}");
                    } catch (\Exception $e) {
                        $this->error("Gagal mengirim email: " . $e->getMessage());
                    }
                }
            }
        }

        $this->info('Pengecekan selesai.');
    }
}
