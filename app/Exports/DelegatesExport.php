<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class DelegatesExport implements FromCollection, WithHeadings, WithStyles, WithEvents
{
    use Exportable;

    protected array $filters;

    // We keep track of the total data count to know where the summary starts
    protected int $dataCount = 0;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection(): Collection
    {
        /** =========================
         * MAIN DATA
         * ========================= */
        $delegates = DB::table('delegates')
            ->leftJoin('churches', 'delegates.church_id', '=', 'churches.id')
            ->leftJoin('circuits', 'delegates.circuit_id', '=', 'circuits.id')
            ->leftJoin('zones', 'delegates.zone_id', '=', 'zones.id')
            ->selectRaw("
                delegates.id,
                delegates.last_name,
                delegates.first_name,
                delegates.middle_name,
                delegates.age,
                delegates.role,
                delegates.concerns,
                churches.church_name,
                circuits.circuit_name,
                zones.zone_name,
                'Delegate' as source,
                delegates.created_at
            ");

        $preRegs = DB::table('pre_registrations')
            ->leftJoin('churches', 'pre_registrations.church_id', '=', 'churches.id')
            ->leftJoin('circuits', 'pre_registrations.circuit_id', '=', 'circuits.id')
            ->leftJoin('zones', 'pre_registrations.zone_id', '=', 'zones.id')
            ->selectRaw("
                pre_registrations.id,
                pre_registrations.last_name,
                pre_registrations.first_name,
                pre_registrations.middle_name,
                pre_registrations.age,
                NULL as role,
                pre_registrations.concerns,
                churches.church_name,
                circuits.circuit_name,
                zones.zone_name,
                'Pre-Registration' as source,
                pre_registrations.created_at
            ");

        // Apply Filters
        foreach ($this->filters as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            if (Schema::hasColumn('delegates', $key)) {
                $delegates->where("delegates.$key", $value);
            }

            if (Schema::hasColumn('pre_registrations', $key)) {
                $preRegs->where("pre_registrations.$key", $value);
            }
        }

        // --- FIX 1: Convert Database Objects to Arrays ---
        $rows = $delegates
            ->unionAll($preRegs)
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($item) {
                return (array) $item; // <--- Vital conversion
            });

        // Store the count so we know where to start styling the summary
        $this->dataCount = $rows->count();

        /** =========================
         * SUMMARY SECTION
         * ========================= */
        $summary = collect();
        $summary->push($this->blankRow()); // Spacer row

// Totals
        $summary->push($this->summaryRow('TOTAL ON-SITE REGISTRATIONS', DB::table('delegates')->count()));
        $summary->push($this->summaryRow('TOTAL PRE-REGISTRATIONS', DB::table('pre_registrations')->count()));

// Roles
        $summary->push($this->summaryRow('TOTAL DELEGATES', DB::table('delegates')->where('role', 'delegate')->count()));
        $summary->push($this->summaryRow('TOTAL PASTORS', DB::table('delegates')->where('role', 'pastor')->count()));
        $summary->push($this->summaryRow(
            'TOTAL WORKING COMMITTEE',
            DB::table('delegates')->where('role', 'working committee')->count()
        ));

// NEW: PK count
        $summary->push($this->summaryRow(
            'TOTAL PK (YES)',
            DB::table('delegates')->where('is_pk', 'yes')->count()
        ));

// NEW: Age brackets
        $summary->push($this->summaryRow(
            'TOTAL AGE 20 AND UP',
            DB::table('delegates')->where('age', '>=', 20)->count()
        ));

        $summary->push($this->summaryRow(
            'TOTAL AGE 15 - 19',
            DB::table('delegates')->whereBetween('age', [15, 19])->count()
        ));

        $summary->push($this->summaryRow(
            'TOTAL AGE 14 AND BELOW',
            DB::table('delegates')->where('age', '<=', 14)->count()
        ));

// Highest church delegates
        $topChurch = DB::table('delegates')
            ->join('churches', 'delegates.church_id', '=', 'churches.id')
            ->select('churches.church_name', DB::raw('COUNT(*) as total'))
            ->groupBy('churches.church_name')
            ->orderByDesc('total')
            ->first();

        if ($topChurch) {
            $summary->push($this->summaryRow(
                'HIGHEST CHURCH DELEGATES',
                "{$topChurch->church_name} ({$topChurch->total})"
            ));
        }

        return $rows->concat($summary);
    }

    public function headings(): array
    {
        return [
            'ID', 'Last Name', 'First Name', 'Middle Name', 'Age', 'Role',
            'Concerns', 'Church', 'Circuit', 'Zone', 'Source', 'Created At',
        ];
    }

    /**
     * =========================================
     * DESIGN & STYLING
     * =========================================
     */

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();

        // 1. Style the Header Row (Row 1)
        $sheet->getStyle('A1:L1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'], // White text
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF1F4E78'], // Dark Blue background
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // 2. Style the Data Rows (Borders)
        // We assume data is from row 2 to $this->dataCount + 1 (accounting for header)
        $dataEndRow = $this->dataCount + 1;

        if($this->dataCount > 0) {
            $sheet->getStyle("A2:L{$dataEndRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => 'FFCCCCCC'], // Light Grey Border
                    ],
                ],
            ]);

            // Center Align ID column and Age
            $sheet->getStyle("A2:A{$dataEndRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E2:E{$dataEndRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // 3. Style the Summary Section
        // Summary starts after data + 1 blank row.
        $summaryStart = $dataEndRow + 2;

        if ($summaryStart <= $lastRow) {
            $range = "H{$summaryStart}:L{$lastRow}"; // Columns H to L contain the summary data

            $sheet->getStyle($range)->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => 'FF000000'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFFEF3C7'], // Light Yellow background for summary
                ],
                'borders' => [
                    'outline' => [
                        'borderStyle' => Border::BORDER_MEDIUM,
                        'color' => ['argb' => 'FF000000'],
                    ],
                ]
            ]);

            // Right Align the Labels (Column H) and Values (Column L)
            $sheet->getStyle("H{$summaryStart}:H{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("L{$summaryStart}:L{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }

        return [];
    }

    /**
     * Use Events to trigger auto-sizing
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Auto-size all columns (A to L)
                foreach (range('A', 'L') as $columnID) {
                    $event->sheet->getDelegate()->getColumnDimension($columnID)->setAutoSize(true);
                }
            },
        ];
    }

    // Helper functions
    private function blankRow(): array
    {
        return array_fill(0, 12, '');
    }

    private function summaryRow(string $label, $value): array
    {
        return [
            '', '', '', '', '', '', '',
            $label, // Column H
            '', '', '',
            $value, // Column L
        ];
    }
}
