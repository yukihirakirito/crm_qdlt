@extends('layouts.admin_v1.main')
@section('title', 'Quản lý đánh giá của sinh viên')
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="kt-portlet kt-portlet--mobile component_datatable">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label row" style="width: 100%">
                        <h3 class="kt-portlet__head-title col">
                            Danh sách phiếu khảo sát của sinh viên
                        </h3>
                        <div class="float-right">
                            <a
                                type="button"
                                class="btn btn-outline-secondary mr-2 d-flex"
                                id="btnBack"
                                title="Quay lại"
                                style="min-width: 100px;"
                                href="{{ route('admin.feedback') }}"
                            >
                                <i class="fa-solid fa-arrow-left text-dark"></i>
                                <span class="font-weight-bold text-dark">Quay lại</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="kt-portlet__body">
                    <!-- Class Information -->
                    <div class="mb-4">
                        <h3 class="h5 font-weight-bold text-dark mb-4">Thông tin lớp học</h3>

                        <div class="row g-4">
                            <!-- Tên lớp -->
                            <div class="col-12 col-sm-6 d-flex align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="rounded bg-opacity-25 d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;">
                                        <i class="fas fa-users text-warning"></i>
                                    </div>
                                    <div>
                                        <p class="small text-muted mb-0">Tên lớp</p>
                                        <p class="mb-0 font-weight-bold">{{ $group->group_name }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Môn học -->
                            <div class="col-12 col-sm-6 d-flex align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="rounded bg-opacity-25 d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;">
                                        <i class="fas fa-book text-primary"></i>
                                    </div>
                                    <div>
                                        <p class="small text-muted mb-0">Môn học</p>
                                        <p class="mb-0 font-weight-bold">{{ $group->psubject_name }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Mã môn -->
                            <div class="col-12 col-sm-6 d-flex align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="rounded bg-opacity-25 d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;">
                                        <i class="fas fa-code text-success"></i>
                                    </div>
                                    <div>
                                        <p class="small text-muted mb-0">Mã môn</p>
                                        <p class="mb-0 font-weight-bold">{{ $group->psubject_code }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Giảng viên -->
                            <div class="col-12 col-sm-6 d-flex align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="rounded bg-purple bg-opacity-25 d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;">
                                        <i class="fas fa-chalkboard-teacher text-purple"></i>
                                    </div>
                                    <div>
                                        <p class="small text-muted mb-0">Giảng viên</p>
                                        <p class="mb-0 font-weight-bold">{{ $group->teacherInfo->fullname }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <h3 class="h5 font-weight-bold text-dark mb-4">Danh sách phiếu khảo sát</h3>
                        <table id="surveyTable" class="table table-striped" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Mã sinh viên</th>
                                    <th>Họ và tên</th>
                                    <th>Nhận xét</th>
                                    <th>Đề xuất</th>
                                    <th>Ngày tạo</th>
                                    <th class="text-center">Điểm TB</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                                @if($data->isEmpty())
                                    <tr>
                                        <td colspan="9" class="text-center">Chưa có dữ liệu đánh giá của sinh viên</td>
                                    </tr>
                                @else
                                    @foreach($data as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            <span>{{ $item->student->user_code }}</span><br>
                                        </td>
                                        <td>
                                            <span>{{ $item->student->fullname }}</span><br>
                                        </td>
                                        <td>{{ $item->comment }}</td>   
                                        <td>{{ $item->suggestions }}</td>
                                        <td>{{ $item->created_at }}</td>
                                        <td class="text-center">
                                            @if($item->total_score >= 4)
                                                <span class="badge badge-success p-2">{{ $item->total_score }}</span>
                                            @elseif($item->total_score >= 2)
                                                <span class="badge badge-warning p-2">{{ $item->total_score }}</span>
                                            @else
                                                <span class="badge badge-danger p-2">{{ $item->total_score }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.feedback.detail', $item->id) }}" class="btn btn-primary btn-sm">
                                                Xem chi tiết
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="filterModal" tabindex="-1" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class=" modal-lg modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Bộ lọc</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="user_open">Giảng viên</label>
                                    <select name="user_open" data-type="user_open" id="user_open" class="form-control">
                                        <option value="-1">Vui lòng chọn tài khoản</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="user_plan">Bộ môn</label>
                                    <select name="user_plan" data-type="user_plan" id="user_plan" class="form-control">
                                        <option value="-1">Vui lòng chọn bộ môn</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="block_id">Lớp học</label>
                                    <select name="block_id" data-type="block_id" id="block_id" class="form-control">
                                        <option value="-1">Vui lòng chọn lớp học</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="status_feedback">Phân loại</label>
                                    <select name="status_feedback" data-type="status_feedback" id="status_feedback" class="form-control">
                                        <option value="-1">Tất cả</option>
                                        <option value="1">Điểm trung bình >= 3</option>
                                        <option value="2">Điểm trung bình < 3</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection 

@section('js')
<script>
    $('#term_id').select2({
        'placeholder': 'Chọn học kỳ',
        'width': '100%',
    });

    $('#department_id').select2({
        'placeholder': 'Chọn bộ môn',
        'width': '100%',
    });

    $('#list_term_id').select2({
        'placeholder': 'Chọn học kỳ',
        'width': '100%',
    });

    $('#list_deparment_id').select2({
        'placeholder': 'Chọn bộ môn',
        'width': '100%',
    });
    $('#list_deparment_id').val([]).trigger('change');

    $('#list_teacher').select2({
        'placeholder': 'Chọn giáo viên',
        'width': '100%',
    });

    $(document).ready(function() {
        $("#search_data").click(function() {
            let _url = "{{ route('admin.feedback') }}";
            let _data = {
                "term_id": $("#term_id").val(),
                "department_id": $("#department_id").val(),
                "keyword": $("#keyword").val(),
            };
            window.location.href = _url + "?" + $.param(_data);
        });

        $(document).on('click', '#btnClearFilter', function() {
            $("#term_id").val('');
            $("#department_id").val('');
            $("#keyword").val('');
            window.location.href = "{{ route('admin.feedback') }}";
        });

        $(document).on('click', '#btnCreateFeedback', function() {
            window.open("{{ route('admin.feedback.create') }}").focus();
        });

        // xuất báo cáo
        $('.btn-export').click(function (e) {
            // Thêm biến cải tiến (vanpt34)
            let listDeparmentId = $("#list_deparment_id").val(); // Lấy giá trị của các input
            let listTermId = $("#list_term_id").val();
            let listTeacherId = $("#list_teacher").val();

            e.preventDefault();

            // Hàm để chuyển mảng thành query string dạng `&key=value&key=value`
            function buildQueryParams(key, values) {
                if (!values || values.length === 0) return '';
                return values.map(value => `${key}=${encodeURIComponent(value)}`).join('&');
            }

            // Tạo các query string
            let departmentQuery = buildQueryParams('list_deparment_id[]', listDeparmentId);
            let termQuery = buildQueryParams('list_term_id[]', listTermId);
            let teacherQuery = buildQueryParams('list_teacher[]', listTeacherId);

            // Tạo URL với các tham số
            let url = `{{route('admin.feedback.export')}}?${departmentQuery}&${termQuery}&${teacherQuery}`;

            // Mở URL trong tab mới
            window.open(url).focus();
        });
    });
</script>
@endsection
@section('css')
    <style>
        #filterModal .modal-lg{
            max-width: 1200px !important;
        }

        .img-svg-custom span{
            /* filter: invert(66%) sepia(51%) saturate(2878%) hue-rotate(197deg) brightness(104%) contrast(97%); */
            display: block;
            min-width: 20px;
            min-height: 20px;
            background-repeat: no-repeat;
            background-position: center;
        }
        .img-svg-custom button:hover > span{
            filter: brightness(0) invert(1);
        }
        
        #filterModal .noUi-pips-horizontal{
            height: auto;
        }
    </style>
@endsection