    <!DOCTYPE html
        PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>PHIEU_XNSV</title>
        <style type="text/css">
            <!--
            body {
                font-size: 11pt;
                font-family: "Times New Roman", Times, serif;
                position: relative;
            }
            @page {
            header: page-header;
            footer: page-footer;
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
                margin-left: 35px;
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
                margin-left: 35px;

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
                margin-left: 35px;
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
                width: 40%;
                overflow: hidden;
                float: left;
            }

            .header-tieungu {
                width: 50%;
                overflow: hidden;
                float: right;
                text-align: center;
                padding-top: 20px;
            }

            .line{
                margin-left:35px;
                width: 100%;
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
            .line-right-70{
                width: 70%;
                overflow: hidden;
                float: right;
            }

            </style>
            </head>
            <body>
            <div class="container">
                <div class="header">
                    <div class="header-logo">
                    </div>

                    <div class="header-tieungu">
                        <div>
                            <p class="nomargin bold">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</p>
                            <p class="nomargin bold underline">Độc Lập - Tự Do - Hạnh Phúc</p>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <p><h1>GIẤY XÁC NHẬN</h1></p>
            
            <p id="xacnhan">{{ $confirm_text }}</p>
            <div class="line">
                <div class="line-left">
                    Sinh viên: <b>{{ $student_name }} </b>
                </div>
                <div class="line-right">
                    Giới tính: <b>{{ $sex }} </b>
                </div>
            </div>
            <div class="line" style="margin-top:15px">
                <div class="line-left">
                    Sinh ngày: <b>{{ $dob }} </b>
                </div>
                <div class="line-right">
                    CMND số: <b>{{ $cccd_number }} </b>
                </div>
            </div>
            <p>Địa chỉ thường trú: <b> {{ $address }} </b></p>
            <div class="line">
                <div class="line-left">
                    Lớp: <b> {{ $class }} </b>
                </div>
                <div class="line-right">
                    Mã số sinh viên: <b> {{ $student_code }} </b>
                </div>
            </div>
            <p>Chương trình đào tạo: <b> {{ $study_program }} </b></p>
            <p>Ngành đào tạo: <b> {{ $department }} </b></p>
            <p>Chuyên ngành: <b> {{ $detail_department }} </b></p>
            <p>Nội dung đào tạo: <b> {{ $content_program }} </b></p>
            <div class="line">
                <div class="line-left">
                    Năm nhập học : <b> {{ $learn_start }} </b>
                </div>
            </div>
            <p>Tình trạng học tập<sup>1</sup>: <b> {{ $study_status }} </b> </p>
            <p>Là sinh viên tại {{ config('app.name') }} Hà Nội.</p>
            <div class="line">
                <div class="line-right-70">
                    <div id="chuky">
                        <p><i> {{ $now_city }}, ngày {{ $now_day }} tháng {{ $now_month }} năm {{ $now_year }} </i></p>
                        <p style="height: 13px; font-size: 13px; font-weight: bold;"> {{ $position }} </p>
                        <p style="height: 13px; margin-bottom:70px; font-size: 13px; font-weight: bold;"> {{ $sub_position }} </p>
                        <p style="height: 13px; font-size: 13px; font-weight: bold;"> {{ $principal }} </p>
                    </div>
                </div>
            </div>
            
                
        <div id="footer">
            <div class="line">
                <div class="line-left">
                    <hr/>
                </div>
            </div>
            <div class="line" style="font-size: 9px">
                <sup>1</sup>Nêu rõ tình trạng học tập hiện tại của sinh viên: Đang học đi bình thường; đang tạm ngưng; đang chờ tốt nghiệp…
                <br>
                04.41-BM/ĐT/HDCV/FE-FPL 1/0
            </div>
        </div>
        </body>

    </html>
