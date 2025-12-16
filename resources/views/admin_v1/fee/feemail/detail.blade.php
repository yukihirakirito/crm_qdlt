@extends('layouts.admin_v1.main')
@section('title', 'Chi tiết mail phí')
@php
    $userOrigin = $feeMail->user;
@endphp
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Chi tiết Mail phí
                    </h3>
                </div>
                <div class="kt-portlet__head-toolbar">
                    <div class="kt-portlet__head-actions">
                        <button class="btn btn-primary send-mail-by-id" >Gửi mail</button>
                    </div>
                </div>
            </div>
            <div class="kt-portlet__body">
                <div class="row">
                    <div class="col-md-7 col-lg-7">
                        {{-- <h4 class="mb-4">Thông tin</h4> --}}
                        <form class="needs-validation" novalidate="">
                            <div class="row g-3">
                                <div class="mb-3 col-sm-12">
                                    <h4>Thông tin sinh viên</h4>
                                </div>
                                <div class="mb-3 col-sm-6">
                                    <label for="user_code" class="form-label">Mã sinh viên: </label>
                                    <input type="text" class="form-control" disabled id="user_code" placeholder="" value="{{$feeMail->user_login}}">
                                </div>
                                <div class="mb-3 col-sm-6">
                                    <label for="user_login" class="form-label">Tên Đăng Nhập: </label>
                                    <input type="text" class="form-control" disabled id="user_login" placeholder="" value="{{$feeMail->user_code}}">
                                </div>
                                <div class="mb-3 col-12">
                                    <label for="username" class="form-label">Họ và tên</label>
                                    <div class="input-group has-validation">
                                        <input type="text" class="form-control" disabled value="{{ ($userOrigin->full_name ?? "") }}">
                                    </div>
                                </div>
                                <div class="mb-3 col-12">
                                    <label for="email" class="form-label">Email <span class="text-muted">(Optional)</span></label>
                                    <div class="input-group has-validation">
                                        <input type="text" class="form-control" disabled value="{{ ($userOrigin->user_email ?? "") }}">
                                    </div>
                                </div>
                                <div class="mb-3 col-12">
                                    <label for="phone" class="form-label">SĐT</label>
                                    <input type="text" class="form-control" id="phone" disabled value="{{ ($userOrigin->user_telephone ?? "") }}">
                                </div>
                            </div>
                            <hr class="my-4">
                            <div class="mb-3 col-sm-12">
                                <h4>Thông tin Phí kỳ</h4>
                            </div>

                            <div class="row gy-3">
                                <div class="col-6">
                                    <label for="cc-name" class="form-label">Học kỳ</label>
                                    <input type="text" class="form-control" disabled value="{{ $feeMail->term_name }}">
                                </div>
                                <div class="col-6">
                                    <label for="cc-name" class="form-label">Mã ngành</label>
                                    <input type="text" class="form-control" disabled value="{{ $feeMail->brand_code }}">
                                </div>
                                <div class="col-md-12">
                                    <label for="cc-name" class="form-label">Kỳ thu phí</label>
                                    <input type="text" class="form-control" disabled value="{{ $feeMail->ki_thu }}">
                                </div>
                                <div class="col-md-12">
                                    <div class="mt-3 mb-3 row">
                                        <div class="col-3">Trạng Thái hoàn chốt dữ liệu: </div>
                                        @if ($feeMail->is_locked == 1)
                                            <div class="col-6 btn btn-bold btn-sm btn-font-sm btn-label-success">
                                                Đã chốt dữ
                                            </div>
                                        @else
                                            <div class="col-6 btn btn-bold btn-sm btn-font-sm btn-label-danger">
                                                Chưa chốt dữ liệu
                                            </div>
                                        @endif
                                    </div>
                                    <div class="mt-3 mb-3 row">
                                        <div class="col-3">Trạng Thái hoàn thành phí: </div>
                                        @if ($feeMail->status_fee == 1)
                                            <div class="col-6 btn btn-bold btn-sm btn-font-sm btn-label-success">
                                                Đã hoàn thành
                                            </div>
                                        @else
                                            <div class="col-6 btn btn-bold btn-sm btn-font-sm btn-label-danger">
                                                Chưa hoàn thành
                                            </div>
                                        @endif
                                    </div>
                                    <div class="mt-3 mb-3 row">
                                        <div class="col-3">Trạng Thái hoàn thành phí tiếng anh: </div>
                                        @if ($feeMail->english_status > 0)
                                            <div class="col-6 btn btn-bold btn-sm btn-font-sm btn-label-success">
                                                {{ (\App\Models\Fee\FeeMail::LIST_STATUS_ENGLISH[$feeMail->english_status] ?? "Đã Hoàn thành") }}
                                            </div>
                                        @else
                                            <div class="col-6 btn btn-bold btn-sm btn-font-sm btn-label-danger">
                                                Chưa xử lý
                                            </div>
                                        @endif
                                        <div class="col-3">
                                            @if (\App\Models\Fee\FeeMail::STATUS_ENGLISH_PROCES_REFUND == $feeMail->english_status)
                                                <button class="btn btn-primary check-english-data" type="submit">Kiểm tra lớp</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 mt-4 row">
                                    <label class="col-3 form-label">Học phí phải đóng:</label>
                                    <div class="col-6 number_amount font-weight-bold" >{{ $feeMail->amount }}</div>
                                </div>
                                <div class="col-md-12 mt-4 row">
                                    <label class="col-3 form-label">Phí học kỳ:</label>
                                    <div class="col-6 number_hoc_ky font-weight-bold" >{{ $feeMail->hoc_ky }}</div>
                                </div>
                                <div class="col-md-12 mt-4 row">
                                    <label class="col-3 form-label">Phí Tiếng anh:</label>
                                    <div class="col-6 number_tieng_anh font-weight-bold" >{{ $feeMail->tieng_anh }}  -  LV{{ $feeMail->english_level }}</div>
                                </div>
                            </div>
                            
                            
                            <div class="form-check">
                                <input type="checkbox" name="vuot_ky" value="1" {{ ($feeMail->vuot_ky == 1 ? 'checked' : '') }} class="form-check-input" id="check-vuot-ky">
                                <label class="form-check-label" for="check-vuot-ky">Vượt kỳ</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" name="discount_english" value="1" {{ ($feeMail->discount_english == 1 ? 'checked' : '') }} class="form-check-input" id="save-info">
                                <label class="form-check-label" for="save-info">Giảm 50% học phí tiếng anh cho kỳ tới</label>
                            </div>
                            <hr class="my-4">
                            {{-- <button class="w-100 btn btn-primary btn-lg" type="submit">Cập nhập</button> --}}
                            <button class="btn btn-primary" disabled type="submit">Cập nhập (Chức năng đang cập nhập)</button>
                        </form>
                    </div>
                    <div class="col-md-5 col-lg-5">
                        <h4 class="mb-4">
                            <span class="text-primary">Lịch sử xử lý</span>
                        </h4>
                        <ul class="list-group mb-4 border" style="min-height: 50px">
                            @foreach (($feeMailLogs ?? []) as $item)
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-5 border-right">
                                            <h5 >Mô tả: <span class="font-weight-bold">{{ $item->description }}</span></h5>
                                            <div class="mt-3">Người thực hiện : <span class="font-weight-bold">{{ $item->auth }}</span></div>
                                            <div class="mt-3">Hành động : <span class="font-weight-bold">{{ $item->action }}</span></div>
                                            <div class="mt-3">Thời gian xử lý: <span class="font-weight-bold">{{ $item->created_at->format('d/m/Y H:i:s') }}</span></div>
                                            <div class="mt-3">IP xử lý: <span class="font-weight-bold">{{ $item->id_action }}</span></div>
                                        </div>
                                        <div class="col-7">
                                            <div>
                                                @php
                                                    $listDataLog = [];
                                                    $listDataLog = json_decode($item->data);
                                                    if (json_last_error() !== JSON_ERROR_NONE) {
                                                        $listDataLog = [];
                                                    }
                                                @endphp
                                                <div class="mt-4 font-weight-bold">Dữ liệu xử lý</div>
                                                <table class="w-100 table">
                                                    <tr>
                                                        <th>Mô tả</th>
                                                        <th>Dữ liệu</th>
                                                    </tr>
                                                    @foreach ($listDataLog as $k => $v)
                                                        <tr>
                                                            <td>{{ ($listDetailLog[$k] ?? $k) }}</td>
                                                            @if (is_numeric($v))
                                                                <td>{{ number_format($v) }}</td>
                                                            @else
                                                                <td>{{ $v }}</td>
                                                            @endif
                                                        </tr>
                                                    @endforeach
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                            {{-- <li class="list-group-item ">
                                <span>Total (USD)</span>
                                <strong>$20</strong>
                            </li> --}}
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
    <script>
        const currentUserMail = '{{ auth()->user()->user_email }}';
        $.fn.digits = function(){ 
        return this.each(function(){ 
                $(this).text( $(this).text().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,") ); 
            })
        }

        $(".number_amount").digits();
        $(".number_hoc_ky").digits();
        $(".number_tieng_anh").digits();
        $('.send-mail-by-id').click(function () {
            let idSend = '{{$feeMail->id}}';
            let _check_action = confirm("Bạn chắc chắn muốn gửi mail cho sinh viên!");
            if (_check_action == true) {
                $.ajax({
                    dataType: 'json',
                    type: 'POST',
                    url: '{{route('admin.fee.feemail.send_mail_id')}}',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "id": idSend,
                    },
                    success: function ( data ) {
                        alert(data.message);
                    }, 
                    error: function ( data ) {
                        alert(data.responseJSON.message);
                    }
                });
            }
        });
        
        $('.check-english-data').click(function(e) {
            e.preventDefault();
            let idSend = '{{$feeMail->id}}';
            $.ajax({
                dataType: 'json',
                type: 'POST',
                url: '{{route('admin.fee.feemail.check_english_fee')}}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "fee_mail_id": idSend,
                },
                success: function ( data ) {
                    console.log(1, data);
                    alert(data.message);
                    window.location.href = window.location.href;
                }, 
                error: function ( data ) {
                    alert(data.responseJSON.message);
                    console.log(2, data);
                }
            });
        });
    </script>
@endsection
@section('css')
    <style>
        .custom-lable{
            font-weight: bold;
            text-align: left;
            float: left;
        }

        .custom-imput{
            text-align:left;
            float:left;
        }
    </style>
@endsection