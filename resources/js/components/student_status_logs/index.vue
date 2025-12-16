<template>
<div class="row">
    <loading :active.sync="is_loading" :can-cancel="true" :is-full-page="full_page"></loading>
    <div class="col-sm-12 pb-4">
        <div class="card">
            <div class="card-body">
                <div class="col-sm-12 col-md-12 p-0 d-flex mt-2">
                    <div class="col-sm-9 col-md-9 p-0">
                        <Filter-student-status-log :searchData="searchData" :list_study_status="list_study_status" :list_term="list_term"/>
                    </div>
                    <div class="col-sm-3 col-md-3 form-group mb-0 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-block ml-3" style="height: 38px;" @click="onFilterData()">Lọc dữ liệu</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="col-sm-12 col-md-12 p-0">
            <table class="table table-bordered table-striped table-hover table-student-status-logs" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>MSSV</th>
                        <th>Trạng thái cũ</th>
                        <th>Trạng thái mới</th>
                        <th>Ngày thay đổi</th>
                        <th>Kỳ thao tác</th>
                        <th>Người thao tác</th>
                        <th>Ghi chú</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(student, index) in list_student_status_logs" :key="index">
                        <td>{{ student.id }}</td>
                        <td>{{ student.user_login }}</td>
                        <td>{{ student.study_status_code_old }}</td>
                        <td>{{ student.study_status_code_new }}</td>
                        <td>{{ momentFormatDate(student.created_at) }}</td>
                        <td>{{ student.term.term_name }}</td>
                        <td>{{ student.update_by }}</td>
                        <td>{{ student.note }}</td>
                    </tr>
                </tbody>
            </table>
            <div class="w-100">
                <pagination :total-pages="pagination.total_page" :total="pagination.total" :per-page="pagination.per_page" :current-page="pagination.current_page" @pagechanged="onPageChange" />
            </div>
        </div>
    </div>
</div>
</template>

<script>
import Pagination from "../paginate/index.vue";
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import FilterStudentStatusLog from "./filter_student_status.vue";

export default {
    components: {
        Pagination: Pagination,
        FilterStudentStatusLog,
        Loading,
    },
    data() {
        return {
            searchData: {
                user_search: null,
                check_user: true,
                study_status: null,
                term_id: -1,
                page: 1,
            },
            pagination: {
                path: "",
                total: 0,
                current_page: 0,
                per_page: 0,
                total_page: 0,
                num_per_page: 8
            },
            list_student_status_logs: [],
            list_study_status: [],
            list_term: [],
            full_page: true,
            is_loading: false,
        }
    },
    created() {
        this.getListStudentStatusLogs();
    },
    methods: {
        getListStudentStatusLogs() {
            this.is_loading = true;
            axios.get('/api/v1/getListStudentStatusLogs', {
                    params: this.searchData
                })
                .then((res) => {
                    this.list_student_status_logs = res.list_student_status_logs.data;
                    this.list_study_status = res.list_study_status;
                    this.list_term = res.list_term;

                    let url_from = new URL(res.list_student_status_logs.first_page_url);
                    let url_to = new URL(res.list_student_status_logs.last_page_url);
                    var total_page =
                        parseInt(url_to.searchParams.get("page")) -
                        parseInt(url_from.searchParams.get("page")) +
                        1;
                    this.pagination = {
                        path: res.list_student_status_logs.path,
                        total: res.list_student_status_logs.total,
                        current_page: res.list_student_status_logs.current_page,
                        per_page: parseInt(res.list_student_status_logs.per_page),
                        total_page: total_page,
                    };
                    this.searchData.num_per_page = parseInt(res.list_student_status_logs.per_page);
                    this.is_loading = false;
                })
                .catch((err) => {
                    console.log(err);
                    this.is_loading = false;
                });
        },
        onFilterData() {
            this.searchData.page = 1;
            this.getListStudentStatusLogs();
        },
        momentFormatDate(date) {
            return moment(date).format('YYYY-MM-DD HH:mm:ss');
        },
        onPageChange(page) {
            this.searchData.page = page;
            this.getListStudentStatusLogs();
            this.pagination.current_page = page;
        },
    }
}
</script>
