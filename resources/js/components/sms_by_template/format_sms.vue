<template>
    <div class="sms_content">
        <div class="row mb-3">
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
            <div class="col-sm-2" v-if="checkRole('tao-mau-tin-nhan')">
                <div class="w-100">
                    <button style="margin-top:26px;" id="submitExport" class="btn btn-warning w-100"
                        @click="onclickOpenModalDetail('Tạo mẫu tin nhắn mới', 'formatSms_test')">
                        Tạo mẫu tin nhắn mới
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
                            <span class="font-weight-bold">{{ component_name }}</span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                            @click="clearModalProgress()">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <component :is="component_is" :list_role="filterData.list_role"
                            :sms_category="filterData.sms_category" :sms_format="filterData.sms_format"
                            @updateFormatSms="updateFormatList"></component>
                    </div>
                </div>
            </div>
        </div>
        <vue-good-table :columns="format_title" :rows="format_list" :sort-options="{ enabled: false }" :search-options="{
            enabled: true,
            trigger: 'enter',
            placeholder: 'Search this table',
        }">
        </vue-good-table>
    </div>
</template>
<script>
import Loading from "vue-loading-overlay";
import formatSms_test from './formatSms_test.vue';
// import create_format_smsVue from "./create_format_sms.vue";
export default {
    components: {
        formatSms_test,
        // create_format_smsVue
    },
    data() {
        return {
            is_loading: false,
            component_is: "",
            component_name: "",
            filterData: {
                sms_category: [],
                sms_format: [],
                list_role: [],
            },
            searchData: {
                sms_category: null,
            },
            format_title: [
                {
                    label: 'Loại tin nhắn',
                    field: 'category_name',
                },
                {
                    label: 'Nội dung',
                    field: 'sms_content',
                },
                {
                    label: 'Mô tả',
                    field: 'description',
                },
            ],
            format_list: [],
            is_detail: false,
            choosen_list: null,
            input_send_time : null,
            permission: [],
        };
    },
    created() {
        this.getSmsCategory();
        this.getFormatList();
        this.getPermissionSms();
    },
    methods: {
        getPermissionSms(){
            axios
                .get("/api/v1/sms/getPermissionSms")
                .then((res) => {
                    this.permission = res.permission;
                });
        },
        getListRole(){
            axios
                .get("/api/v1/sms/getListRole")
                .then((res) => {
                    this.filterData.list_role = res.listRole;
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
        getFormatList() {
            axios
                .post("/api/v1/sms/getFormatList", this.searchData)
                .then((res) => {
                    this.format_list = res;
                });
        },
        
        onclickOpenModalDetail(component_name, comment_is) {
            this.component_name = component_name;
            this.component_is = comment_is;
            $("#smsProgressModal").modal("show");
        },
        onClickSearch() {
            this.getFormatList();
        },
        updateFormatList(res){
            this.format_list.unshift(res);
            this.clearModalProgress();
        },
        clearModalProgress(){
            
        }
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

</style>