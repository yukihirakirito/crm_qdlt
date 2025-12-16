<template>
  <div class="kt-container kt-container--fluid kt-grid__item kt-grid__item--fluid">
    <div class="row">
      <div class="col-lg-12">
        <!-- Loading State -->
        <div v-if="loading" class="d-flex justify-content-center my-5">
          <div class="spinner-border text-primary" role="status">
            <span class="sr-only">Đang tải...</span>
          </div>
        </div>

        <!-- Debt Details -->
        <div v-else class="kt-portlet">
          <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
              <h3 class="kt-portlet__head-title">
                <i class="la la-file-text"></i>
                Chi tiết công nợ #{{ debt.id }}
              </h3>
            </div>
            <div class="kt-portlet__head-toolbar">
              <span :class="getStatusClass(debt.status)">
                {{ getStatusLabel(debt.status) }}
              </span>
            </div>
          </div>

          <!-- Summary Cards -->
          <div class="kt-portlet__body">
            <div class="row mb-4">
              <div class="col-lg-3 col-md-6">
                <div class="kt-widget24">
                  <div class="kt-widget24__details">
                    <div class="kt-widget24__info">
                      <h4 class="kt-widget24__title">Số tiền phải trả</h4>
                      <span class="kt-widget24__desc">Sau giảm giá</span>
                    </div>
                    <span class="kt-widget24__stats kt-font-danger">{{ formatCurrency(debt.amount) }}</span>
                  </div>
                  <div v-if="debt.original_amount && debt.original_amount !== debt.amount" class="kt-widget24__change">
                    <span class="kt-widget24__number text-muted small">
                      Gốc: {{ formatCurrency(debt.original_amount) }}
                    </span>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="kt-widget24">
                  <div class="kt-widget24__details">
                    <div class="kt-widget24__info">
                      <h4 class="kt-widget24__title">Đã thanh toán</h4>
                      <span class="kt-widget24__desc">Số tiền đã trả</span>
                    </div>
                    <span class="kt-widget24__stats kt-font-success">{{ formatCurrency(debt.paid_amount || 0) }}</span>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="kt-widget24">
                  <div class="kt-widget24__details">
                    <div class="kt-widget24__info">
                      <h4 class="kt-widget24__title">Còn nợ</h4>
                      <span class="kt-widget24__desc">Số tiền cần trả</span>
                    </div>
                    <span class="kt-widget24__stats kt-font-warning">{{ formatCurrency((debt.amount || 0) - (debt.paid_amount || 0)) }}</span>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="kt-widget24">
                  <div class="kt-widget24__details">
                    <div class="kt-widget24__info">
                      <h4 class="kt-widget24__title">Sinh viên</h4>
                      <span class="kt-widget24__desc">Mã số</span>
                    </div>
                    <span class="kt-widget24__stats kt-font-brand">{{ debt.user_code }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="kt-portlet__body">
            <div class="kt-section">
              <div class="kt-section__content">
                <h4 class="kt-section__title">
                  <i class="la la-info-circle"></i>
                  Thông tin chi tiết
                </h4>
                <table class="table table-bordered">
                  <tbody>
                    <tr>
                      <th width="25%">ID</th>
                      <td>{{ debt.id }}</td>
                    </tr>
                    <tr>
                      <th>Mã sinh viên</th>
                      <td>{{ debt.user_code }}</td>
                    </tr>
                    <tr>
                      <th>Tài khoản đăng nhập</th>
                      <td>{{ debt.user_login || 'N/A' }}</td>
                    </tr>
                    <tr>
                      <th>Kỳ học</th>
                      <td>{{ debt.term_name || 'N/A' }}</td>
                    </tr>
                    <tr>
                      <th>Loại phí</th>
                      <td>{{ debt.fee_type_name || 'N/A' }}</td>
                    </tr>
                    <tr>
                      <th>Mô tả</th>
                      <td>{{ debt.description }}</td>
                    </tr>
                    <tr v-if="debt.original_amount && debt.original_amount !== debt.amount">
                      <th>Số tiền gốc</th>
                      <td class="text-info">{{ formatCurrency(debt.original_amount) }}</td>
                    </tr>
                    <tr v-if="debt.discount_percentage > 0">
                      <th>Phần trăm giảm giá</th>
                      <td class="text-success">{{ debt.discount_percentage }}%</td>
                    </tr>
                    <tr v-if="debt.discount_amount > 0">
                      <th>Số tiền giảm giá</th>
                      <td class="text-success">{{ formatCurrency(debt.discount_amount) }}</td>
                    </tr>
                    <tr v-if="debt.discount_reason">
                      <th>Lý do giảm giá</th>
                      <td class="text-muted">{{ debt.discount_reason }}</td>
                    </tr>
                    <tr>
                      <th>Số tiền phải trả</th>
                      <td class="text-danger font-weight-bold">{{ formatCurrency(debt.amount) }}</td>
                    </tr>
                    <tr>
                      <th>Đã thanh toán</th>
                      <td class="text-success">{{ formatCurrency(debt.paid_amount || 0) }}</td>
                    </tr>
                    <tr>
                      <th>Còn nợ</th>
                      <td class="text-warning font-weight-bold">{{ formatCurrency((debt.amount || 0) - (debt.paid_amount || 0)) }}</td>
                    </tr>
                    <tr>
                      <th>Trạng thái</th>
                      <td>
                        <span :class="getStatusClass(debt.status)">
                          {{ getStatusLabel(debt.status) }}
                        </span>
                      </td>
                    </tr>
                    <tr>
                      <th>Ngày tạo</th>
                      <td>{{ formatDateTime(debt.created_at) }}</td>
                    </tr>
                    <tr v-if="debt.status === 1">
                      <th>Ngày thanh toán</th>
                      <td>{{ formatDateTime(debt.paid_at) }}</td>
                    </tr>
                    <tr v-if="debt.status === 1">
                      <th>Phương thức thanh toán</th>
                      <td>{{ debt.payment_method }}</td>
                    </tr>
                    <tr v-if="debt.status === 1">
                      <th>Mã giao dịch</th>
                      <td>{{ debt.transaction_code }}</td>
                    </tr>
                    <tr v-if="debt.status === 2">
                      <th>Ngày hủy</th>
                      <td>{{ formatDateTime(debt.cancelled_at) }}</td>
                    </tr>
                    <tr>
                      <th>Người tạo</th>
                      <td>{{ debt.created_by || 'N/A' }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Payment History Section -->
            <div class="kt-section" v-if="payments.length > 0 || debt.status !== 0">
              <div class="kt-section__content">
                <h4 class="kt-section__title">
                  <i class="la la-history"></i>
                  Lịch sử thanh toán
                </h4>
                <div v-if="payments && payments.length > 0" class="table-responsive">
                  <table class="table table-bordered table-striped">
                    <thead class="thead-light">
                      <tr>
                        <th>ID</th>
                        <th>Số tiền</th>
                        <th>Phương thức</th>
                        <th>Mã giao dịch</th>
                        <th>Ghi chú</th>
                        <th>Ngày thanh toán</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="payment in payments" :key="payment.id">
                        <td>{{ payment.id }}</td>
                        <td class="text-success font-weight-bold">{{ formatCurrency(payment.amount) }}</td>
                        <td>{{ payment.payment_method || 'N/A' }}</td>
                        <td>{{ payment.transaction_code || 'N/A' }}</td>
                        <td>{{ payment.note || 'N/A' }}</td>
                        <td>{{ formatDateTime(payment.created_at) }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div v-else class="alert alert-info">
                  <i class="la la-info-circle"></i>
                  Chưa có giao dịch thanh toán nào.
                </div>
              </div>
            </div>

            <!-- Refund History Section -->
            <div class="kt-section" v-if="refunds.length > 0">
              <div class="kt-section__content">
                <h4 class="kt-section__title">
                  <i class="la la-undo text-warning"></i>
                  Lịch sử hoàn tiền
                </h4>
                <div class="table-responsive">
                  <table class="table table-bordered table-striped">
                    <thead class="thead-light">
                      <tr>
                        <th>ID</th>
                        <th>Số tiền hoàn</th>
                        <th>Trạng thái</th>
                        <th>Phương thức</th>
                        <th>Lý do</th>
                        <th>Ngày xử lý</th>
                        <th>Người xử lý</th>
                        <th>Thao tác</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="refund in refunds" :key="refund.id">
                        <td>{{ refund.id }}</td>
                        <td class="text-danger font-weight-bold">{{ formatCurrency(refund.refund_amount) }}</td>
                        <td>
                          <span :class="getRefundStatusClass(refund.refund_status)">
                            {{ getRefundStatusLabel(refund.refund_status) }}
                          </span>
                          <div v-if="refund.retry_count > 0" class="text-muted small">
                            <i class="la la-refresh"></i> Thử lại: {{ refund.retry_count }} lần
                          </div>
                        </td>
                        <td>{{ getRefundMethodLabel(refund.refund_method) }}</td>
                        <td>
                          <span :title="refund.refund_reason" class="text-truncate d-inline-block" style="max-width: 200px;">
                            {{ refund.refund_reason }}
                          </span>
                        </td>
                        <td>{{ formatDate(refund.processed_at) }}</td>
                        <td>{{ refund.processed_by }}</td>
                        <td>
                          <button
                            class="btn btn-sm btn-outline-primary"
                            @click="viewRefundDetail(refund)"
                            title="Xem chi tiết hoàn tiền"
                          >
                            <i class="la la-eye"></i>
                          </button>
                          <button
                            v-if="refund.refund_status === 'pending' && refund.retry_count < 3"
                            class="btn btn-sm btn-outline-warning ml-1"
                            @click="retryRefund(refund.id)"
                            title="Thử lại hoàn tiền"
                          >
                            <i class="la la-refresh"></i>
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <div class="kt-form__actions">
              <button @click="goToList" class="btn btn-secondary">
                <i class="la la-arrow-left"></i>
                Quay lại
              </button>

              <!-- Nút thanh toán chỉ hiện khi chờ thanh toán -->
              <button
                v-if="debt.status === 0"
                @click="goToPaymentForm"
                class="btn btn-primary ml-2"
              >
                <i class="la la-credit-card mr-1"></i>
                Thanh toán
              </button>

              <!-- Cho phép hủy công nợ ở mọi trạng thái trừ đã hủy -->
              <button
                v-if="debt.status !== 3"
                @click="confirmCancel"
                class="btn btn-danger ml-2"
                :title="debt.status === 1 ? 'Hủy công nợ và hoàn tiền vào ví sinh viên' : 'Hủy công nợ'"
              >
                <i class="la la-trash mr-1"></i>
                {{ debt.status === 1 ? 'Hủy và hoàn tiền vào ví' : 'Hủy công nợ' }}
              </button>

              <!-- Nút xem trang quản lý hoàn tiền nếu có hoàn tiền -->
              <button
                v-if="refunds.length > 0"
                @click="goToRefundManagement"
                class="btn btn-info ml-2"
                title="Xem trang quản lý hoàn tiền"
              >
                <i class="la la-undo mr-1"></i>
                Quản lý hoàn tiền
              </button>
            </div>
          </div>
        </div>

        <!-- Enhanced Cancel Debt Modal -->
        <b-modal
          v-model="showCancelModal"
          hide-footer
          size="lg"
          centered
          header-class="border-0 pb-0"
          body-class="pt-0"
        >
          <template #modal-header>
            <div class="w-100">
              <div class="d-flex align-items-center">
                <div class="kt-widget24__icon mr-3">
                  <i class="flaticon2-delete kt-font-danger" style="font-size: 3rem;"></i>
                </div>
                <div>
                  <h4 class="modal-title mb-1">
                    {{ debt.status === 1 ? 'Hủy công nợ và hoàn tiền' : 'Hủy công nợ' }}
                  </h4>
                  <p class="text-muted mb-0">Thao tác này không thể hoàn tác</p>
                </div>
              </div>
            </div>
          </template>

          <!-- Debt Information Card -->
          <div class="kt-portlet kt-portlet--mobile mb-4">
            <div class="kt-portlet__head kt-portlet__head--sm">
              <div class="kt-portlet__head-label">
                <h5 class="kt-portlet__head-title">Thông tin công nợ</h5>
              </div>
            </div>
            <div class="kt-portlet__body kt-portlet__body--fit">
              <div class="row">
                <div class="col-6">
                  <div class="kt-widget24">
                    <div class="kt-widget24__details">
                      <span class="kt-widget24__title">Mã sinh viên</span>
                      <span class="kt-widget24__desc">{{ debt.user_code }}</span>
                    </div>
                  </div>
                </div>
                <div class="col-6">
                  <div class="kt-widget24">
                    <div class="kt-widget24__details">
                      <span class="kt-widget24__title">Số tiền</span>
                      <span class="kt-widget24__desc kt-font-bold">{{ formatCurrency(debt.amount) }}</span>
                    </div>
                  </div>
                </div>
                <div class="col-6">
                  <div class="kt-widget24">
                    <div class="kt-widget24__details">
                      <span class="kt-widget24__title">Đã thanh toán</span>
                      <span class="kt-widget24__desc kt-font-success">{{ formatCurrency(debt.paid_amount || 0) }}</span>
                    </div>
                  </div>
                </div>
                <div class="col-6">
                  <div class="kt-widget24">
                    <div class="kt-widget24__details">
                      <span class="kt-widget24__title">Trạng thái</span>
                      <span class="kt-widget24__desc" :class="getStatusClass(debt.status)">
                        {{ getStatusLabel(debt.status) }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Refund Warning for Paid Debts
          <div v-if="debt.status === 1" class="alert alert-warning alert-solid-warning">
            <div class="alert-icon">
              <i class="flaticon-warning kt-font-warning"></i>
            </div>
            <div class="alert-text">
              <h4 class="alert-heading">Cảnh báo hoàn tiền!</h4>
              <p class="mb-2">Công nợ này đã được thanh toán đầy đủ. Khi hủy, hệ thống sẽ:</p>
              <ul class="mb-2">
                <li>Tự động hoàn tiền về ví sinh viên</li>
                <li>Tạo bản ghi theo dõi giao dịch hoàn tiền</li>
                <li>Gửi thông báo cho sinh viên</li>
              </ul>
              <p class="mb-0">
                <strong>Số tiền sẽ hoàn:</strong>
                <span class="kt-font-success kt-font-bold">{{ formatCurrency(debt.paid_amount || debt.amount) }}</span>
              </p>
            </div>
          </div> -->

          <!-- Reason Input -->
          <div class="form-group">
            <label class="form-control-label">
              <strong>Lý do hủy công nợ</strong>
              <span class="kt-font-danger">*</span>
            </label>
            <textarea
              class="form-control form-control-solid"
              v-model="cancelReason"
              rows="4"
              required
              placeholder="Vui lòng nhập lý do chi tiết cho việc hủy công nợ này..."
              :disabled="loading"
            ></textarea>
            <div class="form-text text-muted">
              Lý do này sẽ được lưu vào hệ thống để kiểm tra sau này.
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="d-flex justify-content-end mt-4">
            <button
              type="button"
              class="btn btn-outline-secondary btn-elevate mr-3"
              @click="showCancelModal = false"
              :disabled="loading"
            >
              <i class="la la-close"></i>
              Hủy bỏ
            </button>
            <button
              type="button"
              class="btn btn-danger btn-elevate"
              @click="cancelDebt"
              :disabled="!cancelReason.trim() || loading"
            >
              <span v-if="loading" class="spinner-border spinner-border-sm mr-2" role="status"></span>
              <i v-else class="la la-trash mr-2"></i>
              <!-- {{ loading ? 'Đang xử lý...' : (debt.status === 1 ? 'Xác nhận hủy và hoàn tiền' : 'Xác nhận hủy công nợ') }} -->
                 {{ loading ? 'Đang xử lý...' : 'Xác nhận hủy công nợ' }}
            </button>
          </div>
        </b-modal>

        <!-- Refund Detail Modal -->
        <b-modal
          v-model="showRefundDetailModal"
          title="Chi tiết hoàn tiền"
          size="lg"
          hide-footer
          hide-header-close
        >
          <div v-if="selectedRefund">
            <div class="row">
              <div class="col-md-6">
                <h6 class="text-primary">
                  <i class="la la-info-circle"></i>
                  Thông tin hoàn tiền
                </h6>
                <table class="table table-borderless table-sm">
                  <tr>
                    <td><strong>ID hoàn tiền:</strong></td>
                    <td>{{ selectedRefund.id }}</td>
                  </tr>
                  <tr>
                    <td><strong>Mã sinh viên:</strong></td>
                    <td>{{ selectedRefund.user_code }}</td>
                  </tr>
                  <tr>
                    <td><strong>Số tiền hoàn:</strong></td>
                    <td class="text-danger font-weight-bold">{{ formatCurrency(selectedRefund.refund_amount) }}</td>
                  </tr>
                  <tr>
                    <td><strong>Số tiền gốc:</strong></td>
                    <td>{{ formatCurrency(selectedRefund.original_paid_amount) }}</td>
                  </tr>
                  <tr>
                    <td><strong>Trạng thái:</strong></td>
                    <td>
                      <span :class="getRefundStatusClass(selectedRefund.refund_status)">
                        {{ getRefundStatusLabel(selectedRefund.refund_status) }}
                      </span>
                    </td>
                  </tr>
                  <tr>
                    <td><strong>Phương thức:</strong></td>
                    <td>{{ getRefundMethodLabel(selectedRefund.refund_method) }}</td>
                  </tr>
                </table>
              </div>
              <div class="col-md-6">
                <h6 class="text-success">
                  <i class="la la-cogs"></i>
                  Thông tin xử lý
                </h6>
                <table class="table table-borderless table-sm">
                  <tr>
                    <td><strong>Người xử lý:</strong></td>
                    <td>{{ selectedRefund.processed_by }}</td>
                  </tr>
                  <tr>
                    <td><strong>Ngày xử lý:</strong></td>
                    <td>{{ formatDate(selectedRefund.processed_at) }}</td>
                  </tr>
                  <tr v-if="selectedRefund.completed_at">
                    <td><strong>Ngày hoàn thành:</strong></td>
                    <td>{{ formatDate(selectedRefund.completed_at) }}</td>
                  </tr>
                  <tr v-if="selectedRefund.retry_count > 0">
                    <td><strong>Số lần thử lại:</strong></td>
                    <td>
                      <span class="badge badge-warning">{{ selectedRefund.retry_count }}</span>
                    </td>
                  </tr>
                  <tr v-if="selectedRefund.last_retry_at">
                    <td><strong>Lần thử cuối:</strong></td>
                    <td>{{ formatDate(selectedRefund.last_retry_at) }}</td>
                  </tr>
                  <tr v-if="selectedRefund.transaction_reference">
                    <td><strong>Mã giao dịch:</strong></td>
                    <td><code>{{ selectedRefund.transaction_reference }}</code></td>
                  </tr>
                </table>
              </div>
            </div>

            <div class="row mt-3">
              <div class="col-12">
                <h6 class="text-warning">
                  <i class="la la-comment"></i>
                  Lý do hoàn tiền
                </h6>
                <div class="alert alert-light">
                  {{ selectedRefund.refund_reason }}
                </div>
              </div>
            </div>

            <div class="row" v-if="selectedRefund.notes || selectedRefund.admin_note || selectedRefund.error_message">
              <div class="col-12">
                <h6 class="text-info">
                  <i class="la la-sticky-note"></i>
                  Ghi chú & Thông tin bổ sung
                </h6>
                <div v-if="selectedRefund.notes" class="alert alert-info">
                  <strong>Ghi chú hệ thống:</strong><br>
                  {{ selectedRefund.notes }}
                </div>
                <div v-if="selectedRefund.admin_note" class="alert alert-primary">
                  <strong>Ghi chú admin:</strong><br>
                  {{ selectedRefund.admin_note }}
                </div>
                <div v-if="selectedRefund.error_message" class="alert alert-danger">
                  <strong>Lỗi:</strong><br>
                  {{ selectedRefund.error_message }}
                </div>
              </div>
            </div>

            <div class="text-right mt-3">
              <button type="button" class="btn btn-secondary" @click="showRefundDetailModal = false">
                Đóng
              </button>
              <button
                v-if="selectedRefund.refund_status === 'pending' && selectedRefund.retry_count < 3"
                type="button"
                class="btn btn-warning ml-2"
                @click="retryRefund(selectedRefund.id)"
              >
                <i class="la la-refresh"></i>
                Thử lại hoàn tiền
              </button>
            </div>
          </div>
        </b-modal>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  props: {
    debtId: {
      type: [Number, String],
      required: true
    }
  },
  data() {
    return {
      debt: {
        id: null,
        user_code: '',
        user_login: '',
        term_name: '',
        fee_type_name: '',
        amount: 0,
        paid_amount: 0,
        status: 0,
        description: '',
        created_by: '',
        created_at: null,
        updated_at: null
      },
      payments: [],
      refunds: [],
      loading: true,
      showCancelModal: false,
      cancelReason: '',
      showRefundDetailModal: false,
      selectedRefund: null,
      checkingCancelStatus: false,
      originalDebtStatus: null
    }
  },
  mounted() {
    // Component mounted
    if (!this.debtId) {
      console.error('No debtId provided!');
      this.loading = false;
      return;
    }
    this.loadDebtDetail();
  },
  methods: {
    loadDebtDetail() {
      this.loading = true;
      // Making API call to load debt detail

      // Use window.axios if available, otherwise use imported axios
      const axiosInstance = window.axios || axios;

      return axiosInstance.get(`/api/v1/debts/${this.debtId}/detail`)
        .then(data => {
          // Process API response

          // Due to axios interceptor, we get data directly, not response.data
          if (!data) {
            throw new Error('Không nhận được dữ liệu từ server');
          }

          if (data.success) {
            this.debt = data.debt || {};
            this.payments = data.payments || [];
            this.refunds = data.refunds || [];
          } else {
            throw new Error(data.message || 'Không thể tải thông tin công nợ');
          }
          this.loading = false;
          return data; // Return data để caller có thể sử dụng
        })
        .catch(error => {
          this.loading = false;

          let message = 'Không thể tải thông tin công nợ. Vui lòng thử lại.';

          // Due to axios interceptor, error might be the data directly
          if (typeof error === 'string') {
            message = error;
          } else if (error.message) {
            message = error.message;
          } else if (error.error) {
            message = error.error;
          }

          // Show error message
          if (this.$bvToast) {
            this.$bvToast.toast(message, {
              title: 'Lỗi',
              variant: 'danger',
              solid: true
            });
          } else {
            alert(message);
          }
        });
    },
    formatCurrency(value) {
      if (value === null || value === undefined || isNaN(value)) {
        return '0 ₫';
      }
      // Đảm bảo value là số nguyên để tránh vấn đề 999999,99
      const roundedValue = Math.round(value);
      return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
      }).format(roundedValue);
    },
    formatDateTime(datetime) {
      if (!datetime) {
        return 'N/A';
      }
      return moment(datetime).format('DD/MM/YYYY HH:mm');
    },
    getStatusLabel(status) {
      if (status === null || status === undefined) {
        return 'Chưa xác định';
      }
      switch(parseInt(status)) {
        case 0: return 'Chờ thanh toán';
        case 1: return 'Đã thanh toán';
        case 3: return 'Đã hủy';
        default: return 'Chưa xác định';
      }
    },
    getStatusClass(status) {
      switch(parseInt(status)) {
        case 0: return 'kt-badge kt-badge--warning kt-badge--inline';
        case 1: return 'kt-badge kt-badge--success kt-badge--inline';
        case 3: return 'kt-badge kt-badge--danger kt-badge--inline';
        default: return 'kt-badge kt-badge--dark kt-badge--inline';
      }
    },
    goToList() {
      window.location.href = '/admin/debt';
    },
    goToPaymentForm() {
      window.location.href = `/admin/debt/${this.debtId}/payment`;
    },
    goToRefundManagement() {
      window.location.href = '/admin/debt/refunds';
    },
    confirmCancel() {
      this.showCancelModal = true;
    },
    checkDebtStatusAfterCancel() {
      // Lưu trạng thái ban đầu để so sánh
      if (!this.originalDebtStatus) {
        this.originalDebtStatus = this.debt.status;
      }

      this.loadDebtDetail().then(() => {
        // Kiểm tra xem debt đã được hủy chưa
        if (this.debt.status === 3 && this.originalDebtStatus !== 3) { // 3 = CANCELLED
          // Debt đã được hủy thành công
          const wasPaid = this.originalDebtStatus === 1; // 1 = PAID
          const hasRefunds = this.refunds && this.refunds.length > 0;

          let message = 'Hủy công nợ thành công!';
          let title = '✅ Hủy công nợ thành công';

          if (wasPaid && hasRefunds) {
            const latestRefund = this.refunds[0]; // Refund mới nhất
            const refundAmount = parseFloat(latestRefund.refund_amount);
            message = `Hủy công nợ và hoàn tiền thành công! Đã hoàn ${this.formatCurrency(refundAmount)} vào ví sinh viên.`;
            title = '✅ Hủy và hoàn tiền thành công';
          }

          this.$bvToast.toast(message, {
            title: title,
            variant: 'success',
            solid: true,
            autoHideDelay: 10000,
            toaster: 'b-toaster-top-right',
            headerClass: 'text-success',
            bodyClass: 'text-dark'
          });

          // Reset trạng thái
          this.checkingCancelStatus = false;
          this.originalDebtStatus = null;
        } else if (this.checkingCancelStatus) {
          // Chưa thấy thay đổi, thử lại sau 2 giây
          setTimeout(() => {
            this.checkDebtStatusAfterCancel();
          }, 2000);
        }
      });
    },
    formatCurrency(amount) {
      return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND'
      }).format(amount);
    },
    cancelDebt() {
      if (!this.cancelReason.trim()) {
        this.$bvToast.toast('Vui lòng nhập lý do hủy công nợ', {
          title: 'Thiếu thông tin',
          variant: 'warning',
          solid: true
        });
        return;
      }

      this.loading = true;

      axios.post(`/api/v1/debts/${this.debtId}/cancel`, {
        reason: this.cancelReason,
        should_refund: this.debt.status === 1 // Hoàn tiền nếu đã thanh toán
      }, {
        timeout: 60000 // Tăng timeout lên 60 giây
      })
        .then((response) => {
          this.showCancelModal = false;
          this.cancelReason = '';
          this.loadDebtDetail();

          const message = response.data.message || 'Công nợ đã được hủy thành công!';
          const isRefund = this.debt.status === 1;

          this.$bvToast.toast(message, {
            title: isRefund ? '✅ Hủy và hoàn tiền thành công' : '✅ Hủy công nợ thành công',
            variant: 'success',
            solid: true,
            autoHideDelay: 12000,
            toaster: 'b-toaster-top-right',
            headerClass: 'text-success',
            bodyClass: 'text-dark'
          });
        })
        .catch(error => {
          console.error('Cancel debt error:', error);

          let errorMessage = 'Yêu cầu hủy công nợ đang được xử lý. Vui lòng kiểm tra lại sau ít phút.';
          let errorTitle = '⏳ Đang xử lý';
          let variant = 'warning';

          // Kiểm tra nếu là lỗi timeout
          if (error.code === 'ECONNABORTED' || error.message.includes('timeout')) {
            errorMessage = 'Yêu cầu hủy công nợ đang được xử lý. Hệ thống sẽ tự động kiểm tra lại sau 5 giây.';

            // Lưu trạng thái để kiểm tra sau khi reload
            this.checkingCancelStatus = true;

            // Tự động reload sau 5 giây để kiểm tra trạng thái
            setTimeout(() => {
              this.checkDebtStatusAfterCancel();
            }, 5000);

          } else if (error.response && error.response.data && error.response.data.message) {
            errorMessage = error.response.data.message;
            errorTitle = '❌ Lỗi hủy công nợ';
            variant = 'danger';
          } else {
            // Có thể là lỗi network, vẫn có khả năng đã xử lý thành công
            errorMessage = 'Không thể xác nhận trạng thái hủy công nợ. Hệ thống sẽ kiểm tra lại sau 3 giây.';

            this.checkingCancelStatus = true;

            setTimeout(() => {
              this.checkDebtStatusAfterCancel();
            }, 3000);
          }

          this.$bvToast.toast(errorMessage, {
            title: errorTitle,
            variant: variant,
            solid: true,
            autoHideDelay: 8000,
            toaster: 'b-toaster-top-right',
            headerClass: variant === 'danger' ? 'text-danger' : 'text-warning',
            bodyClass: 'text-dark'
          });
        })
        .finally(() => {
          this.loading = false;
        });
    },

    // Refund related methods
    getRefundStatusClass(status) {
      const classes = {
        'pending': 'kt-badge kt-badge--warning kt-badge--inline',
        'completed': 'kt-badge kt-badge--success kt-badge--inline',
        'failed': 'kt-badge kt-badge--danger kt-badge--inline'
      };
      return classes[status] || 'kt-badge kt-badge--dark kt-badge--inline';
    },

    getRefundStatusLabel(status) {
      const labels = {
        'pending': 'Đang xử lý',
        'completed': 'Đã hoàn thành',
        'failed': 'Thất bại'
      };
      return labels[status] || 'Không xác định';
    },

    getRefundMethodLabel(method) {
      const labels = {
        'wallet': 'Ví sinh viên',
        'bank_transfer': 'Chuyển khoản',
        'cash': 'Tiền mặt'
      };
      return labels[method] || 'Không xác định';
    },

    viewRefundDetail(refund) {
      this.selectedRefund = refund;
      this.showRefundDetailModal = true;
    },

    retryRefund(refundId) {
      if (!confirm('Bạn có chắc chắn muốn thử lại hoàn tiền này?')) {
        return;
      }

      this.loading = true;

      axios.post(`/api/v1/debts/refunds/${refundId}/retry`)
        .then((response) => {
          this.$bvToast.toast('Đã gửi yêu cầu thử lại hoàn tiền', {
            title: '✅ Thành công',
            variant: 'success',
            solid: true,
            autoHideDelay: 5000
          });

          // Reload debt detail to get updated refund info
          this.loadDebtDetail();
        })
        .catch((error) => {
          let errorMessage = 'Không thể thử lại hoàn tiền';

          if (error.response && error.response.data && error.response.data.message) {
            errorMessage = error.response.data.message;
          }

          this.$bvToast.toast(errorMessage, {
            title: '❌ Lỗi',
            variant: 'danger',
            solid: true,
            autoHideDelay: 8000
          });
        })
        .finally(() => {
          this.loading = false;
        });
    }
  }
}
</script>
