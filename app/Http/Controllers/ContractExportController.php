<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Jobs\ProcessContractExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ContractExportController extends Controller
{
    /**
     * Endpoint untuk memulai export (background processing)
     */
    public function export(Request $request)
    {
        try {
            $type = $request->get('type', 'excel');
            $exportId = uniqid('export_', true);

            // Simpan status export di cache
            Cache::put($exportId, [
                'status' => 'processing',
                'progress' => 0,
                'file_url' => null,
                'message' => 'Mengkspor Data...'
            ], now()->addMinutes(10));

            // Dispatch job untuk proses export (background)
            ProcessContractExport::dispatch($exportId, $type);

            Log::info('Export job dispatched', [
                'export_id' => $exportId,
                'type' => $type
            ]);

            return response()->json([
                'export_id' => $exportId,
                'message' => 'Proses export dimulai',
                'check_url' => route('export.check', ['id' => $exportId])
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to start export: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal memulai export: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Endpoint untuk mengecek progress export
     */
=======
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
>>>>>>> 900a23b6c860d5d9e6e3317903903ea9837c846b
    public function checkExport($id)
    {
        $status = Cache::get($id, [
            'status' => 'not_found',
            'progress' => 0,
            'file_url' => null,
            'message' => 'Export tidak ditemukan'
        ]);
<<<<<<< HEAD

        return response()->json($status);
    }

    /**
     * Endpoint untuk download file export
     */
    public function downloadExport($id)
    {
        $status = Cache::get($id);

        if (!$status || !isset($status['file_path'])) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak ditemukan'
            ], 404);
        }

        $filePath = storage_path('app/' . $status['file_path']);

        if (!file_exists($filePath)) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak tersedia'
            ], 404);
        }

        // Determine file extension and MIME type
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $mimeTypes = [
            'csv' => 'text/csv',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'pdf' => 'application/pdf'
        ];

        $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
        $fileName = 'contracts_' . date('Ymd_His') . '.' . $extension;

        return response()->download($filePath, $fileName, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
        ]);
    }

    /**
     * Endpoint untuk membatalkan export
     */
    public function cancelExport($id)
    {
        $status = Cache::get($id);

        if (!$status) {
            return response()->json([
                'success' => false,
                'message' => 'Export tidak ditemukan'
            ], 404);
        }

        if ($status['status'] === 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Export sudah selesai, tidak dapat dibatalkan'
            ], 400);
        }

        // Hapus dari cache
        Cache::forget($id);

        // Hapus file jika ada
        if (isset($status['file_path'])) {
            $filePath = storage_path('app/' . $status['file_path']);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        Log::info('Export cancelled', ['export_id' => $id]);

        return response()->json([
            'success' => true,
            'message' => 'Export berhasil dibatalkan'
        ]);
    }
}
=======
        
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
>>>>>>> 900a23b6c860d5d9e6e3317903903ea9837c846b
