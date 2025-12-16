@extends('layouts.admin_v1.main');
@section('title', 'Lịch');

@php

$menu = [
    (object)[
        'title' => 'Import lịch',
        'slug' => 'admin.export.schedule.show'
    ],
    (object)[
        'title' => 'Xem lịch hàng ngày',
        'slug' => 'admin.activity.index'
    ],
    (object)[
        'title' => 'Check trùng lịch sinh viên',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Nhập sinh viên cho lớp môn',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'DSSV được xếp lớp cho môn đã qua',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Import giảng viên 2 vào lớp',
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

