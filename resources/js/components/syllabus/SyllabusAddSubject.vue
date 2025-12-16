<template>
  <div class="page-syllabus-add-subject">
    <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="true"/>

    <div class="page-syllabus-add-subject__basic-infor crm-mb">
      <div class="course-card">
        <!-- <div class="status-badge">
          <div class="dropdown ml-auto pl-2">
            <button
              style="background-color: transparent;"
              class="btn btn-sm dropdown-toggle border-0"
              type="button" id="dropdown"
              data-toggle="dropdown"
            >
              <i class="fas fa-ellipsis-v"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-right mt-3">
              <a
                class="dropdown-item"
                v-if="!data.syllabus.duyet"
                @click="onClickDuyetActiveSyllabus(data.syllabus.duyet)"
              >
                <i class="fas fa-check"></i> <b>Sửa</b>
              </a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item text-danger" @click="onClickDeleteSyllabus()">
                <i class="fas fa-trash"></i> <b>Xóa</b>
              </a>
            </div>
          </div>
        </div> -->

        <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <h2 class="text-dark font-weight-bold"><i class="fas fa-book-open"></i> Chi tiết môn học</h2>
            </div>
            <div class="row">
              <div class="col-md-4 mb-3">
                <div class="detail-item p-3 h-100">
                  <div class="detail-label">Bộ môn</div>
                  <div class="detail-value"> {{ this.isSyllabus.department.department_name }}</div>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="detail-item p-3 h-100">
                  <div class="detail-label">Mã môn học</div>
                  <div class="detail-value"> {{ this.isSyllabus.subject_code }} </div>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="detail-item p-3 h-100">
                  <div class="detail-label">Mã chuyển đổi</div>
                  <div class="detail-value"> {{ this.isSyllabus.skill_code }} </div>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="detail-item p-3 h-100">
                  <div class="detail-label">Tên môn học (VN)</div>
                  <div class="detail-value"> {{ this.isSyllabus.subject_name }} </div>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="detail-item p-3 h-100">
                  <div class="detail-label">Tên môn học (EN)</div>
                  <div class="detail-value"> {{ this.isSyllabus.subject_name_en }} </div>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="detail-item p-3 h-100">
                  <div class="detail-label">Số tín chỉ</div>
                  <div class="detail-value"> {{ this.isSyllabus.num_of_credit }} </div>
                </div>
              </div>
            </div>
        </div>
        <div class="crm-mb">
          <div class="kt-portlet kt-portlet--tabs">
            <div class="kt-portlet__head">
              <div class="kt-portlet__head-toolbar">
                <ul
                  class="nav nav-tabs nav-tabs-line nav-tabs-line-danger nav-tabs-line-2x nav-tabs-line-right"
                  role="tablist"
                >
                  <li class="nav-item">
                    <a
                      class="nav-link active kt-font-boldest kt-font-transform-u"
                      href="#tab-subject"
                      data-toggle="tab"
                      role="tab"
                    >
                      Các chương trình học
                    </a>
                  </li>
                  <li class="nav-item">
                    <a
                      class="nav-link kt-font-boldest kt-font-transform-u"
                      href="#tab-class"
                      data-toggle="tab"
                      role="tab"
                    >
                      Các lớp
                    </a>
                  </li>
                  <li class="nav-item">
                    <a
                      class="nav-link kt-font-boldest kt-font-transform-u"
                      href="#tab-session-type"
                      data-toggle="tab"
                      role="tab"
                    >
                      Loại buổi học
                    </a>
                  </li>
                </ul>
              </div>
            </div>

            <div class="kt-portlet__body">
              <div class="tab-content">
                <div class="tab-pane active" id="tab-subject" role="tabpanel">
                  <div class="zone-list-subject">
                    <span
                      :class="'item-subject ' + (subject.syllabus_id == data.syllabus.id ? 'activated': '')"
                      v-for="(subject, idxSubject) in isSyllabus.grade_syllabus"
                      @click="handleDriectSubject(subject.subject_id, subject.syllabus_id)"
                      :key="idxSubject"
                    >
                      {{ subject.syllabus_name || "" }}
                    </span>

                    <span
                      :class="'item-subject ' + (null == data.syllabus.id ? 'activated' : '')"
                      @click="openModalSyllabus('create')"
                    >
                      ✚
                    </span>
                  </div>

                  <div v-if="data.syllabus.id || data.syllabus.syllabus_code.length > 0">
                    <div class="position-relative mt-2">
                      <div :class="'status-badge d-flex align-items-center ' +  backgroundColorSyllabusStatus">
                        <i class="fas fa-check-circle"></i>
                        <span class="pl-2">{{ syllabusStatusName }}</span>
                        <div class="dropdown ml-auto pl-2">
                          <button
                            style="background-color: transparent;"
                            class="btn btn-sm dropdown-toggle border-0"
                            type="button" id="dropdown"
                            data-toggle="dropdown"
                          >
                              <i class="fas fa-ellipsis-v"></i>
                          </button>
                          <div class="dropdown-menu dropdown-menu-right mt-3">
                            <a
                              class="dropdown-item"
                              v-if="!data.syllabus.duyet"
                              @click="onClickDuyetActiveSyllabus(data.syllabus.duyet)"
                            >
                              <i class="fas fa-check"></i> <b>Duyệt</b>
                            </a>
                            <a
                              class="dropdown-item"
                              v-if="data.syllabus.duyet && data.syllabus.inactive"
                              @click="onClickActiveSyllabus(data.syllabus.inactive)">
                              <i class="fa-solid fa-check-double"></i> <b>Kích hoạt</b>
                            </a>
                            <a
                              class="dropdown-item"
                              v-if="data.syllabus.duyet && !data.syllabus.inactive"
                              @click="onClickActiveSyllabus(data.syllabus.inactive)">
                              <i class="fa-solid fa-circle-xmark"></i> <b>Huỷ kích hoạt</b>
                            </a>
                            <a
                              class="dropdown-item"
                              @click="openModalSyllabus('update')"
                              v-if="!data.syllabus.duyet"
                            >
                              <i class="fa-solid fa-pen-to-square"></i> <b>Chỉnh sửa</b>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" @click="onClickDeleteSyllabus()">
                              <i class="fas fa-trash"></i> <b>Xóa</b>
                            </a>
                          </div>
                        </div>
                      </div>

                      <div class="">
                        <div class="d-flex align-items-center mb-4">
                            <div class="course-icon mr-3">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div>
                                <h4 class="font-weight-bold text-dark mb-1"> {{ this.data.syllabus.syllabus_name }} </h4>
                                <span class="course-code"> {{ this.data.syllabus.syllabus_code }} </span>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-4 mb-3">
                              <div class="detail-item p-3 h-100">
                                <div class="detail-label">Số nhóm đầu điểm</div>
                                <div class="detail-value"> {{ this.data.syllabus.number_group }}</div>
                              </div>
                            </div>
                            <div class="col-md-4 mb-3">
                              <div class="detail-item p-3 h-100">
                                <div class="detail-label">Số buổi học</div>
                                <div class="detail-value"> {{ this.data.syllabus.num_of_session }} </div>
                              </div>
                            </div>
                            <div class="col-md-4 mb-3">
                              <div class="detail-item p-3 h-100">
                                <div class="detail-label">Phần trăm phải đi học</div>
                                <div class="detail-value"> {{ this.data.syllabus.attendance_cutoff }} </div>
                              </div>
                            </div>
                            <div class="col-md-4 mb-3">
                              <div class="detail-item p-3 h-100">
                                <div class="detail-label">Điểm tối thiểu</div>
                                <div class="detail-value"> {{ this.data.syllabus.minimum_required }} </div>
                              </div>
                            </div>
                            <div class="col-md-4 mb-3">
                              <div class="detail-item p-3 h-100">
                                <div class="detail-label">Số tiết học</div>
                                <div class="detail-value"> {{ this.data.syllabus.num_of_lessons }} </div>
                              </div>
                            </div>
                            <div class="col-md-4 mb-3">
                              <div class="detail-item p-3 h-100">
                                <div class="detail-label">Người tạo</div>
                                <div class="detail-value"> {{ this.data.syllabus.author }} </div>
                              </div>
                            </div>
                        </div>
                      </div>
                    </div>

                    <div class="kt-portlet kt-portlet--tabs">
                      <div class="kt-portlet__head p-0">
                        <div class="kt-portlet__head-toolbar">
                          <ul
                            class="nav nav-tabs nav-tabs-line nav-tabs-line-danger nav-tabs-line-2x nav-tabs-line-right"
                            role="tablist"
                          >
                            <li class="nav-item">
                              <a
                                class="nav-link active kt-font-boldest kt-font-transform-u"
                                href="#tab-calendar"
                                data-toggle="tab"
                                role="tab"
                              >
                                Lịch học
                              </a>
                            </li>

                            <li class="nav-item">
                              <a
                                class="nav-link kt-font-boldest kt-font-transform-u"
                                href="#tab-grade"
                                data-toggle="tab"
                                role="tab"
                              >
                                Nhóm đầu điểm
                              </a>
                            </li>
                          </ul>
                        </div>
                      </div>

                      <div class="kt-portlet__body p-0 pt-4">
                        <div class="tab-content">
                          <div class="tab-pane active" id="tab-calendar" role="tabpanel">
                            <table class="table">
                              <thead class="table-primary">
                                <tr>
                                  <th style="min-width: 50px;width: 5%;">STT</th>
                                  <th style="min-width: 120px;width: 20%;">Loại buổi học</th>
                                  <th style="min-width: 100px;width: 15%;">Số tiết</th>
                                  <th style="min-width: 200px;">Nội dung buổi học</th>
                                  <th style="min-width: 50px;width: 5%;">Trợ giảng</th>
                                  <th style="min-width: 50px;width: 5%;">Xóa</th>
                                </tr>
                              </thead>

                              <div>{{ data.syllabus.duyet }}</div>
                              <tbody>
                                <tr v-for="(itemCalendar, idxCalendar) in data.calendar" :key="idxCalendar">
                                  <td>{{ itemCalendar.course_session }}</td>
                                  <td>
                                    <select 
                                      class="form-control"
                                      v-model="itemCalendar.session_type" 
                                      :disabled="data.syllabus.duyet == 1"
                                      >
                                      <!-- @change="itemCalendar.num_of_lessons = 0" -->
                                      <option
                                        v-for="classType in listSessionType"
                                        :value="classType.id"
                                        :key="classType.id"
                                      >
                                        {{ classType.session_type }}
                                      </option>
                                    </select>
                                  </td>
                                  <td>
                                    <input
                                      v-model="itemCalendar.num_of_lessons"
                                      min="0" max="6"
                                      class="form-control"
                                      type="number"
                                      :disabled="data.syllabus.duyet == 1"
                                    />
                                      <!-- :disabled="checkExamSessionType(itemCalendar.session_type) || data.syllabus.duyet" -->
                                  </td>
                                  <td>
                                    <textarea
                                      v-model="itemCalendar.noi_dung"
                                      type="text"
                                      class="form-control"
                                      :disabled="data.syllabus.duyet == 1"
                                    />
                                  </td>
                                  <td>
                                    <b-form-checkbox
                                        :value="1"
                                        :unchecked-value="0"
                                      v-model="itemCalendar.tutor_required"
                                      :disabled="data.syllabus.duyet == 1"
                                    ></b-form-checkbox>
                                  </td>
                                  <td>
                                    <b-form-checkbox
                                        :value="1"
                                        :unchecked-value="0"
                                      v-model="itemCalendar.need_delete"
                                      :disabled="data.syllabus.duyet == 1"
                                    ></b-form-checkbox>
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                            <div class="w-100">
                              <b-button variant="primary" @click="onClickEditSyllabusPlan()" class=" float-right" v-if="data.syllabus.duyet == 0">
                                Lưu lịch học
                              </b-button>
                            </div>
                          </div>
                          <div class="tab-pane" id="tab-grade" role="tabpanel">
                            <table class="table">
                              <thead class="table-primary">
                                <tr>
                                  <th>Tên nhóm đầu điểm</th>
                                  <th>Trọng số</th>
                                  <th>Số đầu điểm</th>
                                  <th>Điểm tối thiểu</th>
                                  <th>GV nhập điểm</th>
                                  <th>Xem</th>
                                  <th>Xóa</th>
                                </tr>
                              </thead>

                              <tbody>
                                <tr v-for="( itemGrade, idxGrade ) in data.grade_group" :key="idxGrade">
                                  <td>
                                    <input v-model="itemGrade.grade_group_name" type="text" class="form-control" :disabled="data.syllabus.duyet == 1"/>
                                  </td>

                                  <td>
                                    <input v-model="itemGrade.weight" type="number" class="form-control" :disabled="data.syllabus.duyet == 1"/>
                                  </td>

                                  <td>
                                    <input v-model="itemGrade.number_grade" type="number" class="form-control" :disabled="data.syllabus.duyet == 1"/>
                                  </td>

                                  <td>
                                    <input v-model="itemGrade.minimum_required" type="text" class="form-control" :disabled="data.syllabus.duyet == 1"/>
                                  </td>

                                  <td>
                                    <b-form-checkbox v-model="itemGrade.tutor_required" :value="1" :unchecked-value="0" :disabled="data.syllabus.duyet == 1"/>
                                  </td>
                                  
                                  <td>
                                    <span class="text-link" @click="onClickDetailCalendarGroup(idxGrade)">
                                      Chi tiết
                                    </span>
                                  </td>
                                  <td>
                                    <b-form-checkbox v-model="itemGrade.need_delete" :disabled="data.syllabus.duyet == 1"></b-form-checkbox>
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                            <b-button class="mb-3" variant="primary" @click="onclickEditGradeGroup()" v-if="data.syllabus.duyet == 0">
                              Lưu nhóm đầu điểm
                            </b-button>
                            <div class="list-grade-group" v-if="showDetailCalendarGroup.length">
                              <table class="table">
                                <thead>
                                  <tr class="table-primary">
                                    <th>Tên đầu điểm</th>
                                    <th>Trọng số </th>
                                    <th>Điểm tối thiểu</th>
                                    <th>Điểm tối đa</th>
                                    <th>Buổi học thứ</th>
                                    <!-- <th>Có thi lại</th> -->
                                    <!-- <th>ID cha</th>
                                    <th>ID con</th> -->
                                    <!-- <th>Khoá</th> -->
                                    <!-- <th>Khoá sau x ngày</th> -->
                                    <th>Thời lượng</th>
                                    <th>Loại</th>
                                    <th>Là thi hết môn</th>
                                  </tr>
                                </thead>

                                <tbody>
                                  <tr
                                    v-for="(itemDetailCalendarGroup, idxDetailCalendarGroup) in showDetailCalendarGroup"
                                    :key="idxDetailCalendarGroup"
                                  >
                                    <td>
                                      <input v-model="itemDetailCalendarGroup.grade_name" type="text" class="form-control" :disabled="data.syllabus.duyet == 1"/>
                                    </td>

                                    <td>
                                      <input v-model="itemDetailCalendarGroup.weight" type="number" class="form-control" :disabled="data.syllabus.duyet == 1"/>
                                    </td>

                                    <td>
                                      <input v-model="itemDetailCalendarGroup.minimum_required" type="number" class="form-control" :disabled="data.syllabus.duyet == 1"/>
                                    </td>

                                    <td>
                                      <input v-model="itemDetailCalendarGroup.max_point" type="number" class="form-control" :disabled="data.syllabus.duyet == 1"/>
                                    </td>

                                    <td>
                                      <input v-model="itemDetailCalendarGroup.course_session" type="number" class="form-control" :disabled="data.syllabus.duyet == 1"/>
                                    </td>

                                    <!-- <td>
                                      <input v-model="itemDetailCalendarGroup.allow_resit" type="checkbox" class="form-control" />
                                    </td> -->
                                    <!-- 
                                    <td>
                                      {{ itemDetailCalendarGroup.master_grade }}
                                    </td>
                                    <td>
                                      {{ itemDetailCalendarGroup.substitute_grade }}
                                    </td> -->
                                    <!-- <td>
                                      <input v-model="itemDetailCalendarGroup.is_locked" type="checkbox" class="form-control"/>
                                    </td> -->
                                    <!-- <td>
                                      <input v-model="itemDetailCalendarGroup.day_to_lock" type="number" class="form-control"/>
                                    </td> -->
                                    <td>
                                      <input v-model="itemDetailCalendarGroup.duration" type="number" class="form-control" :disabled="data.syllabus.duyet == 1"/>
                                    </td>
                                    <td>
                                      <b-form-select v-model="itemDetailCalendarGroup.grade_type" name="grade_type" id="grade_type" :disabled="data.syllabus.duyet == 1">
                                        <b-form-select-option :value="0">Mặc định</b-form-select-option>
                                        <b-form-select-option :value="1">Điểm thưởng</b-form-select-option>
                                      </b-form-select>
                                    </td>
                                    <td>
                                      <input v-model="itemDetailCalendarGroup.is_final_exam" type="checkbox" class="form-control" :disabled="data.syllabus.duyet == 1"/>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                              <b-button variant="primary" @click="onClickSaveEditGrades()" v-if="!data.syllabus.duyet">Lưu thay đổi đầu điểm</b-button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="tab-pane" id="tab-class" role="tabpanel">
                  Các lớp
                  <label for=""> Học kỳ </label>
                  <select
                    v-model="selectedTerm"
                    class="form-control"
                    @change="handleSelectClass()"
                  >
                    <option :value="null">Lựa chọn học kỳ</option>
                    <option
                      v-for="term in listTerm"
                      :value="term.id"
                      :key="term.id"
                    >
                      {{ term.term_name }}
                    </option>
                  </select>

                  <div class="list-class">
                    <p class="crm-mt">
                      <b>Danh sách lớp:</b>
                    </p>
                    <div class="row crm-mt crm-mb" v-if="listClass.length">
                      <div
                        class="col-2"
                        v-for="(itemClass, idxClass) in listClass"
                        :key="idxClass"
                      >
                        <div
                          class="item-class"
                          @click="onClickItemClass(itemClass)"
                        >
                          {{ itemClass.group_name }}
                        </div>
                      </div>
                    </div>
                    <div class="row crm-mt crm-mb" v-else>
                      <div class="col text-center">Không có dữ liệu</div>
                    </div>
                  </div>
                </div>

                <div class="tab-pane" id="tab-session-type" role="tabpanel">
                  <div class="row mt-3">
                    <div class="col-sm-12">
                      <table class="table">
                        <thead>
                          <tr class="table-primary">
                            <th>STT</th>
                            <th>Loại buổi học</th>
                            <th>Mô tả</th>
                            <th>Buổi thi</th>
                            <th>Buổi thực hành</th>
                            <th>Buổi online</th>
                            <th>Thao tác</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr v-for="(itemSessionType, idxSessionType) in listSessionType" :key="idxSessionType">
                            <td>{{ itemSessionType.order}}</td>
                            <td>
                              <textarea
                                disabled
                                v-model="itemSessionType.session_type"
                                class="form-control"
                                rows="2"
                              ></textarea>
                            </td>
                            <td>
                              <textarea
                                disabled
                                v-model="itemSessionType.description"
                                class="form-control"
                                rows="2"
                              ></textarea>
                            </td>
                            <td>
                              <b-form-checkbox v-model="itemSessionType.is_exam" :value="1" :unchecked-value="0" :disabled="!itemSessionType.editable"></b-form-checkbox>
                            </td>
                            <td>
                              <b-form-checkbox v-model="itemSessionType.is_practice" :value="1" :unchecked-value="0" :disabled="!itemSessionType.editable"></b-form-checkbox>
                            </td>
                            <td>
                              <b-form-checkbox v-model="itemSessionType.is_online" :value="1" :unchecked-value="0" :disabled="!itemSessionType.editable"></b-form-checkbox>
                            </td>
                            <td>
                              <b-button v-if="!itemSessionType.editable" variant="primary" @click="onClickEditSessionType(itemSessionType.id)"> Sửa </b-button>
                              <b-button v-else variant="success" @click="onClickSaveSessionType(itemSessionType)"> Lưu </b-button>
                              <!-- <b-button variant="danger" @click="onClickDeleteSessionType(itemSessionType)"> Xóa </b-button> -->
                            </td>
                          </tr>
                          <tr v-if="listSessionType.length === 0">
                            <td colspan="4" class="text-center">Không có dữ liệu</td>
                          </tr>
                          <tr v-if="createData.show">
                            <td> {{ createData.order }} </td>
                            <td>
                              <textarea
                                v-model="createData.session_type"
                                class="form-control"
                                rows="2"
                              ></textarea>
                            </td>
                            <td>
                              <textarea
                                v-model="createData.description"
                                class="form-control"
                                rows="2"
                              ></textarea>
                            </td>
                            <td>
                              <b-form-checkbox v-model="createData.is_exam" :value="1" :unchecked-value="0"></b-form-checkbox>
                            </td>
                            <td>
                              <b-form-checkbox v-model="createData.is_practice" :value="1" :unchecked-value="0"></b-form-checkbox>
                            </td>
                            <td>
                              <b-form-checkbox v-model="createData.is_online" :value="1" :unchecked-value="0"></b-form-checkbox>
                            </td>
                            <td>
                              <b-button variant="success" @click="createSessionType()"> Lưu </b-button>
                              <b-button variant="danger" @click="onClickCancelAddSessionType()"> Hủy </b-button>
                            </td>
                          </tr>
                          <tr>
                            <td colspan="4">
                              <b-button variant="success" @click="onClickAddSessionType()"> Thêm </b-button>
                            </td>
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

    <div class="modal fade" id="modalSyllabus" tabindex="-1" aria-labelledby="syllabusModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="syllabusModalLabel">{{ modalData.modalTitle }}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form>
              <div class="form-group">
                <label for="syllabus-name" class="col-form-label">Tên giáo trình:</label>
                <input type="text" class="form-control" id="syllabus-name" v-model="modalData.syllabusName" :disabled="isUpdateSyllabus">
              </div>
              <div class="form-group">
                <label for="syllabus-code" class="col-form-label">Mã giáo trình:</label>
                <input type="text" class="form-control" id="syllabus-code" v-model="modalData.syllabusCode" :disabled="isUpdateSyllabus">
              </div>
              <div class="form-group">
                <label for="syllabus-grade-number" class="col-form-label">Số nhóm đầu điểm:</label>
                <input type="text" class="form-control" id="syllabus-grade-number" v-model="modalData.syllabusGradeNumber">
              </div>
              <div class="form-group">
                <label for="syllabus-lesson-number" class="col-form-label">Số buổi học (bao gồm cả thi kết thúc môn):</label>
                <input type="text" class="form-control" id="syllabus-lesson-number" v-model="modalData.syllabusLessonNumber">
              </div>
              <div class="form-group">
                <label for="recipient-period-number" class="col-form-label">Số tiết học:</label>
                <input type="text" class="form-control" id="recipient-period-number" v-model="modalData.syllabusPeriodNumber">
              </div>
              <div class="form-group">
                <label for="syllabus-grade-min" class="col-form-label">Điểm tối thiểu:</label>
                <input type="text" class="form-control" id="syllabus-grade-min" v-model="modalData.syllabusGradeMin">
              </div>
              <div class="form-group">
                <label for="syllabus-present" class="col-form-label">Phần trăm phải đi học:</label>
                <input type="text" class="form-control" id="syllabus-present" v-model="modalData.syllabusPresent">
              </div>
              <div class="form-group">
                <label for="syllabus-lock-type" class="col-form-label">Kiểu khoá điểm:</label>
                <select class="form-control" id="syllabus-lock-type" v-model="modalData.lockType">
                  <option :value="0" disabled>Chọn kiểu khóa</option>
                  <option :value="1">Tự động</option>
                  <option :value="2">Thủ công</option>
                </select>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Huỷ</button>
            <button type="button" class="btn btn-primary" @click="onClickSaveSyllabus()">Lưu</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";

const subject_type_values = [
  {
    value: "traditional",
    text: "Học truyền thống"
  },
  {
    value: "integrated",
    text: "Học tích hợp"
  },
  {
    value: "online",
    text: "Học trực tuyến"
  },
  {
    value: "blended",
    text: "Học kết hợp"
  },
];
export default {
  name: "SyllabusAddSubject",
  components: {
    Loading,
  },
  data() {
    return {
      syllabus_plan_file_upload: {
        show: false,
        file: null,
      },
      syllabus_grade_group_file_upload: {
        show: false,
        file: null,
      },
      isLoading: false,
      subject_type_values: subject_type_values,
      isSyllabus: {
        id: null,
        subject_name: "",
        subject_name_en: "",
        short_name: "",
        subject_code: "",
        num_of_credit: null,
        skill_code: "",
        level: null,
        grade_syllabus: [],
        subject_type: "",
        department: {},
      },

      data: {
        syllabus: {
          id: null,
          syllabus_name: "",
          subject_name: "",
          syllabus_code: "",
          number_group: null,
          num_of_session: null,
          num_of_lessons: null,
          attendance_cutoff: null,
          minimum_required: null,
          duyet: 0,
          lock_type: 1,
          inactive: 1,
        },
        calendar: [],
        grade_group: [],
      },
      showDetailCalendarGroup: [],
      listTerm: [],
      selectedTerm: null,
      listClass: [],
      listSessionType: [],
      createData: {
        order: 0,
        session_type: "",
        description: "",
        is_exam: 0,
        is_practice: 0,
        is_online: 0,
        show: false,
      },
      modalData: {
        id: null,
        action: "",
        modalTitle: "",
        syllabusName: "",
        syllabusCode: "",
        syllabusGradeNumber: 0,
        syllabusLessonNumber: 0,
        syllabusPeriodNumber: 0,
        syllabusGradeMin: 0,
        syllabusPresent: 0,
        lockType: 0,
        subjectId : 0,
        subjectCode : "",
        subjectName : "",
      },
    };
  },
  computed: {
    paramsSubject() {
      return this.handleGetParamInURL("subject");
    },
    paramsSyllabus() {
      return this.handleGetParamInURL("syllabus");
    },
    syllabusStatusName() {
      if (!this.data.syllabus) return "";
      if (!this.data.syllabus.duyet) return "Chờ duyệt";
      if (this.data.syllabus.inactive) return "Đã duyệt";
      return "Đang sử dụng";
    },
    backgroundColorSyllabusStatus() {
      if (!this.data.syllabus) return "syllabus-background-secondary";
      if (!this.data.syllabus.duyet) return "syllabus-background-warning";
      if (this.data.syllabus.inactive) return "syllabus-background-info";
      return "syllabus-background-success";
    },
    isUpdateSyllabus() {
      return this.modalData.action === "update";
    }
  },
  created() {
    this.initData();
  },
  methods: {
    async initData() {
      this.isLoading = true;

      await this.handleGetListTerm();
      await this.handleGetSyllabus();

      if (this.paramsSyllabus) {
        await this.getSyllabusDetail(this.paramsSyllabus);
      }
      this.getListSessionType();

      this.isLoading = false;
    },
    async handleGetSyllabus() {
      try {
        const URL = `/api/v1/syllabus/subject-detail/${this.paramsSubject}`;
        const syllabus = await axios.get(URL);

        this.isSyllabus.id = syllabus.id;
        this.isSyllabus.subject_name = syllabus.subject_name;
        this.isSyllabus.subject_name_en = syllabus.subject_name_en;
        this.isSyllabus.short_name = syllabus.short_name;
        this.isSyllabus.subject_code = syllabus.subject_code;
        this.isSyllabus.num_of_credit = syllabus.num_of_credit;
        this.isSyllabus.skill_code = syllabus.skill_code;
        this.isSyllabus.level = syllabus.level;
        this.isSyllabus.grade_syllabus = syllabus.grade_syllabus;
        this.isSyllabus.subject_type = syllabus.subject_type;
        this.isSyllabus.department = syllabus.department;
      } catch (error) {
        this.isLoading = false;
      }
    },
    async getSyllabusDetail(id) {
      try {
          this.isLoading = true;
          const URL = `/api/v1/syllabus/plan-detail/${this.paramsSubject}/${id}`;
          const { syllabus, calendar, grade_group } = await axios.get(URL);
          this.data.syllabus = syllabus;
          this.data.calendar = calendar.map((e) => {
            return {
              ...e,
              need_delete: false,
            };
          });
          this.data.grade_group = grade_group.map((e) => {
            return {
              ...e,
              need_delete: false,
            };
          });
          this.isLoading = false;
        // }
      } catch (error) {
        this.isLoading = false;
      }
    },
    handleDriectSubject(subject_id,syllabus_id) {
      this.is_loading = true;
      window.location.replace(`/admin/syllabus/detail?subject=${subject_id}&syllabus=${syllabus_id}`);
    },
    onClickDetailCalendarGroup(idx) {
      this.showDetailCalendarGroup = this.data.grade_group[idx].grade;
    },
    async handleSelectClass() {
      try {
        this.isLoading = true;

        if (this.selectedTerm) {
          const URL = `/api/v1/syllabus/class-list/${this.paramsSubject}/${this.selectedTerm}`;

          const listClass = await axios.get(URL);

          this.listClass = listClass;
        }
        this.isLoading = false;
      } catch (error) {
        this.isLoading = false;
      }
    },
    onClickItemClass(item) {
      this.isLoading = true;
      const ID = item.id;

      window.location.replace(`/admin/group/edit/${ID}`);
    },
    handleGetParamInURL(key = "id") {
      const QUERY_STRING = window.location.search;
      const QUERY_PARAMS = new URLSearchParams(QUERY_STRING);

      return QUERY_PARAMS.get(key) || null;
    },
    async handleGetListTerm() {
      try {
        const URL = `/api/v1/terms`;

        const listTerm = await axios.get(URL);

        this.listTerm = listTerm.data;
      } catch (error) {
        this.isLoading = false;
      }
    },

    onClickSaveEditSubject() {
      this.handleSaveEditSubject();
    },

    handleSaveEditSubject() {
      this.isLoading = true;
      let data = {
        id: this.isSyllabus.id,
        subject_name: this.isSyllabus.subject_name,
        subject_name_en: this.isSyllabus.subject_name_en,
        short_name: this.isSyllabus.short_name,
        subject_code: this.isSyllabus.subject_code,
        num_of_credit: this.isSyllabus.num_of_credit,
        skill_code: this.isSyllabus.skill_code,
        level: this.isSyllabus.level,
        subject_type: this.isSyllabus.subject_type,
      };
      axios
        .post("/api/v1/syllabus/edit-subject", data)
        .then((res) => {
          this.isLoading = false;
          alert("Lưu thành công!");
          this.handleGetSyllabus();
          this.handleGetSyllabus();
          // window.location.reload();
        })
        .catch((err) => {
          this.isLoading = false;
          alert("Lưu thất bại!");
        });
    },
    onClickSaveSyllabus() {
      let data = {
        id: this.modalData.id,
        action: this.modalData.action,
        syllabus_name: this.modalData.syllabusName,
        syllabus_code: this.modalData.syllabusCode,
        number_group: this.modalData.syllabusGradeNumber,
        num_of_session: this.modalData.syllabusLessonNumber,
        num_of_lessons: this.modalData.syllabusPeriodNumber,
        attendance_cutoff: this.modalData.syllabusPresent,
        minimum_required: this.modalData.syllabusGradeMin,
        lock_type: this.modalData.lockType,
        subject_id: this.modalData.subjectId,
        subject_code: this.modalData.subjectCode,
        subject_name: this.modalData.subjectName,
      };
      this.handleSaveSyllabus(data);
    },
    onClickDuyetActiveSyllabus(duyet) {
      let data = {
        id: this.data.syllabus.id,
        duyet: !duyet,
      };
      this.handleUpdateSyllabus(data);
    },
    onClickActiveSyllabus(status) {
      let data = {
        id: this.data.syllabus.id,
        inactive: !status,
      };
      this.handleUpdateSyllabus(data);
    },
    handleSaveSyllabus(data) {
      this.isLoading = true;
      axios
        .post("/api/v1/syllabus/save-syllabus", data)
        .then((res) => {
          this.isLoading = false;
          alert(res.message);
          //this.getSyllabusDetail(res.data);
          //$("#modalSyllabus").modal("hide");
          window.location.reload();
        })
        .catch((err) => {
          this.isLoading = false;
          alert(err.message);
        });
    },
    handleUpdateSyllabus(data) {
      this.isLoading = true;
      // Sử dụng endpoint save-syllabus với action update để cập nhật trạng thái
      const updateData = {
        ...data,
        action: 'update',
        // Thêm các thông tin cần thiết từ syllabus hiện tại
        syllabus_name: this.data.syllabus.syllabus_name,
        syllabus_code: this.data.syllabus.syllabus_code,
        number_group: this.data.syllabus.number_group,
        num_of_session: this.data.syllabus.num_of_session,
        num_of_lessons: this.data.syllabus.num_of_lessons,
        attendance_cutoff: this.data.syllabus.attendance_cutoff,
        minimum_required: this.data.syllabus.minimum_required,
        lock_type: this.data.syllabus.lock_type,
        subject_id: this.data.syllabus.subject_id,
        subject_code: this.data.syllabus.subject_code,
        subject_name: this.data.syllabus.subject_name,
      };

      axios
        .post("/api/v1/syllabus/save-syllabus", updateData)
        .then((res) => {
          this.isLoading = false;
          alert(res.message || "Cập nhật thành công!");
          this.handleGetSyllabus();
          // Refresh syllabus detail to show updated status
          if (this.data.syllabus.id) {
            this.getSyllabusDetail(this.data.syllabus.id);
          }
        })
        .catch((err) => {
          this.isLoading = false;
          alert(err.response?.data?.message || "Cập nhật thất bại!");
          console.error("Update syllabus error:", err);
        });
    },
    onClickDeleteSyllabus() {
      if (confirm("Bạn có chắc chắn muốn xóa?")) {
        this.handleDeleteSyllabus();
      }
    },
    handleDeleteSyllabus() {
      this.isLoading = true;
      let data = {
        id: this.data.syllabus.id,
      };
      axios
        .post("/api/v1/syllabus/delete-syllabus", data)
        .then((res) => {
          this.isLoading = false;
          alert("Xóa thành công!");
          window.location.reload();
        })
        .catch((err) => {
          this.isLoading = false;
          alert("Xóa thất bại!");
        });
    },
    openUploadSyllabusPlan() {
      this.syllabus_plan_file_upload.show = true;
    },
    handleUploadSyllabusPlan() {
      this.isLoading = true;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      let formData = new FormData();
      formData.append("file", this.syllabus_plan_file_upload.file);
      formData.append("subject_id", this.isSyllabus.id);
      formData.append("subject_code", this.isSyllabus.subject_code);
      formData.append("subject_name", this.isSyllabus.subject_name);

      axios
        .post("/api/v1/syllabus/import-syllabus-plan-by-file", formData, config)
        .then((res) => {
          this.isLoading = false;
          alert("Lưu thành công!");
          window.location.reload();
        })
        .catch((err) => {
          this.isLoading = false;
          alert("Lưu thất bại!");
        });
    },
    onclickEditGradeGroup() {
      let data = [];
      this.data.grade_group.forEach((element) => {
        data.push({
          id: element.id,
          grade_group_name: element.grade_group_name,
          weight: element.weight,
          minimum_required: element.minimum_required,
          max_point: element.max_point,
          number_grade: Number(element.number_grade),
          syllabus_id: element.syllabus_id,
          syllabus_name: element.syllabus_name,
          subject_id: element.subject_id,
          subject_name: element.subject_name,
          need_delete: element.need_delete,
          tutor_required: element.tutor_required ? 1 : 0,
        });
      });
      this.handleEditGradeGroup(data);
    },
    handleEditGradeGroup(data) {
      this.isLoading = true;
      axios
        .post("/api/v1/syllabus/update-grade-group", { grade_group: data })
        .then((res) => {
          this.isLoading = false;
          alert("Lưu thành công!");
          window.location.reload();
        })
        .catch((err) => {
          this.isLoading = false;
          alert("Lưu thất bại!");
        });
    },
    onClickSaveEditGrades() {
      let data = [];
      this.showDetailCalendarGroup.forEach((grade) => {
        data.push({
          id: grade.id,
          grade_name: grade.grade_name,
          weight: grade.weight,
          minimum_required: grade.minimum_required,
          max_point: grade.max_point,
          course_session: grade.course_session,
          allow_resit: grade.allow_resit,
          is_final_exam: grade.is_final_exam,
          is_locked: grade.is_locked,
          day_to_lock: grade.day_to_lock,
          grade_type: grade.grade_type,
          duration: grade.duration,
        });
      });
      this.handleEditGrades(data);
    },
    handleEditGrades(data) {
      this.isLoading = true;
      axios
        .post("/api/v1/syllabus/update-grades", { grades: data })
        .then((res) => {
          this.isLoading = false;
          alert("Lưu thành công!");
          window.location.reload();
        })
        .catch((err) => {
          this.isLoading = false;
          alert("Lưu thất bại!");
        });
    },
    onClickEditSyllabusPlan() {
      let data = [];
      this.data.calendar.forEach((element) => {
        data.push({
          id: element.id,
          syllabus_id: element.syllabus_id,
          course_session: element.course_session,
          num_of_lessons: element.num_of_lessons,
          session_type: element.session_type,
          noi_dung: element.noi_dung,
          tutor_required: element.tutor_required ? 1 : 0,
          need_delete: element.need_delete,
        });
      });
      const syllabusId = this.data.syllabus.id;
      this.handleEditSyllabusPlan(data, syllabusId);
    },
    handleEditSyllabusPlan(data, syllabusId) {
      this.isLoading = true;
      axios
        .post("/api/v1/syllabus/update-syllabus-plan", { plan: data, syllabus_id: syllabusId })
        .then((res) => {
          this.isLoading = false;
          alert(res.message.message);
          this.getSyllabusDetail(this.paramsSyllabus)
        })
        .catch((err) => {
          this.isLoading = false;
          alert(err.message.message);
        });
    },
    onClickAddSessionType() {
      this.createData.order = this.listSessionType.length + 1;
      this.createData.session_type = "";
      this.createData.description = "";
      this.createData.show = true;
    },
    onClickCancelAddSessionType() {
      this.createData.order = 0;
      this.createData.session_type = "";
      this.createData.description = "";
      this.createData.show = false;
    },
    createSessionType() {
      this.isLoading = true;
      axios
        .post("/api/v1/syllabus/create-session-type", {
          order: this.createData.order,
          session_type: this.createData.session_type,
          description: this.createData.description,
          is_exam: this.createData.is_exam,
          is_practice: this.createData.is_practice,
          is_online: this.createData.is_online,
        })
        .then((res) => {
          this.isLoading = false;
          alert("Lưu thành công!");
          this.getListSessionType();
          this.onClickCancelAddSessionType();
        })
        .catch((err) => {
          this.isLoading = false;
          alert(err.message);
        });
    },
    async getListSessionType() {
      axios
        .get("/api/v1/syllabus/get-list-session-type")
        .then((res) => {
          this.listSessionType = res.data;
          for (let i = 0; i < this.listSessionType.length; i++) {
            this.listSessionType[i].editable = false;
          }
        })
        .catch((err) => {
          console.log(err);
        });
    },
    onClickEditSessionType(id) {
      this.listSessionType = this.listSessionType.map((item) => {
        if (item.id === id) {
          item.editable = true;
        }
        return item;
      });
    },
    onClickSaveSessionType(sessionType) {
      this.isLoading = true;
      this.listSessionType.forEach((item) => {
        item.editable = false;
      });
      axios
        .post("/api/v1/syllabus/update-session-type", {
          id: sessionType.id,
          order: sessionType.order,
          session_type: sessionType.session_type,
          description: sessionType.description,
          is_exam: sessionType.is_exam,
          is_practice: sessionType.is_practice,
          is_online: sessionType.is_online,
        })
        .then((res) => {
          this.isLoading = false;
          alert("Lưu thành công!");
          this.getListSessionType();
        })
        .catch((err) => {
          this.isLoading = false;
          alert(err.message);
        });
    },
    onClickDeleteSessionType(sessionType) {
      if (confirm(`Bạn có chắc chắn xoá buổi học ${sessionType.session_type}?`)) {
        this.isLoading = true;
        axios
          .delete("/api/v1/syllabus/delete-session-type/" + sessionType.id)
          .then((res) => {
            this.isLoading = false;
            alert("Xóa thành công!");
            this.getListSessionType();
          })
          .catch((err) => {
            this.isLoading = false;
            alert("Thất bại! Vui lòng thử lại.");
          });
      }
    },
    checkExamSessionType(sessionTypeId) {
      let sessionType = this.listSessionType.find(item => item.id === sessionTypeId);
      if(sessionType === undefined) return false;
      return sessionType.is_exam === 1;
    },
    openModalSyllabus(action=null) {
      if (action === "create") {
        this.modalData.modalTitle = "Tạo mới giáo trình";
        this.modalData.action = action;
        this.modalData.syllabusName = "";
        this.modalData.syllabusCode = "";
        this.modalData.syllabusGradeNumber = 0;
        this.modalData.syllabusLessonNumber = 0;
        this.modalData.syllabusPeriodNumber = 0;
        this.modalData.syllabusGradeMin = 0;
        this.modalData.syllabusPresent = 0;
        this.modalData.lockType = 0;
        this.modalData.subjectId = this.isSyllabus.id;
        this.modalData.subjectCode = this.isSyllabus.subject_code;
        this.modalData.subjectName = this.isSyllabus.subject_name;
      } else {
        this.modalData.action = action;
        this.modalData.modalTitle = "Cập nhật giáo trình";
        this.modalData.id = this.data.syllabus.id;
        this.modalData.syllabusName = this.data.syllabus.syllabus_name;
        this.modalData.syllabusCode = this.data.syllabus.syllabus_code;
        this.modalData.syllabusGradeNumber = this.data.syllabus.number_group;
        this.modalData.syllabusLessonNumber = this.data.syllabus.num_of_session;
        this.modalData.syllabusPeriodNumber = this.data.syllabus.num_of_lessons;
        this.modalData.syllabusGradeMin = this.data.syllabus.minimum_required;
        this.modalData.syllabusPresent = this.data.syllabus.attendance_cutoff;
        this.modalData.lockType = this.data.syllabus.lock_type;
        this.modalData.subjectId = this.data.syllabus.subject_id;
        this.modalData.subjectCode = this.data.syllabus.subject_code;
        this.modalData.subjectName = this.data.syllabus.subject_name;
      }

      $("#modalSyllabus").modal("show");
    },

  },
};
</script>

<style lang="scss" scoped>
.page-syllabus-add-subject {
  .crm-mt {
    margin-top: 10px;
  }

  .crm-mb {
    margin-bottom: 10px;
  }

  .crm-mb2 {
    margin-bottom: 20px;
  }

  table {
    th,
    td {
      text-align: center;
      vertical-align: middle;
    }
  }

  .th-class-type {
    width: 100px;
  }

  .text-link {
    color: #007bff;
    cursor: pointer;
  }

  .item-subject {
    padding: 5px 10px;
    margin-right: 5px;
    margin-bottom: 5px;
    display: inline-block;
    background-color: #6b90da;
    color: #fff;
    border-radius: 5px;
    cursor: pointer;
    &:hover {
      background-color: #fd397a;
    }
  }

  .activated {
    background-color: #fd397a;
  }

  .item-class {
    background-color: #6b90da;
    color: #fff;
    border-radius: 5px;
    text-align: center;
    font-weight: bold;
    cursor: pointer;
    padding: 5px 10px;
    margin-bottom: 5px;

    &:hover {
      background-color: #fd397a;
    }
  }
}
.course-card {
  background: white;
  border-radius: 20px;
  box-shadow: 0 15px 35px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.course-card-border {

}
.course-icon {
  width: 60px;
  height: 60px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 15px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 24px;
}
.course-code {
  background: #e8f4fd;
  color: #2980b9;
  padding: 5px 12px;
  border-radius: 20px;
  font-size: 0.9rem;
  font-weight: 500;
  display: inline-block;
}
.detail-item {
  background: #f8f9fa;
  border-left: 4px solid #4facfe;
  border-radius: 12px;
}
.detail-label {
  font-size: 0.85rem;
  color: #7f8c8d;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-bottom: 5px;
}
.detail-value {
  font-size: 1.1rem;
  font-weight: 600;
  color: #2c3e50;
}
.status-badge {
  position: absolute;
  top: 20px;
  right: 20px;
  padding: 8px 8px 8px 16px;
  border-radius: 20px;
  font-size: 0.85rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  color: #155724;
}
.syllabus-background-secondary {
  background-color: #f8f9fa;
}
.syllabus-background-warning {
  background-color: #fff3cd;
}
.syllabus-background-info {
  background-color: #d1ecf1;
}
.syllabus-background-success {
  background-color: #d4edda;
}
.page-title {
  color: white;
  text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
  margin-bottom: 30px;
}
.dropdown-menu {
  font-size: 0.85rem !important;
}
.dropdown-menu .dropdown-item i{
  font-size: 0.85rem !important;
}
</style>
