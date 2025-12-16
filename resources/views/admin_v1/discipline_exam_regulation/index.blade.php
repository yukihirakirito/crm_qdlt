@extends('layouts.admin_v1.main')
@section('title', 'Danh sách SV bị đình chỉ thi/Huỷ KQ thi')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Danh sách</span>
@endsection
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
                                        <label for="term_id">Học kỳ</label>
                                        <select class="form-control" name="term_id" id="term_id">
                                            @foreach ($terms as $term)
                                                <option value="{{ $term->id }}"
                                                    {{ request('term_id') == $term->id ? 'selected' : null }}>
                                                    {{ $term->term_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-4 col-md-4 form-group d-flex align-items-end">
                                        <button 
                                            type="submit"
                                            class="btn btn-primary btn-block" 
                                            style="height: 36px;"
                                        >
                                            Lọc dữ liệu
                                        </button>
                                    </div>
                                    <div class="col-lg-4 col-md-4 form-group d-flex align-items-end">
                                        <button 
                                            {{-- href="{{ route('admin.discipline_exam_regulation.create') }}"  --}}
                                            type="button"
                                            class="btn btn-success btn-block" 
                                            style="height: 36px;"
                                            data-toggle="modal" data-target="#createDisciplineModal"
                                        >
                                            Thêm danh sách
                                        </button>
                                    </div>
                                </div>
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
                                    <th>Tên danh sách</th>
                                    <th>Học kỳ học sinh vi phạm</th>
                                    <th>Sinh viên</th>
                                    <th>Người nhập</th>
                                    <th>Ngày nhập</th>
                                    <th>File quyết định</th>
                                    <th>Chi tiết / Tải file sinh viên</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($disciplines as $discipline)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $discipline->decision_name ?? 'Trống' }}</td>
                                        <td>{{ $discipline->term->term_name ?? 'Trống' }}</td>
                                        <td>{{ $discipline->students->count() }}</td>
                                        <td>{{ $discipline->modifier_login }}</td>
                                        <td>{{ $discipline->created_at }}</td>
                                        <td>
                                            @if ($discipline->decision)
                                                <a
                                                    href="{{ asset("/storage/decision") }}">{{ $discipline->decision->file }}</a>
                                            @else
                                                <span>Chưa có file quyết định</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.discipline_exam_regulation.view', ['id' => $discipline->id]) }}"
                                                class="btn btn-primary btn-elevate-hover btn-circle btn-icon"
                                                style="color: #fff !important;
                                                background-color: #007bff !important;
                                                border-color: #007bff !important;"><i
                                                    class="flaticon-eye"></i></a>
                                            <a href="{{ route('admin.discipline_exam_regulation.export', ['id' => $discipline->id]) }}"
                                                class="btn btn-primary btn-elevate-hover btn-circle btn-icon"
                                                style="color: #fff !important;
                                                        background-color: #28a745 !important;
                                                        border-color: #28a745 !important;"><i
                                                    class="flaticon-download"></i></a>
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
        <div class="modal fade" id="createDisciplineModal" tabindex="-1" role="dialog" aria-labelledby="createDisciplineModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createDisciplineModalLabel">Tải lên danh sách sinh viên</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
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
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                                <button type="submit" class="btn btn-primary">Tạo mới</button>
                            </div>
                        </form>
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
            'width': '100%',
            'allowClear': true,
        });
        $('#type').select2({
            'placeholder': 'Chọn loại danh sách',
            'width': '100%',
            'allowClear': true,
        });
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
