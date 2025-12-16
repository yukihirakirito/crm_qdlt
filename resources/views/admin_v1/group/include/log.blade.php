<div class="row">
    <div class="col-lg-12">
        <div class="kt-portlet">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Lọc dữ liệu
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="author">Người xử lý</label>
                        <select name="author" data-type="author" id="author" class="form-control">
                            <option value="-1">Tìm kiếm theo cán bộ xử lý</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="relation_login">Sinh viên</label>
                        <select name="relation_login" data-type="relation_login" id="relation_login" class="form-control">
                            <option value="-1">Tìm kiếm theo mã số sinh viên</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="kt-portlet">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title" data-html="true" data-original-title="<b>Lưu ý: </b>Lịch sử tìm kiếm sẽ bị giới hạn ở 1.000.000 bản ghi mới nhất do 1 số vấn đề về kỹ thuật." data-toggle="kt-tooltip">
                        Lịch sử quản lý  <i class="fa fa-exclamation-circle"></i>
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                @if(session('status'))
                    <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                        <div class="alert-text">{!!  session('status')['messages']  !!}</div>
                    </div>
                @endif
                <div class="table-responsive">
                    <table class="table" id="example">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Người thực hiện</th>
                            <th>Thời gian</th>
                            <th>mô tả</th>
                            <th>Lớp</th>
                            <th>Môn học</th>
                            <th>Hành động</th>
                            <th>Địa chỉ thực hiện</th>
                            <th>Sinh viên</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach(($result_main ?? []) as $main_item)
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>