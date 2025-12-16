@extends('layouts.admin_v1.main')
@section('title', 'Quản lý quyết định')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Danh sách quyết dịnh</a>
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                <form>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label for="inputTerm">Học kỳ</label>
                            <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                                <option value="-1">Tất cả các kỳ</option>
                                @foreach($terms as $term)
                                    <option value="{{$term->id}}">
                                        {{$term->term_name}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="inputType">Loại quyết định</label>
                            <select name="decision_type" data-type="decision_type" id="decision_type" class="form-control">
                                <option value="-1">Tất cả các loại</option>
                                @foreach($decision_types as $value)
                                    <option value="{{$value['key']}}">{{$value['name']}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="decision_num">Số quyết định</label>
                            <select name="decision_num" data-type="decision_num" id="decision_num" class="form-control">
                                <option value="-1">Vui lòng chọn quyết định</option>
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <button type="button" class="btn btn-primary w-100" id="btn-filter" style="margin-top: 28px;height: 36px;">
                                <i class="fa-solid fa-filter mr-1"></i> Lọc dữ liệu
                            </button>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            {{-- <a href="{{route('admin.decision.create')}}"> --}}
                                <button type="button" class="btn btn-success w-100" style="height: 36px;" data-toggle="modal" data-target="#exampleModal">
                                    <i class="fa-solid fa-folder-plus mr-1"></i> Thêm mới quyết định
                                </button>
                            {{-- </a> --}}
                        </div>
                        <div class="form-group col-md-3">
                            <button type="button" class="btn btn-info w-100" id="exportBtn" style="height: 36px;">
                                <i class="fa-solid fa-file-arrow-down mr-1"></i> Tải xuống danh sách
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tên</th>
                                <th>Loại</th>
                                <th>Kỳ triển khai</th>
                                <th>Số quyết định</th>
                                <th>Người ký</th>
                                <th>Ngày ký</th>
                                <th>Ngày có hiệu lực</th>
                                <th>Người tạo</th>
                                <th>Số lượng sinh viên</th>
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
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Tạo mới quyết định</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">
                        <form action="{{route('admin.decision.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="inputTerm">Kỳ</label>
                                <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                                    @foreach($terms as $term)
                                        <option value="{{$term->id}}" >
                                            {{$term->term_name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="inputType">Loại quyết định</label>
                                <select name="decision_type" data-type="decision_type" id="decision_type" class="form-control">
                                    @foreach($decision_types as $value)
                                        <option value="{{$value['key']}}">{{$value['name']}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Danh sách sinh viên</label><span class="kt-font-danger">*</span>
                                <input type="file" class="form-control" name="users" accept=".xlsx">
                                <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<a href="{{asset('/example/import/update_student_status.xlsx')}}" class="kt-link kt-font-danger"><small>Nhấn vào đây để tải xuống file mẫu</small></a>
                            </div>
                            <div class="form-group">
                                <label for="">Số quyết định</label><span class="kt-font-danger">*</span>
                                <input type="text" class="form-control" name="so_quyet_dinh" id="so_quyet_dinh" value="{{old('so_quyet_dinh')}}">
                            </div>
                            <div class="form-group">
                                <label for="">Quyết định từ</label><span class="kt-font-danger">*</span>
                                <select name="quyet_dinh_tu" class="form-control">
                                    <option value="{{ env('CAMPUS_NAME') }}"> {{ env('CAMPUS_NAME')}} </option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Người ký</label><span class="kt-font-danger">*</span>
                                <select name="nguoi_ky" class="form-control">
                                    <option value="{{ env('HEADMASTER_NAME') }}" selected> {{ env('HEADMASTER_NAME')}} </option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Ngày ký</label><span class="kt-font-danger">*</span>
                                <input type="text" class="form-control" name="drop_out_date" id="ngay_ky" value="{{old('drop_out_date')}}">
                            </div>
                            <div class="form-group">
                                <label for="">File quyết định</label><span class="kt-font-danger">*</span>
                                <input type="file" class="form-control" name="file" accept=".pdf">
                                <small>Chỉ được tải lên pdf</small>
                            </div>
                            <div class="form-group">
                                <label for="">Ngày có hiệu lực</label><span class="kt-font-danger">*</span>
                                <input type="text" class="form-control" name="date_affected" id="date_affected" value="{{old('date_affected')}}">
                            </div>
                            <div class="form-group">
                                <label for="">Ghi chú</label>
                                <textarea name="note" id="" rows="3" class="form-control">{{old('note')}}</textarea>
                            </div>
                            <div class="modal-footer px-0">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                                <button type="submit" class="btn btn-success">Lưu</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
    {{-- <script src="{{ asset('plugins/datatables/datatables.min.js') }}"></script> --}}
    <script>
        $('#ngay_ky, #date_affected').datepicker({
            format:'yyyy-mm-dd',
            todayHighlight: true,
        });
        $('#so_quyet_dinh').inputmask({mask:"9",repeat:10,greedy:!1})

        $('#decision_type').select2({
            'placeholder': 'Chọn loại quyết định',
            'width': '100%',
        });

        $('#term_id').select2({
            'placeholder': 'Chọn loại quyết định',
            'width': '100%',
        });
        
        $('#study_status').select2({
            'placeholder': 'Chọn trạng thái sinh viên',
            'width': '100%',
        });

        if ($('#decision_num').val() == -1) {
            $('.group-btn-control').hide();
        }
        
        $('#exportBtn').click(function(e) {
            e.preventDefault();
            let term_id_export = $('#term_id').val() != -1 ? $('#term_id').val() : null;
            let study_status = $('#study_status').val() != undefined ? $('#study_status').val() : [];
            let decision_num = $('#decision_num').val() != undefined && $('#decision_num').val() != -1 ? $('#decision_num').val() : [];
            
            let url = `{{ route('admin.decision.exportDecision') }}`;
            if (term_id_export) {
                url = url + `?term_id=${term_id_export}`
            }
            study_status.forEach(item => { url += `&study_status[]=${item}`; });
            decision_num.forEach(item => { url += `&decision_num[]=${item}`; });
            
            window.location.href = url;
            $("#modalExport").modal('hide');
        });

        function loadSelect2() {
            $('#decision_num').select2({
                ajax: {
                    url: '{{ route('admin.decision.loadSelect2Decision') }}',
                    dataType: 'json',
                    data: {
                        term_id: $('.form-group #term_id').val(),
                        decision_type: $('.form-group #decision_type').val()
                    },
                    processResults: function (data) {
                        return { results: data };
                    }
                }
            });
        }

        /**
        * DataTable handle
        * @file config/index
        */
        $(function () {
            var term_id = '';
            var decision_type = '';
            var decision_num = '';
            var table = $("#example").DataTable({
                processing: true,
                serverSide: true,
                searchDelay: 150,
                ajax: {
                    type: 'GET',
                    url: '{{route('admin.decision.datatable')}}',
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
                    { data: "_id", orderable: false},
                    { data: "decision_name", orderable: false},
                    { data: "type", orderable: false},
                    { data: "term_name", orderable: false},
                    { data: "decision_num", orderable: false},
                    { data: "signer", orderable: false},
                    { data: "sign_day", orderable: false},
                    { data: "effective_time", orderable: false},
                    { data: "created_by", orderable: false},
                    { data: "total_student", orderable: false, searchable: false},
                    { data: "file", orderable: false},
                    { data: "action", orderable: false, searchable: false},
                ]
            });

            // Event when user click to tab filter
            $('#term_id').change(function() {
                loadSelect2();
                term_id = $(this).val();
                // table.ajax.reload();
            });

            // Thay đổi type
            $('#decision_type').change(function() {
                loadSelect2();
                decision_type = $(this).val();
                // table.ajax.reload();
            });

            // Thay số quyết định
            $('.form-group').on('change','#decision_num', function () {
                decision_num = $(this).val();

                if (decision_num != -1) {
                    $('.group-btn-control').show();
                }
                // table.ajax.reload();
            });
            $('table#example').on('click', '.btn-delete-decision', function () {
                let id = $(this).attr('data-id');
                let _check_action = confirm(`Bạn chắc chắn muốn xóa quyết định #${id}?`);
                if (_check_action == true) {
                    $.ajax({
                        dataType: 'json',
                        type: 'POST',
                        url: '{{route('admin.decision.destroy')}}',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": id,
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
            });

            $('table#example').on('click', '.btn-edit-decision', function () {
                let decision_id = $(this).attr('data-id');
                let _url = '{{ route('admin.decision.index') }}/edit/';
                window.location.href = _url + decision_id;
            });

            $('.form-group').on('click','#btn-filter', function () {
                table.ajax.reload();
            });

            loadSelect2();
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
        
        #example thead th {
            white-space: nowrap;
        }
    </style>
@endsection
