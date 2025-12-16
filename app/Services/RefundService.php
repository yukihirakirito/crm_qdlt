<?php

namespace App\Services;

use App\Models\Fee\StudentDebt;
use App\Models\Fee\DebtRefund;
use App\Models\Fee\DebtRefundTracking;
use App\Models\Fee\StudentWallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Exception;

class RefundService
{

    public function processDebtRefund(StudentDebt $debt, string $reason, string $refundMethod = DebtRefund::METHOD_WALLET)
    {
        try {
            // Validate debt for refund
            $this->validateDebtForRefund($debt);

            // Bước 2: Kiểm tra công nợ
            $debtCheckTracking = $this->createTrackingStep(null, $debt->id, $debt->user_code,
                DebtRefundTracking::STEP_DEBT_CHECK, 'Kiểm tra trạng thái và số tiền công nợ');
            $debtCheckTracking->markAsStarted();

            $refundAmount = $debt->paid_amount;
            if ($refundAmount <= 0) {
                $debtCheckTracking->markAsFailed('Không có số tiền nào cần hoàn lại');
                throw new Exception('Không có số tiền nào cần hoàn lại');
            }
            $debtCheckTracking->markAsCompleted("Số tiền cần hoàn: " . number_format($refundAmount, 0, ',', '.') . " VNĐ");

            // Bước 3: Tạo bản ghi hoàn tiền
            $refund = $this->createRefundRecord($debt, $refundAmount, $reason, $refundMethod);

            // Cập nhật tracking với refund_id
            $validationTracking->update(['refund_id' => $refund->id]);
            $debtCheckTracking->update(['refund_id' => $refund->id]);

            // Bước 4: Xử lý hoàn tiền theo phương thức
            switch ($refundMethod) {
                case DebtRefund::METHOD_WALLET:
                    $this->processWalletRefundWithTracking($refund);
                    break;
                case DebtRefund::METHOD_BANK_TRANSFER:
                    $this->processBankTransferRefundWithTracking($refund);
                    break;
                case DebtRefund::METHOD_CASH:
                    $this->processCashRefundWithTracking($refund);
                    break;
                default:
                    throw new Exception('Phương thức hoàn tiền không hợp lệ');
            }

            // Bước 5: Hủy công nợ
            $cancellationTracking = $this->createTrackingStep($refund->id, $debt->id, $debt->user_code,
                DebtRefundTracking::STEP_DEBT_CANCELLATION, 'Cập nhật trạng thái công nợ thành đã hủy');
            $cancellationTracking->markAsStarted();

            $debt->update([
                'status' => StudentDebt::STATUS_CANCELLED,
                'canceled_by' => Auth::user()->user_login ?? 'system',
                'canceled_at' => now(),
                'description' => $debt->description . " (Đã hủy và hoàn tiền: {$reason})"
            ]);
            $cancellationTracking->markAsCompleted('Công nợ đã được hủy thành công');

            // Bước 6: Hoàn tất
            $completionTracking = $this->createTrackingStep($refund->id, $debt->id, $debt->user_code,
                DebtRefundTracking::STEP_COMPLETION, 'Hoàn tất toàn bộ quy trình hoàn tiền');
            $completionTracking->markAsStarted();
            $completionTracking->markAsCompleted('Quy trình hoàn tiền đã hoàn tất thành công');

            // Log activity
            Log::info('Debt cancelled with refund', [
                'debt_id' => $debt->id,
                'user_code' => $debt->user_code,
                'refund_id' => $refund->id,
                'refund_amount' => $refundAmount,
                'refund_method' => $refundMethod,
                'reason' => $reason
            ]);

            DB::commit();

            return $refund;

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Debt refund failed', [
                'debt_id' => $debt->id,
                'user_code' => $debt->user_code,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }


    private function validateDebtForRefund(StudentDebt $debt)
    {
        if ($debt->status === StudentDebt::STATUS_CANCELLED) {
            throw new Exception('Công nợ đã được hủy trước đó');
        }

        if ($debt->paid_amount <= 0) {
            throw new Exception('Công nợ chưa có thanh toán nào để hoàn lại');
        }
    }


    private function createRefundRecord(StudentDebt $debt, float $refundAmount, string $reason, string $refundMethod)
    {
        return DebtRefund::create([
            'debt_id' => $debt->id,
            'user_code' => $debt->user_code,
            'user_login' => $debt->user_login,
            'refund_amount' => $refundAmount,
            'original_paid_amount' => $debt->paid_amount,
            'refund_reason' => $reason,
            'refund_status' => DebtRefund::STATUS_PENDING,
            'refund_method' => $refundMethod,
            'processed_by' => Auth::check() ? Auth::user()->user_login : 'system',
            'processed_at' => now(),
            'metadata' => [
                'debt_original_amount' => $debt->amount,
                'debt_term_id' => $debt->term_id,
                'debt_fee_type_id' => $debt->fee_type_id
            ]
        ]);
    }


    private function processWalletRefund(DebtRefund $refund)
    {
        try {
            // Get or create student wallet
            $wallet = StudentWallet::firstOrCreate(
                ['user_code' => $refund->user_code],
                [
                    'user_login' => $refund->user_login,
                    'balance' => 0,
                    'is_locked' => false
                ]
            );

            if ($wallet->is_locked) {
                $refund->update([
                    'refund_status' => DebtRefund::STATUS_FAILED,
                    'error_message' => 'Ví sinh viên đang bị khóa, không thể hoàn tiền'
                ]);
                throw new Exception('Ví sinh viên đang bị khóa, không thể hoàn tiền');
            }

            // Simple refund process without transaction
            $balanceBefore = $wallet->balance;
            $wallet->balance += $refund->refund_amount;
            $wallet->save();

            // Update refund record as completed
            $refund->update([
                'refund_status' => DebtRefund::STATUS_COMPLETED,
                'transaction_reference' => "REFUND_DEBT_{$refund->debt_id}",
                'completed_at' => now(),
                'notes' => "Hoàn tiền vào ví thành công. Số dư trước: " . number_format($balanceBefore, 0, ',', '.') .
                          " VNĐ, Số dư sau: " . number_format($wallet->balance, 0, ',', '.') . " VNĐ"
            ]);

        } catch (Exception $e) {

            $refund->update([
                'refund_status' => DebtRefund::STATUS_FAILED,
                'error_message' => $e->getMessage(),
                'retry_count' => $refund->retry_count + 1,
                'last_retry_at' => now()
            ]);

            Log::error('Wallet refund failed', [
                'refund_id' => $refund->id,
                'error' => $e->getMessage(),
                'retry_count' => $refund->retry_count + 1
            ]);

            throw $e;
        }
    }

    /**
     * Process bank transfer refund (placeholder)
     */
    private function processBankTransferRefund(DebtRefund $refund)
    {
        // This would integrate with banking API
        // For now, mark as pending for manual processing
        $refund->update([
            'refund_status' => DebtRefund::STATUS_PENDING,
            'notes' => 'Chờ xử lý chuyển khoản ngân hàng thủ công'
        ]);
    }

    /**
     * Process cash refund (placeholder)
     */
    private function processCashRefund(DebtRefund $refund)
    {
        // Mark as pending for manual cash processing
        $refund->update([
            'refund_status' => DebtRefund::STATUS_PENDING,
            'notes' => 'Chờ xử lý hoàn tiền mặt thủ công'
        ]);
    }



    /**
     * Process wallet refund with tracking
     */
    private function processWalletRefundWithTracking(DebtRefund $refund)
    {
        // Bước: Kiểm tra ví sinh viên
        $walletCheckTracking = $this->createTrackingStep($refund->id, $refund->debt_id, $refund->user_code,
            DebtRefundTracking::STEP_WALLET_CHECK, 'Kiểm tra và tạo ví sinh viên nếu cần');
        $walletCheckTracking->markAsStarted();

        try {
            // Get or create wallet for user
            $wallet = StudentWallet::firstOrCreate(
                ['user_code' => $refund->user_code],
                [
                    'user_login' => $refund->user_login,
                    'balance' => 0,
                    'is_locked' => false
                ]
            );

            if ($wallet->is_locked) {
                $walletCheckTracking->markAsFailed('Ví sinh viên đang bị khóa');
                throw new Exception('Ví sinh viên đang bị khóa, không thể hoàn tiền');
            }

            $walletCheckTracking->markAsCompleted("Ví sinh viên đã sẵn sàng. Số dư hiện tại: " .
                number_format($wallet->balance, 0, ',', '.') . " VNĐ");

            // Bước: Thực hiện hoàn tiền
            $refundProcessTracking = $this->createTrackingStep($refund->id, $refund->debt_id, $refund->user_code,
                DebtRefundTracking::STEP_WALLET_REFUND, 'Thực hiện hoàn tiền vào ví sinh viên');
            $refundProcessTracking->markAsStarted();

            // Simple refund process without transaction
            $balanceBefore = $wallet->balance;
            $wallet->balance += $refund->refund_amount;
            $wallet->save();

            $refundProcessTracking->markAsCompleted("Hoàn tiền thành công. Số dư trước: " .
                number_format($balanceBefore, 0, ',', '.') . " VNĐ, Số dư sau: " .
                number_format($wallet->balance, 0, ',', '.') . " VNĐ");

            // Update refund record as completed
            $refund->update([
                'refund_status' => DebtRefund::STATUS_COMPLETED,
                'transaction_reference' => "REFUND_DEBT_{$refund->debt_id}",
                'completed_at' => now(),
                'notes' => "Hoàn tiền vào ví thành công. Số dư trước: " . number_format($balanceBefore, 0, ',', '.') .
                          " VNĐ, Số dư sau: " . number_format($wallet->balance, 0, ',', '.') . " VNĐ"
            ]);

        } catch (Exception $e) {
            if (isset($refundProcessTracking)) {
                $refundProcessTracking->markAsFailed($e->getMessage());
            }

            $refund->update([
                'refund_status' => DebtRefund::STATUS_FAILED,
                'error_message' => $e->getMessage(),
                'retry_count' => $refund->retry_count + 1,
                'last_retry_at' => now()
            ]);

            Log::error('Wallet refund failed', [
                'refund_id' => $refund->id,
                'error' => $e->getMessage(),
                'retry_count' => $refund->retry_count + 1
            ]);

            throw $e;
        }
    }

    /**
     * Process bank transfer refund with tracking
     */
    private function processBankTransferRefundWithTracking(DebtRefund $refund)
    {
        $tracking = $this->createTrackingStep($refund->id, $refund->debt_id, $refund->user_code,
            DebtRefundTracking::STEP_WALLET_REFUND, 'Xử lý hoàn tiền qua chuyển khoản ngân hàng');
        $tracking->markAsStarted();

        // This would integrate with banking API
        // For now, mark as pending for manual processing
        $refund->update([
            'refund_status' => DebtRefund::STATUS_PENDING,
            'notes' => 'Chờ xử lý chuyển khoản ngân hàng thủ công'
        ]);

        $tracking->markAsCompleted('Đã tạo yêu cầu chuyển khoản, chờ xử lý thủ công');
    }

    /**
     * Process cash refund with tracking
     */
    private function processCashRefundWithTracking(DebtRefund $refund)
    {
        $tracking = $this->createTrackingStep($refund->id, $refund->debt_id, $refund->user_code,
            DebtRefundTracking::STEP_WALLET_REFUND, 'Xử lý hoàn tiền mặt');
        $tracking->markAsStarted();

        // Mark as pending for manual cash processing
        $refund->update([
            'refund_status' => DebtRefund::STATUS_PENDING,
            'notes' => 'Chờ xử lý hoàn tiền mặt thủ công'
        ]);

        $tracking->markAsCompleted('Đã tạo yêu cầu hoàn tiền mặt, chờ xử lý thủ công');
    }

    /**
     * Create tracking step
     */
    private function createTrackingStep($refundId, $debtId, $userCode, $step, $description)
    {
        return DebtRefundTracking::create([
            'refund_id' => $refundId,
            'debt_id' => $debtId,
            'user_code' => $userCode,
            'user_login' => null, // Will be filled from debt if needed
            'tracking_step' => $step,
            'step_status' => DebtRefundTracking::STATUS_PENDING,
            'step_description' => $description,
            'processed_by' => Auth::check() ? Auth::user()->user_login : 'system'
        ]);
    }

    /**
     * Get refund statistics
     */
    public function getRefundStatistics($startDate = null, $endDate = null)
    {
        $query = DebtRefund::query();

        if ($startDate && $endDate) {
            $query->whereBetween('processed_at', [$startDate, $endDate]);
        }

        return [
            'total_refunds' => $query->count(),
            'total_amount' => $query->sum('refund_amount'),
            'completed_refunds' => $query->where('refund_status', DebtRefund::STATUS_COMPLETED)->count(),
            'pending_refunds' => $query->where('refund_status', DebtRefund::STATUS_PENDING)->count(),
            'failed_refunds' => $query->where('refund_status', DebtRefund::STATUS_FAILED)->count(),
        ];
    }

    /**
     * Get refund tracking details
     */
    public function getRefundTrackingDetails($refundId)
    {
        return DebtRefundTracking::where('refund_id', $refundId)
            ->orderBy('created_at', 'asc')
            ->get();
    }
}
