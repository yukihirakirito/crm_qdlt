<template>
    <div>
        <loading :active.sync="isLoading" :can-cancel="true" :is-full-page="true"></loading>
        <div class="main-content" v-if="!periodDetail">
            <div class="page-header">
                <h1 class="page-title">Quản lý Đợt thu Học phí</h1>
                <p class="page-subtitle">Tạo và quản lý các đợt thu học phí theo kỳ học</p>
            </div>

            <div class="action-bar">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input 
                        type="text" 
                        id="searchInput" 
                        class="search-input" 
                        placeholder="Tìm kiếm đợt thu..." 
                        @keyup.enter="filterFeeTuitionPeriod()" 
                        v-model="filters.search"
                    >
                </div>
                <button class="btn-large btn-outline" @click="exportFeeTuitionPeriod()">📤 Xuất báo cáo</button>
                <button class="btn-large btn-primary" @click="openCreateModal()">+ Tạo đợt thu mới</button>
            </div>
            
            <div class="cards-grid" id="feeCardsContainer" v-if="feeCollections.length > 0">
                <div class="fee-card" v-for="fee in feeCollections" :key="fee.id">
                    <div class="card-header">
                        <div>
                            <div class="card-title">{{ fee.name }}</div>
                            <div class="card-subtitle">{{ fee.department }}</div>
                        </div>
                        <div class="dropdown ml-auto">
                            <button class="btn-large dropdown-toggle px-0 btn-none" 
                                    type="button" :id="'dropdown' + fee.id" 
                                    data-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right" :aria-labelledby="'dropdown' + fee.id">
                                <a 
                                    class="dropdown-item" 
                                    @click.prevent="viewFeeDetail(fee)"
                                >
                                    <i class="fa-solid fa-eye"></i> Xem chi tiết
                                </a>
                                <div class="dropdown-divider" v-if="fee.status === 0 || fee.status === 1"></div>
                                <a 
                                    class="dropdown-item text-danger" 
                                    v-if="fee.status === 0"
                                    @click.prevent="deleteTuitionPeriod(fee.id)"
                                >
                                    <i class="fa-solid fa-trash"></i> Xóa đợt thu học phí
                                </a>
                                <a 
                                    class="dropdown-item text-danger" 
                                    v-else-if="fee.status === 1"
                                    @click.prevent="cancelTuitionPeriod(fee.id)"
                                >
                                    <i class="fa-solid fa-ban"></i> Hủy đợt thu học phí
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-info">
                        <div class="info-item d-flex align-items-center">
                            <span class="info-label">Kỳ học:</span>
                            <span class="info-value ml-2">{{ fee.term_name }}</span>
                        </div>
                        <div class="info-item d-flex align-items-center">
                            <span class="info-label">Khoá nhập học:</span>
                            <span class="info-value ml-2">{{ fee.admission_course_name }}</span>
                        </div>
                        <div class="info-item d-flex align-items-center">
                            <span class="info-label">Người duyệt:</span>
                            <span class="info-value ml-2">{{ fee.approved_by }}</span>
                        </div>
                        <div class="info-item d-flex align-items-center">
                            <span class="info-label">Trạng thái:</span>
                            <span :class="'info-value ml-2 ' + getStatusClass(fee.status)">
                                <b>{{ getStatusText(fee.status) }}</b>
                            </span>
                        </div>
                        <div class="info-item d-flex align-items-center">
                            <span class="info-label">Từ ngày:</span>
                            <span class="info-value ml-2">{{ formatDate(fee.start_date) }}</span>
                        </div>
                        <div class="info-item d-flex align-items-center">
                            <span class="info-label">Đến ngày:</span>
                            <span class="info-value ml-2">{{ formatDate(fee.end_date) }}</span>
                        </div>
                    </div>
                    
                    <div class="card-stats">
                        <div class="stat-item stat-paid text-success">
                            <b>✓ {{ fee.paid_students.length }} SV ({{ paidPercentage(fee) }}%)</b>
                        </div>
                        <div class="stat-item stat-pending text-warning">
                            <b>⏳ {{ fee.pending_students.length }} SV</b>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cards-grid" id="feeCardsContainer" v-else>
                <div class="empty-state">
                    <div class="empty-icon">📋</div>
                    <h3>Chưa có đợt thu học phí nào</h3>
                    <p>Tạo đợt thu đầu tiên để bắt đầu quản lý học phí</p>
                </div>
            </div>

            <pagination
                :total-pages="pagination.total_page"
                :total="pagination.total"
                :per-page="pagination.per_page"
                :current-page="pagination.current_page"
                @pagechanged="onChangePage"
            />
        </div>

        <div v-if="periodDetail" class="detail-tuition">
            <div class="page-header d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title">Chi tiết đợt thu</h1>
                    <p class="page-subtitle">Danh sách sinh viên trong đợt thu học phí</p>
                </div>
                <div v-if="periodDetail.status === 0">
                    <button 
                        class="btn-large btn-success" 
                        @click="approveTuitionPeriod()"
                        style="height: 41px;"
                    >
                        <i class="fa-solid fa-user-check"></i> Duyệt và triển khai
                    </button>
                </div>
            </div>
            <div class="action-bar">
                <button class="btn-large btn-outline" @click="backToFeeCollections()"><i class="fa-solid fa-arrow-left"></i> Quay lại</button>
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input 
                        type="text" 
                        id="searchInput" 
                        class="search-input" 
                        placeholder="Tìm kiếm theo mã sinh viên..." 
                        @keyup.enter="filterStudentTuitionPeriod()" 
                        v-model="filterStudents.search"
                    >
                </div>
                <button class="btn-large btn-outline" @click="exportFeeTuitionPeriodSubject()">📤 Xuất báo cáo chi tiết</button>
                <button 
                    class="btn-large btn-primary" 
                    @click="scanAllStudents()"
                    v-if="periodDetail.status === 0"
                >Quét học phí sinh viên</button>
            </div>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Mã sinh viên</th>
                        <th>Tên sinh viên</th>
                        <th>Kỳ thứ</th>
                        <th>Ngành</th>
                        <th>Trạng thái học</th>
                        <th>Trạng thái thanh toán</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="fee in periodStudents" :key="fee.id">
                        <td>{{ fee.id }}</td>
                        <td>{{ fee.student_code }}</td>
                        <td>{{ fee.student_name }}</td>
                        <td>{{ fee.kithu }}</td>
                        <td>{{ fee.brand_name }}</td>
                        <td>{{ fee.study_status_code }}</td>
                        <td v-if="fee.status == 0" class="text-warning font-weight-bold">Chờ thanh toán</td>
                        <td v-else-if="fee.status == 1" class="text-success font-weight-bold">Đã hoàn thành</td>
                        <td v-else-if="fee.status == -1" class="text-danger font-weight-bold">Đã hủy</td>
                        <td v-else class="text-secondary">--</td>
                        <td class="d-flex justify-content-center">
                            <button class="btn btn-primary mr-1 action-btn" @click="viewFeeDetailSubject(fee)">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                            <button 
                                class="btn btn-danger action-btn" 
                                v-if="periodDetail.status === 0"
                                @click.once="deleteStudentTuitionPeriod(fee)"
                            >
                                <i class="fa-solid fa-user-xmark"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <StudentsPagination
                :total-pages="studentsPagination.total_page"
                :total="studentsPagination.total"
                :per-page="studentsPagination.per_page"
                :current-page="studentsPagination.current_page"
                @pagechanged="onChangeStudentsPage"
            />
        </div>

    
        <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="feeModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="modalTitle">Tạo đợt thu học phí mới</h3>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="feeForm">
                            <div class="form-group">
                                <label class="form-label">Tên đợt thu <span class="text-danger">*</span></label>
                                <input 
                                    v-model="createData.name"
                                    type="text" 
                                    class="form-input" 
                                    id="feeName" 
                                    placeholder="VD: Thu học phí kỳ I năm học 2024-2025" 
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label class="form-label">Loại học phí <span class="text-danger">*</span></label>
                                <select 
                                    v-model="createData.fee_type"
                                    class="form-select" 
                                    id="feeName" 
                                    required
                                >
                                    <option value="HP" selected>Học phí học đi</option>
                                    <!-- <option value="HL">Học phí học lại</option> -->
                                    <!-- <option value="TL">Học phí thi lại</option> -->
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Kỳ học <span class="text-danger">*</span></label>
                                <select 
                                    v-model="createData.term_id"
                                    class="form-select" 
                                    id="semester" 
                                    required
                                >
                                    <option value="">Chọn kỳ học</option>
                                    <option v-if="last_term" :value="last_term.id" selected>{{ last_term.term_name }}</option> 
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Khoá nhập học <span class="text-danger">*</span></label>
                                <select 
                                    v-model="createData.admission_course_id"
                                    class="form-select" 
                                    id="semester" 
                                    required
                                >
                                    <option value="">Chọn khoá nhập học</option>
                                    <option v-for="item in admissionCourses" :value="item.id">{{ item.khoa }}</option> 
                                </select>
                            </div>
                        
                            <div class="form-group">
                                <label class="form-label">Ngày bắt đầu <span class="text-danger">*</span></label>
                                <input 
                                    v-model="createData.start_date"
                                    type="date" 
                                    class="form-input" 
                                    id="startDate" 
                                    required
                                >
                            </div>
                        
                            <div class="form-group">
                                <label class="form-label">Ngày kết thúc <span class="text-danger">*</span></label>
                                <input 
                                    v-model="createData.end_date"
                                    type="date" 
                                    class="form-input" 
                                    id="endDate" 
                                    required
                                >
                            </div>
                        
                            <div class="form-group">
                                <label class="form-label">Khoa/Ngành</label>
                                <select 
                                    v-model="createData.brand_code"
                                    class="form-select" 
                                    id="department"
                                >
                                    <option value="">Chọn ngành</option>
                                    <option v-for="brand in brands" :value="brand.code">
                                        {{ brand.name }} ({{ brand.education_system }})
                                    </option> 
                                </select>
                            </div>
                        
                            <div class="form-group">
                                <label class="form-label">Mô tả</label>
                                <textarea 
                                    v-model="createData.description"
                                    class="form-textarea" 
                                    id="description"
                                    placeholder="Mô tả chi tiết về đợt thu học phí..."
                                ></textarea>
                            </div>
                            <div class="form-actions">
                                <button type="button" class="btn btn-outline" @click="closeCreateModal()">Hủy</button>
                                <button type="button" @click.once="createTuitionFeePeriod()" class="btn btn-primary">Tạo đợt thu</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div 
            tabindex="-1" 
            role="dialog" 
            aria-hidden="false" 
            id="periodDetailSubjectModal"
            aria-labelledby="myLargeModalLabel" 
            class="modal fade bd-example-modal-lg" 
        >
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="periodDetailSubjectModalLabel">Danh sách học phí theo môn</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Mã sinh viên</th>
                                    <th>Mã môn học</th>
                                    <th>Tên môn học</th>
                                    <th>Loại học phí</th>
                                    <th>Số tiền</th>
                                    <th>Trạng thái</th>
                                    <th v-if="periodDetailSubjects.deployment === 0" class="text-center">Xoá</th>
                                    <th v-else-if="periodDetailSubjects.deployment === 1" class="text-center">Huỷ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(subject, index) in periodDetailSubjects.list" :key="index">
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ subject.student_code }}</td>
                                    <td>{{ subject.subject_code }}</td>
                                    <td>{{ subject.subject_name }}</td>
                                    <td>{{ periodDetailSubjects.fee_type }}</td>
                                    <td>{{ subject.amount }}</td>
                                    <td>
                                        <span v-if="subject.status === 0" class="text-warning font-weight-bold">Chờ thanh toán</span>
                                        <span v-else-if="subject.status === 1" class="text-success font-weight-bold">Đã thanh toán</span>
                                        <span v-else-if="subject.status === -1" class="text-danger font-weight-bold">Đã hủy</span>
                                        <span v-else>--</span>
                                    </td>
                                    <td v-if="periodDetailSubjects.deployment === 0" class="text-center">
                                        <button 
                                            type="button" 
                                            class="btn btn-sm btn-danger" 
                                            @click.once="deleteFeeTuitionSubject(subject)"
                                        >Xoá</button>
                                    </td>
                                    <td v-else-if="periodDetailSubjects.deployment === 1" class="text-center">
                                        <button 
                                            type="button" 
                                            class="btn btn-sm btn-danger" 
                                            @click.once="cancelFeeTuitionSubject(subject)"
                                        >Huỷ</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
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
    import StudentsPagination from "../paginate/index.vue";
    import feeTuitionDetail from "./fee_tuition_detail.vue";

    export default {
        name: 'FeeManagement',
        components: {
            Loading,
            pagination,
            StudentsPagination,
            feeTuitionDetail
        },
        data() {
        return {
            isLoading: false,
            filters: {
                page: 1,
                per_page: 3,
                search: '',
            },
            filterStudents: {
                page: 1,
                per_page: 8,
                search: '',
            },
            feeCollections: [],
            terms: [],
            admissionCourses: [],
            brands: [],
            createData: {
                name: '',
                fee_type: '',
                term_id: '',
                admission_course_id: '',
                start_date: '',
                end_date: '',
                brand_code: '',
                description: '',
            },
            pagination: {
                total_page: 1,
                total: 0,
                per_page: 3,
                current_page: 1
            },
            studentsPagination: {
                total_page: 1,
                total: 0,
                per_page: 8,
                current_page: 1
            },
            period_id: null,
            periodDetail: null,
            periodStudents: [],
            periodDetailFeeType: "HP",
            periodDetailSubjects: {
                fee_type: "",
                deployment: null,
                list: []
            },
            isProcessing: false,
        };
    },
    computed: {
        last_term() {
            if (this.terms.length === 0) {
                return null;
            }
            return this.terms[0];
        }
    },
    created() {
        this.getListAdmissionCourse();
        this.getlistSemester();
        this.getListBrand();
        this.getListFeeTuitionPeriod();
    },
    methods: {
        getListFeeTuitionPeriod() {
            this.isLoading = true;
            axios.get('/api/v1/fee_tuition_period/list', {
                params: {
                    page: this.filters.page,
                    per_page: this.filters.per_page,
                    search: this.filters.search
                }
            })
                .then(response => {
                    this.feeCollections = response.data.data;
                    this.pagination.current_page = response.data.current_page;
                    this.pagination.total_page = response.data.last_page;
                    this.pagination.total = response.data.total;
                    this.isLoading = false;
                })
                .catch(error => {
                    console.error('Error fetching fee collections:', error);
                    this.isLoading = false;
                });
        },
        getlistSemester() {
            axios.get('/api/v1/terms')
                .then(response => {
                    this.terms = response.data;
                })
                .catch(error => {
                    console.error('Error fetching semesters:', error);
                });
        },
        getListAdmissionCourse() {
            axios.get("/api/v1/other_manage/khoa_nhap_hoc/list")
            .then((res) => {
                this.admissionCourses = res.data;
            })
            .catch((err) => {
                this.admissionCourses = [];
                alert("Lỗi khi lấy dữ liệu khoá nhập học.");
            });
        },
        getListBrand() {
            axios.get("/api/v1/brand/get-list")
            .then((res) => {
                this.brands = res.data;
            })
            .catch((err) => {
                this.brands = [];
                alert("Lỗi khi lấy dữ liệu brand.");
            });
        },
        filterFeeTuitionPeriod() {
            this.filters.page = 1;
            this.getListFeeTuitionPeriod();
        },
        filterStudentTuitionPeriod() {
            this.filterStudents.page = 1;
            this.viewFeeDetail(this.periodDetail);
        },
        formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('vi-VN');
        },
        openCreateModal() {
            $('#feeModal').modal('show');
        },
        closeCreateModal() {
            $('#feeModal').modal('hide');
        },
        showCardMenu(id) {
            alert(`Menu cho đợt thu ID: ${id}\n- Xem chi tiết\n- Chỉnh sửa\n- Quản lý sinh viên\n- Báo cáo\n- Xóa`);
        },
        createTuitionFeePeriod() {
            this.isLoading = true;
            axios.post('/api/v1/fee_tuition_period/create', {
                name: this.createData.name,
                fee_type: this.createData.fee_type,
                term_id: this.createData.term_id,
                admission_course_id: this.createData.admission_course_id,
                start_date: this.createData.start_date,
                end_date: this.createData.end_date,
                brand_code: this.createData.brand_code,
                description: this.createData.description,
            })
            .then(response => {
                this.feeCollections.unshift(response.data);
                this.closeCreateModal();
                alert("Tạo đợt thu học phí thành công!");
                this.isLoading = false;
            })
            .catch(error => {
                alert(error.message);
                this.isLoading = false;
            });
        },
        getStatusClass(status) {
            if(status === 1) return 'text-success';
            if(status === 2) return 'text-secondary';
            if(status === 0) return 'text-warning';
            return 'text-danger';
        },
        getStatusText(status) {
            if(status === 1) return 'Đang triển khai';
            if(status === 2) return 'Đã kết thúc';
            if(status === 0) return 'Chờ duyệt';
            return 'Đã hủy';
        },
        paidPercentage(fee) {
            if(fee.paid_students.length === 0) return 0;
            return parseFloat((fee.paid_students.length / (fee.paid_students.length + fee.pending_students.length)) * 100).toFixed(2);
        },
        onChangePage(page) {
            this.filters.page = page;
            this.pagination.current_page = page;
            this.getListFeeTuitionPeriod();
        },
        onChangeStudentsPage(page) {
            this.filterStudents.page = page;
            this.studentsPagination.current_page = page;
            this.viewFeeDetail(this.periodDetail);
        },
        deleteTuitionPeriod(id) {
            this.isLoading = true;
            axios.post(`/api/v1/fee_tuition_period/delete`, { id: id})
            .then(response => {
                this.getListFeeTuitionPeriod();
                alert("Xóa đợt thu học phí thành công!");
                this.isLoading = false;
            })
            .catch(error => {
                alert(error.message);
                this.isLoading = false;
            });
        },
        async viewFeeDetail(fee) {
            this.isLoading = true;
            this.periodDetail = fee;
            let params = {
                id: fee.id,
                search: this.filterStudents.search,
                page: this.filterStudents.page,
                per_page: this.filterStudents.per_page
            };
            await axios.get(`/api/v1/fee_tuition_period/detail`, {params})
                .then(response => {
                    this.periodStudents = response.data.data;
                    this.studentsPagination.total_page = response.data.last_page;
                    this.studentsPagination.total = response.data.total;
                    this.studentsPagination.current_page = response.data.current_page;
                    this.isLoading = false;
                })
                .catch(error => {
                    alert(error.message);
                    this.isLoading = false;
                });
        },
        backToFeeCollections() {
            this.periodDetail = null;
        },
        openPeriodDetailSubjectModal() {
            $('#periodDetailSubjectModal').modal('show');
        },
        closePeriodDetailSubjectModal() {
            $('#periodDetailSubjectModal').modal('hide');
        },
        scanAllStudents() {
            this.isLoading = true;
            axios.get(`/api/v1/fee_tuition_period/scan_all_students/${this.periodDetail.id}`)
            .then(response => {
                alert(response.message);
                this.viewFeeDetail(this.periodDetail);
                this.isLoading = false;
            })
            .catch(error => {
                alert(error.message);
                this.isLoading = false;
            });
        },
        viewFeeDetailSubject(fee) {
            this.periodDetailSubjects.deployment = fee.deployment;
            this.periodDetailSubjects.fee_type = fee.fee_type;
            this.periodDetailSubjects.list = fee.subjects;
            this.openPeriodDetailSubjectModal();
        },
        deleteStudentTuitionPeriod(fee) {
            if (!confirm(`Bạn có chắc chắn muốn xóa sinh viên ${fee.student_code} khỏi đợt thu học phí?`)) return;
            this.isLoading = true;
            const data = {
                id: fee.id,
                tuition_period_id: fee.tuition_period_id,
                student_code: fee.student_code,
            };
            axios.post(`/api/v1/fee_tuition_period/delete_student`, data)
                .then(response => {
                    alert(response.message);
                    this.viewFeeDetail(this.periodDetail);
                    this.isLoading = false;
                })
                .catch(error => {
                    alert(error.message);
                    this.isLoading = false;
                });
        },
        async deleteFeeTuitionSubject(subject){
            this.closePeriodDetailSubjectModal();
            if (!confirm(`Bạn có chắc chắn muốn xóa môn ${subject.subject_name} của sinh viên ${subject.student_code}?`)) return;
            this.isLoading = true;
            const data = {
                id: subject.id,
                subject_code: subject.subject_code,
                student_code: subject.student_code,
                tuition_period_id: subject.tuition_period_id,
            };
            await axios.post(`/api/v1/fee_tuition_period/delete_student_subject`, data)
                .then(async response => {
                    alert("Xóa thành công!");
                    this.isLoading = false;
                    await this.viewFeeDetail(this.periodDetail);
                    this.periodDetailSubjects.list = this.periodDetailSubjects.list.filter(item => item.id !== subject.id);
                    this.openPeriodDetailSubjectModal(); 
                })
                .catch(error => {
                    alert(error.message);
                    this.isLoading = false;
                    this.openPeriodDetailSubjectModal(); 
                });
        },
        async cancelFeeTuitionSubject(subject){
            this.closePeriodDetailSubjectModal();
            if (!confirm(`Bạn có chắc chắn muốn hủy môn ${subject.subject_name} của sinh viên ${subject.student_code}?`)) return;
            this.isLoading = true;
            const data = {
                id: subject.id,
                subject_code: subject.subject_code,
                student_code: subject.student_code,
                tuition_period_id: subject.tuition_period_id,
            };
            await axios.post("/api/v1/fee_tuition_period/cancel_student_subject", data)
                .then(async response => {
                    alert("Hủy học phí môn học thành công!");
                    await this.viewFeeDetail(this.periodDetail);
                    return 1;
                })
                .then((status) => {
                    let studentSubjectDetai = this.periodStudents.find(student => student.student_code === data.student_code);
                    this.viewFeeDetailSubject(studentSubjectDetai);
                    this.isLoading = false;
                })
                .catch(error => {
                    this.openPeriodDetailSubjectModal();
                    alert(error.message);
                    this.isLoading = false;
                });
        },
        approveTuitionPeriod(){
            this.isLoading = true;
            axios.post(`/api/v1/fee_tuition_period/approve`, {id: this.periodDetail.id})
                .then(response => {
                    alert(response.message);
                    this.getListFeeTuitionPeriod();
                    this.periodDetail = null;
                    this.isLoading = false;
                })
                .catch(error => {
                    alert(error.message);
                    this.isLoading = false;
                });   
        },
        cancelTuitionPeriod(id){
            this.isLoading = true;
            axios.post(`/api/v1/fee_tuition_period/cancel`, {id: id})
                .then(response => {
                    alert(response.message);
                    this.getListFeeTuitionPeriod();
                    this.periodDetail = null;
                    this.isLoading = false;
                })
                .catch(error => {
                    alert(error.message);
                    this.isLoading = false;
                });   
        },
        exportFeeTuitionPeriod(){
            this.isLoading = true;
            let $url = window.location.origin + "/api/v1/fee_tuition_period/export";
            window.open($url, '_blank');
            this.isLoading = false;
        },

        exportFeeTuitionPeriodSubject(){
            this.isLoading = true;
            let $url = window.location.origin + "/api/v1/fee_tuition_period/export_subject?tuition_period_id=" + this.periodDetail.id;
            window.open($url, '_blank');
            this.isLoading = false;
        },
    },
  };
</script>
  
<style scoped>
body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background-color: #f8fafc;
    color: #334155;
}

.header {
    background: white;
    padding: 12px 24px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.logo {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #1e40af;
    font-size: 18px;
}

.logo::before {
    content: "📚";
    font-size: 20px;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #64748b;
}

.container {
    min-height: calc(100vh - 60px);
}

.main-content {
    padding: 24px;
}

.page-header {
    margin-bottom: 24px;
}

.page-title {
    font-size: 24px;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 8px;
}

.page-subtitle {
    color: #64748b;
}

.action-bar {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 24px;
    gap: 16px;
}

.search-box {
    flex: 1;
    position: relative;
}

.search-input {
    width: 100%;
    padding: 10px 16px 10px 40px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 14px;
    background: white;
}

.search-input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
}

.btn-large {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-outline {
    background: white;
    color: #374151;
    border: 1px solid #d1d5db;
}

.btn-outline:hover {
    background: #f9fafb;
}

.cards-grid {
    display: grid;
    gap: 20px;
    margin-bottom: 24px;
}

.fee-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #e2e8f0;
    transition: all 0.2s;
}

.fee-card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 16px;
}

.card-title {
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 4px;
}

.card-subtitle {
    color: #64748b;
    font-size: 14px;
}

.card-menu {
    background: none;
    border: none;
    padding: 4px;
    cursor: pointer;
    color: #9ca3af;
    border-radius: 4px;
}

.card-menu:hover {
    background: #f3f4f6;
}

.card-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 16px;
}

.info-item {
    font-size: 15px;
}

.info-label {
    color: #6b7280;
    font-weight: 500;
}

.info-value {
    font-size: 14px;
    color: #374151;
    font-weight: 500;
}

.card-stats {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 16px;
    border-top: 1px solid #f1f5f9;
}


.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #6b7280;
}

.empty-icon {
    font-size: 48px;
    margin-bottom: 16px;
}

.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin-top: 32px;
}

.page-btn {
    padding: 8px 12px;
    border: 1px solid #d1d5db;
    background: white;
    color: #374151;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
}

.page-btn:hover {
    background: #f9fafb;
}

.page-btn.active {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

.form-group {
    margin-bottom: 12px;
}

.form-label {
    display: block;
    margin-bottom: 6px;
    font-weight: 500;
    color: #374151;
}

.form-input, .form-select, .form-textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
}

.form-input:focus, .form-select:focus, .form-textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-textarea {
    resize: vertical;
    min-height: 80px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 12px;
}
.btn-none {
    border: none;
    background: none;
}
.btn-none:hover {
    background: none;
}
.action-btn {
    padding-right: 4px;
    border-radius: 6px;
}
.dropdown-item:hover {
    cursor: pointer;
}
.dropdown-item:active {
    background-color: #f5f5f5;
}
</style>
  