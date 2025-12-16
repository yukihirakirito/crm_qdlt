@extends('layouts.admin_v1.main')
@section('title', 'Danh sách thi')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Danh sách thi</a>
@endsection
@section('content')
<div class="col-lg-12">
    <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__body">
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
            <form method="get">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Chọn kỳ</label>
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
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Chọn môn</label>
                                    <select class="form-control" name="psubject_id" id="psubject_id" required>
                                        <option value="">--- Chọn môn ---</option>
                                        @foreach($ds_mon as $item)
                                            <option value="{{ $item->psubject_id }}" {{request('psubject_id') == $item->psubject_id ? 'selected' : null}}>
                                                [{{ $item->psubject_code }}] {{ $item->psubject_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Chọn lớp môn</label>
                                    <select class="form-control" name="group_id" id="group_id">
                                        @if($ds_lop == null || count($ds_lop) <= 0)
                                            <option value="">--- Chọn lớp ---</option>
                                        @else
                                            <option value="">--- Tất cả ---</option>
                                            @foreach($ds_lop as $item)
                                                <option value="{{ $item->groupid }}" {{request('group_id') == $item->groupid ? 'selected': null}}>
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
                        <button type="submit" class="btn btn-primary btn-sm" id="btn-export-danh-sach-thi">
                            <i class="fa fa-file-export"></i> Export danh sách thi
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
        $('#psubject_id').val('');
        $('#group_id').val('');
        this.closest('form').submit();
    });

    $('#psubject_id').change(function () {
        $('#group_id').val('');
        this.closest('form').submit();
    });

    $('#btn-export-danh-sach-thi').click(function (e) {
        e.preventDefault();

        let term_id = $('#term_id').val();
        let psubject_id = $('#psubject_id').val();
        let group_id = $('#group_id').val();

        if (psubject_id <= 0 && group_id <= 0) {
            alert("Vui lòng chọn môn hoặc lớp môn cần in danh sách thi!");
            return;
        }

        window.location.href = "{{ route('admin.calendar.export_danh_sach_thi') }}?term_id=" + term_id + "&psubject_id=" + psubject_id + "&group_id=" + group_id;
    });
</script>
@endsection
