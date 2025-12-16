<table class="table table-striped">
    <thead>
        <tr>
            <th colspan="10" style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 14px">
                DANH SÁCH SINH VIÊN BỊ CẤM THI
            </th>
        </tr>
        <tr>
            <th colspan="10" style="font-family: 'Times New Roman'; font-weight: bold;text-align: center; font-size: 14px">
                {{ Str::upper($block->block_name ?? "") }} {{ isset($block) ? " - " : "" }} KỲ
                {{ Str::upper($term->term_name ?? "") }}
            </th>
        </tr>
        <tr>
            <th colspan="10" style="font-family: 'Times New Roman'; font-weight: bold; text-align: center; font-size: 14px">
                Môn thi: {{ $course->psubject_name ?? "" }}
                ({{ $course->psubject_code ?? "" }})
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
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; width: 80px !important">
                Ghi chú
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                Chi tiết
            </th>
        </tr>
        @php
            $count = 0;
        @endphp
        @foreach($data as $member)
            <tr>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                    {{ ++$count }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $member['user_code'] }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $member['full_name'] ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $member['group_name'] ?? "" }}
                </td>
                @if(isset($member['slot_graduate']) && $member['slot_graduate'] == null)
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
                        @if (isset($member['course_detail']['day']))
                            @php
                                $slot_date = str_replace('/', '-', $member['course_detail']['day']);
                                $new_date = date("d-m-Y", strtotime($slot_date)) ?? "";
                            @endphp
                            {{-- Ngày thi --}}
                            {{ $new_date ?? "" }}
                        @else
                            -
                        @endif
                    </td>
                    <td style="font-family: 'Times New Roman'; font-size: 11px;">
                        @if($member['course_detail'] != null && isset($member['course_detail']['slot_detail']) && $member['course_detail']['slot_detail'] != null)
                            {{-- Giờ thi --}}
                            {{ $member['course_detail']['slot_detail']['slot_start'] ?? "" }} đến
                            {{ $member['course_detail']['slot_detail']['slot_end'] ?? "" }}
                        @endif
                    </td>
                    <td style="font-family: 'Times New Roman'; font-size: 11px;">
                        {{-- Phòng thi --}}
                        {{ $member['course_detail']['room_name'] ?? "" }}
                        {{ $member['course_detail']['url_room_online'] ?? "" }}
                    </td>
                @endif
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    Thi EOS
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $member['status'] ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $member['reason_fail'] ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    
                </td>
            </tr>
        @endforeach
    </tbody>
</table>