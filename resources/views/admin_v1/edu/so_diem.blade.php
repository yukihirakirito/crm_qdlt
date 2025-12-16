@extends('layouts.admin_v1.main')
@section('title', 'Sổ điểm')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Sổ điểm theo lớp</a>
@endsection
@section('content')
    <div class="kt-portlet kt-portlet--tabs">
        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
                <h3 class="kt-portlet__head-title">
                    Tìm kiếm lớp học
                </h3>
            </div>
        </div>
        <div class="kt-portlet__body">
            <div class="row">
                <div class="col-lg-3 col-md-4 form-group">
                    <label for="">Học kỳ</label>
                    <select class="form-control" name="term_id" id="term_filter">
                        @foreach($terms as $term)
                            <option value="{{$term->id}}" {{request('term_id') == $term->id ? 'selected':null}}>
                                {{$term->term_name}}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-md-4 form-group">
                    <label for="">Bộ môn</label>
                    <select class="form-control" name="department_id" id="department_filter">
                        @foreach($departments as $department)
                            <option value="{{$department->id}}" {{request('department_id') == $department->id ? 'selected':null}}>
                                {{$department->department_name}} ({{$department->education_system }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-md-4 form-group">
                    <label for="">Khoá học</label>
                    <select class="form-control" name="course_id" id="course_filter"></select>
                </div>
                <div class="col-lg-3 col-md-4 form-group">
                    <label for="">Lớp học</label>
                    <select class="form-control" name="group_id" id="group_filter"></select>
                </div>
            </div>
        </div>
    </div>
    @if(request('group_id'))
        <div class="kt-portlet">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Sổ điểm lớp {{ $group->group_name }} ({{ $group->psubject_code }})
                    </h3>
                </div>
                <div class="kt-portlet__head-toolbar">
                    <div class="kt-portlet__head-wrapper">
                        <div class="kt-portlet__head-actions">
                            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#importModal">
                                <i class="fa-solid fa-upload"></i> Nhập điểm
                            </button>
                            <a href="{{ route('admin.edu.export.download', ['group_id' => request('group_id'), 'grade_type' => 'draft']) }}" class="btn btn-primary" target="_blank">
                                <i class="fa-solid fa-download"></i> Xuất sổ tay giảng viên 
                            </a>
                            <a href="{{ route('admin.edu.export.download', ['group_id' => request('group_id'), 'grade_type' => 'ingredient']) }}" class="btn btn-primary" target="_blank">
                                <i class="fa-solid fa-download"></i> Xuất bảng điểm 
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal -->
            <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importModalLabel">Nhập điểm bằng file</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{route('admin.edu.import.store')}}" method="post" enctype="multipart/form-data" id="storeImportGrade">
                            @csrf
                            <input type="hidden" name="course_id" value="{{request('course_id')}}">
                            <div class="form-group">
                                <label for="">Chọn file điểm </label><span class="kt-font-danger ml-1">(.xlsx)</span> 
                                <input type="file" class="form-control" name="users" accept=".xlsx" required>
                                <a id="link_download" href="{{route('admin.edu.import.download.example')}}?group_id={{request('group_id')}}" class="kt-link kt-font-primary">
                                    <i class="fa-solid fa-download"></i> <small>Nhấn vào đây để tải xuống dữ liệu điểm</small>
                                </a><br>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary" form="storeImportGrade" id="btn_import_grade">Lưu</button>
                    </div>
                </div>
                </div>
            </div>
            <div class="kt-portlet__body">
                @if(session('status'))
                    <div class="alert alert-solid-{{ session('status')['type'] }} alert-bold" role="alert">
                        <div class="alert-text">{{ session('status')['messages'] }}</div>
                    </div>
                @endif
                <form action="{{route('admin.edu.so_diem.grade_lock.store')}}" method="post">
                    @csrf
                    <input type="hidden" name="group_id" value="{{request('group_id')}}">
                    <table class="table table-bordered" style="font-size: 12px">
                        <tr>
                            <td style="width:100px;" class="text-center">
                                <input type="checkbox" id="lock_all" value="lock_all">
                                <br>
                                <b>Chọn tất cả</b>
                            </td>
                            @foreach($grade_filter as $grade)
                                <td class="text-center" style="width:100px">
                                    <input type="checkbox" name="grade_lock[]" value="{{$grade->id}}" class="grade_lock" {{ $grade->locked ? 'checked':null }}>
                                    <br>
                                    <b>{{$grade->grade_name}}</b>
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="width:100px;" class="text-center">
                                <div class="" id="lock_all_btn">
                                    <button type="submit" class="btn btn-sm btn-icon btn-circle kt-font-danger">
                                        <i class="fa-solid fa-lock"></i>
                                    </button>
                                    <br>
                                    Khoá đầu điểm
                                </div>
                                <div class="kt-hidden" id="unlock_all_btn">
                                    <button type="submit" class="btn btn-sm btn-icon btn-circle kt-font-success">
                                        <i class="fa-solid fa-lock-open"></i>
                                    </button>
                                    <br>
                                    Mở khoá toàn bộ
                                </div>
                            </td>
                            @foreach($grade_filter as $grade)
                                <td class="text-center" style="width:100px">
                                    <button 
                                        type="submit" 
                                        value="{{$grade->id}}" 
                                        name="lock_grade_level_2" 
                                        class="btn btn-sm btn-icon btn-circle kt-font-success"
                                    >
                                        <i class="fa-solid fa-lock-open"></i>
                                    </button>
                                    <br>
                                    Mở khoá
                                </td>
                            @endforeach
                        </tr>
                    </table>
                </form>
                <form action="{{route('admin.edu.so_diem.store')}}" method="post">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="group_id" value="{{ request('group_id') }}">
                    <input type="hidden" name="course_id" value="{{ request('course_id') }}">
                    <input type="hidden" name="group_grade_id_text" value="{{ $group_grade_id_text }}">
                    <table class="table table-bordered" style="font-size: 12px;margin-top: 15px">
                        <thead>
                        <tr>
                            <th rowspan="2" width="20px" class="text-center">#</th>
                            <th rowspan="2" width="80px">Mã sinh viên</th>
                            @foreach($group_grades as $group_grade)
                                <th class="text-center" colspan="{{$group_grade->number_grade}}">
                                    <div>{{$group_grade->grade_group_name}}<br>({{$group_grade->weight}}%)</div>
                                </th>
                            @endforeach
                            <th rowspan="2" width="50px" class="text-center">Điểm TB</th>
                            <th rowspan="2" width="50px" class="text-center">Điểm chữ</th>
                            <th rowspan="2" width="50px" class="text-center">Trạng thái</th>
                        </tr>
                        <tr>
                            @foreach($grade_filter as $grade)
                                <th class="text-center">{{$grade->grade_name}}
                                    {{-- <br>({{$grade->weight}}%) --}}
                                </th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($students->sortBy('user_code') as $student)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td><a href="{{route('admin.profile', ['user_code' => $student->user_code])}}">{{ $student->user_code }}</a></td>
                                @foreach($grade_filter as $grade)
                                    @if($student->grade_point[$grade->id]['point'] === null)
                                        @if($grade->locked)
                                            <td style="width: 80px !important;" class="text-center">-</td>
                                        @else
                                            <td style="width: 80px !important;" class="text-center">
                                                <input 
                                                    name="grades[{{$student->member_login}}][{{$grade->id}}]" 
                                                    min="0" 
                                                    max="{{ $student->grade_point[$grade->id]['bonus_type'] ? $student->grade_point[$grade->id]['max_point']:10 }}" 
                                                    step="0.1" 
                                                    style="width: 80px;" 
                                                    type="number" 
                                                    value=""
                                                    class="form-control w-100"
                                                >
                                            </td>
                                        @endif
                                    @else
                                        @if($grade->locked || $student->grade_point[$grade->id]['locked'])
                                            <td style="width: 80px !important;" class="{{$student->grade_point[$grade->id]['pass'] ? '':'kt-font-danger'}} kt-font-bolder text-center">{{$student->grade_point[$grade->id]['point']}}</td>
                                        @else
                                            <td style="width: 80px !important;" class="{{$student->grade_point[$grade->id]['pass'] ? '':'kt-font-danger'}} kt-font-bolder text-center">
                                                <input 
                                                    min="0" 
                                                    step="0.1" 
                                                    style="width: 80px;" 
                                                    type="number"
                                                    value="{{$student->grade_point[$grade->id]['point']}}"
                                                    name="grades[{{$student->member_login}}][{{$grade->id}}]" 
                                                    max="{{ $student->grade_point[$grade->id]['bonus_type'] ? $student->grade_point[$grade->id]['max_point']:10 }}" 
                                                    class="form-control w-100"
                                                >
                                            </td>
                                        @endif
                                    @endif
                                @endforeach
                                <td class="{{$student->tong >= $syllabus->minimum_required ? 'kt-font-success':'kt-font-danger kt-font-bolder'}} text-center">{{$student->tong}}</td>
                                <td class="{{$student->status_subject == 'Đạt' ? 'kt-font-success':'kt-font-danger'}} kt-font-bolder text-center" >{{$student->grade_letter}}</td>
                                <td class="{{$student->status_subject == 'Đạt' ? 'kt-font-success':'kt-font-danger'}} kt-font-bolder text-center" >{{$student->status_subject}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex flex-row-reverse">
                        @if($group->is_locked)
                            <button class="btn btn-warning" value="2" name="lock_group" type="submit">Mở khoá lớp</button>
                        @else
                            <button class="btn btn-warning ml-2" value="1" name="lock_group" type="submit">Khoá lớp</button>
                            <button class="btn btn-success ml-2" type="submit">Lưu thay đổi</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
@section('js')
<script>
    let courses = {!! json_encode($courses) !!};
    let groups = {!! json_encode($groups) !!};
    const currentCourseId = "{{ request('course_id') }}";
    const currentGroupId = "{{ request('group_id') }}";
    
    $('#term_filter').select2({
        'placeholder':'Chọn kỳ',
        'width': '100%',
    });
    $('#department_filter').select2({
        'placeholder':'Chọn khoa',
        'width': '100%',
    });
    $('#course_filter').select2({
        'placeholder':'Chọn môn',
        'width': '100%',
    });
    $('#group_filter').select2({
        'placeholder':'Chọn lớp',
        'width': '100%',
    }).on('change', function() {
        window.location.href = "{{ route('admin.edu.so_diem') }}?term_id=" + $('#term_filter').val() + "&department_id=" + $('#department_filter').val() + "&course_id=" + $('#course_filter').val() + "&group_id=" + $(this).val();
    });
    document.addEventListener('DOMContentLoaded', function () {
        const lockAllCheckbox = document.getElementById('lock_all');
        const gradeLockCheckboxes = document.querySelectorAll('.grade_lock');
        // --- Xử lý Chọn tất cả ---
        $('#lock_all').change(function () {
            $('.grade_lock').prop('checked', this.checked);
            updateLockStatus();
        });

        gradeLockCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateLockStatus);
        });

        function updateLockStatus() {
            let isChecked = Array.from(gradeLockCheckboxes).some(cb => cb.checked);
            if (isChecked) {
                $('#lock_all_btn').removeClass('kt-hidden');
                $('#unlock_all_btn').addClass('kt-hidden');
            } else {
                $('#lock_all_btn').addClass('kt-hidden');
                $('#unlock_all_btn').removeClass('kt-hidden');
            }
        }

        // --- Xử lý Course ---
        function updateCourse() {
            let term_id = $('#term_filter').val();
            let department_id = $('#department_filter').val();

            let course_filter = courses.filter(course => {
                if (term_id && department_id) {
                    return course.term_id == term_id && course.department_id == department_id;
                } else if (term_id) {
                    return course.term_id == term_id;
                } else if (department_id) {
                    return course.department_id == department_id;
                }
                return true;
            });
            
            const select = document.getElementById("course_filter");
            select.innerHTML = '';
            course_filter.forEach(course => {
                let option = document.createElement("option");
                option.value = course.id;
                option.text = course.psubject_code + " - " + course.psubject_name;

                if (course.id == currentCourseId) {
                    option.selected = true;
                }

                select.appendChild(option);
            });
            updateGroup();
        }

        // --- Xử lý Group ---
        function updateGroup() {
            let course_id = $('#course_filter').val();

            let course_filter = groups.filter(group => {
                if (course_id) {
                    return group.course_id == course_id;
                }
                return true;
            });
            
            const select = document.getElementById("group_filter");
            select.innerHTML = '';
            let option = document.createElement("option");
            option.value = "";
            option.text = "Chọn lớp";
            select.appendChild(option);
            course_filter.forEach(group => {
                let option = document.createElement("option");
                option.value = group.id;
                option.text = group.group_name;

                if (group.id == currentGroupId) {
                    option.selected = true;
                }

                select.appendChild(option);
            });
        }

        // Gọi khi load trang
        updateLockStatus();
        updateCourse();
        updateGroup();

        // Gọi lại khi thay đổi filter
        $('#term_filter, #department_filter').on('change', updateCourse);
        $('#course_filter').on('change', updateGroup);
    });
</script>
@endsection

@section('css')
    <style>
        .kt-hidden {
            display: none;
        }
    </style>
@endsection
