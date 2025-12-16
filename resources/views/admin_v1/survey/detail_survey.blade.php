@extends('layouts.admin_v1.main')
@section('title', 'Chi tiết survey')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Chi tiết survey
                    </h3>
                </div>
                <div class="kt-portlet__head-toolbar">
                    <div class="kt-portlet__head-actions">
                        <button class="btn btn-primary" data-toggle="modal" data-target="#createImportStudent">Import thêm sinh viên</button>
                    </div>
                </div>
            </div>
            <div class="kt-portlet__body">
                <div class="row">
                    <div class="col-md-7 col-lg-7">
                        <form action="{{ route('admin.survey.updateSurvey') }}" method="post" enctype="multipart/form-data" class="needs-validation" novalidate="">
                            @csrf
                            <div class="row g-3">
                                <div class="mb-3 col-sm-12">
                                    <h4>Thông tin Chi tiết</h4>
                                </div>
                                <div class="mb-3 col-sm-12">
                                    <div class="form-group">
                                        <label for="survey" class="form-label">Survey</label>
                                        <div class="input-group has-validation">
                                            @foreach (($surveyDetail ?? []) as $survey)
                                                <input disabled type="text" class="form-control" name="survey" id="survey" value="{{ ("[$survey->survey_id] - $survey->survey_name") }}">
                                                <input hidden type="text" class="form-control" name="survey" id="survey" value="{{ $survey->id }}">
                                                <input hidden type="text" class="form-control" name="survey_id" id="survey_id" value="{{ $survey->survey_id }}">
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3 col-sm-6">
                                    <label for="questionNum" class="form-label">Số lượng câu hỏi: </label>
                                    @foreach (($surveyDetail ?? []) as $survey)
                                        <input disabled type="text" class="form-control" name="questionNum" id="questionNum" value="{{ $survey->question_num }}">
                                    @endforeach
                                </div>
                                <div class="mb-3 col-sm-6">
                                    <label for="surveyStatus" class="form-label">Trạng thái:</label>
                                    @foreach (($surveyDetail ?? []) as $survey)
                                        @if ($survey->is_active == 1)
                                        {{-- <div class="col-6 btn btn-bold btn-sm btn-font-sm btn-label-success">
                                            Đang hoạt động
                                        </div> --}}
                                            <input disabled type="text" class="form-control text-success font-weight-bold" name="surveyStatus" id="surveyStatus" value="Đang hoạt động">
                                        @else
                                            <input disabled type="text" class="form-control text-danger font-weight-bold" name="surveyStatus" id="surveyStatus" value="Đã kết thúc">
                                        @endif
                                    @endforeach
                                </div>
                                {{-- <div class="mb-3 col-12">
                                    <label for="surveyUrl" class="form-label">Survey Url: </label>
                                    @foreach (($surveyDetail ?? []) as $survey)
                                        <input type="text" class="form-control" name="surveyUrl" id="surveyUrl" value="{{ $survey->survey_url }}">
                                    @endforeach
                                </div> --}}
                                <div class="mb-3 col-12">
                                    <label for="surveyTime" class="form-label">Thời gian: </label>
                                    @foreach (($surveyDetail ?? []) as $survey)
                                        <input disabled type="text" class="form-control" name="surveyTime" id="surveyTime" value="{{ ("$survey->start_date - $survey->end_date") }}">
                                    @endforeach
                                </div>
                            </div>
                            
                            <hr class="my-4">
                            <button class="btn btn-primary btn-update-survey" type="submit">Cập nhập</button>
                        </form>
                        @if (session()->has('reports'))
                            <div class="kt-portlet kt-portlet--mobile">
                                <div class="kt-portlet__body">
                                    @foreach(session('reports') as $report)
                                        @if($report['status'] === true)
                                            <p class="text-success">{!! $report['msg'] !!}</p>
                                        @elseif($report['status'] === false)
                                            <p class="text-danger">{!! $report['msg'] !!}</p>
                                        @else
                                            <p class="text-danger">{!! $report['msg'] !!}</p>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="row">

                </div>
            </div>
        </div>
    </div>
</div>
<div class="kt-portlet">
    @if(session('status'))
        <div class="alert alert-solid-{{ session('status')['type'] }} alert-bold" role="alert">
            <div class="alert-text">{{ session('status')['messages'] }}</div>
        </div>
    @endif
    <div class="kt-portlet kt-portlet--mobile component_datatable">
        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label row" style="width: 100%">
                <h3 class="kt-portlet__head-title col">
                    Nội dung
                </h3>
                <div class="float-right img-svg-custom">
                </div>
            </div>
        </div>
        <div class="kt-portlet__body">
            <table id="example" class="table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Mã sinh viên</th>
                        <th>Tên đăng nhập</th>
                        <th>Trạng Thái</th>
                        <th>Thời gian tạo</th>
                        <th>Thời gian cập nhật</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="9" class="text-secondary text-center">...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="createImportStudent" tabindex="-1" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-lg  modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Import thêm sinh viên cho survey</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.survey.storeSurvey') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="surveyType">Survey</label>
                            @foreach (($surveyDetail ?? []) as $survey)
                                <input readonly type="text" class="form-control" name="surveyType" id="surveyType" value="{{ $survey->survey_id }}">
                                <input hidden type="text" class="form-control" name="surveyId" id="surveyId" value="{{ $survey->id }}">
                            @endforeach
                        </div>
                        <div class="form-group col-md-12">
                            <label for="surveyTime">Thời gian: </label>
                            @foreach (($surveyDetail ?? []) as $survey)
                                <input readonly type="text" class="form-control" name="surveyTime" id="surveyTime" value="{{ ("$survey->start_date - $survey->end_date") }}">
                            @endforeach
                        </div>
                        <div class="form-group col-md-12">
                            <label for="">File import</label><span class="kt-font-danger">*</span>
                            <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv">
                            <small><b>Lưu ý: </b>File import lên chỉ có mã sinh viên, tại cột <b>A</b></small></a>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary btn-update-planer" >Thêm sinh viên</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('js')
    <script>
        const survey_id = '{{ $survey->id }}';
        console.log(survey_id);
        var dataFilter = {
            survey_id : survey_id,
        };
        
        // datatable
        var table = $("#example").DataTable({
            processing: true,
            serverSide: true,
            searchDelay: 150,
            ajax: {
                type: 'GET',
                url: '{{route('admin.survey.surveyDetailDatatable')}}',
                data: (data) => {
                    data.survey_id = dataFilter.survey_id;
                }
            },
            order: [[ 0, "desc" ]],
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
            lengthMenu: [ 10, 20, 50, 75, 100 ],
            pageLength: 10,
            columns: [
                {data: "id", orderable: true},
                {data: "user_code", orderable: true},
                {data: "user_login", orderable: true},
                {data: "status", orderable: false, searchable: true},
                {data: "created_at", orderable: false},
                {data: "updated_at", orderable: false},
            ]
        });
    </script>
@endsection
@section('css')
    <style>
        .custom-lable{
            font-weight: bold;
            text-align: left;
            float: left;
        }

        .custom-imput{
            text-align:left;
            float:left;
        }

        #createImportStudent .modal-lg{
            max-width: 1200px !important;
        }
    </style>
@endsection