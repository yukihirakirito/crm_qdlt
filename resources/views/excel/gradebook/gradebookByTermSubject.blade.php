<head>
    <style>
        body {
            font-family: "Times New Roman", sans-serif;
            font-size: 10px;
        }

        .italic {
            font-style: italic;
        }

        .bold {
            font-weight: bold;
        }

        table {
            border-collapse: collapse;
        }

        .text-center {
            text-align: center;
        }

    </style>
</head>

<body>
    <tr>
        <td colspan="4" style="font-family: 'Times New Roman'; font-weight: bold; font-size: 16px">BẢNG ĐIỂM HỌC KỲ  {{strtoupper($term->term_name)}}</td>
    </tr>
    <table class="table table-bordered" style="margin: auto">
        <tr>
            <th style="font-weight: bold">TT</th>
            <th style="font-weight: bold">MSSV</th>
            <th style="font-weight: bold">Họ tên</th>
            <th style="font-weight: bold">Tên lớp</th>
            <th style="font-weight: bold">Mã môn</th>
            <th style="font-weight: bold">Số tín chỉ</th>
            <th style="font-weight: bold">Điểm tổng kết môn</th>
        </tr>

        @foreach ($datas ?? [] as $key => $data)
            <tr>
                <td>{{$key + 1}}</td>
                <td>{{ $data->user_code }}</td>
                <td>{{ $data->full_name }}</td>
                <td>{{ $data->group_name }}</td>
                <td>{{ $data->subject_code }}</td>
                <td>{{ $data->num_of_credit }}</td>
                <td>{{ $data->grade }}</td>
            </tr>
        @endforeach

    </table>

</body>
