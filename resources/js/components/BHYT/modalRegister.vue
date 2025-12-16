<template>
<div class="box">
  <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="true"></loading>
  <div class="modal-body">
    <div class="row">
      <div class="col-xl-5 mb-3">
        <div class="card">
          <div class="card-body">
            <div class="form-group">
              <b-form-group
                id="input-group-1"
                label="Sinh viên"
                label-for="term-sv"
                class="mt-2"
              >
                <b-form-input
                  id="term-sv"
                  disabled
                  v-model="student.full_name"
                  placeholder="Họ tên sinh viên"
                  size="md"
                ></b-form-input>
              </b-form-group>
              <b-form-group
                id="input-group-1"
                label="Mã số sinh viên"
                label-for="term-account"
                class="mt-2"
              >
                <b-form-input
                  id="term-account"
                  disabled
                  v-model="student.student_code"
                  size="md"
                ></b-form-input>
              </b-form-group>
              <b-form-group
                id="input-group-1"
                label="Số điện thoại"
                label-for="term-sdt"
                class="mt-2"
              >
                <b-form-input
                  id="term-sdt"
                  disabled
                  v-model="student.phone"
                  type="number"
                  size="md"
                ></b-form-input>
              </b-form-group>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-7">
        <div class="row">
          <div class="card px-3 w-100">
            <div class="card-body">
              <div class="row">
                <div class="w-100">
                  <b-list-group>
                    <b-row 
                      v-for="(step, index) in list_step"
                      :key="index" class="d-flex w-100 pt-3 pb-3 font-weight-bold ml-0"
                      :class="step.class"
                    >
                      <b-col sm="2">Step {{ step.step }}</b-col>
                      <b-col sm="5">{{ step.name }}</b-col>
                      <b-col sm="2">{{ step.staff_login }}</b-col>
                      <b-col sm="2">{{ step.processed_time }}</b-col>
                      <b-col sm="1" v-if="step.checkIconStep">
                        <i class="fas fa-check text-primary"></i>
                      </b-col>
                      <b-col sm="1" style="margin-left: 1px" v-else></b-col>
                    </b-row>
                  </b-list-group>
                </div>
                <br />
                <a
                  :href="'/admin/bhyt/available-periods-logs?id=' + orderData.id"
                  target="_blank"
                  class="w-100 btn btn-secondary"
                >
                  Xem lịch sử xử lý 
                </a>
              </div>
              <br />
              <hr />
              <div class="row">
                <form action="" class="w-100">
                  <div class="form-group">
                    <label for="action-status" class="col-form-label"
                      >Hành động:
                    </label>
                    <b-form-select v-model="process_action" :options="options.action"></b-form-select>
                  </div>
                  <div class="form-group">
                    <label for="note-text" class="col-form-label">Ghi chú nội bộ:</label>
                    <button
                      @click="update_note = true"
                      v-if="!update_note"
                      type="button"
                      class="btn btn-outline-secondary w-100"
                    >
                      <div class="w-100 text-left">
                        Nội dung: {{ orderData.internal_note }}
                      </div>
                      <br />
                      <small class="w-100 text-center text-danger">
                        <i>(Click để update ghi chú mới)</i>
                      </small>
                    </button>
                    <div v-else>
                      <textarea
                        class="form-control"
                        id="note-text"
                        v-model="orderData.internal_note"
                      ></textarea>
                    </div>
                  </div>
                  <div class="form-group">
                    <label for="note-text" class="col-form-label">
                      Ghi chú cho sinh viên
                      <small class="text-danger font-weight-bold font-italic">
                        (Dành cho sinh viên đọc)
                      </small>:
                    </label>
                    <textarea
                      v-if="process_action == -1"
                      class="form-control"
                      id="note-text"
                      v-model="orderData.cancel_note"
                    ></textarea>
                    <textarea
                      v-else
                      class="form-control"
                      id="note-text"
                      v-model="orderData.staff_note"
                    ></textarea>
                  </div>
                  <div class="form-group">
                    <label for="note-text" class="col-form-label">
                      Ghi chú của sinh viên
                    </label>
                    <textarea
                      class="form-control"
                      id="student-propose"
                      v-model="orderData.student_note"
                      disabled
                    ></textarea>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


  <div class="modal-footer">
    <button
      type="button"
      class="btn btn-secondary"
      data-dismiss="modal"
      @click="closeModal"
    >
      Close
    </button>
    <button type="button"
      v-if="showProcessBtn"
      class="btn btn-primary"
      :disabled="payment_status != 3"
      @click="onclickSubmitProgress"
    >
      Xác nhận 
    </button>
  </div>
</div>
</template>
<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
export default {
  props:["bhytId"],
  components: {
    Loading
  },
  data() {
    return {
      bhyt_register_id: null,
      isLoading : false,
      payment_status : 0,
      student: {
        full_name: "",
        student_code: "",
        phone: "",
      },
      orderData:{
        id : null,
        status: 0,
        internal_note: "",
        staff_note: "",
        student_note: "",
        cancel_note: ""
      },
      process_action: 1,
      search: {
        fullname: "",
        student_code: null,
        telephone: null,
        status_login:null
      },
      list_step: [
        { id: 1, name: "Xác nhận và bắt đầu thực hiện", step: 1, class: "", checkIconStep:false, staff_login:"", processed_time:"" },
        { id: 2, name: "Hoàn thành yêu cầu", step: 2, class: "", checkIconStep:false, staff_login:"", processed_time:"" },
        { id: 100, name: "Close", step: 3, class: "", checkIconStep:false, staff_login:"", processed_time:"" },
      ],
      list_step: [],
      update_note: false,
      options: {
        list_term:[],
        action: [
          { value: 1,  text: 'Xử lý dịch vụ' },
          { value: -1, text: 'Hủy dịch vụ' },
          { value: 2,  text: 'Cập nhật ghi chú' },
        ],
      },
    };
  },
  watch : {
    "bhytId" : function(){
      if(!this.bhytId) return;
      this.bhyt_register_id = this.bhytId;
    },
    "bhyt_register_id" : function(){
      if(!this.bhyt_register_id) return;
      this.getBhytDetail();
    },
  },
  computed:{
    showProcessBtn: function(){
      if(this.orderData.status < 0) return false;
      if(this.orderData.status == 100) return false;
      return true;
    }
  },
  methods: {
    getBhytDetail(){
      this.isLoading = true;
      axios
        .get("/api/v1/bhyt-api/getBhytDetail", { params: {id : this.bhyt_register_id}})
        .then((res) => {
          this.student = res.student_data;
          this.list_step = res.list_step;
          this.orderData = res.order_data;
          this.payment_status = res.payment_status;
          this.isLoading = false;
        })
        .catch((err) => {
          this.isLoading = false;
        });
    },
    closeModal() {
      this.bhyt_register_id = null;
      this.$emit("closeModal", false);
    },
 
    onclickSubmitProgress() {
      if (this.process_action === -1) {
        if(!this.checkNoteCancel()) {
          alert("Vui lòng thêm ghi chú cho cán bộ và sinh viên!");
          return;
        };
        this.orderData.staff_note = this.orderData.cancel_note;
      }
      if (confirm("Xác nhận thực hiện hành động?")) {
        this.processOrderBhyt();
      }
      return; 
    },
    checkNoteCancel(){
      if(this.orderData.cancel_note == undefined)   return false;
      if(this.orderData.cancel_note == null)        return false;
      if(this.orderData.cancel_note.length == 0 )   return false;
      return true;
    },
    /**
     * @description: thực hiện hủy đơn đăng ký bảo hiểm y tế
     * @param id : id của sinh viên cần hủy đơn 
     */
    processOrderBhyt() {
      this.isLoading = true;
      let data = {
        orderData : this.orderData,
        action : this.process_action
      };
      axios
        .post("/api/v1/bhyt-api/processOrderBhyt", data)
        .then((res) => {
          alert(res.message);
          this.getBhytDetail();
          this.isLoading = false;
        })
        .catch((err) => {
          this.isLoading = false;
        });
    },
  },
};
</script>
<style lang="css" scoped>
.cancelStatus {
  background:#e2e3e5;
}
.closeStatus {
  background:#d4edda;
}
.activeStatus {
  background:#fff3cd;
}
.custom-padding {
  padding: 0 15px 0 15px;
}
</style>
