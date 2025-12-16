<table>
    <thead>
    <tr>
        <th>#</th>
        <th>Tên đăng nhập</th>
        <th>Mã sinh viên</th>
        <th>Họ và tên</th>
        <th>Ngày sinh</th>
        <th>Dân tộc</th>
        <th>Giới tính</th>
        <th>Ngành</th>
        <th>Khoá nhập học</th>
        <th>Khoá thực học</th>
        <th>TN Đúng hạn</th>
        {{-- <th>GDTC1</th>
        <th>Thực tập</th>
        <th>GDQP</th>
        <th>Điểm GDQP</th> --}}
        {{-- <th>Chính trị</th>
        <th>ĐTB</th>
        <th>ĐTNLT</th>
        <th>ĐTNTH</th>
        <th>Kiểu thi</th> --}}
        <td> Điểm khen thưởng</td>
        <td>Khung CT</td>
        <td>Số QĐ NE</td>
        <td>Ngày QĐ NE</td>
        <td>Số hiệu bằng THPT</td>
        <td>Kỷ luật</td>
        <th>ĐTN (thang 10)</th>
        <th>ĐTN (thang 4)</th>
        <th>Hạng TN</th>
        <th>∑ Môn đạt</th>
        <th>∑ Môn y/c</th>
        <th>∑ TC đạt</th>
        <th>∑ TC Trong khung</th>
        <th>∑ Nợ</th>
    </tr>
    </thead>
    <tbody>
    @foreach($result as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->user_login }}</td>
            <td>{{ $item->user_code }}</td>
            <td>{{ $item->full_name }}</td>
            <td>{{ $item->dob }}</td>
            <td>{{ $item->dan_toc }}</td>
            <td>{{ $item->gender }}</td>
            <td>{{ $item->chuyen_nganh }}</td>
            <td>{{ $item->khoa_nhap_hoc }}</td>
            <td>{{ $item->khoa_thuc_hoc }}</td>
            <td>{{ $item->loai_hoc }}</td>
            {{-- <td>{{ ($item->the_chat == -1 ? "*" : $item->the_chat) }}</td>
            <td>{{ $item->thuc_tap ? 'Đạt':'Không đạt' }}</td>
            <td>{{ $item->gdqp ? 'Đạt':'Không đạt' }}</td>
            <td>{{ $item->gdqp_point ? $item->gdqp_point : '-' }}</td> --}}
            {{-- <td>{{ ($item->chinh_tri == -1 ? "*" : $item->chinh_tri) }}</td>
            <td>{{ $item->diem_trung_binh }}</td>
            <td>{{ $item->diem_ly_thuyet }}</td>
            <td>{{ $item->diem_thuc_hanh }}</td>
            <td>{{ $item->type == 2 ? 'Bảo vệ':'Thi tốt nghiệp' }}</td> --}}
            <td>{{ ($item->diem_tot_nghiep_kt ?? $item->diem_tot_nghiep) }}</td>
            <td>{{ $listUserDraCurriculum[$item->user_login]['name'] ?? "" }}</td>
            <td>{{ $listUserDecision[$item->user_login][23]['decision_no'] ?? "" }}</td>
            <td>{{ $listUserDecision[$item->user_login][23]['date_affected'] ?? "" }}</td>
            <td>{{ (isset($listNumberDegree[$item->user_login]) ? ("'" . $listNumberDegree[$item->user_login]) : "") }}</td>
            <td>{{ $listUserDecision[$item->user_login][26]['reason'] ?? "" }}</td>
            <td>{{ $item->diem_tot_nghiep }}</td>
            <td>{{ $item->diem_tot_nghiep_thang_4 }}</td>
            <td>{{ $item->loai_tot_nghiep }}</td>
            <td>{{ $item->mon_dat }}</td>
            <td>{{ $item->tong_mon }}</td>
            <td>{{ $item->tin_chi_dat }}</td>
            <td>{{ $listUserDraCurriculum[$item->user_login]['total_number'] ?? "" }}</td>
            <td>{{ $item->mon_chua_dat }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
