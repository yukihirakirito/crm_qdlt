@extends('layouts.admin_v1.main')
@section('title', 'Quản lý thay thế và miễn giảm')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Thay thế môn</a>
@endsection
@section('content')
<div class="row">
   <div class="col-12">
    <div class="kt-portlet">
        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
                <h3 class="kt-portlet__head-title kt-font-primary">
                    {{__('layouts.list')}}
                </h3>
            </div>
            <div class="kt-portlet__head-toolbar">
                <div class="kt-portlet__head-actions">
                    <div style="float: left; margin-right: 5px;">
                        <button class="btn btn-primary btn-block"
                            data-toggle="modal"    
                            data-target="#importModal"
                        >Import</button>
                    </div>
                    <div style="clear:both"></div>
                </div> 
            </div>
        </div>
        <div class="kt-porltet__body">
            @if($errors->any())
                <div class="alert alert-solid-danger alert-bold" role="alert">
                    <div class="alert-text">
                        @foreach($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                </div>
            @endif
            @if(session('status'))
                <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                    <div class="alert-text">{!!  session('status')['message']  !!}</div>
                </div>
            @endif
        </div>

        <div class="kt-portlet__body">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="inputTerm">Loại</label>
                    <select name="type" data-type="type" id="type" class="form-control">
                        <option value="-1">Tất cả</option>
                        <option value="1">Thay thế</option>
                        <option value="2">Miễn Giảm</option>
                        <option value="3">Tốt nghiệp</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="">Sinh viên</label>
                    {{-- <input type="text" id="student_login_search" class="form-control" placeholder="Mã sinh viên hoặc tên sinh viên"> --}}
                    <select name="student_login_search" multiple="multiple" data-type="student_login_search" id="student_login_search" class="form-control"></select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="">Mã môn</label>
                    {{-- <input type="text" id="subject_code" class="form-control" placeholder="Mã môn"> --}}
                    <select name="subject_code" multiple="multiple" data-type="subject_code" id="subject_code" class="form-control">
                        <option value="-1">Tất cả môn</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="">Mã môn mới</label>
                    {{-- <input type="text" id="subject_code_new" class="form-control" placeholder="Mã môn mới"> --}}
                    <select name="subject_code_new" multiple="multiple" data-type="subject_code_new" id="subject_code_new" class="form-control">
                        <option value="-1">Tất cả môn</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="pt-3">
            <div class="kt-portlet__body">
                <table class="table" id="table-2">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>MÃ SINH VIÊN</th>
                            <th>TÊN SINH VIÊN</th>
                            <th>MÃ CHUYỂN ĐỔI CŨ</th>
                            <th>MÃ MÔN CŨ</th>
                            <th>MÃ CHUYỂN ĐỔI MỚI</th>
                            <th>MÃ MÔN MỚI</th>
                            <th>SỐ QUYẾT ĐỊNH</th>
                            <th>LOẠI</th>
                        </tr>
                    </thead>
                    <tbody>
    
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createModalLabel">Thêm mới thay thế/miễn giảm môn học</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="form-create-mgtt"  method="post">
                            @csrf
                            @method('POST')
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="">Chọn sinh viên</label>
                                        <select name="student_login_add" data-type="student_login_add" id="student_login_add" class="form-control"></select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="">Loại</label>
                                        <select name="type" class="form-control" id="type_add" >
                                            <option value="1">Thay thế</option>
                                            <option value="2">Miễn Giảm</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6 thay-the">
                                    <div class="form-group">
                                        <label for="">Mã môn cần thay thế</label>
                                        <select name="subject_code_old_add" id="subject_code_old_add" data-type="student_login_add" class="form-control" ></select>
                                    </div>
                                </div>
                                <div class="col-6 thay-the">
                                    <div class="form-group">
                                        <label for="">Mã môn mới</label>
                                        <select name="subject_code_new_add" id="subject_code_new_add" class="form-control" >
                                            <option value="">Mã môn mới</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6 mien-giam">
                                    <div class="form-group">
                                        <label for="">Mã môn miễn giảm</label>
                                        <select name="subject_code_mien_giam" id="subject_code_mien_giam" class="form-control" >
                                            <option value="">Chọn</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button"  class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="submit" form="form-create-mgtt" class="btn btn-primary" id="submit-form-add">Thêm</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal import --}}
        <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importModalLabel">Import</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                              <button class="nav-link active" id="thayThe-tab" data-toggle="tab" data-target="#thayThe" type="button" role="tab" aria-controls="thayThe" aria-selected="true">Import thay thế</button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="mienGiam-tab" data-toggle="tab" data-target="#mienGiam" type="button" role="tab" aria-controls="mienGiam" aria-selected="false">Import miễn giảm</button>
                            </li>
                        </ul>

                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="thayThe" role="tabpanel" aria-labelledby="thayThe-tab">
                                <form method="post" id="form-import" enctype="multipart/form-data" action="{{route('admin.substitute_subjects.import')}}" >
                                    @csrf
                                    <div class="form-group">
                                        <label for="">File import</label>
                                        <input type="file" class="form-control" name="file" >
                                    </div>
                                    <div class="form-group">
                                        <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;
                                        <a href="{{asset('/example/import/file_mau_import_thay_the_mon.xlsx')}}" class="kt-link kt-font-danger">
                                            <small>Nhấn vào đây để tải xuống file mẫu</small>
                                        </a>
                                    </div>
                                    <div class="form-group">
                                        <ul style="padding-left: 20px">
                                            <li><b>Mã sinh viên: </b>Tên đăng nhập của sinh viên</li>
                                            <li><b>Mã môn: </b>Mã môn học</li>
                                            <li><b>Mã chuyển đổi: </b>Mã chuyển đổi</li>
                                            <li><b>Mã môn mới: </b>Mã môn mới</li>
                                            <li><b>Mã chuyển đổi mới: </b>Mã chuyển đổi môn</li>
                                            <li><b>Số quyết định</b></li>
                                        </ul>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit"  class="btn btn-primary">Import</button>
                                    </div>
                                </form>
                            </div>
                            <div class="tab-pane fade" id="mienGiam" role="tabpanel" aria-labelledby="mienGiam-tab">
                                <form method="post" id="form-import-mien-giam" enctype="multipart/form-data" action="{{route('admin.substitute_subjects.importMienGiam')}}" >
                                    @csrf
                                    <div class="form-group">
                                        <label for="">File import</label>
                                        <input type="file"  accept=".xlsx, .xls" class="form-control" name="file" >
                                    </div>
                                    <div class="form-group">
                                        <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;
                                        <a href="{{asset('/example/import/Template-cap-nhat-mon-thay-the.xlsx')}}" class="kt-link kt-font-danger">
                                            <small>Nhấn vào đây để tải xuống file mẫu</small>
                                        </a>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" form="form-import-mien-giam" class="btn btn-primary">Import</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button"  class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        {{-- <button type="submit" form="form-import-mien-giam" class="btn btn-primary">Import</button> --}}
                    </div>
                </div>
            </div>
        </div>

    </div>
   </div>
</div>
@endsection

@section('js')
<script src="{{ asset('plugins/datatables/datatables.min.js') }}"></script>
<script>
    $(function (){
        // init data
        var _type = -1;
        let student_login_search = [];
        let subject_code_search = '';
        let subject_code_new_search = '';
        let dataAdd = {
            student_login: null,
            type: $('#type_add').val(),
            old_subject_code: null,
            new_subject_code: null,
        }


        const table = $('#table-2').DataTable({
            "processing": true,
            "serverSide": true,
            ajax: {
                type: 'GET',
                url: '{{route('admin.substitute_subjects.datatable')}}',
                data: (data) => {
                    data._type = _type;
                    data.student_login = student_login_search;
                    data.subject_code = subject_code_search;
                    data.subject_code_new = subject_code_new_search;
                },
            },
            language: {
                info : 'Hiển thị _START_ tới _END_ của _TOTAL_ dữ liệu',
                infoFiltered: '',
                infoPostFix: '',
                emptyTable: 'Không có dữ liệu',
                zeroRecords: 'Không có dữ liệu',
                lengthMenu: "_MENU_",
                search: "_INPUT_",
                searchPlaceholder: "Tìm kiếm",
                processing: "<div class='blockUI blockMsg blockElement' style='text-align: center; color: rgb(0, 0, 0); border: 0px; cursor: wait; height: 100%;'><div class='blockui' style='-webkit-box-shadow: none'><span>Đang tải dữ liệu...</span><span><div class='kt-spinner kt-spinner--v2 kt-spinner--success '></div></span></div></div>"
            },
            "columns": [ // Các cột trong bảng dữ liệu
                { "data": "id" },
                {
                    "data": "full_name",
                    orderable: true
                },
                { "data": "student_login" },
                { "data": "skill_code" },
                { "data": "subject_code" },
                { "data": "skill_code_new" },
                { "data": "subject_code_new" },
                { "data": "so_quyet_dinh" },
                { "data": "type" },
            ]
        });

        $('#subject_code, #subject_code_new').select2({
            'placeholder': 'Chọn môn học',
            'width': '100%',
            ajax: {
                url: '{{route("admin.data.subject.get_course_ajax")}}',
                dataType: 'json',
                delay: 350,
                data: function (params) {
                    let termCheck = $('#term_id').val();
                    if (params.term == null || params.term == '') {
                        return {
                            term_id: termCheck
                        };
                    }
                    return {
                        key_word: params.term, // search term
                        term_id: termCheck
                    };
                },
                processResults: function (data) {
                    let _res = [];
                    data.forEach((v, k) => {
                        _res.push({id: v.subject_code, text: `${v.subject_name} - ${v.subject_code}`})
                    });

                    return {results: _res};
                }
            },
        });

        $('#student_login_search, #student_login_add').select2({
            'placeholder': 'Chọn tài khoản',
            'width': '100%',
            ajax: {
                url: '{{route("api.v1.user.get_data_by_option")}}',
                dataType: 'json',
                delay: 450,
                data: function (params) {
                    // if (params.term == null || params.term == '') return false;
                    return {
                        key_word: params.term, 
                        limit: 20,
                        only_student: true
                    };
                },
                processResults: function (data, params) {
                    let _res = [];
                    if (typeof params.term == 'undefined' || params.term == '') {
                        _res = [{id: -1, text: 'Chọn tất cả'}];
                    }

                    data.data.forEach((v, k) => {
                        _res.push({id: v.user_login, text: `${v.user_login} - ${v.full_name}`})
                    });

                    return {results: _res};
                }
            },
        });

        // $("#student_login_search").

        $('#subject_code_old_add').select2({
            'placeholder': 'Chọn môn học',
            'width': '100%',
            ajax: {
                url: '{{route("admin.substitute_subjects.getSubjectCodeByStudent")}}',
                dataType: 'json',
                delay: 450,
                data: function (params) {
                    // if (params.term == null || params.term == '') return false;
                    return {
                        key_word: params.term,
                        type: 1,
                        student_login: $('#student_login_add').val(),
                    };
                },
                processResults: function (data, params) {
                    let _res = [];
                    if (typeof params.term == 'undefined' || params.term == '') {
                        _res = [{id: -1, text: 'Chọn tất cả'}];
                    }

                    data.data.forEach((v, k) => {
                        _res.push({id: v.subject_code, text: `${v.subject_code} - ${v.subject_name}`})
                    });

                    return {results: _res};
                }
            }
        });
        
        $('#subject_code_old_add').change(function(e) {
            console.log($('#subject_code_old_add').val());
        })
        $('#subject_code_new_add').select2({
            'placeholder': 'Chọn môn học',
            'width': '100%',
            ajax: {
                url: '{{route("admin.substitute_subjects.getSubjectCodeByStudent")}}',
                dataType: 'json',
                delay: 450,
                data: function (params) {
                    // if (params.term == null || params.term == '') return false;
                    return {
                        key_word: params.term,
                        type: 1,
                        student_login: $('#student_login_add').val(),
                        old_subject_code: $('#subject_code_old_add').val()
                    };
                },
                processResults: function (data, params) {
                    let _res = [];
                    if (typeof params.term == 'undefined' || params.term == '') {
                        _res = [{id: -1, text: 'Chọn tất cả'}];
                    }

                    data.data.forEach((v, k) => {
                        _res.push({id: v.subject_code, text: `${v.subject_code} - ${v.subject_name}`})
                    });

                    return {results: _res};
                }
            }
        });

        $('#subject_code_mien_giam').select2({
            'placeholder': 'Chọn môn học',
            'width': '100%',
            ajax: {
                url: '{{route("admin.substitute_subjects.getSubjectCodeByStudent")}}',
                dataType: 'json',
                delay: 450,
                data: function (params) {
                    // if (params.term == null || params.term == '') return false;
                    return {
                        key_word: params.term,
                        type: 2,
                        student_login: $('#student_login_add').val(),
                    };
                },
                processResults: function (data, params) {
                    let _res = [];
                    if (typeof params.term == 'undefined' || params.term == '') {
                        _res = [{id: -1, text: 'Chọn tất cả'}];
                    }

                    data.data.forEach((v, k) => {
                        _res.push({id: v.subject_code, text: `${v.subject_code} - ${v.subject_name}`})
                    });

                    return {results: _res};
                }
            }
        });


        /** event */
        $('.thay-the, .mien-giam').hide();

        $('#student_login_add').change(function (e) {    
            e.preventDefault();
            dataAdd.student_login = $('#student_login_add').val();
            if (dataAdd.type == 1) {
                $('.mien-giam').hide();
                $('.thay-the').show();
            } else if (dataAdd.type == 2) {
                $('.thay-the').hide();
                $('.mien-giam').show();
            } else {
                $('.thay-the, .mien-giam').hide();
            }
        });

        $('#type_add').change(function (e) { 
            e.preventDefault();
            dataAdd.type = $('#type_add').val();
            if (dataAdd.student_login != null) {
                if (dataAdd.type == 1) {
                    $('.mien-giam').hide();
                    $('.thay-the').show();
                } else if (dataAdd.type == 2) {
                    $('.thay-the').hide();
                    $('.mien-giam').show();
                }
            } else {
                $('.thay-the, .mien-giam').hide();
            }
        });




        $("#type").change((e) => {
            _type = $("#type").val();
            table.ajax.reload();
        });

        $("#student_login_search").change((e) => {
            let data_custom = $("#student_login_search").val().join(',');
            student_login_search = data_custom;
            table.ajax.reload();
        });

        $("#subject_code").change((e) => {
            let data_custom = $("#subject_code").val().join(',');
            subject_code_search = data_custom;
            table.ajax.reload();
        });

        $("#subject_code_new").change((e) => {
            let data_custom = $("#subject_code_new").val().join(',');
            subject_code_new_search = data_custom;
            table.ajax.reload();
        });

        $("#submit").on('click', function () {
            let search = {
                'student_login': $('#student_login').val() != "" ? $('#student_login').val() : null,
            };

            table.search(search).draw();
        })

        $("#subject_code_old_add").change(() => {
            dataAdd.old_subject_code = $("#subject_code_old_add").val();
        })

        $("#subject_code_new_add").change(() => {
            dataAdd.new_subject_code = $("#subject_code_new_add").val();
        })

        $("#form-create-mgtt").submit((e) => {
            e.preventDefault();
            console.log(dataAdd);
            let dataReq = {};

            if(dataAdd.type == '1') {
                dataReq = {
                    type: dataAdd.type,
                    user_login: dataAdd.student_login,
                    subject_code: dataAdd.old_subject_code,
                    subject_code_new: dataAdd.new_subject_code,
                };
            }else{
                dataReq = {
                    type: dataAdd.type,
                    user_login: dataAdd.student_login,
                    subject_code: $("#subject_code_mien_giam").val(),
                    // subject_code_new: dataAdd.new_subject_code,
                };
            }


            $.ajax({
                    url: '/api/v1/thay-the-mon-sv/create',
                    method: 'POST',
                    data: dataReq,
                    success: function(response) {
                        // Xử lý phản hồi từ server
                        let message = response.message;
                        $('#createModal').modal('hide');
                        let html = `
                        <div class="alert alert-primary" role="alert">
                            ${message}
                        </div>
                        `;
                        $(".kt-porltet__body").html(html);
                    },
                    error: function(xhr, status, error) {
                        // Xử lý lỗi
                    }
            })
        })


    })
</script>
@endsection
@section('css')
    <style>
        .form-inline {
            display: block !important;
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            justify-content: normal;
        }

        .dataTables_wrapper .dataTables_filter label {
            justify-content: right;
        }

        .dataTables_paginate .paginate_button { 
            padding: 5px;
        }

        .dataTables_paginate .paginate_button.active a { 
            font-weight: 900;
            font-size: 15px;
            line-height: 15px;
        }

        .select2.select2-container.select2-container--default.select2-container--below {
            width: 100% !important;
        }
    </style>
    <style>
        .form-inline {
            display: block !important;
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            justify-content: normal;
        }

        .dataTables_wrapper .dataTables_filter label {
            justify-content: right;
        }

        .dataTables_paginate .paginate_button { 
            padding: 5px;
        }

        .dataTables_paginate .paginate_button.active a { 
            font-weight: 900;
            font-size: 15px;
            line-height: 15px;
        }
    </style>
@endsection

