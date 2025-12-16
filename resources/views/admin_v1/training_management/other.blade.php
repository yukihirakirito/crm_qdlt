@extends('layouts.admin_v1.main');
@section('title', 'Khác');

@php

$menu = [
    (object)[
        'title' => 'Quản lý quyết định',
        'slug' => 'admin.decision.index'
    ],
    (object)[
        'title' => 'Khen thưởng và kỷ luật',
        'slug' => 'admin.discipline'
    ],
    (object)[
        'title' => 'In thẻ sinh viên',
        'slug' => 'admin.user.print_form'
    ],
    (object)[
        'title' => 'Thông báo pop-up',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Đặt lại mật khẩu',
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

