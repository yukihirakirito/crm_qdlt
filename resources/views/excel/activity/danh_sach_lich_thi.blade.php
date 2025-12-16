<style>
    .kt-font-transform-u {
        text-transform: uppercase;
    }
    .text-center {
        text-align: center;
    }
    .kt-font-boldest {

    }
    thead tr th {
        font-weight: bold
    }
</style>
<table class="table table-striped table-sm">
    <thead>
        <tr>
            <th>Ngày</th>
            <th>Ca</th>
            <th>Phòng</th>
            <th>Khoá học</th>
            <th>Mã môn</th>
            <th>Buổi học</th>
            <th>Mô tả</th>
            <th>Ngày học cuối</th>
            <th>Lớp</th>
            <th>Giảng viên</th>
            <th>Giám thị</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($days as $key => $day)
            @foreach ($day as $main_item)
                <tr>
                    <td>{{ $main_item->day }}</td>
                    <td>{{ $main_item->slot }}</td>
                    <td>{{ $main_item->room_name }}</td>
                    <td>{{ $main_item->psubject_name }}</td>
                    <td>{{ $main_item->psubject_code }}</td>
                    <td>{{ $main_item->course_slot }}</td>
                    <td>{{ $main_item->session_description }}</td>
                    <td>{{ $main_item->group->end_date ?? '' }}</td>
                    <td>{{ $main_item->group->group_name ?? '' }}</td>
                    <td>{{ $main_item->leader }}</td>
                    <td>{{ $main_item->leader_login }}</td>
                </tr>
            @endforeach
        @endforeach
    </tbody>
</table>
