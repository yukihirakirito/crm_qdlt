@extends('layouts.admin_v1.main');
@section('title', 'Quản lý tốt nghiệp');

@php

$menu = [
    (object)[
        'title' => 'Tốt nghiệp',
        'slug' => 'admin.graduation.campaign'
    ],
    (object)[
        'title' => 'Import thực tập',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Import điểm lý thuyết thực hành',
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

