<template>
    <div class="main">
        <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="true">
        </loading>
        <div class="row">
            <div class="col-sm-2">
                <label for="absent_remaining">Số buổi nghỉ còn lại</label>
                <select name="absent_remaining" id="absent_remaining" class="form-control" data-live-search="true"
                    v-model="fillter.absent_remaining">
                    <option :value="null" selected>Chọn số buổi nghỉ còn lại</option>
                    <option :value="2">Còn 2 buổi nghỉ</option>
                    <option :value="1">Còn 1 buổi nghỉ</option>
                    <option :value="0">Nguy cơ cảnh báo</option>
                    <option :value="-1">Cấm thi</option>
                </select>
            </div>
            <!-- <div class="col-sm-2">
                <label for="sms_category">Người nhận</label>
                <select name="sms_category" id="sms_category" class="form-control" data-live-search="true"
                    v-model="fillter.owner_type" >
                    <option :value="null" selected>Chọn người nhận</option>
                    <option :value="1">Phụ huynh</option>
                    <option :value="0">Học sinh</option>
                </select>
            </div> -->
        </div>
        <div class="row">
            <div class="file_prototype">
                <b-icon stacked icon="file-earmark-arrow-down-fill" variant="info" style="width:13px"></b-icon>
                <a href="/example/sms/bien_va_truong_du_lieu_canh_bao.xlsx" target="_blank"
                 style="font-size: 12px; color: #007bff;" >Trường dữ liệu và tên biến có thể sử dụng</a>
            </div>
        </div>
        <div class="row">
            <label class="form-label"  for="text_box">Định dạng tin nhắn</label>
            <textarea name="sms_prototype" class="form-control" id="text_box" cols="150" rows="5" 
            placeholder="" v-model="text_box" :disabled="disable_text_box"></textarea>
        </div>
        <div class="d-flex flex-row-reverse">
            <b-button variant="success" id="save_btn" v-if="checkRole('tao-mau-tin-nhan')" @click="saveFormatWarning()">Lưu</b-button>
        </div>

    </div>
</template>
<script>
import Pagination from "../paginate/index.vue";
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";

export default {
    props:["permission"],
    components: {        
        Loading,
        pagination: Pagination,
    },
    data() {
        return {
            isLoading: false,
            list_sms_warning: [],
            fillter: {
                absent_remaining: null,
                owner_type: null,
            },
            text_box: null,
            con_2_buoi_nghi : null,
            con_1_buoi_nghi : null,
            nguy_co_cam_thi : null,
            cam_thi : null,
            disable_text_box : true,
            chosen_format_id : null,
        }
    },
    created() {
        this.getFormatSmsWarning();
    },
    watch:{
        "fillter.absent_remaining" : function(){
            this.changTextBoxValue();
        }
    },
    methods: {
        getFormatSmsWarning() {
            axios
                .get('/api/v1/warning/getFormatSmsWarning')
                .then((res) => {
                    res.format_sms.forEach((format) => {
                        switch (format.id) {
                            case 10:
                                this.con_2_buoi_nghi = format;
                                break;
                            case 12:
                                this.con_1_buoi_nghi = format;
                                break;
                            case 14:
                                this.nguy_co_cam_thi = format;
                                break;
                            case 16:
                                this.cam_thi = format;
                                break;
                        }
                    })
                });
        },
        changTextBoxValue(){
            switch (this.fillter.absent_remaining) {
                case 2:
                    this.chosen_format_id = 10;
                    this.disable_text_box = false;
                    this.text_box = this.con_2_buoi_nghi.sms_content;
                    break;
                case 1:
                    this.chosen_format_id = 12;
                    this.disable_text_box = false;
                    this.text_box = this.con_1_buoi_nghi.sms_content;
                    break;
                case 0:
                    this.chosen_format_id = 14;
                    this.disable_text_box = false;
                    this.text_box = this.nguy_co_cam_thi.sms_content;
                    break;
                case -1:
                    this.chosen_format_id = 16;
                    this.disable_text_box = false;
                    this.text_box = this.cam_thi.sms_content;
                    break;
                default:
                    this.text_box = "";
                    this.disable_text_box = true;
                    break;
            }
        },
        checkRole(claim) {
            if (this.permission.some(role => role === "quan-tri")) {
                return true;
            } else if (this.permission.some(role => role === claim)) {
                return true;
            } else {
                return false;
            }
        },
        saveFormatWarning(){
            if(this.text_box !="" && this.text_box !=null){
                this.isLoading = true;
                axios
                    .post('/api/v1/sms/saveFormatWarning', {id : this.chosen_format_id, sms_content: this.text_box})
                    .then((res)=>{
                        if(res.status == "success"){
                            alert("Lưu mẫu tin nhắn thành công!");
                        }
                        this.isLoading = false;
                    })
                    .catch((err) => {
                        this.isLoading = false;
                        alert("Thất bại! Có lỗi xảy ra!");
                    });
                
            }else{
                alert("Yêu cầu thay đổi không hợp lệ!")
            }
        }

    },
}

</script>
<style>
    .file_prototype{
        margin: 10px 15px 0px 15px;
    }
    .form-label{
        margin: 10px 15px;
    }
    .file_prototype:hover{
        text-decoration: underline;
    }
    #text_box{
        width: 100%;
        margin: 0px 15px;
    }
    #save_btn{
        margin: 10px 0px;
    }
</style>