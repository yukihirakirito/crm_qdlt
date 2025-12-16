@extends('layouts.admin_v1.main')
@section('title', 'Xác nhận thanh toán')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Quản lý phí</a>
@endsection
@section('content')
    <div class="row">
        <div class="col-lg-10">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__body">
                    @if(session('status'))
                        <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                            <div class="alert-text">{{ session('status')['messages'] }}</div>
                        </div>
                    @endif
                    <form action="{{route('admin.fee.transaction.confirm')}}" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{$transaction->id}}">
                        <input type="hidden" name="user_code" value="{{$transaction->user_code}}">
                        <input type="hidden" name="user_login" value="{{$transaction->user_id}}">
                        <input type="hidden" name="service_id" value="{{$transaction->service->id}}">
                        <div class="form-group">
                            <label class="kt-font-bolder">Loại dịch vụ:</label>
                            <p class="form-control-static">{{$transaction->service->title}}</p>
                        </div>
                        <div class="form-group">
                            <label class="kt-font-bolder">Tên đăng nhập:</label>
                            <p class="form-control-static">{{$transaction->user_id}}</p>
                        </div>
                        <div class="form-group">
                            <label class="kt-font-bolder">Họ và tên:</label>
                            <p class="form-control-static">{{$transaction->full_name}}</p>
                        </div>
                        <div class="form-group">
                            <label class="kt-font-bolder">Tổng phí:</label>
                            <p class="form-control-static">{{number_format($transaction->cost)}}</p>
                        </div>
                        @if($transaction->service->id == 23)

                            <div class="form-group">
                                <label class="kt-font-bolder">Thi lại thành phần:</label><br>
                                @foreach ($transaction->serviceRegister as $register)
                                <span class="form-control-static">{{$register->subject_name}} - {{$register->relearn_type}}</span><br>
                                @endforeach
                            </div>

                        @endif
                        @if($transaction->type == 2)
                        <div class="form-group">
                            <label class="kt-font-bolder">Chi tiết:</label>
                            <table class="table table-striped table-responsive">
                                <tr>
                                    <th>#</th>
                                    <th>Mã môn</th>
                                    <th>Mã chuyển đổi</th>
                                    <th>Tên môn</th>
                                    <th>Ca dự kiến</th>
                                    <th>Giá</th>
                                    <th>Giảm</th>
                                </tr>
                                @foreach($transaction->serviceRegister as $item)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$item->subject_code}}</td>
                                        <td>{{$item->skill_code}}</td>
                                        <td>{{$item->subject_name}}</td>
                                        <td>{{$item->slot}}</td>
                                        <td>{{number_format($item->cost)}}</td>
                                        <td>{{number_format($item->discount)}}</td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                        @endif
                        <div class="form-group">
                            <label class="kt-font-bolder">Nhập số hoá đơn <span class="kt-font-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Nhập số hoá đơn" name="invoice_id" required>
                        </div>
                        <div class="form-group">
                            <label class="kt-font-bolder">Nhập chú thích (nếu có)</label>
                            <textarea class="form-control" rows="3" name="note"></textarea>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-success btn-block">Xác nhận đã thanh toán</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('js')
    <script>
    </script>
@endsection
