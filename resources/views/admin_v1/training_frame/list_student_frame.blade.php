@extends('layouts.admin_v1.main')
@section('title', 'Danh sách sinh viên theo khung')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Danh sách sinh viên theo khung</a>
@endsection
@section('content')
    <list-student-frame />
@endsection
@section('js')
    <script>
    </script>
@endsection
