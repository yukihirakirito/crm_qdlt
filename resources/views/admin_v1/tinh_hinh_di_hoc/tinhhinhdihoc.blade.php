<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Export</title>
    <style>
        * {
            font-size: 13px;
            font-family: Roboto, sans-serif;
            ;
        }

        .table-study-state {
            border-collapse: collapse !important;
            overflow-x: scroll;
            min-height: 840px;
        }

        .thead {
            height: 40px;
            color: #FFFFFF;
            background-color: #002795;
        }

        .th-short {
            min-width: 60px;
        }

        .th-medium {
            min-width: 120px;
        }

        .th-long {
            min-width: 150px;
        }

        .th-very-long {
            min-width: 250px;
        }

        tr:nth-child(even) {
            background-color: #F2F2F2;
        }

        .table-row {
            text-align: center;
            justify-content: center;
        }

    </style>
</head>

<body>
    <div class="container">
        <table class="table-study-state">
            <tbody>
                <tr>
                    <td class="th-short">STT</td>
                    <td class="th-medium">Mã SV</td>
                    <td class="th-medium">Họ Tên</td>
                    <td class="th-short">Lớp</td>
                    <td class="th-medium">Mã môn</td>
                    <td class="th-short">Môn</td>
                    <td class="th-long">% Nghỉ tối đa</td>
                    <td class="th-very-long">Số buổi nghỉ / Số buổi học</td>
                    <td class="th-very-long">% Số buổi nghỉ / Tổng số buổi học</td>
                    <td class="th-short">SĐT</td>
                    <td class="th-long">Email</td>
                    <td class="th-long">Notified</td>
                </tr>
                {{ $count = 0 }}
                @foreach ($data as $item)
                    {{ $count += 1 }}
                    <tr class="table-row">
                        <td>{{ $count }}</td>
                        <td>{{ $item['user_code'] }}</td>
                        <td>{{ $item['student_name'] }}</td>
                        <td>{{ $item['class'] }}</td>
                        <td>{{ $item['subject_code'] }}</td>
                        <td>{{ $item['subject_name'] }}</td>
                        <td>{{ $item['maxium_absent_percentage'] }}</td>
                        <td>{{ $item['absent_per_actual_attended'] }}</td>
                        <td>{{ $item['percentate_of_absent_per_total_slot'] }}</td>
                        <td>{{ $item['phone'] }}</td>
                        <td>{{ $item['user_email'] }}</td>
                        <td>
                            @if ($item['notified'] == 1)
                                Đã thông báo
                            @elseif ($item['notified'] == 0)
                                Chưa thông báo
                            @else
                                Không xác định
                            @endif
                        </td>
                        <td></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <script></script>
</body>

</html>
