@if ($is_check != null && $is_check == 1)
<table class="table table-striped">
    <thead>
        <tr>
            <th colspan="9"
                style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 12px">
                DANH SÁCH SINH VIÊN THI
            </th>
        </tr>
        <tr>
            <th colspan="9"
                style="font-family: 'Times New Roman'; font-weight: bold;text-align: center; font-size: 12px">
                {{-- BLOCK 2 - KỲ {{ Str::upper($info_assignment['term_name']) }} --}}
                BLOCK 2
            </th>
        </tr>
        <tr>
            <th colspan="9"
                style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 11px">
                {{-- Môn thi: {{ $data['more']['course'] }} --}}
                Môn thi: {{ $current_activity->psubject_name }} ({{ $current_activity->psubject_code }})
            </th>
        </tr>
        <tr>
            <th colspan="9"
                style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 11px">
                Phòng thi:
                {{-- $slot_assignment->is_online --}}
                {{ $current_activity->room_name }} {{ $current_activity->url_room_online }}
            </th>
        </tr>
    </thead>
</table>

<table class="table table-striped">
    <thead>
        <tr>
            @php
            $slot_date = str_replace('/', '-', $date_assignment);
            $new_date = date("d-m-Y", strtotime($slot_date)) ?? "";
            @endphp

            <td colspan="3" style="font-family: 'Times New Roman'; font-weight: bold;">Ngày thi: {{ $new_date }}</td>
            <td colspan="3" style="font-family: 'Times New Roman'; font-weight: bold;text-align: center">Giờ thi:
                {{ $current_activity->slotDetail->slot_start }} đến: {{ $current_activity->slotDetail->slot_end }}</td>
            <td colspan="3" style="font-family: 'Times New Roman'; font-weight: bold;text-align: center">Lần thi: Bảo vệ
            </td>
        </tr>
    </thead>
    <tbody class="border: 1px solid #000000">
        <tr>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center"
                rowspan="2">TT</th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center"
                rowspan="2">MSSV</th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center"
                rowspan="2">Họ tên</th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center"
                rowspan="2">Lớp</th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center"
                rowspan="2">Ký tên</th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center"
                colspan="2">
                Điểm
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center"
                rowspan="2">Trạng thái</th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center"
                rowspan="2">Ghi chú</th>
        </tr>
        <tr>
            <td style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">Document
            </td>
            <td style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                Presentation</td>
        </tr>
        @foreach($members as $member)
        <tr>
            <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                {{ $loop->iteration }}
            </td>
            <td style="font-family: 'Times New Roman'; font-size: 11px;">
                {{ $member->user_code }}
            </td>
            <td style="font-family: 'Times New Roman'; font-size: 11px;">
                {{ $member->user->fullname() ?? "" }}
            </td>
            <td style="font-family: 'Times New Roman'; font-size: 11px;">
                {{ $member->group_name ?? "" }}
            </td>
            <td style="font-family: 'Times New Roman'; font-size: 11px;">
                {{-- Ký tên --}}
            </td>
            <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                {{-- Document --}}
                {{ $member->grade_document }}
            </td>
            <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                {{-- Presentation --}}
                {{ $member->grade_presentation }}
            </td>

            @if ($member->is_danger)
            <td
                style="font-family: 'Times New Roman'; font-size: 11px; text-align: center; font-weight: bold; color: red;">
                Cấm thi</td>
            @else
            <td
                style="font-family: 'Times New Roman'; font-size: 11px; text-align: center; font-weight: bold; color: blue;">
                Được thi</td>
            @endif
            <td style="font-family: 'Times New Roman'; font-size: 11px;">
                {{-- Ghi chú --}}
                {{ $member->danger_reason }}
            </td>
        </tr>
        @endforeach

        @if ($members && count($members) > 0)
        <tr></tr>
        @else
        <tr></tr>
        <tr></tr>
        <tr></tr>
        <tr></tr>
        <tr></tr>
        <tr></tr>
        <tr></tr>
        @endif
        <tr>
            <td></td>
            <td style="font-family: 'Times New Roman'; font-size: 12px;">Giám thị 1</td>
            <td></td>
            <td></td>
            <td style="font-family: 'Times New Roman'; font-size: 12px;">Giám thị 2</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr></tr>
        <tr></tr>
        <tr></tr>
        <tr></tr>
        <tr>
            <td colspan="8">Ghi chú: Điểm Document do giảng viên đứng lớp (Giám thị 1) chấm trước buổi bảo vệ.</td>
        </tr>
    </tbody>
</table>
@else
<table class="table table-striped">
    <thead>
        <tr>
            <th colspan="9"
                style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 12px">
                DANH SÁCH SINH VIÊN THI
            </th>
        </tr>
        <tr>
            <th colspan="9"
                style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 11px">
                {{-- Môn thi: {{ $data['more']['course'] }} --}}
                Môn thi: {{ $group->group_name }} ({{ $date_assignment }})
            </th>
        </tr>
    </thead>
</table>

<table class="table table-striped">
    <tbody class="border: 1px solid #000000">
        <tr></tr>
        <tr></tr>
        <tr></tr>
        <tr>
            <td colspan="8"
                style="font-family: 'Times New Roman'; font-weight: bold; text-align: left; font-size: 14px; color: red;">
                {{ $message }}
            </td>
        </tr>
    </tbody>
</table>
@endif
