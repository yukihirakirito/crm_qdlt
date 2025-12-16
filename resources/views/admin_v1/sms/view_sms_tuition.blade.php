@extends('layouts.admin_v1.main');
@section('title', 'SMS học phí');

@php

$menu = [
    (object)[
        'title' => 'Nhập thông tin kế hoạch nộp học phí',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Nhập thông tin học phí đã nộp',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Dữ liệu SMS học phí',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Cache data SMS CTSV',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Dữ liệu tin nhắn',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Gửi duyệt TN CTSV',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Xuất file csv SMS',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Xuất file csv SMS detail',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Gửi duyệt TN CSV',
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

