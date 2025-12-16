@extends('layouts.admin_v1.main')
@section('title', 'Xuất bảng điểm theo kỳ')
@section('content')
    <div class="kt-portlet kt-portlet--tabs">
        <div class="kt-portlet__body">
            <form action="{{route('admin.grade_view.grade-by-term-export')}}" method="get">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="row">
                            <div class="col-lg-4 col-md-4 form-group">
                                <label for="">Kỳ học</label>
                                <select class="form-control" name="term_id" id="term_id" placeholder="Kỳ học">
                                    @foreach($terms as $item)
                                        <option value="{{$item->id}}" {{request('term_id') === (string) $item->id ? 'selected':null}}>{{$item->term_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-4 col-md-4 form-group" data-toggle="kt-tooltip" title="" data-html="true" data-original-title="<b>Lưu ý: Muốn chọn nhiều giữ nút Ctrl</b>">
                                <label for="">Khóa học</label>
                                <select class="form-control" name="khoa_hoc[]" id="khoa_hoc" multiple="multiple" placeholder="Kỳ học">
                                    <option value="">Tất cả</option>
                                    @foreach($khoa_nhap_hoc as $item)
                                        <option value="{{$item->khoa}}" {{in_array(((string)$item->khoa), request('khoa_hoc', [])) ? 'selected':null}}>{{$item->khoa}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-2 form-group d-flex align-items-end">
                                <button type="submit" class="btn btn-primary" style="height: 36px">Xuất dữ liệu</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#term_id').select2({
            placeholder: "--- Chọn kỳ ---",
            allowClear: true,
        });
        $('#khoa_hoc').select2({
            placeholder: "--- Khóa học ---",
            allowClear: true,
        });

    </script>
@endsection
