@extends('layouts.admin_v1.main');
@section('title', 'Học vụ');

@php

$menu = [
    (object)[
        'title' => 'Cập nhật trạng thái SV',
        'slug' => 'admin.dropout'
    ],
    (object)[
        'title' => 'Import cập nhật lịch trình',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Thay thế môn cho SV',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'DSSV làm thay thế môn',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Miễn giảm môn học cho SV',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Kiểm tra SV miễn giảm môn học',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'DSSV được miễn giảm môn học',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Quản lý lên kỳ',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Kiểm tra thiếu nợ môn',
        'slug' => 'admin.edu.thieu_no_mon'
    ],
    (object)[
        'title' => 'Lượt học chi tiết',
        'slug' => 'admin.export.detailed_lessons'
    ],
    (object)[
        'title' => 'Dữ liệu tiếng anh',
        'slug' => 'admin.export.form_english_detail'
    ],
    (object)[
        'title' => 'DSSV chuyển cơ sở đến',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Import SV chuyển ngành',
        'slug' => 'admin.home'
    ],
    (object)[
        'title' => 'Tách điểm - Trả nợ môn cha',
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

