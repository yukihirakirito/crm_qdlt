<style>
    th {
        font-weight: bold;
    }

</style>
<table class="table table-striped table-hover" style="width:100%">
    <thead>
        <tr>
            <th style="text-align:center;">Giảng viên</th>
            <th style="text-align:center;">môn</th>
            <th style="text-align:center;">lớp</th>
            <th style="text-align:center;">Phân loại</th>
            <th style="text-align:center;">Loại buổi học</th>
            <th style="text-align:center;">ngày</th>
            <th style="text-align:center;">ca dạy</th>
            <th style="text-align:center;">số giờ dạy</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $lesson)
            @if ((count($lesson->attendance) >= 1 && $lesson->session_type != 21) || ($lesson->session_type == 21))
                <tr>
                    <td style="text-align:center;">{{ $lesson->leader_login }}</td>
                    <td style="text-align:center;">{{ $lesson->subject_code }}</td>
                    <td style="text-align:center;">{{ $lesson->group_name }}</td>
                    <td style="text-align:center;">{{ $lesson->subject_type }}</td>
                    <td style="text-align:center;">{{ $lesson->session_description }}</td>
                    <td style="text-align:center;">{{ $lesson->day }}</td>
                    <td style="text-align:center;">{{ $lesson->slot }}</td>
                    <td style="text-align:center;">0.75</td>
                </tr>
            @endif
        @endforeach
    </tbody>
</table>