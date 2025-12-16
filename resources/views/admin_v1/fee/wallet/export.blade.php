@extends('layouts.admin_v1.main')

@section('title', 'Xuất báo cáo ví sinh viên')

@section('content')
<div class="kt-container  kt-container--fluid  kt-grid__item kt-grid__item--fluid">
    <div class="row">
        <div class="col-lg-12">
            <!--begin::Portlet-->
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            Xuất báo cáo ví sinh viên
                        </h3>
                    </div>
                </div>
                <!--begin::Form-->
                <form class="kt-form kt-form--label-right" method="GET" action="{{ route('admin.wallet.export') }}">
                    <div class="kt-portlet__body">
                        <div class="form-group row">
                            <label class="col-form-label col-lg-3 col-sm-12">Từ khóa</label>
                            <div class="col-lg-6 col-md-9 col-sm-12">
                                <input type="text" class="form-control" name="keyword" placeholder="Nhập mã SV hoặc tài khoản" value="{{ request('keyword') }}">
                                <span class="form-text text-muted">Tìm kiếm theo mã sinh viên hoặc tài khoản</span>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-lg-3 col-sm-12">Trạng thái</label>
                            <div class="col-lg-6 col-md-9 col-sm-12">
                                <select class="form-control" name="status">
                                    <option value="">Tất cả</option>
                                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Hoạt động</option>
                                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Đã khóa</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="kt-portlet__foot">
                        <div class="kt-form__actions">
                            <div class="row">
                                <div class="col-lg-3 col-md-3"></div>
                                <div class="col-lg-6 col-md-9">
                                    <button type="submit" class="btn btn-success">Xuất Excel</button>
                                    <a href="{{ route('admin.wallet.list') }}" class="btn btn-secondary">Quay lại</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!--end::Form-->
            </div>
            <!--end::Portlet-->
        </div>
    </div>
</div>
@endsection