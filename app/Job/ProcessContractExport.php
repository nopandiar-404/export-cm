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