@extends('layouts.admin_v1.main')
@section('title', 'Xuất lượt học chi tiết')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Export</a>
@endsection
@section('content')
<div class="row">
    <div class="col-7">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Xuất lượt học chi tiết
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                @if(session('status'))
                    <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                        <div class="alert-text">{!! session('status')['messages'] !!}</div>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-bold" role="alert">
                        <div class="alert-text">
                            @foreach($errors->all() as $error)
                                {{ $error }}<br>
                            @endforeach
                        </div>
                    </div>
                @endif
                <div class="form-group">
                    <label for="">Lựa chọn học kỳ</label><span class="kt-font-danger">*</span>
                    <select name="term_id" id="term_id" class="form-control">
                        @foreach($terms as $term)
                            <option value="{{$term->id}}">
                                {{$term->term_name}}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Ngành</label><span class="kt-font-danger">*</span>
                    <select name="curriculum_id" id="curriculum_id" class="form-control">
                        <option value="-1">Tất cả các ngành</option>
                        @foreach($branches as $branch)
                            <option value="{{$branch->id}}">{{ ($branch->khoa . " - " . $branch->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Học phần</label><span class="kt-font-danger">*</span>
                    <select name="block_id" id="block_id" class="form-control">
                        <option value="-1">Cả 2 block</option>
                        <option value="1">Block 1</option>
                        <option value="2">Block 2</option>
                    </select>
                </div>
                <br>
                <div class="row">
                    <div class="col-10">
                        <button style="width:100%" class="btn btn-down btn-primary">Export lượt học chi tiết</button>
                    </div>
                    <div class="col-2">
                        <button style="width:100%" class="btn btn-down2 btn-primary">Export danh sách lớp môn</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-5">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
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
    $('.btn-down2').click(function() {
        let term_id = $('#term_id').val();
        let curriculum_id = $('#curriculum_id').val();
        let block_id = $('#block_id').val();
        window.open(`{{route('admin.export.export.detail_group')}}?term_id=${term_id}`).focus();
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
</style>
@endsection
