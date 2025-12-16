<template>
    <div class="container-fluid asset-wrapper">
        <loading :active.sync="is_loading" :can-cancel="false" :is-full-page="true" />
        <div class="w-100 p-3">
            <!-- Header Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="mb-0">
                            <i class="fa fa-list-ol" aria-hidden="true"></i>
                            Danh sách tài sản
                        </h2>
                        <div class="btn-group">
                            <button class="btn btn-outline-primary" @click="refreshData">
                                <i class="fas fa-sync-alt"></i> Làm mới
                            </button>
                            <button class="btn btn-outline-success" @click="openModal">
                                <i class="fa fa-plus-circle me-1"></i> Thêm tài sản
                            </button>
                            <button class="btn btn-outline-info" @click="exportData">
                                <i class="fas fa-file-export"></i> Xuất Excel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="card mb-4 shadow">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4 col-sm-3 col-md-3 mb-3">
                            <label class="font-weight-bold">Tìm kiếm</label>
                            <input v-model="filters.search" type="text" class="form-control"
                                placeholder="Tên, Mã vật tư, Tên phòng...">
                        </div>
                        <div class="col-4 col-sm-3 col-md-3 mb-3">
                            <label class="font-weight-bold">Loại</label>
                            <select v-model="filters.type" class="form-control">
                                <option value="" selected>Tất cả</option>
                                <option v-for="type in assetTypes" :key="type.id" :value="type.id">{{ type.name }}</option>
                            </select>
                        </div>
                        <div class="col-4 col-sm-3 col-md-3 mb-3">
                            <label class="font-weight-bold">Trạng thái</label>
                            <select v-model="filters.status" class="form-control">
                                <option value="">Tất cả</option>
                                <option v-for="s in statusList" :value="s.code" :key="s.code">{{ s.name }}</option>
                            </select>
                        </div>
                        <div class="col-4 col-sm-3 col-md-3 mb-3 d-flex align-items-end">
                            <button class="btn btn-primary btn-block" @click="applyFilters">
                                <i class="fas fa-filter"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tên</th>
                        <th>Mã vật tư</th>
                        <th class="text-center">Loại</th>
                        <th>Ngày mua</th>
                        <th>Khấu hao (%)</th>
                        <th>Giá trị còn lại (%)</th>
                        <th>Phòng</th>
                        <th>Giá (VND)</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="asset in assets" :key="asset.id">
                        <td class="align-middle">{{ asset.id }}</td>
                        <td class="align-middle"><a :href="showUrl(asset)">{{ asset.name }}</a></td>
                        <td class="align-middle">{{ asset.sku }}</td>
                        <td class="align-middle">{{ (asset.asset_type && asset.asset_type.name) ? asset.asset_type.name : '-' }}</td>
                        <td class="align-middle">{{ formatDateTime(asset.purchase_date) }}</td>
                        <td class="align-middle">{{ asset.depreciation_rate }}</td>
                        <td class="align-middle">{{ asset.current_value }}</td>
                        <td class="align-middle">{{ (asset.room && (asset.room.name || asset.room.room_name)) ? (asset.room.name || asset.room.room_name) : 'Chưa phân' }}</td>
                        <td class="align-middle">{{ formatMoney(asset.purchase_price) }}</td>
                        <td :class="['align-middle font-weight-bold', getStatusBadgeClass(asset.status)]">{{ getStatusText(asset.status) }}</td>
                        <td class="text-nowrap align-middle">
                            <div class="grid gap-2">
                                <button @click="editAsset(asset)" class="btn btn-sm btn-warning">Sửa</button>
                                <button @click="deleteAsset(asset)" class="btn btn-sm btn-danger">Xóa</button>
                                <button @click="showTransferModal(asset)" class="btn btn-sm btn-info">Chuyển phòng</button>
                            </div>
                        </td>
                    </tr>

                    <tr v-if="assets.length === 0">
                        <td colspan="11" class="text-center text-muted">Không có tài sản nào</td>
                    </tr>
                </tbody>
            </table>
            <!-- Pagination -->
            <pagination 
                :total-pages="pagination.total_page" 
                :total="pagination.total" 
                :per-page="pagination.per_page"
                :current-page="pagination.current_page" 
                @pagechanged="onPageChange" 
            />
        </div>

        <!-- Modal -->
        <div class="modal fade" id="modalAddAsset" tabindex="-1" role="dialog" aria-labelledby="modalAddAssetLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <form @submit.prevent="submitForm">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalAddAssetLabel">Thêm tài sản mới</h5>
                            <button type="button" class="close" @click="closeModal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <div class="row gy-2">
                                <div class="col-md-6">
                                    <label class="form-label">Tên tài sản <span class="text-danger">*</span></label>
                                    <input v-model="form.name" type="text" class="form-control"
                                        :class="{ 'is-invalid': hasError('name') }" required>
                                    <div v-if="hasError('name')" class="invalid-feedback">{{ firstError('name') }}</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Mã vật tư (Ramdom tự động nếu để trống)</label>
                                    <input v-model="form.sku" type="text" class="form-control"
                                        :class="{ 'is-invalid': hasError('sku') }">
                                    <div v-if="hasError('sku')" class="invalid-feedback">{{ firstError('sku') }}</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Loại tài sản <span class="text-danger">*</span></label>
                                    <select v-model="form.asset_type_id" class="form-control"
                                        :class="{ 'is-invalid': hasError('asset_type_id') }" required>
                                        <option value="">-- Chọn loại --</option>
                                        <option v-for="t in assetTypes" :value="t.id" :key="t.id">{{ t.name }}</option>
                                    </select>
                                    <div v-if="hasError('asset_type_id')" class="invalid-feedback">{{ firstError('asset_type_id') }}</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Phòng (tạm phân)</label>
                                    <select v-model="form.room_id" class="form-control"
                                        :class="{ 'is-invalid': hasError('room_id') }">
                                        <option value="">-- Chọn phòng (tùy chọn) --</option>
                                        <option v-for="r in rooms" :value="r.id" :key="r.id">{{ r.name || r.room_name }}
                                        </option>
                                    </select>
                                    <div v-if="hasError('room_id')" class="invalid-feedback">{{ firstError('room_id') }}
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Ngày mua</label>
                                    <input v-model="form.purchase_date" type="date" class="form-control"
                                        :class="{ 'is-invalid': hasError('purchase_date') }">
                                    <div v-if="hasError('purchase_date')" class="invalid-feedback">{{ firstError('purchase_date') }}</div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Giá mua (VNĐ) <span class="text-danger">*</span></label>
                                    <input v-model.number="form.purchase_price" type="number" step="1"
                                        class="form-control" :class="{ 'is-invalid': hasError('purchase_price') }"
                                        required>
                                    <small class="form-text text-primary font-italic">Giá mua: {{ formatMoney(form.purchase_price) }} (VNĐ)</small>
                                    <div v-if="hasError('purchase_price')" class="invalid-feedback">{{ firstError('purchase_price') }}</div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Khấu hao (%/năm)</label>
                                    <input v-model.number="form.depreciation_rate" type="number" step="1"
                                        class="form-control" :class="{ 'is-invalid': hasError('depreciation_rate') }">
                                    <div v-if="hasError('depreciation_rate')" class="invalid-feedback">{{ firstError('depreciation_rate') }}</div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Ghi chú</label>
                                    <textarea v-model="form.note" rows="3" class="form-control"
                                        :class="{ 'is-invalid': hasError('note') }"></textarea>
                                    <div v-if="hasError('note')" class="invalid-feedback">{{ firstError('note') }}</div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Trạng thái</label>
                                    <select v-model="form.status" class="form-control"
                                        :class="{ 'is-invalid': hasError('status') }">
                                        <option value="">-- Chọn trạng thái --</option>
                                        <option v-for="s in statusList" :value="s.code" :key="s.code">{{ s.name }}</option>
                                    </select>
                                    <div v-if="hasError('status')" class="invalid-feedback">{{ firstError('status') }}</div>
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" @click="closeModal">Đóng</button>
                            <button type="submit" class="btn btn-primary" :disabled="is_loading">
                                <span v-if="is_loading" class="spinner-border spinner-border-sm me-1" role="status"
                                    aria-hidden="true"></span>
                                Lưu tài sản
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Edit Modal -->
        <div class="modal fade" id="modalEditAsset" tabindex="-1" role="dialog" aria-labelledby="modalEditAssetLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <form @submit.prevent="submitFormEdit">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalEditAssetLabel">Sửa tài sản</h5>
                            <button type="button" class="close" @click="closeEditModal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <div class="row gy-2">
                                <div class="col-md-6">
                                    <label class="form-label">Tên tài sản <span class="text-danger">*</span></label>
                                    <input v-model="editForm.name" type="text" class="form-control"
                                        :class="{ 'is-invalid': hasError('name') }" required>
                                    <div v-if="hasError('name')" class="invalid-feedback">
                                        {{ firstError('name') }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Mã vật tư (SKU)</label>
                                    <input v-model="editForm.sku" type="text" class="form-control"
                                        :class="{ 'is-invalid': hasError('sku') }" disabled>
                                    <div v-if="hasError('sku')" class="invalid-feedback">
                                        {{ firstError('sku') }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Loại tài sản <span class="text-danger">*</span></label>
                                    <select v-model="editForm.asset_type_id" class="form-control"
                                        :class="{ 'is-invalid': hasError('asset_type_id') }" required>
                                        <option value="">-- Chọn loại --</option>
                                        <option v-for="t in assetTypes" :value="t.id" :key="t.id">{{ t.name }}</option>
                                    </select>
                                    <div v-if="hasError('asset_type_id')" class="invalid-feedback">
                                        {{ firstError('asset_type_id') }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Phòng (tạm phân)</label>
                                    <select v-model="editForm.room_id" class="form-control"
                                        :class="{ 'is-invalid': hasError('room_id') }" disabled>
                                        <option value="">-- Chọn phòng (tùy chọn) --</option>
                                        <option v-for="r in rooms" :value="r.id" :key="r.id">{{ r.name || r.room_name }}
                                        </option>
                                    </select>
                                    <div v-if="hasError('room_id')" class="invalid-feedback">
                                        {{ firstError('room_id') }}
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Ngày mua</label>
                                    <input v-model="editForm.purchase_date" type="date" class="form-control"
                                        :class="{ 'is-invalid': hasError('purchase_date') }">
                                    <div v-if="hasError('purchase_date')" class="invalid-feedback">
                                        {{ firstError('purchase_date') }}
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Giá mua (VNĐ) <span class="text-danger">*</span></label>
                                    <input v-model.number="editForm.purchase_price" type="number" step="1"
                                        class="form-control" :class="{ 'is-invalid': hasError('purchase_price') }"
                                        required>
                                    <small class="form-text text-primary font-italic">
                                        Giá mua: {{ formatMoney(editForm.purchase_price) }} (VNĐ)
                                    </small>
                                    <div v-if="hasError('purchase_price')" class="invalid-feedback">
                                        {{ firstError('purchase_price') }}
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Khấu hao (%/năm)</label>
                                    <input v-model.number="editForm.depreciation_rate" type="number" step="1"
                                        class="form-control" :class="{ 'is-invalid': hasError('depreciation_rate') }">
                                    <div v-if="hasError('depreciation_rate')" class="invalid-feedback">
                                        {{ firstError('depreciation_rate') }}
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Ghi chú</label>
                                    <textarea v-model="editForm.note" rows="3" class="form-control"
                                        :class="{ 'is-invalid': hasError('note') }"></textarea>
                                    <div v-if="hasError('note')" class="invalid-feedback">
                                        {{ firstError('note') }}
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Trạng thái</label>
                                    <select v-model="editForm.status" class="form-control" :class="{ 'is-invalid': hasError('status') }">
                                        <option value="">-- Chọn trạng thái --</option>
                                        <option v-for="s in statusList" :value="s.code" :key="s.code">{{ s.name }}</option>
                                    </select>
                                    <div v-if="hasError('status')" class="invalid-feedback">
                                        {{ firstError('status') }}
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" @click="closeModal">Đóng</button>
                            <button type="submit" class="btn btn-primary" :disabled="is_loading">
                                <span v-if="is_loading" class="spinner-border spinner-border-sm me-1" role="status"
                                    aria-hidden="true"></span>
                                Lưu tài sản
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Modal -->
        <div class="modal fade" id="transferModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="transferModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transferModalLabel">Dịch chuyển tài sản</h5>
                <button type="button" class="close" @click="closeTransferModal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-group">
                        <label for="room_id">Phòng hiện tại</label>
                        <input type="text" v-model="transferForm.old_room_name" class="form-control" id="room_id" disabled>
                    </div>
                    <div class="form-group">
                        <label for="room_id">Phòng mới <i class="text-danger">(*)</i></label>
                        <select v-model="transferForm.new_room_id" class="form-control" id="room_id">
                            <option value="">Chọn phòng</option>
                            <option v-for="room in rooms" :key="room.id" :value="room.id">
                                {{ room.room_name }} ({{ room.area_name }})
                            </option>
                        </select>
                        <span v-if="hasError('new_room_id')" class="text-danger">{{ firstError('new_room_id') }}</span>
                    </div>
                    <div class="form-group">
                        <label for="room_id">Ghi chú <i class="text-danger">(*)</i></label>
                        <textarea v-model="transferForm.note" class="form-control" id="room_id" placeholder="Nhập ghi chú ..."></textarea>
                        <span v-if="hasError('note')" class="text-danger">{{ firstError('note') }}</span>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" @click="closeTransferModal">Hủy</button>
                <button type="button" class="btn btn-primary" @click="transferAsset">Xác nhận</button>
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

const listUrl = '/api/v1/assets/list';
const typesUrl = '/api/v1/assets/asset-types';
const roomsUrl = '/api/v1/other_manage/getListRoom';
const createUrl = '/api/v1/assets/create';
const updateUrl = '/api/v1/assets/update';
const deleteUrl = '/api/v1/assets/delete/{id}';
const statusListUrl = '/api/v1/assets/status-list';

export default {
    name: 'AssetManager',
    components: {
        pagination: Pagination,
        Loading,
    },
    props: {
        csrfToken: { type: String, required: false },
    },
    data() {
        return {
            is_loading: false,
            errors: {},
            rooms: [],
            assetTypes: [],
            assets: [],
            statusList: [],
            filters: {
                search: '',
                type: '',
                status: '',
            },
            form: {
                name: '',
                sku: '',
                asset_type_id: '',
                room_id: '',
                purchase_date: '',
                purchase_price: null,
                depreciation_rate: 0,
                note: '',
                status: ''
            },
            editForm: {
                id: '',
                name: '',
                sku: '',
                asset_type_id: '',
                room_id: '',
                purchase_date: '',
                purchase_price: null,
                depreciation_rate: 0,
                note: '',
                status: 'available'
            },
            pagination: {
                current_page: 1,
                total_page: 1,
                total: 0,
                per_page: 10,
            },
            transferForm: {
                asset_id: '',
                old_room_id: null,
                old_room_name: '',
                new_room_id: null,
                note: '',
            },
            modalInstance: null
        };
    },
    methods: {
        async getAssets() {
            this.is_loading = true;
            try {
                const res = await axios.get(listUrl, { params: { 
                    ...this.filters, 
                    page: this.pagination.current_page, 
                    per_page: this.pagination.per_page 
                } });
                if (res.data && res.data.data) {
                    this.assets = res.data.data;
                    this.pagination.current_page = res.data.current_page;
                    this.pagination.total_page = res.data.last_page;
                    this.pagination.total = res.data.total;
                    this.pagination.per_page = res.data.per_page;
                } else if (Array.isArray(res.data.data)) {
                    this.assets = { data: res.data.data };
                } else {
                    this.assets = res.data || { data: [] };
                }
            } catch (err) {
                console.error('getAssets error', err);
            } finally {
                this.is_loading = false;
            }
        },

        async getAssetTypes() {
            try {
                const res = await axios.get(typesUrl);
                this.assetTypes = res.data.data || res.data || [];
            } catch (err) {
                console.error('getAssetTypes error', err);
            }
        },

        async getRooms() {
            try {
                const res = await axios.get(roomsUrl, { params: { all: 1 } });
                this.rooms = res.rooms || [];
            } catch (err) {
                console.error('getRooms error', err);
            }
        },

        applyFilters() {
            this.pagination.current_page = 1;
            this.getAssets();
        },

        onPageChange(page) {
            if (page >= 1 && page <= this.pagination.total_page) {
                this.pagination.current_page = page;
                this.getAssets();
            }
        },

        openModal() {
            this.resetForm();
            this.errors = {};
            const $el = $('#modalAddAsset');
            if ($el && typeof $el.modal === 'function') {
                $el.modal({ backdrop: 'static', keyboard: false });
                $el.modal('show');
                this.modalInstance = $el;
                return;
            }
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const modalEl = document.getElementById('modalAddAsset');
                this.modalInstance = new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: false });
                this.modalInstance.show();
                return;
            }
            const modalEl = document.getElementById('modalAddAsset');
            if (modalEl) modalEl.style.display = 'block';
        },

        closeModal() {
            if (this.modalInstance) {
                try {
                    if (this.modalInstance instanceof jQuery || (this.modalInstance && typeof this.modalInstance.modal === 'function')) {
                        this.modalInstance.modal('hide');
                        return;
                    }
                } catch (e) { /* ignore */ }

                if (typeof this.modalInstance.hide === 'function') {
                    try { this.modalInstance.hide(); return; } catch (e) { /* ignore */ }
                }
            }
            // fallback
            const modalEl = document.getElementById('modalAddAsset');
            if (modalEl) modalEl.style.display = 'none';
        },

        openEditModal() {
            this.resetForm();
            this.errors = {};
            // jQuery bootstrap (BS4) support
            const $el = $('#modalEditAsset');
            if ($el && typeof $el.modal === 'function') {
                $el.modal({ backdrop: 'static', keyboard: false });
                $el.modal('show');
                this.modalInstance = $el;
                return;
            }
            // bootstrap 5 support
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const modalEl = document.getElementById('modalEditAsset');
                this.modalInstance = new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: false });
                this.modalInstance.show();
                return;
            }
            // fallback
            const modalEl = document.getElementById('modalEditAsset');
            if (modalEl) modalEl.style.display = 'block';
        },

        closeEditModal() {
            if (this.modalInstance) {
                try {
                    if (this.modalInstance instanceof jQuery || (this.modalInstance && typeof this.modalInstance.modal === 'function')) {
                        this.modalInstance.modal('hide');
                        return;
                    }
                } catch (e) { /* ignore */ }

                if (typeof this.modalInstance.hide === 'function') {
                    try { this.modalInstance.hide(); return; } catch (e) { /* ignore */ }
                }
            }
            const modalEl = document.getElementById('modalEditAsset');
            if (modalEl) modalEl.style.display = 'none';
        },

        resetForm() {
            this.form = {
                name: '',
                sku: '',
                asset_type_id: '',
                room_id: '',
                purchase_date: '',
                purchase_price: null,
                depreciation_rate: 0,
                note: '',
                status: 'available'
            };
            this.errors = {};
        },

        resetEditForm() {
            this.editForm = {
                name: '',
                sku: '',
                asset_type_id: '',
                room_id: '',
                purchase_date: '',
                purchase_price: null,
                depreciation_rate: 0,
                note: '',
                status: 'available'
            };
            this.errors = {};
        },

        formatMoney(v) {
            if (v == null || v === '') return '0';
            return Number(v).toLocaleString('vi-VN', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
        },

            getStatusBadgeClass(status) {
            const classes = {
                available: 'text-success',
                in_use: 'text-primary',
                maintenance: 'text-warning',
                damaged: 'text-danger',
                disposed: 'text-secondary'
            };
            return classes[status] || 'text-secondary';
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

        refreshData() {
            this.filters = {
                search: '',
                action: '',
                status: '',
                dateFrom: '',
                dateTo: ''
            };
            this.pagination.current_page = 1;
            this.getAssets();
        },

        exportData() {
            alert('Chức năng xuất Excel đang được phát triển');
            return;
        },

        showUrl(asset) {
            return asset.show_url || `/admin/assets/${asset.id}`;
        },

        editAsset(asset) {
            this.editForm = { ...asset };
            this.editForm.purchase_date = this.formatDateTime(asset.purchase_date, 'YYYY-MM-DD');
            this.openEditModal();
        },

        deleteAsset(asset) {
            if(confirm("Bạn có chắc chắn muốn xóa tài sản này?")) {
                this.deleteAssetById(asset);
            }
        },

        deleteAssetById(asset) {
            this.assetId = asset.id;
            this.is_loading = true;
            axios.delete(deleteUrl.replace('{id}', this.assetId))
                .then(() => {
                    this.getAssets();
                    alert('Xóa tài sản thành công!');
                })
                .catch(err => {
                    alert(err.message || 'Lỗi khi xóa tài sản.');
                })
                .finally(() => {
                    this.is_loading = false;
                });
        },

        hasError(field) {
            return this.errors && this.errors[field] && this.errors[field].length > 0;
        },

        firstError(field) {
            return this.hasError(field) ? this.errors[field][0] : '';
        },

        async submitForm() {
            this.is_loading = true;
            this.errors = {};

            const headers = { Accept: 'application/json' };
            if (this.csrfToken) headers['X-CSRF-TOKEN'] = this.csrfToken;
            console.log(this.form);
            
            const payload = { ...this.form };
            await axios.post(createUrl, payload, { headers })
                .then(() => {
                    this.closeModal();
                    this.resetForm();
                    this.getAssets();
                    alert('Thêm tài sản thành công!');
                })
                .catch(err => {
                    if (err && err.code === 422) {
                        this.errors = err.message || {};
                    } else {
                        alert(err.message || 'Lỗi khi thêm tài sản vào hệ thống.');
                    }
                })
                .finally(() => {
                    this.is_loading = false;
                });
        },

        async submitFormEdit() {
            this.is_loading = true;
            this.errors = {};

            const headers = { Accept: 'application/json' };
            if (this.csrfToken) headers['X-CSRF-TOKEN'] = this.csrfToken;

            const payload = { ...this.editForm };
            await axios.post(updateUrl, payload, { headers })
                .then(() => {
                    this.closeEditModal();
                    this.resetEditForm();
                    this.getAssets();
                    alert('Cập nhật thành công!');
                })
                .catch(err => {
                    alert(err.message || 'Lỗi khi cập nhật tài sản.');
                })
                .finally(() => {
                    this.is_loading = false;
                });
        },

        async confirmDelete(asset) {
            if (!confirm(`Bạn có chắc muốn xóa tài sản "${asset.name}"?`)) return;
            const url = asset.delete_url || `/admin/assets/${asset.id}`;
            const headers = {};
            if (this.csrfToken) headers['X-CSRF-TOKEN'] = this.csrfToken;
            try {
                await axios.post(url, { _method: 'DELETE' }, { headers });
                await this.getAssets();
                this.flash = 'Xóa thành công';
            } catch (err) {
                console.error('confirmDelete error', err);
                const msg = (err.response && err.response.data && err.response.data.message) ? err.response.data.message : 'Xóa thất bại';
                alert(msg);
            }
        },

        formatDateTime(datetime, format = 'DD/MM/YYYY') {
            return moment(datetime).format(format);
        },

        showTransferModal(asset) {
            this.transferForm.asset_id = asset.id;
            if (asset.room_id) {
                this.transferForm.old_room_id = asset.room.id;
                this.transferForm.old_room_name = asset.room.room_name;
            }
            
            $('#transferModal').modal('show');
        },

        closeTransferModal() {
            $('#transferModal').modal('hide');
            this.transferForm = {
                asset_id: '',
                old_room_id: '',
                new_room_id: '',
                old_room_name: '',
                new_room_name: '',
                note: '',
            };
        },

        async transferAsset() {
            this.errors = {};
            if (!this.validateTransferForm()) return;
            this.is_loading = true;
            const headers = {};
            if (this.csrfToken) headers['X-CSRF-TOKEN'] = this.csrfToken;
            try {
                const response = await axios.post(`/api/v1/assets/room-transfer`, this.transferForm);
                if (response.code === 200) {
                    this.getAssets();
                    this.closeTransferModal();
                    alert('Chuyển phòng thành công');
                    this.transferForm = {
                        asset_id: '',
                        old_room_id: '',
                        new_room_id: '',
                        old_room_name: '',
                        new_room_name: '',
                        note: '',
                    };
                } else {
                    alert(response.message);
                }
            } catch (err) {
                console.error('transferAsset error', err);
                const msg = (err.response && err.response.data && err.response.data.message) ? err.response.data.message : 'Chuyển phòng thất bại';
                alert(msg);
            } finally {
                this.is_loading = false;
            }
        },

        validateTransferForm() {
            this.errors = {};
            if (!this.transferForm.new_room_id) {
                this.errors.new_room_id = ['Vui lòng chọn phòng mới'];
                return false;
            }
            if (!this.transferForm.note) {
                this.errors.note = ['Vui lòng nhập ghi chú'];
                return false;
            }
            return true;
        },
        async getStatusList() {
            axios.get(statusListUrl)
            .then(response => {
                this.statusList = response.data;
            })
            .catch(error => {
                console.error('getStatusList error', error);
            })
            .finally(() => {
                this.is_loading = false;
            });
        },
    },

    created() {
        this.getAssets();
        this.getAssetTypes();
        this.getRooms();
        this.getStatusList();
    },

    mounted() {
        if (this.csrfToken) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = this.csrfToken;
        }
        if (window.__ASSET_ERRORS) {
            this.errors = window.__ASSET_ERRORS;
            this.openModal();
        }
    }
};
</script>

<style scoped>
.asset-wrapper .table td {
    vertical-align: middle;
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

.invalid-feedback {
    display: block;
    font-style: italic;
}

.spinner-border {
    vertical-align: text-bottom;
}
</style>
