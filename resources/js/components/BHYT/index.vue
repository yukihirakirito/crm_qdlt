<template>
  <b-container fluid>
    <loading
      :active.sync="is_loading"
      :can-cancel="false"
      :is-full-page="true"
    ></loading>
    <b-card>
      <b-row fluid sm="auto">
        <div class="col-sm-6 col-lg-3" >
          <b-form-group
            id="input-group-1"
            label="Mã sinh viên"
            label-for="search-student-code"
            class="mt-2"
          >
            <b-form-input
              id="search-student-code"
              v-model="search.student_code"
            ></b-form-input>
          </b-form-group>
        </div>
        <div class="col-sm-6 col-lg-3">
          <b-form-group
            id="input-group-1"
            label="Đợt đăng ký"
            label-for="search-available"
            class="mt-2"
          >
            <b-form-select
              id="search-available"
              v-model="search.available_period_id"
              :options="options.available_periods"
              size="md"
            ></b-form-select>
          </b-form-group>
        </div>
        <div class="col-sm-6 col-lg-3">
          <b-form-group
            id="input-group-1"
            label="Trạng thái thanh toán"
            label-for="search-status"
            class="mt-2"
          >
            <b-form-select
              id="search-status"
              v-model="search.payment_status"
              :options="options.payment_status"
              size="md"
            ></b-form-select>
          </b-form-group>
        </div>
        <div class="col-sm-6 col-lg-3">
          <b-form-group
            id="input-group-1"
            label="Trạng thái dịch vụ"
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
        </div>
        <div class="col-sm-6 col-lg-3">
          <b-form-group
            id="input-group-1"
            label="Kỳ học"
            label-for="search-status"
            class="mt-2"
          >
            <b-form-select
              id="search-status"
              v-model="search.term_id"
              :options="options.terms"
              size="md"
            ></b-form-select>
          </b-form-group>
        </div>
        <div class="col-sm-6 col-lg-3" >
          <b-form-group
            id="input-group-1"
            label="Tìm kiếm"
            label-class="text-white"
            class="mt-2"
          >
            <b-button variant="primary" class="w-100" @click="onClickSearch()">
              <i class="fas fa-search"></i>
              Tìm kiếm
            </b-button>
          </b-form-group>
        </div>
        <div class="col-sm-6 col-lg-3" >
          <b-form-group
            id="input-group-1"
            label="Tải về thông tin phiếu"
            label-class="text-white"
            class="mt-2"
          >
            <b-button variant="info" class="w-100" @click="onClickExport()">
              <i class="fa fa-download"></i>
              Tải về thông tin phiếu
            </b-button>
          </b-form-group>
        </div>
        <div class="col-sm-6 col-lg-3" >
          <b-form-group
            id="input-group-1"
            label="Xuất excel theo mẫu"
            label-class="text-white"
            class="mt-2"
          >
            <b-button variant="info" class="w-100" @click="onclickExportDataOrder()">
              <i class="fa fa-download"></i>
              Xuất excel theo mẫu
            </b-button>
          </b-form-group>
        </div>
        <div class="col-sm-6 col-lg-3" >
          <b-form-group
            id="input-group-1"
            label-for="search-term"
            class="mt-2"
          >
            <b-button variant="success" class="w-100" @click="openModalBulkClosing()">
              Đóng đơn hàng loạt
            </b-button>
          </b-form-group>
        </div>
        <div class="col-sm-6 col-lg-3" >
          <b-form-group
            id="input-group-1"
            label-for="search-term"
            class="mt-2"
          >
            <b-button variant="warning" class="w-100" @click="onClickCancelOrderUnPaid()">
              Huỷ đơn chưa thanh toán
            </b-button>
          </b-form-group>
        </div>
      </b-row>
    </b-card>
    <b-card class="mt-3">
      <b-row fluid sm="auto">
        <b-col>
          <b-table striped hover :items="items" :fields="fields">
            <template #cell(id)="row">
              {{ row.item.id }}
            </template>
            <template #cell(student_code)="row">
              {{ row.item.student_code }}
            </template>
          <template #cell(available_registration_period_name)="row">
              {{ row.item.available_registration_period_name }}
            </template>
            <template #cell(term_name)="row">
              {{ row.item.term_name }}
            </template>
            <template #cell(fee)="row">
              {{ row.item.fee }}
            </template>
            <template #cell(created_at)="row">
              {{ formatDateTime(row.item.created_at) }}
            </template>
            <template #cell(internal_note)="row">
              {{ row.item.internal_note }}
            </template>
            <template #cell(student_note)="row">
              {{ row.item.student_note }}
            </template>

            <template #cell(payment_status)="row" >
              <b :class="variantPaymentStatus(row.item.payment_status)" class="w-100" >
                {{ paymentStatusName(row.item.payment_status) }}
              </b>
            </template>
            <template #cell(status)="row">
              <b :class="variantStatus(row.item.status)" class="w-100" >
                {{ statusName(row.item.status) }}
              </b>
            </template>
            <template #cell(action_btn)="row" >
              <div>
                <button class="btn btn-info custom-repon btn-block" @click="openModalStudentInfo(row.item)">Chi tiết</button>
                <button class="btn btn-warning custom-repon btn-block" 
                  @click="openCancelRequestModal(row.item)" 
                  v-if="row.item.cancel_request != null && row.item.cancel_request.status === 0"
                >
                  SV yêu cầu huỷ
                </button>
                <button class="btn btn-primary custom-repon btn-block" 
                  @click="btnShowModalRegister(row.item)" 
                  v-else-if="row.item.cancel_request !== 0 && row.item.payment_status != 0"
                >
                  Xử lý
                </button>
              </div>
            </template>
          </b-table>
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

    <div class="modal fade" id="studentInfoModal" tabindex="-1" role="dialog" aria-labelledby="processModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
              <h5 class="m-0" style="font-weight: bold">THÔNG TIN CÁ NHÂN</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                  @click="closeModalStudentInfo()">
                  <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <modalStudentInfo
                :bhytId="modalInfoId"
                @closeModal="closeModalStudentInfo()"
              />
            </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="processModal" tabindex="-1" role="dialog" aria-labelledby="processModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
              <h5>
                  <span class="font-weight-bold">Xử lý đơn BHYT</span>
              </h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                  @click="closeModalProcess()">
                  <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <modal-register
                :bhytId="modalProcessId"
                @closeModal="closeModalProcess()"
              />
            </div>
        </div>
      </div>
    </div>
    
    <b-modal v-if="cancelRequestData" id="cancel-request-modal" :title="'Yêu cầu huỷ đơn đăng ký BHYT #' + cancelRequestData.id"  hide-footer>
      <div class="d-block">
        <b-form-group
          id="input-group-1"
          label="Sinh viên"
          label-for="term-sv"
          class="mt-2"
        >
          <b-form-input
            id="term-sv"
            disabled
            v-model="cancelRequestData.full_name"
            placeholder="Họ tên sinh viên"
            size="md"
          ></b-form-input>
        </b-form-group>
        <b-form-group
          id="input-group-1"
          label="Mã số sinh viên"
          label-for="term-account"
          class="mt-2"
        >
          <b-form-input
            id="term-account"
            disabled
            v-model="cancelRequestData.student_code"
            size="md"
          ></b-form-input>
        </b-form-group>
        <div class="form-group">
          <label for="note-text" class="col-form-label">Lý do:</label>
          <textarea
            class="form-control"
            id="note-text"
            v-model="cancelRequestData.cancel_request.staff_note"
            disabled
          ></textarea>
        </div>
      </div>
      <b-button class="mt-3" variant="success" block style="font-size: 14px;" @click="processCancelRequest(1)">Đồng ý</b-button>
      <b-button class="mt-2" variant="secondary" block style="font-size: 14px;" @click="processCancelRequest(-1)">Từ chối</b-button>
    </b-modal>

    <!-- Modal -->
    <div class="modal fade" id="modalBulkClosing" tabindex="-1" aria-labelledby="modalBulkClosing" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalBulkClosing">Tải lên danh sách</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div>
              <div class="mt-3">Selected option:</div>
              <b-form-select v-model="dataOdersProcess.action" :options="action_options">
              </b-form-select>
            </div>
            <div>
              <div class="mt-3">Selected file:</div>
              <b-form-file
                :state="Boolean(dataOdersProcess.file)"
                placeholder="Choose a file or drop it here..."
                drop-placeholder="Drop file here..."
                @change="onFileChange"
              ></b-form-file>
              <a 
                href="/example/import/dong_don_hang_loat.xlsx"
                style="font-size: 12px; color: #007bff;"
              >
                <i class="sample-files">Template mẫu</i>
              </a>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
            <button type="button" class="btn btn-primary" @click="processListOrderBhyt()">Xác nhận</button>
          </div>
        </div>
      </div>
    </div>
    <b-toast
      ref="customToast"
      no-auto-hide
      :variant="toastVariant"
      class="my-custom-toast"
    >
      <template #toast-title>
        <strong>Thông báo</strong>
      </template>
      <span class="my-custom-toast-message">{{ toastMessage }}</span>
    </b-toast>
  </b-container>
</template>

<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
<script>
import Pagination from "../paginate/index.vue";
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import modalRegister from './modalRegister.vue';
import modalStudentInfo from "./modalStudentInfo.vue";
export default {
  name: "BHYT",
  components: {
    Pagination,
    Loading,
    modalRegister,
    modalStudentInfo
  },
  data() {
    return {
      pagination: {
        total_page: 0,
        total: 0,
        per_page: 8,
        current_page: 1,
      },
      is_loading: false,
      items: [],
      action_options: [
        {text: "-- Please select an option --", value: null, disabled: true},
        {text: "Đóng đơn hàng loạt", value: 1},
        {text: "Huỷ đơn hàng loạt", value: -1}
      ],
      fields: [
        { key: "id", label: "ID", sortable: false },
        { key: "student_code", label: "Mã sinh viên", sortable: false },
        {
          key: "available_registration_period_name",
          label: "Đợt đăng ký",
          sortable: false,
        },
        { key: "term_name", label: "Kỳ", sortable: false },
        { key: "fee", label: "Phí đăng ký", sortable: false },
        { key: "created_at", label: "Ngày đăng ký", sortable: false },
        { key: "internal_note", label: "Ghi chú nội bộ", sortable: false },
        { key: "student_note", label: "Ghi chú của sinh viên", sortable: false },
        { key: "payment_status", label: "Trạng thái thanh toán", sortable: false },
        { key: "status", label: "Trạng thái dịch vụ", sortable: false },
        { key: "action_btn", label: "Hành động", sortable: false },
      ],
      modalInfoId: null,
      modalProcessId: null,
      detail: {},
      search: {
        student_code: "",
        available_period_id: null,
        payment_status:null,
        status: null,
        term_id: 0,
      },
      options: {
        available_periods: [],
        payment_status: [
          {
            value: null,
            text: "Tất cả",
          },
          {
            value: 0,
            text: "Chưa thanh toán",
          },
          {
            value: 3,
            text: "Đã thanh toán",
          },
          {
            value: -3,
            text: "Đã huỷ và đã hoàn tiền",
          },          {
            value:-4,
            text: "Đã huỷ và chưa hoàn tiền",
          },
        ],
        status: [
          { 
            value: null, 
            text: "Tất cả" 
          },
          {
            value: -100,
            text: 'Sinh viên yêu cầu huỷ'
          },
          { 
            value: -1, 
            text: 'Đã huỷ'
          },
          {
            value: 1,
            text: "Đang xử lý",
          },

          {
            value: 100,
            text: "Closed",
          }
        ],
        terms: [],
        termsModal: [],
      },
      isShowModalRequest: false,
      cancelRequestData: null,
      dataOdersProcess: {
        action: null,
        file: null,
        file_path:null
      },
      toastVariant: "info",
      toastMessage: "",
    };
  },
  created() {
    this.getBhytOrderData();
    this.getAvailablePeriods();
    this.getTerms();
  },

  methods: {
  openConfirmDialog() {
    this.$refs.confirmDialog.show();
  },
  showToast(variant, message) {
    this.toastVariant = variant;
    this.toastMessage = message;
    this.$refs.customToast.show();

    setTimeout(() => {
      this.$refs.customToast.hide();
    }, 3000);
  },
  closeModal() {
    this.$bvModal.hide("bhyt-info-detail");
    this.showToast("info", "Hủy thành công và không lưu sự thay đổi!");
  },

  /**
  * @description: Đóng đơn hàng loạt
  */
  openModalBulkClosing() {
    $("#modalBulkClosing").modal("show");
  },

  openModalStudentInfo(item) {
    this.modalInfoId = item.id;
    $("#studentInfoModal").modal("show");
  },

  onclickExportDataOrder() {
    this.exportDataOrder();
  },
  exportDataOrder() {
    let href = "/api/v1/bhyt-api/export-list-order?";
    for (const [key, value] of Object.entries(this.search)) {
        href += `${key}=${value}&`;
      }
    window.open(href, "_blank");
  },

  btnShowModalRegister(item) {
    this.modalProcessId = item.id;
    this.onclickOpenModalDetail();

  },
  onclickOpenModalDetail() {
    $("#processModal").modal("show");
  },
  onClickExport() {
    let href = "/api/v1/bhyt-api/export-excel-registration?";
    for (const [key, value] of Object.entries(this.search)) {
      href += `${key}=${value}&`;
    }
    window.open(href, "_blank");
  },
  onClickSearch() {
    this.pagination.current_page = 1;
    this.getBhytOrderData();
  },
  onPaginateChange(page) {
    this.pagination.current_page = page;
    this.getBhytOrderData();
  },
  getAvailablePeriods() {
    this.is_loading = true;
    let params = {
      page: 0,
      rows_per_page: -1,
      keyword: "",
      term_id: null,
      status: null,
    };
    axios
      .get("/api/v1/bhyt-api/get-list-available", { params: params })
      .then((res) => {
        this.options.available_periods = res.data.data.map((item) => {
          return {
            value: item.id,
            text: `${item.name}`,
          };
        });
        this.options.available_periods.unshift({
          value: null,
          text: "Tất cả",
        });
        this.is_loading = false;
      })
      .catch((err) => {
        alert(`Lỗi: ${err.message}`);
      });
  },
  getTerms() {
    this.is_loading = true;
    axios
      .get("/api/v1/bhyt-api/getTermStudent")
      .then((res) => {
        this.options.termsModal = res.termStudent || [];
        this.options.terms = res.termStudent || [];
        this.options.termsModal = this.options.termsModal.map((item) => {
          return {
            value: item.id,
            text: item.term_name,
          };
        });
        this.options.terms = this.options.terms.map((item) => {
          return {
            value: item.id,
            text: item.term_name,
          };
        });
        // them option all value = 0
        this.options.terms.unshift({ value: 0, text: "Tất cả" });
        this.is_loading = false;
      })
      .catch((err) => {
        alert(`Lỗi: ${err.message}`);
      });
  },
  getBhytOrderData() {
    this.is_loading = true;
    let params = {
      page: this.pagination.current_page,
      rows_per_page: this.pagination.per_page,
      student_code: this.search.student_code,
      available_period_id: this.search.available_period_id,
      status: this.search.status,
      payment_status: this.search.payment_status,
      term_id: this.search.term_id,
    };
    axios
      .get("/api/v1/bhyt-api/get-list-order", { params: params })
      .then((res) => {
        this.items = [];
        res.data.data.forEach((row) => {
          let payment_status = null;
          if((typeof row.bhyt_details) != undefined &&  row.bhyt_details != null ){
            payment_status = row.bhyt_details.payment_status;
          }
          this.items.push({
            "id": row.bhyt_register.id,
            "student_code": row.bhyt_register.student_code,
            "available_registration_period_name": row.bhyt_register.available_registration_period_name,
            "term_name": row.bhyt_register.term_name,
            "fee": row.bhyt_register.fee,
            "created_at": row.bhyt_register.created_at,
            "staff_note": row.bhyt_register.staff_note,
            "student_note": row.bhyt_register.student_note,
            "internal_note": row.bhyt_register.internal_note,
            "payment_status": parseInt(payment_status),
            "status": parseInt(row.bhyt_register.status),
            "cancel_request" : row.cancel_request
          });
        });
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
  
  variantPaymentStatus(payment_status) {
    switch (payment_status) {
      case 0:
        return "text-warning";
      case 3:
        return "text-success";
      case -3:
        return "text-danger"
      case -4:
        return "text-danger";
      default:
        return "Không xác định";
    }
  },
  paymentStatusName(payment_status) {
    switch (payment_status) {
      case 0:
        return "Chưa thanh toán";
      case 3:
        return "Đã thanh toán";
      case -3: 
        return "Đã huỷ và đã hoàn tiền";
      case -4: 
        return "Đã huỷ và chưa hoàn tiền";
      default:
        return "Không xác định";
    }
  },
  statusName(status) {
    switch (status) {
      case -1:
        return "Đã huỷ";
      case 1:
        return "Đang xử lý";
      case 2:
        return "Đang xử lý";
      case 100:
        return "Closed";
      default:
        return "Không xác định";
    }
  },
  variantStatus(status) {
    if(status < 0) return "text-danger";
    else if(status == 0) return "text-warning";
    else if(status == 1) return "text-primary";
    else if(status == 2) return "text-primary";
    else if(status == 100) return "text-success";
  },
  closeModalProcess(){
    this.modalProcessId = null;
    this.getBhytOrderData();
    $("#processModal").modal("hide");
  },
  closeModalStudentInfo(){
    this.modalInfoId = null;
    // this.getBhytOrderData();
    $("#studentInfoModal").modal("hide");
  },
  openCancelRequestModal(cancelRequestData){
    this.cancelRequestData = cancelRequestData;
    this.is_loading = true;
    setTimeout(() => {
      this.$bvModal.show("cancel-request-modal");
      this.is_loading = false;
    }, 1000);
  },
  processCancelRequest(action){
    this.is_loading = true;
    let cancel_data = {
      cancel_request_id: this.cancelRequestData.cancel_request.id,
      bhyt_register_id: this.cancelRequestData.id,
      full_name: this.cancelRequestData.full_name,
      student_code: this.cancelRequestData.student_code,
      reason: this.cancelRequestData.cancel_request.reason,
      staff_note: this.cancelRequestData.cancel_request.staff_note
    };
    axios
      .post("/api/v1/bhyt-api/processCancelRequest", { cancelRequest: cancel_data, action: action })
      .then((res) => {
        this.is_loading = false;
        if (res.status) {
          alert("Thành công!!!");
          this.$bvModal.hide("cancel-request-modal");
          this.modalProcessId = res.bhyt_register_id;
          $("#processModal").modal("show");
          this.getBhytOrderData();
        } else {
          this.getBhytOrderData();
          alert("Thất bại! Có lỗi xảy ra...");
          this.is_loading = false;
        }
      })
      .catch((err) => {
        this.is_loading = false;
          alert("Thất bại! Có lỗi xảy ra...");
      });
  },
  onFileChange(e) {
    this.dataOdersProcess.file_path = e.target.value;
    this.dataOdersProcess.file = e.target.files[0];
  },
  processListOrderBhyt() {
    this.is_loading = true;
    if(this.dataOdersProcess.file_path != null){
      const config = {
        headers: { "content-type": "multipart/form-data" },
      };
      let formData = new FormData();
      formData.append("action", this.dataOdersProcess.action);
      formData.append("file", this.dataOdersProcess.file);
      axios
      .post("/api/v1/bhyt-api/processListOrderBhyt", formData, config)
      .then((res) => {
        this.modalInfoId = null;
        alert(`Thành công: ${res.number_updated} \n Thất bại: ${res.number_error}`);
        this.is_loading = false;
      })
      .catch((err) => {
        this.is_loading = false;
      });
    }
  },
  onClickCancelOrderUnPaid() {
    if (confirm("Bạn muốn huỷ toàn bộ đơn BHYT chưa thanh toán?") == true) {
      this.cancelOrderUnPaid();
    }
  },
  cancelOrderUnPaid() {
    this.is_loading = true;
    axios
      .get("/api/v1/bhyt-api/cancel-all-order-unpaid")
      .then((res) => {
        alert(`Thành công: ${res.data.success}\nThất bại: ${res.data.fail}\nĐơn thất bại: ${res.data.fail_order}`);
        this.is_loading = false;
      })
      .catch((err) => {
        alert(`Lỗi: ${err.message}`);
      });
  }
},
};
</script>

