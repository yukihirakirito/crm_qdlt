@extends('layouts.admin_v1.main')
@section('title', 'Chi tiết quyết định')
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
                <div class="kt-widget kt-widget--user-profile-1">
                    <div class="kt-widget__body">
                        <div class="kt-widget__content">
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Số quyết định:</span>
                                <span class="kt-widget__data">{{$dropout->so_quyet_dinh}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Ngày ký:</span>
                                <span class="kt-widget__data">{{$dropout->drop_out_date}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Người ký:</span>
                                <span class="kt-widget__data">{{$dropout->nguoi_ky}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Ngày có hiệu lực:</span>
                                <span class="kt-widget__data">{{$dropout->date_affected}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">File quyết định:</span>
                                <a href="{{asset("/storage/drop_out/$dropout->file_name")}}" class="kt-widget__data">{{$dropout->file_name}}</a>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Loại quyết định:</span>
                                <span class="kt-widget__data">{{$dropout->drop_type}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Người nhập:</span>
                                <span class="kt-widget__data">{{$dropout->drop_user}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Ngày nhập:</span>
                                <span class="kt-widget__data">{{$dropout->date_created}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Học kỳ:</span>
                                <span class="kt-widget__data">{{$dropout->term->term_name ?? 'Trống'}}</span>
                            </div>
                            <div class="kt-widget__info">
                                <span class="kt-widget__label">Ghi chú:</span>
                                <span class="kt-widget__data">{{$dropout->note}}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-ribbon">
                <div class="kt-ribbon__target" style="top: -14px; left: 25px;">{{$dropout->students->count()}} sinh viên</div>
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
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($dropout->students as $student)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$student->student_login}}</td>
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
