<template>
    <div class="kt-portlet">
        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
                <h3 class="kt-portlet__head-title">
                    Chi tiết
                </h3>
            </div>
        </div>
        <div class="kt-portlet__body">
            <div class="row">
                <div class="col-4 col-lg-4">
                    <div class="kt-portlet kt-portlet--mobile">
                        <div class="kt-portlet__body">
                            <div class="kt-notification kt-notification--fit">
                                <div class="kt-notification__item" v-for="item in dataStatus">
                                    <a href="#" class="kt-notification__item-details">
                                        <div class="kt-notification__item-title">
                                            {{item.title}}
                                        </div>
                                    </a>
                                    <div class="kt-notification__item-icon">
                                        {{item.value}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-8 col-lg-8">
                    <div id="kt_morris_4" style="height:300px;"></div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "StatusComponent",
        props: [''],
        data() {
            return {
                dataStatus: [],
                dataChart: [],
            }
        },
        methods: {
            async getAllUser() {
                await axios.get(`/admin/user/count_status`)
                    .then((response) => {
                        this.renderChart(response.data.total, response.data.users);
                        this.dataStatus = response.data.users;
                    })
                    .catch(error => {
                        console.log(error);
                    })
            },
            renderChart(total, data) {
                new Morris.Bar({
                    element: 'kt_morris_4',
                    data: data,
                    xkey: 'label',
                    ykeys: ['value'],
                    labels: ['Tổng'],
                    barRatio: 0.8,
                    xLabelAngle: 35,
                    hideHover: 'auto',
                    resize: true,
                    backgroundColor: ['#C28535', '#8AAE56', '#B66C46'],
                    hoverCallback: function (index, options, content, row) {
                        return `<div class='morris-hover-row-label'>${row.title}</div><div class='morris-hover-point' style='color: #0b62a4'>Tổng: ${row.value}</div>`;
                    }
                });
            }
        },
        created() {
            this.getAllUser();
        },
    }
</script>

<style scoped>

</style>
