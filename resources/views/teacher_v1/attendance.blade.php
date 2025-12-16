@extends('layouts.admin_v1.main')
@section('title', 'Bảng điều khiển')
@section('content')
    <div class="kt-portlet">
        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
                <h3 class="kt-portlet__head-title">
                    Điểm danh
                </h3>
            </div>
        </div>
        <div class="kt-portlet__body">
            @if(session('status'))
                <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                    <div class="alert-text">{{ session('status')['messages'] }}</div>
                </div>
            @endif
            {{-- <div class="kt-section">
                <div class="kt-section__content kt-section__content--solid kt-font-danger ">
                    <p class="lead kt-font-boldest">
                        Giảng viên điểm danh 1 lần bất kỳ vào 15 phút từ khi vào ca học. Tại thời điểm điểm danh mà sinh viên không có mặt tại lớp xem như vắng mặt.<br>
                        Sau đó giảng viên có quyền điểm danh từ có mặt sang vắng mặt các trường hợp vi phạm nội quy lớp học: mất trật tự, ra ngoài không lý do,…
                    </p>
                </div>
            </div> --}}

            <div class="kt-section">
                <p class="lead kt-font-boldest">
                    Tình hình điểm danh lớp {{$activity->group_name}}, môn {{$activity->psubject_code}} ({{$activity->psubject_name}}) giáo viên <a href="{{url('admin/profile?user_code='.$activity->leader_login)}}" target="_blank">{{$activity->leader_login}}</a> ca {{$activity->slot}} vào ngày {{date('d-m-Y', strtotime($activity->day))}} phòng {{$activity->room_name}}
                </p>
                @if(session('get_group_action') == 'view')
                    <div style="float: left; margin-right: 5px;">
                        <a class="btn btn-primary btn-block btn-export" href="{{route('admin.attendance.get_group', ['id' => $id])}}">Chỉnh sửa điểm danh</a>
                    </div>
                    <br>
                @endif
            </div>
            <form action="@if(session('get_group_action') == 'add') {{route('admin.attendance.add')}} @elseif(session('get_group_action') == 'edit') {{route('admin.attendance.update')}} @endif" method="post">
                @csrf
                <input type="hidden" name="activity_id" value="{{ $id }}">
                <input type="hidden" name="group_id" value="{{ request('group_id') }}">
                <table class="table">
                    <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Tên lớp</th>
                        <th>Mã sinh viên</th>
                        <th>Tên sinh viên</th>
                        <th>Ảnh</th>
                        <th>Trạng thái</th>
                        <th>Chú thích</th>
                        @if(session('get_group_action') == 'view')
                            <th>Người điểm danh</th>
                            <th>Thời gian</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($attendances as $attendance)
                        <tr>
                            <th style="vertical-align: middle" scope="row">{{$loop->iteration}}</th>
                            <td style="vertical-align: middle">{{$attendance->group_name}}</td>
                            <td style="vertical-align: middle">{{$attendance->user->user_code}}</td>
                            <td style="vertical-align: middle">{{$attendance->user->fullname()}}</td>
                            <td style="vertical-align: middle"><img width="50" src="http://localhost:8000/user/{{$attendance->user->user_code}}.jpg" alt="IMG" onerror="imgError(this);"></td>
                            @if(session('get_group_action') == 'view')
                            <td style="vertical-align: middle" class="{{$attendance->val ? 'kt-font-success':'kt-font-danger'}} kt-font-bolder">{{$attendance->val ? 'Có mặt':'Vắng mặt'}}</td>
                            @elseif(session('get_group_action') == 'add')
                                <td style="vertical-align: middle">
                                    <input class="attendance" name="attendance[{{$attendance->user->user_login}}][value]" type="checkbox" value="1" data-on-text="Có mặt" data-handle-width="75" data-off-text="Vắng mặt" data-switch="true" data-on-color="success" data-off-color="danger">
                                </td>
                                <td style="vertical-align: middle">
                                    <input class="form-control" type="text" name="attendance[{{$attendance->user->user_login}}][comment]">
                                </td>
                            @elseif(session('get_group_action') == 'edit')
                                {{-- @if($attendance->val)
                                    <td style="vertical-align: middle">
                                        <input class="attendance" data-switch="{{$attendance->val ? 'true':'false'}}" name="attendance[{{$attendance->user->user_login}}][value]" type="checkbox" value="1" data-on-text="Có mặt" data-handle-width="75" data-off-text="Vắng mặt" data-on-color="success" data-off-color="danger">
                                    </td>
                                    <td style="vertical-align: middle">
                                        <input class="form-control" type="text" name="attendance[{{$attendance->user->user_login}}][comment]" value="{{$attendance->description}}">
                                    </td>
                                @else
                                    <td style="vertical-align: middle" class="{{$attendance->val ? 'kt-font-success':'kt-font-danger'}} kt-font-bolder">{{$attendance->val ? 'Có mặt':'Vắng mặt'}}</td>
                                    <td style="vertical-align: middle">{{$attendance->description}}</td>
                                @endif --}}
                                <td style="vertical-align: middle">
                                    <input class="attendance" data-switch="{{$attendance->val ? 'true':'false'}}" name="attendance[{{$attendance->user->user_login}}][value]" type="checkbox" value="1" data-on-text="Có mặt" data-handle-width="75" data-off-text="Vắng mặt" data-on-color="success" data-off-color="danger">
                                </td>
                                <td style="vertical-align: middle">
                                    <input class="form-control" type="text" name="attendance[{{$attendance->user->user_login}}][comment]" value="{{$attendance->description}}">
                                </td>
                                <input type="hidden" name="attendance[{{$attendance->user->user_login}}][id]" value="{{$attendance->id}}">
                                <input type="hidden" name="attendance[{{$attendance->user->user_login}}][isNew]" value="{{$attendance->isNew}}">
                            @endif
                            @if(session('get_group_action') == 'view')
                                <td style="vertical-align: middle">{{$attendance->description}}</td>
                                <td style="vertical-align: middle">{{$attendance->lastmodifier_login}}</td>
                                <td style="vertical-align: middle">{{$attendance->lastmodified_time}}</td>
                            @endif
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                @if(session('get_group_action') == 'add' || session('get_group_action') == 'edit')
                    <button class="btn btn-success btn-block" type="submit">Lưu điểm danh</button>
                @endif
            </form>
        </div>
    </div>
@endsection
@section('js')
    <script>
        function imgError(image) {
            image.onerror = "";
            image.src = "http://localhost:8000/user/ph/NO.PNG";
            return true;
        }
        $('.attendance').bootstrapSwitch().promise();
        $('input[data-switch="true"]').each(function (i,v) {
            $(v).bootstrapSwitch('state', true);
        });

        $('table.table').dataTable( {
            "lengthChange": false,
            "iDisplayLength": -1,
            "paging": false,
            "bInfo" : false
        } );
    </script>
@endsection
