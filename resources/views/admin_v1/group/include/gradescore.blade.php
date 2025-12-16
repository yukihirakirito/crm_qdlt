<div class="kt-portlet">
    <form action="{{route('admin.edu.so_diem.store')}}" method="post">
        @csrf
        <input type="hidden" name="group_id" value="{{ $group->id }}">
        <input type="hidden" name="course_id" value="{{ $group->body_id }}">
        <input type="hidden" name="group_grade_id_text" value="{{ $group->group_grade_id_text }}">
        <table class="table table-bordered" style="font-size: 11px;margin-top: 15px">
            <thead>
            <tr>
                <th rowspan="2" class="text-center">#</th>
                <th rowspan="2">Mã sinh viên</th>
                @foreach($group->group_grades ?? [] as $group_grade)
                    <th class="text-center" colspan="{{$group_grade->number_grade}}">
                        <div>{{$group_grade->grade_group_name}}<br>({{$group_grade->weight}}%)</div>
                    </th>
                @endforeach
                <th class="text-center" rowspan="2">Điểm TB</th>
                <th class="text-center" rowspan="2">Điểm chữ</th>
                <th class="text-center" rowspan="2">Trạng thái</th>
            </tr>
            <tr>
                @foreach($group->grade_filter ?? [] as $grade)
                    <th class="text-center">
                        <div>{{$grade->grade_name}}<br>({{$grade->weight}}%)</div>
                    </th>
                @endforeach
            </tr>
            </thead>
            <tbody>
            @if($group->students) 
                @foreach($group->students->sortBy('user_code') as $student)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $student->user_code }}</td>
                    @foreach($group->grade_filter as $grade)
                        <td class="{{$student->grade_point[$grade->id]['pass'] ? '':'kt-font-danger'}} kt-font-bolder text-center">
                            {{$student->grade_point[$grade->id]['point']}}
                        </td>
                    @endforeach
                    <td class="{{$student->tong >= $group->syllabus['minimum_required'] ? 'kt-font-success':'kt-font-danger kt-font-bolder'}} text-center">
                        {{$student->tong}}
                    </td>
                    <td class="{{$student->status_subject == 'Đạt' ? 'kt-font-success':'kt-font-danger'}} kt-font-bolder text-center">
                        {{$student->grade_letter}}
                    </td>
                    <td class="{{$student->status_subject == 'Đạt' ? 'kt-font-success':'kt-font-danger'}} kt-font-bolder text-center">
                        {{$student->status_subject}}
                    </td>
                </tr>
            @endforeach
            @else
                <tr>
                    <td colspan="10" class="text-center">Không có dữ liệu</td>
                </tr>
            @endif
            </tbody>
        </table>
        <div class="d-flex flex-row-reverse">
            <a 
                href="{{route('admin.edu.so_diem', [
                    'term_id' => $group->pterm_id,
                    'department_id' => $group->department_id,
                    'course_id' => $group->body_id,
                    'group_id' => $group->id,
                ])}}"
            >
                <button class="btn btn-primary" type="button">
                    Mở sổ điểm <i class="fa-solid fa-right-to-bracket"></i>
                </button>
            </a>

            {{-- @if($group->is_locked)
                @if(auth()->user()->user_level == 1)
                <button class="btn btn-warning" value="2" name="lock_group" type="submit">Mở khoá lớp</button>
                @endif
            @else
                <button class="btn btn-warning ml-2" value="1" name="lock_group" type="submit">Khoá lớp</button>
                <button class="btn btn-success ml-2" type="submit">Lưu thay đổi</button>
            @endif --}}
        </div>
    </form>
</div>