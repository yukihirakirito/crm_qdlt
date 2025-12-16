@extends('layouts.admin_v1.main')
@section('title', 'Ma trận môn thay thế')
@section('content')
<div class="row">
    @if($errors->any())
        <div class="col-lg-12">
            <div class="alert alert-danger alert-bold" role="alert">
                <div class="alert-text">
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    @if(session('status'))
    <div class="col-lg-12">
        <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
            <div class="alert-text">{!!  session('status')['messages']  !!}</div>
        </div>
    </div>
    @endif
    <div class="col-lg-12">
        <div class="kt-portlet">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label w-100">
                    <div class="row w-100">
                        <div class="col-lg-8 d-flex align-items-center">
                            <h3 class="kt-portlet__head-title">
                                Lọc dữ liệu môn thay thế
                            </h3>
                        </div>
                        <div class="col-lg-4 p-0 d-flex flex-row-reverse">
                            <a type="submit" href="{{route('admin.subject_update_able.create')}}" class="btn btn-primary ml-2">Thêm môn thay thế</a>
                            <button type="button" data-toggle="modal" data-target="#importModal" class="btn btn-primary">Thêm bằng file</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="kt-portlet__body">
                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="subject_change">Môn học được thay thế</label>
                        <select name="subject_change" data-type="subject_change" id="subject_change" class="form-control">
                            <option value="-1">Vui lòng chọn môn học</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="subject_can_change">Môn học thay thế</label>
                        <select name="subject_can_change" data-type="subject_can_change" id="subject_can_change" class="form-control">
                            <option value="-1">Vui lòng chọn môn học</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="decision_num">Số quyết định</label>
                        <select name="decision_num" data-type="decision_num" id="decision_num" class="form-control">
                            <option value="-1">Vui lòng chọn quyết định</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Nội dung
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <table id="example" class="table table-striped table-bordered" style="width:100%;">
                    <thead>
                        <tr>
                            <th><b>#</b></th>
                            <th><b>Tên môn</b></th>
                            <th><b>Tên môn thay thế</b></th>
                            <th><b>Quyết định</b></th>
                            <th><b>Hành động</b></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="sorting_1">1</td>
                            <td>COM205 ( Quản trị cơ sở dữ liệu với Access )</td>
                            <td>MOB104 ( Quản trị dự án linh hoạt )</td>
                            <td>Spring 2023-199-05_03_23_05_56_54.pdf</td>
                            <td>Chỉnh sửa</td>
                        </tr>
                    </tbody>
                </table>
            </div>
       
        </div>
    </div>

    <!-- Modal IMPORT -->
    <div class="modal fade" id="importModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Bổ sung môn thay thế theo file</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{route('admin.subject_update_able.import')}}" enctype="multipart/form-data" method="post" id="subject_update_able_import">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <!--begin::Alert-->
                                <div class="alert alert-warning d-flex align-items-center p-3">
                                    <div class="d-flex flex-column">
                                        <h4 class="mb-1">Chú thích</h4>
                                        <p>
                                            <span class="ml-2">+ old_subject_code: Mã môn bị thay thế</span> <br>
                                            <span class="ml-2">+ new_subject_code: Mã của môn thay thế</span> 
                                        </p>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="decision_num_2">Số quyết định</label>
                                    <select name="decision_id" id="decision_num_2" class="form-control">
                                        <option value="-1">Vui lòng chọn quyết định</option>
                                        @foreach($decisions as $decision)
                                            <option value="{{$decision->id}}">
                                                {{$decision->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="custom-file mb-3">
                                    <input type="file" class="custom-file-input" id="validatedCustomFile" name="import_file" accept=".xlsx,.xls" required>
                                    <label class="custom-file-label" for="validatedCustomFile">Chọn file tải lên...</label>
                                    <small>
                                        <a href="{{asset('/example/import/subject_update_able_import.xlsx')}}" target="_blank">
                                            <i class="ml-2"><i class="fa-solid fa-download"></i>Tải file mẫu</i>
                                        </a>
                                    </small>
                                </div>
                                <div class="form-group mt-3">
                                    <input class="form-check-input ml-0" type="checkbox" name="addDecision" value="noneChecked" id="defaultCheck1">
                                    <span class="ml-4">Thêm quyết định mới</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="decision" id="decision" style="display: none">
                                    <div class="form-group ">
                                        <label for="inputTerm">Kỳ</label>
                                        <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                                            @foreach($terms as $term)
                                                <option value="{{$term->id}}" >
                                                    {{$term->term_name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                             
            
                                    <div class="form-group ">
                                        <label for="">Số quyết định</label><span class="kt-font-danger">*</span>
                                        <input type="text" class="form-control" name="so_quyet_dinh" id="so_quyet_dinh" value="{{old('so_quyet_dinh')}}">
                                    </div>
                                    <div class="form-group ">
                                        <label for="">Quyết định từ</label><span class="kt-font-danger">*</span>
                                        <select name="quyet_dinh_tu" class="form-control">
                                            <option value="{{ env('CAMPUS_NAME') }}" {{old('quyet_dinh_tu') == env('CAMPUS_NAME') ? 'selected':null}}>{{ env('CAMPUS_NAME') }}</option>
                                        </select>
                                    </div>
                                    <div class="form-group ">
                                        <label for="">Người ký</label><span class="kt-font-danger">*</span>
                                        <select name="nguoi_ky" class="form-control">
                                            <option value="{{ env('HEADMASTER_NAME') }}" selected> {{ env('HEADMASTER_NAME')}} </option>
                                        </select>
                                    </div>
                                    <div class="form-group ">
                                        <label for="">Ngày ký</label><span class="kt-font-danger">*</span>
                                        <input type="date" class="form-control" name="drop_out_date" id="ngay_ky" value="{{old('drop_out_date')}}">
                                    </div>
                                    <div class="form-group ">
                                        <label for="">File quyết định</label><span class="kt-font-danger">*</span>
                                        <input type="file" class="form-control" name="file" accept=".pdf" value="{{old('file')}}">
                                        <small>Chỉ được tải lên pdf</small>
                                    </div>
                                    <div class="form-group ">
                                        <label for="">Ngày có hiệu lực</label><span class="kt-font-danger">*</span>
                                        <input type="date" class="form-control" name="date_affected" id="date_affected" value="{{old('date_affected')}}">
                                    </div>
                                    <div class="form-group ">
                                        <label for="">Ghi chú</label>
                                        <textarea name="note" id="" rows="3" class="form-control">{{old('note')}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="submit" form="subject_update_able_import" class="btn btn-primary">Xác nhận</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
    <script src="{{ asset('plugins/datatables/datatables.min.js') }}"></script>
    <script>
      
        /**
        * DataTable handle
        * @file config/index
        */
        $(function () {
            // init data
            var term_id = '';
            var decision_type = '';
            var decision_num = '';
            let dataFilter = {
                old_subject_code: null,
                new_subject_code: null,
                decision_num: null,
            };
            var table = $("#example").DataTable({
                processing: true,
                serverSide: true,
                searchDelay: 150,
                ajax: {
                    type: 'GET',
                    url: '{{route('admin.subject_update_able.datatable')}}',
                    data: (data) => {
                        data.term_id = term_id;
                        data.decision_type = decision_type;
                        data.decision_num = dataFilter.decision_num;
                        data.old_subject_code = dataFilter.old_subject_code;
                        data.new_subject_code = dataFilter.new_subject_code;
                    }
                },
                language: {
                    lengthMenu: "_MENU_",
                    search: "_INPUT_",
                    searchPlaceholder: "Search"
                },
                lengthMenu: [ 20, 50, 75, 100 ],
                pageLength: 20,
                columns: [
                    {data: "_id", orderable: false},
                    {data: "subject_name", orderable: true},
                    {data: "subject_name_change", orderable: true, searchable: true},
                    {data: "file", orderable: true, searchable: true},       
                    {data: "action", orderable: false, searchable: false},
                ]
            });

            


            $('#subject_can_change, #subject_change').select2({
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
            
            $('#decision_num').select2({
                ajax: {
                    url: '{{ route('admin.decision.loadSelect2Decision') }}',
                    dataType: 'json',
                    delay: 450,
                    data: function (params) {
                        return {
                            key_word: params.term, // search term
                            decision_type: 27,
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: data,
                        };
                    }
                    // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
                }
            });

            $('.form-group').on('click','.btn-edit', function () {
                let _id = $('#decision_num').val();
                let _url = '{{ route('admin.decision.index') }}/edit/';
                window.location.href = _url +_id;
            });

            $('.form-group').on('click','.btn-export', function () {
                let _id = $('#decision_num').val();
                let _url = '{{ route('admin.decision.export') }}';
                window.open(
                    (_url + '?id=' +_id),
                    '_blank'
                );
            });
            
            
            $('table#example').on('click', '.delete-new-subect', function (e) {
                e.preventDefault();
                var keyWord = table.search();
                let new_subject_code = $(this).attr('data-old-subject');
                let decision_id = $(this).attr('data-decision');
                let subject_id = $(this).attr('data-id');
                let old_subject = $(this).attr('data-subject');
                table.ajax.reload();
                let _check_action = confirm("Bạn chắc chắn muốn xóa môn thay thế \"" + new_subject_code + "\" ");
                if (_check_action == true) {
                $.ajax({
                    dataType: 'json',
                    type: 'POST',
                    url: '{{ route('admin.subject_update_able.removeSubjectAble') }}',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "decision_id": decision_id,
                        "new_subject_code": new_subject_code,
                        "subject_id": subject_id,
                        "old_subject": old_subject,
                    },
                    beforeSend: function(){
                        KTApp.block('.component_datatable', {
                            overlayColor: '#000000',
                            type: 'v2',
                            state: 'success',
                            message: 'Đang Xử lý dữ liệu (Quá trình tạo feedback có thể diễn ra lâu, vui lòng không tải lại trang) ...'
                        });
                    },
                    success: function ( data ) {
                        KTApp.unblock('.component_datatable');
                        alert(data.message);
                        table.ajax.reload();
                    }, 
                    error: function ( data ) {
                        KTApp.unblock('.component_datatable');
                        alert(data.responseJSON.message);
                        // console.log(2, data);
                    }
                });
            }
            });

            $('#decision_num').change(() => {
                dataFilter.decision_num = $('#decision_num').val();
                table.ajax.reload();
            });

            $('#subject_change').change(() => {
                dataFilter.old_subject_code = $('#subject_change').val();
                table.ajax.reload();
            });

            $('#subject_can_change').change(() => {
                dataFilter.new_subject_code = $('#subject_can_change').val();
                table.ajax.reload();
            });

            $('#defaultCheck1').change(function() {
                if ($(this).is(':checked')) {
                    $('#decision').css({
                        'display':'block'
                    })         
                    $('#defaultCheck1').val('checked')         
                } else {
                    $('#decision').css({
                        'display':'none'
                    })
                    $('#defaultCheck1').val('noneChecked')     
                }
            });
        });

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