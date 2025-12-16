<template>
    <form class="p-3">
        <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="true">
        </loading>
        <div class="form-outline mb-4">
            <label for="list_name">Tên danh sách</label>
            <input type="text" id="list_name" name="list_name" class="form-control" v-model="formData.list_name" />
        </div>
        <div class="form-outline mb-4">
            <label for="description">Mô tả</label>
            <textarea class="form-control" id="description" name="description" rows="2"
                v-model="formData.description"></textarea>
        </div>

        <div class="form-outline mb-4">
            <label for="owner_type">Người nhận</label>
            <select name="owner_type" id="owner_type" class="form-control" data-live-search="true"
                v-model="formData.owner_type">
                <option :value="null" selected>Chọn người nhận</option>
                <option :value="1">Phụ huynh</option>
                <option :value="0">Học sinh</option>
            </select>
        </div>

        <div class="form-outline mb-4">
            <label for="category_id">Loại tin nhắn</label>
            <select class="form-control" name="category_id" id="category_id" 
            v-model="formData.sms_category">
                <option :value="null" disabled selected>Chọn loại tin nhắn</option>
                <option v-for="category in sms_category" :key="category.id" :value="category.id">
                    {{ category.category_name }}
                </option>
                <option :value="4">Tin nhắn vãng lai</option>
            </select>
        </div>

        <div class="form-outline mb-4">
            <label for="format_sms_content">Mẫu tin nhắn</label>
            <select class="form-control" name="format_sms_content" id="format_sms_content" 
            v-model="formData.sms_format" :disabled="!formData.sms_category" >
                <option :value="null" selected>Không sử dụng mẫu tin nhắn có sẵn</option>
                <option v-for="format in format_by_category" :key="format.id" :value="format">
                    {{ format.sms_content }}
                </option>
            </select>
        </div>

        <div class="form-outline mb-4" v-if="formData.sms_format == null && formData.sms_category != null && formData.sms_category != 4 ">
            <label for="sms_prototype">Định dạng tin nhắn</label>
            <textarea name="sms_prototype" class="form-control" id="sms_prototype" cols="55" rows="5"
            placeholder="Xin chào {student_fullname}!
Hiện tại bạn đang có mã sinh viên là {student_code}, bạn có chắc là bạn không muốn thay đổi số điện thoại {student_telephone} của mình." 
            v-model="formData.sms_prototype" :disabled="disabled_prototype"></textarea>
        </div>
        <div class="form-outline mb-4" v-else-if="formData.sms_format == null && formData.sms_category == 4 ">
            <label for="sms_prototype">Định dạng tin nhắn</label>
            <textarea name="sms_prototype" class="form-control" id="sms_prototype" cols="55" rows="5"
            placeholder="Xin chào {student_fullname}!
Hiện tại bạn chưa có tài khoản sinh viên. Hãy đến phòng cộng tác sinh viên để tạo ngay nhé!" 
            v-model="formData.sms_prototype" :disabled="disabled_prototype"></textarea>
        </div>
        <div class="form-outline mb-4" v-else>
            <label for="sms_prototype">Định dạng tin nhắn</label>
            <textarea name="sms_prototype" class="form-control" id="sms_prototype" cols="55" rows="5"
            :disabled="disabled_prototype" v-model="formData.sms_prototype"></textarea>
        </div>
        
        <div class="file_prototype" v-if="formData.sms_category">
            <b-icon stacked icon="file-earmark-arrow-down-fill" variant="info" style="width:13px"></b-icon>
            <a :href="href_template" class="download_template">Template mẫu</a>
        </div>

        <div class="form-outline mb-4">
            <label for="excel_file">Chọn file tải lên 
                <span style="color:red">(*) Lưu ý file tải lên bắt buộc phải bao gồm các trường trong file Template mẫu</span>
            </label>
            <input type="file" class="form-control" id="excel_file" name="excel_file" @change="changeFile" accept=".xlsx"/>
        </div>

        <div class="d-flex flex-row-reverse">
            <button type="button" class="btn btn-primary" @click="importSmsData()">Import danh sách</button>
        </div>
    </form>
</template>
<script>
import * as XLSX from 'xlsx/xlsx.mjs';
import stringInject from '../../plugins/stringInject';
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
export default {
    props: ['sms_category', 'format_list', 'check_admin'],
    components: {
        Loading,
    },
    data() {
        return {
            isLoading: false,
            format_by_category: [],
            formData: {
                list_name: null,
                description: "",
                sms_category: null,
                sms_format: null,
                sms_prototype : "",
                role: null,
                file: File,
                array_student_code: [],
                dataInput:[],
                owner_type: null
            },
            disabled_prototype: true,
            listTelco: [],
            telco_code: [],
            href_template: null,
        }
    },
    created() {
        this.getListTelco();
    },
    watch: {
        "formData.sms_category": function(){
            if(this.formData.sms_category !== null){
                this.formData.sms_format == null;
                this.format_by_category = this.format_list[this.formData.sms_category];
            }
            if(this.formData.sms_format == null){
                this.disabled_prototype = false;
            }else{
                this.disabled_prototype = true;
            }
        },
        "formData.sms_format": function(newData) {
            if(this.formData.sms_format != null){
                this.formData.sms_prototype = this.formData.sms_format['sms_content'];
                this.disabled_prototype = true;
            }else{
                this.formData.sms_prototype = "";
                this.disabled_prototype = false;
            }
        }
    },
    updated(){
        this.getHref();
    },
    methods: {
        getListTelco(){
            axios
                .get("/api/v1/sms/getListTelco")
                .then((res) => {
                    this.listTelco = res;
                    for(let i=0; i<this.listTelco.length;i++){
                        this.telco_code[this.listTelco[i]['number']] = this.listTelco[i]['code'];
                    }
                });
        },
        getHref(){
            // if(this.formData.sms_format != null && this.formData.sms_format.file_name != ""){
            //     this.href_template = "/storage/" + this.formData.sms_format.file_name;
            // } else {
                if(this.formData.sms_category == 4){
                    this.href_template = window.location.origin + "/example/sms/mau_tin_nhan_vang_lai.xlsx";
                }else{
                    this.href_template = window.location.origin + "/example/sms/mau_tin_nhan_co_ban.xlsx";
                }
            // }
        },
        changeFile(event) {
            this.formData.array_student_code = [];
            this.file = null;
            this.file = event.target.files ? event.target.files[0] : null;
            if (this.file) {
                let reader = new FileReader();

                reader.onload = (e) => {
                    let bstr = e.target.result;
                    let wb = XLSX.read(bstr, { type: 'binary' });
                    let wsname = wb.SheetNames[0];
                    let ws = wb.Sheets[wsname];
                    let data = XLSX.utils.sheet_to_json(ws, { header: true });
                    this.formData.dataInput = data;
                    for(let i=0; i < data.length; i++){
                        this.formData.array_student_code.push(data[i].student_code);
                    }
                }
                reader.readAsBinaryString(this.file);
            }
        },
        formatForm() {
            if (this.formData.sms_category == null || 
                this.formData.list_name == null || 
                this.formData.owner_type==null || 
                this.formData.dataInput == []
            ) {
                return false
            } else {
                return true;
            }
        },
        importSmsData() {
            if (this.formatForm()) {
                this.isLoading = true;
                try {
                    if(this.formData.sms_category != 4){
                        axios
                        .post("/api/v1/sms/fillDataStudent",this.formData)
                        .then((res)=>{
                            for(let i=0; i< this.formData.dataInput.length; i++){
                                let student_code = this.formData.dataInput[i].student_code;
                                if(res.hasOwnProperty(student_code) && res[student_code]['user'] != null){
                                    this.formData.dataInput[i].student_fullname = res[student_code]['student_name'];
                                    this.formData.dataInput[i].student_telephone = res[student_code]['phone'];
                                    this.formData.dataInput[i].telco = res[student_code]['telco'];
                                    this.formData.dataInput[i].sms_content =  stringInject(this.formData.sms_prototype,this.formData.dataInput[i]);
                                    this.formData.dataInput[i].warning_id =null;
                                }else{
                                    this.formData.dataInput[i].student_fullname = "";
                                    this.formData.dataInput[i].student_telephone = "";
                                    this.formData.dataInput[i].telco = "";
                                    this.formData.dataInput[i].sms_content =  stringInject(this.formData.sms_prototype,this.formData.dataInput[i]);
                                    this.formData.dataInput[i].warning_id =null;
                                }
                            }
                            return this.formData;
                        })
                        .then((res)=>{
                            axios
                            .post("/api/v1/sms/importDataSms", res)
                            .then((res)=>{
                                if(res['status']){
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Thành công',
                                        html: res['notification'],
                                        confirmButtonText: 'OK'
                                    }).then(() => window.location.reload());
                                }
                            });
                            this.isLoading = false;
                        })
                        .catch((err) => {
                            this.isLoading = false;
                            console.log(err);
                            Swal.fire({ icon: 'error', title: 'Lỗi', html: 'Thất bại! Có lỗi xảy ra!', confirmButtonText: 'Đóng' });
                        });
                    }else{
                        for(let i= 0; i < this.formData.dataInput.length; i++){
                            // Lấy 3 số đầu trong số điện thoại của sinh viên
                            if(this.formData.dataInput[i].student_telephone != undefined){
                                let number = this.formData.dataInput[i].student_telephone.slice(0,3);
                                this.formData.dataInput[i].telco = this.telco_code[number];
                                this.formData.dataInput[i].sms_content =  stringInject(this.formData.sms_prototype,this.formData.dataInput[i]);
                                this.formData.dataInput[i].warning_id =null;
                            }else{
                                this.formData.dataInput[i].telco = "";
                                this.formData.dataInput[i].sms_content =  stringInject(this.formData.sms_prototype,this.formData.dataInput[i]);
                                this.formData.dataInput[i].warning_id = null;
                            }
                        }
                        axios
                            .post("/api/v1/sms/importDataSms", this.formData)
                            .then((res)=>{
                                if(res['status']){
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Thành công',
                                        html: res['notification'],
                                        confirmButtonText: 'OK'
                                    }).then(() => window.location.reload());
                                };
                                this.isLoading = false;
                            })
                            .catch((err) => {
                                this.isLoading = false;
                                Swal.fire({ icon: 'error', title: 'Lỗi', html: 'Thất bại! Có lỗi xảy ra!', confirmButtonText: 'Đóng' });
                            });
                    }
                }catch(e){
                    this.isLoading = false;
                    console.log(e);
                    Swal.fire({ icon: 'error', title: 'Lỗi', html: 'Import file thất bại!', confirmButtonText: 'Đóng' });
                }
 
            } else {
                Swal.fire({ icon: 'warning', title: 'Thiếu thông tin', html: 'Hãy điền đầy đủ các trường thông tin', confirmButtonText: 'OK' })
            }
        },
    }
}

</script>
<style>
.form-check-input {
    margin-left: 10px;
}

#excel_file {
    height: 37px;
}
.file_prototype:hover .download_template{
    cursor: pointer;
    color: rgb(1, 1, 175);
    text-decoration: underline;
}
.download_template{
    font-size: 12px;
    color: #007bff;
}
</style>