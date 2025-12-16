<template>
  <div class="w-100">
    <loading :active.sync="isLoading" :can-cancel="true" :is-full-page="true" />
    <div class="row">
      <div class="col-sm-12">
        <div class="card-body">
          <div class="row">
            <div class="col-sm-3">
              <label for="keyWord">Mã sinh viên</label>
              <input
                name="keyWord"
                id="keyWord"
                v-model="filter.key_word"
                type="text"
                class="form-control key-word-input"
                placeholder="Lọc dữ liệu bằng mã sinh viên"
                aria-label="Từ khoá"
              />
            </div>
            <div class="col-sm-3">
              <label for="academicYear">Khung đào tạo</label>
              <b-form-select 
                v-model="filter.curriculum_id"
                :options="curriculums"
                :disabled="curriculums.length == 0"
                placeholder="Lọc dữ liệu theo khung"
              ></b-form-select>
            </div>

            <div class="col-sm-3">
              <label for="term">Kỳ</label>
              <b-form-select 
                v-model="filter.term" 
                :options="termOptions"
              ></b-form-select>
            </div>

            <div class="col-sm-3">
              <label for="notificationStatus">Trạng thái thông báo</label>
              <b-form-select 
                id="notificationStatus"
                v-model="filter.notification_status" 
                :options="notificationStatusOptions"
              ></b-form-select>
            </div>
          </div>

          <div class="row mt-3">
            <div class="col-sm-3">
              <label for="input-from-date">Vắng từ</label>
              <input
                  class="form-control"
                  type="number"
                  name="input-from-date"
                  id="input-from-date"
                  :max="filter.to_date"
                  v-model="filter.from_date"
              />
            </div>

            <div class="col-sm-3">
              <label for="input-to-date">Vắng tới</label>
              <input
                  class="form-control"
                  type="number"
                  name="input-to-date"
                  id="input-to-date"
                  :min="filter.from_date"
                  v-model="filter.to_date"
              />
            </div>
            <div class="col-sm-3">
              <label for="viewButton">
                <div class="form-check">
                  <input type="checkbox" class="custom-control-input" id="btn-show-all"  v-model="filter.show_all">
                  <label class="custom-control-label" for="btn-show-all">Tìm kiếm tất cả</label>
                </div>
              </label>
              <button
                id="viewButton"
                type="button"
                class="btn btn-info w-100"
                @click="onclickFilterData()"
              >
                <span>Tìm kiếm</span>
              </button>
            </div>

            <div class="col-sm-3">
              <button
                id="exportExcelButton"
                type="button"
                class="btn btn-primary w-100"
                @click="handleExportExcelFile()"
              >
                <span>Export</span>
              </button>
            </div>
          </div>
        </div>
      </div>
      <div class="table-responsive mt-5">
        <table class="table table-bordered table-striped" id="table-study">
            <thead>
                <tr class="kTableHeader">
                    <td class="text-center">#</td>
                    <td class="text-center">Mã SV</td>
                    <td class="text-center">Họ tên</td>
                    <td class="text-center">Lớp</td>
                    <td class="text-center">Ngày bắt đầu</td>
                    <td class="text-center">Ngày kết thúc</td>
                    <td class="text-center">Mã môn</td>
                    <td class="text-center">Môn</td>
                    <td class="text-center">% Nghỉ tối đa</td>
                    <td class="text-center">% Số buổi nghỉ/ Số buổi học</td>
                    <td class="text-center">Số điện thoại</td>
                    <td class="text-center">Trạng thái liên lạc</td>
                </tr>
            </thead>
            <tbody v-if="attendances.length == 0">
              <tr class="kTableRow">
                <div class="text-center">
                  <span>Không có dữ liệu</span>
                </div>
              </tr>
            </tbody>
            <tbody v-else>
              <tr class="kTableRow" v-for="attendance in attendances">
                <td class="text-center">{{attendance.id}}</td>
                <td class="text-center">{{attendance.user_code}}</td>
                <td class="text-center">{{attendance.student_name}}</td>
                <td class="text-center">{{attendance.class}}</td>
                <td class="text-center">{{attendance.start_date}}</td>
                <td class="text-center">{{attendance.end_date}}</td>
                <td class="text-center">{{attendance.subject_code}}</td>
                <td class="text-center">{{attendance.subject_name}}</td>
                <td class="text-center">{{attendance.maxium_absent_percentage}}</td>
                <td class="text-center">{{attendance.percentate_of_absent_per_total_slot}}</td>
                <td class="text-center" style="max-width: 70px">{{attendance.phone}}</td>
                <td class="text-center text-success" v-if="attendance.notified == 1">Đã thông báo</td>
                <td class="text-center text-danger" v-else>Chưa thông báo</td>
              </tr>
            </tbody>
        </table>
    </div>
  </div>
  <div class="row">
    <div class="w-100">
      <pagination
        :total-pages="pagination.totalPage"
        :total="pagination.total"
        :per-page="pagination.perPage"
        :current-page="pagination.currentPage"
        @pagechanged="onPageChange"
      />
    </div>
  </div>
</div>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import axios from "axios";
import pagination from "../paginate";


import multiselect from "vue-multiselect";
import { cleanObj } from "./helpers/cleanObject";

const urlAPIs = {
  apiGetBrandList: '/api/v1/brand-list',
  apiAttendanceManagement: "/api/v1/attendance-management",
  apiGetFilterData: "/api/v1/attendance-management/select-data",
};

export default {
  name: "TinhHinhDiHocIndex",
  components: {
    Loading,
    multiselect,
    pagination,
  },
  data() {
    return {
      isLoading: false,
      attendances : [],
      filter: {
        perPage : 10,
        page : 1,
        currentPage : 1,
        curriculums: [],
        curriculum_id: null,
        term: null,
        block: null,
        from_date: null,
        to_date: null,
        type: null,
        notification_status: null,
        contact_status: null,
        key_word: "",
        show_all: false
      },

      overlay: {
        show: false,
        variant: "white",
        opacity: 1,
        blur: "1rem",
        rounded: "sm",
      },

      academicYearOptions: [],
      brandList: [],
      curriculums: [],
      termOptions: [],

      rawBlockOptions: [],
      filterBlockOptions: [
        { text : "Lọc dữ liệu theo block", value : null},
      ],

      typeOptions: [
        { value: 'band', text: "Cấm thi" },
        { value: 1, text: "Nguy cơ 1" },
        { value: 2, text: "Nguy cơ 2" },
      ],

      notificationStatusOptions: [
        { value: null, text: "Lọc theo trạng thái thông báo" },
        { value: 1, text: "Đã thông báo" },
        { value: 0, text: "Chưa thông báo" },
      ],

      pagination: {
        total : 0,
        path : null,
        perPage : 10,
        currentPage : 1,
        totalPage : 0,
      },
    };
  },

  created() {
      this.initData();
  },

  methods: {
    initData() {
      this.getTermList();
      this.getListAttendanceManagement();
    },

    getListAttendanceManagement(URL = urlAPIs.apiAttendanceManagement) {
      this.isLoading = true;
      const params = cleanObj({ ...this.filter });
      try {
        axios.get(URL, { params })
        .then((response)=>{
          this.attendances = response.data.data;
          this.pagination.path = response.data.path;
          this.pagination.total = response.data.total;
          this.pagination.currentPage = response.data.current_page;
          this.pagination.perPage = parseInt(response.data.per_page);
          this.pagination.totalPage = response.data.last_page;
          this.isLoading = false;
        });
      } catch (error) {
        this.filter.is_export = "";
        this.isLoading = false;
      }
    },

    addBrand(brand) {
      const tag = {
        name: brand,
        code: brand.substring(0, 2) + Math.floor((Math.random() * 10000000))
      }
      this.brandList.push(tag)
      this.filter.brand.push(tag)
    },

    getTermList(){
      axios.get(urlAPIs.apiGetFilterData)
      .then((response)=>{
        this.curriculums.push({
          value: null,
          text: "Lọc dữ liệu theo khung đào tạo",
        });
        for (let i = 0; i < response.curriculum.length; i++) {
          this.curriculums.push({
            value: response.curriculum[i].id,
            text: response.curriculum[i].name,
          });
        }
        this.termOptions.push({ text: "Lọc dữ liệu theo kỳ", value: null });
        for (let i = 0; i < response.term.length; i++) {
          this.termOptions.push({
            value: response.term[i].id,
            text: response.term[i].term_name,
          });
        }
        // for (let i = 0; i < response.block.length; i++) {
        //   this.rawBlockOptions.push({
        //     value: response.block[i].id,
        //     text: response.block[i].block_name,
        //     term_id: response.block[i].term_id
        //   });
        // }
      });
    },

    handleExportExcelFile() {
      var href = urlAPIs.apiAttendanceManagement + "?";
      for (const [key, value] of Object.entries(cleanObj(this.filter))) {
        href += `${key}=${value}&`;
      }
      href += "is_export=export"
      window.open(href, "_blank");
    },

    handlePageUrl(pageUrl){
      this.getListAttendanceManagement(pageUrl);
    },

    changePerPage(changeNumber){
      this.pagination.perPage = changeNumber;
      this.filter.perPage = changeNumber;
    },

    handleResetPageNumber(status){
      this.pagination.resetPageNumber = status;
    },

    onclickFilterData(){
      this.filter.page = 1;
      this.pagination.currentPage = 1;
      this.getListAttendanceManagement();
    },
    onPageChange(page) {
      this.filter.page = page;
      this.getListAttendanceManagement();
      this.pagination.pagination = page;
  },
  },
};
</script>

<style lang="scss" scoped>
@import "../../../sass/_variables.scss";

#viewButton {
  font-weight: bold;
  text-transform: uppercase;
  box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
}

#exportExcelButton {
  font-weight: bold;
  margin-top: 25px;
  text-transform: uppercase;
  box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
}

.table-study {
  min-width: 1500px;
  overflow-x: auto;
}

.custom-per-page {
  min-width: 200px;
}
.multiselect-sm .multiselect__tags {
  min-height: 32px; /* Điều chỉnh độ cao */
  font-size: 12px;
  padding: 4px 8px;
}

.multiselect-sm .multiselect__single {
  font-size: 12px; /* Cỡ chữ nhỏ hơn */
  padding: 4px 8px;
}

.multiselect-sm .multiselect__option {
  font-size: 12px; /* Chỉnh cỡ chữ trong dropdown */
}
.multiselect, .multiselect__input, .multiselect__single {
  font-size: 12px;
}
</style>
