<template>
<div class="wrapper mt-4">
    <loading
        :active.sync="isLoading"
        :can-cancel="false"
        :is-full-page="true"
    />

    <template v-for="(stage, idxStage) in ListStage">
        <div class="zone-stage">
            <p><b>Giai đoạn: </b><i>{{ stage.period_name }}</i></p>

            <table class="table">
                <thead>
                    <tr class="table-primary">
                        <th>Tên môn</th>
                        <th>Mã chuyển đổi</th>
                        <th>Mã môn</th>
                        <th>Tín chỉ</th>
                        <th>Phí học đi</th>
                        <th>Phí học lại</th>
                        <th>Phí thi lại</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(draPeriodSubject, idxDraPeriodSubject) in stage.period_subject" :key="`period_subject_${idxDraPeriodSubject + 1}`">
                        <td>{{ draPeriodSubject.subject_name }}</td>
                        <td>{{ draPeriodSubject.skill_code }}</td>
                        <td>{{ draPeriodSubject.subject_code }}</td>
                        <td>{{ draPeriodSubject.number_of_credit }}</td>
                        <td>{{ draPeriodSubject.tuition_fee }}</td>
                        <td>{{ draPeriodSubject.relearn_fee }}</td>
                        <td>{{ draPeriodSubject.retest_fee }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </template>
</div>

</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";

export default{
components: {
    Loading,
    
},
props:['curriculum_id'],
data(){
    return{
        ListStage: [],
    }
},
created(){
    this.isLoading = true;
    this.handleGetListStage();
    this.isLoading = false;
},
methods:{
    handleGetListStage() {

        axios.get(`/api/v1/lich-trinh/giai-doan?c_id=${this.curriculum_id}`)
            .then(((stages) => {
                this.ListStage = stages;
            }))
            .catch(() => {
                this.ListStage.length = 0;
                this.isLoading = false;
            });
    },
}
}
</script>

<style lang="css">

</style>