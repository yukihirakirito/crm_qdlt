@extends('layouts.admin_v1.main')
@section('title', 'Chi tiết quyết định')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Khen thưởng và kỉ luật</span>
@endsection
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Nội dung quyết định
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
{{--                <h4>{{$discipline->decision_name}}</h4>--}}
                <div class="kt-widget kt-widget--user-profile-1">
                    <div class="kt-widget__body">
                        <div class="kt-widget__content">
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Số quyết định:</span>
                                <span class="kt-widget__data">{{$discipline->decision_no}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Ngày ký:</span>
                                <span class="kt-widget__data">{{$discipline->date_of_decision}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Người ký:</span>
                                <span class="kt-widget__data">{{$discipline->signee}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Ngày có hiệu lực:</span>
                                <span class="kt-widget__data">{{$discipline->date_affected}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">File quyết định:</span>
                                <a href="{{asset("/storage/drop_out/$discipline->file_name")}}" class="kt-widget__data">{{$discipline->file_name}}</a>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Loại quyết định:</span>
                                <span class="kt-widget__data">{{$array[$discipline->type]['title']}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Người nhập:</span>
                                <span class="kt-widget__data">{{$discipline->modifier_login}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Ngày nhập:</span>
                                <span class="kt-widget__data">{{$discipline->date_created}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Học kỳ:</span>
                                <span class="kt-widget__data">{{$discipline->term->term_name ?? 'Trống'}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Ghi chú:</span>
                                <span class="kt-widget__data">{{$discipline->note}}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-ribbon">
                <div class="kt-ribbon__target" style="top: -14px; left: 25px;">{{$discipline->students->count()}} sinh viên</div>
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Sinh viên trong quyết định
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Sinh viên</th>
                            <th>Nội dung</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($discipline->students as $student)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$student->student_login}}</td>
                                <td>{{$student->reason}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
