@extends('layouts.admin_v1.main')
@section('title', 'Tải xuống dữ liệu xếp lịch')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Tải xuống</span>
@endsection
@section('content')
    <schedule-export></schedule-export>
{{-- @php
    $listFormat = [
        [
            'title' => 'Cur', 
            'type_export' => 'Cur', 
            'decription' => 'DS khung chương trình',
            'status' => 1,
            'active' => 1,
        ],
        [
            'title' => 'Cur_Sub', 
            'type_export' => 'Cur_Sub', 
            'decription' => 'DS môn theo khung chương trình',
            'status' => 1,
            'active' => 1,
        ],
        [
            'title' => 'Stud_Class', 
            'type_export' => 'Stud_Class', 
            'decription' => 'DSSV theo lớp',
            'status' => 1,
            'active' => 1,
        ],
        [
            'title' => 'Stud_List', 
            'type_export' => 'Stud_List', 
            'decription' => 'DSSV theo khung và theo kỳ',
            'status' => 1,
            'active' => 1,
        ],
        [
            'title' => 'Sub_Dept', 
            'type_export' => 'Sub_Dept', 
            'decription' => 'DS môn học theo bộ môn',
            'status' => 1,
            'active' => 1,
        ],
        [
            'title' => 'Room_Nomal', 
            'type_export' => 'Room_Nomal', 
            'decription' => 'DS phòng học lý thuyết',
            'status' => 1,
            'active' => 1,
        ],
        [
            'title' => 'Room_On', 
            'type_export' => 'Room_On', 
            'decription' => 'DS phòng học online',
            'status' => 1,
            'active' => 1,
        ],
        [
            'title' => 'Room_Lab', 
            'type_export' => 'Room_Lab', 
            'decription' => 'Danh sách phòng học thực hành',
            'status' => 1,
            'active' => 1,
        ],
	];
@endphp
<div class="row">
    <div class="col-6">
        <div class="kt-portlet">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title"><b>Tải dữ liệu hỗ trợ xếp lịch</b></h3>
                </div>
            </div>
            <div class="kt-portlet__body" style="">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Tên file</th>
                            <th scope="col">Chú thích</th>
                            <th scope="col">Tải xuống</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $count = 0;
                        @endphp
                        @foreach ($listFormat as $key => $item)
                            @if ($item['active'] == 1)
                                <tr>
                                    <th style="align-content:center;" scope="row">{{ ++$count }}</th>
                                    <td style="align-content:center;">{{ $item['title'] }}</td>
                                    <td style="align-content:center;">{{ $item['decription'] }}</td>
                                    <td class="text-center">
                                        @if ($item['status'] == 1)
                                            <a href="{{ route('admin.export.schedule.export', $item['type_export']) }}" target="_blank" class="btn btn-sm btn-primary">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-download" viewBox="0 0 16 16">
                                                    <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"></path>
                                                    <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"></path>
                                                </svg>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="kt-portlet kt-portlet--mobile mb-0">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        <b>Tải mẫu file xếp lịch học</b>
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body pb-0">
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
                <form method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="">Học kỳ <span class="kt-font-danger">*</span></label> 
                        <select name="term_id" id="term_id" class="form-control">
                            <option value="">Chọn học kỳ</option>
                            @foreach($terms as $term)
                                <option value="{{$term->id}}">{{$term->term_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Bộ môn<span class="kt-font-danger">*</span></label> 
                        <select name="deparment_id" id="deparment_id" class="form-control">
                            <option value="">Chọn bộ môn</option>
                            @foreach($departments as $department)
                                <option value="{{$department->id}}">{{$department->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Lớp học phần <span class="kt-font-danger">*</span></label> 
                        <select name="term_id" id="term_id" class="form-control">
                            <option value="">Chọn lớp học phần</option>
                            @foreach($terms as $term)
                                <option value="{{$term->id}}">{{$term->term_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-9"></div>
                        <div class="form-group col-3">
                            <button type="submit" class="btn btn-primary w-100">Tải xuống</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        <b>Nhập file xếp lịch học</b>
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <form action="{{route('admin.activity.import_new')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-9">
                            <div class="form-group mb-0">
                                <label for="">File xếp lịch <span class="kt-font-danger">*</span></label> 
                                <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv">
                            </div>
                        </div>
                        <div class="col-3 d-flex align-items-end">
                            <div class="form-group mb-0 w-100">
                                <button type="submit" class="btn btn-success w-100">Tải lên</button>
                            </div>
                        </div>
                    </div>
                    <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;
                </form>
            </div>
        </div>
    </div>
</div> --}}
@endsection
@section('js')
@endsection

@section('css')
<style>
    .custom-switch.custom-switch-md .form-check-input {
        width: 20px;
        height: 20px;
    }
</style>
@endsection
