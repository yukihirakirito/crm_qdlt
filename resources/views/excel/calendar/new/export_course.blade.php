
<table class="table table-striped">
    <thead>
        <tr >
            <th colspan="3" rowspan="3" style="height: 40px;"></th>
            <th colspan="6" rowspan="3"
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
            <th colspan="2"></th>
            <th colspan="2"
                style="font-family: 'Times New Roman'; font-weight: bold; text-align: left; font-size: 14px">
                Môn/ Course: {{$data['group']->psubject_code}}<br>
                Lớp/ Class: {{$data['group']->group_name}}
                
            </th>
            <th></th>
            <th></th>
            <th colspan="2"
                style="font-family: 'Times New Roman'; font-weight: bold; text-align: right; font-size: 14px">
                Lần thi/ Exam type: Bảo vệ
                {!! "&nbsp;" !!}
            </th>
            <th></th>
        </tr>
    </thead>
    
    <tbody>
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
        <tr style="height: 105px;">
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center; width: 150px;">
                STT/ <br> No.
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center; width: 150px;">
                MSSV/ <br> Student ID
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center; width: 150px;">
                Họ tên/ <br> Full name
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center; width: 150px;">
                Ngày thi/ <br> Exam Date
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center; width: 150px;">
                Ca thi/ <br> Exam Time
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center; width: 150px;">
                Phòng thi/ <br> Exam Room
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center; width: 150px;">
                Điểm thi/ <br> Mark
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center; width: 150px;">
                Ký tên/ <br> Sign
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; vertical-align: center; width: 150px;">
                Ghi chú/ <br> Note
            </th>
        </tr>
        @php
            $count = 0;
            $dataRes = $data['list_no_course'];
            foreach($data['course'] as $slotCourse => $course) {
                foreach ($course['members'] ?? [] as $member) {
                    $dataRes[] = [
                        'user_code' => $member['user_code'],
                        'full_name' => ($member['full_name'] ?? ""),
                        'day' => ($course['day'] ?? ""),
                        'slot' => ($course['slot'] ?? ""),
                        'room_name' => ($course['room_name'] ?? ""),
                        'course_session' => ($slotCourse + 1),
                ];
                }
            }

            usort($dataRes, function($a, $b) {
                return $a['user_code'] > $b['user_code'];
            });
        @endphp
        @foreach($dataRes as $k => $v)
            <tr>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                    {{ ($k + 1) }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $v['user_code'] }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $v['full_name'] ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $v['day'] ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $v['slot'] ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $v['room_name'] ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                    
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px">
                    {{ $v['course_session'] ?? "" }}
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
                @php
                    $numMember = array_merge([], ...array_column($data['course'], 'members'));
                @endphp
                Tổng số/ Total: {{ count($numMember) }}
            </td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td style="font-family: 'Times New Roman'; font-size: 12px; text-align: center; height: 40px;">Giám thị 1</td>
            <td></td>
            <td style="font-family: 'Times New Roman'; font-size: 12px; text-align: center; height: 40px;">Giám thị 2 - buổi 1</td>
            <td></td>
            <td style="font-family: 'Times New Roman'; font-size: 12px; text-align: center; height: 40px;">Giám thị 2 - buổi 2</td>
            <td></td>
            <td style="font-family: 'Times New Roman'; font-size: 12px; text-align: center; height: 40px;">Giám thị 2 - buổi 3</td>
        </tr>
    </tbody>
</table>

<table class="table table-striped">
    <tbody class="border: 1px solid #000000">
    </tbody>
</table>