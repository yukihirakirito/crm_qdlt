@extends('layouts.admin_v1.main')
@section('title', 'Quản lý loại tài sản')
@section('breadcrumb')
<span class="kt-subheader__breadcrumseparator"></span>
<span class="text-secondary">Quản lý loại tài sản</span>
@endsection

@section('content')
<asset-type :csrf-token="{{ json_encode(csrf_token()) }}"></asset-type>
@endsection

@section('scripts')

@endsection
