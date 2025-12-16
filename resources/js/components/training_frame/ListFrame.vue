<template>
  <div class="w-100 list-frame">
    <loading
      :active.sync="isLoading"
      :can-cancel="true"
      :is-full-page="true"
    />
    <div class="list-frame__filter">
      <div class="card w-100">
        <div class="card-body">
          <div class="row">
            <div class="col-sm-3">
              <label for="input-search">Tìm kiếm</label>
              <input
                v-model="isFilter.search"
                type="text"
                name="input-search"
                id="input-search"
                class="form-control"
                placeholder="Tìm kiếm"
              />
            </div>
            <div class="col-sm-3">
              <label for="select-brand">Ngành</label>
              <select
                v-model="isFilter.brand"
                name="select-brand"
                id="select-brand"
                class="form-control"
              >
                <option :value="null">Chọn ngành</option>
                <option
                  v-for="brand in listBranch"
                  :value="brand.code"
                  :key="brand.code"
                >
                  {{ brand.major }}
                </option>
              </select>
            </div>
            <div class="col-sm-3">
              <label for="">Chuyên ngành</label>
              <select
                v-model="isFilter.majors"
                name="select-specialized"
                id="select-specialized"
                class="form-control"
              >
                <option :value="null">Chọn chuyên ngành</option>
                <option
                  v-for="major in listMajors"
                  :value="major.chuyen_nganh"
                  :key="major.id"
                >
                  {{ major.chuyen_nganh }}
                </option>
              </select>
            </div>
            <div class="col-sm-3">
              <button
                class="btn btn-success w-100 mt-col"
                @click="onClickCreateFrame()"
              >
                Tạo khung chương trình
              </button>
            </div>
          </div>
          <div class="row">
            <div class="col-sm-12">
              <button
                class="btn btn-primary w-100 mt-15"
                @click="onClickFilter()"
              >
                Tìm kiếm
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="list-frame__table mt-3">
        <div class="table-responsive ">
          <table class="table table-striped" id="table-frames">
            <thead>
              <tr class="kTableHeader table-primary">
                <th>ID</th>
                <th>Tên</th>
                <th>Hệ đào tạo</th>
                <th>Khoa</th>
                <th>Ngành</th>
                <th>Chuyên ngành</th>
                <th>Tổng số môn</th>
                <th>Tổng số tín chỉ</th>
                <th>Số lượng sinh viên</th>
                <th class="th-action">Thao tác</th>
              </tr>
            </thead>

            <tbody>
              <tr v-for="(frame, idxFrame) in listFrame" :key="idxFrame" class="kTableRow"> 
                <td>{{ frame.id }}</td>
                <td>{{ frame.name }}</td>
                <td>{{ frame.education_system_name }}</td>
                <td>{{ frame.nganh }}</td>
                <td>{{ frame.chuyen_nganh }}</td>
                <td>{{ frame.noi_dung }}</td>
                <td>{{ frame.total_of_subject }}</td>
                <td>{{ frame.total_of_credit }}</td>
                <td>{{ frame.total_of_student }}</td>
                <td>
                  <div class="dropdown ml-auto" style="position: relative;">
                    <button
                      class="btn btn-sm btn-outline-secondary dropdown-toggle"
                      type="button"
                      :id="'dropdown' + frame.id"
                      data-toggle="dropdown"
                    >
                      <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                      <a class="dropdown-item" href="#" @click.prevent="onClickViewFrame(frame)">
                        <i class="fas fa-eye"></i> Xem chi tiết
                      </a>
                      <a class="dropdown-item" href="#" @click.prevent="onClickEditFrame(frame)">
                        <i class="fas fa-edit"></i> Chỉnh sửa
                      </a>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item text-danger" href="#" @click.prevent="deleteFrame(frame.id)">
                        <i class="fas fa-trash"></i> Xóa
                      </a>
                    </div>
                  </div>
                  
                  <!-- <button
                    class="btn btn-primary btn-control"
                    @click="onClickViewFrame(frame)"
                  >
                    <i class="fas fa-eye ml-2" />
                  </button>
                  <button
                    class="btn btn-warning btn-control"
                    @click="onClickEditFrame(frame)"
                    
                  >
                    <i class="fa fa-edit ml-2" />
                  </button>
                  <button
                    v-if="frame.total_of_student === 0" 
                    class="btn btn-danger btn-control"
                    @click="deleteFrame(frame.id)"
                  >
                    <i class="fa fa-trash ml-2" />
                  </button> -->
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <b-modal
          v-model="showModalDetail"
            :title="isFrame.name"
            @hidden="onCloseModalDetail"
            header-close-content
            hide-footer
            no-close-on-esc
            no-close-on-backdrop
            size="xl"
            scrollable
          >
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
                      href="#giaidoan"
                      data-toggle="tab"
                      role="tab"
                      @click="selectModalView('Stage')"
                    >
                      Giai đoạn
                    </a>
                  </li>
                  <li class="nav-item">
                    <a
                      class="nav-link kt-font-boldest kt-font-transform-u"
                      href="#student"
                      data-toggle="tab"
                      role="tab"
                      @click="selectModalView('Student')"
                    >
                      Sinh viên
                    </a>
                  </li>
                  <!-- <li class="nav-item">
                    <a
                    class="nav-link kt-font-boldest kt-font-transform-u"
                    href="#elective-subjects"
                    data-toggle="tab"
                    role="tab"
                    @click="selectModalView('ElectiveGroup')"
                    >
                      Môn học tự chọn
                    </a>
                  </li> -->
                </ul>
              </div>
            </div>
            <component 
              :is="componentName" 
              :curriculum_id="this.formUploadStudent.curriculum_id"
            ></component>

          </div>
        </b-modal>
      </div>

      <div class="list-frame__pagination">
        <b-row>
          <b-col>
            <b-form-group label="Số lượng hiển thị" label-for="customPerPage">
              <b-form-select
                id="customPerPage"
                v-model="customer_per_page"
                style="width: 100px; border-radius: 45px"
                :options="optionsPerPage"
                @input="getPerPage"
              />
            </b-form-group>
          </b-col>
        </b-row>

        <b-row>
          <div class="w-100">
            <pagination
              :total-pages="pagination.total_page"
              :total="pagination.total"
              :per-page="pagination.per_page"
              :current-page="pagination.current_page"
              @pagechanged="getCurrentPage"
            />
          </div>
        </b-row>
      </div>
    </div>
  </div>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";

import pagination from "../paginate/index.vue";

import ElectiveGroup from "./components/ElectiveGroup.vue";
import Stage from "./components/Stage.vue"
import Student from "./components/Student.vue"

export default {
  name: "ListFrame",
  components: {
    Loading,
    pagination,
    ElectiveGroup,
    Student,
    Stage
  },

  data() {
    return {
      isLoading: false,

      searchStudent: "",

      formUploadStudent: {
        file: null,
        curriculum_id: null,
      },

      isFilter: {
        search: "",
        brand: null,
        majors: null,
      },

      listFrame: [],

      listBranch: [],
      listMajors: [],

      customer_per_page: 10,

      pagination: {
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

      showModalDetail: false,

      isFrame: {
        id: null,
        name: null,
        nganh: null,
        chuyen_nganh: null,
        total_of_subject: null,
        total_of_credit: null,
        noi_dung: null,
        total_of_student: null,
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
      component_name: "Stage",
    };
  },
  created() {
    this.initData();
  },
  computed: {
    onSelectBrandChange() {
      return this.isFilter.brand;
    },

    onChangePerPage() {
      return this.pagination.perPage;
    },

    onChangeCurrentPage() {
      return this.pagination.currentPage;
    },

    onChangePerPageListStudent() {
      return this.paginationListStudent.perPage;
    },

    onChangeCurrentPageListStudent() {
      return this.paginationListStudent.currentPage;
    },
    componentName(){
      if(this.component_name == "Stage"){
        return Stage;
      }
      else if(this.component_name == "Student"){
        return Student;
      }
      else if(this.component_name == "ElectiveGroup"){
        return ElectiveGroup;
      }
    }
  },
  watch: {
    onSelectBrandChange() {
      this.isFilter.majors = null;

      if (this.isFilter.brand) {
        this.handleGetListMajors();
      } else {
        this.listMajors = [];
      }
    },
  },
  methods: {
    onSearchStudent(){
      this.handleGetListStudent(false, this.isFrame.id);
    },
    onCloseModalDetail() {
      this.formUploadStudent = {
        file: null,
        curriculum_id: null,
      };
      this.searchStudent = "";
    },
    async initData() {
      this.isLoading = true;
      await this.initFilter();
      await this.handleGetListFrame();
    },
    async initFilter() {
      axios
        .get("/api/v1/brand-list")
        .then((brandList) => {
          this.listBranch = brandList || [];
        })
        .catch(() => {
          this.listBranch = [];
        });
    },
    async handleGetListMajors() {
      this.isLoading = true;

      axios
        .get(
          `/api/v1/lich-trinh/khung-chuong-trinh/chuyen-nganh/${this.isFilter.brand}`
        )
        .then((majorsList) => {
          this.listMajors = majorsList || [];
          this.isLoading = false;
        })
        .catch((error) => {
          console.log(error);
          this.listMajors = [];
          this.isLoading = false;
        });
    },
    async handleGetListFrame(isReset = false) {
      this.isLoading = true;

      let FILTER = {
        page: isReset ? 1 : this.pagination.currentPage || 1,
        per_page: isReset ? 10 : this.pagination.perPage || 10,
      };

      if (this.isFilter.search) {
        FILTER["curriculum_name"] = this.isFilter.search;
      }

      if (this.isFilter.brand) {
        const BRAND_SELECT = this.listBranch.find(
          (brand) => brand.code === this.isFilter.brand
        );

        if (BRAND_SELECT) {
          FILTER["nganh"] = BRAND_SELECT.major;
        }
      }

      if (this.isFilter.majors) {
        FILTER["chuyen_nganh"] = this.isFilter.majors;
      }

      FILTER = this.cleanObject(FILTER);

      const PARAMS = this.Obj2Param(FILTER);

      axios
        .get(
          `/api/v1/lich-trinh/khung-chuong-trinh${PARAMS ? `?${PARAMS}` : ""}`
        )
        .then((listFrame) => {
          this.listFrame = listFrame.data;

          this.pagination.path = listFrame.path;
          this.pagination.total = listFrame.total;
          this.pagination.current_page = listFrame.current_page;
          this.pagination.per_page = parseInt(listFrame.per_page);
          this.pagination.total_page = listFrame.last_page;

          this.isLoading = false;
        })
        .catch(() => {
          this.isLoading = false;
        });
    },
    onClickFilter() {
      this.handleGetListFrame(true);
    },
    getPerPage(value) {
      if (value !== this.pagination.perPage) {
        this.pagination.perPage = value;

        this.handleGetListFrame();
      }
    },
    getCurrentPage(value) {
      if (value !== this.pagination.currentPage) {
        this.pagination.currentPage = value;

        this.handleGetListFrame();
      }
    },
    getCurrentPageListStudent(value) {
      if (value !== this.paginationListStudent.currentPage) {
        this.paginationListStudent.currentPage = value;

        this.handleGetListStudent(false, this.isFrame.id);
      }
    },
    getPerPageListStudent(value) {
      if (value !== this.paginationListStudent.perPage) {
        this.paginationListStudent.perPage = value;

        this.handleGetListStudent(false, this.isFrame.id);
      }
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

    setModalDetail(status) {
      if ([true, false].includes(status)) {
        this.showModalDetail = status;
      } else {
        this.showModalDetail = true;
      }
    },

    onClickCreateFrame() {
      window.location.replace(`/admin/training_frame/create_frame`);
    },

    async onClickViewFrame(frame) {
      this.isFrame = frame;
      await this.initDataModalDetail(frame);
    },

    onClickEditFrame(frame) {
      window.location.replace(
        `/admin/training_frame/detail_frame?id=${frame.id}`
      );
    },

    async initDataModalDetail(frame) {
      try {
        // await this.handleGetListStage(frame.id);
        // await this.handleGetListStudent(true, frame.id);
        this.formUploadStudent.curriculum_id = frame.id;
        this.setModalDetail(true);
      } catch (error) {
        console.log(error);
      }
    },

    handleGetListStage(id) {
      axios
        .get(`/api/v1/lich-trinh/giai-doan?c_id=${id}`)
        .then((stages) => {
          this.ListStage = stages;
        })
        .catch(() => {
          this.ListStage.length = 0;
          this.isLoading = false;
        });
    },

    handleGetListStudent(isReset = false, id) {
      if (isReset === false) {
        this.isLoading = true;
      }

      let FILTER = {
        page: isReset ? 1 : this.paginationListStudent.currentPage || 1,
        per_page: isReset ? 10 : this.paginationListStudent.perPage || 10,
      };

      FILTER = this.cleanObject(FILTER);

      const PARAMS = this.Obj2Param(FILTER);

      axios
        .get(
          `/api/v1/lich-trinh/sinh-vien?c_id=${id}&${PARAMS ? `${PARAMS}` : ""}`,
          {params: {user_code: this.searchStudent}}
        )
        .then((students) => {
          this.ListStudent = students.data;

          this.paginationListStudent.path = students.path;
          this.paginationListStudent.total = students.total;
          this.paginationListStudent.current_page = students.current_page;
          this.paginationListStudent.per_page = parseInt(students.per_page);
          this.paginationListStudent.total_page = students.last_page;

          if (isReset === false) {
            this.isLoading = false;
          }
        })
        .catch(() => {
          this.ListStudent.length = 0;
          this.isLoading = false;
        });
    },
    onClickUploadCurriculumStudent() {
      if (this.formUploadStudent.file && this.formUploadStudent.curriculum_id) {
        if (confirm("Bạn có chắc chắn muốn cập nhật danh sách sinh viên?")) {
          this.updateCurriculumStudentByFile();
        } else {
          alert("Vui lòng chọn file và khung chương trình");
        }
      }
    },
    updateCurriculumStudentByFile() {
      this.isLoading = true;
      let formData = new FormData();
      formData.append("file", this.formUploadStudent.file);
      formData.append("curriculum_id", this.formUploadStudent.curriculum_id);
      axios
        .post(
          `/api/v1/training-frame/update-curriculum-student-by-file`,
          formData
        )
        .then((response) => {
          this.isLoading = false;
          if (response.error) {
            alert(`Cập nhật thất bại ${response.error} sinh viên`);
          } else {
            if (response.updated) {
              alert(`Cập nhật thành công ${response.updated} sinh viên`);
            } else {
              alert(`Cập nhật thất bại`);
            }
            this.handleGetListStudent(false, this.isFrame.id);
          }
        })
        .catch((error) => {
          this.isLoading = false;
          alert(`Cập nhật thất bại`);
        });
    },
    selectModalView(component_name){
      this.component_name = component_name;
    },
    deleteFrame(id) {
      if (confirm('Bạn có chắc chắn muốn xóa khung chương trình này không?')) {
        this.isLoading = true;
        axios
          .delete(`/api/v1/lich-trinh/khung-chuong-trinh/delete/${id}`)
          .then(res => {
            this.isLoading = false;
            alert('Xóa khung chương trình thành công!');
            this.handleGetListFrame(true);
          })
          .catch(error => {
            console.error(error);
            this.isLoading = false;
            alert(error.message);
          })
      }
    },
  },
};
</script>

<style lang="scss" scoped>
.mt-15 {
  margin-top: 15px;
}

.mt-col {
  margin-top: 26px;
}
th {
  text-align: center;
  vertical-align: middle;
}

td {
  text-align: center;
  vertical-align: middle;
}
table {
  overflow: visible !important;
}
.table-responsive {
  overflow: visible !important;
}
td, th {
  overflow: visible !important;
}

.dropdown {
  position: relative;
}
.dropdown-menu {
  position: absolute !important;
  z-index: 9999 !important;
}
</style>
