<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        // Query dasar dengan eager loading
        $query = Client::withCount('contracts')
            ->when($request->has('search') && $request->search != '', function($q) use ($request) {
                $search = $request->search;
                $q->where(function($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%")
                          ->orWhere('phone', 'like', "%{$search}%")
                          ->orWhere('pic_name', 'like', "%{$search}%")
                          ->orWhere('pic_email', 'like', "%{$search}%");
                });
            })
            ->when($request->has('status') && in_array($request->status, ['active', 'inactive']), function($q) use ($request) {
                $q->where('status', $request->status);
            });

        // Sorting
        if ($request->has('sort')) {
            $order = $request->get('order', 'asc');
            $query->orderBy($request->sort, $order);
        } else {
            $query->orderBy('name', 'asc');
        }

        // Pagination
        $clients = $query->paginate(10)->appends($request->all());

        // Hitung statistik untuk footer
        $activeCount = Client::where('status', 'active')->count();
        $inactiveCount = Client::where('status', 'inactive')->count();

        return view('clients.index', compact('clients', 'activeCount', 'inactiveCount'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateClientData($request);
        
        DB::beginTransaction();
        
        try {
            $client = Client::create($validated);
            
            DB::commit();
            
            return redirect()->route('clients.index')
                ->with('success', 'Klien berhasil ditambahkan.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan klien: ' . $e->getMessage());
        }
    }

    public function show(Client $client)
    {
        // Eager load contracts with count
        $client->load(['contracts' => function($query) {
            $query->orderBy('created_at', 'desc');
        }]);
        
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $this->validateClientData($request, $client->id);
        
        DB::beginTransaction();
        
        try {
            $client->update($validated);
            
            DB::commit();
            
            return redirect()->route('clients.index')
                ->with('success', 'Klien berhasil diperbarui.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui klien: ' . $e->getMessage());
        }
    }

    public function destroy(Client $client)
    {
        // Cek apakah klien memiliki kontrak
        if ($client->contracts()->exists()) {
            return back()
                ->with('error', 'Tidak dapat menghapus klien karena masih memiliki kontrak terkait.');
        }
        
        DB::beginTransaction();
        
        try {
            $client->delete();
            
            DB::commit();
            
            return redirect()->route('clients.index')
                ->with('success', 'Klien berhasil dihapus.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->with('error', 'Gagal menghapus klien: ' . $e->getMessage());
        }
    }

    // Bulk actions
    public function bulkActions(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'client_ids' => 'required|json'
        ]);
        
        $clientIds = json_decode($request->client_ids);
        $action = $request->action;
        
        if (empty($clientIds)) {
            return back()->with('error', 'Tidak ada klien yang dipilih.');
        }
        
        DB::beginTransaction();
        
        try {
            $query = Client::whereIn('id', $clientIds);
            
            switch ($action) {
                case 'activate':
                    $query->update(['status' => 'active']);
                    $message = 'Klien berhasil diaktifkan.';
                    break;
                    
                case 'deactivate':
                    $query->update(['status' => 'inactive']);
                    $message = 'Klien berhasil dinonaktifkan.';
                    break;
                    
                case 'delete':
                    // Cek apakah ada klien yang memiliki kontrak
                    $clientsWithContracts = Client::whereIn('id', $clientIds)
                        ->whereHas('contracts')
                        ->count();
                        
                    if ($clientsWithContracts > 0) {
                        return back()->with('error', 'Beberapa klien memiliki kontrak dan tidak dapat dihapus.');
                    }
                    
                    $query->delete();
                    $message = 'Klien berhasil dihapus.';
                    break;
                    
                default:
                    return back()->with('error', 'Aksi tidak valid.');
            }
            
            DB::commit();
            
            return back()->with('success', $message);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->with('error', 'Gagal melakukan aksi: ' . $e->getMessage());
        }
    }

    // Export data
    public function export(Request $request)
    {
        $type = $request->get('type', 'csv');
        $status = $request->get('status');
        $search = $request->get('search');
        
        $clients = Client::when($status, function($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($search, function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderBy('name', 'asc')
            ->get();
        
        if ($type === 'csv') {
            return $this->exportClientsCSV($clients);
        } elseif ($type === 'excel') {
            return $this->exportClientsExcel($clients);
        } elseif ($type === 'pdf') {
            return $this->exportClientsPDF($clients);
        }
        
        // Default: return JSON
        return response()->json($clients);
    }
    
    /**
     * Export clients to CSV.
     */
    private function exportClientsCSV($clients)
    {
        $filename = 'Klien_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = array(
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        );
        
        $callback = function() use ($clients) {
            $file = fopen('php://output', 'w');
            
            // Set UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Write header row
            fputcsv($file, [
                'No',
                'Nama Klien',
                'Email',
                'Telepon',
                'PIC Nama',
                'PIC Email',
                'PIC Telepon',
                'Alamat',
                'Status',
                'Catatan'
            ]);
            
            // Write data rows
            $index = 1;
            foreach ($clients as $client) {
                fputcsv($file, [
                    $index++,
                    $client->name ?? '-',
                    $client->email ?? '-',
                    $client->phone ?? '-',
                    $client->pic_name ?? '-',
                    $client->pic_email ?? '-',
                    $client->pic_phone ?? '-',
                    $client->address ?? '-',
                    $this->getClientStatusLabel($client->status),
                    $client->notes ?? '-'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Export clients to Excel format.
     */
    private function exportClientsExcel($clients)
    {
        $filename = 'Klien_' . date('Y-m-d_H-i-s') . '.xlsx';
        
        $headers = array(
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        );
        
        $callback = function() use ($clients) {
            $file = fopen('php://output', 'w');
            
            // Write header row
            fputcsv($file, [
                'No',
                'Nama Klien',
                'Email',
                'Telepon',
                'PIC Nama',
                'PIC Email',
                'PIC Telepon',
                'Alamat',
                'Status',
                'Catatan'
            ]);
            
            // Write data rows
            $index = 1;
            foreach ($clients as $client) {
                fputcsv($file, [
                    $index++,
                    $client->name ?? '-',
                    $client->email ?? '-',
                    $client->phone ?? '-',
                    $client->pic_name ?? '-',
                    $client->pic_email ?? '-',
                    $client->pic_phone ?? '-',
                    $client->address ?? '-',
                    $this->getClientStatusLabel($client->status),
                    $client->notes ?? '-'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Export clients to PDF format.
     */
    private function exportClientsPDF($clients)
    {
        $filename = 'Klien_' . date('Y-m-d_H-i-s') . '.pdf';
        
        $headers = array(
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        );
        
        $callback = function() use ($clients) {
            echo "================================================================================\n";
            echo str_pad("LAPORAN DATA KLIEN", 80, " ", STR_PAD_BOTH) . "\n";
            echo str_pad("Tanggal: " . date('d-m-Y H:i:s'), 80, " ", STR_PAD_RIGHT) . "\n";
            echo "================================================================================\n\n";
            
            foreach ($clients as $client) {
                echo "Nama Klien    : " . ($client->name ?? '-') . "\n";
                echo "Email         : " . ($client->email ?? '-') . "\n";
                echo "Telepon       : " . ($client->phone ?? '-') . "\n";
                echo "Alamat        : " . ($client->address ?? '-') . "\n";
                echo "PIC Nama      : " . ($client->pic_name ?? '-') . "\n";
                echo "PIC Email     : " . ($client->pic_email ?? '-') . "\n";
                echo "PIC Telepon   : " . ($client->pic_phone ?? '-') . "\n";
                echo "Status        : " . $this->getClientStatusLabel($client->status) . "\n";
                echo "Catatan       : " . ($client->notes ?? '-') . "\n";
                echo "--------------------------------------------------------------------------------\n\n";
            }
            
            echo "================================================================================\n";
            echo "Total Klien: " . count($clients) . "\n";
            echo "================================================================================\n";
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Get client status label in Indonesian.
     */
    private function getClientStatusLabel($status)
    {
        $labels = [
            'active' => 'Aktif',
            'inactive' => 'Tidak Aktif'
        ];
        
        return $labels[$status] ?? $status;
    }

    // Helper method untuk validasi
    private function validateClientData(Request $request, $clientId = null)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email' . ($clientId ? ',' . $clientId : ''),
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'pic_name' => 'nullable|string|max:255',
            'pic_phone' => 'nullable|string|max:20',
            'pic_email' => 'nullable|email',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string',
        ];
        
        return $request->validate($rules);
    }
}