<template>
  <div class="kt-portlet" id="kt_blockui_2_portlet">
    <div class="kt-portlet__body">
      <div class="row">
        <div class="col-lg-9 col-md-12">
          <div class="row">
            <div class="col-lg-4 col-md-4 form-group">
              <select
                class="form-control"
                name="term_id"
                v-model="select_term"
                id="select_term"
              >
                <option value="">Chọn kỳ</option>
                <option v-for="term in terms" :value="term.id">
                  {{ term.term_name }}
                </option>
              </select>
            </div>
            <div class="col-lg-4 col-md-4 form-group">
              <select
                class="form-control"
                name="term_id"
                v-model="select_term"
                id="select_group"
              >
                <option value="">Chọn lớp</option>
                <option v-for="group in groups" :value="group.group_name">
                  {{ group.group_name }}
                </option>
              </select>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-12" v-if="button_sync_all_current">
          <button class="btn btn-primary btn-block" @click="syncAllCurrentClass">
            Đồng bộ lớp hiện tại
          </button>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-striped" style="" id="table_t">
          <thead>
            <tr>
              <th>Môn</th>
              <th>Giảng viên</th>
              <th class="text-center" style="width: 90px">Thông tin</th>
              <th>Người tạo</th>
              <th>Ngày tạo</th>
              <th>Status</th>
              <th>Kế hoạch bởi</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(item, key) in fb_data">
              <td>{{ item.psubject_name }} ({{ item.psubject_code }})</td>
              <td>{{ item.teacher_login }}</td>
              <td class="text-center">
                {{ item.hit }} / {{ item.members }}<br />
                <a
                  v-bind:href="'/admin/feedback/view/' + item.id"
                  target="_blank"
                  :class="
                    item.GPA_temp < 3.4
                      ? 'kt-font-danger kt-font-bold'
                      : 'kt-font-success kt-font-bold'
                  "
                  title="Nhấn để xem chi tiết"
                  >{{ item.GPA_temp }} ({{ item.ratio }}%)</a
                >
              </td>
              <td>{{ item.opener_login }}</td>
              <td>{{ item.day }}</td>
              <td>
                <span
                  class="kt-switch kt-switch--sm kt-switch--outline kt-switch--icon kt-switch--success"
                  :class="'item_' + key"
                >
                  <label>
                    <input
                      type="checkbox"
                      name=""
                      v-model="item.open"
                      @change="updateStatus(item, key, 'open')"
                    /><span></span>
                  </label>
                </span>
              </td>
              <td>
                <select
                  v-model="item.planer_login"
                  @change="updateStatus(item, key, 'planer')"
                >
                  <option value="">Trống</option>
                  <option v-for="(user, key) in user_parse" :value="user.user_login">
                    {{ user.user_login }}
                  </option>
                </select>
              </td>
              <td>
                <button
                  @click="updateHit(item, key, 'sync')"
                  style="width: 100px"
                  class="btn btn-brand kt-spinner--right kt-spinner--sm kt-spinner--light"
                  :class="'spin_' + key"
                >
                  Đồng bộ
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "FeedbackComponent",
  props: ["users"],
  data() {
    return {
      terms: [],
      groups: [],
      select_term: "",
      table: $("#table_t"),
      term_id: "",
      fb_data: [],
      user_parse: JSON.parse(this.users),
      button_sync_all_current: false,
    };
  },
  watch: {
    select_term(value) {
      console.log(value);
    },
    fb_data(val) {
      this.button_sync_all_current = val.length > 0;
    },
  },
  methods: {
    getTerms() {
      axios
        .get(`/api/v1/terms`)
        .then((response) => {
          if (response.data) {
            this.terms = response.data;
            console.log(this.terms);
          }
        })
        .catch((error) => {
          console.log(error);
        });
    },
    getCourseByTerm(term_id) {
      axios
        .get(
          `/admin/feedback/get_group_by_term?term_id=${term_id}`
        )
        .then((response) => {
          if (response.data) {
            console.log(response.data);
            this.groups = response.data;
          }
        })
        .catch((error) => {
          console.log(error);
        });
    },
    getBlockNameByTerm(term_id) {
      axios
        .get(
          `/admin/feedback/get_block_name_by_term?term_id=${term_id}`
        )
        .then((response) => {
          if (response.data) {
            console.log(response.data);
          }
        })
        .catch((error) => {
          console.log(error);
        });
    },
    getFeedback(term_id, group_name) {
      axios
        .get(
          `/admin/feedback/get_feedback?term_id=${term_id}&group_name=${group_name}`
        )
        .then((response) => {
          if (response.data) {
            this.fb_data = response.data;
          }
        })
        .catch((error) => {
          console.log(error);
        })
        .then(() => {
          KTApp.unblock("#kt_blockui_2_portlet");
        });
    },
    updateStatus(item, key) {
      KTApp.block("#kt_blockui_2_portlet", {
        overlayColor: "#000000",
        type: "v2",
        state: "success",
        message: "Đang lưu dữ liệu...",
      });
      axios
        .post(`/admin/feedback/update_status`, {
          id: item.id,
          open: item.open,
          planer_login: item.planer_login,
        })
        .then((response) => {
          let data = response.data;
          if (data) {
            console.log(data);
            this.fb_data[key].open = data.open;
            this.fb_data[key].planer_login = data.planer_login;
          }
        })
        .catch((error) => {})
        .then(() => {
          KTApp.unblock("#kt_blockui_2_portlet");
        });
    },
    updateHit(item, key) {
      $(".spin_" + key)
        .addClass("kt-spinner disabled")
        .attr("disabled", "disabled");
      axios
        .post(`/admin/feedback/update_hit`, {
          id: item.id,
        })
        .then((response) => {
          let data = response.data;
          if (data) {
            console.log(data);
            this.fb_data[key].hit = data.hit;
            this.fb_data[key].GPA_temp = data.GPA_temp;
            this.fb_data[key].members = data.members;
            this.fb_data[key].ratio = data.ratio;
          }
        })
        .catch((error) => {})
        .then(() => {
          $(".spin_" + key)
            .removeClass("kt-spinner disabled")
            .removeAttr("disabled");
        });
    },
    syncAllCurrentClass() {
      KTApp.block("#kt_blockui_2_portlet", {
        overlayColor: "#000000",
        type: "v2",
        state: "success",
        message: "Đang đồng bộ dữ liệu...",
      });
      axios
        .post(`/admin/feedback/sync_all_current_class`, {
          ids: this.fb_data,
        })
        .then((response) => {
          let data = response.data;
          data.map((v, i) => {
            this.fb_data[i].hit = v.hit;
            this.fb_data[i].GPA_temp = v.GPA_temp;
            this.fb_data[i].members = v.members;
            this.fb_data[i].ratio = v.ratio;
          });
          console.log(data);
        })
        .catch((error) => {})
        .then(() => {
          KTApp.unblock("#kt_blockui_2_portlet");
        });
    },
  },
  created() {
    this.getTerms();
  },
  mounted() {
    let vm = this;
    $("#select_term")
      .select2({
        placeholder: "Lựa chọn kỳ",
        width: "100%",
      })
      .on("select2:selecting", function (e) {
        let val = e.params.args.data.id;
        vm.term_id = val;
        vm.getCourseByTerm(val);
        vm.getBlockNameByTerm(val);
      });
    $("#select_group")
      .select2({
        placeholder: "Lựa chọn lớp",
        width: "100%",
      })
      .on("select2:selecting", function (e) {
        KTApp.block("#kt_blockui_2_portlet", {
          overlayColor: "#000000",
          type: "v2",
          state: "success",
          message: "Đang tải dữ liệu...",
        });
        let val = e.params.args.data.id;
        vm.getFeedback(vm.term_id, val);
      });
  },
};
</script>

<style scoped></style>
