@extends('layouts.admin_v1.main')
@section('title', 'Quản lý survey')
@section('content')
<div class="kt-portlet kt-portlet--mobile">
    <div class="kt-portlet__head">
        <div class="kt-portlet__head-label">
            <h3 class="kt-portlet__head-title">
                Danh sách survey
            </h3>
        </div>
        <div class="kt-portlet__head-toolbar">
            <div class="kt-portlet__head-actions">
                <button class="btn btn-primary" data-toggle="modal" data-target="#createNewSurvey">Thêm mới survey</button>
            </div>
        </div>
    </div>
    <div class="kt-portlet__body">
        <div class="form-row">
            <div class="col-lg-10 col-md-12">
                <div class="row">
                    <div class="col-lg-4 col-md-4 form-group">
                        <label for="statusSurvey">Trạng thái</label>
                        <select class="form-control" name="statusSurvey" id="statusSurvey">
                            <option value="-1">Trạng thái</option>
                            @for ($i = 0; $i < count($surveyStatus); $i++)
                                <option value="{{ $i }}">
                                    {{ ("$surveyStatus[$i]") }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@if (session()->has('reports'))
    <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__body">
            @foreach(session('reports') as $report)
                @if($report['status'] === 'create')
                    <p class="text-success bg-dark">{!! $report['msg'] !!}</p>
                @elseif($report['status'] === true)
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
<div class="kt-portlet">
    @if(session('status'))
        <div class="alert alert-solid-{{ session('status')['type'] }} alert-bold" role="alert">
            <div class="alert-text">{{ session('status')['messages'] }}</div>
        </div>
    @endif
    <div class="kt-portlet kt-portlet--mobile component_datatable">
        <div class="kt-portlet__body">
            <table id="example" class="table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tên survey</th>
                        <th>ID survey</th>
                        <th>Thời gian</th>
                        <th>Số lượng câu</th>
                        <th>Trạng Thái</th>
                        <th>Thời gian tạo</th>
                        <th>Tỉ lệ</th>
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

<div class="modal fade" id="createNewSurvey" tabindex="-1" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-lg  modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Thêm mới survey</h5>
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
                        <select class="form-control" name="surveyType" id="surveyType">
                            <option value="-1">Survey</option>
                            @foreach($listSurvey as $survey)
                                <option 
                                    data-name="{{$survey->surveyls_title}}"
                                    data-question="{{$survey->questions_num}}"
                                    data-date="{{(" $survey->start_date - $survey->end_date ")}}"
                                    value="{{ $survey->sid }}"
                                >
                                    {{ ("$survey->surveyls_title -- $survey->sid") }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-12">
                        <label for="surveyName">Tên survey</label>
                        <input id="surveyName" name="surveyName" class="form-control" value="">
                    </div>
                    <div class="form-group col-md-12">
                        <label for="surveyQuestion">Số lượng câu hỏi</label>
                        <input readonly class="form-control" name="surveyQuestion" id="surveyQuestion">
                    </div>
                    <div class="form-group col-md-12">
                        <label for="surveyTime">Thời gian</label>
                        <input readonly class="form-control" name="surveyTime" id="surveyTime">
                    </div>
                    <div class="form-group col-md-12">
                        <label for="file">Danh sách sinh viên</label>
                        <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv">
                        <small><b>Lưu ý: </b>File import lên chỉ có mã sinh viên, tại cột <b>A</b></small></a>
                    </div>
                    <div class="form-group col-md-12" id="hiddenAlert" style="display: none">
                        <small><b class='text-danger'>Survey chưa có thời gian bắt đầu và kết thúc. Vui lòng kiểm tra lại!</b></small></a>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button id="btn-confirm" class="btn btn-primary btn-update-planer" >Tạo đợt survey mới</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

@section('js')
    <script>
        $('#statusSurvey').select2({
            placeholder: 'Trạng thái',
            width: '100%',
        });

        $('#surveyType').select2({
            placeholder: 'Danh sách survey',
            width: '100%',
        });
        
        // Chọn survey
        $('.form-group').on('change','#surveyType', function(e) {
            e.preventDefault();

            var _this = $('option:selected', this).attr('data-name');
            var questionNum = $('option:selected', this).attr('data-question');
            var date = $('option:selected', this).attr('data-date');
            $('#surveyName').val(_this);
            $('#surveyQuestion').val(questionNum);
            $('#surveyTime').val(date);

            var dateTrim = date.trim();
            if(dateTrim == null || dateTrim == '' || dateTrim == '-'){
                var hiddenAlert = document.getElementById('hiddenAlert');
                hiddenAlert.style.display = "block";
                var button = document.getElementById('btn-confirm');
                button.disabled = true;
            } else {
                var hiddenAlert = document.getElementById('hiddenAlert');
                hiddenAlert.style.display = "none";
                var button = document.getElementById('btn-confirm');
                button.disabled = false;
            }
        });
        
        // Lọc theo trạng thái
        $('.form-group').on('change','#statusSurvey', function(e) {
            e.preventDefault();

            dataFilter.survey_status = $(this).val();
            table.ajax.reload();
        });

        var dataFilter = {
            survey_status : '',
        };

        // datatable
        var table = $("#example").DataTable({
            processing: true,
            serverSide: true,
            searchDelay: 150,
            ajax: {
                type: 'GET',
                url: '{{route('admin.survey.surveyDatatable')}}',
                data: (data) => {
                    data.survey_status = dataFilter.survey_status;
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
                {data: "survey_name", orderable: true},
                {data: "survey_id", orderable: true},
                {data: "time", orderable: true},
                {data: "question_num", orderable: false},
                {data: "is_active", orderable: true, searchable: true},
                {data: "created_at_new", orderable: false},
                {data: "ratio", orderable: false},
            ]
        });

        // thay đổi trạng thái đóng mở
        $('table#example').on('click', '.change-status', function () {
            let checkStatus = $(this).is(':checked');
            let survey_id = $(this).attr('data-id');

            $.ajax({
                dataType: 'json',
                type: 'POST',
                url: '{{ route('admin.survey.changeStatusSurvey') }}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "status": checkStatus,
                    "survey_id": survey_id,
                },
                beforeSend: function(){
                    KTApp.block('.component_datatable', {
                        overlayColor: '#000000',
                        type: 'v2',
                        state: 'success',
                        message: 'Đang Xử lý dữ liệu...'
                    });
                },
                success: function ( data ) {
                    KTApp.unblock('.component_datatable');
                    // alert(data.message);
                }, 
                error: function ( data ) {
                    KTApp.unblock('.component_datatable');
                    alert(data.responseJSON.message);
                    // console.log(2, data);
                }
            });
        });
    </script>
@endsection

@section('css')
    <style>
        #createNewSurvey .modal-lg{
            max-width: 1200px !important;
        }

        .custom-switch.custom-switch-sm .custom-control-label {
            padding-left: 1rem;
            padding-bottom: 1rem;
        }

        .custom-switch.custom-switch-sm .custom-control-label::before {
            height: 1rem;
            width: calc(1rem + 0.75rem);
            border-radius: 2rem;
        }

        .custom-switch.custom-switch-sm .custom-control-label::after {
            width: calc(1rem - 4px);
            height: calc(1rem - 4px);
            border-radius: calc(1rem - (1rem / 2));
        }

        .custom-switch.custom-switch-sm .custom-control-input:checked ~ .custom-control-label::after {
            transform: translateX(calc(1rem - 0.25rem));
        }

        /* for md */

        .custom-switch.custom-switch-md .custom-control-label {
            padding-left: 2rem;
            padding-bottom: 1.5rem;
        }

        .custom-switch.custom-switch-md .custom-control-label::before {
            height: 1.5rem;
            width: calc(2rem + 0.75rem);
            border-radius: 3rem;
        }

        .custom-switch.custom-switch-md .custom-control-label::after {
            width: calc(1.5rem - 4px);
            height: calc(1.5rem - 4px);
            border-radius: calc(2rem - (1.5rem / 2));
        }

        .custom-switch.custom-switch-md .custom-control-input:checked ~ .custom-control-label::after {
            transform: translateX(calc(1.5rem - 0.25rem));
        }

        /* for lg */

        .custom-switch.custom-switch-lg .custom-control-label {
            padding-left: 3rem;
            padding-bottom: 2rem;
        }

        .custom-switch.custom-switch-lg .custom-control-label::before {
            height: 2rem;
            width: calc(3rem + 0.75rem);
            border-radius: 4rem;
        }

        .custom-switch.custom-switch-lg .custom-control-label::after {
            width: calc(2rem - 4px);
            height: calc(2rem - 4px);
            border-radius: calc(3rem - (2rem / 2));
        }

        .custom-switch.custom-switch-lg .custom-control-input:checked ~ .custom-control-label::after {
            transform: translateX(calc(2rem - 0.25rem));
        }

        /* for xl */

        .custom-switch.custom-switch-xl .custom-control-label {
            padding-left: 4rem;
            padding-bottom: 2.5rem;
        }

        .custom-switch.custom-switch-xl .custom-control-label::before {
            height: 2.5rem;
            width: calc(4rem + 0.75rem);
            border-radius: 5rem;
        }

        .custom-switch.custom-switch-xl .custom-control-label::after {
            width: calc(2.5rem - 4px);
            height: calc(2.5rem - 4px);
            border-radius: calc(4rem - (2.5rem / 2));
        }

        .custom-switch.custom-switch-xl .custom-control-input:checked ~ .custom-control-label::after {
            transform: translateX(calc(2.5rem - 0.25rem));
        }



        .custom-control-input:focus~.custom-control-label::before {
            border-color: #5ecd77 !important;
            box-shadow: 0 0 0 0.2rem rgb(100, 255, 45, 0.25) !important;
        }

        .custom-control-input:checked~.custom-control-label::before {
            border-color: #5ecd77 !important;
            background-color: #5ecd77 !important;
        }

        .custom-control-input:active~.custom-control-label::before {
            background-color: #5ecd77 !important;
            border-color: #5ecd77 !important;
        }

        .custom-control-input:focus:not(:checked)~.custom-control-label::before {
            border-color: #d5d5d5dd !important;
            box-shadow: 0 0 0 0.2rem rgb(182, 195, 182, 0.25) !important;
        }

        .custom-control-input-green:not(:disabled):active~.custom-control-label::before {
            background-color: #5ecd77 !important;
            border-color: #5ecd77 !important;
        }

        #setPlanFeedback .modal-lg,
        #filterModal .modal-lg{
            max-width: 1200px !important;
        }

        .img-svg-custom span{
            filter: invert(66%) sepia(51%) saturate(2878%) hue-rotate(197deg) brightness(104%) contrast(97%);
            display: block;
            min-width: 20px;
            min-height: 20px;
            background-repeat: no-repeat;
            background-position: center;
        }
        .img-svg-custom button:hover > span{
            filter: brightness(0) invert(1);
        }
        
        #filterModal .noUi-pips-horizontal{
            height: auto;
        }

        #kt_slider_soft_limits.col-9, #kt_slider_soft_percent.col-9 {
            margin-top: 10px;
        }

        .group-input-noUiSlider .input-left {
            display: inline-block;
        }

        .group-input-noUiSlider .input-right {
            display: inline-block;
            margin-left: 15px;
        }

        .clear-both {
            clear: both;
        }
        .group-input-noUiSlider input::-webkit-outer-spin-button,
        .group-input-noUiSlider input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        .group-input-noUiSlider input[type=number] {
            -moz-appearance: textfield;
        }
    </style>    
@endsection