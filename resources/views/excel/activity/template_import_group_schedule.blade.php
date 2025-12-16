<table class="table table-striped table-sm">
    <thead>
        <tr>
            <th style="font-weight: bold">#ID lớp học</th>
            <th style="font-weight: bold">Tên lớp</th>
            <th style="font-weight: bold">Mã môn học</th>
            <th style="font-weight: bold">Buổi học thứ</th>
            <th style="font-weight: bold">Loại buổi học</th>
            <th style="font-weight: bold">Ngày</th>
            <th style="font-weight: bold">Phòng học</th>
            <th style="font-weight: bold">Ca/tiết</th>
            <th style="font-weight: bold">Mã giảng viên</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $item)
            <tr>
                <td style="text-align: left">{{ $item['id'] }}</td>
                <td>{{ $item['group_name'] }}</td>
                <td>{{ $item['subject'] }}</td>
                <td style="text-align: left">{{ $item['course_session'] }}</td>
                <td>{{ $item['description'] }}</td>
                <td style="color: red">{{ $item['date'] }}</td>
                <td>{{ $item['room'] }}</td>
                <td>{{ $item['slot'] }}</td>
                <td>{{ $item['lecture'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
