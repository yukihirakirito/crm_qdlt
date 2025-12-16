<template>
  <b-container fluid>
    <loading
      :active.sync="is_loading"
      :can-cancel="true"
      :is-full-page="true"
    ></loading>
    <b-card>
      <b-row fluid sm="auto">
        <b-col cols="3">
          <b-form-select
            v-b-tooltip.hover
            title="Lựa chọn Khóa nhập học"
            v-model="selected.grade_create"
            :options="options.grade_creates"
            size="md"
            class="mt-3"
          ></b-form-select>
        </b-col>
        <b-col cols="3">
          <b-form-select
            v-model="selected.term_id"
            :options="options.terms"
            size="md"
            class="mt-3"
          ></b-form-select>
        </b-col>
        <b-col cols="3">
          <b-form-input
            v-model="selected.keyword"
            placeholder="MSSV"
            class="mt-3"
          ></b-form-input>
        </b-col>
        <!-- <b-col>
          <b-form-input
            v-model="selected.paginate_number"
            type="number"
            placeholder="Số bản ghi/trang"
            class="mt-3"
          ></b-form-input>
        </b-col> -->
        <b-col cols="3">
          <b-button
            @click="onFilterData()"
            variant="success"
            class="mt-3"
            block
            >Tìm kiếm</b-button
          >
        </b-col>
      </b-row>
      <b-row fluid sm="auto" class="mt-3">
        <b-col cols="3">
          <b-button v-b-modal.modal-upload-file variant="primary" block>
            Cập nhật danh sách sinh viên lên kỳ
          </b-button>
        </b-col>
        <b-col cols="3">
          <b-button @click="onclickExportExcel()" variant="primary" block>
            Tải xuống dữ liệu
          </b-button>
        </b-col>
        <b-col cols="3">
          <b-button @click="onClickRefreshPageData()" variant="primary" block>
            Tải lại dữ liệu
          </b-button>
        </b-col>
        <b-col cols="3">
          <b-button href="/admin/edu/thieu_no_mon" variant="primary" block>
            Check thiếu nợ môn
          </b-button>
        </b-col>
      </b-row>
    </b-card>
    <b-card class="mt-3">
      <b-row fluid sm="auto">
        <b-col cols="12">
          <b-table
            fluid
            responsive
            small
            sticky-header="60vh"
            striped
            hover
            :busy="is_loading"
            :items="table.items"
            :fields="table.fields"
          >
            <template #table-busy>
              <div class="text-center text-danger my-2">
                <b-spinner class="align-middle"></b-spinner>
                <strong>Đang tải dữ liệu</strong>
              </div>
            </template>
            <template #cell(STT)="data">
              {{ data.index + 1 }}
            </template>
            <template #cell(study_status)="data">
              <p>{{ data.item.study_status_name }}</p>
            </template>
          </b-table>
        </b-col>
      </b-row>
      <b-row fluid sm="auto" class="mt-3">
        <b-col cols="12">
          <pagination
            :total-pages="table.pagination.total_page"
            :total="table.pagination.total"
            :per-page="table.pagination.per_page"
            :current-page="table.pagination.current_page"
            @pagechanged="onPageChange"
          />
        </b-col>
      </b-row>
    </b-card>

    <b-modal
      id="modal-upload-file"
      ref="modal-upload-file"
      title="Cập nhật danh sách sinh viên lên kỳ"
      @show="resetModal"
      @hidden="resetModal"
      @ok="handleOk"
      hide-header-close
    >
      <form ref="formUploadFile" @submit.stop.prevent="handleSubmitUploadFile">
        <b-form-group
          label-for="File-input"
          invalid-feedback="Phải chọn kỳ sau đó chọn file"
          :state="formSubmitFile.file_state"
        >
          <b-form-select
            required
            v-model="formSubmitFile.term_id"
            :options="options.terms"
            size="md"
            class="mt-3"
          ></b-form-select>
          <b-form-file
            required
            id="file-upload"
            accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
            v-model="formSubmitFile.file"
            class="mt-3"
          ></b-form-file>
          <b-link
            href="/example/import/template_upload_quan_ly_len_ky.xlsx"
            target="_blank"
            class="mt-3"
            >Tải file mẫu
          </b-link>
        </b-form-group>
      </form>
      <template #modal-footer="{ ok, cancel }">
        <b-button variant="danger" @click="cancel()">
          Huỷ bỏ
        </b-button>
        <b-button variant="success" @click="ok()">
          Cập nhật
        </b-button>
      </template>
    </b-modal>
  </b-container>
</template>

<script >
import Pagination from "../paginate/index.vue";
// Import component
import Loading from "vue-loading-overlay";
// Import stylesheet
import "vue-loading-overlay/dist/vue-loading.css";
export default {
  components: {
    pagination: Pagination,
    Loading,
  },
  data() {
    return {
      is_loading: false,
      formSubmitFile: {
        file: null,
        file_path: null,
        term_id: null,
        file_state: null,
      },
      selected: {
        grade_create: null,
        brand_code: null,
        term_id: null,
        keyword: "",
        paginate_number: 10,
        page: 1,
      },
      options: {
        grade_creates: [],
        terms: [],
      },
      table: {
        fields: [
          "STT",
          {
            key: "student_code",
            label: "Mã sinh viên",
            sortKey: true,
          },
          {
            key: "student_name",
            label: "Họ và tên",
            sortKey: true,
          },
          {
            key: "study_status",
            label: "Trạng thái hiện tại",
          },
          {
            key: "grade_create",
            label: "Khóa",
          },
          {
            key: "brand",
            label: "Ngành",
          },
          {
            key: "brand_detail",
            label: "Chuyên ngành",
          },
          {
            key: "term_name",
            label: "Tên kỳ",
            sortKey: true,
          },
          {
            key: "semester",
            label: "Kỳ thứ",
            sortKey: true,
          },
        ],
        items: [],
        pagination: {
          total_page: 0,
          total: 0,
          per_page: 8,
          current_page: 0,
        },
      },
    };
  },
  created() {
    this.getOptions();
    this.getListPromotedSemesterStudent();
  },
  methods: {
    // onFileChange(e) {
    //   this.formSubmitFile.file_path = e.target.value;
    //   this.formSubmitFile.file = e.target.files[0];
    // },
    resetModal() {
      this.formSubmitFile = {
        file: null,
        file_path: null,
        term_id: null,
        file_state: null,
      };
    },
    handleOk(bvModalEvent) {
      // Prevent modal from closing
      bvModalEvent.preventDefault();
      // Trigger submit handler
      this.handleSubmitUploadFile();
    },
    onClickRefreshPageData() {
      this.getOptions();
      this.getListPromotedSemesterStudent();
    },
    getOptions() {
      this.is_loading = true;
      axios.get("/api/v1/promoted-semester/get-options").then((res) => {
        let grade_creates = res.data.grade_creates.map((e) => ({
          text: e,
          value: e,
        }));
        console.log(grade_creates);
        
        this.options.grade_creates = [
          {
            text: "Chọn khóa",
            value: null,
          },
        ].concat(grade_creates);

        let terms = res.data.terms.map((e) => ({
          text: e.term_name,
          value: e.id,
        }));

        this.options.terms = [
          {
            text: "Chọn kỳ học",
            value: null,
          },
        ].concat(terms);

        this.is_loading = false;
      });
    },
    onFilterData() {
      this.selected.page = 1;
      this.getListPromotedSemesterStudent();
    },
    getListPromotedSemesterStudent() {
      this.is_loading = true;
      axios
        .get("/api/v1/promoted-semester/list-promoted-semester_student", {
          params: this.selected,
        })
        .then((res) => {
          this.table.items = res.data.data;
          this.is_loading = false;
          let url_from = new URL(res.data.first_page_url);
          let url_to = new URL(res.data.last_page_url);
          var total_page =
            parseInt(url_to.searchParams.get("page")) -
            parseInt(url_from.searchParams.get("page")) +
            1;
          this.table.pagination = {
            path: res.data.path,
            total: res.data.total,
            current_page: res.data.current_page,
            per_page: parseInt(res.data.per_page),
            total_page: total_page,
          };
        })
        .catch((err) => {
          this.is_loading = false;
          console.error(err);
        });
    },
    onPageChange(page) {
      console.log(page);
      this.selected.page = page;
      this.getListPromotedSemesterStudent();
      this.selected.pagination = page;
    },
    checkFormValidity() {
      const valid = this.$refs.formUploadFile.checkValidity();
      this.formSubmitFile.file_state = valid;
      return valid;
    },
    uploadImportData() 
    {
      this.is_loading = true;
      const config = {
        headers: { "content-type": "multipart/form-data" },
      };
      let formData = new FormData();
      formData.append("file", this.formSubmitFile.file);
      formData.append("term_id", this.formSubmitFile.term_id);
      axios
        .post("/api/v1/promoted-semester/post-upload-file", formData, config)
        .then((res) => {
          if(res.status){
            alert(res.message);
          }else{
            alert(res.message + " " + res.data);
          }
          this.getListPromotedSemesterStudent();
          this.is_loading = false;
        })
        .catch((res)=>{
          this.is_loading = false;
        });
    },
    handleSubmitUploadFile() {
      // Exit when the form isn't valid
      if (!this.checkFormValidity()) {
        return;
      }
      this.uploadImportData();
      this.$nextTick(() => {
        this.$bvModal.hide("modal-upload-file");
      });
    },
    onclickExportExcel() {
      this.is_loading = true;
      this.handlExportExcel();
    },
    handlExportExcel() {
      let href = "/api/v1/promoted-semester/get-export-file?";
      for (const [key, value] of Object.entries(this.selected)) {
        if (key == "page" && key == "paginate_number") {
          continue;
        }
        href += `${key}=${value}&`;
      }
      this.is_loading = false;
      window.open(href, "_blank");
    },
  },
};
</script>

<style>
</style>
