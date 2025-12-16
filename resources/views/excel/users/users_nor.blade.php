<table>
    <thead>
    <tr>
        <th>#</th>
        <th>Mã sinh viên</th>
        <th>Tên đăng nhập</th>
        <th>Lớp</th>
        <th>Họ</th>
        <th>Tên đệm</th>
        <th>Tên</th>
        <th>Ngày sinh</th>
        <th>Giới tính</th>
        <th>Số CMND</th>
        <th>Ngày cấp</th>
        <th>Nơi cấp</th>
        <th>Địa chỉ</th>
        <th>Ngành học</th>
        <th>Khoá học</th>
        <th>Kỳ thứ</th>
        <th>Trạng thái</th>
    </tr>
    </thead>
    <tbody>
    @foreach($users as $user)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $user->user_code }}</td>
            <td>{{ $user->user_login }}</td>
            <td>{{ $user->group_name }}</td>
            <td>{{ $user->user_surname }}</td>
            <td>{{ $user->user_middlename }}</td>
            <td>{{ $user->user_givenname }}</td>
            <td>{{ $user->user_DOB }}</td>
            <td>{{ $user->gender == 0 ? 'Nữ' : 'Nam' }}</td>
            <td>{{ $user->cmt }}</td>
            <td>{{ $user->ngaycap }}</td>
            <td>{{ $user->noicap }}</td>
            <td>{{ $user->user_address }}</td>
            <td>{{ $user->chi_tiet->nganh_in_bang ?? 'Trống' }}</td>
            <td>{{ $user->grade }}</td>
            <td>{{ $user->kithu }}</td>
            <td>{{ $user->study_status_code }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
