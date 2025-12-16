@extends('layouts.admin_v1.main')
@section('title', 'Quản lý người dùng')
@section('content')
    <div class="kt-portlet kt-portlet--tabs">
        <div class="kt-portlet__body">
            <form action="" method="get">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="row">
                            <div class="col-lg-3 col-md-4 form-group">
                                <input
                                    name="keyword"
                                    type="text"
                                    class="form-control"
                                    placeholder="Nhập mã hoặc tên người dùng"
                                    value="{{ request('keyword') }}"
                                    style="height: 38px"
                                >
                            </div>
                            <div class="col-lg-3 col-md-4 form-group">
                                <select class="form-control" name="role" id="role_select" style="height: 38px">
                                    <option value=""> Quyền truy cập </option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}" {{ request('role') == $role->id ? 'selected':null  }}>{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-3 col-md-4 form-group">
                                <button class="btn btn-primary btn-block">Lọc dữ liệu</button>
                            </div>
                            <div class="col-lg-3 col-md-4 form-group">
                                <button class="btn btn-primary btn-block"  type="button" id="btn_export_new">Tải xuống dữ liệu</button>
                            </div>
                            <div class="col-lg-3 col-md-4 form-group">
                                <a class="btn btn-primary btn-block" href="{{ route('admin.user.create') }}">Tạo tài khoản</a>
                            </div>
                            <div class="col-lg-3 col-md-4 form-group">
                                <button class="btn btn-primary btn-block" type="button" data-toggle="modal" data-target="#importUserModal">Tạo tài khoản theo file</button>
                            </div>
                            <div class="col-lg-3 col-md-4 form-group">
                                <button id="btn_import_guardian_open" class="btn btn-primary btn-block" type="button" data-toggle="modal" data-target="#importGuardianModal">Import phụ huynh/giám hộ</button>
                            </div>
                            <div class="col-lg-3 col-md-4 form-group">
                                <button id="btn_import_priority_open" class="btn btn-primary btn-block" type="button" data-toggle="modal" data-target="#importPriorityModal">Import đối tượng ưu tiên</button>
                            </div>
                            <div class="col-lg-3 col-md-4 form-group">
                                <button id="btn_import_policy_open" class="btn btn-primary btn-block" type="button" data-toggle="modal" data-target="#importPolicyModal">Import đối tượng chính sách</button>
                            </div>
                        </div>

                    </div>

                </div>

            </form>
        </div>
    </div>

    <div class="kt-portlet">
        <div class="kt-portlet__body">
            @if(session('status'))
                <div class="alert alert-solid-{{ session('status')['type'] }} alert-bold" role="alert">
                    <div class="alert-text">{{ session('status')['messages'] }}</div>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Tên truy cập</th>
                        {{-- <th>Mã</th> --}}
                        <th>Họ và tên</th>
                        <th>Ngày sinh</th>
                        <th>Giới tính</th>
                        <th>Dân tộc</th>
                        <th>Ngày tạo</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user)
                        <?php
                            if ($user->user_DOB != '0000-00-00') {
                                $user->user_DOB = \Carbon\Carbon::createFromDate($user->user_DOB)->format('d-m-Y');
                            } else {
                                $user->user_DOB = '';
                            }
                        ?>
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $user->user_login }}</td>
                            {{-- <td>{{ $user->user_code }}</td> --}}
                            <td>{{ $user->fullname() }}</td>
                            <td>{{ $user->user_DOB }}</td>
                            <td>{{ $user->gender == 1 ? "Nam" : "Nữ" }}</td>
                            <td>{{ $user->dantoc }}</td>
                            <td>{{ $user->created_at }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.user.edit', ['id' => $user->id]) }}" class="btn btn-warning btn-sm">
                                    <i class="fa-solid fa-user-pen"></i> Chỉnh sửa
                                </a>
                                {{-- <a href="{{ route('login.login_as_user', ['user_id' => $user->id]) }}" style="margin:0 5px">
                                    <i class="flaticon2-avatar"></i>
                                </a> --}}
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{ $users->appends([
                    'keyword' => request('keyword'),
                    'curriculum' => request('curriculum'),
                    'role' => request('role'),
                    'study_status' => request('study_status'),
                ])->links() }}
            </div>
            <!--end::Section-->
        </div>
        <!--end::Form-->
    </div>
    <user-status></user-status>

    <!-- Import User Modal -->
    <div class="modal fade" id="importUserModal" tabindex="-1" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="importUserModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importUserModalLabel">Tạo tài khoản theo file</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.user.import') }}" method="post" enctype="multipart/form-data" id="import_user_form">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="">Loại tài khoản</label>
                            <select name="user_level" id="user_level_select" class="form-control" required>
                                <option value="">Chọn loại tài khoản</option>
                                <option value="2">Giáo viên</option>
                                <option value="3">Sinh viên</option>
                                <option value="4">Cán bộ nhân viên</option>
                            </select>
                        </div>
                        <div class="form-group" id="grade_create_group" style="display: none;">
                            <label for="">Khoá nhập học</label><span class="kt-font-danger">*</span>
                            <select name="grade_create" id="upload_khoa_nhap_hoc" class="form-control">
                                <option value="">Chọn khoá nhập học</option>
                                @foreach($khoa_nhap_hoc as $khoa)
                                    <option value="{{ $khoa->id }}">{{ $khoa->khoa }} ({{ $khoa->hoc_ky }})</option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Chỉ áp dụng cho sinh viên</small>
                        </div>
                        <div class="form-group mb-0">
                            <label for="file">File import</label><span class="kt-font-danger">*</span>
                            <input type="file" class="form-control" name="file" accept=".xlsx,.xls" required>
                            <div class="mt-2">
                                <div id="download_links_student" style="display: none;">
                                    <a id="download_student_template" href="#" class="kt-link">
                                        <i class="fa fa-download"></i> Tải file mẫu cho Sinh viên (.xlsx)
                                    </a>
                                    <small class="text-muted d-block">
                                        File này bao gồm đầy đủ thông tin tuyển sinh và đào tạo (25 cột)<br>
                                        <strong>Cách mở:</strong> Click chuột phải → Mở bằng → Microsoft Excel
                                    </small>
                                </div>
                                <div id="download_links_teacher_staff" style="display: none;">
                                    <a id="download_teacher_staff_template" href="#" class="kt-link">
                                        <i class="fa fa-download"></i> Tải file mẫu cho Giáo viên/Cán bộ (.xlsx)
                                    </a>
                                    <small class="text-muted d-block">
                                        File này chỉ có thông tin cơ bản, không có thông tin tuyển sinh (17 cột)<br>
                                        <strong>Cách mở:</strong> Click chuột phải → Mở bằng → Microsoft Excel
                                    </small>
                                </div>
                                <div id="download_links_default">
                                    <small class="text-muted">Vui lòng chọn loại tài khoản để hiển thị file mẫu phù hợp</small>
                                </div>
                            </div>
                            <small class="form-text text-muted">
                                <b>Lưu ý:</b> File import bao gồm các thông tin cần thiết:
                                <ul>
                                    <li><b>Thông tin cơ bản <i class="text-danger">(*)</i>:</b> Mã SV, họ tên, ngày sinh, nơi sinh, giới tính, SĐT, email</li>
                                    <li><b>Giấy tờ tùy thân:</b> CMND/CCCD (sử dụng trường ngaycap có sẵn, nơi cấp là user_address)</li>
                                    <li><b>Thông tin dân tộc:</b> Dân tộc, tôn giáo, quốc tịch</li>
                                    <li><b>Địa chỉ chi tiết:</b> Địa chỉ liên hệ, tỉnh/TP, quận/huyện, xã/phường</li>
                                    <li><b>Thông tin tuyển sinh:</b> Thời gian, trình độ văn hóa, hình thức tuyển sinh, đối tượng</li>
                                    <li><b>Thông tin đào tạo:</b> Loại hình, hình thức, ngành nghề, khóa học</li>
                                </ul>
                                <div class="alert alert-info mt-2 mb-1">
                                    <div class="d-flex align-items-start">
                                        <i class="fa fa-info-circle fa-lg mt-1 mr-2"></i>
                                        <div>
                                            <strong class="d-block">Lưu ý khi nhập file</strong>
                                            <ul class="mb-0 mt-2 pl-3">
                                                <li class="mb-1"><i class="fa fa-check text-success mr-1"></i> <strong>Định dạng:</strong> .xlsx/.xls</li>
                                                <li class="mb-1"><i class="fa fa-check text-success mr-1"></i> <strong>Hàng 1:</strong> Tên các trường (KHÔNG XÓA) – ví dụ: ma_sinh_vien, ho, ten_dem...</li>
                                                <li class="mb-1"><i class="fa fa-check text-success mr-1"></i> <strong>Hàng 2+:</strong> Dữ liệu thực tế (thay thế dữ liệu mẫu)</li>
                                                <li class="mb-1"><i class="fa fa-check text-success mr-1"></i> <strong>Loại tài khoản:</strong> Chọn trên form, không cần điền trong file</li>
                                                <li class="mb-1"><i class="fa fa-check text-success mr-1"></i> <strong>Cấu trúc:</strong> Mỗi cột = 1 trường thông tin</li>
                                                <li class="mb-1"><i class="fa fa-check text-success mr-1"></i> <strong>Giới tính:</strong> 1 = Nam, 0 = Nữ</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="alert alert-warning mt-2 mb-0">
                                    <i class="fa fa-info-circle"></i> <strong>Quan trọng về định dạng ngày sinh:</strong>
                                    <ul class="mb-1 mt-1">
                                        <li>✅ <strong>Đúng:</strong> 02-04-2009, 15-12-1995, 02/04/2009, 15/12/1995</li>
                                        <li>❌ <strong>Sai:</strong> 2-4-2009, 2/4/2009 (thiếu số 0 đầu)</li>
                                        <li>❌ <strong>Sai:</strong> 2009-04-02 (định dạng ISO)</li>
                                        <li><strong>Lưu ý:</strong> Nếu có lỗi định dạng ngày sinh, hệ thống sẽ từ chối import toàn bộ file</li>
                                    </ul>
                                </div>
                                <i class="fa fa-exclamation-circle text-danger"></i> <i class="text-danger">Mật khẩu mặc định khi tạo tk sẽ là 123@123. Vui lòng đổi mật khẩu sau khi nhận tài khoản.</i>
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary" id="btn_import_user">Lưu</button>
                    </div>
                </form>
            </div>
        </div>

    <!-- Import Guardian Modal -->
    <div class="modal fade" id="importGuardianModal" tabindex="-1" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="importGuardianModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importGuardianModalLabel">Cập nhật thông tin liên lạc sinh viên/phụ huynh/người giám hộ</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.user.guardian.import') }}" method="post" enctype="multipart/form-data" id="guardian_import_form">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="guardian_owner_type">Mối quan hệ với sinh viên</label><span class="kt-font-danger">*</span>
                            <select name="guardian_owner_type" id="guardian_owner_type" class="form-control" required>
                                <option value="">Chọn mối quan hệ</option>
                                {{-- <option value="0">Sinh viên</option> --}}
                                <option value="1">Bố</option>
                                <option value="2">Mẹ</option>
                                <option value="3">Người giám hộ</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="kt-portlet kt-portlet--bordered">
                                    <div class="kt-portlet__head kt-portlet__head--noborder">
                                        <div class="kt-portlet__head-label">
                                            <h6 class="kt-portlet__head-title mb-0">Định dạng cột</h6>
                                        </div>
                                    </div>
                                    <div class="kt-portlet__body pt-2 pb-2">
                                        <ul class="mb-0 pl-3">
                                            <li><code>ma_sinh_vien</code> <span class="text-danger">(bắt buộc)</span></li>
                                            <li><code>ho_ten</code> <span class="text-danger">(bắt buộc)</span></li>
                                            <li><code>cmnd_cccd_ho_chieu</code></li>
                                            <li><code>ngay_cap</code> <small class="text-muted">dd-mm-yyyy hoặc dd/mm/yyyy</small></li>
                                            <li><code>noi_cap</code></li>
                                            <li><code>so_dien_thoai</code> <span class="text-danger">(bắt buộc)</span></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="kt-portlet kt-portlet--bordered">
                                    <div class="kt-portlet__head kt-portlet__head--noborder">
                                        <div class="kt-portlet__head-label">
                                            <h6 class="kt-portlet__head-title mb-0">Lưu ý khi nhập</h6>
                                        </div>
                                    </div>
                                    <div class="kt-portlet__body pt-2 pb-2">
                                        <ul class="mb-0 pl-3">
                                            <li>Bắt buộc có <code>cmnd_cccd_ho_chieu</code>.</li>
                                            <li><strong>Số điện thoại</strong> không được trùng với bất kỳ số liên lạc nào khác.</li>
                                            <li><strong>ngay_cap</strong> sẽ tự động chuyển về định dạng <code>YYYY-MM-DD</code>.</li>
                                            <li>Nếu cần, có thể tra cứu sinh viên theo <code>ma_sinh_vien</code> (user_code) hoặc <code>ten_truy_cap</code> (user_login).</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-warning">
                            <i class="fa fa-exclamation-circle mr-2"></i> <span>Vui lòng chuyển định dạng các cột dữ liệu sang dạng <i>"text"</i>.</span>
                        </div>
                        <div class="form-group">
                            <label>File import</label><span class="kt-font-danger">*</span>
                            <input type="file" class="form-control" name="file" accept=".xlsx,.xls" required>
                            <div class="mt-2">
                                <a href="{{ route('admin.user.guardian.template') }}" class="kt-link">
                                    <i class="fa fa-download"></i> Tải file mẫu (.xlsx)
                                </a>
                            </div>
                        </div>
                        <!-- Kết quả import sẽ hiển thị ở đây -->
                        <div id="guardian_import_results" style="display: none;">
                            <hr>
                            <h6>Kết quả import:</h6>
                            <div id="guardian_import_summary"></div>
                            <div id="guardian_import_success"></div>
                            <div id="guardian_import_errors"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary" id="btn_import_guardian">Lưu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Import Priority Objects Modal -->
    <div class="modal fade" id="importPriorityModal" tabindex="-1" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="importPriorityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importPriorityModalLabel">Import đối tượng ưu tiên</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.priority-objects.import') }}" method="post" enctype="multipart/form-data" id="priority_import_form">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle"></i> Hướng dẫn:</h6>
                            <ul class="mb-0">
                                <li>File phải có định dạng Excel (.xlsx, .xls) hoặc CSV</li>
                                <li>Các trường bắt buộc: Mã sinh viên, Họ tên, Loại đối tượng ưu tiên, Mã học kỳ, Năm học</li>
                                <li>Hệ thống sẽ kiểm tra trùng lặp theo: Mã sinh viên + Loại ưu tiên + Học kỳ</li>
                            </ul>
                        </div>

                        <div class="form-group">
                            <label>File import</label><span class="kt-font-danger">*</span>
                            <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv" required>
                            <div class="mt-2">
                                <a href="{{ route('admin.priority-objects.export.template') }}" class="kt-link">
                                    <i class="fa fa-download"></i> Tải file mẫu (.xlsx)
                                </a>
                            </div>
                        </div>

                        <!-- Kết quả import sẽ hiển thị ở đây -->
                        <div id="priority_import_results" style="display: none;">
                            <hr>
                            <h6>Kết quả import:</h6>
                            <div id="priority_import_summary"></div>
                            <div id="priority_import_errors"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-success" id="btn_import_priority">Lưu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Import Policy Objects Modal -->
    <div class="modal fade" id="importPolicyModal" tabindex="-1" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="importPolicyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importPolicyModalLabel">Import đối tượng chính sách</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.policy-objects.import') }}" method="post" enctype="multipart/form-data" id="policy_import_form">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle"></i> Hướng dẫn:</h6>
                            <ul class="mb-0">
                                <li>File phải có định dạng Excel (.xlsx, .xls) hoặc CSV</li>
                                <li>Các trường bắt buộc: Mã sinh viên, Họ tên, Loại chính sách, Mã học kỳ, Năm học</li>
                                <li>Hệ thống sẽ kiểm tra trùng lặp theo: Mã sinh viên + Loại chính sách + Học kỳ</li>
                            </ul>
                        </div>

                        <div class="form-group">
                            <label>File import</label><span class="kt-font-danger">*</span>
                            <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv" required>
                            <div class="mt-2">
                                <a href="{{ route('admin.policy-objects.export.template') }}" class="kt-link">
                                    <i class="fa fa-download"></i> Tải file mẫu (.xlsx)
                                </a>
                            </div>
                        </div>

                        <!-- Kết quả import sẽ hiển thị ở đây -->
                        <div id="policy_import_results" style="display: none;">
                            <hr>
                            <h6>Kết quả import:</h6>
                            <div id="policy_import_summary"></div>
                            <div id="policy_import_errors"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-info" id="btn_import_policy">Lưu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    </div>
@endsection
@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>
    <script>
        $('#btn_export').click(function () {
            $(this).addClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled',true);
            toastr.info('Dữ liệu đang được xử lý, vui lòng đợi trong giây lát');
            let role_id = $('#role_select').val();
            let study_status = $('#study_select').val();
            let curriculum = $('#curriculum_select').val();
            let type_export = $('#type_export').val();
            $.ajax({
                url: "{{ route('admin.user.export') }}",
                type: 'get',
                data: {
                    role_id: role_id,
                    study_status: study_status,
                    curriculum: curriculum,
                    type_export: type_export,
                },
                xhrFields: {
                    responseType: 'blob'
                },
                success: (r,s,x) => {
                    toastr.success('Export dữ liệu thành công');
                    let a = document.createElement('a');
                    let url = window.URL.createObjectURL(r);
                    a.href = url;
                    a.download = 'myfile.xlsx';
                    document.body.append(a);
                    a.click();
                    a.remove();
                    window.URL.revokeObjectURL(url);
                },
                complete: () => {
                    $(this).removeClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled',false);
                }
            });
        });

        $('#btn_export_new').click(function () {
            $(this).addClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled',true);
            toastr.info('Dữ liệu đang được xử lý, vui lòng đợi trong giây lát');
            let role_id = $('#role_select').val();
            let study_status = $('#study_select').val();
            let curriculum = $('#curriculum_select').val();
            let type_export = $('#type_export').val();
            $.ajax({
                url: "{{ route('admin.user.new_export') }}",
                type: 'get',
                data: {
                    role_id: role_id,
                    study_status: study_status,
                    curriculum: curriculum,
                    type_export: type_export,
                },
                xhrFields: {
                    responseType: 'blob'
                },
                success: (r,s,x) => {
                    console.log(r,s,x);
                    toastr.success('Export dữ liệu thành công');
                    let a = document.createElement('a'); // Tạo 1 thẻ a
                    let url = window.URL.createObjectURL(r); // set URL cho nó
                    a.href = url;
                    a.download = 'list_user.xlsx';
                    document.body.append(a);
                    a.click();
                    a.remove();
                    window.URL.revokeObjectURL(url);
                },
                complete: () => {
                    $(this).removeClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled',false);
                }
            });
        });

        function toggleTemplateLinks() {
            let userLevel = $('#user_level_select').val();
            let $gradeGroup = $('#grade_create_group');
            let $gradeSelect = $('#upload_khoa_nhap_hoc');

            $('#download_links_student').hide();
            $('#download_links_teacher_staff').hide();
            $('#download_links_default').hide();

            if (userLevel === '3') { // Sinh viên
                $gradeGroup.show();
                $gradeSelect.prop('required', true);
                $('#download_links_student').show();
            } else if (userLevel === '2' || userLevel === '4') { // Giáo viên hoặc Cán bộ
                $gradeGroup.hide();
                $gradeSelect.prop('required', false);
                $gradeSelect.val('');
                $('#download_links_teacher_staff').show();
            } else {
                $gradeGroup.hide();
                $gradeSelect.prop('required', false);
                $gradeSelect.val('');
                $('#download_links_default').show();
            }
        }

        $('#user_level_select').on('change', toggleTemplateLinks);
        toggleTemplateLinks();

        // Xử lý download template .xlsx thật từ server
        $('#download_student_template').on('click', function(e) {
            e.preventDefault();
            window.location.href = '{{ route('admin.user.download_template') }}?user_level=3';
        });
        $('#download_teacher_staff_template').on('click', function(e) {
            e.preventDefault();
            window.location.href = '{{ route('admin.user.download_template') }}?user_level=2';
        });

        // AJAX import users: sau khi import thành công, reload table qua AJAX để hiển thị dữ liệu mới ngay mà không cần load lại trang
        $('#import_user_form').on('submit', function(e) {
            console.log('submit importUserModal');
        
            e.preventDefault();
            let $form = $(this);
            let formData = new FormData(this);
            let $btn = $('#btn_import_user');
            $btn.prop('disabled', true).text('Đang xử lý...');
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#importUserModal').modal('hide');
                    // Hiển thị thông báo thành công (SweetAlert)   
                    alert("Import thành công!");
                    // Load lại table
                    $.get(window.location.href, function(html) {
                        var $resp = $('<div>').html(html);
                        $('.table-responsive').html($resp.find('.table-responsive').html());
                    });
                },
                error: function(error) {
                    var msg = 'Import lỗi';
                    if (error.responseJSON && error.responseJSON.message) {
                        msg = error.responseJSON.message;
                    }
                    alert(msg);
                },
                complete: function() {
                    $btn.prop('disabled', false).text('Lưu');
                }
            });
        });

        // Fallback mở modal bằng JS nếu data-toggle không hoạt động và append modal ra body để tránh lỗi z-index/overflow
        (function(){
            let $modal = $('#importGuardianModal');
            if ($modal.length) {
                $modal.appendTo('body');
            }
            $(document).on('click', '#btn_import_guardian_open', function() {
                $('#importGuardianModal').modal('show');
            });

            // Priority Objects Modal
            let $priorityModal = $('#importPriorityModal');
            if ($priorityModal.length) {
                $priorityModal.appendTo('body');
            }
            $(document).on('click', '#btn_import_priority_open', function() {
                $('#importPriorityModal').modal('show');
            });

            // Policy Objects Modal
            let $policyModal = $('#importPolicyModal');
            if ($policyModal.length) {
                $policyModal.appendTo('body');
            }
            $(document).on('click', '#btn_import_policy_open', function() {
                $('#importPolicyModal').modal('show');
            });
        })();

        // Handle Priority Objects Import
        $('#guardian_import_form').on('submit', function(e) {
            e.preventDefault();
            console.log('submit importUserModal');

            let formData = new FormData(this);
            let $btn = $('#btn_import_guardian');
            let $results = $('#guardian_import_results');
            let $summary = $('#guardian_import_summary');
            let $success = $('#guardian_import_success');
            let $errors = $('#guardian_import_errors');

            $btn.prop('disabled', true).text('Đang xử lý...');
            $results.hide();

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $results.show();
                    $summary.html(`<div class="alert alert-primary"><strong>Thống kê:</strong><ul><li>Thành công: ${response.data.successful_rows}</li><li>Lỗi: ${response.data.error_count}</li><li>Tổng xử lý: ${response.data.processed_rows}</li></ul></div>`);
                    $success.html(`<div class="alert alert-success"><strong>Thành công:</strong><ul><li>Import hoàn tất!</li></ul></div>`);
                    $errors.html('');
                },
                error: function(err) {
                    let error = err.responseJSON;
                    if (error) {
                        $results.show();
                        $summary.html(`<div class="alert alert-primary"><strong>Thống kê:</strong><ul><li>Thành công: ${error.data.successful_rows}</li><li>Lỗi: ${error.data.error_count}</li><li>Tổng xử lý: ${error.data.processed_rows}</li></ul></div>`);
                        if (error.message) {
                            let errorHtml = '<div class="alert alert-warning"><strong>Chi tiết lỗi:</strong><ul>';
                            error.message.forEach(element => {
                                errorHtml += `<li>Lỗi: ${element}</li>`;
                            });
                            errorHtml += '</ul></div>';
                            $errors.html(errorHtml);
                            $success.html('');
                        } else {
                            $errors.html(`<div class="alert alert-danger"><strong>Lỗi:</strong> Import thất bại! Vui lòng liên hệ với đội ngũ hỗ trợ.</div>`);
                            $success.html('');
                        }
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).text('Lưu');
                }
            });
        });

        // Handle Priority Objects Import
        $('#priority_import_form').on('submit', function(e) {
            e.preventDefault();
            console.log('submit priority_import_form');

            let formData = new FormData(this);
            let $btn = $('#btn_import_priority');
            let $results = $('#priority_import_results');
            let $summary = $('#priority_import_summary');
            let $errors = $('#priority_import_errors');

            $btn.prop('disabled', true).text('Đang import...');
            $results.hide();

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $results.show();

                    if (response.success) {
                        $summary.html(`
                            <div class="alert alert-success">
                                Thành công: ${response.results.success_count}<br>
                                Lỗi: ${response.results.error_count}<br>
                                Tổng xử lý: ${response.results.total_processed}
                            </div>
                        `);

                        if (response.results.error_count > 0) {
                            let errorHtml = '<div class="alert alert-warning"><h6>Chi tiết lỗi:</h6><ul>';
                            response.results.errors.forEach(function(error) {
                                errorHtml += `<li><strong>Dòng:</strong> ${JSON.stringify(error.row_number)} - <strong>Lỗi:</strong> ${error.message}</li>`;
                            });
                            errorHtml += '</ul></div>';
                            $errors.html(errorHtml);
                        } else {
                            $errors.empty();
                        }
                    } else {
                        $summary.html(`<div class="alert alert-danger">${response.message}</div>`);
                    }
                },
                error: function(xhr) {
                    $results.show();

                    // Xử lý response 422 (validation error) với thông tin chi tiết
                    if (xhr.status === 422 && xhr.responseJSON) {
                        let response = xhr.responseJSON;

                        if (response.results) {
                            // Hiển thị thông tin chi tiết về import
                            $summary.html(`
                                <div class="alert alert-danger">
                                    Thành công: ${response.results.success_count}<br>
                                    Lỗi: ${response.results.error_count}<br>
                                    Tổng xử lý: ${response.results.total_processed}
                                </div>
                            `);

                            // Hiển thị chi tiết lỗi nếu có
                            if (response.results.errors && response.results.errors.length > 0) {
                                let errorHtml = '<div class="alert alert-warning"><h6> <strong>Chi tiết lỗi:</strong></h6><ul>';
                                response.results.errors.forEach(function(error) {
                                    errorHtml += `<li><strong>Dòng:</strong> ${JSON.stringify(error.row_number)} - <strong>Lỗi:</strong> ${error.message}</li>`;
                                });
                                errorHtml += '</ul></div>';
                                $errors.html(errorHtml);
                            }
                        } else {
                            $summary.html(`<div class="alert alert-danger">${response.message}</div>`);
                        }
                    } else {
                        // Lỗi khác (500, network, etc.)
                        let errorMsg = 'Có lỗi xảy ra khi import';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        $summary.html(`<div class="alert alert-danger">${errorMsg}</div>`);
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).text('Import');
                }
            });
        });

        // Handle Policy Objects Import
        $('#policy_import_form').on('submit', function(e) {
            e.preventDefault();
            console.log('submit policy_import_form');

            let formData = new FormData(this);
            let $btn = $('#btn_import_policy');
            let $results = $('#policy_import_results');
            let $summary = $('#policy_import_summary');
            let $errors = $('#policy_import_errors');

            $btn.prop('disabled', true).text('Đang import...');
            $results.hide();

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $results.show();

                    if (response.success) {
                        $summary.html(`
                            <div class="alert alert-success">
                                Thành công: ${response.results.success_count}<br>
                                Lỗi: ${response.results.error_count}<br>
                                Tổng xử lý: ${response.results.total_processed}
                            </div>
                        `);

                        if (response.results.error_count > 0) {
                            let errorHtml = '<div class="alert alert-warning"><h6> <strong>Chi tiết lỗi:</strong></h6><ul>';
                            response.results.errors.forEach(function(error) {
                                errorHtml += `<li><strong>Dòng:</strong> ${JSON.stringify(error.row_number)} - <strong>Lỗi:</strong> ${error.message}</li>`;
                            });
                            errorHtml += '</ul></div>';
                            $errors.html(errorHtml);
                        } else {
                            $errors.empty();
                        }
                    } else {
                        $summary.html(`<div class="alert alert-danger">${response.message}</div>`);
                    }
                },
                error: function(xhr) {
                    $results.show();

                    // Xử lý response 422 (validation error) với thông tin chi tiết
                    if (xhr.status === 422 && xhr.responseJSON) {
                        let response = xhr.responseJSON;

                        if (response.results) {
                            // Hiển thị thông tin chi tiết về import
                            $summary.html(`
                                <div class="alert alert-danger">
                                    Thành công: ${response.results.success_count}<br>
                                    Lỗi: ${response.results.error_count}<br>
                                    Tổng xử lý: ${response.results.total_processed}
                                </div>
                            `);

                            // Hiển thị chi tiết lỗi nếu có
                            if (response.results.errors && response.results.errors.length > 0) {
                                let errorHtml = '<div class="alert alert-warning"><h6>Chi tiết lỗi:</h6><ul>';
                                response.results.errors.forEach(function(error) {
                                    errorHtml += `<li><strong>Dòng:</strong> ${JSON.stringify(error.row_data)} - <strong>Lỗi:</strong> ${error.message}</li>`;
                                });
                                errorHtml += '</ul></div>';
                                $errors.html(errorHtml);
                            }
                        } else {
                            $summary.html(`<div class="alert alert-danger">${response.message}</div>`);
                        }
                    } else {
                        // Lỗi khác (500, network, etc.)
                        let errorMsg = 'Có lỗi xảy ra khi import';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        $summary.html(`<div class="alert alert-danger">${errorMsg}</div>`);
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).text('Import');
                }
            });
        });
    </script>
@endsection
