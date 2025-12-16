@extends('layouts.admin_v1.main')
@section('title', 'Quản lý phân quyền feedback')
@section('content')
    <div class="kt-portlet kt-portlet--tabs">
        <div class="kt-portlet__body">
            <table class="table">
                <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Slug</th>
                    <th>Nhóm môn</th>
                    <th>Chủ nhiệm bộ môn</th>
                    <th>Trưởng môn</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($roles as $role)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$role->slug}}</td>
                        <td>{{$role->name}}</td>
                        <td>{{$role->master}}</td>
                        <td>{{$role->sub_master_text}}</td>
                        <td>
                            <a href="{{ route('admin.feedback.role.edit', ['id' => $role->id]) }}"><i class="fa fa-pencil-alt"></i></a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('js')
    <script>
    </script>
@endsection
@section('css')

@endsection
