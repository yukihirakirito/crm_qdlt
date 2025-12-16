<template>
    <div class="row">
        <div class="col-sm-4 col-md-4 form-group mb-0">
            <select class="form-control" id="option-user_code" v-model="searchData.user_code">
                <option value="null" selected>Tất cả - Sinh viên</option>
                <option v-for="user_code in list_student_filter" :value="user_code.user_code">
                    {{ user_code.user_code + ' - ' + user_code.user_surname + ' ' + user_code.user_middlename + ' ' + user_code.user_givenname }}
                </option>
            </select>
        </div>
        <div class="col-sm-4 col-md-4 form-group mb-0">
            <select class="form-control" id="option-study_status" v-model="searchData.study_status" style="height: 38px;">
                <option :value="-1" selected>Trạng thái hiện tại</option>
                <option v-for="study_status in list_study_status" :value="study_status.value">
                    {{ study_status.text }}
                </option>
            </select>
        </div>
        <div class="col-sm-4 col-md-4 form-group mb-0">
            <select class="form-control" id="option-status_true" v-model="searchData.status_true" style="height: 38px;">
                <option :value="-1" selected>Trạng thái cần chuyển về</option>
                <option v-for="study_status in list_study_status" :value="study_status.value">
                    {{ study_status.text }}
                </option>
            </select>
        </div>
    </div>
</template>

<script>
export default {
    name: 'FilterStudent',
    props: {
        searchData: {
            type: Object,
            require: true,
            default: {},
        },
        list_student_filter: {
            type: Array,
            require: true,
            default: [],
        },
        list_study_status: {
            type: Array,
            require: true,
            default: [],
        },
    },
    mounted() {
        var thiss = this;
        $('#option-user_code').select2({
            placeholder: 'Tất cả - Sinh viên',
            width: '100%',
        }).change(() => {
            thiss.optionUserLoginChange();
        });
    },
    methods: {
        optionUserLoginChange() {
            this.searchData.user_code = $('#option-user_code').val();
        },
    }
}
</script>
