<?php

namespace App\Http\Controllers;

use App\Exports\EquipmentExport;
use App\Models\Equipment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    /**
     * Display the equipment summary report.
     */
    public function index(): View
    {
        $equipment = $this->userEquipment();

        $totalItems = $equipment->count();
        $availableItems = $equipment->where('availability_status', 'available')->count();
        $unavailableItems = $totalItems - $availableItems;
        $totalValue = (float) $equipment->sum('unit_price');

        $byCategory = $equipment->groupBy('category')
            ->map(fn ($items) => [
                'count' => $items->count(),
                'value' => (float) $items->sum('unit_price'),
            ])
            ->sortKeys();

        return view('reports.index', compact(
            'totalItems',
            'availableItems',
            'unavailableItems',
            'totalValue',
            'byCategory'
        ));
    }

    /**
     * Download the equipment report as a PDF.
     */
    public function pdf()
    {
        $equipment = $this->userEquipment();

        $pdf = Pdf::loadView('reports.pdf', [
            'equipment' => $equipment,
            'totalValue' => (float) $equipment->sum('unit_price'),
            'generatedAt' => now(),
            'userName' => Auth::user()?->name ?? 'User',
        ])->setPaper('a4', 'landscape');

        return $pdf->download('equipment-report-'.now()->format('Y-m-d').'.pdf');
    }

    /**
     * Download the equipment report as an Excel spreadsheet.
     */
    public function excel()
    {
        return Excel::download(
            new EquipmentExport((int) Auth::id()),
            'equipment-report-'.now()->format('Y-m-d').'.xlsx'
        );
    }

    /**
     * Get the current user's equipment, sorted by name.
     */
    private function userEquipment()
    {
        return Equipment::query()
            ->forUser((int) Auth::id())
            ->orderBy('equipment_name')
            ->get();
    }
}
