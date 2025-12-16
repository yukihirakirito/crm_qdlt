@extends('layouts.admin_v1.main')
@section('title', 'Thêm mới môn thay thế')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
        
                <form action="{{route('admin.subject_update_able.store')}}" method="post" enctype="multipart/form-data">       
                    @csrf
                    <div class="col-lg-12">
                        @if(session('status'))
                            <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                                <div class="alert-text">{!! session('status')['messages'] !!}</div>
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
                    </div>
                    <div class="form-group">
                        <label for="inputTerm">Môn thay thế: </label>
                        <select class="custom-select" name="old_subject_code" id="old_subject_code">
                            @foreach($subjects as $subject)
                                <option class="option" value="{{$subject->id}}" >{{$subject->subject_code}} ( {{$subject->subject_name}} )</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="inputType">Môn có thể thay thế: </label>
                        <select class="custom-select" name="new_subject_code" id="new_subject_code">
                            @foreach($subjects as $subject_change)
                                <option class="option" value="{{$subject_change->id}}" >{{$subject_change->subject_code}} ( {{$subject_change->subject_name}} )</option>          
                            @endforeach                        
                        </select>
                    </div>                 
                    <div class="form-group">
                        <label for="inputTerm">Quyết định: </label>
                        <div class="box-flex">
                            <select name="decision_id" data-type="decision_id" id="decision_id" class="form-control">
                                <option value="-1">Vui lòng chọn quyết định</option>
                                @foreach($decisions as $decision)
                                    <option value="{{$decision->id}}" >{{$decision->decision_num .'-'. $decision->name}}</option>
                                @endforeach
                            </select>        
                        </div>
                    </div>       
                    <div class="form-check pl-0">
                        <input class="form-check-input ml-0" type="checkbox" name="addDecision" value="noneChecked" id="defaultCheck1"> 
                        <span class="ml-4">Thêm quyết định mới</span>
                    </div>
                   
                    <div class="decision" id="decision" style="display: none">
                        <div class="form-group mt-2">
                            <label for="inputTerm">Học kỳ</label>
                            <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                                @foreach($terms as $term)
                                    <option value="{{$term->id}}" >
                                        {{$term->term_name}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                 

                        <div class="form-group">
                            <label for="">Số quyết định</label><span class="kt-font-danger">*</span>
                            <input type="text" class="form-control" name="so_quyet_dinh" id="so_quyet_dinh" value="{{old('so_quyet_dinh')}}">
                        </div>
                        <div class="form-group">
                            <label for="">Quyết định từ</label><span class="kt-font-danger">*</span>
                            <select name="quyet_dinh_tu" class="form-control">
                                <option value="{{ env('CAMPUS_NAME') }}" {{old('quyet_dinh_tu') == env('CAMPUS_NAME') ? 'selected':null}}>{{ env('CAMPUS_NAME') }}</option>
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
                    </div>

                    <div class="form-group mt-2">
                        <button type="submit" id="submit" class="btn btn-primary">Tạo mới</button>
                    </div>
                </form>
                    
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
    <script>
        $(document).ready(function() {
            $('#ngay_ky, #date_affected').datepicker({
                format:'yyyy-mm-dd',
                todayHighlight: true,
            });
            $('#so_quyet_dinh').inputmask({mask:"9",repeat:10,greedy:!1})
            $('.non-selected-wrapper option').each(function() {
                var optionValue = $(this).val().toLowerCase();
            
                var isDisabled = inputValue.some(function(inputValue) {
                    return optionValue.indexOf(inputValue) !== -1;
                });
                if (isDisabled) {
                    $(this).addClass("disabled", "disabled");
                } else {
                    $(this).removeClass("disabled");
                }
            });

            function loadSelectSubject() {
                $('#decision_num').select2({
                    ajax: {
                        url: '{{ route('admin.subject_update_able.loadSelectSubject') }}',
                        dataType: 'json',
                        data: {
                            subject_id: $('.form-group #term_id').val(),
                            subject_code: $('.form-group #decision_type').val()
                        },
                        processResults: function (data) {
                            return {
                                results: data,
                            };
                        }
                        // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
                    }
                });
            } 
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
    <link rel="stylesheet" href="{{ asset('/css/Dual-List-Box-Plugin-jQuery-Multi/dist/multi.min.css') }}">
    <style>
        
        .multi-wrapper .non-selected-wrapper, .multi-wrapper .selected-wrapper {
            min-height: 400px;
        }
        .multi-wrapper .item {
            font-weight: bold;
            /* color: #333; */
        }

        .non-selected-wrapper .item.selected {
            color: #666;
            /* font-weight: normal; */
        }

        .non-selected-wrapper .item.disabled {
            color: #fd397a;
        }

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
            border: 1px solid #ccc;
            border-radius: 5px;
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

    </style>
@endsection