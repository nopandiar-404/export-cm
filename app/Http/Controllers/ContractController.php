<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
<<<<<<< HEAD
=======
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Support\Collection;
>>>>>>> 900a23b6c860d5d9e6e3317903903ea9837c846b

class ContractController extends Controller
{
    /**
     * Constructor dengan middleware
     */
    public function __construct()
    {
        // $this->middleware('auth');
        // Middleware untuk proteksi route
        // $this->middleware('can:manage-contracts')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Contract::with([   
            'client:id,name,email',
            'creator:id,name'
        ])
        ->select(['id', 'contract_number', 'contract_name', 'client_id', 
                  'start_date', 'end_date', 'status', 'created_by', 
                  'created_at', 'updated_at'])
        ->orderBy('created_at', 'desc');
        
        // Filter berdasarkan status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        // Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('contract_number', 'like', "%{$search}%")
                  ->orWhere('contract_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('client', function($clientQuery) use ($search) {
                      $clientQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }
        
        // Filter berdasarkan client
        if ($request->has('client_id') && $request->client_id) {
            $query->where('client_id', $request->client_id);
        }
        
        $contracts = $query->paginate(10)->withQueryString();
        
        // Ambil data clients untuk dropdown filter
        $clients = Client::orderBy('name')->get(['id', 'name']);
        
        return view('contracts.index', compact('contracts', 'clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
            
        return view('contracts.create', compact('clients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'contract_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('contracts', 'contract_number')
            ],
            'contract_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'client_id' => 'required|exists:clients,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'grace_period_days' => 'nullable|integer|min:1|max:365|default:30',
            'actual_end_date' => 'nullable|date|after:start_date',
            'termination_reason' => 'nullable|string|max:500',
            'status' => 'required|in:active,grace_period,expired,terminated',
        ]);
        
        DB::beginTransaction();
        
        try {
            $userId = Auth::id();
            
            // Handle jika user tidak login
            if (!$userId) {
                // Jika menggunakan API atau tanpa auth, gunakan sistem user
                $systemUser = User::where('email', 'system@example.com')->first();
                
                if (!$systemUser) {
                    $systemUser = User::create([
                        'name' => 'System',
                        'email' => 'system@example.com',
                        'password' => bcrypt(Str::random(32)),
                        'email_verified_at' => now(),
                    ]);
                }
                
                $userId = $systemUser->id;
            }
            
            // Buat kontrak
            $contract = Contract::create([
                'contract_number' => $validated['contract_number'],
                'contract_name' => $validated['contract_name'],
                'client_id' => $validated['client_id'],
                'description' => $validated['description'] ?? null,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'grace_period_days' => $validated['grace_period_days'] ?? 30,
                'actual_end_date' => $validated['actual_end_date'] ?? null,
                'termination_reason' => $validated['termination_reason'] ?? null,
                'status' => $validated['status'],
                'created_by' => $userId,
            ]);
            
            DB::commit();
            
            return redirect()->route('contracts.show', $contract)
                ->with('success', 'Kontrak berhasil dibuat.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // Log error untuk debugging
            Log::error('Gagal membuat kontrak: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat membuat kontrak: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Contract $contract)
    {
        // Eager load relationships
        $contract->load(['client', 'creator', 'notifications']);
        
        return view('contracts.show', compact('contract'));
    }

    /**
     * Get client details for contract form (AJAX)
     */
    public function getClientDetails(Client $client)
    {
        return response()->json([
            'id' => $client->id,
            'name' => $client->name,
            'email' => $client->email,
            'phone' => $client->phone ?? '',
            'address' => $client->address ?? '',
            'pic_name' => $client->pic_name ?? '',
            'pic_email' => $client->pic_email ?? '',
            'pic_phone' => $client->pic_phone ?? '',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contract $contract)
    {
        // Optional: Tambahkan authorization check
        // $this->authorize('update', $contract);
        
        // Cek apakah kontrak sudah terminated atau expired
        if (in_array($contract->status, ['terminated', 'expired'])) {
            return back()->with('warning', 'Kontrak yang sudah dihentikan atau kedaluwarsa tidak dapat diedit.');
        }
        
        $clients = Client::where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'phone', 'address']);
            
        return view('contracts.edit', compact('contract', 'clients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contract $contract)
    {
        // Validasi tambahan untuk kontrak yang sudah lewat
        $dateValidation = $contract->status == 'active' 
            ? 'after_or_equal:today' 
            : 'date';
        
        $validated = $request->validate([
            'contract_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('contracts', 'contract_number')->ignore($contract->id)
            ],
            'contract_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'client_id' => 'required|exists:clients,id',
            'start_date' => ['required', 'date', $dateValidation],
            'end_date' => 'required|date|after:start_date',
            'grace_period_days' => 'nullable|integer|min:1|max:365',
            'actual_end_date' => 'nullable|date|after:start_date',
            'termination_reason' => 'nullable|string|max:500',
            'status' => 'required|in:active,grace_period,expired,terminated',
        ]);
        
        DB::beginTransaction();
        
        try {
            $contract->update($validated);
            
            DB::commit();
            
            return redirect()->route('contracts.show', $contract)
                ->with('success', 'Kontrak berhasil diperbarui.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Gagal memperbarui kontrak: ' . $e->getMessage(), [
                'contract_id' => $contract->id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui kontrak: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contract $contract)
    {
        DB::beginTransaction();
        
        try {
            // Cek apakah kontrak bisa dihapus
            if (in_array($contract->status, ['active', 'grace_period'])) {
                return back()
                    ->with('error', 'Tidak dapat menghapus kontrak yang masih aktif.');
            }
            
            $contract->delete();
            
            DB::commit();
            
            return redirect()->route('contracts.index')
                ->with('success', 'Kontrak berhasil dihapus.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Gagal menghapus kontrak: ' . $e->getMessage(), [
                'contract_id' => $contract->id,
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()
                ->with('error', 'Gagal menghapus kontrak: ' . $e->getMessage());
        }
    }

    /**
     * Terminate a contract.
     */
    public function terminate(Request $request, Contract $contract)
    {
        $request->validate([
            'termination_reason' => 'required|string|max:500'
        ]);
        
        DB::beginTransaction();
        
        try {
            // Cek apakah kontrak sudah terminated
            if ($contract->status == 'terminated') {
                return response()->json([
                    'success' => false,
                    'message' => 'Kontrak sudah dihentikan sebelumnya.'
                ], 400);
            }
            
            $contract->update([
                'status' => 'terminated',
                'termination_reason' => $request->termination_reason,
                'actual_end_date' => now()
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Kontrak berhasil dihentikan.'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Gagal menghentikan kontrak: ' . $e->getMessage(), [
                'contract_id' => $contract->id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghentikan kontrak: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update contract status.
     */
    public function updateStatus(Request $request, Contract $contract)
    {
        $request->validate([
            'status' => 'required|in:active,grace_period,expired,terminated',
            'termination_reason' => 'nullable|required_if:status,terminated|string|max:500',
            'actual_end_date' => 'nullable|date|after:start_date',
        ]);
        
        DB::beginTransaction();
        
        try {
            $updateData = ['status' => $request->status];
            
            if ($request->status === 'terminated') {
                if (!$request->termination_reason) {
                    throw new \Exception('Alasan penghentian wajib diisi untuk status terminated.');
                }
                $updateData['termination_reason'] = $request->termination_reason;
                $updateData['actual_end_date'] = $request->actual_end_date ?? now();
            }
            
            $contract->update($updateData);
            
            DB::commit();
            
            return back()
                ->with('success', 'Status kontrak berhasil diperbarui.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Gagal mengubah status kontrak: ' . $e->getMessage(), [
                'contract_id' => $contract->id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()
                ->with('error', 'Gagal mengubah status: ' . $e->getMessage());
        }
    }

    /**
<<<<<<< HEAD
     * Export contracts data.
     */
    // Update method export untuk mendukung semua fitur
// Tambahkan method ini setelah method export yang sudah ada
// atau ganti method export dengan yang lebih lengkap

/**
 * Export contracts data dengan fitur lengkap
 */
public function export(Request $request)
{
    try {
        $type = $request->get('type', 'excel');
        $selected = $request->get('selected', '');
        $allPages = $request->get('all_pages', false);
        $withFilters = $request->get('with_filters', true);
        
        // Log start export
        Log::info('Starting contract export', [
            'type' => $type,
            'selected_count' => $selected ? count(explode(',', $selected)) : 0,
            'all_pages' => $allPages,
            'with_filters' => $withFilters,
            'user_id' => Auth::id()
        ]);
        
        // Query dasar dengan data lengkap
        $query = Contract::with([
            'client:id,name,email,phone,address,pic_name,pic_email,pic_phone',
            'creator:id,name,email'
        ]);
        
        // Terapkan filter dari request jika with_filters true
        $appliedFilters = [];
        if ($withFilters) {
            if ($request->has('status') && $request->status) {
                $query->where('status', $request->status);
                $appliedFilters['Status'] = $this->getStatusLabel($request->status);
            }
            
            if ($request->has('client_id') && $request->client_id) {
                $query->where('client_id', $request->client_id);
                $client = Client::find($request->client_id);
                $appliedFilters['Klien'] = $client ? $client->name : 'ID: ' . $request->client_id;
            }
            
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('contract_number', 'like', "%{$search}%")
                      ->orWhere('contract_name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('client', function($clientQuery) use ($search) {
                          $clientQuery->where('name', 'like', "%{$search}%")
                                      ->orWhere('email', 'like', "%{$search}%")
                                      ->orWhere('phone', 'like', "%{$search}%");
                      });
                });
                $appliedFilters['Pencarian'] = $request->search;
            }
            
            if ($request->has('contract_number') && $request->contract_number) {
                $query->where('contract_number', 'like', "%{$request->contract_number}%");
                $appliedFilters['Nomor Kontrak'] = $request->contract_number;
            }
            
            // Sorting
            if ($request->has('sort') && $request->sort) {
                $order = $request->get('order', 'asc');
                $query->orderBy($request->sort, $order);
            } else {
                $query->orderBy('created_at', 'desc');
            }
        }
        
        // Jika ada kontrak terpilih spesifik
        if ($selected && !empty($selected)) {
            $selectedIds = explode(',', $selected);
            $query->whereIn('id', $selectedIds);
        }
        
        // Ambil data
        $contracts = $allPages 
            ? $query->get() 
            : $query->paginate(10000); // Angka besar untuk semua data di satu halaman
        
        // Validasi jika tidak ada data
        if ($contracts->isEmpty()) {
            Log::warning('No contracts found for export', ['request' => $request->all()]);
=======
     * Export contracts data dengan fitur lengkap
     */
    public function export(Request $request)
    {
        try {
            $type = $request->get('type', 'excel');
            $selected = $request->get('selected', '');
            $allPages = filter_var($request->get('all_pages', false), FILTER_VALIDATE_BOOLEAN);
            $withFilters = filter_var($request->get('with_filters', true), FILTER_VALIDATE_BOOLEAN);
            
            // Log start export
            Log::info('Starting contract export', [
                'type' => $type,
                'selected_count' => $selected ? count(explode(',', $selected)) : 0,
                'all_pages' => $allPages,
                'with_filters' => $withFilters,
                'user_id' => Auth::id()
            ]);
            
            // Query dasar dengan data lengkap
            $query = Contract::with([
                'client:id,name,email,phone,address,pic_name,pic_email,pic_phone',
                'creator:id,name,email'
            ]);
            
            // Terapkan filter dari request jika with_filters true
            $appliedFilters = [];
            if ($withFilters) {
                if ($request->has('status') && $request->status) {
                    $query->where('status', $request->status);
                    $appliedFilters['Status'] = $this->getStatusLabel($request->status);
                }
                
                if ($request->has('client_id') && $request->client_id) {
                    $query->where('client_id', $request->client_id);
                    $client = Client::find($request->client_id);
                    $appliedFilters['Klien'] = $client ? $client->name : 'ID: ' . $request->client_id;
                }
                
                if ($request->has('search') && $request->search) {
                    $search = $request->search;
                    $query->where(function($q) use ($search) {
                        $q->where('contract_number', 'like', "%{$search}%")
                          ->orWhere('contract_name', 'like', "%{$search}%")
                          ->orWhere('description', 'like', "%{$search}%")
                          ->orWhereHas('client', function($clientQuery) use ($search) {
                              $clientQuery->where('name', 'like', "%{$search}%")
                                          ->orWhere('email', 'like', "%{$search}%")
                                          ->orWhere('phone', 'like', "%{$search}%");
                          });
                    });
                    $appliedFilters['Pencarian'] = $request->search;
                }
                
                if ($request->has('contract_number') && $request->contract_number) {
                    $query->where('contract_number', 'like', "%{$request->contract_number}%");
                    $appliedFilters['Nomor Kontrak'] = $request->contract_number;
                }
                
                // Sorting
                if ($request->has('sort') && $request->sort) {
                    $order = $request->get('order', 'asc');
                    $query->orderBy($request->sort, $order);
                } else {
                    $query->orderBy('created_at', 'desc');
                }
            }
            
            // Jika ada kontrak terpilih spesifik
            if ($selected && !empty($selected)) {
                $selectedIds = array_filter(array_map('trim', explode(',', $selected)));
                if (!empty($selectedIds)) {
                    $query->whereIn('id', $selectedIds);
                }
            }
            
            // Ambil data (jika allPages true ambil semua, jika tidak ambil paged besar)
            $rawResult = $allPages ? $query->get() : $query->paginate(10000);
            
            // Normalisasi ke Collection agar exporter bisa bekerja seragam
            $contractsCollection = $rawResult instanceof AbstractPaginator
                ? $rawResult->getCollection()
                : $rawResult;
            
            // Pastikan kita punya Collection instance
            if (!($contractsCollection instanceof Collection)) {
                $contractsCollection = collect($contractsCollection);
            }
            
            // Validasi jika tidak ada data
            if ($contractsCollection->isEmpty()) {
                Log::warning('No contracts found for export', ['request' => $request->all()]);
                
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tidak ada data kontrak untuk diekspor.'
                    ], 404);
                }
                
                return back()->with('warning', 'Tidak ada data kontrak untuk diekspor.');
            }
            
            Log::info('Contracts retrieved for export', [
                'count' => $contractsCollection->count(),
                'status_distribution' => $contractsCollection->groupBy('status')->map->count()
            ]);
            
            // Return berdasarkan tipe export
            switch ($type) {
                case 'csv':
                    return $this->exportToCSVAdvanced($contractsCollection, $appliedFilters);
                    
                case 'pdf':
                    return $this->exportToPDFAdvanced($contractsCollection, $appliedFilters);
                    
                case 'excel':
                default:
                    return $this->exportToExcelAdvanced($contractsCollection, $appliedFilters);
            }
            
        } catch (\Exception $e) {
            Log::error('Export failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
>>>>>>> 900a23b6c860d5d9e6e3317903903ea9837c846b
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
<<<<<<< HEAD
                    'message' => 'Tidak ada data kontrak untuk diekspor.'
                ], 404);
            }
            
            return back()->with('warning', 'Tidak ada data kontrak untuk diekspor.');
        }
        
        Log::info('Contracts retrieved for export', [
            'count' => $contracts->count(),
            'status_distribution' => $contracts->groupBy('status')->map->count()
        ]);
        
        // Return berdasarkan tipe export
        switch ($type) {
            case 'csv':
                return $this->exportToCSVAdvanced($contracts, $appliedFilters);
                
            case 'pdf':
                return $this->exportToPDFAdvanced($contracts, $appliedFilters);
                
            case 'excel':
            default:
                return $this->exportToExcelAdvanced($contracts, $appliedFilters);
        }
        
    } catch (\Exception $e) {
        Log::error('Export failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'request' => $request->all()
        ]);
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengekspor data: ' . $e->getMessage()
            ], 500);
        }
        
        return back()->with('error', 'Gagal mengekspor data: ' . $e->getMessage());
    }
}

public function exportExcel(Request $request)
{
    try {
        // Logika export
        return Excel::download(new ContractsExport, 'contracts.xlsx');
    } catch (\Exception $e) {
        \Log::error('Export error: ' . $e->getMessage());
        return response()->json(['error' => 'Export failed'], 500);
    }
}

/**
 * Advanced CSV export dengan formatting yang lebih baik
 */
private function exportToCSVAdvanced($contracts, $filters = [])
{
    $filename = 'data_kontrak_' . now()->format('Y-m-d_His') . '.csv';
    
    $headers = [
        'Content-Type' => 'text/csv; charset=utf-8',
        'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        'Pragma' => 'no-cache',
        'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
        'Expires' => '0'
    ];
    
    return response()->streamDownload(function() use ($contracts, $filters) {
        $output = fopen('php://output', 'w');
        
        // UTF-8 BOM untuk Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Header informasi ekspor
        $this->writeCSVHeader($output, $contracts, $filters);
        
        // Header kolom
        $headers = [
            'No', 'Nomor Kontrak', 'Nama Kontrak', 'Klien', 'Email Klien',
            'Telepon Klien', 'PIC Klien', 'Email PIC', 'Alamat Klien',
            'Tanggal Mulai', 'Tanggal Berakhir', 'Durasi (hari)', 'Status',
            'Sisa Hari', 'Periode Tenggang (hari)', 'Deskripsi Singkat',
            'Dibuat Oleh', 'Tanggal Dibuat', 'Terakhir Diupdate', 'Catatan'
        ];
        fputcsv($output, $headers);
=======
                    'message' => 'Gagal mengekspor data: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Gagal mengekspor data: ' . $e->getMessage());
        }
    }

    /**
     * Advanced CSV export dengan formatting yang lebih baik
     * $contracts: Collection of Contract models
     */
    private function exportToCSVAdvanced(Collection $contracts, $filters = [])
    {
        $filename = 'data_kontrak_' . now()->format('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];
        
        return response()->streamDownload(function() use ($contracts, $filters) {
            $output = fopen('php://output', 'w');
            
            // UTF-8 BOM untuk Excel
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header informasi ekspor
            $this->writeCSVHeader($output, $contracts, $filters);
            
            // Header kolom
            $headers = [
                'No', 'Nomor Kontrak', 'Nama Kontrak', 'Klien', 'Email Klien',
                'Telepon Klien', 'PIC Klien', 'Email PIC', 'Alamat Klien',
                'Tanggal Mulai', 'Tanggal Berakhir', 'Durasi (hari)', 'Status',
                'Sisa Hari', 'Periode Tenggang (hari)', 'Deskripsi Singkat',
                'Dibuat Oleh', 'Tanggal Dibuat', 'Terakhir Diupdate', 'Catatan'
            ];
            fputcsv($output, $headers);
            
            // Data rows
            $counter = 1;
            foreach ($contracts as $contract) {
                $rowData = [
                    $counter++,
                    $contract->contract_number,
                    $contract->contract_name,
                    $contract->client->name ?? '-',
                    $contract->client->email ?? '-',
                    $contract->client->phone ?? '-',
                    $contract->client->pic_name ?? '-',
                    $contract->client->pic_email ?? '-',
                    $contract->client->address ?? '-',
                    optional($contract->start_date)->format('d/m/Y') ?? '-',
                    optional($contract->end_date)->format('d/m/Y') ?? '-',
                    $contract->start_date && $contract->end_date ? $contract->start_date->diffInDays($contract->end_date) : '-',
                    $this->getStatusLabel($contract->status),
                    $this->calculateDaysRemaining($contract),
                    $contract->grace_period_days,
                    $contract->description ? substr(str_replace(["\r", "\n", "\t"], ' ', $contract->description), 0, 150) : '-',
                    $contract->creator->name ?? 'System',
                    optional($contract->created_at)->format('d/m/Y H:i') ?? '-',
                    optional($contract->updated_at)->format('d/m/Y H:i') ?? '-',
                    $contract->termination_reason ?? '-'
                ];
                
                fputcsv($output, $rowData);
            }
            
            // Summary section
            $this->writeCSVSummary($output, $contracts);
            
            fclose($output);
        }, $filename, $headers);
    }

    /**
     * Write CSV header information
     */
    private function writeCSVHeader($output, Collection $contracts, $filters)
    {
        fputcsv($output, ['LAPORAN DATA KONTRAK']);
        fputcsv($output, ['']);
        fputcsv($output, ['Tanggal Ekspor:', now()->format('d F Y H:i:s')]);
        fputcsv($output, ['Jumlah Data:', $contracts->count() . ' kontrak']);
        
        if (!empty($filters)) {
            fputcsv($output, ['']);
            fputcsv($output, ['Filter yang Diterapkan:']);
            foreach ($filters as $key => $value) {
                fputcsv($output, ["  {$key}:", $value]);
            }
        }
        
        fputcsv($output, ['']);
        fputcsv($output, str_repeat('-', 100));
        fputcsv($output, ['']);
    }

    /**
     * Write CSV summary section
     */
    private function writeCSVSummary($output, Collection $contracts)
    {
        fputcsv($output, ['']);
        fputcsv($output, str_repeat('-', 100));
        fputcsv($output, ['']);
        fputcsv($output, ['RINGKASAN DATA KONTRAK']);
        fputcsv($output, ['']);
        
        $statusCounts = $contracts->groupBy('status')->map->count();
        $totalDuration = $contracts->sum(function($contract) {
            return ($contract->start_date && $contract->end_date) ? $contract->start_date->diffInDays($contract->end_date) : 0;
        });
        $avgDuration = $contracts->count() > 0 ? round($totalDuration / $contracts->count()) : 0;
        
        fputcsv($output, ['Total Kontrak:', $contracts->count()]);
        fputcsv($output, ['Total Durasi (hari):', $totalDuration]);
        fputcsv($output, ['Rata-rata Durasi (hari):', $avgDuration]);
        fputcsv($output, ['']);
        fputcsv($output, ['Distribusi Status:']);
        fputcsv($output, ['  Aktif:', $statusCounts->get('active', 0)]);
        fputcsv($output, ['  Masa Tenggang:', $statusCounts->get('grace_period', 0)]);
        fputcsv($output, ['  Kadaluarsa:', $statusCounts->get('expired', 0)]);
        fputcsv($output, ['  Dihentikan:', $statusCounts->get('terminated', 0)]);
        fputcsv($output, ['']);
        
        // Contract ending soon (within 30 days)
        $endingSoon = $contracts->filter(function($contract) {
            return $contract->status === 'active' && $contract->end_date && $contract->end_date->diffInDays(now()) <= 30;
        })->count();
        
        fputcsv($output, ['Kontrak Berakhir dalam 30 hari:', $endingSoon]);
        fputcsv($output, ['']);
        fputcsv($output, ['Dibuat oleh Sistem Manajemen Kontrak']);
        fputcsv($output, [now()->format('d F Y')]);
    }

    /**
     * Advanced Excel export dengan PhpSpreadsheet (jika diinstal)
     */
    private function exportToExcelAdvanced(Collection $contracts, $filters = [])
    {
        $filename = 'data_kontrak_' . now()->format('Y-m-d_His') . '.xlsx';
        
        try {
            // Cek apakah PhpSpreadsheet tersedia
            if (class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
                return $this->exportWithPhpSpreadsheet($contracts, $filters, $filename);
            }
        } catch (\Exception $e) {
            Log::warning('PhpSpreadsheet not available, falling back to CSV: ' . $e->getMessage());
        }
        
        // Fallback ke CSV dengan ekstensi .xlsx (agar user tetap dapat mengunduh)
        $response = $this->exportToCSVAdvanced($contracts, $filters);
        // ubah nama file header agar berekstensi .xlsx (meskipun isinya CSV) - lebih baik jika PhpSpreadsheet terpasang
        $contentDisposition = $response->headers->get('Content-Disposition');
        if ($contentDisposition) {
            $response->headers->set('Content-Disposition', str_replace('.csv', '.xlsx', $contentDisposition));
        }
        return $response;
    }

    /**
     * Export dengan PhpSpreadsheet (opsional)
     */
    private function exportWithPhpSpreadsheet(Collection $contracts, $filters, $filename)
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set judul
        $sheet->setTitle('Data Kontrak');
        
        // Header informasi
        $row = 1;
        $sheet->setCellValue('A' . $row, 'LAPORAN DATA KONTRAK')->getStyle('A' . $row)->getFont()->setBold(true)->setSize(14);
        $row += 2;
        
        $sheet->setCellValue('A' . $row, 'Tanggal Ekspor:')->getStyle('A' . $row)->getFont()->setBold(true);
        $sheet->setCellValue('B' . $row, now()->format('d F Y H:i:s'));
        $row++;
        
        $sheet->setCellValue('A' . $row, 'Jumlah Data:')->getStyle('A' . $row)->getFont()->setBold(true);
        $sheet->setCellValue('B' . $row, $contracts->count() . ' kontrak');
        $row += 2;
        
        // Header kolom
        $headers = ['No', 'Nomor Kontrak', 'Nama Kontrak', 'Klien', 'Email Klien', 
                    'Tanggal Mulai', 'Tanggal Berakhir', 'Status', 'Sisa Hari', 'Dibuat Oleh'];
        
        foreach ($headers as $col => $header) {
            $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . $row;
            $sheet->setCellValue($cell, $header);
            $sheet->getStyle($cell)->getFont()->setBold(true)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF0d6efd');
            $sheet->getStyle($cell)->getFont()->getColor()->setARGB('FFFFFFFF');
            $sheet->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1))->setAutoSize(true);
        }
        $row++;
>>>>>>> 900a23b6c860d5d9e6e3317903903ea9837c846b
        
        // Data rows
        $counter = 1;
        foreach ($contracts as $contract) {
<<<<<<< HEAD
            $rowData = [
                $counter++,
                $contract->contract_number,
                $contract->contract_name,
                $contract->client->name ?? '-',
                $contract->client->email ?? '-',
                $contract->client->phone ?? '-',
                $contract->client->pic_name ?? '-',
                $contract->client->pic_email ?? '-',
                $contract->client->address ?? '-',
                $contract->start_date->format('d/m/Y'),
                $contract->end_date->format('d/m/Y'),
                $contract->start_date->diffInDays($contract->end_date),
                $this->getStatusLabel($contract->status),
                $this->calculateDaysRemaining($contract),
                $contract->grace_period_days,
                $contract->description ? substr(str_replace(["\r", "\n", "\t"], ' ', $contract->description), 0, 150) : '-',
                $contract->creator->name ?? 'System',
                $contract->created_at->format('d/m/Y H:i'),
                $contract->updated_at->format('d/m/Y H:i'),
                $contract->termination_reason ?? '-'
            ];
            
            fputcsv($output, $rowData);
        }
        
        // Summary section
        $this->writeCSVSummary($output, $contracts);
        
        fclose($output);
    }, $filename, $headers);
}

/**
 * Write CSV header information
 */
private function writeCSVHeader($output, $contracts, $filters)
{
    fputcsv($output, ['LAPORAN DATA KONTRAK']);
    fputcsv($output, ['']);
    fputcsv($output, ['Tanggal Ekspor:', now()->format('d F Y H:i:s')]);
    fputcsv($output, ['Jumlah Data:', $contracts->count() . ' kontrak']);
    
    if (!empty($filters)) {
        fputcsv($output, ['']);
        fputcsv($output, ['Filter yang Diterapkan:']);
        foreach ($filters as $key => $value) {
            fputcsv($output, ["  {$key}:", $value]);
        }
    }
    
    fputcsv($output, ['']);
    fputcsv($output, str_repeat('-', 100));
    fputcsv($output, ['']);
}

/**
 * Write CSV summary section
 */
private function writeCSVSummary($output, $contracts)
{
    fputcsv($output, ['']);
    fputcsv($output, str_repeat('-', 100));
    fputcsv($output, ['']);
    fputcsv($output, ['RINGKASAN DATA KONTRAK']);
    fputcsv($output, ['']);
    
    $statusCounts = $contracts->groupBy('status')->map->count();
    $totalDuration = $contracts->sum(function($contract) {
        return $contract->start_date->diffInDays($contract->end_date);
    });
    $avgDuration = $contracts->count() > 0 ? round($totalDuration / $contracts->count()) : 0;
    
    fputcsv($output, ['Total Kontrak:', $contracts->count()]);
    fputcsv($output, ['Total Durasi (hari):', $totalDuration]);
    fputcsv($output, ['Rata-rata Durasi (hari):', $avgDuration]);
    fputcsv($output, ['']);
    fputcsv($output, ['Distribusi Status:']);
    fputcsv($output, ['  Aktif:', $statusCounts->get('active', 0)]);
    fputcsv($output, ['  Masa Tenggang:', $statusCounts->get('grace_period', 0)]);
    fputcsv($output, ['  Kadaluarsa:', $statusCounts->get('expired', 0)]);
    fputcsv($output, ['  Dihentikan:', $statusCounts->get('terminated', 0)]);
    fputcsv($output, ['']);
    
    // Contract ending soon (within 30 days)
    $endingSoon = $contracts->filter(function($contract) {
        return $contract->status === 'active' && 
               $contract->end_date->diffInDays(now()) <= 30;
    })->count();
    
    fputcsv($output, ['Kontrak Berakhir dalam 30 hari:', $endingSoon]);
    fputcsv($output, ['']);
    fputcsv($output, ['Dibuat oleh Sistem Manajemen Kontrak']);
    fputcsv($output, [now()->format('d F Y')]);
}

/**
 * Advanced Excel export dengan PhpSpreadsheet (jika diinstal)
 */
private function exportToExcelAdvanced($contracts, $filters = [])
{
    $filename = 'data_kontrak_' . now()->format('Y-m-d_His') . '.xlsx';
    
    try {
        // Cek apakah PhpSpreadsheet tersedia
        if (class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            return $this->exportWithPhpSpreadsheet($contracts, $filters, $filename);
        }
    } catch (\Exception $e) {
        Log::warning('PhpSpreadsheet not available, falling back to CSV: ' . $e->getMessage());
    }
    
    // Fallback ke CSV dengan ekstensi .xlsx
    return $this->exportToCSVAdvanced($contracts, $filters);
}

/**
 * Export dengan PhpSpreadsheet (opsional)
 */
private function exportWithPhpSpreadsheet($contracts, $filters, $filename)
{
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    
    // Set judul
    $sheet->setTitle('Data Kontrak');
    
    // Header informasi
    $row = 1;
    $sheet->setCellValue('A' . $row, 'LAPORAN DATA KONTRAK')->getStyle('A' . $row)->getFont()->setBold(true)->setSize(14);
    $row += 2;
    
    $sheet->setCellValue('A' . $row, 'Tanggal Ekspor:')->getStyle('A' . $row)->getFont()->setBold(true);
    $sheet->setCellValue('B' . $row, now()->format('d F Y H:i:s'));
    $row++;
    
    $sheet->setCellValue('A' . $row, 'Jumlah Data:')->getStyle('A' . $row)->getFont()->setBold(true);
    $sheet->setCellValue('B' . $row, $contracts->count() . ' kontrak');
    $row += 2;
    
    // Header kolom
    $headers = ['No', 'Nomor Kontrak', 'Nama Kontrak', 'Klien', 'Email Klien', 
                'Tanggal Mulai', 'Tanggal Berakhir', 'Status', 'Sisa Hari', 'Dibuat Oleh'];
    
    foreach ($headers as $col => $header) {
        $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . $row;
        $sheet->setCellValue($cell, $header);
        $sheet->getStyle($cell)->getFont()->setBold(true)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF0d6efd');
        $sheet->getStyle($cell)->getFont()->getColor()->setARGB('FFFFFFFF');
        $sheet->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1))->setAutoSize(true);
    }
    $row++;
    
    // Data rows
    $counter = 1;
    foreach ($contracts as $contract) {
        $sheet->setCellValue('A' . $row, $counter++);
        $sheet->setCellValue('B' . $row, $contract->contract_number);
        $sheet->setCellValue('C' . $row, $contract->contract_name);
        $sheet->setCellValue('D' . $row, $contract->client->name ?? '-');
        $sheet->setCellValue('E' . $row, $contract->client->email ?? '-');
        $sheet->setCellValue('F' . $row, $contract->start_date->format('d/m/Y'));
        $sheet->setCellValue('G' . $row, $contract->end_date->format('d/m/Y'));
        $sheet->setCellValue('H' . $row, $this->getStatusLabel($contract->status));
        $sheet->setCellValue('I' . $row, $this->calculateDaysRemaining($contract));
        $sheet->setCellValue('J' . $row, $contract->creator->name ?? 'System');
        $row++;
    }
    
    // Summary
    $row += 2;
    $sheet->setCellValue('A' . $row, 'RINGKASAN')->getStyle('A' . $row)->getFont()->setBold(true)->setSize(12);
    $row++;
    
    $statusCounts = $contracts->groupBy('status')->map->count();
    $summaryData = [
        ['Total Kontrak', $contracts->count()],
        ['Kontrak Aktif', $statusCounts->get('active', 0)],
        ['Masa Tenggang', $statusCounts->get('grace_period', 0)],
        ['Kadaluarsa', $statusCounts->get('expired', 0)],
        ['Dihentikan', $statusCounts->get('terminated', 0)],
    ];
    
    foreach ($summaryData as $data) {
        $sheet->setCellValue('A' . $row, $data[0])->getStyle('A' . $row)->getFont()->setBold(true);
        $sheet->setCellValue('B' . $row, $data[1]);
        $row++;
    }
    
    // Writer
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    
    $headers = [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        'Cache-Control' => 'max-age=0',
    ];
    
    ob_start();
    $writer->save('php://output');
    $content = ob_get_clean();
    
    return response($content, 200, $headers);
}

/**
 * Advanced PDF export dengan DomPDF
 */
private function exportToPDFAdvanced($contracts, $filters = [])
{
    $filename = 'data_kontrak_' . now()->format('Y-m-d_His') . '.pdf';
    
    try {
        if (class_exists('Barryvdh\DomPDF\PDF')) {
            $pdf = app('dompdf.wrapper');
            
            $data = [
                'contracts' => $contracts,
                'filters' => $filters,
                'export_date' => now()->format('d F Y H:i:s'),
                'total_records' => $contracts->count(),
                'status_counts' => $contracts->groupBy('status')->map->count(),
                'title' => 'Laporan Data Kontrak'
            ];
            
            $pdf->loadView('exports.contracts-pdf', $data);
            $pdf->setPaper('A4', 'landscape');
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'Arial'
            ]);
            
            return $pdf->download($filename);
        }
    } catch (\Exception $e) {
        Log::warning('DomPDF export failed: ' . $e->getMessage());
    }
    
    // Fallback ke simple PDF
    return $this->exportToSimplePDF($contracts, $filename);
}

/**
 * Get status label in Indonesian with color class
 */
private function getStatusLabelWithColor($status)
{
    $labels = [
        'active' => ['label' => 'Aktif', 'color' => 'success'],
        'grace_period' => ['label' => 'Masa Tenggang', 'color' => 'warning'],
        'expired' => ['label' => 'Kadaluarsa', 'color' => 'danger'],
        'terminated' => ['label' => 'Dihentikan', 'color' => 'secondary']
    ];
    
    return $labels[$status] ?? ['label' => $status, 'color' => 'secondary'];
}

/**
 * Calculate contract days remaining with formatting
 */
private function calculateDaysRemainingFormatted($contract)
{
    if ($contract->status !== 'active' || !$contract->end_date) {
        return '-';
    }
    
    $now = now();
    $endDate = $contract->end_date;
    
    if ($endDate <= $now) {
        return '0 hari';
    }
    
    $days = $endDate->diffInDays($now);
    
    if ($days <= 7) {
        return "<span class='text-danger fw-bold'>{$days} hari</span>";
    } elseif ($days <= 30) {
        return "<span class='text-warning fw-bold'>{$days} hari</span>";
    } else {
        return "{$days} hari";
    }
}
/**
 * Helper untuk mendapatkan filter yang diterapkan
 */
private function getAppliedFilters(Request $request)
{
    $filters = [];
    
    if ($request->has('status') && $request->status) {
        $filters['Status'] = $this->getStatusLabel($request->status);
    }
    
    if ($request->has('client_id') && $request->client_id) {
        $client = Client::find($request->client_id);
        $filters['Klien'] = $client ? $client->name : 'ID: ' . $request->client_id;
    }
    
    if ($request->has('search') && $request->search) {
        $filters['Pencarian'] = $request->search;
    }
    
    if ($request->has('contract_number') && $request->contract_number) {
        $filters['Nomor Kontrak'] = $request->contract_number;
    }
    
    return $filters;
}

/**
 * Get status label in Indonesian.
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

/**
 * Preview export data (untuk testing)
 */
public function previewExport(Request $request)
{
    $type = $request->get('type', 'csv');
    $data = $this->prepareExportData($request);
    
    return response()->json([
        'success' => true,
        'type' => $type,
        'total_records' => count($data),
        'preview' => array_slice($data, 0, 5), // Preview 5 data pertama
        'headers' => [
            'No.',
            'Nomor Kontrak',
            'Nama Kontrak',
            'Klien',
            'Email Klien',
            'Tanggal Mulai',
            'Tanggal Berakhir',
            'Status',
            'Sisa Hari',
            'Dibuat Oleh'
        ]
    ]);
}

/**
 * Prepare data untuk export
 */
private function prepareExportData(Request $request)
{
    $query = Contract::with(['client:id,name,email', 'creator:id,name']);
    
    // Terapkan filter
    if ($request->has('status') && $request->status) {
        $query->where('status', $request->status);
    }
    
    if ($request->has('client_id') && $request->client_id) {
        $query->where('client_id', $request->client_id);
    }
    
    if ($request->has('search') && $request->search) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('contract_number', 'like', "%{$search}%")
              ->orWhere('contract_name', 'like', "%{$search}%")
              ->orWhereHas('client', function($clientQuery) use ($search) {
                  $clientQuery->where('name', 'like', "%{$search}%");
              });
        });
    }
    
    return $query->orderBy('created_at', 'desc')->get();
}
    

    
=======
            $sheet->setCellValue('A' . $row, $counter++);
            $sheet->setCellValue('B' . $row, $contract->contract_number);
            $sheet->setCellValue('C' . $row, $contract->contract_name);
            $sheet->setCellValue('D' . $row, $contract->client->name ?? '-');
            $sheet->setCellValue('E' . $row, $contract->client->email ?? '-');
            $sheet->setCellValue('F' . $row, $contract->start_date ? $contract->start_date->format('d/m/Y') : '-');
            $sheet->setCellValue('G' . $row, $contract->end_date ? $contract->end_date->format('d/m/Y') : '-');
            $sheet->setCellValue('H' . $row, $this->getStatusLabel($contract->status));
            $sheet->setCellValue('I' . $row, $this->calculateDaysRemaining($contract));
            $sheet->setCellValue('J' . $row, $contract->creator->name ?? 'System');
            $row++;
        }
        
        // Summary
        $row += 2;
        $sheet->setCellValue('A' . $row, 'RINGKASAN')->getStyle('A' . $row)->getFont()->setBold(true)->setSize(12);
        $row++;
        
        $statusCounts = $contracts->groupBy('status')->map->count();
        $summaryData = [
            ['Total Kontrak', $contracts->count()],
            ['Kontrak Aktif', $statusCounts->get('active', 0)],
            ['Masa Tenggang', $statusCounts->get('grace_period', 0)],
            ['Kadaluarsa', $statusCounts->get('expired', 0)],
            ['Dihentikan', $statusCounts->get('terminated', 0)],
        ];
        
        foreach ($summaryData as $data) {
            $sheet->setCellValue('A' . $row, $data[0])->getStyle('A' . $row)->getFont()->setBold(true);
            $sheet->setCellValue('B' . $row, $data[1]);
            $row++;
        }
        
        // Writer
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0',
        ];
        
        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();
        
        return response($content, 200, $headers);
    }

    /**
     * Advanced PDF export dengan DomPDF
     * $contracts: Collection
     */
    private function exportToPDFAdvanced(Collection $contracts, $filters = [])
    {
        $filename = 'data_kontrak_' . now()->format('Y-m-d_His') . '.pdf';
        
        try {
            if (class_exists('Barryvdh\DomPDF\PDF') || class_exists(\Dompdf\Dompdf::class)) {
                $pdf = app('dompdf.wrapper');
                
                $data = [
                    'contracts' => $contracts,
                    'filters' => $filters,
                    'export_date' => now()->format('d F Y H:i:s'),
                    'total_records' => $contracts->count(),
                    'status_counts' => $contracts->groupBy('status')->map->count(),
                    'title' => 'Laporan Data Kontrak'
                ];
                
                $pdf->loadView('exports.contracts-pdf', $data);
                $pdf->setPaper('A4', 'landscape');
                $pdf->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => true,
                    'defaultFont' => 'Arial'
                ]);
                
                return $pdf->download($filename);
            }
        } catch (\Exception $e) {
            Log::warning('DomPDF export failed: ' . $e->getMessage());
        }
        
        // Fallback ke simple PDF (generate from HTML + wkhtmltopdf atau langsung fallback ke CSV)
        // Untuk keselamatan fallback ke CSV agar pengguna tetap dapat men-download data.
        $response = $this->exportToCSVAdvanced($contracts, $filters);
        // ganti ekstensi ke .pdf meskipun konten CSV (lebih baik jika DomPDF terpasang)
        $contentDisposition = $response->headers->get('Content-Disposition');
        if ($contentDisposition) {
            $response->headers->set('Content-Disposition', str_replace('.csv', '.pdf', $contentDisposition));
        }
        return $response;
    }

    /**
     * Get status label in Indonesian with color class
     */
    private function getStatusLabelWithColor($status)
    {
        $labels = [
            'active' => ['label' => 'Aktif', 'color' => 'success'],
            'grace_period' => ['label' => 'Masa Tenggang', 'color' => 'warning'],
            'expired' => ['label' => 'Kadaluarsa', 'color' => 'danger'],
            'terminated' => ['label' => 'Dihentikan', 'color' => 'secondary']
        ];
        
        return $labels[$status] ?? ['label' => $status, 'color' => 'secondary'];
    }

    /**
     * Calculate contract days remaining (integer or '-' if not applicable)
     */
    private function calculateDaysRemaining($contract)
    {
        if (!$contract || $contract->status !== 'active' || !$contract->end_date) {
            return '-';
        }
        
        $now = now();
        $endDate = $contract->end_date;
        
        if ($endDate->lte($now)) {
            return 0;
        }
        
        return $now->diffInDays($endDate);
    }

    /**
     * Calculate contract days remaining with formatting (HTML)
     */
    private function calculateDaysRemainingFormatted($contract)
    {
        if ($contract->status !== 'active' || !$contract->end_date) {
            return '-';
        }
        
        $now = now();
        $endDate = $contract->end_date;
        
        if ($endDate <= $now) {
            return '0 hari';
        }
        
        $days = $endDate->diffInDays($now);
        
        if ($days <= 7) {
            return "<span class='text-danger fw-bold'>{$days} hari</span>";
        } elseif ($days <= 30) {
            return "<span class='text-warning fw-bold'>{$days} hari</span>";
        } else {
            return "{$days} hari";
        }
    }
    /**
     * Helper untuk mendapatkan filter yang diterapkan
     */
    private function getAppliedFilters(Request $request)
    {
        $filters = [];
        
        if ($request->has('status') && $request->status) {
            $filters['Status'] = $this->getStatusLabel($request->status);
        }
        
        if ($request->has('client_id') && $request->client_id) {
            $client = Client::find($request->client_id);
            $filters['Klien'] = $client ? $client->name : 'ID: ' . $request->client_id;
        }
        
        if ($request->has('search') && $request->search) {
            $filters['Pencarian'] = $request->search;
        }
        
        if ($request->has('contract_number') && $request->contract_number) {
            $filters['Nomor Kontrak'] = $request->contract_number;
        }
        
        return $filters;
    }

    /**
     * Get status label in Indonesian.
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

    /**
     * Preview export data (untuk testing)
     */
    public function previewExport(Request $request)
    {
        $type = $request->get('type', 'csv');
        $data = $this->prepareExportData($request);
        
        return response()->json([
            'success' => true,
            'type' => $type,
            'total_records' => count($data),
            'preview' => array_slice($data, 0, 5), // Preview 5 data pertama
            'headers' => [
                'No.',
                'Nomor Kontrak',
                'Nama Kontrak',
                'Klien',
                'Email Klien',
                'Tanggal Mulai',
                'Tanggal Berakhir',
                'Status',
                'Sisa Hari',
                'Dibuat Oleh'
            ]
        ]);
    }

    /**
     * Prepare data untuk export
     */
    private function prepareExportData(Request $request)
    {
        $query = Contract::with(['client:id,name,email', 'creator:id,name']);
        
        // Terapkan filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('client_id') && $request->client_id) {
            $query->where('client_id', $request->client_id);
        }
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('contract_number', 'like', "%{$search}%")
                  ->orWhere('contract_name', 'like', "%{$search}%")
                  ->orWhereHas('client', function($clientQuery) use ($search) {
                      $clientQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }
        
        return $query->orderBy('created_at', 'desc')->get();
    }
    
>>>>>>> 900a23b6c860d5d9e6e3317903903ea9837c846b
    /**
     * Dashboard statistics.
     */
    public function statistics()
    {
        // Gunakan single query untuk semua count
        $stats = Contract::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) as active,
            SUM(CASE WHEN status = "grace_period" THEN 1 ELSE 0 END) as in_grace_period,
            SUM(CASE WHEN status = "expired" THEN 1 ELSE 0 END) as expired,
            SUM(CASE WHEN status = "terminated" THEN 1 ELSE 0 END) as terminated
        ')->first();
        
        // Hitung kontrak yang akan segera berakhir (30 hari ke depan)
        $expiringSoon = Contract::where('status', 'active')
            ->whereBetween('end_date', [now(), now()->addDays(30)])
            ->count();
        
        return response()->json([
            'total' => $stats->total ?? 0,
            'active' => $stats->active ?? 0,
            'in_grace_period' => $stats->in_grace_period ?? 0,
            'expired' => $stats->expired ?? 0,
            'terminated' => $stats->terminated ?? 0,
            'expiring_soon' => $expiringSoon,
        ]);
    }
    
    /**
     * Get contracts by client ID (for API).
     */
    public function getByClient(Client $client)
    {
        $contracts = $client->contracts()
            ->with(['creator:id,name'])
            ->orderBy('created_at', 'desc')
            ->get(['id', 'contract_number', 'contract_name', 'status', 
                   'start_date', 'end_date', 'created_at']);
            
        return response()->json($contracts);
    }
    
    /**
     * Check contract number availability.
     */
    public function checkContractNumber(Request $request)
    {
        $request->validate([
            'contract_number' => 'required|string',
            'except_id' => 'nullable|exists:contracts,id'
        ]);
        
        $query = Contract::where('contract_number', $request->contract_number);
        
        if ($request->has('except_id')) {
            $query->where('id', '!=', $request->except_id);
        }
        
        $exists = $query->exists();
        
        return response()->json([
            'available' => !$exists,
            'message' => $exists 
                ? 'Nomor kontrak sudah digunakan.' 
                : 'Nomor kontrak tersedia.'
        ]);
    }
}