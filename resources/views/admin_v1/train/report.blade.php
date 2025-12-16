@extends('layouts.admin_v1.main');
@section('title', 'Báo cáo');

@php

$menu = [
    (object)[
        'title' => 'Báo cáo đào tạo',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Báo cáo sinh viên kỳ',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Báo cáo học phí',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Export data CTSV',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Export data group CTSV',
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

