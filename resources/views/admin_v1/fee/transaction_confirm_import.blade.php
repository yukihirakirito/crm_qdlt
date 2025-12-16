@extends('layouts.admin_v1.main')
@section('title', 'Import giao dịch')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Quản lý phí</a>
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Danh sách giao dịch</a>
@endsection
@section('content')
    <div class="row">
        <div class="col-lg-4">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__body">
                    @if(session('status'))
                        <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                            <div class="alert-text">{!! session('status')['messages'] !!}</div>
                        </div>
                    @endif
                    <form action="{{route('admin.fee.transaction.import.store')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="">File import</label><span class="kt-font-danger">*</span>
                            <input type="file" class="form-control" name="file" accept=".xlsx" required>
                            <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<span class="kt-link kt-font-danger"><small>Chỉ được sử dụng file export từ hệ thống</small></span><br>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-success btn-block">Import giao dịch</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('js')
    <script>
    </script>
@endsection
