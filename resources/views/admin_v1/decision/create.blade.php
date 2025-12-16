@extends('layouts.admin_v1.main')
@section('title', 'Thêm mới quyết định')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                @if($errors->any())
                    <div class="alert alert-danger alert-bold" role="alert">
                        <div class="alert-text">
                            @foreach($errors->all() as $error)
                                {{ $error }}<br>
                            @endforeach
                        </div>
                    </div>
                @endif
                <form action="{{route('admin.decision.store')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group col-md-7">
                        <label for="inputTerm">Kỳ</label>
                        <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                            @foreach($terms as $term)
                                <option value="{{$term->id}}" >{{$term->term_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-7">
                        <label for="inputType">Loại quyết định</label>
                        <select name="decision_type" data-type="decision_type" id="decision_type" class="form-control">
                            @foreach($decision_types as $value)
                                <option value="{{$value['key']}}">{{$value['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-7">
                        <label for="">Danh sách sinh viên</label><span class="kt-font-danger">*</span>
                        <input type="file" class="form-control" name="users" accept=".xlsx">
                        <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<a href="{{asset('/example/import/update_student_status.xlsx')}}" class="kt-link kt-font-danger"><small>Nhấn vào đây để tải xuống file mẫu</small></a>
                    </div>
                    <div class="form-group col-md-7">
                        <label for="">Số quyết định</label><span class="kt-font-danger">*</span>
                        <input type="text" class="form-control" name="so_quyet_dinh" id="so_quyet_dinh" value="{{old('so_quyet_dinh')}}">
                    </div>
                    <div class="form-group col-md-7">
                        <label for="">Quyết định từ</label><span class="kt-font-danger">*</span>
                        <select name="quyet_dinh_tu" class="form-control">
                            <option value="{{ env('CAMPUS_NAME') }}" {{old('quyet_dinh_tu') == env('CAMPUS_NAME') ? 'selected':null}}>{{ env('CAMPUS_NAME') }}</option>
                        </select>
                    </div>
                    <div class="form-group col-md-7">
                        <label for="">Người ký</label><span class="kt-font-danger">*</span>
                        <select name="nguoi_ky" class="form-control">
                            <option value="{{ env('HEADMASTER_NAME')}}">{{ env('HEADMASTER_NAME')}}</option>
                        </select>
                    </div>
                    <div class="form-group col-md-7">
                        <label for="">Ngày ký</label><span class="kt-font-danger">*</span>
                        <input type="text" class="form-control" name="drop_out_date" id="ngay_ky" value="{{old('drop_out_date')}}">
                    </div>
                    <div class="form-group col-md-7">
                        <label for="">File quyết định</label><span class="kt-font-danger">*</span>
                        <input type="file" class="form-control" name="file" accept=".pdf">
                        <small>Chỉ được tải lên pdf</small>
                    </div>
                    <div class="form-group col-md-7">
                        <label for="">Ngày có hiệu lực</label><span class="kt-font-danger">*</span>
                        <input type="text" class="form-control" name="date_affected" id="date_affected" value="{{old('date_affected')}}">
                    </div>
                    <div class="form-group col-md-7">
                        <label for="">Ghi chú</label>
                        <textarea name="note" id="" rows="3" class="form-control">{{old('note')}}</textarea>
                    </div>
                    <div class="form-group col-md-7">
                        <button type="submit" class="btn btn-primary">Tạo mới</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
    <script>
        $('#ngay_ky, #date_affected').datepicker({
            format:'yyyy-mm-dd',
            todayHighlight: true,
        });
        $('#so_quyet_dinh').inputmask({mask:"9",repeat:10,greedy:!1})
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
    </style>
@endsection