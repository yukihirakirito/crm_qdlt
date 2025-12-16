@extends('layouts.admin_v1.main')
@section('title', 'Lịch')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Xem lịch hàng ngày</a>
@endsection
@section('content')
    <div class="col-lg-12 hidden-print">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                @if(session('status'))
                    <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                        <div class="alert-text">{!! session('status')['messages'] !!}</div>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-bold" role="alert">
                        <div class="alert-text">
                            @foreach($errors->all() as $error)
                                {{ $error }}<br>
                            @endforeach
                        </div>
                    </div>
                @endif
                <form action="" method="get">
                    <div class="row">
                        <div class="col-lg-12 col-md-12">
                            <div class="row">
                                <div class="col-lg-3 col-md-4 form-group">
                                    <select class="form-control" name="area_id" id="area_id">
                                        <option value="">Tất cả khu</option>
                                        @foreach($area as $item)
                                            <option value="{{$item->id}}" {{request('area_id') == $item->id ? 'selected':null}}>{{$item->area_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-4 form-group">
                                    <div class="input-group date">
                                        <input type="date" name="day" class="form-control" value="{{request('day') ?? now()->format('Y-m-d')}}" id="kt_datepicker_3">
                                    </div>
                                </div>
                                <div class="col-lg-3 col-4">
                                    <div class="input-group div-search">
                                        <div class="input-group-prepend" id="submit_form_search">
                                            <span class="input-group-text"><i class="flaticon2-search-1"></i></span>
                                        </div>
                                        <input  type="text" class="form-control" value="{{request()->get('search_activity', '')}}" placeholder="Tìm kiếm..." name="search_activity">
                                    </div>
                                </div>
                                <div class="col-lg-3 col-4">
                                    <button class="btn btn-primary btn-block" type="submit">Lọc dữ liệu</button>
                                </div>

                                <div class="col-lg-3 col-4">
                                    <button class="btn btn-primary btn-block" type="button" data-toggle="modal" data-target="#exampleModalCenter">
                                        Xuất dữ liệu điểm danh
                                    </button>
                                </div>
                                <div class="col-lg-3 col-4">
                                    <button class="btn btn-primary btn-block" type="button"  data-toggle="modal" data-target="#modelConfigSchedule">
                                        Kiểm tra trùng lịch học
                                    </button>
                                </div>
                                <div class="col-lg-3 col-4">
                                    <button class="btn btn-primary btn-block" type="button"  data-toggle="modal" data-target="#modelExportDataSchedule">
                                        Tải xuống lịch học
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                @php
                    $dataCheck = request()->get('search_activity', null);
                @endphp
                    @if ($area_name == 'E-Learning' || ($dataCheck != null && $dataCheck != ''))
                    <div class="table-responsive">
                        <table class="table table-striped table-sm" id="activity_table">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Ngày</th>
                                <th>Ca</th>
                                <th>Lớp</th>
                                <th>Khu</th>
                                <th>Phòng</th>
                                <th>Giảng viên</th>
                                <th>Mã môn</th>
                                <th>Tên môn</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($rooms as $room)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$room->day}}</td>
                                    <td>{{$room->slot}}</td>
                                    <td>
                                        {{-- <a href="{{route('admin.group.index.edit', ['id' => $room->groupid])}}">{{$room->group_name}}</a> --}}
                                        @if ($room->groupid != null)
                                            <a 
                                                target='_blank' 
                                                href="{{ route('admin.activity.chi_tiet_hoat_dong', [
                                                    'day' =>"$room->day" , 
                                                    'room_id'=> $room->room_id , 
                                                    'slot' => $room->slot 
                                                ])      
                                            }}"
                                            >
                                                {{$room->group_name}}
                                            </a><br>
                                        @else 
                                            {{$room->group_name}}<br>
                                        @endif
                                    </td>
                                    <td>{{$room->area_name}}</td>
                                    <td>{{$room->room_name}}</td>
                                    <td>{{$room->leader_login}}</td>
                                    <td>{{$room->psubject_code}}</td>
                                    <td>{{$room->psubject_name}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="table-responsive">
                        <div class="dayActivity">{{$day}}</div>
                        <table class="table table-striped table-sm">
                            <thead>
                            <tr>
                                <th>Phòng</th>
                                @foreach($slots as $slot)
                                    <th class="text-center">
                                        Ca {{$slot->slot_id}}<br>
                                        {{$slot->slot_start->format('H:i')}} - {{$slot->slot_end->format('H:i')}}
                                    </th>
                                @endforeach
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($rooms as $key => $room)
                                @php
                                    if (isset($list_room_show) && is_array($list_room_show)) {
                                        if (!in_array($key, $list_room_show)) continue;
                                    }
                                @endphp
                                <tr>
                                    <td>{{$room->room_name}}</td>
                                    @foreach($room->room_detail as $detail)
                                        <td class="text-center kt-font-boldest {{$detail->attendance ? 'kt-font-success ':null}}">
                                            @if ($detail->groupid == null && ($detail->description ?? '') != '')
                                                {{ ($detail->description ?? "") }}
                                            @endif
                                            {{$detail->session_description}}<br>
                                            @if ($detail->groupid != null)
                                                <a target='_blank' href="{{ route('admin.activity.chi_tiet_hoat_dong', [
                                                    'day' =>"$detail->day" , 
                                                    'room_id'=> $detail->room_id , 
                                                    'slot' => $detail->slot 
                                                ])      
                                                }}">{{$detail->group_name}}</a><br>
                                            @else 
                                                {{$detail->group_name}}<br>
                                            @endif
                                            {{$detail->leader_login}}<br>
                                            {{$detail->subject_code}}<br>
                                            @if ($detail->url_room_online == null)
                                                <span style="color: red">{{$detail->subject_code == null ? '' : 'Chưa có link'}}</span>
                                            @else
                                                <span style="color: #0044ff">
                                                    <label for="term_id" data-html="true" data-original-title="{{$detail->url_room_online}}" data-toggle="kt-tooltip" > 
                                                        <a
                                                        style="text-decoration: underline"
                                                        target="_blank"
                                                        href="{{$detail->url_room_online}}">LINK</a>
                                                    </label>                          
                                                </span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
            </div>
            <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Lấy dữ liệu điểm danh theo ngày</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            
                        <div class="form-group">
                            <label for="date">Thời gian <span class="kt-font-danger">*</span></label>
                            <input type="text" id="date" name="date" class="form-control">
                        </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                            <button type="button" class="btn btn-primary btn-export-report">Xuất dữ liệu</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modelConfigSchedule" tabindex="-1" role="dialog" aria-labelledby="modelConfigScheduleTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Xuất dữ liệu trùng lịch học</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            
                        <div class="form-group">
                            <label for="">
                                Chọn kỳ <span class="kt-font-danger">*</span>
                            </label>
                            <select class="form-control" name="term_id" id="term_id" required>
                                <option value="">--- Chọn kỳ ---</option>
                                @foreach($terms as $term)
                                <option value="{{ $term->id }}"
                                    {{request('term_id') == $term->id ? 'selected': null}}>
                                    {{ $term->term_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                            <button type="button" class="btn btn-primary btn-config-group">Xuất dữ nhiều lớp 1 môn</button>
                            <button type="button" class="btn btn-primary btn-config-schedule">Xuất dữ liệu Trùng lịch học</button>
                            <button type="button" class="btn btn-primary btn-config-schedule-test">Xuất dữ liệu Trùng lịch thi</button>
                            <button type="button" class="btn btn-primary btn-config-room">Xuất dữ liệu Trùng Phòng</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modelExportDataSchedule" tabindex="-1" role="dialog" aria-labelledby="modelExportDataScheduleTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Xuất lịch học</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            
                        <div class="form-group">
                            <label for="">
                                Chọn kỳ <span class="kt-font-danger">*</span>
                            </label>
                            <select class="form-control" name="term_id2" id="term_id2" required>
                                <option value="">--- Chọn kỳ ---</option>
                                @foreach($terms as $term)
                                <option value="{{ $term->id }}"
                                    {{request('term_id2') == $term->id ? 'selected': null}}>
                                    {{ $term->term_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                            <button type="button" class="btn btn-primary btn-export-schedule">Xuất dữ liệu</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        @media only print {
            #kt_footer,
            .hidden-print {
                display:none;
            }
        }
        button.nav-link {
            color: #2c2c2c !important;
        }
        button.nav-link.active {
            color: #5d78ff !important;
        }
        .dayActivity {
            font-weight: 700;
            font-size: 18px;
            color: #000;
            margin-bottom: 15px
        }
    </style>
@endsection

@section('js')
    <script>
        var arrows;
        if (KTUtil.isRTL()) {
            arrows = {
                leftArrow: '<i class="la la-angle-right"></i>',
                rightArrow: '<i class="la la-angle-left"></i>'
            }
        } else {
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
        }
        // $('#kt_datepicker_3, #kt_datepicker_3_validate').datepicker({
        //     rtl: KTUtil.isRTL(),
        //     todayBtn: "linked",
        //     clearBtn: true,
        //     todayHighlight: true,
        //     templates: arrows,
        //     format:'dd-mm-yyyy'
        // });
    </script>

    <script>
        let _today = new Date();
        let startDate = (_today.getFullYear() + '-' + (_today.getMonth() + 1) + '-' + _today.getDate());
        let endDate = (_today.getFullYear() + '-' + (_today.getMonth() + 1) + '-' + _today.getDate());
        $('#date').daterangepicker({
            buttonClasses: ' btn',
            applyClass: 'btn-primary',
            cancelClass: 'btn-secondary',
            maxSpan: {
                "days": 30
            },
            locale: {
                format: 'YYYY-MM-DD',
            }
        }, function(start, end, label) {
            startDate = start.format('YYYY-MM-DD');
            endDate = end.format('YYYY-MM-DD');
        });

        $('.btn-export-report').click(function() {
            window.open(`{{route('admin.activity.export_attendance')}}?start_date=${startDate}&end_date=${endDate}`).focus();
        });

        $('.btn-config-room').click(function() {
            let term_id = $('#term_id').val();
            window.open(`{{route('admin.activity.config_room')}}?term_id=${term_id}`).focus();
        });

        $('.btn-export-schedule').click(function() {
            let term_id = $('#term_id2').val();
            window.open(`{{route('admin.activity.export_schedule')}}?term_id=${term_id}`).focus();
        });

        $('.btn-config-group').click(function() {
            let term_id = $('#term_id').val();
            window.open(`{{route('admin.activity.config_group')}}?term_id=${term_id}`).focus();
        });

        $('.btn-config-schedule').click(function() {
            let term_id = $('#term_id').val();
            window.open(`{{route('admin.activity.config_schedule')}}?term_id=${term_id}`).focus();
        });

        $('.btn-config-schedule-test').click(function() {
            let term_id = $('#term_id').val();
            window.open(`{{route('admin.activity.config_schedule_test')}}?term_id=${term_id}`).focus();
        });


        $(document).ready(function () {
            $('#activity_table').DataTable({
                lengthMenu: [10, 25, 50, 75, 100],
            });
        });
    </script>
@endsection