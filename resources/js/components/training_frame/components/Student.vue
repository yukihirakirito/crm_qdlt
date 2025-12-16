<template>
<div class="wrapper mt-4">
  <loading :active.sync="isLoading" :is-full-page="true" />
  <div class="tab-pane" id="student" role="tabpanel">
    <b-container fluid>
      <b-row>
        <b-col sm="3" md="3" xl="3">
          <b-form-group>
            <b-input-group>
                <b-form-input v-model="searchStudent" placeholder="Nhập mã sinh viên"></b-form-input>
                <b-input-group-append>
                  <b-button variant="info" @click="handleGetListStudent(true)">Tìm kiếm</b-button>
                </b-input-group-append>
              </b-input-group>
          </b-form-group>
        </b-col>
      </b-row>
      <b-row class="mt-2">
        <b-col sm="12" md="12" xl="12">
          <table class="table">
            <thead>
              <tr class="table-primary">
                <th>Mã người dùng</th>
                <th>Họ và tên</th>
                <th>Kỳ đang học</th>
                <th>Ngày sinh</th>
                <th>Giới tính</th>
                <th>Khoá nhập học</th>
                <th>Trạng thái học</th>
                <th>Chuyên ngành</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="(student, idxStudent) in ListStudent"
                :key="`student-${idxStudent + 1}`"
              >
                <td>{{ student.user_code }}</td>
                <td>{{ student.user_surname }} {{ student.user_middlename }} {{ student.user_givenname }}</td>
                <td>{{ student.kithu }}</td>
                <td>{{ student.user_DOB }}</td>
                <td>{{ student.gender == 1 ? "Nam" : "Nữ"  }}</td>
                <td>{{ student.grade_create }}</td>
                <td>{{ student.study_status_code }}</td>
                <td>{{ student.brand_name }}</td>
              </tr>
            </tbody>
          </table>
        </b-col>
      </b-row>
    </b-container>

    <div class="mt-2">
      <b-row>
        <b-col>
          <b-form-group
            label="Số lượng hiển thị"
            label-for="customPerPageStudent"
          >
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
</div>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";

import pagination from "../../paginate/index.vue";

export default{
components: {
    Loading,
    pagination,
},
props:['curriculum_id'],
data(){
    return{
        isLoading: false,
        ListStudent: [],
        searchStudent: "",
        formUploadStudent: {
            file: null,
            curriculum_id: null,
        },
        paginationListStudent: {
            path: "",
            total: 0,
            current_page: 1,
            per_page: 10,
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
        customer_per_page_list_student: 10,
    }
  },
  computed: {
    getOrigin() {
        return window.location.origin;
    }
  },
  created(){
    this.handleGetListStudent();
    this.formUploadStudent.curriculum_id = this.curriculum_id;
  },
  methods :{
      onSearchStudent(){
          this.handleGetListStudent();
      },
      resetCurrentPage() {
        this.paginationListStudent.current_page = 1;
        this.paginationListStudent.per_page = 10;
      },
      handleGetListStudent(filter=false) {
        this.isLoading = true;
        if (filter) {
          this.resetCurrentPage();
        }
        console.log(this.paginationListStudent.current_page);
        let FILTER = {
            page: this.paginationListStudent.current_page ? this.paginationListStudent.current_page : 1,
            per_page: this.paginationListStudent.per_page ? this.paginationListStudent.per_page : 10,
        }

        FILTER = this.cleanObject(FILTER);

        const PARAMS = this.Obj2Param(FILTER);

        axios
            .get(
              `/api/v1/lich-trinh/sinh-vien?c_id=${this.curriculum_id}&${PARAMS ? `${PARAMS}` : ""}`,
              {params: {user_code: this.searchStudent}}
            )
            .then(((students) => {
              this.isLoading = false;
              this.ListStudent = students.data;
              this.paginationListStudent.path = students.path;
              this.paginationListStudent.total = students.total;
              this.paginationListStudent.current_page = students.current_page;
              this.paginationListStudent.per_page = parseInt(students.per_page);
              this.paginationListStudent.total_page = students.last_page;
            }))
            .catch(() => {
              this.ListStudent.length = 0;
              this.isLoading = false;
            });
      },
      getCurrentPageListStudent(value) {
        if (value !== this.paginationListStudent.current_page) {
          this.paginationListStudent.current_page = value;
          console.log(this.paginationListStudent.current_page);
          this.handleGetListStudent(false);
        }
      },
      getPerPageListStudent(value) {
        if (value !== this.paginationListStudent.per_page) {
          this.paginationListStudent.per_page = value;
          this.handleGetListStudent(false);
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
      onCloseModalDetail() {
        this.formUploadStudent = {
          file: null,
          curriculum_id: null,
        };
        this.searchStudent = "";
      },

  }
}
</script>

<style lang="css">

</style>