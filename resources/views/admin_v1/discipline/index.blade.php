@extends('layouts.admin_v1.main')
@section('title', 'Danh sách Khen thưởng và Kỷ luật')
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
                                        <select class="form-control" name="type" id="type">
                                            <option></option>
                                            @foreach($array as $item)
                                                <option value="{{$item['value']}}" {{request('type') == $item['value'] ? 'selected':null}}>{{$item['title']}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-12">
                                <button class="btn btn-primary btn-block">Lọc dữ liệu</button>
                                <a href="{{route('admin.discipline.create')}}" class="btn btn-success btn-block">Thêm quyết định</a>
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
                            @foreach($disciplines as $discipline)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$discipline->decision_no ?? 'Trống'}}</td>
                                    <td>{{$discipline->term->term_name ?? 'Trống'}}</td>
                                    <td>{{$discipline->signee ?? 'Trống'}}</td>
                                    <td>{{$discipline->date_of_decision}}</td>
                                    <td>{{$discipline->students->count()}}</td>
                                    <td>{{$array[$discipline->type]['title']}}</td>
                                    <td>{{$discipline->modifier_login}}</td>
                                    <td>{{$discipline->date_created}}</td>
                                    <td>
                                        <a href="{{asset("/storage/discipline/$discipline->file_name")}}" class="btn btn-primary btn-elevate-hover btn-circle btn-icon"><i class="flaticon-download-1"></i></a>
                                        <a href="{{route('admin.discipline.view', ['id' => $discipline->id])}}" class="btn btn-primary btn-elevate-hover btn-circle btn-icon"><i class="flaticon-eye"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{ $disciplines->appends([
                        'term_id' => request('term_id'),
                        'type' => request('type'),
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
        $('#type').select2({
            'placeholder': 'Chọn loại quyết định',
            'width':'100%',
            'allowClear': true,
        });
    </script>
@endsection
