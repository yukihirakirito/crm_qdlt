@if($ds_error != null && count($ds_error) > 0)
    <table class="table table-striped">
        <tbody class="border: 1px solid #000000">
            <tr>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    TT
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Tên lớp
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Chi tiết lỗi
                </th>
            </tr>
            @foreach($ds_error as $error)
            <tr>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                    {{ $loop->iteration }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $error['group_name'] ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $error['reason'] ?? "" }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@else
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
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; color: red;">
                    Mã môn
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; color: red;">
                    ID lớp
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; color: red;">
                    Tên lớp
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; color: red;">
                    Buổi
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center;">
                    Ngày thi
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center;">
                    Ca thi
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; color: red;">
                    Giám thị 1
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; color: red;">
                    Giám thị 2
                </th>
            </tr>
            @foreach($data as $item)
                <tr>
                    <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                        {{ $loop->iteration }}
                    </td>
                    <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                        {{-- Mã môn --}}
                        {{ $item['mon_info']->psubject_code ?? "" }}
                    </td>
                    <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                        {{-- ID lớp --}}
                        {{ $item['mon_info']->id ?? "" }}
                    </td>
                    <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                        {{-- Tên lớp --}}
                        {{ $item['mon_info']->group_name ?? "" }}
                    </td>
                    <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">

                        {{ $item['mon_info']->course_slot_syllybus ?? "" }}
                    </td>
                    <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                        {{-- Ngày thi --}}
                        {{ $item['mon_info']->slot_assignment->day ?? "" }}
                    </td>
                    <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                        {{-- Ca thi --}}
                        {{ $item['mon_info']->slot_assignment->slot ?? "" }}
                    </td>
                    <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                        {{-- Giám thị 1 --}}
                        {{ $item['mon_info']->slot_assignment->leader_login ?? "" }}
                    </td>
                    <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center;">
                        {{-- Giám thị 2 --}}
                        {{ $item['mon_info']->slot_assignment->leader_login2 ?? "" }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

