<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fee\DebtRefund;
use App\Models\Fee\DebtRefundTracking;
use App\Services\RefundService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RefundController extends Controller
{
    protected $refundService;

    public function __construct(RefundService $refundService)
    {
        $this->refundService = $refundService;
    }

    /**
     * Show refund management page
     */
    public function index(Request $request)
    {
        try {
            Log::info('RefundController@index called');

            // Lấy dữ liệu hoàn tiền thật từ database
            $query = DebtRefund::query()
                ->orderBy('processed_at', 'desc');

            // Apply basic filters if provided
            if ($request->filled('user_code')) {
                $query->where('user_code', 'like', '%' . $request->user_code . '%');
            }

            if ($request->filled('status')) {
                $query->where('refund_status', $request->status);
            }

            if ($request->filled('method')) {
                $query->where('refund_method', $request->method);
            }

            // Lấy 15 records đầu tiên để hiển thị
            $refunds = $query->limit(15)->get();

            Log::info('Found refunds count: ' . $refunds->count());

            // Transform data để đảm bảo hiển thị đúng
            $refunds->transform(function ($refund) {
                $refund->processed_by = $refund->processed_by ?: 'system';
                $refund->method_label = $refund->method_label;
                $refund->status_label = $refund->status_label;
                $refund->user_login = $refund->user_login ?: $refund->user_code;
                return $refund;
            });

            return view('admin_v1.fee.debt.refund.index', compact('refunds'));
        } catch (\Exception $e) {
            Log::error('Error loading refunds index: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            // Fallback to empty collection if error
            $refunds = collect();
            return view('admin_v1.fee.debt.refund.index', compact('refunds'));
        }
    }

    /**
     * Get list of refunds with pagination and filters (for AJAX)
     */
    public function getRefundsData(Request $request)
    {
        Log::info('getRefundsData method called', $request->all());

        // Return test data for now
        return response()->json([
            'success' => true,
            'data' => [
                'data' => [
                    [
                        'id' => 1,
                        'user_code' => 'SV001',
                        'user_login' => 'sv001',
                        'debt_id' => 1,
                        'refund_amount' => 1000000,
                        'refund_status' => 'completed',
                        'refund_method' => 'wallet',
                        'processed_by' => 'admin',
                        'processed_at' => '2025-08-11 04:30:00',
                        'method_label' => 'Ví sinh viên',
                        'status_label' => 'Đã hoàn thành'
                    ],
                    [
                        'id' => 2,
                        'user_code' => 'SV002',
                        'user_login' => 'sv002',
                        'debt_id' => 2,
                        'refund_amount' => 500000,
                        'refund_status' => 'pending',
                        'refund_method' => 'wallet',
                        'processed_by' => 'system',
                        'processed_at' => '2025-08-11 04:25:00',
                        'method_label' => 'Ví sinh viên',
                        'status_label' => 'Đang xử lý'
                    ]
                ],
                'current_page' => 1,
                'last_page' => 1,
                'per_page' => 15,
                'total' => 2,
                'from' => 1,
                'to' => 2
            ],
            'message' => 'Test data loaded successfully'
        ]);

        /*
        try {
            $query = DebtRefund::with(['debt']);

            // Apply filters
            if ($request->filled('user_code')) {
                $query->where('user_code', 'like', '%' . $request->user_code . '%');
            }

            if ($request->filled('status')) {
                $query->where('refund_status', $request->status);
            }

            if ($request->filled('method')) {
                $query->where('refund_method', $request->method);
            }

            if ($request->filled('date_from')) {
                $query->whereDate('processed_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('processed_at', '<=', $request->date_to);
            }

            // Order by latest first
            $query->orderBy('processed_at', 'desc');

            // Paginate
            $perPage = $request->get('per_page', 15);
            $refunds = $query->paginate($perPage);

            // Transform data để đảm bảo hiển thị đúng
            $refunds->through(function ($refund) {
                $refund->processed_by = $refund->processed_by ?: 'system';
                $refund->method_label = $refund->method_label;
                $refund->user_login = $refund->user_login ?: $refund->user_code;
                return $refund;
            });

            return response()->json([
                'success' => true,
                'data' => $refunds,
                'message' => 'Lấy danh sách hoàn tiền thành công'
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting refunds list: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Không thể lấy danh sách hoàn tiền: ' . $e->getMessage()
            ], 500);
        }
        */
    }

    /**
     * Export refunds to Excel
     */
    public function export(Request $request)
    {
        try {
            $query = DebtRefund::with(['debt']);

            // Apply same filters as in getRefundsData
            if ($request->filled('user_code')) {
                $query->where('user_code', 'like', '%' . $request->user_code . '%');
            }

            if ($request->filled('status')) {
                $query->where('refund_status', $request->status);
            }

            if ($request->filled('method')) {
                $query->where('refund_method', $request->method);
            }

            if ($request->filled('date_from')) {
                $query->whereDate('processed_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('processed_at', '<=', $request->date_to);
            }

            // Order by latest first
            $query->orderBy('processed_at', 'desc');

            // Get all records (no pagination for export)
            $refunds = $query->get();

            // Prepare data for export
            $exportData = [];
            $exportData[] = [
                'ID',
                'Mã sinh viên',
                'Tài khoản',
                'ID công nợ',
                'Số tiền hoàn',
                'Số tiền gốc',
                'Trạng thái',
                'Phương thức',
                'Lý do hoàn tiền',
                'Người xử lý',
                'Ngày xử lý',
                'Ngày hoàn thành',
                'Số lần thử lại',
                'Ghi chú'
            ];

            foreach ($refunds as $refund) {
                $exportData[] = [
                    $refund->id,
                    $refund->user_code,
                    $refund->user_login,
                    $refund->debt_id,
                    $refund->refund_amount,
                    $refund->original_paid_amount,
                    $refund->status_label,
                    $refund->method_label,
                    $refund->refund_reason,
                    $refund->processed_by ?: 'system',
                    $refund->processed_at ? $refund->processed_at->format('d/m/Y H:i:s') : '',
                    $refund->completed_at ? $refund->completed_at->format('d/m/Y H:i:s') : '',
                    $refund->retry_count,
                    $refund->notes
                ];
            }

            // Create CSV content
            $filename = 'danh_sach_hoan_tien_' . date('Y_m_d_H_i_s') . '.csv';

            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0',
                'Pragma' => 'public',
            ];

            $callback = function() use ($exportData) {
                $file = fopen('php://output', 'w');

                // Add BOM for UTF-8
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

                foreach ($exportData as $row) {
                    fputcsv($file, $row);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            Log::error('Error exporting refunds: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Không thể xuất dữ liệu: ' . $e->getMessage());
        }
    }

    /**
     * Get refund statistics
     */
    public function statistics(Request $request)
    {
        try {
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');

            $statistics = $this->refundService->getRefundStatistics($startDate, $endDate);

            return response()->json([
                'success' => true,
                'data' => $statistics,
                'message' => 'Lấy thống kê hoàn tiền thành công'
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting refund statistics: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Không thể lấy thống kê hoàn tiền: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show refund detail page or return JSON data
     */
    public function show(Request $request, $id)
    {
        try {
            $refund = DebtRefund::with(['debt', 'user'])->findOrFail($id);

            // If it's an AJAX request, return JSON data
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => true,
                    'data' => $refund,
                    'message' => 'Lấy thông tin hoàn tiền thành công'
                ]);
            }

            // Get tracking steps for the refund
            $trackingSteps = DebtRefundTracking::where('refund_id', $id)
                ->orderBy('started_at', 'desc')
                ->get();

            // Otherwise, return the view
            return view('admin_v1.fee.debt.refund.show', compact('refund', 'trackingSteps'));

        } catch (\Exception $e) {
            Log::error('Error getting refund detail: ' . $e->getMessage());

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể lấy thông tin hoàn tiền: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('admin.debt.refunds.index')
                ->with('error', 'Không thể tải thông tin hoàn tiền: ' . $e->getMessage());
        }
    }

    /**
     * Get refund tracking details
     */
    public function tracking($id)
    {
        try {
            $trackingSteps = $this->refundService->getRefundTrackingDetails($id);

            return response()->json([
                'success' => true,
                'data' => $trackingSteps,
                'message' => 'Lấy chi tiết tracking thành công'
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting refund tracking: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Không thể lấy chi tiết tracking: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Retry failed refund
     */
    public function retry($id)
    {
        try {
            $refund = DebtRefund::findOrFail($id);

            if ($refund->refund_status !== DebtRefund::STATUS_FAILED) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể thử lại các hoàn tiền đã thất bại'
                ], 400);
            }

            // Reset refund status to pending
            $refund->update([
                'refund_status' => DebtRefund::STATUS_PENDING,
                'error_message' => null,
                'retry_count' => $refund->retry_count + 1,
                'last_retry_at' => now()
            ]);

            // Create retry tracking step
            DebtRefundTracking::create([
                'refund_id' => $refund->id,
                'debt_id' => $refund->debt_id,
                'user_code' => $refund->user_code,
                'user_login' => $refund->user_login,
                'tracking_step' => 'retry',
                'step_status' => DebtRefundTracking::STATUS_COMPLETED,
                'step_description' => 'Thử lại hoàn tiền lần thứ ' . $refund->retry_count,
                'processed_by' => auth()->user()->user_login ?? 'system',
                'started_at' => now(),
                'completed_at' => now(),
                'notes' => 'Hoàn tiền được đặt lại trạng thái pending để thử lại'
            ]);

            // TODO: Trigger refund processing again
            // This could be done via queue job or direct service call

            return response()->json([
                'success' => true,
                'message' => 'Đã gửi yêu cầu thử lại hoàn tiền'
            ]);

        } catch (\Exception $e) {
            Log::error('Error retrying refund: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Không thể thử lại hoàn tiền: ' . $e->getMessage()
            ], 500);
        }
    }





    /**
     * Update refund status manually (for admin)
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:pending,completed,failed',
                'admin_note' => 'nullable|string|max:500'
            ]);

            $refund = DebtRefund::findOrFail($id);
            $oldStatus = $refund->refund_status;

            $refund->update([
                'refund_status' => $request->status,
                'admin_note' => $request->admin_note,
                'completed_at' => $request->status === DebtRefund::STATUS_COMPLETED ? now() : null
            ]);

            // Create tracking step for manual status update
            DebtRefundTracking::create([
                'refund_id' => $refund->id,
                'debt_id' => $refund->debt_id,
                'user_code' => $refund->user_code,
                'user_login' => $refund->user_login,
                'tracking_step' => 'manual_update',
                'step_status' => DebtRefundTracking::STATUS_COMPLETED,
                'step_description' => "Cập nhật trạng thái thủ công từ {$oldStatus} thành {$request->status}",
                'processed_by' => auth()->user()->user_login ?? 'system',
                'started_at' => now(),
                'completed_at' => now(),
                'notes' => $request->admin_note
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật trạng thái hoàn tiền thành công'
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating refund status: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Không thể cập nhật trạng thái: ' . $e->getMessage()
            ], 500);
        }
    }


}
