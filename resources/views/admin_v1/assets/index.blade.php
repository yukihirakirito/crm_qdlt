@extends('layouts.admin_v1.main')
@section('title', 'Quản lý tài sản')
@section('breadcrumb')
<span class="kt-subheader__breadcrumseparator"></span>
<span class="text-secondary">Quản lý tài sản</span>
@endsection

@section('content')
<asset 
    :csrf-token="{{ json_encode(csrf_token()) }}"
></asset>
@endsection

@section('scripts')

@endsection
