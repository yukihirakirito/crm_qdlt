<table class="table table-bordered table-lecture-teacher" style="width:100%">
    <thead>
        <tr>
            <th rowspan="2" style="text-align:center;">Giảng viên</th>
            <th colspan="2" style="text-align:center;">Số ca đã dạy</th>
            <th rowspan="2" style="text-align:center;">Tổng số ca đã dạy</th>
            <th rowspan="2" style="text-align:center;">Tổng số giờ dạy</th>
            <th rowspan="2" style="text-align:center;">Tổng số ca coi thi</th>
            <th rowspan="2" style="text-align:center;">Tổng số giờ coi thi</th>
        </tr>
        <tr>
            <th colspan="1" style="text-align:center;">Offline</th>
            <th colspan="1" style="text-align:center;">Online</th>
        </tr>
    </thead>
    <tbody>
        @php
            $offline = $data['offline'];
            $online = $data['online'];
            $total_slot_lecture_teacher = $data['total_slot_lecture_teacher'];
            $total_time_lecture_teacher = $data['total_time_lecture_teacher'];
        @endphp
        @foreach($data['list_lecture_teacher'] as $lecture_teacher)
            <tr>
                <td style="text-align:center;">{{ $lecture_teacher->user_login }}</td>
                <td style="text-align:center;" colspan="1">{{ $offline[$lecture_teacher->user_login] != 0 ? $offline[$lecture_teacher->user_login] : '-' }}</td>
                <td style="text-align:center;" colspan="1">{{ $online[$lecture_teacher->user_login] != 0 ? $online[$lecture_teacher->user_login] : '-' }}</td>
                <td style="text-align:center;">{{ $total_slot_lecture_teacher[$lecture_teacher->user_login] != 0 ? $total_slot_lecture_teacher[$lecture_teacher->user_login] : '-' }}</td>
                <td style="text-align:center;">{{ $total_time_lecture_teacher[$lecture_teacher->user_login] != 0 ? $total_time_lecture_teacher[$lecture_teacher->user_login] : '-' }}</td>
                <td style="text-align:center;">{{ $lecture_teacher->total_slot_exam }}</td>
                <td style="text-align:center;">{{ $lecture_teacher->total_time_exam }}</td>
            </tr>
        @endforeach
    </tbody>
</table>