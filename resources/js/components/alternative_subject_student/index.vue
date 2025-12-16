<template>
    <div class="page-alternative-subject-student">
        <loading :active.sync="isLoading" :can-cancel="true" :is-full-page="true" />

        <div class="page-alternative-subject-student__filter">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12 col-lg-3">
                            <label for="stu-code">Mã sinh viên</label>
                            <input type="email" class="form-control" id="stu-code" v-model="isFilter.student_code">
                        </div>
                        <div class="col-sm-12 col-lg-3">
                            <label for="stu-code">Mã môn gốc</label>
                            <input type="email" class="form-control" id="stu-code" v-model="isFilter.original_subject">
                        </div>
                        <div class="col-sm-12 col-lg-3">
                            <label for="stu-code">Mã môn thay thế</label>
                            <input type="email" class="form-control" id="stu-code" v-model="isFilter.alternative_subject">
                        </div>
                        <div class="col-sm-12 col-lg-3">
                            <label for="select-majors">
                                Ngành học
                            </label>
                            <select
                                v-model="isFilter.curriculum_id"
                                name="select-majors"
                                id="select-majors"
                                class="form-control"
                            >
                                <option :value="null">Chọn ngành</option>
                                <option
                                    v-for="brand in isFilter.listBranch"
                                    :value="brand.id"
                                    :key="brand.id"
                                >
                                    {{ brand.name }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-lg-3">
                            <button
                                class="btn btn-primary btn-control w-100"
                                @click="handleSearch()"
                            >
                                Tìm kiếm
                            </button>
                        </div>
                        <div class="col-sm-12 col-lg-3">
                            <button
                                class="btn btn-success btn-control w-100"
                                @click="onClickBtnUpdateSubject()"
                            >
                                Cập nhật môn trực tiếp
                            </button>
                        </div>
    
                        <div class="col-sm-12 col-lg-3">
                            <button
                                class="btn btn-success btn-control w-100"
                                @click="onClickBtnUpdateSubjectFile()"
                            >
                                Cập nhật môn theo file
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-alternative-subject-student__table mt-2">
            <div class="card w-100">
                <div class="card-body">
                    <div class="zone-table">
                        <table class="table table-alternative-subject-student">
                            <thead>
                                <tr class="table-primary">
                                    <th>Mã sinh viên</th>
                                    <th>Họ và tên</th>
                                    <th>Khoá</th>
                                    <th>Số môn</th>
                                    <th>Môn cũ</th>
                                    <th>Môn mới</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>

                            <tbody>
                                <template v-if="items.length">
                                    <template
                                        v-for="item in items"
                                    >
                                        <tr
                                            v-for="(subject, idxSubject) in item.change_subject_student"
                                            :key="`student-${item.user_code}-row-${idxSubject + 1}`"
                                        >
                                            <td v-if="idxSubject === 0" :rowspan="item.change_subject_student.length">
                                                {{ item.user_code }}
                                            </td>

                                            <td v-if="idxSubject === 0" :rowspan="item.change_subject_student.length">
                                                {{ item.user_surname }} {{ item.user_middlename }} {{ item.user_givenname }}
                                            </td>

                                            <td v-if="idxSubject === 0" :rowspan="item.change_subject_student.length">
                                                {{ item.name }}
                                            </td>

                                            <td v-if="idxSubject === 0" :rowspan="item.change_subject_student.length">
                                                {{ item.change_subject_student.length }}
                                            </td>

                                            <td :rowspan="1">{{ subject.old_subject }}</td>

                                            <td :rowspan="1">{{ subject.new_subject }}</td>
                                            <td>
                                                <button
                                                    class="btn btn-danger w-100"
                                                    @click="onClickDeleteExemption(subject)"
                                                >
                                                    Xóa
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </template>

                                <template v-else>
                                    <tr>
                                        <td colspan="6" class="text-center">Không có dữ liệu</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="age-alternative-subject-student__pagination mt-2">
            <b-row>
                <b-col>
                    <b-form-group label="Số lượng hiển thị" label-for="customPerPage">
                        <b-form-select
                            id="customPerPage"
                            v-model="pagination.per_page"
                            style="width: 100px; border-radius: 45px"
                            :options="optionsPerPage"
                            @input="getPerPage"
                        />
                    </b-form-group>
                </b-col>
            </b-row>

            <b-row>
                <b-col>
                    <pagination
                        :total-pages="pagination.total_page"
                        :total="pagination.total"
                        :per-page="Number(pagination.per_page)"
                        :current-page="pagination.current_page"
                        @pagechanged="getCurrentPage"
                    />
                </b-col>
            </b-row>
        </div>

        <b-modal
            v-model="modalUpdateSubject.show"
            title="Cập nhật môn trực tiếp"
            hide-header-close
            cancel-title="Huỷ bỏ"
            ok-title="Cập nhật"
            @hidden="onClearModalUpdateSubject()"
            @ok="onClickSubmitUpdateSubject()"
        >
            <div class="item-form">
                <label for="input-student-code">
                    Mã sinh viên
                </label>
                <input
                    class="form-control"
                    type="text"
                    name="input-student-code"
                    id="input-student-code"
                    v-model="modalUpdateSubject.form.user_code"
                />
            </div>

            <div class="item-form mt-2">
                <label for="input-student-code">
                    Môn cũ
                </label>
                <input
                    class="form-control"
                    type="text"
                    name="input-old-subject"
                    id="input-old-subject"
                    v-model="modalUpdateSubject.form.old_subject"
                />
            </div>

            <div class="item-form mt-2">
                <label for="input-new-subject">
                    Môn thay thế
                </label>
                <input
                    class="form-control"
                    type="text"
                    name="input-new-subject"
                    id="input-new-subject"
                    v-model="modalUpdateSubject.form.new_subject"
                />
            </div>

            <div class="item-form mt-2">
                <label for="input-new-subject">
                    Số quyết định
                </label>
                <input
                    class="form-control"
                    type="text"
                    name="input-number-decide"
                    id="input-number-decide"
                    v-model="modalUpdateSubject.form.number_decide"
                />
            </div>
        </b-modal>

        <b-modal
            v-model="modalUpdateSubjectFile.show"
            title="Cập nhật môn theo file"
            hide-header-close
            cancel-title="Huỷ bỏ"
            ok-title="Cập nhật"
            @hidden="onClearModalUpdateSubjectFile()"
            @ok="onSubmitModalUpdateSubjectFile()"
        >
        <b-form-file
            v-model="modalUpdateSubjectFile.file"
            placeholder="Lựa chọn file..."
            drop-placeholder="Kéo thả file vào đây..."
            browse-text="Lựa chọn file"
            accept=".csv"
        ></b-form-file>
        <p>
            <a href="/example/import/template-cap-nhat-mon-thay-the.csv" target="_blank" class="text-primary">
                <i>Tải xuống template mẫu</i>
            </a>
        </p>
        </b-modal>
    </div>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";

import pagination from "../paginate/index.vue";

export default {
    name: "AlternativeSubjectStudent",
    components: {
        Loading,
        pagination
    },
    data() {
        return {
            isLoading: false,
            isFilter: {
                student_code: "",
                original_subject: "",
                alternative_subject: "",
                curriculum_id: null,
                listBranch: []
            },

            items: [],

            optionsPerPage: [
                { value: 10, text: "10" },
                { value: 20, text: "20" },
                { value: 50, text: "50" },
                { value: 100, text: "100" },
                { value: 250, text: "250" },
                { value: 500, text: "500" },
            ],

            pagination: {
                path: "",
                total: 0,
                current_page: 1,
                per_page: 20,
                total_page: 0,
            },

            modalUpdateSubject: {
                show: false,

                form: {
                    user_code: "",
                    old_subject: "",
                    new_subject: "",
                    number_decide: ""
                }
            },

            modalUpdateSubjectFile: {
                show: false,
                file: null,
            }
        }
    },
    created () {
        this.initData();
    },
    methods: {
        async initData() {
            await this.handleGetListBranch();
            await this.handleGetItems();
        },

        async handleGetListBranch() {
            try {
                this.isFilter.listBranch = [];

                const URL = "/api/v1/attendance-management/select-data";
                const { curriculum } = await axios.get(URL);

                this.isFilter.listBranch = curriculum;
            } catch (error) {
                this.isFilter.listBranch = [];

                this.setLoading(false);

                console.log(`Đã xảy ra lỗi trong quá trình lấy dữ liệu cho select Ngành học`);
            }
        },

        async handleGetItems() {
            this.setLoading(true);
            try {
                this.items = [];
                const URL = "/api/v1/change-subject-student/list-student";
                const PARAMS = {
                    page: this.pagination.current_page,
                    per_page: this.pagination.per_page
                }
                PARAMS.curriculum_id = this.isFilter.curriculum_id;
                PARAMS.student_code = this.isFilter.student_code;
                PARAMS.original_subject = this.isFilter.original_subject;
                PARAMS.alternative_subject = this.isFilter.alternative_subject;

                const { data, current_page, per_page, last_page, total, path } = await axios.get(URL, { params: PARAMS });

                this.items = data;
                this.pagination.path = path;
                this.pagination.total = total;
                this.pagination.current_page = current_page;
                this.pagination.per_page = per_page;
                this.pagination.total_page = last_page;
                this.setLoading(false);
            } catch (error) {
                this.items = [];
                this.setLoading(false);
            }
        },

        async handleSearch() {
            this.pagination.current_page = 1;
            await this.handleGetItems();
        },

        onClickBtnUpdateSubject() {
            this.modalUpdateSubject.show = true;
        },

        onClickBtnUpdateSubjectFile() {
            this.modalUpdateSubjectFile.show = true;
        },

        onClearModalUpdateSubject() {
            this.modalUpdateSubject = {
                ... this.modalUpdateSubject,
                form: {
                    user_code: "",
                    old_subject: "",
                    new_subject: "",
                    number_decide: ""
                }
            }
        },

        onClearModalUpdateSubjectFile() {
            this.modalUpdateSubjectFile = {
                ...this.modalUpdateSubjectFile,
                file: null,
            }
        },

        async onClickSubmitUpdateSubject() {
            try {
                this.setLoading(true);

                const BODY = this.modalUpdateSubject.form;
                const isValid = this.isValidUpdateSubject(BODY);

                if (isValid) {
                    const URL = "/api/v1/change-subject-student/add";

                    const { status_code, message } = await axios.post(URL, BODY);
                    await this.handleGetItems();

                    if (status_code === 200) {
                        this.$bvToast.toast(message, {
                            title: "Thành công",
                            autoHideDelay: 5000,
                            appendToast: true,
                            variant: "success",
                        });
                    } else {
                        this.$bvToast.toast(message, {
                            title: "Cảnh báo",
                            autoHideDelay: 5000,
                            appendToast: true,
                            variant: "warning",
                        });
                    }
                } else {
                    this.$bvToast.toast(`Thông tin cập nhật môn học trực tiếp phải nhập đầy đủ và môn cũ và môn thay thế phải khác nhau`, {
                        title: "Cảnh báo",
                        autoHideDelay: 5000,
                        appendToast: true,
                        variant: "warning",
                    });
                }

                this.setLoading(false);
            } catch (error) {
                this.setLoading(false);
                console.log(error);

                this.$bvToast.toast(`Cập nhật môn học trực tiếp thất bại`, {
                    title: "Cảnh báo",
                    autoHideDelay: 5000,
                    appendToast: true,
                    variant: "warning",
                });
            }
        },

        async onSubmitModalUpdateSubjectFile() {
            try {
                this.setLoading(true);

                const FILE = this.modalUpdateSubjectFile.file
                const isValid = this.isValidUpdateSubjectFile(FILE);

                if (isValid) {
                    const URL = "/api/v1/change-subject-student/import";
                    const BODY = new FormData();
                    BODY.append("file", FILE);

                    const { status_code, message } = await axios.post(URL, BODY);
                    await this.handleGetItems();

                    if (status_code === 200) {
                        this.$bvToast.toast(message, {
                            title: "Thành công",
                            autoHideDelay: 5000,
                            appendToast: true,
                            variant: "success",
                        });
                    } else {
                        this.$bvToast.toast(message, {
                            title: "Cảnh báo",
                            noAutoHide: true,
                            appendToast: true,
                            variant: "warning",
                        });
                    }
                } else {
                    this.$bvToast.toast(`Vui lòng lựa chọn file cập nhật với định dạng là CSV`, {
                        title: "Cảnh báo",
                        autoHideDelay: 5000,
                        appendToast: true,
                        variant: "warning",
                    });
                }

                this.setLoading(false);
            } catch (error) {
                this.setLoading(false);
                console.log(error);

                this.$bvToast.toast(`Cập nhật môn học trực tiếp thất bại`, {
                    title: "Cảnh báo",
                    autoHideDelay: 5000,
                    appendToast: true,
                    variant: "warning",
                });
            }
        },

        isValidUpdateSubject(form) {
            if (!form) {
                return false;
            }

            const { user_code, old_subject, new_subject, number_decide } = form;

            if (!user_code || !old_subject || !new_subject || !number_decide) {
                return false;
            }

            if (old_subject === new_subject) {
                return false;
            }

            return true;
        },

        isValidUpdateSubjectFile(file) {
            if (!file) {
                return false;
            }

            const { type } = file;
            const TYPE_ACCEPT = ["text/csv"];

            if (!TYPE_ACCEPT.includes(type)) {
                return false;
            }

            return true;
        },

        async getPerPage(value) {
            this.pagination.per_page = value;
            this.pagination.current_page = 1;
            this.setLoading(true);
            await this.handleGetItems();
            this.setLoading(false);
        },
        async getCurrentPage(value) {
            this.pagination.current_page = value;
            this.setLoading(true);
            await this.handleGetItems();
            this.setLoading(false);
        },

        setLoading(status) {
            if (status) {
                this.isLoading = true;

                return;
            }

            this.isLoading = false;
        },
        async onClickDeleteExemption(item) {
            try {
                this.setLoading(true);
                axios.delete("/api/v1/change-subject-student/delete", {
                    data : {
                        student_login : item.student_login,
                        new_subject : item.new_subject,
                        old_subject : item.old_subject
                    }
                })
                .then((res)=>{
                    alert(res.message);
                    if(res.status){
                        this.handleGetItems();
                    }
                    this.setLoading(false);
                })
            } catch (error) {
                this.setLoading(false);
            }
        },
    },

}
</script>

<style lang="scss" scoped>
.page-alternative-subject-student {
    .card {
        .card-body {
            padding: 1.25rem !important;
        }
    }

    &__filter {
        .btn-control {
            margin-top: 2rem;
        }
    }

    &__table {
        .table-alternative-subject-student {
            th, td {
                text-align: center;
                vertical-align: middle;
            }
        }
    }
}
</style>
