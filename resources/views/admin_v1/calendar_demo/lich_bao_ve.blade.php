@extends('layouts.admin_v1.main')
@section('title', 'Lịch bảo vệ')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Lịch bảo vệ</a>
@endsection
@section('content')
<div class="col-lg-12">
    <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__body">
            @if(session('status'))
                <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                    <div class="alert-text">{{ session('status')['messages'] }}</div>
                    <div class="alert-close">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true"><i class="la la-close"></i></span>
                        </button>
                    </div>
                </div>
            @endif
            <form method="get">
                <div class="row">
                    <div class="col-lg-10 col-md-12">
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="">Từ ngày</label>
                                    <select name="start" id="start" class="form-control">
                                        @foreach($ds_date as $key => $value)
                                        <option value="{{ $value }}" {{ ($start == $value ? "selected" : "") }}>{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="">Tới ngày</label>
                                    <select name="end" id="end" class="form-control">
                                        @foreach($ds_date as $key => $value)
                                        <option value="{{ $value }}" {{ ($end == $value ? "selected" : "") }}>{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="">Bộ môn</label>
                                    <select name="department_id" id="department_id" class="form-control" onchange="this.form.submit()">
                                        <option value="">--- Tất cả ---</option>
                                        @foreach ($ds_departments as $item)
                                        <option value="{{ $item->id }}" {{ $item->id ==  request('department_id') ? "selected" : "" }}>
                                            {{ $item->department_name }} ({{$item->education_system}})
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="">Môn học</label>
                                    <select name="course_id" id="course_id" class="form-control">
                                        <option value="">--- Tất cả ---</option>
                                        @foreach($ds_mon as $item)
                                        <option value="{{ $item->psubject_id }}" {{ request('course_id') ==  $item->psubject_id ? 'selected': null }}>
                                            [{{ $item->psubject_code }}] {{ $item->psubject_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="">Lớp học</label>
                                    <input name="keyword" id="keyword" type="text" class="form-control" value="{{request('keyword')}}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-12">
                        <div class="form-group">
                            <label for=""></label>
                            <button type="submit" class="btn btn-primary btn-block btn-sm"><i class="fa fa-search"></i></button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="col-lg-12">
    <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__body">
            <div class="table-responsive">
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>Ngày</th>
                            <th>Ca</th>
                            <th>Phòng</th>
                            <th>Khoá học</th>
                            <th>Mã môn</th>
                            <th>Buổi học</th>
                            <th>Mô tả</th>
                            <th>Ngày học cuối</th>
                            <th>Lớp</th>
                            <th>Giảng viên</th>
                            <th>Giám thị</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($days as $key => $day)
                        @foreach($day as $main_item)
                        <tr>
                            <td>{{$main_item->day}}</td>
                            <td>{{$main_item->slot}}</td>
                            <td>{{$main_item->room_name}}</td>
                            <td>{{$main_item->psubject_name}}</td>
                            <td>{{$main_item->psubject_code}}</td>
                            <td>{{$main_item->course_slot}}</td>
                            <td>{{$main_item->session_description}}</td>
                            <td>{{$main_item->group->end_date ?? ''}}</td>
                            <td>
                                <a href="{{route('admin.group.index.edit', ['id' => $main_item->groupid])}}">{{$main_item->group->group_name ?? ''}}</a>
                            </td>
                            <td>{{$main_item->leader}}</td>
                            <td>{{$main_item->leader_login2}}</td>

                            @if ($main_item->done != null && $main_item->done != 0)
                                <td class="kt-font-danger">Đã thi</td>
                                <td></td>
                            @else
                                <td class="kt-font-success">Chưa thi</td>
                                <td>
                                    <a href="javascript:void(0);" class="btn btn-primary btn-icon" onclick="showModal({{ $main_item->id }});">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                </td>
                            @endif
                        </tr>
                        @endforeach

                        <tr class="table-warning">
                            <td colspan="13">
                                {{-- <span>
                                    <a href="{{route('admin.calendar.danh_sach_bao_ve', ['date' => $key])}}" class="kt-font-boldest">Hiển thị danh sách thi ngày {{$key}}</a>
                                </span> || --}}
                                <span>
                                    <a href="{{route('admin.calendar.export_danh_sach_bao_ve', ['date' => $key])}}" class="kt-font-boldest">Tải về danh sách thi {{$key}}</a>
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


        </div>
    </div>
</div>

<div class="modal fade" id="editActivityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Thay đổi lịch bảo vệ</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <form action="{{ route('admin.calendar.update_lich_bao_ve') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div id="divActivityBody">
                        <input type="hidden" id="activity_id" name="activity_id" value=""/>
                        <div class="form-group">
                            <label for="activity_date" class="form-control-label">Ngày thi:</label>
                            <input type="date" class="form-control" id="activity_date" name="activity_date" placeholder="yyyy-mm-dd" required />
                        </div>
                        <div class="form-group">
                            <label for="activity_slot_id" class="form-control-label">Ca thi:</label>
                            <div id="divActivitySlot"></div>
                        </div>
                        <div class="form-group">
                            <label for="activity_room_name_id" class="form-control-label">Phòng:</label>
                            {{-- <input type="text" class="form-control" id="activity_room_name_id" name="activity_room_name_id" required /> --}}
                            <div id="divActivityRoomName"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">
                        Thoát
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Lưu lại
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('js')
<script type="application/javascript">
    function showModal(activity_id) {
        $.ajax({
            type: "POST",
            url: "{{ route('admin.calendar.get_activity') }}",
            dataType: "json",
            data: {
                _token: "{{ csrf_token() }}",
                activity_id: activity_id,
            },
            success: function(result) {
                switch (result.status) {
                    case 0:
                        $('#activity_id').val(activity_id);
                        //ngày thi
                        $('#activity_date').val(result.data.activity.day);
                        //ca thi
                        $slot = result.data.activity.slot;
                        $('#divActivitySlot').html("");
                        let slotElement = "";
                        slotElement += '<select name="activity_slot_id" id="activity_slot_id" class="form-control" required>';
                        slotElement += '<option value="">--- Chọn ca thi ---</option>';
                        for (let index = 0; index < result.data.ds_slot.length; index++) {
                            const element = result.data.ds_slot[index];
                            if (element['id'] == $slot) {
                                slotElement += '<option value="' + element['id'] + '" selected>' + ('Ca: ' + element['id'] + ' - ' + element['slot_start']) + '</option>';
                            } else {
                                slotElement += '<option value="' + element['id'] + '">' + ('Ca: ' + element['id'] + ' - ' + element['slot_start']) + '</option>';
                            }
                        }
                        slotElement += "</select>";
                        $('#divActivitySlot').html(slotElement);
                        // phòng thi
                        // $('#activity_room_name').val(result.data.activity.room_name);
                        $room_name = result.data.activity.room_name;
                        $('#divActivityRoomName').html("");
                        let roomNameElement = "";
                        roomNameElement += '<select name="activity_room_name_id" id="activity_room_name_id" class="form-control" required>';
                        roomNameElement += '<option value="">--- Chọn phòng học ---</option>';
                        for (let index = 0; index < result.data.ds_room.length; index++) {
                            const element = result.data.ds_room[index];
                            if (element['room_name'] == $room_name) {
                                roomNameElement += '<option value="' + element['id'] + '" selected>' + (element['room_name'] + ' [' + 'Miêu tả: ' + element['description'] + ' - ' + ' Số sinh viên: ' + element['capacity'] + ']') + '</option>';
                            } else {
                                roomNameElement += '<option value="' + element['id'] + '">' + (element['room_name'] + ' [' + 'Miêu tả: ' + element['description'] + ' - ' + ' Số sinh viên: ' + element['capacity'] + ']') + '</option>';
                            }
                        }
                        roomNameElement += "</select>";
                        $('#divActivityRoomName').html(roomNameElement);

                        $('#editActivityModal').modal('show');
                        break;
                    default:
                        $('#divActivityBody').html("");
                        $('#editActivityModal').modal('hide');
                        alert(result.data.messages);
                        break;
                }
            },
            error: function (error) {
                $('#divActivityBody').html("");
                $('#editActivityModal').modal('hide');
                alert("Server đang bị lỗi. Vui lòng thử lại hoặc nhấn Ctrl + F5 để tải lại trang!");
            }
        });
    }
</script>
@endsection
