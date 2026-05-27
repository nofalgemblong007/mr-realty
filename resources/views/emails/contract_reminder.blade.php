<!DOCTYPE html>
<html>
<body>
    <p>Halo {{ $contract->agent->name }},</p>

    <p>Kontrak sewa tenant atas nama <strong>{{ $contract->tenant->name }}</strong> untuk property <strong>{{ $contract->property->name }}</strong> dengan jenis <strong>{{ $contract->property->type }}</strong> akan berakhir pada tanggal <strong>{{ \Carbon\Carbon::parse($contract->end_date)->format('d M Y') }}</strong>.</p>

    <p>Sisa masa kontrak saat ini adalah <strong>{{ $contract->remaining_days }}</strong> hari.</p>

    <p>Segera lakukan follow up kepada tenant untuk proses:</p>
    <ul>
        <li>Perpanjangan kontrak</li>
        <li>Negosiasi harga sewa</li>
        <li>Konfirmasi status tenant</li>
    </ul>

    <p><strong>Detail Tenant:</strong><br>
    Nama Tenant: {{ $contract->tenant->name }}<br>
    Property: {{ $contract->property->name }}<br>
    Jenis Property: {{ $contract->property->type }}<br>
    Tanggal Mulai: {{ \Carbon\Carbon::parse($contract->start_date)->format('d M Y') }}<br>
    Tanggal Berakhir: {{ \Carbon\Carbon::parse($contract->end_date)->format('d M Y') }}<br>
    Nilai Sewa: Rp {{ number_format($contract->monthly_rent, 0, ',', '.') }}</p>

    <p>Silakan login ke sistem monitoring untuk melihat detail lengkap.</p>

    <p>Terima kasih.</p>
</body>
</html>
