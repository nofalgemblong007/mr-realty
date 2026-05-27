@extends('layouts.marketing')

@section('title', 'Dashboard Marketing - MR Realty')

@section('page_title', 'Dashboard Monitoring')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h3 class="font-bold text-xl md:text-2xl mb-1">Halo, {{ auth()->user()->name }}! 👋</h3>
            <p class="text-secondary text-sm">Berikut ringkasan aktivitas tenant Anda hari ini.</p>
        </div>
        <span class="inline-flex items-center px-3 py-2 rounded-full text-sm" style="background: white; border: 1px solid #e5e7eb; color: #6b7280;">
            <i class="fas fa-calendar-alt me-2"></i>
            {{ now()->locale('id')->format('l, d M Y') }}
        </span>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <!-- Total Tenant -->
        <div class="bg-white rounded-2xl shadow-sm p-5 hover:-translate-y-1 transition-transform duration-300" style="box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-secondary text-sm font-medium mb-1">Total Tenant</p>
                    <h2 class="font-bold text-4xl mb-0" style="color: #059669;">{{ $stats['total_tenants'] }}</h2>
                </div>
                <div class="w-14 h-14 rounded-xl flex items-center justify-center" style="background: #ecfdf5;">
                    <i class="fas fa-users text-xl" style="color: #059669;"></i>
                </div>
            </div>
            <div class="mt-3 h-1.5 rounded-full" style="background: #d1fae5;">
                <div class="h-full rounded-full" style="width: 75%; background: linear-gradient(90deg, #10b981, #34d399);"></div>
            </div>
        </div>

        <!-- Kontrak Aktif -->
        <div class="bg-white rounded-2xl shadow-sm p-5 hover:-translate-y-1 transition-transform duration-300" style="box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-secondary text-sm font-medium mb-1">Kontrak Aktif</p>
                    <h2 class="font-bold text-4xl mb-0" style="color: #3b82f6;">{{ $stats['active_contracts'] }}</h2>
                </div>
                <div class="w-14 h-14 rounded-xl flex items-center justify-center" style="background: #eff6ff;">
                    <i class="fas fa-file-check text-xl" style="color: #3b82f6;"></i>
                </div>
            </div>
            <div class="mt-3 h-1.5 rounded-full" style="background: #dbeafe;">
                <div class="h-full rounded-full" style="width: 60%; background: linear-gradient(90deg, #3b82f6, #60a5fa);"></div>
            </div>
        </div>

        <!-- Segera Habis -->
        <div class="bg-white rounded-2xl shadow-sm p-5 hover:-translate-y-1 transition-transform duration-300" style="box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-secondary text-sm font-medium mb-1">Segera Habis</p>
                    <h2 class="font-bold text-4xl mb-0" style="color: #d97706;">{{ $stats['expiring_contracts'] }}</h2>
                </div>
                <div class="w-14 h-14 rounded-xl flex items-center justify-center" style="background: #fef3c7;">
                    <i class="fas fa-hourglass-half text-xl" style="color: #d97706;"></i>
                </div>
            </div>
            <div class="mt-3 h-1.5 rounded-full" style="background: #fef3c7;">
                <div class="h-full rounded-full" style="width: 40%; background: linear-gradient(90deg, #f59e0b, #fbbf24);"></div>
            </div>
        </div>

        <!-- Mendesak -->
        <div class="bg-white rounded-2xl shadow-sm p-5 hover:-translate-y-1 transition-transform duration-300" style="box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-secondary text-sm font-medium mb-1">Mendesak</p>
                    <h2 class="font-bold text-4xl mb-0" style="color: #dc2626;">{{ $stats['urgent_contracts'] }}</h2>
                </div>
                <div class="w-14 h-14 rounded-xl flex items-center justify-center" style="background: #fee2e2;">
                    <i class="fas fa-exclamation-triangle text-xl" style="color: #dc2626;"></i>
                </div>
            </div>
            <div class="mt-3 h-1.5 rounded-full" style="background: #fee2e2;">
                <div class="h-full rounded-full" style="width: 25%; background: linear-gradient(90deg, #ef4444, #f87171);"></div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
        <div class="xl:col-span-2">
            <!-- Alert -->
            @if($expiringContracts->count() > 0)
            <div class="bg-white rounded-2xl shadow-sm mb-6 overflow-hidden" style="background: linear-gradient(135deg, #fef2f2, #fff);">
                <div class="p-5">
                    <div class="flex items-center mb-3">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center me-3" style="background: #fee2e2;">
                            <i class="fas fa-bell text-lg" style="color: #dc2626;"></i>
                        </div>
                        <div>
                            <h5 class="font-bold mb-0">Perlu Follow Up!</h5>
                            <p class="text-secondary text-sm mb-0">Tenant berikut membutuhkan perhatian Anda.</p>
                        </div>
                    </div>
                    <table class="w-full">
                        <tbody>
                            @foreach($expiringContracts->take(3) as $contract)
                            <tr class="border-b" style="border-color: #f3f4f6;">
                                <td class="py-3">
                                    <div class="font-bold">{{ $contract->tenant->name }}</div>
                                    <div class="text-secondary text-sm">{{ $contract->property->name }}</div>
                                </td>
                                <td class="py-3">
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold"
                                          style="background: {{ $contract->status == 'urgent' ? '#fee2e2' : '#fef3c7' }}; color: {{ $contract->status == 'urgent' ? '#991b1b' : '#92400e' }};">
                                        {{ $contract->remaining_days }} hari lagi
                                    </span>
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ $contract->tenant->whatsapp_url }}" target="_blank" 
                                       class="inline-flex items-center px-3 py-1.5 rounded-full text-sm text-white" style="background: #25d366;">
                                        <i class="fab fa-whatsapp me-1"></i> Hubungi
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Tenant Table -->
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden" style="box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
                <div class="p-5 border-b flex flex-wrap justify-between items-center gap-3" style="border-color: #f3f4f6;">
                    <h5 class="font-bold text-lg mb-0">Daftar Tenant Anda</h5>
                    <form method="GET" class="flex gap-2">
                        <select name="status" class="px-3 py-2 rounded-lg text-sm border-0" style="background: #ecfdf5;" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="active" {{ $statusFilter == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="expiring" {{ $statusFilter == 'expiring' ? 'selected' : '' }}>Segera Habis</option>
                            <option value="urgent" {{ $statusFilter == 'urgent' ? 'selected' : '' }}>Mendesak</option>
                        </select>
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead style="background: #f9fafb;">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase" style="color: #6b7280;">Tenant</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase" style="color: #6b7280;">Properti</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase" style="color: #6b7280;">Status</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase" style="color: #6b7280;">Sisa Hari</th>
                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase" style="color: #6b7280;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contracts as $contract)
                            <tr class="border-b hover:bg-gray-50 transition-colors" style="border-color: #f3f4f6;">
                                <td class="px-5 py-4">
                                    <div class="font-bold">{{ $contract->tenant->name }}</div>
                                    <div class="text-secondary text-sm">{{ $contract->tenant->email }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-medium text-sm">{{ $contract->property->name }}</div>
                                    <div class="text-secondary text-sm">{{ $contract->formatted_price }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold"
                                          style="background: {{ $contract->status == 'active' ? '#dcfce7' : ($contract->status == 'expiring' ? '#fef3c7' : '#fee2e2') }}; 
                                                 color: {{ $contract->status == 'active' ? '#166534' : ($contract->status == 'expiring' ? '#92400e' : '#991b1b') }};">
                                        {{ ucfirst($contract->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-bold {{ $contract->remaining_days <= 30 ? 'text-red-600' : '' }}">
                                        {{ $contract->remaining_days < 0 ? 'Expired' : $contract->remaining_days . ' hari' }}
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ $contract->tenant->whatsapp_url }}" target="_blank" 
                                       class="inline-flex w-10 h-10 items-center justify-center rounded-full shadow-sm" style="background: #f3f4f6;">
                                        <i class="fab fa-whatsapp" style="color: #25d366;"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center">
                                    <i class="fas fa-inbox text-4xl opacity-25 mb-3" style="color: #9ca3af;"></i>
                                    <h6 class="text-secondary mb-1">Tidak ada tenant</h6>
                                    <p class="text-secondary text-sm mb-0">Tenant yang Anda tangani akan muncul di sini.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($contracts->hasPages())
                <div class="p-4 border-t" style="border-color: #f3f4f6;">
                    {{ $contracts->links() }}
                </div>
                @endif
            </div>
        </div>

        <!-- Tips Sidebar -->
        <div class="xl:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm h-full" style="box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
                <div class="p-5 border-b" style="border-color: #f3f4f6;">
                    <h5 class="font-bold text-lg mb-0">Tips Marketing</h5>
                </div>
                <div class="p-5 pt-4">
                    <div class="p-4 rounded-xl mb-3" style="background: linear-gradient(135deg, #ecfdf5, #fff);">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-3" style="background: #fef3c7;">
                            <i class="fas fa-lightbulb text-lg" style="color: #d97706;"></i>
                        </div>
                        <h6 class="font-bold mb-2">Follow up 30 hari sebelum</h6>
                        <p class="text-secondary text-sm mb-0">Tenant lebih cenderung memperpanjang jika dihubungi jauh-jauh hari sebelum masa sewa berakhir.</p>
                    </div>
                    <div class="p-4 rounded-xl mb-3" style="background: linear-gradient(135deg, #eff6ff, #fff);">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-3" style="background: #dbeafe;">
                            <i class="fas fa-handshake text-lg" style="color: #3b82f6;"></i>
                        </div>
                        <h6 class="font-bold mb-2">Bangun Hubungan</h6>
                        <p class="text-secondary text-sm mb-0">Pastikan tenant merasa puas dengan kondisi properti untuk mempermudah proses negosiasi ulang.</p>
                    </div>
                    <div class="p-4 rounded-xl" style="background: linear-gradient(135deg, #dcfce7, #fff);">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-3" style="background: #bbf7d0;">
                            <i class="fas fa-star text-lg" style="color: #16a34a;"></i>
                        </div>
                        <h6 class="font-bold mb-2">Tawarkan Nilai Tambah</h6>
                        <p class="text-secondary text-sm mb-0">Sediakan fasilitas tambahan atau diskon untuk tenant lama sebagai apresiasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection