@extends('layouts.admin_v1.main')
@section('title', 'Quản lý loại phí')
@section('content')
<div class="kt-content  kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor p-0" id="kt_content">
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-container  kt-container--fluid">
            <div class="kt-subheader__main">
                <h3 class="kt-subheader__title">Quản lý loại phí</h3>
                <span class="kt-subheader__separator kt-hidden"></span>
                <div class="kt-subheader__breadcrumbs">
                    <a href="{{ route('admin.home') }}" class="kt-subheader__breadcrumbs-home"><i class="flaticon2-shelter"></i></a>
                    <span class="kt-subheader__breadcrumbs-separator"></span>
                    <a href="{{ route('admin.fee.fee_types.index') }}" class="kt-subheader__breadcrumbs-link">Quản lý loại phí</a>
                </div>
            </div>
        </div>
    </div>

    <div class="kt-container  kt-container--fluid  kt-grid__item kt-grid__item--fluid">
        <fee-type-manager></fee-type-manager>
    </div>
</div>
@endsection
