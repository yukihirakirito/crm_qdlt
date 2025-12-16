<table class="table table-striped">
    <tbody class="border: 1px solid #000000">
        {{-- <tr>
            <th rowspan="2" colspan="8" style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                Hệ thống điền sẵn
            </th>
            <th colspan="3" style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                Khảo thí xếp
            </th>
        </tr>
        <tr>
            <th>
                Giảng viên xếp
            </th>
            <th colspan="2">
                CN Bộ môn xếp
            </th>
        </tr> --}}
        <tr>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                STT
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                Mã môn
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                Mã lớp
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                Ngày thi
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                Phòng thi
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                Ca thi
            </th>
        </tr>
        @foreach($data as $item)
        <tr>
            <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                {{ $loop->iteration }}
            </td>
            <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                {{ $item['group_name'] ?? "" }}
            </td>
            <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                {{ $item['psubject_code'] ?? "" }}
            </td>
            <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                {{ $item['date_eos'] ?? "" }}
            </td>
            <td style="font-family: 'Times New Roman'; font-size: 11px">
                {{ $item['room_name'] ?? "" }}
            </td>
            <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                {{ $item['slot_eos'] ?? "" }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
