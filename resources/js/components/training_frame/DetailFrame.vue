<template>
    <div class="w-100 page-detail-frame">
        <loading :active.sync="isLoading" :can-cancel="true" :is-full-page="true" />

        <div class="w-100">
            <div class="row">
              <!-- Cột trái -->
              <div class="col-md-6">
                <div class="form-group">
                  <label for="input-name">Tên khung đào tạo<span class="text-danger">*</span></label>
                  <input v-model="isForm.name" type="text" id="input-name" class="form-control" placeholder="Tên chương trình">
                </div>
                <div class="form-group">
                  <label for="select-education_system">Hệ đào tạo<span class="text-danger">*</span></label>
                  <select v-model="isForm.education_system" id="select-education_system" class="form-control" disabled>
                    <option v-for="e in educationSystems" :value="e.id" :key="e.id">{{ e.name }}</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="input-number-of-period">Tổng số giai đoạn (Học kỳ)<span class="text-danger">*</span></label>
                  <input v-model="isForm.number_of_period" type="number" id="input-number-of-period" class="form-control" min="1">
                </div>

                <div class="form-group">
                  <label for="select-brand">Mã chuyên ngành</label>
                  <select v-model="isForm.brand_code" id="select-brand" class="form-control" disabled>
                    <option v-for="brand in listBrand" :value="brand.code" :key="brand.id">
                      {{ brand.code }} - {{ brand.name }}
                    </option>
                  </select>
                </div>
                <div class="form-group">
                    <label for="input-nganh">Khoa</label>
                    <input v-model="isForm.nganh" type="text" id="input-nganh" class="form-control" disabled>
                  </div>
                  <div class="form-group">
                    <label for="input-chuyen_nganh">Ngành</label>
                    <input v-model="isForm.chuyen_nganh" type="text" id="input-chuyen_nganh" class="form-control" disabled>
                  </div>
                  <div class="form-group">
                    <label for="input-noi-dung">Chuyên ngành</label>
                    <input v-model="isForm.noi_dung" type="text" id="input-noi-dung" class="form-control" disabled>
                  </div>
              </div>
          
              <!-- Cột phải -->
              <div class="col-md-6">
                <div class="form-group">
                    <label for="input-name_en">Tên khung tiếng Anh<span class="text-danger">*</span></label>
                    <input v-model="isForm.name_en" type="text" id="input-name_en" class="form-control" placeholder="Tên tiếng Anh">
                </div>
                <div class="form-group">
                  <label for="input-nganh-in-bang">Ngành in bằng VI<span class="text-danger">*</span></label>
                  <input v-model="isForm.nganh_in_bang" type="text" id="input-nganh-in-bang" class="form-control">
                </div>
                <div class="form-group">
                  <label for="input-nganh-in-bang-en">Ngành in bằng EN<span class="text-danger">*</span></label>
                  <input v-model="isForm.nganh_in_bang_en" type="text" id="input-nganh-in-bang-en" class="form-control">
                </div>
                <div class="form-group">
                  <label for="input-chuyen-nganh-in-bang">Chuyên ngành in bằng VI<span class="text-danger">*</span></label>
                  <input v-model="isForm.chuyen_nganh_in_bang" type="text" id="input-chuyen-nganh-in-bang" class="form-control">
                </div>
                <div class="form-group">
                  <label for="input-chuyen-nganh-in-bang-en">Chuyên ngành in bằng EN<span class="text-danger">*</span></label>
                  <input v-model="isForm.chuyen_nganh_in_bang_en" type="text" id="input-chuyen-nganh-in-bang-en" class="form-control">
                </div>
                <div class="form-group">
                    <label for="input-description">Mô tả</label>
                    <input v-model="isForm.description" type="text" id="input-description" class="form-control" placeholder="Mô tả ngắn gọn">
                </div>
                <div class="form-group d-flex justify-content-end" style="margin-top: 38px;">
                    <button class="btn btn-success" @click="onClickSaveFrame()">Lưu thông tin khung</button>
                </div>
              </div>
            </div>
        </div>
          

        <div class="row">
            <div class="col">
                <div class="page-detail-frame-tabs mt-4">
                    <div class="kt-portlet kt-portlet--tabs">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-toolbar">
                                <ul
                                    class="
                                        nav
                                        nav-tabs
                                        nav-tabs-line
                                        nav-tabs-line-danger
                                        nav-tabs-line-2x
                                        nav-tabs-line-right
                                    "
                                    role="tablist"
                                >
                                    <li class="nav-item">
                                        <a
                                            class="nav-link active kt-font-boldest kt-font-transform-u"
                                            href="#giai-doan"
                                            data-toggle="tab"
                                            role="tab"
                                        >
                                            Giai đoạn
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a
                                            class="nav-link kt-font-boldest kt-font-transform-u"
                                            href="#sinh-vien"
                                            data-toggle="tab"
                                            role="tab"
                                        >
                                            Sinh viên
                                        </a>
                                    </li>
<!-- 
                                    <li class="nav-item">
                                        <a
                                            class="nav-link kt-font-boldest kt-font-transform-u"
                                            href="#mon-hoc-tu-chon"
                                            data-toggle="tab"
                                            role="tab"
                                        >
                                            Môn học tự chọn
                                        </a>
                                    </li> -->
                                </ul>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="giai-doan" role="tabpanel">
                                    <div class="row">
                                        <div class="col text-right">
                                            <div class="zone-control-stage">
                                                <button
                                                    class="btn btn-success mr-2"
                                                    @click="onClickCreateStage()"
                                                >
                                                    Thêm mới
                                                </button>

                                                <button
                                                    class="btn btn-primary"
                                                    @click="onClickImportStage()"
                                                >
                                                    Tải dữ liệu môn học theo kỳ
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <template v-for="(stage, idxStage) in ListStage" >
                                        <div class="zone-stage" :key="`stage-${idxStage + 1}`">
                                            <p><b>Giai đoạn: </b><i>{{ stage.period_name }}</i></p>

                                            <table class="table">
                                                <thead>
                                                    <tr class="table-primary">
                                                        <th>Tên môn</th>
                                                        <th>Mã chuyển đổi</th>
                                                        <th>Mã môn</th>
                                                        <th>Số tín chỉ</th>
                                                        <th>Học phí</th>
                                                        <th>Phí học lại</th>
                                                        <th>Phí thi lại</th>
                                                        <th class="text-center">Xóa</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(draPeriodSubject, idxDraPeriodSubject) in stage.period_subject" :key="`period_subject_${idxDraPeriodSubject + 1}`">
                                                        <td>{{ draPeriodSubject.subject_name }}</td>
                                                        <td>{{ draPeriodSubject.skill_code }}</td>
                                                        <td>{{ draPeriodSubject.subject_code }}</td>
                                                        <td>{{ draPeriodSubject.number_of_credit }}</td>
                                                        <td>{{ draPeriodSubject.tuition_fee }}</td>
                                                        <td>{{ draPeriodSubject.relearn_fee }}</td>
                                                        <td>{{ draPeriodSubject.retest_fee }}</td>
                                                        <td class="text-center">
                                                            <button
                                                                class="btn btn-danger w-100"
                                                                @click="onClickDelPeriodSubject(stage, draPeriodSubject)"
                                                            >
                                                                Xoá
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="6">
                                                            <button
                                                                class="btn btn-success"
                                                                @click="onClickCreatePeriodSubject(stage.period_subject, stage.id)"
                                                            >
                                                                Thêm môn học
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </template>
                                </div>

                                <div class="tab-pane" id="sinh-vien" role="tabpanel">
                                    <div class="row">
                                        <div class="col-3">
                                            <div class="form-group">
                                                <input type="text" class="form-control" v-model="searchStudent" placeholder="Nhập mã sinh viên"></input>
                                            </div>
                                        </div>
                                        <div class="col-2 p-0">
                                            <div class="form-group">
                                                <button
                                                    type="button"
                                                    class="btn btn-primary w-100"
                                                    @click="handleGetListStudent(true)"
                                                >
                                                    <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-2"></div>
                                        <div class="col-3">
                                            <div class="form-group">
                                                <input type="file" class="form-control" @change="onFileChangeStudent"/>
                                                <a :href="(getOrigin + '/example/import/sample-edit-curriculum-student.xlsx')" target="_blank">
                                                    <i class="fa-solid fa-download"></i> Tải xuống file mẫu
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-2 p-0">
                                            <div class="form-group">
                                                <button
                                                    type="button"
                                                    class="btn btn-primary w-100"
                                                    @click="onClickUploadCurriculumStudent()"
                                                >
                                                    <i class="fa-solid fa-file-arrow-up"></i> Tải lên
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <table class="table">
                                        <thead>
                                            <tr class="table-primary">
                                                <th>Tên đăng nhập</th>
                                                <th>Mã người dùng</th>
                                                <th>Họ</th>
                                                <th>Tên đệm</th>
                                                <th>Tên</th>
                                                <th>Ngày sinh</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(student, idxStudent) in ListStudent" :key="`student-${idxStudent + 1}`">
                                                <td>{{ student.user_login }}</td>
                                                <td>{{ student.user_code }}</td>
                                                <td>{{ student.user_surname }}</td>
                                                <td>{{ student.user_middlename }}</td>
                                                <td>{{ student.user_givenname }}</td>
                                                <td>{{ student.user_DOB }}</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <div class="mt-2">
                                        <b-row>
                                            <b-col>
                                                <b-form-group label="Số lượng hiển thị" label-for="customPerPageStudent">
                                                    <b-form-select
                                                        id="customPerPageStudent"
                                                        v-model="customer_per_page_list_student"
                                                        style="width: 100px; border-radius: 45px"
                                                        :options="optionsPerPage"
                                                        @input="getPerPageListStudent"
                                                    />
                                                </b-form-group>
                                            </b-col>
                                        </b-row>

                                        <b-row>
                                            <b-col>
                                                <pagination
                                                    :total-pages="paginationListStudent.total_page"
                                                    :total="paginationListStudent.total"
                                                    :per-page="paginationListStudent.per_page"
                                                    :current-page="paginationListStudent.current_page"
                                                    @pagechanged="getCurrentPageListStudent"
                                                />
                                            </b-col>
                                        </b-row>
                                    </div>
                                </div>

                                <div class="tab-pane" id="mon-hoc-tu-chon" role="tabpanel">
                                    <div class="row">
                                        <div class="col text-right">
                                            <button
                                                class="btn btn-success width-button mt-col"
                                                @click="openModalAddElectiveGroup()"
                                            >
                                                Tạo học phần tự chọn
                                            </button>
                                        </div>
                                    </div>
                                    <!-- Tạo học phần tự chọn -->
                                    <div class="modal fade" id="addElectiveGroup" tabindex="-1" role="dialog" aria-labelledby="smsProgressModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5>
                                                        <span class="font-weight-bold">Tạo học phần tự chọn</span>
                                                    </h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="item-form">
                                                        <label for="input-course-name">Tên học phần</label>
                                                        <input
                                                            v-model="newGroupElective.name"
                                                            type="text"
                                                            name="input-course-name"
                                                            id="input-course-name"
                                                            class="form-control"
                                                            placeholder="Tên học phần"
                                                        >
                                                    </div>

                                                    <div class="item-form">
                                                        <label for="select-status">Trạng thái</label>

                                                        <select v-model="newGroupElective.status" name="select-status" id="select-status" class="form-control">
                                                            <option value="0" selected >Không kích hoạt</option>
                                                            <option value="1" disabled>Kích hoạt</option>
                                                        </select>
                                                        <small class="form-text text-muted">Trạng thái của học phần sẽ tự động thay đổi khi thêm 1 môn học trong khung và khớp với kỳ hiện lựa chọn</small>
                                                    </div>

                                                    <div class="item-form">
                                                        <label for="select-ky-thu">Kỳ học</label>

                                                        <select v-model="newGroupElective.ki_thu" name="select-ky-thu" id="select-ky-thu" class="form-control">
                                                            <option :value="null">Lựa chọn kỳ thứ</option>

                                                            <option v-for="(term, idx) in listTerm" :value="term.value" :key="idx">
                                                                {{ term.text }}
                                                            </option>
                                                        </select>
                                                    </div>

                                                    <div class="item-form">
                                                        <label for="input-note">Ghi chú</label>
                                                        <textarea
                                                            v-model="newGroupElective.note"
                                                            class="form-control"
                                                            name="input-note"
                                                            id="input-note"
                                                            cols="6"
                                                            rows="6"
                                                        />
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col text-right">
                                                        <button
                                                            class="btn btn-success width-button mt-col"
                                                            @click="handleCreateGroupElective()"
                                                        >
                                                            Tạo
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Điểu chỉnh môn học -->

                                    <div class="zone-form">
                                        <div class="bd-example">
                                            <!-- Danh sách học phần -->

                                            <h2 style="margin-top: 10px; margin-bottom: 20px;">Danh sách học phần tự chọn</h2>
                                            <div v-for="electiveGroup in electiveGroups" :key="electiveGroup.elective_group_data.id">
                                                <div class="modal fade" :id="'addSubject_'+ electiveGroup.elective_group_data.id" data-backdrop="true" role="dialog" aria-labelledby="addSubjectLabel" aria-hidden="true" >
                                                    <div class="modal-dialog modal-lg" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="addSubjectLabel">Điều chỉnh môn học</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <form class="form-edit-subject">
                                                                <div class="modal-body">
                                                                    <input type="hidden" name="elective_group_id" :value="handleGetParamInURL('id')">
                                                                    <div class="form-group">
                                                                        <select
                                                                            multiple="multiple"
                                                                            name="list_subject[]"
                                                                            :id="'group_subject_select_'+ electiveGroup.elective_group_data.id"
                                                                            v-model="electiveGroup.list_subjects"
                                                                            @change="editSubjectGroup(electiveGroup)"
                                                                        >
                                                                            <option
                                                                                v-for="subject in electiveSubjects"
                                                                                :value="subject.id"
                                                                                :key="subject.id"
                                                                            >
                                                                                {{subject.skill_code}} - {{subject.subject_code}} {{subject.subject_name}}
                                                                            </option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-primary submit-edit-subject"
                                                                        @click="updateElectiveSubjects(electiveGroup)"
                                                                    >Lưu thay đổi</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal fade" id="editElectiveGroup" tabindex="-1" role="dialog" aria-labelledby="smsProgressModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5>
                                                                    <span class="font-weight-bold">Tạo học phần tự chọn</span>
                                                                </h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="item-form">
                                                                    <label for="input-course-name">Tên học phần</label>
                                                                    <input
                                                                        v-model="electiveGroup.elective_group_data.name"
                                                                        type="text"
                                                                        name="input-course-name"
                                                                        id="input-course-name"
                                                                        class="form-control"
                                                                        placeholder="Tên học phần"
                                                                    >
                                                                </div>

                                                                <div class="item-form">
                                                                    <label for="select-status">Trạng thái</label>

                                                                    <select v-model="electiveGroup.elective_group_data.status" name="select-status" id="select-status" class="form-control">
                                                                        <option value="0" selected >Không kích hoạt</option>
                                                                        <option value="1" disabled>Kích hoạt</option>
                                                                    </select>
                                                                    <small class="form-text text-muted">Trạng thái của học phần sẽ tự động thay đổi khi thêm 1 môn học trong khung và khớp với kỳ hiện lựa chọn</small>
                                                                </div>

                                                                <div class="item-form">
                                                                    <label for="select-ky-thu">Kỳ học</label>

                                                                    <select v-model="electiveGroup.elective_group_data.ki_thu" name="select-ky-thu" id="select-ky-thu" class="form-control">
                                                                        <option :value="null">Lựa chọn kỳ thứ</option>

                                                                        <option v-for="(term, idx) in listTerm" :value="term.value" :key="idx">
                                                                            {{ term.text }}
                                                                        </option>
                                                                    </select>
                                                                </div>

                                                                <div class="item-form">
                                                                    <label for="input-note">Ghi chú</label>
                                                                    <textarea
                                                                        v-model="electiveGroup.elective_group_data.note"
                                                                        class="form-control"
                                                                        name="input-note"
                                                                        id="input-note"
                                                                        cols="6"
                                                                        rows="6"
                                                                    />
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <div class="col text-right">
                                                                    <button
                                                                        class="btn btn-success width-button mt-col"
                                                                        @click="updateElectiveGroup(electiveGroup)"
                                                                    >
                                                                        Lưu
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="list-elective">
                                                    <div class="item" style="margin-top: 80px;">
                                                        <div class="row">
                                                            <div class="col-4">
                                                                <h4>{{electiveGroup.elective_group_data.name}}</h4>
                                                            </div>
                                                            <div class="col-8">
                                                                <button
                                                                    class="btn btn-danger float-right btn-edit-subject ml-1"
                                                                    @click="deleteElectiveGroup(electiveGroup)"
                                                                >
                                                                    Xoá học phần
                                                                </button>
                                                                <button
                                                                    class="btn btn-primary float-right btn-edit-subject"
                                                                    @click="openEditElectiveGroup()"
                                                                >
                                                                    Chỉnh sửa học phần
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-2"><b>Người tạo: {{electiveGroup.elective_group_data.created_user}}</b></div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-2"><b>Kỳ học: Kỳ thứ {{electiveGroup.elective_group_data.ki_thu}}</b></div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-3">
                                                                <b>
                                                                    Trạng thái:
                                                                    <span v-if="electiveGroup.elective_group_data.status == 0 " style="color: brown;">
                                                                        {{electiveGroup.elective_group_data.group_status}}
                                                                    </span>
                                                                    <span v-else style="color: green;">
                                                                        {{electiveGroup.elective_group_data.group_status}}
                                                                    </span>
                                                                </b>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12"><b>Ghi chú: {{electiveGroup.elective_group_data.note}}</b></div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-3"><b>Danh sách môn học:</b></div>
                                                            <div class="col-9">
                                                                <button
                                                                    class="btn btn-primary float-right btn-edit-subject"
                                                                    @click="editSubjectGroup(electiveGroup)"
                                                                >
                                                                    Chỉnh sửa môn học tự chọn
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <table class="table">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Stt</th>
                                                                            <th>Mã chuyển đổi</th>
                                                                            <th>Mã môn</th>
                                                                            <th>Tên môn</th>
                                                                            <th>Môn học trong khung</th>
                                                                            <th>Ghi chú</th>
                                                                            <th>Hành động</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr v-for="(subject, index) in electiveGroup.list_subject_detail" :key="index">
                                                                            <th scope="row">{{ index }}</th>
                                                                            <th scope="row">{{ subject.skill_code }}</th>
                                                                            <th scope="row">{{ subject.subject_code }}</th>
                                                                            <th scope="row">{{ subject.subject_name }}</th>
                                                                            <th scope="row" v-if="subject.main_subject == 1">
                                                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-lg" viewBox="0 0 16 16" style="font-weight: bold; color: #16c574;">
                                                                                    <path d="M13.485 1.431a1.473 1.473 0 0 1 2.104 2.062l-7.84 9.801a1.473 1.473 0 0 1-2.12.04L.431 8.138a1.473 1.473 0 0 1 2.084-2.083l4.111 4.112 6.82-8.69a.486.486 0 0 1 .04-.045z"/>
                                                                                </svg>
                                                                            </th>
                                                                            <th scope="row" v-else>
                                                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16" style="font-weight: bold; color: #e62335;">
                                                                                    <path d="M1.293 1.293a1 1 0 0 1 1.414 0L8 6.586l5.293-5.293a1 1 0 1 1 1.414 1.414L9.414 8l5.293 5.293a1 1 0 0 1-1.414 1.414L8 9.414l-5.293 5.293a1 1 0 0 1-1.414-1.414L6.586 8 1.293 2.707a1 1 0 0 1 0-1.414z"/>
                                                                                </svg>
                                                                            </th>
                                                                            <th scope="row">{{ subject.note }}</th>
                                                                            <th scope="row"></th>

                                                                         </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <b-modal
            v-model="modalStageCreate.show"
            no-close-on-esc
            no-close-on-backdrop
            hide-header-close
            size="lg"
            title="Tạo lịch trình chi tiết"
            scrollable
            ok-title="Lưu"
            cancel-title="Hủy"
            @ok="handleCreateStage"
            @cancel="handleCancelStage"
        >
            <template #default>
                <div class="zone-stage-create">
                    <div class="item-form">
                        <label for="input-curriculum">Khung chương trình</label>
                        <input
                            :value="isForm.name"
                            type="text"
                            name="input-curriculum"
                            id="input-curriculum"
                            class="form-control"
                            disabled
                        />
                    </div>

                    <div class="item-form">
                        <label for="input-period-name">Tên kỳ</label>
                        <input
                            v-model="modalStageCreate.stage.period_name"
                            type="text"
                            name="input-period-name"
                            id="input-period-name"
                            class="form-control"
                            placeholder="Tên kỳ"
                        />
                    </div>

                    <div class="item-form">
                        <label for="input-ordering">Kỳ thứ</label>
                        <input
                            v-model="modalStageCreate.stage.ordering"
                            type="text"
                            name="input-ordering"
                            id="input-ordering"
                            class="form-control"
                            placeholder="Thứ tự hoàn thành"
                        />
                    </div>

                    <div class="item-form">
                        <label for="input-period-description">Mô tả</label>
                        <input
                            v-model="modalStageCreate.stage.period_description"
                            type="text"
                            name="input-period-description"
                            id="input-period-description"
                            class="form-control"
                            placeholder="Mô tả"
                        />
                    </div>

                    <div class="item-form">
                        <label for="input-number-of-subject">Tổng số môn</label>
                        <input
                            v-model="modalStageCreate.stage.number_of_subject"
                            type="text"
                            name="input-number-of-subject"
                            id="input-number-of-subject"
                            class="form-control"
                            placeholder="Tổng số môn"
                        />
                    </div>

                    <div class="item-form">
                        <label for="input-fee">Học phí</label>
                        <input
                            v-model="modalStageCreate.stage.fee_amount"
                            type="text"
                            name="input-fee"
                            id="input-fee"
                            class="form-control"
                            placeholder="Học phí"
                        />
                    </div>

                    <div class="item-form">
                        <label for="input-book-rent-fee">Phí sách</label>
                        <input
                            v-model="modalStageCreate.stage.book_fee"
                            type="text"
                            name="input-book-rent-fee"
                            id="input-book-rent-fee"
                            class="form-control"
                            placeholder="Phí sách"
                        />
                    </div>
                </div>
            </template>
        </b-modal>

        <b-modal
            v-model="modalStageSubject.show"
            no-close-on-esc
            no-close-on-backdrop
            hide-header-close
            size="lg"
            title="Thêm môn học"
            scrollable
            ok-title="Lưu"
            cancel-title="Hủy"
            @ok="handleSubmitModalStageSubject"
            @cancel="handleCancelModalStageSubject"
        >
            <template #default>
                <div class="col">
                    <div class="row d-flex align-items-end">
                        <div class="col text-left">
                            <small class="font-italic">Enter để tìm kiếm</small>
                            <input 
                                type="text" 
                                class="form-control" 
                                placeholder="Tìm kiếm môn học" 
                                style="max-width: 300px;"  
                                v-model="modalStageSubject.search"
                                @keyup.enter="handleGetListSubject('stage')"
                                id="input-search-subject"
                            >
                        </div>

                        <div class="col text-right">
                            <p>Đã lựa chọn: <b>{{ modalStageSubject.listSelected.length }}</b> môn học</p>
                        </div>
                    </div>
                    <table class="table">
                        <thead>
                            <tr class="table-primary">
                                <th class="text-center">Chọn</th>
                                <th>Tên môn</th>
                                <th class="text-center">Mã chuyển đổi</th>
                                <th class="text-center">Mã môn</th>
                                <th class="text-center">Số tín chỉ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="subject in listAddSubject"
                                :key="subject.id"
                            >
                                <td class="text-center">
                                    <input
                                        type="checkbox"
                                        :value="subject.id"
                                        :checked="handleCheckedSubject(listAddSubject, subject.id)"
                                        @input="onCheckSubject(subject.id)"
                                        :id="'checkbox-subject-' + subject.id"
                                    >
                                </td>
                                <td>
                                    {{ subject.subject_name }}
                                </td>
                                <td class="text-center">
                                    {{ subject.skill_code }}
                                </td>
                                <td class="text-center">
                                    {{ subject.subject_code }}
                                </td>
                                <td class="text-center">
                                    {{ subject.num_of_credit }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </template>
        </b-modal>

        <b-modal
            v-model="modalStageImportSubject.show"
            no-close-on-esc
            no-close-on-backdrop
            hide-header-close
            title="Tải dữ liệu môn học theo kỳ"
            scrollable
            ok-title="Nhập"
            cancel-title="Hủy"
            @cancel="handleCancelModalImportStageSubject"
            @ok="handleSubmitModalImportStageSubject"
        >
            <template #default>
                <div class="zone-import">
                    <p>1. Tạo một file excel có định dạng mẫu như sau: </p>
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th>Period orderting(kỳ học)</th>
                          <th>subject_code(Mã môn)</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>1</td>
                          <td>COM1071</td>
                        </tr>
                      </tbody>
                    </table>

                    <p>2. Tải file lên sau đó bấm "Nhập".</p>
                    <div class="form-outline">
                      <label for="import-subject-eng" class="form-label-file">Chọn file:</label>
                      <input
                        type="file"
                        name="import-stage-subject"
                        id="import-stage-subject"
                        class="form-control mb-2"
                        @change="handleSetFileImportStageSubject"
                        accept=".xlsx, .xls, .csv"
                      />
                      <i>Tải file mẫu
                            <a
                                :href="(getOrigin + '/admin/curriculum/preiod/export-template')"
                                id="example_file"
                                class="kt-link kt-font-danger"
                                target="_blank"
                            >
                                tại đây
                            </a>
                        </i>
                    </div>
                </div>
            </template>
        </b-modal>
    </div>
</template>
<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import pagination from "../paginate/index.vue";

export default {
    name: 'DetailFrame',
    components: {
        Loading,
        pagination,
    },
    computed: {
        getOrigin() {
            return window.location.origin;
        }
    },
    data() {
        return {
            initDone: false,
            isLoading: false,
            idHandle: null,
            isForm: {
                id: null,
                name: '',
                name_en: null,
                number_of_period: 0,
                description: '',
                brand_code: null,
                khoa: '',
                nganh: '',
                chuyen_nganh: '',
                noi_dung: '',
                nganh_in_bang: '',
                nganh_in_bang_en: '',
                chuyen_nganh_in_bang: '',
                chuyen_nganh_in_bang_en: '',
            },
            ListStage: [],
            ListStudent: [],
            customer_per_page_list_student: 10,
            paginationListStudent: {
                path: "",
                total: 0,
                current_page: 0,
                per_page: 0,
                total_page: 0,
            },
            optionsPerPage: [
                { value: 10, text: "10" },
                { value: 20, text: "20" },
                { value: 50, text: "50" },
                { value: 100, text: "100" },
                { value: 250, text: "250" },
                { value: 500, text: "500" },
            ],

            listBranch: [],
            listBranchObject: [],
            optionalSubject: {
                elective_group_data: {
                    id: null,
                    name: '',
                    status: null,
                    ki_thu: null,
                    note: '',
                },
                list_subjects: [],
                list_id_subjects: [],
            },

            listStatus: [
                { value: 0, text: 'Kích hoạt' },
                { value: 1, text: 'Không kích hoạt' },
            ],
            listTerm: [],

            modalStageCreate: {
                show: false,
                stage: {
                    curriculum_id: null,
                    period_name: '',
                    period_description: '',
                    ordering: '',
                    number_of_subject: '',
                    fee_amount: '',
                    book_fee: '',
                    book_rent_fee: '',
                }
            },
            modalStageSubject: {
                show: false,
                id: null,
                listSelected: [],
            },
            listAddSubject: [],
            electiveSubjects: [],
            modalStageImportSubject: {
                show: false,
                file: null,
            },
            newGroupElective: {
                id: null,
                name: '',
                status: null,
                ki_thu: null,
                note: '',
            },
            electiveGroups:[],
            elective_group_subject: {
                elective_group : null,
                elective_subject : []
            },
            group_id: null,
            chosen_group : null,
            curriculum_id : null,

            isFormName: {
                name: 'Tên',
                name_en: 'Tên tiếng anh',
                number_of_period: 'Tổng số giai đoạn',
                // description: 'Mô tả',
                brand_code: 'Mã chuyên ngành',
                khoa: 'Khoá',
                nganh: 'Tên ngành',
                chuyen_nganh: 'Tên chuyên ngành',
                // noi_dung: 'Nội dung',
                nganh_in_bang: 'Ngành in bằng VI',
                nganh_in_bang_en: 'Ngành in bằng EN',
                chuyen_nganh_in_bang: 'Chuyên ngành in bằng VI',
                chuyen_nganh_in_bang_en: 'Chuyên ngành in bằng EN',
            },

            listBranch: [],
            listBranchObject: [],
            listBrand: [],
            searchStudent : '',
            formUploadStudent: {
                file: null,
                file_path: null,
            },
            educationSystems: [],
        }
    },
    created () {
        this.initData();
    },
    methods: {
        async initData() {
            this.isLoading = true;
            this.curriculum_id = this.handleGetParamInURL('id');
            this.listTerm = this.handleGenerateListTerm();
            await this.handleGetListBranch();
            await this.handleGetDetailFrame();
            await this.handleGetListStage();
            await this.handleGetListStudent(true);
            await this.getElectiveGroups();
            this.handleGetListSubject();
            this.isLoading = false;
            this.initDone = true;
            let _this = this;
            $("select[name='select-brand']").select2({
                placeholder: 'Chuyên ngành học',
                width: '100%',
            }).change(() => {
                _this.isForm.brand_code = $("select[name='select-brand']").val();
            });
        },
        async handleGetListSubject(modalType = null) {
            let params = {
                searchValue: this.modalStageSubject.search
            };
            const ID = this.handleGetParamInURL('id');
            this.isLoading = true;
            await axios
            .get(`/api/v1/lich-trinh/mon-tu-chon/list?curriculum_id=${ID}`, {params: params})
            .then((res)=>{
                if (modalType === 'stage') {
                    this.listAddSubject = res.list_subject ? res.list_subject : [];
                } else if (modalType === 'elective') {
                    this.electiveSubjects = res.list_subject ? res.list_subject : [];
                } else {
                    this.listAddSubject = res.list_subject ? res.list_subject : [];
                    this.electiveSubjects = res.list_subject ? res.list_subject : [];
                }
                this.isLoading = false;
            })
            .catch((error) => {
                this.isLoading = false;
            })
            .finally(() => {
                this.isLoading = false;
            });
        },
        handleGenerateListTerm() {
            const len = 11;
            let idx = 1;

            const result = [];

            while (idx <= len) {
                result.push({
                    value: idx,
                    text: `Kỳ ${idx}`,
                })

                idx++;
            }

            return result;
        },
        async handleGetListBranch() {
            try {
                let listBrand = [];
                await axios.get(`/api/v1/brand/get-list`, {
                    params: {
                        // syllabus_id: syllabuId
                    },
                    custom_err: false
                    })
                    .then((response) => {
                        listBrand = response.data;
                    })
                    .catch((error) => {
                        this.isLoading = false;
                        alert('Không thể tải danh sách ngành, vui lòng thử lại');
                        window.location.href = window.location.href;
                    });

                this.listBrand = listBrand || [];
            } catch (error) {
                console.log(error);
            }
        },
        handleGetListBranchObject() {
            if (this.initDone) {
                this.listBranchObject = [];
                this.isForm.branch_object_id = null;
                this.isForm.branch_object_code = null;
                this.isForm.branch_table_name = '';
                this.isForm.chuyen_nganh = '';
            }

            const BRANCH_CODE = this.handleGetItemInArr(this.listBranch, 'id', this.isForm.brand_code);

            if (BRANCH_CODE) {
                const BRANCH_OBJECT_ID = BRANCH_CODE.code || null;

                if (BRANCH_OBJECT_ID) {
                    this.isLoading = true;

                    axios.get(`/api/v1/lich-trinh/khung-chuong-trinh/chuyen-nganh/${BRANCH_OBJECT_ID}`)
                        .then((listBranchObject) => {
                            this.listBranchObject = listBranchObject || [];
                        })
                        .catch((error) => {
                            console.log(error);
                            this.listBranchObject = [];
                            this.isLoading = false;
                        });
                }
            }
        },
        async handleGetDetailFrame() {
            try {
                const ID = this.handleGetParamInURL('id');
                if (ID) {
                    this.idHandle = ID;
                    const frame = await axios.get(`/api/v1/lich-trinh/khung-chuong-trinh/chi-tiet/${ID}`);
                    this.isForm = frame.data.curriculum;
                    this.educationSystems = frame.data.education_systems;
                    this.handleGetListBranchObject();
                }
            } catch (error) {
                console.log(error);
            }
        },
        async handleGetListStage() {
            this.isLoading = true;
            const ID = this.handleGetParamInURL('id');

            await axios.get(`/api/v1/lich-trinh/giai-doan?c_id=${ID}`)
                .then(((stages) => {
                    this.ListStage = stages;
                    this.isLoading = false;
                }))
                .catch(() => {
                    this.ListStage.length = 0;
                    this.isLoading = false;
                });
        },
        async handleGetListStudent(isReset = false) {
            this.isLoading = true;
            const id = this.handleGetParamInURL('id');
            let FILTER = {
                page: isReset ? 1 : this.paginationListStudent.currentPage || 1,
                per_page: isReset ? 10 : this.paginationListStudent.perPage || 10,
            }

            FILTER = this.cleanObject(FILTER);

            const PARAMS = this.Obj2Param(FILTER);

            axios.get(`/api/v1/lich-trinh/sinh-vien?c_id=${id}&${ PARAMS ? `${PARAMS}` : '' }`, {params: {user_code: this.searchStudent}})

                .then(((students) => {
                    this.ListStudent = students.data;
                    this.paginationListStudent.path = students.path;
                    this.paginationListStudent.total = students.total;
                    this.paginationListStudent.current_page = students.current_page;
                    this.paginationListStudent.per_page = parseInt(students.per_page);
                    this.paginationListStudent.total_page = students.last_page;
                    this.isLoading = false;
                }))
                .catch(() => {
                    this.ListStudent.length = 0;
                    this.isLoading = false;
                });
        },

        async getElectiveGroups() {
            try {
                const ID = this.handleGetParamInURL('id');
                const URL = `/api/v1/lich-trinh/danh-sach-hoc-phan-tu-chon/${ID}`;

                await axios.get(URL)
                    .then((res)=>{
                        this.electiveGroups = res.elective_group_data;
                        console.log(this.electiveGroups);
                    });
            }
            catch(error) {
                console.log(error);
            }
        },

        getCurrentPageListStudent(value) {
            if (value !== this.paginationListStudent.currentPage) {
                this.paginationListStudent.currentPage = value;

                this.handleGetListStudent(false);
            }
        },
        getPerPageListStudent(value) {
            if (value !== this.paginationListStudent.perPage) {
                this.paginationListStudent.perPage = value;

                this.handleGetListStudent(false);
            }
        },
        cleanObject(obj, list = [null, undefined, '']) {
            for (var propName in obj) {
                if (list.includes(obj[propName])) {
                    delete obj[propName];
                }
            }

            return obj;
        },
        Obj2Param(obj) {
            var param = '';

            for (var key in obj) {
                param += key + '=' + obj[key] + '&';
            }

            return param.substring(0, param.length - 1);
        },
        handleGetItemInArr(arr, key, value) {
            const ITEM = arr.find(item => item[key] === value);

            return ITEM;
        },
        handleGetAllKeyInArr(arr, key) {
            const LIST_KEY = arr.map(item => {
                return item[key] ? item[key] : null;
            });

            return LIST_KEY;
        },

        handleGetParamInURL(key = 'id') {
            const QUERY_STRING = window.location.search;
            const QUERY_PARAMS = new URLSearchParams(QUERY_STRING);

            return QUERY_PARAMS.get(key);
        },

        onClickSaveFrame() {

            // init data
            const BRANCH_CODE = this.handleGetItemInArr(this.listBranch, 'id', this.isForm.brand_code);
            const BODY = {
                id: this.isForm.id,
                name: this.isForm.name,
                name_en: this.isForm.name_en,
                number_of_period: this.isForm.number_of_period,
                description: this.isForm.description,
                brand_code: this.isForm.brand_code,
                // khoa: this.isForm.khoa,
                nganh: this.isForm.nganh,
                chuyen_nganh: this.isForm.chuyen_nganh,
                noi_dung: this.isForm.noi_dung,
                nganh_in_bang: this.isForm.nganh_in_bang,
                nganh_in_bang_en: this.isForm.nganh_in_bang_en,
                chuyen_nganh_in_bang: this.isForm.chuyen_nganh_in_bang,
                chuyen_nganh_in_bang_en: this.isForm.chuyen_nganh_in_bang_en,
            };

            // validate dữ liệu
            let _validateName = this.isFormName;
            let _validate = false;
            let _validateStr = '';
            Object.keys(BODY).forEach(function(key) {
                if ((BODY[key] == '' || BODY[key] == null) && typeof _validateName[key] != "undefined") {
                    _validateStr += _validateName[key] + ' không được bỏ trống!\n';
                    _validate = true;
                }
            });

            if (_validate == true) {
                alert (_validateStr);
                return false;
            }

            if (this.isForm.number_of_period < 1) {
                alert ("Số giai đoạn không được bé hơn 1");
                return false;
            }

            // call ajax
            this.isLoading = true;
            axios.post(`/admin/curriculum/update`, BODY, {
                    custom_err: false
                })
                .then(() => {
                    alert('Cập nhật khung chương trình thành công');
                    this.isLoading = false;
                    window.location.href = window.location.href;
                })
                .catch((error) => {
                    console.log(error.message);
                    alert(error.message);
                    this.isLoading = false;
                })
        },

        handleGetArrValueInArr(arr, key = 'subject_id') {
            const len = arr.length;
            let idx = 0;
            const result = [];
            while (idx < len) {
                if (arr[idx][key]) {
                    result.push(arr[idx][key]);
                }
                idx++;
            }
            return result;
        },

        handleResetModalStage() {
            const STAGE = {
                curriculum_id: null,
                period_name: '',
                period_description: '',
                ordering: '',
                number_of_subject: '',
                fee_amount: '',
                book_fee: '',
                book_rent_fee: '',
            };

            this.modalStageCreate.stage = STAGE;
        },
        onClickCreateStage() {
            this.modalStageCreate.show = true;
        },
        handleCancelStage() {
            this.modalStageCreate.show = false;
            this.handleResetModalStage();
        },
        async handleCreateStage() {
            this.isLoading = true;
            let BODY = this.modalStageCreate.stage;
            BODY.curriculum_id = this.isForm.id;
            axios
                .post("/api/v1/lich-trinh/period", BODY)
                .then((res) => {
                    alert("Tạo học kỳ thành công!");
                    this.modalStageCreate.show = false;
                    this.handleGetListStage();
                    this.isLoading = false;
                })
                .catch((err) => {
                    console.log(err);
                    alert(err.message);
                    this.isLoading = false;
                });
        },
        handleCheckedSubject(list_subject = [], subject_id) {
            return list_subject.includes(subject_id);
        },
        handleResetModalStageSubject() {
            this.modalStageSubject.id = null;
            this.modalStageSubject.listSelected = [];
        },
        onCheckSubject(id) {
            if (this.modalStageSubject.listSelected.includes(id)) {
                this.modalStageSubject.listSelected = this.modalStageSubject.listSelected.filter((item) => item !== id);
            } else {
                this.modalStageSubject.listSelected.push(id);
            }
        },
        onClickCreatePeriodSubject(items, id) {
            const LIST_SUBJECT_SELECTED = this.handleGetAllKeyInArr(items, 'subject_id');
            this.modalStageSubject.listSelected = LIST_SUBJECT_SELECTED;
            this.modalStageSubject.id = id;

            this.modalStageSubject.show = true;
        },
        async handleSubmitModalStageSubject() {
            try {
                this.isLoading = true;

                const BODY = {
                    curriculum_id: this.isForm.id,
                    period_id: this.modalStageSubject.id,
                    list_subject: this.handleGenerateListStageSubject(this.modalStageSubject.listSelected),
                }

                const URL = `/api/v1/lich-trinh/subject-period`;

                await axios.post(URL, BODY);

                this.handleCancelModalStageSubject();

                await this.handleGetListStage();

                this.isLoading = false;
            } catch (error) {
                this.isLoading = false;
                console.log(error);
            }
        },
        handleGenerateListStageSubject(items = []) {
            const result = [];
            const len = items.length;
            let idx = 0;

            while (idx < len) {
                result.push({
                    subject_id: items[idx],
                })

                idx++;
            }

            return result;
        } ,
        handleCancelModalStageSubject() {
            this.modalStageSubject.show = false;
            this.handleResetModalStageSubject();
        },
        handleResetModelImportStageSubject() {
            this.modalStageImportSubject = {
                show: false,
                file: null,
            }
        },
        onClickImportStage() {
            this.modalStageImportSubject.show = true;
        },
        handleSetFileImportStageSubject() {
            const files = document.getElementById('import-stage-subject').files;

            if (files.length >= 0) {
                this.modalStageImportSubject.file = files[0];
            }
        },
        showFileNameImport(file) {
            if (file) {
                return file.name || '';
            }

            return '';
        },
        handleCancelModalImportStageSubject() {
            this.handleResetModelImportStageSubject();
        },
        async handleSubmitModalImportStageSubject() {
            this.isLoading = true;
            const ID = this.handleGetParamInURL('id');
            const files = document.getElementById('import-stage-subject').files;
            let _url = window.location.origin + '/admin/curriculum/preiod/update-period-subject';

            // Khởi tạo form import
            let formData = new FormData();
            formData.append('id', ID);
            formData.append('file', this.modalStageImportSubject.file);

            // Call axios
            let _this = this;
            await axios.post(_url, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    },
                    custom_err: false
                })
                .then(function (response) {
                    alert(response.message);
                    _this.isLoading = false;
                    _this.modalStageImportSubject.file = null;
                    _this.handleGetListStage();
                })
                .catch((err) => {
                    _this.isLoading = false;
                    alert(err.message);
                });
        },
        async onClickDelPeriodSubject(stage, subject) {
            if (!confirm("Bạn chắc chắn mốn xóa môn " + `${subject.subject_name} (${subject.subject_code})` + '?')) {
                return false;
            }

            try {
                this.isLoading = true;

                const { curriculum_id, id } = { ...stage, ...subject };

                if (curriculum_id && id) {
                    const { status, message } = await axios.delete(`/api/v1/lich-trinh/subject-period/delete?curriculum_id=${curriculum_id}&id=${id}`);

                    if (status === 200) {
                        await this.handleGetListStage();
                        this.isLoading = false;

                        this.$bvToast.toast(message, {
                            title: "Thành công",
                            autoHideDelay: 5000,
                            appendToast: true,
                            variant: "success",
                        });
                    } else {
                        await this.handleGetListStage();
                        this.isLoading = false;

                        this.$bvToast.toast(message, {
                            title: "Cảnh báo",
                            autoHideDelay: 5000,
                            appendToast: true,
                            variant: "warning",
                        });
                    }
                } else {
                    this.isLoading = false;
                }
            } catch (error) {
                await this.handleGetListStage();
                this.isLoading = false;

                this.$bvToast.toast("Đã xảy ra lỗi trong quá trình xử lý", {
                    title: "Cảnh báo",
                    autoHideDelay: 5000,
                    appendToast: true,
                    variant: "warning",
                });
            }
        },
        openModalAddElectiveGroup(){
            $("#addElectiveGroup").modal("show");
        },

        editSubjectGroup(elective_group){
            // this.elective_group_subject.elective_subject = subjectSelected;
            var select = document.getElementById('group_subject_select_'+ elective_group.elective_group_data.id);
            multi(select, {
                non_selected_header: "Danh sách môn học",
                selected_header: "Môn học đã chọn"
            });
            setTimeout(() => {
                let options = $('.multi-wrapper a.item');
                Object.entries(options).forEach(([k, option]) => {
                    if(this.electiveSubjects[$(option).attr('data-value')] && this.electiveSubjects[$(option).attr('data-value')].ordering != null){
                        if(this.electiveSubjects[$(option).attr('data-value')].ordering == elective_group.elective_group_data.ki_thu){
                            $(option).addClass('text-success');
                        }else{
                            $(option).addClass('text-danger');
                        }
                    };
                });
            }, 200);
            $("#addSubject_" + elective_group.elective_group_data.id).modal("show");
        },

        handleCreateGroupElective() {
            try {
                this.isLoading = true;
                const ID = this.handleGetParamInURL('id');
                const URL = `/api/v1/lich-trinh/mon-tu-chon/create`;

                const BODY = {
                    name: this.newGroupElective.name,
                    curriculum_id: ID,
                    status: this.newGroupElective.status,
                    ki_thu: this.newGroupElective.ki_thu,
                    note: this.newGroupElective.note,
                }
                axios.post(URL, BODY)
                    .then((res) => {
                        if(res.status == 'success'){
                            alert('Tạo học phần tự chọn thành công!');
                            this.electiveGroups = res.elective_groups.elective_group_data;
                            this.clearModalAddElectiveGroup();
                            this.getElectiveGroups();
                            $("#addElectiveGroup").modal("hide");
                        }else{
                            alert('Tạo học phần tự chọn thất bại!')
                        }
                        this.isLoading = false;
                    })
                    .catch((err) => {
                        this.isLoading = false;
                        console.log(err);
                    })

            } catch (error) {
                this.isLoading = false;
                console.log(error);
            }
        },
        clearModalAddElectiveGroup(){
            this.newGroupElective.name= null;
            this.newGroupElective.status= null;
            this.newGroupElective.ki_thu= null;
            this.newGroupElective.note= null;
        },

        updateElectiveSubjects(electiveGroup){
            this.isLoading = true;
            let result = this.isValidElectiveSubjects(electiveGroup);
            if(!result){
                this.isLoading = false;
                return 0;
            };
            electiveGroup = result;

            axios.post('/api/v1/lich-trinh/luu-hoc-phan-tu-chon', electiveGroup)
                .then((res)=>{
                    if(res.status == 'success'){
                        alert('Danh sách học phần tự chọn đã được chỉnh sửa');
                        this.getElectiveGroups();
                    }
                    else{
                        console.log(res);
                        alert("Thất bại!");
                    }
                    this.isLoading = false;
                })
                .catch ((error) => {
                    this.isLoading = false;
                    console.log(error);
                    alert("Thất bại!");
                    this.isLoading = false;
                })
        },

        isValidElectiveSubjects(electiveGroup){
            let subject_term = [];
            let subject_not_term = [];
            if(electiveGroup.elective_group_data.is_pull == 1){
                alert('Thông báo: Học phần đã được kéo về cơ sở, bạn không thể chỉnh sửa!')
                return false;
            }
            electiveGroup.list_subjects.forEach(subject_id => {
                if(this.electiveSubjects[subject_id].ordering != null){
                    if(this.electiveSubjects[subject_id].ordering == electiveGroup.elective_group_data.ki_thu){
                        subject_term.push(this.electiveSubjects[subject_id].subject_code);
                    }else{
                        subject_not_term.push(this.electiveSubjects[subject_id].subject_code);
                    }
                }
            });
            if(subject_term.length > 1){
                alert(`Thông báo: 1 học phần tự chọn chỉ được phép có một môn thuộc kỳ tương ứng: ${subject_term}`);
                return false;
            }
            if(subject_not_term.length > 0){
                alert(`Lưu ý: Môn học phải nằm trong kỳ ${electiveGroup.elective_group_data.ki_thu} của học phần tự chọn hoặc nằm ngoài khung đào tạo đang chọn.`)
                return false;
            }
            if(subject_term.length == 1){
                electiveGroup.elective_group_data.status = 1;
            }else{
                electiveGroup.elective_group_data.status = 0;
            }
            return electiveGroup;
        },

        deleteElectiveGroup(electiveGroup){
            this.isLoading = true;
            let group_id = electiveGroup.elective_group_data.id;
            axios.get('/api/v1/lich-trinh/hoc-phan-tu-chon/delete?id=' + group_id)
                .then((res)=>{
                    console.log(res);
                    if(res.status == 'success'){
                        alert("Bạn đã xoá học phần tự chọn " + electiveGroup.elective_group_data.name)
                        this.getElectiveGroups();
                    }
                    this.isLoading = false;
                })
                .catch ((error) => {
                    this.isLoading = false;
                    console.log(error);
                    alert("Thất bại!");
                    this.isLoading = false;
                })
        },
        openEditElectiveGroup(){
            $("#editElectiveGroup").modal("show");
        },
        updateElectiveGroup(electiveGroup) {
            axios.post('/api/v1/lich-trinh/hoc-phan-tu-chon/update', electiveGroup)
                .then((res)=>{
                    if(res.status == 'success'){
                        alert("Học phần tự chọn đã được cập nhật!")
                        window.location.reload();
                    }
                    this.isLoading = false;
                })
                .catch ((error) => {
                    this.isLoading = false;
                    console.log(error);
                    alert("Thất bại!");
                    this.isLoading = false;
                })
        },
        onFileChangeStudent(e) {
            this.formUploadStudent.file_path = e.target.value;
            this.formUploadStudent.file = e.target.files[0];
        },
        onClickUploadCurriculumStudent() {
            console.log(this.formUploadStudent);
            if(this.formUploadStudent.file_path != null){
                if (confirm("Bạn có chắc chắn muốn cập nhật danh sách sinh viên?")) {
                    this.updateCurriculumStudentByFile();
                }
            } else {
                alert("Vui lòng chọn file.");
            }
        },
        updateCurriculumStudentByFile() {
            this.isLoading = true;
            let formData = new FormData();
            formData.append("file", this.formUploadStudent.file);
            formData.append("curriculum_id", this.curriculum_id);
            axios
            .post(
                `/api/v1/training-frame/update-curriculum-student-by-file`,
                formData
            )
            .then((response) => {
                this.isLoading = false;
                if (response.error) {
                    alert(`Cập nhật thất bại ${response.error} sinh viên`);
                    this.isLoading = false;
                    this.handleGetListStudent();
                } else {
                    if (response.updated) {
                        alert(`Cập nhật thành công ${response.updated} sinh viên`);
                        this.isLoading = false;
                        this.handleGetListStudent();
                    } else {
                        alert(`Cập nhật thất bại`);
                        this.isLoading = false;
                    }
                }
            })
            .catch((error) => {
                this.isLoading = false;
                alert(`Cập nhật thất bại`);
            });
        },
    },
}
</script>

<style lang="scss" scoped>
.page-detail-frame {
    &__control {
        margin-bottom: 10px;
    }

    &__infor {
        .item-form {
            margin-bottom: 10px;
        }
    }

    table {
        th {
            vertical-align: middle;
        }

        td {
            vertical-align: middle;
        }
    }

    .table-optional-subject {
        th {
            min-width: 100px;
        }
    }

    .zone-form {
        .item-form {
            margin-bottom: 10px;
        }
    }

    .width-button {
        min-width: 100px
    }
}

.text-success{
    color: #28a745 !important;
}
.text-danger{
    color: #bd2130 !important;
}
.zone-stage-create {
    .item-form {
        margin-bottom: 10px;
    }
}
</style>
