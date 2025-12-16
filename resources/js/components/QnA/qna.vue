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
          <div class="col-sm-2">
            <label for="inputKeyword">Keyword</label>
            <input
              class="form-control"
              v-model="searchData.keyword"
              type="text"
              name="inputKeyword"
              id="inputKeyword"
            />
          </div>
          <div class="col-sm-2">
            <label for="inputCategory">Danh mục</label>
            <select
              name="inputCategory"
              id="inputCategory"
              class="form-control"
              v-model="searchData.category_key"
            >
              <option :value="null" selected>Tất cả</option>
              <option
                v-for="category in listCategory"
                :key="category.id"
                :value="category.key"
              >
                {{ category.name }}
              </option>
            </select>
          </div>

          <div class="col-sm-2">
            <label for="inputStatus">Trạng thái</label>
            <select
              name="inputStatus"
              id="inputStatus"
              class="form-control"
              v-model="searchData.status"
            >
              <option :value="null" >Tất cả</option>
              <option :value="0" >Ẩn</option>
              <option :value="1" >Hiện</option>
            </select>
          </div>
          <div class="col-sm-2">
            <label for="inputNumberPerPage">Số bản ghi mỗi trang</label>
            <input
              class="form-control"
              v-model="searchData.number_per_page"
              type="text"
              name="inputNumberPerPage"
              id="inputNumberPerPage"
            />
          </div>
          <div class="col-sm-2">
            <label for="inputUserlogin">Mã nhân viên</label>
            <input
              class="form-control"
              v-model="searchData.user_login"
              type="text"
              name="inputUserlogin"
              id="inputUserlogin"
            />
          </div>
          <div class="col-sm-2">
            <label for="btnSearch">Tìm kiếm</label>
            <button
              @click="onclickSearch()"
              id="btnSearch"
              name="btnSearch"
              class="w-100 btn btn-info"
            >
              Tìm kiếm
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-sm-12">
        <button
          @click="onclickCreateQnA()"
          id="btnCreate"
          name="btnCreate"
          class="w-100 btn btn-success"
        >
          Tạo mới QnA
        </button>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
            <table class="table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Câu hỏi</th>
                  <th style="max-width: 400px">Trả lời</th>
                  <th>Danh mục</th>
                  <th>Người tạo</th>
                  <th>Người sửa cuối</th>
                  <th>Trạng thái</th>
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="qna in listQnA" :key="qna.id">
                  <td>{{ qna.id }}</td>
                  <td>{{ qna.question }}</td>
                  <td style="max-width: 400px">
                    <div v-if="qna.answer.includes('<p')">
                      <a href="#" @click="onclickViewQnA(qna)">Xem</a>
                    </div>
                    <div v-else id="truncateLongTexts">
                      {{ qna.answer }}
                    </div>
                  </td>
                  <td>{{ qna.category_name }}</td>
                  <td>{{ qna.created_by }}</td>
                  <td>{{ qna.last_modifier }}</td>
                  <td>
                    <p v-if="qna.is_display == 1">✅</p>
                    <p v-else>❌</p>
                  </td>

                  <td style="width: 100px">
                    <div
                      class="btn-group"
                      role="group"
                      aria-label="Basic example"
                    >
                      <button
                        class="btn btn-warning"
                        @click="onclickEditQnA(qna)"
                      >
                        Sửa
                      </button>
                      <button
                        @click="onclickDeleteQnA(qna)"
                        class="btn btn-danger"
                      >
                        Xóa
                      </button>
                    </div>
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

    <!-- Modal xem câu trả lời -->
    <div
      class="modal fade"
      id="modalViewAnswer"
      tabindex="-1"
      role="dialog"
      aria-labelledby="modalViewAnswerLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5>
              {{ cur_qna.question }}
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
            <div v-html="cur_qna.answer" class="content ql-editor"></div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              data-dismiss="modal"
            >
              Đóng
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal tạo sửa câu hỏi -->
    <div
      class="modal fade"
      id="QnAModal"
      tabindex="-1"
      role="dialog"
      aria-labelledby="QnAModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5>
              <span v-if="cur_qna.id == null">Tạo câu hỏi</span>
              <span v-else>Sửa câu hỏi</span>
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
              <div class="col-sm-12">
                <label for="inputCategory">Danh mục</label>
                <select
                  name="inputCategory"
                  id="inputCategory"
                  class="form-control"
                  v-model="cur_qna.category_key"
                >
                  <option :value="null" disabled>Chọn danh mục</option>
                  <option
                    v-for="category in listCategory"
                    :key="category.id"
                    :value="category.key"
                  >
                    {{ category.name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="row mt-2">
              <div class="col-sm-12">
                <label for="inputQuestion">Câu hỏi</label>
                <textarea
                  class="form-control"
                  v-model="cur_qna.question"
                  type="text"
                  name="inputQuestion"
                  id="inputQuestion"
                >
                </textarea>
              </div>
            </div>

            <div class="row mt-2">
              <div class="col-sm-12">
                <label for="inputStatus">Trạng thái</label>
                <select
                  name="inputStatus"
                  id="inputStatus"
                  class="form-control"
                  v-model="cur_qna.is_display"
                >
                  <option :value="0" selected>Ẩn</option>
                  <option :value="1">Hiện</option>
                </select>
              </div>
            </div>

            <div class="card mt-3">
              <div class="card-body">
                <div class="card-title">Trả lời</div>
                <editor
                  :key="editor_key"
                  :fileDir="FILE_DIR"
                  :s3Storage="S3_STORAGE"
                  v-model="cur_qna.answer"
                >
                </editor>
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
                cur_qna.id == null ? onSubmitCreateQnA() : onSubmitEditQnA()
              "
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
const FILE_DIR = "cam-nang-sinh-vien";
const S3_STORAGE = true;
import Editor from "../custom-editor";
import Pagination from "../paginate";
// Import component
import Loading from "vue-loading-overlay";
// Import stylesheet
import "vue-loading-overlay/dist/vue-loading.css";
export default {
  components: {
    pagination: Pagination,
    Loading,
    Editor,
  },
  name: "QnA",
  data() {
    return {
      editor_key: 0,
      FILE_DIR: FILE_DIR,
      S3_STORAGE: S3_STORAGE,
      pagination: {
        path: "",
        total: 0,
        current_page: 0,
        per_page: 0,
        total_page: 0,
      },
      is_loading: false,
      searchData: {
        keyword: null,
        category_key: null,
        status: null,
        user_login: "",
        page: 1,
        number_per_page: 8,
      },
      listCategory: [],
      listQnA: [],
      cur_qna: {
        id: null,
        question: "",
        answer: "",
        category_key: null,
        created_by: "",
        last_modifier: "",
        is_display: 1,
      },
    };
  },
  created() {
    this.getListCategory();
    this.getQnA();
  },
  computed: {
    is_change_qna() {
      return this.cur_qna.answer;
    },
  },
  watch: {
    is_change_qna: {
      handler: function (newVal, oldVal) {
        console.log(newVal);
      },
      deep: true,
    },
  },
  methods: {
    onclickViewQnA(qna) {
      this.cur_qna = qna;
      $("#modalViewAnswer").modal("show");
    },
    onclickEditQnA(qna) {
      this.editor_key++;
      this.cur_qna = qna;
      $("#QnAModal").modal("show");
    },
    onclickDeleteQnA(qna) {
      this.cur_qna = qna;
      if (confirm("Bạn có chắc chắn muốn xóa câu hỏi này?")) {
        this.deleteQnA(qna.id);
      }
    },
    deleteQnA(id) {
      axios.delete(`/api/v1/QnA/deleteQnA/${id}`).then((res) => {
        this.getQnA();
        alert("Xóa thành công");
      });
    },

    onclickCreateQnA() {
      this.editor_key++;
      this.cur_qna = {
        id: null,
        question: "",
        answer: "",
        category_key: null,
        is_display: 1,
      };
      $("#QnAModal").modal("show");
    },
    onclickSearch() {
      this.searchData.page = 1;
      this.getQnA();
    },
    onPageChange(page) {
      this.searchData.page = page;
      this.getQnA();
      this.pagination.pagination = page;
    },
    getListCategory() {
      this.is_loading = true;
      axios
        .get("/api/v1/QnA/getCategory")
        .then((res) => {
          this.listCategory = res.data;
          console.log(this.listCategory);
          this.is_loading = false;
        })
        .catch((err) => {
          console.log(err);
          this.is_loading = false;
        });
    },
    getQnA() {
      this.is_loading = true;
      axios
        .get("/api/v1/QnA/getQnA", { params: this.searchData })
        .then((res) => {
          // this.listCategory = res.data;
          console.log(res.data);
          this.listQnA = res.data;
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
        });
    },
    validateData() {
      if (this.cur_qna.question.length < 10) {
        alert("Câu hỏi phải có ít nhất 10 ký tự");
        return 0;
      }
      if (this.cur_qna.answer.length < 1) {
        alert("Trả lời phải có ít nhất 1 ký tự");
        return 0;
      }
      if (this.cur_qna.category_key == null) {
        alert("Bạn chưa chọn danh mục");
        return 0;
      }
    },
    onSubmitCreateQnA() {
      if (this.validateData() == 1) return;
      this.createQnA();
    },
    onSubmitEditQnA() {
      if (this.validateData() == 1) return;
      this.editQnA();
    },
    createQnA() {
      this.is_loading = true;
      axios
        .post("/api/v1/QnA/createQnA", this.cur_qna)
        .then((res) => {
          this.getQnA();
          this.is_loading = false;
          $("#QnAModal").modal("hide");
          alert("Thêm mới thành công");
        })
        .catch((err) => {
          this.is_loading = false;
          console.log(err);
        });
    },
    editQnA() {
      this.is_loading = true;
      axios
        .put("/api/v1/QnA/editQnA/" + this.cur_qna.id, this.cur_qna)
        .then((res) => {
          this.getQnA();
          this.is_loading = false;
          $("#QnAModal").modal("hide");
          alert("Sửa thành công");
        })
        .catch((err) => {
          this.is_loading = false;
          console.log(err);
        });
    },
  },
};
</script>

<style scoped>
#truncateLongTexts {
  width: 370px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
</style>

