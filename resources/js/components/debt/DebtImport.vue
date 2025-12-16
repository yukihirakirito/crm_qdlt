<template>
  <div class="debt-import">
    <!-- Header -->
    <div class="alert alert-info mb-4 d-block">
      <h5><i class="la la-info-circle"></i> <span class="ml-1">Tải lên công nợ từ Excel</span></h5>
      <span>Tải file mẫu, điền thông tin và upload để tạo công nợ hàng loạt.</span>
    </div>

    <!-- Step 1: Download Template -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">
          <i class="la la-download text-primary"></i>
          Bước 1: Tải file mẫu
        </h5>
      </div>
      <div class="card-body">
        <p class="text-muted mb-3">
          File mẫu bao gồm 3 sheet: Mẫu Import, Hướng dẫn và Dữ liệu tham chiếu
        </p>
        <div class="d-flex gap-2 flex-wrap">
          <a
            href="/example/import/mau_import_cong_no.xlsx"
            class="btn btn-primary"
            @click="trackDownload"
          >
            <i class="la la-download"></i> Tải file mẫu Excel
          </a>
          <button
            @click="loadReferenceData"
            class="btn btn-outline-info"
            :disabled="loadingReference"
          >
            <b-spinner small v-if="loadingReference"></b-spinner>
            <i class="la la-list" v-else></i>
            Xem dữ liệu tham chiếu
          </button>
        </div>
      </div>
    </div>

    <!-- Reference Data Modal -->
    <b-modal v-model="showReferenceModal" title="Dữ liệu tham chiếu" size="lg">
      <div v-if="referenceData">
        <div class="row">
          <div class="col-md-6">
            <h6 class="text-primary">Kỳ học hiện tại:</h6>
            <ul class="list-unstyled">
              <li v-for="term in referenceData.terms" :key="term.id" class="mb-1">
                <code>{{ term.term_name }}</code>
              </li>
            </ul>
          </div>
          <div class="col-md-6">
            <h6 class="text-success">Loại phí hiện tại:</h6>
            <ul class="list-unstyled">
              <li v-for="feeType in referenceData.fee_types" :key="feeType.id" class="mb-1">
                <code>{{ feeType.name }}</code>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <template #modal-footer>
        <button class="btn btn-secondary" @click="showReferenceModal = false">Đóng</button>
      </template>
    </b-modal>

    <!-- Step 2: Upload File -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">
          <i class="la la-upload text-success"></i>
          Bước 2: Chọn file excel tải lên
        </h5>
      </div>
      <div class="card-body">
        <div class="upload-area"
             :class="{ 'dragover': isDragOver, 'uploading': uploading }"
             @drop="handleDrop"
             @dragover.prevent="isDragOver = true"
             @dragleave="isDragOver = false"
             @click="$refs.fileInput.click()">

          <div v-if="!uploading" class="upload-content text-center py-4">
            <i class="la la-cloud-upload display-4 text-muted mb-3"></i>
            <p class="mb-2">
              <strong>Kéo thả file Excel vào đây hoặc click để chọn file</strong>
            </p>
            <p class="text-muted small">
              Hỗ trợ file .xlsx, .xls (tối đa 10MB)
            </p>
          </div>

          <div v-else class="upload-content text-center py-4">
            <b-spinner class="mb-3"></b-spinner>
            <p class="mb-0">Đang xử lý file...</p>
            <div class="progress mt-2" style="height: 6px;">
              <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 100%"></div>
            </div>
          </div>

          <input
            ref="fileInput"
            type="file"
            accept=".xlsx,.xls"
            style="display: none"
            @change="handleFileSelect"
          >
        </div>

        <!-- Selected File Info -->
        <div v-if="selectedFile && !uploading" class="mt-3 p-3 bg-light rounded">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <i class="la la-file-excel text-success"></i>
              <strong>{{ selectedFile.name }}</strong>
              <span class="text-muted ml-2">({{ formatFileSize(selectedFile.size) }})</span>
            </div>
            <button class="btn btn-sm btn-outline-danger" @click="clearFile">
              <i class="la la-times"></i>
            </button>
          </div>
          <button class="btn btn-success mt-2" @click="uploadFile" :disabled="uploading">
            <i class="la la-upload"></i> Bắt đầu import
          </button>
        </div>
      </div>
    </div>

    <!-- Import Results -->
    <div v-if="importResults" class="card">
      <div class="card-header" :class="importResults.success ? 'bg-success text-white' : 'bg-danger text-white'">
        <h5 class="mb-0">
          <i :class="importResults.success ? 'la la-check-circle' : 'la la-exclamation-triangle'"></i>
          Kết quả import
        </h5>
      </div>
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-3">
            <div class="text-center">
              <div class="display-4 text-primary">{{ importResults.total_rows || 0 }}</div>
              <small class="text-muted">Tổng số dòng</small>
            </div>
          </div>
          <div class="col-md-3">
            <div class="text-center">
              <div class="display-4 text-success">{{ importResults.success_count || 0 }}</div>
              <small class="text-muted">Thành công</small>
            </div>
          </div>
          <div class="col-md-3">
            <div class="text-center">
              <div class="display-4 text-danger">{{ importResults.error_count || 0 }}</div>
              <small class="text-muted">Lỗi</small>
            </div>
          </div>
          <div class="col-md-3">
            <div class="text-center">
              <div class="display-4 text-info">{{ Math.round((importResults.success_count / importResults.total_rows) * 100) || 0 }}%</div>
              <small class="text-muted">Tỷ lệ thành công</small>
            </div>
          </div>
        </div>

        <div class="alert" :class="importResults.success ? 'alert-success' : 'alert-warning'">
          {{ importResults.message }}
        </div>

        <!-- Error Details -->
        <div v-if="importResults.errors && importResults.errors.length > 0" class="mt-3">
          <h6 class="text-danger">Chi tiết lỗi:</h6>
          <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
            <table class="table table-sm table-striped">
              <thead class="thead-light">
                <tr>
                  <th>Dòng</th>
                  <th>Dữ liệu</th>
                  <th>Lỗi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(error, index) in importResults.errors" :key="index">
                  <td>{{ error.row }}</td>
                  <td>
                    <small class="text-muted">
                      <div v-if="error.data">
                        <span><strong>Mã SV:</strong> {{ error.data.user_code || 'N/A' }}</span><br>
                        <span><strong>Login:</strong> {{ error.data.user_login || 'N/A' }}</span><br>
                        <span><strong>Kỳ học:</strong> {{ error.data.term_name || 'N/A' }}</span><br>
                        <span><strong>Loại phí:</strong> {{ error.data.fee_type_name || 'N/A' }}</span><br>
                        <span><strong>Số tiền:</strong> {{ error.data.amount || 'N/A' }}</span>
                      </div>
                    </small>
                  </td>
                  <td class="text-danger">
                    <!-- Display multiple errors if available -->
                    <div v-if="error.errors && Array.isArray(error.errors)">
                      <div v-for="(err, errIndex) in error.errors" :key="errIndex" class="mb-1">
                        <i class="la la-times-circle"></i> {{ err }}
                      </div>
                    </div>
                    <div v-else>
                      <i class="la la-times-circle"></i> {{ error.message }}
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="text-right mt-3">
          <button class="btn btn-primary" @click="resetImport">
            <i class="la la-refresh"></i> Import file khác
          </button>
          <button class="btn btn-secondary ml-2" @click="closeImport">
            <i class="la la-times"></i> Đóng
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'DebtImport',
  data() {
    return {
      selectedFile: null,
      uploading: false,
      isDragOver: false,
      importResults: null,
      showReferenceModal: false,
      loadingReference: false,
      referenceData: null
    };
  },
  methods: {
    trackDownload() {
      this.$bvToast.toast('Đang tải file mẫu...', {
        title: 'Thông báo',
        variant: 'info',
        solid: true,
        autoHideDelay: 2000
      });
    },

    trackSampleDownload() {
      this.$bvToast.toast('Đang tải file ví dụ với dữ liệu thật...', {
        title: 'Thông báo',
        variant: 'success',
        solid: true,
        autoHideDelay: 2000
      });
    },

    async loadReferenceData() {
      this.loadingReference = true;
      try {
        const response = await axios.get('/api/v1/debts/import/reference-data');
        this.referenceData = response.data;
        this.showReferenceModal = true;
      } catch (error) {
        this.$bvToast.toast('Không thể tải dữ liệu tham chiếu', {
          title: 'Lỗi',
          variant: 'danger',
          solid: true
        });
      } finally {
        this.loadingReference = false;
      }
    },

    handleDrop(e) {
      e.preventDefault();
      this.isDragOver = false;
      const files = e.dataTransfer.files;
      if (files.length > 0) {
        this.selectFile(files[0]);
      }
    },

    handleFileSelect(e) {
      const files = e.target.files;
      if (files.length > 0) {
        this.selectFile(files[0]);
      }
    },

    selectFile(file) {
      // Validate file type
      const allowedTypes = [
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-excel'
      ];

      if (!allowedTypes.includes(file.type)) {
        this.$bvToast.toast('Chỉ hỗ trợ file Excel (.xlsx, .xls)', {
          title: 'Lỗi',
          variant: 'danger',
          solid: true
        });
        return;
      }

      // Validate file size (10MB)
      if (file.size > 10 * 1024 * 1024) {
        this.$bvToast.toast('File quá lớn. Tối đa 10MB', {
          title: 'Lỗi',
          variant: 'danger',
          solid: true
        });
        return;
      }

      this.selectedFile = file;
      this.importResults = null;
    },

    clearFile() {
      this.selectedFile = null;
      this.$refs.fileInput.value = '';
    },

    async uploadFile() {
      if (!this.selectedFile) return;

      this.uploading = true;
      const formData = new FormData();
      formData.append('file', this.selectedFile);

      try {
        const response = await axios.post('/api/v1/debts/import', formData, {
          headers: {
            'Content-Type': 'multipart/form-data'
          }
        });

        this.importResults = response;

        // Handle different success scenarios
        if (response.success_count > 0) {
          // Some or all records imported successfully
          const variant = response.error_count > 0 ? 'warning' : 'success';
          const title = response.error_count > 0 ? 'Hoàn thành một phần' : 'Thành công';

          this.$bvToast.toast(response.message, {
            title: title,
            variant: variant,
            solid: true,
            autoHideDelay: 5000
          });

          // Always emit event if any records were created
          this.$emit('import-completed', response);
        } else {
          // No records imported
          this.$bvToast.toast(response.message || 'Không có dữ liệu nào được import', {
            title: 'Thông báo',
            variant: 'warning',
            solid: true
          });
        }

      } catch (error) {
        // Handle HTTP errors and server errors
        if (error && typeof error === 'object' && error.success !== undefined) {
          // Server returned an error response with data (due to axios interceptor)
          this.importResults = error;

          // Check if there were any successful imports despite the error
          if (error.success_count > 0) {
            this.$bvToast.toast(
              `Import một phần thành công: ${error.success_count} records. ${error.message}`,
              {
                title: 'Hoàn thành một phần',
                variant: 'warning',
                solid: true,
                autoHideDelay: 8000
              }
            );
            this.$emit('import-completed', error);
          } else {
            this.$bvToast.toast(error.message || 'Import thất bại', {
              title: 'Lỗi',
              variant: 'danger',
              solid: true
            });
          }
        } else {
          // Network or other errors
          const errorMessage = 'Có lỗi xảy ra khi import file: ' + (error.message || 'Lỗi không xác định');
          this.importResults = {
            success: false,
            message: errorMessage,
            total_rows: 0,
            success_count: 0,
            error_count: 1,
            errors: [{
              row: 1,
              data: {},
              errors: [errorMessage],
              message: errorMessage
            }]
          };

          this.$bvToast.toast(errorMessage, {
            title: 'Lỗi',
            variant: 'danger',
            solid: true
          });

          // Do NOT emit import-completed for network errors
        }
      } finally {
        this.uploading = false;
      }
    },

    resetImport() {
      this.selectedFile = null;
      this.importResults = null;
      this.$refs.fileInput.value = '';
    },

    closeImport() {
      this.resetImport();
      this.$emit('cancel');
    },

    formatFileSize(bytes) {
      if (bytes === 0) return '0 Bytes';
      const k = 1024;
      const sizes = ['Bytes', 'KB', 'MB', 'GB'];
      const i = Math.floor(Math.log(bytes) / Math.log(k));
      return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
  }
};
</script>

<style scoped>
.upload-area {
  border: 2px dashed #ddd;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.upload-area:hover,
.upload-area.dragover {
  border-color: #007bff;
  background-color: #f8f9fa;
}

.upload-area.uploading {
  border-color: #28a745;
  background-color: #f8fff9;
}

.gap-2 > * + * {
  margin-left: 0.5rem;
}
</style>
