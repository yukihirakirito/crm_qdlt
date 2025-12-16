@extends('layouts.admin_v1.main')
@section('title', 'Quản lý vai trò')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Người dùng</a>
@endsection
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Danh sách vai trò
                    </h3>
                </div>
                <div class="kt-portlet__head-toolbar">
                    <div class="kt-portlet__head-actions">
                        <a href="{{ route('admin.role.add') }}" class="btn btn-outline-success btn-pill btn-sm btn-icon btn-icon-md">
                            <i class="flaticon2-plus"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="kt-portlet__body">
                <div class="kt-notification kt-notification--fit">
                    @foreach($roles as $role)
                        <div class="kt-notification__item">
                            <div class="kt-notification__item-icon {{ request('role_id') == $role->id ? 'kt-font-boldest':null }}">
                                {{ $loop->iteration }}
                            </div>
                            <a href="?role_id={{ $role->id }}" class="kt-notification__item-details">
                                <div class="kt-notification__item-title {{ request('role_id') == $role->id ? 'kt-font-boldest':null }}">
                                    {{ $role->role_name }} {{ "($role->total_permission quyền)" }}
                                </div>
                            </a>
                            <div class="kt-notification__item-icon {{ request('role_id') == $role->id ? 'kt-font-boldest':null }}">
                                <span class="dropdown">
                                    <a href="#" class="btn btn-sm btn-clean btn-icon btn-icon-md" data-toggle="dropdown" aria-expanded="true">
                                      <i class="la la-ellipsis-h"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item" href="{{ route('admin.role.edit', ['id' => $role->id]) }}"><i class="la la-edit"></i> Chỉnh sửa</a>
                                    </div>
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Người dùng thuộc vai trò
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Tên đăng nhập</th>
                        <th>Họ và tên</th>
                        <th>Email</th>
                        <th>Hành động</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($user_roles as $user_role)
                        @if ($user_role->user)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $user_role->user_login }}</td>
                                <td>{{ $user_role->user->fullname() }}</td>
                                <td>{{ $user_role->user->user_email }}</td>
                                <td>
                                    <a href="{{ route('admin.role.user.delete') }}?id={{ $user_role->id }}&user_login={{ $user_role->user_login }}" class="kt-font-danger"><i class="flaticon2-trash"></i></a>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                    </tbody>
                </table>
                {{ $user_roles->appends(['role_id' => request('role_id')])->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
