<?php

namespace App\Exports;

use App\Models\Equipment;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EquipmentExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private readonly ?int $userId = null) {}

    public function collection(): Collection
    {
        $query = Equipment::query();

        if ($this->userId !== null) {
            $query->forUser($this->userId);
        }

        return $query->orderBy('equipment_name')->get();
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'Equipment Name',
            'Category',
            'Unit Price',
            'Description',
            'Availability',
            'Date Added',
        ];
    }

    /**
     * @param  Equipment  $equipment
     * @return array<int, mixed>
     */
    public function map($equipment): array
    {
        return [
            $equipment->equipment_name,
            $equipment->category,
            (float) $equipment->unit_price,
            $equipment->description,
            $equipment->status_label,
            $equipment->created_at?->format('Y-m-d'),
        ];
    }
}
