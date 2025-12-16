<template>
  <div class="w-100">
    <loading
      :active.sync="is_loading"
      :can-cancel="false"
      :is-full-page="true"
    ></loading>

    <div class="card w-100">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <!-- Table -->
            <table class="mt-3 table table-striped table-hover table-bordered">
              <thead>
                <tr class="table-primary">
                  <th class="text-center">Ca học</th>
                  <th class="text-center">Thời gian bắt đầu</th>
                  <th class="text-center">Thời gian kết thúc</th>
                  <th class="text-center">Hành động</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(slot, index) in listSlot" :key="index">
                  <td class="text-center">
                    {{ slot.slot_id }}
                  </td>
                  <td class="text-center">
                    {{ slot.slot_start }}
                  </td>
                  <td class="text-center">
                    {{ slot.slot_end }}
                  </td>
                  <td class="text-center">
                    <button class="btn btn-warning pr-1 mx-2" @click="onclickEditSlot(slot)">
                      <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                    <button class="btn btn-danger pr-1 mx-2" @click="deleteSlot(slot.id)">
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </td>
                </tr>
                <tr class="text-center">
                  <button class="btn btn-success my-2 pr-1 mx-2" @click="onclickEditSlot()">
                    <i class="fa-solid fa-plus"></i>
                  </button>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Modal tạo sửa phòng -->
    <div class="modal fade" id="SlotModal" tabindex="-1" role="dialog" aria-labelledby="SlotModalLabel"
      aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5>
              {{ cur_slot.id == null ? "Tạo ca học" : "Sửa ca học" }}
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-sm-2">
                <div class="form-group">
                  <label for="inputSlotEnd">Ca học</label>
                  <input type="number" class="form-control" v-model="cur_slot.slot_id" :disabled="cur_slot.id">
                </div>
              </div>
              <div class="col-sm-5">
                <div class="form-group">
                  <label for="inputSlotStart">Thời gian bắt đầu</label>
                  <input type="time" class="form-control" id="inputSlotStart" v-model="cur_slot.slot_start">
                </div>
              </div>
              <div class="col-sm-5">
                <div class="form-group">
                  <label for="inputSlotEnd">Thời gian kết thúc</label>
                  <input type="time" class="form-control" id="inputSlotEnd" v-model="cur_slot.slot_end">
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">
              Đóng
            </button>
            <button 
              type="button" class="btn btn-primary"
              @click="
                cur_slot.id == null ? onSubmitCreateSlot() : onSubmitEditSlot()
              "
            >
              Lưu
            </button>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script>
// Import component
import Loading from "vue-loading-overlay";
// Import stylesheet
import "vue-loading-overlay/dist/vue-loading.css";
export default {
  components: {
    Loading,
  },
  data() {
    return {
      is_loading: false,
      listSlot: [],
      cur_slot: {
        id: null,
        slot_start: "",
        slot_end: "",
        slot_id: "",
      },
      privileged : false,
    }
  },
  created() {
    this.checkUserPermission();
    this.getListSlot();
  },
  methods: {
    async checkUserPermission(){
      const res = await axios.get("/api/v1/other_manage/checkUserPermission", {params: {role_id : 1}});
      this.privileged = res;
    },
    /**
     * get list slot
     */
    getListSlot() {
      axios.get("/api/v1/other_manage/slot/list")
      .then((res) => {
        this.listSlot = res.listSlot;
        this.isLoading = false;
      })
      .catch((err) => {
        this.listSlot = [];
        alert("Thất bại! Có lỗi xảy ra!");
      });
    },
    /**
     * api sửa ca học
     */
    editSlot() {
      this.is_loading = true;
      axios
        .put("/api/v1/other_manage/slot/edit/" + this.cur_slot.slot_id, this.cur_slot)
        .then((res) => {
          this.getListSlot();
          this.is_loading = false;
          $("#SlotModal").modal("hide");
          alert("Sửa thành công");
        })
        .catch((err) => {
          this.is_loading = false;
          alert(err.message);
          console.log(err);
        });
    },
    /**
     * api tạo ca học
     */
     createSlot() {
      this.is_loading = true;
      axios
        .post("/api/v1/other_manage/slot/create"
          , this.cur_slot
        )
        .then((res) => {
          this.is_loading = false;
          $("#SlotModal").modal("hide");
          alert("Tạo ca học mới thành công");
          this.getListSlot();
        })
        .catch((err) => {
          this.is_loading = false;
          alert(err.message);
          console.log(err);
        });
    },
    /**
     * api xóa ca học
     */
    deleteSlot(id) {
      if (!confirm("Bạn có chắc chắn muốn xóa ca học này không?")) return;
      this.is_loading = true;
      axios
        .delete("/api/v1/other_manage/slot/delete/" + id)
        .then((res) => {
          this.is_loading = false;
          alert("Xóa ca học thành công");
          this.getListSlot();
        })
        .catch((err) => {
          this.is_loading = false;
          alert(err.message);
          console.log(err);
        });
    },
    onclickEditSlot(slot) {
      this.cur_slot = {
        id: null,
        slot_start: "",
        slot_end: "",
        slot_id: "",
      };
      if (slot) this.cur_slot = slot;
      $("#SlotModal").modal("show");
    },
    validateData() {
      if (this.cur_slot.slot_start == null || this.cur_slot.slot_start == "") {
        alert("Thời gian bắt đầu không được để trống");
        return 0;
      }
      if (this.cur_slot.slot_end == null || this.cur_slot.slot_end == "") {
        alert("Thời gian kết thúc không được để trống");
        return 0;
      }
      if (this.cur_slot.slot_start > this.cur_slot.slot_end) {
        alert("Thời gian bắt đầu phải nhỏ hơn thời gian hết thúc");
        return 0;
      }
    },
    onSubmitEditSlot() {
      if (this.validateData() == 0) return;
      this.editSlot();
    },
    onSubmitCreateSlot() {
      if (this.validateData() == 0) return;
      this.createSlot();
    },
  },
}
</script>

<style scoped>

</style>