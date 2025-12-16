@if($is_total)
    <table class="table table-striped">
        <thead>
            <tr>
                <th colspan="10"
                    style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 12px">
                    DANH SÁCH SINH VIÊN ĐỦ ĐIỀU KIỆN THI
                </th>
            </tr>
            <tr>
                <th colspan="10"
                    style="font-family: 'Times New Roman'; font-weight: bold;text-align: center; font-size: 12px">
                    {{ Str::upper($excel_info['block']->block_name ?? "") }} - KỲ
                    {{ Str::upper($excel_info['term']->term_name ?? "") }}
                </th>
            </tr>
            <tr>
                <th colspan="10"
                    style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 11px">
                    Môn thi: {{ $excel_info['group']->psubject_name ?? "" }}
                    ({{ $excel_info['group']->psubject_code ?? "" }})
                </th>
            </tr>
        </thead>
    </table>

    <table class="table table-striped">
        <tbody class="border: 1px solid #000000">
            <tr>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    TT
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    MSSV
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Họ tên</th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Lớp
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Ngày thi
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Giờ thi
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Phòng thi
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Lần thi
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Trạng thái
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Ghi chú
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Chi tiết
                </th>
            </tr>
            @foreach($data as $member)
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
                @if($member->slot_graduate == null)
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{-- Ngày thi --}}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{-- Giờ thi --}}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{-- Phòng thi --}}
                </td>
                @else
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    @php
                    $slot_date = str_replace('/', '-', $member->slot_graduate->day);
                    $new_date = date("d-m-Y", strtotime($slot_date)) ?? "";
                    @endphp
                    {{-- Ngày thi --}}
                    {{ $new_date ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    @if($member->slot_graduate != null && $member->slot_graduate->slotDetail != null)
                    {{-- Giờ thi --}}
                    {{ $member->slot_graduate->slotDetail->slot_start }} đến
                    {{ $member->slot_graduate->slotDetail->slot_end }}
                    @endif
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{-- Phòng thi --}}
                    {{ $member->slot_graduate->room_name ?? "" }}
                    {{ $member->slot_graduate->url_room_online ?? "" }}
                </td>
                @endif

                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{-- Lần thi --}}
                    Bảo vệ
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                    {{ $member->is_danger ?? "" }}
                </td>
                @switch($member->is_danger)
                @case(0)
                <td style="font-family: 'Times New Roman'; font-size: 11px">
                    Đủ điều kiện
                </td>
                <td></td>
                @break
                @case(-1)
                <td style="font-family: 'Times New Roman'; font-size: 11px">
                    Cấm thi do không đủ điều kiện điểm danh
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px">
                    {{ $member->danger_reason_absent ?? "" }}
                </td>
                @break
                @case(-2)
                <td style="font-family: 'Times New Roman'; font-size: 11px">
                    Cấm thi do không đạt điểm quá trình
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px">
                    {{ $member->danger_reason_point ?? "" }}
                </td>
                @break
                @case(-3)
                <td style="font-family: 'Times New Roman'; font-size: 11px">
                    Cấm thi do không đạt cả 2 điều kiện
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px">
                    {{ $member->danger_reason_point ?? "" }} - {{ $member->danger_reason_absent ?? "" }}
                </td>
                @break
                @endswitch
            </tr>
            @endforeach
        </tbody>
    </table>
@else
    <table class="table table-striped">
        <thead>
            <tr>
                <th colspan="3" rowspan="3"></th>
                <th colspan="5" rowspan="3"
                    style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 14px">
                    DANH SÁCH SINH VIÊN THI CUỐI KỲ
                    <br />
                    LIST OF STUDENTS TAKING FINAL EXAM
                </th>
            </tr>
            <tr>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            <tr>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            {{-- cơ sở --}}
            <tr>
                <th colspan="3" style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 14px">
                    HÀ NỘI
                </th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            {{-- phòng thi - môn thi --}}
            <tr>
                <th colspan="8" rowspan="2"
                    style="font-family: 'Times New Roman'; font-weight: bold;text-align: center; font-size: 12px">
                    Phòng thi/ Exam room: {{ $slot_assignment->room_name ?? "" }}
                    {{ $slot_assignment->url_room_online ?? "" }}
                    <br />
                    Môn / Course: {{ $excel_info['group']->psubject_name ?? "" }}
                    ({{ $excel_info['group']->psubject_code ?? "" }})
                </th>
            </tr>
            <tr>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            {{-- Ngày thi - giờ thi - lần thi --}}
            <tr>
                @php
                $slot_date = str_replace('/', '-', $slot_assignment['day']);
                $new_date = date("d-m-Y", strtotime($slot_date)) ?? "";
                @endphp
                <th colspan="3"
                    style="font-family: 'Times New Roman'; font-weight: bold; text-align: left; font-size: 11px">
                    {!! "&nbsp;" !!}
                    Ngày thi/Exam date: {{ $new_date }}
                </th>
                <th colspan="3"
                    style="font-family: 'Times New Roman'; font-weight: bold; text-align: left; font-size: 11px">
                    @if($slot_assignment->slotDetail != null)
                    Giờ thi/Exam time:
                    {{ $slot_assignment->slotDetail->slot_start ?? "" }} đến
                    {{ $slot_assignment->slotDetail->slot_end ?? "" }}
                    @endif
                </th>
                <th colspan="2"
                    style="font-family: 'Times New Roman'; font-weight: bold; text-align: right; font-size: 11px">
                    Lần thi/ Exam type: Bảo vệ
                    {!! "&nbsp;" !!}
                </th>
            </tr>
        </thead>
        {{-- Nội dung --}}
        <tbody>
            <tr style="height: 105px;">
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center; width: 50px;">
                    STT
                    <br />
                    No.
                </th>
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center">
                    MSSV
                    <br />
                    Student ID
                </th>
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center">
                    Họ tên/ Full name
                </th>
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center">
                    Lớp/ Class
                </th>
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; width: 120px;">
                    Điểm document/
                    <br />
                    Mark of document
                </th>
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; width: 120px;">
                    Điểm presentation/
                    <br />
                    Mark of presentation
                </th>
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center; width: 150px;">
                    Ký tên/
                    <br />
                    Sign
                </th>
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center; width: 150px;">
                    Ghi chú/
                    <br />
                    Note
                </th>
            </tr>
            @foreach($data as $member)
            <tr style="height: 50px;">
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center; vertical-align: center">
                    {{ $loop->iteration }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center; vertical-align: center">
                    {{ $member->user_code ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; vertical-align: center">
                    {{ $member->user->fullname() ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center; vertical-align: center">
                    {{ $member->group_name ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center; vertical-align: center">
                    {{-- Document --}}
                    {{ $member->grade_document ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center; vertical-align: center">
                    {{-- Presentation --}}
                    {{ $member->grade_presentation ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{-- Ký tên --}}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{-- Ghi chú --}}
                    {{-- {{ $member->danger_reason }} --}}
                </td>
            </tr>
            @endforeach

            @if ($data && count($data) > 0)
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
                <td></td>
                <td></td>
                <td></td>
                <td style="font-family: 'Times New Roman'; font-size: 12px;">
                    Tổng số/ Total: {{ count($data) }}
                </td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="2"
                    style="font-family: 'Times New Roman'; font-size: 12px; text-align: center; font-weight: bold; height: 40px;">
                    Giám thị coi thi/ Proctor
                </td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td style="font-family: 'Times New Roman'; font-size: 12px; text-align: center; height: 40px;">Giám thị
                    1
                </td>
                <td></td>
                <td style="font-family: 'Times New Roman'; font-size: 12px; text-align: center; height: 40px;">Giám thị
                    2
                </td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </table>
@endif
