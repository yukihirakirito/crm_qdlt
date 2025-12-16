<template>
  <div class="w-100">
    <loading :active.sync="is_loading" :can-cancel="false" :is-full-page="true">
    </loading>
    <div class="card w-100">
      <div class="card-body">
        <div class="row d-flex align-items-end">
          <div class="col-sm-3">
            <label for="inputTermName">Chọn học kỳ</label>
            <select class="form-select form-control" v-model="searchData.id" @change="onclickSearch()">
              <option :value="null">Not Selected</option>
                <option 
                :value="term.id"
                v-for="term in allTerm"
              >
                <span>{{ term.term_name}}</span>
              </option>
            </select>
          </div>
          <div class="col-sm-3">
            <label for="inputStartDay">Ngày bắt đầu</label>
            <input
              class="form-control"
              type="date"
              name="inputStartDay"
              id="inputStartDay"
              v-model="searchData.startday"
            />
          </div>
          <div class="col-sm-3">
            <label for="inputEndDay">Ngày kết thúc</label>
            <input
              class="form-control"
              type="date"
              name="inputEndDay"
              id="inputEndDay"
              v-model="searchData.endday"
            />
          </div>
          <div class="col-sm-3">
            <label for="btnSearch"> </label>
            <button
              data-toggle="modal" data-target="#createTermModalTitle"
              class="w-100 btn btn-success"
            >
              Tạo kỳ
            </button>
          </div>
          <div class="col-sm-3">
            <label for="btnSearch"> </label>
            <button
              class="w-100 btn btn-warning"
              data-toggle="modal" data-target="#editTermModal"
            >
              Sửa kỳ
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
            <table class="table table-striped table-bordered">
              <thead>
                <tr class="table-primary">
                  <th>#</th>
                  <th>Năm học</th>
                  <th>Tên học kỳ</th>
                  <th>Ngày bắt đầu</th>
                  <th>Ngày kết thúc</th>
                  <th style="width: 400px">Giai đoạn</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(term, index) in listTerm" :key="index">
                  <td> {{ index + 1 }} </td>
                  <td> {{ term.year }} </td>
                  <td> {{ term.term_name }} </td>
                  <td> {{ term.startday }} </td>
                  <td> {{ term.endday }} </td>
                  <td>
                    <div v-for="(block, index) in term.block" :key="index" class="d-flex bd-highlight align-items-end mb-2">
                      <div class="p-2 bd-highlight border-right"> {{ block.block_name }} </div>
                      <div class="p-2 bd-highlight border-right"> {{ block.start_day }} </div>
                      <div class="p-2 bd-highlight"> {{ block.end_day }} </div>
                      <div class="ml-auto p-2 bd-highlight">
                        <button
                          class="btn btn-warning pr-1"
                          @click="onclickEditBlock(block)"
                        >
                          <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                        <button
                          class="btn btn-danger pr-1"
                          @click="onclickDeleteBlock(block)"
                        >
                          <i class="fa-solid fa-trash-can"></i>
                        </button>
                      </div>
                    </div>
                    <tr>
                      <button
                        class="btn btn-success pr-1"
                        @click="onclickAddBlock(term)"
                      >
                        <i class="fa-solid fa-plus"></i>
                      </button>
                    </tr>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="row">
          <div class="col-sm-12">
            <pagination
              :total-pages="pagination.total_page"
              :total="pagination.total"
              :per-page="pagination.per_page"
              :current-page="pagination.current_page"
              @pagechanged="onPageChange"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal tạo sửa học kỳ -->
    <div
      class="modal fade"
      id="BlockModal"
      tabindex="-1"
      role="dialog"
      aria-labelledby="BlockModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5>
              {{ cur_block.id == null ? "Tạo học phần" : "Sửa học phần" }}
            </h5>
            <button
              type="button"
              class="close"
              data-dismiss="modal"
              aria-label="Close"
            >
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-sm-4">
                <div class="form-group">
                  <label for="inputNameBlock">Tạo học phần</label>
                  <input
                    type="text"
                    class="form-control"
                    id="inputNameBlock"
                    placeholder="Học phần"
                    v-model="cur_block.block_name"
                  />
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label for="inputStartDay">Ngày bắt đầu</label>
                  <input
                    type="date"
                    class="form-control"
                    id="inputStartDay"
                    v-model="cur_block.start_day"
                  />
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label for="inputEndDay">Ngày kết thúc</label>
                  <input
                    type="date"
                    class="form-control"
                    id="inputEndDay"
                    v-model="cur_block.end_day"
                  />
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              data-dismiss="modal"
            >
              Đóng
            </button>
            <button
              type="button"
              class="btn btn-primary"
              @click="
                cur_block.id == null
                  ? onSubmitCreateBlock()
                  : onSubmitEditBlock()
              "
            >
              Lưu
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- Create Modal -->
    <div class="modal fade" id="createTermModalTitle" tabindex="-1" role="dialog" aria-labelledby="createTermModalTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Tạo mới học kỳ</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="inputNameTerm">Năm học</label>
              <input
                type="text"
                class="form-control"
                id="inputNameTerm"
                placeholder="Năm học (VD: 2024-2025)"
                v-model="createTerm.data_create.year"
              />
            </div>
            <div class="form-group">
              <label for="inputNameTerm">Tên Kỳ</label>
              <input
                type="text"
                class="form-control"
                id="inputNameTerm"
                placeholder="Tên Kỳ (VD: Kỳ 1 (2024-2025))"
                v-model="createTerm.data_create.term_name"
              />
              <div class="text-muted mt-1"><i class="text-danger">(*)</i> Tên kỳ = Kỳ + Số thứ tự + Năm học</div>
            </div>
            <!-- <div class="form-group">
              <label for="inputEndDay">Ngày bắt đầu</label>
              <input
                type="date"
                class="form-control"
                v-model="createTerm.data_create.start_day"
              />
            </div> -->
            <div class="form-group">
              <label for="inputEndDay">Ngày kết thúc</label>
              <input
                type="date"
                class="form-control"
                v-model="createTerm.data_create.end_day"
              />
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
            <button type="button" class="btn btn-primary" @click="onSubmitCreateTerm()">Lưu</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Edit Modal -->
    <div class="modal fade" id="editTermModal" tabindex="-1" role="dialog" aria-labelledby="editTermModalTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Cập nhật kỳ học</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-12">
                <div class="form-group">
                  <label for="old_code_stu_branch" class="">Chọn kỳ cần chỉnh sửa</label>
                  <select class="form-select form-control" v-model="editData.id" @change="editTerm()">
                      <option :value="null">Not Selected</option>
                        <option 
                        :value="term.id"
                        v-for="term in allTerm"
                      >
                        <span>{{ term.term_name}}</span>
                      </option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="term_name">Tên kỳ</label>
                  <input type="text" class="form-control" id="term_name" placeholder="" v-model="editData.term_name" :disabled="!editData.term_name">
                </div>
                <div class="form-group">
                  <label for="end_date">Ngày kết thúc</label>
                  <input type="date" class="form-control" id="end_date" placeholder="" v-model="editData.end_day" :disabled="!editData.term_name">
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
            <button type="button" class="btn btn-primary" @click="saveTermChange()">Lưu</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Pagination from "../paginate";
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
        id: null,
        term_name: "",
        startday: "",
        endday: "",
        page: 1,
      },
      createTerm: {
        show: false,
        data_create: {
          id: null,
          term_name: "",
          // start_day: "",
          end_day: "",
          year: "",
        }
      },
      listTerm: [],
      allTerm: [],
      is_loading: false,
      cur_term: {
        id: null,
        term_name: "",
        startday: "",
        endday: "",
        block: {
          term_id: "",
          block_name: "",
          start_day: "",
          end_day: "",
        },
      },
      cur_block: {
        id: null,
        term_id: "",
        block_name: "",
        start_day: "",
        end_day: "",
      },
      privileged: false,
      editData : {
        id : null,
        term_name: "",
        end_day: "",
      }
    };
  },
  created() {
    /**
     * get list data term initialization
     */
    this.checkUserPermission();
    this.getListTerm();
    this.getAllTerm();
  },
  methods: {
    async checkUserPermission(){
      const res = await axios.get("/api/v1/other_manage/checkUserPermission", {params: {role_id : 1}});
      this.privileged = res;
    },
    getAllTerm() {
      axios
        .get("/api/v1/terms")
        .then((res) => {
          this.allTerm = res.data;
        })
        .catch((err) => {
          console.log(err);
          this.allTerm = [];
          alert("Thất bại! Có lỗi xảy ra!");
        });
    },
    /**
     * get list term
     */
    getListTerm() {
      axios
        .get("/api/v1/other_manage/getListTerm", { params: this.searchData })
        .then((res) => {
          this.listTerm = res.data;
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
          console.log(err);
          this.listTerm = [];
          alert("Thất bại! Có lỗi xảy ra!");
        });
    },
    onPageChange(page) {
      this.searchData.page = page;
      this.getListTerm();
      this.pagination.pagination = page;
    },
    /**
     * handle sự kiện click vào nút thêm học kỳ
     */
    onclickAddBlock(term) {
      (this.cur_block = {
        term_id: term.id,
        block_name: "",
        start_day: "",
        end_day: "",
      }),
        $("#BlockModal").modal("show");
    },
    /**
     * handle sự kiện click vào nút sửa học kỳ
     */
    onclickEditBlock(block) {
      this.cur_block = block;
      $("#BlockModal").modal("show");
    },
    /**
     * handle sự kiện click vào nút xóa học kỳ
     */
    onclickDeleteBlock(block) {
      console.log(block);
      this.cur_block = block;
      if (confirm("Bạn có chắc chắn muốn xóa block này?")) {
        this.deleteBlock(block.id);
      }
    },
    /**
     * handle sự kiện click vào nút tìm kiếm
     */
    onclickSearch() {
      this.is_loading = true;
      this.searchData.page = 1;
      this.getListTerm();
    },
    onclickOpenPopUpCreateTerm () {
      this.is_loading = true;
      this.searchData.page = 1;
    },
    async onSubmitCreateTerm() {
      if (this.createTerm.data_create.year == '') {
        alert("Năm học không được bỏ trống");
        return false;
      }
      if (this.createTerm.data_create.term_name == '') {
        alert("Tên kỳ không được bỏ trống");
        return false;
      }
      
      // if (this.createTerm.data_create.start_day == '') {
      //   alert("Ngày bắt đầu không được bỏ trống");
      //   return false;
      // }
      
      if (this.createTerm.data_create.end_day == '') {
        alert("Ngày kết thúc không được bỏ trống");
        return false;
      }

      let _this = this;
      this.is_loading = true;
      let _url = window.location.origin + '/admin/other-manage/term/create';
      await axios.post(_url, {
        year: this.createTerm.data_create.year,
        term_name: this.createTerm.data_create.term_name,
        // start_day: this.createTerm.data_create.start_day,
        end_day: this.createTerm.data_create.end_day
      }, {
          custom_err: false
      })
      .then((response) => {
          alert(response.message);
          this.getListTerm();
          this.is_loading = false;
          this.createTerm.show = false;
      })
      .catch((err) => {
          this.is_loading = false;
          alert(err.message);
      });
    },
    /**
     * api tạo block
     */
    createBlock() {
      this.is_loading = true;
      console.log(this.cur_block);
      axios
        .post("/api/v1/other_manage/createdBlock", this.cur_block)
        .then((res) => {
          this.getListTerm();
          this.is_loading = false;
          $("#BlockModal").modal("hide");
          alert("Thêm mới thành công");
        })
        .catch((err) => {
          this.is_loading = false;
          console.log(err);
        });
    },
    /**
     * api sửa block
     */
    editBlock() {
      this.is_loading = true;
      axios
        .put(
          "/api/v1/other_manage/editBlock/" + this.cur_block.id,
          this.cur_block
        )
        .then((res) => {
          this.getListTerm();
          this.is_loading = false;
          $("#BlockModal").modal("hide");
          alert("Sửa thành công");
        })
        .catch((err) => {
          this.is_loading = false;
          console.log(err);
        });
    },
    /**
     * api xóa block
     */
    deleteBlock(id) {
      axios.delete(`/api/v1/other_manage/deleteBlock/${id}`).then((res) => {
        this.getListTerm();
        alert("Xóa thành công");
      });
    },
    validateData() {
      if (this.cur_block.block_name.length < 2) {
        alert("Tên block phải có ít nhất 2 ký tự");
        return 0;
      }

      if (this.cur_block.start_day == null || this.cur_block.start_day == "") {
        alert("Thời gian bắt đầu không được để trống");
        return 0;
      }

      if (this.cur_block.end_day == null || this.cur_block.end_day == "") {
        alert("Thời gian kết thúc không được để trống");
        return 0;
      }

      if (this.cur_block.start_day >= this.cur_block.end_day) {
        alert("Thời gian bắt đầu không thể lớn hơn thời gian kết thúc");
        return 0;
      }
    },
    onSubmitCreateBlock() {
      if (this.validateData() == 0) {
        return;
      }
      {
        this.createBlock();
      }
    },
    onSubmitEditBlock() {
      if (this.validateData() == 0) {
        return;
      }
      {
        this.editBlock();
      }
    },
    editTerm() {
      if (this.editData.id) {
        let termSelected  = this.listTerm.find(term => term.id == this.editData.id);
        if (termSelected) {
          this.editData.term_name = termSelected.term_name;
          this.editData.end_day = termSelected.endday;
        }
      } else {
        this.editData.id = null;
        this.editData.term_name = "";
        this.editData.end_day = "";
      }
    },
    saveTermChange() {
      this.is_loading = true;
      axios
        .post("/admin/other-manage/save-term-change", this.editData)
        .then((res) => {
          this.getListTerm();
          this.is_loading = false;
          $("#editTermModal").modal("hide");
          alert("Thành công!");
        })
        .catch((err) => {
          this.is_loading = false;
          console.log(err);
        });
    }
  },
};
</script>

