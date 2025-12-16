<table>
    <thead>
    <tr>
        {{-- <th>STT</th> --}}
        <th>Mã sinh viên</th>
        <th>Họ và tên</th>
        <th>Tên Lớp</th>
        @foreach($grades as $grade)
            <th>{{$grade->grade_name}}</th>
        @endforeach
        <th style="font-weight: bold;color:#ff0000">Chú ý: điểm nào không có không cần nhập, không được xoá cột điểm</th>
    </tr>
    </thead>
    <tbody>
        @foreach($group->students->sortBy('user_code') as $student)
        <tr>
            {{-- <td>{{ $loop->iteration }}</td> --}}
            <td>{{ $student->user_code }}</td>
            <td>{{ $student->user->fullname }}</td>
            <td>{{ $group->group_name }}</td>
            @foreach($grades as $grade)
                <td>{{$student->grade_point[$grade->id]['point']}}</td>
            @endforeach
        </tr>
    @endforeach
    </tbody>
</table>
