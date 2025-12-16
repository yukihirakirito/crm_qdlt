@extends('layouts.admin_v1.main')
@section('title', 'Quản lý người dùng')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Chỉnh sửa</a>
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
                            </svg>Thông tin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="kt-portlet__body">
            @php
                $userEdit = auth()->user();
            @endphp
            <form action="{{ route('admin.user.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" id="id" value="{{ $user->id }}">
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
                                        <h6 class="text-muted font-weight-bold mb-3">Thông tin cá nhân</h6>
                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label">Avatar</label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="kt-avatar kt-avatar--outline kt-avatar--circle-" id="kt_user_edit_avatar">
                                                    <div class="kt-avatar__holder" style="background-image: url({{ asset("storage/avatar/$user->user_code.jpg") }});"></div>
                                                    <label class="kt-avatar__upload" data-toggle="kt-tooltip" title="" data-original-title="Change avatar">
                                                        <i class="fa fa-pen"></i>
                                                        <input id="select_image" type="file" name="profile_avatar" accept=".png, .jpg, .jpeg">
                                                    </label>
                                                    <span class="kt-avatar__cancel" data-toggle="kt-tooltip" title="" data-original-title="Cancel avatar">
                                                    <i class="fa fa-times"></i>
                                                </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_code">Mã sinh viên <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <input
                                                    id="user_code"
                                                    {{-- name="user_code"  --}}
                                                    class="form-control"
                                                    type="text"
                                                    value="{{ $user->user_code }}"
                                                    placeholder="Mã sinh viên"
                                                    required
                                                    disabled
                                                >
                                            </div>
                                            <input type="hidden" name="user_code" value="{{ $user->user_code }}">
                                        </div>

                                        @if (!$owner_account)
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label" for="old_user_code">Mã sinh viên cũ (Nếu có)</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input id="old_user_code" name="old_user_code" class="form-control" type="text" value="{{ old('old_user_code') ?? $user->old_user_code }}">
                                                </div>
                                            </div>
                                        @endif

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_surname">Họ và tên <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="row">
                                                    <div class="col-lg-4">
                                                        <input id="user_surname" name="user_surname" class="form-control" type="text" value="{{ $user->user_surname }}">
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <input id="user_middlename" name="user_middlename" class="form-control" type="text" value="{{ $user->user_middlename }}">
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <input id="user_givenname" name="user_givenname" class="form-control" type="text" value="{{ $user->user_givenname }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_email">Email <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="la la-at"></i></span></div>
                                                    <input
                                                        id="user_email"
                                                        name="user_email"
                                                        type="text"
                                                        class="form-control"
                                                        value="{{ $user->user_email }}"
                                                        placeholder="Email sinh viên"
                                                    >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_DOB">Ngày sinh <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="la la-calendar-check-o"></i></span></div>
                                                    <input
                                                        id="user_DOB"
                                                        name="user_DOB"
                                                        type="text"
                                                        class="form-control"
                                                        value="{{ $user->user_DOB }}"
                                                        placeholder="Chọn ngày sinh"
                                                        aria-describedby="basic-addon1"
                                                    >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_telephone">Số điện thoại <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="la la-phone"></i></span></div>
                                                    <input
                                                        id="user_telephone"
                                                        name="user_telephone"
                                                        type="text"
                                                        class="form-control"
                                                        value="{{ $user->user_telephone }}"
                                                        placeholder="Số điện thoại"
                                                    >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_pass">Mật khẩu <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="la la-key"></i></span></div>
                                                    <input
                                                        id="user_pass"
                                                        name="user_pass"
                                                        type="password"
                                                        class="form-control"
                                                        placeholder="Mật khẩu"
                                                        value="**********"
                                                        disabled
                                                    >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="cmt">CCCD</label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <input id="cmt" name="cmt" type="text" class="form-control" value="{{ $user->cmt }}" placeholder="">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="noicap">Nơi cấp CCCD</label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <input id="noicap" name="noicap" type="text" class="form-control" value="{{ $user->noicap }}" placeholder="">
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
                                                        value="{{ $user->dantoc }}"
                                                        placeholder="Dân tộc"
                                                    >
                                                </div>
                                            </div>
                                        </div>

                                        {{-- <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label">Tôn giáo</label>
                                            <div class="col-lg-9 col-xl-6">
                                                <input type="text" class="form-control" value="{{ $user->religion ?: '—' }}" disabled>
                                            </div>
                                        </div> --}}

                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label">Giới tính <span class="kt-font-danger">*</span></label>
                                            <div class="col-lg-9 col-xl-6 d-flex align-items-end">
                                                <div class="radio-inline mr-5">
                                                    <label class="radio">
                                                        <input type="radio" name="gender" value="1" {{ old('gender', $user->gender) == '1' ? 'checked' : '' }}>
                                                        <span></span>
                                                        Nam
                                                    </label>
                                                    <label class="radio ml-4">
                                                        <input type="radio" name="gender" value="0" {{ old('gender', $user->gender) == '0' ? 'checked' : '' }}>
                                                        <span></span>
                                                        Nữ
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        @if ($user->user_level == 3)
                                            <div class="kt-separator kt-separator--space-sm"></div>
                                            <h6 class="text-muted font-weight-bold mb-3">Quê quán</h6>

                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label">Nơi sinh</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input type="text" class="form-control" value="{{ $user->birth_place ?: '—' }}" disabled>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label">Quốc tịch</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input type="text" class="form-control" value="{{ $user->quoctich ?: '—' }}" disabled>
                                                </div>
                                            </div>

                                            {{-- <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label" for="user_address">Địa chỉ</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="la la-map-marker"></i></span></div>
                                                        <input
                                                            id="user_address"
                                                            name="user_address"
                                                            type="text"
                                                            class="form-control"
                                                            value="{{ $user->user_address }}"
                                                            placeholder="Địa chỉ"
                                                            aria-describedby="basic-addon1"
                                                        >
                                                    </div>
                                                </div>
                                            </div> --}}

                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label">Tỉnh/Thành phố</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input type="text" class="form-control" value="{{ $user->province_update ?: '—' }}" disabled>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label">Quận/Huyện, Xã/Phường</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input type="text" class="form-control" value="{{ $user->commune_update ?: '—' }}" disabled>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label">Địa chỉ chi tiết</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input type="text" class="form-control" value="{{ $user->specific_address_update ?: '—' }}" disabled>
                                                </div>
                                            </div>

                                            <div class="kt-separator kt-separator--space-sm"></div>
                                            <h6 class="text-muted font-weight-bold mb-3">Dữ liệu tuyển sinh</h6>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label">Thời gian tuyển sinh</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input type="text" class="form-control" value="{{ $user->admission_time ?: '—' }}" disabled>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label">Trình độ văn hóa</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input type="text" class="form-control" value="{{ $user->education_level ?: '—' }}" disabled>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label">Hình thức tuyển sinh</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input type="text" class="form-control" value="{{ $user->admission_method ?: '—' }}" disabled>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label">Đối tượng tuyển sinh</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input type="text" class="form-control" value="{{ $user->admission_target ?: '—' }}" disabled>
                                                </div>
                                            </div>

                                            <div class="kt-separator kt-separator--space-sm"></div>
                                            <h6 class="text-muted font-weight-bold mb-3">Dữ liệu đào tạo</h6>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label">Loại hình đào tạo</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input type="text" class="form-control" value="{{ $user->training_type ?: '—' }}" disabled>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label">Hình thức đào tạo</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input type="text" class="form-control" value="{{ $user->training_method ?: '—' }}" disabled>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label">Ngành nghề đào tạo</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input type="text" class="form-control" value="{{ $user->major ?: '—' }}" disabled>
                                                </div>
                                            </div>
                                        @endif


                                        @if (!$owner_account)
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label" for="grade_create">Khóa nhập học<span class="kt-font-danger">*</span></label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <input
                                                        id="grade_create"
                                                        name="grade_create"
                                                        class="form-control"
                                                        type="text"
                                                        value="{{ old('grade_create') ?? $user->grade_create }}"
                                                        placeholder="Khóa nhập học"
                                                        required
                                                    >
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label" for="Legal_entity">Pháp nhân</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <select class="form-control" name="Legal_entity" id="Legal_entity">
                                                        @foreach((\App\User::LEGAL_ENTITY ?? []) as $key => $value)
                                                            <option value="{{ $key }}" {{ $key == $user->Legal_entity ? 'selected' : null }}>{{ $value }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-xl-3 col-lg-3 col-form-label" for="user_level">Quyền truy cập</label>
                                                <div class="col-lg-9 col-xl-6">
                                                    <select class="form-control" name="user_level" id="user_level">
                                                        @foreach($roles as $role)
                                                            <option value="{{ $role->id }}" {{ $role->id == $user->user_level ? 'selected':null }}>{{ $role->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        @endif
                                        {{--
                                        <div class="form-group row">
                                            <label class="col-xl-3 col-lg-3 col-form-label" for="user_telephone">Google 2FA</label>
                                            <div class="col-lg-9 col-xl-6">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="la la-key"></i></span></div>
                                                    <input id="google2fa_secret" name="google2fa_secret" type="text" class="form-control" value="{{ $user->google2fa_secret }}" placeholder="google2fa_secret" aria-describedby="basic-addon1">
                                                </div>
                                            </div>
                                        </div> --}}

                                    
                                        <div class="kt-separator kt-separator--space-sm"></div>
                                        <h6 class="text-muted font-weight-bold mb-3">Thông tin bổ sung</h6>
                                        @if($user->user_level == 3 && isset($additionalData))
                                            <!-- Thông tin liên hệ gia đình -->
                                            @if($additionalData['accounts']->count() > 0)
                                                @foreach($additionalData['accounts'] as $index => $account)
                                                    <div class="form-group row">
                                                        <label class="col-xl-3 col-lg-3 col-form-label">
                                                            @if($index == 0)
                                                                Thông tin liên hệ
                                                            @else
                                                                &nbsp;
                                                            @endif
                                                        </label>
                                                        <div class="col-lg-9 col-xl-6">
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        @if($account->owner_type == 1)
                                                                            <i class="fa fa-user-friends"></i>
                                                                        @else
                                                                            <i class="fa fa-phone"></i>
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                                <input type="text" class="form-control" readonly
                                                                       value="{{ $account->owner_name }} - {{ $account->phone }}{{ $account->relationship ? ' (' . $account->relationship . ')' : '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="form-group row">
                                                    <label class="col-xl-3 col-lg-3 col-form-label">Thông tin liên hệ gia đình</label>
                                                    <div class="col-lg-9 col-xl-6">
                                                        <div class="alert alert-light mb-0">
                                                            <i class="fa fa-info-circle"></i> Chưa có thông tin liên hệ gia đình
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- Thông tin đối tượng ưu tiên -->
                                            @if($additionalData['priorityObjects']->count() > 0)
                                                @foreach($additionalData['priorityObjects'] as $index => $priority)
                                                    <div class="form-group row">
                                                        <label class="col-xl-3 col-lg-3 col-form-label">
                                                            @if($index == 0)
                                                                Đối tượng ưu tiên
                                                            @else
                                                                &nbsp;
                                                            @endif
                                                        </label>
                                                        <div class="col-lg-9 col-xl-6">
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fa fa-star text-warning"></i></span>
                                                                </div>
                                                                <input type="text" class="form-control" readonly value="{{ $priority->priority_type_name }}">
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text">
                                                                        @if($priority->priority_percentage)
                                                                            {{ $priority->priority_percentage }}%
                                                                        @elseif($priority->priority_amount)
                                                                            {{ number_format($priority->priority_amount) }} VNĐ
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <small class="form-text text-muted">
                                                                @if($priority->valid_from && $priority->valid_to)
                                                                    Hiệu lực: {{ $priority->valid_from }} đến {{ $priority->valid_to }}
                                                                @endif
                                                            </small>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="form-group row">
                                                    <label class="col-xl-3 col-lg-3 col-form-label">Đối tượng ưu tiên</label>
                                                    <div class="col-lg-9 col-xl-6">
                                                        <div class="alert alert-light mb-0">
                                                            <i class="fa fa-info-circle"></i> Chưa có thông tin đối tượng ưu tiên
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- Thông tin chính sách hỗ trợ -->
                                            @if($additionalData['policyObjects']->count() > 0)
                                                @foreach($additionalData['policyObjects'] as $index => $policy)
                                                    <div class="form-group row">
                                                        <label class="col-xl-3 col-lg-3 col-form-label">
                                                            @if($index == 0)
                                                                Chính sách hỗ trợ
                                                            @else
                                                                &nbsp;
                                                            @endif
                                                        </label>
                                                        <div class="col-lg-9 col-xl-6">
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fa fa-handshake text-success"></i></span>
                                                                </div>
                                                                <input type="text" class="form-control" readonly value="{{ $policy->policy_type_name }}">
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text">
                                                                        @if($policy->support_percentage)
                                                                            {{ $policy->support_percentage }}%
                                                                        @elseif($policy->support_amount)
                                                                            {{ number_format($policy->support_amount) }} VNĐ
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <small class="form-text text-muted">
                                                                @if($policy->support_frequency)
                                                                    Tần suất: {{ $policy->support_frequency_name }}
                                                                @endif
                                                                @if($policy->valid_from && $policy->valid_to)
                                                                    | Hiệu lực: {{ $policy->valid_from }} đến {{ $policy->valid_to }}
                                                                @endif
                                                            </small>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="form-group row">
                                                    <label class="col-xl-3 col-lg-3 col-form-label">Chính sách hỗ trợ</label>
                                                    <div class="col-lg-9 col-xl-6">
                                                        <div class="alert alert-light mb-0">
                                                            <i class="fa fa-info-circle"></i> Chưa có thông tin chính sách hỗ trợ
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endif

                                        <div class="form-group row">
                                            <div class="col-lg-9 col-xl-6 offset-lg-3 offset-xl-3 d-flex flex-row-reverse">
                                                <button type="submit" class="btn btn-success ml-3">Lưu chỉnh sửa</button>
                                                <a href="{{ route('admin.user.lock', ['id' => $user->id]) }}" class="btn btn-secondary ml-3">
                                                    Khoá tài khoản
                                                </a>
                                                {{-- @if($user->user_level == 1) --}}
                                                    <button type="button" class="btn btn-danger ml-3" id="btn-reset-password">Đặt lại mật khẩu</button>
                                                {{-- @endif --}}
                                                @if ($owner_account)
                                                    <button
                                                        type="button"
                                                        class="btn btn-warning ml-3"
                                                        id="btn-change-password"
                                                        data-toggle="modal"
                                                        data-target="#changePasswordModal"
                                                    >
                                                        Đổi mật khẩu
                                                    </button>
                                                @endif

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
        <!-- Modal change password -->
        <div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title" id="changePasswordModalLabel">Đổi mật khẩu</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="password">Mật khẩu cũ</label>
                        <input type="password" class="form-control" id="password">
                    </div>
                    <div class="form-group">
                        <label for="new_password">Mật khẩu mới</label>
                        <input type="password" class="form-control" id="new_password">
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Xác nhận mật khẩu</label>
                        <input type="password" class="form-control" id="confirm_password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="button" class="btn btn-primary" id="save-change-password">Lưu thay đổi</button>
                </div>
            </div>
            </div>
        </div>

    </div>
@endsection

@section('css')
<style>
/* Styling cho các input group của thông tin bổ sung */
.form-group .input-group-text {
    background-color: #f8f9fa;
    border-color: #e2e5ec;
    color: #74788d;
}

.form-group .input-group-text i {
    width: 16px;
    text-align: center;
}

.form-group .form-control[readonly] {
    background-color: #f8f9fa;
    border-color: #e2e5ec;
    color: #3f4254;
}

.form-group .input-group-append .input-group-text {
    background-color: #e3f2fd;
    border-color: #e2e5ec;
    color: #1976d2;
    font-weight: 600;
}

.form-text.text-muted {
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

/* Icon colors */
.text-warning {
    color: #ffc107 !important;
}

.text-success {
    color: #28a745 !important;
}

.text-primary {
    color: #007bff !important;
}

/* Alert styling */
.alert-light {
    background-color: #f8f9fa;
    border-color: #e2e5ec;
    color: #6c757d;
    font-size: 0.9rem;
}

.alert-light i {
    margin-right: 0.5rem;
    color: #6c757d;
}
</style>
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

        $(document).on('click', '#btn-reset-password', function () {
            let userId = $('#id').val();
            let userCode = $('#user_code').val();

            if (!confirm('Bạn có chắc chắn muốn đặt lại mật khẩu cho tài khoản này?')) {
                return;
            }

            $.ajax({
                url: '{{ route('admin.user.reset_password') }}',
                type: 'POST',
                data: {
                    userId: userId,
                    userCode: userCode
                },
                success: function (response) {
                    alert(response.message);
                    window.location.reload();
                },
                error: function (response) {
                    alert(response.message);
                }
            })

        })

        $(document).on('click', '#save-change-password', function () {
            let userId = $('#id').val();
            let password = $('#password').val();
            let newPassword = $('#new_password').val();
            let confirmPassword = $('#confirm_password').val();

            if (!confirm('Bạn có chắc chắn muốn thay đổi mật khẩu?')) {
                return;
            }

            $('#save-change-password').addClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled', true);
            $('#save-change-password-loading').removeClass('d-none');
            $.ajax({
                dataType: 'json',
                url: '{{ route('admin.user.change_password') }}',
                type: 'POST',
                data: {
                    userId: userId,
                    password: password,
                    newPassword: newPassword,
                    confirmPassword: confirmPassword
                },
                success: function (response) {
                    alert(response.message);
                    $('#save-change-password').removeClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled', false);
                    $('#password').val('');
                    $('#new_password').val('');
                    $('#confirm_password').val('');
                    $('#changePasswordModal').modal('hide');
                },
                error: function (error) {
                    alert(error.responseJSON.message);
                    $('#save-change-password').removeClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled', false);
                }
            })
        })
    </script>
@endsection
