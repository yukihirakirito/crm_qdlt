<template>
<div class="w-100">
    <loading
        :active.sync="is_loading"
        :can-cancel="false"
        :is-full-page="true"
    ></loading>
    <div class="row">
        <!-- Left Column - Download Support Data -->
        <div class="col-6">
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title"><b>Tải dữ liệu hỗ trợ xếp lịch</b></h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col">Tên file</th>
                        <th scope="col">Chú thích</th>
                        <th scope="col">Tải xuống</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in activeFormats" :key="index">
                        <th style="align-content:center;" scope="row">{{ index + 1 }}</th>
                        <td style="align-content:center;">{{ item.title }}</td>
                        <td style="align-content:center;">{{ item.decription }}</td>
                        <td class="text-center">
                            <a 
                            v-if="item.status === 1" 
                            :href="getExportUrl(item.type_export)" 
                            target="_blank" 
                            class="btn btn-sm btn-primary"
                            >
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-download" viewBox="0 0 16 16">
                                <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"></path>
                                <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"></path>
                            </svg>
                            </a>
                        </td>
                        </tr>
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
  
        <!-- Right Column - Download Template & Upload -->
        <div class="col-lg-6">
            <div class="kt-portlet kt-portlet--mobile mb-0">
                <!-- Download Template Section -->
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        <b>Tải dữ liệu xếp lịch học</b>
                    </h3>
                    </div>
                </div>
                <div class="kt-portlet__body pb-0">
                    <!-- Status Messages -->
                    <div v-if="statusMessage" :class="`alert alert-${statusMessage.type} alert-bold`" role="alert">
                    <div class="alert-text" v-html="statusMessage.messages"></div>
                    </div>
                    
                    <!-- Error Messages -->
                    <div v-if="errors.length > 0" class="alert alert-danger alert-bold" role="alert">
                    <div class="alert-text">
                        <div v-for="error in errors" :key="error">{{ error }}<br></div>
                    </div>
                    </div>
        
                    <!-- Download Template Form -->
                    <div class="form-group">
                        <label>Học kỳ <span class="kt-font-danger">*</span></label>
                        <select v-model="downloadForm.term_id" class="form-control">
                            <option :value="null">Chọn học kỳ</option>
                            <option v-for="term in terms" :key="term.id" :value="term.id">
                                {{ term.term_name }}
                            </option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Bộ môn <span class="kt-font-danger">*</span></label>
                        <select v-model="downloadForm.department_id" class="form-control">
                        <option :value="null">Chọn bộ môn</option>
                        <option v-for="department in departments" :key="department.id" :value="department.id">
                            {{ department.department_name }} ({{ department.education_system }})
                        </option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Lớp học phần <span class="kt-font-danger">*</span></label>
                        <div class="custom-multiselect">
                            <div 
                                class="multiselect-input form-control" 
                                @click="toggleDropdown"
                                :class="{ 'is-open': isOpen }"
                            >
                                <div class="selected-items" v-if="downloadForm.class.length > 0">
                                    <span 
                                        v-for="item in downloadForm.class" 
                                        :key="item.id" 
                                        class="selected-tag"
                                    >
                                        {{ item.group_name }}
                                        <i class="fa fa-times" @click.stop="removeItem(item)"></i>
                                    </span>
                                </div>
                                <span v-else class="placeholder">Chọn lớp học phần</span>
                                <i class="fa fa-chevron-down dropdown-arrow" :class="{ 'is-open': isOpen }"></i>
                            </div>
                            
                            <div class="dropdown-list" v-show="isOpen">
                                <div class="search-box">
                                    <input 
                                        type="text" 
                                        v-model="searchTerm" 
                                        placeholder="Tìm kiếm..."
                                        class="form-control form-control-sm"
                                        @click.stop
                                    >
                                </div>
                                <div class="options-list">
                                    <div 
                                        v-for="option in filteredOptions" 
                                        :key="option.id"
                                        class="option-item"
                                        :class="{ 'selected': isSelected(option) }"
                                        @click="toggleOption(option)"
                                    >
                                        <i class="fa fa-check" v-if="isSelected(option)"></i>
                                        {{ option.group_name}}  - {{ option.subject_code }} 
                                    </div>
                                    <div v-if="filteredOptions.length === 0" class="no-results">
                                        Không tìm thấy kết quả
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary  float-right" @click="downloadTemplate()">Tải xuống file xếp lịch</button>
                    </div>
                </div>
    
                <!-- Upload Section -->
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        <b>Nhập file xếp lịch học</b>
                    </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <form @submit.prevent="uploadFile">
                        <div class="form-group mb-0">
                            <div class="alert alert-warning font-weight-bold">(*) Vui lòng chuyển định dạng trường "Ngày" sang text.</div>
                            <input 
                                type="file" 
                                class="form-control" 
                                @change="handleFileChange"
                                accept=".xlsx"
                            >
                            <small>Chỉ được tải lên .xlsx(Excel).</small>
                        </div>

                        <div class="form-group float-right">
                            <button type="submit" class="btn btn-primary">Kiểm tra dữ liệu</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row" v-if="previewData.length > 0">
        <div class="col-12">
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title"><b>Kết quả import dữ liệu lịch học</b></h3>
                    </div>
                </div>
    
                <div class="kt-portlet__body">
                    <div class="stats">
                        <div class="stat-card">
                            <h3 id="totalClasses">{{ this.stats.totalClasses }}</h3>
                            <p>Tổng số lớp</p>
                        </div>
                        <div class="stat-card">
                            <h3 id="totalSessions">{{ this.stats.totalSessions }}</h3>
                            <p>Tổng số tiết học</p>
                        </div>
                        <div class="stat-card">
                            <h3 id="validSessions">{{ this.stats.validSessions }}</h3>
                            <p>Hợp lệ</p>
                        </div>
                        <div class="stat-card">
                            <h3 id="invalidSessions">{{ this.stats.invalidSessions }}</h3>
                            <p>Lỗi</p>
                        </div>
                    </div>

                    <div v-if="importData.countSuccess > 0" class="alert alert-success alert-dismissible fade show">
                        {{ importData.countSuccess }} lớp học đã được xếp lịch thành công.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div v-if="importData.errors.length > 0" class="alert alert-danger alert-dismissible fade show">
                        <ul class="mb-0">
                            <li v-for="(error, index) in importData.errors" :key="index">{{ error }}</li>
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
            
                    <div class="filters d-flex bd-highlight">
                        <div class="filter-group p-2 bd-highlight">
                            <label class="mb-0">Lớp học:</label>
                            <select id="classFilter" v-model="previewFilter.class">
                                <option v-for="(group, index) in groupUploaded" :key="'classFilter' + index" :value="group">
                                    {{ group }}
                                </option>
                            </select>
                        </div>
                        <div class="filter-group p-2 bd-highlight">
                            <label class="mb-0">Trạng thái:</label>
                            <select id="statusFilter" v-model="previewFilter.valid">
                                <option :value="null">Tất cả</option>
                                <option :value="1">Hợp lệ</option>
                                <option :value="0">Lỗi</option>
                            </select>
                        </div>
                        <div class="filter-group ml-auto p-2 bd-highlight">
                            <button class="btn btn-success" @click="postGroupSchedule()">
                                <i class="fa-solid fa-file-import"></i> Nhập dữ liệu
                            </button>
                        </div>
                    </div>
            
                    <div class="table-container">
                        <table id="scheduleTable">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Lớp</th>
                                    <th>Mã môn</th>
                                    <th>Buổi học</th>
                                    <th>Mô tả</th>
                                    <th>Ngày</th>
                                    <th>Phòng</th>
                                    <th>Tiết</th>
                                    <th>Giảng viên</th>
                                    <th>Trạng thái</th>
                                    <th>Lỗi</th>
                                </tr>
                            </thead>
                            <tbody id="scheduleBody">
                                <tr v-for="(data, index) in filteredPreviewData" :class="data.valid === 1 ? 'valid-row' : 'invalid-row'">
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ data.group_name }}</td>
                                    <td>{{ data.subject_code }}</td>
                                    <td>{{ data.course_session }}</td>
                                    <td>{{ data.description }}</td>
                                    <td>{{ data.date }}</td>
                                    <td>{{ data.room }}</td>
                                    <td>{{ data.slot }}</td>
                                    <td>{{ data.lecture }}</td>
                                    <td>
                                        <span class="badge" :class="data.valid === 1 ? 'badge-success' : 'badge-danger'">
                                            {{ data.valid === 1 ? 'Hợp lệ' : 'Lỗi' }}
                                        </span>
                                    </td>
                                    <td>{{ data.error }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</template>
  
<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";

export default {
name: 'ScheduleExport',
components: {
    Loading,
},
data() {
    return {
        is_loading: false,
        listFormat: [
            {
                title: 'Cur',
                type_export: 'Cur',
                decription: 'DS khung chương trình',
                status: 1,
                active: 1,
            },
            {
                title: 'Cur_Sub',
                type_export: 'Cur_Sub',
                decription: 'DS môn theo khung chương trình',
                status: 1,
                active: 1,
            },
            {
                title: 'Stud_Class',
                type_export: 'Stud_Class',
                decription: 'DSSV theo lớp',
                status: 1,
                active: 1,
            },
            {
                title: 'Stud_List',
                type_export: 'Stud_List',
                decription: 'DSSV theo khung và theo kỳ',
                status: 1,
                active: 1,
            },
            {
                title: 'Sub_Dept',
                type_export: 'Sub_Dept',
                decription: 'DS môn học theo bộ môn',
                status: 1,
                active: 1,
            },
            {
                title: 'Room_Nomal',
                type_export: 'Room_Nomal',
                decription: 'DS phòng học lý thuyết',
                status: 1,
                active: 1,
            },
            {
                title: 'Room_On',
                type_export: 'Room_On',
                decription: 'DS phòng học online',
                status: 1,
                active: 1,
            },
            {
                title: 'Room_Lab',
                type_export: 'Room_Lab',
                decription: 'Danh sách phòng học thực hành',
                status: 1,
                active: 1,
            },
        ],
        
        // Form data
        downloadForm: {
            term_id: null,
            department_id: null,
            class: [],
        },
        
        // File upload
        selectedFile: null,
        
        // Messages and errors
        statusMessage: null,
        errors: [],

        // Data from props or API
        terms: [],
        departments: [],
        groups: [],
        isOpen: false,
        searchTerm: '',
        originalData: [],
        previewData: [],
        stats: {
            totalClasses: 0,
            totalSessions: 0,
            validSessions: 0,
            invalidSessions: 0,
        },
        groupUploaded: [],
        filteredData: [],
        previewFilter: {
            class: '',
            valid: null,
        },
        importData: {
            countSuccess: 0,
            errors: [],
        },
    }
},
watch: {
    // Watch for changes in the keyword to filter departments
    "downloadForm.term_id" : function() {
        if(this.downloadForm.term_id && this.downloadForm.department_id) {
            this.getGroupFilters();
            return;
        }
    },
    // Watch for changes in the keyword to filter departments
    "downloadForm.department_id" : function() {
        if(this.downloadForm.term_id && this.downloadForm.department_id) {
            this.getGroupFilters();
            return;
        }
    }
},

computed: {
    activeFormats() {
        return this.listFormat.filter(item => item.active === 1);
    },
    filteredOptions() {
        if (!this.searchTerm) return this.groups;
        return this.groups.filter(option => 
            option.group_name.toLowerCase().includes(this.searchTerm.toLowerCase())
        );
    },
    filteredPreviewData() {
        return this.previewData.filter(item => {
            const matchesClass = !this.previewFilter.class || item.group_name === this.previewFilter.class;
            const matchesStatus = this.previewFilter.valid === null || item.valid === this.previewFilter.valid;
            return matchesClass && matchesStatus;
        });
    }
},

methods: {
    // Get export URL for download links
    getExportUrl(typeExport) {
        return `/admin/export/schedule/getData/${typeExport}`;
    },
    
    // Handle template download
    downloadTemplate() {
        // console.log('Download template:', this.downloadForm);
        let url = `/admin/export/schedule/download-template?term_id=${this.downloadForm.term_id}&department_id=${this.downloadForm.department_id}`;
        if (this.downloadForm.class.length > 0) {
            url += `&class_id=${this.downloadForm.class.map(item => item.id).join(',')}`;
        }
        console.log('Download URL:', url);
        window.open(url, '_blank');
        
    },
    
    // Handle file selection
    handleFileChange(event) {
        this.selectedFile = event.target.files[0];
    },
    
    // Handle file upload
    uploadFile() {
        if (!this.selectedFile) {
            this.errors = ['Vui lòng chọn file để tải lên'];
            return;
        }
        this.originalData = [];
        this.previewData = [];
        this.is_loading = true;
        const formData = new FormData();
        formData.append('file', this.selectedFile);
        
        axios.post('/api/v1/schedule/upload-file', formData, {
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        })
        .then(response => {
            this.originalData = response.data; // Store original data
            this.previewData = this.parseData(response.data); // Reset preview
            this.updateStats(this.previewData); // Update stats
            this.populateFilters(this.previewData); // Populate group filters
            
            this.statusMessage = {
                type: 'success',
                messages: 'Tải lên file thành công!'
            };
            this.errors = [];
            // this.selectedFile = null; // Reset file input
            this.is_loading = false;
        })
        .catch(error => {
            console.error("Error uploading file:", error);
            this.statusMessage = {
                type: 'danger',
                messages: 'Đã xảy ra lỗi khi tải lên file!'
            };
            this.originalData = [];
            this.previewData = [];
            this.is_loading = false;
        });
    },
    parseData(data) {
        const sessions = [];
        let rowIndex = 1;

        for (const classId in data) {
            const classData = data[classId];
            
            for (const sessionNumber in classData) {
                const sessionData = classData[sessionNumber];
                
                sessionData.forEach(session => {
                    sessions.push({
                        ...session,
                        sessionNumber: sessionNumber,
                        rowIndex: rowIndex++
                    });
                });
            }
        }

        return sessions;
    },
    updateStats(data) {
        this.stats.totalClasses = Object.keys(this.originalData).length;
        this.stats.totalSessions = data.length;
        this.stats.validSessions = data.filter(session => session.valid === 1).length;
        this.stats.invalidSessions = this.stats.totalSessions - this.stats.validSessions;
    },
    populateFilters(data) {
        this.groupUploaded = [...new Set(data.map(session => session.group_name))];
        this.previewFilter.class = this.groupUploaded.length > 0 ? this.groupUploaded[0] : '';
    },
    // Load initial data
    async loadData() {
        this.getTerms();
        this.getListDepartments();
    },
    getTerms() {
        axios.get("/api/v1/terms")
        .then((res) => {
            this.terms = res.data;
        })
        .catch((err) => {
            console.error("Error fetching terms:", err);
        });
    },

    getListDepartments() {
        this.is_loading = true;
        axios.get("/api/v1/department/list", { params: { keyword: this.keyword } })
            .then(response => {
                this.departments = response.data.departments;
                this.is_loading = false;
            })
            .catch(error => {
                this.is_loading = false;
                console.error("Error fetching departments:", error);
            });
    },
    getGroupFilters() {
        if (!this.downloadForm.term_id || !this.downloadForm.department_id) {
            this.groups = [];
            return;
        }
        axios.get("/api/v1/schedule/get-group-filter", {
            params: {
                term_id: this.downloadForm.term_id,
                department_id: this.downloadForm.department_id
            }
        })
        .then((res) => {
            this.groups = res.data;
        })
        .catch((err) => {
            console.error("Error fetching groups:", err);
        });
    },
    toggleDropdown() {
        this.isOpen = !this.isOpen;
    },
    toggleOption(option) {
        if (this.isSelected(option)) {
            this.removeItem(option);
        } else {
            this.downloadForm.class.push(option);
        }
        this.$emit('change', this.downloadForm.class);
    },
    removeItem(item) {
        this.downloadForm.class = this.downloadForm.class.filter(selected => selected.id !== item.id);
        this.$emit('change', this.downloadForm.class);
    },
    isSelected(option) {
        return this.downloadForm.class.some(item => item.id === option.id);
    },
    postGroupSchedule() {
        this.is_loading = true;
        if (this.originalData.length === 0) {
            this.uploadMessage = {
                type: 'danger',
                messages: 'Không có dữ liệu để nhập!'
            };
            return;
        }

        axios.post('/api/v1/schedule/post-group-schedule', { data: this.originalData})
        .then(response => {
            this.importData.countSuccess = response.data.count_success;
            this.importData.errors = response.data.errors;
            this.is_loading = false;            
        })
        .catch(error => {
            this.is_loading = false;
            alert("Đã xảy ra lỗi khi nhập dữ liệu lịch học. Vui lòng kiểm tra lại file hoặc liên hệ quản trị viên.");
        });
    }
},

mounted() {
    this.loadData();
}
}
</script>

<style scoped>
    #class_id .multiselect__option {
        padding: 10px;
        line-height: 14px;
        font-size: 14px;
    }

    #class_id .multiselect__tags {    
        padding: 0px 40px 0 8px;
        height: 31.25px;
        border: 1px solid #ced4da;
    }
    .custom-multiselect {
        position: relative;
    }

    .multiselect-input {
        cursor: pointer;
        min-height: 38px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.375rem 0.75rem;
        position: relative;
    }

    .multiselect-input.is-open {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .selected-items {
        display: flex;
        flex-wrap: wrap;
        gap: 0.25rem;
        flex: 1;
    }

    .selected-tag {
        background: #007bff;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .selected-tag i {
        cursor: pointer;
        opacity: 0.7;
    }

    .selected-tag i:hover {
        opacity: 1;
    }

    .placeholder {
        color: #6c757d;
    }

    .dropdown-arrow {
        transition: transform 0.2s;
    }

    .dropdown-arrow.is-open {
        transform: rotate(180deg);
    }

    .dropdown-list {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        z-index: 1000;
        max-height: 300px;
        overflow-y: auto;
    }

    .search-box {
        padding: 0.5rem;
        border-bottom: 1px solid #f8f9fa;
    }

    .options-list {
        max-height: 200px;
        overflow-y: auto;
    }

    .option-item {
        padding: 0.5rem 0.75rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: background-color 0.2s;
    }

    .option-item:hover {
        background-color: #f8f9fa;
    }

    .option-item.selected {
        background-color: #e3f2fd;
        color: #1976d2;
    }

    .option-item i {
        color: #28a745;
    }

    .no-results {
        padding: 1rem;
        text-align: center;
        color: #6c757d;
        font-style: italic;
    }



    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border: 1px solid #e9ecef;
        padding: 20px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .stat-card h3 {
        font-size: 1.8em;
        margin-bottom: 5px;
        color: #495057;
    }

    .stat-card p {
        font-size: 1.1em;
        color: #6c757d;
    }

    .table-container {
        overflow-x: auto;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    th {
        background: #f8f9fa;
        color: #495057;
        padding: 15px 12px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        border-bottom: 2px solid #e9ecef;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #e9ecef;
        vertical-align: middle;
        font-size: 13px;
    }

    .valid-row {
        background: #d4edda;
        border-left: 4px solid #28a745;
    }

    .invalid-row {
        background: #f8d7da;
        border-left: 4px solid #dc3545;
    }

    .valid-row:hover {
        background: #c3e6cb;
    }

    .invalid-row:hover {
        background: #f5c6cb;
    }

    .class-group {
        font-weight: 600;
        color: #495057;
        background: #e9ecef;
        padding: 4px 8px;
        border-radius: 4px;
        display: inline-block;
        font-size: 12px;
    }

    .session-badge {
        background: #007bff;
        color: white;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 500;
    }

    .error-cell {
        background: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #721c24;
        border-radius: 4px;
        padding: 4px 8px;
        font-size: 12px;
    }

    .filters {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
        align-items: center;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-group label {
        font-weight: 500;
        color: #495057;
        font-size: 14px;
    }

    select, input {
        padding: 8px 12px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        font-size: 14px;
        background: white;
    }

    select:focus, input:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .no-data {
        text-align: center;
        padding: 40px;
        color: #6c757d;
        font-size: 16px;
    }

    @media (max-width: 768px) {
        .stats {
            grid-template-columns: 1fr;
        }
        
        .filters {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>