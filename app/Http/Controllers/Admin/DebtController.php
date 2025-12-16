<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Admin\StudentDebtRepository;
use App\Http\Requests\DebtPaymentRequest;
use App\Services\PaymentService;
use App\Services\RefundService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DebtExport;
use App\Exports\SimpleExcelTemplate;
use App\Exports\DebtImportSampleExport;
use App\Imports\DebtBulkImport;
use Illuminate\Support\Facades\Log;
use App\Models\Fee\StudentDebt as Debt;
use App\Models\Fee\DebtPayment;
use App\Models\Fee\DebtRefund;
use App\Models\Fu\Term;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DebtController extends Controller
{
    protected $debtRepository;
    protected $paymentService;
    protected $refundService;

    public function __construct(StudentDebtRepository $debtRepository, PaymentService $paymentService, RefundService $refundService)
    {
        $this->debtRepository = $debtRepository;
        $this->paymentService = $paymentService;
        $this->refundService = $refundService;
    }

    /**
     * Show debt list page (for web routes)
     */
    public function index()
    {
        return view('admin_v1.fee.debt.index');
    }

    /**
     * Return debt list as JSON for API
     */
    public function list(Request $request)
    {
        try {
            // Query cơ bản với các trường mới từ fee_details
            $query = Debt::query()
                ->select(
                    'student_debts.*',
                    'term.term_name',
                    'fee_types.name as fee_type_name',
                    // Các trường mới đã được merge từ fee_details
                    'student_debts.original_amount',
                    'student_debts.discount_amount',
                    'student_debts.discount_percentage',
                    'student_debts.discount_reason'
                )
                ->leftJoin('term', 'student_debts.term_id', '=', 'term.id')
                ->leftJoin('fee_types', 'student_debts.fee_type_id', '=', 'fee_types.id');

            // Áp dụng các bộ lọc
            if ($request->filled('keyword')) {
                $keyword = $request->input('keyword');
                $query->where(function ($q) use ($keyword) {
                    $q->where('student_debts.user_code', 'like', "%{$keyword}%")
                        ->orWhere('student_debts.user_login', 'like', "%{$keyword}%");
                });
            }

            if ($request->filled('term_id') && $request->input('term_id') != '') {
                $query->where('student_debts.term_id', $request->input('term_id'));
            }

            if ($request->filled('status') && $request->input('status') !== '') {
                $query->where('student_debts.status', $request->input('status'));
            }

            // Phân trang kết quả
            $perPage = $request->input('per_page', 10);
            $debts = $query->orderBy('student_debts.created_at', 'desc')
                ->paginate($perPage);

            // Chuyển đổi dữ liệu để phù hợp với giao diện
            $debts->getCollection()->transform(function ($debt) {
                // Đảm bảo các trường cần thiết cho giao diện
                $debt->user_name = $debt->user_login ?? ''; // Sử dụng user_login thay vì user_name
                $debt->fee_type = [
                    'name' => $debt->fee_type_name ?? 'Unknown'
                ];

                // Thêm remaining_amount cho Vue component
                $debt->remaining_amount = $debt->amount - $debt->paid_amount;

                return $debt;
            });

            // Trả về kết quả với cấu trúc đúng cho Laravel pagination
            return response()->json([
                'data' => $debts->items(),
                'total' => $debts->total(),
                'per_page' => $debts->perPage(),
                'current_page' => $debts->currentPage(),
                'last_page' => $debts->lastPage(),
                'from' => $debts->firstItem(),
                'to' => $debts->lastItem(),
            ]);
        } catch (\Exception $e) {
            Log::error('Error in debt list API: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return response()->json(['message' => 'An error occurred while fetching debt data: ' . $e->getMessage()], 500);
        }
    }


    public function create(Request $request)
    {
        return $this->debtRepository->createDebts($request);
    }

    public function cancel(Request $request, $id)
    {
        // Validate request
        $request->validate([
            'reason' => 'required|string|min:5|max:500',
            'should_refund' => 'boolean'
        ], [
            'reason.required' => 'Vui lòng nhập lý do hủy công nợ',
            'reason.min' => 'Lý do hủy phải có ít nhất 5 ký tự',
            'reason.max' => 'Lý do hủy không được vượt quá 500 ký tự'
        ]);

        try {
            Log::info('Cancel debt request started', ['debt_id' => $id]);

            $debt = \App\Models\Fee\StudentDebt::findOrFail($id);
            $reason = trim($request->reason);
            $shouldRefund = $request->boolean('should_refund', false);

            // Kiểm tra trạng thái công nợ
            if ($debt->status == \App\Models\Fee\StudentDebt::STATUS_CANCELLED) {
                return response()->json([
                    'success' => false,
                    'message' => 'Công nợ đã được hủy trước đó'
                ], 422);
            }

            // Comment: Đã bỏ kiểm tra yêu cầu hoàn tiền cho debt đã thanh toán
            // Bây giờ cho phép hủy debt đã thanh toán mà không cần hoàn tiền
            /*
            if ($debt->status == \App\Models\Fee\StudentDebt::STATUS_PAID && !$shouldRefund) {
                return response()->json([
                    'success' => false,
                    'message' => 'Công nợ đã thanh toán. Bạn có muốn hủy và hoàn tiền không?'
                ], 422);
            }
            */

            $wasPaid = ($debt->status == \App\Models\Fee\StudentDebt::STATUS_PAID && $debt->paid_amount > 0);

            // Hủy công nợ
            $debt->status = \App\Models\Fee\StudentDebt::STATUS_CANCELLED;
            $debt->canceled_by = Auth::check() ? Auth::user()->user_login : 'system';
            $debt->canceled_at = now();
            $debt->description = $debt->description . " (Lý do hủy: {$reason})";
            $debt->save();

            $message = 'Hủy công nợ thành công';

            // Xử lý hoàn tiền nếu cần
            if ($wasPaid && $shouldRefund) {
                try {
                    // Tạo bản ghi hoàn tiền
                    $refund = \App\Models\Fee\DebtRefund::create([
                        'debt_id' => $debt->id,
                        'user_code' => $debt->user_code,
                        'user_login' => $debt->user_login,
                        'refund_amount' => $debt->paid_amount,
                        'original_paid_amount' => $debt->paid_amount,
                        'refund_reason' => $reason,
                        'refund_status' => 'pending',
                        'refund_method' => 'wallet',
                        'processed_by' => Auth::check() ? Auth::user()->user_login : 'system',
                        'processed_at' => now()
                    ]);

                    // Tạo tracking steps
                    $this->createRefundTrackingSteps($refund, $debt, $reason);

                    // Thực hiện hoàn tiền
                    $wallet = \App\Models\Fee\StudentWallet::firstOrCreate(
                        ['user_code' => $debt->user_code],
                        [
                            'user_login' => $debt->user_login,
                            'balance' => 0,
                            'is_locked' => false
                        ]
                    );

                    $refundAmount = $debt->paid_amount;
                    $balanceBefore = $wallet->balance;
                    $wallet->balance += $refundAmount;
                    $wallet->save();

                    // Tạo activity log cho ví
                    \App\Models\Fee\WalletActivityLog::createLog(
                        $debt->user_code,
                        \App\Models\Fee\WalletActivityLog::TYPE_REFUND,
                        $refundAmount,
                        $balanceBefore,
                        $wallet->balance,
                        "Hoàn tiền từ hủy công nợ #{$debt->id} - {$reason}",
                        'debt_refund',
                        $refund->id,
                        Auth::check() ? Auth::user()->user_login : 'system',
                        [
                            'debt_id' => $debt->id,
                            'debt_amount' => $debt->amount,
                            'refund_reason' => $reason
                        ]
                    );

                    // Cập nhật trạng thái hoàn tiền
                    $refund->update([
                        'refund_status' => 'completed',
                        'completed_at' => now(),
                        'notes' => "Hoàn tiền vào ví thành công. Số dư trước: " . number_format($balanceBefore, 0, ',', '.') . " VNĐ, Số dư sau: " . number_format($wallet->balance, 0, ',', '.') . " VNĐ"
                    ]);

                    $message = 'Hủy công nợ và hoàn tiền thành công. Đã hoàn ' . number_format($refundAmount, 0, ',', '.') . ' VNĐ vào ví sinh viên.';

                    Log::info('Debt cancelled with refund', [
                        'debt_id' => $debt->id,
                        'user_code' => $debt->user_code,
                        'refund_id' => $refund->id,
                        'refund_amount' => $refundAmount,
                        'wallet_balance_after' => $wallet->balance
                    ]);

                } catch (\Exception $e) {
                    Log::error('Refund failed but debt cancelled', [
                        'debt_id' => $debt->id,
                        'error' => $e->getMessage()
                    ]);
                    $message = 'Hủy công nợ thành công nhưng hoàn tiền thất bại: ' . $e->getMessage();
                }
            }

            Log::info('Cancel debt completed', [
                'debt_id' => $id,
                'user_code' => $debt->user_code,
                'was_paid' => $wasPaid,
                'should_refund' => $shouldRefund,
                'refund_amount' => $wasPaid ? $debt->paid_amount : 0,
                'message' => $message
            ]);

            return response()->json([
                'success' => true,
                'message' => $message,
                'debt' => [
                    'id' => $debt->id,
                    'user_code' => $debt->user_code,
                    'status' => $debt->status,
                    'status_name' => $debt->status_name,
                    'canceled_by' => $debt->canceled_by,
                    'canceled_at' => $debt->canceled_at->format('Y-m-d H:i:s'),
                    'amount' => $debt->amount,
                    'paid_amount' => $debt->paid_amount
                ],
                'refund' => isset($refund) ? [
                    'id' => $refund->id,
                    'refund_amount' => $refund->refund_amount,
                    'refund_status' => $refund->refund_status,
                    'refund_method' => $refund->refund_method
                ] : null
            ]);

        } catch (\Exception $e) {
            Log::error('Cancel debt failed', [
                'debt_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Không thể hủy công nợ: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tạo tracking steps cho quá trình hoàn tiền
     */
    private function createRefundTrackingSteps($refund, $debt, $reason)
    {
        $steps = [
            [
                'step' => 'validation',
                'description' => 'Kiểm tra dữ liệu đầu vào và điều kiện hoàn tiền',
                'status' => 'completed'
            ],
            [
                'step' => 'debt_check',
                'description' => 'Kiểm tra trạng thái và số tiền công nợ',
                'status' => 'completed'
            ],
            [
                'step' => 'wallet_check',
                'description' => 'Kiểm tra và tạo ví sinh viên nếu cần',
                'status' => 'processing'
            ],
            [
                'step' => 'wallet_refund',
                'description' => 'Thực hiện hoàn tiền vào ví sinh viên',
                'status' => 'pending'
            ],
            [
                'step' => 'completion',
                'description' => 'Hoàn tất quy trình hoàn tiền',
                'status' => 'pending'
            ]
        ];

        foreach ($steps as $stepData) {
            \App\Models\Fee\DebtRefundTracking::create([
                'refund_id' => $refund->id,
                'debt_id' => $debt->id,
                'user_code' => $debt->user_code,
                'user_login' => $debt->user_login,
                'tracking_step' => $stepData['step'],
                'step_status' => $stepData['status'],
                'step_description' => $stepData['description'],
                'processed_by' => Auth::check() ? Auth::user()->user_login : 'system',
                'started_at' => now(),
                'completed_at' => $stepData['status'] === 'completed' ? now() : null
            ]);
        }
    }

    public function paymentForm($id)
    {
        return $this->debtRepository->paymentForm($id);
    }

    public function payment(DebtPaymentRequest $request, $id)
    {
        try {
            // Kiểm tra nếu là API request
            if ($request->expectsJson() || $request->is('api/*')) {
                // Sử dụng PaymentService để xử lý payment cho API
                $debt = \App\Models\Fee\StudentDebt::findOrFail($id);
                $result = $this->paymentService->processDebtPayment($debt, $request->validated());

                return response()->json([
                    'success' => true,
                    'message' => 'Thanh toán thành công',
                    'data' => $result
                ]);
            } else {
                // Sử dụng repository để xử lý payment cho web
                return $this->debtRepository->processPayment($request, $id);
            }
        } catch (\Exception $e) {
            Log::error('Payment error: ' . $e->getMessage(), [
                'debt_id' => $id,
                'request_data' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 422);
            } else {
                return redirect()->back()->with('error', $e->getMessage());
            }
        }
    }

    /**
     * Xuất danh sách công nợ ra file Excel
     */
    public function export(Request $request)
    {
        try {
            // Lấy tham số tìm kiếm từ request
            $keyword = $request->input('keyword');
            $userCode = $request->input('user_code');
            $termId = $request->input('term_id');
            $status = $request->input('status');
            $feeType = $request->input('fee_type');
            $fromDate = $request->input('from_date');
            $toDate = $request->input('to_date');
            $format = $request->input('format', 'excel');

            Log::info('Export request parameters:', $request->all());

            // Query lấy dữ liệu công nợ với các trường mới
            $query = \App\Models\Fee\StudentDebt::query()
                ->select(
                    'student_debts.*',
                    'term.term_name',
                    'fee_types.name as fee_type_name'
                )
                ->leftJoin('term', 'student_debts.term_id', '=', 'term.id')
                ->leftJoin('fee_types', 'student_debts.fee_type_id', '=', 'fee_types.id');

            // Áp dụng các điều kiện lọc
            if ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('student_debts.user_code', 'like', "%{$keyword}%")
                        ->orWhere('student_debts.user_login', 'like', "%{$keyword}%");
                });
            }

            if ($userCode) {
                $query->where('student_debts.user_code', 'like', "%{$userCode}%");
            }

            if ($termId) {
                $query->where('student_debts.term_id', $termId);
            }

            if ($status !== null && $status !== '') {
                $query->where('student_debts.status', $status);
            }

            if ($feeType) {
                $query->where('fee_types.name', 'like', "%{$feeType}%");
            }

            if ($fromDate) {
                $query->whereDate('student_debts.created_at', '>=', $fromDate);
            }

            if ($toDate) {
                $query->whereDate('student_debts.created_at', '<=', $toDate);
            }

            $debts = $query->orderBy('student_debts.created_at', 'desc')->get();

            Log::info('Export query result count: ' . $debts->count());

            // Tạo file theo định dạng
            $filename = 'danh_sach_cong_no_' . date('Y-m-d_H-i-s');

            switch ($format) {
                case 'csv':
                    return Excel::download(new DebtExport($debts), $filename . '.csv', \Maatwebsite\Excel\Excel::CSV);
                case 'pdf':
                    return Excel::download(new DebtExport($debts), $filename . '.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
                default:
                    return Excel::download(new DebtExport($debts), $filename . '.xlsx');
            }
        } catch (\Exception $e) {
            Log::error('Lỗi xuất danh sách công nợ: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xuất file: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show debt detail page (for web routes)
     */
    public function detail($id)
    {
        try {
            $debt = \App\Models\Fee\StudentDebt::findOrFail($id);
            return view('admin_v1.fee.debt.detail', compact('debt'));
        } catch (\Exception $e) {
            Log::error('Error loading debt detail page: ' . $e->getMessage());
            return redirect()->route('admin.debt.list')->with('error', 'Không thể tải thông tin công nợ');
        }
    }

    /**
     * Get debt detail data (for API routes)
     */
    public function getDetailData($id)
    {
        return $this->debtRepository->getDebtDetail($id);
    }

    /**
     * Get payment statistics for a debt
     */
    public function getPaymentStatistics($id)
    {
        try {
            $debt = Debt::findOrFail($id);
            $statistics = $this->paymentService->getPaymentStatistics($debt);

            return response()->json([
                'success' => true,
                'data' => $statistics
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting payment statistics', [
                'debt_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Không thể lấy thống kê thanh toán'
            ], 500);
        }
    }

    /**
     * Kiểm tra dữ liệu trong bảng student_debts
     */
    public function checkDebtData()
    {
        try {
            // Lấy tất cả dữ liệu từ bảng student_debts
            $debts = DB::table('student_debts')->get();

            return response()->json([
                'success' => true,
                'count' => count($debts),
                'data' => $debts
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import debts from Excel file (single step process)
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240' // Max 10MB
        ]);

        try {
            $file = $request->file('file');
            // Create import instance and process file
            $import = new DebtBulkImport();
            Excel::import($import, $file);

            // Get results
            $results = $import->getResults();

            // Fix total_rows if it's 0 but we have success_count (chunk processing issue)
            if ($results['total_rows'] == 0 && $results['success_count'] > 0) {
                $results['total_rows'] = $results['success_count'] + $results['error_count'];
                Log::warning('Fixed total_rows count due to chunk processing', [
                    'corrected_total_rows' => $results['total_rows'],
                    'success_count' => $results['success_count'],
                    'error_count' => $results['error_count']
                ]);
            }

            // Determine if import was successful
            $isSuccess = $results['success_count'] > 0 || $results['error_count'] == 0;
            $statusCode = $isSuccess ? 200 : 422;

            // Create appropriate message
            if ($results['success_count'] > 0 && $results['error_count'] == 0) {
                $message = "Import hoàn thành! Tạo thành công {$results['success_count']} công nợ.";
            } elseif ($results['success_count'] > 0 && $results['error_count'] > 0) {
                $message = "Import hoàn thành một phần! Tạo thành công {$results['success_count']} công nợ, {$results['error_count']} lỗi.";
            } else {
                $message = "Import thất bại! Không có công nợ nào được tạo.";
                $isSuccess = false;
                $statusCode = 422;
            }

            // Log final results
            Log::info('Debt import completed', [
                'success' => $isSuccess,
                'total_rows' => $results['total_rows'],
                'success_count' => $results['success_count'],
                'error_count' => $results['error_count'],
                'created_debts_count' => count($results['created_debts'])
            ]);

            // Format errors for better display
            $formattedErrors = [];
            foreach ($results['errors'] as $error) {
                $formattedErrors[] = [
                    'row' => $error['row'],
                    'errors' => $error['errors'] ?? [$error['message']],
                    'data' => $error['data']
                ];
            }

            return response()->json([
                'success' => $isSuccess,
                'message' => $message,
                'total_rows' => $results['total_rows'],
                'success_count' => $results['success_count'],
                'error_count' => $results['error_count'],
                'errors' => $formattedErrors,
                'created_debts' => $results['created_debts']
            ], $statusCode);
        } catch (\Exception $e) {
            Log::error('Debt import failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi import dữ liệu. Vui lòng kiểm tra file và thử lại.',
                'details' => env('APP_DEBUG', false) ? $e->getTraceAsString() : null
            ], 500);
        }
    }

    /**
     * Get reference data for import (terms and fee types)
     */
    public function getReferenceData()
    {
        try {
            $terms = Term::select('id', 'term_name')
                ->orderBy('ordering', 'desc')
                ->limit(10)
                ->get();

            $feeTypes = \App\Models\Fee\FeeType::select('id', 'name')
                ->where('is_active', true)
                ->orderBy('display_order')
                ->get();

            return response()->json([
                'success' => true,
                'terms' => $terms,
                'fee_types' => $feeTypes
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting reference data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể lấy dữ liệu tham chiếu'
            ], 500);
        }
    }

    /**
     * Get refund list
     */
    public function refundList(Request $request)
    {
        try {
            $query = DebtRefund::with(['debt', 'user'])
                ->orderBy('processed_at', 'desc');

            // Apply filters
            if ($request->filled('user_code')) {
                $query->where('user_code', 'like', '%' . $request->user_code . '%');
            }

            if ($request->filled('status')) {
                $query->where('refund_status', $request->status);
            }

            if ($request->filled('date_from')) {
                $query->whereDate('processed_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('processed_at', '<=', $request->date_to);
            }

            $perPage = $request->input('per_page', 15);
            $refunds = $query->paginate($perPage);

            // Transform data để đảm bảo hiển thị đúng
            $refunds->getCollection()->transform(function ($refund) {
                $refund->processed_by = $refund->processed_by ?: 'system';
                $refund->method_label = $refund->method_label;
                return $refund;
            });

            return response()->json([
                'success' => true,
                'data' => $refunds
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting refund list: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể lấy danh sách hoàn tiền'
            ], 500);
        }
    }

    /**
     * Get refund detail
     */
    public function refundDetail($id)
    {
        try {
            $refund = DebtRefund::with(['debt', 'user', 'walletTransaction'])
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $refund
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting refund detail: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể lấy chi tiết hoàn tiền'
            ], 500);
        }
    }

    /**
     * Get refund statistics
     */
    public function refundStatistics(Request $request)
    {
        try {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');

            $statistics = $this->refundService->getRefundStatistics($startDate, $endDate);

            return response()->json([
                'success' => true,
                'data' => $statistics
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting refund statistics: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể lấy thống kê hoàn tiền'
            ], 500);
        }
    }

    /**
     * Show refund management page
     */
    public function refundIndex()
    {
        return view('admin_v1.fee.debt.refund.index');
    }
}
