@extends('layouts.admin_v1.main')

@section('title', 'Chi tiết công nợ')

@section('content')
<debt-detail :debt-id="{{ $debt->id }}"></debt-detail>
@endsection
