<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>test</title>
    <style>
        @page {
            margin-top: 15px;
        }
        body {
            font-family: "Times New Roman", sans-serif;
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
        .information tr td:nth-child(1), .information tr td:nth-child(3) {
            width: 25%;
        }
        .information tr td:nth-child(2), .information tr td:nth-child(4) {
            width: 25%;
        }
        .more-information tr td:nth-child(1), .more-information tr td:nth-child(3) {
            width: 35%;
        }
        .more-information tr td:nth-child(2), .more-information tr td:nth-child(4) {
            width: 15%;
        }
        .more-information {
            font-size: 9px;
        }
        .grade tr th {
            font-size: 9px;
            /*border: 1px solid #dddddd;*/
        }
        .grade tr td {
            border-top: 1px solid;
            font-size: 9px;
        }
        .grade {
            width: 100%;
            border-collapse: collapse;
        }
        .grade tr td:nth-child(1), .grade tr td:nth-child(3), .grade tr td:nth-child(4) {
            text-align: center;
        }
        /*.grade:last-child {*/
        /*    padding-left:15px;*/
        /*}*/
        .more-information tr td:nth-child(3), .more-information tr td:nth-child(4){
            font-style: italic;
        }
        @page {
            footer: page-footer;
        }
        .italic {
            font-style: italic;
        }
        .bold {
            font-weight: bold;
        }
        .mien_giam {
            border-collapse: collapse;
            font-size: 9px;
            width:100%;
            margin: 5px 4px;
        }
        .mien_giam tr th {
            text-align: center;
        }
    </style>
</head>
<body>
    <div style="text-align: center">
        {{-- <img src="{{ public_path('images/2017-FE-01.png') }}" alt="" width="170"> --}}
        <h3 class="title">
            BẢNG ĐIỂM HỌC TẬP<br>
            ACADEMIC TRANSCRIPT<br>
            <i style="font-size: 7px;font-weight: normal">
                (Kèm theo Quyết định tốt nghiệp số 1256/QĐ-ĐH , cấp ngày 30/09/2019)<br>
                (Attached to decision No. 1256/QĐ-ĐH , issued on 30/09/2019)
            </i>
        </h3>
    </div>
    <table class="information" width="100%">
        <tr>
            <td>Họ và tên: </td>
            <td><span class="fullname">nguyễn việt a</span></td>
            <td>MSSV: </td>
            <td>PH000000</td>
        </tr>
        <tr>
            <td class="italic">Fullname: </td>
            <td><span class="fullname italic">nguyen viet a</span></td>
            <td class="italic">Roll No: </td>
            <td class="italic">PH000000</td>
        </tr>
        <tr>
            <td>Ngày sinh: </td>
            <td>17/12/1992</td>
            <td>Hình thức đào tạo: </td>
            <td>Chính quy</td>
        </tr>
        <tr>
            <td class="italic">Date of Birth: </td>
            <td class="italic">17/12/1992</td>
            <td class="italic">Model of Study: </td>
            <td class="italic">Full-time</td>
        </tr>
        <tr>
            <td>Ngành: </td>
            <td>Thiết kế website</td>
        </tr>
        <tr>
            <td class="italic">Major: </td>
            <td class="italic">Web Engineering</td>
        </tr>
    </table>
    <table style="width:100%;">
        <tr>
            <td>
                <table class="grade" border="1">
                    <tr>
                        <th>TT<br>No.</th>
                        <th>Môn học<br>Subject</th>
                        <th>Hệ số<br>Credit</th>
                        <th>Điểm số<br>Mark</th>
                    </tr>
                    @for ($i = 0; $i < 18; $i++)
                    <tr>
                        <td>{{$i}}</td>
                        <td>Kỹ năng học tập<br><i>Soft skills: Studying and Learning Skills</i></td>
                        <td>3</td>
                        <td>10</td>
                    </tr>
                    @endfor
                </table>
            </td>
            <td style="vertical-align: baseline;">
                <table class="grade" border="1">
                    <tr>
                        <th>TT<br>No.</th>
                        <th>Môn học<br>Subject</th>
                        <th>Hệ số<br>Credit</th>
                        <th>Điểm số<br>Mark</th>
                    </tr>
                    @for ($i = 18; $i < 35; $i++)
                        <tr>
                            <td>{{$i}}</td>
                            <td>Kỹ năng học tập<br><i>Soft skills: Studying and Learning Skills</i></td>
                            <td>3</td>
                            <td>10</td>
                        </tr>
                    @endfor
                </table>
            </td>
        </tr>
    </table>
    <table class="mien_giam" border="1">
        <tr>
            <th>STT<br><i>No.</i></th>
            <th>Môn học được miễn trừ và bảo lưu điểm<br><i>Subjects which are exempted and reserved mark</i></th>
            <th>Kết quả<br><i>Results</i></th>
            <th>Lý do miễn trừ, bảo lưu điểm<br><i>Reasons for subjects exemption and mark reservation</i></th>
        </tr>
    </table>
    <table class="more-information" width="100%">
        <tr>
            <td>Khen thưởng và kỷ luật:</td>
            <td></td>
            <td>Reward and discipline:</td>
            <td></td>
        </tr>
        <tr>
            <td>Lý do hạ xếp loại tốt nghiệp(nếu có):</td>
            <td></td>
            <td>Reason for lowering Degree classification (if any):</td>
            <td></td>
        </tr>
        <tr>
            <td>Giáo dục quốc phòng:</td>
            <td>Đạt</td>
            <td>Military education:</td>
            <td>Pass</td>
        </tr>
        <tr>
            <td>Giáo dục thể chất:</td>
            <td>Đạt</td>
            <td>Physical education:</td>
            <td>Pass</td>
        </tr>
        <tr>
            <td>Thực tập tại doanh nghiệp:</td>
            <td>Đạt</td>
            <td>On the job training:</td>
            <td>Pass</td>
        </tr>
        <tr>
            <td>Điểm tốt nghiệp:</td>
            <td>10</td>
            <td>Grade point:</td>
            <td>10</td>
        </tr>
        <tr>
            <td>Tốt nghiệp loại:</td>
            <td>Xuất sắc</td>
            <td>Degree:</td>
            <td>Excellent</td>
        </tr>
    </table>
    <table width="100%">
        <tr>
            <td colspan="4" style="text-align:center;font-size: 10px;font-weight: bold;padding-left: 500px">
                <span>TUQ. HIỆU TRƯỞNG</span><br>
                <span>TRƯỞNG BAN ĐÀO TẠO</span><br>
                <i>Academic Head</i><br><br><br><br><br><br><br><br><br><br>
                <span></span>
            </td>
        </tr>
    </table>
    <htmlpagefooter name="page-footer">
        <p style="font-size: 9px;font-style: italic">
            Ghi chú:(*) Chuyển đổi tương đương)/(*) Transfer credits.<br>
            Xếp loại: Xuất sắc (9.0-10); Giỏi (8.0-8.9); Khá (7.0-7.9); Trung bình khá (6.0-6.9); Trung bình (5.0-5.9).<br>
            Grade: Excellent (9.0-10); Very good (8.0-8.9); Good (7.0-7.9); Fairly good (6.0-6.9); Ordinary (5.0-5.9).
        </p>
        <hr>
        <span style="font-size: 9px;">06.02b-BM/TN/HDCV/FE {PAGENO}</span>
    </htmlpagefooter>
</body>

