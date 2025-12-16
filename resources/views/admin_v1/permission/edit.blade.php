@extends('layouts.admin_v1.main')
@section('title', 'Chỉnh sửa quyền hạn')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Người dùng</a>
@endsection
@section('content')
    <form action="{{ route('admin.permission.store') }}" method="post">
        @csrf
        <input type="hidden" name="id" value="{{ $permission->id }}">
        <div class="row">
            <div class="col-lg-12">
                @if(session('status'))
                    <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                        <div class="alert-text">{{ session('status')['messages'] }}</div>
                    </div>
                @endif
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
                            <label for="permission_title">Tiêu đề <span class="kt-font-danger">*</span></label>
                            <input id="permission_title" name="permission_title" type="text" class="form-control" value="{{ $permission->permission_title }}">
                        </div>
                        <div class="form-group">
                            <label for="permission_name">Gate key <span class="kt-font-danger">*</span></label>
                            <input id="permission_name" name="permission_name" type="text" class="form-control" value="{{ $permission->permission_name }}">
                        </div>
                        <div class="form-group">
                            <label for="route_name">Route name <span class="kt-font-danger">*</span></label>
                            <input id="route_name" name="route_name" type="text" class="form-control" value="{{ $permission->route_name }}">
                        </div>
                        <div class="form-group">
                            <label for="permission_description">Mô tả <span class="kt-font-danger">*</span></label>
                            <textarea name="permission_description" id="permission_description" rows="5" class="form-control">{{ $permission->permission_description }}</textarea>
                        </div>
                        <button class="btn btn-success">Lưu lại</button>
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
                        <table class="table" id="table-content">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Tiêu đề</th>
                                <th>Key</th>
                                <th>Mô tả</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($permissions as $permission)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $permission->permission_title }}</td>
                                    <td>{{ $permission->permission_name }}</td>
                                    <td>{{ $permission->permission_description }}</td>
                                    <td>
                                        <span class="dropdown">
                                            <a href="#" class="btn btn-sm btn-clean btn-icon btn-icon-md" data-toggle="dropdown" aria-expanded="true">
                                              <i class="la la-ellipsis-h"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href=""><i class="la la-edit"></i> Chỉnh sửa</a>
                                                <a class="dropdown-item kt-bg-danger kt-font-light" href=""><i class="la la-trash kt-font-light"></i> Xoá</a>
                                            </div>
                                        </span>
                                    </td>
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
@section('js')
    <script>
        $('.table').DataTable({});
    </script>
@endsection
