@extends('layouts.admin_v1.main')
@section('title', 'Lịch thi giữa kỳ/cuối kỳ')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Danh sách lịch thi</span>
@endsection
@section('content')
    <form action="" method="get" id="form_{{ $model }}_filter"></form>
    <div class="row">
        <div class="col-lg-12">
            <div class="kt-portlet">
                <div class="kt-portlet__body">
                    @if (session('status'))
                        <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                            <div class="alert-text">{!! session('status')['messages'] !!}</div>
                        </div>
                    @endif
 
                    <div class="row">
                        <div class="col-2">
                            <div class="form-group mb-0">
                                <label for="">Thời gian</label>
                                <input 
                                    id="date" 
                                    type="text" 
                                    name="date" 
                                    form="form_{{ $model }}_filter" 
                                    class="form-control" 
                                    value="{{ old('date', $date[0] . ' - ' . $date[1]) }}"
                                />
                            </div>
                        </div>
                        {{-- <div class="col-2">
                            <div class="form-group">
                                <label for="">Học phần</label>
                                <select form="form_{{ $model }}_filter" name="block_name" id="block_name"
                                    class="form-control">
                                    <option value="">ALL</option>

                                </select>
                            </div>
                        </div> --}}
                        {{-- <div class="col-lg-3">
                            <div class="form-group">
                                <label for="">Bộ môn</label>
                                <select form="form_{{ $model }}_filter" name="department_id"
                                    id="department_id" class="form-control">
                                    <option value="">ALL</option>

                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="">Khoá học</label>
                                <select form="form_{{ $model }}_filter" name="course_id" id="course_id"
                                    class="form-control">
                                    <option value="">ALL</option>

                                </select>
                            </div>
                        </div> --}}
                        <div class="col-2">
                            <div class="form-group mb-0">
                                <label for="">Lớp học</label>
                                <input form="form_{{ $model }}_filter" name="keyword" id="keyword"
                                    type="text" class="form-control"
                                    value="{{ request('keyword') }}">
                            </div>
                        </div>
                        <div class="col-2 d-flex align-items-end">
                            <button 
                                type="submit" 
                                form="form_{{ $model }}_filter"
                                class="btn btn-primary btn-block"
                            >
                                <i class="fa fa-search"></i> Tìm kiếm
                            </button>
                        </div>
                        <div class="col-2 d-flex align-items-end">
                            <button 
                                value="1"
                                type="submit" 
                                name="export_excel" 
                                form="form_{{ $model }}_filter"
                                class="btn btn-primary btn-block" 
                            >
                                <i class="fa fa-download"></i> Tải lịch thi
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive mt-5">
                        <table class="table table-striped table-sm">
                            <thead class="table-primary">
                                <tr>
                                    <th>Ngày</th>
                                    <th>Ca</th>
                                    <th>Phòng</th>
                                    <th>Khoá học</th>
                                    <th>Mã môn</th>
                                    <th>Buổi học</th>
                                    <th>Mô tả</th>
                                    <th>Ngày học cuối</th>
                                    <th>Lớp</th>
                                    <th>Giảng viên</th>
                                    <th>Giám thị</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($days as $key => $day)
                                    @foreach ($day as $main_item)
                                        <tr>
                                            <td>{{ $main_item->day }}</td>
                                            <td>{{ $main_item->slot }}</td>
                                            <td>{{ $main_item->room_name }}</td>
                                            <td>{{ $main_item->psubject_name }}</td>
                                            <td>{{ $main_item->psubject_code }}</td>
                                            <td>{{ $main_item->course_slot }}</td>
                                            <td>{{ $main_item->session_description }}</td>
                                            <td>{{ $main_item->group->end_date ?? '' }}</td>
                                            <td>
                                                <a href="{{ route('admin.group.index.edit', ['id' => $main_item->groupid]) }}">
                                                    {{ $main_item->group->group_name ?? '' }}
                                                </a>
                                            </td>
                                            <td>{{ $main_item->leader }}</td>
                                            <td>{{ $main_item->leader_login }}</td>
                                        </tr>
                                    @endforeach
                                    <tr class="table-warning">
                                        <td colspan="11">
                                            <span>
                                                <a 
                                                    href="{{ route('admin.activity.danh_sach_thi', ['date' => $key]) }}" 
                                                    class="kt-font-boldest"
                                                >
                                                    Hiển thị danh sách thi ngày {{ $key }}
                                                </a>
                                            </span> 
                                                ||
                                            <span>
                                                <a 
                                                    href="{{ route('admin.activity.danh_sach_thi', ['date' => $key, 'export' => 'excel']) }}"
                                                    class="kt-font-boldest"
                                                >
                                                    Tải về danh sách thi {{ $key }}
                                                </a>
                                            </span> 
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{-- {{$result_main->appends([
                            'term_id' => request('term_id'),
                            'block_name' => request('block_name'),
                            'department_id' => request('department_id'),
                            'course_id' => request('course_id'),
                            'keyword' => request('keyword'),
                            'date' => request('date'),
                        ])->links()}} --}}

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        let _daterangepicker = $('#date').daterangepicker({
            buttonClasses: ' btn',
            applyClass: 'btn-primary',
            cancelClass: 'btn-secondary',
            locale: {
                format: 'YYYY-MM-DD'
            },
            maxSpan: {
                days: 60,
            }
        })

        @if (isset($_GET['date']) && $_GET['date'] != '')
            _daterangepicker.val('{{ $_GET['date'] }}');
        @endif
    </script>
@endsection
