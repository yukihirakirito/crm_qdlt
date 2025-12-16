@extends('layouts.admin_v1.main')
@section('title', 'Quản lý lớp học')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Thông tin lớp học</span>
@endsection

@section('content')
    <form action="{{route('admin.group.index.delete')}}" method="post" id="form_{{$model}}_delete">
        @csrf
        <input type="hidden" value="{{$group->id}}" name="id">
    </form>
    <form action="{{route('admin.group.index.store')}}" method="post" id="form_{{$model}}_add_user">
        @csrf
        <input type="hidden" value="{{$group->id}}" name="id">
        <input type="hidden" value="add_user" name="action">
    </form>
    <form action="{{route('admin.group.index.store')}}" method="post" id="form_{{$model}}_update">
        @csrf
        <input type="hidden" value="{{$group->id}}" name="id">
        <input type="hidden" value="update" name="action">
    </form>
    <div class="kt-portlet kt-portlet--last kt-portlet--head-lg kt-portlet--responsive-mobile" id="kt_page_portlet">
        <div class="kt-portlet__head kt-portlet__head--lg" style="">
            <div class="kt-portlet__head-label">
                <a href="{{route('admin.group.index')}}" class="btn btn-clean btn-sm ml-2">
                    <i class="la la-arrow-left"></i>
                    <span class="kt-hidden-mobile">{{__('layouts.previous')}}</span>
                </a>
            </div>
            <div class="kt-portlet__head-toolbar ">
                @if ($group->groupMembers->count() == 0)
                    <div class="btn-group ml-2">
                        <button type="submit" form="form_{{$model}}_delete" class="btn btn-danger btn-sm">
                            <i class="flaticon2-trash icon-xs"></i> Xoá lớp
                        </button>
                    </div>
                @endif

                <div class="btn-group ml-2">
                    @if ($group->is_started == 0)
                        <button type="submit" form="form_{{$model}}_update" class="btn btn-success btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span class="kt-hidden-mobile">{{__('layouts.update')}}</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
        <div class="kt-portlet__body">
            @if(session('status'))
                <div class="alert alert-solid-{{ session('status')['type'] }} alert-bold" role="alert">
                    <div class="alert-text">{{ session('status')['messages'] }}</div>
                </div>
            @endif
            @if(session('reports') && count(session('reports')) > 0)
                <div class="alert alert-solid-danger alert-bold" role="alert">
                    <div class="alert-text">
                        @foreach(session('reports') as $report)
                            <p>{{ $report }}</p>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="row">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label >Học kỳ</label>
                                <select
                                    id="pterm_id"
                                    name="pterm_id"
                                    class="form-control"
                                    form="form_{{$model}}_update"
                                    style="height: 38px"
                                    disabled
                                >
                                    <option value="{{$group->pterm_id}}" selected>{{$group->pterm_name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label >Học phần</label>
                                <select
                                    id="block_id"
                                    name="block_id"
                                    class="form-control"
                                    style="height: 38px"
                                    form="form_{{$model}}_update"
                                    disabled
                                >
                                    <option value="{{$group->block_id}}" selected>{{$group->block_name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label >Khoá học</label>
                                <select
                                    id="body_id"
                                    name="body_id"
                                    class="form-control"
                                    style="height: 38px"
                                    form="form_{{$model}}_update"
                                    disabled
                                >
                                    @if($group->course)
                                    <option value="{{$group->course->id}}" selected>{{$group->course->psubject_code . ' - ' . $group->course->psubject_name}}</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label >Bộ môn</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{$group->department_name}}"
                                    style="height: 38px"
                                    disabled
                                >
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label >Giáo viên</label>
                                <input
                                    form="form_{{$model}}_update"
                                    type="text"
                                    class="form-control"
                                    name="teacher"
                                    style="height: 38px"
                                    value="{{$group->teacher}}"
                                >
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label >Tên lớp</label>
                                <input
                                    form="form_{{$model}}_update"
                                    type="text"
                                    class="form-control"
                                    name="group_name"
                                    style="height: 38px"
                                    value="{{$group->group_name}}"
                                >
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label >Ngày bắt đầu</label>
                                <input
                                    id="start_date"
                                    form="form_{{$model}}_update"
                                    type="text"
                                    class="form-control date-picker"
                                    name="start_date"
                                    style="height: 38px"
                                    value="{{date('d/m/Y', strtotime($group->start_date))}}"
                                >
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label >Ngày kết thúc</label>
                                <input
                                    id="end_date"
                                    form="form_{{$model}}_update"
                                    type="text"
                                    class="form-control date-picker"
                                    name="end_date"
                                    style="height: 38px"
                                    value="{{date('d/m/Y', strtotime($group->end_date))}}"
                                >
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-lg-4">
                    <div class="form-group mb-0">
                        <label >Thêm sinh viên vào lớp</label>
                        <textarea
                            rows="5"
                            id="users"
                            name="users"
                            class="form-control"
                            form="form_{{$model}}_update"
                            placeholder="Nhập mã sinh viên cách nhau bởi dấu phẩy: 2025300001, 2025300002"
                        ></textarea>
                    </div>
                </div> --}}
            </div>
            <ul class="nav nav-tabs nav-tabs-line nav-tabs-bold nav-tabs-line-3x nav-tabs-line-danger" role="tablist">
                <li class="nav-item">
                    <a class="nav-link {{request('tab_active') == 'thanh_vien' || !request('tab_active') ? 'active':null}}" data-toggle="tab" href="#thanh_vien" role="tab">Thành viên</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{request('tab_active') == 'ke_hoach' ? 'active':null}}" data-toggle="tab" href="#ke_hoach" role="tab">Kế hoạch</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{request('tab_active') == 'bang_diem' ? 'active':null}}" data-toggle="tab" href="#bang_diem" role="tab">Bảng điểm</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{request('tab_active') == 'diem_danh' ? 'active':null}}" data-toggle="tab" href="#diem_danh" role="tab">Điểm danh</a>
                </li>
                {{-- <li class="nav-item">
                    <a class="nav-link {{request('tab_active') == 'lop_khac' ? 'active':null}}" data-toggle="tab" href="#lop_khac" role="tab">Lớp khác</a>
                </li> --}}
                <li class="nav-item">
                    <a class="nav-link {{request('tab_active') == 'lich_su' ? 'active':null}}" data-toggle="tab" href="#lich_su" role="tab">Lịch sử</a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane {{request('tab_active') == 'thanh_vien' || !request('tab_active') ? 'active':null}}" id="thanh_vien" role="tabpanel">
                    @if(request('tab_active') == 'thanh_vien' || !request('tab_active')) @include('admin_v1.group.include.member') @endif
                </div>
                <div class="tab-pane {{request('tab_active') == 'ke_hoach' ? 'active':null}}" id="ke_hoach" role="tabpanel">
                    @if(request('tab_active') == 'ke_hoach') @include('admin_v1.group.include.activity') @endif
                </div>
                <div class="tab-pane {{request('tab_active') == 'bang_diem' ? 'active':null}}" id="ke_hoach" role="tabpanel">
                    @if(request('tab_active') == 'bang_diem') @include('admin_v1.group.include.gradescore') @endif
                </div>
                <div class="tab-pane {{request('tab_active') == 'diem_danh' ? 'active':null}}" id="ke_hoach" role="tabpanel">
                    @if(request('tab_active') == 'diem_danh') @include('admin_v1.group.include.attendance') @endif
                </div>
                <div class="tab-pane {{request('tab_active') == 'lop_khac' ? 'active':null}}" id="lop_khac" role="tabpanel">
                    @if(request('tab_active') == 'lop_khac') @include('admin_v1.group.include.another_class') @endif
                </div>
                <div class="tab-pane {{request('tab_active') == 'lich_su' ? 'active':null}}" id="lich_su" role="tabpanel">
                    @if(request('tab_active') == 'lich_su') @include('admin_v1.group.include.log') @endif
                </div>
            </div>
        </div>
    </div>


@endsection

@section('css')
<style>
/* Cải thiện hiển thị modal */
.modal-header {
    border-bottom: 1px solid #e5e5e5;
    padding: 15px 20px;
}

.modal-header .close {
    padding: 0;
    margin: -1rem -1rem -1rem auto;
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 1;
    color: #000;
    text-shadow: 0 1px 0 #fff;
    opacity: .5;
    cursor: pointer;
}

.modal-header .close:hover {
    opacity: .75;
}

/* Cải thiện datepicker */
.datepicker {
    z-index: 9999 !important;
}

.datepicker .datepicker-days .table-condensed .today {
    background-color: #ffc107;
    color: #212529;
}

.datepicker .datepicker-days .table-condensed .active {
    background-color: #007bff;
    color: #fff;
}

/* Cải thiện form validation */
.form-control.error {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.error-message {
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

/* Cải thiện responsive cho modal */
@media (max-width: 768px) {
    .modal-dialog.modal-lg {
        max-width: 95%;
        margin: 1.75rem auto;
    }
}
</style>
@endsection

@section('js')
    <script>
        $('ul li a.nav-link').click(function () {
            let href = $(this).attr('href');
            href = href.replace('#','');
            location.href = `?tab_active=${href}`;
        });
        $('input[name="start_day"]').datepicker({
            todayHighlight: true,
            format: 'dd/mm/yyyy',
            autoclose: true,
            startDate: new Date(),
            orientation: 'bottom auto'
        }).on('changeDate', function(e) {
            // Validation ngày bắt đầu
            var selectedDate = e.date;
            var today = new Date();
            today.setHours(0, 0, 0, 0);

            if (selectedDate < today) {
                alert('Ngày bắt đầu không thể là ngày trong quá khứ!');
                $(this).val('');
                return false;
            }
        });
        $('.date-picker').datepicker({
            todayHighlight: true,
            format: 'dd/mm/yyyy',
            autoclose: true,
            orientation: 'bottom auto'
        }).on('changeDate', function(e) {
            // Validation cho ngày kết thúc
            if ($(this).attr('name') === 'end_date') {
                var endDate = e.date;
                var startDateStr = $('input[name="start_date"]').val();

                if (startDateStr) {
                    var startDateParts = startDateStr.split('/');
                    var startDate = new Date(startDateParts[2], startDateParts[1] - 1, startDateParts[0]);

                    if (endDate <= startDate) {
                        alert('Ngày kết thúc phải sau ngày bắt đầu!');
                        $(this).val('');
                        return false;
                    }
                }
            }
        });
        $('.activity_date').datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose: true,
            orientation: 'bottom auto'
        }).on('show', function(e) {
            // Ngăn Excel tự động format khi click vào trường
            $(this).attr('readonly', true);
        }).on('hide', function(e) {
            $(this).attr('readonly', false);
        }).on('changeDate', function(e) {
            // Validation ngày hoạt động
            var selectedDate = e.date;
            var today = new Date();
            today.setHours(0, 0, 0, 0);

            // Cho phép chọn ngày trong quá khứ cho việc cập nhật lịch đã qua
            // Nhưng cảnh báo nếu là ngày quá xa trong quá khứ (hơn 1 năm)
            var oneYearAgo = new Date();
            oneYearAgo.setFullYear(oneYearAgo.getFullYear() - 1);

            if (selectedDate < oneYearAgo) {
                if (!confirm('Bạn đang chọn ngày cách đây hơn 1 năm. Bạn có chắc chắn không?')) {
                    $(this).val('');
                    return false;
                }
            }
        });
        $('.apply_leader_login').change(function() {
            $(".activity_leader_login:enabled").val($(this).val());
        });
        $('.apply_room_name').change(function() {
            $(".activity_room_name:enabled").val($(this).val());
        });
        $('.apply_slot').change(function() {
            $(".activity_slot:enabled").val($(this).val());
        });

        // Validation form tạo lịch học
        $('form#form\\.group\\.activity\\.generate').on('submit', function(e) {
            var isValid = true;
            var errorMessages = [];

            // Kiểm tra ngày bắt đầu
            var startDay = $('input[name="start_day"]').val();
            if (!startDay || startDay.trim() === '') {
                errorMessages.push('Vui lòng chọn ngày bắt đầu');
                isValid = false;
            }

            // Kiểm tra lịch học
            var days = $('textarea[name="days"]').val();
            if (!days || days.trim() === '') {
                errorMessages.push('Vui lòng nhập lịch học (VD: 2,4,6)');
                isValid = false;
            } else {
                // Kiểm tra format lịch học
                var dayPattern = /^[1-7](,[1-7])*$/;
                if (!dayPattern.test(days.trim())) {
                    errorMessages.push('Lịch học không đúng định dạng. Vui lòng nhập các số từ 1-7 ngăn cách bằng dấu phảy (VD: 2,4,6)');
                    isValid = false;
                }
            }

            // Kiểm tra giảng viên
            var teacher = $('select[name="leader_login"]').val();
            if (!teacher || teacher.trim() === '') {
                errorMessages.push('Vui lòng chọn giảng viên');
                isValid = false;
            }

            // Kiểm tra phòng học
            var room = $('select[name="room"]').val();
            if (!room || room.trim() === '') {
                errorMessages.push('Vui lòng chọn phòng học');
                isValid = false;
            }

            // Kiểm tra ca học
            var slot = $('select[name="slot"]').val();
            if (!slot || slot.trim() === '') {
                errorMessages.push('Vui lòng chọn ca học');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                alert('Vui lòng kiểm tra lại thông tin:\n\n' + errorMessages.join('\n'));
                return false;
            }

            // Xác nhận trước khi tạo lịch
            if (!confirm('Bạn có chắc chắn muốn tạo lịch học với thông tin đã nhập?')) {
                e.preventDefault();
                return false;
            }
        });
        $('#body_id').select2({
            placeholder: 'Lựa chọn',
            width: '100%',
            ajax: {
                url: "{{route('admin.group.get_course')}}",
                data: function (params) {
                    var query = {
                        search: params.term,
                        term_id: $('#pterm_id').val(),
                        department_id: $('#department_id').val(),
                    }
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data.data
                    };
                },
            },
            templateResult: function (data) {
                if (data.loading) {
                    return data.text;
                }
                return data.psubject_code + ` - ${data.psubject_name}`;
            },
            templateSelection: function (data) {
                return data.psubject_code ?  data.psubject_code + ` - ${data.psubject_name}`:data.text;
            }
        })

        $('#pterm_id').change(function() {
            $.ajax({
                type: 'GET',
                url: "{{route('admin.group.get_block')}}",
                data: {
                    term_id: $(this).val()
                },
                success: function(data) {
                    $('#block_id').empty();
                    $.each(data, function(index, value) {
                        $('#block_id').append('<option value="' + value.id + '">' + value.block_name + '</option>');
                    });
                }
            });
        });

        $('.btn-remove-student').click(function() {
            console.log($(this).attr("data-name"));
            return confirm("Bạn chắc chắn muốn rút sinh viên " + $(this).attr("data-name") + " ra khỏi lớp");
        });

        var dataFilter = {
            object_name: 'group',
            object_id: '{{$group->id}}',
            relation_login: null,
            author: null
        };

        $('#author').select2({
            'placeholder': 'Chọn tài khoản',
            'width': '100%',
            ajax: {
                type: 'GET',
                url: '{{route("admin.group.get_staft_process_log")}}',
                delay: 450,
                data: (params) => {
                    return {
                        group_id: '{{$group->id}}',
                        search: params.term
                    };
                },
                processResults: function (data, params) {
                    let _res = [];

                    data.data.forEach((v, k) => {
                        _res.push({id: v.user_login, text: `${v.user_login} - ${v.fullname}`})
                    });

                    return {results: _res};
                }
            },
        });

        $('#relation_login').select2({
            'placeholder': 'Chọn sinh viên',
            'width': '100%',
            ajax: {
                type: 'GET',
                url: '{{route("admin.group.get_group_members")}}',
                delay: 450,
                data: (params) => {
                    return {
                        group_id: '{{$group->id}}',
                        search: params.term
                    };
                },
                processResults: function (data, params) {
                    let _res = [];
                    data.data.forEach((v, k) => {
                        _res.push({id: v.user_code, text: `${v.user_code} - ${v.full_name}`})
                    });

                    return {results: _res};
                }
            },
        });


        var table = $("#example").DataTable({
            processing: true,
            serverSide: true,
            searchDelay: 150,
            pagingType: 'simple',
            sPaginationType: 'two_button',
            ajax: {
                type: 'GET',
                url: '{{route('admin.system_log.datatable')}}',
                data: (data) => {
                    data.object_name = dataFilter.object_name;
                    data.object_id = dataFilter.object_id;
                    data.relation_login = dataFilter.relation_login;
                    data.author = dataFilter.author;
                }
            },
            order: [[ 0, "desc" ]],
            language: {
                info : 'Hiển thị _START_ tới _END_',
                infoFiltered: '',
                infoPostFix: '',
                emptyTable: 'Không có dữ liệu',
                zeroRecords: 'Không có dữ liệu',
                lengthMenu: "_MENU_",
                search: "_INPUT_",
                searchPlaceholder: "Tìm kiếm",
                processing: "<div class='blockUI blockMsg blockElement' style='text-align: center; color: rgb(0, 0, 0); border: 0px; cursor: wait; height: 100%;'><div class='blockui' style='-webkit-box-shadow: none'><span>Đang tải dữ liệu...</span><span><div class='kt-spinner kt-spinner--v2 kt-spinner--success '></div></span></div></div>"
            },
            lengthMenu: [ 20, 50, 75, 100 ],
            pageLength: 20,
            columns: [
                {data: 'id', orderable: true},
                {data: 'actor', orderable: true},
                {data: 'log_time', orderable: true},
                {data: 'description', orderable: false},
                {data: 'group_name', orderable: false, searchable: true},
                {data: 'subject_code', orderable: true, searchable: true},
                {data: 'brief', orderable: false},
                {data: 'from_ip', orderable: false},
                {data: 'relation_login', orderable: false}
            ]
        });

        // thay đổi người xử lý
        $('#author').change(function() {
            dataFilter.author = $(this).val();
            table.ajax.reload();
        });

        $('#relation_login').change(function() {
            dataFilter.relation_login = $(this).val();
            table.ajax.reload();
        });
    </script>
@endsection
