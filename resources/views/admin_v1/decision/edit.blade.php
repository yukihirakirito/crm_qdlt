@extends('layouts.admin_v1.main')
@section('title', 'Chỉnh sửa quyết định')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Chi tiết quyết định
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                @if(session('status'))
                    <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                        <div class="alert-text">{!!  session('status')['messages']  !!}</div>
                    </div>
                @endif
                <form action="{{route('admin.decision.update', ['id' => $decision->id])}}" method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-6">
                            @csrf
                            <div class="form-group">
                                <label for="">Tên quyết định</label><span class="kt-font-danger">*</span>
                                <input type="text" value="{{ $decision->name }}" class="form-control" name="name" id="name" value="{{old('name')}}">
                            </div>
                            <div class="form-group">
                                <label for="inputTerm">Kỳ</label>
                                <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                                    @foreach($terms as $term)
                                        <option {{ ($decision->term_id == $term->id ? "selected" : "") }} value="{{$term->id}}" >
                                            {{$term->term_name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="inputType">Loại quyết định</label>
                                <select name="decision_type" data-type="decision_type" id="decision_type" class="form-control">
                                    @foreach($decision_types as $value)
                                        <option {{ ($decision->type == $value['key'] ? "selected" : "") }} value="{{$value['key']}}">{{$value['name']}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Số quyết định</label><span class="kt-font-danger">*</span>
                                <input type="text" class="form-control" value="{{ $decision->decision_num }}" name="so_quyet_dinh" id="so_quyet_dinh" value="{{old('so_quyet_dinh')}}">
                            </div>
                            <div class="form-group">
                                <label for="">Quyết định từ</label><span class="kt-font-danger">*</span>
                                <select name="quyet_dinh_tu" class="form-control">
                                    <option value="{{ env('CAMPUS_NAME') }}" {{old('quyet_dinh_tu') == env('CAMPUS_NAME') ? 'selected':null}}>{{ env('CAMPUS_NAME') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label for="">Người ký</label><span class="kt-font-danger">*</span>
                                <select value="{{ $decision->signer }}" name="nguoi_ky" class="form-control">
                                    <option value="{{ env('HEADMASTER_NAME') }}" selected> {{ env('HEADMASTER_NAME')}} </option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Ngày ký</label><span class="kt-font-danger">*</span>
                                <input value="{{ $decision->sign_day }}" type="text" class="form-control" name="drop_out_date" id="ngay_ky" value="{{old('drop_out_date')}}">
                            </div>
                            <div class="form-group">
                                <label for="">Ngày có hiệu lực</label><span class="kt-font-danger">*</span>
                                <input value="{{ $decision->effective_time }}" type="text" class="form-control" name="date_affected" id="date_affected" value="{{old('date_affected')}}">
                            </div>
                            <div class="form-group">
                                <label for="">Ghi chú</label>
                                <textarea  name="note" id="" rows="2" class="form-control">{{ $decision->note }}</textarea>
                            </div>
                            <div class="form-group my-0 d-flex flex-row-reverse" style="margin-top: 26px !important;">
                                <button type="submit" class="btn btn-warning"><i class="fa-solid fa-floppy-disk"></i> Lưu</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Danh sách sinh viên
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Mã sinh viên</th>
                                <th>Họ và tên</th>
                                <th>Loại</th>
                                <th>Kỳ triển khai</th>
                                <th>Hình thức kỷ luật</th>
                                <th>Số quyết định</th>
                                <th>Người Ký</th>
                                <th>Ngày Ký</th>
                                <th>Người tạo</th>
                                <th>Thời gian cập nhập</th>
                                <th>File quyết định</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Lịch sử cập nhật
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                @php
                    $count = 0;
                    $logDatas = json_decode($decision->log, 1);
                    $nameFieldLog = [
                        'name' => 'Tên quyết định',
                        'decision_num' => 'Số quyết định',
                        'term_id' => 'Kỳ triển khai',
                        'from' => 'loại quyết định',
                        'type' => 'Loại',
                        'signer' => 'Người ký',
                        'sign_day' => 'Ngày ký',
                        'effective_time' => 'Thời bắt đầu có hiệu lực',
                        'file' => 'File quyết định',
                        'log' => 'Người tải lên quyết định',
                        'note' => 'Ghi chú',
                        'user_add' => 'Danh sách sinh viên thêm',
                        'user_remove' => 'Rút sinh viên',
                    ];
                @endphp
                <div class="form-group over-log">
                    @php
                        $reversed = array_reverse($logDatas ?? []);
                    @endphp
                    @foreach ($reversed as $index => $logData)
                        <div class="list-log">
                            <div class="log-data">
                                <h5 style="color: #333" class="kt-portlet__head-title float-left">Thay đổi lần {{ $index + 1 }}</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th scope="col" style="width: 5%;">#</th>
                                                <th scope="col" style="width: 20%;">Người cập nhật</th>
                                                <th scope="col" style="width: 20%;">Thời gian thực hiện</th>
                                                <th scope="col" style="width: 15%;">Loại dữ liệu</th>
                                                <th scope="col" style="width: 20%;">Dữ liệu cũ</th>
                                                <th scope="col" style="width: 20%;">Dữ liệu mới</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach (($logData['data_update'] ?? []) as $key => $item)
                                                <tr>
                                                    <th scope="row">{{ (++$count) }}</th>
                                                    <th scope="row">{{ $logData['auth'] }}</th>
                                                    <th scope="row">{{ $logData['updated_at'] }}</th>
                                                    <td>{{ $nameFieldLog[$key] }}</td>
                                                    <td>{{ ($logData['old_data'][$key] ?? "") }}</td>
                                                    @if (is_array($item))
                                                        <ul>
                                                            @foreach ($item as $k => $v)
                                                                @php if ($k == 10) break; @endphp
                                                                <td>{{ $v }}</td>
                                                            @endforeach
                                                        </ul>
                                                    @else 
                                                        <td>{{ $item }}</td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
    {{-- <script src="{{ asset('plugins/datatables/datatables.min.js') }}"></script> --}}
    <script>
        $('#decision_num').select2({
            'placeholder': 'Chọn loại quyết định',
            'width': '100%',
        });

        $('#term_id').select2({
            'placeholder': 'Chọn loại quyết định',
            'width': '100%',
        });
        
        $('#ngay_ky, #date_affected').datepicker({
            format:'yyyy-mm-dd',
            todayHighlight: true,
        });

        $("#decision_type").change(function() {
            if($(this).val() == 28) {
                $("#example_file").attr('href', "{{asset('/example/import/update_status_study_down_graduation_example.xlsx')}}");
                $("#example_file_text").text("Nhấn vào đây để tải xuống file mẫu(hạ loại tốt nghiệp)");
            } else {
                $("#example_file").attr('href', "{{asset('/example/import/update_student_status.xlsx')}}");
                $("#example_file_text").text("Nhấn vào đây để tải xuống file mẫu");
            }
        });

        /**
        * DataTable handle
        * @file decision/index
        */
        $(function () {
            var term_id = '';
            var decision_type = '';
            var decision_num = '{{ $decision->id }}';
            var table = $("#example").DataTable({
                processing: true,
                serverSide: true,
                searchDelay: 150,
                ajax: {
                    type: 'GET',
                    url: '{{route('admin.decision_user.datatable')}}',
                    data: (data) => {
                        data.term_id = term_id;
                        data.decision_type = decision_type;
                        data.decision_num = decision_num;
                    }
                },
                language: {
                    lengthMenu: "_MENU_",
                    search: "_INPUT_",
                    searchPlaceholder: "Search"
                },
                lengthMenu: [10, 20, 50, 75, 100 ],
                pageLength: 10,
                columns: [
                    {data: "_id", orderable: true},
                    {data: "user_code", orderable: false},
                    {data: "full_name", orderable: false, searchable: false},
                    {data: "type", orderable: false, searchable: false},
                    {data: "term_name", orderable: false, searchable: false},
                    {data: "hinh_thuc_ky_luat_name", orderable: false},
                    {data: "decision_num", orderable: false, searchable: false},
                    {data: "signer", orderable: false, searchable: false},
                    {data: "sign_day", orderable: false, searchable: false},
                    {data: "created_by", orderable: false},
                    {data: "updated_at", orderable: false},
                    {data: "file", orderable: false, searchable: false},
                    {data: "action", orderable: false, searchable: false},
                ]
            });

            $('table#example').on('click','.btn-remove-user', function () {
                let idRemove = $(this).attr('data-id');
                let userCode = $(this).attr('data-code');
                let _check_action = confirm("Bạn chắc chắn muốn xóa sinh viên \"" + userCode + "\" ra khỏi quyết định");
                if (_check_action == true) {
                    $.ajax({
                        dataType: 'json',
                        type: 'POST',
                        url: '{{route('admin.decision.remove_user')}}',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": idRemove,
                            "user_code": userCode
                        },
                        success: function ( data ) {
                            alert(data.message);
                            table.ajax.reload();
                            window.location.href = window.location.href;
                        }, 
                        error: function ( data ) {
                            alert(data.responseJSON.message);
                        }
                    });
                }
            })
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

        .over-log {
            overflow: auto;
            min-height: 500px;
            max-height: 800px;
            padding: 15px;
            margin: 18px 0px;
        }

        .list-log {
            margin-top: 15px;
            width: 100%;
            border-bottom: 2px solid #ccc;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .list-log .log-auth,
        .list-log .log-time,
        .list-log .log-data {
            margin-top: 10px;
            display: block;
        }
        
        #example thead th {
            white-space: nowrap;
        }

    </style>
@endsection