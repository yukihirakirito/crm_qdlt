@extends('layouts.admin_v1.main')

@section('title', 'Danh sách yêu cầu hỗ trợ')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center me-3" style="width: 46px; height: 46px;">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold text-secondary small">Tổng yêu cầu</div>
                            <div class="fs-4 fw-bold text-dark">{{ $totalTickets ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-3 bg-warning-subtle text-warning d-flex align-items-center justify-content-center me-3" style="width: 46px; height: 46px;">
                            <i class="fas fa-spinner fa-spin"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold text-secondary small">Đang xử lý</div>
                            <div class="fs-4 fw-bold text-dark">{{ $processingTickets ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-3 bg-success-subtle text-success d-flex align-items-center justify-content-center me-3" style="width: 46px; height: 46px;">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold text-secondary small">Đã giải quyết</div>
                            <div class="fs-4 fw-bold text-dark">{{ $resolvedTickets ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-3 bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center me-3" style="width: 46px; height: 46px;">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold text-secondary small">Đã đóng</div>
                            <div class="fs-4 fw-bold text-dark">{{ $closedTickets ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Danh sách yêu cầu hỗ trợ</h5>
            <form class="d-flex" method="GET" action="{{ route('admin.student_helper.ticket') }}">
                <input type="text" class="form-control form-control-sm" name="search"
                       placeholder="Tìm kiếm theo tên, mã SV..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary btn-sm" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-nowrap">Mã</th>
                        <th class="text-nowrap text-center">Sinh viên</th>
                        <th class="text-nowrap">Chủ đề</th>
                        <th class="text-nowrap">Danh mục</th>
                        <th class="text-nowrap">Độ ưu tiên</th>
                        <th class="text-nowrap text-center">Giáo viên chủ nhiệm</th>
                        <th class="text-nowrap text-center">Trạng thái</th>
                        <th class="text-nowrap text-center">Cập nhật</th>
                        <th class="text-end text-nowrap">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td>
                                <div>
                                    @if($ticket->hasUnreadRepliesForStaff)
                                        <i class="fas fa-circle text-danger" title="Có phản hồi chưa đọc"></i>
                                    @endif
                                    <span class="font-weight-bold text-dark">#{{ $ticket->ticket_code }}</span>
                                </div>
                                @if($ticket->rating)
                                    <div class="d-flex align-items-center text-warning small">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="{{ $i <= $ticket->rating ? 'fas' : 'far' }} fa-star me-1"></i>
                                        @endfor
                                        <span class="ml-2 text-muted">
                                            {{ $ticket->comment ?: 'Đã đánh giá' }}
                                        </span>
                                    </div>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center me-2"
                                         style="width: 36px; height: 36px;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <div class="font-weight-bold">{{ $ticket->user_name }}</div>
                                        <div class="small text-muted">{{ $ticket->user_code }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="text-wrap" style="max-width: 250px;">
                                {{ $ticket->subject }}
                            </td>

                            <td>
                                {{ $ticket->categoryDisplay }}
                            </td>
                            <td>
                                {{ $ticket->priorityDisplay }}
                            </td>
                            <td>
                                @if($ticket->teacher)
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center me-2"
                                         style="width: 36px; height: 36px;">
                                        <i class="fas fa-user-tie"></i>
                                    </div>
                                    <div>
                                        <div class="font-weight-bold">{{ $ticket->teacher->fullname() }}</div>
                                        <div class="small text-muted">{{ $ticket->teacher->user_login }}</div>
                                    </div>
                                </div>
                                @else
                                <div class="text-center">
                                    <span class="text-secondary font-weight-bold">--</span>
                                </div>
                                @endif
                            </td>

                            <td class="text-center">
                                @if($ticket->status === 'resolved')
                                <span class="text-success font-weight-bold">Đã giải quyết</span>
                                @elseif($ticket->status === 'closed')
                                <span class="text-secondary font-weight-bold">Đã đóng</span>
                                @else
                                    <span class="text-warning font-weight-bold">Đang xử lý</span>
                                @endif
                            </td>

                            <td class="text-center small text-muted">
                                {{ $ticket->updated_at->diffForHumans() }}
                            </td>

                            <td class="text-end">
                                <a href="{{ route('admin.student_helper.ticket.show', $ticket->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i> Xem
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                Không có yêu cầu nào được tìm thấy
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tickets->hasPages())
            <div class="mt-3">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
