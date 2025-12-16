<template>
<div class="row">
    <loading :active.sync="is_loading" :can-cancel="true" :is-full-page="full_page"></loading>
    <div class="col-sm-12 pb-4">
        <div class="card">
            <div class="card-body">
                <div class="col-sm-12 col-md-12 p-0">
                    <FilterLecture :searchData="searchData" :list_department_lesson="list_department_lesson" :list_teacher_lesson="list_teacher_lesson" :list_subject_code="list_subject_code" />
                    <div class="row mt-2">
                        <div class="col-sm-6 col-md-6 align-self-end">
                            <button type="submit" class="btn btn-primary btn-block" @click="onSearch()">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <span class="ml-1">Lọc dữ liệu</span>
                            </button>
                        </div>
                        <div class="col-sm-6 col-md-6 pr-0 align-self-end">
                            <button type="submit" class="btn btn-primary btn-block" @click="exportExcelLesson()">
                                <i class="fa-solid fa-download"></i>
                                <span class="ml-1">Tải xuống thống kê buổi học</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <div class="col-sm-12 col-md-12 p-0">
                    <table class="table table-striped table-hover" style="width:100%">
                        <thead>
                            <tr>
                                <th>Giảng viên</th>
                                <th>Mã môn</th>
                                <th>Tên lớp</th>
                                <th>
                                    <select v-model="searchData.subject_type" @change="onSearch()" style="border: none;outline: none;background: none;margin-left: -3px">
                                        <option :value="null" selected>Loại môn học</option>
                                        <option v-for="subject in list_subject_type_lesson" :key="subject.subject_type" :value="subject.subject_type">
                                            {{ subjectTypeMap[subject.subject_type.trim().toLowerCase()] || subject.subject_type }}
                                        </option>
                                    </select>
                                </th>
                                <th>
                                    <select v-model="searchData.type_lesson" @change="onSearch()" style="border: none;outline: none;background: none;margin-left: -3px; margin: 0 -2px; width: 107.5px;">
                                        <option :value="null" selected>Loại buổi học</option>
                                        <option v-for="type_lesson in list_type_lesson" :value="type_lesson.id">
                                            {{ type_lesson.session_type }}
                                        </option>
                                    </select>
                                </th>
                                <th>Ngày</th>
                                <th>Ca dạy</th>
                                <th>Số giờ dạy</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(lecture_lesson, index) in list_lecture_lesson" :key="index">
                                <td v-if="checkLengthArrayAttendance(lecture_lesson.attendance, lecture_lesson.session_type)">
                                    {{ lecture_lesson.leader_login }}
                                </td>
                                <td v-if="checkLengthArrayAttendance(lecture_lesson.attendance, lecture_lesson.session_type)">
                                    {{ lecture_lesson.subject_code }}
                                </td>
                                <td v-if="checkLengthArrayAttendance(lecture_lesson.attendance, lecture_lesson.session_type)">
                                    {{ lecture_lesson.group_name }}
                                </td>
                                <td
                                    v-if="checkLengthArrayAttendance(lecture_lesson.attendance, lecture_lesson.session_type) 
                                    && lecture_lesson.subject_type != null"
                                >
                                    {{ subjectTypeMap[lecture_lesson.subject_type.trim().toLowerCase()] || lecture_lesson.subject_type }}
                                </td>
                                <td v-if="checkLengthArrayAttendance(lecture_lesson.attendance, lecture_lesson.session_type)">
                                    {{ lecture_lesson.session_description }}
                                </td>
                                <td v-if="checkLengthArrayAttendance(lecture_lesson.attendance, lecture_lesson.session_type)">
                                    {{ lecture_lesson.day }}
                                </td>
                                <td v-if="checkLengthArrayAttendance(lecture_lesson.attendance, lecture_lesson.session_type)">
                                    {{ lecture_lesson.slot }}
                                </td>
                                <td v-if="checkLengthArrayAttendance(lecture_lesson.attendance, lecture_lesson.session_type)">
                                    0.75
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="w-100">
                    <pagination :total-pages="pagination.total_page" :total="pagination.total" :per-page="pagination.per_page" :current-page="pagination.current_page" @pagechanged="onPageChange" />
                </div>
            </div>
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
            list_subject_type_lesson: [],
            list_department_lesson: [],
            list_lecture_lesson: [],
            list_teacher_lesson: [],
            list_subject_code: [],
            list_type_lesson: [],
            subjectTypeMap: {
                'traditional': 'Học truyền thống',
                'integrated':  'Học tích hợp',
                'online':       'Học trực tuyến',
                'blended':      'Học kết hợp',
            },
            full_page: true,
            is_loading: false,
        }
    },
    created() {
        this.getListLectureLesson();
    },
    methods: {
        onSearch() {
            this.searchData.page = 1;
            this.getListLectureLesson();
        },
        getListLectureLesson() {
            this.is_loading = true;
            axios.get('/api/v1/getListLectureLesson', {
                params: this.searchData
            })
            .then((res) => {
                this.list_lecture_lesson = res.list_lecture_lesson.data;
                console.log(this.list_lecture_lesson);
                
                this.list_department_lesson = res.list_department_lesson;
                this.list_teacher_lesson = res.list_teacher_lesson;
                this.list_subject_type_lesson = res.list_subject_type_lesson;
                this.list_subject_code = res.list_subject_code;
                this.list_type_lesson = res.list_type_lesson;

                let url_from = new URL(res.list_lecture_lesson.first_page_url);
                let url_to = new URL(res.list_lecture_lesson.last_page_url);
                var total_page =
                    parseInt(url_to.searchParams.get("page")) -
                    parseInt(url_from.searchParams.get("page")) +
                    1;
                this.pagination = {
                    path: res.list_lecture_lesson.path,
                    total: res.list_lecture_lesson.total,
                    current_page: res.list_lecture_lesson.current_page,
                    per_page: parseInt(res.list_lecture_lesson.per_page),
                    total_page: total_page,
                };
                this.is_loading = false;
            })
            .catch((err) => {
                this.is_loading = false;
            });
        },
        exportExcelLesson() {
            var href = "/api/v1/getListLectureLesson?";
            for (const [key, value] of Object.entries(this.searchData)) {
                if (value != null) {
                    href += `${key}=${value}&`;
                }
            }
            href += `exportExcel=exportExcel&`;
            window.open(href, "_blank");
        },
        checkLengthArrayAttendance(attendance, session_type) {
            if ((attendance.length >= 1 && session_type != 21) || (session_type == 21)) {
                return true;
            }
            return false;
        },
        onPageChange(page) {
            this.searchData.page = page;
            this.getListLectureLesson();
            this.pagination.pagination = page;
        },
    }
}
</script>
