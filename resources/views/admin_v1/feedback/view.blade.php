@extends('layouts.admin_v1.main')
@section('title', 'Xem Feedback')
@section('content')
    <div class="kt-portlet">
        <div class="kt-portlet__head kt-portlet__head--noborder  kt-ribbon kt-ribbon--{{$feedback->open ? 'success':'danger'}} kt-ribbon--shadow kt-ribbon--left kt-ribbon--round">
            <div class="kt-ribbon__target" style="top: 12px; right: -2px;">
                {{$feedback->open ? 'Mở':'Đã đóng'}}
            </div>
            <div class="kt-portlet__head-label">
                <h3 class="kt-portlet__head-title">
                    Nhận xét của sinh viên tại lớp <b>{{$feedback->group->group_name}}</b> môn <b>{{$feedback->group->psubject_name}} ({{$feedback->group->psubject_code}})</b> của giảng viên <b>{{$feedback->teacher_login}}</b>. 
                </h3>
            </div>
        </div>
        @if(session('status'))
            <div class="alert alert-solid-{{ session('status')['type'] }} alert-bold" role="alert">
                <div class="alert-text">{{ session('status')['messages'] }}</div>
            </div>
        @endif
        <div class="kt-portlet__body">
            <div class="kt-section">
                <div class="kt-section__content kt-section__content--solid">
                    @foreach ($listQuestion ?? [] as $item)
                        <p><span>{{ $item->name }}: {!! $item->title !!}</span></p>
                    @endforeach
                    {{-- <p><span>Q1: Faculty's punctuality (Sự đúng giờ của giảng viên trong giờ học)</span></p>
                    <p><span>Q2: Communication skills (Kỹ năng sư phạm của giảng viên)</span></p>
                    <p><span>Q3: Subject coverage (<i>Đảm bảo khối lượng môn học theo chương trình</i>)</span></p>
                    <p><span>Q4: Support (<i>Hỗ trợ của giảng viên trong và ngoài giờ</i>)</span></p>
                    <p><span>Q5: Factulty's response (<i>Đáp ứng của giảng viên về những thắc mắc của sinh viên trong giờ học</i>)</span></p> --}}
                </div>
            </div>
            <div class="row mt-2 mb-2">
                <div class="col-2 align-self-center"><b>Điểm đánh giá trung bình</b></div>
                <div class="col-10 from-group" >
                    <input type="text" disabled class="form-control"  value="{{ $feedback->average }}">
                </div>
            </div>
            <div class="row mt-2 mb-2">
                <div class="col-2 align-self-center"><b>Lựa chọn giảng viên chính</b></div>
                <div class="col-10 from-group" >
                    @if ($checkTeacher == false || count($listTeacher) > 1)
                        <select class="form-control" name="leader_login" id="leader_login">
                            @foreach($listTeacher as $k => $item)
                                <option 
                                    value="{{ $item->user_login }}"
                                    {{ ($item->user_login == $feedback->teacher_login ? "selected" : "") }}
                                >{{ $item->user_login }} - {{ $item->user_name }}</option>
                            @endforeach
                        </select>
                    @else
                        <label for="">Giảng viên chính</label>
                        <input type="text" disabled class="form-control"  value="{{ $feedback->teacher_login }}">
                    @endif
                </div>
            </div>
            <div class="table-responsive">
                <form action="{{ route('admin.feedback.update_feedback') }}" method="POST">
                    <input type="hidden" name="feedbackId" value="{{ $feedback->id }}">
                    @csrf
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Sinh viên</th>
                                <th>Q1</th>
                                <th>Q2</th>
                                <th>Q3</th>
                                <th>Q4</th>
                                <th>Q5</th>
                                <th>GPA</th>
                                <th style="max-width: 250px">Comment</th>
                                <th>Edit Comment</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($feedback_details as $feedback)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $feedback->student_login }}</td>
                                    <td>{{ $feedback->Q1 }}</td>
                                    <td>{{ $feedback->Q2 }}</td>
                                    <td>{{ $feedback->Q3 }}</td>
                                    <td>{{ $feedback->Q4 }}</td>
                                    <td>{{ $feedback->Q5 }}</td>
                                    <td>{{ $feedback->gpa() }}</td>
                                    <td style="max-width: 250px">{{ $feedback->comment }}</td>
                                    <td>
                                        <input class="form-control" type="hidden" name="old_comment[{{ $feedback->id }}]" autocomplete="off" value="{{ $feedback->comment }}">
                                        {{-- <input class="form-control" type="text" name="comment[{{ $feedback->id }}]" autocomplete="off" value="{{ $feedback->edited_comment }}"> --}}
                                        <textarea name="comment[{{ $feedback->id }}]" cols="30" rows="2" class="form-control">{{ $feedback->edited_comment }}</textarea>
                                    </td>
                                    <td>{{ $feedback->time->format('d/m/Y (H:i)') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="w-100 text-right">
                        <button class="btn btn-primary btn-sync">Cập nhập</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('js')
@endsection
