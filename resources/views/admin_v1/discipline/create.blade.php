@extends('layouts.admin_v1.main')
@section('title', 'Thêm quyết định')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Khen thưởng và kỉ luật</span>
@endsection
@section('content')
<div class="row">
    <div class="col-lg-5">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Nội dung
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                @if(session('status'))
                    <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                        <div class="alert-text">{{ session('status')['messages'] }}</div>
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
                <form action="{{route('admin.discipline.store')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="">Học kỳ</label><span class="kt-font-danger">*</span>
                        <select name="term_id" class="form-control">
                            @foreach($terms as $term)
                                <option value="{{$term->id}}" {{old('term_id') == $term->id ? 'selected':null}}>
                                    {{$term->term_name}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Loại quyết định</label><span class="kt-font-danger">*</span>
                        <select name="type" class="form-control">
                            @foreach($array as $item)
                                <option value="{{$item['value']}}" {{old('type') == $item['value'] ? 'selected':null}}>{{$item['title']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Tên quyết định</label><span class="kt-font-danger">*</span>
                        <input type="text" class="form-control" name="decision_name" id="decision_name" value="{{old('decision_name')}}" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label for="">Danh sách sinh viên</label><span class="kt-font-danger">*</span>
                        <input type="file" class="form-control" name="users" accept=".xlsx">
                        <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<a href="{{asset('/example/import/discipline_example.xlsx')}}" class="kt-link kt-font-danger"><small>Nhấn vào đây để tải xuống file mẫu</small></a>
                    </div>
                    <div class="form-group">
                        <label for="">Số quyết định</label><span class="kt-font-danger">*</span>
                        <input type="text" class="form-control" name="decision_no" id="so_quyet_dinh" value="{{old('decision_no')}}" autocomplete="off">
                    </div>
                        <div class="form-group">
                        <label for="">Quyết định từ</label><span class="kt-font-danger">*</span>
                        <select name="quyet_dinh_tu" class="form-control">
                            <option value="{{ env('CAMPUS_NAME') }}" {{old('quyet_dinh_tu') == env('CAMPUS_NAME') ? 'selected':null}}>{{ env('CAMPUS_NAME') }}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Người ký</label><span class="kt-font-danger">*</span>
                        <select name="signee" class="form-control">
                            <option value="{{ env('HEADMASTER_NAME') }}" selected> {{ env('HEADMASTER_NAME')}} </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Ngày ký</label><span class="kt-font-danger">*</span>
                        <input type="text" class="form-control" name="date_of_decision" id="ngay_ky" value="{{old('date_of_decision')}}" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label for="">File quyết định</label><span class="kt-font-danger">*</span>
                        <input type="file" class="form-control" name="file" accept=".pdf">
                        <small>Chỉ được tải lên pdf</small>
                    </div>
                    <div class="form-group">
                        <label for="">Ngày có hiệu lực</label><span class="kt-font-danger">*</span>
                        <input type="text" class="form-control" name="date_affected" id="date_affected" value="{{old('date_affected')}}" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label for="">Ghi chú</label>
                        <textarea name="note" id="" rows="3" class="form-control">{{old('note')}}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Tạo mới</button>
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
