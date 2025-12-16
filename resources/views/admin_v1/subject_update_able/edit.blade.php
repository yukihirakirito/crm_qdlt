@extends('layouts.admin_v1.main')
@section('title', 'Chỉnh sửa môn thay thế')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">    
                <div class="row w-100">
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
                <form 
                    action="{{route('admin.subject_update_able.update', ['old_subject_code' => $subjectUpdateAble['old_subject_code']])."?decision_id=".$subjectUpdateAble['decision_id'] }}" 
                    enctype="multipart/form-data"
                    method="post" 
                >
                    @csrf
                    <div class="col-lg-12">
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
                    <div class="form-group ">
                        <label for="inputTerm">Tên môn thay thế: </label>
                        <select style="pointer-events: none" name="old_subject_code" data-type="subject_id" id="subject_id" class="form-control" readonly>
                            @foreach($subjects as $subject)
                                <option 
                                    value="{{$subject->subject_code}}" 
                                    {{ ($subject->subject_code == $subjectUpdateAble->old_subject_code ? "selected" : "") }}
                                    readonly
                                >
                                    {{ $subject->subject_code . ' - ' . $subject->subject_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="inputType">Tên môn có thể thay thế: </label>
                        <select name="new_subject_code" id="list_new_subject" class="form-control" readonly>
                            @foreach($subjects as $subject_change)
                            <option
                                value="{{$subject_change->subject_code}}"
                                {{ (in_array($subject_change->subject_code, $subject_checked) ? "selected" : "") }}
                                readonly
                            >
                                {{$subject_change->subject_code}} - {{$subject_change->subject_name}}
                            </option>
                            @endforeach                        
                        </select>
                    </div>  
                    
                    <div class="form-group">
                        <label for="inputTerm">Chọn quyết định: </label>
                        <div class="box-flex">
                            <select name="decision_id_change" data-type="decision_id" id="decision_id" class="form-control">
                                @foreach($decisions as $decision)
                                    <option
                                    {{$decision->id ==$subjectUpdateAble->decision_id ? "selected" : "" }}
                                    value="{{$decision->id}}" >{{$decision->name}}</option>
                                
                                @endforeach
                            </select>        
                        </div>
                    </div>

                    <div class="form-group ">
                        <button type="submit" id="submit" class="btn btn-primary">Chỉnh sửa</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    {{-- {{dd(implode(',', $subjects->pluck('subject_code')->toArray()))}} --}}
</div>
@endsection
@section('js')
<script src="{{ asset('/css/Dual-List-Box-Plugin-jQuery-Multi/dist/multi.min.js') }}"></script>
<script> 
    $('select[name=old_subject_code]').attr('readonly');

    $('.non-selected-wrapper option').each(function() {
        var optionValue = $(this).val().toLowerCase();
        
        if (optionValue.indexOf(inputValue) !== -1) {
            $(this).attr("disabled", "disabled");
        } else {
            $(this).removeAttr("disabled");
        }
    });
    $(this).addClass('text-danger');


    $('#subject_id').change(function() {
        var inputValue = $(this).val().toLowerCase();
        console.log('inputValue: ', inputValue);
        $('#list_new_subject option').each(function() {
            var optionValue = $(this).val().toLowerCase();
            
            if (optionValue.indexOf(inputValue) !== -1) {
                $(this).attr("disabled", "disabled");
            } else {
                $(this).removeAttr("disabled");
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