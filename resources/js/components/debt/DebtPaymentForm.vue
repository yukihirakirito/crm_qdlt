<template>
  <div>
    <div v-if="loading" class="text-center p-5">
      <div class="spinner-border" role="status">
        <span class="sr-only">Đang tải...</span>
      </div>
    </div>
    <div v-else>
      <div v-if="error" class="alert alert-danger">
        {{ error }}
      </div>

      <div v-else>
        <div class="kt-widget12">
          <div class="kt-widget12__content">
            <div class="kt-widget12__item">
              <div class="kt-widget12__info">
                <span class="kt-widget12__desc">Mã sinh viên</span>
                <span class="kt-widget12__value">{{ debt.user_code }}</span>
              </div>
              <div class="kt-widget12__info">
                <span class="kt-widget12__desc">Loại phí</span>
                <span class="kt-widget12__value">{{ debt.fee_type }}</span>
              </div>
            </div>
            <div class="kt-widget12__item">
              <div class="kt-widget12__info">
                <span class="kt-widget12__desc">Kỳ học</span>
                <span class="kt-widget12__value">{{ debt.term ? debt.term.name : '' }}</span>
              </div>
              <div class="kt-widget12__info">
                <span class="kt-widget12__desc">Số tiền</span>
                <span class="kt-widget12__value">{{ formatCurrency(debt.amount) }}</span>
              </div>
            </div>
            <div class="kt-widget12__item">
              <div class="kt-widget12__info">
                <span class="kt-widget12__desc">Ngày tạo</span>
                <span class="kt-widget12__value">{{ formatDateTime(debt.created_at) }}</span>
              </div>
              <div class="kt-widget12__info">
                <span class="kt-widget12__desc">Mô tả</span>
                <span class="kt-widget12__value">{{ debt.description || 'Không có mô tả' }}</span>
              </div>
            </div>
          </div>
        </div>

        <div class="kt-separator kt-separator--border-dashed kt-separator--space-lg"></div>

        <form @submit.prevent="submitPayment">
          <div class="form-group row">
            <label class="col-form-label col-lg-3 col-sm-12">Loại thanh toán <span class="text-danger">*</span></label>
            <div class="col-lg-9 col-md-9 col-sm-12">
              <select class="form-control" v-model="payment.payment_type" required @change="onPaymentTypeChange">
                <option value="">Chọn loại thanh toán</option>
                <option value="wallet">Thanh toán từ ví sinh viên</option>
                <option value="direct">Thanh toán trực tiếp (tiền mặt/chuyển khoản)</option>
              </select>
            </div>
          </div>

          <div v-if="payment.payment_type === 'direct'" class="form-group row">
            <label class="col-form-label col-lg-3 col-sm-12">Phương thức thanh toán <span class="text-danger">*</span></label>
            <div class="col-lg-9 col-md-9 col-sm-12">
              <select class="form-control" v-model="payment.payment_method" required>
                <option value="">Chọn phương thức</option>
                <option value="cash">Tiền mặt</option>
                <option value="bank_transfer">Chuyển khoản ngân hàng</option>
                <option value="credit_card">Thẻ tín dụng</option>
                <option value="other">Khác</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-form-label col-lg-3 col-sm-12">Mã giao dịch</label>
            <div class="col-lg-9 col-md-9 col-sm-12">
              <input type="text" class="form-control" v-model="payment.transaction_code" placeholder="Nhập mã giao dịch (nếu có)">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-form-label col-lg-3 col-sm-12">Ghi chú</label>
            <div class="col-lg-9 col-md-9 col-sm-12">
              <textarea class="form-control" v-model="payment.note" placeholder="Nhập ghi chú thanh toán (nếu có)"></textarea>
            </div>
          </div>

          <!-- Wallet Info -->
          <div v-if="payment.payment_type === 'wallet' && wallet" class="alert alert-info">
            <h6><i class="la la-wallet"></i> Thông tin ví sinh viên</h6>
            <p class="mb-1"><strong>Số dư hiện tại:</strong> {{ wallet.formatted_balance }}</p>
            <p class="mb-0" v-if="!canAffordPayment" style="color: #e74c3c;">
              <i class="la la-warning"></i> Số dư không đủ để thanh toán
            </p>
          </div>

          <div class="form-group row">
            <label class="col-form-label col-lg-3 col-sm-12">Số tiền thanh toán <span class="text-danger">*</span></label>
            <div class="col-lg-9 col-md-9 col-sm-12">
              <div class="input-group">
                <input
                  type="number"
                  class="form-control"
                  v-model="payment.amount"
                  required
                  readonly
                >
                <div class="input-group-append">
                  <span class="input-group-text">VNĐ</span>
                </div>
              </div>
              <span class="form-text text-info">
                <i class="la la-info-circle"></i>
                Chỉ được phép thanh toán đủ số tiền còn lại. Không hỗ trợ thanh toán một phần.
              </span>
              <span class="form-text text-muted">
                Số tiền cần thanh toán: {{ formatCurrency(debt.remaining_amount || debt.amount) }}
              </span>
            </div>
          </div>

          <div class="form-group row" v-if="useWallet">
            <label class="col-form-label col-lg-3 col-sm-12">Tài khoản ví</label>
            <div class="col-lg-9 col-md-9 col-sm-12">
              <div class="kt-widget12__info">
                <span class="kt-widget12__desc">Số dư ví</span>
                <span class="kt-widget12__value">{{ formatCurrency(walletBalance) }}</span>
              </div>
              <div v-if="walletBalance < payment.amount" class="alert alert-warning mt-3">
                Số dư ví không đủ để thanh toán. Vui lòng nạp thêm tiền hoặc chọn phương thức thanh toán khác.
              </div>
            </div>
          </div>

          <div class="text-right mt-4">
            <button type="button" class="btn btn-secondary mr-2" @click="cancel">Hủy</button>
            <button
              type="submit"
              class="btn btn-primary"
              :disabled="submitting || (useWallet && !canAffordPayment)"
            >
              <span v-if="submitting" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              {{ submitting ? 'Đang xử lý...' : 'Xác nhận thanh toán' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    debtId: {
      type: [Number, String],
      required: true
    }
  },
  data() {
    return {
      debt: {},
      payment: {
        payment_type: '',
        payment_method: '',
        invoice_id: '',
        note: '',
        amount: 0
      },
      wallet: null,
      loading: true,
      submitting: false,
      error: null
    }
  },
  computed: {
    useWallet() {
      return this.payment.payment_type === 'wallet';
    },
    canAffordPayment() {
      if (!this.useWallet || !this.wallet) return true;
      return this.wallet.balance >= this.payment.amount;
    }
  },
  mounted() {
    this.loadData();
  },
  watch: {
    debt: {
      handler(newDebt) {
        if (newDebt) {
          // Tự động set số tiền thanh toán = số tiền còn lại
          const remainingAmount = newDebt.remaining_amount || (newDebt.amount - newDebt.paid_amount) || newDebt.amount;
          this.payment.amount = remainingAmount;
        }
      },
      immediate: true
    }
  },
  methods: {
    loadData() {
      this.loading = true;
      this.error = null;

      // Lấy thông tin debt trước
      axios.get(`/api/v1/debts/${this.debtId}/detail`)
        .then(debtResponse => {
          // API trả về debt trực tiếp, không có data wrapper
          this.debt = debtResponse.data.debt || debtResponse.data.data || debtResponse.data;

          // Tính remaining_amount nếu chưa có
          if (!this.debt.remaining_amount) {
            this.debt.remaining_amount = (this.debt.amount || 0) - (this.debt.paid_amount || 0);
          }

          this.payment.amount = this.debt.remaining_amount || this.debt.amount;

          // Sau khi có debt, lấy thông tin wallet
          if (this.debt.user_code) {
            return axios.get(`/api/v1/wallet/balance/${this.debt.user_code}`);
          } else {
            return Promise.resolve({ data: { data: null } });
          }
        })
        .then(walletResponse => {
          // Kiểm tra response từ API wallet
          if (walletResponse.data.success) {
            this.wallet = walletResponse.data.data;
          } else {
            // Nếu không có ví, set wallet = null
            this.wallet = null;
            console.log('Wallet not found:', walletResponse.data.message);
          }
          this.loading = false;
        })

      .catch(error => {
        console.error('Error loading payment data:', error);
        this.error = 'Không thể tải dữ liệu thanh toán. Vui lòng thử lại.';
        this.loading = false;
      });
    },
    submitPayment() {
      if (!this.payment.payment_type) {
        alert('Vui lòng chọn loại thanh toán');
        return;
      }

      if (this.payment.payment_type === 'direct' && !this.payment.payment_method) {
        alert('Vui lòng chọn phương thức thanh toán');
        return;
      }

      const requiredAmount = this.debt.remaining_amount || this.debt.amount;
      if (this.payment.amount !== requiredAmount) {
        alert('Phải thanh toán đủ số tiền còn lại. Không được phép thanh toán một phần.');
        return;
      }

      if (this.useWallet && !this.canAffordPayment) {
        alert('Số dư ví không đủ để thực hiện thanh toán');
        return;
      }

      this.submitting = true;

      // Tự động set payment_method cho wallet payment
      if (this.payment.payment_type === 'wallet') {
        this.payment.payment_method = 'wallet';
      }

      axios.post(`/api/v1/debts/${this.debtId}/payment`, this.payment)
        .then(response => {
          this.submitting = false;
          this.$emit('payment-completed', response.data);
        })
        .catch(error => {
          this.submitting = false;
          console.error('Error processing payment:', error);

          if (error.response && error.response.data && error.response.data.message) {
            alert(error.response.data.message);
          } else {
            alert('Có lỗi xảy ra khi xử lý thanh toán. Vui lòng thử lại.');
          }
        });
    },
    onPaymentTypeChange() {
      // Reset payment method when payment type changes
      this.payment.payment_method = '';

      // Auto-set payment method for wallet
      if (this.payment.payment_type === 'wallet') {
        this.payment.payment_method = 'wallet';
      }
    },
    formatCurrency(value) {
      return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
    },
    formatDateTime(datetime) {
      return moment(datetime).format('DD/MM/YYYY HH:mm');
    },
    cancel() {
      this.$emit('cancel');
    }
  }
}
</script>
