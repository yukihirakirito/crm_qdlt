<template>
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Chỉnh sửa lớp thi lại
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <form action="" method="post">
                    <div class="form-group">
                        <label for="">Chọn khu tổ chức</label><span class="kt-font-danger">*</span>
                        <select v-model="room.area" name="area_id" id="area_id" class="form-control">
                            <option value="">Lựa chọn</option>
                            <option v-for="area in areas" :value="area.id">{{area.area_name}}</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="">Chọn phòng</label><span class="kt-font-danger">*</span>
                        <select v-model="room.room_name" name="room_id" id="room_id" class="form-control">
                            <option value="">Lựa chọn</option>
                            <option v-for="item in rooms" :value="item.id">{{item.room_name}} - {{item.description}}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Ca thi</label><span class="kt-font-danger">*</span>
                        <select name="slot" id="slot" class="form-control" v-model="room.slot">
                            <option value="">Lựa chọn</option>
                            <option v-for="slot in slots" :value="slot.id">Ca {{slot.id}} ({{slot.slot_start}} - {{slot.slot_end}})</option>

                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Ngày thi</label><span class="kt-font-danger">*</span>
                        <input type="text" v-model="room.start_day" name="start_day" id="start_day"  autocomplete="off" placeholder="Chọn ngày thi lại" value="" class="form-control">
                    </div>
                    <div v-if="!activityAvailable" class="text-center">
                        <span class="kt-font-boldest ">{{progress_text}}</span>
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" :class="'bg-' + status" role="progressbar" v-bind:aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100" :style="'width:' + progress + '%'"></div>
                        </div>
                    </div>
                    <div class="form-group" v-if="activityAvailable">
                        <label for="">Môn học</label><span class="kt-font-danger">*</span>
                        <select v-model="room.subject_id" name="subject_id" id="subject_id" class="form-control">
                            <option v-for="subject in subjects" :value="subject.id">{{subject.subject_code}} - {{subject.subject_name}} - {{subject.skill_code}}</option>
                        </select>
                    </div>
                    <div class="form-group" v-if="activityAvailable">
                        <label for="">Loại thi</label><span class="kt-font-danger">*</span>
                        <select v-model="room.type" name="type" id="type" class="form-control">
                            <option v-for="type in types" :value="type">{{type}}</option>
                        </select>
                    </div>
                    <div class="form-group" v-if="activityAvailable">
                        <label for="">Học kỳ</label><span class="kt-font-danger">*</span>
                        <select v-model="room.term_name" name="term_name" id="term_name" class="form-control">
                            <option v-for="term in terms" :value="term.term_name">
                                {{term.term_name}}
                            </option>
                        </select>
                    </div>
                    <div class="form-group" v-if="activityAvailable">
                        <label for="">Giảng viên coi thi</label><span class="kt-font-danger">*</span>
                        <input type="text" name="teacher" :value="room.teacher" class="form-control" placeholder="Tên tài khoản giảng viên">
                    </div>
                    <div>
                        <table class="table">
                            <thead class="thead-light">
                            <tr>
                                <th>Lựa chọn</th>
                                <th>Kiểm tra lịch</th>
                                <th>Mã sinh viên</th>
                                <th>Họ và tên</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="user in users">
                                <th scope="row">
                                    <span class="kt-switch kt-switch--icon">
                                        <label>
                                            <input type="checkbox" :checked="user.in_room === true ? 'checked':null" v-model="user.in_room">
                                            <span></span>
                                        </label>
                                    </span>
                                </th>
                                <td class="kt-font-boldest" :class="user.conflict === 0 ? 'kt-font-success':'kt-font-danger'">{{user.conflict === 0 ? 'OK':user.conflict}}</td>
                                <td>{{user.user_code}}</td>
                                <td>{{user.user.user_surname}} {{user.user.user_middlename}} {{user.user.user_givenname}}</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="form-group" v-if="activityAvailable">
                        <button class="btn btn-success" type="button" v-on:click="storeRoomEdit">Lưu chỉnh sửa</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "RoomEditComponent",
        props: ['calendar'],
        data() {
            return {
                'room': {},
                'rooms': null,
                'areas': null,
                'slots': null,
                'subjects': null,
                'types': ['Thi thực hành','Thi EOS','Thi nói'],
                'terms': null,
                'activityAvailable': false,
                'progress': 0,
                'status': 'success',
                'progress_text': 'Vui lòng lựa chọn thông tin để hệ thống kiểm tra phòng trống',
                'users': {},
            }
        },
        created() {
            this.initData();
            this.debouncedGetCheckActivity = _.debounce(this.checkActivityAvailable, 500);
            this.debouncedProgress = _.debounce(this.checkProgress, 500);
        },
        watch: {
            'room.area': function(area_id) {
                this.getRoomByArea(area_id);
                this.debouncedProgress();
            },
            'room.room_name': function(room_id) {
                console.log(room_id);
                this.debouncedGetCheckActivity();
                this.debouncedProgress();
            },
            'room.start_day': function(room_id) {
                console.log(room_id);
                this.debouncedGetCheckActivity();
                this.debouncedProgress();
            },
            'room.slot': function(slot) {
                console.log(slot);
                this.debouncedGetCheckActivity();
                this.debouncedProgress();
            },
            'room.type': function(type) {
                console.log(type);
                this.debouncedGetCheckActivity();
                this.debouncedProgress();
            }
        },
        methods: {
            initData() {
                this.room = JSON.parse(this.calendar);
                this.getSlot();
                this.getTerm();
                this.getArea();
                this.getSubjectOnline();
                this.getRoomByArea(this.room.area);

            },
            getSlot() {
                axios.get(`/admin/data/slot/all`)
                    .then((response) => {
                        if (response.data.status === 'success') {
                            this.slots = response.data.data;
                        }
                    })
            },
            getTerm() {
                axios.get(`/admin/data/term/all`)
                    .then((response) => {
                        if (response.data.status === 'success') {
                            this.terms = response.data.data;
                        }
                    })
            },
            getArea() {
                axios.get(`/admin/data/area/all`)
                    .then((response) => {
                        if (response.data.status === 'success') {
                            this.areas = response.data.data;
                        }
                    })
            },
            getRoomByArea(area_id) {
                axios.get(`/admin/data/room/getRoomByArea/${area_id}`)
                    .then((response) => {
                        if (response.data.status === 'success') {
                            this.rooms = response.data.data;
                        }
                    })
            },
            getSubjectOnline() {
                axios.get(`/admin/data/subject/getSubjectOnline`)
                    .then((response) => {
                        if (response.data.status === 'success') {
                            this.subjects = response.data.data;
                        }
                    })
            },
            checkActivityAvailable() {
                if (this.room.room_name && this.room.slot && this.room.start_day) {
                    axios.get(`/admin/data/activity/checkActivityAvailable?room_id=${this.room.room_name}&slot=${this.room.slot}&start_day=${this.room.start_day}&activity_id=${this.room.activity_id}`)
                        .then((response) => {
                            if (response.data.status === 'success') {
                                if (response.data.data) {
                                    this.status = 'success';
                                    this.getUserAvailable();
                                } else {
                                    this.status = 'danger';
                                    this.progress_text = 'Phòng này đã có lớp sử dụng';
                                }
                                this.activityAvailable = response.data.data;
                            } else if (response.data.status === 'error') {
                                this.activityAvailable = false;
                                this.status = 'danger';
                                this.progress_text = 'Dữ liệu không đúng';
                            }
                            this.$forceUpdate()
                        })

                } else {
                    this.activityAvailable = false;
                }
            },
            checkProgress() {
                let total = 0;
                this.progress_text = 'Vui lòng hoàn thành thông tin để hệ thống kiểm tra phòng trống';
                if (this.room.area) {
                    total += 25;
                }
                if (this.room.slot) {
                    total += 25;
                }
                if (this.room.start_day) {
                    total += 25;
                }
                if (this.room.room_name) {
                    total += 25;
                }
                this.progress = total;
                this.$forceUpdate()
            },
            getUserAvailable() {
                axios.post(`/admin/relearn_online/getUserRelearnAvailable`, {
                    'data': this.room.calendar_user,
                    'subject_id': this.room.subject_id,
                    'room_id': this.room.room_name,
                    'slot': this.room.slot,
                    'start_day': this.room.start_day,
                    'type': this.room.type,
                })
                    .then((response) => {
                        if (response.data.status === 'success') {
                            this.users = response.data.data;
                        }
                    })
            },
            storeRoomEdit() {
                let conflict = 0;
                this.users.map((v,i) => {
                    if (v.in_room === true && v.conflict !== 0) {
                        conflict += 1;
                    }
                });
                if (conflict > 0) {
                    alert('Conflict');
                    return ;
                }
                axios.post(`/admin/relearn_online/room/store/edit`, {
                    'users': this.users,
                    'room': this.room,
                })
                    .then((response) => {
                        if (response.data.status === 'error') {
                            toastr.error("Đã xảy ra lỗi, huỷ bỏ thông tin đã lưu, vui lòng thử lại!");
                        } else if (response.data.status === 'warning') {
                            toastr.warning(response.data.messages);
                        } else {
                            toastr.success(response.data.messages);
                        }
                    })
                    .catch(error => {
                        toastr.warning("Đã xảy ra lỗi hệ thống, vui lòng thử lại!");
                    })
            }
        },
        mounted () {
            let self = this;
            $('#start_day').datepicker({
                todayHighlight: true,
                format: 'yyyy-mm-dd',
            }).on('changeDate', function(e) {
                self.room.start_day = e.target.value;
            });
        }
    }
</script>

<style scoped>

</style>
