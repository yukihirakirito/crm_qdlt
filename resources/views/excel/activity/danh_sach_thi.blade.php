<style>
    .kt-font-transform-u {
        text-transform: uppercase;
    }
    .text-center {
        text-align: center;
    }
    .kt-font-boldest {

    }
</style>
<div>
<table border="1">
    <thead>
    <tr>
        <td colspan="{{6 + $main_item->grades->count()}}" class="kt-font-transform-u text-center "><h3>Danh sách sinh viên đủ điều kiện thi ({{$main_item->group->group_name}})</h3></td>
    </tr>
    <tr>
        <td colspan="{{6 + $main_item->grades->count()}}" class="text-center"><h5>Môn thi: {{$main_item->group->psubject_name}} ({{$main_item->group->psubject_code}})</h5></td>
    </tr>
    <tr>
        <td colspan="2"><b>Phòng thi: {{$main_item->room_name}}</b></td>
        <td colspan="3" class="text-center"><b>Ngày thi: {{strftime("%d/%m/%Y", strtotime($main_item->day))}} Giờ thi từ: {{ optional($main_item->slotDetail)->slot_start }} đến {{ optional($main_item->slotDetail)->slot_end }}</b></td>
        <td colspan="{{$main_item->grades->count() + 1}}" class="text-center"><b>{{$main_item->description}}</b></td>
    </tr>
    <tr class="kt-font-transform-u">
        <th rowspan="2" class="text-center align-middle">TT</th>
        <th rowspan="2" class="text-center align-middle">Mã sinh viên</th>
        <th rowspan="2" class="text-center align-middle">Họ và tên</th>
        <th rowspan="2" class="text-center align-middle">Lớp</th>
        <th rowspan="2" colspan="{{$main_item->grades->count()}}" class="text-center align-middle">Điểm</th>
        <th rowspan="2" class="text-center align-middle">Điểm tổng</th>
    </tr>
    <tr  class="kt-font-transform-u">
        @foreach($main_item->grades as $grade)
            <td class="text-center align-middle kt-font-boldest">{{$grade->grade_name}}</td>
        @endforeach
    </tr>
    </thead>
    <tbody style="border: 1px solid #000000">
    @foreach($main_item->members as $member)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{strtoupper($member->user_code)}}</td>
            <td>{{$member->user_surname . " " . $member->user_middlename . " " . $member->user_givenname}}</td>
            <td>{{$member->pgroup_name}}</td>
            <td>{{$member->grade}}</td>
            <td></td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<div>
<table border="1">
    <thead>
    <tr>
        <td colspan="8" class="kt-font-transform-u text-center"><h3>DANH SÁCH SINH VIÊN KHÔNG ĐỦ ĐIỀU KIỆN THI ({{$main_item->group->group_name}})</h3></td>
    </tr>
    <tr>
        <td colspan="8" class="kt-font-transform-u text-center"><h5>Môn thi: {{$main_item->group->psubject_name}} ({{$main_item->group->psubject_code}})</h5></td>
    </tr>
    <tr class="kt-font-transform-u">
        <th rowspan="1" class="text-center align-middle">TT</th>
        <th rowspan="1" class="text-center align-middle">Mã sinh viên</th>
        <th rowspan="1" class="text-center align-middle">Họ và tên</th>
        <th rowspan="1" class="text-center align-middle">Lớp</th>
        <th rowspan="1" class="text-center align-middle">Số buổi nghỉ</th>
        <th rowspan="1" class="text-center align-middle">Tổng số buổi</th>
        <th rowspan="1" class="text-center align-middle">Phần trăm nghỉ</th>
        <th rowspan="1" class="text-center align-middle">Phần trăm cấm thi</th>
    </tr>
    </thead>
    <tbody>
    @foreach($main_item->cam_thi as $member)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{strtoupper($member->user_code)}}</td>
            <td>{{$member->user_surname . " " . $member->user_middlename . " " . $member->user_givenname}}</td>
            <td>{{$member->pgroup_name}}</td>
            <td>{{$member->attendance_absent}}</td>
            <td>{{$member->total_session}}</td>
            <td>{{number_format(round(100 * $member->attendance_absent / $member->total_session, 0))}}%</td>
            <td>{{100 - $member->attendance_cutoff}}%</td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
