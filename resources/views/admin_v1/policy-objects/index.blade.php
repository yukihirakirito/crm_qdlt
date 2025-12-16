@extends('layouts.admin_v1.main')
@section('title', 'Quản lý đối tượng chính sách')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Quản lý đối tượng chính sách</span>
@endsection

@section('content')
<div class="kt-container kt-container--fluid kt-grid__item kt-grid__item--fluid">
    <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__head kt-portlet__head--lg">
            <div class="kt-portlet__head-label">
                <span class="kt-portlet__head-icon">
                    <i class="kt-font-brand flaticon2-line-chart"></i>
                </span>
                <h3 class="kt-portlet__head-title">
                    Danh sách đối tượng chính sách
                </h3>
            </div>
            <div class="kt-portlet__head-toolbar">
                <div class="kt-portlet__head-wrapper">
                    <div class="kt-portlet__head-actions">
                        <a href="{{ route('admin.policy-objects.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
                            <i class="la la-plus"></i>
                            Thêm mới
                        </a>
                        <button type="button" class="btn btn-info btn-elevate btn-icon-sm" data-toggle="modal" data-target="#importModal">
                            <i class="la la-upload"></i>
                            Import Excel
                        </button>
                        <a href="{{ route('admin.policy-objects.export.template') }}" class="btn btn-success btn-elevate btn-icon-sm">
                            <i class="la la-download"></i>
                            Tải template
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="kt-portlet__body">
            <!-- Search Form -->
            <form method="GET" class="kt-form kt-form--label-right kt-margin-t-20 kt-margin-b-10">
                <div class="row align-items-center">
                    <div class="col-xl-8 order-2 order-xl-1">
                        <div class="row align-items-center">
                            <div class="col-md-4 kt-margin-b-20-tablet-and-mobile">
                                <div class="kt-input-icon kt-input-icon--left">
                                    <input type="text" class="form-control" placeholder="Tìm kiếm..." name="search" value="{{ request('search') }}">
                                    <span class="kt-input-icon__icon kt-input-icon__icon--left">
                                        <span><i class="la la-search"></i></span>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4 kt-margin-b-20-tablet-and-mobile">
                                <select class="form-control" name="policy_type">
                                    <option value="">Tất cả loại chính sách</option>
                                    @foreach(\App\Models\PolicyObject::getPolicyTypes() as $key => $value)
                                        <option value="{{ $key }}" {{ request('policy_type') == $key ? 'selected' : '' }}>{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 kt-margin-b-20-tablet-and-mobile">
                                <input type="text" class="form-control" placeholder="Học kỳ" name="term_code" value="{{ request('term_code') }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 order-1 order-xl-2 kt-align-right">
                        <button type="submit" class="btn btn-primary btn-sm">Tìm kiếm</button>
                        <a href="{{ route('admin.policy-objects.index') }}" class="btn btn-clean btn-sm">Reset</a>
                    </div>
                </div>
            </form>

            <!-- Data Table -->
            <div class="kt-datatable kt-datatable--default kt-datatable--brand kt-datatable--loaded">
                <table class="table table-striped- table-bordered table-hover table-checkable">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã sinh viên</th>
                            <th>Họ tên</th>
                            <th>Loại chính sách</th>
                            <th>Hỗ trợ</th>
                            <th>GPA tối thiểu</th>
                            <th>Học kỳ</th>
                            <th>Năm học</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($policyObjects as $index => $item)
                        <tr>
                            <td>{{ $policyObjects->firstItem() + $index }}</td>
                            <td>{{ $item->student_code }}</td>
                            <td>{{ $item->student_name }}</td>
                            <td>{{ \App\Models\PolicyObject::getPolicyTypes()[$item->policy_type] ?? $item->policy_type }}</td>
                            <td>
                                @if($item->support_percentage)
                                    {{ $item->support_percentage }}%
                                @endif
                                @if($item->support_amount)
                                    {{ number_format($item->support_amount) }} VNĐ
                                @endif
                            </td>
                            <td>{{ $item->min_gpa ?? 'N/A' }}</td>
                            <td>{{ $item->term_code }}</td>
                            <td>{{ $item->academic_year }}</td>
                            <td>
                                <span class="kt-badge kt-badge--{{ $item->status == 1 ? 'success' : ($item->status == 2 ? 'warning' : ($item->status == 3 ? 'dark' : 'danger')) }} kt-badge--inline">
                                    {{ $item->status_text }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.policy-objects.show', $item) }}" class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Xem">
                                    <i class="la la-eye"></i>
                                </a>
                                <a href="{{ route('admin.policy-objects.edit', $item) }}" class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Sửa">
                                    <i class="la la-edit"></i>
                                </a>
                                <form action="{{ route('admin.policy-objects.destroy', $item) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Xóa">
                                        <i class="la la-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center">Không có dữ liệu</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="kt-pagination-wrapper">
                {{ $policyObjects->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">Import đối tượng chính sách</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.policy-objects.import') }}" method="post" enctype="multipart/form-data" id="import_form">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle"></i> Hướng dẫn:</h6>
                        <ul class="mb-0">
                            <li>File phải có định dạng Excel (.xlsx, .xls) hoặc CSV</li>
                            <li>Các trường bắt buộc: Mã sinh viên, Họ tên, Loại chính sách, Mã học kỳ, Năm học</li>
                            <li>Hệ thống sẽ kiểm tra trùng lặp theo: Mã sinh viên + Loại chính sách + Học kỳ</li>
                        </ul>
                    </div>
                    
                    <div class="form-group">
                        <label>File import</label><span class="kt-font-danger">*</span>
                        <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv" required>
                        <div class="mt-2">
                            <a href="{{ route('admin.policy-objects.export.template') }}" class="kt-link">
                                <i class="fa fa-download"></i> Tải file mẫu (.csv)
                            </a>
                        </div>
                    </div>

                    <!-- Kết quả import sẽ hiển thị ở đây -->
                    <div id="import_results" style="display: none;">
                        <hr>
                        <h6>Kết quả import:</h6>
                        <div id="import_summary"></div>
                        <div id="import_errors"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-info" id="btn_import">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    // Handle Import
    $('#import_form').on('submit', function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        var $btn = $('#btn_import');
        var $results = $('#import_results');
        var $summary = $('#import_summary');
        var $errors = $('#import_errors');
        
        $btn.prop('disabled', true).text('Đang import...');
        $results.hide();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $results.show();
                
                if (response.success) {
                    $summary.html(`
                        <div class="alert alert-success">
                            <strong>Import hoàn tất!</strong><br>
                            Thành công: ${response.results.success_count}<br>
                            Lỗi: ${response.results.error_count}<br>
                            Tổng xử lý: ${response.results.total_processed}
                        </div>
                    `);
                    
                    if (response.results.error_count > 0) {
                        var errorHtml = '<div class="alert alert-warning"><h6>Chi tiết lỗi:</h6><ul>';
                        response.results.errors.forEach(function(error) {
                            errorHtml += `<li><strong>Dòng:</strong> ${JSON.stringify(error.row_data)} - <strong>Lỗi:</strong> ${error.message}</li>`;
                        });
                        errorHtml += '</ul></div>';
                        $errors.html(errorHtml);
                    } else {
                        $errors.empty();
                        // Reload page after successful import
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    }
                } else {
                    $summary.html(`<div class="alert alert-danger">${response.message}</div>`);
                }
            },
            error: function(xhr) {
                $results.show();

                // Xử lý response 422 (validation error) với thông tin chi tiết
                if (xhr.status === 422 && xhr.responseJSON) {
                    var response = xhr.responseJSON;

                    if (response.results) {
                        // Hiển thị thông tin chi tiết về import
                        $summary.html(`
                            <div class="alert alert-danger">
                                <strong>Import thất bại!</strong><br>
                                ${response.message}<br>
                                Thành công: ${response.results.success_count}<br>
                                Lỗi: ${response.results.error_count}<br>
                                Tổng xử lý: ${response.results.total_processed}
                            </div>
                        `);

                        // Hiển thị chi tiết lỗi nếu có
                        if (response.results.errors && response.results.errors.length > 0) {
                            var errorHtml = '<div class="alert alert-warning"><h6>Chi tiết lỗi:</h6><ul>';
                            response.results.errors.forEach(function(error) {
                                errorHtml += `<li><strong>Dòng:</strong> ${JSON.stringify(error.row_data)} - <strong>Lỗi:</strong> ${error.message}</li>`;
                            });
                            errorHtml += '</ul></div>';
                            $errors.html(errorHtml);
                        }
                    } else {
                        $summary.html(`<div class="alert alert-danger">${response.message}</div>`);
                    }
                } else {
                    // Lỗi khác (500, network, etc.)
                    var errorMsg = 'Có lỗi xảy ra khi import';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    $summary.html(`<div class="alert alert-danger">${errorMsg}</div>`);
                }
            },
            complete: function() {
                $btn.prop('disabled', false).text('Import');
            }
        });
    });
</script>
@endsection
