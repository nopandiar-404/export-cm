<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

class ProcessContractExport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    protected $exportId;
    protected $type;
    
    public function __construct($exportId, $type)
    {
        $this->exportId = $exportId;
        $this->type = $type;
    }
    
    public function handle()
    {
<<<<<<< HEAD
        try {
            // Update progress 0-30% (proses data)
            for ($i = 0; $i <= 30; $i += 10) {
                Cache::put($this->exportId, [
                    'status' => 'processing',
                    'progress' => $i,
                    'file_url' => null,
                    'message' => 'Mempersiapkan data...'
                ], now()->addMinutes(10));

                sleep(1); // Simulasi proses
            }

            // Update progress 40% (memproses file)
            Cache::put($this->exportId, [
                'status' => 'processing',
                'progress' => 40,
                'file_url' => null,
                'message' => 'Memproses file...'
            ], now()->addMinutes(10));

            // Generate file berdasarkan tipe
            $fileName = 'exports/contracts_' . $this->exportId;

            switch ($this->type) {
                case 'csv':
                    $fileName .= '.csv';
                    $this->generateCSV($fileName);
                    break;

                case 'pdf':
                    $fileName .= '.pdf';
                    $this->generatePDF($fileName);
                    break;

                case 'excel':
                default:
                    $fileName .= '.xlsx';
                    $this->generateExcel($fileName);
                    break;
            }

            // Update progress 100% dengan file URL
            Cache::put($this->exportId, [
                'status' => 'completed',
                'progress' => 100,
                'file_url' => route('export.download', ['id' => $this->exportId]),
                'file_path' => $fileName,
                'message' => 'Export selesai! File akan didownload otomatis.'
            ], now()->addMinutes(30));

        } catch (\Exception $e) {
            // Update status error
            Cache::put($this->exportId, [
                'status' => 'error',
                'progress' => 0,
                'file_url' => null,
                'message' => 'Export gagal: ' . $e->getMessage()
            ], now()->addMinutes(5));

            throw $e;
        }
    }

    /**
     * Generate CSV file
     */
    private function generateCSV($fileName)
    {
        $contracts = \App\Models\Contract::with('client')->get();

        $csvContent = "No,Nomor Kontrak,Nama Kontrak,Klien,Tanggal Mulai,Tanggal Berakhir,Status\n";

        foreach ($contracts as $index => $contract) {
            $csvContent .= ($index + 1) . ",";
            $csvContent .= '"' . $contract->contract_number . '",';
            $csvContent .= '"' . $contract->contract_name . '",';
            $csvContent .= '"' . ($contract->client->name ?? '-') . '",';
            $csvContent .= '"' . $contract->start_date->format('d/m/Y') . '",';
            $csvContent .= '"' . $contract->end_date->format('d/m/Y') . '",';
            $csvContent .= '"' . $this->getStatusLabel($contract->status) . '"' . "\n";
        }

        \Illuminate\Support\Facades\Storage::put($fileName, $csvContent);
    }

    /**
     * Generate PDF file
     */
    private function generatePDF($fileName)
    {
        $contracts = \App\Models\Contract::with('client')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.contracts-pdf', [
            'contracts' => $contracts,
            'export_date' => now()->format('d F Y H:i:s'),
            'total_records' => $contracts->count(),
            'status_counts' => $contracts->groupBy('status')->map->count(),
            'title' => 'Laporan Data Kontrak'
        ]);

        $pdf->setPaper('A4', 'landscape');
        \Illuminate\Support\Facades\Storage::put($fileName, $pdf->output());
    }

    /**
     * Generate Excel file
     */
    private function generateExcel($fileName)
    {
        Excel::store(new \App\Exports\ContractsExport(), $fileName);
    }

    /**
     * Get status label in Indonesian
     */
    private function getStatusLabel($status)
    {
        $labels = [
            'active' => 'Aktif',
            'grace_period' => 'Masa Tenggang',
            'expired' => 'Kadaluarsa',
            'terminated' => 'Dihentikan'
        ];

        return $labels[$status] ?? $status;
    }
}
=======
        // Update progress 0-50% (proses data)
        for ($i = 0; $i <= 50; $i += 10) {
            Cache::put($this->exportId, [
                'status' => 'processing',
                'progress' => $i,
                'file_url' => null,
                'message' => 'Mempersiapkan data...'
            ], now()->addMinutes(10));
            
            sleep(1); // Simulasi proses
        }
        
        // Generate file
        $fileName = 'exports/contracts_' . $this->exportId . '.xlsx';
        
        Excel::store(new \App\Exports\ContractsExport(), $fileName);
        
        // Update progress 100% dengan file URL
        Cache::put($this->exportId, [
            'status' => 'completed',
            'progress' => 100,
            'file_url' => route('export.download', ['id' => $this->exportId]),
            'file_path' => $fileName,
            'message' => 'Export selesai! File akan didownload otomatis.'
        ], now()->addMinutes(30));
    }
}
>>>>>>> 900a23b6c860d5d9e6e3317903903ea9837c846b
