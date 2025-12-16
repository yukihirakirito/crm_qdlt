<template>
    <div class="main">
        <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="true">
        </loading>
        <div class="row">
            <div class="col-sm-2">
                <label for="sms_status">Trạng thái</label>
                <select name="sms_status" id="sms_status" class="form-control" data-live-search="true"
                    v-model="searchData.has_warning">
                    <option :value="null" selected>Chọn trạng thái</option>
                    <option :value="1">Đã cảnh báo</option>
                    <option :value="0">Chưa cảnh báo</option>
                </select>
            </div>
            <div class="col-sm-2">
                <label for="sms_category">Kì học</label>
                <select name="sms_category" id="sms_category" class="form-control" data-live-search="true"
                    v-model="searchData.term_id">
                    <option :value="null" selected>Chọn kì học</option>
                    <option :value="term.id" v-for="term in list_term">
                        {{term.term_name}}
                    </option>
                </select>
            </div>
            <div class="col-sm-2">
                <label for="sms_category">Học phần</label>
                <select name="sms_category" id="sms_category" class="form-control" data-live-search="true"
                    v-model="searchData.block_id" :disabled="!searchData.term_id">
                    <option :value="null" selected>Chọn học phần</option>
                    <option :value="block.id" v-for="block in list_block_term">{{block.block_name}}</option>
                </select>
            </div>
            <div class="col-sm-2">
                <label for="sms_format">Mã môn học</label>
                <input type="text" name="inputSubjectCode" id="inputSubjectCode" class="form-control" v-model="searchData.subject_code">
            </div>
            <div class="col-sm-2">
                <label for="inputDateFrom">Từ ngày</label>
                <input 
                    id="inputDateFrom" 
                    type="date" 
                    class="form-control" 
                    placeholder="Search" 
                    aria-label="Search" 
                    aria-describedby="basic-addon1" 
                    v-model="searchData.date_from"
                />
            </div>
            <div class="col-sm-2">
                <label for="inputDateTo">Đến ngày</label>
                <input 
                    id="inputDateTo" 
                    type="date" 
                    class="form-control" 
                    placeholder="Search" 
                    aria-label="Search" 
                    aria-describedby="basic-addon1" 
                    v-model="searchData.date_to"
                />
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-sm-2">
                <label for="inputStaff">Mã sinh viên</label>
                <input type="text" name="inputStaff" id="inputStaff" class="form-control"
                    v-model="searchData.student_code">
            </div>
            <div class="col-sm-2">
                <label for="number_paginate" class="w-100">
                    Số bản ghi hiển thị
                </label>
                <input type="number" class="form-control" id="number_paginate" name="number_paginate" min="10" 
                v-model="searchData.number_paginate"/>
            </div>
            <div class="col-sm-2">
                <button style="margin-top:26px;" id="submitSearch" class="btn btn-success w-100" @click="onClickSearch()">
                    Áp dụng tìm kiếm
                </button>
            </div>
            <div class="col-sm-2" v-if="checkRole('tao-mau-tin-nhan')">
                <button style="margin-top:26px;" id="submitSearch" class="btn btn-info w-100" @click="openFormatModel()">
                    Mẫu tin nhắn có sẵn
                </button>
            </div>
            <div class="col-sm-2">
                <button style="margin-top:26px;" id="submitSearch" class="btn btn-primary w-100" @click="studentWarningUpdate()">
                    Cập nhật lịch sử học
                </button>
            </div>
            <div class="col-sm-2">
                <button style="margin-top:26px;" id="submitSearch" class="btn btn-warning w-100" @click="filterStudentWarning()">
                    Tin nhắn cảnh báo
                </button>
            </div>
        </div>

        <div class="modal fade" id="smsProgressModal" tabindex="-1" role="dialog"
            aria-labelledby="smsProgressModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>
                            <span class="font-weight-bold">Tin nhắn sinh viên cảnh báo</span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <component :is="component_is" :permission = "permission" ></component>
                    </div>

                </div>
            </div>
        </div>
        <div class="modal fade" id="formatTemplateModal" tabindex="-1" role="dialog"
            aria-labelledby="smsProgressModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>
                            <span class="font-weight-bold">Quản lí mẫu tin nhắn có sẵn</span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <component :is="component_is" :permission = "permission" ></component>
                    </div>

                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th scope="col" style="width: 10%">Mã sinh viên</th>
                                    <th scope="col" style="width: 12%">Họ và tên</th>
                                    <th scope="col" style="width: 10%">Tên lớp</th>
                                    <th scope="col" style="width: 10%">Mã môn học</th>
                                    <th scope="col" style="width: 7%">Kì</th>
                                    <th scope="col" style="width: 7%">Học phần</th>
                                    <th scope="col" style="width: 8%">Buổi nghỉ/ Giới hạn</th>
                                    <th scope="col" style="width: 8%">Đã học/ Tổng</th>
                                    <th scope="col" style="width: 10%">Số buổi nghỉ/ Giới hạn (%)</th>
                                    <th scope="col" style="width: 10%">Trạng thái</th>
                                    <th scope="col" style="width: 10%">Thời gian tạo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="" v-for="data in data_warning" :key="data.id">
                                    <td scope="row" style="width: 10%">
                                        {{data.student_code}}
                                    </td>
                                    <td scope="row" style="width: 12%">
                                        {{data.student_name}}
                                    </td>

                                    <td scope="row" style="width: 10%">
                                        {{data.group_name}}
                                    </td>
                                    <td scope="row" style="width: 10%">
                                        {{data.subject_code}}

                                    </td>
                                    <td scope="row" style="width: 7%">
                                        {{data.term_name}}
                                    </td>
                                    <td scope="row" style="width: 7%">
                                        {{data.block_name}}
                                    </td>
                                    <td scope="row" style="width: 8%">
                                        {{data.attendance_absent}}/{{data.max_absent}}
                                    </td>
                                    <td scope="row" style="width: 8%">
                                        {{data.done_activity}}/{{data.total_session}}
                                    </td>
                                    <td scope="row" style="width: 10%">
                                        {{data.absent_percent}}/{{data.max_absent_percent}}
                                    </td>
                                    <th scope="row" style="width: 10%" v-if="(data.status_notified == 'Chưa cảnh báo')">
                                        <span style="color:#ffc107;">{{data.status_notified}}</span>
                                    </th>
                                    <th scope="row" style="width: 10%" v-else>
                                        <span style="color:#6a6c6d;">{{data.status_notified}}</span>
                                    </th>
                                    <td style="width: 10%">
                                        {{data.date_created}}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <pagination :total-pages="pagination.total_page" :total="pagination.total"
                    :per-page="pagination.per_page" :current-page="pagination.current_page"
                    @pagechanged="onPageChange" />
            </div>
        </div>
    </div>
</template>
<script>
import Pagination from "../paginate/index.vue";
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import listSmsWarning from "./list_sms_warning.vue";
import templateWarning from "./template_warning.vue";

export default {
    components: {
        Loading,
        pagination: Pagination,
        listSmsWarning,
        templateWarning,
    },
    data() {
        return {
            component_is : null,
            isLoading: false,
            searchData: {
                has_warning: null,
                term_id: null,
                subject_code: null,
                block_id: null,
                student_code: null,
                datetime_from: null,
                datetime_to: null,
                number_paginate: 10,
                page: 1,
            },
            pagination: {
                path: "",
                total: 0,
                current_page: 0,
                per_page: 0,
                total_page: 0,
            },
            data_warning: [],
            list_term: [],
            list_block: [],
            list_block_term: [],
            permission: [],
        }
    },
    watch:{
        "searchData.term_id": function(){
            if(this.searchData.term_id == null){
                this.searchData.block_id ==null;
            } 
            this.list_block_term = this.list_block.filter((block)=> block.term_id == this.searchData.term_id)
        }
    },
    created() {
        this.getPermissionSms();
        this.getDataWarning();
        this.getTerm();
        this.getBlock();
    },
    methods: {
        getPermissionSms(){
            axios
                .get("/api/v1/sms/getPermissionSms")
                .then((res) => {
                    if(res.status == "success" && res.permission != []){
                        this.permission = res.permission;
                    }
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
        getTerm(){
            axios
                .get("/api/v1/warning/getTerm")
                .then((res)=>{
                    this.list_term = JSON.parse(res.list_term);
                });
        },
        getBlock(){
            axios
                .get("/api/v1/warning/getBlock")
                .then((res)=>{
                    this.list_block = JSON.parse(res.list_block);
                });
        },
        getDataWarning() {
            this.isLoading = true;
            axios 
                .get("/api/v1/warning/getDataWarning", {params: this.searchData})
                .then((res) => {
                    var table = res.table;
                    let url_from = new URL(table.first_page_url);
                    let url_to = new URL(table.last_page_url);
                    var total_page =
                        parseInt(url_to.searchParams.get("page")) -
                        parseInt(url_from.searchParams.get("page")) +
                        1;
                    this.pagination = {
                        path: table.path,
                        total: table.total,
                        current_page: table.current_page,
                        per_page: parseInt(table.per_page),
                        total_page: total_page,
                    };
                    this.data_warning = [];
                    table.data.forEach((row) => {
                        this.data_warning.push({
                            id: row.id,
                            student_code: row.student_code,
                            student_name: row.student_name,
                            subject_code: row.subject_code,
                            group_id: row.group_id,
                            group_name: row.group_name,
                            term_id: row.term_id,
                            term_name: row.term_name,
                            block_id: row.block_id,
                            block_name: row.block_name,
                            attendance_absent: row.attendance_absent,
                            absent_percent: row.absent_percent,
                            max_absent_percent: row.max_absent_percent,
                            max_absent: row.max_absent,
                            done_activity: row.done_activity,
                            total_session: row.total_session,
                            status_notified: row.status_notified,
                            date_sent: row.date_sent,
                            date_created: row.date_created,
                        });
                    });
                    this.isLoading = false;
                })
                .catch((err) => {
                    this.isLoading = false;
                    console.log(err);
                    alert("Thất bại! Có lỗi xảy ra!");
                });
        },
        onClickSearch(){
            this.searchData.page = 1;
            this.pagination.current_page = 1;
            this.getDataWarning();
        },
        onPageChange(page) {
            this.searchData.page = page;
            this.getDataWarning();
            this.pagination.pagination = page;
        },
        studentWarningUpdate(){
            this.isLoading = true;
            axios
                .get("/api/v1/warning/studentWarningUpdate")
                .then((res)=>{
                    if(res.status === "success"){
                        let length = res.list_warning.length;
                        alert("Dữ liệu đã được cập nhật!");
                        this.getDataWarning();
                    }
                    this.isLoading = false;
                })
                .catch((err) => {
                    this.isLoading = false;
                    console.log(err);
                    alert("Thất bại! Có lỗi xảy ra!");
                });
        },
        filterStudentWarning(){
            this.component_is = listSmsWarning;
            $("#smsProgressModal").modal("show");
        },
        openFormatModel(){
            this.component_is = templateWarning;
            $("#formatTemplateModal").modal("show");
        }
    }
}
</script>
<style>

</style>