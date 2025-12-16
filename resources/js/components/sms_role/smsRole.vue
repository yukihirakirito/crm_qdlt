<template>
<div class="container">
    <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="true">
    </loading>
    <div class="wrapper">
        <div class="row">
            <div class="col-sm-4 input-group rounded search-wrapper">
                <span class="input-group-text border-0" id="search-addon"><i class="fas fa-search"></i></span>
                <select name="sms_status" id="" class="search_option_detail ">
                    <option value="student_code">Mã nhân viên</option>
                </select>
                <div class="slad"></div>
                <input type="search" class="form-control search-box" placeholder="Tìm kiếm..." aria-label="Search" aria-describedby="search-addon"  
                v-model="searchData.user_login" @keyup.enter="getUserPermissions()"/>
            </div>
            <div class="col-sm-6">
            </div>
            <div class="col-sm-2 btn_submit">
                <button type="button" class="btn btn-success " v-if="checkRole('quan-ly-quyen')" @click="saveChange()">Lưu thay đổi</button>
            </div>
        </div>
        <div class="row sms_role">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th scope="col" style="width: 14%" class="master_column">
                            <div class="master_column-top">
                                Quyền
                            </div>
                            <div class="line"></div>
                            <div class="master_column-bottom">
                                Người dùng
                            </div>
                        </th>
                        <th scope="col" style="width: 7%" >Quản trị</th>
                        <th scope="col" style="width: 10%">Import d/s tin nhắn</th>
                        <th scope="col" style="width: 12%">Tạo/ Chỉnh sửa mẫu tin nhắn</th>
                        <th scope="col" style="width: 12%">Duyệt tin nhắn chăm sóc</th>
                        <th scope="col" style="width: 12%">Xác nhận tin nhắn chủ động</th>
                        <th scope="col" style="width: 12%">Phê duyệt tin nhắn chủ động</th>
                        <th scope="col" style="width: 10%;">Gửi tin nhắn/ Hẹn giờ gửi</th>
                        <th scope="col" style="width: 10%; border-right:0px;">Thay đổi quyền SMS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="table_permission" v-for="(data, index) in user_permissions" >
                        <td scope="row" style="width: 14%">
                            {{index}}
                        </td>
                        <td scope="row" style="width: 7%" class="checkbox-wrapper">
                            <input type="checkbox" class="checkbox_item" v-model="data['quan-tri']"  @click="checked('quan-tri' ,index)"/> 
                        </td>
                        <td scope="row" style="width: 10%" class="checkbox-wrapper">
                            <input type="checkbox" class="checkbox_item" v-model="data['import']"  @click="checked('import' ,index)">
                        </td>
                        <td scope="row" style="width: 12%" class="checkbox-wrapper">
                            <input type="checkbox" class="checkbox_item" v-model="data['tao-mau-tin-nhan']"  @click="checked('tao-mau-tin-nhan' ,index)">
                        </td>
                        <td scope="row" style="width: 12%" class="checkbox-wrapper">
                            <input type="checkbox" class="checkbox_item" v-model="data['duyet-tin-cham-soc']"  @click="checked('duyet-tin-cham-soc' ,index)"> 
                        </td>
                        <td scope="row" style="width: 12%" class="checkbox-wrapper">
                            <input type="checkbox" class="checkbox_item" v-model="data['duyet-tin-nhan-lv1']"  @click="checked('duyet-tin-nhan-lv1' ,index)">
                        </td>
                        <td scope="row" style="width: 12%" class="checkbox-wrapper">
                            <input type="checkbox" class="checkbox_item" v-model="data['duyet-tin-nhan-lv2']"  @click="checked('duyet-tin-nhan-lv2' ,index)">
                        </td>
                        <td scope="row" style="width: 10%" class="checkbox-wrapper">
                            <input type="checkbox" class="checkbox_item" v-model="data['gui-tin-nhan']"  @click="checked('gui-tin-nhan' ,index)">
                        </td>
                        <td scope="row" style="width: 10%" class="checkbox-wrapper">
                            <input type="checkbox" class="checkbox_item" v-model="data['quan-ly-quyen']"  @click="checked('quan-ly-quyen' ,index)">
                        </td>
                    </tr>
                </tbody>
            </table>

        </div>
        <div class="row">
            <div class="col-sm-12">
                <pagination :total-pages="pagination.total_page" :total="pagination.total"
                    :per-page="pagination.per_page" :current-page="pagination.current_page"
                    @pagechanged="onPageChange" />
            </div>
        </div>
    </div>
</div>
</template>
<script>
import Pagination from "../paginate/index.vue";
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
export default{
    props: [],
    components: {
        Loading,
        pagination: Pagination,
    },
    data(){
        return {
            isLoading: null,
            user_permissions: [],
            permission: [],
            pagination: {
                path: "",
                total: 0,
                current_page: 0,
                per_page: 0,
                total_page: 0,
            },
            searchData:{
                page : 1,
                user_login: null
            },
            changePermissions: {}
        }
    },
    created(){
        this.getPermissionSms();
        this.getUserPermissions();
    },
    methods:{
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
        getUserPermissions(){
            axios
            .post('/api/v1/role/getUserPermissions', this.searchData)
            .then((res)=>{
                let table = res.user_permissions;
                let url_from = new URL(table.first_page_url);
                let url_to = new URL(table.last_page_url);
                var total_page = parseInt(url_to.searchParams.get("page")) -  parseInt(url_from.searchParams.get("page")) + 1;
                this.pagination = {
                    path: table.path,
                    total: table.total,
                    current_page: table.current_page,
                    per_page: parseInt(table.per_page),
                    total_page: total_page,
                };
                this.user_permissions = res.user_permissions.data;
                for (let index in this.user_permissions) {
                    if (!this.user_permissions.hasOwnProperty(index)) continue;
                    let user = this.user_permissions[index];
                    if(user['quan-tri']){
                        this.user_permissions[index]['import' ] = true;
                        this.user_permissions[index]['tao-mau-tin-nhan'] = true;
                        this.user_permissions[index]['duyet-tin-nhan-lv1'] = true;
                        this.user_permissions[index]['gui-tin-nhan'] = true;
                        this.user_permissions[index]['duyet-tin-nhan-lv2'] = true;
                        this.user_permissions[index]['duyet-tin-cham-soc'] = true;
                        this.user_permissions[index]['quan-ly-quyen'] = true;
                    }
                }
            })
            .catch((err)=>{
                console.log(err);
            })
        },
        onPageChange(page) {
            this.searchData.page = page;
            this.getUserPermissions();
            this.pagination.pagination = page;
        },
        checked(role, user_login){
            this.isLoading = true;
            this.sleep(500).then((result) => {
                if(typeof this.changePermissions[user_login] == 'undefined'){
                    this.changePermissions[user_login] = {};
                }
                this.changePermissions[user_login][role] = this.user_permissions[user_login][role];
                
                if(role == 'quan-tri' ){
                    if(this.user_permissions[user_login]['quan-tri']){
                        this.user_permissions[user_login]['import'] = true;
                        this.user_permissions[user_login]['tao-mau-tin-nhan'] = true;
                        this.user_permissions[user_login]['duyet-tin-nhan-lv1'] = true;
                        this.user_permissions[user_login]['gui-tin-nhan'] = true;
                        this.user_permissions[user_login]['duyet-tin-nhan-lv2'] = true;
                        this.user_permissions[user_login]['duyet-tin-cham-soc'] = true;
                        this.user_permissions[user_login]['quan-ly-quyen'] = true;

                        this.changePermissions[user_login]['import'] = true;
                        this.changePermissions[user_login]['tao-mau-tin-nhan'] = true;
                        this.changePermissions[user_login]['gui-tin-nhan'] = true;
                        this.changePermissions[user_login]['duyet-tin-nhan-lv2'] = true;
                        this.changePermissions[user_login]['duyet-tin-nhan-lv1'] = true;
                        this.changePermissions[user_login]['duyet-tin-cham-soc'] = true;
                        this.changePermissions[user_login]['quan-ly-quyen'] = true;
                    }
                }
            })
            this.isLoading = false;
        },
        saveChange(){
            this.isLoading = true;
            axios
            .post('/api/v1/role/saveChangePermissions', {'changePermissions' : this.changePermissions})
            .then((res)=>{
                alert(res.status);
                this.getUserPermissions();
                this.isLoading = false;
            })
            .catch((err)=>{
                alert('Đã có lỗi xảy ra!');
                this.isLoading = false;
            })
        },
        sleep(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        },
    }
}
</script>
<style>
    .master_column{
        position: relative;
        padding: 5px !important;
    }
    .master_column-top{
        text-align: right;
    }
    .master_column-bottom{
        text-align: left;
    }
    .wrapper .sms_role table{
        border: 2px solid #f2f2f2;
    }
    .wrapper .sms_role th{
        border: 2px solid #f2f2f2;

    }
    .table_permission td{
        background-color: white !important;
        border: 2px solid #f2f2f2 !important;
    }
    .slad{
        border-left: 1px solid #ced4da;
        height: 25px;
        margin-top: 3px;
        margin: 3px 5px;
    }
    .line {
        top: 0px;
        width: 111%;
        height: 75%;
        border-bottom: 2px solid #f2f2f2;
        transform: translateY(-29%) translateX(-2%) rotate(22.5deg);
        position: absolute;
    }
    .checkbox-wrapper{
        text-align: center !important;
        cursor: pointer;
    }
    .checkbox-wrapper .checkbox_item {
      appearance: none;
      background-color: #dfe1e4;
      border-radius: 72px;
      border-style: none;
      flex-shrink: 0;
      height: 20px;
      margin: 0;
      position: relative;
      width: 30px;
    }
  
    .checkbox-wrapper .checkbox_item::before {
      bottom: -6px;
      content: "";
      left: -6px;
      position: absolute;
      right: -6px;
      top: -6px;
    }
  
    .checkbox-wrapper .checkbox_item,
    .checkbox-wrapper .checkbox_item::after {
      transition: all 100ms ease-out;
    }
  
    .checkbox-wrapper .checkbox_item::after {
      background-color: #fff;
      border-radius: 50%;
      content: "";
      height: 14px;
      left: 3px;
      position: absolute;
      top: 3px;
      width: 14px;
    }
  
    .checkbox-wrapper input[type=checkbox] {
      cursor: default;
    }
  
    .checkbox-wrapper .checkbox_item:hover {
      background-color: #c9cbcd;
      transition-duration: 0s;
    }
  
    .checkbox-wrapper .checkbox_item:checked {
      background-color: #6e79d6;
    }
  
    .checkbox-wrapper .checkbox_item:checked::after {
      background-color: #fff;
      left: 13px;
    }
  
    .checkbox-wrapper :focus:not(.focus-visible) {
      outline: 0;
    }
  
    .checkbox-wrapper .checkbox_item:checked:hover {
      background-color: #535db3;
    }
    
    .search-wrapper{
        border: 1px solid #ced4da;
        padding: 0px;
    }
    .search-box{
        font-size: 13px;
    }
    .btn_submit{
        text-align: right;
        padding: 0px;
    }
</style>