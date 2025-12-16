/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

// require('./bootstrap');

window._ = require('lodash');
window.axios = require('axios');
window.Vue = require('vue');
import "vue-loading-overlay/dist/vue-loading.css";
import { BootstrapVue, IconsPlugin } from 'bootstrap-vue';
import 'bootstrap/dist/css/bootstrap.css';
import 'bootstrap-vue/dist/bootstrap-vue.css';
import ToggleButton from 'vue-js-toggle-button';
Vue.use(ToggleButton)
Vue.use(BootstrapVue);
Vue.use(IconsPlugin);

window.moment = require('moment');
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
var token = document.head.querySelector('meta[name="csrf-token"]');
window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
if (token) {
    window.axios.interceptors.request.use(
        config => {
            config.headers.common['X-CSRF-TOKEN'] = token.content;
            return config;
        },
        error => {
            return Promise.reject(error);
        }
    );
} else {
    TokenWarning();
}

export const EventBus = new Vue();
window.axios.interceptors.response.use(
    response => {
        return response.data;
    },
    error => {
        if (error.response.status === 418) {
            EventBus.$emit('show-modal');
        } else if (error.response.status >= 400 && error.response.status < 500) {
            let data = error.response.data;
            switch (error.response.status) {
                case 401:
                    alert("Phiên làm việc đã hết hạn, hãy đăng nhập lại!");
                    break;
                case 403:
                    alert("Bạn không có quyền truy cập vào trang này! (Mã quyền: " + data.data.permission + ")");
                    break;
                default:
                    break;
            }
        }
        return Promise.reject(error.response.data);
    }
);

window.history.pushState({ page: 1 }, "", "");

const test_type_option = [{
    name: "Thi EOS",
    value: 1,
},
{
    name: "Oral test",
    value: 2,
},
{
    name: "Thực hành",
    value: 3,
},
];

const study_status_config = [
    {
        'style' : '#28a745',
        'value' : 'Đang học (DH)',
        'uid' : 'DH'
    },
    {
        'style' : '#dc3545',
        'value' : 'Học lại (HL)',
        'uid' : 'HL'
    },
    {
        'style' : '#6c757d',
        'value' : 'Tạm nghỉ (TN)',
        'uid' : 'TN'
    },
    {
        'style' : '#6c757d',
        'value' : 'Bỏ học (BH)',
        'uid' : 'BH'
    },
    {
        'style' : '#ffc107',
        'value' : 'Chờ xếp lớp (CXL)',
        'uid' : 'CXL'
    },
    {
        'style' : '#17a2b8',
        'value' : 'Chờ tốt nghiệp (CTN)',
        'uid' : 'CTN'
    },
    {
        'style' : '#007bff',
        'value' : 'Đã tốt nghiệp (TNG)',
        'uid' : 'TNG'
    },
    {
        "style": "#6c757d",
        "value": "Không xác định",
        "uid": "N/A"
    },
];

Vue.mixin({
    methods: {
        formatDateTime(datetime) {
            return moment(datetime).format("YYYY-MM-DD HH:mm");
        },
        formatDate(datetime) {
            return moment(datetime).format("YYYY-MM-DD");
        },
        formatTime(datetime) {
            return moment(datetime, "HH:mm:ss").format("HH:mm");
        },
        getNameTypeTest(value) {
            let type = test_type_option.find((e) => {
                return e.value == value;
            });
            return type.name;
        },
        toStudyStatus(study_status_id) {
            return study_status_config[study_status_id];
        }
    }
});

// import Echo from 'laravel-echo'
//
// window.io = require('socket.io-client');
//
// window.Echo = new Echo({
//     broadcaster: 'socket.io',
//     host: window.location.hostname + ':6001',
//     auth: {
//         headers: {
//             'X-CSRF-TOKEN': token.content,
//             'Authorization': 'Bearer 98256e4a89fc792f50c7ae578632a80f',
//         }
//     },
// });
/**
 * The following block of code may be used to automatically register your
 * Vue components. It will recursively scan this directory for the Vue
 * components and automatically register them with their "basename".
 *
 * Eg. ./components/ExampleComponent.vue -> <example-component></example-component>
 */

// const files = require.context('./', true, /\.vue$/i);
// files.keys().map(key => Vue.component(key.split('/').pop().split('.')[0], files(key).default));
import VueApexCharts from 'vue-apexcharts'
import Vue from 'vue';
Vue.use(VueApexCharts)
import VueGoodTablePlugin from 'vue-good-table';
import ModalCheckStatus from './components/modal/ModalCheckStatus.vue';
// import the styles
import 'vue-good-table/dist/vue-good-table.css'

Vue.use(VueGoodTablePlugin);
Vue.component('modal-check-status', ModalCheckStatus);
Vue.component('apexchart', VueApexCharts)
Vue.component('main-search', require('./components/MainSearch.vue').default);
Vue.component('fast-search', require('./components/FastSearch.vue').default);
Vue.component('user-status', require('./components/user/StatusComponent').default);
Vue.component('feedback', require('./components/feedback/FeedbackComponent').default);
Vue.component('queue', require('./components/queue/QueueComponent').default);
Vue.component('relearn-room-room-edit', require('./components/relearn/room/RoomEditComponent').default);
Vue.component('profile', require('./components/Profile').default);
Vue.component('check-feedback', require('./components/feedback/CheckFeedback').default);
Vue.component('tinh-hinh-di-hoc', require('./components/tinh_hinh_di_hoc/index').default);
Vue.component('popup', require('./components/popup/popupComponents').default);
Vue.component('lecture-lesson', require('./components/lecture/Lesson').default);
Vue.component('lecture-teacher', require('./components/lecture/Teacher').default);
Vue.component('student-helper-category', require('./components/QnA/category.vue').default)
Vue.component('student_helper-qna', require('./components/QnA/qna.vue').default)
Vue.component('other-area', require('./components/other_manage/area').default)
Vue.component('other-room', require('./components/other_manage/room.vue').default)
Vue.component('check-room', require('./components/other_manage/checkRoom').default);
Vue.component('other-term', require('./components/other_manage/term.vue').default)
Vue.component('other-slot', require('./components/other_manage/slot.vue').default)
Vue.component('khoa-nhap-hoc', require('./components/other_manage/khoa_nhap_hoc.vue').default)
Vue.component('home-page', require('./components/home/index.vue').default);
Vue.component('newsletter-student', require('./components/newsletter_student/index').default);
Vue.component('student-status-logs', require('./components/student_status_logs/index').default);
Vue.component('scan-student', require('./components/scan_student/index').default);
Vue.component('brands', require('./components/training_frame/Brands').default);
Vue.component('departments', require('./components/training_frame/Departments').default);
Vue.component('list-frame', require('./components/training_frame/ListFrame').default);
Vue.component('create-frame', require('./components/training_frame/CreateFrame.vue').default);
Vue.component('detail-frame', require('./components/training_frame/DetailFrame').default);
Vue.component('list-student-frame', require('./components/training_frame/ListStudentFrame').default);
Vue.component('remove-student-30', require('./components/remove_student/remove_student_30/index').default);
Vue.component('remove-student-ap', require('./components/remove_student/remove_student_ap/index').default);
Vue.component('status-student-3ben-before', require('./components/status_student_3ben_before').default);
Vue.component('dashboard', require('./components/sms_by_template/dashboard_sms').default);
Vue.component('format-sms', require('./components/sms_by_template/format_sms').default);
Vue.component('student-warning', require('./components/student_warning/index').default);
Vue.component('prerequisite_subjects', require('./components/prerequisite_subjects/index').default);
Vue.component('list-syllabus', require('./components/syllabus/ListSyllabus').default);
Vue.component('syllabus-add-subject', require('./components/syllabus/SyllabusAddSubject').default);
Vue.component('substitute_subject_matrix_list', require('./components/substitute_subject_matrix/list').default);
Vue.component('subject-exemptions', require('./components/subject_exemptions/list').default);
Vue.component('promoted-semester', require('./components/promoted_semester/index').default);

// Debt management components
Vue.component('debt-list', require('./components/debt/DebtList').default);
Vue.component('debt-detail', require('./components/debt/DebtDetail').default);

// Debt form components
Vue.component('debt-create-form', require('./components/debt/DebtCreateForm').default);
Vue.component('debt-export-form', require('./components/debt/DebtExportForm').default);
Vue.component('debt-import', require('./components/debt/DebtImport').default);
Vue.component('debt-payment-form', require('./components/debt/DebtPaymentForm').default);
Vue.component('course-management', require('./components/course_management/index').default);
Vue.component('sms-role', require('./components/sms_role/smsRole').default);
Vue.component('alternative_subject_student', require('./components/alternative_subject_student/index').default);
Vue.component('bhyt-index', require('./components/BHYT/index').default);
Vue.component('bhyt-available-periods', require('./components/BHYT/available_periods').default);
Vue.component('get-token-user', require('./components/user/GetTokenUser').default);
Vue.component('get-list-export', require('./components/export_queue/index').default);
Vue.component('ebook-index', require('./components/EBook/index').default);
Vue.component('fee-type-manager', require('./components/fee/FeeTypeManager.vue').default);

// Fee management components
Vue.component('fee-subject-managerment', require('./components/fees/fee_subject_managerment').default);
Vue.component('fee-tuition-period', require('./components/fees/fee_tuition_period').default);

Vue.component('administrative-class', require('./components/administrative_class/index').default);

Vue.component('group-activity',  require('./components/modal/GroupActivity.vue').default);
Vue.component('schedule-export', require('./components/schedule/export.vue').default);
Vue.component('asset', require('./components/asset/index.vue').default);
Vue.component('asset-history', require('./components/asset/log.vue').default);
Vue.component('asset-type', require('./components/asset/assetTypes.vue').default);

/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
*/

const app = new Vue({
    el: '#app'
});
