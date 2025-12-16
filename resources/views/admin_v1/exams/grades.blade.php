@extends('layouts.admin_v1.main');
@section('title', 'Điểm');

@php

$menu = [
    (object)[
        'title' => 'Sổ điểm',
        'slug' => 'admin.edu.so_diem'
    ],
    (object)[
        'title' => 'Phiếu báo điểm',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Phiếu báo điểm theo MSSV',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Bảng điểm theo kì, khóa',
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

