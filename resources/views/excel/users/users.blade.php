<table>
    <thead>
    <tr>
        <th>#</th>
        <th>ID</th>
        <th>mã sinh viên</th>
        <th>mã sinh viên cũ</th>
        <th>Pháp nhân</th>
        <th>Trạng thái học</th>
        <th>Họ và tên</th>
        <th>Giới tính</th>
        <th>Ngày sinh</th>
        <th>Số CMND</th>
        <th>Ngày cấp</th>
        <th>Nơi cấp</th>
        <th>Tên đăng nhâp</th>
        <th>Email</th>
        <th>Dân tộc</th>
        <th>Địa chỉ</th>
        <th>SĐT</th>
        <th>Kỳ học</th>
        <th>Khóa nhập học</th>
        <th>Khóa thực học</th>
        <th>Ngành</th>
        <th>Ngành in bằng</th>
        <th>Mã Ngành</th>
        <th>Chuyên Ngành</th>
    </tr>
    </thead>
    <tbody>
    @foreach($users as $key => $user)
        <tr>
            <td>{{ ($key + 1) }}</td>
            <td>{{ $user->id }}</td>
            <td>{{ $user->user_code }}</td>
            <td>{{ $user->old_user_code }}</td>
            <td>{{ ($user->Legal_entity == 1 ? "Trường" : "Khối") }}</td>
            <td>{{ $user->study_status_code }}</td>
            <td>{{ $user->full_name }}</td>
            <td>{{ $user->gender == 0 ? 'Nữ' : 'Nam' }}</td>
            <td>{{ $user->user_DOB }}</td>
            <td>{{ $user->cmt }}</td>
            <td>{{ $user->ngaycap }}</td>
            <td>{{ $user->noicap }}</td>
            <td>{{ $user->user_login }}</td>
            <td>{{ $user->user_email }}</td>
            <td>{{ $user->dantoc }}</td>
            <td>{{ preg_replace('/[\x00-\x1F\x7F]/u', '', $user->user_address) }}</td>
            <td>{{ $user->user_telephone }}</td>
            <td>{{ $user->kithu }}</td>
            <td>{{ $user->grade_create }}</td>
            <td>{{ $user->khoa }}</td>
            <td>{{ $user->nganh }}</td>
            <td>{{ $user->nganh_in_bang }}</td>
            <td>{{ $user->brand_code }}</td>
            <td>{{ $user->chuyen_nganh }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
