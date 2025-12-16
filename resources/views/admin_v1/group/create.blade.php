@extends('layouts.admin_v1.main')
@section('title', 'Quản lý lớp học')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Tạo lớp</span>
@endsection
@section('content')
    <form action="{{route('admin.group.index.store')}}" method="post" id="form_{{$model}}_create">
        @csrf
        <input type="hidden" value="create" name="action">
    </form>
    <div class="kt-portlet kt-portlet--last kt-portlet--head-lg kt-portlet--responsive-mobile" id="kt_page_portlet">
        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
                <h3 class="kt-portlet__head-title">
                    Tạo mới lớp học
                </h3>
            </div>
        </div>
        <div class="kt-portlet__body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="form-group" style="36px">
                        <label for="">Tên lớp</label>
                        <input form="form_{{$model}}_create" type="text" class="form-control" name="group_name" value="{{request('group_name')}}" required>
                        <div class="text-muted"><i class="fa fa-info-circle"></i> Tên lớp = Mã môn + STT (01, 02, ...)</div> 
                        <div class="text-danger">VD: TCKTDN14.01</div>
                    </div>
                    <div class="form-group">
                        <label for="">Học kỳ</label>
                        <select form="form_{{$model}}_create" name="pterm_id" id="pterm_id" class="form-control" required>
                            @foreach($terms as $term)
                                <option value="{{$term->id}}" {{request('pterm_id') == $term->id ? 'selected':null}}>
                                    {{$term->term_name}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Giai đoạn</label>
                        <select form="form_{{$model}}_create" name="block_id" id="block_id" class="form-control" required>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Khoá học</label>
                        <select form="form_{{$model}}_create" name="body_id" id="body_id" class="form-control " required>
                        </select>
                    </div>
                    <div class="form-group float-right">
                        <button form="form_{{$model}}_create" class="btn btn-success" type="submit">Tạo lớp</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
@section('js')
    <script>
        $('#pterm_id').change(function() {
            $('#body_id').empty();
            $('#block_id').empty();
            loadBlocks($(this).val());
        });

        $('#body_id').select2({
            'placeholder': 'Chọn khoá học',
            'width': '100%',
            ajax: {
                url: '{{route("admin.data.subject.get_course_ajax")}}',
                dataType: 'json',
                delay: 450,
                data: function (params) {
                    return {
                        key_word: params.term, 
                        course_term_id: $('#pterm_id').val(),
                        limit: 20,
                        not_student: true
                    };
                },
                processResults: function (data, params) {
                    let _res = [];
                    data.forEach((v, k) => {
                        _res.push({id: v.id, text: `${v.subject_name} - ${v.syllabus_name}`})
                    });
                    return {results: _res};
                }
            },
        });

        $(document).ready(function() {
            loadBlocks($('#pterm_id').val());
        });

        function loadBlocks(termId) {
            $.ajax({
                type: 'GET',
                url: "{{route('admin.group.get_block')}}",
                data: {
                    term_id: termId
                },
                success: function(data) {
                    $('#block_id').prop('disabled', true);
                    $('#block_id').empty();
                    if(data.length == 0) {
                        $('#block_id').append('<option value="" disabled selected>Không có giai đoạn</option>');
                    } else {
                        $('#block_id').prop('disabled', false);
                        $.each(data, function(index, value) {
                            $('#block_id').append('<option value="' + value.id + '">' + value.block_name + '</option>');
                        });
                    }
                }
            });
        }
    </script>
@endsection
