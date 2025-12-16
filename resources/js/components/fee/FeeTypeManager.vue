<template>
    <div>
        <!-- Filter và controls -->
        <div class="kt-portlet">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">Quản lý loại phí</h3>
                </div>
                <div class="kt-portlet__head-toolbar">
                    <button @click="showAddModal" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Thêm mới
                    </button>
                </div>
            </div>
            <div class="kt-portlet__body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="input-group">
                            <input 
                                type="text" 
                                class="form-control" 
                                placeholder="Tìm kiếm theo mã hoặc tên..." 
                                v-model="filters.keyword"
                                @keyup.enter="loadFeeTypes(1)"
                            >
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button" @click="loadFeeTypes(1)">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" v-model="filters.status" @change="loadFeeTypes(1)">
                            <option value="">Tất cả trạng thái</option>
                            <option value="active">Hoạt động</option>
                            <option value="inactive">Không hoạt động</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" v-model="pagination.per_page" @change="loadFeeTypes(1)">
                            <option value="10">10 mục</option>
                            <option value="25">25 mục</option>
                            <option value="50">50 mục</option>
                            <option value="100">100 mục</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bảng dữ liệu -->
        <div class="kt-portlet">
            <div class="kt-portlet__body">
                <!-- Loading indicator -->
                <div v-if="loading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
                
                <!-- Bảng dữ liệu -->
                <div v-else>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th @click="sortBy('code')">
                                    Mã
                                    <i v-if="sortColumn === 'code'" :class="['fa', sortDirection === 'asc' ? 'fa-sort-up' : 'fa-sort-down']"></i>
                                </th>
                                <th @click="sortBy('name')">
                                    Tên
                                    <i v-if="sortColumn === 'name'" :class="['fa', sortDirection === 'asc' ? 'fa-sort-up' : 'fa-sort-down']"></i>
                                </th>
                                <th>Mô tả</th>
                                <th @click="sortBy('display_order')">
                                    Thứ tự hiển thị
                                    <i v-if="sortColumn === 'display_order'" :class="['fa', sortDirection === 'asc' ? 'fa-sort-up' : 'fa-sort-down']"></i>
                                </th>
                                <th @click="sortBy('is_active')">
                                    Trạng thái
                                    <i v-if="sortColumn === 'is_active'" :class="['fa', sortDirection === 'asc' ? 'fa-sort-up' : 'fa-sort-down']"></i>
                                </th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="feeTypes.length === 0">
                                <td colspan="6" class="text-center">Không có dữ liệu</td>
                            </tr>
                            <tr v-for="feeType in feeTypes" :key="feeType.id">
                                <td>{{ feeType.code }}</td>
                                <td>{{ feeType.name }}</td>
                                <td>{{ feeType.description }}</td>
                                <td>{{ feeType.display_order }}</td>
                                <td>
                                    <span :class="['badge', feeType.is_active ? 'badge-success' : 'badge-danger']">
                                        {{ feeType.is_active ? 'Hoạt động' : 'Không hoạt động' }}
                                    </span>
                                </td>
                                <td>
                                    <button @click="editFeeType(feeType)" class="btn btn-sm btn-primary mr-1">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <button @click="confirmDelete(feeType)" class="btn btn-sm btn-danger">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <!-- Phân trang -->
                    <div v-if="pagination.total > 0" class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            Hiển thị {{ (pagination.current_page - 1) * pagination.per_page + 1 }} đến 
                            {{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }} 
                            của {{ pagination.total }} mục
                        </div>
                        <nav>
                            <ul class="pagination">
                                <li :class="['page-item', pagination.current_page === 1 ? 'disabled' : '']">
                                    <a class="page-link" href="#" @click.prevent="loadFeeTypes(1)">
                                        <i class="fa fa-angle-double-left"></i>
                                    </a>
                                </li>
                                <li :class="['page-item', pagination.current_page === 1 ? 'disabled' : '']">
                                    <a class="page-link" href="#" @click.prevent="loadFeeTypes(pagination.current_page - 1)">
                                        <i class="fa fa-angle-left"></i>
                                    </a>
                                </li>
                                <li v-for="page in paginationPages" :key="page" :class="['page-item', pagination.current_page === page ? 'active' : '']">
                                    <a class="page-link" href="#" @click.prevent="loadFeeTypes(page)">{{ page }}</a>
                                </li>
                                <li :class="['page-item', pagination.current_page === pagination.last_page ? 'disabled' : '']">
                                    <a class="page-link" href="#" @click.prevent="loadFeeTypes(pagination.current_page + 1)">
                                        <i class="fa fa-angle-right"></i>
                                    </a>
                                </li>
                                <li :class="['page-item', pagination.current_page === pagination.last_page ? 'disabled' : '']">
                                    <a class="page-link" href="#" @click.prevent="loadFeeTypes(pagination.last_page)">
                                        <i class="fa fa-angle-double-right"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal thêm/sửa -->
        <div class="modal fade" id="feeTypeModal" tabindex="-1" role="dialog" aria-labelledby="feeTypeModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="feeTypeModalLabel">{{ isEditing ? 'Cập nhật loại phí' : 'Thêm loại phí mới' }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form @submit.prevent="saveFeeType">
                            <div class="form-group">
                                <label for="code">Mã loại phí <span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="code" 
                                    v-model="form.code" 
                                    :disabled="isEditing"
                                    required
                                >
                                <div v-if="errors.code" class="text-danger">{{ errors.code[0] }}</div>
                            </div>
                            <div class="form-group">
                                <label for="name">Tên loại phí <span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="name" 
                                    v-model="form.name" 
                                    required
                                >
                                <div v-if="errors.name" class="text-danger">{{ errors.name[0] }}</div>
                            </div>
                            <div class="form-group">
                                <label for="description">Mô tả</label>
                                <textarea 
                                    class="form-control" 
                                    id="description" 
                                    v-model="form.description"
                                    rows="3"
                                ></textarea>
                                <div v-if="errors.description" class="text-danger">{{ errors.description[0] }}</div>
                            </div>
                            <div class="form-group">
                                <label for="display_order">Thứ tự hiển thị</label>
                                <input 
                                    type="number" 
                                    class="form-control" 
                                    id="display_order" 
                                    v-model="form.display_order" 
                                    min="0"
                                >
                                <div v-if="errors.display_order" class="text-danger">{{ errors.display_order[0] }}</div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input 
                                        type="checkbox" 
                                        class="custom-control-input" 
                                        id="is_active" 
                                        v-model="form.is_active"
                                    >
                                    <label class="custom-control-label" for="is_active">Hoạt động</label>
                                </div>
                                <div v-if="errors.is_active" class="text-danger">{{ errors.is_active[0] }}</div>
                            </div>
                            <div class="text-right">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
                                <button type="submit" class="btn btn-primary" :disabled="formSubmitting">
                                    <span v-if="formSubmitting" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    {{ isEditing ? 'Cập nhật' : 'Thêm mới' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal xác nhận xóa -->
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Xác nhận xóa</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Bạn có chắc chắn muốn xóa loại phí <strong>{{ selectedFeeType ? selectedFeeType.name : '' }}</strong>?</p>
                        <p class="text-danger">Hành động này không thể hoàn tác!</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
                        <button type="button" class="btn btn-danger" @click="deleteFeeType" :disabled="deleteSubmitting">
                            <span v-if="deleteSubmitting" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            Xóa
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            feeTypes: [],
            loading: false,
            formSubmitting: false,
            deleteSubmitting: false,
            isEditing: false,
            selectedFeeType: null,
            sortColumn: 'display_order',
            sortDirection: 'asc',
            filters: {
                keyword: '',
                status: ''
            },
            pagination: {
                current_page: 1,
                per_page: 15,
                total: 0,
                last_page: 1
            },
            form: {
                code: '',
                name: '',
                description: '',
                display_order: 0,
                is_active: true
            },
            errors: {}
        };
    },
    computed: {
        paginationPages() {
            let pages = [];
            let startPage = Math.max(1, this.pagination.current_page - 2);
            let endPage = Math.min(this.pagination.last_page, this.pagination.current_page + 2);
            
            for (let i = startPage; i <= endPage; i++) {
                pages.push(i);
            }
            
            return pages;
        }
    },
    mounted() {
        this.loadFeeTypes();
        console.log('FeeTypeManager component mounted');
    },
    methods: {
        loadFeeTypes(page = 1) {
            this.loading = true;
            
            let params = {
                page: page,
                per_page: this.pagination.per_page,
                order_by: this.sortColumn,
                order_dir: this.sortDirection
            };
            
            if (this.filters.keyword) {
                params.keyword = this.filters.keyword;
            }
            
            if (this.filters.status !== '') {
                params.status = this.filters.status;
            }
            
            console.log('Loading fee types with params:', params);
            
            axios.get('/api/v1/fee-types', { params })
                .then(response => {
                    console.log('API response:', response);
                    
                    // Kiểm tra cấu trúc response
                    if (Array.isArray(response)) {
                        // Nếu response là một mảng (không phân trang)
                        this.feeTypes = response;
                        this.pagination = {
                            current_page: 1,
                            per_page: response.length,
                            total: response.length,
                            last_page: 1
                        };
                    } else if (response && response.data) {
                        // Nếu response có cấu trúc phân trang Laravel
                        this.feeTypes = response.data;
                        this.pagination = {
                            current_page: response.current_page || 1,
                            per_page: response.per_page || 15,
                            total: response.total || response.data.length,
                            last_page: response.last_page || 1
                        };
                    } else {
                        // Fallback nếu cấu trúc không như mong đợi
                        this.feeTypes = [];
                        this.pagination = {
                            current_page: 1,
                            per_page: 15,
                            total: 0,
                            last_page: 1
                        };
                    }
                    
                    this.loading = false;
                })
                .catch(error => {
                    console.error('Error loading fee types:', error);
                    this.feeTypes = [];
                    this.loading = false;
                    this.$swal({
                        title: 'Lỗi!',
                        text: 'Không thể tải dữ liệu loại phí',
                        icon: 'error'
                    });
                });
        },
        
        sortBy(column) {
            if (this.sortColumn === column) {
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortColumn = column;
                this.sortDirection = 'asc';
            }
            
            this.loadFeeTypes(1);
        },
        
        showAddModal() {
            this.isEditing = false;
            this.form = {
                code: '',
                name: '',
                description: '',
                display_order: 0,
                is_active: true
            };
            this.errors = {};
            $('#feeTypeModal').modal('show');
        },
        
        editFeeType(feeType) {
            this.isEditing = true;
            this.form = {
                id: feeType.id,
                code: feeType.code,
                name: feeType.name,
                description: feeType.description || '',
                display_order: feeType.display_order || 0,
                is_active: feeType.is_active
            };
            this.errors = {};
            $('#feeTypeModal').modal('show');
        },
        
        saveFeeType() {
            this.formSubmitting = true;
            this.errors = {};
            
            let url = this.isEditing ? `/api/v1/fee-types/${this.form.id}` : '/api/v1/fee-types';
            let method = this.isEditing ? 'put' : 'post';
            
            axios[method](url, this.form)
                .then(response => {
                    this.formSubmitting = false;
                    $('#feeTypeModal').modal('hide');
                    this.loadFeeTypes(this.pagination.current_page);
                    this.$swal({
                        title: 'Thành công!',
                        text: response.message || 'Thao tác thành công',
                        icon: 'success'
                    });
                })
                .catch(error => {
                    this.formSubmitting = false;
                    if (error.response && error.response.status === 422) {
                        this.errors = error.response.data.errors || {};
                    } else {
                        this.$swal({
                            title: 'Lỗi!',
                            text: 'Có lỗi xảy ra khi lưu loại phí',
                            icon: 'error'
                        });
                    }
                });
        },
        
        confirmDelete(feeType) {
            this.selectedFeeType = feeType;
            $('#deleteModal').modal('show');
        },
        
        deleteFeeType() {
            if (!this.selectedFeeType) return;
            
            this.deleteSubmitting = true;
            
            axios.delete(`/api/v1/fee-types/${this.selectedFeeType.id}`)
                .then(response => {
                    this.deleteSubmitting = false;
                    $('#deleteModal').modal('hide');
                    this.loadFeeTypes(this.pagination.current_page);
                    this.$swal({
                        title: 'Thành công!',
                        text: response.message || 'Xóa loại phí thành công',
                        icon: 'success'
                    });
                })
                .catch(error => {
                    this.deleteSubmitting = false;
                    $('#deleteModal').modal('hide');
                    this.$swal({
                        title: 'Lỗi!',
                        text: error.response?.data?.message || 'Có lỗi xảy ra khi xóa loại phí',
                        icon: 'error'
                    });
                });
        }
    }
};
</script>
