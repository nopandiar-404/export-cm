<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\ContractNotification;
use Carbon\Carbon;

class ContractNotificationService
{
    private $notificationDays = [30, 15, 7, 3, 1];
    
    public function checkAndSendNotifications()
    {
        $today = Carbon::today();
        $results = [
            'expiring' => 0,
            'grace_period' => 0,
            'expired' => 0,
            'errors' => []
        ];
        
        try {
            // 1. Cek kontrak yang akan berakhir
            foreach ($this->notificationDays as $daysBefore) {
                $targetDate = $today->copy()->addDays($daysBefore);
                
                $contracts = Contract::where('status', 'active')
                    ->whereDate('end_date', $targetDate)
                    ->get();
                    
                foreach ($contracts as $contract) {
                    $this->createExpiryNotification($contract, $daysBefore);
                    $results['expiring']++;
                }
            }
            
            // 2. Cek kontrak dalam masa tenggang
            $graceContracts = Contract::where('status', 'grace_period')
                ->where('remaining_grace_period_days', '<=', 3)
                ->get();
                
            foreach ($graceContracts as $contract) {
                $this->createGracePeriodNotification($contract);
                $results['grace_period']++;
            }
            
            // 3. Cek kontrak yang expired hari ini
            $expiredContracts = Contract::where('status', 'expired')
                ->whereDate('end_date', $today)
                ->get();
                
            foreach ($expiredContracts as $contract) {
                $this->createExpiredNotification($contract);
                $results['expired']++;
            }
            
        } catch (\Exception $e) {
            $results['errors'][] = $e->getMessage();
        }
        
        return $results;
    }
    
    private function createExpiryNotification(Contract $contract, $daysBefore)
    {
        // Cek duplikasi dengan cara sederhana
        $existing = ContractNotification::where('contract_id', $contract->id)
            ->where('type', ContractNotification::TYPE_EXPIRY)
            ->whereDate('sent_date', Carbon::today())
            ->first();
            
        if (!$existing) {
            ContractNotification::createExpiryNotification($contract, $daysBefore);
        }
    }
    
    private function createGracePeriodNotification(Contract $contract)
    {
        $existing = ContractNotification::where('contract_id', $contract->id)
            ->where('type', ContractNotification::TYPE_GRACE_PERIOD)
            ->whereDate('sent_date', Carbon::today())
            ->first();
            
        if (!$existing) {
            ContractNotification::createGracePeriodNotification($contract);
        }
    }
    
    private function createExpiredNotification(Contract $contract)
    {
        ContractNotification::createStatusChangeNotification(
            $contract, 
            'active', 
            'expired'
        );
    }
}