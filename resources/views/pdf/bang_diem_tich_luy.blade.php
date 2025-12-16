<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Bảng điểm tích luỹ - {{ $title }}</title>
    <style>
        /**{padding:0;margin:0;text-decoration: none;}*/
        body {
            font-family: "Times New Roman", sans-serif;
        }
        div.logo {
            padding-top:80px;
        }
        .title{
            text-align: center;
            letter-spacing: 0;
        }
        .page-break {
            page-break-after: always;
        }
        .fullname {
            font-weight: bold;
            text-transform: capitalize;
        }
        .information {
            font-size: 9px;
        }
        .grade tr td, .grade tr th  {
            border: 1px solid #dddddd;
            padding: 3px;
        }
        .information tr td:nth-child(1), .information tr td:nth-child(3), .information tr td:nth-child(5) {
            width: 15%;
        }
        .information tr td:nth-child(2), .information tr td:nth-child(4), .information tr td:nth-child(6) {
            width: 18%;
        }
        .more-information tr td:nth-child(1), .more-information tr td:nth-child(3), .more-information tr td:nth-child(5) {
            width: 15%;
        }
        .more-information tr td:nth-child(2), .more-information tr td:nth-child(4), .more-information tr td:nth-child(6) {
            width: 18%;
        }
        .more-information {
            font-size: 9px;
        }
        .grade tr th {
            font-size: 9px;
            /*border: 1px solid #dddddd;*/
        }
        .grade tr td {
            /*border-top: 1px solid;*/
            font-size: 9px;
        }
        .grade {
            width: 100%;
            border-collapse: collapse;
        }
        .grade tr td:nth-child(1), .grade tr td:nth-child(2), .grade tr td:nth-child(4), .grade tr td:nth-child(5), .grade tr td:nth-child(6), .grade tr td:nth-child(7) {
            text-align: center;
        }
        @page {
            header: page-header;
            footer: page-footer;
            margin-top: 15px;
        }
        .bold {
            font-weight: bold;
        }
        .capitalize {
            text-transform: capitalize;
        }
        .pass {
            color: green;
        }
        .not_pass {
            color: red;
        }
    </style>
</head>
<body>
    <div class="logo" style="text-align: center">
        <!-- <img src="{{ public_path('images/2017-FE-01.png') }}" alt="" width="170"> -->
        <h3 class="title">
            BẢNG ĐIỂM TÍCH LUỸ
        </h3>
    </div>
    <table class="information" width="100%">
        <tr>
            <td>Họ và tên: </td>
            <td><span class="fullname">{{ $item->user->fullname() }}</span></td>
            <td>MSSV: </td>
            <td class="bold">{{ $item->user->user_code }}</td>
            <td>Năm sinh: </td>
            <td class="bold">{{ $item->user->user_DOB }}</td>
        </tr>
        <tr>
            <td>Số CMND: </td>
            <td class="bold">{{ $item->user->cmt }}</td>
            <td>Chuyên ngành: </td>
            <td class="bold">{{ $item->user->brand_name }}</td>
            <td>Ngày cập nhật: </td>
            <td class="bold">{{ now()->format('d/m/Y') }}</td>
        </tr>
    </table>
    <table style="width:100%;" class="grade" border="1">
        <tr>
            <th>TT</th>
            <th>Mã môn</th>
            <th>Tên môn</th>
            <th>Hệ số</th>
            <th>Điểm số</th>
            <th>Học kỳ</th>
            <th>Tình trạng</th>
        </tr>
        @foreach($item->details()->whereNotIn('status', [0,-2])->orderBy('ki_thu', 'asc')->get() as $subject)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ ($subject->subject_code_replace ?? ($subject->subject_code_pass ?? $subject->subject_code)) }}</td>
                <td>{{ ($subject->subject_name_replace ?? ($subject->subject_name_pass ?? $subject->subject_name)) }}</td>
                {{-- <td>{{ ($subject->subject_code_pass != null ? $subject->subject_code_pass : $subject->subject_code) }}</td>
                <td>{{ ($subject->subject_name_pass != null ? $subject->subject_name_pass : $subject->subject_name) }}</td> --}}
                <td>{{ $subject->num_of_credit }}</td>
                <td>
                    @if($subject->type == 2 || $subject->type == 3)
                        *
                    @else
                        {{ $subject->point }}
                    @endif
                </td>
                <td class="capitalize">{{ $subject->term_name }}</td>
                <td>
                    @if($subject->status == 1)
                        <span class="bold pass">Đạt</span>
                    @elseif($subject->status == 0)
                        <span>Chưa học</span>
                    @elseif($subject->status == -2)
                        <span>Đang học</span>
                    @elseif($subject->subject_code == 'HN1' || $subject->subject_code == 'HN2' || $subject->subject_code == 'DH' || $subject->subject_code == 'DH1' || $subject->subject_code == 'DH2' || $subject->subject_code == 'SH' || $subject->subject_code == 'SHTT')
                    <span>Đã tham gia</span>
                    @else
                        <span class="bold not_pass">Chưa đạt</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>

    <table class="more-information" width="100%">
        <tr>
            <td>Số môn còn nợ:</td>
            <td class="bold">{{ $item->subject_not_done }}</td>
            <td>Số môn đã học:</td>
            <td class="bold">{{ $item->subject_done }}</td>
            <td>Điểm trung bình:</td>
            <td class="bold">{{ $item->dtb }}</td>
        </tr>
    </table>
    <table width="100%">
        <tr>
            <td colspan="4" style="text-align:center;font-size: 10px;font-weight: bold;padding-left: 500px">
                <span> HIỆU TRƯỞNG</span>
       
            </td>
        </tr>
    </table>
<htmlpagefooter name="page-footer">
    <hr>
    <span style="font-size: 9px;">04.29-BM/ĐT/HDCV/FE</span>
</htmlpagefooter>
</body>


