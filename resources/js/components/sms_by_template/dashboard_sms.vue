<template>
    <div class="sms_content">
        <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="true">
        </loading>
        <div class="nav_search"  v-if="!is_detail">
            <div class="row">
                <div class="col-sm-2">
                    <label for="sms_category">Loại tin nhắn</label>
                    <select name="sms_category" id="sms_category" class="form-control" data-live-search="true"
                        v-model="searchData.sms_category">
                        <option :value="null" selected>Chọn loại tin nhắn</option>
                        <option v-for="sms_category in filterData.sms_category" :key="sms_category.id"
                            :value="sms_category.id">
                            {{ sms_category.category_name }}
                        </option>
                    </select>
                </div>
                <div class="col-sm-2">
                    <label for="sms_format">Mẫu tin nhắn</label>
                    <select name="sms_format" id="sms_format" class="form-control" data-live-search="true"
                        v-model="searchData.sms_format" :disabled="!searchData.sms_category">
                        <option :value="null" selected>Chọn mẫu tin nhắn</option>
                        <option v-for="sms_format in filterData.sms_format" :key="sms_format.id" :value="sms_format.id">
                            {{ sms_format.sms_content }}
                        </option>
                    </select>
                </div>
                <div class="col-sm-2">
                    <label for="sms_status">Trạng thái</label>
                    <select name="sms_status" id="sms_status" class="form-control" data-live-search="true"
                        v-model="searchData.sms_status">
                        <option :value="null" selected>Chọn trạng thái</option>
                        <option :value="1">Đã duyệt</option>
                        <option :value="0">Chưa duyệt</option>
                        <option :value="-1">Từ chối</option>
                    </select>
                </div>
                <div class="col-sm-2">
                    <label for="inputDateFrom">Từ ngày</label>
                    <input id="inputDateFrom" type="date" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="basic-addon1" />
                </div>
                <div class="col-sm-2">
                    <label for="inputDateTo">Đến ngày</label>
                    <input id="inputDateTo" type="date" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="basic-addon1" />
                </div>
                <div class="col-sm-2">
                    <label for="inputStaff">Người thực hiện</label>
                    <input type="text" name="inputStaff" id="inputStaff" class="form-control"
                        v-model="searchData.created_by">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-2" v-if="checkRole('import')">
                    <div class="w-100">
                        <button style="margin-top:26px;" id="submitExport" class="btn btn-success w-100"
                            @click="onclickOpenModalDetail()">
                            Tạo danh sách tin nhắn
                        </button>
                    </div>
                </div>
                <div class="col-sm-2">
                    <button style="margin-top:26px;" id="submitSearch" class="btn btn-info w-100" @click="onClickSearch()">
                        Áp dụng tìm kiếm
                    </button>
                </div>
            </div>
    
            <div class="modal fade" id="smsProgressModal" tabindex="-1" role="dialog"
                aria-labelledby="smsProgressModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5>
                                <span class="font-weight-bold">Tạo danh sách tin nhắn</span>
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                                @click="clearModalProgress()">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <import_smsVue :list_role="filterData.list_role"
                                :sms_category="filterData.sms_category" :format_list="this.format_list"
                                :check_admin ="checkRole('quan-tri')"
                            ></import_smsVue>
                        </div>
    
                    </div>
                </div>
            </div>
        </div>

        <div class="table-data"  v-if="!is_detail">
            <vue-good-table :columns="sms_list_columns" :rows="sms_list" :sort-options="{ enabled: false }">
                <template slot="table-row" slot-scope="props">
                    <span v-if="props.column.field == 'list_name'" class="item_data_table list_name"
                        @click="processDetail(props.row)">
                        <span>{{ props.row.list_name }}</span>
                    </span>
                    <span v-if="props.column.field == 'category_name'" class="item_data_table">
                        <span>{{ props.row.category_name }}</span>
                    </span>
                    <span v-if="props.column.field == 'sms_content'" class="item_data_table text-overflow">
                        <span>{{ props.row.sms_content }}</span>
                    </span>
                    <span v-if="props.column.field == 'role_name'" class="item_data_table">
                        <span>{{ props.row.role_name }}</span>
                    </span>
                    <span v-if="props.column.field == 'status'" class="item_data_table">
                        <span v-if="props.row.status_list == 2" style="color:#28a745">{{ props.row.status }}</span>
                        <span v-else-if="props.row.status_list == -1" style="color:#dc3545">{{ props.row.status }}</span>
                        <span v-else-if="props.row.status_list == 0" style="color:#ffc107">{{ props.row.status }}</span>
                        <span v-else style="color:#0062cc">{{ props.row.status }}</span>
                    </span>
                    <span v-if="props.column.field == 'created_by'" class="item_data_table">
                        <span>{{ props.row.created_by }}</span>
                    </span>
                    <span v-if="props.column.field == 'updated_by'" class="item_data_table">
                        <span>{{ props.row.updated_by }}</span>
                    </span>
                    <span v-if="props.column.field == 'quantity'" class="item_data_table">
                        <span>{{ props.row.quantity }}</span>
                    </span>
                    <span v-if="props.column.field == 'send_time' && props.row.send_time != null" class="item_data_table">
                        <span>{{ props.row.send_time }}</span>
                    </span>
                    <span v-if="props.column.field == 'created_at'" class="item_data_table">
                        <span>{{props.row.created_at}}</span>
                    </span>
                    <span v-if="props.column.field == 'updated_at'" class="item_data_table">
                        <span>{{props.row.updated_at}}</span>
                    </span>
                    <span v-if="props.column.field == 'action'" class="item_data_table"
                        @click="processDetail(props.row)">
                        <div class="detail_icon-box">
                            <b-icon icon="chat-square-dots" class="detail-icon"></b-icon>
                        </div>
                    </span>
                </template>
            </vue-good-table>
            <div class="row">
                <div class="col-sm-12">
                    <pagination :total-pages="pagination.total_page" :total="pagination.total"
                        :per-page="pagination.per_page" :current-page="pagination.current_page"
                        @pagechanged="onChangePage" />
                </div>
            </div>
        </div>

        <div class="table-data" v-else>
            <div class="row" style="padding-left: 15px;">
                <div class="back-list_sms mb-2 col-sm-1" @click="backListSms()">
                    <b-icon icon="arrow-left-square" style="margin-right:10px"></b-icon>
                    Trở về
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-5">
                    <div class="input-group rounded search-wrapper">
                        <span class="input-group-text border-0" id="search-addon"><i class="fas fa-search"></i></span>
                        <select name="sms_status" id="" class="search_option_detail " v-model="search_list_detail.search_option">
                            <option value="student_code">Mã sinh viên</option>
                            <option value="student_name">Họ tên</option>
                            <option value="student_phone">Số điện thoại</option>
                        </select>
                        <div class="slad"></div>
                        <input type="search" class="form-control search-box" placeholder="Tìm kiếm..." aria-label="Search" 
                        aria-describedby="search-addon" v-model="search_list_detail.input_search" @keyup.enter="searchSms()"/>
                    </div>
                </div>
                <div class="col-sm-3">
                </div>
                <div class="col-sm-4 sms-send_time-box">
                    <div class="sms-send_time">
                        <div class="send_time_item " v-if="choosen_list.status_list == '0'">
                            <div class="review-wrapper mt-20">
                                <b-button variant="danger" 
                                    @click="cancelListSms()" 
                                    :disabled = "disable_action_btn"
                                >
                                    Huỷ
                                </b-button>
                                <b-button variant="warning"
                                    :disabled="disable_action_btn || choosen_list.review != 0" 
                                    @click="openEditBtn()"
                                >
                                    Sửa
                                </b-button>
                                <div v-if="this.choosen_list.number_review == 2" class="review-item">
                                    <b-button variant="secondary" 
                                        v-if="this.choosen_list.review == 0" 
                                        :disabled="checkRole('duyet-tin-nhan-lv1') == false || disabled_btn"
                                        @click="reviewListSms('duyet-tin-nhan-lv1')"
                                    >
                                        Xác nhận
                                    </b-button>
                                    <b-button variant="success" v-else disabled>Đã xác nhận</b-button>

                                    <b-button variant="secondary" 
                                        v-if="this.choosen_list.review != 2" 
                                        :disabled="checkRole('duyet-tin-nhan-lv2') == false || this.choosen_list.review == 0"
                                        @click="acceptListSms('duyet-tin-nhan-lv2')"
                                    >
                                        Phê duyệt
                                    </b-button>
                                    <b-button variant="success" v-else disabled>Đã phê duyệt</b-button>
                                </div>
                                <div v-else class="review-item">
                                    <b-button variant="secondary" 
                                        v-if="this.choosen_list.review == 0" 
                                        :disabled="checkRole('duyet-tin-cham-soc') == false"
                                        @click="reviewListSms('duyet-tin-cham-soc')" 
                                    >
                                        Xác nhận
                                    </b-button>
                                    <b-button v-else variant="success" disabled>Đã xác nhận</b-button>

                                    <b-button variant="secondary" 
                                        v-if="this.choosen_list.review != 2" 
                                        :disabled="checkRole('duyet-tin-cham-soc') == false || this.choosen_list.review == 0"
                                        @click="acceptListSms('duyet-tin-cham-soc')" 
                                    >
                                        Phê duyệt
                                    </b-button>
                                    <b-button v-else variant="success" disabled>Đã phê duyệt</b-button>
                                </div>
                            </div>
                        </div>
                        <div class="send_time_item mt-20" v-else-if="choosen_list.status_list == '-1'">
                            <b-button variant="danger" disabled>Đã huỷ</b-button>
                        </div>
                        <div class="send_time_item" v-else-if="choosen_list.status_list == '1'">
                            <b-input-group :size="'sm'" prepend="Thời gian gửi" >
                                <div class="input_send_time">
                                    <input type="datetime-local" name="input-send_time" id="input-send_time" :disabled="choosen_list.status_list ==2"
                                    v-model="input_send_time">
                                </div>
                                    <b-input-group-append>
                                        <b-button size="sm" variant="warning"  class="btn-set_send_tiem"
                                        :disabled="!checkRole('gui-tin-nhan')"
                                        @click="onclickSetTimer()"
                                        >
                                            Hẹn giờ
                                        </b-button>
                                    </b-input-group-append>
                            </b-input-group>
                            <b-input-group :size="'sm'" class="mb-3" v-if="checkRole('gui-tin-nhan') && !this.input_send_time">
                                <b-button size="sm" variant="success"  @click="sendNow()" class="btn-send_now">Gửi ngay</b-button>
                            </b-input-group>
                            <b-input-group :size="'sm'" class="mb-3" v-else-if="this.input_send_time">
                                <b-button size="sm" variant="secondary"  @click="onclickCancelTimer()" class="btn-send_now">Huỷ hẹn giờ</b-button>
                            </b-input-group>
                        </div>
                        <div class="after_send_box" v-else-if="choosen_list.status_list == '2'">
                            <select name="sms_status" id="sms_status" class="form-control" data-live-search="true" style="width: 70%; display: inline-block;"
                            v-model="search_list_detail.status_sms_sended" v-if="choosen_list.status_list == '2'">
                                <option :value="null" selected>Trạng thái...</option>
                                <option :value="1">Đã gửi</option>
                                <option :value="-2">Gửi lỗi</option>
                            </select>
                            <b-button variant="success" style="height:31.25px"  disabled>Đã gửi</b-button>
                            <b-button variant="warning" style="height:31.25px"  @click="reSendNow()" v-if="checkRole('quan-tri')">Gửi lại</b-button>
                        </div>
                        <div class="after_send_box" v-else-if="choosen_list.status_list == '3'">
                            <b-button variant="success" style="height:31.25px"  disabled>Đang gửi</b-button>
                            <b-button variant="warning" style="height:31.25px"  @click="reSendNow()" v-if="checkRole('quan-tri')">Gửi lại</b-button>
                        </div>
                    </div>
                </div>
            </div>

            <p class="text-note">
                (*) Sinh viên còn thiếu trường dữ liệu số điện thoại (của phụ huynh/sinh viên) sẽ được tô chữ đỏ, để trống nội dung tin nhắn và không được gửi đi.
            </p>

            <div class="main">
                <vue-good-table :columns="columns_detail" :rows="(sms_list_detail)" :sort-options="{ enabled: false }">
                    <template slot="table-row" slot-scope="props">
                        <span v-if="props.column.field == 'edit'" class="item_data_table edit-btn">
                            <b-icon v-if="display_edit_btn" icon="x-square-fill" aria-hidden="true" @click="editSmsList(props.row.id)"></b-icon>
                        </span>
                        <span v-if="props.column.field == 'student_name'" class="item_data_table student_name">
                            <span v-if="props.row.student_name">{{ props.row.student_name}}</span>
                            <span v-else class="non-data">Chưa có dữ liệu</span>
                        </span>
                        <span v-if="props.column.field == 'student_code'" class="item_data_table">
                            <span v-if="props.row.student_code">{{ props.row.student_code }}</span>
                            <span v-else class="non-data">Chưa có dữ liệu</span>
                        </span>
                        <span v-if="props.column.field == 'student_phone'" class="item_data_table ">
                            <span v-if="props.row.student_phone">{{ props.row.student_phone }}</span>
                            <span v-else class="non-data">Chưa có dữ liệu</span>
                        </span>
                        <span v-if="props.column.field == 'telco'" class="item_data_table">
                            <span v-if="props.row.telco">{{ props.row.telco }}</span>
                            <span v-else class="non-data">Chưa có dữ liệu</span>
                        </span>
                        <span v-if="props.column.field == 'sms_content'" class="item_data_table text-overflow">
                            <span v-if="props.row.sms_content">{{ props.row.sms_content }}</span>
                            <span v-else class="non-data">Chưa có dữ liệu</span>
                        </span>
                        <span v-if="props.column.field == 'status_sms'" class="item_data_table">
                            <span v-if="props.row.status == 1" style="color:#28a745">{{ props.row.status_sms }}</span>
                            <span v-else-if="props.row.status == 0" style="color:#ffc107">{{ props.row.status_sms }}</span>
                            <span v-else style="color:#dc3545">{{ props.row.status_sms }}</span>
                        </span>
                        <span v-if="props.column.field == 'error_log'" class="item_data_table">
                            <span>{{ props.row.error_log }}</span>
                        </span>
                        <span v-if="props.column.field == 'created_at'" class="item_data_table">
                            <span>{{props.row.created_at}}</span>
                        </span>
                        <span v-if="props.column.field == 'updated_at'" class="item_data_table">
                            <span>{{props.row.updated_at}}</span>
                        </span>
                    </template>
                </vue-good-table>
            </div>

            <div class="row">
                <div class="col-sm-11" style="padding-right: 0px !important">
                    <pagination :total-pages="pagination_detail.total_page" :total="pagination_detail.total"
                        :per-page="pagination_detail.per_page" :current-page="pagination_detail.current_page"
                        @pagechanged="onChangePageDetail" />
                </div>
                <div class="col-sm-1 export-excel">
                    <button type="button" class="btn btn-outline-success" @click="exportExcel()">Xuất Excel</button>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import Pagination from "../paginate/index.vue";
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import import_smsVue from './import_sms.vue';
import * as XLSX from 'xlsx/xlsx.mjs';
import stringInject from 'stringinject';
export default {
    components: {
        Loading,
        pagination: Pagination,
        import_smsVue
    },
    data() {
        return {
            isLoading: false,
            user_login : null,
            filterData: {
                sms_category: [],
                sms_format: [],
                list_role: [],
            },
            searchData: {
                sms_status: null,
                sms_category: null,
                sms_format: null,
                datetime_from: null,
                datetime_to: null,
                created_by: null,
                role: null,
                page: 1,
            },
            sms_list_columns: [
                {
                    label: 'Tên danh sách',
                    field: 'list_name',
                },
                {
                    label: 'Loại tin nhắn',
                    field: 'category_name',
                },
                {
                    label: 'Mẫu tin nhắn',
                    field: 'sms_content',
                },
                {
                    label: 'Phòng ban',
                    field: 'role_name',
                },
                {
                    label: 'Trạng thái',
                    field: 'status',
                },
                {
                    label: 'Người tạo',
                    field: 'created_by',
                },
                {
                    label: 'Người duyệt',
                    field: 'updated_by',
                },
                {
                    label: 'Số lượng',
                    field: 'quantity',
                },
                {
                    label: 'Thời gian gửi',
                    field: 'send_time',
                },
                {
                    label: 'Ngày tạo',
                    field: 'created_at',
                },
                {
                    label: 'Ngày cập nhật',
                    field: 'updated_at',
                },
                {
                    label: 'Tin nhắn',
                    field: 'action',
                },
            ],
            sms_list: [],
            columns_detail: [
                {
                    label: "",
                    field: 'edit',
                },
                {
                    label: 'Tên sinh viên',
                    field: 'student_name',
                },
                {
                    label: 'Mã sinh viên',
                    field: 'student_code',
                },
                {
                    label: 'Số điện thoại',
                    field: 'student_phone',
                },
                {
                    label: 'Nhà mạng',
                    field: 'telco',
                },
                {
                    label: 'Nội dung',
                    field: 'sms_content',
                },
                {
                    label: 'Trạng thái',
                    field: 'status_sms',
                },
                {
                    label: 'Mã lỗi',
                    field: 'error_log',
                },
                {
                    label: 'Ngày tạo',
                    field: 'created_at',
                },
                {
                    label: 'Ngày cập nhật',
                    field: 'updated_at',
                }
            ],
            pagination: {
                path: "",
                total: 0,
                current_page: 0,
                per_page: 0,
                total_page: 0,
            },
            pagination_detail:{
                path: "",
                total: 0,
                current_page: 0,
                per_page: 0,
                total_page: 0,
            },
            format_list : [],
            sms_list_detail: [],
            is_detail: false,
            choosen_list: null,
            input_send_time : null,
            permission: [],
            search_list_detail :{
                search_option : "student_code",
                input_search : null,
                status_sms_sended: null,
            },
            list_detail_page : 1,
            display_edit_btn: false,
            disabled_btn : false,
        };
    },
    created() {
        this.getPermissionSms();
        this.getSmsCategory();
        this.getSmsFormat();
        this.getDataSmsList();
    },
    mounted(){

    },
    watch:{
        "searchData.sms_category": function(){
            this.searchData.sms_format = null;
            this.filterData.sms_format = [];
            if(this.searchData.sms_category !== null){
                this.filterData.sms_format = this.format_list[this.searchData.sms_category];
            }
        },
        "search_list_detail.status_sms_sended": function(){
            this.getSmsListDetail();
        },
        "display_edit_btn": function(){
            if(this.display_edit_btn == true){
                this.disabled_btn = true;
            }else{
                this.disabled_btn = false;
            }
        },
    },
    computed: {
        disable_action_btn(){
            if(this.choosen_list.created_by == this.user_login || this.checkRole('duyet-tin-nhan-lv1') || this.checkRole('duyet-tin-nhan-lv2') || this.checkRole('duyet-tin-cham-soc')){
                return false;
            }
            return true;
        }
    }, 
    methods: {
        getPermissionSms(){
            axios
                .get("/api/v1/sms/getPermissionSms")
                .then((res) => {
                    if(res.status == "success" && res.permission != []){
                        this.permission = res.permission;
                        this.user_login = res.user_login;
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
        getSmsCategory() {
            axios
                .get("/api/v1/sms/getSmsCategory")
                .then((res) => {
                    this.filterData.sms_category = res;
                });
        },
        getSmsFormat() {
            axios
                .get("/api/v1/sms/getSmsFormat")
                .then((res) => {
                    this.format_list = res.format_list;
                });
        },
        onclickOpenModalDetail() {
            $("#smsProgressModal").modal("show");
        },
        searchSms(){
            this.getSmsListDetail();
        },
        getDataSmsList() {
            this.isLoading = true;
            axios
                .post("/api/v1/sms/getDataSmsList", this.searchData)
                .then((res) => {
                    if(res.status =='success'){
                        let table  = res.student_sms_list;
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
                        this.sms_list = [];
                        table.data.forEach((row) => {
                            this.sms_list.push({
                                id: row.id,
                                list_name: row.list_name,
                                category_id :row.category_id,
                                category_name :row.category_name,
                                number_review :row.number_review,
                                sms_content: row.sms_content,
                                role_name: row.role_name ,
                                status : row.status ,
                                review :row.review,
                                status_list: row.status_list,
                                description: row.description,
                                created_by: row.created_by,
                                updated_by: row.updated_by,
                                send_time: row.send_time,
                                created_at: moment(row.created_at).format("YYYY-MM-DD HH:mm"),
                                updated_at: moment(row.updated_at).format("YYYY-MM-DD HH:mm"),
                                quantity: row.quantity
                            });
                        });
                    }
                    this.isLoading = false;
                })
                .catch((err) => {
                    this.isLoading = false;
                    alert("Thất bại! Có lỗi xảy ra!");
                });
        },
        onClickSearch() {
            this.getDataSmsList();
        },
        getSmsListDetail() {
            this.sms_list_detail = [];
            this.isLoading = true;
            axios
                .post("/api/v1/sms/getSmsListDetail", { list_id: this.choosen_list.id, search_data: this.search_list_detail, page: this.list_detail_page})
                .then((res) => {
                    if(res.status == "success"){
                        let table = res.sms_list_detail;
                        let url_from = new URL(table.first_page_url);
                        let url_to = new URL(table.last_page_url);
                        var total_page =
                            parseInt(url_to.searchParams.get("page")) -
                            parseInt(url_from.searchParams.get("page")) +
                            1;
                        this.pagination_detail = {
                            path: table.path,
                            total: table.total,
                            current_page: table.current_page,
                            per_page: parseInt(table.per_page),
                            total_page: total_page,
                        };
                        this.sms_list_detail = [];
                        table.data.forEach((row) => {
                            this.sms_list_detail.push({
                                id :row.id,
                                student_name :row.student_name,
                                student_code :row.student_code,
                                student_phone :row.student_phone,
                                telco :row.telco,
                                sms_content :row.sms_content,
                                list_id :row.list_id,
                                status :row.status,
                                error_log :row.error_log,
                                created_at: moment(row.created_at).format("YYYY-MM-DD HH:mm"),
                                updated_at: moment(row.updated_at).format("YYYY-MM-DD HH:mm"),
                                status_sms :row.status_sms
                            });
                        });
                    }
                    this.isLoading = false;
                })
                .catch((err) => {
                    this.isLoading = false;
                    alert("Thất bại! Có lỗi xảy ra!");
                });
        },
        processDetail(list) {
            this.choosen_list = list;
            console.log(this.choosen_list);
            this.is_detail = true;
            this.input_send_time = list.send_time;
            this.getSmsListDetail();           
        },
        backListSms() {
            this.display_edit_btn = false;
            this.is_detail = false;
            this.search_list_detail.input_search = null;
            this.search_list_detail.search_option = "student_code";
            this.search_list_detail.status_sms_sended = null;
            this.list_detail_page = 1;
        },

        inputDateTime() {
            $("#smsSendTimeModal").modal("show");
        },
        onclickSetTimer(){
            let send_time = moment(this.input_send_time).format("YYYY-MM-DD HH:mm:SS");
            this.setSendTimer(send_time);
        },
        onclickCancelTimer(){
            let send_time = null;
            this.setSendTimer(send_time);
        },
        setSendTimer(send_time) {
            if(this.input_send_time){
                this.isLoading = true;
                axios
                    .post("/api/v1/sms/setSendTime", 
                    {
                        'id' : this.choosen_list.id,
                        'send_time' : send_time,
                    })
                    .then((res) => {
                        if(res.status == 'success'){
                            this.input_send_time = send_time;
                            this.getDataSmsList();
                            alert(res.notification);
                        }else{
                            alert(res.notification);
                        }
                        this.isLoading = false;
                    })
                    .catch((err) => {
                        this.isLoading = false;
                        alert("Thất bại! Có lỗi xảy ra!");
                    });
            }else{
                alert("Thời gian gửi không hợp lệ!")
            }
        },
        sendNow() {
            this.isLoading = true;
            this.choosen_list.status_list = 3;
            this.choosen_list.status = "Đang gửi";
            axios
                .get("/api/v1/sms/sendSms?list_id=" + this.choosen_list.id)
                .then((res) => {
                    if(res.status == 'success'){
                        alert(res['notification']);
                        this.getSmsListDetail();
                        this.getDataSmsList();
                    }else{
                        alert(res['notification']);
                    }
                    this.isLoading = false;
                })
                .catch((err) => {
                    this.isLoading = false;
                    alert("Thất bại! Có lỗi xảy ra!");
                });
        },
        reviewListSms(role_require){
            this.isLoading = true;
            axios
                .post("/api/v1/sms/reviewListSms",
                {
                    'id' : this.choosen_list.id,
                    'role_require' : role_require
                })
                .then((res) => {
                    if(res.status){
                        alert(res['notification']);
                        this.choosen_list.review = 1;
                        this.getDataSmsList();
                    }else{
                        alert(res['notification']);
                    }
                    this.isLoading = false;
                })
                .catch((err) => {
                    this.isLoading = false;
                    alert("Thất bại! Có lỗi xảy ra!");
                });
        },
        acceptListSms(role_require){
            this.isLoading = true;
            axios
                .post("/api/v1/sms/acceptListSms", 
                {
                    'id' : this.choosen_list.id,
                    'role_require' : role_require
                })
                .then((res) => {
                    if(res['status']){
                        alert(res['notification']);
                        this.choosen_list.review = 2;
                        this.choosen_list.status_list = 1;
                        this.choosen_list.status = "Đã duyệt";
                        this.getDataSmsList();
                    }else{
                        alert(res['notification']);
                    };

                    this.isLoading = false;
                })
                .catch((err) => {
                    this.isLoading = false;
                    alert("Thất bại! Có lỗi xảy ra!");
                });
        },
        cancelListSms(){
            this.isLoading = true;
            axios
                .post("/api/v1/sms/cancelListSms", 
                {
                    'id' : this.choosen_list.id
                })             
                .then((res) => {
                    if(res['status']){
                        alert['notification'];
                        alert(res['notification']);
                        this.choosen_list.status_list = -1;
                        this.choosen_list.status = "Đã huỷ";
                        this.getDataSmsList();
                    };
                    this.isLoading = false;
                })
                .catch((err) => {
                    this.isLoading = false;
                    alert("Thất bại! Có lỗi xảy ra!");
                });
        },
        onChangePage(page) {
            this.searchData.page = page;
            this.getDataSmsList();
            this.pagination.pagination = page;
        },
        onChangePageDetail(page) {
            this.list_detail_page = page;
            this.getSmsListDetail();
            this.pagination_detail.pagination = page;
        },
        openEditBtn(){
            this.display_edit_btn = !this.display_edit_btn;
        },
        editSmsList(sms_id = null){
            if(this.choosen_list.status_list == 0 && this.choosen_list.review == 0){
                if (confirm("Bạn muốn xoá tin nhắn này khỏi danh sách?") == true) {
                    this.isLoading = true;
                    axios
                        .get(`/api/v1/sms/editSmsList`, {params: {'list_id': this.choosen_list.id, 'sms_id' : sms_id}})             
                        .then((res) => {
                            if(res.status === "success"){
                                this.sms_list_detail = this.sms_list_detail.filter((sms) => sms.id != sms_id);
                                alert(res.notification);
                                this.getDataSmsList();
                            }else{
                                alert("Thất bại! Có lỗi xảy ra!");
                            }
                            this.isLoading = false;
                        })
                        .catch((err) => {
                            this.isLoading = false;
                            alert("Thất bại! Có lỗi xảy ra!");
                        });
                }

            }else{
                alert("Danh sách hiện không thể chỉnh sửa!")
                this.isLoading = false;
            }
        },
        exportExcel(){
            this.isLoading = true;
            axios
            .get("/api/v1/sms/exportExcelSms?list_id=" + this.choosen_list.id)
            .then((res)=>{
                if(res.status == 'success' && res.list_sms.length > 0){
                    var worksheet = XLSX.utils.json_to_sheet(res.list_sms);
                    var workbook = XLSX.utils.book_new();
                    XLSX.utils.book_append_sheet(workbook, worksheet, 'Danh sách tin nhắn');
                    XLSX.writeFile(workbook, 'Sms.xlsx');
                    this.isLoading = false;
                }
            })                        
            .catch((err) => {
                this.isLoading = false;
                alert("Thất bại! Có lỗi xảy ra!");
            });
        },
        reSendNow() {
            this.isLoading = true;
            axios
                .get("/api/v1/sms/reSendSms?list_id=" + this.choosen_list.id)
                .then((res) => {
                    if(res.status == 'success'){
                        alert(res['notification']);
                        this.choosen_list.status_list = 2;
                        this.choosen_list.status = "Đã gửi";
                        this.getSmsListDetail();
                        this.getDataSmsList();
                    }else{
                        alert(res['notification']);
                    }
                    this.isLoading = false;
                })
                .catch((err) => {
                    this.isLoading = false;
                    alert("Thất bại! Có lỗi xảy ra!");
                });
        },
    },
}
</script>
<style>
.vgt-table thead th {
    vertical-align: top;
    padding-right: 0px;
}
table.vgt-table,
.item_data_table {
    font-size: 13px;
}
.text-overflow {
    width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
}
.student_name,
.list_name {
    color: #1473e6;
    font-weight: 400;
}
.list_name:hover{
    cursor: pointer;
    text-decoration: underline;
}
.detail-icon {
    cursor: pointer;
}
.detail-icon:hover {
    color: #1473e6;
}
.back-list_sms {
    height: calc(1.5em + 0.75rem + 2px);
    line-height: calc(1.5em + 0.75rem + 2px);
    font-size: 13px;
    vertical-align: middle;
    text-align: center;
    border-radius: 5px;
    border: solid 1px #1473e6;
    color: #1473e6;
    display: inline-block;
    cursor: pointer;
}
.back-list_sms:hover {
    background-color: #1473e6;
    color: white;
}
.sms-send_time-box{
    position: relative;
}
.sms-send_time {
    position: absolute;
    width: 100%;
    display: inline-block;
    text-align: right;
    bottom: 0px;
    padding-right: 30px;
    height: 50px;
}
.review-item,
.send_time_item {
    display: inline-block;
}
.after_send_box{
    display: flex;
    float: right;
    height: 100%;
    width: 100%;
    justify-content: flex-end;
    align-items: flex-end;
}
.mt-20{
    margin-top: 20px;
}
.btn-send_now{
    width: 100%;
}
.non-data{
    color: #dc3545;
}
.detail_icon-box{
    width:100%; 
    text-align: center;
}
.reviewed{
    cursor: auto !important;
    background-color: #2b763c;
}
.edit-btn{
    color: #f4616f;
    cursor: pointer;
}
.edit-btn:hover{
    color: #df1c2f;
}
.search_option_detail,
.search-box{
    border: none !important;
}
.search-wrapper{
    border: 1px solid #ced4da;
}
.slad{
    border-left: 1px solid #ced4da;
    height: 25px;
    margin-top: 3px;
    margin: 3px 5px;
}
.text-note{
    color: red;
    font-style: italic;
    font-size: 13px;
    margin-bottom: 5px !important;
}
.export-excel{
    text-align: left;
    padding: 0px !important;
    margin-top: 5px;
    padding-right: 15px !important;
}
.export-excel button{
    height: 40px;
    width: 100%;
}
@media only screen and (max-width: 1320px) {
    .main{
        margin-top: 30px;
    }
}
@media only screen and (max-width: 1100px) {
    .main{
        margin-top: 50px;
    } 
}
</style>