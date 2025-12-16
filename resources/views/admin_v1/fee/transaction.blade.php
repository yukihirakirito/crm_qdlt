@extends('layouts.admin_v1.main')
@section('title', 'Quản lý giao dịch')
@section('content')
    <div class="kt-portlet kt-portlet--tabs">
        <div class="kt-portlet__body">
            <form action="" method="get">
                <div class="row">
                    <div class="col-lg-10 col-md-12">
                        <div class="row">
                            <div class="col-lg-4 col-md-4 form-group">
                                <label for="">Loại dịch vụ</label>
                                <select class="form-control" name="service" id="service">
                                    @foreach($services as $service)
                                        <option value="{{$service->id}}" {{request('service') == $service->id ? 'selected':null}}>{{$service->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-4 col-md-4 form-group">
                                <label for="">Trạng thái thanh toán</label>
                                <select class="form-control" name="payment_status" id="payment_status">
                                    <option value="">Tất cả</option>
                                    <option value="-1" {{request('payment_status') == -1 ? 'selected':null}}>Chưa thanh toán</option>
                                    <option value="1" {{request('payment_status') == 1 ? 'selected':null}}>Đã thanh toán</option>
                                </select>
                            </div>
                            <div class="col-lg-4 col-md-4 form-group">
                                <label for="">Tìm kiếm</label>
                                <input name="keyword" type="text" class="form-control" placeholder="Từ khoá" value="{{ request('keyword') }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-12">
                        <label for="">Công cụ</label>
                        <button class="btn btn-primary btn-block">Lọc dữ liệu</button>
                        <a href="{{route('admin.fee.transaction', [
                            'type' => 'export',
                            'service' => request('service'),
                            'payment_status' => request('payment_status'),
                            'keyword' => request('keyword'),
                        ])}}" class="btn btn-primary btn-block">Export dữ liệu</a>
                        <a href="{{route('admin.fee.transaction.import.form')}}" class="btn btn-primary btn-block">Import dữ liệu</a>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <div class="kt-portlet">
        <div class="kt-portlet__body">
            @if(session('status'))
                <div class="alert alert-solid-{{ session('status')['type'] }} alert-bold" role="alert">
                    <div class="alert-text">{{ session('status')['messages'] }}</div>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Tên truy cập</th>
                        <th>Họ và tên</th>
                        <th>Dịch vụ</th>
                        @if(request('service') == 23)
                            <th>Thành phần</th>
                        @elseif(request('service') == 2)
                            <th>Mã môn</th>
                        @endif
                        <th>Số tiền</th>
                        <th>Thanh toán</th>
                        <th>Ngày gửi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($transactions as $transaction)
                        <tr>
                            <td>{{$transaction->id}}</td>
                            <td>{{$transaction->user_id}}</td>
                            <td>{{$transaction->full_name}}</td>
                            <td>{{$transaction->service->title}}</td>
                            @if(request('service') == 23)
                                <td>{{$transaction->subject}}</td>
                            @elseif(request('service') == 2)
                                <td>{{$transaction->subject}}</td>
                            @endif
                            <td>{{number_format($transaction->cost)}}</td>
                            <td>{{$transaction->payment_status ? 'Đã thanh toán':'Chưa thanh toán'}}</td>
                            <td>{{$transaction->temp_created_at}}</td>
                            <td>
                                @if(!$transaction->payment_status)
                                    <a href="{{ route('admin.fee.transaction.form', ['id' => $transaction->id, 'service_id' => $transaction->service->id]) }}" class="kt-link">Xử lý thanh toán</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{ $transactions->appends([
                    'keyword' => request('keyword'),
                    'service' => request('service'),
                    'payment_status' => request('payment_status'),
                ])->links() }}
            </div>
            <!--end::Section-->
        </div>
        <!--end::Form-->
    </div>
@endsection
@section('js')
    <script>

    </script>
@endsection
