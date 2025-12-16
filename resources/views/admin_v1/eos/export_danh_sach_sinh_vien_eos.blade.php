@extends('layouts.admin_v1.main')
@section('title', 'Tải xuống danh sách sinh viên thi EOS')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Tải xuống danh sách sinh viên thi EOS</a>
@endsection
@section('content')
<div class="col-lg-12" style="min-height: 480px;">
    <div class="kt-portlet kt-portlet--mobile">
        @if(session('status'))
            <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                <div class="alert-text">{{ session('status')['messages'] }}</div>
                <div class="alert-close">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="la la-close"></i></span>
                    </button>
                </div>
            </div>
        @endif

        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
                <h3 class="kt-portlet__head-title">
                    Tải xuống danh sách sinh viên thi EOS
                </h3>
            </div>
        </div>

        <div class="kt-portlet__body">
            <form method="get">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="">
                                        Học kỳ <span class="kt-font-danger">*</span>
                                    </label>
                                    <select class="form-control" name="term_id" id="term_id" required>
                                        <option value="">--- Chọn kỳ ---</option>
                                        @foreach($terms as $term)
                                        <option value="{{ $term->id }}"
                                            {{request('term_id') == $term->id ? 'selected': null}}>
                                            {{ $term->term_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="">
                                        Block
                                    </label>
                                    <select class="form-control" name="block_id" id="block_id">
                                        <option value="">--- Chọn block ---</option>
                                        @foreach($blocks as $block)
                                        <option value="{{ $block->id }}"
                                            {{request('block_id') == $block->id ? 'selected': null}}>
                                            {{ $block->block_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="">
                                        Bộ môn <span class="kt-font-danger">*</span>
                                    </label>
                                    <select class="form-control" name="department_id" id="department_id" required>
                                        @if($ds_bo_mon == null || count($ds_bo_mon) <= 0)
                                            <option value="">--- Chọn bộ môn ---</option>
                                        @else
                                            <option></option>
                                            @foreach($ds_bo_mon as $item)
                                                <option value="{{ $item->id }}"
                                                    {{request('department_id') == $item->id ? 'selected':null}}>
                                                    {{ $item->department_name }} ({{$item->education_system}})
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="">
                                        Môn <span class="kt-font-danger">*</span>
                                    </label>
                                    <select class="form-control" name="course_id" id="course_id" required>
                                        <option></option>
                                        @foreach($ds_mon as $item)
                                        <option value="{{ $item->id }}"
                                            {{request('course_id') == $item->id ? 'selected' : null}}>
                                            [{{ $item->psubject_code }}] {{ $item->psubject_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="">
                                        Lớp môn
                                    </label>
                                    <select class="form-control" name="group_id" id="group_id">
                                        @if($ds_lop == null || count($ds_lop) <= 0)
                                            <option value="">--- Chọn lớp ---</option>
                                        @else
                                            <option></option>
                                            @foreach($ds_lop as $item)
                                                <option value="{{ $item->id }}"
                                                    {{request('group_id') == $item->id ? 'selected': null}}>
                                                    {{ $item->group_name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 text-center">
                        <button type="submit" class="btn btn-primary btn-sm" id="btn-export-danh-sach-thi-eos">
                            <i class="fa fa-file-export"></i> Tải xuống danh sách sinh viên thi EOS
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script type="application/javascript">
    $('#term_id').change(function () {
        $('#block_id').val('');
        $('#department_id').val('');
        $('#course_id').val('');
        $('#group_id').val('');
        this.closest('form').submit();
    });

    $('#block_id').change(function () {
        $('#course_id').val('');
        $('#group_id').val('');
        this.closest('form').submit();
    });

    $('#department_id').select2({
        placeholder: "--- Chọn bộ môn ---",
        allowClear: true,
    }).change(function () {
        $('#course_id').val('');
        $('#group_id').val('');
        this.closest('form').submit();
    });

    $('#course_id').select2({
        placeholder: "--- Chọn môn ---",
        allowClear: true,
    }).change(function () {
        $('#group_id').val('');
        this.closest('form').submit();
    });

    $('#group_id').select2({
        placeholder: "--- Tất cả ---",
        allowClear: true
    }).change(function () {
        this.closest('form').submit();
    });

    $('#btn-export-danh-sach-thi-eos').click(function (e) {
        e.preventDefault();

        let term_id = $('#term_id').val();
        let block_id = $('#block_id').val();
        let department_id = $('#department_id').val();
        let course_id = $('#course_id').val();
        let group_id = $('#group_id').val();

        if (course_id <= 0) {
            alert("Vui lòng chọn lớp môn cần in danh sách thi EOS!");
            return;
        }

        // window.location.href = "{{ route('admin.eos.process_export_danh_sach_sinh_vien_eos') }}?term_id=" + term_id + "&course_id=" + course_id + "&group_id=" + group_id;
        window.location.href = "{{ route('admin.eos.process_export_danh_sach_sinh_vien_eos') }}?term_id=" + term_id + "&block_id=" + block_id + "&department_id=" + department_id + "&course_id=" + course_id + "&group_id=" + group_id;
    });
</script>
@endsection
