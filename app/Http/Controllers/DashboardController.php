<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Client;
use App\Models\ContractNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Tambahkan ini

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        try {
            // Statistik - pastikan semua variabel didefinisikan
            $totalContracts = Contract::count();
            $activeContracts = Contract::where('status', 'active')->count();
            $gracePeriodContracts = Contract::where('status', 'grace_period')->count();
            $expiringThisMonth = Contract::where('status', 'active')
                ->whereDate('end_date', '<=', $today->copy()->addDays(30))
                ->whereDate('end_date', '>=', $today)
                ->count();
            $expiredContracts = Contract::where('status', 'expired')->count();
            
            // Pastikan variabel unreadNotifications didefinisikan
            $unreadNotifications = ContractNotification::where('is_read', false)->count();

            // Kontrak yang akan berakhir segera - PASTIKAN INI ADA!
            $expiringSoon = Contract::with('client')
                ->where('status', 'active')
                ->whereDate('end_date', '<=', $today->copy()->addDays(30))
                ->whereDate('end_date', '>=', $today)
                ->orderBy('end_date')
                ->limit(10)
                ->get();

            // Kontrak dalam masa tenggang
            $inGracePeriod = Contract::with('client')
                ->where('status', 'grace_period')
                ->orderBy('end_date')
                ->get();

            // Notifikasi terbaru
            $notifications = ContractNotification::with('contract')
                ->latest()
                ->limit(10)
                ->get();

            // Chart data
            $monthlyExpiring = $this->getMonthlyExpiringData();

        } catch (\Exception $e) {
            // Jika ada error database, set nilai default
            $totalContracts = 0;
            $activeContracts = 0;
            $gracePeriodContracts = 0;
            $expiringThisMonth = 0;
            $expiredContracts = 0;
            $unreadNotifications = 0;
            $expiringSoon = collect(); // Koleksi kosong
            $inGracePeriod = collect(); // Koleksi kosong
            $notifications = collect(); // Koleksi kosong
            $monthlyExpiring = [];
        }

        return view('dashboard.index', compact(
            'totalContracts',
            'activeContracts',
            'gracePeriodContracts',
            'expiringThisMonth',
            'expiredContracts',
            'unreadNotifications',
            'expiringSoon', // PASTIKAN INI DIKOMPAK
            'inGracePeriod',
            'notifications',
            'monthlyExpiring'
        ));
    }

    public function reports()
    {
        try {
            // Data untuk laporan
            $gracePeriodContracts = Contract::with('client')
                ->where('status', 'grace_period')
                ->orderBy('end_date')
                ->get();

            $expiringSoon = Contract::with('client')
                ->where('status', 'active')
                ->whereDate('end_date', '<=', Carbon::now()->addDays(30))
                ->whereDate('end_date', '>=', Carbon::now())
                ->orderBy('end_date')
                ->get();

            $expiredContracts = Contract::with('client')
                ->where('status', 'expired')
                ->orderBy('end_date')
                ->get();

            // Hitung total per status
            $totalActive = Contract::where('status', 'active')->count();
            $totalGracePeriod = $gracePeriodContracts->count();
            $totalExpired = $expiredContracts->count();
            $totalAll = $totalActive + $totalGracePeriod + $totalExpired;

            $totalByStatus = [
                'active' => $totalActive,
                'grace_period' => $totalGracePeriod,
                'expired' => $totalExpired,
                'total' => $totalAll
            ];

        } catch (\Exception $e) {
            // Fallback jika ada error
            $gracePeriodContracts = collect();
            $expiringSoon = collect();
            $expiredContracts = collect();
            $totalByStatus = [
                'active' => 0, 
                'grace_period' => 0, 
                'expired' => 0,
                'total' => 0
            ];
        }

        return view('dashboard.reports', compact(
            'gracePeriodContracts',
            'expiringSoon',
            'expiredContracts',
            'totalByStatus'
        ));
    }

    private function getMonthlyExpiringData()
    {
        $data = [];
        
        try {
            for ($i = 0; $i < 6; $i++) {
                $month = Carbon::now()->addMonths($i);
                $start = $month->copy()->startOfMonth();
                $end = $month->copy()->endOfMonth();
                
                $count = Contract::whereBetween('end_date', [$start, $end])
                    ->where('status', 'active')
                    ->count();
                    
                $data[] = [
                    'month' => $month->format('M Y'),
                    'count' => $count
                ];
            }
        } catch (\Exception $e) {
            // Return data kosong jika ada error
            $data = [];
        }
        
        return $data;
    }

    public function gracePeriodReport()
    {
        try {
            $contracts = Contract::with('client')
                ->where('status', 'grace_period')
                ->orderBy('end_date')
                ->get()
                ->map(function ($contract) {
                    // Hitung sisa hari masa tenggang
                    $endDate = Carbon::parse($contract->end_date);
                    $graceEndDate = $endDate->addDays($contract->grace_period_days);
                    $remainingDays = Carbon::now()->diffInDays($graceEndDate, false);
                    
                    $contract->remaining_days = max(0, $remainingDays);
                    return $contract;
                });
        } catch (\Exception $e) {
            $contracts = collect();
        }

        return view('dashboard.grace-period-report', compact('contracts'));
    }
}