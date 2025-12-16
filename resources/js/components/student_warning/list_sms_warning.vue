<template>
<div class="main">
    <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="true">
    </loading>
    <div class="row d-flex">
        <div class="col-sm-2">
            <label for="absent_remaining">Số buổi nghỉ còn lại</label>
            <select name="absent_remaining" id="absent_remaining" class="form-control" data-live-search="true"
                v-model="fillter.absent_remaining">
                <option :value="null" selected>Chọn số buổi nghỉ còn lại</option>
                <option :value="2">Còn 2 buổi nghỉ</option>
                <option :value="1">Còn 1 buổi nghỉ</option>
                <option :value="0">Nguy cơ cấm thi</option>
                <option :value="-1">Cấm thi</option>
            </select>
        </div>
        <div class="col-sm-2">
            <label for="owner_type">Người nhận</label>
            <select name="owner_type" id="owner_type" class="form-control" data-live-search="true"
                v-model="fillter.owner_type" :disabled="disable_ownerType">
                <option :value="null" selected>Chọn người nhận</option>
                <option :value="1">Phụ huynh</option>
                <option :value="0">Học sinh</option>
            </select>
        </div>
        <div class="col-sm-2">
            <label for="inputStaff">Mã sinh viên</label>
            <input type="text" name="inputStaff" id="inputStaff" class="form-control"
                v-model="fillter.student_code" @keyup.enter="filterStudentWarning()">
        </div>
        <div class="col-sm-2">
            <button style="margin-top:26px;" id="edit_warning_list" class="btn btn-warning w-100" @click="openOptionDelete()">
                Chỉnh sửa
            </button>
        </div>
        <div class="col-sm-2 ml-auto">
            <button style="margin-top:26px;" id="submitSearch" class="btn btn-info w-100" @click="exportWarning()">
                Export Excel
            </button>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 3%" v-if="display_delete_option">Xoá</th>
                                <th scope="col" style="width: 8%">Mã sinh viên</th>
                                <th scope="col" style="width: 12%">Họ và tên</th>
                                <th scope="col" style="width: 8%">Tên lớp</th>
                                <th scope="col" style="width: 8%">Mã môn học</th>
                                <th scope="col" style="width: 8%">Số buổi nghỉ/ Giới hạn (%)</th>
                                <th scope="col" style="width: 8%">Số điện thoại</th>
                                <th scope="col" style="width: 30%">Nội dung</th>
                                <!-- <th scope="col" style="width: 1%">Xoá</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="" v-for="(data, index) in list_sms_warning" :key="data.id">
                                <td scope="row" style="width: 3%" class="item_data_table edit-btn" v-if="display_delete_option" >
                                    <b-icon icon="x-square-fill" aria-hidden="true" 
                                        @click="deleteStudentWaning(data, index)"
                                    ></b-icon>
                                </td>

                                <td scope="row" style="width: 8%">
                                    {{data.student_code}}
                                </td>
                                <td scope="row" style="width: 12%">
                                    {{data.student_name}}
                                </td>

                                <td scope="row" style="width: 8%">
                                    {{data.group_name}}
                                </td>
                                <td scope="row" style="width: 8%">
                                    {{data.subject_code}}

                                </td>
                                <td scope="row" style="width: 8%">
                                    {{data.absent_percent}}/{{data.max_absent_percent}}
                                </td>
                                <th scope="row" style="width: 8%">
                                    <span>{{data.phone}}</span>
                                </th>
                                <td style="width: 30%">
                                    <span>{{data.sms_content}}</span>
                                </td>
                                <!-- <td scope="row" style="width: 1%">
                                    <b-icon icon="x-square-fill" aria-hidden="true" @click="editSmsList(index)"></b-icon>
                                </td> -->
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-11">
            <pagination :total-pages="pagination.total_page" :total="pagination.total"
                :per-page="pagination.per_page" :current-page="pagination.current_page"
                @pagechanged="onChangePage" />
        </div>
        <div class="col-sm-1 send-btn_wrap" >
            <b-button variant="success" class="send-now" v-if="checkRole('import')"
            @click="importDataWarning()">Tạo danh sách SMS</b-button>
        </div>
    </div>

</div>
</template>
<script>
import stringInject from 'stringinject';
import Pagination from "../paginate/index.vue";
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import * as XLSX from 'xlsx/xlsx.mjs';

export default {
    props:["permission"],
    components: {
        Loading,
        pagination: Pagination,
    },
    data() {
        return {
            isLoading: false,
            list_sms_warning: [],
            fillter:{
                absent_remaining : null,
                owner_type : null,
                page : 1,
            },
            pagination: {
                path: "",
                total: 0,
                current_page: 0,
                per_page: 0,
                total_page: 0,
            },
            con_2_buoi_nghi : null,
            con_1_buoi_nghi : null,
            nguy_co_cam_thi : null,
            cam_thi : null,
            disable_ownerType : true,
            data_sending : [],
            list_warning : null,
            display_delete_option: false
        }
    },
    watch:{
        "fillter.absent_remaining" : function(){
            this.changeFilter();
        },
        "fillter.owner_type": function(){
            this.changeFilter();
        }
    },
    created(){
        this.getFormatSmsWarning();
    },
    methods: {
        getFormatSmsWarning(){
            axios
                .get('/api/v1/warning/getFormatSmsWarning')
                .then((res) => {
                    res.format_sms.forEach((format) => {
                        switch (format.id) {
                            case 10:
                                this.con_2_buoi_nghi = format;
                                break;
                            case 12:
                                this.con_1_buoi_nghi = format;
                                break;
                            case 14:
                                this.nguy_co_cam_thi = format;
                                break;
                            case 16:
                                this.cam_thi = format;
                                break;
                        }
                    })
                });
        },
        checkRole(claim){
            if(this.permission.some(role => role === "quan-tri")){
                return true;
            }else if(this.permission.some(role => role === claim)){
                return true;
            }else{
                return false;
            }
        },
        filterStudentWarning(){
            this.isLoading = true;
            axios
                .post("/api/v1/warning/filterStudentWarning", this.fillter)
                .then((res)=>{
                    let table = res.data_warning;
                    let url_from = new URL(table.first_page_url);
                    let url_to = new URL(table.last_page_url);
                    var total_page = parseInt(url_to.searchParams.get("page")) - parseInt(url_from.searchParams.get("page")) + 1;
                    this.pagination = {
                        path: table.path,
                        total: table.total,
                        current_page: table.current_page,
                        per_page: parseInt(table.per_page),
                        total_page: total_page,
                    };
                    this.list_sms_warning = [];
                    table.data.forEach((row) => {
                        if(row.account != null){
                            this.list_sms_warning.push({
                                id: row.id,
                                student_code: row.student_code,
                                student_name: row.student_name,
                                subject_code: row.subject_code,
                                subject_name: row.subject_name,
                                group_id: row.group_id,
                                group_name: row.group_name,
                                term_id: row.term_id,
                                term_name: row.term_name,
                                block_id: row.block_id,
                                block_name: row.block_name,
                                attendance_absent: row.attendance_absent,
                                absent_percent: row.absent_percent,
                                max_absent_percent: row.max_absent_percent,
                                done_activity: row.done_activity,
                                total_session: row.total_session,
                                status_notified: row.status_notified,
                                date_sent: row.date_sent,
                                date_created: row.date_created,
                                account : row.account,
                                phone : row.account.phone,
                                sms_content : stringInject(this.sms_prototype.sms_content, row)
                            });
                        }else{
                            this.list_sms_warning.push({
                                id: row.id,
                                student_code: row.student_code,
                                student_name: row.student_name,
                                subject_code: row.subject_code,
                                subject_name: row.subject_name,
                                group_id: row.group_id,
                                group_name: row.group_name,
                                term_id: row.term_id,
                                term_name: row.term_name,
                                block_id: row.block_id,
                                block_name: row.block_name,
                                attendance_absent: row.attendance_absent,
                                absent_percent: row.absent_percent,
                                max_absent_percent: row.max_absent_percent,
                                done_activity: row.done_activity,
                                total_session: row.total_session,
                                status_notified: row.status_notified,
                                date_sent: row.date_sent,
                                date_created: row.date_created,
                                account : row.account,
                                phone : null,
                                sms_content : stringInject(this.sms_prototype.sms_content, row),
                            });
                        }
                    });
                    this.isLoading = false;
                })                
                .catch((err) => {
                    this.isLoading = false;
                });
        },
        onChangePage(page) {
            this.fillter.page = page;
            this.filterStudentWarning();
            this.pagination.pagination = page;
        },
        importDataWarning(){
            if(this.list_sms_warning.length == 0){
                alert('Chưa có dữ liệu để gửi tin nhắn!');
            }else{
                let text = "Hãy chắc chắn là bạn đã ấn Update và đây là dữ liệu mới nhất! Bạn muốn tạo danh sách sv cảnh báo?";
                if (confirm(text) == true) {
                    this.getDataSending();
                }
            }
        },

        getDataSending(){
            this.isLoading = true;
            axios
            .post("/api/v1/warning/getAllStudentsWarning", {fillter: this.fillter, total : this.pagination.total})
            .then((res)=>{
                this.data_sending = res.data_warning;
                this.data_sending.forEach((row)=>{
                    if(row.account != null){
                        row.phone = row.account.phone;
                        row.telco = row.account.telco;
                        row.sms_content = stringInject(this.sms_prototype.sms_content, row);
                    }else{
                        row.phone = null;
                        row.telco = null;
                        row.sms_content = "";
                    }
                });
            })
            .then(()=>{
                this.isLoading = false;
                this.creatListSmsWarning();
            })
            .catch((err) => {
                this.isLoading = false;
            });
        },
        
        creatListSmsWarning(){
            this.isLoading = true;
            let current_time = new Date().toLocaleDateString();
            let list_name = "";
            let text_owner_type = "sinh viên";
            if(this.fillter.owner_type == 1){
                text_owner_type = "phụ huynh sinh viên";
            }
            switch (this.fillter.absent_remaining) {
                case 2:
                    list_name = "Cảnh báo "+text_owner_type+" còn 2 buổi nghỉ " + current_time;
                    break;
                case 1:
                    list_name = "Cảnh báo "+text_owner_type+" còn 1 buổi nghỉ " + current_time;
                    break;
                case 0:
                    list_name = "Cảnh báo "+text_owner_type+" có nguy cơ cấm thi " + current_time;
                    break;
                case -1:
                    list_name = "Thông báo "+text_owner_type+" bị cấm thi " + current_time;
                    break;
            }
            this.list_warning = {
                list_name: list_name,
                description: "",
                sms_category: 5,
                sms_format: this.sms_prototype,
                sms_prototype : this.sms_prototype.sms_content,
                role: 78,
                dataInput:[],
            };
            this.data_sending.forEach((student)=>{
                this.list_warning.dataInput.push({
                    'warning_id' : student.id,
                    'group_id' : student.group_id,
                    'attendance_absent' : student.attendance_absent,
                    'student_code' : student.student_code,
                    'student_fullname' : student.student_name,
                    'student_telephone' : student.phone,
                    'telco' : student.telco,
                    'sms_content' : student.sms_content
                })
            })
            axios
            .post("/api/v1/sms/importDataSms", this.list_warning) 
            .then((res)=>{
                if(res['status']){
                    alert("Tạo danh sách tin nhắn thành công!")
                    this.isLoading = false;
                }else{
                    this.isLoading = false;
                    alert("Thất bại! Có lỗi xảy ra!");
                }
            })
            .catch((err) => {
                this.isLoading = false;
                alert("Thất bại! Có lỗi xảy ra!");
            });
        },
        
        changeFilter(){
            this.fillter.page = 1;
            this.pagination = {
                path: "",
                total: 0,
                current_page: 0,
                per_page: 0,
                total_page: 0,
            };
            switch (this.fillter.absent_remaining) {
                case 2:
                    this.sms_prototype = this.con_2_buoi_nghi;
                    this.fillter.owner_type = 0; 
                    this.disable_ownerType = true;
                    this.filterStudentWarning(); 
                    break;
                case 1:
                    this.sms_prototype = this.con_1_buoi_nghi;
                    this.fillter.owner_type = 0;
                    this.disable_ownerType = true; 
                    this.filterStudentWarning();
                    break;
                case 0:
                    this.sms_prototype = this.nguy_co_cam_thi;
                    this.disable_ownerType = false; 
                    if(this.fillter.owner_type != null){
                        this.filterStudentWarning();
                    }
                    break;
                case -1:
                    this.sms_prototype = this.cam_thi;
                    this.disable_ownerType = false; 
                    if(this.fillter.owner_type != null){
                        this.filterStudentWarning();
                    }
                    break;
            }
        },
        exportWarning(){
            if(this.fillter.absent_remaining == null && this.fillter.owner_type == null){
                alert("Hãy điền đủ dữ kiện để tạo danh sách!");
            }else{
                this.isLoading = true;
                axios
                    .post("/api/v1/warning/getAllStudentsWarning", {fillter: this.fillter, total : this.pagination.total})
                    .then((res)=>{
                        this.data_sending = res.data_warning.map((row)=>{
                            let data_student = {
                                id : row.id,
                                student_login : row.student_login,
                                student_code : row.student_code,
                                student_name: row.student_name,	
                                phone: row.phone,	
                                telco: row.telco,	
                                group_name : row.group_name,	
                                term_id: row.term_id,	
                                group_id: row.group_id,
                                block_id : row.block_id,	
                                subject_code : row.subject_code,
                                subject_name : row.subject_name,	
                                date_created: row.date_created,	
                                end_date : row.end_date,	
                                attendance_absent : row.attendance_absent,	
                                total_session : row.total_session,	
                                absent_percent : row.absent_percent,	
                                max_absent_percent : row.max_absent_percent,
                                last_activity_id : row.last_activity_id,	
                                sms_content : row.sms_content,
                            };
                            if(row.account!= null){
                                data_student.phone = row.account.phone;
                                data_student.telco = row.account.telco;
                                data_student.sms_content = stringInject(this.sms_prototype.sms_content, row);
                            }else{
                                data_student.phone = null;
                                data_student.telco = null;
                                data_student.sms_content = "";
                            }
                            return data_student;
                        });
                    })
                    .then(()=>{
                        var worksheet = XLSX.utils.json_to_sheet(this.data_sending);
                        var workbook = XLSX.utils.book_new();
                        XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1 ');
                        XLSX.writeFile(workbook, 'SmsWarning.xlsx');
                    })
                    .then(()=>{
                        this.isLoading = false;
                    })            
                    .catch((err) => {
                        this.isLoading = false;
                    });
                }
        },
        openOptionDelete(){
            this.display_delete_option = !this.display_delete_option;
        },
        deleteStudentWaning(data_warning, index){
            if (confirm("Bạn muốn xoá trường hợp cảnh báo này này?") == true) {
                this.isLoading = true;
                axios
                .get("/api/v1/warning/deleteStudentWaning?id=" + data_warning.id)
                .then((res)=>{
                    if(res.status == 'success'){
                        alert(res.notification);
                        this.list_sms_warning.splice(index, 1);
                        this.isLoading = false;
                    }else{
                        alert("Thất bại!");
                    }
                })
                .catch((err) => {
                    console.log(err);
                    this.isLoading = false;
                });
            }

        }
    },
}

</script>
<style>
.send-btn_wrap{
    padding: 0px;
    position: relative;
}
.send-now {
    position: absolute;
    transform: translateX(-15px);
    border: 1px solid #002795;
    margin: 5px;
    border-radius: 5px;
    cursor: pointer;
    min-width: 100px;
    min-height: 40px;
    box-shadow: rgb(100 100 111 / 20%) 0px 7px 29px 0px;
}
.card .card-body{
    padding-top: 0px !important;
}
</style>