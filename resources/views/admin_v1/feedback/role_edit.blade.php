@extends('layouts.admin_v1.main')
@section('title', 'Chỉnh sửa phân quyền feedback')
@section('content')
    <div class="kt-portlet kt-portlet--tabs">
        <div class="kt-portlet__body">
            <form action="{{route('admin.feedback.role.store')}}" method="post">
                @csrf
                <input type="hidden" name="role_id" value="{{request('id')}}">
                <div class="form-group">
                    <label for="">Tên bộ môn</label>
                    <input type="text" class="form-control" name="name" value="{{$role->name}}">
                </div>
                <div class="form-group">
                    <label for="">Chủ nhiệm bộ môn</label>
                    <select name="master" id="master" class="form-control">
                        <option></option>
                        @foreach($teachers as $teacher)
                            <option value="{{$teacher->user_login}}" {{$teacher->user_login == $role->master ? 'selected':null}}>{{$teacher->user_login}} - {{$teacher->full_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Các môn trong bộ môn</label>
                    <select name="subject[]" id="subject" class="form-control" multiple>
                        <option></option>
                        @foreach($subjects as $subject)
                            <option value="{{$subject->skill_code}}" {{in_array($subject->skill_code, $role->subject) ? 'selected':null}}>{{$subject->skill_code}} - {{$subject->subject_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Danh sách trưởng môn</label>
                    <select name="sub_master[]" id="sub_master" class="form-control" multiple>
                        <option></option>
                        @foreach($teachers as $teacher)
                            <option value="{{$teacher->user_login}}" {{in_array($teacher->user_login, $role->sub_master_array) ? 'selected':null}}>{{$teacher->user_login}} - {{$teacher->full_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Danh sách giảng viên</label>
                    <select name="users[]" id="users" class="form-control" multiple>
                        <option></option>
                        @foreach($teachers as $teacher)
                            <option value="{{$teacher->user_login}}" {{in_array($teacher->user_login, $role->user) ? 'selected':null}}>{{$teacher->user_login}} - {{$teacher->full_name}}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Lưu chỉnh sửa</button>
            </form>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#master').select2({
            'placeholder':'Lựa chọn chủ nhiệm bộ môn',
        });
        $('#subject').select2({
            'placeholder':'Lựa chọn các môn trong bộ môn',
            'tags':true,
        });
        $('#sub_master').select2({
            'placeholder':'Lựa chọn các trưởng môn',
            'tags':true,
        });
        $('#users').select2({
            'placeholder':'Lựa chọn giảng viên',
            'tags':true,
        });

    </script>
@endsection
@section('css')

@endsection
