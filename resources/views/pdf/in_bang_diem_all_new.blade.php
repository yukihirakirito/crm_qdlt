<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>In bảng điểm - {{ $title }}</title>
    <style>
        /**{padding:0;margin:0;text-decoration: none;}*/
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
        .information tr td:nth-child(1), 
        .information tr td:nth-child(3) {
            width: 25%;
        }
        .information tr td:nth-child(2), 
        .information tr td:nth-child(4) {
            width: 25%;
        }
        .more-information tr td:nth-child(1), 
        .more-information tr td:nth-child(3) {
            width: 35%;
        }
        .more-information tr td:nth-child(2), 
        .more-information tr td:nth-child(4) {
            width: 15%;
        }
        .more-information {
            font-size: 9px;
        }
        .grade tr th,
        .grade2 tr th {
            font-size: 9px;
            /*border: 1px solid #dddddd;*/
        }
        .grade tr th i,
        .grade2 tr th i {
            font-weight: initial !important;
            /*border: 1px solid #dddddd;*/
        }
        .grade tr.header td i,
        .grade2 tr.header td i {
            font-weight: initial !important;
            /*border: 1px solid #dddddd;*/
        }
        .grade tr.header td,
        .grade2 tr.header td {
            font-size: 11px;
        }

        .grade tr td,
        .grade2 tr td {
            /*border-top: 1px solid;*/
            font-size: 9px;
        }
        .grade,
        .grade2 {
            /*border: 1px solid;*/
            width: 100%;
            border-collapse: collapse;
        }
        .grade tr td:nth-child(4), 
        .grade tr td:nth-child(5), 
        .grade tr td:nth-child(6) {
            text-align: center;
        }

        .grade tr.header td {
            text-align: center;
        }

        .grade tr.header td:nth-child(1) {
            width: 5%;
        }

        .grade tr.header td:nth-child(4) {
            width: 8%;
        }

        .grade tr.header td:nth-child(6) {
            width: 10%;
        }

        .grade tr.header td:nth-child(5) {
            width: 15%;
        }

        .grade tr.header td:nth-child(2),
        .grade tr.header td:nth-child(3) {
            width: 31%;
        }

        .grade2 tr td {
            text-align: center;
        }


        /*.grade:last-child {*/
        /*    padding-left:15px;*/
        /*}*/
        /*.more-information tr td:nth-child(3), .more-information tr td:nth-child(4){*/
        /*    font-style: italic;*/
        /*}*/
        @page {
            header: page-header;
            footer: page-footer;
            margin-top: 15px;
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
@php
    $listSubjectPrint = [];
@endphp
@foreach($data as $k1 => $item)
    <div>
        <div style="text-align: center">
            {{-- <img src="{{ public_path('images/2017-FE-01.png') }}" alt="" width="170"> --}}
            <h3 class="title">
                BẢNG ĐIỂM HỌC TẬP<br>
                ACADEMIC TRANSCRIPT<br>
                <i style="font-size: 7px;font-weight: normal">
                    (Kèm theo Quyết định tốt nghiệp số {{ $item->so_quyet_dinh }}, cấp ngày {{ $item->ngay_cap }})<br>
                    (Attached to Decision No. {{ $item->so_quyet_dinh }}, issued on {{ $item->ngay_cap }})
                </i>
            </h3>
        </div>
        <table class="information" width="100%">
            <tr>
                <td>Họ tên/<i>Full name</i>:</td>
                <td><b>{{ $item->full_name }}</b></td>
                <td>MSSV/<i>Roll No</i>:</td>
                <td>{{ $item->user_code }}</td>
            </tr>
            <tr>
                <td>Ngày sinh: </td>
                <td>{{ $item->dob->format('d/m/Y') }}</td>
                <td>Hình thức đào tạo:</td>
                <td>Chính quy</td>
            </tr>
            <tr>
                <td><i>Date of birth</i>: </td>
                <td>{{ $item->dob->format('d/m/Y') }}</td>
                <td><i>Mode of Study</i>:</td>
                <td><i>Full - time</i></td>
            </tr>
            <tr>
                <td>Ngành: </td>
                <td>{{ $item->chi_tiet->nganh }}</td>
                <td>Chuyên ngành:</td>
                <td>{{ $item->chuyen_nganh }}</td>
            </tr>
            <tr>
                <td><i>Major</i>: </td>
                <td>{{ $item->chi_tiet->nganh_in_bang_en }}</td>
                <td><i>Specialization</i>: </td>
                <td></td>
            </tr>
            <tr>
                <td colspan="2"><i>Trình độ đào tạo theo Khung trình độ quốc gia: </i></td>
                <td colspan="2"><i>Cao đẳng</i></td>
            </tr>
            <tr>
                <td colspan="2"><i>Qualification levels according to Structure of Vietnamese </i></td>
                <td colspan="2"><i>College</i></td>
            </tr>
            <tr>
                <td colspan="4"><i>Qualifications Framework: </i></td>
            </tr>
        </table>
        @php
            $stt = 0;
        @endphp 
        <table style="width:100%;">
            <tr>
                <td style="vertical-align: baseline;width:100%">
                    <table class="grade" border="1">
                        <tr class="header">
                            <td><b>TT</b><br>No.</td>
                            <td><b>Môn học</b></td>
                            <td><b>Subject</b></td>
                            <td><b>Hệ số</b><br><i>Credit</i></td>
                            <td><b>Điểm số</b><br><i>Number Grade</i></td>
                            <td><b>Điểm chữ</b><br><i>Grade</i></td>
                        </tr>
                        @foreach ($item->bang_diem->details as $i => $monIn)
                            @php
                                $dataPrint = $monIn;
                                $subjectCode = $dataPrint->subject_code_pass ?? $dataPrint->subject_code;
                                if (!isset($listSubjectPrint[$subjectCode])) {
                                    $listSubjectPrint[$subjectCode] = \App\Models\Fu\Subject::select('subject_name', 'subject_name_en')->where('subject_code', $subjectCode)->first();
                                }
                                
                                $subjectPrint = $listSubjectPrint[$subjectCode];
                                if ($dataPrint->type == 2) {
                                    continue;
                                }
                                
                                $stt++;
                            @endphp
                            <tr>
                                <td>{{ $stt }}.</td>
                                <td>{{ $subjectPrint->subject_name }}</td>
                                <td>{{ $subjectPrint->subject_name_en }}</td>
                                <td>{{ $dataPrint->num_of_credit }}</td>
                                <td style="vertical-align: baseline;">{{ $dataPrint->point }}</td>
                                <td style="vertical-align: baseline;">{{ $dataPrint->grade_char }}</td>
                                {{-- @if ($dataPrint->type == 2 || $dataPrint->type == 3))
                                    <td>*</td>
                                @else
                                    <td>{{ $dataPrint->point }}</td>
                                @endif --}}
                            </tr>
                        @endforeach
                    </table>
                </td> 
            </tr>
        </table>
        {{--<table class="mien_giam" border="1">--}}
        {{--    <tr>--}}
        {{--        <th>STT<br><i>No.</i></th>--}}
        {{--        <th>Môn học được miễn trừ và bảo lưu điểm<br><i>Subjects which are exempted and reserved mark</i></th>--}}
        {{--        <th>Kết quả<br><i>Results</i></th>--}}
        {{--        <th>Lý do miễn trừ, bảo lưu điểm<br><i>Reasons for subjects exemption and mark reservation</i></th>--}}
        {{--    </tr>--}}
        {{--</table>--}}
        
        <h6 style="margin: 5px 0px">A. Môn học chuyển đổi/ <i>Transferred Subjects</i></h6>
        <table class="more-information2" width="100%">
            <tr>
                <td style="vertical-align: baseline;width:100%">
                    <table class="grade2" border="1">
                        <tr class="header">
                            <td style="width: 5%"><b>TT</b><br>No.</td>
                            <td style="width: 30%"><b>Môn học chuyển đổi</b><br><i>Transferred Subjects</i></td>
                            <td style="width: 20%"><b>Hệ số chuyển đổi</b><br><i>Transferred Credits</i></td>
                            <td style="width: 45%"><b>Lý do</b><br><i>Reasion</i></td>
                        </tr>
                        @php
                            $countMienGiam = 0;
                        @endphp
                        @foreach ($item->bang_diem->details as $i => $monIn)
                            @php
                                $dataPrint = $monIn;
                                $subjectCode = $dataPrint->subject_code_pass ?? $dataPrint->subject_code;
                                if (!isset($listSubjectPrint[$subjectCode])) {
                                    $listSubjectPrint[$subjectCode] = \App\Models\Fu\Subject::select('subject_name', 'subject_name_en')->where('subject_code', $subjectCode)->first();
                                }
                                
                                $subjectPrint = $listSubjectPrint[$subjectCode];
                                if ($dataPrint->type != 2) {
                                    continue;
                                }

                                $countMienGiam++;
                            @endphp
                            <tr>
                                <td>{{ $countMienGiam }}.</td>
                                <td>{{ $subjectPrint->subject_name }}<br><i>{{ $subjectPrint->subject_name_en }}</i></td>
                                <td>{{ $dataPrint->num_of_credit }}</td>
                                <td style="vertical-align: baseline;">Chuyển đổi tín chỉ</td>
                            </tr>
                        @endforeach
                    </table>
                </td> 
            </tr>
        </table>
        <div class="page-break"></div>
        <h6 style="margin: 5px 0px">B. Khen thưởng và kỷ luật/Reward and discipline</h6>
        <table class="more-information" width="100%">
            <tr>
                <td class="bold">Khen thưởng và kỷ luật:</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="3" class="bold">Lý do hạ mức xếp loại tốt nghiệp (nếu có):
                    <br>
                @if (isset($item->reasonsForLoweringGraduationGrade))
                    {!! $item->reasonsForLoweringGraduationGrade !!}
                @else
                    <p></p>
                @endif
                </td>
            </tr>
            <tr>
                <td colspan="3" class="italic">Reason for lowering Degree classification (if any):
                <br>
                @if (isset($item->reasonsForLoweringGraduationGradeEn))
                    {!! $item->reasonsForLoweringGraduationGradeEn !!}
                @else
                    <p></p>
                @endif
                </td>
                <p></p>
            </tr>
            <tr>
                <td class="italic">Reason for lowering Degree classification (if any):</td>
                <td></td>
            </tr>
            <tr>
                <td class="bold">Điểm đánh giá xếp loại tốt nghiệp:</td>
                <td class="bold">{{ $item->diem_tot_nghiep }}</td>
                <td class="bold">Xếp loại tốt nghiệp:</td>
                <td class="bold">{{ $item->loai_tot_nghiep }}</td>
            </tr>
            <tr>
                <td class="italic">Grade point average:</td>
                <td class="italic">{{ $item->diem_tot_nghiep }}</td>
                <td class="italic">Degree classification:</td>
                <td class="italic">{{ $item->loai_tot_nghiep_en }}</td>
            </tr>
            <tr>
                <td colspan="4" class="bold">Tổng số tín chỉ đã hoàn thành/<span class="italic">Total credits completed</span>: {{ $item->tin_chi_dat }} tín chỉ/<span class="italic">credits</span></td>
            </tr>
        </table>
        <table width="100%">
            <tr>
                <td colspan="4" style="text-align:center;font-size: 10px;font-weight: bold;padding-left: 500px">
                    <span style="font-weight: normal">Hà Nội, ngày {{$item->qd_day}} tháng {{$item->qd_month}} năm {{$item->qd_year}}</span><br>
                    <span>TUQ. HIỆU TRƯỞNG</span><br>
                    <span>TRƯỞNG BAN ĐÀO TẠO</span><br>
                    <i>Academic Head</i><br><br><br><br><br><br><br><br><br><br>
                    <span></span>
                </td>
            </tr>
        </table>
        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    </div>
@endforeach
<htmlpagefooter name="page-footer">
    <p style="font-size: 9px;font-style: italic;">
        <span style="text-decoration: underline;font-weight: bold;">Ghi chú/Note:</span><br>
        - Xếp loại: Xuất sắc (9.0-10); Giỏi (8.0-8.9); Khá (7.0-7.9); Trung bình (5.5-6.9).<br>
        - Grade: High distinction (9.0-10); Distinction (8.0-8.9); Merit (7.0-7.9); Strong pass (6.0-6.9); Pass (5.0-5.9).
    </p>
    <hr>
    <span style="font-size: 9px;">07.01.24-BM/FPL/HDCV/FE 1/3</span>
</htmlpagefooter>
</body>
