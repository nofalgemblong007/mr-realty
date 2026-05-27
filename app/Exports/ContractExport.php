<?php

namespace App\Exports;

use App\Models\Contract;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ContractExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function query()
    {
        return Contract::with(['tenant', 'property', 'tenant.marketing'])
            ->when($this->filters['start_date'] ?? null, fn($q) => $q->where('start_date', '>=', $this->filters['start_date']))
            ->when($this->filters['end_date'] ?? null, fn($q) => $q->where('end_date', '<=', $this->filters['end_date']))
            ->when($this->filters['status'] ?? null, fn($q) => $q->where('status', $this->filters['status']))
            ->when($this->filters['marketing_id'] ?? null, fn($q) => $q->whereHas('tenant', fn($sq) => $sq->where('marketing_id', $this->filters['marketing_id'])))
            ->when($this->filters['property_type'] ?? null, fn($q) => $q->whereHas('property', fn($sq) => $sq->where('type', $this->filters['property_type'])));
    }

    public function headings(): array
    {
        return [
            'ID Kontrak',
            'Nama Tenant',
            'Telepon Tenant',
            'Nama Properti',
            'Tipe Properti',
            'Alamat Properti',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Harga Sewa',
            'Status',
            'Marketing PIC',
        ];
    }

    public function map($contract): array
    {
        return [
            $contract->id,
            $contract->tenant->name,
            $contract->tenant->phone,
            $contract->property->name,
            $contract->property->type_label,
            $contract->property->address,
            $contract->start_date->format('d/m/Y'),
            $contract->end_date->format('d/m/Y'),
            $contract->price,
            ucfirst($contract->status),
            $contract->tenant->marketing->name ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'EEEEEE']]],
        ];
    }
}
