<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ContractExport;
use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $marketings = User::where('role', 'marketing')->get();
        
        $filters = [
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'status' => $request->get('status'),
            'marketing_id' => $request->get('marketing_id'),
            'property_type' => $request->get('property_type'),
        ];

        $contracts = Contract::with(['tenant', 'property', 'tenant.marketing'])
            ->when($filters['start_date'], fn($q) => $q->where('start_date', '>=', $filters['start_date']))
            ->when($filters['end_date'], fn($q) => $q->where('end_date', '<=', $filters['end_date']))
            ->when($filters['status'], fn($q) => $q->where('status', $filters['status']))
            ->when($filters['marketing_id'], fn($q) => $q->whereHas('tenant', fn($sq) => $sq->where('marketing_id', $filters['marketing_id'])))
            ->when($filters['property_type'], fn($q) => $q->whereHas('property', fn($sq) => $sq->where('type', $filters['property_type'])))
            ->latest()
            ->paginate(15);

        $summary = [
            'total_value' => $contracts->sum('price'),
            'count' => $contracts->total(),
        ];

        return view('admin.reports.index', compact('marketings', 'contracts', 'filters', 'summary'));
    }

    public function exportExcel(Request $request)
    {
        $filters = $request->all();
        return Excel::download(new ContractExport($filters), 'report-kontrak-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function exportCsv(Request $request)
    {
        $filters = $request->all();
        return Excel::download(new ContractExport($filters), 'report-kontrak-' . now()->format('Y-m-d') . '.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    public function exportPdf(Request $request)
    {
        $filters = [
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'status' => $request->get('status'),
            'marketing_id' => $request->get('marketing_id'),
            'property_type' => $request->get('property_type'),
        ];

        $contracts = Contract::with(['tenant', 'property', 'tenant.marketing'])
            ->when($filters['start_date'], fn($q) => $q->where('start_date', '>=', $filters['start_date']))
            ->when($filters['end_date'], fn($q) => $q->where('end_date', '<=', $filters['end_date']))
            ->when($filters['status'], fn($q) => $q->where('status', $filters['status']))
            ->when($filters['marketing_id'], fn($q) => $q->whereHas('tenant', fn($sq) => $sq->where('marketing_id', $filters['marketing_id'])))
            ->when($filters['property_type'], fn($q) => $q->whereHas('property', fn($sq) => $sq->where('type', $filters['property_type'])))
            ->get();

        $pdf = Pdf::loadView('admin.reports.pdf', compact('contracts', 'filters'));
        return $pdf->download('report-kontrak-' . now()->format('Y-m-d') . '.pdf');
    }
}
