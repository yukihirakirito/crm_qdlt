<template>
<div class="row">
    <loading :active.sync="is_loading" :can-cancel="true" :is-full-page="full_page"></loading>
    <div class="col-sm-12 pb-4">
        <div class="card">
            <div class="card-body">
                <div class="col-sm-12 col-md-12 p-0">
                    <FilterLecture :searchData="searchData" :list_department_lesson="list_department_lesson" :list_teacher_lesson="list_teacher_lesson" :list_subject_code="list_subject_code" />
                    <div class="row mt-2">
                        <div class="col-sm-6 col-md-6">
                            <button type="submit" class="btn btn-primary btn-block" @click="getListLectureTeacher()">Lọc dữ liệu</button>
                        </div>
                        <div class="col-sm-6 col-md-6 pr-0">
                            <button type="submit" class="btn btn-primary btn-block" @click="exportExcelLesson()">Xuất file thống kê giờ giảng</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="col-sm-12 col-md-12 p-0">
            <table class="table table-bordered table-lecture-teacher" style="width:100%">
                <thead>
                    <tr>
                        <th colspan="2" rowspan="2" style="vertical-align: middle;">Giảng viên</th>
                        <th colspan="2" style="vertical-align: middle;">Số ca đã dạy</th>
                        <th colspan="2" rowspan="2" style="vertical-align: middle;">Tổng số ca đã dạy</th>
                        <th colspan="2" rowspan="2" style="vertical-align: middle;">Tổng số giờ dạy 
                            <p>
                                <a @click.prevent="filterTotalTime(0)" href="">Tất cả</a> | <a @click.prevent="filterTotalTime(1)" href="">Lớn hơn 0</a>
                            </p>
                        </th>
                        <th colspan="2" rowspan="2" style="vertical-align: middle;">Tổng số ca coi thi</th>
                        <th colspan="2" rowspan="2" style="vertical-align: middle;">Tổng số giờ coi thi</th>
                    </tr>
                    <tr>
                        <th colspan="1">Offline</th>
                        <th colspan="1">Online</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="lecture_teacher in list_lecture_teacher" :key="lecture_teacher.id">
                        <td colspan="2">{{ lecture_teacher.user_login }}</td>
                        <td colspan="1">{{ offline[lecture_teacher.user_login] }}</td>
                        <td colspan="1">{{ online[lecture_teacher.user_login] }}</td>
                        <td colspan="2">{{ total_slot_lecture_teacher[lecture_teacher.user_login] }}</td>
                        <td colspan="2">{{ total_time_lecture_teacher[lecture_teacher.user_login] }}</td>
                        <td colspan="2">{{ lecture_teacher.total_slot_exam }}</td>
                        <td colspan="2">{{ lecture_teacher.total_time_exam }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="w-100">
            <pagination :total-pages="pagination.total_page" :total="pagination.total" :per-page="pagination.per_page" :current-page="pagination.current_page" @pagechanged="onPageChange" />
        </div>
    </div>
</div>
</template>

<script>
import Pagination from "../paginate/index.vue";
import Loading from "vue-loading-overlay";
import FilterLecture from './Filter_lecture.vue';
import "vue-loading-overlay/dist/vue-loading.css";

export default {
    components: {
        Pagination: Pagination,
        FilterLecture,
        Loading,
    },
    data() {
        return {
            searchData: {
                filter_total_time: 0,
                start_date: null,
                end_date: null,
                subject_type: null,
                subject_code: null,
                type_lesson: null,
                department: null,
                teacher: null,
                page: 1,
            },
            pagination: {
                path: "",
                total: 0,
                current_page: 0,
                per_page: 0,
                total_page: 0,
            },
            total_slot_lecture_teacher: [],
            total_time_lecture_teacher: [],
            list_subject_code: [],
            list_lecture_teacher: [],
            list_department_lesson: [],
            list_teacher_lesson: [],
            online: [],
            offline: [],
            list_Null: [],
            full_page: true,
            is_loading: false,
        }
    },
    created() {
        this.getListLectureTeacher();
    },
    methods: {
        getListLectureTeacher() {
            this.is_loading = true;
            axios.get('/api/v1/getListLectureTeacher', {
                params: this.searchData
            })
            .then((res) => {
                if (!res.list_lecture_teacher.data) {
                    this.list_lecture_teacher = res.list_lecture_teacher;
                    this.pagination = {
                        path: "",
                        total: 0,
                        current_page: 0,
                        per_page: 0,
                        total_page: 0,
                    };
                } else {
                    this.list_lecture_teacher = res.list_lecture_teacher.data;
                    let url_from = new URL(res.list_lecture_teacher.first_page_url);
                    let url_to = new URL(res.list_lecture_teacher.last_page_url);
                    var total_page =
                        parseInt(url_to.searchParams.get("page")) -
                        parseInt(url_from.searchParams.get("page")) +
                        1;
                    this.pagination = {
                        path: res.list_lecture_teacher.path,
                        total: res.list_lecture_teacher.total,
                        current_page: res.list_lecture_teacher.current_page,
                        per_page: parseInt(res.list_lecture_teacher.per_page),
                        total_page: total_page,
                    };
                }

                this.total_slot_lecture_teacher = res.total_slot_lecture_teacher;
                this.total_time_lecture_teacher = res.total_time_lecture_teacher;
                this.list_department_lesson = res.list_department_lesson;
                this.list_teacher_lesson = res.list_teacher_lesson;
                this.list_subject_code = res.list_subject_code;
                this.offline = res.offline;
                this.online = res.online;
                this.list_Null = res.list_Null;
                this.is_loading = false;
            })
            .catch((err) => {
                this.is_loading = false;
            });
        },
        filterTotalTime(val) {
            this.searchData.filter_total_time = val;
            this.getListLectureTeacher();
        },
        exportExcelLesson() {
            var href = "/api/v1/getListLectureTeacher?";
            for (const [key, value] of Object.entries(this.searchData)) {
                if (value != null) {
                    href += `${key}=${value}&`;
                }
            }
            href += `exportExcel=exportExcel&`;
            window.open(href, "_blank");
        },
        onPageChange(page) {
            this.searchData.page = page;
            this.getListLectureTeacher();
            this.pagination.pagination = page;
        },
    }
}
</script>

<style>
.table-lecture-teacher th {
    vertical-align: middle !important;
    text-align: center;
}
.table-lecture-teacher td {
    vertical-align: middle !important;
    text-align: center;
}
</style>
