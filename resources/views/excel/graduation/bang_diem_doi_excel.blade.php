<table>
    <thead>
    <tr>
        <th>Mã sinh viên</th>
        <th>Tên Đăng nhập</th>
        <th>Họ và tên</th>
        <th>Khóa nhập học</th>
        <th>Khóa thực học</th>
        <th>Mã Ngành</th>
        <th>Ngành</th>
        <th>Chuyên ngành</th>
        <th>Ngành in bằng</th>
        <th>Ngành in bằng (Tiếng Anh)</th>
        <th>Loại tốt nghiệp</th>
        <th>Loại tốt nghiệp (Tiếng Anh)</th>
        <th>Kì thứ</th>
        <th>Học kỳ</th>
        <th>Tên môn</th>
        <th>Mã môn</th>
        <th>Mã chuyển đổi</th>
        <th>Loại</th>
        <th>Số tín chỉ</th>
        <th>Điểm</th>
        <th>Lần học</th>
    </tr>
    </thead>
    <tbody>
    @foreach($res as $student)
        @foreach($student['details'] as $item)
            <tr>
                <td>{{ $student['currentData']['user_code'] }}</td>
                <td>{{ $student['currentData']['user_login'] }}</td>
                <td>{{ $student['currentData']['full_name_student'] }}</td>
                <td>{{ $student['lockData']['khoa_nhap_hoc'] }}</td>
                <td>{{ $student['lockData']['khoa_thuc_hoc'] }}</td>
                <td>{{ $student['lockData']['brand_code'] }}</td>
                <td>{{ $student['lockData']['nganh'] }}</td>
                <td>{{ $student['lockData']['chuyen_nganh'] }}</td>
                <td>{{ $student['lockData']['nganh_in_bang'] }}</td>
                <td>{{ $student['lockData']['nganh_in_bang_en'] }}</td>
                <td>{{ $student['lockData']['loai_tot_nghiep'] }}</td>
                <td>{{ $student['lockData']['loai_tot_nghiep_en'] }}</td>
                <td>{{ $item['ki_thu'] }}</td>
                <td>{{ $item['term_name'] }}</td>

                @if ($item['type'] == 1)
                    <td>
                    {{ $item['subject_name_replace'] }} (Môn
                    {{ $item['subject_code'] }} được thay thế bởi môn
                    {{ $item['subject_code_replace'] }})
                    </td>
                    <td>{{ $item['subject_code_replace'] }}</td>
                @else
                <td>
                    {{ $item['subject_name_pass'] ? $item['subject_name_pass'] : $item['subject_name'] }}
                </td>
                <td>
                    {{ $item['subject_code_pass'] ? $item['subject_code_pass'] : $item['subject_code'] }}
                </td>
                @endif
                <td>
                    {{ $item['skill_code_replace'] ? $item['skill_code_replace'] : $item['skill_code'] }}
                </td>
                <td>
                    @if ($item['type'] == 0)
                        Môn gốc
                    @elseif($item['type'] == 1)
                        Thay thế
                    @elseif($item['type'] == 2)
                        Miễn giảm
                    @else
                        Thực tập
                    @endif
                </td>
                <td>{{ $item['num_of_credit'] }}</td>
                <td class="text-center">
                    @if ($item['type'] == 2)
                        *
                    @else
                        {{ $item['point'] }}
                    @endif
                </td>
                <td class="text-center">{{ $item['luot_hoc'] }}</td>
            </tr>
        @endforeach
    @endforeach
    </tbody>
</table>
