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
    @if($is_ds_cam_thi != null && $is_ds_cam_thi)
        <table class="table table-striped">
            <thead>
                <tr>
                    <th colspan="10" style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 12px">
                        DANH SÁCH SINH VIÊN BỊ CẤM THI
                    </th>
                </tr>
                <tr>
                    <th colspan="10" style="font-family: 'Times New Roman'; font-weight: bold;text-align: center; font-size: 12px">
                        {{ Str::upper($block->block_name ?? "") }} - KỲ
                        {{ Str::upper($excel_info['term']->term_name ?? "") }}
                    </th>
                </tr>
                <tr>
                    <th colspan="10" style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 11px">
                        Môn thi: {{ $excel_info['group_info']->psubject_name ?? "" }}
                        ({{ $excel_info['group_info']->psubject_code ?? "" }})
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
                    <th colspan="10" style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 12px">
                        DANH SÁCH SINH VIÊN ĐỦ ĐIỀU KIỆN THI
                    </th>
                </tr>
                <tr>
                    <th colspan="10" style="font-family: 'Times New Roman'; font-weight: bold;text-align: center; font-size: 12px">
                        {{ Str::upper($block->block_name ?? "") }} - KỲ
                        {{ Str::upper($excel_info['term']->term_name ?? "") }}
                    </th>
                </tr>
                <tr>
                    <th colspan="10" style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 11px">
                        Môn thi: {{ $excel_info['group_info']->psubject_name ?? "" }}
                        ({{ $excel_info['group_info']->psubject_code ?? "" }})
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
                        Họ tên
                    </th>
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
                                    $slot_date = str_replace('/', '-', $member->slot_graduate['day']);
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
    @endif
@endif
