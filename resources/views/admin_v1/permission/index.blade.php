@extends('layouts.admin_v1.main')
@section('title', 'Quản lý quyền hạn')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Người dùng</a>
@endsection
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            Danh sách quyền theo nhóm chức năng
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <table class="table table-responsive" id="table-content">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Mã quyền</th>
                            <th>Nhóm chức năng cấp 1</th>
                            <th>Mã nhóm chức năng cấp 1</th>
                            <th>Nhóm chức năng cấp 2</th>
                            <th>Mã nhóm chức năng cấp 2</th>
                            <th>Nhóm chức năng cấp 3</th>
                            <th>Mã nhóm chức năng cấp 3</th>
                            <th>Hành động</th>
                            <th>Mã hành động</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($permissions as $permission)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $permission->code }}</td>
                                <td>{{ $permission->level_1 }}</td>
                                <td>{{ $permission->level_1_code }}</td>
                                <td>{{ $permission->level_2 }}</td>
                                <td>{{ $permission->level_2_code }}</td>
                                <td>{{ $permission->level_3 }}</td>
                                <td>{{ $permission->level_3_code }}</td>
                                <td>{{ $permission->action }}</td>
                                <td>{{ $permission->action_code }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('.table').DataTable({
            "searching": true, // Bật tính năng tìm kiếm
            "search": {
                "smart": true, // Tìm kiếm thông minh
                "regex": false, // Không dùng regex
                "caseInsensitive": true // Không phân biệt hoa thường
            }
        });
    </script>
@endsection
@section('css')
    <style>
        .dataTables_filter input {
            border: 1px solid #ccc !important;
            border-radius: 4px !important;
            padding: 5px 10px !important;
        }
        
        /* Tùy chỉnh thêm khi focus */
        .dataTables_filter input:focus {
            border-color: #007bff !important;
            outline: none !important;
            box-shadow: 0 0 5px rgba(0,123,255,0.25) !important;
        }
    </style>
@endsection
