@extends('layouts.admin_v1.main')
@section('title', 'Quản lý đánh giá của giảng viên')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Danh sách</a>
@endsection
<link href="{{ asset('/theme/admin_v1/css/multiselect.css') }}" rel="stylesheet"/>
<script src="{{ asset('/theme/admin_v1/js/multi-select/multiselect.min.js') }}" ></script>
@section('content')
    <section id="content">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                <form action="" method="post" id="FormBySemester" class="togglehid" name="FormBySemester">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-md-2">
                            <label for="inputTeacher">Mã giảng viên</label>
                            <input type="text" id="inputTeacher" name="inputTeacher" class="form-control" placeholder="Mã giảng viên">
                        </div>
                        <div class="form-group col-md-2">
                            <label for="inputSemester">Kỳ học</label>
                            <select name="inputSemester" id="inputSemester" class="form-control" data-live-search="true">
                                <option value="" selected> --- Tất cả --- </option>
                                @for ($i = 0; $i < count($all_terms); $i++)
                                    <option value="{{ $all_terms[$i]['id'] }}">
                                        {{ $all_terms[$i]['term_name'] }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="form-group col-md-2">
                            <label for="inputMajor">Bộ môn</label>
                            <select name="inputDepartment" id="inputDepartment" class="form-control" data-live-search="true">
                                <option value=""> --- Tất cả ---</option>
                                @for ($i = 0; $i < count($all_department); $i++)
                                    <option value="{{ $all_department[$i]['id'] }}">
                                        {{ $all_department[$i]['department_name'] }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="form-group col-md-2">
                            <label for="inputIsReviewChecked">Trạng thái</label>
                            <select name="inputIsReviewChecked" id="inputIsReviewChecked" class="form-control" data-live-search="true">
                                <option value=""> --- Tất cả --- </option>
                                <option value="0"> Chưa đánh giá </option>
                                <option value="1"> Đã đánh giá </option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="inputZip">Lọc dữ liệu</label>
                            <button name="action" value="get" type="submit" class="form-control btn-primary submit-filter" id="inputZip">
                                <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
                            </button>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="inputZip">Tải danh sách đánh giá</label>
                            <button name="action" value="export" type="submit" class="form-control btn-success" id="inputZip">
                                <i class="fa-solid fa-download"></i> Tải xuống
                            </button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table" id="feedback_block_table">
                        <thead>
                            <tr>
                                <th>Mã SV</th>
                                <th>Kỳ học</th>
                                <th>Mã môn học</th>
                                <th>Lớp</th>
                                <th>Ngày bắt đầu</th>
                                <th>Ngày kết thúc</th>
                                <th>Trạng thái</th>
                                <th>Mã GV</th>
                                <th>Nhận xét của GV</th>
                                <th>Thời gian đánh giá</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script>
        const feedback_block_table = $("#feedback_block_table").DataTable({
            processing: true,
            serverSide: true,
            searchDelay: 150,
            searching: false, // Tắt ô tìm kiếm
            lengthChange: false, // Tắt dropdown chọn số lượng entries
            ajax: {
                url: '{{ route('admin.check_feedback_block.datatable') }}',
                type: "GET",
                data: (data) => {
                    data.inputSemester = $('#inputSemester').val();
                    data.inputTeacher = $('#inputTeacher').val();
                    data.inputDepartment = $('#inputDepartment').val();
                    data.inputIsReviewChecked = $('#inputIsReviewChecked').val();
                }
            },

            columns: [
                { data: 'student_login', name: 'student_login' },
                { data: 'term_name', name: 'term_name' },
                { data: 'subject_code', name: 'subject_code' },
                { data: 'group_name', name: 'group_name' },
                { data: 'start_date', name: 'start_date' },
                { data: 'end_date', name: 'end_date' },
                { data: 'is_reviewed', name: 'is_reviewed' },
                { data: 'teacher_login', name: 'teacher_login' },
                { data: 'group_fb_comment', name: 'group_fb_comment' },
                { data: 'time_evaluate', name: 'time_evaluate' },
            ],
        });

        $('.submit-filter').click(function (e) { 
            e.preventDefault();
            feedback_block_table.ajax.reload();
        });
    </script>

@endsection

@section('css')
    <style>
        .dataTable {
            font-size: 13px !important;
        }
    </style>
@endsection
