<template>
  <b-container fluid>
    <loading
      :active.sync="is_loading"
      :can-cancel="false"
      :is-full-page="true"
    ></loading>
    <b-card>
      <b-row fluid sm="auto">
        <b-col cols="2">
          <b-form-group
            id="input-group-1"
            label="Keyword"
            label-for="search-keyword"
            class="mt-2"
          >
            <b-form-input
              id="search-keyword"
              v-model="search.keyword"
            ></b-form-input>
          </b-form-group>
        </b-col>
        <b-col cols="2">
          <b-form-group
            id="input-group-1"
            label="Kỳ học"
            label-for="search-term"
            class="mt-2"
          >
            <b-form-select
              id="search-term"
              v-model="search.term_id"
              :options="options.terms"
              size="md"
            ></b-form-select>
          </b-form-group>
        </b-col>
        <b-col cols="2">
          <b-form-group
            id="input-group-1"
            label="Trạng thái"
            label-for="search-status"
            class="mt-2"
          >
            <b-form-select
              id="search-status"
              v-model="search.status"
              :options="options.status"
              size="md"
            ></b-form-select>
          </b-form-group>
        </b-col>
        <b-col cols="2">
          <b-form-group
            id="input-group-1"
            label="_"
            label-for="search-term"
            class="mt-2"
          >
            <b-button
              variant="primary"
              class="w-100"
              @click="onclickSubmitSearch()"
            >
              <i class="fas fa-search"></i>
              Tìm kiếm
            </b-button>
          </b-form-group>
        </b-col>
        <b-col cols="2">
          <b-form-group
            id="input-group-1"
            label="_"
            label-for="search-term"
            class="mt-2"
          >
            <b-button
              variant="primary"
              class="w-100"
              @click="openModalCreateItem()"
            >
              <i class="fas fa-plus"></i>
              Tạo mới
            </b-button>
          </b-form-group>
        </b-col>
      </b-row>
    </b-card>
    <b-card class="mt-3">
      <b-row>
        <b-col>
          <b-table striped hover :items="items" :fields="fields">
            <template #cell(action)="row">
              <b-button
                variant="info"
                size="sm"
                @click="openModalEditItem(row.item)"
              >
                <i class="fas fa-edit"></i>
                Sửa
              </b-button>
              <b-button
                variant="danger"
                size="sm"
                @click="onclickSubmitDeleteItem(row.item)"
              >
                <i class="fas fa-trash"></i>
                Xóa
              </b-button>
            </template>
            <!-- trạng thái đang hoạt động thì thay bằng icon -->
            <template #cell(status)="row">
              <b-badge variant="success" v-if="statusItem(row.item)">
                Đang hoạt động
              </b-badge>
              <b-badge variant="danger" v-else> Không hoạt động </b-badge>
            </template>
          </b-table>
        </b-col>
      </b-row>
    </b-card>
    <b-card class="mt-3">
      <b-row>
        <b-col>
          <pagination
            :perPage="pagination.per_page"
            :total="pagination.total"
            @pagechanged="onPaginateChange"
            :totalPages="pagination.total_page"
            :currentPage="pagination.current_page"
          ></pagination>
        </b-col>
      </b-row>
    </b-card>
    <!-- modal edit item theo sự kiện click nút sửa của row thuộc bảng -->
    <b-modal id="bhyt-info-modal" size="md">
      <template #modal-header>
        <div class="w-100 d-flex">
          <h5 class="m-0">
            {{
              selected.id != 0 ? "Cập nhật đợt đăng ký" : "Tạo mới đợt đăng ký"
            }}
          </h5>
          <button
            type="button"
            aria-label="Close"
            class="close"
            @click="cancelEditCreate()"
          ></button>
        </div>
      </template>
      <b-form>
        <b-form-group id="input-group-1" label="Tên đợt" label-for="input-1">
          <b-form-input id="input-1" v-model="selected.name"></b-form-input>
        </b-form-group>
        <b-form-group
          id="input-group-1"
          label="Phí đăng ký"
          label-for="input-1"
        >
          <b-form-input id="input-1" disabled v-model="selected.fee" type="number">
          </b-form-input>
        </b-form-group>
        <b-form-group
          id="input-group-1"
          label="Ngày bắt đầu"
          label-for="input-1"
        >
          <b-form-input
            type="datetime-local"
            id="example-datepicker"
            v-model="selected.start_date"
            class="mb-2"
          ></b-form-input>
        </b-form-group>
        <b-form-group
          id="input-group-1"
          label="Ngày kết thúc"
          label-for="input-1"
        >
          <b-form-input
            type="datetime-local"
            id="example-datepicker"
            v-model="selected.end_date"
            class="mb-2"
          ></b-form-input>
        </b-form-group>
        <b-form-group
          id="input-group-1"
          label="Kỳ học"
          label-for="search-term"
          class="mt-2"
        >
          <b-form-select
            id="search-term"
            v-model="selected.term_id"
            :options="options.terms"
            size="md"
          ></b-form-select>
        </b-form-group>
        <b-form-group id="input-group-1" label="Ghi chú" label-for="input-1">
          <b-form-textarea
            id="textarea"
            v-model="selected.note"
            placeholder="Enter something..."
            rows="3"
            max-rows="6"
          ></b-form-textarea>
        </b-form-group>
      </b-form>
      <!-- Footer submit button -->
      <template #modal-footer>
        <b-button
          variant="primary"
          @click="onclickSubmitCreateEditItem()"
          :disabled="is_loading"
        >
          <span
            v-if="is_loading"
            class="spinner-border spinner-border-sm"
            role="status"
            aria-hidden="true"
          >
          </span>
          <span v-else> Lưu </span>
        </b-button>
        <b-button>
          <span
            v-if="is_loading"
            class="spinner-border spinner-border-sm"
            role="status"
            aria-hidden="true"
          >
          </span>
          <span v-else @click="cancelEditCreate()"> Hủy </span>
        </b-button>
      </template>
    </b-modal>
  </b-container>
</template>

<script>
import Pagination from "../paginate/index.vue";
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
export default {
  components: {
    Pagination,
    Loading,
  },
  data() {
    return {
      is_loading: true,
      items: [],
      pagination: {
        total_page: 0,
        total: 0,
        per_page: 8,
        current_page: 1,
      },
      selected: {
        id: 0,
        name: "",
        start_date: "",
        end_date: "",
        status: "",
        note: "",
      },
      search: {
        keyword: "",
        term_id: 0,
        status: null,
        rows_per_page: 8,
      },
      options: {
        terms: [],
        status: [
          { value: null, text: "Tất cả" },
          { value: 0, text: "Không hoạt động" },
          { value: 1, text: "Đang hoạt động" },
        ],
      },
      fields: [
        { key: "id", label: "ID", sortable: true },
        { key: "name", label: "Tên", sortable: true },
        { key: "fee", label: "Phí đăng ký", sortable: true },
        { key: "start_date", label: "Ngày bắt đầu", sortable: true },
        { key: "end_date", label: "Ngày kết thúc", sortable: true },
        { key: "status", label: "Trạng thái", sortable: true },
        { key: "action", label: "Hành động" },
      ],
    };
  },
  mounted() {
    this.is_loading = false;
    this.getItems();
    this.getTerms();
  },
  methods: {
    onPaginateChange(page) {
      this.pagination.current_page = page;
      this.getItems();
    },
    // mở modal edit item
    openModalEditItem(item) {
      this.selected.id = item.id;
      this.selected.fee = item.fee;
      this.selected.name = item.name;
      this.selected.start_date = item.start_date;
      this.selected.end_date = item.end_date;
      this.selected.term_id = item.term_id;
      this.selected.note = item.note;
      this.$bvModal.show("bhyt-info-modal");
    },

    getTerms() {
      axios
        .get("/api/v1/terms")
        .then((res) => {
          this.options.terms = res.data || [];
          this.options.terms = this.options.terms.map((item) => {
            return {
              value: item.id,
              text: item.term_name,
            };
          });
          // them option all value = 0
          this.options.terms.unshift({ value: 0, text: "Tất cả" });
        })
        .catch((err) => {
          alert(`Lỗi: ${err.message}`);
        });
    },

    onclickSubmitSearch() {
      this.pagination.current_page = 1;
      this.getItems();
    },

    // get danh sách item
    getItems() {
      this.is_loading = true;
      let params = {
        page: this.pagination.current_page,
        rows_per_page: this.search.rows_per_page,
        keyword: this.search.keyword,
        term_id: this.search.term_id,
        status: this.search.status,
      };
      axios
        .get("/api/v1/bhyt-api/get-list-available", { params: params })
        .then((res) => {
          this.items = res.data.data || [];
          let url_from = new URL(res.data.first_page_url);
          let url_to = new URL(res.data.last_page_url);
          const total_page =
            parseInt(url_to.searchParams.get("page")) -
            parseInt(url_from.searchParams.get("page")) +
            1;
          this.pagination = {
            path: res.data.path,
            total: res.data.total,
            current_page: res.data.current_page,
            per_page: parseInt(res.data.per_page),
            total_page: total_page,
          };
          this.is_loading = false;
        })
        .catch((err) => {
          this.is_loading = false;
          alert(`Lỗi: ${err.message}`);
        });
    },
    onclickSubmitCreateEditItem() {
      this.submitCreateEdit();
    },
    // tạo mới item
    submitCreateEdit() {
      this.is_loading = true;
      let params = {
        id: this.selected.id,
        term_id: this.selected.term_id,
        name: this.selected.name,
        fee: this.selected.fee,
        start_date: this.selected.start_date,
        end_date: this.selected.end_date,
        note: this.selected.note,
      };
      axios
        .post("/api/v1/bhyt-api/create-update", params)
        .then((res) => {
          this.is_loading = false;
          this.getItems();
          this.$bvModal.hide("bhyt-info-modal");
        })
        .catch((err) => {
          this.is_loading = false;
          alert(`Lỗi: ${err.message}`);
        });
    },
    // mở modal tạo mới item
    openModalCreateItem() {
      this.selected.term_id = 0;
      this.selected.fee = 0;
      this.selected.name = "";
      this.selected.start_date = "";
      this.selected.end_date = "";
      this.selected.status = 1;
      this.$bvModal.show("bhyt-info-modal");
    },
    // nếu start_date < current_date và end_date > current_date thì status = 1
    statusItem(item) {
      const current_date = new Date();
      const start_date = new Date(item.start_date);
      const end_date = new Date(item.end_date);
      if (start_date <= current_date && end_date >= current_date) {
        return 1;
      } else {
        return 0;
      }
    },

    onclickSubmitDeleteItem(item) {
      if (confirm(`Bạn có chắc chắn muốn xóa? ${item.name} mã ID ${item.id}`)) {
        this.deleteItem(item);
      }
    },

    // xóa item
    deleteItem(item) {
      this.is_loading = true;
      let params = {
        id: item.id,
      };
      axios
        .delete("/api/v1/bhyt-api/delete", { params: params })
        .then((res) => {
          this.is_loading = false;
          alert("Xóa thành công");
          this.getItems();
        })
        .catch((err) => {
          this.is_loading = false;
          alert(`Lỗi: ${err.message}`);
        });
    },
    cancelEditCreate() {
      this.$bvModal.hide("bhyt-info-modal");
    },
  },
};
</script>

<style scoped>
</style>
