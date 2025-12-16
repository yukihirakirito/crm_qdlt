<style>
    th {
        font-weight: bold;
    }
</style>
<table>
    <thead>
        <tr>
            <th style="font-weight: bold">Mã sinh viên</th>
            <th style="font-weight: bold">Môn học</th>
            <th style="font-weight: bold">Chú thích</th>
            <th style="font-weight: bold">ID Danh sách</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $item)
            <tr>
                <td>{{ $item->student_code }}</td>
                <td>{{ $item->subject_code }}</td>
                <td>{{ $item->reason }}</td>
                <td>{{ $item->discipline_exam_regulation_id }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
