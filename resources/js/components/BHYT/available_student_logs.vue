<template>
    <b-container fluid>
      <loading
        :active.sync="is_loading"
        :can-cancel="false"
        :is-full-page="true"
      ></loading>
      <b-card>
        <b-row fluid sm="auto">
          <div class="col-sm-6 col-lg-3">
            <b-form-group
              id="input-group-1"
              label="Mã đơn BHYT"
              label-for="search-student-code"
              class="mt-2"
            >
              <b-form-input
                id="search-student-code"
                v-model="search.bhyt_register_id"
                @keydown.enter="onSearchInput"
                @focus="onSearchInputFocus"
              ></b-form-input>
            </b-form-group>
          </div>
          <!-- <div class="col-sm-6 col-lg-3">
            <b-form-group
              id="input-group-1"
              label="Đợt đăng ký"
              label-for="search-available"
              class="mt-2"
            >
              <b-form-select
                id="search-available"
                v-model="search.available_registration_period_id"
                :options="options.available_periods"
                size="md"
              ></b-form-select>
            </b-form-group>
          </div> -->
          <div class="col-sm-6 col-lg-3" >
            <b-form-group
              id="input-group-1"
              label="_"
              label-for="search-term"
              class="mt-2"
            >
              <b-button variant="primary" class="w-100" @click="onClickSearch()">
                <i class="fas fa-search"></i>
                Tìm kiếm
              </b-button>
            </b-form-group>
          </div>
        </b-row>
      </b-card>
      <b-card class="mt-3">
        <b-row>
          <b-col>
            <table class="table table-hover table-striped">
              <thead>
                <tr>
                  <th scope="col">ID</th>
                  <th scope="col">Trạng thái dịch vụ</th>
                  <th scope="col">Người dùng</th>
                  <th scope="col">Ghi chú nội bộ</th>
                  <th scope="col">Ghi chú cho sinh viên</th>
                  <th scope="col">Thời gian xử lý</th>
                  <th scope="col">Hành động</th>
                </tr>
              </thead>
              <tbody>
                <tr
                  v-for="(row, index) in items"
                  :key="index"
                  :class="row.class"
                >
                  <td scope="row">{{ row.bhyt_register_id }}</td>
                  <td scope="row" style="font-weight:bold" >{{ row.status_name }}</td>
                  <td scope="row">{{ row.staff_login }}</td>
                  <td scope="row" class="custom-text">{{ row.staff_note}}</td>
                  <td scope="row" class="custom-text">{{ row.student_note}}</td>
                  <td scope="row">{{ row.processed_time }}</td>
                  <td scope="row">{{ row.action }}</td>
                </tr>
              </tbody>
            </table>
          </b-col>
        </b-row>
      </b-card>
  
      <b-card class="mt-3">
        <b-row class="mt-2">
          <b-col cols="12">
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
    </b-container>
  </template>
  
  <script>
  import Pagination from "../paginate/index.vue";
  import Loading from "vue-loading-overlay";
  import "vue-loading-overlay/dist/vue-loading.css";
  export default {
    name: "BHYT",
    components: {
      Pagination,
      Loading,
    },
    data() {
      return {
        pagination: {
          total_page: 0,
          total: 0,
          per_page: 8,
          current_page: 1,
        },
        confirm_payment: {
          id: null,
          note: "",
        },
        is_loading: false,
        items: [],
        detail: {},
        search: {
          bhyt_register_id: "",
          available_registration_period_id: null,
          status: null,
          action_note:null,
          term_id: 0,
          payment_status:null
        },
        options: {
          available_periods: [],
          terms: [],
        },
        selected: {
          id: 0,
          bhyt_register_id: "",
          available_registration_period_name: "",
          fee: "",
          created_at: "",
          status: "",
        },
        isShowModalRegister:false,
      };
    },
    mounted() {
      this.getData();
      // this.getTerms();
      // this.getAvailablePeriods();
    },
    computed: {

    },
    created() {
      this.search.bhyt_register_id = new URL(location.href).searchParams.get('id');
      this.getData();
    },
    methods: {
      onSearchInputFocus() {
        document.getElementById("search-student-code").focus();
      },
      // sử dụng enter để tìm kiếm khi nhập MSV
      onSearchInput(event) {
        if (event.keyCode === 13) { 
          this.onClickSearch();
        }
      },
      onClickSearch() {
        this.pagination.current_page = 1;
        this.getData();
      },
      onPaginateChange(page) {
        this.pagination.current_page = page;
        this.getData();
      },
      getData() {
        this.is_loading = true;
        let params = {
          page: this.pagination.current_page,
          rows_per_page: this.pagination.per_page,
          bhyt_register_id: this.search.bhyt_register_id,
          available_registration_period_id: this.search.available_registration_period_id,
          status: this.search.status,
          term_id: this.search.term_id,
          action_note:this.search.action_note
        };
        axios
          .get("/api/v1/bhyt-api/getListBhytLogs", { params: params })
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
      variantItem(row) {
        switch (row.status) {
          case 0:
            return "warning";
          case 1:
            return "success";
          case -1:
            return "secondary";
          default:
            return "Không xác định";
        }
      },
    },
  }
  </script>
  
  <style scoped>
  .custom-text {
    max-width:200px;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
  }
  table {
    user-select: none;
  }
  table tbody tr:nth-of-type(odd) {
    background: none;
  }
  table tbody tr {
    background: none;
  }
  .bgcDanger {
    background-color: #c8cbcf !important;
  }
  .bgcWarning {
    background-color: #ffeeba !important;
  }
  .bgcSuccess {
    background-color: #c3e6cb !important;
  }
  table {
    font-size: 13px;
  }
</style>
  