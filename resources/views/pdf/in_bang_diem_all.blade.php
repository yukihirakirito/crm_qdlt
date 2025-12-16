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
            /*border-top: 1px solid;*/
            font-size: 9px;
        }
        .grade {
            /*border: 1px solid;*/
            width: 100%;
            border-collapse: collapse;
        }
        .grade tr td:nth-child(1), .grade tr td:nth-child(3), .grade tr td:nth-child(4) {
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
@foreach($data as $item)
    <div style="text-align: center">
        {{-- <img src="{{ public_path('images/2017-FE-01.png') }}" alt="" width="170"> --}}
        <h3 class="title">
            BẢNG ĐIỂM HỌC TẬP<br>
            ACADEMIC TRANSCRIPT<br>
            <i style="font-size: 7px;font-weight: normal">
                (Kèm theo Quyết định tốt nghiệp số {{ $item->so_quyet_dinh }}, cấp ngày {{ $item->ngay_cap }})<br>
                (Attached to decision No. {{ $item->so_quyet_dinh }}, issued on {{ $item->ngay_cap }})
            </i>
        </h3>
    </div>
    <table class="information" width="100%">
        <tr>
            <td>Họ và tên: </td>
            <td><span class="fullname">{{ $item->full_name }}</span></td>
            <td>MSSV: </td>
            <td>{{ $item->user_code }}</td>

        </tr>
        <tr>
            <td class="italic">Fullname: </td>
            <td><span class="fullname italic">{{ str_slug($item->full_name, ' ') }}</span></td>
            <td class="italic">Roll No: </td>
            <td class="italic">{{ $item->user_code }}</td>
        </tr>
        <tr>
            <td>Ngày sinh: </td>
            <td>{{ $item->dob_trans_vi }}</td>
            <td>Hình thức đào tạo: </td>
            <td>Chính quy</td>

        </tr>
        <tr>
            <td class="italic">Date of Birth: </td>
            <td class="italic">{{ $item->dob->format('jS-F-Y') }}</td>
            <td class="italic">Model of study: </td>
            <td class="italic">Full-time</td>
        </tr>
        <tr>
            <td>Chuyên ngành: </td>
            <td>{{ $item->nganh_in_bang }}</td>
        </tr>
        <tr>
            <td class="italic">Major: </td>
            <td class="italic">{{ $item->nganh_in_bang_en }}</td>
        </tr>
    </table>
    <table style="width:100%;">
        <tr>
            <td style="vertical-align: baseline;width:50%">
                <table class="grade" border="1">
                    <tr>
                        <th>TT<br>No.</th>
                        <th>Môn học<br>Subject</th>
                        <th>Hệ số<br>Credit</th>
                        <th>Điểm số<br>Mark</th>
                    </tr>
                    @for ($i = 0; $i < $item->i; $i++)
                        @if(isset($item->bang_diem->details[$i]) && $item->bang_diem->details[$i]->type != 5)
                            @php
                                $dataPrint = $item->bang_diem->details[$i];
                                $subjectCode = $dataPrint->subject_code_pass ?? $dataPrint->subject_code;
                                if (!isset($listSubjectPrint[$subjectCode])) {
                                    $listSubjectPrint[$subjectCode] = \App\Models\Fu\Subject::select('subject_name', 'subject_name_en')->where('subject_code', $subjectCode)->first();
                                }
                                
                                $subjectPrint = $listSubjectPrint[$subjectCode];
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $subjectPrint->subject_name }}<br><i>{{ $subjectPrint->subject_name_en }}</i></td>
                                <td>{{ $dataPrint->num_of_credit }}</td>
                                @if ($dataPrint->type == 2 || $dataPrint->type == 3))
                                    <td>*</td>
                                @else
                                    <td>{{ $dataPrint->point }}</td>
                                @endif
                            </tr>
                        @else
                            @dd($item)
                        @endif
                    @endfor
                </table>
            </td>
            <td style="vertical-align: baseline;width:50%">
                <table class="grade" border="1">
                    <tr>
                        <th>TT<br>No.</th>
                        <th>Môn học<br>Subject</th>
                        <th>Hệ số<br>Credit</th>
                        <th>Điểm số<br>Mark</th>
                    </tr>
                    @for ($i = $item->i; $i < $item->bang_diem->details->count(); $i++)
                        @if(isset($item->bang_diem->details[$i]) && $item->bang_diem->details[$i]->type != 5)
                            @php
                                $dataPrint = $item->bang_diem->details[$i];
                                $subjectCode = $dataPrint->subject_code_pass ?? $dataPrint->subject_code;
                                if (!isset($listSubjectPrint[$subjectCode])) {
                                    $listSubjectPrint[$subjectCode] = \App\Models\Fu\Subject::select('subject_name', 'subject_name_en')->where('subject_code', $subjectCode)->first();
                                }
                                
                                $subjectPrint = $listSubjectPrint[$subjectCode];
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $subjectPrint->subject_name }}<br><i>{{ $subjectPrint->subject_name_en }}</i></td>
                                <td>{{ $dataPrint->num_of_credit }}</td>
                                @if ($dataPrint->type == 2 || $dataPrint->type == 3))
                                    <td>*</td>
                                @else
                                    <td>{{ $dataPrint->point }}</td>
                                @endif
                            </tr>
                        @else
                            @dd($item)
                        @endif
                    @endfor
                    @if ($item->type == 1)
                        <tr>
                            <td>{{ $item->bang_diem->details->count() + 1 }}</td>
                            <td>Điểm thi tốt nghiệp lý thuyết nghề<br><i>Graduation theoretical exam</i></td>
                            <td></td>
                            <td>{{$item->diem_ly_thuyet}}</td>
                        </tr>
                        <tr>
                            <td>{{ $item->bang_diem->details->count() + 2 }}</td>
                            <td>Điểm thi tốt nghiệp thực hành nghề<br><i>Graduation practical exam </i></td>
                            <td></td>
                            <td>{{$item->diem_thuc_hanh}}</td>
                        </tr>
                        @if (!in_array($item->brand_code, ['QTKS','HDDL','QTNH']) || (in_array($item->brand_code, ['QTKS','HDDL','QTNH']) && $item->khoa_thuc_hoc < 13.3))
                            <tr>
                                <td>{{ $item->bang_diem->details->count() + 3 }}</td>
                                <td>Điểm thi tốt nghiệp chính trị<br><i>Graduation politics exam</i></td>
                                <td></td>
                                <td>{{ ($item->chinh_tri == -1 ? "*" : $item->chinh_tri) }}</td>
                            </tr>
                        @endif
                    @endif
                </table>
            </td>
        </tr>
    </table>
    <table class="more-information" width="100%">
        <tr>
            <td class="bold">Khen thưởng và kỷ luật:</td>
            <td></td>
        </tr>
        <tr>
            <td class="italic">Reward and discipline:</td>
            <td></td>
        </tr>
        <tr>
            <td class="bold">Lý do hạ xếp loại tốt nghiệp (nếu có):</td>
            <td></td>
        </tr>
        <tr>
            <td class="italic">Reason for lowering Degree classification (if any):</td>
            <td></td>
        </tr>
        <tr>
            <td class="bold">Giáo dục quốc phòng{{ $item->gdqp_tc ? " ($item->gdqp_tc tín chỉ)":null }}: </td>
            <td class="bold">{{ $item->gdqp ? 'Đạt':'Không đạt' }}</td>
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
                <span>Nguyễn Thanh Nam</span>
            </td>
        </tr>
    </table>
    @if(!$loop->last)
        <div class="page-break"></div>
    @endif
@endforeach
<htmlpagefooter name="page-footer">
    <p style="font-size: 9px;font-style: italic;">
        <span style="text-decoration: underline;font-weight: bold;">Ghi chú:</span>(*) Chuyển đổi tương đương)/(*) Transfer credits.<br>
        Xếp loại: Xuất sắc (9.0-10); Giỏi (8.0-8.9); Khá (7.0-7.9); Trung bình khá (6.0-6.9); Trung bình (5.0-5.9).<br>
        Grade: High distinction (9.0-10); Distinction (8.0-8.9); Merit (7.0-7.9); Strong pass (6.0-6.9); Pass (5.0-5.9).
    </p>
    <hr>
    <span style="font-size: 9px;">06.02b-BM/TN/HDCV/FE 1/2</span>
</htmlpagefooter>
</body>
