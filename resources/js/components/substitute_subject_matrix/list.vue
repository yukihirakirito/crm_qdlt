<template>
    <div class="page-substitute-subject-matrix w-100">
        <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="true" />

        <div class="row">
            <div class="col text-right">
                <button
                    class="btn btn-success"
                    @click="onClickAddNew()"
                >
                    Thêm môn mới
                </button>
            </div>
        </div>

        <div class="card crm-mt">
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr class="table-primary">
                            <td>STT</td>
                            <td>Tên môn</td>
                            <td>Danh sách môn thay thế</td>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="(matrix, idxMatrix) in items" :key="idxMatrix" :row-span="matrix.list_replace.length || 1">
                            <td>
                                {{ calNo(idxMatrix ) }}
                            </td>

                            <td>
                                <b>{{ matrix.old_subject_code }}</b>
                                <i>({{ matrix.old_subject_name }})</i>
                            </td>

                            <td class="td-replace">
                                <div
                                    v-for="(itemReplace, idxItemReplace) in matrix.list_replace"
                                    :key="idxItemReplace"
                                    class="item-replace"
                                >
                                    <i
                                        class="fas fa-trash icon-remove"
                                        @click="onClickRemove(itemReplace, idxMatrix)"
                                    />
                                    <b>{{ itemReplace.new_subject_code }}</b>
                                    <i>({{ itemReplace.new_subject_name }})</i>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-if="pagination.total >= 20" class="custom-per-page mt-3">
            <div class="row">
                <div class="col">
                    <b-form-group label="Số lượng hiển thị" label-for="customPerPage">
                        <b-form-select
                            id="customPerPage"
                            v-model="pagination.per_page"
                            class="custom-pagination"
                            :options="optionsPerPage"
                            @input="getPerPage"
                        />
                    </b-form-group>
                </div>
            </div>

            <div class="row">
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
            v-model="modalAddSubject.show"
            no-close-on-esc
            no-close-on-backdrop
            hide-header-close
            title="Môn thay thế"
            scrollable
            ok-title="Lưu"
            cancel-title="Hủy"
            size="xl"
            @cancel="handleCancelModalAddSubject"
            @ok="handleSubmitModalAddSubject"

        >
            <template #default>
                <div class="item-form">
                    <label for="select-subject">Môn</label>
                    <select
                        name="select-subject"
                        id="select-subject"
                        class="form-control"
                        v-model="modalAddSubject.isForm.old_subject_code"
                    >
                        <option :value="null">Lựa chọn môn</option>
                        <option
                            v-for="(subject, idxSubject) in listSubject"
                            :value="subject.subject_code"
                            :key="idxSubject"
                        >
                            {{ subject.subject_code }} - {{ subject.subject_name }}
                        </option>
                    </select>
                </div>

                <div class="item-form">
                    <label for="">Môn thay thế</label>
                    <div class="zone-select-subject-replace">
                        <table class="table">
                            <thead>
                                <tr class="table-primary">
                                    <th class="th-subject">Tên môn</th>
                                    <th class="th-action">
                                        <button
                                            class="btn btn-success"
                                            @click="onClickAddSubjectReplace"
                                        >
                                            Thêm
                                        </button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(itemReplace, idxItemReplace) in modalAddSubject.isForm.new_subjects_code_list"
                                    :key="idxItemReplace"
                                >
                                    <td>
                                        <select
                                            name="select-subject-replace"
                                            id="select-subject-replace"
                                            class="form-control"
                                            v-model="modalAddSubject.isForm.new_subjects_code_list[idxItemReplace]"
                                        >
                                            <option :value="null">Lựa chọn môn</option>
                                            <option
                                                v-for="(subject, idxSubject) in listSubject"
                                                :value="subject.subject_code"
                                                :key="idxSubject"
                                            >
                                                {{ subject.subject_code }} - {{ subject.subject_name }}
                                            </option>
                                        </select>
                                    </td>
                                    <td>
                                        <button
                                            class="btn btn-danger btn-remove-subject-replace"
                                            @click="onClickRemoveSubjectReplace(idxItemReplace)"
                                        >
                                            Xoá
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>
        </b-modal>
    </div>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";

import pagination from "../paginate/index.vue";

export default {
    name: 'SubstituteSubjectMatrixList',
    components: {
        Loading,
        pagination
    },
    data() {
        return {
            isLoading: false,

            items: [],

            pagination: {
                total: 0,
                current_page: 1,
                per_page: 20,
                total_page: 0,
            },
            optionsPerPage: [
                { value: 10, text: "10" },
                { value: 20, text: "20" },
                { value: 50, text: "50" },
                { value: 100, text: "100" },
                { value: 250, text: "250" },
                { value: 500, text: "500" },
            ],

            listSubject: [],

            modalAddSubject: {
                show: false,

                isForm: {
                    old_subject_code: null,
                    new_subjects_code_list: []
                }
            },
        }
    },
    created () {
        this.initData();
    },
    methods: {
        async initData() {
            this.isLoading = true;

            await this.handleGetListSubject();
            await this.handleGetListMatrix(1, 20);

            this.isLoading = false;
        },
        async handleGetListSubject() {
            try {
                const URL = '/admin/data/subject/getCourseAjax?unlimit=1';

                const data = await axios.get(URL);

                this.listSubject = data;
            } catch (error) {
                this.listSubject = [];
                console.log(error);
            }
        },
        async handleGetListMatrix(page, select_per_page) {
            try {
                const URL = `/api/v1/subject-replace/list?page=${page}&per_page=${select_per_page}`;

                const { data, current_page, per_page, total, last_page } = await axios.get(URL);

                this.items = data;

                this.pagination.current_page = current_page;
                this.pagination.per_page = parseInt(per_page);
                this.pagination.total = total;
                this.pagination.total_page = last_page;
            } catch (error) {
                this.items = [];
                console.log(error);
            }
        },
        async getPerPage(value) {
            if (value !== this.pagination.perPage) {
                this.pagination.perPage = value;

                this.isLoading = true;

                await  this.handleGetListMatrix(1, value);

                this.isLoading = false;
            }
        },

        async getCurrentPage(value) {
            if (value !== this.pagination.currentPage) {
                this.pagination.currentPage = value;

                this.isLoading = true;

                await this.handleGetListMatrix(value, this.pagination.per_page);

                this.isLoading = false;
            }
        },

        async onClickRemove(itemReplace, idx) {
            if (idx >= 0) {
                const old_subject_code = this.items[idx].old_subject_code;
                await this.handleSubjectReplace(itemReplace.new_subject_code, old_subject_code);
            }
        },

        async handleSubjectReplace(new_subject_code, old_subject_code) {
            try {
                this.isLoading = true;

                if (new_subject_code && old_subject_code) {
                    const URL = `/api/v1/subject-replace/delete`;

                    const BODY = {
                        new_subject_code,
                        old_subject_code,
                    };

                    await axios.delete(URL, { data: BODY });
                    await this.handleGetListSubject();
                    await this.handleGetListMatrix(this.pagination.current_page, this.pagination.per_page);

                    this.$bvToast.toast('Xoá môn thay thế thành công', {
                        title: 'Thông báo',
                        variant: 'success',
                    })
                }

                this.isLoading = false;
            } catch (error) {
                this.isLoading = false;
                this.$bvToast.toast('Xoá môn thay thế thất bại', {
                    title: 'Thông báo',
                    variant: 'danger',
                })
                console.log(error);
            }
        },

        calNo(index) {
            return ((this.pagination.current_page - 1) * this.pagination.per_page) + (index + 1);
        },

        onClickAddNew() {
            this.modalAddSubject.show = true;
        },

        handleCancelModalAddSubject() {
            this.modalAddSubject = {
                show: false,

                isForm: {
                    old_subject_code: null,
                    new_subjects_code_list: []
                }
            }
        },

        async handleSubmitModalAddSubject() {
            try {
                this.isLoading = true;

                const URL = '/api/v1/subject-replace/add';
                const BODY = {
                    old_subject_code: this.modalAddSubject.isForm.old_subject_code,
                    new_subjects_code_list: this.handleValidateList(this.modalAddSubject.isForm.new_subjects_code_list)
                }

                const { status, message } = await axios.post(URL, BODY);

                await this.handleGetListSubject();
                await this.handleGetListMatrix(this.pagination.current_page, this.pagination.per_page);

                if (status === 'success') {
                    this.$bvToast.toast('Thêm môn thay thế thành công', {
                        title: 'Thông báo',
                        variant: 'success',
                    })
                } else {
                    this.$bvToast.toast(message || 'Có lỗi xảy ra', {
                        title: 'Thông báo',
                        variant: 'danger',
                    })
                }

                this.handleCancelModalAddSubject();
                this.isLoading = false;
            } catch (error){
                this.handleCancelModalAddSubject();
                this.isLoading = false;
            }
        },

        onClickAddSubjectReplace() {
            this.modalAddSubject.isForm.new_subjects_code_list.push(null);
        },
        onClickRemoveSubjectReplace(idx) {
            if (idx >= 0) {
                this.modalAddSubject.isForm.new_subjects_code_list.splice(idx, 1);
            }
        },
        handleValidateList(list = []) {
            const len = list.length;

            let idx = 0;

            const result = [];

            while (idx < len) {
                const item = list[idx];

                if (item) {
                    result.push(item);
                }

                idx++;
            }

            return [...new Set(result)];
        }
    },
}
</script>

<style lang="scss" scoped>
.card {
    .card-body {
        padding: 1.25rem !important;
    }
}

.crm-mt {
    margin-top: 10px;
}

.crm-mb {
    margin-bottom: 10px;
}

.item-form {
    margin-bottom: 10px;
}

.zone-select-subject-replace {
    .th-action {
        width: 50px;
    }

    td {
        padding-top: 5px;
        padding-bottom: 5px;
    }

    th, td {
        vertical-align: middle;
        text-align: center;

        button {
            width: 100%;
        }
    }
}

.page-substitute-subject-matrix {
    table {
        th {
            font-weight: bold;
        }

        th, td {
            text-align: center;
            vertical-align: middle;
        }

        margin-bottom: 0;

        td {
            .item-replace {
                margin: 5px;
                border: 1px solid #ccc;

                padding: 5px;

                text-align: left;

                .icon-remove {
                    cursor: pointer;
                    color: red;
                    margin-right: 5px;
                }
            }
        }
    }

    .custom-pagination {
        width: 100px;
        border-radius: 45px
    }
}
</style>
