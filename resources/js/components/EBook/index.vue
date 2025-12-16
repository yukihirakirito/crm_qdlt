<template>
    <b-container fluid>
        <loading :active.sync="isLoading" :can-cancel="true" :is-full-page="true"></loading>

        <b-card>
            <b-row fluid sm="auto">
                <div class="col-sm-6 col-lg-3">
                    <b-form-group id="input-group-1" label="Mã sinh viên" label-for="search-student-code" class="mt-2">
                        <b-form-input class="custom-input" id="search-student-code" v-model="search.student_code"
                            @keyup.enter="onClickSearch"></b-form-input>
                    </b-form-group>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <b-form-group id="input-group-1" label="Mã lớp" label-for="search-term" class="mt-2">
                        <select ref="mySelectPicker2" class="selectpicker" v-model="search.group_name"
                            data-live-search="true">
                            <option :value="null" selected>Tất cả lớp</option>
                            <option v-for="(item, index) in listEBook" :value="item.group_name" :key="index">
                                {{ item.group_name }}
                            </option>
                        </select>
                    </b-form-group>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <b-form-group id="input-group-1" label="Hạn sử dụng" label-for="search-term" class="mt-2">
                        <b-form-input class="custom-input" id="search-student-code" v-model="search.expired_period"
                            @keyup.enter="onClickSearch"></b-form-input>
                    </b-form-group>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <b-form-group id="input-group-1" label="Ngày tạo" label-for="search-term" class="mt-2">
                        <select ref="mySelectPicker" class="selectpicker" v-model="search.created_at"
                            data-live-search="true">
                            <option :value="null" selected>Tất cả các ngày</option>
                            <option v-for="(item, index) in listEBook" :value="item.created_at" :key="index">
                                {{ item.created_at }}
                            </option>
                        </select>
                    </b-form-group>
                </div>
            </b-row>

            <b-row>
                <div class="col-sm-6 col-lg-3">
                    <b-form-group id="input-group-1" label="" label-for="search-student-code" class="mt-2">
                        <b-button variant="primary" class="w-100" @click="onClickSearch()">
                            <i class="fas fa-search"></i>
                            Tìm kiếm
                        </b-button>
                    </b-form-group>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <b-form-group id="input-group-1" label="" label-for="search-student-code" class="mt-2">
                        <b-button variant="primary" class="w-100" @click="openModalCreateItem()">
                            <i class="fas fa-plus"></i>
                            Tạo mới
                        </b-button>
                    </b-form-group>
                </div>
            </b-row>
        </b-card>

        <b-card class="mt-3">
            <b-row fluid sm="auto">
                <b-col>
                    <b-table striped hover :items="listEBook" :fields="fields" id="list-items-ebook">
                        <template #cell(created_at)="row">
                            <div class="custom-text">
                                {{ row.item.created_at }}
                            </div>
                        </template>

                        <template #cell(updated_at)="row">
                            <div class="custom-text ">
                                {{ formatDateTime(row.item.updated_at) }}
                            </div>
                        </template>

                        <template #cell(url)="row">
                            <div class="custom-text custom-space">
                                <a :href="row.item.url">{{ row.item.url }}</a>
                            </div>
                        </template>
                        <template #cell(action)="row">
                            <div class="d-flex">
                                <b-button variant="info" size="sm" class="d-flex w-50" @click="openModalEditItem(row.item)">
                                    <i class="fas fa-edit"></i>
                                    Sửa
                                </b-button>
                                <b-button variant="danger" class="d-flex w-50" size="sm"
                                    @click="onclickSubmitDeleteItem(row.item)">
                                    <i class="fas fa-trash"></i>
                                    Xóa
                                </b-button>
                            </div>
                        </template>
                    </b-table>
                </b-col>
            </b-row>
        </b-card>

        <b-card class="mt-3">
            <b-row class="mt-2">
                <b-col cols="12">
                    <pagination :perPage="pagination.per_page" :total="pagination.total" @pagechanged="onPaginateChange"
                        :totalPages="pagination.total_page" :currentPage="pagination.current_page"></pagination>
                </b-col>
            </b-row>
        </b-card>

        <b-modal id="ebook-info-modal" size="md">
            <!-- Header submit button -->
            <template #modal-header>
                <div class="w-100 d-flex">
                    <h5 class="m-0">Tạo mới EBook</h5>
                    <button type="button" aria-label="Close" class="close" @click="cancelEditCreate()"></button>
                </div>
            </template>
            <b-form>
                <b-form-group id="input-group-1" label="Vui lòng chọn file" label-for="file-input">
                    <b-form-file id="file-input" v-model="file_upload" accept=".pdf, .doc, .docx, .xlsx"></b-form-file>
                    <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<br>
                    <a href="/example/import/template-upload-ebook.xlsx" target="_blank"> 
                        <i class="fas fa-download"></i>
                        Tải xuống file mẫu
                    </a>
                </b-form-group>
            </b-form>
            <!-- Footer submit button -->
            <template #modal-footer>
                <b-button>
                    <span @click="cancelEditCreate()"> Hủy </span>
                </b-button>

                <b-button variant="primary" @click="onclickSubmitCreateEditItem()">
                    <span> Lưu </span>
                </b-button>
            </template>
        </b-modal>

        <b-modal id="edit-info-modal" size="md">
            <!-- Header submit button -->
            <template #modal-header>
                <div class="w-100 d-flex">
                    <h5 class="m-0">{{ "Cập nhập EBook #" + selected.student_code }}</h5>
                    <button type="button" aria-label="Close" class="close" @click="cancelEditInfoCreate()"></button>
                </div>
            </template>
            <!-- Body submit button -->
            <b-form>
                <b-form-group id="input-group-1" label="Mã sinh viên" label-for="input-1">
                    <b-form-input id="input-1" :disabled="formMode == 2" v-model="selected.student_code"></b-form-input>
                </b-form-group>

                <b-form-group id="input-group-1" label="Lớp" label-for="input-1">
                    <b-form-input id="input-1" v-model="selected.group_name"></b-form-input>
                </b-form-group>

                <b-form-group id="input-group-1" label="Mã môn" label-for="input-1">
                    <b-form-input id="example-datepicker" v-model="selected.subject_code" class="mb-2"></b-form-input>
                </b-form-group>

                <b-form-group id="input-group-1" label="Sách" label-for="input-1">
                    <b-form-input id="example-datepicker" v-model="selected.book_name" class="mb-2"></b-form-input>
                </b-form-group>

                <b-form-group id="input-group-1" label="Code" label-for="input-1">
                    <b-form-input id="input-1" v-model="selected.code"></b-form-input>
                </b-form-group>

                <b-form-group id="input-group-1" label="Hạn sử dụng" label-for="input-1">
                    <b-form-input id="input-1" v-model="selected.expired_period"></b-form-input>
                </b-form-group>

                <b-form-group id="input-group-1" label="Ngày tạo" label-for="input-1">
                    <b-form-input type="datetime-local" id="example-datepicker" v-model="selected.created_at"
                        class="mb-2"></b-form-input>
                </b-form-group>

                <b-form-group id="input-group-1" label="Link url" label-for="input-1">
                    <b-form-input id="input-1" v-model="selected.url"></b-form-input>
                </b-form-group>
            </b-form>
            <!-- Footer submit button -->
            <template #modal-footer>
                <b-button>
                    <span @click="cancelEditInfoCreate()"> Hủy </span>
                </b-button>

                <b-button variant="primary" @click="submitEditItem()">
                    <span> Lưu </span>
                </b-button>
            </template>
        </b-modal>
    </b-container>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import Pagination from "../paginate/index.vue";
export default {
    components: {
        Loading,
        Pagination
    },
    data() {
        return {
            search: {
                student_code: "",
                group_name: null,
                expired_period: "",
                created_at: null
            },
            pagination: {
                total_page: 0,
                total: 0,
                per_page: 8,
                current_page: 1,
            },
            fields: [
                { key: "id", label: "ID", sortable: false, thClass: 'd-none', tdClass: 'd-none' },
                { key: "student_code", label: "Mã sinh viên", sortable: false },
                { key: "group_name", label: "Mã lớp", sortable: false },
                { key: "subject_code", label: "Mã môn", sortable: false },
                { key: "book_name", label: "Sách", sortable: false },
                { key: "code", label: "Mã code", sortable: false },
                { key: "group_id", label: "group_id", sortable: false, thClass: 'd-none', tdClass: 'd-none' },
                { key: "expired_period", label: "Thời gian (Tháng)", sortable: false },
                { key: "created_at", label: "Ngày tạo", sortable: false, },
                { key: "updated_at", label: "Ngày sửa", sortable: false },
                { key: "staff", label: "Cán bộ", sortable: false },
                { key: "url", label: "Linh truy cập", sortable: false },
                { key: "action", label: "Hành động", sortable: false },
            ],
            selected: {
                id: "",
                student_code: "",
                group_name: "",
                subject_code: "",
                code: "",
                expired_period: "",
                url: "",
                group_id: "",
                created_at: "",
                book_name: ""
            },
            listEBook: [],
            dataStudent: {},
            isShowFields: false,
            formMode: null,
            file_upload: null,
            isLoading: false,

        }
    },
    created() {
        this.getlistTheEBook();

    },

    updated() {
        $(this.$refs.mySelectPicker).selectpicker('refresh');
        $(this.$refs.mySelectPicker2).selectpicker('refresh');
    },

    methods: {
        /**
        * @description: mở modal edit item
        */
        openModalEditItem(item) {
            this.formMode = 2;
            this.selected.id = item.id;
            this.selected.student_code = item.student_code;
            this.selected.group_name = item.group_name;
            this.selected.subject_code = item.subject_code;
            this.selected.url = item.url;
            this.selected.code = item.code;
            this.selected.expired_period = item.expired_period;
            this.selected.created_at = this.formatDateTime(item.created_at);
            this.selected.group_id = item.group_id;
            this.selected.book_name = item.book_name;
            this.$bvModal.show("edit-info-modal");
        },

        /**
        * @description: mở modal thêm item
        */
        openModalCreateItem() {
            this.formMode = 1;
            this.selected.student_code = null;
            this.selected.group_name = null;
            this.selected.subject_code = null;
            this.selected.code = null;
            this.selected.expired_period = null;
            this.selected.created_at = null;
            this.selected.group_id = null;
            this.selected.url = null;
            this.selected.staff = null;
            this.selected.book_name = null;
            this.$bvModal.show("ebook-info-modal");
        },

        cancelEditCreate() {

            this.$bvModal.hide("ebook-info-modal");
        },

        cancelEditInfoCreate() {
            this.$bvModal.hide("edit-info-modal");
        },

        /**
        * @description: lấy danh sách ebook
        */
        getlistTheEBook() {
            this.isLoading = true;
            let params = {
                page: this.pagination.current_page,
                rows_per_page: this.pagination.per_page,
                student_code: this.search.student_code,
                expired_period: this.search.expired_period,
                group_name: this.search.group_name,
                created_at: this.search.created_at,
            };
            axios
                .get("/api/v1/ebook-api/get-list-ebook", { params: params })
                .then((res) => {
                    this.listEBook = res.data.data || [];
                    this.listEBook.forEach((item) => {
                        item.created_at = this.formatDateTime(item.created_at);
                    })
                    let url_from = new URL(res.data.first_page_url);
                    let url_to = new URL(res.data.last_page_url);
                    const total_page = parseInt(url_to.searchParams.get("page")) - parseInt(url_from.searchParams.get("page")) + 1;
                    this.pagination = {
                        path: res.data.path,
                        total: res.data.total,
                        current_page: res.data.current_page,
                        per_page: parseInt(res.data.per_page),
                        total_page: total_page,
                    };
                    this.isLoading = false;
                })
                .catch((err) => {
                    this.isLoading = false;
                });
        },

        /**
         * @description: tạo mới
         */
        onclickSubmitCreateEditItem() {
            this.isLoading = true;
            let formData = new FormData();
            formData.append('file', this.file_upload);
            const config = {
                headers: {
                    "content-type": "multipart/form-data"
                },
            };
            axios
                .post("/api/v1/ebook-api/create-sv-ebook", formData, config)
                .then((res) => {
                    this.isLoading = true;
                    alert(`Tạo mới thành công ${res.data.success}/${res.data.total}`);
                    if (res.data.error && res.data.error != "") {
                        alert(res.data.error);
                    }
                    this.getlistTheEBook();
                    this.$bvModal.hide("ebook-info-modal");
                })
                .catch((err) => {
                    this.isLoading = false;
                    alert(`Lỗi: ${err.message}`);
                });

        },


        /**
         * @description: chỉnh sửa
         */
        submitEditItem() {
            this.isLoading = true;
            if (confirm("Xác nhận thực hiện hành động?")) {
                let params = {
                    dataDetailEBook: this.selected
                };
                axios
                    .post("/api/v1/ebook-api/update-sv-ebook", params)
                    .then((res) => {
                        this.isLoading = false;
                        this.getlistTheEBook();
                        alert(res.message)
                        this.$bvModal.hide("edit-info-modal");
                    })
                    .catch((err) => {
                        this.isLoading = false;
                        alert(`Lỗi: ${err.message}`);
                    });
            }
        },

        onclickSubmitDeleteItem(item) {
            if (confirm(`Bạn có chắc chắn muốn xóa? ${item.student_code}`)) {
                this.deleteItem(item);
            }
        },

        /**
        * @description: Xóa thông tin ebook của sinh viên
        */
        deleteItem(item) {
            this.isLoading = true;
            axios
                .delete("/api/v1/ebook-api/delete-sv-ebook", { params: { id: item.id } })
                .then((res) => {
                    this.isLoading = false;
                    alert(res.message);
                    this.getlistTheEBook();
                })
                .catch((err) => {
                    this.isLoading = false;
                    alert(`Lỗi: ${err.message}`);
                });
        },

        /**
         * @description: loanding data
         */
        btnRefresh() {
            this.getlistTheEBook();
        },

        /**
         * @description: tìm kiếm theo mã môn
         */
        onClickSearch() {
            this.pagination.current_page = 1;
            this.getlistTheEBook();
        },

        /**
        * @description: thay đổi trang
        */
        onPaginateChange(page) {
            this.pagination.current_page = page;
            this.getlistTheEBook();
        },
    }
};
</script>

<style scoped>
.custum-style {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

::v-deep .btn:not(:disabled):not(.disabled) {
    height: 34px !important;
    border: 1px solid #ced4da;
}

.custom-space {
    max-width: 100px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

#list-items-ebook {
    font-size: 12px !important;
    text-align: center !important;
}

::v-deep .bootstrap-select:not([class*="col-"]):not([class*="form-control"]):not(.input-group-btn) {
    width: 100% !important;
}

.custom-input {
    height: 33px !important;
}
</style>
