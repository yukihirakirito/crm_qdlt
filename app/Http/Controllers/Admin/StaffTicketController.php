<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Support\SupportTicket;
use App\Models\Support\SupportReply;
use Illuminate\Support\Facades\Log;

class StaffTicketController extends Controller
{

    public const STATUS = [
        'open' => 'Mở',
        'in_progress' => 'Đang xử lý',
        'waiting_student' => 'Chờ sinh viên',
        'waiting_staff' => 'Chờ giảng viên',
        'resolved' => 'Đã giải quyết',
        'closed' => 'Đóng',
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Hiển thị danh sách ticket của sinh viên.
     */
    public function index(Request $request)
    {
        $query = SupportTicket::query();
        $allTickets = $query->get();
        $totalTickets = $allTickets->count();
        $processingTickets = $allTickets->whereNotIn('status', ['closed', 'resolved'])->count();
        $resolvedTickets = $allTickets->where('status', 'resolved')->count();
        $closedTickets = $allTickets->where('status', 'closed')->count();
        // Tìm kiếm
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('user_name', 'like', "%{$search}%")
                  ->orWhere('user_code', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        // Lấy danh sách, mới nhất trước
        $tickets = $query->orderByDesc('updated_at')->paginate(10);

        return view('admin_v1.student_helper.ticket.index', compact('tickets', 'totalTickets', 'processingTickets', 'closedTickets', 'resolvedTickets'));
    }

    /**
     * Xem chi tiết 1 ticket và danh sách phản hồi.
     */
    public function show($id)
    {
        $list_status = self::STATUS;
        $ticket = SupportTicket::with('replies')->findOrFail($id);

        // Đánh dấu là đã đọc (nếu trước đó có phản hồi mới)
        $ticket->update(['read_by_staff_at' => now()]);

        return view('admin_v1.student_helper.ticket.show', compact('ticket', 'list_status'));
    }

    /**
     * Gửi phản hồi cho sinh viên.
     */
    public function reply(Request $request)
    {
        try {
            $id = $request->input('ticket_id');
            $ticket = SupportTicket::findOrFail($id);

            $request->validate([
                'message' => 'required|string|max:2000',
            ]);

            // Tạo phản hồi
            $reply = new SupportReply();
            $reply->ticket_id = $ticket->id;
            $reply->user_code = Auth::user()->user_code;
            $reply->user_name = Auth::user()->full_name;
            $reply->user_type = 'staff';
            $reply->message = $request->message;
            $reply->is_internal = $request->boolean('is_internal') ?? false;
            $reply->save();

            // Cập nhật trạng thái ticket
            $ticket->update([
                'status' => 'answered',
                'hasUnreadRepliesForStudent' => true,
            ]);

            return redirect()
                ->route('admin.student_helper.ticket.show', $ticket->id)
                ->with('success', 'Phản hồi đã được gửi thành công!');
        } catch (\Exception $e) {
            Log::error($e);
            return redirect()
                ->back()
                ->with('error', 'Lỗi khi gửi phản hồi: ' . $e->getMessage());
        }
    }

    /**
     * Đóng ticket khi hoàn tất hỗ trợ.
     */
    public function changeStatus (Request $request)
    {
        try {
            $ticket = SupportTicket::findOrFail($request->input('ticket_id'));
    
            $ticket->update(['status' => $request->input('status')]);
    
            return redirect()
                ->route('admin.student_helper.ticket.show', $ticket->id)
                ->with('success', 'Trạng thái ticket đã được thay đổi.');
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect()
                ->back()
                ->with('error', 'Lỗi khi thay đổi trạng thái ticket: ' . $th->getMessage());
        }
    }
}
