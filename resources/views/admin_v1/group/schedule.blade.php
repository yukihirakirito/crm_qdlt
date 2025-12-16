@extends('layouts.admin_v1.main')
@section('title', 'Quản lý lớp học')
@section('content')
    @php
        $listStatus = [
            0 => 'danger',
            1 => 'primary',
            2 => 'danger',
            // 2 => 'warning'
];
    @endphp
    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label w-100">
                        <div class="row w-100">
                            <div class="col-6">
                                <h4 class="text-center"><b>Đổi lịch</b></h4>
                            </div>
                            <div class="col-6">
                                <h4 class="text-center"><b>Hậu kiểm</b></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body component_datatable">
                    <div class="row">
                        <div class="col-6" style="border-right: 1px solid #ccc;">
                            <input type="hidden" name="id" value="">
                            <div class="form-group">
                                <label for="term_id">Kỳ học</label>
                                <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                                    @foreach($terms ?? [] as $k => $term)
                                        <option value="{{$term->id}}" {{ $k == 0 ? 'selected' : ''}}>
                                            {{$term->term_name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="subject">Môn học</label>
                                <select name="subject" data-type="subject" id="subject" class="form-control">
                                    <option value="-1">Vui lòng chọn môn học</option>
                                    @foreach($subjects ?? [] as $k => $subject)
                                        <option value="{{$subject->subject_code}}" {{ $k == 0 ? 'selected' : ''}}>{{$subject->subject_code}} - {{$subject->subject_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="student_code1">Mã sinh viên 1</label>
                                <input type="text" name="student_code1" id="student_code1" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="student_code2">Mã sinh viên 2</label>
                                <input type="text" name="student_code2" id="student_code2" class="form-control">
                            </div>
                        </div>
                        <div class="col-6">
                            <table class="table table-alert">
                                <thead>
                                    <tr>
                                        <th style="width:20%">Mã sinh viên</th>
                                        <th style="width:20%">Lớp ban đầu</th>
                                        <th style="width:20%">Lớp chuyển tới</th>
                                        <th style="width:40%">Mô tả</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr id="student_code1">
                                        <td class="user_code" style="width:20%">--</td>
                                        <td class="group_origin" style="width:20%">--</td>
                                        <td class="group_swap" style="width:20%">--</td>
                                        <td class="error_log" style="width:40%">--</td>
                                    </tr>
                                    <tr id="student_code2">
                                        <td class="user_code" style="width:20%">--</td>
                                        <td class="group_origin" style="width:20%">--</td>
                                        <td class="group_swap" style="width:20%">--</td>
                                        <td class="error_log" style="width:40%">--</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-6">
                            <button type="submit" class="btn btn-primary btn-checkswap">Kiểm tra</button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-success btn-swap float-right" style="display: none;">Đổi lịch</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        var dataFilter = {
            author: null,
            subject_code: null,
            relation_login: null
        };
        var checkSwap = false;
        var dataSwap = {
            term_id : null,
            student1 : {
                user_code : null,
                user_login : null,
                current_group : null,
            },
            student2 : {
                user_code : null,
                user_login : null,
                current_group : null,
            }
        };

        var dataMoveGroup = {
            user_code: null,
            user_login: null,
            current_group: null,
            group_move: null,
        }
        
        $('#subject, #subject2').select2();

        // kiểm tra đổi chéo giữa 2 sinh viên
        $('.btn-checkswap').click(function() {
            let subjectCode = $('#subject').val();
            let studentCode1 = $('#student_code1').val();
            let studentCode2 = $('#student_code2').val();
            if (typeof subjectCode == 'undefined' || subjectCode == '') {
                alert("Thông môn không được bỏ trống");
                return;
            }

            if (typeof studentCode1 == 'undefined' || studentCode1 == '') {
                alert("Thông tin sinh viên 1 không được bỏ trống");
                return;
            }

            if (typeof studentCode2 == 'undefined' || studentCode2 == '') {
                alert("Thông tin sinh viên 2 không được bỏ trống");
                return;
            }

            $.ajax({
                dataType: 'json',
                type: 'GET',
                url: '{{route('admin.group.check_swap_group')}}',
                data: {
                    _token: "{{ csrf_token() }}",
                    term_id: $('#term_id').val(),
                    subject_code: subjectCode,
                    student_code1: studentCode1,
                    student_code2: studentCode2,
                },
                beforeSend: function(){
                    $('.btn-swap').hide();
                    $('.table-alert tbody tr').attr('class', '');
                    $('.table-alert tbody #student_code1 .user_code').text(studentCode1);
                    $('.table-alert tbody #student_code1 .error_log').text('');
                    $('.table-alert tbody #student_code1 .group_origin').html('');
                    $('.table-alert tbody #student_code1 .group_swap').html('');

                    $('.table-alert tbody #student_code2 .user_code').text(studentCode2);
                    $('.table-alert tbody #student_code2 .error_log').text('');
                    $('.table-alert tbody #student_code2 .group_origin').html('');
                    $('.table-alert tbody #student_code2 .group_swap').html('');
                    checkSwap = false;
                    dataSwap = {
                        term_id : null,
                        student1 : {
                            user_code : null,
                            user_login : null,
                            current_group : null,
                        },
                        student2 : {
                            user_code : null,
                            user_login : null,
                            current_group : null,
                        }
                    };
                    
                    KTApp.block('.component_datatable', {
                        overlayColor: '#000000',
                        type: 'v2',
                        state: 'success',
                        message: 'Đang Xử lý dữ liệu...'
                    });
                },
                success: function ( response ) {
                    $('.btn-swap').show();
                    KTApp.unblock('.component_datatable');
                    let dataSet = response.data;
                    checkSwap = true;

                    $('.table-alert tbody #student_code1').attr('class', 'alert-success');
                    $('.table-alert tbody #student_code2').attr('class', 'alert-success');

                    $('.table-alert tbody #student_code1 .user_code').text(dataSet['student1'].student_code);
                    $('.table-alert tbody #student_code1 .group_origin').html(dataSet['student1'].group_origin);
                    $('.table-alert tbody #student_code1 .group_swap').html(dataSet['student1'].group_swap);
                    $('.table-alert tbody #student_code1 .error_log').html(dataSet['student1'].msg);

                    $('.table-alert tbody #student_code2 .user_code').text(dataSet['student2'].student_code);
                    $('.table-alert tbody #student_code2 .group_origin').html(dataSet['student2'].group_origin);
                    $('.table-alert tbody #student_code2 .group_swap').html(dataSet['student2'].group_swap);
                    $('.table-alert tbody #student_code2 .error_log').html(dataSet['student2'].msg);
                    // khởi tạo giá trị đổi lớp
                    dataSwap = {
                        term_id : $('#term_id').val(),
                        student1 : {
                            user_code : dataSet['student1'].student_code,
                            user_login : dataSet['student1'].student_login,
                            current_group : dataSet['student1'].current_group,
                        },
                        student2 : {
                            user_code : dataSet['student2'].student_code,
                            user_login : dataSet['student2'].student_login,
                            current_group : dataSet['student2'].current_group,
                        }
                    };
                }, 
                error: function ( response ) {
                    KTApp.unblock('.component_datatable');
                    let dataSet = response.responseJSON.data;
                    if (typeof dataSet == 'undefined') {
                        alert(response.responseJSON.message);
                        return;
                    }

                    if (dataSet['student1'].status == true) {
                        $('.table-alert tbody #student_code1').attr('class', 'alert-success');
                    } else {
                        $('.table-alert tbody #student_code1').attr('class', 'alert-danger');
                    }

                    if (dataSet['student2'].status == true) {
                        $('.table-alert tbody #student_code2').attr('class', 'alert-success');
                    } else {
                        $('.table-alert tbody #student_code2').attr('class', 'alert-danger');
                    }

                    $('.table-alert tbody #student_code1 .user_code').text(dataSet['student1'].student_code);
                    $('.table-alert tbody #student_code1 .group_origin').html(dataSet['student1'].group_origin);
                    $('.table-alert tbody #student_code1 .group_swap').html(dataSet['student1'].group_swap);
                    $('.table-alert tbody #student_code1 .error_log').html(dataSet['student1'].msg);

                    $('.table-alert tbody #student_code2 .user_code').text(dataSet['student2'].student_code);
                    $('.table-alert tbody #student_code2 .group_origin').html(dataSet['student2'].group_origin);
                    $('.table-alert tbody #student_code2 .group_swap').html(dataSet['student2'].group_swap);
                    $('.table-alert tbody #student_code2 .error_log').html(dataSet['student2'].msg);
                }
            });
        });

        // đổi chéo cho sinh viên
        $('.btn-swap').click(function () { 
            // confirm trước khi gửi đổi lớp
            let confirmSwap = confirm(`Bạn chắc chắn đổi lớp cho sinh viên ${dataSwap.student1.user_code} và ${dataSwap.student2.user_code}`);
            if (confirmSwap == false) {
                return;
            }
            
            console.log(dataSwap);
            $.ajax({
                dataType: 'json',
                type: 'POST',
                url: '{{route('admin.group.swap_group')}}',
                data: {
                    _token: "{{ csrf_token() }}",
                    term_id: dataSwap.term_id,
                    student1: dataSwap.student1,
                    student2: dataSwap.student2,
                },
                beforeSend: function(){
                    KTApp.block('.component_datatable', {
                        overlayColor: '#000000',
                        type: 'v2',
                        state: 'success',
                        message: 'Đang Xử lý dữ liệu...'
                    });
                },
                success: function ( response ) {
                    // ẩn sau khi đổi thành công
                    $('.btn-swap').hide();
                    alert(response.message);
                    KTApp.unblock('.component_datatable');
                },
                error: function ( response ) {
                    $('.table-alert tbody #student_code1 .error_log').text('');
                    $('.table-alert tbody #student_code1 .group_swap').html('');
                    $('.table-alert tbody #student_code2 .error_log').text('');
                    $('.table-alert tbody #student_code2 .group_swap').html('');
                    alert(response.responseJSON.message);
                    KTApp.unblock('.component_datatable');
                }
            });
        });

        // lấy danh sách lớp có thể đổi
        $('.get-list-group').click(function() {
            let studentCode = $('#student_code').val();
            let subjectCode = $('#subject2').val();
            // Kiểm tra thông tin môn
            if (typeof subjectCode == 'undefined' || subjectCode == '') {
                alert("Thông môn không được bỏ trống");
                return;
            }
            
            // kiểm tra thông tin sinh viên
            if (typeof studentCode == 'undefined' || studentCode == '') {
                alert("Thông tin sinh viên không được bỏ trống");
                return;
            }
             
            $.ajax({
                dataType: 'json',
                type: 'GET',
                url: '{{route('admin.group.list_group_can_join')}}',
                data: {
                    _token: "{{ csrf_token() }}",
                    term_id: $('#term_id2').val(),
                    user_code: studentCode,
                    subject_code: subjectCode,
                },
                beforeSend: function(){
                    $('.get-list-group').prop({disabled: true});
                    $('.table-groups tbody').html();
                    KTApp.block('.table-groups , .info-student', {
                        overlayColor: '#000000',
                        type: 'v2',
                        state: 'success',
                        message: 'Đang Xử lý dữ liệu...'
                    });
                },
                success: function ( response ) {
                    $('.get-list-group').prop({disabled: false});
                    let dataSet = response.data;
                    let currentUser = dataSet.current_user;
                    let currentGroup = dataSet.current_group;
                    dataMoveGroup.user_code = currentUser.user_code;
                    dataMoveGroup.user_login = currentUser.user_login;
                    dataMoveGroup.current_group = currentGroup.id;

                    // set thông tin lớp học
                    $('.info-student .user_code > strong').html(currentUser.user_code);
                    $('.info-student .user_full_name > strong').html(currentUser.full_name);
                    $('.info-student .group_info .class_name > strong').html(currentGroup.group_name);
                    $('.info-student .group_info .subject_code > strong').html(currentGroup.psubject_code);
                    $('.info-student .group_info .slot > strong').html(`Ca ${currentGroup.slot}`);
                    $('.info-student .group_info .room_name > strong').html(currentGroup.room_name);
                    $('.info-student .group_info .number_of_student > strong').html(`${currentGroup.total_nember} / ${dataSet.max_student}`);
                    $('.info-student .group_info .start_date > strong').html(currentGroup.format_start_date);
                    if (currentGroup.total_activity != 0) {
                        let percent = Math.round((currentGroup.total_leared / currentGroup.total_activity) , 2);
                        $('.info-student .group_info .num_of_lessons_learned > strong').html(
                            `${currentGroup.total_leared} / ${currentGroup.total_activity} ( ${percent}% )`
                        );
                    } else {
                        $('.info-student .group_info .num_of_lessons_learned > strong').html('0 / 0 (0%)');
                    }

                    // Danh sách lớp có thể chuyển
                    let strAdd = '';
                    if (dataSet.list_group.length > 0) {
                        dataSet.list_group.forEach((v, k) => {
                            strAdd += '<tr class="">';
                                strAdd += `<td scope="row">${(k+1)}</td>`;
                                strAdd += `<td>${ v.group_name }</td>`;
                                strAdd += `<td>${ v.psubject_code } - ${ v.psubject_name }</td>`;
                                strAdd += `<td>${ v.start_date } - ${ v.end_date }</td>`;
                                strAdd += `<td>Ca: ${ v.slot }</td>`;
                                strAdd += `<td>Thứ: ${ v.day_of_week_str }</td>`;
                                strAdd += `<td>${ v.lession_is_over } / ${ dataSet.max_schedule } (` + Math.round(v.percent_lession_is_over, 2) + ` % )</td>`;
                                strAdd += `<td><b>${ v.number_student } / ${ dataSet.max_student }</b></td>`;
                                strAdd += `<td><button type="button" class="btn btn-primary btn-add-group" data-group-id="${ v.group_id }">chuyển tới lớp</button></td>`;
                            strAdd += '</tr>';
                        });
                    } else {
                        strAdd += '<tr style="text-align: center; color: #666;"><td colspan="9"><h4>Không tìm thấy lớp phù hợp để chuyển</h4></td></tr>';
                    }

                    $('.table-groups tbody').html(strAdd);
                    // alert(response.message);
                    KTApp.unblock('.table-groups , .info-student');
                }, 
                error: function ( response ) {
                    $('.get-list-group').prop({disabled: false});
                    let strAdd = '';
                    strAdd += '<tr class="">';
                        strAdd += `<td  colspan="9">${response.responseJSON.message}</td>`;
                    strAdd += '</tr>';
                    $('.table-groups tbody').html(strAdd);
                    alert(response.responseJSON.message);
                    KTApp.unblock('.table-groups , .info-student');
                }
            });
        });
        

        $('.table-groups').on('click', '.btn-add-group', function() {
            // confirm trước khi gửi đổi lớp
            let confirmChange = confirm(`Bạn chắc chắn đổi lớp cho sinh viên ${dataMoveGroup.user_code}`);
            if (confirmChange == false) {
                return;
            }

            dataMoveGroup.group_move = $(this).attr('data-group-id');
            $.ajax({
                dataType: 'json',
                type: 'POST',
                url: '{{route('admin.group.move_to_group')}}',
                data: {
                    _token: "{{ csrf_token() }}",
                    dataMove: dataMoveGroup
                },
                beforeSend: function(){
                    $('.get-list-group').prop({disabled: true});
                    $('.table-groups tbody').html();
                    KTApp.block('.table-groups , .info-student', {
                        overlayColor: '#000000',
                        type: 'v2',
                        state: 'success',
                        message: 'Đang Xử lý dữ liệu...'
                    });
                },
                success: function ( response ) {
                    $('.get-list-group').prop({disabled: false});
                    dataMoveGroup = {
                        user_code: null,
                        user_login: null,
                        current_group: null,
                        group_move: null,
                    }

                    $('.btn-add-group').hide();
                    KTApp.unblock('.table-groups , .info-student');
                    alert(response.message);
                }, 
                error: function ( response ) {
                    $('.get-list-group').prop({disabled: false});
                    KTApp.unblock('.table-groups , .info-student');
                    alert(response.responseJSON.message);
                }
            });
        })
    </script>
@endsection
@section('css')
    <style>
        
        .list-class-change .infor { 
            border-bottom: 3px solid #d8d8d8;
            margin-bottom: 5px
        }
        
        .list-class-change .infor > p { 
            padding: 5px 15px;
            font-size: 16px;
            margin-bottom: 0px;
        }

        .list-class-change .infor .title{ 
            font-size: 1.75rem;
            /* border: 1px solid #ccc; */
            padding: 10px 15px;
            background: #d8d8d8;
            color: #666;
        }

        .list-class-change .list-lesson-item{ 
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
        }

        .list-class-change .list-lesson-table{ 
            width: 100%;
        }

        .list-class-change .btn-send-change {
            margin-top: 10px;
        }
    </style>
@endsection