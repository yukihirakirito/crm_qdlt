@extends('layouts.admin_v1.main')
@section('title', 'Quản lý lớp học')
@section('content')
    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label w-100">
                        <div class="row w-100">
                            <div class="col-6">
                                <h4 class="text-center"><b>Tìm lớp phù hợp</b></h4>
                            </div>
                            <div class="col-6">
                                <h4 class="text-center"><b>Thông tin sinh viên</b></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="row">
                        <div class="col-6" style="border-right: 1px solid rgb(204, 204, 204);">
                            <div class="form-group">
                                <label for="term_id2">Kỳ học</label>
                                <select name="term_id2" data-type="term_id2" id="term_id2" class="form-control">
                                    @foreach($terms ?? [] as $k => $term)
                                        <option value="{{$term->id}}" {{ $k == 0 ? 'selected' : ''}}>
                                            {{$term->term_name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="subject2">Môn học</label>
                                <select name="subject2" data-type="subject2" id="subject2" class="form-control">
                                    <option value="-1">Vui lòng chọn môn học</option>
                                    @foreach($subjects ?? [] as $k => $subject)
                                        <option value="{{$subject->subject_code}}" {{ $k == 0 ? 'selected' : ''}}>{{$subject->subject_code}} - {{$subject->subject_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="student_code">Mã sinh viên</label>
                                <input type="text" name="student_code" id="student_code" class="form-control">
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary get-list-group">Tìm kiếm</button>
                            </div>
                        </div>
                        <div class="col-6" style="font-size: 15px">
                            <div class="list-class-change info-student">
                                <div class="infor">
                                    <p class="user_code">Mã sinh viên: <strong>2017600128</strong></p>
                                    <p class="user_full_name">Họ Và Tên: <strong>Nguyễn Văn A</strong></p>
                                </div>
                                <div class="list list-append-class">
                                    <div class="list-lesson-item">
                                        <table class="list-lesson-table group_info">
                                            <tbody>
                                                <tr>
                                                    <td style="width: 35%;">Tên Lớp</td>
                                                    <td style="width: 55%;" class="class_name"><strong>COM1071.01</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>Môn học</td>
                                                    <td class="subject_code"><strong>COM1071</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>Ca học</td>
                                                    <td class="slot"><strong>Ca 2</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>Phòng</td>
                                                    <td class="room_name"><strong>P202</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>Số lượng sinh viên</td>
                                                    <td class="number_of_student"><strong>35 / 40</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>ngày bắt đầu</td>
                                                    <td class="start_date"><strong>20 / 10 / 2022</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>số lượng buổi đã học</td>
                                                    <td class="num_of_lessons_learned"><strong>2 / 16 ( 12.5% )</strong></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        

        <div class="col-lg-12">
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            Danh sách lớp đủ điều kiện
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="row">
                        <div class="form-group col-md-12">
                            <table class="table table-striped table-groups">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Tên lớp</th>
                                        <th scope="col">Mã môn</th>
                                        <th scope="col">Thời gian học</th>
                                        <th scope="col">Ca học</th>
                                        <th scope="col">Ngày Học trong tuần</th>
                                        <th scope="col">Số lượng buổi học đã học</th>
                                        <th scope="col">Số lượng sinh viên trong lớp</th>
                                        <th scope="col">Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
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
                    alert(response.message);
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