@extends('layouts.admin_v1.main')
@section('title', 'Log trạng thái sinh viên')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Log trạng thái sinh viên - User status logs</a>
@endsection
@section('content')
    <student-status-logs></student-status-logs>
@endsection
@section('js')
@endsection