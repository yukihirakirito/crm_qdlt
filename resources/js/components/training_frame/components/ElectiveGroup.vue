<template>
<div class="tab-pane mt-4" id="mon-hoc-tu-chon" role="tabpanel">
    <!-- Danh sách học phần -->
    <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="true" />
    <div v-for="electiveGroup in electiveGroups" :key="electiveGroup.elective_group_data.id">
        <div class="list-elective">
            <div class="item" style="margin-top: 30px;">
                <div class="row">
                    <div class="col-12">
                        <h4>{{electiveGroup.elective_group_data.name}}</h4>  
                    </div>
                </div>
                <div class="row">
                    <div class="col-4"><b>Người tạo: {{electiveGroup.elective_group_data.created_user}}</b></div>
                </div>
                <div class="row">
                    <div class="col-4"><b>Kỳ học: Kỳ thứ {{electiveGroup.elective_group_data.ki_thu}}</b></div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <b>
                            Trạng thái: 
                            <span v-if="electiveGroup.elective_group_data.status == 0 " style="color: brown;">
                                {{electiveGroup.elective_group_data.group_status}}
                            </span>
                            <span v-else style="color: green;">
                                {{electiveGroup.elective_group_data.group_status}}
                            </span>
                        </b>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12"><b>Ghi chú: {{electiveGroup.elective_group_data.note}}</b></div>
                </div>
                <div class="row">
                    <div class="col-3"><b>Danh sách môn học:</b></div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Stt</th>
                                    <th>Mã chuyển đổi</th>
                                    <th>Mã môn</th>
                                    <th>Tên môn</th>
                                    <th>Môn học trong khung</th>
                                    <th>Ghi chú</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(subject, index) in electiveGroup.list_subject_detail" :key="index">
                                    <th scope="row">{{ index }}</th>
                                    <th scope="row">{{ subject.skill_code }}</th>
                                    <th scope="row">{{ subject.subject_code }}</th>
                                    <th scope="row">{{ subject.subject_name }}</th>
                                    <th scope="row" v-if="subject.main_subject == 1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-lg" viewBox="0 0 16 16" style="font-weight: bold; color: #16c574;">
                                            <path d="M13.485 1.431a1.473 1.473 0 0 1 2.104 2.062l-7.84 9.801a1.473 1.473 0 0 1-2.12.04L.431 8.138a1.473 1.473 0 0 1 2.084-2.083l4.111 4.112 6.82-8.69a.486.486 0 0 1 .04-.045z"/>
                                        </svg>
                                    </th>
                                    <th scope="row" v-else>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16" style="font-weight: bold; color: #e62335;">
                                            <path d="M1.293 1.293a1 1 0 0 1 1.414 0L8 6.586l5.293-5.293a1 1 0 1 1 1.414 1.414L9.414 8l5.293 5.293a1 1 0 0 1-1.414 1.414L8 9.414l-5.293 5.293a1 1 0 0 1-1.414-1.414L6.586 8 1.293 2.707a1 1 0 0 1 0-1.414z"/>
                                        </svg>
                                    </th>
                                    <th scope="row">{{ subject.note }}</th>
                                    <th scope="row"></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";


export default{
    props:['curriculum_id'],
    components: {
        Loading
    },
    data(){
        return{
            isLoading : false,
            listSubject : [],
            electiveGroups:[],
            elective_group_subject: {
                elective_group : null,
                elective_subject : []
            },
            group_id: null, 
            chosen_group : null,
        }
    },
    created(){
        this.isLoading = true;
        this.initData();
        this.isLoading = false;
    },
    methods:{
        async initData() {
            await this.handleGetListSubject();
            await this.getElectiveGroups();
        },        
        async handleGetListSubject() {
            try {
                await axios
                .get(`/api/v1/lich-trinh/mon-tu-chon/list?curriculum_id=${this.curriculum_id}`)
                .then((res)=>{
                    this.listSubject = res.list_subject || [];
                });
            } catch (error) {
                console.log(error);
            }
        },
        async getElectiveGroups() {
            try {
                const URL = `/api/v1/lich-trinh/danh-sach-hoc-phan-tu-chon/${this.curriculum_id}`;

                await axios.get(URL)
                    .then((res)=>{
                        this.electiveGroups = res.elective_group_data;
                    });
            }
            catch(error) {
                console.log(error);
            }
        },
    }
}
</script>

<style lang="css">

</style>