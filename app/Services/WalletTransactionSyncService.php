<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Fee\UnifiedWalletTransaction;
use App\Models\Fee\StudentWallet;

class WalletTransactionSyncService
{
    /**
     * Đồng bộ dữ liệu từ các bảng khác vào unified_wallet_transactions
     * Để có thể lưu trữ và quản lý tốt hơn
     */
    public function syncAllTransactions()
    {
        Log::info('Starting wallet transaction sync');
        
        $synced = [
            'banking_logs' => 0,
            'fee_transactions' => 0,
            'other_sources' => 0
        ];
        
        try {
            // 1. Đồng bộ từ v_p_bank_monitor_logs (nếu tồn tại)
            $synced['banking_logs'] = $this->syncBankingLogs();
            
            // 2. Đồng bộ từ các bảng fee khác (nếu tồn tại)
            $synced['fee_transactions'] = $this->syncFeeTransactions();
            
            // 3. Đồng bộ từ các nguồn khác
            $synced['other_sources'] = $this->syncOtherSources();
            
            Log::info('Wallet transaction sync completed', $synced);
            
            return $synced;
            
        } catch (\Exception $e) {
            Log::error('Wallet transaction sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw $e;
        }
    }
    
    /**
     * Đồng bộ từ v_p_bank_monitor_logs
     */
    protected function syncBankingLogs()
    {
        try {
            // Kiểm tra bảng có tồn tại không
            if (!$this->tableExists('v_p_bank_monitor_logs')) {
                Log::info('Table v_p_bank_monitor_logs does not exist, skipping');
                return 0;
            }
            
            // Lấy dữ liệu từ banking logs chưa được đồng bộ
            $bankingLogs = DB::table('v_p_bank_monitor_logs')
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('unified_wallet_transactions')
                        ->whereRaw('unified_wallet_transactions.reference_id = CAST(v_p_bank_monitor_logs.id as CHAR)')
                        ->where('unified_wallet_transactions.source_type', 'banking');
                })
                ->limit(1000) // Giới hạn để tránh quá tải
                ->get();
            
            $syncedCount = 0;
            
            foreach ($bankingLogs as $log) {
                // Tìm ví của sinh viên
                $wallet = StudentWallet::where('user_code', $log->user_code ?? $log->student_code)->first();
                
                if (!$wallet) {
                    continue;
                }
                
                // Tạo giao dịch thống nhất
                UnifiedWalletTransaction::create([
                    'user_code' => $wallet->user_code,
                    'user_login' => $wallet->user_login,
                    'transaction_type' => 'deposit',
                    'source_type' => 'banking',
                    'amount' => $log->amount ?? 0,
                    'balance_before' => 0, // Không có thông tin này trong banking logs
                    'balance_after' => 0,  // Không có thông tin này trong banking logs
                    'payment_method' => 'banking',
                    'payment_channel' => $log->bank_code ?? 'unknown',
                    'transaction_id' => $log->transaction_id ?? $log->reference_code,
                    'reference_id' => (string)$log->id,
                    'related_type' => 'banking_log',
                    'related_id' => $log->id,
                    'description' => 'Nạp tiền qua ngân hàng - ' . ($log->description ?? 'Banking deposit'),
                    'notes' => $log->notes ?? null,
                    'status' => $log->status == 'success' ? 'completed' : 'pending',
                    'processed_at' => $log->processed_at ?? $log->created_at,
                    'created_by' => 'banking_sync',
                    'metadata' => json_encode([
                        'bank_code' => $log->bank_code ?? null,
                        'reference_code' => $log->reference_code ?? null,
                        'original_table' => 'v_p_bank_monitor_logs'
                    ])
                ]);
                
                $syncedCount++;
            }
            
            return $syncedCount;
            
        } catch (\Exception $e) {
            Log::error('Failed to sync banking logs', ['error' => $e->getMessage()]);
            return 0;
        }
    }
    
    /**
     * Đồng bộ từ các bảng fee transactions khác
     */
    protected function syncFeeTransactions()
    {
        try {
            // Kiểm tra các bảng fee có thể có
            $feeTables = ['fees', 'fee_details', 'fee_logs'];
            $syncedCount = 0;
            
            foreach ($feeTables as $table) {
                if ($this->tableExists($table)) {
                    $count = $this->syncFromFeeTable($table);
                    $syncedCount += $count;
                    Log::info("Synced {$count} records from {$table}");
                }
            }
            
            return $syncedCount;
            
        } catch (\Exception $e) {
            Log::error('Failed to sync fee transactions', ['error' => $e->getMessage()]);
            return 0;
        }
    }
    
    /**
     * Đồng bộ từ một bảng fee cụ thể
     */
    protected function syncFromFeeTable($tableName)
    {
        try {
            // Lấy cấu trúc bảng
            $columns = $this->getTableColumns($tableName);
            
            // Kiểm tra các cột cần thiết
            $requiredColumns = ['user_code', 'amount'];
            $hasRequiredColumns = true;
            
            foreach ($requiredColumns as $col) {
                if (!in_array($col, $columns)) {
                    $hasRequiredColumns = false;
                    break;
                }
            }
            
            if (!$hasRequiredColumns) {
                Log::info("Table {$tableName} missing required columns, skipping");
                return 0;
            }
            
            // Lấy dữ liệu chưa được đồng bộ
            $records = DB::table($tableName)
                ->whereNotExists(function ($query) use ($tableName) {
                    $query->select(DB::raw(1))
                        ->from('unified_wallet_transactions')
                        ->whereRaw("unified_wallet_transactions.related_id = {$tableName}.id")
                        ->where('unified_wallet_transactions.related_type', $tableName);
                })
                ->where('amount', '>', 0)
                ->limit(500)
                ->get();
            
            $syncedCount = 0;
            
            foreach ($records as $record) {
                $wallet = StudentWallet::where('user_code', $record->user_code)->first();
                
                if (!$wallet) {
                    continue;
                }
                
                // Xác định loại giao dịch
                $transactionType = 'other';
                if (isset($record->type) && $record->type == 'HP') {
                    $transactionType = 'fee_payment';
                } elseif (isset($record->in_out)) {
                    $transactionType = $record->in_out == 1 ? 'deposit' : 'payment';
                }
                
                UnifiedWalletTransaction::create([
                    'user_code' => $wallet->user_code,
                    'user_login' => $wallet->user_login,
                    'transaction_type' => $transactionType,
                    'source_type' => 'fee_system',
                    'amount' => $record->amount,
                    'balance_before' => $record->balance ?? 0,
                    'balance_after' => $record->balance ?? 0,
                    'payment_method' => 'manual',
                    'description' => $record->note ?? $record->description ?? "Giao dịch từ {$tableName}",
                    'related_type' => $tableName,
                    'related_id' => $record->id,
                    'term_name' => $record->term_name ?? null,
                    'term_id' => $record->term_id ?? null,
                    'status' => 'completed',
                    'processed_at' => $record->created_at ?? now(),
                    'created_by' => $record->created_by ?? 'fee_sync',
                    'metadata' => json_encode([
                        'original_table' => $tableName,
                        'type' => $record->type ?? null
                    ])
                ]);
                
                $syncedCount++;
            }
            
            return $syncedCount;
            
        } catch (\Exception $e) {
            Log::error("Failed to sync from {$tableName}", ['error' => $e->getMessage()]);
            return 0;
        }
    }
    
    /**
     * Đồng bộ từ các nguồn khác
     */
    protected function syncOtherSources()
    {
        // Có thể mở rộng để đồng bộ từ các nguồn khác
        return 0;
    }
    
    /**
     * Kiểm tra bảng có tồn tại không
     */
    protected function tableExists($tableName)
    {
        try {
            return DB::getSchemaBuilder()->hasTable($tableName);
        } catch (\Exception $e) {
            return false;
        }
    }
    
    /**
     * Lấy danh sách cột của bảng
     */
    protected function getTableColumns($tableName)
    {
        try {
            return DB::getSchemaBuilder()->getColumnListing($tableName);
        } catch (\Exception $e) {
            return [];
        }
    }
    
    /**
     * Tạo command để chạy sync
     */
    public function createSyncCommand()
    {
        $commandContent = '<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\WalletTransactionSyncService;

class SyncWalletTransactions extends Command
{
    protected $signature = "wallet:sync-transactions {--limit=1000}";
    protected $description = "Đồng bộ giao dịch ví từ các bảng khác nhau";
    
    public function handle()
    {
        $this->info("Bắt đầu đồng bộ giao dịch ví...");
        
        $service = new WalletTransactionSyncService();
        $result = $service->syncAllTransactions();
        
        $this->info("Đồng bộ hoàn thành:");
        $this->line("- Banking logs: " . $result["banking_logs"]);
        $this->line("- Fee transactions: " . $result["fee_transactions"]);
        $this->line("- Other sources: " . $result["other_sources"]);
        
        return 0;
    }
}';
        
        file_put_contents(app_path('Console/Commands/SyncWalletTransactions.php'), $commandContent);
        
        return true;
    }
}
