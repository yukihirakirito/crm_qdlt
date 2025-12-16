@extends('layouts.admin_v1.main');
@section('title', 'SMS');

@php

$menu = [
    (object)[
        'title' => 'Lịch sử tin nhắn theo yêu cầu',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Quản lý tài khoản',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Đăng ký tài khoản mới',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Import tài khoản hàng loạt',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Gửi tin nhắn lớp',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Gửi tin nhắn (CSV)',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Gửi tin nhắn học phí (CSV) - NEW',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Duyệt tin nhắn gửi đi',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Chăm sóc sinh viên',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Lịch sử tin nhắn chủ động',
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

