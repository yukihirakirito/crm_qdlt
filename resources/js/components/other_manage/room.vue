<template>
  <div class="w-100">
    <loading :active.sync="is_loading" :can-cancel="false" :is-full-page="true">
    </loading>
    <div class="card w-100">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-2 mt-2">
            <label for="inputNameRoom">Tên phòng</label>
            <input
              class="form-control"
              type="text"
              name="inputNameRoom"
              id="inputNameRoom"
              v-model="searchData.room_name"
            />
          </div>
          <div class="col-sm-2 mt-2">
            <label for="inputTypeRoom">Loại phòng</label>
            <select
              name="inputTypeRoom"
              id="inputTypeRoom"
              class="form-control"
              v-model="searchData.room_type"
            >
              <option value="" selected>Tất cả</option>
              <option value="1">Phòng học</option>
              <option value="2">Giảng đường lý thuyết</option>
              <option value="3">Phòng máy tính</option>
              <option value="4">Phòng online</option>
              <option value="5">Phòng họp</option>
              <option value="6">Phòng tích hợp</option>
            </select>
          </div>
          <div class="col-sm-2 mt-2">
            <label for="inputAreaID">Khu giảng đường</label>
            <select
              name="inputAreaID"
              id="inputAreaID"
              class="form-control"
              v-model="searchData.area_id"
            >
              <option value="" disabled selected>Chọn khu giảng đường</option>
              <option
                v-for="(area, index) in listArea"
                :key="index"
                :value="area.id"
              >
                {{ area.area_name }}
              </option>
            </select>
          </div>
          <div class="col-sm-2 mt-2">
            <label for="inputIsInternal">Phòng nội bộ</label>
            <select
              name="inputIsInternal"
              id="inputIsInternal"
              class="form-control"
              v-model="searchData.is_internal"
            >
              <option value="" selected>Tất cả</option>
              <option value="1">Nội bộ</option>
              <option value="0">Không</option>
            </select>
          </div>
          <div class="col-sm-2 mt-2 d-flex align-items-end">
            <button
              @click="onclickSearch()"
              id="btnSearch"
              name="btnSearch"
              class="w-100 btn btn-info"
            >
              Tìm kiếm
            </button>
          </div>
          <div class="col-sm-2 mt-2 d-flex align-items-end">
            <button
              id="btnCreate"
              name="btnCreate"
              class="w-100 btn btn-success"
              @click="onclickAddRoom"
            >
              Tạo mới Phòng
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
            <table class="table table-striped">
              <thead>
                <tr class="table-primary">
                  <th>Tên phòng</th>
                  <th class="text-center">Sức chứa</th>
                  <th>Loại phòng</th>
                  <th class="text-center">Phòng nội bộ</th>
                  <th>Ngày bắt đầu hoạt động</th>
                  <th>Mô tả</th>
                  <th class="text-center">Hành động</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(room, index) in listRoom" :key="index">
                  <td>
                    {{ room.room_name }}
                  </td>
                  <td class="text-center">
                    {{ room.capacity }}
                  </td>
                  <td>
                    <p v-if="room.room_type == 1">Phòng học</p>
                    <p v-else-if="room.room_type == 2">Giảng đường lý thuyết</p>
                    <p v-else-if="room.room_type == 3">Phòng máy tính</p>
                    <p v-else-if="room.room_type == 4">Phòng online</p>
                    <p v-else-if="room.room_type == 5">Phòng họp</p>
                  </td>
                  <td class="text-center">
                    <p v-if="room.is_internal == 0">❌</p>
                    <p v-else>✔️</p>
                  </td>
                  <td>
                    {{ room.valid_from }}
                  </td>
                  <td>
                    {{ room.description }}
                  </td>
                  <td class="text-center">
                    <div class="group-btn">
                        <button
                          class="btn btn-sm btn-warning"
                          @click="onclickEditRoom(room)"
                        >
                          Sửa
                        </button>
                        <button
                          class="btn btn-sm btn-danger"
                          @click="onclickDeleteRoom(room)"
                        >
                          Xóa
                        </button>
                        <button
                          class="btn btn-sm btn-info"
                          @click="openModalAssetByRoom(room)"
                        >
                          Vật tư theo phòng
                        </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-12">
            <pagination
              :total-pages="pagination.total_page"
              :total="pagination.total"
              :per-page="pagination.per_page"
              :current-page="pagination.current_page"
              @pagechanged="onPageChange"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal tạo sửa phòng -->
    <div class="modal fade" id="RoomModal" tabindex="-1" role="dialog" aria-labelledby="RoomModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5>
              {{ cur_room.id == null ? "Tạo phòng" : "Sửa phòng" }}
            </h5>
            <button
              type="button"
              class="close"
              data-dismiss="modal"
              aria-label="Close"
            >
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="inputAreaID">Khu giảng đường</label>
                  <select
                    name="inputAreaID"
                    id="inputAreaID"
                    class="form-control"
                    v-model="cur_room.area_id"
                    required
                  >
                    <option value="" disabled selected>
                      Chọn khu giảng đường
                    </option>
                    <option
                      v-for="(area, index) in listArea"
                      :key="index"
                      :value="area.id"
                    >
                      {{ area.area_name }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <label for="inputNameRoom">Tên phòng</label>
                  <input
                    type="text"
                    class="form-control"
                    id="inputNameRoom"
                    placeholder="Tên phòng"
                    v-model="cur_room.room_name"
                    required
                  />
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <label for="inputCapacity">Sức chứa</label>
                  <input
                    type="text"
                    class="form-control"
                    id="inputCapacity"
                    placeholder="Sức chứa"
                    v-model="cur_room.capacity"
                  />
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <label for="inputTypeRoom">Loại phòng</label>
                  <select
                    name="inputTypeRoom"
                    id="inputTypeRoom"
                    class="form-control"
                    v-model="cur_room.room_type"
                  >
                    <option value="" disabled selected>Chọn loại phòng</option>
                    <option :value="type.id" v-for="type in roomTypes" :key="type.id">
                      {{ type.name }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <label for="inputDayActivity">Ngày bắt đầu hoạt động</label>
                  <input
                    type="date"
                    class="form-control"
                    id="inputDayActivity"
                    v-model="cur_room.valid_from"
                  />
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <label for="inputDescription">Mô tả</label>
                  <input
                    type="text"
                    class="form-control"
                    id="inputDescription"
                    placeholder="Mô tả"
                    v-model="cur_room.description"
                  />
                </div>
              </div>
              <div class="col-sm-12">
                <div class="form-group">
                  <div class="form-check pl-0 d-flex align-items-center">
                    <input type="checkbox" id="inputIsInternal" class="form-check-input ml-0 mt-0" v-model="cur_room.is_internal"> 
                    <label for="inputIsInternal" class="form-check-label ml-4">
                      Phòng nội bộ
                    </label>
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
            >
              Đóng
            </button>
            <button
              type="button"
              class="btn btn-primary"
              @click="
                cur_room.id == null ? onSubmitCreateRoom() : onSubmitEditRoom()
              "
            >
              Lưu
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- Room Assets Modal -->
    <div class="modal fade" id="roomAssetsModal" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header bg-gradient-info text-white">
            <h5 class="modal-title">
              Danh sách Vật tư - Phòng 
              <strong v-if="roomInfo">{{ roomInfo.name }}</strong>
            </h5>
            <button type="button" class="close text-white" data-dismiss="modal">
              <span>&times;</span>
            </button>
          </div>

          <div class="modal-body">
            <div class="card mb-3 border-0 shadow-sm">
              <div class="card-body py-2">
                <div class="row align-items-end">
                  <div class="col-md-3">
                    <label class="small font-weight-bold mb-1">Loại vật tư</label>
                    <select v-model="roomAssetsFilter.assetTypes" class="form-control form-control-sm">
                      <option value="">Tất cả</option>
                      <option v-for="t in assetTypes" :value="t.id" :key="t.id">{{ t.name }}</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                      <label class="small font-weight-bold mb-1">Trạng thái</label>
                      <select v-model="roomAssetsFilter.status" class="form-control form-control-sm">
                        <option value="">Tất cả</option>
                        <option v-for="s in statusList" :value="s.code" :key="s.code">{{ s.name }}</option>
                      </select>
                  </div>
                  <div class="col-md-3">
                    <button class="btn btn-primary btn-sm btn-block" @click="applyFilter">
                      Tìm
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <div v-if="is_loading" class="text-center py-5">
              <div class="spinner-border text-info" role="status" style="width: 3rem; height: 3rem;">
                <span class="sr-only">Đang tải...</span>
              </div>
              <p class="mt-3 text-muted">Đang tải dữ liệu vật tư...</p>
            </div>

            <!-- Empty State -->
            <div v-else-if="assetFilter.length === 0" class="text-center py-5">
              <div class="empty-state">
                <h5 class="text-muted">Không có vật tư nào</h5>
                <p class="text-muted">Phòng này chưa có vật tư hoặc không tìm thấy kết quả phù hợp</p>
              </div>
            </div>

            <!-- Assets Table -->
            <div v-else>
              <div class="table-responsive">
                <table class="table table-hover table-sm">
                  <thead class="thead-light">
                    <tr>
                      <th width="5%">STT</th>
                      <th width="10%">Mã vật tư</th>
                      <th width="25%">Tên vật tư</th>
                      <th width="10%">Loại vật tư</th>
                      <th width="10%">Trạng thái</th>
                      <th width="8%">Giá trị hiện tại</th>
                      <th width="10%">Ghi chú</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(asset, index) in assetFilter" :key="asset.id">
                      <td class="align-middle">{{ index + 1 }}</td>
                      <td class="align-middle">
                        <code class="text-primary font-weight-bold">{{ asset.sku }}</code>
                      </td>
                      <td class="align-middle">
                          <strong>{{ asset.name }}</strong>
                      </td>
                      <td class="align-middle">
                        <span>{{ asset.asset_type.name }}</span>
                      </td>
                      <td class="align-middle">
                        <span :class="['status-text', getStatusBadgeClass(asset.status)]">{{ getStatusText(asset.status) }}</span>
                      </td>
                      <td class="align-middle">
                        <div class="quantity-display">
                            {{ asset.current_value }} %
                        </div>
                      </td>
                      <td class="align-middle">
                        <strong class="text-info">{{  asset.note }}</strong>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Modal Footer -->
          <div class="modal-footer bg-light">
            <!-- <button type="button" class="btn btn-outline-success" @click="exportToExcel">
              <i class="fas fa-file-excel"></i> Xuất Excel
            </button>
            <button type="button" class="btn btn-outline-primary" @click="printList">
              <i class="fas fa-print"></i> In danh sách
            </button> -->
            <button type="button" class="btn btn-secondary" data-dismiss="modal">
              Đóng
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Pagination from "../paginate";
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";

const typesUrl = '/api/v1/assets/asset-types';
const statusListUrl = '/api/v1/assets/status-list';
export default {
  components: {
    pagination: Pagination,
    Loading,
  },
  data() {
    return {
      pagination: {
        path: "",
        total: 0,
        current_page: 0,
        per_page: 0,
        total_page: 0,
      },
      assetTypes: [],
      statusList: [],
      searchData: {
        room_name: "",
        capacity_min: "",
        capacity_max: "",
        room_type: "",
        area_id: "",
        is_internal: "",
        valid_from: "",
        page: 1,
      },
      roomTypes: [],
      listRoom: [],
      listArea: [],
      is_loading: false,
      cur_room: {
        id: null,
        area_id: "",
        room_name: "",
        room_type: "",
        description: "",
        capacity: "",
        is_internal: "",
        valid_from: "",
      },
      listAsset: [],
      privileged: false,
      assets: [],
      assetFilter: [],
      roomAssetsFilter: {
        assetTypes: "",
        status: "",
      },
      roomInfo: '',
    };
  },
  created() {
    this.getListRoom();
    this.getListArea();
    this.checkUserPermission();
    this.getListAsset();
    this.getStatusList();
  },
  methods: {
    async checkUserPermission(){
      const res = await axios.get("/api/v1/other_manage/checkUserPermission", {params: {role_id : 50}});
      this.privileged = res;
    },
    getListArea() {
      axios
        .get("/api/v1/other_manage/getListArea")
        .then((res) => {
          this.listArea = res.listArea;
        })
        .catch((err) => {
          this.listArea = [];
          alert("Thất bại! Có lỗi xảy ra!");
        });
    },
    getListRoom() {
      axios
        .get("/api/v1/other_manage/getListRoom", { params: this.searchData })
        .then((res) => {
          this.listRoom = res.rooms.data;
          this.roomTypes = res.room_types;
          let url_from = new URL(res.rooms.first_page_url);
          let url_to = new URL(res.rooms.last_page_url);
          var total_page =
            parseInt(url_to.searchParams.get("page")) -
            parseInt(url_from.searchParams.get("page")) +
            1;
          this.pagination = {
            path: res.rooms.path,
            total: res.rooms.total,
            current_page: res.rooms.current_page,
            per_page: parseInt(res.rooms.per_page),
            total_page: total_page,
          };
          this.is_loading = false;
        })
        .catch((err) => {
          this.is_loading = false;
          console.log(err);
          this.listRoom = [];
          alert("Thất bại! Có lỗi xảy ra!");
        });
    },
    getListAsset() {
      console.log('getListAsset');
      axios.get(typesUrl)
      .then((res) => {
        this.assetTypes = res.data;
        console.log('res' + res);
      })
      .catch((err) => {
        console.error('getAssetTypes error', err);
      })
      .finally(() => {
        this.is_loading = false;
      });
    },
    onPageChange(page) {
      this.searchData.page = page;
      this.getListRoom();
      this.pagination.pagination = page;
    },
    /**
     * handle sự kiện click vào nút thêm phòng
     */
    onclickAddRoom() {
      this.cur_room = {
        id: null,
        area_id: "",
        room_name: "",
        room_type: "",
        description: "",
        capacity: "",
        is_internal: "",
        valid_from: "",
      },
      $("#RoomModal").modal("show");
    },
    /**
     * handle sự kiện click vào nút sửa phòng
     */
    onclickEditRoom(room) {
      this.cur_room = room;
      $("#RoomModal").modal("show");
    },
    /**
     * handle sự kiện click vào nút xóa phòng
     */
    onclickDeleteRoom(room) {
      this.cur_room = room;
      if (confirm("Bạn có chắc chắn muốn xóa phòng này?")) {
        this.deleteRoom(room.id);
      }
    },
    /**
     * handle sự kiện click vào nút tìm kiếm
     */
    onclickSearch() {
      this.is_loading = true;
      this.searchData.page = 1;
      this.getListRoom();
    },
    /**
     * api tạo phòng
     */
    createRoom() {
      this.is_loading = true;
      axios
        .post("/api/v1/other_manage/createdRoom", this.cur_room)
        .then((res) => {
          this.getListRoom();
          this.is_loading = false;
          $("#RoomModal").modal("hide");
          alert("Thêm mới thành công");
        })
        .catch((err) => {
          this.is_loading = false;
          alert("Thất bại! Có lỗi xảy ra!");
          console.log(err);
        });
    },
    /**
     * api sửa phòng
     */
    editRoom() {
      this.is_loading = true;
      axios
        .put("/api/v1/other_manage/editRoom/" + this.cur_room.id, this.cur_room)
        .then((res) => {
          this.getListRoom();
          this.is_loading = false;
          $("#RoomModal").modal("hide");
          alert("Sửa thành công");
        })
        .catch((err) => {
          this.is_loading = false;
          alert("Thất bại! Có lỗi xảy ra!");
          console.log(err);
        });
    },
    /**
     * api xóa phòng
     */
    deleteRoom(id) {
      axios.delete(`/api/v1/other_manage/deleteRoom/${id}`).then((res) => {
        this.getListRoom();
        alert("Xóa thành công");
      });
    },
    validateData() {
      if (this.cur_room.area_id == null || this.cur_room.area_id == "") {
        alert("Bạn chưa chọn khu giảng đường");
        return 0;
      }
      if (this.cur_room.room_name.length < 2) {
        alert("Tên phòng phải có ít nhất 2 ký tự");
        return 0;
      }
      if (this.cur_room.capacity == null || this.cur_room.capacity == "") {
        alert("Sức chứa không được để trống");
        return 0;
      }
      if (this.cur_room.room_type == null || this.cur_room.room_type == "") {
        alert("Bạn chưa chọn loại phòng");
        return 0;
      }
      if (this.cur_room.valid_from == null || this.cur_room.valid_from == "") {
        alert("Bạn chưa chọn ngày bắt đầu hoạt động");
        return 0;
      }
      if (this.cur_room.description.length < 5) {
        alert("Mô tả phải có ít nhất 5 ký tự");
        return 0;
      }
    },
    onSubmitCreateRoom() {
      if (this.validateData() == 0) return;
      this.createRoom();
    },
    onSubmitEditRoom() {
      if (this.validateData() == 0) return;
      this.editRoom();
    },
    openModalAssetByRoom(room) {
      this.getListAssetByRoom(room.id);
      this.cur_room = room;
      $("#roomAssetsModal").modal("show");
    },
    async getListAssetByRoom(id) {
      if (id == null) return alert("Không tìm thấy phòng.");
      this.assets = [];
      this.is_loading = true;
      await axios.get(`/api/v1/assets/by-room`, {params: {room_id: id}})
      .then((res) => {
        this.assets = res.data;
        this.assetFilter = this.assets;
      })
      .catch((err) => {
        console.log(err);
      })
      .finally(() => {
        this.is_loading = false;
      });
    },
    applyFilter() {
      this.is_loading = true;
      this.assetFilter = this.assets;
      console.log(this.roomAssetsFilter, this.assetFilter);
      
      if (this.roomAssetsFilter.status) {
        this.assetFilter = this.assetFilter.filter((asset) => {
          return asset.status === this.roomAssetsFilter.status;
        });
      }
      if (this.roomAssetsFilter.assetTypes) {
        this.assetFilter = this.assetFilter.filter((asset) => {
          return asset.asset_type_id === this.roomAssetsFilter.assetTypes;
        });
      }
      setTimeout(() => {
        this.is_loading = false;
      }, 1000);
    },
    getStatusBadgeClass(status) {
      const classes = {
        available: 'badge badge-success',
        in_use: 'badge badge-primary',
        maintenance: 'badge badge-warning',
        damaged: 'badge badge-danger',
        disposed: 'badge badge-secondary'
      };
      return classes[status] || 'badge badge-secondary';
    },
    getStatusText(status) {
      const texts = {
        available: 'Sẵn sàng',
        in_use: 'Đang dùng',
        maintenance: 'Bảo trì',
        damaged: 'Đã hỏng',
        disposed: 'Đã thanh lý'
      };
      return texts[status] || status;
    },
    exportToExcel() {
      alert('Đang xuất Excel...');
      // Implement export functionality
    },
    printList() {
      alert('Đang chuẩn bị in...');
      // Implement print functionality
    },
    async getStatusList() {
      try {
          const response = await axios.get(statusListUrl);
          this.statusList = response.data;
      } catch (err) {
          console.error('getStatusList error', err);
      }
    },
  },
};
</script>

<style scoped>
.checkBoxCustom {
  height: 10px;
  margin: 26px 0 0 4px;
}
.group-btn {
  display: flex;
  gap: 5px;
  justify-content: center;
}
</style>

