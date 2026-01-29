<?php

namespace App\Http\Controllers;

use App\Exports\ContractsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

class ContractsExportController extends Controller
{
    // Endpoint untuk memulai export
    public function export(Request $request)
    {
        $type = $request->query('type', 'excel');
        $exportId = uniqid('export_', true);
        
        // Simpan status export di cache (atau database)
        Cache::put($exportId, [
            'status' => 'processing',
            'progress' => 0,
            'file_url' => null,
            'message' => 'Mengkspor Data...'
        ], now()->addMinutes(10));
        
        // Dispatch job untuk proses export (background)
        \App\Jobs\ProcessContractExport::dispatch($exportId, $type);
        
        return response()->json([
            'export_id' => $exportId,
            'message' => 'Proses export dimulai',
            'check_url' => route('export.check', ['id' => $exportId])
        ]);
    }
    
    // Endpoint untuk mengecek progress
    public function checkExport($id)
    {
        $status = Cache::get($id, [
            'status' => 'not_found',
            'progress' => 0,
            'file_url' => null,
            'message' => 'Export tidak ditemukan'
        ]);
        
        return response()->json($status);
    }
    
    // Endpoint untuk download file
    public function downloadExport($id)
    {
        $status = Cache::get($id);
        
        if (!$status || !isset($status['file_path'])) {
            abort(404, 'File tidak ditemukan');
        }
        
        return response()->download(
            storage_path('app/' . $status['file_path']),
            'contracts_' . date('Ymd_His') . '.xlsx'
        );
    }
}