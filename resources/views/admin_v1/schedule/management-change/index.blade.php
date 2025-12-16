@extends('layouts.admin_v1.main')
@section('title', 'Quản lý thời gian chuyển lịch')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Export</a>
@endsection
@section('content')
@php

@endphp
<div class="row">
    <div class="col-4">
        <div class="kt-portlet">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title"><b>
                        Quản lý thời gian chuyển lịch
                    </b></h3>
                </div>
            </div>
            <div class="kt-portlet__body data-form" style="">
                <input type="hidden" name="start_day" id="start_day" value="{{ $service->start_day }}">
                <input type="hidden" name="end_day" id="end_day" value="{{ $service->end_day }}">
                <input type="hidden" name="id" value="{{ $service->id }}">
                <div class="form-group">
                    <label for="name">Tên </label>
                    <input id="name" readonly disabled type="text" class="form-control" value="{{ $service->title }}">
                </div>
                <div class="form-group">
                    <label for="date">Thời gian </label>
                    <input type="text" id="date" name="date" class="form-control" value="{{ $service->start_day . ' - ' . $service->end_day }}">
                </div>
                <div class="form-group">
                    <label for="term_id">Học kỳ triển khai</label>
                    <select name="term_id" id="term_id" class="form-control">
                        <option value="">Chọn học kỳ</option>
                        @foreach($terms as $term)
                            <option value="{{$term->id}}" {{$service->term_id == $term->id ? 'selected':null}}>{{$term->term_name}}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-success btn-update-service">Lưu lại</button>
            </div>
        </div>
    </div>
    {{-- <div class="col-lg-8">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title"><b>
                        Quản lý đổi lịch của khung
                    </b></h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <form action="{{ route('admin.group.add_student_no_check') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="term_id" >Kỳ học cần thêm</label>
                        <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                            @foreach($terms ?? [] as $k => $term)
                                <option value="{{$term->id}}" >{{$term->term_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Danh sách thêm sinh viên</label><span class="kt-font-danger">*</span>
                        <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv">
                        <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<a href="{{asset('/example/import/template_add_student_to_group.xlsx')}}" class="kt-link kt-font-danger"><small>Nhấn vào đây để tải xuống file mẫu</small></a>
                    </div>
                    <div class="custom-control custom-switch custom-switch-md">
                        <input class="form-check-input" type="checkbox" name="auto_render_group" id="auto_render_group">
                        <label class="form-check-label" for="auto_render_group">Tự động tạo lớp</label>
                    </div>
                    <br>
                    <button type="submit" class="btn btn-primary">Thêm sinh viên</button>
                </form>
            </div>
        </div>
    </div> --}}
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Quản lý số lượng sinh viên theo môn
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label for="inputTerm">Kỳ</label>
                        <select name="term_check_id" data-type="term_check_id" id="term_check_id" class="form-control">
                            <option value="-1">Tất cả các kỳ</option>
                            @foreach($terms ?? [] as $k => $term)
                                <option value="{{$term->id}}" >{{$term->term_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="inputTerm">Bộ môn</label>
                        <select name="department_id" data-type="department_id" id="department_id" class="form-control">
                            <option value="-1">Tất cả các Bộ môn</option>
                            @foreach($departments ?? [] as $k => $item)
                                <option value="{{$item->id}}" >
                                    {{$item->department_name}} ({{$item->education_system}})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table" id="example">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tên môn</th>
                                <th>Mã môn</th>
                                <th>Mã chuyển đổi</th>
                                <th>Bộ môn</th>
                                <th>số lượng sinh viên tối thiểu</th>
                                <th>số lượng sinh viên tối đa</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody class="component_datatable"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
    <script>
        $('#date').daterangepicker({
            buttonClasses: ' btn',
            applyClass: 'btn-primary',
            cancelClass: 'btn-secondary',
            locale: {
                format: 'YYYY-MM-DD',
            }
        }, function(start, end, label) {
            $('#start_day').val(start.format('YYYY-MM-DD'));
            $('#end_day').val(end.format('YYYY-MM-DD'));
        });

        var dataFilter = {
            department_id: $('#department_id').val(),
            term_check_id: $('#term_check_id').val(),
        };

        var table = $("#example").DataTable({
            processing: true,
            serverSide: true,
            searchDelay: 250,
            // pagingType: 'simple',
            // sPaginationType: 'two_button',
            ajax: {
                type: 'GET',
                url: '{{route('admin.schedule.schedule_mangement.datatable')}}',
                data: (data) => {
                    data.department_id = dataFilter.department_id;
                    data.term_check_id = dataFilter.term_check_id;
                }
            },
            order: [[ 0, "desc" ]],
            language: {
                infoFiltered: '',
                infoPostFix: '',
                emptyTable: 'Không có dữ liệu',
                zeroRecords: 'Không có dữ liệu',
                lengthMenu: "_MENU_",
                search: "_INPUT_",
                searchPlaceholder: "Tìm kiếm",
                processing: "<div class='blockUI blockMsg blockElement' style='text-align: center; color: rgb(0, 0, 0); border: 0px; cursor: wait; height: 100%;'><div class='blockui' style='-webkit-box-shadow: none'><span>Đang tải dữ liệu...</span><span><div class='kt-spinner kt-spinner--v2 kt-spinner--success '></div></span></div></div>"
            },
            lengthMenu: [ 10, 20, 50, 75, 100 ],
            pageLength: 10,
            columns: [
                {data: 'id', orderable: true},
                {data: 'subject_name', orderable: false},
                {data: 'subject_code', orderable: true},
                {data: 'skill_code', orderable: true},
                {data: 'department', orderable: false},
                {data: 'min_student', orderable: true, searchable: true},
                {data: 'max_student', orderable: true, searchable: true},
                {data: 'action', orderable: false},
            ]
        });

        $('table#example').on('click','.btn-sync-limit-student', function () {
            let minStudent = $($(this).closest('tr').find('input[name=min_student]')).val();
            let maxStudent = $($(this).closest('tr').find('input[name=max_student]')).val();
            let idSubject = $(this).attr('data-id');
            let subjectCode = $(this).attr('data-subject_code');
            let _check_action = confirm("Bạn chắc chắn muốn cập nhập môn học \"" + subjectCode + "\"");
            if (_check_action == true) {
                $.ajax({
                    dataType: 'json',
                    type: 'POST',
                    url: '{{route('admin.subject.update_mumber_student')}}',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "id": idSubject,
                        "min_student": minStudent,
                        "max_student": maxStudent
                    },
                    beforeSend: function(){
                        KTApp.block('.component_datatable', {
                            overlayColor: '#000000',
                            type: 'v2',
                            state: 'success',
                            message: 'Đang xử lý dữ liệu...'
                        });
                    },
                    success: function ( data ) {
                        KTApp.unblock('.component_datatable');
                        alert(data.message);
                    }, 
                    error: function ( data ) {
                        KTApp.unblock('.component_datatable');
                        alert(data.responseJSON.message);
                        // console.log(2, data);
                    }
                });
            }
        });

        
        $('#department_id').change(function() { 
            dataFilter.department_id = $(this).val();
            table.ajax.reload();
        });

        $('#term_check_id').change(function() { 
            dataFilter.term_check_id = $(this).val();
            table.ajax.reload();
        });
        
        $('.btn-update-service').click(() => {
            let date = $('.data-form #date').val();
            let termId = $('.data-form #term_id').val();
            let dateArr = date.split(" - ");

            $.ajax({
                dataType: 'json',
                type: 'POST',
                url: '{{route('admin.schedule.updateTimeChangeGroup')}}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "service_name": 'chuyen-lich-hoc',
                    "start_day": dateArr[0],
                    "end_day": dateArr[1],
                    "term_id": termId
                },
                beforeSend: function(){
                    KTApp.block('.data-form', {
                        overlayColor: '#000000',
                        type: 'v2',
                        state: 'success',
                        message: 'Đang cập nhập dữ liệu...'
                    });
                },
                success: function ( data ) {
                    KTApp.unblock('.data-form');
                    alert(data.message);
                }, 
                error: function ( data ) {
                    KTApp.unblock('.data-form');
                    alert(data.responseJSON.message);
                    // console.log(2, data);
                }
            });
        });
    </script>
@endsection

@section('css')
<style>
    .custom-switch.custom-switch-md .form-check-input {
        width: 20px;
        height: 20px;
    }
    .custom-switch.custom-switch-md .form-check-label {
        padding: 4px 15px !important;
    }

</style>
@endsection
