<template>
    <div class="page-subject-exemptions">
        <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="true" />

        <div class="page-subject-exemptions__handle">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-3">
                            <label for="input-search">Mã sinh viên</label>
                            <input
                                type="text"
                                id="input-search"
                                class="form-control"
                                v-model="isFilter.student_code"
                            />
                        </div>
                        <div class="col-3">
                            <label for="input-term">Học kỳ</label>
                            <select
                                id="input-term"
                                class="form-control"
                                v-model="isFilter.term"
                            >
                                <option :value="null"> ---- Tất cả ---- </option>
                                <option
                                    v-for="term in terms"
                                    :key="term.id"
                                    :value="term.id"
                                >
                                    {{ term.term_name }}
                                </option>
                            </select>
                        </div>

                        <div class="col-3">
                            <button
                                class="w-100 btn btn-primary btn-control"
                                @click="onClickSearch()"
                            >
                                Tìm kiếm
                            </button>
                        </div>

                        <div class="col-3">
                            <button
                                class="btn btn-success btn-control"
                                @click="onClickUpdateExemption()"
                            >
                                Cập nhật miễn giảm
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-subject-exemptions__content mt-2">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr class="table-primary">
                                <th>#</th>
                                <th>Mã sinh viên</th>
                                <th>Mã môn cũ</th>
                                <th>Mã chuyển đổi cũ</th>
                                <th>Loại</th>
                                <th>Kỳ</th>
                                <th>Người tạo</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>

                        <tbody>
                            <template v-if="items.length > 0">
                                <tr
                                    v-for="(item, idx) in items"
                                    :key="idx"
                                >
                                    <td>{{ item.id }}</td>
                                    <td>{{ item.student_login }}</td>
                                    <td>{{ item.subject_code }}</td>
                                    <td>{{ item.skill_code }}</td>
                                    <td>{{ convertTypeSubjectExemption(item.type) }}</td>
                                    <td>{{ item.term_name }}</td>
                                    <td>{{ item.created_by }}</td>
                                    <td>
                                        <button
                                            class="btn btn-danger"
                                            @click="onClickDeleteExemption(item)"
                                        >
                                            <i class="fa-solid fa-trash-can ml-2"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>

                            <template v-else>
                                <tr>
                                    <td colspan="8" class="text-center">
                                        Không có dữ liệu
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div
            v-if="pagination.total >= 20"
            class="page-subject-exemptions__pagination mt-2"
        >
            <div class="row">
                <div class="col">
                    <b-form-select
                        id="customPerPage"
                        v-model="pagination.per_page"
                        class="custom-pagination"
                        :options="optionsPerPage"
                        @input="getPerPage"
                    />
                </div>
            </div>

            <div class="row mt-2">
                <div class="col">
                    <pagination
                        :total-pages="pagination.total_page"
                        :total="pagination.total"
                        :per-page="pagination.per_page"
                        :current-page="pagination.current_page"
                        @pagechanged="getCurrentPage"
                    />
                </div>
            </div>
        </div>

        <b-modal
            v-model="modalCheckListExemption.show"
            no-close-on-esc
            no-close-on-backdrop
            hide-header-close
            title="Check miễn giảm môn học"
            scrollable
            ok-title="Check"
            cancel-title="Hủy"
            @cancel="handleCancelModalCheckExemption"
            @ok="handleSubmitModalCheckExemption"
        >
            <template #default>
                <div class="form-item">
                    <label for="input-student-code">Mã sinh viên</label>
                    <textarea
                        id="input-student-code"
                        class="form-control"
                        v-model="modalCheckListExemption.isForm.check_list"
                        rows="10"
                    />
                </div>
            </template>
        </b-modal>

        <b-modal
            v-model="modalImportExemption.show"
            no-close-on-esc
            no-close-on-backdrop
            hide-header-close
            title="Import miễn giảm tập trung"
            scrollable
            ok-title="Import"
            cancel-title="Hủy"
            @cancel="handleCancelModalImportExemption"
            @ok="handleSubmitModalImportExemption"
        >
            <label
                for="import-exemption"
                class="label-import"
            >
                Lựa chọn excel file...
            </label>
            <input
                id="import-exemption"
                type="file"
                @input="handleInputFileImportExemption"
                accept=".xlsx, .xls"
            />
            {{ getFileName(modalImportExemption.isForm.file) }}
        </b-modal>

        <b-modal
            v-model="modalUpdateExemption.show"
            no-close-on-esc
            no-close-on-backdrop
            hide-header-close
            title="Cập nhật miễn giảm tập trung"
            scrollable
            ok-title="Cập nhật"
            cancel-title="Hủy"
            @cancel="handleCancelModalUpdateExemption"
            @ok="handleSubmitModalUpdateExemption"
            size="lg"
        >
            <label
                for="update-exemption"
                class="label-import"
            >
                Chọn file...
            </label>
            <div>
                <a href="/example/import/ImportMG.xlsx" target="_blank"> 
                    <i class="fas fa-download"></i>
                    Tải xuống file mẫu
                </a>
            </div>
            <input
                id="update-exemption"
                type="file"
                @input="handleInputFileUpdateExemption"
            />
            {{ getFileName(modalUpdateExemption.isForm.file) }}

            <div class="zone-alter mt-2">
                <p>Tạo một file Excel có cấu trúc như sau:</p>
                <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th>student_code</th>
                        <th>subject_code</th>
                        <th>note</th>
                        <th>term_name</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>2025301787</td>
                        <td>COM102</td>
                        <td>QĐ 01/2013</td>
                        <td>Summer 2013</td>
                      </tr>
                    </tbody>
                </table>

                <b>Lưu ý:</b>
                <ul>
                    <li>
                        <b>student_code</b>: Vui lòng chuyển định dạng cột sang text.
                    </li>
                    <li>
                        <b>term_name</b>: Tên học kì.
                    </li>
                </ul>
            </div>
        </b-modal>
    </div>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";

import multiselect from "vue-multiselect";

import pagination from "../paginate/index.vue";

export default {
    name: 'SubjectExemptionsList',
    components: {
        Loading,
        multiselect,
        pagination
    },
    data() {
        return {
            isLoading: false,
            isFilter: {
                student_code: '',
                term: null,
            },
            items: [],
            terms: [],
            isAdmin : false,
            pagination: {
                total: 40,
                current_page: 1,
                per_page: 20,
                total_page: 2,
            },
            optionsPerPage: [
                { value: 10, text: "10" },
                { value: 20, text: "20" },
                { value: 50, text: "50" },
                { value: 100, text: "100" },
                { value: 250, text: "250" },
                { value: 500, text: "500" },
            ],
            modalCheckListExemption: {
                show: false,
                isForm: {
                    check_list: '',
                }
            },
            modalImportExemption: {
                show: false,
                isForm: {
                    file: null,
                }
            },
            modalUpdateExemption: {
                show: false,
                isForm: {
                    file: null
                }
            }
        }
    },
    created () {
        this.initData();
    },
    methods: {
        async initData() {
            await this.handleGetListExemption(1, 20);
            await this.getTerms();
        },
        async getTerms() {
            try {
                const res = await axios.get('/api/v1/terms');
                this.terms = res.data;
            } catch (error) {
                console.log(error);
            }
        },
        async handleGetListExemption(page, select_per_page) {
            this.isLoading = true;

            const params = {
                page: page,
                per_page: select_per_page,
            };

            if (this.isFilter.student_code) {
                params.student_code = this.isFilter.student_code;
            }

            if (this.isFilter.term) {
                params.term = this.isFilter.term;
            }

            await axios.get('/api/v1/subject-exempted/list', { params })
                .then(res => {
                    this.isLoading = false;
                    this.items = res.list.data;
                    this.pagination.current_page =  res.list.current_page;
                    this.pagination.per_page = parseInt( res.list.per_page);
                    this.pagination.total =  res.list.total;
                    this.pagination.total_page =  res.list.last_page;
                })
                .catch(error => {
                    this.isLoading = false;
                    console.log(error);
                })

        },

        convertTypeSubjectExemption(type) {
            if (!type) {
                return '';
            }

            const LIB = {
                1: 'Thay thế',
                2: 'Miễn giảm',
            }

            return LIB[type];
        },

        async getPerPage(value) {
            if (value) {
                this.pagination.per_page = value;

                this.isLoading = true;

                await this.handleGetListExemption(1, value);

                this.isLoading = false;
            }
        },

        async getCurrentPage(value) {
            if (value) {
                this.pagination.current_page = value;

                this.isLoading = true;

                await this.handleGetListExemption(value, this.pagination.per_page);

                this.isLoading = false;
            }
        },

        onClickCheckExemption() {
            this.modalCheckListExemption.show = true;
            console.log('onClickCheckExemption');
        },
        handleResetModalListExemption() {
            this.modalCheckListExemption = {
                show: false,

                isForm: {
                    check_list: '',
                }
            }
        },
        onClickImportExemption() {
            this.modalImportExemption.show = true;
            console.log('onClickImportExemption');
        },
        handleResetModalImportExemption() {
            this.modalImportExemption = {
                show: false,

                isForm: {
                    file: null,
                }
            }
        },
        onClickUpdateExemption() {
            this.modalUpdateExemption.show = true;
            console.log('onClickUpdateExemption');
        },
        handleResetModalUpdateExemption() {
            this.modalUpdateExemption = {
                show: false,

                isForm: {
                    file: null,
                }
            }
        },
        async onClickSearch() {
            this.isLoading = true;
            this.pagination.current_page = 1;
            await this.handleGetListExemption(this.pagination.current_page, this.pagination.per_page);

            this.isLoading = false;
        },
        calNo(index) {
            return ((this.pagination.current_page - 1) * this.pagination.per_page) + (index + 1);
        },

        async onClickDeleteExemption(item) {
            try {
                this.isLoading = true;
                await axios.delete("/api/v1/subject-exempted/delete", {
                    data : {
                        id: item.id,
                    }
                })
                .then((res)=>{
                    this.handleGetListExemption(this.pagination.current_page, this.pagination.per_page);
                    alert(res.message);
                    this.isLoading = false;
                })
                .catch((res)=>{
                    this.isLoading = false;
                });
            } catch (error) {
                this.isLoading = false;
            }
        },

        getFileName(file) {
            if (file) {
                return file.name;
            } else {
                return '';
            }
        },

        handleCancelModalCheckExemption() {
            this.handleResetModalListExemption();
            console.log('handleCancelModalAddSubject');
        },
        handleSubmitModalCheckExemption() {
            this.handleResetModalListExemption();
            console.log('handleSubmitModalAddSubject');
        },

        handleInputFileImportExemption() {
            const file = document.getElementById('import-exemption').files;

            if (file.length > 0) {
                this.modalImportExemption.isForm.file = file[0];
            }
        },
        handleCancelModalImportExemption() {
            this.handleResetModalImportExemption();
        },
        handleSubmitModalImportExemption() {
            this.isLoading = true;

            setTimeout(() => {
                this.isLoading = false;
                this.handleResetModalImportExemption();
            }, 5000);
        },

        handleInputFileUpdateExemption() {
            const file = document.getElementById('update-exemption').files;

            if (file.length > 0) {
                this.modalUpdateExemption.isForm.file = file[0];
            }
        },
        handleCancelModalUpdateExemption() {
            this.handleResetModalUpdateExemption();
        },

        async handleSubmitModalUpdateExemption() {
            try {
                this.isLoading = true;
                const FILE = this.modalUpdateExemption.isForm.file;

                const URL = '/api/v1/subject-exempted/import';
                const BODY = new FormData();
                BODY.append('file', FILE);

                const { status, message, validate } = await axios.post(URL, BODY);

                this.handleResetModalUpdateExemption();

                if (status === 200) {
                    this.isLoading = false;

                    if (Array.isArray(validate)) {
                        if (validate.length === 0) {
                            this.$bvToast.toast(`Import miễn giảm môn học thành công`, {
                                title: "Thành công",
                                autoHideDelay: 5000,
                                appendToast: true,
                                variant: "success",
                            });
                        } else {
                            const msg = validate.join(', ');

                            this.$bvToast.toast(msg, {
                                title: "Thành công",
                                appendToast: true,
                                variant: "success",
                                noAutoHide: true,
                            });
                        }
                    } else {
                        this.$bvToast.toast(message, {
                            title: "Thành công",
                            autoHideDelay: 5000,
                            appendToast: true,
                            variant: "success",
                        });
                    }
                } else {
                    this.isLoading = false;

                    this.$bvToast.toast(message, {
                        title: "Cảnh báo",
                        autoHideDelay: 5000,
                        appendToast: true,
                        variant: "warning",
                    });
                }
            } catch (error) {
                this.handleResetModalUpdateExemption();
                this.isLoading = false;

                this.$bvToast.toast(`Import miễn giảm môn học thất bại`, {
                    title: "Cảnh báo",
                    autoHideDelay: 5000,
                    appendToast: true,
                    variant: "warning",
                });
            }
        },
    },
}
</script>

<style lang="scss" scoped>

.card {
    .card-body {
        padding: 1.25rem !important;
    }
}

.btn-control {
    width: 100%;
    margin-top: 25px;
}

.custom-pagination {
    width: 100px;
    border-radius: 45px
}

.table {
    margin-bottom: 0;
}

.form-item {
    margin-bottom: 10px;
}

#import-exemption,
#update-exemption {
    display: none;
}

.label-import {
    padding: 5px 10px;
    background-color: #28a745;
    color: #FFF;
    border-radius: 5px;
    cursor: pointer;
}

.zone-alter {
    border: 1px dashed #28a745;
    padding: 5px;
}

table {
    tr {
        th, td {
            text-align: center;
            vertical-align: middle;
        }
    }
}
</style>
