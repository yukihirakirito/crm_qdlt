<?php
    $totalCol = count($mon_hoc_trong_khung) + 8;

?>
<table border="1" cellspacing="0" cellpadding="5" style="border-collapse: collapse; width: 100%; text-align: center; font-size: 12px;">
    <thead>
        <tr>
            <th colspan="{{ intval($totalCol/2) }}" style="border: none; text-align: center;">
                <div>ĐÀI TIẾNG NÓI VIỆT NAM</div>
            </th>
            <th colspan="{{ intval($totalCol/2) }}" style="border: none; text-align: center;">
                <h3>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</h3>
            </th>
        </tr>
        <tr>
            <th colspan="{{ intval($totalCol/2) }}" style="border: none; text-align: center;">
                <b>TRƯỜNG CAO ĐẲNG PHÁT THANH - TRUYỀN HÌNH I</b>
            </th>
            <th colspan="{{ intval($totalCol/2) }}" style="border: none; text-align: center;">
                <b>Độc lập - Tự do - Hạnh phúc</b>
            </th>
        </tr>
        <tr>
            <th colspan="{{ $totalCol }}" style="text-align: center; font-weight: bold; font-size: 14px;">
                <h3>BẢNG TỔNG KẾT KẾT QUẢ HỌC TẬP</h3>
            </th>
        </tr>
        <tr>
            <th colspan="{{ $totalCol }}" style="text-align: center; font-style: italic;">
                Hệ: {{ $class->brand ? $class->brand->education_system : '' }} - Khóa: {{ $class->gradeCreated ? $class->gradeCreated->khoa : '' }}<br>
            </th>
        </tr>
        <tr>
            <th colspan="{{ $totalCol }}" style="text-align: center; font-style: italic;">
                Lớp: {{ $class->name }}          Nghề: {{ $class->brand ? $class->brand->name : '' }}
            </th>
        </tr>
        <tr>
            <th rowspan="5">STT</th>
            <th rowspan="5">Họ và tên</th>
            <th colspan="3">Mô đun/Môn học</th>
            @foreach($mon_hoc_trong_khung as $item)
                <th>{{ $item['subject_code'] }}</th>
            @endforeach
            <th rowspan="5">Điểm trung bình<br>khóa học</th>
            <th rowspan="5">Xếp loại<br>rèn luyện</th>
            <th rowspan="5">Ghi chú</th>
        </tr>
        <tr>
            <th colspan="3">Số giờ lý thuyết</th>
            @foreach($mon_hoc_trong_khung as $item)
                <th>{{ $item['num_of_theory'] }}</th>
            @endforeach
        </tr>
        <tr>
            <th colspan="3">Số giờ thực hành</th>
            @foreach($mon_hoc_trong_khung as $item)
                <th>{{ $item['num_of_practice'] }}</th>
            @endforeach
        </tr>
        <tr>
            <th colspan="3">Số tín chỉ</th>
            @foreach($mon_hoc_trong_khung as $item)
                <th>{{ $item['num_of_credit'] }}</th>
            @endforeach
        </tr>
        <tr>
            <th rowspan="1">Ngày sinh</th>
            <th rowspan="1">Giới tính</th>
            <th rowspan="1">Nơi sinh</th>
        </tr>
    </thead>
    <tbody>
    @foreach($students as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->full_name }} ({{ $item->user_code }})</td>
            <td>{{ $item->dob_text }}</td>
            <td>{{ $item->gender === 1 ? 'Nam' : 'Nữ' }}</td>
            <td>{{ $item->user_address }}</td>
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
            <td>{{ $item->diem_trung_binh }}</td>
            <td>{{ $item->xep_loai }}</td>
            <td>{{ $item->comment }}</td>
        </tr>
    @endforeach
    </tbody>
    <tbody>
        <tr></tr>
        <tr></tr>
        <tr>
            <td></td>
            <td style="text-align: left;">
                <b>Tổng số:</b>
            </td>
            <td colspan="3" style="text-align: left;">
                <b>{{ $students->count() }} Sinh viên/học sinh</b>
            </td>
        </tr>
        <tr>
            <td></td>
            <td colspan="1" rowspan="2" style="text-align: left;">
                <b>Phần tổng hợp:</b>
            </td>
            <td colspan="5" style="text-align: left; font-weight:400;">
                - Đủ điều kiện xét tốt nghiệp: {{ $students->where('co_the_tot_nghiep', 1)->count() }} Sinh viên/học sinh
            </td>
        </tr>
        <tr>
            <td></td>
            <td colspan="5" style="text-align: left; font-weight:400;">
                - Không đủ điều kiện xét tốt nghiệp: {{ $students->where('co_the_tot_nghiep', 0)->count() }} Sinh viên/học sinh (Dấu x cột Ghi chú)
            </td>
        </tr>
        <tr>
            <td colspan="12"></td>
            <td colspan="4" style="text-align: center">
                <i>Ninh Bình, ngày ... tháng ... năm ...</i>
            </td>
        </tr>
        <tr>
            <td colspan="4" style="text-align: center;">
                <b>GIÁO VIÊN CHỦ NHIỆM</b>
            </td>
            <td colspan="4" style="text-align: center;">
                <b>TRƯỞNG KHOA</b>
            </td>
            <td colspan="4" style="text-align: center;">
                <b>TRƯỞNG PHÒNG ĐT VÀ CTHSSV</b>
            </td>
            <td colspan="4" style="text-align: center;">
                <b>HIỆU TRƯỞNG</b>
            </td>
        </tr>
    </tbody>
</table>

