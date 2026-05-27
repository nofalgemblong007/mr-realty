@component('mail::message')
# 🔔 Notifikasi Kontrak Segera Berakhir

Halo {{ $marketingName }},

Berikut adalah informasi kontrak tenant yang akan segera berakhir:

## Detail Tenant
- **Nama Tenant:** {{ $tenantName }}
- **Property:** {{ $propertyName }}
- **Tanggal Berakhir:** {{ $endDate }}
- **Sisa Hari:** {{ $remainingDays }} hari

## Tindakan Diperlukan
Mohon segera lakukan follow up ke tenant untuk perpanjangan kontrak.

@component('mail::button', ['url' => $whatsappUrl])
<i class="fab fa-whatsapp"></i> Hubungi via WhatsApp
@endcomponent

atau hubungi langsung ke: {{ $phone }}

---
Sistem Monitoring MR Realty

<small>Pemberitahuan ini dikirim secara otomatis oleh sistem.</small>
@endcomponent