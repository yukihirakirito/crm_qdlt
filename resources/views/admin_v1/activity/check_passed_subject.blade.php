@extends('layouts.admin_v1.main')
@section('title', 'Danh sách sinh viên được xếp lớp môn đã qua')
@section('content')
    <div class="kt-portlet kt-portlet--tabs">
        <div class="kt-portlet__body">
            <form action="{{ route('admin.activity.check_passed_subject_by_term') }}" method="get">
                <form class="row">
                    <div class="col-lg-10 col-md-12">
                        <div class="row">
                            <div class="col-lg-4 col-md-4 form-group">
                                <label for="term_id">Kỳ Học</label>
                                <select class="form-control" name="term_id" id="term_id">
                                    <option value="-1">Kỳ học</option>
                                    @foreach($terms as $term)
                                        <option value="{{ $term->id }}" {{ request('term_id') == $term->id ? 'selected':null  }}>{{ $term->term_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-4 col-md-4 form-group">
                                <label for="list_user">Danh sách mã sinh viên</label>
                                <textarea name="list_user" class="form-control" placeholder="Mã sinh viên ngăn cách bởi dấu phảy Ex: PH00001, PH00002, PH00003, PH00004,..." cols="30" rows="5">{{ request('list_user') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-12">
                        <button class="btn btn-primary btn-block">Lọc dữ liệu</button>
                    </div>
                </form>
            </form>
        </div>
    </div>

    <div class="kt-portlet">
        <div class="kt-portlet__body">
            @if(session('status'))
                <div class="alert alert-solid-{{ session('status')['type'] }} alert-bold" role="alert">
                    <div class="alert-text">{{ session('status')['messages'] }}</div>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Tên truy cập</th>
                        <th>Mã chuyển đổi</th>
                        <th>Mã môn</th>
                        <th>Tên lớp được xếp</th>
                        <th>Kỳ đã đang được xếp</th>
                        <th>Kỳ đã qua</th>
                        <th>Mã môn đã qua</th>
                        <th>Tên lớp đã qua</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($datas as $key => $data)
                    <tr>
                        <td>{{ $key }}</td>
                        <td>{{ $data->member_login }}</td>
                        <td>{{ $data->skill_code }}</td>
                        <td>{{ $data->psubject_code }}</td>
                        <td><a target="_blank" href="{{ route('admin.group.index.edit', ['id' => $data->group_id]) }}">{{ $data->group_name }}</a></td>
                        {{-- <td>{{ $data->pterm_id }}</td> --}}
                        <td>{{ $data->term_learn }}</td>
                        <td>{{ $data->term_pass }}</td>
                        <td>{{ $data->subject_code_pass }}</td>
                        <td>
                            <a target="_blank" href="{{ route('admin.group.index.edit', ['id' => $data->group_id_code_pass]) }}">{{ $data->group_name_code_pass }}</a>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        var table = $(".table-striped").DataTable();
        $('#term_id').select2({
            placeholder: 'Kỳ học',
            width: '100%',
        });
    </script>
@endsection
