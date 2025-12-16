<template>
  <div class="container-fluid py-4">
    <loading :active.sync="is_loading" :can-cancel="false" :is-full-page="true"></loading>
    <!-- Header Section -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
          <h2 class="mb-0">
            <i class="fas fa-history mr-2"></i>
            Lịch sử Sử dụng Tài sản
          </h2>
          <div class="btn-group">
            <button class="btn btn-outline-primary" @click="refreshData">
              <i class="fas fa-sync-alt"></i> Làm mới
            </button>
            <button class="btn btn-outline-success" @click="exportData">
              <i class="fas fa-file-export"></i> Xuất Excel
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4 shadow">
      <div class="card-body">
        <div class="row p-2">
          <div class="col-4 col-sm-3 col-md-2 p-2 mb-3">
            <label class="font-weight-bold">Tìm kiếm</label>
            <input 
              v-model="filters.search" 
              type="text" 
              class="form-control" 
              placeholder="Tên, SKU"
            >
          </div>
          <div class="col-4 col-sm-3 col-md-2 p-2 mb-3">
            <label class="font-weight-bold">Hành động</label>
            <select v-model="filters.action" class="form-control">
              <option value="">Tất cả</option>
              <option value="update">Cập nhật</option>
              <option value="create">Tạo mới</option>
              <option value="relocate">Di chuyển</option>
              <option value="delete">Xóa</option>
            </select>
          </div>
          <div class="col-4 col-sm-3 col-md-2 p-2 mb-3">
            <label class="font-weight-bold">Trạng thái</label>
            <select v-model="filters.status" class="form-control">
              <option value="">Tất cả</option>
              <option v-for="s in statusList" :value="s.code" :key="s.code">{{ s.name }}</option>
            </select>
          </div>
          <div class="col-4 col-sm-3 col-md-2 p-2 mb-3">
            <label class="font-weight-bold">Từ ngày</label>
            <input v-model="filters.dateFrom" type="date" class="form-control">
          </div>
          <div class="col-4 col-sm-3 col-md-2 p-2 mb-3">
            <label class="font-weight-bold">Đến ngày</label>
            <input v-model="filters.dateTo" type="date" class="form-control">
          </div>
          <div class="col-4 col-sm-3 col-md-2 p-2 mb-3 d-flex align-items-end">
            <button class="btn btn-primary btn-block" @click="applyFilters">
                <i class="fas fa-filter"></i>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row gap-2 mb-4">
      <div class="col">
        <div class="card bg-primary text-white shadow">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-0">Tổng thay đổi</h6>
                <h3 class="mb-0">{{ stats.total }}</h3>
              </div>
              <i class="fas fa-exchange-alt fa-2x opacity-50"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card bg-info text-white shadow">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-0">Cập nhật</h6>
                <h3 class="mb-0">{{ stats.updates }}</h3>
              </div>
              <i class="fas fa-edit fa-2x opacity-50"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card bg-warning text-white shadow">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-0">Di chuyển</h6>
                <h3 class="mb-0">{{ stats.relocate }}</h3>
              </div>
              <i class="fas fa-edit fa-2x opacity-50"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card bg-success text-white shadow">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-0">Tạo mới</h6>
                <h3 class="mb-0">{{ stats.creates }}</h3>
              </div>
              <i class="fas fa-plus-circle fa-2x opacity-50"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card bg-danger text-white shadow">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-0">Xóa</h6>
                <h3 class="mb-0">{{ stats.deletes }}</h3>
              </div>
              <i class="fas fa-trash fa-2x opacity-50"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="thead-light">
              <tr>
                <th>ID</th>
                <th>Mã tài sản</th>
                <th>Tên tài sản</th>
                <th class="text-center">Trạng thái</th>
                <th class="text-center">Hành động</th>
                <th class="text-center">Ngày mua</th>
                <th class="text-center">Thời gian</th>
                <th class="text-center">Người dùng</th>
                <th class="text-center">Chi tiết</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in historyData" :key="item.id">
                <td class="align-middle">
                  {{ item.id }}
                </td>
                <td class="align-middle">
                  <code>{{ item.asset.sku }}</code>
                </td>
                <td class="align-middle">
                  <strong>{{ item.asset.name }}</strong>
                  <br>
                  <small class="text-muted">{{ item.asset.note }}</small>
                </td>
                <td class="align-middle text-center">
                  <span :class="['status-text', getStatusBadgeClass(item.asset.status)]">
                    {{ getStatusText(item.asset.status) }}
                  </span>
                </td>
                <td class="align-middle text-center">
                  <span :class="['status-text', getActionBadgeClass(item.action)]">
                    <i :class="getActionIcon(item.action)"></i>
                    {{ getActionText(item.action) }}
                  </span>
                </td>
                <td class="align-middle text-center">
                  <span>{{ formatDate(item.asset.purchase_date) }}</span>
                  <br>
                  <span class="text-muted">{{ formatCurrency(item.asset.purchase_price) }}</span>
                </td>
                <td class="align-middle text-center">
                  <span>
                    {{ formatDateTime(item.asset.created_at) }}
                  </span>
                </td> 
                <td class="text-center align-middle">
                    <i class="fas fa-user"></i> {{ item.user.user_login }}
                </td>
                <td class="text-center align-middle">
                  <button 
                    class="btn btn-info" 
                    @click="viewDetails(item)"
                    style="border: 0px"
                  >
                    Chi tiết
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <pagination
          :total-pages="pagination.total_page"
          :total="pagination.total"
          :per-page="pagination.per_page"
          :current-page="pagination.current_page"
          @pagechanged="onPageChange"
        />
      </div>
    </div>

    <!-- Detail Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">
              <i class="fas fa-info-circle"></i> Chi tiết Thay đổi
            </h5>
            <button type="button" class="close" data-dismiss="modal">
              <span>&times;</span>
            </button>
          </div>
          <div class="modal-body" v-if="selectedItem">
            <div class="row">
              <div class="col-md-6">
                <h6 class="border-bottom pb-2 mb-3">Thông tin Tài sản</h6>
                <table class="table table-sm table-borderless">
                  <tr>
                    <td class="text-muted">ID:</td>
                    <td><strong>{{ selectedItem.asset.id }}</strong></td>
                  </tr>
                  <tr>
                    <td class="text-muted">Mã tài sản:</td>
                    <td><code>{{ selectedItem.asset.sku }}</code></td>
                  </tr>
                  <tr>
                    <td class="text-muted">Tên tài sản:</td>
                    <td><strong>{{ selectedItem.asset.name }}</strong></td>
                  </tr>
                  <tr>
                    <td class="text-muted">Ghi chú:</td>
                    <td>{{ selectedItem.asset.note }}</td>
                  </tr>
                  <tr>
                    <td class="text-muted">Vị trí:</td>
                    <td>{{ selectedItem.asset.room_name }}</td>
                  </tr>
                  <tr>
                    <td class="text-muted">Trạng thái:</td>
                    <td>{{ selectedItem.asset.status }}</td>
                  </tr>
                </table>
              </div>
              <div class="col-md-6">
                <h6 class="border-bottom pb-2 mb-3">Giá trị & Khấu hao</h6>
                <table class="table table-sm table-borderless">
                  <tr>
                    <td class="text-muted" width="40%">Giá mua:</td>
                    <td class="text-danger"><strong>{{ formatCurrency(selectedItem.asset.purchase_price) }}</strong></td>
                  </tr>
                  <tr>
                    <td class="text-muted">Giá trị hiện tại:</td>
                    <td class="text-success"><strong>{{ selectedItem.asset.current_value }}%</strong></td>
                  </tr>
                  <tr>
                    <td class="text-muted">Khấu hao/mỗi năm:</td>
                    <td>{{ selectedItem.asset.depreciation_rate }}%</td>
                  </tr>
                  <tr>
                    <td class="text-muted">Ngày mua:</td>
                    <td>{{ formatDate(selectedItem.asset.purchase_date) }}</td>
                  </tr>
                </table>
              </div>
            </div>
            
            <div class="row mt-3">
              <div class="col-12">
                <h6 class="border-bottom pb-2 mb-3">Lịch sử thay đổi</h6>
                <div class="list-group">
                  <div 
                    v-for="(value, index) in selectedItem.changes" 
                    :key="index"
                    class="list-group-item"
                  >
                    <div class="d-flex justify-content-between align-items-center">
                      <strong>{{ index }}:</strong>
                      <span>{{ value }}</span>
                    </div>
                  </div>
                  <div v-if="selectedItem.log_movement" class="list-group-item">
                    <div class="d-flex justify-content-between align-items-center">
                      <strong>Phòng cũ:</strong>
                      <span>{{ selectedItem.log_movement.old_room_name }}</span>
                    </div>
                  </div>
                  <div v-if="selectedItem.log_movement" class="list-group-item">
                    <div class="d-flex justify-content-between align-items-center">
                      <strong>Phòng mới:</strong>
                      <span>{{ selectedItem.log_movement.new_room_name }}</span>
                    </div>
                  </div>
                  <div v-if="selectedItem.log_movement" class="list-group-item">
                    <div class="d-flex justify-content-between align-items-center">
                      <strong>Ghi chú:</strong>
                      <span>{{ selectedItem.log_movement.note }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row mt-3">
              <div class="col-md-6">
                <div class="alert alert-info mb-0">
                  <small>
                    <i class="fas fa-user"></i> <strong>Mã người dùng:</strong> {{ selectedItem.user.user_login }}
                  </small>
                </div>
              </div>
              <div class="col-md-6">
                <div class="alert alert-secondary mb-0">
                  <small>
                    <i class="fas fa-network-wired"></i> <strong>IP:</strong> {{ selectedItem.ip }}
                  </small>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">
              <i class="fas fa-times"></i> Đóng
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Pagination from "../paginate";
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
const statusListUrl = '/api/v1/assets/status-list';

export default {
  name: 'AssetHistoryManagement',
  components: {
    pagination: Pagination,
    Loading,
  },
  data() {
    return {
      is_loading: false,
      historyData: [],
      filters: {
        search: '',
        action: '',
        status: '',
        dateFrom: '',
        dateTo: ''
      },
      selectedItem: null,
      pagination: {
        total_page: 1,
        total: 0,
        per_page: 10,
        current_page: 1
      },
      statusList: [],
    };
  },
  computed: {
    stats() {
      return {
        total: this.historyData.length,
        updates: this.historyData.filter(i => i.action === 'update').length,
        relocate: this.historyData.filter(i => i.action === 'relocate').length,
        creates: this.historyData.filter(i => i.action === 'create').length,
        deletes: this.historyData.filter(i => i.action === 'delete').length
      };
    },
  },
  methods: {
    async fetchData() {
      this.loading = true;
      try {
        const params = {
          search: this.filters.search || '',
          action: this.filters.action || '',
          status: this.filters.status || '',
          dateFrom: this.filters.dateFrom || '',
          dateTo: this.filters.dateTo || '',
          page: this.pagination.current_page || 1,
          per_page: this.pagination.per_page || 10
        };
        const response = await axios.get('/api/v1/assets/logs', {
          params: params
        });
        if (response.code === 200) {
          this.historyData = response.data.data;
          this.pagination.total_page =  Number(response.data.last_page);
          this.pagination.total = Number(response.data.total);
          this.pagination.per_page = Number(response.data.per_page);
          this.pagination.current_page = Number(response.data.current_page);
          return;
        } else{
          this.$bvToast.toast('Có lỗi xảy ra!', {
            title: 'Lỗi',
            variant: 'danger',
            solid: true
          });
          return;
        }
        
      } catch (error) {
        console.error('Error fetching data:', error);
      } finally {
        this.loading = false;
      }
    },
    applyFilters() {
      this.pagination.current_page = 1;
      this.fetchData();
    },
    onPageChange(page) {
      if (page >= 1 && page <= this.pagination.total_page) {
        this.pagination.current_page = page;
        this.fetchData();
      }
    },
    refreshData() {
      this.filters = {
        search: '',
        action: '',
        status: '',
        dateFrom: '',
        dateTo: ''
      };
      this.pagination.current_page = 1;
      this.fetchData();
    },
    exportData() {
      alert('Chức năng xuất Excel đang được phát triển');
    },
    viewDetails(item) {
      this.selectedItem = item;
      window.$('#detailModal').modal('show');
    },
    getActionBadgeClass(action) {
      const classes = {
        update: 'badge badge-warning',
        create: 'badge badge-success',
        delete: 'badge badge-danger',
        relocate: 'badge badge-info'
      };
      return classes[action] || 'badge badge-secondary';
    },
    getActionIcon(action) {
      const icons = {
        update: 'fas fa-edit',
        create: 'fas fa-plus',
        delete: 'fas fa-trash',
        relocate: 'fas fa-location-arrow'
      };
      return icons[action] || 'fas fa-question';
    },
    getActionText(action) {
      const texts = {
        update: 'Cập nhật',
        create: 'Tạo mới',
        delete: 'Xóa',
        relocate: 'Chuyển phòng'
      };
      return texts[action] || action;
    },
    getStatusBadgeClass(status) {
      const classes = {
        available: 'badge badge-success',
        in_use: 'badge badge-primary',
        maintenance: 'badge badge-warning',
        damaged: 'badge badge-danger',
        disposed: 'badge badge-secondary'
      };
      return classes[status] || 'badge badge-secondary';
    },
    getStatusText(status) {
      const texts = {
        available: 'Sẵn sàng',
        in_use: 'Đang dùng',
        maintenance: 'Bảo trì',
        damaged: 'Đã hỏng',
        disposed: 'Đã thanh lý'
      };
      return texts[status] || status;
    },
    formatCurrency(value) {
      if (!value) return '0 ₫';
      return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND'
      }).format(value);
    },
    formatDate(dateString) {
      if (!dateString) return '-';
      const date = new Date(dateString);
      return date.toLocaleDateString('vi-VN');
    },
    formatDateTime(dateString) {
      if (!dateString) return '-';
      const date = new Date(dateString);
      return date.toLocaleString('vi-VN');
    },
    async getStatusList() {
      try {
          const response = await axios.get(statusListUrl);
          this.statusList = response.data;
      } catch (err) {
          console.error('getStatusList error', err);
      }
    },
  },
  mounted() {
    this.fetchData();
    this.getStatusList();
  }
};
</script>

<style scoped>
.opacity-50 {
  opacity: 0.5;
}

.card {
  border: none;
  border-radius: 0.5rem;
}
.card .card-body {
  padding: 1rem !important;
}

.shadow {
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.status-text {
  padding: 6px;
}

.list-group-item {
  border-left: 3px solid #007bff;
}
</style>