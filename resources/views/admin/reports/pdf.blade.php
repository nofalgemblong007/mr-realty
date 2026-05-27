<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kontrak - MR Realty</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1e3a8a; padding-bottom: 10px; }
        .header h2 { color: #1e3a8a; margin: 0; }
        .filters { margin-bottom: 20px; font-size: 10px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #f3f4f6; color: #1e3a8a; text-align: left; padding: 10px; border: 1px solid #ddd; }
        td { padding: 10px; border: 1px solid #ddd; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: right; font-size: 10px; color: #999; }
        .status-badge { padding: 3px 8px; border-radius: 10px; font-size: 10px; text-transform: uppercase; }
        .status-active { background-color: #dcfce7; color: #166534; }
        .status-expiring { background-color: #fef9c3; color: #854d0e; }
        .status-expired { background-color: #fee2e2; color: #991b1b; }
        .total-row { font-weight: bold; background-color: #f9fafb; }
    </style>
</head>
<body>
    <div class="header">
        <h2>MR REALTY - LAPORAN KONTRAK</h2>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="filters">
        <strong>Filter:</strong> 
        Periode: {{ $filters['start_date'] ?? '-' }} s/d {{ $filters['end_date'] ?? '-' }} | 
        Status: {{ $filters['status'] ?? 'Semua' }} | 
        Properti: {{ $filters['property_type'] ?? 'Semua' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tenant</th>
                <th>Properti</th>
                <th>Masa Sewa</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($contracts as $index => $contract)
            @php $total += $contract->price; @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $contract->tenant->name }}</strong><br>
                    <small>{{ $contract->tenant->phone }}</small>
                </td>
                <td>{{ $contract->property->name }}</td>
                <td>{{ $contract->start_date->format('d/m/y') }} - {{ $contract->end_date->format('d/m/y') }}</td>
                <td>Rp {{ number_format($contract->price, 0, ',', '.') }}</td>
                <td>
                    <span class="status-badge status-{{ $contract->status }}">
                        {{ $contract->status }}
                    </span>
                </td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4" style="text-align: right;">TOTAL NILAI SEWA</td>
                <td colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Halaman 1 dari 1 - MR Realty Property Management System
    </div>
</body>
</html>
