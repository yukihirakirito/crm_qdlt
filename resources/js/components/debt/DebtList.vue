<template>
  <div class="kt-container kt-container--fluid kt-grid__item kt-grid__item--fluid">
    <!-- Create, Export, Payment, Cancel Modals -->
    <b-modal v-model="showCreateForm" title="Tạo công nợ mới" size="lg" hide-footer no-close-on-backdrop no-close-on-esc hide-header-close>
      <debt-create-form :terms="terms" @debt-created="onDebtCreated" @cancel="showCreateForm = false" />
    </b-modal>

    <b-modal v-model="showExportForm" title="Xuất dữ liệu công nợ" size="lg" hide-footer no-close-on-backdrop no-close-on-esc hide-header-close>
      <debt-export-form :current-filters="filters" @cancel="showExportForm = false" />
    </b-modal>

    <b-modal v-model="showImportModal" title="Import công nợ từ Excel" size="xl" hide-footer no-close-on-backdrop no-close-on-esc>
      <template #modal-header="{ close }">
        <h4 class="modal-title">
          <i class="la la-file-excel text-success"></i>
          Tải lên công nợ từ Excel
        </h4>
        <button type="button" class="btn-close" @click="close()" aria-label="Close">
          <i class="la la-times"></i>
        </button>
      </template>
      <debt-import @import-completed="onImportCompleted" @cancel="showImportModal = false" />
    </b-modal>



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
                {{ selectedDebt && selectedDebt.status === 1 ? 'Hủy công nợ và hoàn tiền' : 'Hủy công nợ' }}
              </h4>
              <p class="text-muted mb-0">Thao tác này không thể hoàn tác</p>
            </div>
          </div>
        </div>
      </template>

      <!-- Debt Information Card -->
      <div class="kt-portlet kt-portlet--mobile mb-4" v-if="selectedDebt">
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
                  <span class="kt-widget24__desc">{{ selectedDebt.user_code }}</span>
                </div>
              </div>
            </div>
            <div class="col-6">
              <div class="kt-widget24">
                <div class="kt-widget24__details">
                  <span class="kt-widget24__title">Số tiền</span>
                  <span class="kt-widget24__desc kt-font-bold">{{ formatCurrency(selectedDebt.amount) }}</span>
                </div>
              </div>
            </div>
            <div class="col-6">
              <div class="kt-widget24">
                <div class="kt-widget24__details">
                  <span class="kt-widget24__title">Đã thanh toán</span>
                  <span class="kt-widget24__desc kt-font-success">{{ formatCurrency(selectedDebt.paid_amount || 0) }}</span>
                </div>
              </div>
            </div>
            <div class="col-6">
              <div class="kt-widget24">
                <div class="kt-widget24__details">
                  <span class="kt-widget24__title">Trạng thái</span>
                  <span class="kt-widget24__desc" :class="getStatusClass(selectedDebt.status)">
                    {{ getStatusLabel(selectedDebt.status) }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Refund Warning for Paid Debts -->
      <!-- <div v-if="selectedDebt && selectedDebt.status === 1" class="alert alert-warning alert-solid-warning">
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
            <span class="kt-font-success kt-font-bold">{{ formatCurrency(selectedDebt.paid_amount || selectedDebt.amount) }}</span>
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
          :class="{ 'is-invalid': cancelReason.length > 0 && cancelReason.length < 5 }"
          v-model="cancelReason"
          rows="4"
          required
          placeholder="Vui lòng nhập lý do chi tiết cho việc hủy công nợ này..."
          :disabled="loading"
        ></textarea>
        <div v-if="cancelReason.length > 0 && cancelReason.length < 5" class="invalid-feedback">
          Lý do hủy phải có ít nhất 5 ký tự. Hiện tại: {{ cancelReason.length }}/5 ký tự.
        </div>
        <div class="form-text text-muted">
          Lý do này sẽ được lưu vào hệ thống để kiểm tra sau này. (Tối thiểu 5 ký tự)
        </div>
      </div>

      <!-- Refund Option for Paid Debts - COMMENTED OUT -->
      <!--
      <div v-if="selectedDebt && selectedDebt.status === 1" class="form-group">
        <div class="kt-checkbox-list">
          <label class="kt-checkbox kt-checkbox--bold kt-checkbox--brand">
            <input type="checkbox" v-model="shouldRefund" :disabled="loading">
            <span></span>
            <strong>Hoàn tiền về ví sinh viên</strong>
          </label>
        </div>
        <div class="form-text text-warning">
          <i class="la la-exclamation-triangle"></i>
          <strong>Lưu ý:</strong> Mặc định không hoàn tiền vì sinh viên đã sử dụng dịch vụ.
          Chỉ chọn hoàn tiền trong các trường hợp đặc biệt (lỗi hệ thống, dịch vụ không cung cấp được, v.v.)
        </div>
      </div>
      -->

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
          <!-- {{ loading ? 'Đang xử lý...' : (selectedDebt && selectedDebt.status === 1 ? 'Xác nhận hủy và hoàn tiền' : 'Xác nhận hủy công nợ') }} -->
             {{ loading ? 'Đang xử lý...' : 'Xác nhận hủy công nợ' }}
        </button>
      </div>
    </b-modal>

    <div class="kt-portlet kt-portlet--mobile">
      <div class="kt-portlet__head kt-portlet__head--lg">
        <div class="kt-portlet__head-label">
          <span class="kt-portlet__head-icon"><i class="kt-font-brand flaticon2-line-chart"></i></span>
          <h3 class="kt-portlet__head-title">Danh sách công nợ</h3>
        </div>
        <div class="kt-portlet__head-toolbar">
          <div class="kt-portlet__head-actions">
            <button @click="showExportForm = true" class="btn btn-brand btn-elevate btn-icon-sm mr-2">
              <i class="la la-download"></i> Xuất Excel
            </button>
            <button @click="showImportModal = true" class="btn btn-brand btn-elevate btn-icon-sm ml-2">
              <i class="la la-upload"></i> Import Excel
            </button>
            <button @click="showCreateForm = true" class="btn btn-brand btn-elevate btn-icon-sm">
              <i class="la la-plus"></i> Tạo công nợ
            </button>
          </div>
        </div>
      </div>

      <div class="kt-portlet__body">
        <!-- Search -->
        <div class="kt-form kt-form--label-right kt-margin-t-20 kt-margin-b-10">
          <div class="row align-items-center">
            <div class="col-md-3">
              <input type="text" class="form-control" placeholder="Tìm kiếm..." v-model="filters.keyword" @input="applyFilters">
            </div>
            <div class="col-md-3">
              <select class="form-control" v-model="filters.term_id" @change="applyFilters">
                <option value="">Tất cả kỳ học</option>
                <option v-for="term in terms" :key="term.id" :value="term.id">
                  {{ term.term_name }}
                </option>
              </select>
            </div>
            <div class="col-md-3">
              <select class="form-control" v-model="filters.status" @change="applyFilters">
                <option value="">Tất cả trạng thái</option>
                <option value="0">Chưa thanh toán</option>
                <option value="1">Đã thanh toán</option>
                <option value="2">Đã hủy</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Loading -->
        <div v-if="loading" class="d-flex justify-content-center my-5">
          <div class="spinner-border text-primary" role="status"><span class="sr-only">Đang tải...</span></div>
        </div>

        <!-- Data Table -->
        <div v-else>
          <div v-if="debts.length === 0" class="alert alert-warning">Không có dữ liệu công nợ nào được tìm thấy.</div>
          <div v-else class="table-responsive">
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Mã SV</th>
                  <th>Kỳ học</th>
                  <th>Loại phí</th>
                  <th>Số tiền</th>
                  <th>Trạng thái</th>
                  <th>Thao tác</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="debt in debts" :key="debt.id">
                  <td>{{ debt.id }}</td>
                  <td>{{ debt.user_code || 'N/A' }}</td>
                  <td>{{ debt.term_name || 'N/A' }}</td>
                  <td>{{ debt.fee_type?.name || debt.fee_type_name || 'N/A' }}</td>
                  <td>{{ formatCurrency(debt.amount) }}</td>
                  <td><span :class="getStatusClass(debt.status)">{{ getStatusLabel(debt.status) }}</span></td>
                  <td>
                    <button @click="viewDetail(debt.id)" class="btn btn-sm btn-primary" title="Xem chi tiết"><i class="la la-eye"></i></button>
                    <!-- Nút thanh toán chi tiết chỉ hiện khi chờ thanh toán -->
                    <button v-if="debt.status === 0" @click="goToPaymentForm(debt.id)" class="btn btn-sm btn-info" title="Thanh toán">
                      <i class="la la-credit-card"></i>
                    </button>
                    <!-- Cho phép hủy công nợ ở mọi trạng thái trừ đã hủy -->
                    <button v-if="debt.status !== 3" @click="showCancelForm(debt.id)" class="btn btn-sm btn-danger" title="Hủy công nợ">
                      <i class="la la-times-circle"></i>
                      Hủy
                    </button>
                    
                    <!-- <button v-if="debt.status !== 3" @click="showCancelForm(debt.id)" class="btn btn-sm btn-danger" :title="debt.status === 1 ? 'Hủy công nợ và hoàn tiền vào ví sinh viên' : 'Hủy công nợ'">
                      <i class="la la-times-circle"></i>
                      {{ debt.status === 1 ? 'Hủy & Hoàn tiền' : 'Hủy' }}
                    </button>  -->
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination Info -->
          <div class="row mt-3">
            <div class="col-md-6">
              <div class="kt-datatable__pager-info">
                <span class="kt-datatable__pager-detail">
                  Hiển thị {{ ((currentPage - 1) * perPage) + 1 }} đến {{ Math.min(currentPage * perPage, totalRows) }}
                  trong tổng số {{ totalRows }} bản ghi
                </span>
              </div>
            </div>
            <div class="col-md-6">
              <!-- Pagination -->
              <b-pagination
                v-model="currentPage"
                :total-rows="totalRows"
                :per-page="perPage"
                aria-controls="debt-table"
                align="right"
                size="sm"
                @change="changePage"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      debts: [],
      terms: [],
      loading: false,
      filters: {
        keyword: '',
        term_id: '',
        status: ''
      },
      currentPage: 1,
      perPage: 10,
      totalRows: 0,
      showCreateForm: false,
      showExportForm: false,
      showImportModal: false,

      showCancelModal: false,
      selectedDebtId: null,
      selectedDebt: null,
      cancelReason: '',
      shouldRefund: false,
      loading: false
    };
  },
  mounted() {
    this.getTerms();
    this.loadDebts();
  },
  methods: {
    getTerms() {
      // Use window.axios to handle interceptor properly
      const axiosInstance = window.axios || axios;

      axiosInstance.get("/api/v1/debts/import/reference-data")
        .then(data => {
          if (data && data.success && Array.isArray(data.terms)) {
            this.terms = data.terms;
          } else {
            this.terms = [];
          }
        })
        .catch(error => {
          console.error('Error loading terms:', error);
          this.terms = [];
        });
    },
    loadDebts() {
      this.loading = true;
      // Đảm bảo tất cả filters được gửi đi, bao gồm cả khi chuyển trang
      const params = {
        page: this.currentPage,
        per_page: this.perPage,
        keyword: this.filters.keyword || '',
        term_id: this.filters.term_id || '',
        status: this.filters.status || ''
      };

      // Use window.axios to handle interceptor properly
      const axiosInstance = window.axios || axios;

      axiosInstance.get('/api/v1/debts', { params })
        .then(data => {
          // Process debts API response

          // Due to interceptor, we get data directly (not response.data)
          if (Array.isArray(data)) {
            // Simple array response (no pagination)
            this.debts = data.map(d => this.normalizeDebt(d));
            this.totalRows = data.length;
          } else if (data && typeof data === 'object') {
            // Paginated response - data is already the response body due to interceptor
            if (Array.isArray(data.data)) {
              this.debts = data.data.map(d => this.normalizeDebt(d));
              this.totalRows = data.total || 0;
              this.currentPage = data.current_page || 1;
              this.perPage = data.per_page || 10;
            } else if (Array.isArray(data.debts)) {
              // Alternative structure
              this.debts = data.debts.map(d => this.normalizeDebt(d));
              this.totalRows = data.total || data.debts.length;
            } else {
              this.debts = [];
              this.totalRows = 0;
            }
          } else {
            this.debts = [];
            this.totalRows = 0;
          }


        })
        .catch(() => {
          this.debts = [];
          this.totalRows = 0;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    normalizeDebt(debt) {
      return {
        ...debt,
        user_name: debt.user_name || '',
        fee_type: debt.fee_type || { name: debt.fee_type_name || 'Unknown' }
      };
    },
    applyFilters() {
      this.currentPage = 1;
      this.loadDebts();
    },
    changePage(page) {
      this.currentPage = page;
      // Giữ lại filters khi chuyển trang
      this.loadDebts();
    },
    onDebtCreated() {
      this.showCreateForm = false;
      this.loadDebts();
    },

    onImportCompleted() {
      // this.showImportModal = false;
      this.loadDebts();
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

      if (this.cancelReason.trim().length < 5) {
        this.$bvToast.toast('Lý do hủy phải có ít nhất 5 ký tự', {
          title: 'Thông tin không hợp lệ',
          variant: 'warning',
          solid: true
        });
        return;
      }

      // Hiển thị loading
      this.loading = true;

      axios.post(`/api/v1/debts/${this.selectedDebtId}/cancel`, {
        reason: this.cancelReason,
        should_refund: this.shouldRefund
      }, {
        timeout: 60000 // Tăng timeout lên 60 giây
      })
        .then((response) => {
          // Hiển thị thông báo thành công trước khi reset state
          const message = response.data.message || 'Công nợ đã được hủy thành công!';

          this.$bvToast.toast(message, {
            title: '✅ Hủy công nợ thành công',
            variant: 'success',
            solid: true,
            autoHideDelay: 5000,
            toaster: 'b-toaster-top-right',
            headerClass: 'text-success',
            bodyClass: 'text-dark'
          });

          // Reset state và reload data
          this.showCancelModal = false;
          this.cancelReason = '';
          this.selectedDebt = null;
          this.selectedDebtId = null;
          this.loadDebts();
        })
        .catch((error) => {
          console.error('Cancel debt error:', error);

          let errorMessage = 'Yêu cầu hủy công nợ đang được xử lý. Vui lòng kiểm tra lại sau ít phút.';
          let errorTitle = '⏳ Đang xử lý';
          let variant = 'warning';

          // Kiểm tra nếu là lỗi timeout
          if (error.code === 'ECONNABORTED' || error.message.includes('timeout')) {
            errorMessage = 'Yêu cầu hủy công nợ đang được xử lý. Danh sách sẽ tự động cập nhật sau 5 giây.';

            // Tự động reload sau 5 giây
            setTimeout(() => {
              this.loadDebts();
            }, 5000);

          } else if (error.response && error.response.status === 422) {
            // Xử lý lỗi validation
            if (error.response.data && error.response.data.errors) {
              // Laravel validation errors
              const validationErrors = error.response.data.errors;
              if (validationErrors.reason) {
                errorMessage = validationErrors.reason[0];
              } else {
                errorMessage = 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.';
              }
            } else if (error.response.data && error.response.data.message) {
              errorMessage = error.response.data.message;
            } else {
              errorMessage = 'Lý do hủy phải có ít nhất 5 ký tự.';
            }
            errorTitle = '⚠️ Thông tin không hợp lệ';
            variant = 'warning';
          } else if (error.response && error.response.data && error.response.data.message) {
            errorMessage = error.response.data.message;
            errorTitle = '❌ Lỗi hủy công nợ';
            variant = 'danger';
          } else {
            // Có thể là lỗi network, vẫn có khả năng đã xử lý thành công
            errorMessage = 'Không thể xác nhận trạng thái hủy công nợ. Danh sách sẽ cập nhật sau 3 giây.';

            setTimeout(() => {
              this.loadDebts();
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
    viewDetail(id) {
      window.location.href = `/admin/debt/${id}/detail`;
    },
    goToPaymentForm(id) {
      window.location.href = `/admin/debt/${id}/payment`;
    },
    showCancelForm(id) {
      this.selectedDebtId = id;
      this.selectedDebt = this.debts.find(debt => debt.id === id);
      this.cancelReason = '';
      // Mặc định hoàn tiền nếu công nợ đã thanh toán
      this.shouldRefund = this.selectedDebt && this.selectedDebt.status === 1;
      this.showCancelModal = true;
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
    getStatusLabel(status) {
      switch (status) {
        case 0: return 'Chờ thanh toán';
        case 1: return 'Đã thanh toán';
        case 3: return 'Đã hủy';
        default: return 'Không xác định';
      }
    },
    getStatusClass(status) {
      switch (status) {
        case 0: return 'kt-badge kt-badge--warning kt-badge--inline';  // Chờ thanh toán - Vàng
        case 1: return 'kt-badge kt-badge--success kt-badge--inline';  // Đã thanh toán - Xanh lá
        case 3: return 'kt-badge kt-badge--danger kt-badge--inline';   // Đã hủy - Đỏ
        default: return 'kt-badge kt-badge--dark kt-badge--inline';
      }
    }
  },
  components: {
    'debt-create-form': () => import('./DebtCreateForm.vue'),
    'debt-export-form': () => import('./DebtExportForm.vue'),
    'debt-payment-form': () => import('./DebtPaymentForm.vue')
  }
}
</script>
