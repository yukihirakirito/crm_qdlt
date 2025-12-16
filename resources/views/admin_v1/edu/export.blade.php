@extends('layouts.admin_v1.main')
@section('title', 'Sổ điểm')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Export điểm</a>
@endsection
@section('content')
    <div class="col-lg-8">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Export điểm
                    </h3>
                </div>
            </div>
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
                <form action="{{route('admin.edu.export.download')}}" method="post" enctype="multipart/form-data">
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
                        <label for="">Chọn môn học</label><span class="kt-font-danger">*</span>
                        <select class="form-control" name="course_id" id="course_id" required>
                            <option></option>
                            @foreach($course as $item)
                                <option value="{{$item->id}}" {{request('course_id') == $item->id ? 'selected':null}}>{{$item->psubject_code}} - {{$item->psubject_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Chọn lớp học</label><span class="kt-font-danger">*</span>
                        <select class="form-control" name="group_id" id="group_id">
                            <option></option>
                            @foreach($groups as $group)
                                <option value="{{$group->id}}">{{$group->group_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="final-grade-score" name="display" class="custom-control-input" value="0">
                            <label class="custom-control-label" for="final-grade-score">Bảng điểm cuối</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="component-grade-score" name="display" class="custom-control-input" value="1">
                            <label class="custom-control-label" for="component-grade-score">Điểm thành phần</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Export điểm</button>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#course_id').select2({
            'placeholder':'Chọn khoá học',
            'width':'100%',
        }).change(function (e) {
            let course_id = $(this).val();
            let term_id = $('#term_id').val();
            location.href = "{{route('admin.edu.export.form')}}?course_id=" + course_id + `&term_id=${term_id}`;
        });
        $('#group_id').select2({
            'placeholder':'Tất cả',
            'width':'100%',
        });
        $('#term_id').change(function () {
            let term_id = $(this).val();
            location.href = "{{route('admin.edu.export.form')}}?term_id=" + term_id;
        })
    </script>
@endsection
