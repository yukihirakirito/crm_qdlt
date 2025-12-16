<template lang="">
<div class="row">
    <div class="col-sm-12" style="height: 68.5vh">
        <div class="col-sm-12 col-md-12 p-0 mt-3 all-table-status-3-ben-before">
            <table class="table table-striped table-status-3-ben-before">
                <thead>
                    <tr>
                        <th class="pl-1">#</th>
                        <th class="pl-2">Trạng thái cũ</th>
                        <th class="pl-2">Trạng thái mới</th>
                        <th class="pl-2">Ngày thay đổi</th>
                        <th class="pl-1">Kỳ</th>
                        <th class="pl-2">Người thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(student, index) in list_student_status_logs" :key="index">
                        <td>{{ student.id }}</td>
                        <td>{{ student.study_status_code_old }}</td>
                        <td>{{ student.study_status_code_new }}</td>
                        <td>{{ momentFormatDate(student.created_at) }}</td>
                        <td>{{ student.term.term_name }}</td>
                        <td>{{ student.update_by }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
</template>

<script>
export default {
    props: ["user_code"],
    data() {
        return {
            list_status_student_3ben_before: [],
            list_student_status_logs: [],
        }
    },
    methods: {
        getListStatusStudent3Ben() {
            axios.get('/api/v1/getListStatusStudent3Ben', {
                    params: {
                        'student_code': this.user_code,
                    }
                })
                .then((res) => {
                    this.list_status_student_3ben_before = res.list_status_student_3ben_before;
                })
                .catch((err) => {

                });
        },
        getListStudentStatusLogs() {
            this.is_loading = true;
            axios.get('/api/v1/getListStudentStatusLogs?user_search=' + this.user_code)
                .then((res) => {
                    this.list_student_status_logs = res.list_student_status_logs.data;
                })
                .catch((err) => {
                    console.log(err);
                    this.is_loading = false;
                });
        },
        momentFormatDate(date) {
            return moment(date).format('YYYY-MM-DD HH:mm:ss');
        },
    },
    created() {
        this.getListStudentStatusLogs();
    },
}
</script>

<style>
.table-status-3-ben-before thead tr:nth-child(1) th {
    background: #79a5c5;
    position: sticky;
    top: 0;
    z-index: 10;
    font-size: 11.5px;
    color: white;
}

.table-status-3-ben-before td {
    font-size: 11.5px;
}

.all-table-status-3-ben-before {
    max-height: 63.5vh;
    overflow: auto;
    overflow-x: hidden;
    border-radius: 4px;
}

.all-table-status-3-ben-before::-webkit-scrollbar-track {
    background-color: #F5F5F5;
}

.all-table-status-3-ben-before::-webkit-scrollbar {
    width: 8px;
    background-color: #F5F5F5;
}

.all-table-status-3-ben-before::-webkit-scrollbar-thumb {
    background-color: #ede6e6;
    border-radius: 4px;
}

.status-student-3ben-before {
    background: #f2f3f7;
    padding: 12px;
    width: 35%;
    border-radius: 4px;
    cursor: pointer;
}
</style>
