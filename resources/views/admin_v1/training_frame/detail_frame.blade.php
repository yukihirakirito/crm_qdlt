@extends('layouts.admin_v1.main')
@section('title', 'Chi tiết khung')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Chi tiết khung</a>
@endsection
@section('content')
    <link rel="stylesheet" href="/css/multi.min.css" />
    
    <detail-frame />
@endsection
@section('js')
<script src="/js/multi.min.js"></script>
@endsection
