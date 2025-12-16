@extends('layouts.admin_v1.main')
@section('title', 'Quản lý khóa học')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Thông tin khoá học</a>
@endsection
@section('content')
<div class="col-lg-12" style="min-height: 480px;">
    <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__body">
            @if(session('status'))
                <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                    <div class="alert-text">{{ session('status')['messages'] }}</div>
                    <div class="alert-close">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true"><i class="la la-close"></i></span>
                        </button>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-bold" role="alert">
                    <div class="alert-text">
                        @foreach($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="{{route('admin.course.update', ['id' => $course->id])}}" method="post">
                @csrf
                @method("PUT")
                <div class="row">
                    <div class="col-6 form-group">
                        <label for="">Học kỳ</label>
                        <input type="text" class="form-control" value="{{$course->term->term_name}}" name="term_id" readonly>
                    </div>
                    <div class="col-6 form-group">
                        <label for="">Môn học</label>
                        <input type="text" name="subject_name" value="{{$course->psubject_name}}" class="form-control" id="subject_id" readonly>
                        
                    </div>
                    <div class="col-12 form-group mb-2">
                        <label for="">Chương trình học</label>
                        <select name="syllabus_id" class="form-control" id="syllabus_id">
                            @foreach ($syllabus as $itemSyllabus)
                                <option {{$itemSyllabus->id == $course->syllabus_id ? 'selected': ''}} value="{{$itemSyllabus->id}}">{{$itemSyllabus->syllabus_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 form-group mb-2">
                        <label for="attendance_required" class="form-check-label">Có tính điểm danh</label>
                        <input type="checkbox" {{$course->attendance_required == 1? 'checked' :''}} name="attendance_required" id="attendance_required" class="form-check-input">
                    </div>
                    <div class="col-6 form-group mb-2">
                        <label for="grade_required" class="form-check-label">Có tính điểm vào kết quả học tập</label>
                        <input type="checkbox" {{$course->grade_required == 1 ? 'checked' :''}} name="grade_required" id="grade_required" class="form-check-input">
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 form-group mb-2">
                        @if (count($groups) > 0) 
                            <button class="btn btn-primary" type="submit" disabled>Chỉnh sửa</button><br>
                            <span class="text-danger">Chương trình học đang được sử dụng, không thể chỉnh sửa</span>
                        @else 
                            <button class="btn btn-primary" type="submit">Chỉnh sửa</button>
                        @endif
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item w-50" role="presentation">
                                <button class="nav-link active w-100" id="group-tab" data-toggle="tab" data-target="#group" type="button" role="tab" aria-controls="group" aria-selected="true">Lớp</button>
                            </li>
                            <li class="nav-item w-50" role="presentation">
                                <button class="nav-link w-100" id="tq-tab" data-toggle="tab" data-target="#tq" type="button" role="tab" aria-controls="tq" aria-selected="false">Tổng quan</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="myTabContent">
                          <div class="tab-pane fade show active" id="group" role="tabpanel" aria-labelledby="group-tab">
                              <table class="table table-striped">
                                  <thead>
                                      <tr>
                                          <th scope="col">#</th>
                                          <th scope="col">Tên lớp</th>
                                          <th scope="col">Mã môn</th>
                                          <th scope="col">Tên môn</th>
                                          <th scope="col">Kỳ</th>

                                      </tr>
                                  </thead>
                                  <tbody>
                                      @foreach ($groups as $group)
                                          <tr>
                                              <td>{{$group->id}}</td>
                                              <td>{{$group->group_name}}</td>
                                              <td>{{$group->psubject_code}}</td>
                                              <td>{{$group->psubject_name}}</td>
                                              <td>{{$group->pterm_name}}</td>
                                          </tr>
                                      @endforeach
                                  </tbody>
                              </table>

                          </div>
                          <div class="tab-pane fade" id="tq" role="tabpanel" aria-labelledby="tq-tab">
                              <div class="table-responsive">
                                  <table class="table">
                                      <tr>
                                          <td class="d-flex justify-content-center align-items-center "><span class="font-weight-bold">Grade</span></td>
                                          <td>
                                              <table class="table table-bordered">
                                                  <tr>
                                                      @foreach ($grade_groups as $grade_group)
                                                      <td>
                                                          <p class="text-center">{{$grade_group->grade_group_name}} ({{$grade_group->weight}}%)</p>
                                                          <p class="d-flex justify-content-between align-items-center">
                                                              @foreach ($grade_group->grades as $grade)
                                                                  <span>{{$grade->grade_name}} ({{$grade->weight}}%)</span>
                                                              @endforeach
                                                          </p>
                                                      </td>
                                                      @endforeach
                                                  </tr>
                                              </table>
                                          </td>
                                      </tr>
                                      <tr>
                                          <td class="d-flex justify-content-center align-items-center text-wrap"><span class="font-weight-bold">Plan</span></td>
                                          <td>
                                              <table class="table table-bordered">
                                                  <tr>
                                                      <td>Session</td>
                                                      @foreach ($plans as $plan)
                                                          <td>{{$plan->course_session}}</td>
                                                      @endforeach
                                                  </tr>
  
                                                  <tr>
                                                      <td>Description</td>
                                                      @foreach ($plans as $plan)
                                                          <td>{{$plan->description}}</td>    
                                                      @endforeach
                                                  </tr>
                                              </table>
                                          </td>
                                      </tr>
  
                                  </table>
                              </div>
                          </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>     
    </div>

    

    
</div>
@endsection
@section('js')

@endsection

@section('css')

@endsection
