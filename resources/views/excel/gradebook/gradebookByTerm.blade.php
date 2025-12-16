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
            border: 1px solid red
        }

        .text-center {
            text-align: center;
        }

    </style>
</head>

<body>
    <tr>
        <td></td>
        <td></td>
        <td colspan="4" style="font-family: 'Times New Roman'; font-weight: bold; font-size: 16px">BẢNG ĐIỂM HỌC KỲ {{strtoupper($term->term_name)}}</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <table class="table table-bordered" style="margin: auto">
        <tr>
            <th style="font-weight: bold">TT</th>
            <th style="font-weight: bold">MSSV</th>
            <th style="font-weight: bold">Họ tên</th>
            <th style="font-weight: bold">Điểm TB</th>
            <th style="font-weight: bold">Xếp loại</th>
            <th style="font-weight: bold">Ghi chú</th>
        </tr>
    
        @php
            $dataTotal = [
                'xuat_sac' => 0,
                'gioi' => 0,
                'kha' => 0,
                'trung_binh_kha' => 0,
                'trung_binh' => 0,
                'yeu' => 0,
            ]
        @endphp
        @foreach ($datas as $key => $data)
            @php
                switch($data->status){
                    case 'Xuất sắc':
                        $dataTotal['xuat_sac']++;
                        break;
                    case 'Giỏi':
                        $dataTotal['gioi']++;
                        break;
                    case 'Khá':
                        $dataTotal['kha']++;
                        break;
                    case 'Trung bình khá':
                        $dataTotal['trung_binh_kha']++;
                        break;
                    case 'Trung bình':
                        $dataTotal['trung_binh']++;
                        break;
                    case 'Yếu':
                        $dataTotal['yeu']++;
                        break;
                }   

            @endphp
            <tr style="border: 1px solid red">
                <td>{{$key + 1}}</td>
                <td class="text-center">{{ $data->user_code }}</td>
                <td>{{ $data->full_name }}</td>
                <td>{{ ($data->point_avg ?? "0") }}</td>
                <td>{{ ($data->status ?? "")  }} </td>
            </tr>
        @endforeach
            
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="2"  style="font-family: 'Times New Roman'; ">, ngày… tháng… năm …</td>
            <td></td>
        </tr>
        <tr>
            <td>Tổng</td>
            <td>{{ count($datas) }}</td>
            <td>%</td>
            <td></td>
            <td colspan="3" style="font-family: 'Times New Roman'; font-weight: bold; font-size: 14px">PHÒNG QUẢN LÝ ĐÀO TẠO</td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Xuất sắc</td>
            <td>{{ $dataTotal['xuat_sac'] }}</td>
            @if (count($datas) > 0)
                <td style="text-align: right">{{ round(100 * ($dataTotal['xuat_sac'] / count($datas)), 2) }} %</td>
            @else
                <td style="text-align: right">0%</td>
            @endif
        </tr>
        <tr>
            <td>Giỏi</td>
            <td>{{ $dataTotal['gioi'] }}</td>
            @if (count($datas) > 0)
                <td style="text-align: right">{{ round(100 * ($dataTotal['gioi'] / count($datas)), 2) }} %</td>
            @else
                <td style="text-align: right">0%</td>
            @endif
        </tr>
        <tr>
            <td>Khá</td>
            <td>{{ $dataTotal['kha'] }}</td>
            @if (count($datas) > 0)
                <td style="text-align: right">{{ round(100 * ($dataTotal['kha'] / count($datas)), 2) }} %</td>
            @else
                <td style="text-align: right">0%</td>
            @endif
        </tr>
        <tr>
            <td>Trung bình khá</td>
            <td>{{ $dataTotal['trung_binh_kha'] }}</td>
            @if (count($datas) > 0)
                <td style="text-align: right">{{ round(100 * ($dataTotal['trung_binh_kha'] / count($datas)), 2) }} %</td>
            @else
                <td style="text-align: right">0%</td>
            @endif
        </tr>
        <tr>
            <td>Trung bình</td>
            <td>{{ $dataTotal['trung_binh'] }}</td>
            @if (count($datas) > 0)
                <td style="text-align: right">{{ round(100 * ($dataTotal['trung_binh'] / count($datas)), 2) }} %</td>
            @else
                <td style="text-align: right">0%</td>
            @endif
        </tr>
        <tr>
            <td>Yếu</td>
            <td>{{ $dataTotal['yeu'] }}</td>
            @if (count($datas) > 0)
                <td style="text-align: right">{{ round(100 * ($dataTotal['yeu'] / count($datas)), 2) }} %</td>
            @else
                <td style="text-align: right">0%</td>
            @endif
        </tr>

    </table>


</body>
