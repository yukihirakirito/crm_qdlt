<table class="table table-sm table-striped table-bordered">
    <thead class="table-primary">
    <tr>
        <th class="text-center">STT</th>
        <th class="text-center">Mã sinh viên</th>
        <th>Họ và tên</th>
        <th class="text-center">Giới tính</th>
        <th class="text-center">Số điện thoại</th>
        <th class="text-center">Ngày vào lớp</th>
        <th class="text-center">Trạng thái</th>
        <th class="text-center">Hành động</th>
    </tr>
    </thead>
    <tbody>
    @foreach($group->groupMembers as $member)
    <tr>
        <th class="text-center" scope="row">{{$loop->iteration}}</th>
        <td class="text-center">
            <a href="{{route('admin.profile', ['user_code' => $member->user->user_code])}}">{{$member->user->user_code}}</a>
        </td>
        <td>{{$member->user->full_name ?? ''}}</td>
        <td class="text-center">{{$member->user->gender == 1 ? 'Nam' : 'Nữ'}}</td>
        <td class="text-center">{{$member->user->user_telephone}}</td>
        <td class="text-center">{{$member->date}}</td>
        <td class="text-center">{{$member->user->study_status_code}}</td>
        <td class="text-center">
            <a
                class="btn btn-danger btn-sm btn-remove-student" 
                data-name="{{ ("\"" . $member->user->user_code . " - " . $member->user->full_name . "\"") }}" 
                href="{{route('admin.group.member.delete', ['id' => $member->id])}}"
            >Xoá</a>
        </td>
    </tr>
    @endforeach
    </tbody>
</table>
