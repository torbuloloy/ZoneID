<?php

namespace App\Exports;

use App\Models\Delegates;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\Exportable;

class DelegatesExport implements FromCollection, WithHeadings, WithMapping
{
    use Exportable;

    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Delegates::with(['zone', 'circuit', 'church']);

        // Apply filters dynamically
        foreach ($this->filters as $key => $value) {
            if ($value !== null && $value !== '') {
                $query->where($key, $value);
            }
        }

        return $query->get();
    }

    public function map($delegate): array
    {
        return [
            $delegate->id,
            $delegate->last_name,
            $delegate->first_name,
            $delegate->middle_name,
            $delegate->age,
            $delegate->role,
            $delegate->concerns,
            $delegate->church?->church_name ?? 'N/A',
            $delegate->circuit?->circuit_name ?? 'N/A',
            $delegate->zone?->zone_name ?? 'N/A',
            $delegate->created_at?->format('Y-m-d H:i:s'),
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Last Name',
            'First Name',
            'Middle Name',
            'Age',
            'Role',
            'Concerns',
            'Church',
            'Circuit',
            'Zone',
            'Created At',
        ];
    }
}
