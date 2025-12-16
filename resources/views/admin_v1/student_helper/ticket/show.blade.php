@extends('layouts.admin_v1.main')

@section('title', 'Chi tiết yêu cầu - CBNV')

@section('content')
<div class="container-fluid">
    <!-- Ticket Header -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h4 class="font-weight-bold mb-3 text-capitalize">{{ $ticket->subject }}</h4>

            <div class="row text-muted mb-3">
                <div class="col-md-6 col-lg-3 mb-2">
                    <div class="form-group">
                        <label for="">Mã yêu cầu</label>
                        <input type="text" class="form-control" value="{{ $ticket->ticket_code ?? '—' }}" readonly>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-2">
                    <div class="form-group">
                        <label for="">Sinh viên</label>
                        <input type="text" class="form-control" value="{{ $ticket->user_name }} ({{ $ticket->user_code }})" readonly>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-2">
                    <div class="form-group">
                        <label for="">Danh mục</label>
                        <input type="text" class="form-control" value="{{ $ticket->categoryDisplay ?? '—' }}" readonly>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-2">
                    <div class="form-group">
                        <label for="">Trạng thái</label>
                        @if($ticket->status !== 'closed' && $ticket->status !== 'resolved')
                            <form action="{{ route('admin.student_helper.ticket.change-status') }}" method="POST" class="d-flex align-items-center flex-wrap gap-2">
                            @csrf
                                <input type="hidden" name="ticket_id" value="{{ $ticket->id }}"> 
                                <div class="input-group">
                                    <select class="custom-select" name="status" id="status" aria-label="Trạng thái">
                                        @foreach($list_status as $key => $status)
                                            <option value="{{ $key }}" {{ $ticket->status === $key ? 'selected' : '' }}>
                                                {{ $status }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-primary" type="submit">Cập nhật</button>
                                </div>
                            </form>
                        @else
                            <div class="form-group">
                                <select class="form-control w-100" name="status" id="status" aria-label="Trạng thái" disabled>
                                    @foreach($list_status as $key => $status)
                                        <option value="{{ $key }}" {{ $ticket->status === $key ? 'selected' : '' }}>
                                            {{ $status }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-2">
                    <div class="form-group">
                        <label for="">Độ ưu tiên</label>
                        <input type="text" class="form-control" value="{{ ucfirst($ticket->priorityDisplay ?? 'Thấp') }}" readonly>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-2">
                    <div class="form-group">
                        <label for="">Giáo viên chủ nhiệm</label>
                        <input type="text" class="form-control" value="{{ $ticket->teacher_name ?? '—' }}" readonly>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-2">
                    <div class="form-group">
                        <label for="">Ngày tạo</label>
                        <input type="text" class="form-control" value="{{ $ticket->created_at->format('d/m/Y H:i') }}" readonly>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
            <div class="alert-text">{!! session('status')['messages'] !!}</div>
        </div>
    @endif

    <!-- Conversation -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0">Cuộc trò chuyện</h3>
                    <p class="text-muted mb-0">Tổng số phản hồi: {{ $ticket->replies->count() }}</p>
                </div>
                <a href="{{ route('admin.student_helper.ticket') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Quay lại
                </a>
            </div>
            <div class="d-flex flex-column gap-4">
                @foreach($ticket->replies as $reply)
                    @php
                        $isMine = Auth::user()->user_code === $reply->user_code;
                        $isStudent = $reply->user_type === 'student';
                    @endphp

                    <div class="d-flex {{ $isMine ? 'justify-content-end' : 'justify-content-start' }}">
                        <div class="d-flex {{ $isMine ? 'flex-row-reverse' : '' }} align-items-start gap-3" style="max-width: 600px;">

                            <!-- Avatar -->
                            <div class="flex-shrink-0 p-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;
                                    background-color: {{ $isStudent ? '#e0f2ff' : '#e6f8e0' }}">
                                    <i class="fas {{ $isStudent ? 'fa-user text-primary' : 'fa-user-tie text-success' }}"></i>
                                </div>
                            </div>

                            <!-- Message -->
                            <div class="d-flex flex-column {{ $isMine ? 'align-items-end text-end' : 'align-items-start text-start' }} w-100">
                                <div class="d-flex flex-wrap align-items-center gap-1 mb-1 {{ $isMine ? 'flex-row-reverse' : '' }}">
                                    <strong class="text-dark">{{ $reply->user_name }}</strong>

                                    <span class="badge rounded-pill {{ $isStudent ? 'text-primary' : 'text-success' }}">
                                        {{ ucfirst($reply->user_type) }}
                                    </span>

                                    @if($reply->is_internal)
                                        <span class="badge rounded-pill text-primary">Nội bộ</span>
                                    @endif

                                    <small class="text-muted">{{ $reply->created_at->diffForHumans() }}</small>
                                </div>

                                <div class="p-2 px-3 rounded-3 shadow-sm" 
                                    style="background-color: {{ $isMine ? '#e8f9e9' : '#f5f5f5' }}; max-width: 90%;">
                                    {!! nl2br(e($reply->message)) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Divider -->
            <hr class="my-4">

            <!-- Reply Form -->
            @if($ticket->status !== 'closed' && $ticket->status !== 'resolved')
            <form method="POST" action="{{ route('admin.student_helper.ticket.reply') }}">
                @csrf
                <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                <div class="mb-3">
                    <label for="message" class="form-label font-weight-bold mx-0">Trả lời sinh viên</label>
                    <textarea class="form-control" id="message" name="message" rows="4" placeholder="Nhập phản hồi của bạn..." required></textarea>
                </div>

                <div class="form-check mb-3 d-flex align-items-center">
                    <input class="form-check-input m-0" type="checkbox" name="is_internal" id="is_internal">
                    <label class="form-check-label ml-4" for="is_internal">
                        Gửi nội bộ (chỉ CBNV & GV thấy)
                    </label>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-paper-plane me-2"></i> Gửi phản hồi
                    </button>
                </div>
            </form>
            @else
                @if($ticket->rating)
                    <div class="mb-3">
                        <label for="message" class="form-label font-weight-bold mx-0">Góp ý từ sinh viên</label>
                        <textarea class="form-control" id="message" name="message" rows="2" disabled> {{ $ticket->rating_comment }}</textarea>
                    </div>
                @endif
                @if($ticket->status === 'closed')
                    <div class="alert alert-secondary">
                        Ticket đã đóng
                    </div>
                @elseif($ticket->status === 'resolved')
                    <div class="alert alert-success">
                        Ticket đã được giải quyết
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
