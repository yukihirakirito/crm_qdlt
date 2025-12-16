@extends('layouts.admin_v1.main')
@section('title', 'In hàng loạt')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">In thẻ</span>
@endsection
@section('content')
<div class="row">
    <div class="col-12">
        <div class="kt-portlet">
        <form class="kt-form" action="{{route('admin.user.print_result')}}" method="post">
            @csrf
            <div class="kt-portlet__body">
                <h2>In hàng loạt thẻ sinh viên</h2>
                <div class="form-group form-group-last">
                    <label for="mssv">Nhập mã sinh viên:</label>
                    <textarea class="form-control" id="mssv" name="mssv" rows="4" placeholder="Nhập mã sinh viên, cách nhau bởi dấu phẩy ,"></textarea>
                </div>
                <div class="form-group">
                    <label for="date">Hạn sử dụng:</label>
                    <input type="text" class="form-control"  name="date" id="date" placeholder="Hạn đến (dd/mm/YYYY)">
                </div>

            </div>
            <div class="kt-portlet__foot">
                <div class="kt-form__actions">
                    <button type="submit" class="btn btn-primary"><i class="flaticon2-printer"></i> In</button>
                </div>
            </div>
        </form>
        </div>
    </div>
</div>
@endsection
