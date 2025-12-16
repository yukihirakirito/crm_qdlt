<table>
    <thead>
    <tr>
        <th>STT</th>
        <th>Họ và tên</th>
        <th>Tên đăng nhập</th>
        <th>Mã sinh viên</th>
        <th>Ngày sinh</th>
        <th>Chương trình học</th>
        <th>Điểm trung bình</th>
        <th>Trung bình tốt nghiệp (thang 10)</th>
        <th>Trung bình tốt nghiệp (thang 4)</th>
        <th>Xếp loại</th>
        @foreach($mon_hoc_trong_khung as $item)
            <th>{{ $item['subject_code'] }}</th>
        @endforeach
    </tr>
    </thead>
    <tbody>
    @foreach($students as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->full_name }}</td>
            <td>{{ $item->user_login }}</td>
            <td>{{ $item->user_code }}</td>
            <td>{{ $item->dob_text }}</td>
            <td>{{ $item->chuyen_nganh }}</td>
            <td>{{ $item->diem_trung_binh }}</td>
            <td>{{ $item->diem_tot_nghiep }}</td>
            <td>{{ $item->diem_tot_nghiep_thang_4 }}</td>
            <td>{{ $item->loai_tot_nghiep }}</td>
            @foreach($mon_hoc_trong_khung as $key => $subject)
                @if(isset($item->diem_mon[$key]))
                @if ($item->diem_mon[$key]['type'] == 2 || $item->diem_mon[$key]['type'] == 3)
                    <td>*</td>
                @else
                    <td>{{ $item->diem_mon[$key]['point'] }}</td>
                @endif
                @else
                    <td></td>
                @endif
            @endforeach
        </tr>
    @endforeach
    </tbody>
</table>
