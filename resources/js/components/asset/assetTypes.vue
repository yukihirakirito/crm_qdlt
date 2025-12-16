<template>
    <div class="container-fluid py-4">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">
                        <i class="fas fa-tags mr-2"></i>
                        Quản lý Loại Tài sản
                    </h2>
                    <div class="btn-group">
                        <button class="btn btn-success" @click="openCreateModal">
                            <i class="fas fa-plus"></i> Thêm loại tài sản
                        </button>
                        <button class="btn btn-outline-primary" @click="refreshData">
                            <i class="fas fa-sync-alt"></i> Làm mới
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col">
                <div class="card bg-primary text-white shadow p-3">
                    <div class="card-body p-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">Tổng loại tài sản</h5>
                                <div class="count-text">{{ assetTypes.length }}</div>
                            </div>
                            <i class="fas fa-layer-group fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card bg-success text-white shadow p-3">
                    <div class="card-body p-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">Đang sử dụng</h5>
                                <div class="count-text">{{ activeTypes }}</div>
                            </div>
                            <i class="fas fa-check-circle fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card bg-info text-white shadow p-3">
                    <div class="card-body p-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">Tổng tài sản</h5>
                                <div class="count-text">{{ totalAssets }}</div>
                            </div>
                            <i class="fas fa-boxes fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card bg-warning text-white shadow p-3">
                    <div class="card-body p-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">Loại phổ biến nhất</h5>
                                <div class="count-text">{{ mostUsedType }}</div>
                            </div>
                            <i class="fas fa-star fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-3">
                        <label class="font-weight-bold">Tìm kiếm</label>
                        <input v-model="searchQuery" type="text" class="form-control"
                            placeholder="Tên, mã code ..." >
                    </div>
                    <div class="col-md-3">
                        <label class="font-weight-bold">Sắp xếp theo</label>
                        <select v-model="sortBy" class="form-control">
                            <option value="id">ID</option>
                            <option value="name">Tên</option>
                            <option value="code">Mã code</option>
                            <option value="assets_count">Số lượng tài sản</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="font-weight-bold">Thứ tự</label>
                        <select v-model="sortOrder" class="form-control">
                            <option value="asc">Tăng dần</option>
                            <option value="desc">Giảm dần</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary btn-block" @click="applyFilter">
                            <i class="fas fa-search"></i> Tìm kiếm
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#ID</th>
                                <th>Tên loại</th>
                                <th>Mã code</th>
                                <th>Mô tả</th>
                                <th class="text-center">Số lượng <br>tài sản</th>
                                <th>Ngày tạo</th>
                                <th class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="is_loading">
                                <td colspan="7" class="text-center py-5">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="sr-only">Đang tải...</span>
                                    </div>
                                    <p class="mt-2 text-muted">Đang tải dữ liệu...</p>
                                </td>
                            </tr>
                            <tr v-else-if="assetTypes.length === 0">
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Không tìm thấy loại tài sản nào</p>
                                </td>
                            </tr>
                            <tr v-else v-for="type in assetTypes" :key="type.id">
                                <td class="align-middle">
                                    {{ type.id }}
                                </td>
                                <td class="align-middle">
                                    <strong>{{ type.name }}</strong>
                                </td>
                                <td class="align-middle">
                                    <code class="badge-secondary p-2">{{ type.code }}</code>
                                </td>
                                <td class="align-middle">
                                    <span class="text-muted">{{ type.description }}</span>
                                </td>
                                <td class="align-middle text-center">
                                    {{ type.assets_count || 0 }}
                                </td>
                                <td class="align-middle">
                                    <i class="far fa-calendar"></i>
                                    {{ formatDate(type.created_at) }}
                                </td>
                                <td class="align-middle text-center">
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" @click="editType(type)"
                                            title="Chỉnh sửa">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" @click="confirmDelete(type)" title="Xóa"
                                            :disabled="type.assets_count > 0">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-12">
            <pagination 
                :total-pages="pagination.total_page" 
                :total="pagination.total" 
                :per-page="pagination.per_page"
                :current-page="pagination.current_page" 
                @pagechanged="onPageChange" 
            />
            </div>
        </div>
        <!-- Create/Edit Modal -->
        <div class="modal fade" id="assetTypeModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i :class="isEditMode ? 'fas fa-edit' : 'fas fa-plus'"></i>
                            {{ isEditMode ? 'Chỉnh sửa' : 'Thêm mới' }} loại tài sản
                        </h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form @submit.prevent="saveType">
                            <div class="form-group">
                                <label class="font-weight-bold">
                                    Tên loại tài sản <span class="text-danger">*</span>
                                </label>
                                <input v-model="formData.name" type="text" class="form-control"
                                    :class="{ 'is-invalid': errors.name }" placeholder="Ví dụ: Bàn học, Máy tính..."
                                    required>
                                <div v-if="errors.name" class="invalid-feedback">{{ errors.name }}</div>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">
                                    Mã code <span class="text-danger">*</span>
                                </label>
                                <input v-model="formData.code" type="text" class="form-control text-uppercase"
                                    :class="{ 'is-invalid': errors.code }" placeholder="Ví dụ: TABLE, COMPUTER..."
                                    required @input="formData.code = formData.code.toUpperCase()"
                                    :disabled="isEditMode">
                                <small class="form-text text-muted">Mã code sẽ được tự động viết hoa</small>
                                <div v-if="errors.code" class="invalid-feedback">{{ errors.code }}</div>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Mô tả <span class="text-danger">*</span></label>
                                <textarea v-model="formData.description" class="form-control"
                                    :class="{ 'is-invalid': errors.description }" rows="4"
                                    placeholder="Nhập mô tả chi tiết về loại tài sản..." required></textarea>
                                <div v-if="errors.description" class="invalid-feedback">{{ errors.description }}</div>
                            </div>

                            <div v-if="isEditMode && formData.assets_count > 0"
                                class="alert alert-info d-flex align-items-center" style="gap: 3px;">
                                <i class="fas fa-info-circle"></i>
                                Loại tài sản này hiện có <strong>{{ formData.assets_count }}</strong> phòng học đang sử dụng
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times"></i> Hủy
                        </button>
                        <button type="button" class="btn" :class="isEditMode ? 'btn-primary' : 'btn-success'"
                            @click="saveType">
                            <i :class="isEditMode ? 'fas fa-save' : 'fas fa-plus'"></i>
                            {{ isEditMode ? 'Cập nhật' : 'Thêm mới' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title text-white">
                            <i class="fas fa-exclamation-triangle"></i>
                            Xác nhận xóa
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">Bạn có chắc chắn muốn xóa loại tài sản:</p>
                        <h5 class="text-danger mt-2" v-if="deleteTarget">{{ deleteTarget.name }}</h5>
                        <p class="text-muted mt-2">Hành động này không thể hoàn tác!</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times"></i> Hủy
                        </button>
                        <button type="button" class="btn btn-danger" @click="deleteType">
                            <i class="fas fa-trash"></i> Xóa
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
const CREATE_API_URL = '/api/v1/assets/asset-type/create';
const UPDATE_API_URL = '/api/v1/assets/asset-type/update';
const DELETE_API_URL = '/api/v1/assets/asset-type/delete';
import Pagination from "../paginate";
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";

export default {
    name: 'AssetTypeManagement',
    components: {
        pagination: Pagination,
        Loading,
    },
    data() {
        return {
            assetTypes: [],
            searchQuery: '',
            sortBy: 'id',
            sortOrder: 'asc',
            is_loading: false,
            isEditMode: false,
            formData: {
                id: null,
                name: '',
                code: '',
                description: '',
                assets_count: 0
            },
            pagination: {
                total_page: 1,
                total: 0,
                per_page: 10,
                current_page: 1
            },
            errors: {},
            deleteTarget: null
        };
    },
    computed: {
        activeTypes() {
            let activeTypes = this.assetTypes.filter(type => type.assets_count > 0);
            return activeTypes.length;
        },
        totalAssets() {
            return this.assetTypes.reduce((sum, type) => sum + (type.assets_count || 0), 0);
        },
        mostUsedType() {
            if (this.assetTypes.length === 0) return 'N/A';
            const maxType = this.assetTypes.reduce((max, type) =>
                (type.assets_count || 0) > (max.assets_count || 0) ? type : max
            );
            return maxType.name;
        }
    },
    methods: {
        async fetchData() {
            this.is_loading = true;
            try {
                const response = await axios.get('/api/v1/assets/asset-type/paginate', {
                    params: {
                        search: this.searchQuery,
                        sort_by: this.sortBy,
                        sort_order: this.sortOrder,
                        page: this.pagination.current_page,
                        per_page: this.pagination.per_page
                    }
                });
                if (response.code === 200) {
                    this.assetTypes = response.data.data;
                    this.pagination.path = response.data.path;
                    this.pagination.total_page = response.data.last_page;
                    this.pagination.current_page = response.data.current_page;
                    this.pagination.per_page = response.data.per_page;
                    this.pagination.total = response.data.total;
                } else {
                    console.log('Error fetching data:', response);
                    this.assetTypes = [];
                }
            } catch (error) {
                console.log('Error fetching data:', error);
            } finally {
                this.is_loading = false;
            }
        },
        applyFilter() {
            this.pagination.current_page = 1;
            this.fetchData();
        },
        openCreateModal() {
            this.isEditMode = false;
            this.formData = {
                id: null,
                name: '',
                code: '',
                description: '',
                assets_count: 0
            };
            this.errors = {};
            window.$('#assetTypeModal').modal('show');
        },
        editType(type) {
            this.isEditMode = true;
            this.formData = { ...type };
            this.errors = {};
            window.$('#assetTypeModal').modal('show');
        },
        validateForm() {
            this.errors = {};

            if (!this.formData.name.trim()) {
                this.errors.name = 'Vui lòng nhập tên loại tài sản';
            }

            if (!this.formData.code.trim()) {
                this.errors.code = 'Vui lòng nhập mã code';
            } else if (!/^[A-Z_]+$/.test(this.formData.code)) {
                this.errors.code = 'Mã code chỉ được chứa chữ cái in hoa và dấu gạch dưới';
            } else {
                // Check duplicate code
                const duplicate = this.assetTypes.find(t =>
                    t.code === this.formData.code && t.id !== this.formData.id
                );
                if (duplicate) {
                    this.errors.code = 'Mã code đã tồn tại';
                }
            }

            if (!this.formData.description.trim()) {
                this.errors.description = 'Vui lòng nhập mô tả';
            }

            return Object.keys(this.errors).length === 0;
        },
        async saveType() {
            if (!this.validateForm()) {
                return;
            }

            try {
                if (this.isEditMode) {
                    const editData = { ...this.formData };
                    this.updateType(editData);
                } else {
                    const newType = { ...this.formData };
                    this.createNewType(newType);
                }

                window.$('#assetTypeModal').modal('hide');
                this.fetchData();
            } catch (error) {
                console.error('Error saving:', error);
                alert('Có lỗi xảy ra!');
            }
        },
        createNewType($type) {
            this.is_loading = true;
            axios.post(CREATE_API_URL, $type)
                .then(response => {
                    this.assetTypes.push(response.data);
                    alert('Thêm mới thành công!');
                })
                .catch(error => {
                    console.error('Error creating:', error);
                    alert('Có lỗi xảy ra!');
                })
                .finally(() => {
                    this.fetchData();
                    this.is_loading = false;
                });
        },
        updateType($type) {
            this.is_loading = true;
            axios.post(UPDATE_API_URL, $type)
                .then(response => {
                    alert('Cập nhật thành công!');
                    this.fetchData();
                })
                .catch(error => {
                    console.error('Error updating:', error);
                    alert('Có lỗi xảy ra!');
                })
                .finally(() => {
                    this.is_loading = false;
                });
        },
        confirmDelete(type) {
            if (type.assets_count > 0) {
                alert('Không thể xóa loại tài sản đang được sử dụng!');
                return;
            }
            this.deleteTarget = type;
            window.$('#deleteModal').modal('show');
        },
        async deleteType() {
            await axios.delete(`${DELETE_API_URL}/${this.deleteTarget.id}`)
            .then(response => {
                this.fetchData();
                alert('Xóa thành công!');
            })
            .catch(error => {
                console.error('Error deleting:', error);
                alert('Có lỗi xảy ra!');
            })
            .finally(() => {
                window.$('#deleteModal').modal('hide');
            });
        },
        onPageChange(page) {
            this.pagination.current_page = page;
            this.fetchData();
        },
        refreshData() {
            this.pagination.current_page = 1;
            this.fetchData();
        },
        formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('vi-VN');
        }
    },
    mounted() {
        this.fetchData();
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

.shadow-sm {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
}

.shadow {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.page-link {
    cursor: pointer;
}

.badge-lg {
    padding: 0.5em 0.9em;
}

.modal-header {
    border-bottom: none;
}

.form-control:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.is-invalid {
    border-color: #dc3545;
}

.invalid-feedback {
    display: block;
}

.count-text {
    font-size: 1.5rem;
    font-weight: bold;
    color: #fff;
    line-height: 1.5rem;
    margin-top: 1rem;
}
</style>