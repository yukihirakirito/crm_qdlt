@extends('layouts.admin_v1.main')
@section('title', 'Quản lý đánh giá sinh viên')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Danh sách đánh giá sinh viên</span>
@endsection

@section('content')
    <section id="content">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="kt-portlet kt-portlet--height-fluid">
                    <div class="kt-portlet__body">
                        <div class="kt-widget24">
                            <div class="kt-widget24__details">
                                <div class="kt-widget24__info">
                                    <h4 class="kt-widget24__title">Tổng số đánh giá</h4>
                                    <span class="kt-widget24__desc">Tất cả đánh giá</span>
                                </div>
                                <span class="kt-widget24__stats kt-font-brand">{{ $statistics['total_evaluations'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="kt-portlet kt-portlet--height-fluid">
                    <div class="kt-portlet__body">
                        <div class="kt-widget24">
                            <div class="kt-widget24__details">
                                <div class="kt-widget24__info">
                                    <h4 class="kt-widget24__title">Đã hoàn thành</h4>
                                    <span class="kt-widget24__desc">Giảng viên đã đánh giá sinh viên</span>
                                </div>
                                <span class="kt-widget24__stats kt-font-success">{{ $statistics['completed_evaluations'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="kt-portlet kt-portlet--height-fluid">
                    <div class="kt-portlet__body">
                        <div class="kt-widget24">
                            <div class="kt-widget24__details">
                                <div class="kt-widget24__info">
                                    <h4 class="kt-widget24__title">Chưa hoàn thành</h4>
                                    <span class="kt-widget24__desc">Giảng viên đang hoàn thành đánh giá</span>
                                </div>
                                <span class="kt-widget24__stats kt-font-warning">{{ $statistics['pending_evaluations'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="kt-portlet kt-portlet--height-fluid">
                    <div class="kt-portlet__body">
                        <div class="kt-widget24">
                            <div class="kt-widget24__details">
                                <div class="kt-widget24__info">
                                    <h4 class="kt-widget24__title">Tỷ lệ hoàn thành</h4>
                                    <span class="kt-widget24__desc">Phần trăm</span>
                                </div>
                                <span class="kt-widget24__stats kt-font-info">{{ $statistics['completion_rate'] ?? 0 }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">Bộ lọc tìm kiếm</h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <form id="filterForm" class="kt-form kt-form--label-right">
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label for="inputSemester">Học kỳ</label>
                            <select class="form-control" id="inputSemester" name="inputSemester">
                                <option value="">-- Chọn học kỳ --</option>
                                @foreach($terms as $term)
                                    <option value="{{ $term->id }}">{{ $term->term_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="inputTeacher">Mã giảng viên</label>
                            <input type="text" class="form-control" id="inputTeacher" name="inputTeacher" placeholder="Nhập mã giảng viên">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="inputDepartment">Bộ môn</label>
                            <select class="form-control" id="inputDepartment" name="inputDepartment">
                                <option value="">-- Chọn bộ môn --</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}">
                                        {{ $department->department_name }} ({{ $department->education_system }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="inputOverallRating">Xếp loại</label>
                            <select class="form-control" id="inputOverallRating" name="inputOverallRating">
                                <option value="">-- Chọn xếp loại --</option>
                                @foreach($rating_options as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="inputEvaluationDateFrom">Từ ngày</label>
                            <input type="date" class="form-control" id="inputEvaluationDateFrom" name="inputEvaluationDateFrom">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="inputEvaluationDateTo">Đến ngày</label>
                            <input type="date" class="form-control" id="inputEvaluationDateTo" name="inputEvaluationDateTo">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="inputMinScore">Điểm tối thiểu</label>
                            <input type="number" class="form-control" id="inputMinScore" name="inputMinScore" min="0" max="5" step="0.1" placeholder="0.0">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="inputMaxScore">Điểm tối đa</label>
                            <input type="number" class="form-control" id="inputMaxScore" name="inputMaxScore" min="0" max="5" step="0.1" placeholder="5.0">
                        </div>
                        <div class="form-group col-md-3">
                            <button type="button" class="btn btn-primary submit-filter mr-2 w-100">
                                <i class="fa fa-search"></i> Tìm kiếm
                            </button>
                        </div>
                        <div class="form-group col-md-3">
                            <button type="button" class="btn btn-secondary reset-filter mr-2 w-100">
                                <i class="fa fa-refresh"></i> Đặt lại
                            </button>
                        </div>
                        <div class="form-group col-md-3">
                            <button type="button" class="btn btn-success export-data w-100">
                                <i class="fa fa-download"></i> Xuất Excel
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table -->
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">Kết quả đánh giá sinh viên từ giảng viên</h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <table class="table table-striped table-bordered table-hover" id="student_evaluation_table">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all"></th>
                            <th>Mã SV</th>
                            <th>Tên sinh viên</th>
                            <th>Lớp</th>
                            <th>Môn học</th>
                            <th>Giảng viên</th>
                            <th>Ngày đánh giá</th>
                            <th>Điểm TB</th>
                            <th>Xếp loại</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </section>

    <!-- Detail Modal -->
    <div class="modal fade" id="evaluationDetailModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chi tiết đánh giá sinh viên</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="evaluationDetailContent">
                    <!-- Content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        let studentEvaluationTable;

        $(document).ready(function() {
            // Initialize DataTable
            studentEvaluationTable = $("#student_evaluation_table").DataTable({
                processing: true,
                serverSide: true,
                searchDelay: 150,
                searching: false,
                lengthChange: true,
                pageLength: 25,
                ajax: {
                    url: '{{ route('admin.check_feedback_block.datatable_student_evaluations') }}',
                    type: "GET",
                    data: function(data) {
                        data.inputSemester = $('#inputSemester').val();
                        data.inputTeacher = $('#inputTeacher').val();
                        data.inputDepartment = $('#inputDepartment').val();
                        data.inputOverallRating = $('#inputOverallRating').val();
                        data.inputIsPublished = $('#inputIsPublished').val();
                        data.inputEvaluationDateFrom = $('#inputEvaluationDateFrom').val();
                        data.inputEvaluationDateTo = $('#inputEvaluationDateTo').val();
                        data.inputMinScore = $('#inputMinScore').val();
                        data.inputMaxScore = $('#inputMaxScore').val();
                    }
                },
                columns: [
                    {
                        data: 'id',
                        name: 'id',
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            return '<input type="checkbox" class="row-checkbox" value="' + data + '">';
                        }
                    },
                    { data: 'student_code', name: 'student_code' },
                    { data: 'student_full_name', name: 'student_full_name' },
                    { data: 'group_name', name: 'group_name' },
                    {
                        data: 'subject_code',
                        name: 'subject_code',
                        render: function(data, type, row) {
                            return data + '<br><small class="text-muted">' + row.subject_name + '</small>';
                        }
                    },
                    { data: 'teacher_full_name', name: 'teacher_full_name' },
                    { data: 'evaluation_date', name: 'evaluation_date' },
                    { data: 'overall_score', name: 'overall_score' },
                    { data: 'overall_rating', name: 'overall_rating' },
                    { data: 'status', name: 'status' },
                    {
                        data: 'id',
                        name: 'actions',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            let actions = '<div class="btn-group" role="group">';
                            actions += '<button type="button" class="btn btn-sm btn-info view-detail" data-id="' + data + '" title="Xem chi tiết"><i class="fa fa-eye"></i></button>';

                            // if (!row.is_published) {
                            //     actions += '<button type="button" class="btn btn-sm btn-success publish-evaluation" data-id="' + data + '" title="Công bố"><i class="fa fa-check"></i></button>';
                            // } else {
                            //     actions += '<button type="button" class="btn btn-sm btn-warning unpublish-evaluation" data-id="' + data + '" title="Hủy công bố"><i class="fa fa-times"></i></button>';
                            // }

                            actions += '</div>';
                            return actions;
                        }
                    }
                ],
                order: [[7, 'desc']], // Order by evaluation_date desc
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Vietnamese.json"
                }
            });

            // Filter events
            $('.submit-filter').click(function(e) {
                e.preventDefault();
                studentEvaluationTable.ajax.reload();
            });

            $('.reset-filter').click(function(e) {
                e.preventDefault();
                $('#filterForm')[0].reset();
                studentEvaluationTable.ajax.reload();
            });

            // Export functionality
            $('.export-data').click(function(e) {
                e.preventDefault();
                let params = new URLSearchParams();

                // Add filter parameters
                if ($('#inputSemester').val()) params.append('inputSemester', $('#inputSemester').val());
                if ($('#inputTeacher').val()) params.append('inputTeacher', $('#inputTeacher').val());
                if ($('#inputDepartment').val()) params.append('inputDepartment', $('#inputDepartment').val());
                if ($('#inputOverallRating').val()) params.append('inputOverallRating', $('#inputOverallRating').val());
                if ($('#inputIsPublished').val()) params.append('inputIsPublished', $('#inputIsPublished').val());
                if ($('#inputEvaluationDateFrom').val()) params.append('inputEvaluationDateFrom', $('#inputEvaluationDateFrom').val());
                if ($('#inputEvaluationDateTo').val()) params.append('inputEvaluationDateTo', $('#inputEvaluationDateTo').val());
                if ($('#inputMinScore').val()) params.append('inputMinScore', $('#inputMinScore').val());
                if ($('#inputMaxScore').val()) params.append('inputMaxScore', $('#inputMaxScore').val());

                window.location.href = '{{ route('admin.check_feedback_block.export_student_evaluations') }}?' + params.toString();
            });

            // Select all checkbox
            $('#select-all').change(function() {
                $('.row-checkbox').prop('checked', this.checked);
            });

            // Individual checkbox change
            $(document).on('change', '.row-checkbox', function() {
                if (!this.checked) {
                    $('#select-all').prop('checked', false);
                } else {
                    let allChecked = $('.row-checkbox:checked').length === $('.row-checkbox').length;
                    $('#select-all').prop('checked', allChecked);
                }
            });

            // Bulk actions
            $('.bulk-publish').click(function(e) {
                e.preventDefault();
                bulkUpdateStatus(true, null, 'Công bố hàng loạt');
            });

            $('.bulk-unpublish').click(function(e) {
                e.preventDefault();
                bulkUpdateStatus(false, null, 'Hủy công bố hàng loạt');
            });

            $('.bulk-finalize').click(function(e) {
                e.preventDefault();
                bulkUpdateStatus(null, true, 'Hoàn thành hàng loạt');
            });

            // Individual actions
            $(document).on('click', '.view-detail', function() {
                let id = $(this).data('id');
                viewEvaluationDetail(id);
            });

            $(document).on('click', '.publish-evaluation', function() {
                let id = $(this).data('id');
                updateEvaluationStatus(id, null, true, 'Công bố đánh giá');
            });

            $(document).on('click', '.unpublish-evaluation', function() {
                let id = $(this).data('id');
                updateEvaluationStatus(id, null, false, 'Hủy công bố đánh giá');
            });
        });

        // Functions
        function getSelectedIds() {
            let ids = [];
            $('.row-checkbox:checked').each(function() {
                ids.push($(this).val());
            });
            return ids;
        }

        function bulkUpdateStatus(isPublished, isFinal, actionName) {
            let ids = getSelectedIds();
            if (ids.length === 0) {
                alert('Vui lòng chọn ít nhất một đánh giá');
                return;
            }

            if (confirm('Bạn có chắc chắn muốn ' + actionName.toLowerCase() + ' cho ' + ids.length + ' đánh giá đã chọn?')) {
                $.ajax({
                    url: '{{ route('admin.check_feedback_block.bulk_update_status') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ids: ids,
                        is_published: isPublished,
                        is_final: isFinal
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            studentEvaluationTable.ajax.reload();
                            $('#select-all').prop('checked', false);
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function() {
                        alert('Có lỗi xảy ra khi xử lý yêu cầu');
                    }
                });
            }
        }

        function updateEvaluationStatus(id, isFinal, isPublished, actionName) {
            if (confirm('Bạn có chắc chắn muốn ' + actionName.toLowerCase() + ' cho ' + id + ' đánh giá đã chọn?')) {
                $.ajax({
                    url: '{{ route('admin.check_feedback_block.update_status') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        is_final: isFinal,
                        is_published: isPublished
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            studentEvaluationTable.ajax.reload();
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function() {
                        alert('Có lỗi xảy ra khi xử lý yêu cầu');
                    }
                });
            }
        }

        function viewEvaluationDetail(id) {
            $('#evaluationDetailContent').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Đang tải...</div>');
            $('#evaluationDetailModal').modal('show');

            $.ajax({
                url: '{{ route('admin.check_feedback_block.evaluation_detail', '') }}/' + id,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        let evaluation = response.data;
                        let html = generateEvaluationDetailHTML(evaluation);
                        $('#evaluationDetailContent').html(html);
                    } else {
                        $('#evaluationDetailContent').html('<div class="alert alert-danger">' + response.message + '</div>');
                    }
                },
                error: function() {
                    $('#evaluationDetailContent').html('<div class="alert alert-danger">Có lỗi xảy ra khi tải chi tiết đánh giá</div>');
                }
            });
        }

        function generateEvaluationDetailHTML(evaluation) {
            let criteriaLabels = {
                'academic_performance': 'Kết quả học tập',
                'class_participation': 'Tham gia lớp học',
                'assignment_quality': 'Chất lượng bài tập',
                'teamwork_skills': 'Kỹ năng làm việc nhóm',
                'communication_skills': 'Kỹ năng giao tiếp',
                'attitude_behavior': 'Thái độ và hành vi',
                'punctuality': 'Tính đúng giờ',
                'creativity': 'Tính sáng tạo',
                'problem_solving': 'Giải quyết vấn đề',
                'improvement_progress': 'Tiến bộ cải thiện'
            };

            let html = `
                <div class="container-fluid">
                    <!-- Header Info Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-graduate fa-2x text-primary mb-2"></i>
                                    <h6 class="card-title">Sinh viên</h6>
                                    <p class="mb-1"><strong>${evaluation.student ? evaluation.student.user_code : 'N/A'}</strong></p>
                                    <p class="mb-0 text-muted">${evaluation.student ? (evaluation.student.user_surname + ' ' + evaluation.student.user_middlename + ' ' + evaluation.student.user_givenname).trim() : 'N/A'}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-info">
                                <div class="card-body text-center">
                                    <i class="fas fa-book fa-2x text-info mb-2"></i>
                                    <h6 class="card-title">Môn học</h6>
                                    <p class="mb-1"><strong>${evaluation.subject_code || 'N/A'}</strong></p>
                                    <p class="mb-0 text-muted">${evaluation.subject_name || 'N/A'}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-warning">
                                <div class="card-body text-center">
                                    <i class="fas fa-star fa-2x text-warning mb-2"></i>
                                    <h6 class="card-title">Điểm số</h6>
                                    <p class="mb-1"><strong class="h4 text-warning">${evaluation.overall_score ? parseFloat(evaluation.overall_score).toFixed(1) : 'N/A'}</strong></p>
                                    <p class="mb-0">${evaluation.overall_rating_vn || 'N/A'}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-success">
                                <div class="card-body text-center">
                                    <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                    <h6 class="card-title">Trạng thái</h6>
                                    <p class="mb-1">${evaluation.is_published && evaluation.is_final ? '<span class="badge badge-success">Đã hoàn thành</span>' : evaluation.is_final ? '<span class="badge badge-warning">Chờ công bố</span>' : '<span class="badge badge-secondary">Đang đánh giá</span>'}</p>
                                    <p class="mb-0 text-muted">${evaluation.evaluation_date ? new Date(evaluation.evaluation_date).toLocaleDateString('vi-VN') : 'N/A'}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-info-circle text-primary"></i> Thông tin chi tiết</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-borderless">
                                        <tr><td class="text-muted">Lớp học:</td><td><strong>${evaluation.group_name || 'N/A'}</strong></td></tr>
                                        <tr><td class="text-muted">Giảng viên:</td><td><strong>${evaluation.teacher ? (evaluation.teacher.user_surname + ' ' + evaluation.teacher.user_middlename + ' ' + evaluation.teacher.user_givenname).trim() : 'N/A'}</strong></td></tr>
                                        <tr><td class="text-muted">Bộ môn:</td><td><strong>${evaluation.subject && evaluation.subject.department ? evaluation.subject.department.department_name : 'N/A'}</strong></td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-chart-bar text-success"></i> Biểu đồ điểm số</h6>
                                </div>
                                <div class="card-body">
                                    <div class="progress-stacked" style="height: 20px;">`;
                                        // Calculate average for progress bar
                                        let scores = Object.keys(criteriaLabels).map(key => evaluation[key] || 0);
                                        let validScores = scores.filter(score => score > 0);
                                        let avgScore = validScores.length > 0 ? (validScores.reduce((a, b) => a + b, 0) / validScores.length) : 0;
                                        let percentage = (avgScore / 5) * 100;

                                        html += `
                                        <div class="progress-bar bg-success" style="width: ${percentage}%"></div>
                                    </div>
                                    <div class="text-center mt-2">
                                        <small class="text-muted">Điểm trung bình: <strong>${avgScore.toFixed(1)}/5</strong></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Evaluation Criteria -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="fas fa-list-check text-info"></i> Chi tiết điểm đánh giá</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">`;
                                Object.keys(criteriaLabels).forEach(function(key) {
                                    let score = evaluation[key];
                                    let colorClass = '';
                                    let bgClass = '';
                                    if (score == 5) {
                                        colorClass = 'text-success';
                                        bgClass = 'bg-success';
                                    } else if (score >= 4) {
                                        colorClass = 'text-primary';
                                        bgClass = 'bg-primary';
                                    } else if (score >= 2) {
                                        colorClass = 'text-warning';
                                        bgClass = 'bg-warning';
                                    } else {
                                        colorClass = 'text-danger';
                                        bgClass = 'bg-danger';
                                    }

                                    html += `
                                        <div class="col-md-6 mb-3">
                                            <div class="d-flex justify-content-between align-items-center p-2 border rounded">
                                                <span class="fw-medium">${criteriaLabels[key]}:</span>
                                                <div class="d-flex align-items-center">
                                                    <span class="badge ${bgClass} me-2">${score || 'N/A'}</span>
                                                    <div class="progress" style="width: 60px; height: 8px;">
                                                        <div class="progress-bar ${bgClass}" style="width: ${score ? (score/5)*100 : 0}%"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>`;
                                });

                                html += `
                            </div>
                        </div>
                    </div>

                    <!-- Comments Section -->
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 border-success">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0"><i class="fas fa-thumbs-up"></i> Điểm mạnh</h6>
                                </div>
                                <div class="card-body">
                                    <p class="card-text">${evaluation.strengths || 'Chưa có thông tin'}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 border-warning">
                                <div class="card-header bg-warning text-dark">
                                    <h6 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Điểm yếu</h6>
                                </div>
                                <div class="card-body">
                                    <p class="card-text">${evaluation.weaknesses || 'Chưa có thông tin'}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 border-info">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0"><i class="fas fa-lightbulb"></i> Khuyến nghị</h6>
                                </div>
                                <div class="card-body">
                                    <p class="card-text">${evaluation.recommendations || 'Chưa có thông tin'}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- General Comments -->
                    <div class="card">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="fas fa-comment-dots text-primary"></i> Nhận xét chung</h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">${evaluation.general_comments || 'Chưa có nhận xét'}</p>
                        </div>
                    </div>
                </div>`;

            return html;
        }
    </script>
@endsection

@section('css')
    <style>
        .dataTable {
            font-size: 13px !important;
        }

        .kt-widget24 {
            padding: 1rem;
        }

        .kt-widget24__stats {
            font-size: 2rem;
            font-weight: bold;
        }

        .badge {
            font-size: 0.75rem;
        }

        .btn-group .btn {
            margin-right: 2px;
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .modal-xl {
            max-width: 95%;
        }

        .text-success { color: #28a745 !important; }
        .text-primary { color: #007bff !important; }
        .text-warning { color: #ffc107 !important; }
        .text-danger { color: #dc3545 !important; }

        .form-group label {
            font-weight: 600;
            color: #495057;
        }

        .kt-portlet__head-title {
            font-weight: 600;
        }

        /* Modal detail styles */
        #evaluationDetailModal .card {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        #evaluationDetailModal .card-header {
            border-radius: 8px 8px 0 0;
            font-weight: 600;
        }

        #evaluationDetailModal .progress {
            border-radius: 10px;
        }

        #evaluationDetailModal .progress-bar {
            border-radius: 10px;
        }

        #evaluationDetailModal .fw-medium {
            font-weight: 500;
        }

        #evaluationDetailModal .border-primary {
            border-color: #007bff !important;
        }

        #evaluationDetailModal .border-info {
            border-color: #17a2b8 !important;
        }

        #evaluationDetailModal .border-warning {
            border-color: #ffc107 !important;
        }

        #evaluationDetailModal .border-success {
            border-color: #28a745 !important;
        }

        #evaluationDetailModal .card-body {
            padding: 1.25rem;
        }

        #evaluationDetailModal .table-borderless td {
            border: none;
            padding: 0.5rem 0;
        }

        #evaluationDetailModal .progress-stacked {
            background-color: #e9ecef;
            border-radius: 10px;
        }
    </style>
@endsection
