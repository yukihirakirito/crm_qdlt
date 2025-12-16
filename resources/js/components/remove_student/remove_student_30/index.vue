<template>
<div class="w-100">
  <loading :active.sync="is_loading" :can-cancel="false" :is-full-page="true">
  </loading>
  <div class="card-body">
    <div class="w-100">
      <div class="row">
        <div class="col-sm-4">
          <b-form-file v-model="file_import" @change="handleFileUpload( $event )" placeholder="Choose a file or drop it here..." drop-placeholder="Drop file here..." accept=".xlsx">
          </b-form-file>
          <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<a href="/example/import/import_removed_student_30_example.xlsx" class="kt-link kt-font-danger"><small>Nhấn vào đây để tải xuống file mẫu</small></a>
        </div>
        <div class="col-sm-1">
          <button type="button" class="btn btn-primary" @click="submitFileImport()">Import file</button>
        </div>
        <div class="col-sm-4">
            <b-input-group prepend="Mã sinh viên">
            <b-form-input v-model="searchData.user_code" @keyup.enter="onclickSearch()"></b-form-input>
            <b-input-group-append>
            <b-button @click="onclickSearch()" variant="info">Tìm kiếm</b-button>
            </b-input-group-append>
        </b-input-group>
        </div>
        <div class="col-sm-1">
        </div>
        <div class="col-sm-2">
          <button @click="onclickRemoveAll()" id="btnSearch" name="btnSearch" class="w-100 btn btn-info">
            Rút lớp
          </button>
        </div>
      </div>

    </div>
  </div>

  <div class="card mt-3">
    <div class="card-body">
      <div class="row">
        <div class="col-sm-12">
          <table class="table">
            <thead>
              <tr class="table-primary">
                <th>ID</th>
                <th>Mã số sinh viên</th>
                <th>Tên lớp</th>
                <th>Mã môn</th>
                <th>Người tạo</th>
                <th style="width: 250px;"></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(studentRemove_30, index) in listStudentRemove_30" :key="index">
                <td>
                  {{ studentRemove_30.id }}
                </td>
                <td>
                  {{ studentRemove_30.user_code }}
                </td>
                <td>
                  {{ studentRemove_30.group_name }}
                </td>
                <td>
                  {{ studentRemove_30.subject_code }}
                </td>
                <td>
                  {{ studentRemove_30.created_by }}
                </td>
                <td class="text-center">
                  <button @click="onclickRemoveOneStudent(studentRemove_30)" id="btnSearch" name="btnSearch" class="w-90 btn btn-info">
                    Xóa ra khỏi danh sách
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="row">
        <div class="col-sm-12">
          <pagination :total-pages="pagination.total_page" :total="pagination.total" :per-page="pagination.per_page" :current-page="pagination.current_page" @pagechanged="onPageChange" />
        </div>
      </div>
    </div>
  </div>

</div>
</template>

<script>
import Pagination from "../../paginate";
// Import component
import Loading from "vue-loading-overlay";
// Import stylesheet
import "vue-loading-overlay/dist/vue-loading.css";
export default {
  components: {
    pagination: Pagination,
    Loading,
  },
  data() {
    return {
      pagination: {
        path: "",
        total: 0,
        current_page: 0,
        per_page: 0,
        total_page: 0,
      },
      searchData: {
        user_code: "",
        page: 1,
      },
      listStudentRemove_30: [],
      is_loading: false,
      file_import: null
    };
  },
  created() {
    /**
     * get list StudentRemove_30 initialization
     */
    this.getListStudentRemove_30();
  },
  methods: {
    /**
     * get list StudentRemove_30
     */
    getListStudentRemove_30() {
      this.is_loading = true;
      axios
        .get("/api/v1/remove_student/getListStudentRemove_30", {
          params: this.searchData
        })
        .then((res) => {
          this.listStudentRemove_30 = res.data;
          let url_from = new URL(res.first_page_url);
          let url_to = new URL(res.last_page_url);
          var total_page =
            parseInt(url_to.searchParams.get("page")) -
            parseInt(url_from.searchParams.get("page")) +
            1;
          this.pagination = {
            path: res.path,
            total: res.total,
            current_page: res.current_page,
            per_page: parseInt(res.per_page),
            total_page: total_page,
          };
          this.is_loading = false;
        })
        .catch((err) => {
          this.is_loading = false;
          this.listStudentRemove_30 = [];
          alert("Thất bại! Có lỗi xảy ra!");
        });
    },
    onPageChange(page) {
      this.searchData.page = page;
      this.is_loading = true;
      this.getListStudentRemove_30();
      this.pagination.pagination = page;
    },
      /**
     * handle sự kiện click vào nút tìm kiếm
     */
     onclickSearch() {
      this.is_loading = true;
      this.searchData.page = 1;
      this.getListStudentRemove_30();
    },
    handleFileUpload(event) {
      this.files = event.target.files;
    },
    /**
     * api tạo danh sách sinh viên rút lớp 30%
     */
    submitFileImport() {
      if (this.file_import == null) {
        alert("Bạn chưa chọn file");
        return;
      }
      let formData = new FormData();
      formData.append('file', this.file_import);
      this.is_loading = true;
      axios
        .post("/api/v1/remove_student/createListStudentRemove_30", formData, {
          headers: {
            'Content-Type': 'multipart/form-data'
          }
        })
        .then((res) => {
          this.getListStudentRemove_30();
          this.is_loading = false;
          alert(res.message);
        })
        .catch((err) => {
          this.is_loading = false;
          alert("Thất bại! Có lỗi xảy ra!");
        });
    },
    /**
     * handle sự kiện click vào nút xóa 1 sinh viên ra khỏi lớp 30 %
     */
    onclickRemoveOneStudent(studentRemove_30) {
      if (confirm("Bạn có chắc chắn muốn xóa sinh viên này khỏi danh sách?")) {
        this.deleteStudent_30(studentRemove_30);
      }
    },

    /**
     * handle sự kiện click vào nút xóa toàn bộ sinh viên ra khỏi lớp 30 %
     */
    onclickRemoveAll() {
      if (confirm("Bạn có chắc chắn muốn rút lớp?")) {
        this.deleteListStudent_30();
      }
    },

    /**
     * api xóa 1 sinh viên ra khỏi lớp 30 %
     */
    deleteStudent_30(studentRemove_30) {
      this.is_loading = true;
      axios.delete('/api/v1/remove_student/deleteStudentRemove_30/', {
          params: studentRemove_30
        })
        .then((res) => {
          this.getListStudentRemove_30();
          this.is_loading = false;
          alert(res.message);
        })
        .catch((err) => {
          this.is_loading = false;
          alert("Thất bại! Có lỗi xảy ra!");
        });
    },

    /**
     * api xóa toàn bộ sinh viên ra khỏi lớp 30 %
     */
    deleteListStudent_30() {
      this.is_loading = true;
      axios.delete(`/api/v1/remove_student/deleteListStudentRemove_30/`)
        .then((res) => {
          this.getListStudentRemove_30();
          this.is_loading = false;
          alert(res.message);
        })
        .catch((err) => {
          this.is_loading = false;
          alert("Thất bại! Có lỗi xảy ra!");
        });
    },
  },
};
</script>

<style scoped>
</style>
