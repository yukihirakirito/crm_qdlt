<template>
    <div class="w-100">
      <loading
        :active.sync="is_loading"
        :can-cancel="false"
        :is-full-page="true"
      ></loading>

      <div class="card w-100">
        <div class="card-body">
          <div class="row">
            <div class="col-md-12">
              <!-- Table -->
              <table class="mt-3 table table-striped table-hover table-bordered">
                <thead>
                  <tr class="table-primary">
                    <th class="text-center">#STT</th>
                    <th class="text-center">Khoá nhập học</th>
                    <th class="text-center">Học kỳ</th>
                    <th class="text-center">Người tạo</th>
                    <th class="text-center">Thời gian tạo</th>
                    <th class="text-center">Tổng số sinh viên</th>
                    <th class="text-center">Hành động</th>
                  </tr>
                </thead>
                <tbody>
                    <tr class="text-center">
                        <button class="btn btn-success my-2 pr-1 mx-2" @click="onclickEditGradeCreated()">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </tr>
                    <tr v-for="(item, index) in khoa_nhap_hoc" :key="index">
                        <td class="text-center">
                            {{ item.ordering }}
                        </td>
                        <td class="text-center">
                            {{ item.khoa }}
                        </td>
                        <td class="text-center">
                            {{ item.term_name }}
                        </td>
                        <td class="text-center">
                            {{ item.created_by }}
                        </td>
                        <td class="text-center">
                            {{ formatDate(item.created_at) }}
                        </td>
                        <td class="text-center">
                            {{ item.total_students }}
                        </td>
                        <td class="text-center">
                            <button class="btn btn-danger pr-1 mx-2" @click="deleteGradeCreated(item.id)">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal tạo sửa phòng -->
      <div class="modal fade" id="gradeCreatedModal" tabindex="-1" role="dialog" aria-labelledby="gradeCreatedModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5>
                {{ selected_item.id == null ? "Tạo khoá nhập học" : "Sửa khoá nhập học" }}
              </h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-sm-12">
                  <div class="form-group">
                    <label for="inputSlotEnd">Khoá nhập học</label>
                    <input type="text" class="form-control" v-model="selected_item.khoa" maxlength="50" placeholder="Nhập khóa nhập học (VD: 2024-2025, K19CNTT...)">
                    <small class="text-muted">{{ selected_item.khoa ? selected_item.khoa.length : 0 }}/50 ký tự</small>
                  </div>
                </div>
                <div class="col-sm-12">
                  <div class="form-group">
                    <label for="inputSlotEnd">Học kỳ</label>
                    <select class="form-control" v-model="selected_item.hoc_ky">
                      <option :value="null">Chọn học kỳ</option>
                      <option v-for="item in term" :key="item.id" :value="item.id">
                        {{ item.term_name }}
                      </option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">
                Đóng
              </button>
              <button
                type="button" class="btn btn-primary"
                @click="selected_item.id == null ? onSubmitCreateGradeCreated() : onSubmitEditGradeCreated()"
              >
                Lưu
              </button>
            </div>
          </div>
        </div>
      </div>

    </div>
  </template>

  <script>
  // Import component
  import Loading from "vue-loading-overlay";
  // Import stylesheet
  import "vue-loading-overlay/dist/vue-loading.css";
  export default {
    components: {
      Loading,
    },
    data() {
      return {
        is_loading: false,
        khoa_nhap_hoc: [],
        selected_item: {
          id: null,
          khoa: "",
          hoc_ky: null,
        },
        privileged : false,
        term: [],
      }
    },
    created() {
      this.checkUserPermission();
      this.getTerm();
      this.getListGradeCreated();
    },
    methods: {
      async checkUserPermission(){
        const res = await axios.get("/api/v1/other_manage/checkUserPermission", {params: {role_id : 1}});
        this.privileged = res;
      },
      getTerm() {
        axios.get("/api/v1/terms")
        .then((res) => {
          this.term = res.data;
        })
        .catch((err) => {
          this.term = [];
          alert("Thất bại! Có lỗi xảy ra!");
        });
      },
      /**
       * get list grade created
       */
      getListGradeCreated() {
        axios.get("/api/v1/other_manage/khoa_nhap_hoc/list")
        .then((res) => {
          this.khoa_nhap_hoc = res.data;
          this.isLoading = false;
        })
        .catch((err) => {
          this.khoa_nhap_hoc = [];
          alert("Thất bại! Có lỗi xảy ra!");
        });
      },
      /**
       * api sửa ca học
       */
      editGradeCreated() {
        this.is_loading = true;
        axios
          .put("/api/v1/other_manage/khoa_nhap_hoc/edit/" + this.selected_item.id, this.selected_item)
          .then((res) => {
            this.getListGradeCreated();
            this.is_loading = false;
            $("#gradeCreatedModal").modal("hide");
            alert("Sửa thành công");
          })
          .catch((err) => {
            this.is_loading = false;
            alert(err.message);
            console.log(err);
          });
      },
      /**
       * api tạo ca học
       */
       createGradeCreated() {
        this.is_loading = true;
        axios
          .post("/api/v1/other_manage/khoa_nhap_hoc/create", this.selected_item)
          .then((res) => {
            this.is_loading = false;
            $("#gradeCreatedModal").modal("hide");
            alert("Tạo khoá nhập học thành công!");
            this.getListGradeCreated();
          })
          .catch((err) => {
            this.is_loading = false;
            alert(err.message);
            console.log(err);
          });
      },
      /**
       * api xóa ca học
       */
      deleteGradeCreated(id) {
        if (!confirm("Bạn có chắc chắn muốn xóa khoá nhâp học này không?")) return;
        this.is_loading = true;
        axios
          .post("/api/v1/other_manage/khoa_nhap_hoc/delete", {id: id})
          .then((res) => {
            this.is_loading = false;
            alert("Xóa khoá nhập học thành công");
            this.getListGradeCreated();
          })
          .catch((err) => {
            this.is_loading = false;
            alert(err.message);
            console.log(err);
          });
      },
      onclickEditGradeCreated() {
        this.selected_item = {
          id: null,
          khoa: "",
          hoc_ky: "",
        };
        $("#gradeCreatedModal").modal("show");
      },
      validateData() {
        if (this.selected_item.khoa == null || this.selected_item.khoa == "") {
          alert("Khoá nhập học không được để trống");
          return 0;
        }
        if (this.selected_item.hoc_ky == null || this.selected_item.hoc_ky == "") {
          alert("Học kỳ không được để trống");
          return 0;
        }
      },
      onSubmitCreateGradeCreated() {
        if (this.validateData() == 0) return;
        this.createGradeCreated();
      },
      formatDate(date) {
        return moment(date).format("DD-MM-YYYY");
      },
    },
  }
  </script>

  <style scoped>

  </style>
