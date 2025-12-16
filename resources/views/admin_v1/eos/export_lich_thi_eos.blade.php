@extends('layouts.admin_v1.main')
@section('title', 'Export danh sách thi EOS')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Export danh sách thi EOS</a>
@endsection
@section('content')
<div class="col-lg-12" style="min-height: 480px;">
    <div class="kt-portlet kt-portlet--mobile">
        @if(session('status'))
            <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                <div class="alert-text">{!! session('status')['messages'] !!}</div>
                <div class="alert-close">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="la la-close"></i></span>
                    </button>
                </div>
            </div>
        @endif

        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
                <h3 class="kt-portlet__head-title">
                    Export danh sách thi EOS
                </h3>
            </div>
        </div>

        <div class="kt-portlet__body">
            <form method="get">
                <form method="get">
                    <div class="row">
                        <div class="col-lg-12 col-md-12">
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="">
                                            Học kỳ <span class="kt-font-danger">*</span>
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

                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="">
                                            Block
                                        </label>
                                        <select class="form-control" name="block_id" id="block_id">
                                            <option value="">--- Chọn block ---</option>
                                            @foreach($blocks as $block)
                                            <option value="{{ $block->id }}"
                                                {{request('block_id') == $block->id ? 'selected': null}}>
                                                {{ $block->block_name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="">
                                            Bộ môn <span class="kt-font-danger">*</span>
                                        </label>
                                        <select class="form-control" name="department_id" id="department_id" required>
                                            @if($ds_bo_mon == null || count($ds_bo_mon) <= 0)
                                                <option value="">--- Chọn bộ môn ---</option>
                                            @else
                                                <option></option>
                                                @foreach($ds_bo_mon as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{request('department_id') == $item->id ? 'selected':null}}>
                                                        {{ $item->department_name }} ({{$item->education_system}})
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="">
                                            Môn
                                        </label>
                                        <select class="form-control" name="course_id" id="course_id">
                                            <option></option>
                                            @foreach($ds_mon as $item)
                                                <option value="{{ $item->id }}"
                                                    {{request('course_id') == $item->id ? 'selected' : null}}>
                                                    [{{ $item->psubject_code }}] {{ $item->psubject_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="">
                                            Chọn lớp môn
                                        </label>
                                        <select class="form-control" name="group_id" id="group_id">
                                            @if($ds_lop == null || count($ds_lop) <= 0)
                                                <option value="">--- Chọn lớp---</option>
                                            @else
                                                <option></option>
                                                @foreach($ds_lop as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{request('group_id') == $item->id ? 'selected': null}}>
                                                        {{ $item->group_name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 text-center">
                            <button type="submit" class="btn btn-primary btn-sm" id="btn-export-danh-sach-thi-eos">
                                <i class="fa fa-file-export"></i> Export danh sách thi EOS
                            </button>
                        <button type="submit" class="btn btn-primary btn-sm" id="btn-export-danh-sach-cam-thi">
                            <i class="fa fa-file-export"></i> Export danh sách cấm thi EOS
                        </button>
                        <button type="submit" class="btn btn-primary btn-sm" id="btn-export-danh-sach-thi-new">
                            <i class="fa fa-file-export"></i> Export danh sách thi EOS (New)
                        </button>
                        </div>
                    </div>
                </form>
            </form>
        </div>
    </div>

    <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label row" style="width: 100%">
                <h3 class="kt-portlet__head-title col">
                    Chi tiết
                </h3>
            </div>
        </div>
        <div class="kt-portlet__body">
            <div class="row">
                <div class="form-group col-4">
                    <label for="inputTerm">Kỳ</label>
                    <select name="term_id2" data-type="term_id2" id="term_id2" class="form-control">
                        <option value="-1">Tất cả các kỳ</option>
                        @foreach($terms as $k => $term)
                            <option value="{{$term->id}}" {{ $k == 0 ? 'selected' : ''}}>{{$term->term_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-4">
                    <label for="inputType"  data-toggle="kt-tooltip" title="" data-html="true"
                    data-original-title="<b>Lưu ý: </b>Giữ Ctrl và chọn các môn để chọn nhiều môn.">Môn <i class="fa fa-question-circle"></i></label>
                    
                    <select name="subject_codes" data-type="subject_codes" id="subject_codes" class="form-control">
                        <option value="-1">Tất cả môn</option>
                        {{-- @foreach($subject_codess as $value)
                            <option value="{{$value['key']}}">{{$value['name']}}</option>
                        @endforeach --}}
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="col-12 component_datatable">
                    <table class="table-bordered table-sm table" id="EOSTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tên lớp</th>
                                <th>Mã chuyển đổi</th>
                                <th>Mã Môn</th>
                                <th>Thời gian học</th>
                                <th>Số lượng sinh viên</th>
                                <th>Số lượng cấm thi</th>
                                <th>Tỉ lệ cấm thi</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="9" style="text-align: center">No data</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script type="application/javascript">
    $('#term_id').change(function () {
        $('#block_id').val('');
        $('#department_id').val('');
        $('#course_id').val('');
        $('#group_id').val('');
        this.closest('form').submit();
    });

    $('#block_id').change(function () {
        $('#course_id').val('');
        $('#group_id').val('');
        this.closest('form').submit();
    });

    $('#department_id').select2({
        placeholder: "--- Chọn bộ môn ---",
        allowClear: true,
    }).change(function () {
        $('#course_id').val('');
        $('#group_id').val('');
        this.closest('form').submit();
    });

    $('#course_id').select2({
        placeholder: "--- Chọn môn ---",
        allowClear: true,
    }).change(function () {
        $('#group_id').val('');
        this.closest('form').submit();
    });

    $('#group_id').select2({
        placeholder: "--- Tất cả ---",
        allowClear: true
    }).change(function () {
        this.closest('form').submit();
    });

    $('#btn-export-danh-sach-thi-eos').click(function (e) {
        e.preventDefault();

        let term_id = $('#term_id').val();
        let block_id = $('#block_id').val();
        let department_id = $('#department_id').val();
        let course_id = $('#course_id').val();
        let group_id = $('#group_id').val();

        if (department_id <= 0) {
            alert("Vui lòng chọn bộ môn cần ra danh sách giám thị!");
            return;
        }

        window.location.href = "{{ route('admin.eos.process_export_lich_thi_eos') }}?term_id=" + term_id + "&block_id=" + block_id + "&department_id=" + department_id + "&course_id=" + course_id + "&group_id=" + group_id;
        // window.location.href = "{{ route('admin.eos.process_export_lich_thi_eos') }}?term_id=" + term_id + "&course_id=" + course_id + "&group_id=" + group_id;
    });

    $('#btn-export-danh-sach-thi-eos').click(function (e) {
        e.preventDefault();

        let term_id = $('#term_id').val();
        let block_id = $('#block_id').val();
        let department_id = $('#department_id').val();
        let course_id = $('#course_id').val();
        let group_id = $('#group_id').val();

        if (course_id <= 0) {
            alert("Vui lòng chọn lớp môn cần in danh sách thi EOS!");
            return;
        }

        // window.location.href = "{{ route('admin.eos.process_export_danh_sach_sinh_vien_eos') }}?term_id=" + term_id + "&course_id=" + course_id + "&group_id=" + group_id;
        window.location.href = "{{ route('admin.eos.process_export_danh_sach_sinh_vien_eos') }}?term_id=" + term_id + "&block_id=" + block_id + "&department_id=" + department_id + "&course_id=" + course_id + "&group_id=" + group_id;
    });

    $('#btn-export-danh-sach-cam-thi').click(function (e) {
        e.preventDefault();

        let term_id = $('#term_id').val();
        let block_id = $('#block_id').val();
        let department_id = $('#department_id').val();
        let course_id = $('#course_id').val();
        let group_id = $('#group_id').val();

        if (course_id <= 0 && group_id <= 0) {
            alert("Vui lòng chọn môn hoặc lớp môn cần in danh sách thi!");
            return;
        }

        window.location.href = "{{ route('admin.eos.export_danh_sach_thi_new') }}?cam_thi=1&term_id=" + term_id + "&block_id=" + block_id + "&department_id=" + department_id + "&course_id=" + course_id + "&group_id=" + group_id;
    });

    $('#btn-export-danh-sach-thi-new').click(function (e) {
        e.preventDefault();

        let term_id = $('#term_id').val();
        let block_id = $('#block_id').val();
        let department_id = $('#department_id').val();
        let course_id = $('#course_id').val();
        let group_id = $('#group_id').val();

        if (course_id <= 0 && group_id <= 0) {
            alert("Vui lòng chọn môn hoặc lớp môn cần in danh sách thi!");
            return;
        }

        window.location.href = "{{ route('admin.eos.export_danh_sach_thi_new') }}?term_id=" + term_id + "&block_id=" + block_id + "&department_id=" + department_id + "&course_id=" + course_id + "&group_id=" + group_id;
    });


    // dev code 
    var term_id2 = $('#term_id2').val();
    var dataFilter = {
        subjectCode : '',
    };

    // select 2 với mã mỗn
    $('#subject_codes').select2({
        'placeholder': 'Chọn môn học',
        'width': '100%',
        ajax: {
            url: '{{route("admin.data.subject.get_course_ajax")}}',
            dataType: 'json',
            delay: 350,
            data: function (params) {
                let termCheck = $('#term_id2').val();
                if (params.term == null || params.term == '') {
                    return {
                        term_id: termCheck,
                        subject_type: "Online"
                    };
                }
                return {
                    key_word: params.term, // search term
                    term_id: termCheck,
                    subject_type: "Online"
                };
            },
            processResults: function (data) {
                let _res = [];
                data.forEach((v, k) => {
                    _res.push({id: v.subject_code, text: `${v.subject_name} - ${v.subject_code}`})
                });

                return {results: _res};
            }
        },
    });

    // Thay đổi Kỳ
    $('#term_id2').change(function() { 
        term_id2 = $(this).val();
        table.ajax.reload();
    });

    // Thay đổi mã môn
    $('#subject_codes').change(function() {
        dataFilter.subjectCodes = $(this).val();
        // console.log(1, dataFilter.subjectCodes);
        table.ajax.reload();
    });

    const table = $("#EOSTable").DataTable({
        processing: true,
        serverSide: true,
        searchDelay: 150,
        ajax: {
            type: 'GET',
            url: '{{ route('admin.eos.datatable') }}',
            data: (data) => {
                data.term_id = term_id2;
                data.subject_code = dataFilter.subjectCodes;
            }
        },
        order: [[ 0, "desc" ]],
        lengthMenu: [ 10, 20, 50, 75, 100 ],
        pageLength: 10,
        language: {
            info : 'Hiển thị _START_ tới _END_ của _TOTAL_ dữ liệu',
            infoFiltered: '',
            infoPostFix: '',
            emptyTable: 'Không có dữ liệu',
            zeroRecords: 'Không có dữ liệu',
            lengthMenu: "_MENU_",
            search: "_INPUT_",
            searchPlaceholder: "Tìm kiếm",
            processing: "<div class='blockUI blockMsg blockElement' style='text-align: center; color: rgb(0, 0, 0); border: 0px; cursor: wait; height: 100%;'><div class='blockui' style='-webkit-box-shadow: none'><span>Đang tải dữ liệu...</span><span><div class='kt-spinner kt-spinner--v2 kt-spinner--success '></div></span></div></div>"
        },
        columns: [
            {data: 'group_id', orderable: false},
            {data: 'group_name', orderable: false},
            {data: 'skill_code', orderable: false},
            {data: 'psubject_code', orderable: false},
            {data: 'group_time', orderable: false},
            {data: 'number_student', orderable: true},
            {data: 'number_student_fail', orderable: true},
            {data: 'rotio_fail', orderable: false},
            {data: 'action', orderable: false},
        ]
    });

    // đồng bộ cho 1 group trong bảng
    $('table#EOSTable').on('click', '.btn-sync-group', function () {
        let groupId = $(this).attr('data-id');
        
        $.ajax({
            dataType: 'json',
            type: 'GET',
            url: '{{ route('admin.eos.syncGraduateEos') }}',
            data: {
                "_token": "{{ csrf_token() }}",
                "group_id": groupId,
            },
            beforeSend: function(){
                KTApp.block('.component_datatable', {
                    overlayColor: '#000000',
                    type: 'v2',
                    state: 'success',
                    message: 'Đang đồng bộ dữ liệu...'
                });
            },
            success: function ( data ) {
                KTApp.unblock('.component_datatable');
                alert(data.message);
                table.ajax.reload();
            }, 
            error: function ( data ) {
                KTApp.unblock('.component_datatable');
                alert(data.responseJSON.message);
                // console.log(2, data);
            }
        });
    });
</script>
@endsection
