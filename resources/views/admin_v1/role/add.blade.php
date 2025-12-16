@extends('layouts.admin_v1.main')
@section('title', 'Thêm vai trò')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Người dùng</a>
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Vai trò</span>
@endsection
@section('content')
    <form action="{{ route('admin.role.store') }}" method="post">
        @csrf
        <div class="row">
            <div class="col-lg-12">
                @if($errors->any())
                    <div class="alert alert-danger alert-bold" role="alert">
                        <div class="alert-text">
                            @foreach($errors->all() as $error)
                                {{ $error }}<br>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            <div class="col-lg-4">
                <div class="kt-portlet kt-portlet--mobile">
                    <div class="kt-portlet__body">
                        <div class="form-group">
                            <label for="role_name">Tên <span class="kt-font-danger">*</span></label>
                            <input id="role_name" name="role_name" type="text" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="role_description">Mô tả <span class="kt-font-danger">*</span></label>
                            <textarea name="role_description" id="role_description" rows="5" class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="kt-checkbox kt-checkbox--tick kt-checkbox--success">
                                <input name="is_active" value="1" type="checkbox" checked>Kích hoạt
                                <span></span>
                            </label>
                        </div>
                        <button class="btn btn-primary">Tạo mới</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="kt-portlet kt-portlet--mobile">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title">
                                Danh sách quyền
                            </h3>
                        </div>
                    </div>
                    <div class="kt-portlet__body">
                        @if(session('status'))
                            <div class="alert alert-solid-{{ session('status')['type'] }} alert-bold" role="alert">
                                <div class="alert-text">{{ session('status')['messages'] }}</div>
                            </div>
                        @endif
                        <table class="table" id="table-content">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Tiêu đề</th>
                                <th>Key</th>
                                <th>Chú thích</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($permissions as $permission)
                                <tr>
                                    <td>
                                        <label class="kt-checkbox kt-checkbox--single kt-checkbox--solid">
                                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" class="kt-checkable">
                                            <span></span>
                                        </label>
                                    </td>
                                    <td>{{ $permission->permission_title }}</td>
                                    <td>{{ $permission->permission_name }}</td>
                                    <td>{{ $permission->permission_description }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
         </div>
    </form>
@endsection
