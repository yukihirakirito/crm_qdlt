<table border="1" cellspacing="0" cellpadding="5" style="border-collapse: collapse; width: 100%; text-align: center; font-size: 12px; vertical-align: middle">
    <thead>
        <tr>
            <th colspan="4" style="text-align: center; margin-bottom: 20px; font-weight: bold; text-transform: uppercase; font-size: 13px">
                <div>TRƯỜNG CĐ PHÁT THANH - TRUYỀN HÌNH I</div><br>
                <div>{{ $class->khoa }}</div>
            </th>
            <th colspan="4" style="text-align: center; font-size: 16px; font-weight: bold; vertical-align: middle">
                <div>BẢNG ĐIỂM MÔN HỌC, MÔ-ĐUN</div>
            </th>
        </tr>
        <tr>
            <th colspan="2" style="text-align: left">
                Hệ: {{ $class->education_system_name }}
            </th>
            <th colspan="2" style="text-align: left">
                Khóa: {{ $class->grade_created_name }}
            </th>
            <th colspan="2" style="text-align: left">
                Lớp: {{ $class->name }}
            </th>
            <th colspan="2" style="text-align: left">
                Ngành: {{ $class->nganh }}
            </th>
        </tr>
        <tr>
            <th colspan="4" style="text-align: left">
                Môn học/modul: {{ $group->psubject_name }}
            </th>
            <th colspan="4" style="text-align: left">
                Mã môn: {{ $group->psubject_code }}
            </th>
        </tr>
        <tr>
            <th colspan="2" style="text-align: left">
                Số tiết: {{ $group->num_of_lesson }}
            </th>
            <th colspan="2" style="text-align: left">
                Số tín chỉ: {{ $group->num_of_credit }}
            </th>
            <th colspan="1" style="text-align: left">
                Thời gian giảng dạy: 
            </th>
            <th colspan="1" style="text-align: left">
                {{ $group->start_date }}
            </th>
            <th colspan="1" style="text-align: left">
                đến ngày 
            </th>
            <th colspan="1" style="text-align: left">
                {{ $group->end_date }}
            </th>
        </tr>
        <tr>
            <th colspan="2" style="text-align: left">
                Giảng viên giảng dạy:
            </th>
            @foreach($group->teachers as $teacher)
                <th colspan="2" style="text-align: left">
                    {{ $teacher->fullname() }}
                </th>
            @endforeach
        </tr>
        <tr>
            <th colspan="4" style="text-align: left">
                Ngày thi kết thúc học phần: {{ $group->end_date }}
            </th>
        </tr>
        <tr>
            <th rowspan="2" style="text-align: center; vertical-align: middle; font-weight: bold">TT</th>
            <th rowspan="2" style="text-align: center; vertical-align: middle; font-weight: bold">Mã sinh viên</th>
            <th rowspan="2" style="text-align: center; vertical-align: middle; font-weight: bold">Họ và tên</th>
            <th colspan="3" style="text-align: center; vertical-align: middle; font-weight: bold">ĐIỂM TK MH, MĐ</th>
            <th rowspan="2" style="text-align: center; vertical-align: middle; font-weight: bold">ĐIỂM CHỮ</th>
            <th rowspan="2" style="text-align: center; vertical-align: middle; font-weight: bold">Ghi chú</th>
        </tr>
        <tr>
            @foreach($grade_groups as $grade_group)
                <th style="text-align: center; vertical-align: middle; font-weight: bold">{{ $grade_group['grade_group_name'] }} ({{ $grade_group['weight'] }}%)</th>
            @endforeach
            <th style="text-align: center; vertical-align: middle; font-weight: bold">TỔNG KẾT HP</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $index => $student)
            <tr>
                <td style="text-align: left; vertical-align: middle">
                    {{$index + 1}}
                </td>
                <td style="text-align: left; vertical-align: middle">
                    {{$student->user->user_code}}
                </td>
                <td style="text-align: left; vertical-align: middle">
                    <div>{{ $student->user->fullname() }}</div><br>
                </td>
                @foreach($grade_groups as $grade_group)
                    <td style="text-align: center; vertical-align: middle">
                        {{$student->group_grade_point[$grade_group->id] ?? ''}}
                    </td>
                @endforeach
                <td style="text-align: center; vertical-align: middle">
                    {{$student->enough_point ? $student->tong : ''}}
                </td>
                <td style="text-align: center; vertical-align: middle">
                    {{$student->enough_point ? $student->grade_letter : ''}}
                </td>
                <td style="text-align: center; vertical-align: middle">
                    {{$student->enough_point ? $student->status_subject : ''}}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<tr>
    <td colspan="2" rowspan="2" style="text-align: center;">
        <b>Kết quả:</b>
    </td>
    <td colspan="2" style="text-align: left;">
        <i>Tổng số HS:  </i><b>{{ $students->count() }}</b>
    </td>
    <td colspan="2" style="text-align: left;">
        <i>Dự thi:</i> 
    </td>
    <td colspan="2" style="text-align: left;">
        <i>Vắng mặt:</i> 
    </td>

</tr>
<tr>
    <td colspan="1" style="text-align: left;">
        <i>Giỏi:  </i><b>{{ $students->whereIn('xep_loai_hoc_tap', ['Xuất sắc', 'Giỏi'])->count()}}</b>
    </td>
    <td colspan="1" style="text-align: left;">
        <i>Khá:  </i><b>{{ $students->where('xep_loai_hoc_tap', 'Khá')->count() }}</b>
    </td>
    <td colspan="1" style="text-align: left;">
        <i>Trung bình:  </i><b>{{ $students->where('xep_loai_hoc_tap', 'Trung bình khá')->count() }}</b>
    </td>
    <td colspan="1" style="text-align: left;">
        <i>Trung bình yếu:  </i><b>{{ $students->where('xep_loai_hoc_tap', 'Trung bình')->count() }}</b>
    </td>
    <td colspan="1" style="text-align: left;">
        <i>Yếu:  </i><b>{{ $students->where('xep_loai_hoc_tap', 'Yếu')->count() }}</b>
    </td>
</tr>
<br>
<tr>
    <td colspan="2" style="border: none; text-align: center;"><b>PHÒNG ĐÀO TẠO &amp; CTHSSV</b></td>
    <td colspan="2" style="border: none; text-align: center;"><b>PHÒNG ĐBCL &amp; CNKH</b></td>
    <td colspan="2" style="border: none; text-align: center; text-transform: uppercase;">
        <b>KHOA {{ $class->khoa }}</b>
    </td>
    <td colspan="2" style="border: none; text-align: center;"><b>GV GIẢNG DẠY</b></td>
</tr>

