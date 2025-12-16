<template>
  <div class="kt-container kt-container--fluid kt-grid__item kt-grid__item--fluid">
    <!-- Header -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
      <div class="kt-container kt-container--fluid">
        <div class="kt-subheader__main">
          <h3 class="kt-subheader__title">Quản lý hoàn tiền công nợ</h3>
          <span class="kt-subheader__separator kt-hidden"></span>
          <div class="kt-subheader__breadcrumbs">
            <a href="#" class="kt-subheader__breadcrumbs-home">
              <i class="flaticon2-shelter"></i>
            </a>
            <span class="kt-subheader__breadcrumbs-separator"></span>
            <a href="/admin/debt" class="kt-subheader__breadcrumbs-link">Quản lý công nợ</a>
            <span class="kt-subheader__breadcrumbs-separator"></span>
            <span class="kt-subheader__breadcrumbs-link kt-subheader__breadcrumbs-link--active">Hoàn tiền</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="kt-content kt-grid__item kt-grid__item--fluid" id="kt_content">
      <div class="kt-container kt-container--fluid">
        
        <!-- Filters -->
        <div class="kt-portlet">
          <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
              <h3 class="kt-portlet__head-title">Bộ lọc</h3>
            </div>
          </div>
          <div class="kt-portlet__body">
            <div class="row">
              <div class="col-lg-3">
                <div class="form-group">
                  <label>Mã sinh viên:</label>
                  <input type="text" class="form-control" v-model="filters.user_code" placeholder="Nhập mã sinh viên">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label>Trạng thái hoàn tiền:</label>
                  <select class="form-control" v-model="filters.status">
                    <option value="">Tất cả</option>
                    <option value="pending">Đang xử lý</option>
                    <option value="completed">Đã hoàn thành</option>
                    <option value="failed">Thất bại</option>
                  </select>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label>Phương thức hoàn tiền:</label>
                  <select class="form-control" v-model="filters.method">
                    <option value="">Tất cả</option>
                    <option value="wallet">Ví sinh viên</option>
                    <option value="bank_transfer">Chuyển khoản</option>
                    <option value="cash">Tiền mặt</option>
                  </select>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label>&nbsp;</label>
                  <div>
                    <button @click="applyFilters" class="btn btn-primary">
                      <i class="la la-search"></i> Tìm kiếm
                    </button>
                    <button @click="resetFilters" class="btn btn-secondary ml-2">
                      <i class="la la-refresh"></i> Đặt lại
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Statistics -->
        <div class="row">
          <div class="col-lg-3">
            <div class="kt-widget24">
              <div class="kt-widget24__details">
                <div class="kt-widget24__info">
                  <h4 class="kt-widget24__title">Tổng số yêu cầu</h4>
                  <span class="kt-widget24__desc">Hoàn tiền</span>
                </div>
                <span class="kt-widget24__stats kt-font-brand">{{ statistics.total_refunds || 0 }}</span>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="kt-widget24">
              <div class="kt-widget24__details">
                <div class="kt-widget24__info">
                  <h4 class="kt-widget24__title">Đã hoàn thành</h4>
                  <span class="kt-widget24__desc">Yêu cầu</span>
                </div>
                <span class="kt-widget24__stats kt-font-success">{{ statistics.completed_refunds || 0 }}</span>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="kt-widget24">
              <div class="kt-widget24__details">
                <div class="kt-widget24__info">
                  <h4 class="kt-widget24__title">Đang xử lý</h4>
                  <span class="kt-widget24__desc">Yêu cầu</span>
                </div>
                <span class="kt-widget24__stats kt-font-warning">{{ statistics.pending_refunds || 0 }}</span>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="kt-widget24">
              <div class="kt-widget24__details">
                <div class="kt-widget24__info">
                  <h4 class="kt-widget24__title">Tổng số tiền</h4>
                  <span class="kt-widget24__desc">Đã hoàn</span>
                </div>
                <span class="kt-widget24__stats kt-font-info">{{ formatCurrency(statistics.total_amount || 0) }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Refunds List -->
        <div class="kt-portlet">
          <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
              <h3 class="kt-portlet__head-title">Danh sách hoàn tiền</h3>
            </div>
          </div>
          <div class="kt-portlet__body">
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Mã SV</th>
                    <th>Công nợ</th>
                    <th>Số tiền hoàn</th>
                    <th>Phương thức</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="loading">
                    <td colspan="8" class="text-center">
                      <div class="kt-spinner kt-spinner--sm kt-spinner--success"></div>
                      Đang tải...
                    </td>
                  </tr>
                  <tr v-else-if="refunds.length === 0">
                    <td colspan="8" class="text-center text-muted">Không có dữ liệu</td>
                  </tr>
                  <tr v-else v-for="refund in refunds" :key="refund.id">
                    <td>{{ refund.id }}</td>
                    <td>{{ refund.user_code }}</td>
                    <td>{{ refund.debt_id }}</td>
                    <td>{{ formatCurrency(refund.refund_amount) }}</td>
                    <td>
                      <span class="kt-badge kt-badge--inline" :class="getMethodClass(refund.refund_method)">
                        {{ getMethodLabel(refund.refund_method) }}
                      </span>
                    </td>
                    <td>
                      <span class="kt-badge kt-badge--inline" :class="getStatusClass(refund.refund_status)">
                        {{ getStatusLabel(refund.refund_status) }}
                      </span>
                    </td>
                    <td>{{ formatDate(refund.created_at) }}</td>
                    <td>
                      <button @click="viewTracking(refund.id)" class="btn btn-sm btn-primary" title="Xem chi tiết tracking">
                        <i class="la la-eye"></i>
                      </button>
                      <button v-if="refund.refund_status === 'failed'" @click="retryRefund(refund.id)" class="btn btn-sm btn-warning ml-1" title="Thử lại">
                        <i class="la la-refresh"></i>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <div class="row" v-if="totalRows > 0">
              <div class="col-sm-12 col-md-5">
                <div class="dataTables_info">
                  Hiển thị {{ ((currentPage - 1) * perPage) + 1 }} đến {{ Math.min(currentPage * perPage, totalRows) }} trong tổng số {{ totalRows }} bản ghi
                </div>
              </div>
              <div class="col-sm-12 col-md-7">
                <div class="dataTables_paginate">
                  <b-pagination
                    v-model="currentPage"
                    :total-rows="totalRows"
                    :per-page="perPage"
                    @change="changePage"
                    class="justify-content-end"
                    size="sm"
                  ></b-pagination>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tracking Detail Modal -->
    <b-modal v-model="showTrackingModal" title="Chi tiết tracking hoàn tiền" size="xl" hide-footer>
      <refund-tracking-detail v-if="selectedRefundId" :refund-id="selectedRefundId" @close="showTrackingModal = false" />
    </b-modal>
  </div>
</template>

<script>
export default {
  data() {
    return {
      refunds: [],
      statistics: {},
      loading: false,
      filters: {
        user_code: '',
        status: '',
        method: ''
      },
      currentPage: 1,
      perPage: 10,
      totalRows: 0,
      showTrackingModal: false,
      selectedRefundId: null
    };
  },
  mounted() {
    this.loadRefunds();
    this.loadStatistics();
  },
  methods: {
    loadRefunds() {
      this.loading = true;
      
      const params = {
        page: this.currentPage,
        per_page: this.perPage,
        ...this.filters
      };

      axios.get('/api/v1/debt-refunds', { params })
        .then(response => {
          if (response.data.success) {
            this.refunds = response.data.data.data || [];
            this.totalRows = response.data.data.total || 0;
          }
        })
        .catch(error => {
          console.error('Error loading refunds:', error);
          this.$bvToast.toast('Không thể tải danh sách hoàn tiền', {
            title: 'Lỗi',
            variant: 'danger',
            solid: true
          });
        })
        .finally(() => {
          this.loading = false;
        });
    },
    loadStatistics() {
      axios.get('/api/v1/debt-refunds/statistics')
        .then(response => {
          if (response.data.success) {
            this.statistics = response.data.data;
          }
        })
        .catch(error => {
          console.error('Error loading statistics:', error);
        });
    },
    applyFilters() {
      this.currentPage = 1;
      this.loadRefunds();
    },
    resetFilters() {
      this.filters = {
        user_code: '',
        status: '',
        method: ''
      };
      this.currentPage = 1;
      this.loadRefunds();
    },
    changePage(page) {
      this.currentPage = page;
      this.loadRefunds();
    },
    viewTracking(refundId) {
      this.selectedRefundId = refundId;
      this.showTrackingModal = true;
    },
    retryRefund(refundId) {
      if (confirm('Bạn có chắc chắn muốn thử lại hoàn tiền này?')) {
        axios.post(`/api/v1/debt-refunds/${refundId}/retry`)
          .then(response => {
            if (response.data.success) {
              this.$bvToast.toast('Đã gửi yêu cầu thử lại hoàn tiền', {
                title: 'Thành công',
                variant: 'success',
                solid: true
              });
              this.loadRefunds();
            }
          })
          .catch(error => {
            console.error('Error retrying refund:', error);
            this.$bvToast.toast('Không thể thử lại hoàn tiền', {
              title: 'Lỗi',
              variant: 'danger',
              solid: true
            });
          });
      }
    },
    formatCurrency(value) {
      if (value === null || value === undefined || isNaN(value)) {
        return '0 ₫';
      }
      const roundedValue = Math.round(value);
      return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
      }).format(roundedValue);
    },
    formatDate(dateString) {
      if (!dateString) return '';
      return new Date(dateString).toLocaleString('vi-VN');
    },
    getStatusLabel(status) {
      const labels = {
        'pending': 'Đang xử lý',
        'completed': 'Đã hoàn thành',
        'failed': 'Thất bại'
      };
      return labels[status] || status;
    },
    getStatusClass(status) {
      const classes = {
        'pending': 'kt-badge--warning',
        'completed': 'kt-badge--success',
        'failed': 'kt-badge--danger'
      };
      return classes[status] || 'kt-badge--secondary';
    },
    getMethodLabel(method) {
      const labels = {
        'wallet': 'Ví sinh viên',
        'bank_transfer': 'Chuyển khoản',
        'cash': 'Tiền mặt'
      };
      return labels[method] || method;
    },
    getMethodClass(method) {
      const classes = {
        'wallet': 'kt-badge--info',
        'bank_transfer': 'kt-badge--primary',
        'cash': 'kt-badge--success'
      };
      return classes[method] || 'kt-badge--secondary';
    }
  },
  components: {
    'refund-tracking-detail': () => import('./RefundTrackingDetail.vue')
  }
}
</script>
