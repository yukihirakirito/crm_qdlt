<template>
    <div>
        <loading :active.sync="is_loading" :can-cancel="true" :is-full-page="true" />
        <div class="d-flex align-items-center mb-4">
            <div class="filter-icon mr-2">
                <i class="fas fa-filter text-primary" style="font-size: 24px;"></i>
            </div>
            <div class="flex-grow-1 d-flex">
                <div class="mr-3 w-25">
                    <input type="text" class="form-control" placeholder="Mã môn học" v-model="filters.subject_code" @keyup.enter="searchFeeSubjects()">
                </div>
                <div class="mr-3 w-25">
                    <select class="form-control" v-model="filters.curriculum_id" @change="searchFeeSubjects()">
                        <option :value="null">Tất cả khung</option>
                        <option v-for="curriculum in curriculums" :key="curriculum.id" :value="curriculum.id">
                            {{ curriculum.name }}
                        </option>
                    </select>
                </div>
                <div class="mr-3 w-25">
                    <button class="btn btn-primary w-100" @click="downloadSubject()">
                        <i class="fas fa-download"></i> Tải xuống danh sách môn học
                    </button>
                </div>
                <div class="mr-3 w-25">
                    <button class="btn btn-primary w-100" @click="downloadCurriculum()">
                        <i class="fas fa-file-import"></i> Tải xuống danh sách khung đào tạo
                    </button>
                </div>
            </div>
        </div>
        
        <div class="d-flex justify-content-between mb-4">
            <div>
                <button class="btn btn-success" data-toggle="modal" data-target="#importFeeSubjectModal">
                    <i class="fas fa-file-import"></i> Import biểu phí môn học
                </button>
            </div>
            <div>
                <button class="btn btn-primary" @click="downloadFeeSubject()">
                    <i class="fas fa-download"></i> Tải xuống biểu phí môn học
                </button>
            </div>
        </div>
        
        <!-- DataTable -->
        <div class="table-responsive table-striped">
            <table class="table table-bordered table-hover" id="fee-subject-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Mã môn</th>
                        <th>Tên môn</th>
                        <th>Mã chuyển đổi</th>
                        <th>Học phí học đi</th>
                        <th>Học phí học lại</th>
                        <th>Phí thi lại</th>
                        <th>Khung đào tạo</th>
                        <th>Học kỳ</th>
                        <th>Mô tả</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(item, index) in feeSubjects" :key="index">
                        <td>{{ index + 1 }}</td>
                        <td>{{ item.subject_code }}</td>
                        <td>{{ item.subject_name }}</td>
                        <td>{{ item.skill_code }}</td>
                        <td>{{ item.tuition_fee }}</td>
                        <td>{{ item.relearn_fee }}</td>
                        <td>{{ item.retest_fee }}</td>
                        <td>{{ item.curriculum_name }}</td>
                        <td>{{ item.term_name }}</td>
                        <td>{{ item.detail }}</td>
                        <td class="text-center">
                            <button class="btn btn-primary btn-sm" @click="showLogs(item.subject_code, item.curriculum_id)">Xem lịch sử</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="row w-100">
                <div class="col-sm-12"> 
                    <pagination 
                        :total-pages="pagination.total_page" 
                        :total="pagination.total"
                        :per-page="pagination.per_page" 
                        :current-page="pagination.current_page"
                        @pagechanged="onChangePage" 
                    />
                </div>
            </div>
        </div>

        <!-- Logs Modal -->
        <div class="modal fade" id="logsModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Lịch sử thay đổi biểu phí</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <i aria-hidden="true" class="ki ki-close"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered table-hover" id="fee-subject-table">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Mã môn</th>
                                    <th>Tên môn</th>
                                    <th>Mã chuyển đổi</th>
                                    <th>Học phí học đi</th>
                                    <th>Học phí học lại</th>
                                    <th>Phí thi lại</th>
                                    <th>Khung đào tạo</th>
                                    <th>Kỳ tạo phí</th>
                                    <th>Người thực hiện</th>
                                    <th>Thời gian</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(log, index) in logs" :key="index">
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ log.subject_code }}</td>
                                    <td>{{ log.subject_name }}</td>
                                    <td>{{ log.skill_code }}</td>
                                    <td>{{ log.tuition_fee }}</td>
                                    <td>{{ log.relearn_fee }}</td>
                                    <td>{{ log.retest_fee }}</td>
                                    <td>{{ log.curriculum_name }}</td>
                                    <td>{{ log.term_name }}</td>
                                    <td>{{ log.created_by }}</td>
                                    <td>{{ momentFormatDate(log.created_at) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Đóng</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="importFeeSubjectModal" tabindex="-1" role="dialog" aria-labelledby="importFeeSubjectModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importFeeSubjectModalLabel">Cập nhật biểu phí môn học</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="tuition_fee">Import biểu phí môn học</label>
                        <input type="file" class="form-control" id="tuition_fee" @change="onFileChange">
                        <a href="/example/import/template_import_fee_subject.xlsx">
                            <small><i class="fas fa-file-excel"></i> Tải xuống file mẫu</small>
                        </a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="button" class="btn btn-primary" @click="submitImportFeeSubject">Cập nhật</button>
                </div>
            </div>
            </div>
        </div>
    </div>
</template>
    
<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import pagination from "../paginate/index.vue";

export default {
    name: "fee_subject_managerment",
    components: {
        Loading,
        pagination
    },
    data() {
        return {
            dataTable: null,
            selectedId: null,
            selectedRows: [],
            feeSubjects: [],
            errors: {},
            filters: {
                page: 1,
                per_page: 10,
                subject_code: '',
                curriculum_id: null,
            },
            curriculums: [],
            file_import: {
                file: null,
                file_path: null
            },
            is_loading: false,
            pagination: {
                total_page: 1,
                total: 0,
                per_page: 10,
                current_page: 1
            },
            logs: []
        };
    },
    mounted() {
        this.loadFeeSubjects();
        this.loadCurriculums();
    },
    methods: {
        loadFeeSubjects() {
            this.is_loading = true;
            // Mô phỏng dữ liệu từ API
            axios.get('/api/v1/fees/fee-subjects', { params: this.filters })
                .then(response => {
                    this.feeSubjects = response.data.data;
                    this.pagination.current_page = response.data.current_page;
                    this.pagination.total_page = response.data.last_page;
                    this.pagination.total = response.data.total;
                    this.is_loading = false;
                })
                .catch(error => {
                    console.error(error);
                    alert('Đã xảy ra lỗi khi tải dữ liệu');
                    this.is_loading = false;
                });
        },
        searchFeeSubjects() {
            // Reset về trang 1 khi search
            this.filters.page = 1;
            this.pagination.current_page = 1;
            this.loadFeeSubjects();
        },
        loadCurriculums() {
            axios.get('/api/v1/fees/curriculums')
                .then(response => {
                    this.curriculums = response.data;
                })
                .catch(error => {
                    console.error(error);
                    alert('Đã xảy ra lỗi khi tải dữ liệu');
                });
        },
        downloadFeeSubject() {
            // Xử lý tải xuống biểu phí môn học
            const url = '/api/v1/fees/fee-subjects/download';
            window.open(url, '_blank');
        },
        formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleString('vi-VN');
        },
        formatCurrency(value) {
            return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
        },
        downloadCurriculum() {
            const url = '/api/v1/curriculums/download';
            window.open(url, '_blank');
        },
        downloadSubject() {
            const url = '/api/v1/subject/download';
            window.open(url, '_blank');
        },
        onFileChange(event) {
            this.file_import.file = event.target.files[0];
            this.file_import.file_path = event.target.value;
        },
        submitImportFeeSubject() {
            this.is_loading = true;
            if(this.file_import.file_path != null){
                const config = {
                    headers: { "content-type": "multipart/form-data" },
                };
                let formData = new FormData();
                formData.append("file", this.file_import.file);
                // Xử lý submit import biểu phí môn học
                axios.post('/api/v1/fees/fee-subjects/import', formData, config)
                .then(response => {
                    alert(response.data.message);
                    this.loadFeeSubjects();
                    this.is_loading = false;
                })
                .catch(error => {
                    alert(error.data.message);
                    this.is_loading = false;
                });
            }
        },
        onChangePage(page) {
            this.filters.page = page;
            this.pagination.current_page = page;
            this.loadFeeSubjects();
        },
        showLogs(subject_code, curriculum_id) { 
            this.is_loading = true;
            this.logs = [];
            let filters = {
                subject_code: subject_code,
                curriculum_id: curriculum_id,
            }

            axios.get('/api/v1/fees/fee-subjects/get-logs', { params: filters })
                .then(response => {
                    this.logs = response.data;
                    $('#logsModal').modal('show');
                    this.is_loading = false;
                })
                .catch(error => {
                    console.error(error);
                    alert('Đã xảy ra lỗi khi tải dữ liệu');
                    this.is_loading = false;
                });
        },
        momentFormatDate(date) {
            return moment(date).format('DD-MM-YYYY HH:mm:ss');
        },
    }
};
</script>

<style scoped>
</style>
