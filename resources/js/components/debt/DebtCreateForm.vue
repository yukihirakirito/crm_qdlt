<template>
  <div>
    <loading :active.sync="isLoading" :can-cancel="true" :is-full-page="true"></loading>
    <form @submit.prevent="submitForm">
      <div class="form-group row">
        <label class="col-form-label col-lg-3 col-sm-12">Mã sinh viên <span class="text-danger">*</span></label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <input
            type="text"
            class="form-control"
            placeholder="Nhập mã sinh viên"
            v-model="form.user_code"
            :class="{ 'is-invalid': errors.user_code }"
            :disabled="submitting"
            required
          >
          <div v-if="errors.user_code" class="invalid-feedback">{{ errors.user_code[0] }}</div>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-form-label col-lg-3 col-sm-12">Kỳ học <span class="text-danger">*</span></label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <select
            class="form-control"
            v-model="form.term_id"
            :disabled="submitting"
            required
          >
            <option value="">Chọn kỳ học</option>
            <option v-for="term in terms" :key="term.id" :value="term.id">
              {{ term.term_name }}
            </option>
          </select>
          <div v-if="errors.term_id" class="invalid-feedback">{{ errors.term_id[0] }}</div>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-form-label col-lg-3 col-sm-12">Loại phí <span class="text-danger">*</span></label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <select
            class="form-control"
            v-model="form.fee_type"
            :class="{ 'is-invalid': errors.fee_type }"
            :disabled="submitting"
            required
          >
            <option value="">Chọn loại phí</option>
            <option v-for="feeType in feeTypes" :key="feeType.id" :value="feeType.code">
              {{ feeType.name }}
            </option>
          </select>
        </div>
      </div>

      <div class="form-group row" v-if="isStudyFeeType">
        <label class="col-form-label col-lg-3 col-sm-12">Môn học <span class="text-danger">*</span></label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <multiselect 
            id="subject_selected"
            class="custom-multiselect"
            v-model="form.subjects" 
            tag-placeholder="Add this as new tag" 
            placeholder="Chọn môn học" label="name"
            track-by="subject_code" 
            :options="subjects" 
            :multiple="true" 
            :taggable="true" 
          >
          </multiselect>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-form-label col-lg-3 col-sm-12">Mô tả</label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <textarea
            class="form-control"
            v-model="form.description"
            rows="3"
            placeholder="Nhập mô tả"
            :class="{ 'is-invalid': errors.description }"
            :disabled="submitting"
          ></textarea>
          <div v-if="errors.description" class="invalid-feedback">{{ errors.description[0] }}</div>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-form-label col-lg-3 col-sm-12">Số tiền gốc <span class="text-danger">*</span></label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <div v-if="isStudyFeeType">
            <input 
              type="number" 
              class="form-control" 
              v-model="form.original_amount" 
              disabled
            >
          </div>
          <div v-else>
            <input
              type="number"
              class="form-control"
              v-model="form.original_amount"
              placeholder="Nhập số tiền gốc"
              min="0"
              :class="{ 'is-invalid': errors.original_amount }"
              :disabled="submitting"
              required
            >
            <div v-if="errors.original_amount" class="invalid-feedback">{{ errors.original_amount[0] }}</div>
          </div>
          <span class="form-text text-muted">Số tiền trước khi áp dụng giảm giá</span>
        </div>
      </div>

      <!-- Discount Section -->
      <div class="form-group row">
        <label class="col-form-label col-lg-3 col-sm-12">Ưu đãi</label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <div class="row">
            <div class="col-md-6">
              <label class="form-label">Phần trăm (%)</label>
              <input
                type="number"
                class="form-control"
                v-model="form.discount_percentage"
                placeholder="0"
                min="0"
                max="100"
                step="0.01"
                :class="{ 'is-invalid': errors.discount_percentage }"
                :disabled="form.discount_amount > 0 || submitting"
              >
              <div v-if="errors.discount_percentage" class="invalid-feedback">{{ errors.discount_percentage[0] }}</div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Số tiền (VNĐ)</label>
              <input
                type="number"
                class="form-control"
                v-model="form.discount_amount"
                placeholder="0"
                min="0"
                :class="{ 'is-invalid': errors.discount_amount }"
                :disabled="form.discount_percentage > 0 || submitting"
              >
              <div v-if="errors.discount_amount" class="invalid-feedback">{{ errors.discount_amount[0] }}</div>
            </div>
          </div>
          <span class="form-text text-muted">Chọn một trong hai: phần trăm hoặc số tiền</span>
        </div>
      </div>

      <div class="form-group row" v-if="hasDiscount">
        <label class="col-form-label col-lg-3 col-sm-12">Lý do giảm giá</label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <input
            type="text"
            class="form-control"
            v-model="form.discount_reason"
            placeholder="Nhập lý do miễn giảm "
            :class="{ 'is-invalid': errors.discount_reason }"
            :disabled="submitting"
          >
          <div v-if="errors.discount_reason" class="invalid-feedback">{{ errors.discount_reason[0] }}</div>
        </div>
      </div>

      <!-- Final Amount Display -->
      <div class="form-group row" v-if="form.original_amount > 0">
        <label class="col-form-label col-lg-3 col-sm-12">Số tiền phải trả</label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <div class="alert alert-info">
            <strong>{{ formatCurrency(finalAmount) }}</strong>
            <span v-if="hasDiscount" class="ml-2">
              (Giảm {{ formatCurrency(discountAmount) }})
            </span>
          </div>
          <!-- Hidden field để gửi amount lên server -->
          <input type="hidden" v-model="form.amount" />
        </div>
      </div>

      <div class="text-right mt-4">
        <button type="button" class="btn btn-secondary mr-2" @click="cancel" :disabled="submitting">Hủy</button>
        <button type="submit" class="btn btn-primary" :disabled="submitting">
          <span v-if="submitting" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
          {{ submitting ? 'Đang xử lý...' : 'Tạo công nợ' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import Multiselect from "vue-multiselect";
import "vue-multiselect/dist/vue-multiselect.min.css";
export default {
  name: 'DebtCreateForm',
  components: {
    Loading,
    Multiselect
  },
  props: {
    terms: {
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      isLoading: false,
      form: {
        user_code: '',
        term_id: '',
        fee_type: '',
        subjects: [],
        description: '',
        original_amount: '',
        amount: 0, // Số tiền cuối cùng phải trả (sau discount)
        discount_percentage: 0,
        discount_amount: 0,
        discount_reason: '',
        // Các trường mới từ fee_details
        fee_id: null,
        ki_thu: 1,
        type_fee: null,
        version: 1
      },
      errors: {},
      submitting: false,
      options: {
        terms: []
      },
      feeTypes: [],
      subjects: [],
      array_fee_subject_type: ['HP', 'HL', 'TL'],
      total_subject_amount: 0,
      finalAmount: 0,
      discountAmount: 0
    }
  },
  mounted() {
    // No need to fetch terms separately as they're passed from parent
    // Only use local fetch if no terms were provided via props
    if (!this.terms || this.terms.length === 0) {
      this.getTerms();
    }
    // Lấy danh sách loại phí
    this.getFeeTypes();
  },
  computed: {
    hasDiscount() {
      return this.form.discount_percentage > 0 || this.form.discount_amount > 0;
    },
    isStudyFeeType() {
      // Kiểm tra xem loại phí có phải là học phí hay không
      return this.form.fee_type && this.array_fee_subject_type.includes(this.form.fee_type);
    },
  },
  watch: {
    "form.user_code" : function() {
      this.form.fee_type = '';
    },
    "form.fee_type" : function() {
      if(this.isStudyFeeType) {
        this.getFeeSubjectByStudent();
      }
    },
    "form.subjects" : function() { 
      this.handleMultiselectData(this.form.subjects);
    },
    "form.original_amount": function() {
      // Khi original_amount thay đổi, tính toán lại finalAmount
      this.calculateFinalAmount();
    },
    "form.discount_percentage": function() {
      // Khi discount_percentage thay đổi, tính toán lại finalAmount
      this.calculateFinalAmount();
    },
    "form.discount_amount": function() {
      // Khi discount_amount thay đổi, tính toán lại finalAmount
      this.calculateFinalAmount();
    }
  },
  methods: {
    handleMultiselectData(multiselectObject) {
      this.total_subject_amount = 0;
      // Chuyển Observer object sang array
      const arrayData = Object.values(multiselectObject);
      // Nếu chỉ cần subject_code
      const amountSubjects = arrayData.map(item => item.subject_code);
      arrayData.forEach(item => {
        this.total_subject_amount += item.amount;
      });
      this.form.original_amount = this.total_subject_amount;
    },
    getTerms() {
      // Use window.axios to handle interceptor properly
      const axiosInstance = window.axios || axios;

      axiosInstance.get("/api/v1/debts/import/reference-data")
        .then((data) => {
          if (data && data.success && Array.isArray(data.terms)) {
            this.options.terms = data.terms.map((item) => ({
              value: item.id,
              text: item.term_name
            }));
          } else {
            this.options.terms = [];
          }
        })
        .catch((err) => {
          console.error(`Lỗi khi lấy danh sách kỳ học: ${err.message}`);
          this.options.terms = [];
        });
    },
    getFeeTypes() {
      axios
        .get("/api/v1/fee-types")
        .then((res) => {
          if (res.data && Array.isArray(res.data)) {
            this.feeTypes = res.data.filter(item => item.is_active);
          } else {
            this.feeTypes = [];
          }
        })
        .catch((err) => {
          console.error(`Lỗi khi lấy danh sách loại phí: ${err.message}`);
          this.feeTypes = [];
        });
    },
    submitForm() {
      this.submitting = true;
      this.errors = {};

      const formData = { ...this.form };
      delete formData.user_login;
      axios.post('/api/v1/debts/create', formData)
        .then(response => {
          this.submitting = false;

          // Reset form sau khi tạo thành công
          this.resetForm();

          // Emit event để parent component reload dữ liệu
          this.$emit('debt-created', response.data || { success: true });

          // Show success message
          this.showSuccessAlert('Công nợ đã được tạo thành công!');
        })
        .catch(error => {
          this.submitting = false;

          // Handle validation errors (422)
          if (error.response && error.response.status === 422) {
            this.errors = error.response.data.errors || {};

            // Show specific error message if available
            if (error.response.data.message) {
              this.showErrorAlert(error.response.data.message);
            }
          }
          // Handle server errors (500)
          else if (error.response && error.response.status === 500) {
            const errorMessage = error.response.data.message || 'Có lỗi xảy ra trên server. Vui lòng thử lại.';
            this.showErrorAlert(errorMessage);
          }
          // Handle other errors
          else {
            console.error('Error creating debt:', error);
            this.showErrorAlert('Có lỗi xảy ra khi tạo công nợ. Vui lòng thử lại.');
          }
        });
    },
    cancel() {
      this.$emit('cancel');
    },
    getFeeSubjectByStudent() {
      this.isLoading = true;
      const student_code= this.form.user_code;
      const fee_type = this.form.fee_type;
      axios.get(`/api/v1/fees/fee-subject-by-student?student_code=${student_code}&fee_type=${fee_type}`)
        .then((res) => {
          this.fee_subjects = res.data;
          this.subjects = res.data.map(item => ({
            subject_id : item.subject_id,
            name: item.subject_code + " - " + item.subject_name,
            subject_name: item.subject_name,
            subject_code: item.subject_code,
            amount: item.amount
          }));
          this.isLoading = false;
        })
        .catch((err) => {
          alert(err.message);
          this.subjects = [];
          this.isLoading = false;
        });
    },
    showErrorAlert(message) {
      // Use Bootstrap Vue toast if available, otherwise fallback to alert
      if (this.$bvToast) {
        this.$bvToast.toast(message, {
          title: 'Lỗi',
          variant: 'danger',
          solid: true,
          autoHideDelay: 5000
        });
      } else {
        alert(message);
      }
    },
    showSuccessAlert(message) {
      if (this.$bvToast) {
        this.$bvToast.toast(message, {
          title: 'Thành công',
          variant: 'success',
          solid: true,
          autoHideDelay: 3000
        });
      }
    },
    resetForm() {
      // Reset form data to initial state
      this.form = {
        user_code: '',
        term_id: '',
        fee_type_id: '',
        description: '',
        original_amount: '',
        amount: 0,
        discount_percentage: 0,
        discount_amount: 0,
        discount_reason: '',
        fee_id: null,
        ki_thu: 1,
        type_fee: null,
        version: 1
      };
      this.errors = {};
      this.finalAmount = 0;
      this.discountAmount = 0;
    },
    calculateFinalAmount() {
      const originalAmount = parseFloat(this.form.original_amount) || 0;
      const discountPercentage = parseFloat(this.form.discount_percentage) || 0;
      const discountAmount = parseFloat(this.form.discount_amount) || 0;

      // Đảm bảo discount_percentage và discount_amount được reset về 0 khi không có giá trị
      if (discountPercentage > 0) {
        // Tính theo phần trăm
        this.discountAmount = Math.round(originalAmount * (discountPercentage / 100));
        this.finalAmount = originalAmount - this.discountAmount;
        // Clear discount amount when using percentage
        this.form.discount_amount = 0;
      } else if (discountAmount > 0) {
        // Tính theo số tiền cụ thể
        this.discountAmount = discountAmount;
        this.finalAmount = originalAmount - discountAmount;
        // Clear discount percentage when using amount
        this.form.discount_percentage = 0;
      } else {
        // Không có discount - đảm bảo reset về 0
        this.discountAmount = 0;
        this.finalAmount = originalAmount;
        this.form.discount_percentage = 0;
        this.form.discount_amount = 0;
      }

      // Đảm bảo finalAmount không âm
      if (this.finalAmount < 0) {
        this.finalAmount = 0;
      }

      // Update the amount field with final amount
      this.form.amount = this.finalAmount;
    },
    formatCurrency(amount) {
      if (amount === null || amount === undefined || isNaN(amount)) {
        return '0 ₫';
      }
      // Đảm bảo amount là số nguyên để tránh vấn đề 999999,99
      const roundedAmount = Math.round(amount);
      return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
      }).format(roundedAmount);
    }
  }
}
</script>
<style scoped>
.custom-multiselect :deep(.multiselect__option--selected) {
  font-size: 12px !important;
  font-weight: 500 !important;
}
.custom-multiselect :deep(.multiselect__option) {
  font-size: 12px !important;
  font-weight: 500 !important;
}
.custom-multiselect :deep(.multiselect__tags) {
  min-height: 40px !important;
  padding: 8px 40px 0 8px !important;
  border-radius: 5px !important;
  border: 1px solid #d0d0d0 !important;
  background: #fff !important;
  font-size: 12px !important;
}
.custom-multiselect :deep(.multiselect__tags-wrap) {
  outline: none !important;
}
</style>
