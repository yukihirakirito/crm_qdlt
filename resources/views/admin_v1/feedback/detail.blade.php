@extends('layouts.admin_v1.main')

@section('title', 'Chi tiết đánh giá')

@section('styles')
<style>
    .rating-star {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: #f1f1f1;
        color: #ccc;
        margin-right: 4px;
        font-size: 0.875rem;
    }
    .rating-star.active {
        background-color: #facc15;
        color: #fff;
    }
    .badge-soft-success {
        background-color: #d1fae5;
        color: #065f46;
        padding: 0.35em 0.65em;
        font-size: 0.75rem;
        border-radius: 0.5rem;
    }
    .badge-soft-warning {
        background-color: #fef3c7;
        color: #92400e;
        padding: 0.35em 0.65em;
        font-size: 0.75rem;
        border-radius: 0.5rem;
    }
    .badge-soft-danger {
        background-color: #fee2e2;
        color: #991b1b;
        padding: 0.35em 0.65em;
        font-size: 0.75rem;
        border-radius: 0.5rem;
    }
    .card {
        border-radius: 0.75rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .detail-badge {
        background-color: #f1f1f1;
        color: #333;
        padding: 8px 12px;
        font-size: 16px;
        border-radius: 6px;
        height: 28px;
    }
</style>
@endsection

@section('content')
<div class="container mt-4">
    <!-- Header -->
    <div class="card mb-4">
        <div class="card-body d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
            <div class="my-3 mb-sm-0">
                <h4 class="mb-1 font-weight-bold">Chi tiết đánh giá</h4>
                <small class="text-muted">Kết quả đánh giá giảng viên đã gửi</small>
            </div>
            <div class="d-flex align-items-center">
                <div class="d-flex align-items-center px-3 py-2 rounded {{ $evaluation->status === 'submitted' ? 'badge-success' : 'badge-warning' }} mr-3">
                    <i class="fas {{ $evaluation->status === 'submitted' ? 'fa-check-circle' : 'fa-clock' }} mr-1"></i>
                    <span class="ml-2">{{ $evaluation->status_label }}</span>
                </div>

                <a href="{{ route('admin.feedback.feedback_group_list', ['group_id' => $evaluation->class_id]) }}" class="btn btn-dark">
                    <i class="fas fa-arrow-left mr-1"></i> Quay lại
                </a>
            </div>
        </div>
    </div>

    <!-- Class Info -->
    <div class="card mb-4">
        <div class="card-header font-weight-bold">Thông tin lớp học</div>
        <div class="card-body p-0">
            <div class="row text-center">
                <div class="col-md-3 mt-4">
                    <i class="fas fa-book fa-lg text-primary mb-1"></i>
                    <p class="mb-1 text-muted">Môn học</p>
                    <p><strong>{{ $classInfo->psubject_name }}</strong></p>
                </div>
                <div class="col-md-3 mt-4">
                    <i class="fas fa-code fa-lg text-success mb-1"></i>
                    <p class="mb-1 text-muted">Mã môn</p>
                    <p><strong>{{ $classInfo->psubject_code }}</strong></p>
                </div>
                <div class="col-md-3 mt-4">
                    <i class="fas fa-chalkboard-teacher fa-lg text-dark mb-1"></i>
                    <p class="mb-1 text-muted">Giảng viên</p>
                    <p><strong>{{ $classInfo->teacherInfo->fullname }}</strong></p>
                </div>
                <div class="col-md-3 mt-4">
                    <i class="fas fa-star fa-lg text-warning mb-1"></i>
                    <p class="mb-1 text-muted">Điểm tổng</p>
                    <p><strong>{{ $evaluation->total_score }}/5.0</strong></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Evaluation Results -->
    @foreach($criteria as $category => $categoryItems)
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">{{ $categoryItems->first()->category_label }}</h5>
            <small class="text-muted">Kết quả đánh giá cho nhóm tiêu chí này</small>
        </div>
        <div class="card-body">
            @foreach($categoryItems as $criterion)
            @php
                $scores = is_array($evaluation->scores) ? $evaluation->scores : json_decode($evaluation->scores, true);
                $score = $scores[$criterion->id] ?? 0;
            @endphp
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center py-3 border-bottom">
                <div class="mb-2 mb-md-0">
                    <strong>{{ $criterion->name }}</strong>
                    @if($criterion->weight > 1)
                        <span class="badge badge-primary ml-2">Trọng số: {{ $criterion->weight }}</span>
                    @endif
                    @if($criterion->description)
                        <div class="text-muted small mt-1">{{ $criterion->description }}</div>
                    @endif
                </div>
                <div class="d-flex align-items-center">
                    <div class="d-flex mr-3">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="rating-star {{ $i <= $score ? 'active' : '' }}">
                                <i class="fas fa-star"></i>
                            </span>
                        @endfor
                    </div>
                    <strong class="mr-2">{{ $score }}/5</strong>
                    <span class="badge badge-soft-{{ $score >= 4 ? 'success' : ($score >= 3 ? 'warning' : 'danger') }}">
                        {{ $criterion->getScaleLabel($score) }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach

    <!-- Comments -->
    @if($evaluation->comment || $evaluation->suggestions)
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Nhận xét và đề xuất</h5>
            <small class="text-muted">Ý kiến của bạn về giảng viên</small>
        </div>
        <div class="card-body">
            @if($evaluation->comment)
            <div class="mb-4">
                <h6 class="text-muted">Nhận xét chung</h6>
                <p class="bg-light p-3 rounded">{{ $evaluation->comment }}</p>
            </div>
            @endif
            @if($evaluation->suggestions)
            <div>
                <h6 class="text-muted">Đề xuất cải thiện</h6>
                <p class="bg-light p-3 rounded">{{ $evaluation->suggestions }}</p>
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Evaluation Info -->
    <div class="card mb-4">
        <div class="card-header font-weight-bold">Thông tin đánh giá</div>
        <div class="card-body p-0">
            <div class="row text-center">
                <div class="col-md-4 mt-4">
                    <i class="fas fa-calendar text-primary mb-1"></i>
                    <p class="mb-1 text-muted">Thời gian gửi</p>
                    <p><strong>{{ $evaluation->submitted_at ? $evaluation->submitted_at->format('d/m/Y H:i') : 'Chưa gửi' }}</strong></p>
                </div>
                <div class="col-md-4 mt-4">
                    <i class="fas fa-user-secret text-success mb-1"></i>
                    <p class="mb-1 text-muted">Tính ẩn danh</p>
                    <p><strong>{{ $evaluation->is_anonymous ? 'Ẩn danh' : 'Công khai' }}</strong></p>
                </div>
                <div class="col-md-4 mt-4">
                    <i class="fas fa-chart-line text-dark mb-1"></i>
                    <p class="mb-1 text-muted">Điểm trung bình</p>
                    <p><strong>{{ $evaluation->total_score }}/5.0</strong></p>
                </div>
            </div>
            <div class="alert alert-info mt-3 small">
                <i class="fas fa-info-circle mr-2"></i>
                <ul class="mb-0 pl-3">
                    <li>Đánh giá này đã được gửi và không thể chỉnh sửa</li>
                    <li>Thông tin của bạn được bảo mật theo chính sách của nhà trường</li>
                    <li>Kết quả đánh giá sẽ được sử dụng để cải thiện chất lượng giảng dạy</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
