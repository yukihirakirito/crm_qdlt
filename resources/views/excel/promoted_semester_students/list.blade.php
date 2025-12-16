<style>
    th {
        font-weight: bold;
    }
</style>
<table>
    <thead>
        <tr>
            <th style="font-weight: bold">#</th>
            <th style="font-weight: bold">Mã sinh viên</th>
            <th style="font-weight: bold">Họ và tên</th>
            <th style="font-weight: bold">Trạng thái hiện tại</th>
            <th style="font-weight: bold">Khóa</th>
            <th style="font-weight: bold">Ngành</th>
            <th style="font-weight: bold">Chuyên ngành</th>
            <th style="font-weight: bold">Kỳ học</th>
            <th style="font-weight: bold">Kỳ thứ</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->student_code }}</td>
                <td>{{ $item->student_name }}</td>
                <td>{{ $item->study_status_code }}</td>
                <td>{{ $item->grade_create }}</td>
                <td>{{ $item->brand }}</td>
                <td>{{ $item->brand_detail }}</td>
                <td>{{ $item->term_name }}</td>
                <td>{{ $item->semester }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
