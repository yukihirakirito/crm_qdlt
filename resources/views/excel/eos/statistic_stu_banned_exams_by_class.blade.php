<table class="table table-striped">
    <tbody class="border: 1px solid #000000">
        <tr>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                ID
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center;">
                Tên lớp
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center;">
                Mã chuyển đổi
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center;">
                Mã môn
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center;">
                Thời gian học
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center;">
                Số lượng sinh viên
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center;">
                Số lượng cấm thi
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center;">
                Tỉ lệ cấm thi (%)
            </th>
        </tr>
        @foreach($data as $item)
            <tr>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                    {{-- ID lớp --}}
                    {{ $item->group_id }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                    {{-- Tên lớp --}}
                    {{ $item->group_name }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                    {{-- Mã chuyển đổi --}}
                    {{ $item->skill_code }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                    {{-- Mã môn --}}
                    {{ $item->psubject_code }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                    {{-- Thời gian học --}}
                    {{ $item->start_date }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                    {{-- Số lượng sinh viên --}}
                    {{ $item->number_student }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                    {{-- Số lượng cấm thi --}}
                    {{ $item->number_student_fail }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                    {{-- Giám thị 1 --}}
                    {{ number_format(($item->number_student_fail/$item->number_student)*100, 2) }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

