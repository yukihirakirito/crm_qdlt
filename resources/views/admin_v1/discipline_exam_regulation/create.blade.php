@extends('layouts.admin_v1.main')
@section('title', 'Thêm danh sách kỷ luật SV bị đình chỉ thi/Huỷ KQ thi')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Tạo danh sách sinh viên</span>
@endsection
@section('content')
    <div class="row">
        <div class="col-lg-5">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            Nội dung
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    @if (session('status'))
                        <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                            <div class="alert-text">{{ session('status')['messages'] }}</div>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger alert-bold" role="alert">
                            <div class="alert-text">
                                @foreach ($errors->all() as $error)
                                    {{ $error }}<br>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <form action="{{ route('admin.discipline_exam_regulation.store') }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="">Tên danh sách</label><span class="kt-font-danger">*</span>
                            <input type="text" class="form-control" name="decision_name" id="decision_name"
                                value="{{ old('decision_name') }}" autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="">Học kỳ vi phạm</label><span class="kt-font-danger">*</span>
                            <select name="term_id" class="form-control">
                                @foreach($terms as $term)
                                    <option value="{{$term->id}}" {{old('term_id') == $term->id ? 'selected':null}}>
                                        {{$term->term_name}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Danh sách sinh viên</label><span class="kt-font-danger">*</span>
                            <input type="file" class="form-control" name="users" accept=".xlsx">
                            <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<a
                                href="/example/import/discipline_exam_example.xlsx"
                                target="_blank"
                                class="kt-link kt-font-danger"><small>Nhấn vào đây để tải xuống file mẫu</small></a>
                        </div>
                        <div class="form-group">
                            <label for="">Ghi chú</label>
                            <textarea name="note" id="" rows="3" class="form-control">{{ old('note') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Tạo mới</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#ngay_ky, #date_affected').datepicker({
            format: 'yyyy-mm-dd',
            todayHighlight: true,
        });
        $('#so_quyet_dinh').inputmask({
            mask: "9",
            repeat: 10,
            greedy: !1
        })
    </script>
@endsection
