@extends('layouts.admin_v1.main')
@section('title', 'Kiểm tra thiếu nợ môn')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Danh sách sinh viên</span>
@endsection
@section('content')
<div class="kt-portlet kt-portlet--tabs">
    <div class="kt-portlet__body">
        <div class="row">
            @if (session('message', null))
                <div class=" col-12 alert alert-warning">
                    {{session('message')}}
                </div>
            @endif
            @if (\Session::has('success'))
            <div class="alert alert-success">
                <ul>
                    <li>{!! \Session::get('success') !!}</li>
                </ul>
            </div>
            @endif
        </div>
        <form action="" method="get">
            <div class="row">
                    <div class="col-lg-10 col-md-12">
                        <div class="row">
                            <div class="col-lg-3 col-md-3 form-group" data-toggle="kt-tooltip" title="" data-html="true"
                            data-original-title="<b>Lưu ý: Muốn chọn nhiều giữ nút Ctrl</b>">
                                <select class="form-control" name="status[]" id="status" multiple="multiple">
                                    @foreach($study_status as $key => $item)
                                        <option value="{{$key}}" {{ in_array(((string)$key), request('status', [])) ? 'selected':null}}>{{$item['value']}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-3 col-md-3 form-group" data-toggle="kt-tooltip" title="" data-html="true"
                            data-original-title="<b>Lưu ý: Muốn chọn nhiều giữ nút Ctrl</b>">
                                <select class="form-control" name="major[]" id="major" multiple="multiple">
                                    @foreach($majors as $item)
                                        <option value="{{$item}}" {{in_array(((string)$item), request('major', [])) ? 'selected':null}}>{{$item}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-3 col-md-3 form-group" data-toggle="kt-tooltip" title="" data-html="true"
                            data-original-title="<b>Lưu ý: Muốn chọn nhiều giữ nút Ctrl</b>">
                                <select class="form-control" name="khoa_hoc[]" id="khoa_hoc" multiple="multiple">
                                    @foreach($khoa_nhap_hoc as $item)
                                        <option value="{{$item->khoa}}" {{in_array(((string)$item->khoa), request('khoa_hoc', [])) ? 'selected':null}}>{{$item->khoa}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-3 col-md-3 form-group" data-toggle="kt-tooltip" title="" data-html="true"
                            data-original-title="<b>Lưu ý: Muốn chọn nhiều giữ nút Ctrl</b>">
                                <select class="form-control" name="list_subject[]" id="list_subject" multiple="multiple">
                                    @foreach($list_subject as $item)
                                        <option value="{{$item}}" {{in_array(((string)$item), request('list_subject', [])) ? 'selected':null}}>{{$item}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-3 col-md-3 form-group">
                                <input name="keyword" type="text" class="form-control" placeholder="Từ khoá" value="{{ request('keyword') }}" style="height: 36px">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-12">
                        <button class="btn btn-primary btn-block">Bước 1: Lọc dữ liệu</button>
                        <a 
                            href="{{ route('admin.edu.thieu_no_mon', [
                                'status' => request('status'),
                                'major' => request('major'),
                                'khoa_hoc' => request('khoa_hoc'),
                                'list_subject' => request('list_subject'),
                                'keyword' => request('keyword'),
                                'export_excel' => 1,
                                ])}}" 
                            class="btn btn-success btn-block"
                        >
                            Bước 2: Tải dữ liệu
                        </a>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <div class="kt-portlet">
        <div class="kt-portlet__body">
            @if(session('status'))
                <div class="alert alert-solid-{{ session('status')['type'] }} alert-bold" role="alert">
                    <div class="alert-text">{{ session('status')['messages'] }}</div>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Tên đăng nhập</th>
                        <th>Mã sinh viên</th>
                        <th>Tổng số môn</th>
                        <th>Đã học</th>
                        <th>Tổng đã học</th>
                        <th>Chưa đạt</th>
                        <th>Tổng chưa đạt</th>
                        <th>Chưa học</th>
                        <th>Tổng chưa học</th>
                        <th>Đang học</th>
                        <th>Tổng đang học</th>
                        <th>Thi lại</th>
                        <th>Tổng thi lại</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($transcripts as $transcript)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $transcript->user_login }}</td>
                            <td>{{ $transcript->user_code }}</td>
                            <td>{{ $transcript->tong_mon_hoc }}</td>
                            <td>{{ $transcript->da_hoc }}</td>
                            <td>{{ $transcript->da_hoc_total }}</td>
                            <td>{{ $transcript->chua_dat }}</td>
                            <td>{{ $transcript->chua_dat_total }}</td>
                            <td>{{ $transcript->chua_hoc }}</td>
                            <td>{{ $transcript->chua_hoc_total }}</td>
                            <td>{{ $transcript->dang_hoc }}</td>
                            <td>{{ $transcript->dang_hoc_total }}</td>
                            <td>{{ $transcript->thi_lai }}</td>
                            <td>{{ $transcript->thi_lai_total }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{ $transcripts->appends([
                    'status' => request('status'),
                    'subject_status' => request('subject_status'),
                    'keyword' => request('keyword'),
                    'curriculum_id' => request('curriculum_id'),
                    'ki_thu' => request('ki_thu'),
                    'khoa_hoc' => request('khoa_hoc'),
                    'major' => request('major'),
                    'prepare_graduate' => request('prepare_graduate'),
                ])->links() }}
            </div>
            <!--end::Section-->
        </div>
        <!--end::Form-->
    </div>
@endsection
@section('js')
    <script>
        $('#major').select2({
            placeholder: "--- Chọn Ngành ---",
            allowClear: true,
        });
        $('#status').select2({
            placeholder: "--- Trạng Thái ---",
            allowClear: true,
        });
        $('#khoa_hoc').select2({
            placeholder: "--- Khóa học ---",
            allowClear: true,
        });
        $('#list_subject').select2({
            placeholder: "--- Môn học ---",
            allowClear: true,
        });
    </script>
@endsection
