<form id="form.group.activity.store" method="post" action="{{route('admin.group.activity.store')}}">
    @csrf
    <input type="hidden" name="subject_code" value="{{$group->psubject_code}}">
    <input type="hidden" name="group_name" value="{{$group->group_name}}">
    <input type="hidden" name="term_id" value="{{$group->pterm_id}}">
    <input type="hidden" name="id" value="{{$group->id}}">
</form>
<form id="form.group.activity.generate" method="post" action="{{route('admin.group.activity.storeNew')}}">
    @csrf
    <input type="hidden" name="action" value="generate">
    <input type="hidden" name="id" value="{{$group->id}}">
    <input type="hidden" name="subject_code" value="{{$group->psubject_code}}">
    <input type="hidden" name="group_name" value="{{$group->group_name}}">
    <input type="hidden" name="term_id" value="{{$group->pterm_id}}">
</form>
<div class="row">
    <div class="col-lg-12">
        @if($errors->any())
            <div class="alert alert-danger alert-bold" role="alert">
                <div class="alert-text">
                    {!! implode('</br>', $errors->all(':message')) !!}
                </div>
            </div>
        @endif
        @if(session()->has('message'))
            <div class="alert-bold alert alert-success">
                {{ session()->get('message') }}
            </div>
        @endif
    </div>
    <div class="col-12">
        <div class="table-responsive">
            <table class="table table-sm table-striped table-bordered">
                <thead class="table-primary">
                <tr>
                    <th>Buổi học</th>
                    <th>Tiết học</th>
                    <th>Thời gian</th>
                    <th>Ngày</th>
                    <th>Giảng viên</th>
                    <th>Phòng</th>
                    <th>Loại buổi học</th>
                    <th>Mô tả</th>
                </tr>
                </thead>
                <tbody>
                    <?php $activities = count($group->data_activity) > 0 ? $group->data_activity : $group->syllabus_plan ?>
                    @foreach($activities as $key => $plan)
                        @foreach($plan as $slot)
                            <tr class="{{$slot['is_done'] ? 'table-success':null}}">
                                <th scope="row">{{$slot['course_slot']}}</th>
                                <td class="py-2">
                                    {{$slot['slot']}}
                                </td>
                                <td class="py-2">
                                    {{$slot['time_range']}}
                                </td>
                                <td class="py-2">
                                    {{$slot['date']}}
                                </td>
                                <td class="py-2">
                                    {{$slot['leader_login']}}
                                </td>
                                <td class="py-2">
                                    {{$slot['room_name']}}
                                </td>

                                <td class="py-2">
                                    {{$slot['session_type_name']}}
                                </td>
                                <td class="py-2">{{$slot['description']}}</td>

                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- <div class="row">
    <div class="col-12">
        @if(count($group->data_activity) > 0)
            <button class="btn btn-warning float-right ml-3" form="form.group.activity.store" type="submit">Lưu chỉnh sửa</button>
        @endif
        <button class="btn btn-success" data-toggle="modal" data-target=".bd-example-modal-lg">Tạo lịch học</button>
    </div>
</div> --}}

<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
            <h5 class="m-0">Tạo lịch học cho lớp</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="form-group">
                        <label for="">Danh sách ngày nghỉ</label><span class="kt-font-danger"></span>
                        <br><small class="text-info">Danh sách ngày nghỉ có dạng dd/mm/yyyy và được ngăn cách bằng dấu phảy</small>
                        <br><small class="text-success">VD: 30/04/2024,01/05/2024,02/09/2024</small>
                        <textarea form="form.group.activity.generate" name="days_off" class="form-control" placeholder="30/04/2024,01/05/2024,02/09/2024..." cols="30" rows="5">{{old('days_off')}}</textarea>
                        <small class="text-muted">Để trống nếu không có ngày nghỉ nào</small>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="form-group">
                        <label for="">Lịch học <span class="text-danger">*</span></label>
                        <br><small class="text-info">Danh sách ngày học trong tuần (số từ 1-7 ngăn cách bằng dấu phảy)</small>
                        <br><small class="text-success">VD: 2,4,6 (Thứ 2, Thứ 4, Thứ 6) | 1=Chủ nhật, 2=Thứ 2, ..., 7=Thứ 7</small>
                        <textarea form="form.group.activity.generate" name="days" class="form-control" placeholder="2,4,6" cols="5" rows="2" required>{{old('days')}}</textarea>
                        <small class="text-muted">Nhập các số từ 1 đến 7, ngăn cách bằng dấu phảy</small>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="">Giảng viên</label>
                        {{-- <input form="form.group.activity.generate" type="text" name="leader_login" value="{{old('leader_login')}}" class="form-control form-control-sm"> --}}
                        <select form="form.group.activity.generate" name="leader_login" class="form-control form-control-sm">
                            @foreach($teachers as $teacher)
                                <option {{(old('leader_login') == $teacher->user_login) ? 'selected' : ''}}  value="{{$teacher->user_login}}">{{$teacher->full_name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="">Ngày bắt đầu <span class="text-danger">*</span></label>
                        <input form="form.group.activity.generate" type="text" name="start_day" value="{{old('start_day')}}" class="form-control form-control-sm" autocomplete="off" placeholder="dd/mm/yyyy" required>
                        <small class="text-muted">Chọn ngày bắt đầu học (định dạng: dd/mm/yyyy)</small>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="">Phòng</label>
                        {{-- <input form="form.group.activity.generate" type="text" name="room" value="{{old('room')}}" class="form-control form-control-sm"> --}}
                        <select form="form.group.activity.generate" name="room" class="form-control form-control-sm">
                            @foreach($nomalRooms as $room)
                                <option {{(old('room') == $room->room_id) ? 'selected' : ''}}  value="{{$room->id}}">{{$room->room_name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="">Ca học</label>
                        <select form="form.group.activity.generate" name="slot" class="form-control form-control-sm">
                            @foreach($slots as $slot)
                                <option {{(old('slot') == $slot->slot_id) ? 'selected' : ''}}  value="{{$slot->slot_id}}">Ca {{$slot->slot_id}} ({{$slot->slot_start}}-{{$slot->slot_end}})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="">Phòng học online</label>
                        <select form="form.group.activity.generate" name="online_room" class="form-control form-control-sm">
                            <option value="">Lựa chọn phòng học online</option>
                            @foreach($onlineRooms as $room)
                                <option {{(old('online_room') == $room->id) ? 'selected' : ''}}  value="{{$room->id}}">{{$room->room_name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="">Ca học online</label>
                        <select form="form.group.activity.generate" name="online_slot" class="form-control form-control-sm">
                            @foreach($slots as $slot)
                                <option {{(old('online_slot') == $slot->slot_id) ? 'selected' : ''}} value="{{$slot->slot_id}}">Ca {{$slot->slot_id}} ({{$slot->slot_start}}-{{$slot->slot_end}})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <button form="form.group.activity.generate" class="btn btn-success btn-block btn-sm" type="submit">
                    <i class="fa fa-calendar-plus"></i> Tạo lịch học
                </button>
                <small class="text-muted d-block text-center mt-2">
                    Vui lòng kiểm tra kỹ thông tin trước khi tạo lịch
                </small>
            </div>
        </div>
      </div>
    </div>
</div>
