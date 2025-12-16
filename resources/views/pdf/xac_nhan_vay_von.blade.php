<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>PHIEU_XNSV</title>
    <style type="text/css">
            <!--
            body {
                font-size: 10pt;
                font-family: "Times New Roman", Times, serif;
                position: relative;
            }
            #tentruong {
                width: 200px;
                height: 60px;
                margin-left: 47px;
                margin-top: 24px;
                display: inline-block;
                text-align: center;
            }

            #header {
                position: relative;
                width: 100%;
                overflow: hidden;
            }

            #logo-header {
                position: absolute;
                left: 0;
            }

            #tieungu {
                width: 350px;
                height: 60px;
                margin-right: 10px;
                margin-top: 2px;
                display: inline-block;
                text-align: center;
                right: 0;
            }

            p {
                margin-left: 75px;
            }

            p.nomargin {
                margin: 0px;
                font-size: 10pt;
            }

            .bold {
                font-weight: bold;
            }

            .underline {
                text-decoration: underline;
            }

            p#xacnhan {
                font-weight: bold;
                text-decoration: underline;
                font-style: italic;
                margin-left: 70px;

            }

            h1 {
                font-size: 14pt;
                font-weight: bold;
                text-align: center;
                margin-top: 0px;
            }

            #chuky {
                float: left;
                text-align: center;
                font-size: 10pt;

            }
            #footer{
                position: absolute;
                bottom: 50px;
            }
            #footer p {
                margin-left: 50px;
                font-size: 7pt;
                line-height: 10px;
            }

            #footer hr {
                margin-left: 0px !important;

            }

            p#iso_code {
                font-family: Arial;
                font-size: 7pt;
                color: gray;

            }

            .head {
                width: 100%;

            }

            .header {
                width: 100%;
                overflow: hidden;
            }

            .header-logo {
                padding-top: 80px;
                width: 50%;
                overflow: hidden;
                float: left;
                text-align: center;
            }

            .header-tieungu {
                width: 50%;
                overflow: hidden;
                float: right;
                text-align: center;
                padding-top: 80px;
            }

            .line{
                margin-left:35px;
                width: 100%;
                overflow: hidden;
            }
            .line-left-100{
                float: left;
                width: 100;
                overflow: hidden;
            }
            .line-left{
                width: 50%;
                overflow: hidden;
                float: left;
            }
            .line-right{
                width: 50%;
                overflow: hidden;
                float: right;
            }
            .line-33{
                width: 33.33%;
                overflow: hidden;
                float: left;
            }
            .line-right-70{
                width: 70%;
                overflow: hidden;
                float: right;
            }
            .line-left-20{
                width: 20%;
                overflow: hidden;
                float: left;
            }
            .line-left-30{
                width: 30%;
                overflow: hidden;
                float: left;
            }
            .line-left-40{
                width: 40%;
                overflow: hidden;
                float: left;
            }
            .line-left-50{
                width: 50%;
                overflow: hidden;
                float: left;
            }
            .line-left-60{
                width: 60%;
                overflow: hidden;
                float: left;
            }
            .line-left-70{
                width: 70%;
                overflow: hidden;
                float: left;
            }
            .mt-8{
                margin-top:8px;
            }
            
            </style>
            </head>
            <body>
            <div class="container">
                <div class="header">
                    <div class="header-logo">
                        <div>
                            <p class="nomargin bold">BỘ LAO ĐỘNG-THƯƠNG BINH & XÃ HỘI</p>
                            <p class="nomargin bold">TRƯỜNG {{ config('app.name') }}</p>
                            <p class="nomargin">------------------------</p>
                        </div>
                    </div>

                    <div class="header-tieungu">
                        <div>
                            <p class="nomargin bold">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</p>
                            <p class="nomargin bold">Độc Lập - Tự Do - Hạnh Phúc</p>
                            <p class="nomargin">------------------------</p>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <p><h1>GIẤY XÁC NHẬN</h1></p>
            
            <div class="line text-bold">
                    <b>{{ $confirm_text }}</b>
            </div>
            <div class="line mt-8">
                    Họ và tên học sinh (sinh viên): <b>{{ $student_name }} </b>
            </div>
            <div class="line mt-8">
                <div class="line-left-40">
                    Ngày sinh: <b>{{ $dob }}</b>
                </div>
                <div class="line-left-30"></div>
                <div class="line-left-30">
                    Giới tính: <b>{{ $sex }} </b>
                </div>
            </div>
            <div class="line mt-8" >
                <div class="line-left-40">
                    CMND: <b>{{ $cccd_number }} </b>
                </div>
                <div class="line-left-30">
                    Ngày cấp: <b>{{ $cccd_date }} </b>
                </div>
                <div class="line-left-30">
                    Nơi cấp: <b>{{ $cccd_address }} </b>
                </div>
            </div>
            <div class="line mt-8">
                    Mã trường theo học (mã quy ước trong quy chế tuyển sinh): <b> {{ $school_code }} </b>
            </div>
            <div class="line mt-8">
                    Tên trường: <b> {{ $school }} </b>
            </div>
            <div class="line mt-8">
                    Ngành học: <b> {{ $department }} </b>
            </div>
            <div class="line mt-8">
                    Chuyên ngành: <b> {{ $detail_department }} </b>
            </div>
            <div class="line mt-8">
                    Hệ đào tạo (Đại học, cao đẳng, TCCN, dạy nghề): <b> {{ $teaching_level }} </b>
            </div>
            <div class="line mt-8">
                <div class="line-left-40">
                    Khóa: <b> {{ $khoa_curriculum }} </b>
                </div>
                <div class="line-left-60">
                    Loại hình đào tạo: <b> {{ $teaching_type }} </b>
                 </div>
            </div>
            <div class="line mt-8">
                <div class="line-left-40">
                   Lớp: <b> {{ $class }} </b>
                </div>
                <div class="line-left-60">
                    Số thẻ HSSV (MSSV): <b> {{ $student_code }} </b>
                 </div>
            </div>
            <div class="line mt-8">
                <div class="line-left-40">
                    Ngày nhập học : <b> {{ $learn_start }} </b>
                </div>
                <div class="line-left-60">
                    Dự kiến ra trường: <b> {{ $learn_end }} </b>
                </div>
            </div>
            <div class="line mt-8">
                <i>
                    (Thời gian học tại trường {{ $total_learn_year }} năm {{ $total_learn_month }} tháng)
                </i>
            </div>
            <div class="line mt-8">
                <div class="line-left-30"></div>
                <div class="line-left-70">
                    <div class="line mt-8">
                        - Số tiền học phí hàng tháng: <b>{{ $total_fee_per_month }}</b>
                    </div>
                    <div class="line mt-8">
                        <table style="width:100%">
                            <tr>
                                <td>
                                    <b>Thuộc diện</b>
                                </td>
                                <td>
                                    - Không miễn giảm
                                </td>
                                <td><input type="checkbox" {{ $khong_mien_giam == 1 || $khong_mien_giam == '1' || $khong_mien_giam == true ? 'checked="checked"' : '' }}  /></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>
                                    - Giảm học phí
                                </td>
                                <td>
                                    <input type="checkbox" {{ $giam_hoc_phi == 1 || $giam_hoc_phi == '1' || $giam_hoc_phi == true ? 'checked="checked"' : '' }}/>
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>
                                    - Miễn giảm học phí
                                </td>
                                <td>
                                    <input type="checkbox" {{ $mien_giam_hoc_phi == 1 || $mien_giam_hoc_phi == '1' || $mien_giam_hoc_phi == true ? 'checked="checked"' : '' }}/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <p></p>
                                </td>
                                <td>
                                    <p></p>
                                </td>
                                <td>
                                    <p></p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <b>Thuộc đối tượng</b>
                                </td>
                                <td>
                                    - Mồ côi
                                </td>
                                <td>
                                    <input type="checkbox" {{ $mo_coi == 1 || $mo_coi == '1' || $mo_coi == true ? 'checked="checked"' : '' }} >
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>
                                    - Không mồ côi
                                </td>
                                <td>
                                    <input type="checkbox" {{ $khong_mo_coi == 1 || $khong_mo_coi == '1' || $khong_mo_coi == true ? 'checked="checked"' : '' }}>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="line mt-8">
                Trong thời gian theo học tại trường, Anh (Chị) <b>{{ $student_name }}</b> không bị Trường xử lý kỷ luật.
            </div>
            <div class="line mt-8">
                Số tài khoản của nhà trường: 12345678910 tại ngân hàng TMCP Tiên Phong.
            </div>
            <div class="line mt-8">
                <div class="line-right-70">
                    <div id="chuky">
                        <p><i> {{ $now_city }}, ngày {{ $now_day }} tháng {{ $now_month }} năm {{ $now_year }} </i></p>
                        <p style="height: 13px; font-size: 13px; font-weight: bold;"> {{ $position }} </p>
                        <p style="height: 13px; margin-bottom:60px; font-size: 13px; font-weight: bold;"> {{ $sub_position }} </p>
                        <p style="height: 13px; font-size: 13px; font-weight: bold;"> {{ $principal }} </p>
                    </div>
                </div>
            </div>
        <div id="footer">
            <div class="line">
                <div class="line-left-40">
                    <hr/>
                </div>
            </div>
            <div class="line" style="font-size: 8.5px">
            </div>
            
        </div>
        </body>

    </html>
