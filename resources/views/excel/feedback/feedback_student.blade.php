<div>
    <h3>Tổng quan:	</h3>
    <table class="table table-striped">
        <tr>
            <td>Tổng số lượt tham gia đóng ý kiến</td>
            <td style="text-align: left;">{{ $stat['total'] }}</td>
        </tr>
        <tr>
            <td>Mức độ</td>
            <td>Kết Quả</td>
        </tr>
        <tr>
            <td>RẤT HÀI LÒNG(trên 4)</td>
            <td>{{ $stat['good'] }} / {{ $stat['total'] }}</td>
        </tr>
        <tr>
            <td>HÀI LÒNG (2 -> 4)</td>
            <td>{{ $stat['average'] }} / {{ $stat['total'] }}</td>
        </tr>
        <tr>
            <td>TỆ (dưới 2)</td>
            <td>{{ $stat['poor'] }} / {{ $stat['total'] }}</td>
        </tr>
    </table>
    <br>
    <h3>Chi tiết:	</h3>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>STT</th>
                <th>Mã giảng viên</th>
                <th>Tên giảng viên</th>
                <th>Lớp</th>
                <th>Bộ môn</th>
                <th>Mã Môn</th>
                <th>Tên Môn</th>
                <th>Học kỳ</th>
                <th>Điểm trung bình</th>
                <th>Nhận xét chung</th>
                <th>Đề xuất cải thiện</th>
                <th>Đánh giá chi tiết</th>
            </tr>
        </thead>
        <tbody class="border: 1px solid #000000">
            @foreach($datas as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item['teacher_login'] }}</td>
                    <td>{{ $item['teacher_name'] }}</td>
                    <td>{{ $item['group_name'] }}</td>
                    <td>{{ $item['department_name'] }}</td>
                    <td>{{ $item['psubject_code'] }}</td>
                    <td>{{ $item['psubject_name'] }}</td>
                    <td>{{ $item['pterm_name'] }}</td>
                    <td>{{ $item['total_score'] }}</td>
                    <td>{{ $item['comment'] }}</td>
                    <td>{{ $item['suggestions'] }}</td>
                    <td style="white-space: pre-wrap; width: 400px">
                        @foreach ($item['scores'] as $score)
                            <span style="white-space: pre-wrap; margin: 0; padding: 0;">
                                {
                                    Tiêu chí: {{ $score['criteria_name'] }};
                                    Điểm: {{ $score['score'] . '/' . $score['max_score'] }};
                                    Trọng số: {{ $score['weight'] }}
                                }
                            </span><br>
                        @endforeach
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <style>
        td{
            font-family: 'Times New Roman', Times, serif;
        }
    </style>
</div>