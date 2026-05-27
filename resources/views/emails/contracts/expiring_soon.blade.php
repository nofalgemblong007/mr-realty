<x-mail::message>
# Notifikasi Masa Sewa Tenant

Halo {{ $contract->marketing->name }},

Kami ingin memberitahukan bahwa kontrak sewa tenant berikut akan segera berakhir:

- **Nama Tenant:** {{ $contract->tenant->name }}
- **Properti:** {{ $contract->property->name }}
- **Tanggal Berakhir:** {{ $contract->end_date->format('d M Y') }}
- **Sisa Hari:** {{ $contract->days_remaining }} hari lagi

Harap segera melakukan follow up kepada tenant untuk penawaran perpanjangan sewa.

<x-mail::button :url="'https://wa.me/' . str_replace(['+', ' '], '', $contract->tenant->phone) . '?text=Halo%20' . urlencode($contract->tenant->name) . ',%20kami%20dari%20MR%20Realty%20ingin%20mengingatkan%20bahwa%20masa%20sewa%20properti%20' . urlencode($contract->property->name) . '%20akan%20berakhir%20pada%20' . $contract->end_date->format('d/m/Y') . '.%20Apakah%20ingin%20diperpanjang?'">
Follow Up WhatsApp
</x-mail::button>

Terima kasih,<br>
Sistem Monitoring {{ config('app.name') }}
</x-mail::message>