<?php

namespace App\Exports;

use App\Models\Contract;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ContractsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Contract::with('client')->get();
    }
    
    public function headings(): array
    {
        return [
            'No. Kontrak',
            'Nama Klien',
            'Tanggal Mulai',
            'Tanggal Berakhir',
            'Nilai Kontrak',
            'Status',
            'Keterangan'
        ];
    }
    
    public function map($contract): array
    {
        return [
            $contract->contract_number,
            $contract->client->name,
            $contract->start_date,
            $contract->end_date,
            number_format($contract->value, 0, ',', '.'),
            $contract->status,
            $contract->notes
        ];
    }

    private function getStatusText($status)
    {
        $statuses = [
            'active' => 'Aktif',
            'grace_period' => 'Masa Tenggang',
            'expired' => 'Kadaluarsa',
            'terminated' => 'Dihentikan'
        ];

        return $statuses[$status] ?? $status;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style untuk header
            1    => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '0d6efd']]
            ],
            
            // Auto width untuk semua kolom
            'A:K' => [
                'alignment' => ['horizontal' => 'left']
            ],
            
            // Wrap text untuk kolom deskripsi
            'I' => [
                'alignment' => ['wrapText' => true]
            ],
        ];
    }
}