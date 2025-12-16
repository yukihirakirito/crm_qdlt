<template>
<div class="modal-body-content">
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="">Danh sách ngày nghỉ</label><span class="kt-font-danger"></span>
                <br><small>Danh sách ngày nghỉ có dạng d/m/y và được ngăn cách bằng dấu phảy</small>
                <br><small>EX: 30/04/2021,01/05/2021, ...</small>
                <textarea form="form.group.activity.generate" name="days_off" class="form-control" placeholder="30/04/2021,01/05/2021,..." cols="30" rows="2"></textarea>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="">lịch học</label><span class="kt-font-danger"></span>
                <br><small>Danh sách ngày học có dạng số ngăn cách nhau bởi dấu phảy</small>
                <br><small>EX: 2,4,6 (Với chủ nhật sẽ là 1)</small>
                <textarea form="form.group.activity.generate" name="days" class="form-control" placeholder="2,4" cols="5" rows="2" required></textarea>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-4">
            <div class="form-group">
                <label for="">Số buổi học/ tuần</label>
                <select 
                    form="form.group.activity.generate" 
                    id="lessons_per_week" 
                    name="lessons_per_week" 
                    class="form-control form-control-sm"
                    v-model="form.lessons_per_week"
                >
                    <option :value="0">Chọn số buổi học/ tuần</option>
                    <option :value="1">1</option>
                    <option :value="2">2</option>
                    <option :value="3">3</option>
                    <option :value="4">4</option>
                    <option :value="5">5</option>
                </select>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="form-group">
                <label for="">Giảng viên</label>
                <select form="form.group.activity.generate" name="leader_login" class="form-control form-control-sm" v-model="form.teacher">
                    <option value="">Chọn giảng viên</option>
                    <option v-for="teacher in teachers" :key="teacher.id" :value="teacher.user_login">
                        {{ teacher.teacher_name }} ({{ teacher.user_login }})
                    </option>
                </select>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="form-group">
                <label for="">Ngày bắt đầu</label>
                <input form="form.group.activity.generate" type="text" name="start_day" class="form-control form-control-sm" autocomplete="off" v-model="form.start_date">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-4">
            <div class="form-group">
                <label for="">Phòng học lý thuyết</label>
                <select form="form.group.activity.generate" name="room" class="form-control form-control-sm" v-model="form.nomal_room">
                    <option value="">Lựa chọn phòng học lý thuyết</option>
                    <option :value="room.id" v-for="room in nominalRooms" :key="room.id"> {{ room.room_name }} </option>
                </select>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="form-group">
                <label for="">Phòng học online</label>
                <select form="form.group.activity.generate" name="online_room" class="form-control form-control-sm" v-model="form.online_room">
                    <option value="">Lựa chọn phòng học online</option>
                    <option :value="room.id" v-for="room in onlineRooms" :key="room.id"> {{ room.room_name }} </option>
                </select>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="form-group">
                <label for="">Phòng thực hành</label>
                <select form="form.group.activity.generate" name="th_slot" class="form-control form-control-sm" v-model="form.lab_room">
                    <option value="">Lựa chọn ca học thực hành</option>
                    <option :value="room.id" v-for="room in labRooms" :key="room.id"> {{ room.room_name }} </option>
                </select>
            </div>
        </div>
    </div>
    <div class="form-group">
        <button form="form.group.activity.generate" class="btn btn-success btn-block btn-sm">Tạo lịch</button>
    </div>
</div>
</template>

<script>
export default {
    name: 'modal-group-activity',
    props: {
        // Define the props that this component will receive
        group_id: {
            type: [Number, String],
            required: true
        }
    },

    data() {
        return {
            // Define any data properties if needed
            nominalRooms: [],
            onlineRooms: [],
            labRooms: [],
            slots: [],
            teachers: [],
            form: {
                lessons_per_week: '',
                teacher: '',
                start_date: '',
                nomal_room: '',
                online_room: '',
                lab_room: ''
            }

        }
    },
    mounted() {
        this.getListRoom();
        this.getListTeacher();
    },
    methods: {
        getListRoom() {
            axios.get('/api/v1/other_manage/list-room-by-type')
                .then(response => {
                    let rooms = response.data;
                    if (rooms.length === 0 || !rooms) {
                        console.warn('No rooms found');
                        return;
                    }
                    this.nominalRooms = rooms.nomal;
                    this.onlineRooms = rooms.onl;
                    this.labRooms = rooms.lab;
                })
                .catch(error => {
                    console.error('Error fetching normal rooms:', error);
                });
        },
        getListTeacher() {
            axios.get('/api/v1/other_manage/teacher/list')
                .then(response => {
                    this.teachers = response.data;
                })
                .catch(error => {
                    console.error('Error fetching teachers:', error);
                });
        }
    }
}

</script>

<style>

</style>