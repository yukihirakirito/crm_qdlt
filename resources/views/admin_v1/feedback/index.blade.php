@extends('layouts.admin_v1.main')
@section('title', 'Quản lý đánh giá của sinh viên')
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__body">
                    <form>
                        <div class="form-row">
                            <div class="form-group col-md-3">
                                <label for="inputTeacher">Tìm kiếm theo từ khoá</label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="keyword" 
                                    name="keyword" 
                                    placeholder="Tìm kiếm theo tên lớp, mã môn học, mã giảng viên..." 
                                    style="height: 38px;" 
                                    value="{{ Request::get('keyword') }}"
                                >
                            </div>
                            <div class="form-group col-md-3">
                                <label for="inputTerm">Học kỳ</label>
                                <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                                    <option value="">Tất cả các kỳ</option>
                                    @foreach($terms as $k => $term)
                                        <option 
                                            value="{{$term->id}}" 
                                            {{ Request::get('term_id') == $term->id ? 'selected' : ''}}
                                        >{{$term->term_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="inputType"  data-toggle="kt-tooltip" title="" data-html="true"
                                data-original-title="<b>Lưu ý: </b>Giữ Ctrl và chọn các bộ môn để chọn nhiều bộ môn.">
                                    Bộ môn <i class="fa fa-question-circle"></i>
                                </label>
                                
                                <select name="department_id[]" data-type="department_id" id="department_id" class="form-control">
                                    <option value="">Tất cả</option>
                                    @foreach($departments as $k => $department)
                                        <option 
                                            value="{{$department->id}}" 
                                            {{ Request::get('department_id') == $department->id ? 'selected' : ''}}
                                        >{{$department->department_name}} ({{ $department->education_system }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3 align-self-end">
                                <button type="button" class="btn btn-primary w-100" style="height: 38px;" id="search_data">Tìm kiếm</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="kt-portlet kt-portlet--mobile component_datatable">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label row" style="width: 100%">
                        <h3 class="kt-portlet__head-title col">
                            Thu thập kết quả khảo sát từ sinh viên
                        </h3>
                        <div class="d-flex float-right img-svg-custom">
                            <button
                                type="button"
                                class="btn btn-outline-primary mr-2"
                                id="btnClearFilter"
                                title="Xóa bộ lọc">
                                <i class="fa-solid fa-filter-circle-xmark"></i>
                            </button>
                            <button type="button" class="btn btn-outline-primary w-100 open-model-export" 
                                style="height: 38px;" 
                                data-toggle="modal" 
                                data-target="#exampleModalCenter"
                            ><i class="fa-solid fa-download"></i></button>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <table id="surveyTable" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tên lớp</th>
                                <th>Mã môn học</th>
                                <th>Giảng viên</th>
                                <th>Đợt khảo sát</th>
                                <th>Mô tả</th>
                                <th>Người tạo</th>
                                <th>Ngày tạo</th>
                                <th class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        
                        <tbody>

                            @foreach($groupEvaluation as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->group_name }}</td>
                                    <td>{{ $item->subject_code }}</td>
                                    <td>{{ $item->teacher }}</td>
                                    <td>{{ $item->period_name }}</td>
                                    <td>{{ $item->period_description }}</td>
                                    <td>{{ $item->created_by }}</td>
                                    <td>{{ $item->created_at }}</td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-clean btn-icon btn-icon-md" data-toggle="dropdown">
                                                <i class="la la-ellipsis-h"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="{{ route('admin.feedback.feedback_group_list', ['group_id' => $item->group_id]) }}">
                                                    <i class="la la-eye"></i> Xem chi tiết
                                                </a>
                                                <a class="dropdown-item" href="#">
                                                    <i class="la la-refresh"></i> Xem biểu mẫu khảo sát
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Pagination -->
            <div class="col-lg-12">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="text-sm text-gray-600 dark:text-gray-400">
                        Hiển thị <span class="font-medium">{{ $groupEvaluation->currentPage() }}-{{ $groupEvaluation->lastPage() }}</span> trong <span class="font-medium">{{ $groupEvaluation->total() }}</span> sinh viên
                    </div>
                    <!-- Phân trang -->
                    <div class="d-flex justify-content-center">
                        {{ $groupEvaluation->links() }}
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
        
        <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Xuất dữ liệu khảo sát của sinh viên</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="list_term_id">Học kỳ</label>
                            <select id="list_term_id" multiple name="list_term_id" class="form-control" placeholder="--- chọn học kỳ ---">
                                @foreach ($terms as $key => $term)
                                <option value="{{$term->id}}">{{$term->term_name}}</option>   
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="list_deparment_id">Bộ môn</label>
                            <select name="list_deparment_id" multiple class="form-control" id="list_deparment_id" placeholder="--- chọn bộ môn ---">
                                @foreach ($departments as $key => $department)
                                <option value="{{$department->id}}">
                                    {{$department->department_name}} ({{$department->education_system}})
                                </option>   
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="">Chọn giáo viên </label>
                            <select class="form-control" multiple name="list_teacher" id="list_teacher" placeholder="--- chọn giáo viên ---">
                                @foreach($teachers as $teacher)
                                    <option value="{{$teacher->user_login}}" >{{ $teacher->user_login }} - {{ $teacher->fullname() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-primary btn-export">Xuất dữ liệu</button>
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
            filter: invert(66%) sepia(51%) saturate(2878%) hue-rotate(197deg) brightness(104%) contrast(97%);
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