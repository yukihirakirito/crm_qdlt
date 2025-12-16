@extends('layouts.admin_v1.main')
@section('title', 'Cập nhật trạng thái sinh viên')
@section('content')
<body>
    <div class="container mt-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-4">
                <div class="card p-3 m4-3" style="border-radius: 8px;">
                    <h4 class="mb-4">Loại quyết định</h4>
                    <ul class="list-group list-group-flush">
                        @foreach($menu as $item)
                            <li class="list-group-item {{ request()->get('type') == $item['link'] ? 'active' : '' }}" style="border-radius: 8px;">
                                <a href="?type={{ $item['link'] }}" class="d-block w-100 text-decoration-none {{ request()->get('type') == $item['link'] ? 'text-white' : 'text-dark' }}">
                                    {{ $item['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Content -->
            <div class="col-md-8">
                <div class="card p-4" style="border-radius: 8px;">
                    <h4 class="mb-4">Tạo quyết định</h4>
                    <form action="{{route('admin.dropout.store')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="">Học kỳ</label><span class="kt-font-danger">*</span>
                            <select name="term_id" class="form-control">
                                @foreach($terms as $term)
                                    <option value="{{$term->id}}" {{old('term_id') == $term->id ? 'selected':null}}>{{$term->term_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Loại quyết định</label><span class="kt-font-danger">*</span>
                            <select name="type" class="form-control">
                                @foreach($menu as $item)
                                    @if(request('type') == $item['link'])
                                    <option value="{{$item['link']}}" >{{$item['name']}}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Danh sách sinh viên</label><span class="kt-font-danger">*</span>
                            <input type="file" class="form-control" name="users" accept=".xlsx">
                            <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<a href="{{asset('/example/import/update_student_status.xlsx')}}" class="kt-link kt-font-danger"><small>Nhấn vào đây để tải xuống file mẫu</small></a>
                        </div>
                        <div class="form-group">
                            <label for="">Số quyết định</label><span class="kt-font-danger">*</span>
                            <input type="text" class="form-control" name="so_quyet_dinh" id="so_quyet_dinh" value="{{old('so_quyet_dinh')}}">
                        </div>
                        <div class="form-group ">
                            <label for="">Quyết định từ</label><span class="kt-font-danger">*</span>
                            <select name="quyet_dinh_tu" class="form-control">
                                <option value="{{ env('CAMPUS_NAME') }}" {{old('quyet_dinh_tu') == env('CAMPUS_NAME') ? 'selected':null}}>{{ env('CAMPUS_NAME') }}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Người ký</label>
                            <select name="nguoi_ky" class="form-control">
                                <option value="{{ env('HEADMASTER_NAME') }}" {{old('nguoi_ky') == env('HEADMASTER_NAME') ? 'selected':null}}>{{ env('HEADMASTER_NAME') }}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Ngày ký</label>
                            <input type="date" class="form-control" name="drop_out_date" id="ngay_ky" value="{{old('drop_out_date')}}">
                        </div>
                        <div class="form-group">
                            <label for="">File quyết định</label>
                            <input type="file" class="form-control" name="file" accept=".pdf">
                            <small>Chỉ được tải lên pdf</small>
                        </div>
                        <div class="form-group">
                            <label for="">Ngày có hiệu lực</label>
                            <input type="date" class="form-control" name="date_affected" id="date_affected" value="{{old('date_affected')}}">
                        </div>
                        <div class="form-group">
                            <label for="">Ghi chú</label>
                            <textarea name="note" id="" rows="3" class="form-control">{{old('note')}}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Tạo mới</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
@endsection

@section('js')

@endsection
