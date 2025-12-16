@extends('layouts.admin_v1.main')
@section('title', 'Tải dữ liệu lịch thi')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Lịch</a>
@endsection
@section('content')
    <div class="row">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Tải lên lịch thi
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <form action="{{route('admin.activity.importExam')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="">Tên học kỳ</label><span class="kt-font-danger">*</span>
                        <select name="term_id" id="term_id" class="form-control">
                            @foreach($terms as $term)
                                <option value="{{$term->id}}">
                                    {{$term->term_name}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">File import</label><span class="kt-font-danger">*</span>
                        <input type="file" class="form-control w-100" name="file" accept=".xlsx">
                        <div class="w-100 d-flex bd-highlight mt-2">
                            {{-- <i><a data-toggle="modal" data-target="#exampleModalCenter2" class="kt-link text-primary">
                                Click để xem hướng dẫn. <i class="fa-solid fa-computer-mouse ml-"></i>
                            </a></i><br> --}}
                            <div class="ml-auto">
                                <a href="{{asset('/example/import/import_activity_exam.xlsx')}}" class="p-2 bd-highlight ml-3 text-primary">
                                    <i class="fa-solid fa-file-arrow-down mr-2 "></i>Tải xuống file mẫu
                                </a>
                                <a href="" class="p-2 bd-highlight ml-3 text-primary" id="btn-dowload-course-exam">
                                    <i class="fa-solid fa-file-arrow-down mr-2 "></i>File mẫu lịch thi theo khóa học.
                                </a>
                                <a href="" class="p-2 bd-highlight ml-3 text-primary" data-toggle="modal" data-target="#exampleModalCenter">
                                    <i class="fa-solid fa-file-arrow-down mr-2 "></i>Danh sách lịch thi theo kỳ.
                                </a>
                            </div>
                            <br>
                        </div>
                    </div>
                    <div class="form-group d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Tải lên lịch thi</button>
                    </div>
                </form>
                @if(session('reports'))
                    <div class="col-lg-12 col-md-12">
                        <div class="kt-portlet kt-portlet--mobile">
                            @foreach (session('reports') as $item)
                                <div class="alert-text">
                                    <span class="kt-font-{{ $item['status'] === 1 ? "success" : "danger" }} kt-font-boldest">{!!  ($item['msg'] ?? "")  !!}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModalCenter2" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Hướng dẫn chuyển đổi text sang Date của excel</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Bước 1: Thêm 1 cột và dùng hàm <b>DATEVALUE</b> để chuyển cột <b>Ngày</b> về kiểu số</p>
                    <p>Bước 2: Copy cột mới thêm về cột <b>Ngày</b> Theo kiểu <b>Values(V)</b> (làm sao để chỉ có số trong cột Ngày)</p>
                    <p>Bước 3: <b>Fomart cell</b> cột 1 về dạng <b>m/d/yyyy</b> sau đó <b>xóa cột mới thêm</b> ở <b>Bước 1</b></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Tùy chọn</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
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
                            <label for="block_id">Học phần</label>
                            <select name="block_id" data-type="block_id" id="block_id" class="form-control">
                                <option value="-1">Vui lòng chọn Học phần</option>
                            </select>
                        </div>
                        <div class="form-group col-4">
                            <label for="inputType"  title="" >Môn: </label>
                            <select name="subject_code" data-type="subject_code" id="subject_code" class="form-control">
                                <option value="-1">Tất cả môn</option>
                                {{-- @foreach($subject_codess as $value)
                                    <option value="{{$value['key']}}">{{$value['name']}}</option>
                                @endforeach --}}
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="button" class="btn btn-primary" id="btn-dowload-exam-class-list">Tải xuống</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#btn-dowload-course-exam').click(function (e) { 
            e.preventDefault();
            let _href="{{ route('admin.activity.download_course_exam') }}";
            let term_id = $('#term_id').val();
            window.open(`${_href}?term_id=${term_id}`).focus();
        });
        
        $('#btn-dowload-exam-class-list').click(function (e) { 
            e.preventDefault();
            let _href="{{ route('admin.activity.download_exam_class_list') }}";
            let term_id = $('#term_id2').val();
            let block_id = $('#block_id').val();
            let subject_code = $('#subject_code').val();
            window.open(`${_href}?term_id=${term_id}&block_id=${block_id}&subject_code=${subject_code}`).focus();
        });

        // select 2 với mã mỗn
        $('#subject_code').select2({
            'placeholder': 'Chọn môn học',
            'width': '100%',
            ajax: {
                url: '{{route("admin.data.subject.get_course_ajax")}}',
                dataType: 'json',
                delay: 350,
                data: function (params) {
                    let termCheck = $('#term_id2').val();
                    return {
                        key_word: params.term, // search term
                        term_id: termCheck,
                        // subject_type: "Online"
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
    
        let select2BlockId = $('#block_id').select2({
            'placeholder': 'Chọn môn học',
            'width': '100%',
            ajax: {
                url: '{{route("api.v1.block.get_data_by_option")}}',
                dataType: 'json',
                delay: 350,
                data: function (params) {
                    params.term = $('#term_id2').val();
                    if (params.term == null || params.term == '') return false;
                    return {
                        select2: true,
                        term_id: params.term, // search term
                    };
                },
                processResults: function (data) {
                    let _res = [];
                    data.forEach((v, k) => {
                        _res.push({id: v.id, text: `${v.text}`})
                    });

                    return {results: _res};
                }
            },
        });
    </script>
@endsection
