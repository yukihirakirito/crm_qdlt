<template>
<div class="row">
    <loading :active.sync="is_loading" :can-cancel="true" :is-full-page="full_page"></loading>
    <div class="col-sm-12 pb-4">
        <div class="card">
            <div class="card-body">
                <div class="col-sm-12 col-md-12 p-0">
                    <FilterStudent :searchData="searchData" :list_student_filter="list_student_filter" :list_study_status="list_study_status" />
                    <div class="row mt-2">
                        <div class="col-sm-6 col-md-6">
                            <button type="submit" class="btn btn-success btn-block" @click="exportScanStudent()">Export excel</button>
                        </div>
                        <div class="col-sm-6 col-md-6">
                            <button type="submit" class="btn btn-primary btn-block" @click="getListScanStudent()">Lọc dữ liệu</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="col-sm-12 col-md-12 all-table-scan-student p-0">
            <table class="table table-bordered table-scan-student" style="width:100%">
                <thead>
                    <tr>
                        <th rowspan="2" style="text-align: left;">MSSV / {{ count_List_correct_status_student }}</th>
                        <th rowspan="2">Trạng thái hiện tại</th>
                        <th colspan="2">Đơn học lại trong kỳ / đơn thi lại trong kỳ <br><span style="color: #007bff;">chưa xếp được lớp</span></th>
                        <th colspan="2">Lượt học lại trong kỳ / Lượt thi lại trong kỳ <br><span style="color: #007bff;">có trong kỳ</span></th>
                        <th rowspan="2">Trạng thái cần chuyển về</th>
                    </tr>
                    <tr>
                        <th colspan="1">Đơn học lại</th>
                        <th colspan="1">Đơn thi lại</th>
                        <th colspan="1">Lượt học lại</th>
                        <th colspan="1">Lượt thi lại</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(student, index) in List_correct_status_student" :key="index">
                        <td style="text-align: left;">{{ student['user_code'] }}</td>
                        <td>{{ converStringTN123(student['study_status']) }}</td>
                        <td>{{ student['register_service'] }}</td>
                        <td>{{ student['register_turn_retest'] }}</td>
                        <td>{{ student['turn_learn_again'] }}</td>
                        <td>{{ student['turn_retest'] }}</td>
                        <td>{{ converStringTN123(student['status_true']) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import FilterStudent from './Filter_student.vue';

export default {
    components: {
        Loading,
        FilterStudent,
    },
    data() {
        return {
            searchData: {
                user_code: null,
                study_status: -1,
                status_true: -1,
            },
            count_List_correct_status_student: 0,
            List_correct_status_student: [],
            list_study_status: [
                {text: 'TN1', value: 3},
                {text: 'TN2', value: 10},
                {text: 'TN3', value: 11},
            ],
            list_student_filter: [],
            full_page: true,
            is_loading: false,
        }
    },
    methods: {
        getListScanStudent() {
            this.is_loading = true;
            axios.get('/api/v1/scan_student/getListScanStudent', {
                params: this.searchData
            })
            .then((res) => {
                this.count_List_correct_status_student = res.count_List_correct_status_student,
                this.List_correct_status_student = res.List_correct_status_student;
                this.list_student_filter = res.list_student_filter;
                this.is_loading = false;
            })
            .catch((err) => {
                console.log(err);
                this.is_loading = false;
            });
        },
        exportScanStudent() {
            var href = "/api/v1/scan_student/getListScanStudent?";
            for (const [key, value] of Object.entries(this.searchData)) {
                if (value != null) {
                    href += `${key}=${value}&`;
                }
            }
            href += `exportExcel=exportExcel&`;
            window.open(href, "_blank");
        },
        converStringTN123(study_status) {
            if (study_status == 3) {
                return 'TN1';
            } else if (study_status == 10) {
                return 'TN2';
            } else if (study_status == 11) {
                return 'TN3';
            }
        },
    },
    created() {
        this.getListScanStudent();
    },
}
</script>

<style>
    .table-scan-student th {
        vertical-align: middle !important;
        text-align: center;
    }
    .table-scan-student td {
        vertical-align: middle !important;
        text-align: center;
    }

    .all-table-scan-student {
        max-height: 51vh;
        overflow: auto;
        overflow-x: hidden;
    }
    
    .all-table-scan-student::-webkit-scrollbar-track
    {
        background-color: #F5F5F5;
    }

    .all-table-scan-student::-webkit-scrollbar
    {
        width: 10px;
        background-color: #F5F5F5;
    }

    .all-table-scan-student::-webkit-scrollbar-thumb
    {
        background-color: #ede6e6;
    }
</style>
