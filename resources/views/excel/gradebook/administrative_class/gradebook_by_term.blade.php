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
                <h3>BẢNG TỔNG KẾT KẾT QUẢ HỌC HỌC TẬP {{  $term_name }} - NĂM HỌC {{ $year }}</h3>
            </th>
        </tr>
        <tr>
            <th colspan="{{ $totalCol }}" style="text-align: center; font-style: italic;">
                Hệ: {{ $class->brand ? $class->brand->education_system : '' }} - Khóa: {{ $class->gradeCreated ? $class->gradeCreated->khoa : '' }}<br>
            </th>
        </tr>
        <tr>
            <th colspan="{{ $totalCol }}" style="text-align: center; font-style: italic;">
                Lớp: {{ $class->name }}          Ngành/Nghề: {{ $class->brand ? $class->brand->name : '' }}
            </th>
        </tr>
        <tr>
            <th rowspan="5">STT</th>
            <th rowspan="5">Họ và tên</th>
            <th colspan="3">Mô đun/Môn học</th>
            @foreach($mon_hoc_trong_khung as $item)
                <th>{{ $item['subject_code'] }}</th>
            @endforeach
            <th rowspan="5">Điểm trung bình chung học kỳ</th>
            <th rowspan="5">Xếp loại kết quả học tập</th>
            <th rowspan="5">Xếp loại rèn luyện</th>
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
            <td>{{ $item->xep_loai_hoc_tap }}</td>
            <td>{{ $item->xep_loai_ren_luyen }}</td>
            <td></td>
        </tr>
    @endforeach
    </tbody>
</table>

<table border="1" cellspacing="0" cellpadding="5" style="border-collapse: collapse; width: 100%; text-align: center; font-size: 12px;">
    <thead>
        <tr></tr>
        <tr></tr>
        <tr>
            <th></th>
            <th colspan="8" style="text-align: center;">
                <b>Bảng tổng hợp</b>
            </th>
        </tr>
        <tr>
            <th></th>
            <th colspan="2" ro style="text-align: center;">
                <b>Xếp loại</b>
            </th>
            <th colspan="1" style="text-align: center;">
                <b>Xuất sắc</b>
            </th>
            <th colspan="1" style="text-align: center;">
                <b>Giỏi/Tốt</b>
            </th>
            <th colspan="1" style="text-align: center;">
                <b>Khá</b>
            </th>
            <th colspan="1" style="text-align: center;">
                <b>Trung bình khá</b>
            </th>
            <th colspan="1" style="text-align: center;">
                <b>Trung bình</b>
            </th>
            <th colspan="1" style="text-align: center;">
                <b>Yếu</b>
            </th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td></td>
            <td colspan="1" rowspan="2" style="text-align: center;">
                <b>Học tập</b>
            </td>
            <td colspan="1" style="text-align: center;">
                Số lượng
            </td>
            <td colspan="1" style="text-align: center;">
                <b>{{ $students->where('xep_loai_hoc_tap', 'Xuất sắc')->count() }}</b>
            </td>
            <td colspan="1" style="text-align: center;">
                <b>{{ $students->where('xep_loai_hoc_tap', 'Giỏi')->count() }}</b>
            </td>
            <td colspan="1" style="text-align: center;">
                <b>{{ $students->where('xep_loai_hoc_tap', 'Khá')->count() }}</b>
            </td>
            <td colspan="1" style="text-align: center;">
                <b>{{ $students->where('xep_loai_hoc_tap', 'Trung bình khá')->count() }}</b>
            </td>
            <td colspan="1" style="text-align: center;">
                <b>{{ $students->where('xep_loai_hoc_tap', 'Trung bình')->count() }}</b>
            </td>
            <td colspan="1" style="text-align: center;">
                <b>{{ $students->where('xep_loai_hoc_tap', 'Yếu')->count() }}</b>
            </td>
        </tr>
        <tr>
            <td></td>
            <td colspan="1" style="text-align: center;">
                Tỷ lệ (%)
            </td>
            <td colspan="1" style="text-align: center;">
                <b>{{ $students->count() > 0 ? round($students->where('xep_loai_hoc_tap', 'Xuất sắc')->count() / $students->count() * 100, 2) : 0 }}</b>
            </td>
            <td colspan="1" style="text-align: center;">
                <b>{{ $students->count() > 0 ? round($students->where('xep_loai_hoc_tap', 'Giỏi')->count() / $students->count() * 100, 2) : 0 }}</b>
            </td>
            <td colspan="1" style="text-align: center;">
                <b>{{ $students->count() > 0 ? round($students->where('xep_loai_hoc_tap', 'Khá')->count() / $students->count() * 100, 2) : 0 }}</b>
            </td>
            <td colspan="1" style="text-align: center;">
                <b>{{ $students->count() > 0 ? round($students->where('xep_loai_hoc_tap', 'Trung bình khá')->count() / $students->count() * 100, 2) : 0 }}</b>
            </td>
            <td colspan="1" style="text-align: center;">
                <b>{{ $students->count() > 0 ? round($students->where('xep_loai_hoc_tap', 'Trung bình')->count() / $students->count() * 100, 2) : 0 }}</b>
            </td>
            <td colspan="1" style="text-align: center;">
                <b>{{ $students->count() > 0 ? round($students->where('xep_loai_hoc_tap', 'Yếu')->count() / $students->count() * 100, 2) : 0 }}</b>
            </td>
        </tr>
        <tr>
            <td></td>
            <td colspan="1" rowspan="2" style="text-align: center;">
                <b>Rèn luyện</b>
            </td>
            <td colspan="1" style="text-align: center;">Số lượng</td>
            <td colspan="1" style="text-align: center;"></td>
            <td colspan="1" style="text-align: center;"></td>
            <td colspan="1" style="text-align: center;"></td>
            <td colspan="1" style="text-align: center;"></td>
            <td colspan="1" style="text-align: center;"></td>
            <td colspan="1" style="text-align: center;"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="1" style="text-align: center;">Tỷ lệ (%)</td>
            <td colspan="1" style="text-align: center;"></td>
            <td colspan="1" style="text-align: center;"></td>
            <td colspan="1" style="text-align: center;"></td>
            <td colspan="1" style="text-align: center;"></td>
            <td colspan="1" style="text-align: center;"></td>
            <td colspan="1" style="text-align: center;"></td>
        </tr>
        <tr></tr>
        <tr></tr>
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
