<table border="1" cellspacing="0" cellpadding="5" style="border-collapse: collapse; width: 100%; text-align: center; font-size: 12px;">
    <thead>
        <tr>
            <th colspan="6" style="border: none; text-align: center;">
                <div>ĐÀI TIẾNG NÓI VIỆT NAM</div><br>
                <b>TRƯỜNG CAO ĐẲNG PHÁT THANH - TRUYỀN HÌNH I</b>
            </th>
            <th colspan="6" style="border: none; text-align: center;">
                <h3>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</h3><br>
                <b>Độc lập - Tự do - Hạnh phúc</b>
            </th>
        </tr>
        <tr>
            <th colspan="12" style="text-align: center; font-weight: bold; font-size: 14px;">
                <h3>BẢNG TỔNG KẾT KẾT QUẢ HỌC TẬP</h3>
            </th>
        </tr>
        <tr>
            <th colspan="12" style="text-align: center; font-style: italic;">
                Hệ: .................... - Khóa: 20.. - 20.. <br>
                Lớp: .................... Nghề: ....................
            </th>
        </tr>
        <tr>
            <th rowspan="4">STT</th>
            <th rowspan="4">Họ và tên</th>
            <th colspan="3">Nhóm đầu điểm</th>

            @foreach($grade_groups as $grade_group)
                <th colspan="{{$grade_group->number_grade}}">{{ $grade_group['grade_group_name'] }}</th>
            @endforeach
            <th rowspan="4">Điểm trung bình<br>khóa học</th>
            <th rowspan="4">Xếp loại<br>rèn luyện</th>
            <th rowspan="4">Ghi chú</th>
        </tr>
        <tr>
            <th colspan="3">Tên đầu điểm</th>
            @foreach($grade_filter as $grade)
                <th>{{ $grade['grade_name'] }}</th>
            @endforeach
        </tr>
        <tr>
            <th colspan="3">Trọng số (%)</th>
            @foreach($grade_filter as $grade)
                <th>{{ $grade['weight'] }}</th>
            @endforeach
        </tr>
        <tr>
            <th rowspan="1">Ngày sinh</th>
            <th rowspan="1">Giới tính</th>
            <th rowspan="1">Nơi sinh</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students->sortBy('user_code') as $index => $student)
            <tr>
                <td>
                    {{$index + 1}}
                </td>
                <td class="px-6 py-4">
                    <div>
                        <div>
                            <div>{{ $student->user->fullname() }}</div><br>
                            <div>{{ $student->user->user_code }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    {{$student->user->user_DOB}}
                </td>
                <td>
                    {{$student->user->gender ? 'Nam' : 'Nữ'}}
                </td>
                <td>
                    {{$student->user->user_address}}
                </td>
                @foreach($grade_filter as $grade)
                    <td class="px-6 py-4 text-center">
                        {{$student->grade_point[$grade->id]['point'] ?? ''}}
                    </td>
                @endforeach
                <td>
                    {{$student->enough_point ? $student->tong : ''}}
                </td>
                <td>
                    {{$student->enough_point ? $student->grade_letter : ''}}
                </td>
                <td>
                    {{$student->enough_point ? $student->status_subject : ''}}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<table style="width: 100%; text-align: center; border: none; font-size: 12px;">
    <tr>
        <td style="border: none;"></td>
        <td style="border: none;"></td>
        <td style="border: none;"></td>
        <td style="border: none;"></td>
        <td style="border: none;"></td>
        <td style="border: none;"></td>
        <td style="border: none;"></td>
        <td style="border: none;"></td>
        <td style="border: none;"></td>
        <td colspan="3" style="text-align: center;"><i>Ninh Bình, ngày …. tháng …. năm ….</i></td>
    </tr>
    <tr>
        <td colspan="3" style="border: none; text-align: center;"><b>GIÁO VIÊN CHỦ NHIỆM</b></td>
        <td colspan="3" style="border: none; text-align: center;"><b>TRƯỞNG KHOA</b></td>
        <td colspan="3" style="border: none; text-align: center;"><b>TRƯỞNG PHÒNG ĐT VÀ CTHSSV</b></td>
        <td colspan="3" style="border: none; text-align: center;">
            <b>HIỆU TRƯỞNG</b>
        </td>
    </tr>
</table>

