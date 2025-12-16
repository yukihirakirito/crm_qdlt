@extends('layouts.admin_v1.main')
@section('title', 'Xếp lịch thi EOS')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Xếp lịch thi EOS</a>
@endsection
@section('content')
<div class="col-lg-12" style="min-height: 480px;">
    <div class="kt-portlet kt-portlet--mobile">
        @if(session('status'))
            <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                <div class="alert-text">{!! session('status')['messages'] !!}</div>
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
                    Xếp lịch thi EOS
                </h3>
            </div>
        </div>

        <div class="kt-portlet__body">
            <form action="{{route('admin.eos.process_import_xep_lich_thi_eos')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="kt-portlet__body">
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">
                            Chọn kỳ <span class="kt-font-danger">*</span>
                        </label>
                        <div class="col-4">
                            <select class="form-control" name="term_id" id="term_id" required>
                                <option value="">--- Chọn kỳ ---</option>
                                @foreach($terms as $term)
                                    <option value="{{ $term->id }}" {{request('term_id') == $term->id ? 'selected': null}}>
                                        {{ $term->term_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">
                            Chọn tệp tải lên <span class="kt-font-danger">*</span>
                        </label>
                        <div class="col-8">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="customFile" name="file"
                                    accept=".xlsx,.xls,.csv" required>
                                <label class="custom-file-label" for="customFile">Choose file</label>
                                <small>Chỉ được tải lên .xlsx(Excel).</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="kt-portlet__foot">
                    <div class="kt-form__actions">
                        <div class="row">
                            <div class="col-6">
                            </div>
                            <div class="col-6">
                                <button type="submit" class="btn btn-success">Import danh sách</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('js')
<script type="application/javascript">

</script>
@endsection
