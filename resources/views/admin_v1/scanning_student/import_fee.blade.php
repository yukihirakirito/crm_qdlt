@extends('layouts.admin_v1.main')
@section('title', 'Import học phí')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Import học phí sinh viên - Import fee student</a>
@endsection
@section('content')
    <import-fee file_import_example="{{ asset('/example/import/import_fee_semester_example.xlsx') }}"></import-fee>
@endsection
@section('js')
@endsection