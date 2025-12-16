@extends('layouts.admin_v1.main')
@section('title', 'Export học phí')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Học phí</a>
@endsection
@section('content')
    <div class="row">
    <div class="col-lg-8">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                @if(session('status'))
                    <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                        <div class="alert-text">{{ session('status')['messages'] }}</div>
                    </div>
                @endif
                <form action="{{route('admin.fee.export.post')}}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-lg-4 col-md-12">
                            <div class="form-group">
                                <label>Học kỳ</label>
                                <select name="term_id" id="term_id" class="form-control">
                                    @foreach($terms as $term)
                                        <option value="{{$term->id}}">
                                            {{$term->term_name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Loại export</label>
                                <select name="type" id="type" class="form-control">
                                    <option value="1">Học phí kỳ tới</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-12">
                            <div class="row">
                                <div class="form-group">
                                    <label>Trạng thái sinh viên</label>
                                    @foreach($status as $key => $item)
                                        @if($key == 1 || $key == 3 || $key == 10 || $key == 4)
                                        <div class="kt-checkbox-inline">
                                            <label class="kt-checkbox kt-checkbox--{{$item['style'] == 'red' ? 'danger':'success'}}">
                                                <input type="checkbox" name="status[]" value="{{$key}}" checked> {{$item['value']}}
                                                <span></span>
                                            </label>
                                        </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-12">
                            {{--                            <button class="btn btn-primary btn-block">Lọc dữ liệu</button>--}}
                            <button id="btn_export" type="submit" class="btn btn-primary btn-block">Export dữ liệu</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>

@endsection
@section('js')
    <script>
        $('#type,#term_id').select2({
            width: '100%'
        });
        // $('#btn_export').click(function (e) {
        //     e.preventDefault();
        //     let btn = $(this);
        //     let form = btn.closest('form');
        //     form.ajaxSubmit({
        //         success: (e,s,x) => {
        //             console.log(e);
        //             location.href = '';
        //         }
        //     })
        // });
    </script>
@endsection
