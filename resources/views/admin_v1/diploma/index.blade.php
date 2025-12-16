@extends('layouts.admin_v1.main')
@section('title', 'Quản lý văn bằng')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Quản lý văn bằng</a>
@endsection
@section('content')
<div class="row">
   <div class="col-12">
    <div class="kt-portlet">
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
                    <div class="alert-text">{!!  session('status')['messages']  !!}</div>
                </div>
            @endif
        </div>

        <div class="kt-portlet__body">
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="curiculumn_id">Khung</label>
                    <select name="curiculumn_id" data-type="curiculumn_id" id="curiculumn_id" class="form-control">
                        <option value="0">Tất cả</option>
                        @foreach ($curriculums as $curriculum)
                        <option value="{{$curriculum->id}}">{{$curriculum->name}}</option> 
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="study_status">Trạng thái sinh viên</label>
                    <select name="study_status" id="study_status" class="form-control" style="height: 36px;">
                        <option value="">Tất cả</option>
                        @php
                            $study_status = config('status')->trang_thai_hoc; 
                        @endphp

                        @foreach ($study_status as $key => $status)
                        <option value="{{$key}}">{{$status['value']}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="is_van_bang">Trạng thái bằng</label>
                    <select name="is_van_bang"  id="is_van_bang" class="form-control" style="height: 36px;">
                        <option value="-1">Tất cả</option>
                        <option value="1">Đã có</option>
                        <option value="0">Chưa có</option>
                    </select>
                </div>

                <div class="form-group col-md-3">
                    <label for="graduation_campaign">Đợt tốt nghiệp</label>
                    <select name="graduation_campaign"  id="graduation_campaign" class="form-control" multiple>
                        <option value="">Tất cả</option>
                        @foreach ($graduationCampaigns as $graduationCampaign)
                            <option value="{{$graduationCampaign->id}}">{{$graduationCampaign->name}}</option>  
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-3">
                    <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#importModal">Tải lên danh sách văn bằng</button>
                </div>
                <div class="form-group col-md-3">
                    <form action="{{route ('admin.diploma.export')}}" method="GET">  
                        <input type="hidden" name="search_curiculumn_id" id="search_curiculumn_id">
                        <input type="hidden" name="search_study_status" id="search_study_status">
                        <input type="hidden" name="search_is_van_bang" id="search_is_van_bang">
                        <input type="hidden" name="search_graduation_campaign" class="search_graduation_campaign">
                        <button type="submit" class="btn btn-success btn-block">Xuất dữ liệu</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="kt-portlet__body">
            <div class="table-responsive table-hover">
                <table class="table" id="table-2">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>MÃ SINH VIÊN</th>
                            <th>HỌ TÊN</th>
                            <th>SỐ BẰNG</th>
                            <th>TRẠNG THÁI BẰNG THPT</th>
                            <th>HÀNH ĐỘNG</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
        

        {{-- Modal import --}}
        <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importModalLabel">Tải lên danh sách văn bằng tốt nghiệp</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{route('admin.diploma.import')}}" enctype="multipart/form-data" method="post" id="diploma_import">
                            @csrf
                            <div class="row">
                                <div class="col-12">
                                    <div class="alert alert-warning d-flex align-items-center p-3">
                                        <div class="d-flex flex-column">
                                            <h5 class="mb-1 text-dark"><b>Chú thích</b></h5>
                                            <p>
                                                <span class="ml-2">+ Mã sinh viên: Mã số sinh viên của sinh viên</span> <br>
                                                <span class="ml-2">+ Số bằng: Số bằng của bằng tốt nghiệp</span> <br>
                                            </p>
                                        </div>
                                    </div>
                                </div>
    
                                <div class="col-12">
                                    <div class="form-group">
                                        <input class="form-control" type="file" name="file" accept=".xlsx,.xls">
                                        <br>
                                        <i class="mt-2">                             
                                            <a href="{{asset('/example/import/import_diploma_example.xlsx')}}">
                                                <span class="ml-2">
                                                    <i class="fa fa-download"></i>
                                                    Tải file mẫu
                                                </span>
                                            </a>
                                        </i>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button"  class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="submit" form="diploma_import" class="btn btn-primary">Tải lên</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal update --}}
        <div class="modal fade" id="EditModal" tabindex="-1" aria-labelledby="EditModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="EditModalLabel">Chỉnh sửa</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{route('admin.diploma.updateSoBang')}}" method="post" id="form_update">
                            @csrf
                            <input type="hidden" name="user_code" id="user_code_update">

                            <div class="form-group">
                                <p><span>Họ tên: </span> <span class="font-weight-bolder" id="full_name_update"></span></p>
                                <p><span>MSSV: </span> <span class="font-weight-bolder" id="user_code_span_update"></span></p>
                            </div>
                            <div class="form-group">
                                <label for="">Số bằng tốt nghiệp THPT</label>
                                <input type="text" class="form-control" name="so_bang" id="so_bang_update">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button"  class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="submit" form="form_update" class="btn btn-primary">Chỉnh sửa</button>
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
    function handleBeforeShowUpdateModal(user_code, full_name, so_bang) {
        $("#user_code_update").val(user_code);
        $("#full_name_update").text(full_name);
        $("#user_code_span_update").text(user_code);
        $("#so_bang_update").val(so_bang ?? '');

        $("#EditModal").modal('show');
    }

    $(function (){
        // init data
        let curiculumn_id = null;
        let study_status = null;
        let is_van_bang = null;
        let graduation_campaign = null;


        const table = $('#table-2').DataTable({
            "processing": true,
            "serverSide": true,
            "searching": false,
            "lengthChange": false,
            ajax: {
                type: 'GET',
                url: '{{route('admin.diploma.datatable')}}',
                data: (data) => {
                    data.curiculumn_id = curiculumn_id;
                    data.study_status = study_status;
                    data.is_van_bang = is_van_bang;
                    data.graduation_campaign = graduation_campaign;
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
                { "data": "user_code" },
                { "data": "full_name" },
                { "data": "so_bang" },
                { "data": "is_van_bang" },
                {
                    name: "action", orderable: false,
                    render: function(data, type, row) {
                        let html = `<button class="btn btn-warning font-weight-bolder" onclick="handleBeforeShowUpdateModal('${row.user_code}', '${row.full_name}', '${row.so_bang ?? ''}')">Chỉnh sửa</button>`;

                        return html;
                    }
                }
            ]
        });

        $("#curiculumn_id").select2({
            'placeholder': 'Chọn khung',
            'width': '100%',
        });

        $("#curiculumn_id").change(function(e) {
            curiculumn_id = $("#curiculumn_id").val();
            $("#search_curiculumn_id").val(curiculumn_id)
            table.ajax.reload();
        })

        $("#study_status").change(function(e) {
            study_status = $("#study_status").val();
            $("#search_study_status").val(study_status)
            table.ajax.reload();
        })

        $("#is_van_bang").change(function(e) {
            is_van_bang = $("#is_van_bang").val();
            $("#search_is_van_bang").val(is_van_bang)
            table.ajax.reload();
        })

        // select 2 với mã mỗn
        $('#graduation_campaign').select2({
            'placeholder': 'Chọn đợt tốt nghiệp',
            'width': '100%',
            'maximumSelectionLength': 3
        });

        $("#graduation_campaign").change(function(e) {
            graduation_campaign = $("#graduation_campaign").val();
            let graduation_campaign_string = graduation_campaign.join(',');
            $("#search_graduation_campaign").val(graduation_campaign_string)
            table.ajax.reload();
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

