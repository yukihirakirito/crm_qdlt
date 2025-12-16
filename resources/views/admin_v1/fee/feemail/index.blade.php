@extends('layouts.admin_v1.main')
@section('title', 'Quản lý gửi mail')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Chi tiết
                    </h3>
                </div>
                <div class="kt-portlet__head-toolbar">
                    <div class="kt-portlet__head-actions">
                        {{-- <a href="{{route('admin.dropout.list')}}" class="btn btn-primary btn-pill btn-sm">
                            Danh sách quyết định
                        </a> --}}
                    </div>
                </div>
            </div>
            <div class="kt-portlet__body component_datatable">
                @if(session('reports'))
                    @foreach(session('reports') as $report)
                        @if($report['status'] === 'create')
                            <p class="text-success bg-dark">{!! $report['msg'] !!}</p>
                        @elseif($report['status'] === true)
                            <p class="text-success">{!! $report['msg'] !!}</p>
                        @elseif($report['status'] === false)
                            <p class="text-danger">{!! $report['msg'] !!}</p>
                        @else
                            <p class="text-danger">{!! $report['msg'] !!}</p>
                        @endif
                    @endforeach
                @endif
                <div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="inputTerm">Kỳ</label>
                            <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                                {{-- <option value="-1">Tất cả các kỳ</option> --}}
                                @foreach($terms as $term)
                                    <option value="{{$term->id}}" >{{$term->term_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- <div class="form-group col-md-4">
                            <label for="inputTerm">Ngành</label>
                            <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                                <option value="-1">Tất cả các kỳ</option>
                                @foreach($terms as $term)
                                    <option value="{{$term->id}}" >{{$term->term_name}}</option>
                                @endforeach
                            </select>
                        </div> --}}
                        <div class="form-group col-md-4">
                            <label for="inputTerm">Trạng thái hoàn thành phí</label>
                            <select name="status_fee" data-type="status_fee" id="status_fee" class="form-control">
                                <option value="-1">Cả hai trạng thái</option>
                                <option value="1">Đã hoàn thành</option>
                                <option value="0">Chưa hoàn thành</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <div>
                                <button type="submit" class="btn btn-primary update-mail-fee" >
                                    Cập nhập dữ liệu dự thu
                                </button>
                            </div>
                        </div>
                        <div class="form-group col-md-12">
                            <div>
                                <button type="submit" class="btn btn-primary create-mail-by-term" >
                                    Khởi tạo dữ liệu gửi email Học phí dự thu.
                                </button>
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                                    Email Test - Check nội dung thông báo
                                </button>
                            </div>
                        </div>
                        <div class="form-group col-md-12">
                            <div>
                                <button type="submit" class="btn btn-primary send-mail-all" data-html="true" data-original-title='<b>Lưu ý: </b>Đối với sinh viên đã hoàn thành phí mail sẽ không được gửi đi, Nếu muốn gửi thì lọc sinh viên và bấm "Gửi Mail".' data-toggle="kt-tooltip">
                                    Gửi email cho toàn bộ sv( Chỉ gửi cho sv có trạng thái chưa hoàn thành) <i class="fa fa-exclamation-circle"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-group col-md-12">
                            <div>
                                <button type="submit" class="btn btn-primary sync-fee-mail" data-html="true" data-original-title='<b>Lưu ý: </b>Nút đồng bộ lại sẽ tính toán lại số tiền dự thu với số tiền của sinh viên trong ví học phí đối với sinh viên chưa hoàn thành phí.' data-toggle="kt-tooltip">
                                    Cập nhật trạng thái hoàn thành Học phí( HC phải chạy gạch nợ trước) 
                                </button>
                            </div>
                        </div>
                        {{-- <div class="form-group col-md-12">
                            <div>
                                <button type="submit" class="btn btn-primary procees-english-fee">
                                    Xử lý dư nợ tiếng anh (Hồi và tính toán lại phí tiếng anh cho sinh viên) 
                                </button>
                            </div>
                        </div> --}}
                        <div class="form-group col-md-12">
                            <div>
                                <button type="button" class="btn btn-primary btn-get-file2">
                                    Xuất DSSV Hoàn thành/Chưa hoàn thành Học phí
                                </button>
                                <button type="button" class="btn btn-primary btn-get-file3">
                                    Xuất danh sách xử lý phí tiếng anh
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile component_datatable">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label row" style="width: 100%">
                    <h3 class="kt-portlet__head-title col">
                        Nội dung
                    </h3>
                    <div class="float-right img-svg-custom">
                        <button
                            type="button"
                            class="btn btn-outline-primary"
                            data-toggle="modal"
                            data-target="#filterModal"
                            title="lọc dữ liệu">
                            <span style="background-image: url({{ asset('images/Filter.svg') }})"></span>
                        </button>
                        <button
                            type="button"
                            class="btn btn-outline-primary"
                            data-toggle="modal"
                            data-target="#UploadModal"
                            title="Cập nhập dữ liệu">
                            <span style="background-image: url({{ asset('images/upload.svg') }})"></span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="kt-portlet__body component_datatable">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Mã sinh viên</th>
                            <th>Loại sinh viên</th>
                            <th>Trạng thái Trong Mail</th>
                            <th>Ngành</th>
                            <th>Kỳ thu phí</th>
                            <th>kỳ thứ</th>
                            {{-- <th>Ví học phí</th> --}}
                            <th>Học phí kỳ</th>
                            {{-- <th>Phí sách</th> --}}
                            <th>Phí tiếng anh</th>
                            <th>Phí dự thu</th>
                            <th>Level Tiếng anh cuối</th>
                            {{-- <th>Loại sinh viên</th> --}}
                            <th>Trạng thái hoàn thành</th>
                            <th>Chốt dữ liệu</th>
                            {{-- <th>Hành động</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body row">
                <div class="form-group col-md-6">
                    <label for="list_user">Cán bộ nhân</label>
                    <select name="list_user" multiple data-type="list_user" id="list_user" class="form-control">
                        <option value="-1">Vui lòng chọn tài khoản</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="list_student">Sinh viên</label>
                    <select name="list_student" multiple data-type="list_student" id="list_student" class="form-control">
                        <option value="-1">Vui lòng chọn tài khoản</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary send-mail-test">Gửi mail</button>
            </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="filterModal" tabindex="-1" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class=" modal-lg modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Lọc</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="type_student">Loại sinh viên</label>
                                <select name="type_student" data-type="type_student" id="type_student" class="form-control">
                                    <option value="-1">Tất cả các loại</option>
                                    @foreach($type_student as $key => $value)
                                        <option value="{{$key}}" >{{$value}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="brand_code">Ngành</label>
                                <select name="brand_code" data-type="brand_code" id="brand_code" class="form-control">
                                    <option value="-1">Tất cả các Ngành</option>
                                    @foreach($list_brand as $value)
                                        <option value="{{$value->code}}" >{{$value->code . ' - ' . $value->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        {{-- <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="block_id">Level Tiếng anh</label>
                                <select name="block_id" data-type="block_id" id="block_id" class="form-control">
                                    <option value="-1">Vui lòng chọn Học phần</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="status_feedback">Vượt kỳ</label>
                                <select name="status_feedback" data-type="status_feedback" id="status_feedback" class="form-control">
                                    <option value="-1">cả 2 trạng thái</option>
                                    <option value="1">Mở</option>
                                    <option value="0">Đóng</option>
                                </select>
                            </div>
                        </div> --}}
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="UploadModal" tabindex="-1" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class=" modal-lg modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Cập nhập danh sách</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.fee.feemail.upload_feemail') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="term_id2">Kỳ học</label>
                                    <select name="term_id" data-type="term_id2" id="term_id2" class="form-control">
                                        @foreach($terms as $term)
                                            @if ($term->is_locked == 0)
                                                <option value="{{$term->id}}" >{{$term->term_name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="">Cập nhập danh sách sinh viên</label><span class="kt-font-danger">*</span>
                                    <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv">
                                    <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<a href="{{asset('/example/import/template_add_fee_semester_student.xlsx')}}" class="kt-link kt-font-danger"><small>Nhấn vào đây để tải xuống file mẫu</small></a>
                                </div>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" class="btn btn-primary " value="Cập nhập">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
    <script>
        const currentUserMail = '{{ auth()->user()->user_email }}';

        $('#term_id2, #term_id, #type_student, #brand_code, #status_fee').select2({
            'placeholder': 'Chọn loại quyết định',
            'width': '100%',
        });

        $('#list_user').select2({
            'placeholder': 'Chọn sinh viên',
            'width': '100%',
            ajax: {
                url: '{{route("api.v1.user.get_data_by_option")}}',
                dataType: 'json',
                delay: 450,
                data: function (params) {
                    // if (params.term == null || params.term == '') return false;
                    return {
                        key_word: params.term, 
                        limit: 20,
                        not_student: true
                    };
                },
                processResults: function (data, params) {
                    let _res = [];
                    if (typeof params.term == 'undefined' || params.term == '') {
                        _res = [{id: -1, text: 'Chọn tất cả'}];
                    }

                    data.data.forEach((v, k) => {
                        _res.push({id: v.user_login, text: `${v.user_login} - ${v.full_name}`})
                    });

                    return {results: _res};
                }
            },
        });

        $('#list_student').select2({
            'placeholder': 'Chọn sinh viên',
            'width': '100%',
            ajax: {
                url: '{{route("api.v1.user.get_data_by_option")}}',
                dataType: 'json',
                delay: 450,
                data: function (params) {
                    // if (params.term == null || params.term == '') return false;
                    return {
                        key_word: params.term, 
                        limit: 20,
                        not_student: false
                    };
                },
                processResults: function (data, params) {
                    let _res = [];
                    if (typeof params.term == 'undefined' || params.term == '') {
                        _res = [{id: -1, text: 'Chọn tất cả'}];
                    }

                    data.data.forEach((v, k) => {
                        _res.push({id: v.user_login, text: `${v.user_login} - ${v.full_name}`})
                    });

                    return {results: _res};
                }
            },
        });


        /**
        * DataTable handle
        * @file config/index
        */
        $(function () {
            var term_id = $('#term_id').val();
            var status_fee = '';
            var type_student = '-1';
            var brand_code = '-1';
            // var status_fee = '';
            // var status_fee = '';

            var table = $("#example").DataTable({
                processing: true,
                serverSide: true,
                searchDelay: 150,
                ajax: {
                    type: 'GET',
                    url: '{{route('admin.fee.feemail.datatable')}}',
                    data: (data) => {
                        data.term_id = term_id;
                        data.status_fee = status_fee;
                        data.type_student = type_student;
                        data.brand_code = brand_code;
                    }
                },
                language: {
                    info : 'Hiển thị  <b>_START_</b>  tới  <b>_END_</b>  của  <b>_TOTAL_</b>',
                    infoFiltered: '',
                    infoPostFix: '',
                    emptyTable: 'Không có dữ liệu',
                    zeroRecords: 'Không có dữ liệu',
                    lengthMenu: "_MENU_",
                    search: "_INPUT_",
                    searchPlaceholder: "Search",
                    processing: "<div class='blockUI blockMsg blockElement' style='text-align: center; color: rgb(0, 0, 0); border: 0px; cursor: wait; height: 100%;'><div class='blockui' style='-webkit-box-shadow: none'><span>Đang tải dữ liệu...</span><span><div class='kt-spinner kt-spinner--v2 kt-spinner--success '></div></span></div></div>"
                },
                lengthMenu: [ 10, 20, 50, 100 ],
                order: [[ 0, "desc" ]],
                pageLength: 10,
                columns: [
                    {data: "id", orderable: true},
                    {data: "user_code", orderable: false},
                    {data: "type_student", orderable: true},
                    {data: "study_status", orderable: true},
                    {data: "brand_code", orderable: false, searchable: false},
                    {data: "term_name", orderable: false, searchable: false},
                    {data: "ki_thu", orderable: true},
                    // {data: "study_wallet", orderable: true},
                    {data: "hoc_ky", orderable: true},
                    // {data: "tien_sach", orderable: true},
                    {data: "tieng_anh", orderable: true},
                    {data: "amount", orderable: true},
                    {data: "english_level", orderable: false},
                    {data: "status_fee", orderable: false},
                    {data: "is_locked", orderable: false},
                    // {data: "action", orderable: false, searchable: false},
                ]
            });

            // Event when user click to tab filter
            $('#term_id').change(function() {
                term_id = $(this).val();
                console.log(term_id);
                table.ajax.reload();
            });

            $('#type_student').change(function() {
                type_student = $(this).val();
                table.ajax.reload();
            });

            $('#brand_code').change(function() {
                brand_code = $(this).val();
                table.ajax.reload();
            });

            

            // $('#term_id').change(function() {
            //     term_id = $(this).val();
            //     console.log(term_id);
                // table.ajax.reload();
            // });

            $('#status_fee').change(function() {
                status_fee = $(this).val();
                console.log(status_fee);
                table.ajax.reload();
            });

            $('.update-mail-fee').click(function (e) { 
                e.preventDefault();
                // console.log(11);
                let _term_id = $('#term_id').val();
                $.ajax({
                    dataType: 'json',
                    type: 'POST',
                    url: '{{route('admin.fee.feemail.update')}}',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "term_id": _term_id
                    },
                    beforeSend: function(){
                        $('.update-mail-fee').addClass('disabled').prop('disabled', true).text('Đang tiến hành cập nhập.... ');
                    },
                    success: function ( data ) {
                        alert("Cập nhập lại mail phí thành công");
                        $('.update-mail-fee').removeClass('disabled').prop('disabled', false).text('Cập nhập dữ liệu dự thu');
                        table.ajax.reload();
                    }, 
                    error: function ( data ) {
                        alert(data.responseJSON.message);
                        $('.update-mail-fee').removeClass('disabled').prop('disabled', false).text('Cập nhập dữ liệu dự thu');
                    }
                });
            });

            $('.create-mail-by-term').click(function (e) { 
                e.preventDefault();
                console.log(11);
                let _term_id = $('#term_id').val();
                $.ajax({
                    dataType: 'json',
                    type: 'POST',
                    url: '{{route('admin.fee.feemail.create')}}',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "term_id": _term_id
                    },
                    success: function ( data ) {
                        console.log(1, data);
                        table.ajax.reload();
                    }, 
                    error: function ( data ) {
                        alert(data.responseJSON.message);
                        console.log(2, data);
                    }
                });
            });

            
            let _url2 = `{{route('admin.fee.feemail.export')}}?`;
            let _url3 = `{{route('admin.fee.feemail.exportEnglishFee')}}?`;
            $('.btn-get-file2').click(function (e) { 
                e.preventDefault();
                let _termId = $('#term_id').val();
                if (_termId == null || _termId == -1) {
                    alert("Bạn phải chọn kỳ");
                    return;
                }
                
                window.open(_url2 + `&term_id=${_termId}`, '_blank').focus();
            });
            
            $('.btn-get-file3').click(function (e) { 
                e.preventDefault();
                let _termId = $('#term_id').val();
                if (_termId == null || _termId == -1) {
                    alert("Bạn phải chọn kỳ");
                    return;
                }
                
                window.open(_url3 + `&term_id=${_termId}`, '_blank').focus();
            });

            $('.sync-fee-mail').click(function (e) { 
                e.preventDefault();
                let _termId = $('#term_id').val();
                if (_termId == null || _termId == -1) {
                    alert("Bạn phải chọn kỳ");
                    return;
                }

                $.ajax({
                    dataType: 'json',
                    type: 'POST',
                    url: '{{route('admin.fee.feemail.sync_fee_mail')}}',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "term_id": _termId,
                    },
                    beforeSend: function(){
                        KTApp.block('.component_datatable', {
                            overlayColor: '#000000',
                            type: 'v2',
                            state: 'success',
                            message: 'Đang Xử lý dữ liệu (Quá trình đồng bộ có thể diễn ra lâu, vui lòng không tải lại trang) ...'
                        });
                    },
                    success: function ( data ) {
                        // console.log(1, data);
                        KTApp.unblock('.component_datatable');
                        alert(data.message);
                        table.ajax.reload();
                    }, 
                    error: function ( data ) {
                        KTApp.unblock('.component_datatable');
                        alert(data.responseJSON.message);
                        console.log(2, data);
                    }
                });
            });

            $('.send-mail-all').click(function (e) { 
                e.preventDefault();
                let _termId = $('#term_id').val();
                if (_termId == null || _termId == -1) {
                    alert("Bạn phải chọn kỳ");
                    return;
                }

                // let emailCf = Procmt('Nhập địa chỉ mail của bạn').trim();
                // if (emailCf == null || emailCf == '') {
                //     alert("Xin hãy nhập mail!");
                //     return;
                // } else if (emailCf != $currentUserMail) {
                //     alert("Mail không đúng vui lòng nhập lại!");
                //     return;
                // }


                if (!confirm("Bạn có chắc chắn muốn gửi mail!")) {
                    return;
                }

                if (!confirm("Bạn có chắc chắn muốn gửi mail! (2)")) {
                    return;
                }

                if (!confirm("Bạn có chắc chắn muốn gửi mail! (3)")) {
                    return;
                }

                $.ajax({
                    dataType: 'json',
                    type: 'POST',
                    url: '{{route('admin.fee.feemail.send_mail')}}',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "term_id": _termId,
                    },
                    beforeSend: function(){
                        KTApp.block('.component_datatable', {
                            overlayColor: '#000000',
                            type: 'v2',
                            state: 'success',
                            message: 'Đang Xử lý dữ liệu (Quá trình tạo gửi mail có thể diễn ra lâu, vui lòng không tải lại trang) ...'
                        });
                    },
                    success: function ( data ) {
                        KTApp.unblock('.component_datatable');
                        console.log(1, data);
                        alert(data.message);
                        // table.ajax.reload();
                    }, 
                    error: function ( data ) {
                        KTApp.unblock('.component_datatable');
                        alert(data.responseJSON.message);
                        console.log(2, data);
                    }
                });
            });

            $('.send-mail-test').click(function (e) { 
                e.preventDefault();
                let _termId = $('#term_id').val();
                let _list_user = $('#list_user').val();
                let _list_student = $('#list_student').val();
                if (_termId == null || _termId == -1) {
                    alert("Bạn phải chọn kỳ");
                    return;
                }

                $.ajax({
                    dataType: 'json',
                    type: 'POST',
                    url: '{{route('admin.fee.feemail.send_mail_test')}}',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "term_id": _termId,
                        "list_user": _list_user,
                        "list_student": _list_student
                    },
                    success: function ( data ) {
                        console.log(1, data);
                        alert(data.message);
                        // table.ajax.reload();
                    }, 
                    error: function ( data ) {
                        alert(data.responseJSON.message);
                        console.log(2, data);
                    }
                });
            });

            $('table#example').on('click','.send-mail-by-id', function () {
                let idSend = $(this).attr('data-id');
                let _check_action = confirm("Bạn chắc chắn muốn gửi lại mail cho sinh viên");
                if (_check_action == true) {
                    $.ajax({
                        dataType: 'json',
                        type: 'POST',
                        url: '{{route('admin.fee.feemail.send_mail_id')}}',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": idSend,
                        },
                        success: function ( data ) {
                            alert(data.message);
                        }, 
                        error: function ( data ) {
                            alert(data.responseJSON.message);
                        }
                    });
                }
            });


            // Xử lý phí tiếng anh
            $('.procees-english-fee').click(function(e) {
                e.preventDefault();
                console.log(currentUserMail);
                let _termId = $('#term_id').val();
                if (_termId == null || _termId == -1) {
                    alert("Bạn phải chọn kỳ");
                    return;
                }

                if (!confirm("Bạn có chắc chắn xử lý phí tiếng anh!")) {
                    return;
                }

                if (!confirm("(Nhắc lại) Bạn có chắc chắn xử lý phí tiếng anh!")) {
                    return;
                }

                // $.ajax({
                //     dataType: 'json',
                //     type: 'POST',
                //     url: '{{route('admin.fee.feemail.send_mail')}}',
                //     data: {
                //         "_token": "{{ csrf_token() }}",
                //         "term_id": _termId,
                //     },
                //     success: function ( data ) {
                //         console.log(1, data);
                //         alert(data.message);
                //         // table.ajax.reload();
                //     }, 
                //     error: function ( data ) {
                //         alert(data.responseJSON.message);
                //         console.log(2, data);
                //     }
                // });
            })
            // loadSelect2();

        });
    </script>
@endsection
@section('css')
    <style>
        .form-inline {
            display: block !important;
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            justify-content: normal;
        }

        .dataTables_wrapper .dataTables_filter label {
            justify-content: right;
        }

        .dataTables_paginate .paginate_button { 
            padding: 5px;
        }

        .dataTables_paginate .paginate_button.active a { 
            font-weight: 900;
            font-size: 15px;
            line-height: 15px;
        }

        .select2.select2-container.select2-container--default.select2-container--below {
            width: 100% !important;
        }

        .custom-switch.custom-switch-sm .custom-control-label {
            padding-left: 1rem;
            padding-bottom: 1rem;
        }

        .custom-switch.custom-switch-sm .custom-control-label::before {
            height: 1rem;
            width: calc(1rem + 0.75rem);
            border-radius: 2rem;
        }

        .custom-switch.custom-switch-sm .custom-control-label::after {
            width: calc(1rem - 4px);
            height: calc(1rem - 4px);
            border-radius: calc(1rem - (1rem / 2));
        }

        .custom-switch.custom-switch-sm .custom-control-input:checked ~ .custom-control-label::after {
            transform: translateX(calc(1rem - 0.25rem));
        }

        /* for md */

        .custom-switch.custom-switch-md .custom-control-label {
            padding-left: 2rem;
            padding-bottom: 1.5rem;
        }

        .custom-switch.custom-switch-md .custom-control-label::before {
            height: 1.5rem;
            width: calc(2rem + 0.75rem);
            border-radius: 3rem;
        }

        .custom-switch.custom-switch-md .custom-control-label::after {
            width: calc(1.5rem - 4px);
            height: calc(1.5rem - 4px);
            border-radius: calc(2rem - (1.5rem / 2));
        }

        .custom-switch.custom-switch-md .custom-control-input:checked ~ .custom-control-label::after {
            transform: translateX(calc(1.5rem - 0.25rem));
        }

        /* for lg */

        .custom-switch.custom-switch-lg .custom-control-label {
            padding-left: 3rem;
            padding-bottom: 2rem;
        }

        .custom-switch.custom-switch-lg .custom-control-label::before {
            height: 2rem;
            width: calc(3rem + 0.75rem);
            border-radius: 4rem;
        }

        .custom-switch.custom-switch-lg .custom-control-label::after {
            width: calc(2rem - 4px);
            height: calc(2rem - 4px);
            border-radius: calc(3rem - (2rem / 2));
        }

        .custom-switch.custom-switch-lg .custom-control-input:checked ~ .custom-control-label::after {
            transform: translateX(calc(2rem - 0.25rem));
        }

        /* for xl */

        .custom-switch.custom-switch-xl .custom-control-label {
            padding-left: 4rem;
            padding-bottom: 2.5rem;
        }

        .custom-switch.custom-switch-xl .custom-control-label::before {
            height: 2.5rem;
            width: calc(4rem + 0.75rem);
            border-radius: 5rem;
        }

        .custom-switch.custom-switch-xl .custom-control-label::after {
            width: calc(2.5rem - 4px);
            height: calc(2.5rem - 4px);
            border-radius: calc(4rem - (2.5rem / 2));
        }

        .custom-switch.custom-switch-xl .custom-control-input:checked ~ .custom-control-label::after {
            transform: translateX(calc(2.5rem - 0.25rem));
        }



        .custom-control-input:focus~.custom-control-label::before {
            border-color: #5ecd77 !important;
            box-shadow: 0 0 0 0.2rem rgb(100, 255, 45, 0.25) !important;
        }

        .custom-control-input:checked~.custom-control-label::before {
            border-color: #5ecd77 !important;
            background-color: #5ecd77 !important;
        }

        .custom-control-input:active~.custom-control-label::before {
            background-color: #5ecd77 !important;
            border-color: #5ecd77 !important;
        }

        .custom-control-input:focus:not(:checked)~.custom-control-label::before {
            border-color: #d5d5d5dd !important;
            box-shadow: 0 0 0 0.2rem rgb(182, 195, 182, 0.25) !important;
        }

        .custom-control-input-green:not(:disabled):active~.custom-control-label::before {
            background-color: #5ecd77 !important;
            border-color: #5ecd77 !important;
        }

        .modal-lg2{
            max-width: 1200px !important;
        }
        #setPlanFeedback .modal-lg,
        #filterModal .modal-lg,
        #UploadModal .modal-lg{
            max-width: 1200px !important;
        }

        .img-svg-custom span{
            filter: invert(66%) sepia(51%) saturate(2878%) hue-rotate(197deg) brightness(104%) contrast(97%);
            display: block;
            min-width: 20px;
            min-height: 20px;
            background-repeat: no-repeat;
            background-position: center;
        }
        .img-svg-custom button:hover > span{
            filter: brightness(0) invert(1);
        }
        
        #filterModal .noUi-pips-horizontal,
        #UploadModal .noUi-pips-horizontal{
            height: auto;
        }
        
    </style>
@endsection