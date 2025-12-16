<div class="table-responsive">
    <table class="table table-sm table-head-bg-brand table-striped">
        <thead class="thead-inverse">
        <tr>
            <th>#</th>
            <th>Tên lớp</th>
            <th>Sinh viên</th>
            <th>Mã môn</th>
            <th>Tên môn</th>
            <th>Học phần</th>
            <th>Học kỳ</th>
        </tr>
        </thead>
        <tbody>
        @foreach($group->another_class as $class)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td><a href="{{route('admin.group.index.edit', ['id' => $class->id])}}">{{$class->group_name}}</a></td>
                <td>{{$class->number_student}}</td>
                <td>{{$class->psubject_code}}</td>
                <td>{{$class->psubject_name}}</td>
                <td>{{$class->block_name}}</td>
                <td>{{$class->pterm_name}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
