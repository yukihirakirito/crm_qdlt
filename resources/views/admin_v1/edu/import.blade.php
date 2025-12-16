@extends('layouts.admin_v1.main')
@section('title', 'Quản lý đào tạo')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Import điểm</a>
@endsection
@section('content')
    <div class="col-lg-8">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                @if(session('status'))
                    <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                        <div class="alert-text">{!!  session('status')['messages']  !!}</div>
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
                <form action="{{route('admin.edu.import.store')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="">Chọn học kỳ</label><span class="kt-font-danger">*</span>
                        <select class="form-control" name="term_id" id="term_id" required>
                            @foreach($terms as $term)
                                <option value="{{$term->id}}" {{request('term_id') == $term->id ? 'selected':null}}>{{$term->term_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Chọn khoá học</label><span class="kt-font-danger">*</span>
                        <select class="form-control" name="course_id" id="course_id" required>
                            <option></option>
                            @foreach($course as $item)
                                <option value="{{$item->id}}">{{$item->psubject_code}} - {{$item->psubject_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group kt-hide" id="hide_group">
                        <label for="">File import</label><span class="kt-font-danger">*</span>
                        <input type="file" class="form-control" name="users" accept=".xlsx" required>
                        <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<a id="link_download" href="#" class="kt-link kt-font-danger"><small>Nhấn vào đây để tải xuống file mẫu</small></a><br>
                        <button type="submit" class="btn btn-primary">Import điểm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#term_id').change(function (e) {
            let val = $(this).val();
            location.href = "{{route('admin.edu.import.form')}}?term_id=" + val;
        });
        $('#course_id').select2({
            'placeholder':'Chọn khoá học',
            'width':'100%',
        }).change(function (e) {
            $('#hide_group').removeClass('kt-hide');
            let course_id = $(this).val();
            let url = "{{route('admin.edu.import.download.example')}}/";
            $('#link_download').attr('href',url + course_id);
        });

    </script>
@endsection
