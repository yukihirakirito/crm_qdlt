@extends('layouts.admin_v1.main')
@section('title', 'Quản lý lớp học')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Danh sách lớp học</span>
@endsection
@section('content')
    <form action="" method="get" id="form_{{$model}}_filter"></form>
    <div class="row">
        <div class="col-lg-12">
            <div class="kt-portlet">
                <div class="kt-portlet__body">
                    {{-- @if(session('status'))
                        <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                            <div class="alert-text">{!!  session('status')['messages']  !!}</div>
                        </div>
                    @endif --}}
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="">Học kỳ</label>
                                        <select form="form_{{$model}}_filter" name="term_id" id="term_id" class="form-control">
                                            @foreach($terms as $term)
                                                <option value="{{$term->id}}" {{request('term_id') == $term->id ? 'selected':null}}>
                                                    {{$term->term_name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                {{-- <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="">Học phần</label>
                                        <select form="form_{{$model}}_filter" name="block_name" id="block_name" class="form-control">
                                            <option value="">-------- Tất cả --------</option>
                                            <option value="Học phần 1" {{request('block_name') == 'Học phần 1' ? 'selected':null}}>Học phần 1</option>
                                            <option value="Học phần 2" {{request('block_name') == 'Học phần 2' ? 'selected':null}}>Học phần 2</option>
                                        </select>
                                    </div>
                                </div> --}}
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="">Bộ môn</label>
                                        <select form="form_{{$model}}_filter" name="department_id" id="department_id" class="form-control">
                                            <option value="">-------- Tất cả --------</option>
                                            @foreach($department as $item)
                                                <option value="{{$item->id}}" {{request('department_id') == $item->id ? 'selected':null}}>
                                                    {{$item->department_name}} ({{$item->education_system}})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="">Khoá học</label>
                                        <select form="form_{{$model}}_filter" name="course_id" id="course_id" class="form-control">
                                            <option value="">-------- Tất cả --------</option>
                                            @foreach($course as $item)
                                                <option value="{{$item->id}}" {{request('course_id') == $item->id ? 'selected':null}}>
                                                    {{$item->psubject_code}} - {{$item->psubject_name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="">Tên lớp</label>
                                        <input form="form_{{$model}}_filter" name="keyword" id="keyword" type="text" class="form-control" value="{{request('keyword')}}">
                                    </div>
                                </div>
                                <div class="col-lg-3 mt-3">
                                    <div class="form-group">
                                        <button type="submit" form="form_{{$model}}_filter" class="btn btn-primary btn-block"><i class="fa fa-search"></i> Tìm kiếm</button>
                                    </div>
                                </div>
                                <div class="col-lg-3 mt-3">
                                    <div class="form-group">
                                        <button class="btn btn-primary btn-block btn-export">Xuất danh sách lớp</button>
                                    </div>
                                </div>
                                <div class="col-lg-3 mt-3">
                                    <div class="form-group">
                                        <a href="{{route("admin.$model.index.create")}}">
                                            <button class="btn btn-primary btn-block">
                                                <i class="flaticon2-plus"></i>Tạo lớp học
                                            </button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive table-striped table-bordered">
                        <table class="table">
                            <thead class="table-primary">
                            <tr>
                                <th class="text-center">ID</th>
                                <th>Tên lớp</th>
                                <th class="text-center">Mã môn</th>
                                <th class="text-center">Tên môn</th>
                                <th class="text-center">Học phần</th>
                                <th class="text-center">Số buổi học</th>
                                <th class="text-center">Ca học <br>(Số tiết học)</th>
                                <th class="text-center">Giảng viên <br>(Số tiết dạy)</th>
                                <th class="text-center">Thành viên</th>
                                <th class="text-center">Cấm thi</th>
                                <th class="text-center">Ngày bắt đầu</th>
                                <th class="text-center">Ngày kết thúc</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($result_main as $main_item)
                                <tr>
                                    <td class="text-center">{{$main_item->id}}</td>
                                    <td>
                                        <a href="{{route('admin.group.index.edit', ['id' => $main_item->id])}}">{{$main_item->group_name}}</a>
                                    </td>
                                    <td class="text-center">{{$main_item->psubject_code}}</td>
                                    <td>{{$main_item->psubject_name}}</td>
                                    <td class="text-center">{{$main_item->block_name}}</td>
                                    <td class="text-center">
                                        {{$main_item->total_courses}}
                                    </td>
                                    <td class="text-center">
                                        {{$main_item->total_slots}}
                                    </td>
                                    <td class="text-center">
                                        @foreach($main_item->leader_logins as $leader_login => $num_of_slot)
                                            <span>{{$leader_login}} ({{$num_of_slot}})</span><br>
                                        @endforeach
                                    </td>
                                    <td class="text-center">{{$main_item->number_student}}</td>
                                    <td class="text-center">{{$main_item->cam_thi_total->count()}}</td>
                                    <td class="text-center">{{$main_item->start_date}}</td>
                                    <td class="text-center">{{$main_item->end_date}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{$result_main->appends([
                        'term_id' => request('term_id'),
                        'block_name' => request('block_name'),
                        'department_id' => request('department_id'),
                        'course_id' => request('course_id'),
                        'keyword' => request('keyword'),
                    ])->links()}}
                </div>
            </div>
            <div class="modal fade" id="ModelUpdateGroup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Cập nhập</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            ...
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                            <button type="button" class="btn btn-primary">Save changes</button>
                        </div>
                    </div>
                    </div>
              </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#course_id, #term_id, #block_name, #department_id').select2({
            width:'100%',
        })
        
        $('.btn-export').click(function (e) {
            e.preventDefault();
            let term_id = $('#term_id').val();

            window.location.href = "{{ route('admin.group.export_list') }}?term_id=" + term_id;
            // window.location.href = "{{ route('admin.eos.process_export_lich_thi_eos') }}?term_id=" + term_id + "&course_id=" + course_id + "&group_id=" + group_id;
        });
        
        $('.btn-export1').click(function (e) {
            e.preventDefault();
            let term_id = $('#term_id').val();

            window.location.href = "{{ route('admin.syllabus.export_hau_kiem_lich_trinh') }}?term_id=" + term_id;
            // window.location.href = "{{ route('admin.eos.process_export_lich_thi_eos') }}?term_id=" + term_id + "&course_id=" + course_id + "&group_id=" + group_id;
        });
        
        $('.btn-export2').click(function (e) {
            e.preventDefault();
            let term_id = $('#term_id').val();

            window.location.href = "{{ route('admin.syllabus.export_hau_kiem_dau_diem') }}?term_id=" + term_id;
            // window.location.href = "{{ route('admin.eos.process_export_lich_thi_eos') }}?term_id=" + term_id + "&course_id=" + course_id + "&group_id=" + group_id;
        });
        
        $('.btn-export1-all').click(function (e) {
            e.preventDefault();
            let term_id = $('#term_id').val();

            window.location.href = "{{ route('admin.syllabus.export_hau_kiem_lich_trinh') }}?term_id=" + term_id + "&all=1";
            // window.location.href = "{{ route('admin.eos.process_export_lich_thi_eos') }}?term_id=" + term_id + "&course_id=" + course_id + "&group_id=" + group_id;
        });
        
        $('.btn-export2-all').click(function (e) {
            e.preventDefault();
            let term_id = $('#term_id').val();

            window.location.href = "{{ route('admin.syllabus.export_hau_kiem_dau_diem') }}?term_id=" + term_id + "&all=1";
            // window.location.href = "{{ route('admin.eos.process_export_lich_thi_eos') }}?term_id=" + term_id + "&course_id=" + course_id + "&group_id=" + group_id;
        });


        $('.btn-sync-group').click(function() {
            $(this).addClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled',true);
            toastr.info('Dữ liệu đang được xử lý, vui lòng đợi trong giây lát');
            $.ajax({
                dataType: 'json',
                type: 'POST',
                url: '{{ route('admin.group.sync_info') }}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "term_id": $('#term_id').val()
                },
                success: function ( data ) {
                    KTApp.unblock('.component_datatable');
                    alert(data.message);
                }, 
                error: function ( data ) {
                    KTApp.unblock('.component_datatable');
                    alert(data.responseJSON.message);
                    // console.log(2, data);
                },
                complete: () => {
                    $(this).removeClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled',false);
                }
            });
        });
    </script>
@endsection
