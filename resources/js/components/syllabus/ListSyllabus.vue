<template>
  <div class="w-100 list-syllabus">
    <loading
      :active.sync="is_loading"
      :can-cancel="true"
      :is-full-page="true"
    ></loading>

    <div class="list-syllabus__filter">
      <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__body">
          <div class="row">
            <div class="col-sm-3">
              <label for="input-search">Mã môn</label>
              <input
                v-model="isFilter.search"
                type="text"
                name="input-search"
                id="input-search"
                class="form-control"
                placeholder="Tìm kiếm theo mã môn"
              />
            </div>

            <div class="col-sm-3">
              <label for="select-subject">Bộ môn</label>
              <select
                v-model="isFilter.subject"
                name="select-subject"
                id="select-subject"
                class="form-control"
              >
                <option :value="null">Chọn bộ môn</option>
                <option
                  v-for="department in listDepartment"
                  :value="department.id"
                  :key="department.id"
                >
                  {{ department.department_name }} ({{ department.education_system }})
                </option>
              </select>
            </div>

            <div class="col-sm-3">
              <label for="select-status">Trạng thái</label>
              <select
                v-model="isFilter.status"
                name="select-status"
                id="select-status"
                class="form-control"
              >
                <option :value="null">Chọn trạng thái</option>
                <option
                  v-for="status in optionStatus"
                  :value="status.value"
                  :key="status.value"
                >
                  {{ status.text }}
                </option>
              </select>
            </div>

            <div class="col-sm-3">
              <label for="select-subject-type">Loại môn học</label>
              <select
                v-model="isFilter.subject_type"
                name="select-subject-type"
                id="select-subject-type"
                class="form-control"
              >
                <option :value="null">Chọn loại môn học</option>
                <option
                  v-for="subject_type in subject_types"
                  :value="subject_type.code"
                  :key="subject_type.code"
                >
                  {{ subject_type.name }}
                </option>
              </select>
            </div>
          </div>

          <div class="row mt-3">
            <div class="col-sm-3">
              <button
                class="btn btn-primary w-100"
                @click="onClickSearch()"
              >
                Tìm kiếm
              </button>
            </div>
            <div class="col-sm-3">
              <button
                class="btn btn-primary w-100"
                @click="onClickCreateSubject()"
              >
                Tạo môn học mới
              </button>
            </div>

            <div class="col-sm-3">
              <button
                class="btn btn-primary w-100"
                @click="onClickImportSubjectNameEnglish()"
              >
                Cập nhật tên môn Tiếng Anh
              </button>
            </div>

            <!-- <div class="col-sm-3">
              <button
                class="btn btn-primary w-100"
                @click="onClickImportCredits()"
              >
                Cập nhật tín chỉ
              </button>
            </div> -->

            <div class="col-sm-3">
              <button
                class="btn btn-success w-100"
                @click="onClickImportSubjects()"
              >
                Tạo mới môn học theo file
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="list-syllabus__table">
      <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__body">
          <div class="table-responsive ">
            <table class="table table-bordered table-striped" id="table-syllabus">
              <thead>
                <tr class="table-primary">
                  <th class="text-center">Bộ môn</th>
                  <th class="text-center">Tên môn</th>
                  <th class="text-center">Mã môn</th>
                  <th class="text-center">Mã chuyển đổi</th>
                  <th class="text-center">Tên syllabus</th>
                  <th class="text-center">Số tín chỉ</th>
                  <th class="text-center">Loại môn học</th>
                </tr>
              </thead>

              <tbody>
                <tr v-for="(syllabus, idx) in items" :key="idx">
                  <td class="text-center">{{ handleGetDepartmentName(syllabus.department_id) }}</td>
                  <td class="text-center text-link" @click="handleDriectSyllabus(syllabus)">
                    {{ syllabus.subject_name }}
                  </td>
                  <td class="text-center">{{ syllabus.subject_code }}</td>
                  <td class="text-center">{{ syllabus.skill_code }}</td>
                  <td>
                    <div
                      v-for="(item, idxItem) in syllabus.grade_syllabus"
                      :key="idxItem"
                      :class="[
                        'text-left',
                        'syllabus-status',
                        handleClassSyllabusStatus(item.inactive),
                      ]"
                      @click="handleDriectSubject(syllabus, item.syllabus_id)"
                    >
                      <i v-if="item.status === 'STARTED'" class="fas fa-check-circle"/>
                      <span
                        v-html="
                          handleTextSyllabusCode(
                            item.syllabus_code,
                            item.syllabus_name
                          )
                        "
                      />
                    </div>

                    <div class="mt-2">
                      <button
                        @click="handleDriectSyllabus(syllabus)"
                        class="btn btn-primary"
                      >
                        Thêm mới
                      </button>
                    </div>
                  </td>
                  <td class="text-center">{{ syllabus.num_of_credit }}</td>
                  <td class="text-center">{{ reNameSubjectType(syllabus.subject_type) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="list-syllabus__pagination crm-mt">
      <b-row>
        <b-col>
          <b-form-group
            label="Số lượng hiển thị"
            label-for="customPerPageStudent"
          >
            <b-form-select
              id="customPerPageStudent"
              v-model="pagination.per_page"
              style="width: 100px; border-radius: 45px"
              :options="optionsPerPage"
              @input="getPerPage"
            />
          </b-form-group>
        </b-col>
      </b-row>

      <b-row>
        <b-col>
          <pagination
            :total-pages="pagination.total_page"
            :total="pagination.total"
            :per-page="pagination.per_page"
            :current-page="pagination.current_page"
            @pagechanged="getCurrentPage"
          />
        </b-col>
      </b-row>
    </div>

    <b-modal
      v-model="modalCreateSubject.show"
      no-close-on-esc
      no-close-on-backdrop
      hide-header-close
      title="Tạo môn học mới"
      scrollable
      ok-title="Lưu"
      cancel-title="Đóng"
      @cancel="handleCancelModalCreateSubject"
      @ok="handleSubmitCreateSubject"
    >
      <template #default>
        <div class="form-group">
          <label for="modalCreateSubject-form-department_id">Bộ môn</label>
          <select
            id="modalCreateSubject-form-department_id"
            v-model="modalCreateSubject.form.department_id"
            class="form-control"
          >
            <option value="">Chọn bộ môn</option>
            <option
              v-for="department in listDepartment"
              :key="department.id"
              :value="department.id"
            >
              {{ department.department_name }} ({{ department.education_system }})
            </option>
          </select>
        </div>
        <b-form-group
          id="modalCreateSubject-form-subject_code-group"
          label="Mã môn"
          label-for="modalCreateSubject-form-subject_code"
        >
          <b-form-input
            id="modalCreateSubject-form-subject_code"
            v-model="modalCreateSubject.form.subject_code"
            placeholder="Nhập mã môn"
            required
          ></b-form-input>
        </b-form-group>

        <b-form-group
          id="modalCreateSubject-form-subject_name-group"
          label="Tên môn (tiếng Việt)"
          label-for="modalCreateSubject-form-subject_name"
        >
          <b-form-input
            id="modalCreateSubject-form-subject_name"
            v-model="modalCreateSubject.form.subject_name"
            placeholder="Nhập tên môn Tiếng Việt"
            required
          ></b-form-input>
        </b-form-group>

        <b-form-group
          id="modalCreateSubject-form-subject_name_en-group"
          label="Tên môn (tiếng Anh)"
          label-for="modalCreateSubject-form-subject_name_en"
        >
          <b-form-input
            id="modalCreateSubject-form-subject_name_en"
            v-model="modalCreateSubject.form.subject_name_en"
            placeholder="Nhập tên môn Tiếng Anh"
            required
          ></b-form-input>
        </b-form-group>

        <b-form-group
          id="modalCreateSubject-form-short_name-group"
          label="Tên viết tắt"
          label-for="modalCreateSubject-form-short_name"
        >
          <b-form-input
            id="modalCreateSubject-form-short_name"
            v-model="modalCreateSubject.form.short_name"
            placeholder="Nhập tên viết tắt"
            required
          ></b-form-input>
        </b-form-group>

        <b-form-group
          id="modalCreateSubject-form-skill_code-group"
          label="Mã chuyển đổi"
          label-for="modalCreateSubject-form-skill_code"
        >
          <b-form-input
            id="modalCreateSubject-form-skill_code"
            v-model="modalCreateSubject.form.skill_code"
            placeholder="Nhập mã chuyển đổi"
            required
          ></b-form-input>
        </b-form-group>

        <!-- <b-form-group
          id="modalCreateSubject-form-level-group"
          label="Mức độ"
          label-for="modalCreateSubject-form-level"
        >
          <b-form-input
            id="modalCreateSubject-form-level"
            v-model="modalCreateSubject.form.level"
            placeholder="Nhập mức độ"
            type="number"
            required
          ></b-form-input>
        </b-form-group> -->

        <b-form-group
          id="modalCreateSubject-form-number_of_credits-group"
          label="Số tín chỉ"
          label-for="modalCreateSubject-form-number_of_credits"
        >
          <b-form-input
            id="modalCreateSubject-form-number_of_credits"
            v-model="modalCreateSubject.form.num_of_credit"
            placeholder="Nhập số tín chỉ"
            type="number"
            min="0"
            :state="numOfCreditState"
            required
          ></b-form-input>
          <b-form-invalid-feedback v-if="modalCreateSubject.form.num_of_credit < 0">
            Số tín chỉ không được nhỏ hơn 0.
          </b-form-invalid-feedback>
        </b-form-group>
        <b-form-group
          id="modalCreateSubject-form-number_of_theoretical-group"
          label="Số giờ lý thuyết"
          label-for="modalCreateSubject-form-number_of_theoretical"
        >
          <b-form-input
            id="modalCreateSubject-form-number_of_theoretical"
            v-model="modalCreateSubject.form.num_of_theory"
            placeholder="Nhập số giờ lý thuyết"
            type="number"
            min="0"
            :state="numberOfTheoreticalState"
            required
          ></b-form-input>
          <b-form-invalid-feedback v-if="modalCreateSubject.form.num_of_theory < 0">
            Số giờ lý thuyết không được nhỏ hơn 0.
          </b-form-invalid-feedback>
        </b-form-group>

        <b-form-group
          id="modalCreateSubject-form-number_of_practical-group"
          label="Số giờ thực hành"
          label-for="modalCreateSubject-form-number_of_practical"
        >
          <b-form-input
            id="modalCreateSubject-form-number_of_practical"
            v-model="modalCreateSubject.form.num_of_practice"
            placeholder="Nhập số giờ thực hành"
            type="number"
            min="0"
            :state="numberOfPracticalState"
            required
          ></b-form-input>
          <b-form-invalid-feedback v-if="modalCreateSubject.form.num_of_practice < 0">
            Số giờ thực hành không được nhỏ hơn 0.
          </b-form-invalid-feedback>
        </b-form-group>

        <b-form-group
          id="modalCreateSubject-form-subject_type-group"
          label="Loại môn học"
          label-for="modalCreateSubject-form-subject_type"
        >
          <select
            v-model="modalCreateSubject.form.subject_type"
            name="select-subject-type"
            id="select-subject-type"
            class="form-control"
          >
            <option :value="null">Chọn loại môn học</option>
            <option
              v-for="subject_type in subject_types"
              :value="subject_type.type"
              :key="subject_type.type"
            >
              {{ subject_type.name }}
            </option>
          </select>
        </b-form-group>
      </template>
    </b-modal>

    <b-modal
      v-model="modalImportSubjectEng.show"
      no-close-on-esc
      no-close-on-backdrop
      hide-header-close
      title="Cập nhật tên môn Tiếng Anh"
      scrollable
      ok-title="Lưu thay đổi"
      cancel-title="Hủy"
      @cancel="handleCancelModalImportSubjectEng"
      @ok="handleSubmitImportSubjectEng"
    >
      <template #default>
        <div class="zone-import">
          <p>1. Tạo một file excel có định dạng mẫu như sau: </p>
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>subject_code</th>
                <th>subject_name_en</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>SKI101</td>
                <td>Soft skills: Self-study & Presentation</td>
              </tr>
            </tbody>
          </table>

          <p>2. Tải file lên sau đó bấm "Lưu thay đổi"</p>
          <div class="form-group">
            <label for="import-subject-eng">Tải file lên tại đây:</label>
            <input
              type="file"
              name="import-subject-eng"
              id="import-subject-eng"
              class="form-control-file"
              @change="handleSetFileImportSubjectEng"
              accept=".xlsx"
            />
          </div>
        </div>
      </template>
    </b-modal>

    <b-modal
      v-model="modalImportCredits.show"
      no-close-on-esc
      no-close-on-backdrop
      hide-header-close
      title="Cập nhật tín chỉ"
      scrollable
      ok-title="Lưu thay đổi"
      cancel-title="Hủy"
      @cancel="handleCancelModalImportCredits"
      @ok="handleSubmitModalImportCredits"
    >
      <template #default>
        <div class="zone-import">
          <p>1. Tạo một file excel có định dạng mẫu như sau: </p>
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>subject_code</th>
                <th>number_of_credit</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>ORM1011</td>
                <td>4</td>
              </tr>
            </tbody>
          </table>

          <p>2. Tải file lên sau đó bấm "Lưu thay đổi"</p>
          <div class="form-group">
            <label for="import-credits">Tải file lên tại đây:</label>
            <input
              type="file"
              name="import-credits"



              id="import-credits"
              class="form-control-file"
              @change="handleSetFileImportCredits"
              accept=".xlsx, .xls, .csv"
            />
          </div>
        </div>
      </template>
    </b-modal>

    <b-modal
      v-model="modalImportSubjects.show"
      no-close-on-esc
      no-close-on-backdrop
      hide-header-close
      title="Tạo mới môn học hàng loạt"
      scrollable
      ok-title="Lưu"
      cancel-title="Đóng"
      @cancel="handleCancelModalImportSubjects"
      @ok="handleSubmitImportSubjects"
    >
      <template #default>
        <div class="zone-import">
          <div class="badge badge-warning w-100 text-left p-2" style="font-size: 100%;">
            <div class="mb-2"> 
              <i class="fa-solid fa-circle-info"></i> Loại môn học có thể nhập:
            </div>
            <div>
              <p v-for="type in subject_types" :key="type.id" class="mb-1 ml-2 font-weight-normal">
                - {{ type.type }} ({{ type.name }})
              </p>
            </div>
          </div>
          <div class="form-group">
            <label for="modalImportSubjects-form-department_id">Bộ môn</label>
            <select
              v-model="modalImportSubjects.department_id"
              name="modalImportSubjects-form-department_id"
              id="modalImportSubjects-form-department_id"
              class="form-control"
            >
              <option :value="null">-- Chọn bộ môn --</option>
              <option v-for="department in listDepartment" :key="department.id" :value="department.id">
                {{ department.department_name }} ({{ department.education_system_name }})
              </option>
            </select>
          </div>
          <div class="mb-3">
            <button class="btn btn-info btn-sm" @click="downloadTemplate">
              <i class="fa fa-download"></i> Tải file mẫu Excel
            </button>
          </div>

          <div class="form-group">
            <label for="import-subjects">Chọn file Excel để import:</label>
            <input
              type="file"
              name="import-subjects"
              id="import-subjects"
              class="form-control-file"
              @change="handleSetFileImportSubjects"
              accept=".xlsx, .xls, .csv"
            />
            <small class="form-text text-muted">
              File Excel chỉ cần các cột: ma_mon, ten_mon_tieng_viet, ten_mon_tieng_anh, ten_viet_tat, ma_chuyen_doi, so_tin_chi, loai_mon_hoc (không cần cột bộ môn vì đã chọn ở trên).
            </small>
          </div>
        </div>
      </template>
    </b-modal>

    <div class="modal fade" id="modalSubjectsForGraduation" tabindex="-1" role="dialog" aria-labelledby="modalSubjectsForGraduation" aria-hidden="true">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalSubjectsForGraduation">Danh sách môn điều kiện xét tốt nghiệp</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="d-flex align-items-top">
              <div class="col-2 pr-0">
                <div class="form-group">
                  <select class="form-control" v-model="modalSubjectsForGraduation.subject_type" @change="getSubjectsForGraduation()">
                    <option :value="null">-- Vui lòng chọn loại môn học --</option>
                    <option :value="1">Môn thực tập tốt nghiệp</option>
                    <option :value="2">Môn giáo dục quốc phòng</option>
                    <option :value="3">Môn giáo dục thể chất</option>
                    <option :value="4">Môn chính trị</option>
                  </select>
                  <small class="text-danger font-italic" v-if="!modalSubjectsForGraduation.subject_type">(*) Vui lòng chọn loại môn học</small>
                </div>
              </div>
              <div class="col-2 pr-0" v-if="modalSubjectsForGraduation.subject_type">
                <div class="form-group">
                  <input type="text" class="form-control" v-model="modalSubjectsForGraduation.search.subject_code" placeholder="Tìm kiếm mã môn" />
                </div>
              </div>
              <div class="col-2 pr-0" v-if="modalSubjectsForGraduation.subject_type">
                <button class="btn btn-primary w-100" type="button" @click="getSubjectsForGraduation()">Tìm kiếm</button>
              </div>
              <div class="col-4 ml-auto" v-if="modalSubjectsForGraduation.subject_type">
                <div class="row">
                  <div class="col-8">



                    <div class="form-group mb-3">
                      <input type="file" class="form-control" @change="onFileSubjectsForGraduationChange">
                      <small>
                        <i class="fa-solid fa-download"></i>
                        <a href="/example/import/template_import_qldt_subject.xlsx">Tải xuống file mẫu</a>
                      </small>
                    </div>
                  </div>
                  <div class="col-4 pl-0">
                    <div class="form-group">
                      <button class="btn btn-success form-control" type="button" @click="submitImportSubjectsForGraduation()">Thêm</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="table-responsive mt-3">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>STT</th>
                    <th>Mã môn</th>
                    <th>Tên môn</th>
                    <th>Ngày tạo</th>
                    <th>Người cập nhật</th>
                    <th class="text-center">Hành động</th>
                  </tr>
                </thead>
                <tbody v-if="modalSubjectsForGraduation.subject_type">
                  <tr v-for="(subject, index) in modalSubjectsForGraduation.list" :key="index">
                    <td>{{ index + 1 }}</td>
                    <td>{{ subject.subject_code }}</td>
                    <td>{{ subject.subject_name }}</td>
                    <td>{{ subject.created_at }}</td>
                    <td>{{ subject.updated_by }}</td>
                    <td class="text-center">
                      <button class="btn btn-danger" @click="deleteSubjectsForGraduation(subject.id)">Xoá</button>
                    </td>
                  </tr>
                </tbody>
                <tbody v-else>
                  <tr>
                    <td colspan="6" class="text-center">Không có dữ liệu</td>
                  </tr>
                </tbody>
              </table>
              <div class="row">
                <paginationModal
                  :total-pages="modalSubjectsForGraduation.pagination.total_page"
                  :total="modalSubjectsForGraduation.pagination.total"
                  :per-page="modalSubjectsForGraduation.pagination.per_page"
                  :current-page="modalSubjectsForGraduation.pagination.current_page"
                  @pagechanged="getCurrentModalPage"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import pagination from "../paginate/index.vue";
import paginationModal from "../paginate/index.vue";

export default {
  name: "ListSllabus",
  components: {
    Loading,
    pagination,
    paginationModal,
  },
  data() {
    return {
      is_loading: false,
      isFilter: {
        search: "",
        subject: null,
        status: null,
        subject_type: null,
      },

      optionStatus: [
        { value: 0, text: "Đang được sử dụng (Active)" },
        { value: 1, text: "Không được sử dụng (Inactive)" },
      ],

      optionLevel: [
        { value: 0, text: "0" },
        { value: 2, text: "2" },
      ],

      isNotification: {
        total: 824,
        date: "16/12/2022",
      },

      listDepartment: [],
      items: [],

      pagination: {
        path: "",
        total: 0,
        current_page: 1,
        per_page: 8,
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

      modalImportSubjectEng: {
        show: false,
        file: null,
      },

      modalImportCredits: {
        show: false,
        file: null,
      },

      modalImportSubjects: {
        show: false,
        file: null,
        department_id: null,
      },


      modalCreateSubject: {
        show: false,
        form: {
          department_id: null,
          subject_name: "",
          subject_name_en: "",
          subject_code: "",
          short_name: "",
          skill_code: "",
          level: 0,
          num_of_credit: 0,
          subject_type: null,
          subject_group: "",
          num_of_theory: 0,
          num_of_practice: 0,
        },
      },
      subject_types: [
        {
          code: "offline",
          name: "Học offline"
        },
        {
          code: "online",
          name: "Học online"
        },
      ],
      modalSubjectsForGraduation: {
        show: false,
        subject_type: null,
        search: {
          subject_code: "",
        },
        list: [],
        import: {
          file: null,
          file_path: "",
        },
        pagination: {
          total_page: 0,
          total: 0,
          per_page: 8,
          current_page: 1,
        },
      },
    };
  },
    computed: {
      numOfCreditState() {
        const val = this.modalCreateSubject.form.num_of_credit;
        return val === null || val === '' ? null : val >= 0;
      },
      numberOfTheoreticalState() {
        const val = this.modalCreateSubject.form.num_of_theory;
        return val === null || val === '' ? null : val >= 0;
      },
      numberOfPracticalState() {
        const val = this.modalCreateSubject.form.num_of_practice;
        return val === null || val === '' ? null : val >= 0;
      },
    },

    created() {
    this.handleGetListSyllabus();
    this.handleGetAllDepartment();
  },

  methods: {
    handleGetAllDepartment() {
      axios.get("/api/v1/syllabus/list-department")
      .then((response) => {
        this.listDepartment = response;
      })
      .catch((error) => {
      });
    },

    handleGetDepartmentName(id) {
      const DEPARTMENT = this.listDepartment.find(
        (department) => department.id === id
      );

      if (DEPARTMENT) {
        return DEPARTMENT.department_name;
      }

      return "";
    },

    async handleGetListSyllabus(page, perPage) {
      let FILTER = {
        page: page ? page : this.pagination.current_page || 1,
        per_page: perPage ? perPage : this.pagination.per_page || 10,
      };

      if (this.isFilter.subject) {
        FILTER.department = this.isFilter.subject;
      }

      if ([0, 1].includes(this.isFilter.status)) {
        FILTER.status = this.isFilter.status;
      }

      if (this.isFilter.subject_type) {
        FILTER.subject_type = this.isFilter.subject_type;
      }

      if (this.isFilter.search) {
        FILTER.search = this.isFilter.search;
      }

      FILTER = this.cleanObject(FILTER);
      const PARAMS = this.Obj2Param(FILTER);

      this.is_loading = true;
      await axios.get(`/api/v1/syllabus/list-subject${ PARAMS ? `?${PARAMS}` : ""}`)
        .then((response) => {
          this.is_loading = false;
          this.items = response.data;
          this.pagination.current_page = response.current_page;
          this.pagination.per_page = parseInt(response.per_page);
          this.pagination.total_page = response.last_page;
          this.pagination.total = response.total;
        })
        .catch((error) => {
          this.is_loading = false;
          console.log(error);
        });
    },

    async onClickSearch() {
      this.is_loading = true;
      await this.handleGetListSyllabus(1, this.pagination.per_page);
      this.is_loading = false;
    },

    async getCurrentPage(value) {
      if (value !== this.pagination.current_page) {
        this.pagination.current_page = value;

        this.is_loading = true;
        await this.handleGetListSyllabus(value, this.pagination.per_page);
        this.is_loading = false;
      }
    },
    getCurrentModalPage(value) {
      if (value !== this.modalSubjectsForGraduation.pagination.current_page) {
        this.modalSubjectsForGraduation.pagination.current_page = value;
        this.getSubjectsForGraduation();
      }
    },
    getPerPage() {
      this.is_loading = true;
      this.handleGetListSyllabus(1, this.pagination.per_page);
      this.is_loading = false;
    },
    cleanObject(obj, list = [null, undefined, ""]) {
      for (var propName in obj) {
        if (list.includes(obj[propName])) {
          delete obj[propName];
        }
      }

      return obj;
    },
    Obj2Param(obj) {
      var param = "";

      for (var key in obj) {
        param += key + "=" + obj[key] + "&";
      }

      return param.substring(0, param.length - 1);
    },
    handleClassSyllabusStatus(status) {
      const MAP_COLOR = {
        0: "syllabus-active",
        1: "syllabus-inactive",
      };

      return MAP_COLOR[status] || "";
    },
    handleTextSyllabusCode(code, name) {
      return `${code ? `<i><b>(${code})</b></i> - ` : ""}${name}`;
    },
    handleDriectSyllabus(syllabus) {
      this.is_loading = true;
      window.location.replace(`/admin/syllabus/detail?subject=${syllabus.id}`);
    },
    handleDriectSubject(syllabus, subject) {
      this.is_loading = true;
      window.location.replace(`/admin/syllabus/detail?subject=${syllabus.id}&syllabus=${subject}`);
    },
    showFileNameImport(file) {
      if (file) {
        return file.name || "";
      }

      return "";
    },
    handleSetFileImportSubjectEng(e) {
      const files = e.target.files;

      if (files.length >= 0) {
        this.modalImportSubjectEng.file = files[0];
      }
    },
    handleSetFileImportCredits() {
      const files = document.getElementById("import-credits").files;

      if (files.length >= 0) {
        this.modalImportCredits.file = files[0];
      }
    },
    onClickImportSubjectNameEnglish() {
      this.modalImportSubjectEng.show = true;
    },
    onClickImportCredits() {
      this.modalImportCredits.show = true;
    },

    onClickImportSubjects() {
      this.modalImportSubjects.show = true;
    },
    downloadTemplate() {
      // Tạo file Excel mẫu với các cột yêu cầu (bỏ cột bo_mon vì đã chọn trong form)
      const XLSX = require('xlsx');

      // Dữ liệu mẫu
      const sampleData = [
        {
          'ma_mon': 'PRN211',
          'ten_mon_tieng_viet': 'Lập trình C# cơ bản',
          'ten_mon_tieng_anh': 'Basic C# Programming',
          'ten_viet_tat': 'C# Basic',
          'ma_chuyen_doi': 'PRN211',
          'so_tin_chi': 3,
          'so_gio_ly_thuyet': 15,
          'so_gio_thuc_hanh': 15,
          'loai_mon_hoc': 'offline'
        },
        {
          'ma_mon': 'PRN212',
          'ten_mon_tieng_viet': 'Lập trình C# nâng cao',
          'ten_mon_tieng_anh': 'Advanced C# Programming',
          'ten_viet_tat': 'C# Advanced',
          'ma_chuyen_doi': 'PRN212',
          'so_tin_chi': 4,
          'so_gio_ly_thuyet': 15,
          'so_gio_thuc_hanh': 15,
          'loai_mon_hoc': 'online'
        }
      ];

      // Tạo workbook và worksheet
      const wb = XLSX.utils.book_new();
      const ws = XLSX.utils.json_to_sheet(sampleData);

      // Thêm worksheet vào workbook
      XLSX.utils.book_append_sheet(wb, ws, 'Import_Mon_Hoc');

      // Tải file
      XLSX.writeFile(wb, 'mau_import_mon_hoc.xlsx');
    },
    handleSetFileImportSubjects(e) {
      const files = e.target.files;
      if (files && files.length > 0) {
        this.modalImportSubjects.file = files[0];
      }
    },
    handleResetModelImportSubjects() {
      this.modalImportSubjects = { show: false, file: null, department_id: null };
    },
    handleCancelModalImportSubjects() {
      this.handleResetModelImportSubjects();
    },
    handleSubmitImportSubjects() {
      if (!this.modalImportSubjects.department_id) {
        alert("Vui lòng chọn bộ môn");
        return;
      }
      if (!this.modalImportSubjects.file) {
        alert("Vui lòng chọn file Excel");
        return;
      }

      this.is_loading = true;
      const config = { headers: { "content-type": "multipart/form-data" } };
      let formData = new FormData();
      formData.append("file", this.modalImportSubjects.file);
      formData.append("department_id", this.modalImportSubjects.department_id);

      axios
        .post("/api/v1/syllabus/import-subjects", formData, config)
        .then((res) => {
          this.is_loading = false;
          const data = res.data || {};
          const msg = data.message || (data.data && data.data.message) || "";

          // Hiển thị thông báo chi tiết với format đẹp hơn
          if (msg) {
            // Thay thế \n bằng <br> để hiển thị xuống dòng trong HTML
            const formattedMsg = msg.replace(/\n/g, '\n');
            if (data.data && data.data.fail > 0) {
              // Có lỗi - hiển thị chi tiết
              this.showDetailedMessage("Kết quả Import", formattedMsg);
            } else {
              // Thành công hoàn toàn
              alert(formattedMsg);
            }
          }

          this.handleResetModelImportSubjects();
          this.handleGetListSyllabus(1, this.pagination.per_page);
        })
        .catch((err) => {
          this.is_loading = false;
          let msg = (err.response && err.response.data && (err.response.data.message || (err.response.data.data && err.response.data.data.message))) || "Import thất bại";
          alert(msg);
        });
    },
    showDetailedMessage(title, message) {
      // Hiển thị thông báo chi tiết - confirm có thể hiển thị text dài hơn alert
      alert(`${title}\n\n${message}`);
    },

    handleResetModelImportSubjectEng() {
      this.modalImportSubjectEng = {
        show: false,
        file: null,
      };
    },
    handleResetModelImportCredits() {
      this.modalImportCredits = {
        show: false,
        file: null,
      };
    },
    handleCancelModalImportSubjectEng() {
      this.handleResetModelImportSubjectEng();
    },
    handleCancelModalImportCredits() {
      this.handleResetModelImportCredits();
    },
    handleSubmitImportSubjectEng() {
      this.is_loading = true;
      const config = {
        headers: { "content-type": "multipart/form-data" },
      };

      let formData = new FormData();
      if (this.modalImportSubjectEng.file) {
        formData.append("file", this.modalImportSubjectEng.file);
      }
      axios
        .post("/api/v1/syllabus/subject-en-edit-by-file", formData, config)
        .then((res) => {
          alert(res.data.message);
          this.is_loading = false;
        })
        .catch((err) => {
          alert(err.data.message);
          this.is_loading = false;
        });
      this.handleResetModelImportSubjectEng();
    },
    handleSubmitModalImportCredits() {
      this.is_loading = true;
      const config = {
        headers: { "content-type": "multipart/form-data" },
      };
      let formData = new FormData();
      if (this.modalImportCredits.file) {
        formData.append("file", this.modalImportCredits.file);
      }
      axios
        .post("/api/v1/syllabus/subject-credit-edit-by-file", formData, config)
        .then((res) => {
          alert(res.data.message);
          this.is_loading = false;
        })
        .catch((err) => {
          alert(err.data.message);
          this.is_loading = false;
        });
      this.handleResetModelImportCredits();
    },
    onClickCreateSubject() {
      this.modalCreateSubject.show = true;
    },
    handleResetModelCreateSubject() {
      this.modalCreateSubject = {
        show: false,

        form: {
          department_id: null,
          subject_name: "",
          subject_name_en: "",
          subject_code: "",
          short_name: "",
          skill_code: "",
          level: 0,
          num_of_credit: 0,
          subject_type: "",
        },
      };
    },
    handleSubmitCreateSubject() {
      const credit = this.modalCreateSubject.form.num_of_credit;

        if (credit < 0) {
          alert("Số tín chỉ không được nhỏ hơn 0");
          return;
        }
      this.is_loading = true;
      axios
        .post("/api/v1/syllabus/add-subject", this.modalCreateSubject.form)
        .then((res) => {
          this.is_loading = false;
          if (!res.data.success) {
            alert(res.data.message);
          } else {
            alert("Thêm môn học thành công");
            this.handleResetModelCreateSubject();
            this.handleGetListSyllabus(1, this.pagination.per_page);
          }
        })
        .catch((err) => {
          this.is_loading = false;
          alert("Thêm môn học thất bại");
        });
    },
    handleCancelModalCreateSubject() {
      this.handleResetModelCreateSubject();
    },
    reNameSubjectType(subject_type){
      // Use subject_types from API (config) instead of hardcoded values
      const type = this.subject_types.find(t => t.code === subject_type);
      return type ? type.name : subject_type || "";
    },
    async onClickOpenModalSubjectsForGraduation() {
      await this.getSubjectsForGraduation();
      $("#modalSubjectsForGraduation").modal("show");
    },
    async getSubjectsForGraduation() {
      if(!this.modalSubjectsForGraduation.subject_type){
        return;
      }
      this.is_loading = true;
      let params = this.modalSubjectsForGraduation.search;
      params.subject_type = this.modalSubjectsForGraduation.subject_type;
      params.page = this.modalSubjectsForGraduation.pagination.current_page;
      params.per_page = this.modalSubjectsForGraduation.pagination.per_page;
      await axios.get("/api/v1/syllabus/subjects-for-graduation", {
        params: params,
      })
        .then((res) => {
          this.modalSubjectsForGraduation.list = res.data.list.data;
          this.modalSubjectsForGraduation.subject_type = res.data.subject_type;
          this.modalSubjectsForGraduation.pagination.current_page = res.data.list.current_page;
          this.modalSubjectsForGraduation.pagination.per_page = res.data.list.per_page;
          this.modalSubjectsForGraduation.pagination.total_page = res.data.list.last_page;
          this.modalSubjectsForGraduation.pagination.total = res.data.list.total;
          this.is_loading = false;
        })
        .catch((err) => {
          this.is_loading = false;
        });
    },
    onFileSubjectsForGraduationChange(e) {
      this.modalSubjectsForGraduation.import.file = e.target.files[0];
      this.modalSubjectsForGraduation.import.file_path = e.target.value;
    },
    submitImportSubjectsForGraduation() {
      if (!this.modalSubjectsForGraduation.import.file) {
        alert("Vui lòng chọn file!");
        return;
      }
      const config = {
        headers: { "content-type": "multipart/form-data" },
      };
      let formData = new FormData();
      formData.append("file", this.modalSubjectsForGraduation.import.file);
      formData.append("subject_type", this.modalSubjectsForGraduation.subject_type);
      this.is_loading = true;
      axios.post("/api/v1/syllabus/import-subjects-for-graduation", formData, config)
        .then((res) => {
          this.is_loading = false;
          alert(`Thành công: ${res.data.success} \n Thất bại: ${res.data.fail}`);
          this.modalSubjectsForGraduation.import.file = null;
          this.modalSubjectsForGraduation.import.file_path = "";
          this.modalSubjectsForGraduation.search.subject_code = "";
          this.getSubjectsForGraduation();
        })
        .catch((err) => {
          this.is_loading = false;
          alert("Thêm môn học thất bại");
        });
    },
    deleteSubjectsForGraduation(id) {
      axios.delete(`/api/v1/syllabus/subjects-for-graduation/${id}`)
        .then((res) => {
          alert("Xoá môn học thành công!");
          this.getSubjectsForGraduation();
        })
        .catch((err) => {
          alert("Xoá môn học thất bại!");
        });
    },
  },
};
</script>

<style lang="scss" scoped>
#table-syllabus {
  overflow-x: auto;
  min-width: 1200px;
}
#table-syllabus .table-bordered th, .table-bordered td {
  min-width: 80px;
}
.list-syllabus {
  .text-link {
    color: #007bff;
    cursor: pointer;
  }

  .crm-mt {
    margin-top: 10px;
  }

  .crm-mb {
    margin-bottom: 10px;
  }

  &__notification {
    .text-notification {
      font-weight: bold;
      color: red;
    }

    .text-alter {
      font-style: italic;
      font-weight: bold;
      color: red;
    }
  }

  &__table {
    .zone-table {
      overflow: auto;
      height: calc(100vh - 100px);

      thead tr th {
        text-align: center;
        vertical-align: middle;

        position: sticky;
        top: 0;

        min-width: 50px;
      }

      tbody tr td {
        text-align: center;
        vertical-align: middle;
      }

      td .btn-control i {
        padding-right: 0;
      }

      .th-action {
        min-width: 150px;
      }
    }
  }

  .syllabus-status {
    padding: 5px;
    border-radius: 5px;
    color: white;
    margin-top: 3px;
    margin-bottom: 3px;
    cursor: pointer;
  }

  .syllabus-active {
    background-color: #28a745;
  }

  .syllabus-inactive {
    padding: 5px;
    background-color: #6c757d;
  }
}

</style>
