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
          <div class="col-sm-3">
            <label for="keyword">Tìm kiếm danh mục</label>
            <input
              v-model="searchData.keyword"
              type="text"
              name="keyword"
              id="keyword"
              class="form-control"
              placeholder="Tìm kiếm"
            />
          </div>
          <div class="col-sm-3">
            <!-- <label for="category">Thêm mới danh mục</label> -->
            <button
              type="button"
              class="btn btn-success w-100"
              style="margin-top: 28px;"
              data-bs-toggle="modal"
              data-bs-target="#managerCategory"
              @click="onSearch()"
            >
              Tìm kiếm
            </button>
          </div>
          <div class="col-sm-3">
            <!-- <label for="category">Thêm mới danh mục</label> -->
            <button
              type="button"
              class="btn btn-primary w-100"
              style="margin-top: 28px;"
              data-bs-toggle="modal"
              data-bs-target="#managerCategory"
              @click="onclickAddCategory()"
            >
              Thêm danh mục
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="card w-100">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
            <table class="table">
              <thead>
                <tr>
                  <th scope="col">STT</th>
                  <th scope="col">Khoá Chính</th>
                  <th scope="col">Tên</th>
                  <th scope="col">Hành Động</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="category in categories" :key="category.id">
                  <td>{{ category.id }}</td>
                  <td>{{ category.key }}</td>
                  <td>{{ category.name }}</td>
                  <td>
                    <button
                      type="button"
                      @click="onclickUpdateCategory(category)"
                      class="btn btn-success"
                    >
                      Sửa
                    </button>
                    <button
                      type="button"
                      @click="onclickDeleteCategory(category.id)"
                      class="btn btn-danger"
                    >
                      Xoá
                    </button>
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
            <h5 class="modal-title">
              {{ isEditModal ? "Chỉnh sửa danh mục" : "Thêm danh mục mới" }}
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
            <div class="d-flex bd-hightlight mb-3">
              <div class="p-2 w-100 bd-highlight">
                <div class="input-group mb-3">
                  <span class="input-group-text">Khoá Chính</span>
                  <input
                    type="text"
                    class="form-control"
                    v-model="CategoryKey"
                  />
                </div>
                <div class="input-group mb-3">
                  <span class="input-group-text">Tên</span>
                  <input
                    @change="removeAccents(CategoryName)"
                    type="text"
                    class="form-control"
                    v-model="CategoryName"
                  />
                </div>
              </div>
            </div>
            <div class="">
              <button
                type="button"
                v-if="CategoryID == 0"
                @click="createCategory()"
                class="btn btn-primary"
              >
                Thêm mới
              </button>
              <button
                type="button"
                v-if="CategoryID != 0"
                @click="editCategory()"
                class="btn btn-primary"
              >
                Sửa
              </button>
            </div>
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
      is_loading: false,
      pagination: {
        path: "",
        total: 0,
        current_page: 0,
        per_page: 0,
        total_page: 0,
      },
      categories: [],
      qnas: [],
      searchData: {
        keyword: "",
        page: 1,
        number_per_page: 10,
      },
      CategoryID: 0,
      CategoryName: "",
      CategoryKey: "",
      modalTitle: "",
      isEditModal: false,
    };
  },
  created() {
    /**
     * Lấy danh sách danh mục ngay lúc khởi tạo
     */
    this.getCategory();
  },
  methods: {
    onSearch() {
      this.searchData.page = 1;
      this.getCategory();
    },
    onPageChange(page) {
      this.searchData.page = page;
      this.getCategory();
      this.pagination.pagination = page;
    },
    /**
     * chuyển chữ có dấu thành không dấu cho CategoryKey
     * @param {string} str
     */
    removeAccents(str) {
      if (!this.isEditModal) {
        this.CategoryKey = str
          .normalize("NFD")
          .replace(/[\u0300-\u036f]/g, "")
          .replace(/đ/g, "d")
          .replace(/Đ/g, "D")
          .replace(/\s+/g, "-");
      }
    },
    /**
     * handle sự kiện click vào nút thêm danh mục
     */
    onclickAddCategory() {
      this.isEditModal = false;
      (this.CategoryID = 0), (this.CategoryKey = ""), (this.CategoryName = "");
      $("#QnAModal").modal("show");
    },
    /**
     * api tạo danh mục
     */
    createCategory() {
      this.is_loading = true;
      axios
        .post("/api/v1/QnA/createCategory", {
          key: this.CategoryKey,
          name: this.CategoryName,
        })
        .then((response) => {
          // Get lại danh sách danh mục
          this.getCategory();
          alert("Tạo mới danh mục thành công!!!");
          this.is_loading = false;
        });
    },
    /**
     * handle sự kiện click vào nút chỉnh sửa danh mục
     * @param {object} category {id, key, name}
     */
    onclickUpdateCategory(category) {
      this.isEditModal = true;
      (this.CategoryID = category.id),
        (this.CategoryKey = category.key),
        (this.CategoryName = category.name);
      $("#QnAModal").modal("show");
    },
    /**
     * api chỉnh sửa danh mục
     */
    editCategory() {
      this.is_loading = true;
      let id = this.CategoryID;
      axios
        .put("/api/v1/QnA/editCategory/" + id, {
          key: this.CategoryKey,
          name: this.CategoryName,
        })
        .then((response) => {
          // Get lại danh sách danh mục
          this.getCategory();
          alert("Cập nhập danh mục thành công !!!");
          this.is_loading = false;
        });
    },
    /**
     * handle sự kiện click vào nút xóa danh mục
     * @param {number} id
     */
    onclickDeleteCategory(id) {
      if (!confirm("Bạn có chắc chắn muốn xoá danh mục có id: " + id)) {
        return;
      }
      this.is_loading = true;
      axios.delete("/api/v1/QnA/deleteCategory/" + id).then((response) => {
        if (response.status == 0) {
          alert(response.message);
        }
        // Get lại danh sách danh mục
        this.getCategory();
        alert("Xoá thành công !!!");
        this.is_loading = false;
      });
    },
    /**
     * api lấy danh sách danh mục
     */
    getCategory() {
      this.is_loading = true;
      axios
        .get("/api/v1/QnA/getCategory", { params: this.searchData })
        .then((res) => {
          this.categories = res.data;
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
        });
    },
  },
};
</script>
