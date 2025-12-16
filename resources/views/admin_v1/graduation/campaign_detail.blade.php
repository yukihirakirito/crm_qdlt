@extends('layouts.admin_v1.main')
@section('title', 'Quản lý đợt tốt nghiệp')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Danh sách</a>
@endsection
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__body">
                    <form action="{{route('admin.graduation.campaign.store')}}" method="post">
                        @csrf
                        <input type="hidden" name="campaign_id" value="{{$campaign->id}}">
                        <input type="hidden" name="locked" value="{{$campaign->locked}}">
                        <input type="hidden" name="locked_campus" value="{{$campaign->locked_campus}}">
                        <input type="hidden" name="is_freeze" value="{{$campaign->freeze}}">
                        <input type="hidden" name="dropout_id" value="{{$campaign->dropout_id}}">
                        <input type="hidden" name="campus_code" value="{{$campaign->campus_code}}">
                        <div class="row">
                            <div class="col-lg-4 col-md-12">
                                <div class="row font-weight-bold" style="font-size: 15px;">
                                    <div class="col-lg-6 col-md-6">
                                        <span>Pháp nhân: </span>
                                    </div>
                                    <div class="col-lg-6 col-md-6 text-right">
                                        <span class="text-success">{{ $campaign->Legal_entity == 1 ? 'Trường':'Khối' }}</span>
                                    </div>
                                </div>
                                <div class="row font-weight-bold" style="font-size: 15px;">
                                    <div class="col-lg-6 col-md-6">
                                        <span>Chốt dữ liệu: </span>
                                    </div>
                                    <div class="col-lg-6 col-md-6 text-right">
                                        <span class="text-{{ $campaign->locked ? 'success':'danger' }}">{{ $campaign->locked ? 'Đã chốt':'Chưa chốt' }}</span>
                                    </div>
                                </div>
                                <div class="row font-weight-bold" style="font-size: 15px;">
                                    <div class="col-lg-6 col-md-6">
                                        <span>Đóng băng dữ liệu: </span>
                                    </div>
                                    <div class="col-lg-6 col-md-6 text-right">
                                        <span class="text-{{ $campaign->freeze ? 'success':'danger' }}">{{ $campaign->freeze ? 'Đã đóng băng':'Chưa đóng băng' }}</span>
                                    </div>
                                </div>
                                <div class="row font-weight-bold" style="font-size: 15px;">
                                    <div class="col-lg-6 col-md-6">
                                        <span>Cập nhật quyết định: </span>
                                    </div>
                                    <div class="col-lg-6 col-md-6 text-right">
                                        <span class="text-{{ $campaign->dropout_id ? 'success':'danger' }}">{{ $campaign->dropout_id ? 'Đã cập nhật':'Chưa cập nhật' }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-12 component_datatable">
                                    @if ($campaign->locked)
                                        <button type="submit" name="lock_campus" value="-1" class="btn btn-danger btn-block">Mở chốt dữ liệu</button>
                                    @else
                                        <button type="submit" name="lock" value="1" class="btn btn-warning btn-block">Chốt dữ liệu</button>
                                    @endif
                                    @if($campaign->freeze)
                                        <button type="submit" name="freeze" value="-1" class="btn btn-danger btn-block">Mở đóng băng</button>
                                    @else
                                        <button type="submit" name="freeze" value="1" class="btn btn-warning btn-block">Đóng băng dữ liệu</button>
                                    @endif
                            </div>
                            <div class="col-lg-3 col-md-12">
                                <button class="btn btn-success btn-block btn-create-transcipt">Tạo bảng điểm</button>
                                <a href="{{route('admin.graduation.export', ['campaign_id' => $campaign->id])}}" class="btn btn-primary btn-block">DSSV xét tốt nghiệp</a>
                                <a href="{{route('admin.graduation.export.bang_diem_doi_soat.all', ['campaign_id' => $campaign->id])}}" class="btn btn-primary btn-block">Bảng điểm đối soát</a>
                                <a href="{{route('admin.graduation.export.bang_diem_excel', ['campaign_id' => $campaign->id])}}" class="btn btn-primary btn-block">Bảng điểm đối soát theo môn</a>
                            </div>
                            @php
                                $termArr = call_user_func(function () use ($terms) {
                                    $res = [];
                                    foreach ($terms as $key => $value) {
                                        $res[$value->id] = $value->toArray();
                                    }

                                    return $res;
                                });
                            @endphp
                            <div class="col-lg-3 col-md-12">
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label for="">Cập nhật quyết định</label>
                                        <select name="so_quyet_dinh" id="so_quyet_dinh" class="form-control w-100">
                                            <option value="">Chọn quyết định</option>
                                            @foreach($so_quyet_dinh as $item)
                                                <option value="{{$item->id}}" {{$campaign->dropout_id == $item->id ? 'selected':null}}>{{ ('[' . $termArr[$item->term_id]['term_name'] . '] - ' . $item->so_quyet_dinh) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @if($campaign->decision_id === null)
                                        <div class="form-group col-12">
                                            <button type="button" data-toggle="modal" data-target="#filterModal" class="btn btn-primary btn-add-decision" style="margin-top: 25px; width: 100%;">Thêm quyết định</button>
                                        </div>
                                    @endif
                                </div>
                                @if($campaign->dropout_id === null && $campaign->locked)
                                    <button type="submit" name="update_dropout" value="1" class="btn btn-success btn-block">Cập nhật quyết định</button>
                                @else
                                    @if($campaign->dropout_id === null)
                                        <span class="kt-font-boldest kt-font-danger">Cần chốt mới có thể cập nhật QĐ</span>
                                    @else
                                        <span class="kt-font-boldest kt-font-success">Đã cập nhật quyết định</span>
                                    @endif
                                @endif
                                @if($campaign->freeze)
                                    <div class="kt-separator kt-separator--space-lg kt-separator--border-dashed"></div>
                                    <div class="form-group">
                                        <label for="">Chọn ngành in bảng điểm</label>
                                        <select name="nganh" id="nganh" class="form-control">
                                            <option value="">Tất cả</option>
                                            @foreach($nganh as $item)
                                                <option value="{{$item->nganh_in_bang}}">{{$item->nganh_in_bang}}</option>
                                            @endforeach
                                        </select>
                                        <label for="">page in bằng (mỗi page 300)</label>
                                        <select name="page_print" id="page_print" class="form-control">
                                            @for ($i = 0; $i < ceil(count($users) / 300); $i++)
                                                <option value="{{ ($i + 1) }}">Trang thứ {{ $i + 1 }}</option>
                                            @endfor
                                        </select>
                                        <button type="submit" name="export_pdf" value="1" class="btn btn-primary btn-block" style="margin-top: 5px">In bảng điểm (PDF)</button>
                                        <button type="submit" name="export_pdf2" value="1" class="btn btn-primary btn-block" style="margin-top: 5px">In bảng điểm - thang 10 (PDF)</button>
                                        <button type="submit" name="export_pdf4" value="1" class="btn btn-primary btn-block" style="margin-top: 5px">In bảng điểm - thang 4 (PDF)</button>
                                        <button type="submit" name="export_pdf3" value="1" class="btn btn-primary btn-block" style="margin-top: 5px">In bảng điểm - Kiểm tra</button>
                                        <a href="{{route('admin.graduation.exportSoGoc', ['campaign_id' => $campaign->id])}}" class="btn btn-primary btn-block" style="margin-top: 5px">Tải xuống sổ điểm gốc</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Mã sinh viên</th>
                                <th>Họ và tên</th>
                                <th>Khoá nhập <br>học</th>
                                <th>Quy chế <br>đào tạo</th>
                                <th>Số tín chỉ đạt/<br>Tổng số tín chỉ</th>
                                <th>Điểm tốt nghiệp <br>(thang 10)</th>
                                <th>Điểm tốt nghiệp <br>(thang 4)</th>
                                <th>Tiến độ</th>
                                <th>Hạng tốt nghiệp</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$user->user_code}}</td>
                                    <td>{{$user->full_name}}</td>
                                    <td>{{$user->khoa_nhap_hoc}}</td>
                                    <td>{{$campaign->training_regulations == "DH" ? "Đại học" : "Cao Đẳng" }}</td>
                                    <td>{{$user->tin_chi_dat}} / {{$user->tong_tin_chi}}</td>
                                    <td>{{$user->diem_tot_nghiep}}</td>
                                    <td>{{$user->diem_tot_nghiep_thang_4}}</td>
                                    <td>{{$user->loai_hoc}}</td>
                                    <td class="kt-font-boldest {{$user->mon_chua_dat > 0 ? 'kt-font-danger':''}}">{{$user->mon_chua_dat > 0 ? 'Chưa đạt':$user->loai_tot_nghiep}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="filterModal" tabindex="-1" data-keyboard="false" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class=" modal-lg modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Thêm quyết định tốt nghiệp</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{route('admin.graduation.campaign.add_decision')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="campaign_id" value="{{$campaign->id}}">
                        <div class="form-group">
                            <label for="inputTerm">Kỳ</label>
                            <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                                @foreach($terms as $term)
                                    <option value="{{$term->id}}" {{ (($campaign->term_id ?? "") == $term->id ? 'selected' : "") }} >{{$term->term_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Số quyết định</label><span class="kt-font-danger">*</span>
                            <input type="text" class="form-control" name="so_quyet_dinh" id="so_quyet_dinh" value="{{old('so_quyet_dinh')}}">
                        </div>
                        <div class="form-group">
                            <label for="">Quyết định từ</label><span class="kt-font-danger">*</span>
                            <select name="quyet_dinh_tu" class="form-control">
                                <option value="{{ env('CAMPUS_NAME') }}" {{old('quyet_dinh_tu') == env('CAMPUS_NAME') ? 'selected':null}}>{{ env('CAMPUS_NAME') }}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Người ký</label><span class="kt-font-danger">*</span>
                            <select name="nguoi_ky" class="form-control">
                                <option value="{{ env('HEADMASTER_NAME') }}" selected> {{ env('HEADMASTER_NAME')}} </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Ngày ký</label><span class="kt-font-danger">*</span>
                            <input type="text" autocomplete="off" class="form-control" name="drop_out_date" id="ngay_ky" value="{{old('drop_out_date')}}">
                        </div>
                        <div class="form-group">
                            <label for="">File quyết định</label><span class="kt-font-danger">*</span>
                            <input type="file" class="form-control" name="file" accept=".pdf">
                            <small>Chỉ được tải lên pdf</small>
                        </div>
                        <div class="form-group">
                            <label for="">Ngày có hiệu lực</label><span class="kt-font-danger">*</span>
                            <input type="text" autocomplete="off" class="form-control" name="date_affected" id="date_affected" value="{{old('date_affected')}}">
                        </div>
                        <div class="form-group">
                            <label for="">Ghi chú</label>
                            <textarea name="note" id="" rows="3" class="form-control">{{old('note')}}</textarea>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Thêm quyết định</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $(function () {
           $('[data-toggle="popover"]').popover()
        })
        $('#element').popover('show');
        $('#ngay_ky, #date_affected').datepicker({
            format:'yyyy-mm-dd',
            todayHighlight: true,
        });

        $('#so_quyet_dinh').inputmask({mask:"9",repeat:10,greedy:!1})

        $('.btn-create-transcipt').click(function (e) { 

            e.preventDefault();
            $.ajax({
                type: "POST",
                dataType: "json",
                url: '{{ route('admin.graduation.campaign.createTranscipt') }}',
                data: {
                    '_token': '{{ csrf_token() }}',
                    'campaign_id': '{{$campaign->id}}',
                },
                beforeSend: function(){
                    $('.btn-create-transcipt').addClass('disabled')
                    .text('Đang tiến hành tạo sổ điểm đóng băng.... ');
                    KTApp.block('.component_datatable', {
                        overlayColor: '#000000',
                        type: 'v2',
                        state: 'success',
                        message: 'Đang Xử lý dữ liệu (Quá trình có thể diễn ra lâu, vui lòng không tải lại trang) ...'
                    });
                },
                success: function ( data ) {
                    $('.btn-create-transcipt').removeClass('disabled')
                    .text('Kéo toàn bộ sinh viên')
                    KTApp.unblock('.component_datatable');
                    alert(data.message);
                    table.ajax.reload();
                }, 
                error: function ( data ) {
                    $('.btn-create-transcipt').removeClass('disabled')
                    .text('Kéo toàn bộ sinh viên');
                    KTApp.unblock('.component_datatable');
                    alert(data.responseJSON.message);
                }
            });
        });
        function makingDownRankGraduate(user) {
            $.ajax({
                type: "POST",
                dataType: "json",
                url: '{{ route('admin.graduation.campaign.down_rank_graduate') }}',
                data: {
                    '_token': '{{ csrf_token() }}',
                    'user': user,
                },
                beforeSend: function(){
                    $('.btn_confirm_down').addClass('disabled')
                    .text('Đang tiến hành hạ loại sinh viên.... ');
                    KTApp.block('table-responsive', {
                        overlayColor: '#000000',
                        type: 'v2',
                        state: 'success',
                        message: 'Đang Xử lý dữ liệu (Quá trình có thể diễn ra lâu, vui lòng không tải lại trang) ...'
                    });
                },
                success: function ( data ) {
                    console.log(1, data);
                    $('.btn_confirm_down').removeClass('disabled')
                    .text('Xác định')
                    KTApp.unblock('table-responsive');
                    alert('Hạ loại tốt nghiệp thành công');
                    location.reload();
                }, 
                error: function ( data ) {
                    console.log(1, data);
                    $('.btn_confirm_down').removeClass('disabled')
                    .text('Xác định')
                    KTApp.unblock('table-responsive');
                    alert(data.responseJSON.message);
                    // console.log(2, data);
                }
            });
        };
    </script>
@endsection
