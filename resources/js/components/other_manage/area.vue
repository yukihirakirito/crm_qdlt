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
            <h2 class="mt-2 blue">
              Danh sách khu
            </h2>

            <!-- Modal created -->
            <!-- Button trigger modal -->
            <button 
              type="button"
              class="btn btn-primary"
              data-toggle="modal"
              data-target="#exampleModal"
              v-if="privileged"
              @click="onclickAddArea()"
              >
              Thêm khu
            </button>

            <!-- Table Area -->
            <table class="mt-3 table table-sm table-bordered">
              <thead>
                <tr class="table-primary">
                  <th class="text-center" scope="col">Area</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(area, index) in listArea" :key="index">
                  <th scope="row">{{ area.area_name }}</th>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div
      class="modal fade"
      id="ModalCreated"
      tabindex="-1"
      role="dialog"
      aria-labelledby="ModalCreatedTitle"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Thêm 1 khu mới</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label>Tên khu</label>
              <input type="text" v-model="area_name" class="form-control" placeholder="Fill data">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Quay lại</button>
            <button
              type="button"
              class="btn btn-primary"
                @click="createArea()"
            >
              Thêm khu mới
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
      listArea: [],
      area_name: "",
      privileged: false,
    }
  },
  created() {
    /**
     * get list area at initialization
     */
    this.getListArea();
    this.checkUserPermission();
  },
  methods: {
    async checkUserPermission(){
      const res = await axios.get("/api/v1/other_manage/checkUserPermission", {params: {role_id : 1}});
      this.privileged = res;
    },
    /**
     * get list area
     */
    getListArea() {
      axios.get("/api/v1/other_manage/getListArea")
      .then((res) => {
        this.listArea = res.listArea;
        this.isLoading = false;
      })
      .catch((err) => {
        this.listArea = [];
        alert("Thất bại! Có lỗi xảy ra!");
      });
    },
    /**
     * handle sự kiện click vào nút thêm khu
     */
    onclickAddArea() {
      this.area_name = ""
      $("#ModalCreated").modal("show");
    },
    /**
     * api tạo khu
     */
    createArea() {
      this.is_loading = true;
      axios
        .post("/api/v1/other_manage/createdArea", {
          area_name: this.area_name,
        })
        .then((response) => {
          // Get lại danh sách khu
          this.getListArea();
          alert("Tạo mới khu thành công !!!");
          this.is_loading = false;
          $("#ModalCreated").modal("hide");
        })
        .catch((err) => {
          this.is_loading = false;
          // alert("Thất bại! Có lỗi xảy ra!");
        });
    }
  },
}
</script>

<style scoped>

</style>
