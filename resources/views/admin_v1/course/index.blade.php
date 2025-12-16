@extends('layouts.admin_v1.main')
@section('title', 'Quản lý khóa học')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Danh sách khóa học</a>
@endsection
@section('content')
<div class="">
    <div class="w-100">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                <div class="row">
                    <div class="col-4 align-items-end">
                        <div class="form-group mb-0">
                            <label for="">Học kỳ</label>
                            <select name="term_id" id="term_id" class="form-control form-control">
                                <option value="" selected>--- Tất cả ---</option>
                                @foreach($terms as $term)
                                    <option value="{{$term->id}}">
                                        {{$term->term_name}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-4 align-items-end">
                        <div class="form-group mb-0">
                            <label for="">Bộ môn</label>
                            <select name="department_id" id="department_id" class="form-control form-control">
                                <option value="">--- Tất cả ---</option>
                                @foreach($departments as $department)
                                    <option value="{{$department->id}}">
                                        {{$department->department_name}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-4 d-flex align-items-end">
                        <div class="form-group w-100 mb-0">
                            <button type="button" data-toggle="modal" data-target="#addModal" class="btn btn-success w-100">
                                <i class="flaticon2-plus"></i> Tạo khoá học mới
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered" id="course_table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên khóa học</th>
                            <th>Học kỳ</th>
                            <th>Tên môn</th>
                            <th>Mã môn</th>
                            <th>Chương trình giảng dạy (Syllabus)</th>
                            <th>Số lớp</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="addModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addModalLabel">Thêm mới khóa học</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{route('admin.course.store')}}" method="post" id="course_add">
                        @csrf
                        <div class="row">
                            <div class="col-12 form-group mb-2">
                                <label for="">Học kỳ</label>
                                <select name="term_id" class="form-control" id="">
                                    <option value="">--Chọn--</option>
                                    @foreach ($terms as $term)
                                    <option value="{{$term->id}}">{{$term->term_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 form-group mb-2">
                                <label for="">Môn học</label>
                                <select name="subject_id" class="form-control" id="subject_id">
                                    <option value="">--Chọn--</option>
                                </select>
                            </div>
                            <div class="col-12 form-group mb-2">
                                <label for="">Chương trình giảng dạy (Syllabus)</label>
                                <select name="syllabus_id" class="form-control" id="syllabus_id">
                                    <option value="">--Chọn--</option>
                                </select>
                            </div>
                            
                            <div class="col-6 form-group mb-2">
                                <label for="attendance_required" class="form-check-label">Có tính điểm danh</label>
                                <input type="checkbox" name="attendance_required" id="attendance_required" class="form-check-input">
                            </div>
                            <div class="col-6 form-group mb-2">
                                <label for="grade_required" class="form-check-label">Có tính điểm vào kết quả học tập</label>
                                <input type="checkbox" name="grade_required" id="grade_required" class="form-check-input">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="submit" form="course_add" class="btn btn-primary">Thêm mới</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal IMPORT -->
    <div class="modal fade" id="importModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Import</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{route('admin.course.import')}}" enctype="multipart/form-data" method="post" id="course_import">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <!--begin::Alert-->
                                <div class="alert alert-success d-flex align-items-center p-3">
                                    <!--begin::Wrapper-->
                                    <div class="d-flex flex-column">
                                        <!--begin::Title-->
                                        <h4 class="mb-1 text-dark">Chú thích</h4>
                                        <!--end::Title-->

                                        <!--begin::Content-->
                                        <p>
                                            <span class="ml-2">+ psubject_code: Mã môn</span> <br>
                                            <span class="ml-2">+ syllabus_code: Mã chương trình giảng dạy (syllabus)</span> <br>
                                        </p>

                                        {{-- <p class="mt-2">
                                            
                                            <a href="{{asset('/example/import/import_course.xlsx')}}"><span class="ml-2" style="color: white; text-decoration: underline"></span></a>
                                        </p> --}}
                                        <!--end::Content-->
                                    </div>
                                    <!--end::Wrapper-->
                                </div>
                                <!--end::Alert-->
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label for="">Chọn kỳ</label>
                                    <select name="term_id" class="form-control" id="">
                                        @foreach($terms as $term)
                                            <option value="{{$term->id}}">
                                                {{$term->term_name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="">Chọn File</label>
                                    <div>
                                        <input type="file" name="file"><br/>
                                        <a href="{{asset('/example/import/import_course.xlsx')}}" target="_blank" rel="url online service">Tải file mẫu</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="submit" form="course_import" class="btn btn-primary">IMPORT</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
<script>
    let term_id = '';
    let department_id = '';
    let seesion_type = '';

    const course_table = $("#course_table").DataTable({
        processing: true,
        serverSide: true,
        searchDelay: 150,

        ajax: {
            url: '{{ route('admin.course.datatable') }}',
            type: "GET",
            data: (data) => {
                data.term_id = term_id;
                data.department_id = department_id;
                data.seesion_type = seesion_type;
            }
        },
        lengthMenu: [ 20, 50, 100 ],
        order: [[ 0, "desc" ]],
        pageLength: 20,
        columns: [
            { data: 'id', name: 'id' },
            { 
                data: 'course_name', name: 'course_name',
                render: function(data, type, row) {
                    let html = `<a href="{{url('admin/course/edit')}}/${row.id}">${data}</a>`;
                    return html; 
                },
            },
            { data: 'pterm_name', name: 'pterm_name' },
            { data: 'psubject_name', name: 'psubject_name' },
            { data: 'psubject_code', name: 'psubject_code' },
            { 
                data: 'syllabus_name', name: 'syllabus_name',
                render: function(data, type, row) {
                    let html = `<a href="{{route('admin.syllabus.detail')}}?subject=${row.subject_id}&syllabus=${row.syllabus_id}">${data}</a>`;

                    return html;
                },
            },
            { data: 'group_number', name: 'group_number' },
        ],

    });


    $("#term_id").on('change', function () {
        term_id = $("#term_id").val();
        course_table.ajax.reload();
    });

    $("#department_id").on('change', function () {
        department_id = $("#department_id").val();
        course_table.ajax.reload();
    });
    
    $("#seesion_type").on('change', function () {
        seesion_type = $("#seesion_type").val();
        course_table.ajax.reload();
    });

    // handle selected
    $("#subject_id").select2({
        'placeholder': 'Chọn môn học',
        'width': '100%',
        ajax: {
            url: '{{route("admin.data.subject.get_subject_ajax")}}',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                return {
                    key_word: params.term, // search term
                };
            },
            processResults: function (data) {
                let _res = [];
                data.forEach((v, k) => {
                    _res.push({id: v.id, text: `${v.subject_name} - ${v.subject_code}`})
                });

                return {results: _res};
            }
        },
    })

    $("#syllabus_id").select2({
        'placeholder': 'Chọn chương trình',
        'width': '100%',
        ajax: {
            url: '{{route("api.v1.syllabus.list_syllabus")}}',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                return {
                    subject_id : $("#subject_id").val() ?? '',
                    search: params.term // Truyền đầu vào của người dùng làm tham số 'search'
                };
            },
            processResults: function (res) {
                let data = res.data;
                let _res = [];
                data.forEach((item, index) => {
                    _res.push({id: item.id, text: `${item.syllabus_name}`})
                });

                return {results: _res};
            }
        },
    });
</script>
@endsection
