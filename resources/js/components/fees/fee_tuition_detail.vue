<template>
    <div class="w-100">
        Xin chào
    </div>
</template>

<script>
    export default {
        name: "fee_tuition_detail",
        props: {
            period_id: {
                type: Number,
                required: true
            }
        },
        data() {
            return {
                isLoading: false,
                filters: {
                    page: 1,
                    per_page: 10,
                    current_page: 1
                },
                feeTuitionDetail: []
            };
        },
        methods: {
            loadFeeTuitionDetail() {
                this.isLoading = true;
                axios.get(`/api/fee-tuition-detail/${this.period_id}`)
                    .then(response => {
                        this.isLoading = false;
                        this.feeTuitionDetail = response.data.data;
                    })
                    .catch(error => {
                        this.isLoading = false;
                        console.log(error);
                    });
            }
        },
        mounted() {
            this.loadFeeTuitionDetail();
        }
    }
</script>
