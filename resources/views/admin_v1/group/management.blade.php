@extends('layouts.admin_v1.main')
@section('title', 'Quản lý lớp học')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Cập nhật danh sách sinh viên theo lớp</span>
@endsection
@section('content')
    @php
        $listStatus = [
            0 => 'danger',
            1 => 'primary',
            2 => 'danger',
            // 2 => 'warning'
];
    @endphp
    <div class="row">
        <div class="col-lg-6 col-md-12">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title"><b>
                            Thêm sinh viên vào lớp
                        </b></h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    @if(session('errors1'))
                        <div class="alert alert-danger alert-bold" role="alert">
                            <div class="alert-text">
                                {{ session('errors1') }}
                            </div>
                        </div>
                    @endif
                    <form action="{{ route('admin.group.add_student_file') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="term_id" >Học kỳ</label>
                            <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                                @foreach($terms ?? [] as $k => $term)
                                    <option value="{{$term->id}}" {{ $k == 0 ? 'selected' : ''}}>
                                        {{$term->term_name}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Danh sách thêm sinh viên</label><span class="kt-font-danger">*</span>
                            <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv">
                            <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<a href="{{asset('/example/import/update_or_remove_student_to_group.xlsx')}}" class="kt-link kt-font-danger"><small>Nhấn vào đây để tải xuống file mẫu</small></a>
                        </div>
                        @if (auth()->user()->user_level == 1)
                            <div class="form-group">
                                <input type="checkbox" name="add_all" id="add_all" value="1" data-toggle="collapse" data-target="#box-add_note">
                                <label for="add_note">Thêm lý do thêm vào lớp:</label>
                            </div>
                            <div class="form-group collapse" id="box-add_note">
                                <label for="">Lý do thêm vào lớp:</label>
                                <textarea name="note_add" id="note_add" rows="3" class="form-control" placeholder="Nội dung này sẽ được cập nhập nếu IT thêm SV vào lớp quá 30%"></textarea>
                            </div>
                        @endif
                        <button type="submit" class="btn btn-success">Thêm sinh viên</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-md-12">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title"><b>
                            Rút sinh viên ra khỏi lớp
                        </b></h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    @if(session('errors2'))
                        <div class="alert alert-danger alert-bold" role="alert">
                            <div class="alert-text">
                                {{ session('errors2') }}
                            </div>
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger alert-bold" role="alert">
                            <div class="alert-text">
                                @foreach($errors->all() as $error)
                                    {{ $error }}<br>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <form action="{{ route('admin.group.remove_student_file') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="term_id" >Học kỳ</label>
                            <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                                @foreach($terms ?? [] as $k => $term)
                                    <option value="{{$term->id}}" {{ $k == 0 ? 'selected' : ''}}>
                                        {{$term->term_name}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Danh sách rút sinh viên</label><span class="kt-font-danger">*</span>
                            <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv">
                            <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<a href="{{asset('/example/import/update_or_remove_student_to_group.xlsx')}}" class="kt-link kt-font-danger"><small>Nhấn vào đây để tải xuống file mẫu</small></a>
                        </div>
                        @if (auth()->user()->user_level == 1)
                            <div class="form-group">
                                <input type="checkbox" name="remove_all" id="remove_all" value="1" data-toggle="collapse" data-target="#box-remove_note">
                                <label for="remove_note">Rút lớp quá 30%</label>
                            </div>
                            <div class="form-group collapse" id="box-remove_note">
                                <label for="">Lý do rút sinh viên khỏi lớp:</label>
                                <textarea name="note_remove" id="note_remove" rows="3" class="form-control" placeholder="Nội dung này sẽ được cập nhập nếu IT thêm SV vào lớp quá 30%"></textarea>
                            </div>
                        @endif
                        <button type="submit" class="btn btn-danger">Rút sinh viên</button>
                    </form>
                </div>
            </div>
        </div>
        
        @if(session('reports'))
            <div class="col-lg-12 col-md-12">
                <div class="kt-portlet kt-portlet--mobile">
                    <div class="kt-portlet__body">
                        @foreach (session('reports') as $item)
                            <div class="alert-text">
                                <span class="kt-font-{{ ($listStatus[($item['status'] ?? "x")] ?? "") }} kt-font-boldest">{!!  ($item['mgs'] ?? "")  !!}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
        
        <div class="col-lg-12">
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title" data-html="true" data-original-title="<b>Lưu ý: </b>Lịch sử tìm kiếm sẽ bị giới hạn ở 1.000.000 bản ghi mới nhất do 1 số vấn đề về kỹ thuật." data-toggle="kt-tooltip">
                            Lịch sử quản lý </i>
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="row">
                        <div class="form-group col-md-3">
                            <label for="term_id" data-html="true" data-original-title="<b>Lưu ý: </b>Nếu không chọn kỳ, mặc định là kỳ hiện tại." data-toggle="kt-tooltip" >Kỳ học <i class="fa fa-question-circle"></i></label>
                            <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                                @foreach($terms ?? [] as $k => $term)
                                    <option value="{{$term->id}}" {{ $k == 0 ? 'selected' : ''}}>{{$term->term_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="author">Người xử lý</label>
                            <select name="author" data-type="author" id="author" class="form-control">
                                <option value="-1">Vui lòng chọn tài khoản</option>
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="subject">môn học</label>
                            <select name="subject" data-type="subject" id="subject" class="form-control">
                                <option value="-1">Vui lòng chọn môn học</option>
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="student_code">Sinh viên</label>
                            <select name="student_code" data-type="student_code" id="student_code" class="form-control">
                                <option value="-1">Vui lòng chọn tài khoản</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    @if(session('status'))
                        <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                            <div class="alert-text">{!!  session('status')['messages']  !!}</div>
                        </div>
                    @endif
                    <div class="table-responsive">
                        <table class="table" id="example">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Người thực hiện</th>
                                <th>Thời gian</th>
                                <th>mô tả</th>
                                <th>Lớp</th>
                                <th>Môn học</th>
                                <th>Hành động</th>
                                <th>Địa chỉ thực hiện</th>
                                <th>Sinh viên</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach(($result_main ?? []) as $main_item)
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        var dataFilter = {
            author: null,
            subject_code: null,
            relation_login: null
        };
        
        $('#author').select2({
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
                        not_student: true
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
        
        
        $('#subject').select2({
            'placeholder': 'Chọn tài khoản',
            'width': '100%',
            ajax: {
                url: '{{route("admin.data.subject.get_course_ajax")}}',
                dataType: 'json',
                delay: 450,
                data: function (params) {
                    // if (params.term == null || params.term == '') return false;
                    return {
                        key_word: params.term, 
                        term_id: $('#term_id').val(),
                        limit: 20,
                        not_student: true
                    };
                },
                processResults: function (data, params) {
                    let _res = [
                        {id: -1, text: 'tất cả môn học'}
                    ];
                    data.forEach((v, k) => {
                        _res.push({id: v.subject_code, text: `${v.subject_name} - ${v.subject_code}`})
                    });

                    return {results: _res};
                }
            },
        });
        
        $('#student_code').select2({
            'placeholder': 'Chọn sinh viên',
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
                        not_student: false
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

        
        var table = $("#example").DataTable({
            processing: true,
            serverSide: true,
            searchDelay: 150,
            pagingType: 'simple',
            sPaginationType: 'two_button',
            ajax: {
                type: 'GET',
                url: '{{route('admin.group.datatable')}}',
                data: (data) => {
                    // data.group_name = dataFilter.groupName;
                    data.author = dataFilter.author;
                    data.term_id = $('#term_id').val();
                    data.subject_code = dataFilter.subject_code;
                    data.relation_login = dataFilter.relation_login;
                    
                }
            },
            order: [[ 0, "desc" ]],
            language: {
                info : 'Hiển thị _START_ tới _END_',
                infoFiltered: '',
                infoPostFix: '',
                emptyTable: 'Không có dữ liệu',
                zeroRecords: 'Không có dữ liệu',
                lengthMenu: "_MENU_",
                search: "_INPUT_",
                searchPlaceholder: "Tìm kiếm (Tên lớp)",
                processing: "<div class='blockUI blockMsg blockElement' style='text-align: center; color: rgb(0, 0, 0); border: 0px; cursor: wait; height: 100%;'><div class='blockui' style='-webkit-box-shadow: none'><span>Đang tải dữ liệu...</span><span><div class='kt-spinner kt-spinner--v2 kt-spinner--success '></div></span></div></div>"
            },
            lengthMenu: [ 10, 20, 50, 75, 100 ],
            pageLength: 10,
            columns: [
                {data: 'id', orderable: true},
                {data: 'actor', orderable: true},
                {data: 'log_time', orderable: true},
                {data: 'description', orderable: false},
                {data: 'group_name', orderable: false, searchable: true},
                {data: 'subject_code', orderable: true, searchable: true},
                {data: 'brief', orderable: false},
                {data: 'from_ip', orderable: false},
                {data: 'relation_login', orderable: false}
                // {data: "active", orderable: false},
            ]
        });

        // thay đổi người xử lý        
        $('#author').change(function() { 
            dataFilter.author = $(this).val();
            table.ajax.reload();
        });

        // thay đổi môn học
        $('#subject').change(function() { 
            dataFilter.subject_code = $(this).val();
            table.ajax.reload();
        });

        $('#student_code').change(function() { 
            dataFilter.relation_login = $(this).val();
            table.ajax.reload();
        });
        
    </script>
@endsection
