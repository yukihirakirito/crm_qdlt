<template>
    <div class="col-lg-4">
        <div class="kt-portlet">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        File tải xuống
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">

                <!--begin::Preview-->
                <div class="kt-demo">
                    <div class="kt-demo__preview">
                        <div class="kt-list-timeline">
                            <div class="kt-list-timeline__items">
                                <div class="kt-list-timeline__item" v-for="queue in queues">
                                    <span class="kt-list-timeline__badge" :class="'kt-list-timeline__badge--' + queue.color"></span>
                                    <span class="kt-list-timeline__icon la la-file-excel-o" :class="'kt-font-' + queue.color"></span>
                                    <span class="kt-list-timeline__text" v-html="queue.style"></span>
                                    <span class="kt-list-timeline__time">{{queue.diff}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--end::Preview-->
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "QueueComponent",
        props: ['user'],
        data() {
            return {
                'queues': [],
            }
        },
        methods: {
            getQueueByType() {
                axios.post('/admin/queue/get_by_type', {
                    'type': 'fee_statistic',
                })
                    .then((response) => {
                        console.log(response);
                        if (response) {
                            // this.queues = response.data;
                            response.map((v,i) => {
                                console.log(v,i);
                                v = this.handleTextAndStyle(v);
                                this.queues.push(v);
                            })
                        }
                    })
            },
            QueueCreateEvent() {
                Echo.private(`fee_statistic_${this.user}`)
                    .listen('QueueCreate', (data) => {
                        if (data.type === 'create') {
                            this.queues.unshift(this.handleTextAndStyle(data.lqueue));
                            this.toastr('success', 'File của bạn đang được xử lý, vui lòng đợi...');
                        } else if (data.type === 'update') {
                            this.queues.map((v,i) => {
                                if (v.id === data.lqueue.id) {
                                    data.lqueue.diff = 'Vừa xong';
                                    this.queues[i] = this.handleTextAndStyle(data.lqueue);
                                    this.$forceUpdate();
                                    this.toastr('info', 'File của bạn đã được xử lý xong, bạn đã có thể tải về');
                                }
                            })
                        }
                    })
            },
            handleTextAndStyle(v)
            {
                let style, color;
                let target = `/storage/${v.target}`;
                if (v.status) {
                    style = ` - <a href="${target}" class="kt-link">Tải xuống</a>`;
                    color = 'success';
                } else {
                    style = ' - Đang xử lý';
                    color = 'danger';
                }
                v.style = (v.file_name ? v.file_name:'Đang khởi tạo') + style;
                v.color = color;

                return v;
            },
            toastr(type, text)
            {
                toastr.options = {
                    "closeButton": true,
                    "debug": false,
                    "newestOnTop": true,
                    "progressBar": false,
                    "positionClass": "toast-top-right",
                    "preventDuplicates": false,
                    "onclick": null,
                    "showDuration": "300",
                    "hideDuration": "1000",
                    "timeOut": "3000",
                    "extendedTimeOut": "1000",
                    "showEasing": "swing",
                    "hideEasing": "linear",
                    "showMethod": "fadeIn",
                    "hideMethod": "fadeOut"
                };

                toastr[type](text);
            }
        },
        created() {
            this.getQueueByType();
            // this.QueueCreateEvent();
        },
        beforeDestroy() {
            // Echo.leave(`fee_statistic_${this.user}`);
        }
    }
</script>

<style scoped>

</style>
