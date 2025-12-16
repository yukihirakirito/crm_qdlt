<style>
    th {
        font-weight: bold;
    }

</style>
<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">#</th>
            <th style="font-weight: bold">Mã sinh viên</th>
            <th style="font-weight: bold">Ngành đào tạo</th>
            <th style="font-weight: bold">Mã môn học</th>
            <th style="font-weight: bold">Tên môn học</th>
            <th style="font-weight: bold">Lớp</th>
            <th style="font-weight: bold">Ngày bắt đầu lớp</th>
            <th style="font-weight: bold">Ngày kết thúc lớp</th>
            <th style="font-weight: bold">Mã GV</th>
            <th style="font-weight: bold">Tiêu chí</th>
            <th style="font-weight: bold">Nhận xét</th>
            <th style="font-weight: bold">Thời gian đánh giá</th>
            <th style="font-weight: bold">Ghi chú</th>
            <th style="font-weight: bold">NX chung</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td> {{ $item['student_user_code'] }} </td>
                <td> {{ $item['department_name'] }} </td>
                <td> {{ $item['subject_code'] }} </td>
                <td> {{ $item['subject_name'] }} </td>
                <td> {{ $item['group_name'] }} </td>
                <td> {{ $item['start_date'] }} </td>
                <td> {{ $item['end_date'] }} </td>
                <td> {{ $item['teacher_login'] }} </td>
                <td> 
                    @php
                        try{
                            if(isset($item['is_reviewed']) && $item['is_reviewed'] == 0)
                            {
                                echo "Chưa được đánh giá";
                            }else{
                                switch($item['evaluation_norm']){
                                    case '':
                                        echo "Đã đánh giá";
                                        break;
                                    case '0':
                                        echo "A";
                                        break;
                                    case '1':
                                        echo "B";
                                        break;
                                    case '2':
                                        echo "AnB";
                                        break;
                                    default: 
                                        echo "Không xác định";
                                }
                            }
                        }catch(\Exception $e){
                            echo json_encode($e);
                        }
                    @endphp
                </td>
                <td> {{ $item['evaluation_note'] }} </td>
                <td> {{ $item['time_evaluate'] == '1970-01-01' ? "" : $item['time_evaluate'] }} </td>
                <td> {{ $item['note'] }} </td>
                <td> {{ $item['group_fb_comment'] }} </td>
            </tr>
        @endforeach
    </tbody>
</table>
