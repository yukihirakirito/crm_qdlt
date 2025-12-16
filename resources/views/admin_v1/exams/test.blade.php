@extends('layouts.admin_v1.main');
@section('title', 'Tổ chức thi');

@php

$menu = [
    (object)[
        'title' => 'Lịch thi giữa kỳ/cuối kỳ',
        'slug' => 'admin.activity.lich_thi_giua_ky_cuoi_ky'
    ],
    (object)[
        'title' => 'Danh sách thi',
        'slug' => 'admin.home'
    ],
]

@endphp

@section('content')
    <div class="row">
        @foreach($menu as $card)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                <div class="kt-portlet">
                    <div class="kt-portlet__body">
                        <a href="{{ route($card->slug) }}">{{ $card->title }}</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

