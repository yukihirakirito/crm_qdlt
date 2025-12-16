<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateWalletUnifiedView extends Migration
{
    /**
     * Tạo view thống nhất cho hệ thống ví
     * 
     * View này tổng hợp tất cả giao dịch ví từ các bảng:
     * - wallet_transactions: Giao dịch ví chính
     * - debt_payments: Thanh toán công nợ
     * 
     * Mục đích: Giải quyết vấn đề phân tán dữ liệu giao dịch
     */
    public function up()
    {
        DB::statement("
            CREATE VIEW wallet_unified_transactions_view AS
            
            -- Giao dịch từ wallet_transactions (hệ thống ví chính)
            SELECT 
                CONCAT('wt_', id) as unified_id,
                user_code,
                user_login,
                transaction_type,
                'wallet_system' as source_type,
                amount,
                balance_before,
                balance_after,
                payment_method,
                reference_id as transaction_id,
                reference_id,
                'wallet' as related_type,
                NULL as related_id,
                invoice_id,
                description,
                'completed' as status,
                created_at as processed_at,
                created_by,
                created_at,
                updated_at,
                'wallet_transactions' as source_table
            FROM wallet_transactions
            
            UNION ALL
            
            -- Giao dịch từ debt_payments (thanh toán công nợ)
            SELECT 
                CONCAT('dp_', id) as unified_id,
                user_code,
                user_login,
                'payment' as transaction_type,
                'debt_payment' as source_type,
                amount,
                0 as balance_before,
                0 as balance_after,
                payment_method,
                transaction_id,
                transaction_id as reference_id,
                'debt' as related_type,
                debt_id as related_id,
                invoice_id,
                note as description,
                'completed' as status,
                created_at as processed_at,
                created_by,
                created_at,
                updated_at,
                'debt_payments' as source_table
            FROM debt_payments
            
            ORDER BY processed_at DESC, created_at DESC
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        DB::statement("DROP VIEW IF EXISTS wallet_unified_transactions_view");
    }
}
