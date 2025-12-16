@extends('layouts.admin_v1.main')
@section('title', 'Chi tiết danh sách sinh viên')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Dnah sách</span>
@endsection
@section('content')
    <div class="row">
        <div class="col-lg-4">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            Nội dung danh sách
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    {{--                <h4>{{$discipline->decision_name}}</h4> --}}
                    <div class="kt-widget kt-widget--user-profile-1">
                        <div class="kt-widget__body">
                            <div class="kt-widget__content">
                                <div class="kt-widget__info">
                                    <span class="kt-widget__label">Tên danh sách:</span>
                                    <span class="kt-widget__data">{{ $discipline->decision_name }}</span>
                                </div>
                                <div class="kt-widget__info">
                                    <span class="kt-widget__label">Ngày có hiệu lực:</span>
                                    <span class="kt-widget__data">{{ $discipline->date_affected }}</span>
                                </div>
                                {{-- <div class="kt-widget__info">
                                    <span class="kt-widget__label">File quyết định:</span>
                                    <a href="{{ asset("/storage/drop_out/$discipline->file_name") }}"
                                        class="kt-widget__data">{{ $discipline->file_name }}</a>
                                </div> --}}
                                <div class="kt-widget__info">
                                    <span class="kt-widget__label">Người nhập:</span>
                                    <span class="kt-widget__data">{{ $discipline->modifier_login }}</span>
                                </div>
                                <div class="kt-widget__info">
                                    <span class="kt-widget__label">Ngày nhập:</span>
                                    <span class="kt-widget__data">{{ $discipline->created_at }}</span>
                                </div>
                                <div class="kt-widget__info">
                                    <span class="kt-widget__label">Học kỳ vi phạm:</span>
                                    <span class="kt-widget__data">{{ $discipline->term->term_name ?? 'Trống' }}</span>
                                </div>
                                <div class="kt-widget__info">
                                    <span class="kt-widget__label">Ghi chú:</span>
                                    <span class="kt-widget__data">{{ $discipline->note }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            Chỉnh sửa kỳ sinh viên vi phạm
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    {{--                <h4>{{$discipline->decision_name}}</h4> --}}
                    <div class="kt-widget kt-widget--user-profile-1">
                        <div class="kt-widget__content">
                            <form action="{{ route('admin.discipline_exam_regulation.update', ['id' => $discipline->id]) }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="">Học kỳ vi phạm</label><span class="kt-font-danger">*</span>
                                    <select name="term_id" class="form-control">
                                        @foreach ($terms as $term)
                                            <option value="{{ $term->id }}" {{ old('term_id') == $term->id ? 'selected' : null }}>
                                                {{ $term->term_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">Cập nhật kỳ</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head kt-ribbon">
                    <div class="kt-ribbon__target" style="top: -14px; left: 25px;">{{ $discipline->students->count() }}
                        sinh viên</div>
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            Sinh viên trong danh sách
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
                                    <th>Môn học</th>
                                    <th>Nội dung</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($discipline->students as $student)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $student->student_code }}</td>
                                        <td>{{ $student->subject_code }}</td>
                                        <td>{{ $student->reason }}</td>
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
