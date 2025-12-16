@extends('layouts.admin_v1.main')
@section('title', 'Sửa vai trò')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Người dùng</a>
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Vai trò</span>
@endsection
@section('content')
    <form action="{{ route('admin.role.store') }}" method="post">
        @csrf
        <input type="hidden" name="id" value="{{ $role->id }}">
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
            <div class="col-lg-3">
                <div class="kt-portlet kt-portlet--mobile">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title">Thông tin vai trò</h3>
                        </div>
                    </div>
                    <div class="kt-portlet__body">
                        <div class="form-group">
                            <label for="role_name">Tên vai trò <span class="kt-font-danger">*</span></label>
                            <input id="role_name" name="role_name" type="text" 
                                   class="form-control" value="{{ $role->role_name }}" placeholder="Nhập tên vai trò">
                        </div>
            
                        <div class="form-group">
                            <label for="role_description">Mô tả <span class="kt-font-danger">*</span></label>
                            <textarea name="role_description" id="role_description" 
                                      rows="4" class="form-control" placeholder="Mô tả ngắn gọn về vai trò">{{ $role->role_description }}</textarea>
                        </div>
            
                        <div class="form-group">
                            <label class="kt-checkbox kt-checkbox--tick kt-checkbox--success">
                                <input name="is_active" value="1" type="checkbox" {{ $role->is_active ? 'checked':null }}>
                                Kích hoạt
                                <span></span>
                            </label>
                        </div>
                    </div>
                </div>
            
                <div class="kt-portlet kt-portlet--mobile mt-4">
                    <div class="kt-portlet__head">
                      <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">Thành viên</h3>
                      </div>
                    </div>
                  
                    <div class="kt-portlet__body">
                      <div class="form-group mb-3">
                        <label for="users">Thêm thành viên mới</label>
                        <select name="users[]" id="users" class="form-control" multiple>
                          @foreach($allUsers as $user)
                            <option value="{{ $user->user_login }}">
                              {{ $user->user_login }}
                            </option>
                          @endforeach
                        </select>
                        <small class="form-text text-muted"><i>Tìm kiếm theo tên đăng nhập. Bỏ chọn để loại bỏ.</i></small>
                      </div>
                  
                        <label>Danh sách thành viên đã chọn:</label>
                        <div id="selected-users" class="mb-2">
                            @foreach($selectedUsers as $su)
                            <span class="badge badge-light border m-1 p-2" data-id="{{ $su->id }}">
                                {{ $su->user_login }}
                                <a href="#" class="remove-user text-danger ml-2" data-id="{{ $su->id }}" title="Bỏ" onclick="removeUser({{ $su->id }})">×</a>
                            </span>
                            @endforeach
                            <select name="remove_users[]" id="remove_users" class="form-control" hidden></select>
                        </div>
                      <div class="mt-4 text-center">
                          <button class="btn btn-success btn-block"><i class="fa-solid fa-floppy-disk"></i>  Lưu lại</button>
                      </div>
                    </div>
                  </div>
            </div>
            

            <div class="col-lg-9">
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
                                <th>Nhóm chức năng cấp 1</th>
                                <th>Nhóm chức năng cấp 2</th>
                                <th>Nhóm chức năng cấp 3</th>
                                <th>Hành động</th>
                                <th>Mã quyền</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($permissions as $permission)
                                <tr>
                                    <td>
                                        <label class="kt-checkbox kt-checkbox--single kt-checkbox--solid">
                                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" class="kt-checkable" {{ $permission->check ? 'checked':null }}>
                                            <span></span>
                                        </label>
                                    </td>
                                    <td>{{ $permission->level_1 }}</td>
                                    <td>{{ $permission->level_2 }}</td>
                                    <td>{{ $permission->level_3 }}</td>
                                    <td>{{ $permission->action }}</td>
                                    <td>{{ $permission->code }}</td>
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
    let selectedUsers = {!! json_encode($selectedUsers) !!};
    $('#users').select2({
        tags: false,
        placeholder: 'Tìm và chọn thành viên...',
        allowClear: true,
        width: '100%',
    });

    function removeUser(id) {
        let remove_user = selectedUsers.find(user => user.id === id);
        selectedUsers = selectedUsers.filter(user => user.id !== id);
        $('#selected-users').find('.remove-user[data-id="' + id + '"]').parent().remove();
        $('#remove_users').append('<option value="' + remove_user.user_login + '" selected>' + remove_user.user_login + '</option>');
    }
</script>
@endsection
