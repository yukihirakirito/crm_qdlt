@extends('layouts.admin_v1.main');
@section('title', 'Khung chương trình');

@php

$menu = [
    (object)[
        'title' => 'Danh sách khung chương trình',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Cập nhật khung chương trình cho SV',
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

