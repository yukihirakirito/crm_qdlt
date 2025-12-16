<template>
  <div>
    <div v-if="loading" class="text-center">
      <div class="kt-spinner kt-spinner--sm kt-spinner--success"></div>
      Đang tải chi tiết tracking...
    </div>
    
    <div v-else>
      <!-- Refund Info -->
      <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__head">
          <div class="kt-portlet__head-label">
            <h3 class="kt-portlet__head-title">Thông tin hoàn tiền</h3>
          </div>
        </div>
        <div class="kt-portlet__body">
          <div class="row" v-if="refund">
            <div class="col-md-6">
              <table class="table table-borderless">
                <tr>
                  <td><strong>ID hoàn tiền:</strong></td>
                  <td>{{ refund.id }}</td>
                </tr>
                <tr>
                  <td><strong>Mã sinh viên:</strong></td>
                  <td>{{ refund.user_code }}</td>
                </tr>
                <tr>
                  <td><strong>ID công nợ:</strong></td>
                  <td>{{ refund.debt_id }}</td>
                </tr>
                <tr>
                  <td><strong>Số tiền hoàn:</strong></td>
                  <td>{{ formatCurrency(refund.refund_amount) }}</td>
                </tr>
              </table>
            </div>
            <div class="col-md-6">
              <table class="table table-borderless">
                <tr>
                  <td><strong>Phương thức:</strong></td>
                  <td>
                    <span class="kt-badge kt-badge--inline" :class="getMethodClass(refund.refund_method)">
                      {{ getMethodLabel(refund.refund_method) }}
                    </span>
                  </td>
                </tr>
                <tr>
                  <td><strong>Trạng thái:</strong></td>
                  <td>
                    <span class="kt-badge kt-badge--inline" :class="getStatusClass(refund.refund_status)">
                      {{ getStatusLabel(refund.refund_status) }}
                    </span>
                  </td>
                </tr>
                <tr>
                  <td><strong>Lý do hoàn tiền:</strong></td>
                  <td>{{ refund.refund_reason }}</td>
                </tr>
                <tr>
                  <td><strong>Ngày tạo:</strong></td>
                  <td>{{ formatDate(refund.created_at) }}</td>
                </tr>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Tracking Steps -->
      <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__head">
          <div class="kt-portlet__head-label">
            <h3 class="kt-portlet__head-title">Chi tiết quá trình xử lý</h3>
          </div>
        </div>
        <div class="kt-portlet__body">
          <div class="kt-timeline-v2">
            <div class="kt-timeline-v2__items" v-if="trackingSteps.length > 0">
              <div 
                v-for="(step, index) in trackingSteps" 
                :key="step.id"
                class="kt-timeline-v2__item"
              >
                <span class="kt-timeline-v2__item-time">{{ formatDate(step.created_at) }}</span>
                <div class="kt-timeline-v2__item-cricle">
                  <i class="fa" :class="getStepIcon(step.step_status)"></i>
                </div>
                <div class="kt-timeline-v2__item-text">
                  <div class="kt-timeline-v2__item-text-title">
                    {{ getStepLabel(step.tracking_step) }}
                    <span class="kt-badge kt-badge--inline ml-2" :class="getStepStatusClass(step.step_status)">
                      {{ getStepStatusLabel(step.step_status) }}
                    </span>
                  </div>
                  <div class="kt-timeline-v2__item-text-subtitle">
                    {{ step.step_description }}
                  </div>
                  
                  <!-- Step Details -->
                  <div v-if="step.notes || step.error_message" class="mt-2">
                    <div v-if="step.notes" class="alert alert-info">
                      <strong>Ghi chú:</strong> {{ step.notes }}
                    </div>
                    <div v-if="step.error_message" class="alert alert-danger">
                      <strong>Lỗi:</strong> {{ step.error_message }}
                      <div v-if="step.error_details" class="mt-1">
                        <small>{{ step.error_details }}</small>
                      </div>
                    </div>
                  </div>

                  <!-- Timing Info -->
                  <div class="mt-2">
                    <small class="text-muted">
                      <i class="la la-clock-o"></i>
                      <span v-if="step.started_at">Bắt đầu: {{ formatDate(step.started_at) }}</span>
                      <span v-if="step.completed_at" class="ml-3">Hoàn thành: {{ formatDate(step.completed_at) }}</span>
                      <span v-if="step.duration_seconds" class="ml-3">Thời gian: {{ formatDuration(step.duration_seconds) }}</span>
                      <span v-if="step.retry_count > 0" class="ml-3 text-warning">Thử lại: {{ step.retry_count }} lần</span>
                    </small>
                  </div>

                  <!-- Step Data -->
                  <div v-if="step.step_data && Object.keys(step.step_data).length > 0" class="mt-2">
                    <button 
                      class="btn btn-sm btn-light" 
                      @click="toggleStepData(step.id)"
                      type="button"
                    >
                      <i class="la la-code"></i> Xem dữ liệu chi tiết
                    </button>
                    <div v-if="expandedSteps.includes(step.id)" class="mt-2">
                      <pre class="bg-light p-2 small">{{ JSON.stringify(step.step_data, null, 2) }}</pre>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div v-else class="text-center text-muted">
              Không có dữ liệu tracking
            </div>
          </div>
        </div>
      </div>

      <!-- Actions -->
      <div class="text-right">
        <button @click="$emit('close')" class="btn btn-secondary">
          <i class="la la-times"></i> Đóng
        </button>
        <button v-if="refund && refund.refund_status === 'failed'" @click="retryRefund" class="btn btn-warning ml-2">
          <i class="la la-refresh"></i> Thử lại hoàn tiền
        </button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    refundId: {
      type: [Number, String],
      required: true
    }
  },
  data() {
    return {
      refund: null,
      trackingSteps: [],
      loading: false,
      expandedSteps: []
    };
  },
  mounted() {
    this.loadData();
  },
  methods: {
    loadData() {
      this.loading = true;
      
      Promise.all([
        this.loadRefundInfo(),
        this.loadTrackingSteps()
      ]).finally(() => {
        this.loading = false;
      });
    },
    loadRefundInfo() {
      return axios.get(`/api/v1/debt-refunds/${this.refundId}`)
        .then(response => {
          if (response.data.success) {
            this.refund = response.data.data;
          }
        })
        .catch(error => {
          console.error('Error loading refund info:', error);
        });
    },
    loadTrackingSteps() {
      return axios.get(`/api/v1/debt-refunds/${this.refundId}/tracking`)
        .then(response => {
          if (response.data.success) {
            this.trackingSteps = response.data.data;
          }
        })
        .catch(error => {
          console.error('Error loading tracking steps:', error);
        });
    },
    toggleStepData(stepId) {
      const index = this.expandedSteps.indexOf(stepId);
      if (index > -1) {
        this.expandedSteps.splice(index, 1);
      } else {
        this.expandedSteps.push(stepId);
      }
    },
    retryRefund() {
      if (confirm('Bạn có chắc chắn muốn thử lại hoàn tiền này?')) {
        axios.post(`/api/v1/debt-refunds/${this.refundId}/retry`)
          .then(response => {
            if (response.data.success) {
              this.$bvToast.toast('Đã gửi yêu cầu thử lại hoàn tiền', {
                title: 'Thành công',
                variant: 'success',
                solid: true
              });
              this.loadData(); // Reload data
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
    formatDuration(seconds) {
      if (!seconds) return '';
      if (seconds < 60) return `${seconds} giây`;
      const minutes = Math.floor(seconds / 60);
      const remainingSeconds = seconds % 60;
      return `${minutes} phút ${remainingSeconds} giây`;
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
    },
    getStepLabel(step) {
      const labels = {
        'validation': 'Kiểm tra dữ liệu',
        'debt_check': 'Kiểm tra công nợ',
        'wallet_check': 'Kiểm tra ví sinh viên',
        'refund_calculation': 'Tính toán số tiền hoàn',
        'wallet_refund': 'Hoàn tiền vào ví',
        'debt_cancellation': 'Hủy công nợ',
        'notification': 'Gửi thông báo',
        'completion': 'Hoàn tất quy trình'
      };
      return labels[step] || step;
    },
    getStepStatusLabel(status) {
      const labels = {
        'pending': 'Chờ xử lý',
        'processing': 'Đang xử lý',
        'completed': 'Đã hoàn thành',
        'failed': 'Thất bại'
      };
      return labels[status] || status;
    },
    getStepStatusClass(status) {
      const classes = {
        'pending': 'kt-badge--secondary',
        'processing': 'kt-badge--warning',
        'completed': 'kt-badge--success',
        'failed': 'kt-badge--danger'
      };
      return classes[status] || 'kt-badge--secondary';
    },
    getStepIcon(status) {
      const icons = {
        'pending': 'fa-clock-o',
        'processing': 'fa-spinner fa-spin',
        'completed': 'fa-check',
        'failed': 'fa-times'
      };
      return icons[status] || 'fa-question';
    }
  }
}
</script>

<style scoped>
.kt-timeline-v2__item-cricle {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #f8f9fa;
  border: 2px solid #dee2e6;
}

.kt-timeline-v2__item-cricle i {
  font-size: 16px;
}

pre {
  max-height: 200px;
  overflow-y: auto;
}
</style>
