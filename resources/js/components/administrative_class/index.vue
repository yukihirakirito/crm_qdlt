<template>
    <div class="w-100">
        <loading :active.sync="isLoading" :can-cancel="true" :is-full-page="true" />
        <div id="app">
            <div class="container-fluid py-4">
                <div class="card shadow">
                    <div class="card-header bg-white border-bottom">
                        <h1 class="h3 mb-3 text-dark font-weight-bold">Hệ thống Quản lý Lớp Hành chính</h1>
                        
                        <!-- Navigation Pills -->
                        <ul class="nav nav-pills" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link" :class="{ active: activeTab === 'classes' }" 
                                   href="#" @click.prevent="activeTab = 'classes'">
                                    Danh sách Lớp
                                </a>
                            </li>
                            <li class="nav-item" v-if="selectedClass">
                                <a class="nav-link" :class="{ active: activeTab === 'students' }" 
                                   href="#" @click.prevent="activeTab = 'students'">
                                    Sinh viên ({{ selectedClass.code }})
                                </a>
                            </li>
                            <li class="nav-item" v-if="selectedClass">
                                <a class="nav-link" :class="{ active: activeTab === 'subjects' }" 
                                   href="#" @click.prevent="activeTab = 'subjects'">
                                    Môn học ({{ selectedClass.code }})
                                </a>
                            </li>
                        </ul>
                    </div>
    
                    <div class="card-body">
                        <!-- Classes Tab -->
                        <div v-if="activeTab === 'classes'">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="search-box">
                                        <i class="fas fa-search search-icon"></i>
                                        <input 
                                            type="text" 
                                            class="form-control search-input" 
                                            placeholder="Tìm kiếm lớp..."
                                            v-model="searchParams.search"
                                            @keyup.enter="searchAdministrativeClasses()"
                                        >
                                    </div>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button class="btn btn-primary" @click="openModal('class')">
                                        <i class="fas fa-plus"></i> Thêm lớp
                                    </button>
                                </div>
                            </div>
    
                            <div class="row" id="classes_box">
                                <div class="col-md-6 col-lg-4 mb-4" v-for="cls in classes" :key="cls.id">
                                    <div class="card card-hover h-100">
                                        <div class="card-body">
                                            <div class="d-flex align-items-start mb-3">
                                                <div>
                                                    <h5 class="card-title font-weight-bold">{{ cls.code }}</h5>
                                                    <p class="card-text text-muted">{{ cls.name }}</p>
                                                </div>
                                                <div class="dropdown ml-auto">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                            type="button" :id="'dropdown' + cls.id" 
                                                            data-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-right" :aria-labelledby="'dropdown' + cls.id">
                                                        <a class="dropdown-item" href="#" @click.prevent="viewClass(cls)">
                                                            <i class="fas fa-eye"></i> Xem chi tiết
                                                        </a>
                                                        <a class="dropdown-item" href="#" @click.prevent="openModal('class', cls)">
                                                            <i class="fas fa-edit"></i> Chỉnh sửa
                                                        </a>
                                                        <div class="dropdown-divider"></div>
                                                        <a class="dropdown-item text-danger" href="#" @click.prevent="deleteItem('class', cls.code)">
                                                            <i class="fas fa-trash"></i> Xóa
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <p class="mb-1"><strong>Khóa:</strong> {{ cls.grade_created }}</p>
                                                <p class="mb-1"><strong>Ngành:</strong> {{ cls.brand_name }} - {{ cls.brand_code }}</p>
                                                <p class="mb-1"><strong>CVHT:</strong> {{ cls.advisor_name }}</p>
                                            </div>
                                            
                                            <div class="d-flex justify-content-between border-top pt-3">
                                                <span class="badge badge-info badge-custom">
                                                    <i class="fas fa-users"></i> {{ cls.num_of_student }} SV
                                                </span>
                                                <span class="badge badge-success badge-custom">
                                                    <i class="fas fa-book-open"></i> {{ cls.num_of_subject }} môn
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="w-100">
                                <pagination 
                                    :total-pages="pagination.total_page" 
                                    :total="pagination.total" 
                                    :per-page="pagination.per_page" 
                                    :current-page="pagination.current_page" 
                                    @pagechanged="onPageChange" 
                                />
                            </div>
                        </div>
    
                        <!-- Students Tab -->
                        <div v-if="activeTab === 'students' && selectedClass">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h4 class="font-weight-bold">Danh sách Sinh viên - {{ selectedClass.name }}</h4>
                                    <p class="text-muted">Cố vấn học tập: {{ selectedClass.advisor_name }} ({{ selectedClass.advisor }})</p>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button class="btn btn-success" @click="openModal('student')">
                                        <i class="fas fa-plus"></i> Thêm Sinh viên
                                    </button>
                                </div>
                            </div>
    
                            <div class="table-responsive table-responsive-custom">
                                <table class="table table-hover mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Mã SV</th>
                                            <th>Họ tên</th>
                                            <th>Email</th>
                                            <th>Điện thoại</th>
                                            <th>Giới tính</th>
                                            <th width="100" class="text-center">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="student in selectedClass.students" :key="student.id">
                                            <td class="font-weight-bold">{{ student.student_code }}</td>
                                            <td>{{ student.user_surname }} {{ student.user_middlename }} {{ student.user_givenname }}</td>
                                            <td>{{ student.user_email }}</td>
                                            <td>{{ student.user_telephone }}</td>
                                            <td>{{ student.gender === 1 ? 'Nam' : 'Nữ' }}</td>
                                            <td class="text-center">
                                                <!-- <button class="btn btn-sm btn-outline-primary btn-action" 
                                                        @click="openModal('student', student)">
                                                    <i class="fas fa-edit"></i>
                                                </button> -->
                                                <button class="btn btn-sm btn-outline-danger btn-action" 
                                                        @click="deleteItem('student', student.student_code)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
    
                        <!-- Subjects Tab -->
                        <div v-if="activeTab === 'subjects' && selectedClass">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h4 class="font-weight-bold">Khung đào tạo - {{ selectedClass.curriculum_name }}</h4>
                                    <p class="">
                                        Chuyên ngành: {{ (selectedClass.chuyen_nganh_hep != null && selectedClass.chuyen_nganh_hep != '') ? selectedClass.chuyen_nganh_hep : selectedClass.chuyen_nganh }}
                                    </p>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button class="btn btn-info" @click="openPrintModal(selectedClass)">
                                        <i class="fas fa-print"></i> In bảng điểm
                                    </button>
                                </div>
                            </div>
    
                            <div class="table-responsive table-responsive-custom">
                                <table class="table table-hover mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>STT</th>
                                            <th>Mã môn</th>
                                            <th>Mã chuyển đổi</th>
                                            <th>Tên môn</th>
                                            <th>Số tín chỉ</th>
                                            <th>Học kỳ</th>
                                            <!-- <th width="100">Thao tác</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(subject, index) in selectedClass.subjects" :key="subject.id">
                                            <td>{{ index + 1 }}</td>
                                            <td class="font-weight-bold">{{ subject.subject_code }}</td>
                                            <td>{{ subject.skill_code }}</td>
                                            <td>{{ subject.subject_name }}</td>
                                            <td>{{ subject.number_of_credit }}</td>
                                            <td>Học kỳ {{ subject.period_name }}</td>
                                            <!-- <td>
                                                <button class="btn btn-sm btn-outline-primary btn-action" 
                                                        @click="openModal('subject', subject)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger btn-action" 
                                                        @click="deleteItem('subject', subject.id)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td> -->
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    
            <!-- Modal -->
            <div class="modal fade" id="itemModal" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <span v-if="modalType === 'class'">{{ classForm.id ? 'Chỉnh sửa lớp' : 'Thêm lớp mới' }}</span>
                                <span v-if="modalType === 'student'">{{ studentForm.id ? 'Chỉnh sửa sinh viên' : 'Thêm sinh viên mới' }}</span>
                                <span v-if="modalType === 'subject'">{{ subjectForm.id ? 'Chỉnh sửa môn học' : 'Thêm môn học mới' }}</span>
                            </h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <form>
                            <div class="modal-body">
                                <!-- Class Form -->
                                <div v-if="modalType === 'class'">
                                    <div class="form-group">
                                        <label>Mã lớp</label>
                                        <input 
                                            type="text" 
                                            class="form-control" 
                                            v-model="classForm.code" 
                                            placeholder="Nhập mã lớp" 
                                            required
                                        >
                                    </div>
                                    <div class="form-group">
                                        <label>Tên đầy đủ</label>
                                        <input 
                                            type="text" 
                                            class="form-control" 
                                            v-model="classForm.name" 
                                            placeholder="Nhập tên lớp" 
                                            required
                                        >
                                    </div>
                                    <div class="form-group">
                                        <label>Khóa</label>
                                        <select 
                                            type="text" 
                                            class="form-control" 
                                            v-model="classForm.grade_created" 
                                            required
                                        >
                                            <option value="" disabled>Chọn khóa nhập học</option>
                                            <option v-for="course in khoa_nhap_hoc" :key="course.id" :value="course.id">
                                                {{ course.khoa }}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Ngành</label>
                                        <select 
                                            class="form-control" 
                                            v-model="classForm.brand_code" 
                                            required
                                        >
                                            <option value="" disabled>Chọn ngành</option>
                                            <option v-for="brand in brandList" :key="brand.id" :value="brand.code">
                                                {{ brand.name }} - {{ brand.code }}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Khung đào tạo</label>
                                        <select 
                                            class="form-control" 
                                            v-model="classForm.curriculum_id" 
                                            :disabled="!classForm.brand_code"
                                            required
                                        >
                                            <option value="" disabled>Chọn khung đào tạo</option>
                                            <option v-for="curriculum in filteredCurriculum" :key="curriculum.id" :value="curriculum.id">
                                                {{ curriculum.name }}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Cố vấn học tập</label>
                                        <select 
                                            class="form-control" 
                                            v-model="classForm.advisor" 
                                            required
                                        >
                                            <option value="">Chọn cố vấn học tập</option>
                                            <option v-for="advisor in teacherList" :key="advisor.id" :value="advisor.user_login">
                                                {{ advisor.teacher_name }} ({{ advisor.user_login }})
                                            </option>
                                        </select>
                                    </div>
                                    <!-- <div class="form-group">
                                        <label>Điện thoại CVHT</label>
                                        <input type="text" class="form-control" v-model="classForm.advisorPhone">
                                    </div>
                                    <div class="form-group">
                                        <label>Email CVHT</label>
                                        <input type="email" class="form-control" v-model="classForm.advisorEmail">
                                    </div> -->
                                </div>
    
                                <!-- Student Form -->
                                <div v-if="modalType === 'student'">
                                    <div class="form-group">
                                        <label>Mã sinh viên</label>
                                        <input type="file" class="form-control" @change="onFileChange" required>
                                        <a href="/example/import/template_upload_student_to_administrative_class.xlsx" target="_blank"> 
                                            <i class="fas fa-download"></i>
                                            Tải xuống file mẫu
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
                                <button type="button" class="btn btn-success" @click="handleSubmit()">
                                    <span v-if="modalType === 'class'">{{ classForm.id ? 'Cập nhật' : 'Thêm mới' }}</span>
                                    <span v-if="modalType === 'student'">{{ studentForm.id ? 'Cập nhật' : 'Thêm mới' }}</span>
                                    <span v-if="modalType === 'subject'">{{ subjectForm.id ? 'Cập nhật' : 'Thêm mới' }}</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="printModal" tabindex="-1" role="dialog" aria-labelledby="printModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="printModalLabel">In bảng điểm tổng kết</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <input type="hidden" v-model="exportBangDiem.class_id">
                                <label>Chọn loại bảng điểm <i class="text-danger">(*)</i></label>
                                <select class="form-control" v-model="exportBangDiem.type">
                                    <option :value="null">Chọn loại bảng điểm</option>
                                    <option value="bang_diem_theo_mon">Bảng điểm theo môn</option>
                                    <option value="bang_diem_theo_ky">Bảng điểm theo học kỳ</option>
                                    <option value="bang_diem_theo_nam">Bảng điểm theo năm học</option>
                                    <option value="bang_diem_theo_ki_thu">Bảng điểm theo kỳ thứ</option>
                                    <option value="bang_diem_doi_soat">Bảng điểm đối soát</option>
                                </select>
                            </div>
                            <div class="form-group" v-if="exportBangDiem.type === 'bang_diem_theo_ky'">
                                <label>Chọn học kỳ <i class="text-danger">(*)</i></label>
                                <select class="form-control" v-model="exportBangDiem.term_id">
                                    <option :value="null">Chọn kỳ</option>
                                    <option v-for="term in terms" :key="term.id" :value="term.id">
                                        {{ term.term_name }}
                                    </option>
                                </select>
                            </div>
                            <div class="form-group" v-if="exportBangDiem.type === 'bang_diem_theo_nam'">
                                <label>Chọn năm học <i class="text-danger">(*)</i></label>
                                <select class="form-control" v-model="exportBangDiem.year">
                                    <option :value="null">Chọn năm học</option>
                                    <option v-for="year in years" :key="year" :value="year">
                                        {{ year }}
                                    </option>
                                </select>
                            </div>
                            <div class="form-group" v-if="exportBangDiem.type === 'bang_diem_theo_ki_thu'">
                                <label>Chọn kỳ thứ <i class="text-danger">(*)</i></label>
                                <select class="form-control" v-model="exportBangDiem.kithu">
                                    <option :value="null">Chọn kỳ</option>
                                    <option v-for="period in classPeriods" :key="period.id" :value="period.id">
                                        {{ period.period_name }}
                                    </option>
                                </select>
                            </div>
                            <div class="form-group" v-if="exportBangDiem.type === 'bang_diem_theo_mon'">
                                <label>Chọn môn <i class="text-danger">(*)</i></label>
                                <select class="form-control" v-model="exportBangDiem.subject_code">
                                    <option :value="null">Chọn môn</option>
                                    <div v-if="selectedClass && selectedClass.subjects && selectedClass.subjects.length > 0">
                                        <option v-for="subject in selectedClass.subjects" :key="subject.subject_code" :value="subject.subject_code">
                                            {{ subject.subject_code }} - {{ subject.subject_name }}
                                        </option>
                                    </div>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
                            <button type="button" class="btn btn-success" @click="printBangDiem()">In</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
    import Pagination from "../paginate/index.vue";
    import Loading from "vue-loading-overlay";
    import "vue-loading-overlay/dist/vue-loading.css";
    export default {
        name: "administrative_class",
        components: {
            Pagination,
            Loading,
        },
        data() {
            return {
                isLoading: false,
                activeTab: 'classes',
                selectedClass: null,
                modalType: '',
                searchTerm: '',
                classes: [],
                classForm: {
                    code: '', name: '', name: '', grade_created: '', brand_code: '', curriculum_id: '', advisor: ''
                },
                studentForm: {
                    file_path: '',
                    file: null,
                },
                subjectForm: {
                    code: '', name: '', credits: '', semester: ''
                },
                brandList: [],
                curriculumList: [],
                khoa_nhap_hoc: [],
                teacherList: [],
                pagination: {
                    path: "",
                    total_page: 0,
                    total: 0,
                    per_page: 0,
                    current_page: 1,
                },
                searchParams: {
                    search: '',
                    page: 1,
                    limit: 9,
                },
                exportBangDiem: {
                    class_id: null,
                    type: 'bang_diem_theo_mon',
                    term_id: null,
                    year: null,
                    kithu: null,
                    subject_code: null,
                },
                terms: [],
                years: [],
                classPeriods: [],
            }
        },
        computed: {
            filteredCurriculum() {
                return this.curriculumList.filter(curriculum => curriculum.brand_code == this.classForm.brand_code );
            }
        },
        watch: {
            "exportBangDiem.type": async function() {
                if(this.exportBangDiem.type === 'bang_diem_theo_ki_thu') {
                    this.isLoading = true;
                    await this.getClassPeriods();
                    this.isLoading = false;
                }
            }
        },
        created() {
            this.getTerms();
            this.getBrandList();
            this.getCurriculumList();
            this.getListGradeCreated();
            this.getListTeacher();
            this.getAdministrativeClasses();
        },
        methods: {
            getTerms() {
                axios.get('/api/v1/terms')
                .then(response => {
                    this.terms = response.data;
                    
                    this.years = this.terms.map((item) => item.year);
                    this.years = [...new Set(this.years)];

                })
                .catch(error => {
                    console.error('Error fetching terms:', error);
                });
            },
            getBrandList() {
                axios.get('/api/v1/brand/get-list')
                .then(response => {
                    this.brandList = response.data;
                })
                .catch(error => {
                    console.error('Error fetching brand list:', error);
                });
            },
            getCurriculumList() {
                axios.get('/api/v1/fees/curriculums')
                .then(response => {
                    this.curriculumList = response.data;
                })
                .catch(error => {
                    console.error('Error fetching curriculum list:', error);
                });
            },
            getListGradeCreated() {
                axios.get("/api/v1/other_manage/khoa_nhap_hoc/list")
                .then((res) => {
                    this.khoa_nhap_hoc = res.data;
                })
                .catch((err) => {
                    this.khoa_nhap_hoc = [];
                    alert("Thất bại! Có lỗi xảy ra!");
                });
            },
            getListTeacher() {
                axios.get("/api/v1/other_manage/teacher/list")
                .then((res) => {
                    this.teacherList = res.data;
                })
                .catch((err) => {
                    this.teacherList = [];
                    alert("Thất bại! Có lỗi xảy ra!");
                });
            },
            getListStudent() {
                axios.get("/api/v1/other_manage/student/list")
                .then((res) => {
                    this.studentList = res.data;
                })
                .catch((err) => {
                    this.studentList = [];
                    alert("Thất bại! Có lỗi xảy ra!");
                });
            },
            searchAdministrativeClasses() {
                this.searchParams.page = 1;
                this.getAdministrativeClasses();
            },

            async getAdministrativeClasses() {
                this.isLoading = true;
                await axios.get("/api/v1/administrative_class/list", {
                    params: this.searchParams,
                })
                .then((res) => {
                    this.classes = res.data.data;
                    if (this.selectedClass) {
                        this.selectedClass = this.classes.find(cls => cls.id === this.selectedClass.id);
                    }
                    this.pagination = {
                        path: res.data.path,
                        total: res.data.total,
                        current_page: res.data.current_page,
                        per_page: parseInt(res.data.per_page),
                        total_page: res.data.last_page,
                    };
                    this.isLoading = false;
                })
                .catch((err) => {
                    this.classes = [];
                    alert("Thất bại! Có lỗi xảy ra!");
                    this.isLoading = false;
                });
            },
            resetForms() {
                this.classForm = { code: '', name: '', brand_code: '', curriculum_id: '', advisor: '', grade_created: '' };
                this.studentForm = { file_path: null, file: null };
                this.subjectForm = { code: '', name: '', credits: '', semester: '' };
            },
            openModal(type, item = null) {
                this.modalType = type;
                if (item) {
                    if (type === 'class') this.classForm = {...item};
                    else if (type === 'student') this.studentForm = {...item};
                    else if (type === 'subject') this.subjectForm = {...item};
                } else {
                    this.resetForms();
                }
                $('#itemModal').modal('show');
            },
            closeModal() {
                $('#itemModal').modal('hide');
                this.resetForms();
            },
            viewClass(cls) {
                this.selectedClass = cls;
                this.activeTab = 'students';
            },
            onPageChange(page) {
                this.searchParams.page = page;
                this.getAdministrativeClasses();
            },
            async handleSubmit() {
                if (this.modalType === 'class') {
                    if (this.classForm.id) {
                        // Edit class
                        const index = this.classes.findIndex(cls => cls.id === this.classForm.id);
                        Vue.set(this.classes, index, {...this.classForm});
                    } else {
                        // Add new class
                        this.createAdministrativeClass();
                    }
                } else if (this.modalType === 'student' && this.selectedClass) {
                    this.importStudent();
                }
            },
            deleteItem(type, code) {
                if (confirm('Bạn có chắc chắn muốn xóa?')) {
                    if (type === 'class') {
                        this.deleteClass(code);
                    } else if (type === 'student' && this.selectedClass) {
                        this.deleteStudent(code);
                    }
                }
            },
            createAdministrativeClass() {
                const newClass = this.classForm;
                this.isLoading = true;
                axios.post('/api/v1/administrative_class/create', newClass)
                .then(response => {
                    this.isLoading = false;
                    alert(response.message);
                    this.getAdministrativeClasses();
                    this.closeModal();
                    this.resetForms();
                })
                .catch(error => {
                    this.isLoading = false;
                    alert(error.message);
                });
            },
            onFileChange(event) {
                this.studentForm.file_path = event.target.value;
                this.studentForm.file = event.target.files[0];
            },
            async importStudent() {
                if (!this.studentForm.file_path) {
                    alert('Vui lòng chọn file');
                    return;
                }
                this.isLoading = true;
                let formData = new FormData();
                formData.append('file', this.studentForm.file);
                formData.append('class_id', this.selectedClass.id);
                const config = {
                    headers: {
                        "content-type": "multipart/form-data"
                    },
                };
                await axios.post('/api/v1/administrative_class/import_student', formData, config)
                .then(response => {
                    this.isLoading = false;
                    alert(`Thành công: ${response.data.success} \nThất bại: ${response.data.fail}`);
                    this.getAdministrativeClasses();
                    this.closeModal();
                    this.resetForms();
                })
                .catch(error => {
                    this.isLoading = false;
                    alert(error.message);
                });
            },
            deleteClass(code) {
                this.isLoading = true;
                const postData = {
                    code: code,
                };
                axios.post('/api/v1/administrative_class/delete_class', postData)
                .then(response => {
                    alert(response.message);
                    this.getAdministrativeClasses();
                    this.isLoading = false;
                })
                .catch(error => {
                    alert(error.message);
                    this.isLoading = false;
                });
            },
            async deleteStudent(student_code) {
                this.isLoading = true;
                const postData = {
                    student_code: student_code,
                    class_id: this.selectedClass.id
                };
                await axios.post('/api/v1/administrative_class/delete_student', postData)
                .then(response => {
                    alert(response.message);
                    this.getAdministrativeClasses();
                    this.isLoading = false;
                })
                .catch(error => {
                    this.isLoading = false;
                    alert(error.message);
                });
            },
            openPrintModal(classData) {
                this.exportBangDiem.class_id = classData.id;
                $('#printModal').modal('show');
            },
            printBangDiem() {
                const url = '/api/v1/administrative_class/export_grades';
                const params = {
                    ...this.exportBangDiem
                };
                window.location.href = `${url}?${new URLSearchParams(params).toString()}`;
            },
            async getClassPeriods() {
                this.isLoading = true;
                const params = {
                    class_id: this.exportBangDiem.class_id
                };
                await axios.get('/api/v1/administrative_class/get_class_periods', { params })
                .then(response => {
                    this.classPeriods = response.data;
                    this.isLoading = false;
                })
                .catch(error => {
                    this.isLoading = false;
                    alert(error.message);
                });
            },
            getGroupByAdministrativeClass() {
                this.groups = [];
                this.isLoading = true;
                const params = {
                    class_id: this.exportBangDiem.class_id,
                    subject_code: this.exportBangDiem.subject_code
                };
                axios.get('/api/v1/administrative_class/get_all_groups', { params })
                .then(response => {
                    this.groups = response.data;
                    this.isLoading = false;
                })
                .catch(error => {
                    this.isLoading = false;
                    alert(error.message);
                });
            }
        }
    }
</script>   
<style scoped>
.card,
.card-hover {
    border-radius: 1rem !important;
    box-shadow: 0 2px 16px 0 rgba(0,0,0,0.07), 0 1.5px 4px 0 rgba(0,0,0,0.03) !important;
    border: none;
    transition: box-shadow 0.3s, transform 0.2s;
    background: #fff;
}
.card-hover:hover {
    box-shadow: 0 8px 32px 0 rgba(0, 123, 255, 0.15), 0 2px 8px 0 rgba(0,0,0,0.08) !important;
    transform: translateY(-4px) scale(1.01);
}
.card-header {
    border-radius: 1rem 1rem 0 0 !important;
    background: #fff !important;
    padding: 2rem 2rem 1rem 2rem !important;
    border-bottom: 1px solid #f0f2f5 !important;
}
.card-body {
    padding: 2rem !important;
}

.nav-pills .nav-link {
    border-radius: 2rem !important;
    color: #007bff;
    font-weight: 500;
    margin-right: 0.5rem;
    padding: 0.5rem 1.5rem;
    background: #f7faff;
    transition: background 0.2s, color 0.2s;
}
.nav-pills .nav-link.active {
    background-color: #007bff !important;
    color: #fff !important;
    box-shadow: 0 2px 8px 0 rgba(0,123,255,0.10);
}

.btn-primary {
    border-radius: 2rem !important;
    background: linear-gradient(90deg, #007bff 60%, #339dff 100%);
    border: none;
    font-weight: 600;
    box-shadow: 0 2px 8px 0 rgba(0,123,255,0.10);
    padding: 0.5rem 1.5rem;
    transition: background 0.2s, box-shadow 0.2s, transform 0.15s;
}
.btn-primary:hover {
    background: linear-gradient(90deg, #339dff 60%, #007bff 100%);
    box-shadow: 0 4px 16px 0 rgba(0,123,255,0.15);
    transform: translateY(-2px) scale(1.03);
}

.search-box {
    position: relative;
    width: 100%;
}
.search-icon {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: #b0b8c1;
    font-size: 1.1rem;
    z-index: 2;
}
.search-input {
    border-radius: 2rem !important;
    padding-left: 42px !important;
    border: 1.5px solid #e5e8ef;
    background: #f7faff;
    font-size: 1rem;
    height: 2.6rem;
    box-shadow: none;
    transition: border 0.2s, background 0.2s;
}
.search-input:focus {
    border: 1.5px solid #007bff;
    background: #fff;
}

.card-title {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    color: #212529;
}
.card-text {
    font-size: 1.1rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
}
#classes_box p {
    font-size: 1.1rem;
}
.badge-custom {
    font-size: 0.85rem;
    border-radius: 1rem;
    background: #f0f4fa;
    color: #007bff;
    padding: 0.25em 0.75em;
    font-weight: 500;
}

.btn-action {
    padding: 0.3rem 0.6rem;
    margin: 0 0.1rem;
    border-radius: 50%;
    background: #f5f7fa;
    color: #007bff;
    border: none;
    transition: box-shadow 0.2s, background 0.2s, color 0.2s;
    font-size: 1.1rem;
    box-shadow: 0 1px 4px 0 rgba(0,123,255,0.04);
}
.btn-action:hover {
    background: #e8f0fe;
    color: #0056b3;
    box-shadow: 0 2px 8px 0 rgba(0,123,255,0.10);
}

.table-responsive-custom {
    border-radius: 0.75rem;
    overflow: hidden;
}

/* Font & Layout tweaks */
body, .card, .btn, .form-control, .nav-link {
    font-family: 'Segoe UI', 'Roboto', 'Arial', sans-serif !important;
    letter-spacing: 0.01em;
}

/* Card spacing */
.card.card-hover {
    margin-bottom: 2rem !important;
    padding: 1.25rem 1.25rem 1rem 1.25rem !important;
}

/* Responsive tweaks */
@media (max-width: 768px) {
    .card-header, .card-body {
        padding: 1rem !important;
    }
    .btn-primary, .search-input {
        font-size: 0.95rem;
        padding: 0.4rem 1rem;
    }
}

.nav-pills .nav-link.active {
    background-color: #007bff;
}
.badge-custom {
    font-size: 0.75rem;
}
.btn-action {
    padding: 0.25rem 0.5rem;
    margin: 0 0.125rem;
}
.table-responsive-custom {
    border-radius: 0.375rem;
    overflow: hidden;
}
.search-box {
    position: relative;
}
.search-icon {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
}
.search-input {
    padding-left: 35px;
}
</style>
