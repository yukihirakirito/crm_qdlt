@extends('layouts.admin_v1.main')
@section('title', 'Quản lý người dùng')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Thêm mới</span>
@endsection
@section('content')
    <div class="kt-portlet kt-portlet--tabs">
        <div class="kt-portlet__head">
            <div class="kt-portlet__head-toolbar">
                <ul class="nav nav-tabs nav-tabs-space-xl nav-tabs-line nav-tabs-bold nav-tabs-line-3x nav-tabs-line-brand" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#kt_user_edit_tab_1" role="tab">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                    <path d="M12.9336061,16.072447 L19.36,10.9564761 L19.5181585,10.8312381 C20.1676248,10.3169571 20.2772143,9.3735535 19.7629333,8.72408713 C19.6917232,8.63415859 19.6104327,8.55269514 19.5206557,8.48129411 L12.9336854,3.24257445 C12.3871201,2.80788259 11.6128799,2.80788259 11.0663146,3.24257445 L4.47482784,8.48488609 C3.82645598,9.00054628 3.71887192,9.94418071 4.23453211,10.5925526 C4.30500305,10.6811601 4.38527899,10.7615046 4.47382636,10.8320511 L4.63,10.9564761 L11.0659024,16.0730648 C11.6126744,16.5077525 12.3871218,16.5074963 12.9336061,16.072447 Z" fill="#000000" fill-rule="nonzero"></path>
                                    <path d="M11.0563554,18.6706981 L5.33593024,14.122919 C4.94553994,13.8125559 4.37746707,13.8774308 4.06710397,14.2678211 C4.06471678,14.2708238 4.06234874,14.2738418 4.06,14.2768747 L4.06,14.2768747 C3.75257288,14.6738539 3.82516916,15.244888 4.22214834,15.5523151 C4.22358765,15.5534297 4.2250303,15.55454 4.22647627,15.555646 L11.0872776,20.8031356 C11.6250734,21.2144692 12.371757,21.2145375 12.909628,20.8033023 L19.7677785,15.559828 C20.1693192,15.2528257 20.2459576,14.6784381 19.9389553,14.2768974 C19.9376429,14.2751809 19.9363245,14.2734691 19.935,14.2717619 L19.935,14.2717619 C19.6266937,13.8743807 19.0546209,13.8021712 18.6572397,14.1104775 C18.654352,14.112718 18.6514778,14.1149757 18.6486172,14.1172508 L12.9235044,18.6705218 C12.377022,19.1051477 11.6029199,19.1052208 11.0563554,18.6706981 Z" fill="#000000" opacity="0.3"></path>
                                </g>
                            </svg>                        Thông tin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="kt-portlet__body">
            <form action="{{ route('admin.user.create_user') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="tab-content">
                    <div class="tab-pane active" id="kt_user_edit_tab_1" role="tabpanel">
                        <div class="kt-form kt-form--label-right">
                            <div class="kt-form__body">
                                <div class="kt-section kt-section--first">
                                    <div class="kt-section__body">
                                        @if($errors->any())
                                            <div class="alert alert-solid-danger alert-bold" role="alert">
                                                <div class="alert-text">
                                                @foreach($errors->all() as $error)
                                                    {{ $error }}<br>
                                                @endforeach
                                                </div>
                                            </div>
                                        @endif
                                        @if(session('status'))
                                            <div class="alert alert-solid-{{ session('status')['type'] }} alert-bold" role="alert">
                                                <div class="alert-text">{{ session('status')['messages'] }}</div>
                                            </div>
                                        @endif

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_code">Mã sinh viên <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="la la-user"></i></span></div>
                                                    <input id="user_code" name="user_code" type="text" class="form-control" value="{{ old('user_code') }}" placeholder="Tên đăng nhập" aria-describedby="basic-addon1">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_pass">Mật khẩu (mặc định: 123@123) <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="la la-key"></i></span></div>
                                                    <input 
                                                        id="user_pass" 
                                                        name="user_pass" 
                                                        type="password" 
                                                        class="form-control" 
                                                        placeholder="Mật khẩu" 
                                                        value="123@123"
                                                        disabled
                                                    >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="old_user_code">Mã sinh viên cũ (Nếu có)</label>
                                            <div class="col-lg-9 col-xl-6">
                                                <input id="old_user_code" name="old_user_code" class="form-control" type="text">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_surname">Họ và tên <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="row">
                                                    <div class="col-lg-4">
                                                        <input id="user_surname" name="user_surname" class="form-control" type="text" value="{{old('user_surname')}}">
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <input id="user_middlename" name="user_middlename" class="form-control" type="text" value="{{old('user_middlename')}}">
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <input id="user_givenname" name="user_givenname" class="form-control" type="text" value="{{old('user_givenname')}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_email">Email <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="la la-at"></i></span></div>
                                                    <input id="user_email" name="user_email" type="text" class="form-control" value="{{ old('user_email') }}" placeholder="Email" aria-describedby="basic-addon1">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_DOB">Ngày sinh <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="la la-calendar-check-o"></i></span></div>
                                                    <input id="user_DOB" name="user_DOB" type="text" class="form-control" value="{{ old('user_DOB') }}" placeholder="Chọn ngày sinh" aria-describedby="basic-addon1">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_address">Địa chỉ <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="la la-map-marker"></i></span></div>
                                                    <input id="user_address" name="user_address" type="text" class="form-control" value="{{ old('user_address') }}" placeholder="Địa chỉ" aria-describedby="basic-addon1">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_telephone">Số điện thoại <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="la la-phone"></i></span></div>
                                                    <input id="user_telephone" name="user_telephone" type="text" class="form-control" value="{{ old('user_telephone') }}" placeholder="Số điện thoại" aria-describedby="basic-addon1">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="cmt">CCCD <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <input id="cmt" name="cmt" type="text" class="form-control" value="{{ old('cmt') }}" aria-describedby="basic-addon1">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="noicap">Nơi cấp CCCD <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <input id="noicap" name="noicap" type="text" class="form-control" value="{{ old('noicap') }}" aria-describedby="basic-addon1">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="dantoc">Dân tộc <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <input 
                                                        type="text" 
                                                        id="dantoc" 
                                                        name="dantoc" 
                                                        class="form-control" 
                                                        value="{{ old('dantoc') }}" 
                                                        placeholder="Dân tộc"
                                                        required
                                                    >
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label">Giới tính <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6 d-flex align-items-end">
                                                <div class="radio-inline mr-5">
                                                    <label class="radio">
                                                        <input type="radio" name="gender" value="1" {{ old('gender') == '1' ? 'checked' : '' }}>
                                                        <span>Nam</span>
                                                    </label>
                                                    <label class="radio ml-4">
                                                        <input type="radio" name="gender" value="0" {{ old('gender') == '0' ? 'checked' : '' }}>
                                                        <span>Nữ</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_level">Quyền truy cập <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <select class="form-control" name="user_level" id="user_level">
                                                    @foreach($roles as $role)
                                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="grade_create">Khóa nhập học<span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <select class="form-control" name="grade_create" id="grade_create">
                                                    @foreach($khoa_nhap_hoc as $item)
                                                        <option value="{{ $item->khoa }}" {{ old('grade_create') == $item->khoa ? 'selected' : '' }}>{{ $item->khoa . ' - ' . $item->hoc_ky }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="Legal_entity">Pháp nhân</label>
                                            <div class="col-lg-9 col-xl-6">
                                                <select class="form-control" name="Legal_entity" id="legal_entity">
                                                    @foreach((\App\User::LEGAL_ENTITY ?? []) as $key => $value)
                                                        <option value="{{ $key }}" {{ old('Legal_entity') == $key ? 'selected' : '' }}>{{ $value }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-9 col-xl-6 offset-lg-3 offset-xl-3 d-flex flex-row-reverse">
                                                <button type="submit" class="btn btn-success">Thêm mới</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#user_DOB').datepicker({
            rtl: KTUtil.isRTL(),
            todayHighlight: true,
            orientation: "bottom left",
            format: 'yyyy-mm-dd',
            // templates: arrows
        });
        $('#select_image').change(function () {
            let input = this;
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('.kt-avatar__holder').attr('style', 'background: url("' + e.target.result + '")');
                };
                reader.readAsDataURL(input.files[0]);
            }
        });

        function openpage(url) {
            window.open(url, "New", "location: yes, status=no, menubar=yes , resizable=yes,scrollbars=yes, copyhistory=yes, width=500, height=600");
        }
    </script>
@endsection
