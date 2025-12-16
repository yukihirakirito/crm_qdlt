@extends('layouts.admin_v1.main')
@section('title', 'Export dữ liệu tiếng anh')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Export</a>
@endsection
@section('content')
<div class="row">
    <div class="col-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                <a href="{{route('admin.export.english_detail')}}" target="_blank" class="btn btn-primary btn-exp">Export dữ liệu</a>
                <b style="color: rgb(255, 38, 38); font-size:16px">Lưu ý*: quá trình xử lý của hệ thống trước khi tải xuống mất khoảng 1 đến 5 phút vì vậy bạn không nên load lại trang</b>
            </div>
            <div class="kt-portlet__body">
                <div style="color: rgb(0, 0, 0); font-size:16px">Hướng dẫn chuyển file "CSV" thành file "EXCEL" (áp dụng cho cả các file csv lỗi font chữ)</div>
                <ul class="instruct-data">
                    <li>
                        <div class="instruct-title"><b>Bước 1</b>: Mở 1 file excel mới, sau đó chuyển đến tab "Data" và chọn "From text"</div>
                        <div class="instruct-image">
                            <img src="{{asset('/images/instruct/detailed_lessons/1.png')}}"/>
                        </div>
                    </li>
                    <li>
                        <div class="instruct-title"><b>Bước 2</b>: Chọn file "CSV" vừa mới tải về</div>
                        <div class="instruct-image">
                            <img src="{{asset('/images/instruct/detailed_lessons/2.png')}}"/>
                        </div>
                    </li>
                    <li>
                        <div class="instruct-title"><b>Bước 3</b>: Lựa chọn phần "file origin" là <b>65001</b> và bấm "Next"</div>
                        <div class="instruct-image">
                            <img src="{{asset('/images/instruct/detailed_lessons/3.png')}}"/>
                        </div>
                    </li>
                    <li>
                        <div class="instruct-title"><b>Bước 4</b>: Tích vào ô "<b>Comma</b>" và bấm "Next"</div>
                        <div class="instruct-image">
                            <img src="{{asset('/images/instruct/detailed_lessons/4.png')}}"/>
                        </div>
                    </li>
                    <li>
                        <div class="instruct-title"><b>Bước 5</b>: Chọn "Finish" để hoàn thành phần cài đặt</div>
                        <div class="instruct-image">
                            <img src="{{asset('/images/instruct/detailed_lessons/5.png')}}"/>
                        </div>
                    </li>
                    <li>
                        <div class="instruct-title"><b>Bước 6</b>: Đúp chuột vào ô A1 và sau đó bấm OK</div>
                        <div class="instruct-image">
                            <img src="{{asset('/images/instruct/detailed_lessons/6.png')}}"/>
                        </div>
                    </li>
                    <li>
                        <div class="instruct-title"><b>Bước 7</b>: Chờ Excel chuyển đổi dữ liệu từ CSV về dạng Excel</div>
                        <div class="instruct-image">
                            <img src="{{asset('/images/instruct/detailed_lessons/7.png')}}"/>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
<script>
    $('.btn-down').click(function() {
        let term_id = $('#term_id').val();
        let curriculum_id = $('#curriculum_id').val();
        let block_id = $('#block_id').val();
        window.open(`{{route('admin.export.export.detailed_lessons')}}?term_id=${term_id}&curriculum_id=${curriculum_id}&block_id=${block_id}`).focus();
    });
</script>
@endsection
@section('css')
    <style>
    .kt-portlet .instruct-data {
        color: rgb(0, 0, 0);
        font-size: 16px;
        margin-top: 15px;
    }

    .kt-portlet .instruct-data .instruct-title{
        margin: 10px 0 10px 0;
    }

    .kt-portlet .instruct-data .instruct-image > img{
        max-width: 80%; 
        margin-left: 10%
    }
    
    .btn-exp {
        width: max-content;
        font-size: 20px;
        margin: 15px 0 15px;
        padding: 10px 20px;

    }
</style>
@endsection
