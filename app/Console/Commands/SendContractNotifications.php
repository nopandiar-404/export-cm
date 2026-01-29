<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ContractNotificationService;

class SendContractNotifications extends Command
{
    protected $signature = 'notifications:contracts 
                            {--cleanup : Clean up old notifications}
                            {--stats : Show notification statistics}
                            {--days=30 : Days for cleanup or stats}';
    
    protected $description = 'Send contract expiry and renewal notifications';

    protected $notificationService;

    public function __construct(ContractNotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        if ($this->option('cleanup')) {
            return $this->handleCleanup();
        }
        
        if ($this->option('stats')) {
            return $this->handleStats();
        }
        
        return $this->handleNotifications();
    }
    
    private function handleNotifications()
    {
        $this->info('Checking contract notifications...');
        
        try {
            $results = $this->notificationService->checkAndSendNotifications();
            
            if (isset($results['error'])) {
                $this->error('Error: ' . $results['message']);
                return Command::FAILURE;
            }
            
            $this->info('Contract notifications completed successfully.');
            
            $this->table(
                ['Type', 'Count'],
                [
                    ['Expiring Notifications', $results['expiring_notifications']],
                    ['Grace Period Notifications', $results['grace_period_notifications']],
                    ['Status Change Notifications', $results['status_change_notifications']],
                    ['Expired Notifications', $results['expired_notifications']],
                    ['New Contract Notifications', $results['new_contract_notifications']],
                ]
            );
            
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $this->error('Failed to send notifications: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
    
    private function handleCleanup()
    {
        $days = $this->option('days');
        $this->info("Cleaning up notifications older than {$days} days...");
        
        try {
            $deletedCount = $this->notificationService->cleanupOldNotifications($days);
            $this->info("Successfully deleted {$deletedCount} old notifications.");
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $this->error('Failed to cleanup notifications: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
    
    private function handleStats()
    {
        $days = $this->option('days');
        $this->info("Showing notification statistics for last {$days} days...");
        
        try {
            $startDate = now()->subDays($days);
            $stats = $this->notificationService->getNotificationStatistics($startDate);
            
            $this->info("Total Notifications: {$stats['total']}");
            $this->info("Unread Notifications: {$stats['unread']}");
            
            $this->info("\nNotifications by Type:");
            foreach ($stats['by_type'] as $type => $count) {
                $this->line("  {$type}: {$count}");
            }
            
            $this->info("\nNotifications by Priority:");
            foreach ($stats['by_priority'] as $priority => $count) {
                $this->line("  {$priority}: {$count}");
            }
            
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $this->error('Failed to get statistics: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}