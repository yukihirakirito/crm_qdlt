@extends('layouts.admin_v1.main');
@section('title', 'Quản lý giảng dạy');

@php

$menu = [
    (object)[
        'title' => 'Báo cáo đánh giá feedback của giảng viên theo giai đoạn',
        'slug' => 'admin.check_feedback_block.get_group'
    ],
    (object)[
        'title' => 'Feedback',
        'slug' => 'admin.feedback'
    ],
    (object)[
        'title' => 'Phân quyền Feedback',
        'slug' => 'admin.feedback.roles'
    ],
    (object)[
        'title' => 'Thống kê số tiết giảng dạy',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Thống kê giờ giảng',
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

