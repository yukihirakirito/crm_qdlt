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
        .information tr td:nth-child(1) {
            width: 23%;
        }
        .information tr td:nth-child(2) {
            width: 27%;
        }
        .information tr td:nth-child(3) {
            width: 25%;
        }
        .information tr td:nth-child(4) {
            width: 25%;
        }
        .more-information tr td:nth-child(1) {
            width: 38%;
        }
        .more-information tr td:nth-child(2) {
            width: 12%;
        }
        .more-information tr td:nth-child(3) {
            width: 35%;
        }
        .more-information tr td:nth-child(4) {
            width: 15%;
        }
        .more-information {
            font-size: 9px;
        }
        .grade tr.header td i,
        .grade2 tr.header td i {
            font-weight: initial !important;
            /*border: 1px solid #dddddd;*/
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

        
        .grade2 tr.header td:nth-child(1),
        .grade tr.header td:nth-child(1) {
            width: 5%;
        }

        .grade tr.header td:nth-child(2),
        .grade tr.header td:nth-child(3) {
            width: 35%;
        }

        .grade2 tr.header td:nth-child(2),
        .grade2 tr.header td:nth-child(3) {
            width: 25%;
        }

        .grade2 tr.header td:nth-child(4) {
            width: 11.5%;
        }
        .grade2 tr.header td:nth-child(5) {
            width: 33.5%;
        }

        .grade tr.header td:nth-child(4) {
            width: 7%;
        }

        .grade tr.header td:nth-child(5) {
            width: 10%;
        }

        .grade tr.header td:nth-child(6) {
            width: 8%;
        }

        .grade2 tr.header td,
        .grade2 tr td:nth-child(1),
        .grade2 tr td:nth-child(4),
        .grade2 tr td:nth-child(5) {
            text-align: center;
        }

        .change-font-fm {
            font-size: 8px;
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
        .row-config {
            padding: 5px 0px;
        }
        
        .grade2 .header td::nth-child(1) {
            width: 5%;
        }
        
        .grade2 .header td::nth-child(2) {
            width: 25%;
        }
        
        .grade2 .header td::nth-child(3) {
            width: 25%;
        }
    </style>
</head>
<body>
@php
    $listSubjectPrint = [];
    $breakPoint = 23;
    if (!isset($listLearnGDQP)) {
        $listLearnGDQP = [];
    }
@endphp
@foreach($data as $k1 => $item)
    @php
        $breakPoinCusstom = $breakPoint;
        $checkBreakPoin = 0;
        if (strlen($item->chi_tiet->nganh_in_bang) > 28) {
            $checkBreakPoin++;
        }

        // if (strlen($item->chi_tiet->nganh_in_bang) > 28) {
        //     $checkBreakPoin++;
        // }

        // if(strlen(\Str::slug($item->full_name)) > 22) {
        //     $checkBreakPoin++;
        // }
        $checkBreak = [
            'grade1' => 0,
            'grade2' => 0,
            'index2' => 0,
        ];
        $countMienGiam = 0;
        $stt = 0;
        $listSubjectPrinted = [];
        $numberOfCreditGDQP = 0;
        if (!isset($listLearnGDQP[$item->user_login])) {
            $numberOfCreditGDQP = $item->gdqp_tc;
        }
    @endphp
    <div class="row-config">
        {{-- left --}}
        <div style="width:50%; float:left;">
            <div style="padding-right: 5px">
                <div style="text-align: center">
                    {{-- <img src="{{ public_path('images/2017-FE-01.png') }}" alt="" width="170"> --}}
                    @php
                    @endphp
                    {{-- @if ($graduationCampaign->Legal_entity == 1)
                        <img src="{{ $image  }}" alt="" width="150">
                    @else
                        <img src="{{ $image2 }}" alt="" width="150">
                    @endif --}}
                    <h5 class="title">
                        BẢNG ĐIỂM HỌC TẬP<br>
                        ACADEMIC TRANSCRIPT<br>
                        <span style="font-size: 9px;font-weight: normal">
                            (Kèm theo Quyết định tốt nghiệp số {{ $item->so_quyet_dinh }}, cấp ngày {{ $item->ngay_cap }})<br>
                            <i>(Attached to Decision <i>No.</i> {{ $item->so_quyet_dinh }}, issued on {{ $item->ngay_cap }})</i>
                        </span>
                    </h5>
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
                        <td><i>{{ $item->dob->format('d/m/Y') }}</i></td>
                        <td><i>Mode of Study</i>:</td>
                        <td><i>Full - time</i></td>
                    </tr>
                    <tr>
                        <td>Ngành: </td>
                        <td>{{ $item->chi_tiet->nganh_in_bang }}</td>
                        <td>Chuyên ngành:</td>
                        <td>{{ $item->chi_tiet->chuyen_nganh_in_bang }}</td>
                    </tr>
                    <tr>
                        <td><i>Major</i>: </td>
                        <td><i>{{ $item->chi_tiet->nganh_in_bang_en }}</i></td>
                        <td><i>Specialization</i>: </td>
                        <td><i>{{ $item->chi_tiet->chuyen_nganh_in_bang_en }}</i></td>
                    </tr>
                    <tr>
                        <td colspan="3">Trình độ đào tạo theo Khung trình độ quốc gia: </td>
                        <td colspan="1">Cao đẳng</td>
                    </tr>
                    <tr>
                        <td colspan="3"><i>Qualification levels according to Structure of Vietnamese Qualifications Framework: </i></td>
                        <td colspan="1"><i>College</i></td>
                    </tr>
                </table>
                <table style="width:100%;">
                    <tr>
                        <td style="vertical-align: baseline;width:100%">
                            <table class="grade" border="1">
                                <tr class="header">
                                    <td><b>TT</b><br><i>No.</i></td>
                                    <td><b>Môn học</b></td>
                                    <td><i><b>Subject</b></i></td>
                                    <td><b>Tín chỉ</b><br><i>Credit</i></td>
                                    <td><b>Điểm số</b><br><i>Number Grade</i></td>
                                    <td><b>Điểm chữ</b><br><i>Letter Grade</i></td>
                                </tr>
                                @foreach ($item->bang_diem->details->where('type', '!=', 2) as $i => $monIn)
                                    @php
                                        if ($stt >= $breakPoinCusstom) break;
                                        $dataPrint = $monIn;
                                        $subjectCode = $dataPrint->subject_code_pass ?? $dataPrint->subject_code;
                                        $listSubjectPrinted[] = $subjectCode;
                                        if (!isset($listSubjectPrint[$subjectCode])) {
                                            $listSubjectPrint[$subjectCode] = \App\Models\Fu\Subject::select('subject_name', 'subject_name_en')->where('subject_code', $subjectCode)->first();
                                        }
                                        
                                        $subjectPrint = $listSubjectPrint[$subjectCode];
                                        if ($dataPrint->type == 2) {
                                            continue;
                                        }

                                        $checkBreak['grade1']++;
                                        // if (strlen($subjectPrint->subject_name_en) > 41 || strlen($subjectPrint->subject_name) > 41) {
                                        if (strlen(preg_replace('#[^0-9a-z ]+#i', '-', $subjectPrint->subject_name_en)) > 30 || strlen(preg_replace('#[^0-9a-z ]+#i', '-', $subjectPrint->subject_name)) > 30) {
                                            $checkBreakPoin++;
                                            if ($checkBreakPoin > 4 && $breakPoinCusstom == $breakPoint) {
                                                $breakPoinCusstom = $breakPoinCusstom - 1;
                                            } elseif ($checkBreakPoin > 5) {
                                                $breakPoinCusstom = $breakPoinCusstom - 1;
                                            }
                                        }
                                        
                                        $stt++;
                                    @endphp
                                    <tr>
                                        <td>{{ $stt }}.</td>
                                        <td>{{ $subjectPrint->subject_name }}</td>
                                        <td><i>{{ $subjectPrint->subject_name_en }}</i></td>
                                        <td>{{ $dataPrint->num_of_credit }}</td>
                                        <td>{{ $dataPrint->point }}</td>
                                        <td style="text-align: left;padding-left: 15px;">{!! $dataPrint->grade_char !!}</td>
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
                {{--        <th>STT<br><i><i>No.</i></i></th>--}}
                {{--        <th>Môn học được miễn trừ và bảo lưu điểm<br><i>Subjects which are exempted and reserved mark</i></th>--}}
                {{--        <th>Kết quả<br><i>Results</i></th>--}}
                {{--        <th>Lý do miễn trừ, bảo lưu điểm<br><i>Reasons for subjects exemption and mark reservation</i></th>--}}
                {{--    </tr>--}}
                {{--</table>--}}
                
                @if (
                    ($item->bang_diem->details->where('type', '!=', 2)->count() - 4) < $breakPoinCusstom
                    && $checkBreak['grade1'] >= $item->bang_diem->details->where('type', '!=', 2)->count()
                )
                    @php
                        $checkBreak['grade1'] = $checkBreak['grade1'] + 4;
                    @endphp
                    {{--<table class="mien_giam" border="1">--}}
                    {{--    <tr>--}}
                    {{--        <th>STT<br><i><i>No.</i></i></th>--}}
                    {{--        <th>Môn học được miễn trừ và bảo lưu điểm<br><i>Subjects which are exempted and reserved mark</i></th>--}}
                    {{--        <th>Kết quả<br><i>Results</i></th>--}}
                    {{--        <th>Lý do miễn trừ, bảo lưu điểm<br><i>Reasons for subjects exemption and mark reservation</i></th>--}}
                    {{--    </tr>--}}
                    {{--</table>--}}
                
                    <h6 style="margin: 5px 0px">A. Môn học chuyển đổi / <i>Transferred Subjects</i></h6>
                    <table class="more-information2" width="100%">
                        <tr>
                            <td style="vertical-align: baseline;width:100%">
                                <table class="grade2" border="1">
                                    <tr class="header">
                                        <td><b>TT</b><br><i>No.</i></td>
                                        <td><b>Môn học chuyển đổi</b></td>
                                        <td><b><i>Transferred Subjects</i></b></td>
                                        <td><b>Tín chỉ chuyển đổi</b><br><i>Transferred Credits</i></td>
                                        <td><b>Lý do</b><br><i>Reasons</i></td>
                                    </tr>
                                    @foreach ($item->bang_diem->details as $i => $monIn)
                                        @php
                                            if (($checkBreak['grade1'] + $checkBreak['grade2'] + 3) >= $breakPoinCusstom) {
                                                break;
                                            }

                                            $dataPrint = $monIn;
                                            $subjectCode = $dataPrint->subject_code_pass ?? $dataPrint->subject_code;
                                            if (!isset($listSubjectPrint[$subjectCode])) {
                                                $listSubjectPrint[$subjectCode] = \App\Models\Fu\Subject::select('subject_name', 'subject_name_en')->where('subject_code', $subjectCode)->first();
                                            }
                                            
                                            $subjectPrint = $listSubjectPrint[$subjectCode];
                                            if ($dataPrint->type != 2) {
                                                continue;
                                            }
            
                                            $checkBreak['grade2']++;
                                            $checkBreak['index2'] = $i + 1;
                                            $countMienGiam++;
                                        @endphp
                                        <tr>
                                            <td>{{ $countMienGiam }}.</td>
                                            <td>{{ $subjectPrint->subject_name }}</td>
                                            <td><i>{{ $subjectPrint->subject_name_en }}</i></td>
                                            <td>{{ $dataPrint->num_of_credit }}</td>
                                            <td style="vertical-align: baseline;">Chuyển đổi tín chỉ / <i>Transferred Credits</i></td>
                                        </tr>
                                    @endforeach
                                </table>
                            </td> 
                        </tr>
                    </table>
                @endif
            </div>
        </div>

        {{-- right --}}
        <div style="width:50%; float:left;">
            <div style="padding-left: 5px">
                @if (count($item->bang_diem->details->where('type', '!=', 2)) >= $breakPoinCusstom)
                    <table style="width:100%;">
                        <tr>
                            <td style="vertical-align: baseline;width:100%">
                                <table class="grade" border="1">
                                    <tr class="header">
                                        <td><b>TT</b><br><i>No.</i></td>
                                        <td><b>Môn học</b></td>
                                        <td><i><b>Subject</b></i></td>
                                        <td><b>Tín chỉ</b><br><i>Credit</i></td>
                                        <td><b>Điểm số</b><br><i>Number Grade</i></td>
                                        <td><b>Điểm chữ</b><br><i>Letter Grade</i></td>
                                    </tr>
                                    @foreach ($item->bang_diem->details->where('type', '!=', 2) as $i => $monIn)
                                        @php
                                            if ($stt < $breakPoinCusstom) continue;
                                            $dataPrint = $monIn;
                                            $subjectCode = $dataPrint->subject_code_pass ?? $dataPrint->subject_code;
                                            if (in_array($subjectCode, $listSubjectPrinted)) {
                                                continue;
                                            }
                                            
                                            $listSubjectPrinted[] = $subjectCode;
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
                                            <td><i>{{ $subjectPrint->subject_name_en }}</i></td>
                                            <td>{{ $dataPrint->num_of_credit }}</td>
                                            <td>{{ $dataPrint->point }}</td>
                                            <td style="text-align: left;padding-left: 15px;">{!! $dataPrint->grade_char !!}</td>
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
                @endif

                @if ($checkBreak['index2'] == 0)
                    <h6 style="margin: 5px 0px">A. Môn học chuyển đổi / <i>Transferred Subjects</i></h6>
                @endif
                <table class="more-information2" width="100%">
                    <tr>
                        <td style="vertical-align: baseline;width:100%">
                            <table class="grade2" border="1">
                                <tr class="header">
                                    <td><b>TT</b><br><i>No.</i></td>
                                    <td><b>Môn học chuyển đổi</b></td>
                                    <td><b><i>Transferred Subjects</i></b></td>
                                    <td><b>Tín chỉ chuyển đổi</b><br><i>Transferred Credits</i></td>
                                    <td><b>Lý do</b><br><i>Reasons</i></td>
                                </tr>
                                @foreach ($item->bang_diem->details as $i => $monIn)
                                    @php
                                        if (($checkBreak['index2'] - 1) >= $i) continue;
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
                                        <td>{{ $subjectPrint->subject_name }}</td>
                                        <td><i>{{ $subjectPrint->subject_name_en }}</i></td>
                                        <td>{{ $dataPrint->num_of_credit }}</td>
                                        <td style="vertical-align: baseline;">Chuyển đổi tín chỉ / <i>Transferred Credits</i></td>
                                    </tr>
                                @endforeach
                            </table>
                        </td> 
                    </tr>
                </table>
                <h6 style="margin: 5px 0px">B. Khen thưởng và kỷ luật / <i>Reward and discipline</i></h6>
                <table class="more-information" width="100%">
                    <tr>
                        <td colspan="2" class="bold">Khen thưởng và kỷ luật:</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="italic">Reward and discipline:</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="bold">Lý do hạ mức xếp loại tốt nghiệp (nếu có):</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="italic">Reason for lowering Degree classification (if any):</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td class="bold">Điểm trung bình tốt nghiệp:</td>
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
                        <td colspan="4" class="bold">Tổng số tín chỉ đã hoàn thành / <span class="italic">Total credits completed</span>: {{ ($item->tin_chi_dat + $numberOfCreditGDQP) }} tín chỉ / <span class="italic">credits</span></td>
                    </tr>
                </table>
                <table width="100%">
                    <tr>
                        <td style="width:60%"></td>
                        <td style="text-align:center;font-size: 10px;font-weight: bold; width:40%;margin: 0 auto">
                            <span style="font-weight: normal">Hà Nội, ngày {{$item->qd_day}} tháng {{$item->qd_month}} năm {{$item->qd_year}}</span><br>
                            <span>TUQ. HIỆU TRƯỞNG</span><br>
                            <span>TRƯỞNG BAN ĐÀO TẠO</span><br>
                            <i>Academic Head</i><br><br><br><br><br><br><br>
                            <span></span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <div style="clear: both;"></div>
    </div>
    <div class="page-break"></div>
@endforeach
<htmlpagefooter name="page-footer">
    <p style="font-size: 9px;font-style: italic;margin: 0px !important;">
        <span style="text-decoration: underline;font-weight: bold;">Ghi chú / Note:</span><br>
        Xếp loại: Xuất sắc (9.0-10); Giỏi (8.0-8.9); Khá (7.0-7.9); Trung bình khá (6.0-6.9); Trung bình (5.0-5.9).<br>
        Grade: High distinction (9.0-10); Distinction (8.0-8.9); Merit (7.0-7.9); Strong pass (6.0-6.9); Pass (5.0-5.9).
    </p>
    <hr style="    margin: 5px 0px;">
    <span style="font-size: 9px;">07.01.24-BM/FPL/HDCV/FE 1/3</span>
</htmlpagefooter>
</body>
