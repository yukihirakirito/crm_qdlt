<template>
  <div>
    <form @submit.prevent="exportData">
      <div class="alert alert-info">
        Vui lòng chọn các bộ lọc để xuất dữ liệu công nợ
      </div>

      <div class="form-group row">
        <label class="col-form-label col-lg-3 col-sm-12">Kỳ học</label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <select class="form-control" v-model="filters.term_id">
            <option value="">Tất cả kỳ học</option>
            <option v-for="term in terms" :key="term.id" :value="term.id">{{ term.name }}</option>
          </select>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-form-label col-lg-3 col-sm-12">Trạng thái</label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <select class="form-control" v-model="filters.status">
            <option value="">Tất cả trạng thái</option>
            <option value="0">Chưa thanh toán</option>
            <option value="1">Đã thanh toán</option>
            <option value="2">Đã hủy</option>
          </select>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-form-label col-lg-3 col-sm-12">Loại phí</label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <select class="form-control" v-model="filters.fee_type">
            <option value="">Tất cả loại phí</option>
            <option value="Học phí">Học phí</option>
            <option value="Phí ký túc xá">Phí ký túc xá</option>
            <option value="Phí bảo hiểm">Phí bảo hiểm</option>
            <option value="Phí khác">Phí khác</option>
          </select>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-form-label col-lg-3 col-sm-12">Mã sinh viên</label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <input type="text" class="form-control" v-model="filters.user_code" placeholder="Nhập mã sinh viên">
        </div>
      </div>

      <div class="form-group row">
        <label class="col-form-label col-lg-3 col-sm-12">Từ ngày</label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <input type="date" class="form-control" v-model="filters.from_date">
        </div>
      </div>

      <div class="form-group row">
        <label class="col-form-label col-lg-3 col-sm-12">Đến ngày</label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <input type="date" class="form-control" v-model="filters.to_date">
        </div>
      </div>

      <div class="form-group row">
        <label class="col-form-label col-lg-3 col-sm-12">Định dạng</label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <div class="kt-radio-inline">
            <label class="kt-radio">
              <input type="radio" v-model="exportFormat" value="excel"> Excel
              <span></span>
            </label>
            <label class="kt-radio">
              <input type="radio" v-model="exportFormat" value="csv"> CSV
              <span></span>
            </label>
            <label class="kt-radio">
              <input type="radio" v-model="exportFormat" value="pdf"> PDF
              <span></span>
            </label>
          </div>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-form-label col-lg-3 col-sm-12">Bao gồm</label>
        <div class="col-lg-9 col-md-9 col-sm-12">
          <div class="kt-checkbox-inline">
            <label class="kt-checkbox">
              <input type="checkbox" v-model="includePaymentDetails"> Chi tiết thanh toán
              <span></span>
            </label>
            <label class="kt-checkbox">
              <input type="checkbox" v-model="includeStudentInfo"> Thông tin sinh viên
              <span></span>
            </label>
          </div>
        </div>
      </div>

      <div class="text-right mt-4">
        <button type="button" class="btn btn-secondary mr-2" @click="cancel">Hủy</button>
        <button type="submit" class="btn btn-primary" :disabled="exporting">
          <span v-if="exporting" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
          {{ exporting ? 'Đang xuất...' : 'Xuất dữ liệu' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  props: {
    currentFilters: {
      type: Object,
      default: () => ({})
    }
  },
  data() {
    return {
      filters: {
        term_id: '',
        status: '',
        fee_type: '',
        user_code: '',
        from_date: '',
        to_date: ''
      },
      exportFormat: 'excel',
      includePaymentDetails: true,
      includeStudentInfo: true,
      terms: [],
      exporting: false
    }
  },
  mounted() {
    this.loadTerms();
    this.applyCurrentFilters();
  },
  methods: {
    loadTerms() {
      // Use window.axios to handle interceptor properly
      const axiosInstance = window.axios || axios;

      axiosInstance.get('/api/v1/terms')
        .then(response => {
          // API returns {status: 'success', message: '...', data: [...]}
          if (response && response.data && Array.isArray(response.data)) {
            this.terms = response.data.map(term => ({
              id: term.id,
              name: term.term_name || term.name
            }));
          } else if (Array.isArray(response)) {
            // Fallback for direct array response
            this.terms = response.map(term => ({
              id: term.id,
              name: term.term_name || term.name
            }));
          } else {
            console.warn('Terms data is not in expected format');
            this.terms = [];
          }
        })
        .catch(error => {
          console.error('Error loading terms from API:', error);
          this.terms = [];
        });
    },
    exportData() {
      this.exporting = true;

      try {
        // Build query parameters
        const params = new URLSearchParams();

        // Add filters
        for (const key in this.filters) {
          if (this.filters[key]) {
            params.append(key, this.filters[key]);
          }
        }

        // Add export format
        params.append('format', this.exportFormat);

        // Add export options
        params.append('include_payment_details', this.includePaymentDetails ? '1' : '0');
        params.append('include_student_info', this.includeStudentInfo ? '1' : '0');

        // Build the export URL
        const exportUrl = `/api/v1/debts/export?${params.toString()}`;

        console.log('Export URL:', exportUrl); // Debug log

        // Open the export URL in a new tab
        window.open(exportUrl, '_blank');

        // Show success message
        if (this.$bvToast) {
          this.$bvToast.toast('Đang tạo file xuất dữ liệu...', {
            title: 'Thông báo',
            variant: 'info',
            solid: true
          });
        }

        // Close the modal after a short delay
        setTimeout(() => {
          this.cancel();
        }, 1000);

      } catch (error) {
        console.error('Export error:', error);

        if (this.$bvToast) {
          this.$bvToast.toast('Có lỗi xảy ra khi xuất dữ liệu', {
            title: 'Lỗi',
            variant: 'danger',
            solid: true
          });
        } else {
          alert('Có lỗi xảy ra khi xuất dữ liệu');
        }
      } finally {
        this.exporting = false;
      }
    },
    applyCurrentFilters() {
      // Áp dụng filter hiện tại từ parent component
      if (this.currentFilters) {
        this.filters = { ...this.filters, ...this.currentFilters };
        console.log('Applied current filters:', this.filters);
      }
    },
    cancel() {
      this.$emit('cancel');
    }
  }
}
</script>
