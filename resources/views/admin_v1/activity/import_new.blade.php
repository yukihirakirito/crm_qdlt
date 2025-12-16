@extends('layouts.admin_v1.main')
@section('title', 'Thi lại trực tuyến')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Lịch</span>
@endsection
@section('content')
    <div class="col-lg-6">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Nội dung Import lịch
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
                <form action="{{route('admin.activity.group.import')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="">Danh sách ngày nghỉ</label><span class="kt-font-danger"></span>
                        <br><small>Danh sách ngày nghỉ có dạng d/m/y và được ngăn cách bằng dấu phảy</small>
                        <br><small>EX: 30/04/2021,01/05/2021, ...</small>
                        <textarea name="days_off" class="form-control" placeholder="30/04/2021,01/05/2021,..." cols="30" rows="10"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="">Tên học kỳ</label><span class="kt-font-danger">*</span>
                        <select name="term_id" id="term_id" class="form-control">
                            @foreach($terms as $term)
                                <option value="{{$term->id}}">{{$term->term_name}}</option>
                            @endforeach
                        </select>
{{--                        <input type="text" class="form-control" name="term_name" id="term_name" value="{{$term['term_name']}}" autocomplete="off" readonly>--}}
                    </div>
                    <div class="form-group">
                        <label for="">File import</label><span class="kt-font-danger">*</span>
                        <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv">
                        <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<a href="{{asset('/example/import/import_activity_example.xlsx')}}" class="kt-link kt-font-danger"><small>Nhấn vào đây để tải xuống file mẫu</small></a>
                    </div>

                    <button type="submit" class="btn btn-primary">Import lịch</button>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>

    </script>
@endsection
