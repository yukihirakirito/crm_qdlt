@extends('layouts.admin_v1.main')
@section('title', 'Danh sách quyết định')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                <form action="" method="get">
                    <div class="row">
                        <div class="col-lg-10 col-md-12">
                            <div class="row">
                                <div class="col-lg-4 col-md-4 form-group">
                                    <select class="form-control" name="term_id" id="term_id">
                                        <option></option>
                                        @foreach($terms as $term)
                                            <option value="{{$term->id}}" {{request('term_id') == $term->id ? 'selected':null}}>{{$term->term_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-4 col-md-4 form-group">
                                    <select class="form-control" name="drop_type" id="drop_type">
                                        <option></option>
                                        @foreach($array as $item)
                                            <option value="{{$item['value']}}" {{request('drop_type') == $item['value'] ? 'selected':null}}>{{$item['title']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-4 col-md-4 form-group">
                                    <input name="keyword" type="text" class="form-control" placeholder="Mã sinh viên" value="{{ request('keyword') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-12">
                            <button class="btn btn-primary btn-block">Lọc dữ liệu</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Số quyết định</th>
                            <th>Học kỳ</th>
                            <th>Người ký</th>
                            <th>Ngày ký</th>
                            <th>Sinh viên</th>
                            <th>Loại</th>
                            <th>Người nhập</th>
                            <th>Ngày nhập</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($lists as $list)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$list->so_quyet_dinh ?? 'Trống'}}</td>
                                <td>{{$list->term->term_name ?? 'Trống'}}</td>
                                <td>{{$list->nguoi_ky ?? 'Trống'}}</td>
                                <td>{{$list->drop_out_date}}</td>
                                <td>{{$list->students->count()}}</td>
                                <td>{{$array[$list->drop_type]['title']}}</td>
                                <td>{{$list->drop_user}}</td>
                                <td>{{$list->date_created}}</td>
                                <td>
                                    <a href="{{asset("/storage/drop_out/$list->file_name")}}" class="btn btn-primary btn-elevate-hover btn-circle btn-icon"><i class="flaticon-download-1"></i></a>
                                    <a href="{{route('admin.dropout.view', ['id' => $list->id])}}" class="btn btn-primary btn-elevate-hover btn-circle btn-icon"><i class="flaticon-eye"></i></a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    {{ $lists->appends([
                    'term_id' => request('term_id'),
                    'drop_type' => request('drop_type'),
                    'keyword' => request('keyword'),
                    ])->links() }}
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
@section('js')
    <script>
        $('#term_id').select2({
            'placeholder': 'Chọn kỳ',
            'width':'100%',
            'allowClear': true,
        });
        $('#drop_type').select2({
            'placeholder': 'Chọn loại quyết định',
            'width':'100%',
            'allowClear': true,
        });
    </script>
@endsection
