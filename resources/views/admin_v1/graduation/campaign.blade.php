@extends('layouts.admin_v1.main')
@section('title', 'Đợt tốt nghiệp')
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__body">
                    <div class="row">
                        <div class="col-lg-10 col-md-12">
                            <h2>Hướng dẫn sử dụng chức năng tốt nghiệp</h2>
                            <button id="toggleButton">
                                <span>▼ Xem thêm</span>
                            </button>
                            
                            <div id="extraContent" class="hidden">
                                <p><strong>Cán bộ đóng băng dữ liệu</strong></p>
                                <p>Khi dữ liệu được đóng băng sẽ không thể thay đổi dữ liệu hiện.</p>
                                
                                <p><strong>In bảng điểm</strong></p>
                                <p>Sau khi có quyết định và cập nhật vào hệ thống, chức năng in bảng điểm sẽ hiển thị và cho phép sử dụng.</p>
                                
                                <p class="text-danger"><em>(*) Lưu ý</em></p>
                                <p>Cán bộ đào tạo cần hoàn thành đầy đủ điểm cho sinh viên trước khi tiến hành đóng băng dữ liệu.</p>
                                <p>Để cập nhật dữ liệu mới nhất ấn vào nút "Đồng Bộ", khi đã đóng băng dữ liệu sẽ không thể sử dụng chức năng này.</p>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-12">
                            <button class="btn btn-success btn-block btn-generate-graduation" data-toggle="modal" data-target="#exampleModal">Tạo đợt tốt nghiệp</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__body">
                    <div class="col-12">
                        @if($errors->any())
                            <div class="alert alert-danger alert-bold" role="alert">
                                <div class="alert-text">{{$errors->first()}}</div>
                            </div>
                        @endif
                        @if(session('success'))
                            <div class="alert alert-success alert-bold" role="alert">
                                <div class="alert-text">{{session('success')}}</div>
                            </div>
                        @endif
                    </div>
                    @if(session('status'))
                        <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                            <div class="alert-text">{{ session('status')['messages'] }}</div>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Học kỳ <br>tốt nghiệp</th>
                                <th class="text-center">Tình trạng</th>
                                <th class="text-center">Pháp nhân</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-center">Quy chế <br>đào tạo</th>
                                <th class="text-center">Đồng bộ</th>
                                <th class="text-center">Chi tiết</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($campaigns as $campaign)
                                <tr>
                                    <td class="text-center">{{$loop->iteration}}</td>
                                    <td class="text-center">{{$campaign->term_name}}</td>
                                    <td class="text-center kt-font-boldest kt-font-{{$campaign->freeze ? 'info':'danger'}}">
                                        {{$campaign->freeze ? 'Đã đóng băng':'Chưa đóng băng'}}
                                    </td>
                                    <td class="text-center">{{ ($campaign->Legal_entity == 1 ? "Trường" : "Khối") }}</td>
                                    <td class="text-center">{{$campaign->total}} sinh viên</td>
                                    <td class="text-center">{{$campaign->training_regulations}}</td>
                                    <td class="text-center">
                                        <a
                                            href="{{route('admin.graduation.campaign.find_student', 
                                                [
                                                    'campaign_id' => $campaign->id, 
                                                    'campus_code' => $campaign->campus_code, 
                                                    'training_regulations' => $campaign->training_regulations
                                                ]
                                            )}}"
                                        >
                                            <i class="fa-solid fa-rotate"></i>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        @if ($campaign->graduation_decision_id == null) 
                                            <a 
                                                href="{{route('admin.graduation.campaign.detail', 
                                                    [
                                                        'campaign_id' => $campaign->id, 
                                                        'campus_code' => $campaign->campus_code, 
                                                        'training_regulations' => $campaign->training_regulations
                                                    ]
                                                )}}"
                                            >
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                        @else
                                            <a 
                                                href="{{route('admin.graduation.new.campaign.detail', 
                                                    [
                                                        'campaign_id' => $campaign->id, 
                                                        'campus_code' => $campaign->campus_code, 
                                                        'training_regulations' => $campaign->training_regulations
                                                    ]
                                                )}}"
                                                target="_blank"
                                            >
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="kt-portlet kt-portlet--tabs kt-portlet--height-fluid">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            Xếp hạng
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <ul class="nav nav-tabs nav-tabs-line nav-tabs-bold nav-tabs-line-brand" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#kt_widget4_tab1_content" role="tab" aria-selected="true">
                                    TOP 10
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="kt_widget4_tab1_content">
                            <div class="kt-widget4">
                                @foreach($top10 as $item)
                                <div class="kt-widget4__item">
                                    <div class="kt-widget4__pic kt-widget4__pic--pic">
                                        @if($loop->iteration == 1)
                                            <i class="fa flaticon2-cup kt-font-warning"></i>
                                        @else
                                            {{$loop->iteration}}
                                        @endif
                                    </div>
                                    <div class="kt-widget4__info" style="max-width: 225px">
                                        <a href="{{route('admin.profile', ['user_code' => $item->user_code])}}" class="kt-widget4__username">
                                            {{$item->full_name}} - {{$item->user_code}}
                                        </a>
                                        <p class="kt-widget4__text">
                                            {{$item->chuyen_nganh}}
                                        </p>
                                    </div>
                                    @if($loop->iteration == 1)
                                        <span class="rounded-circle bg-success text-white diem_tot_nghiep">{{$item->diem_tot_nghiep}}</span>
                                    @elseif($loop->iteration == 2)
                                        <span class="rounded-circle bg-warning text-dark diem_tot_nghiep">{{$item->diem_tot_nghiep}}</span>
                                    @else
                                        <span class="rounded-circle bg-primary text-white diem_tot_nghiep">{{$item->diem_tot_nghiep}}</span>
                                    @endif

                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade bd-example-modal-lg" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Tạo đợt tốt nghiệp</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>
                <form action="{{ route('admin.graduation.campaign.create_new') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group row">
                            <label for="colFormLabelSm" class="col-sm-2 col-form-label col-form-label-sm">Kỳ học</label>
                            <div class="col-sm-10">
                                <select name="term_id" data-type="term_id" id="term_id" class="form-control">
                                    @foreach($terms as $term)
                                        <option value="{{$term->id}}" >{{$term->term_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">Pháp nhân<span style="color:red;">*</span></label>
                            <div class="col-sm-10">
                                <select name="Legal_entity" data-type="Legal_entity" id="Legal_entity" class="form-control">
                                    <option value="" selected>Lựa chọn pháp nhân</option>
                                    <option value="1" >Trường</option>
                                    <option value="0" >Khối</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">Quy chế đào tạo<span style="color:red;">*</span></label>
                            <div class="col-sm-10">
                                <select name="trainingRegulations" data-type="trainingRegulations" id="trainingRegulations" class="form-control">
                                    <option value="" selected>Lựa chọn quy chế đào tạo</option>
                                    <option value="CD">Cao đẳng</option>
                                    <option value="DH">Đại học</option>
                                </select>
                            </div>
                        </div>
                        {{-- <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">Danh sách sinh viên<span class="kt-font-danger">*</span></label>
                            <div class="col-sm-10">
                                <input type="file" class="form-control" name="users" accept=".xlsx">
                                <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<a href="{{asset('/example/import/update_student_status.xlsx')}}" class="kt-link kt-font-danger"><small>Nhấn vào đây để tải xuống file mẫu</small></a>
                            </div>
                        </div> --}}
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">Số quyết định</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="so_quyet_dinh" id="so_quyet_dinh" value="{{old('so_quyet_dinh')}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">Quyết định từ</label>
                            <div class="col-sm-10">
                                <select name="quyet_dinh_tu" class="form-control">
                                    <option value="{{ env('CAMPUS_NAME') }}" {{old('quyet_dinh_tu') == env('CAMPUS_NAME') ? 'selected':null}}>{{ env('CAMPUS_NAME') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">Người ký<!-- <span class="kt-font-danger">*</span> --></label>
                            <div class="col-sm-10">
                                <select name="nguoi_ky" class="form-control">
                                    <option value="{{ env('HEADMASTER_NAME') }}" selected> {{ env('HEADMASTER_NAME')}} </option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">Ngày ký<!-- <span class="kt-font-danger">*</span> --></label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="drop_out_date" id="ngay_ky" autocomplete="off" value="{{old('drop_out_date')}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">File quyết định<!-- <span class="kt-font-danger">*</span> --></label>
                            <div class="col-sm-10">
                                <input type="file" class="form-control" name="file" accept=".pdf">
                                <small>Chỉ được tải lên pdf</small>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">Ngày có hiệu lực<!-- <span class="kt-font-danger">*</span> --></label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="date_affected" id="date_affected" autocomplete="off" value="{{old('date_affected')}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">Ghi chú</label>
                            <div class="col-sm-10">
                                <textarea name="note" id="" rows="3" class="form-control">{{old('note')}}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <input type="submit" class="btn btn-primary" value="Thêm mới quyết định">
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#ngay_ky, #date_affected').datepicker({
            format:'yyyy-mm-dd',
            todayHighlight: true,
        });

        $('ul.select2-selection__rendered input.select2-search__field').css("width", "100%");

        $('#so_quyet_dinh').inputmask({mask:"9",repeat:10,greedy:!1})

        document.getElementById("toggleButton").addEventListener("click", function() {
            var content = document.getElementById("extraContent");
            if (content.style.display === "none" || content.classList.contains("hidden")) {
                content.style.display = "block";
                this.style.display = "none";
            } 
        });
    </script>
@endsection
@section('css')
<style>
    .diem_tot_nghiep {
        width: 40px;
        height: 40px;
        line-height: 40px;
        text-align: center;
        display: inline-block;
    }
    .hidden {
        display: none;
    }
    #toggleButton {
        background: none;
        border: none;
        color: #888; /* Màu xám mờ */
        font-size: 14px; /* Chữ nhỏ hơn */
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 6px;
        transition: color 0.3s ease;
    }

    #toggleButton:hover {
        color: #555; /* Đổi màu xám đậm hơn khi hover */
    }

    #extraContent {
        transition: max-height 0.5s ease-out;
    }
</style>
@endsection

