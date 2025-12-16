<template>
  <div class="page-prerequisite-subjects">
    <loading :active.sync="isLoading" :can-cancel="true" :is-full-page="true" />

    <div class="row">
      <div class="col">
        <button class="btn btn-primary" @click="handleAddSubjects">
          <i class="fas fa-plus-circle" />
          Thêm môn mới
        </button>
      </div>
    </div>

    <div class="row crm-mt-10">
      <div class="col">
        <table class="table">
          <thead>
            <tr class="table-primary">
              <th class="text-center">STT</th>
              <th class="text-center">Tên môn</th>
              <th class="text-center">Danh sách môn tiên quyết</th>
              <th class="text-center">Trạng thái</th>
              <th class="text-center">Thao tác</th>
            </tr>
          </thead>
          <tbody>
            <template v-if="items.length > 0">
              <tr v-for="(row, idx) in items" :key="row.subject_code">
                <td class="text-center">{{ idx + 1 }}</td>
                <td>
                  <b>{{ row.subject_code }}</b>
                  (<i>{{ row.subject_name }}</i
                  >)
                </td>
                <td>
                  <template
                    v-for="(prerequisite, idxPrerequisite) in row.prerequisite"
                  >
                    <div :key="idxPrerequisite">
                      <b>{{ prerequisite.subject_code_require }}</b>
                      (<i>{{ prerequisite.subject_name_require }}</i
                      >)
                    </div>
                  </template>
                </td>
                <td class="text-center">
                  <span v-if="row.agree === 1" class="badge badge-success"
                    >Đã duyệt</span
                  >
                  <span v-else class="badge badge-warning">Chưa duyệt</span>
                </td>
                <td class="text-center">
                  <button
                    class="btn btn-danger"
                    @click="handleDeleteSubjects(row.subject_code)"
                  >
                    Xoá
                  </button>
                  <button
                    v-if="row.agree === 0"
                    class="btn btn-success"
                    @click="
                      handleAgreeSubjects({
                        subject_code: row.subject_code,
                        agree: row.agree,
                      })
                    "
                  >
                    Duyệt
                  </button>

                  <button
                    v-if="row.agree === 1"
                    class="btn btn-warning"
                    @click="
                      handleAgreeSubjects({
                        subject_code: row.subject_code,
                        agree: row.agree,
                      })
                    "
                  >
                    Huỷ duyệt
                  </button>
                </td>
              </tr>
            </template>

            <template v-else>
              <tr>
                <td colspan="5" class="text-center">Không có dữ liệu</td>
              </tr>
            </template>
          </tbody>
        </table>
      </div>
    </div>

    <div class="row crm-mt-10">
      <div v-if="pagination.total >= 20" class="custom-per-page mt-3">
        <b-row>
          <b-col cols="12">
            <b-form-group label="Số lượng hiển thị" label-for="customPerPage">
              <b-form-select
                id="customPerPage"
                v-model="pagination.per_page"
                style="width: 100px; border-radius: 45px"
                :options="optionsPerPage"
                @input="getPerPage"
              />
            </b-form-group>
          </b-col>
        </b-row>
      </div>

      <b-row v-if="pagination.total > 20" class="pagination">
        <b-col cols="12" class="text-center mt-3">
          <pagination
            :total-pages="pagination.total_page"
            :total="pagination.total"
            :per-page="pagination.per_page"
            :current-page="pagination.current_page"
            @pagechanged="getCurrentPage"
          />
        </b-col>
      </b-row>
    </div>

    <b-modal
      v-model="modalCfAgree"
      title="Xác nhận"
      hide-header-close
      ok-title="Xác nhận"
      cancel-title="Hủy bỏ"
      @ok="submitAgreeSubjects"
    >
      <p v-if="isSubject.agree === 0">
        Bạn có chắc chắn muốn duyệt môn học {{ isSubject.subject_code }}?
      </p>
      <p v-if="isSubject.agree === 1">
        Bạn có chắc chắn muốn huỷ duyệt môn học {{ isSubject.subject_code }}?
      </p>
    </b-modal>

    <b-modal
      v-model="modalAddSubject"
      title="Thêm môn học"
      hide-header-close
      ok-title="Lưu"
      cancel-title="Hủy bỏ"
      size="lg"
      @ok="submitAddSubject"
      @cancel="resetAddSubject"
      @close="resetAddSubject"
    >
      <div class="card">
        <div class="card-body">
          <div>
            <b>Tên môn mới: </b>
            <span>{{
              addSubject.subject_code
            }}</span>
          </div>

          <div class="crm-mt-10">
            <b>Danh sách môn tiên quyết:</b>
            <ol>
              <li
                v-for="(
                  prerequisite, idx
                ) in addSubject.list_prerequisite_subjects"
                :key="idx"
              >
                {{ prerequisite }}
              </li>
            </ol>
          </div>
        </div>
      </div>

      <div class="crm-mt-10">
        <label>Tên môn</label>
        <multiselect
          v-model="addSubject.subject_code"
          :options="subject_code_options"
          :showLabels="false"
          openDirection="bottom"
          placeholder="Chọn môn"
          :preserve-search="true"
        />
      </div>

      <div class="crm-mt-10">
        <label for="list-of-prerequisite-subjects"
          >Danh sách môn tiên quyết</label
        >
        <multiselect
          v-model="addSubject.list_prerequisite_subjects"
          :options="subject_code_options"
          :showLabels="false"
          openDirection="bottom"
          placeholder="Chọn môn"
          :multiple="true"
        />
      </div>
    </b-modal>
  </div>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import pagination from "../paginate/index.vue";
import multiselect from "vue-multiselect";
export default {
  name: "PrerequisiteSubjects",
  components: {
    loading: Loading,
    pagination,
    multiselect,
  },
  data() {
    return {
      isLoading: false,

      subject_code_options: [],

      items: [],

      pagination: {
        current_page: 1,
        per_page: 20,
        total: 0,
        total_page: 0,
      },

      optionsPerPage: [
        { value: 10, text: "10" },
        { value: 20, text: "20" },
        { value: 50, text: "50" },
        { value: 100, text: "100" },
        { value: 250, text: "250" },
        { value: 500, text: "500" },
      ],

      modalCfAgree: false,
      isSubject: {
        subject_code: "",
        agree: null,
      },

      modalAddSubject: false,
      addSubject: {
        subject_code: "",
        disabled_subject_code: false,
        prerequisite_subject: "",
        list_prerequisite_subjects: [],
      },
    };
  },
  created() {
    this.initData();
    this.getListSubjectCode();
  },
  methods: {
    getListSubjectCode() {
      this.isLoading = true;
      axios
        .get("/api/v1/subject/get-list?only_subject_code=1")
        .then((res) => {
          this.isLoading = false;
          this.subject_code_options = res.data;
        })
        .catch((err) => {
          this.isLoading = false;
        });
    },

    async initData() {
      this.setLoading(true);

      await this.getListPerrequisiteSubjects();

      this.setLoading(false);
    },

    async getListPerrequisiteSubjects(page = 1) {
      try {
        const LIST_PERREQUISITE_SUBJECTS = await axios.get(
          `/api/v1/mon-kien-quyet/list?page=${page}&per_page=${this.pagination.per_page}`
        );

        this.items = LIST_PERREQUISITE_SUBJECTS.data;
        this.pagination.current_page = LIST_PERREQUISITE_SUBJECTS.current_page;
        this.pagination.per_page = LIST_PERREQUISITE_SUBJECTS.per_page;
        this.pagination.total = LIST_PERREQUISITE_SUBJECTS.total;
        this.pagination.total_page = LIST_PERREQUISITE_SUBJECTS.last_page;
      } catch (error) {
        this.setLoading(false);
      }
    },

    async handleDeleteSubjects(code) {
      if (!code) {
        return;
      }

      try {
        this.setLoading(true);

        await axios.delete(`/api/v1/mon-kien-quyet/delete`, {
          data: {
            subject_code: code,
          },
        });

        await this.getListPerrequisiteSubjects(
          this.pagination.current_page,
          this.pagination.per_page
        );

        this.setLoading(false);
      } catch (error) {
        this.setLoading(false);
      }
    },

    handleAgreeSubjects(data) {
      if (!data) {
        return;
      }

      const { subject_code, agree } = data;

      this.isSubject = {
        subject_code,
        agree,
      };

      this.modalCfAgree = true;
    },

    async submitAgreeSubjects() {
      try {
        this.setLoading(true);

        const AGREE_SUBJECTS = this.isSubject.agree === 0 ? 1 : 0;

        await axios.post(`/api/v1/mon-kien-quyet/duyet`, {
          subject_code: this.isSubject.subject_code,
          agree: AGREE_SUBJECTS,
        });

        await this.getListPerrequisiteSubjects(
          this.pagination.current_page,
          this.pagination.per_page
        );

        this.setLoading(false);
      } catch (error) {
      }
    },

    handleAddSubjects() {
      this.modalAddSubject = true;
    },

    async handleValidSubjectCode(type, subject_code) {
      try {
        this.setLoading(true);

        const { status } = await axios.post(
          "/api/v1/mon-kien-quyet/check-subject",
          { subject_code }
        );

        if (status === "200") {
          if (type === "SUBJECT_CODE") {
            this.addSubject.disabled_subject_code = true;
          }

          if (type === "PREREQUISITE_SUBJECT") {
            this.addSubject.list_prerequisite_subjects.push(
              subject_code.trim()
            );

            this.addSubject.prerequisite_subject = "";
          }
        } else {
          this.$bvToast.toast(`Môn học không tồn tại, vui lòng kiểm tra lại`, {
            title: "Cảnh báo",
            autoHideDelay: 5000,
            appendToast: true,
            variant: "warning",
          });
        }

        this.setLoading(false);
      } catch (error) {
        this.setLoading(false);
      }
    },

    async submitAddSubject() {
      try {
        this.setLoading(true);

        if (
          this.addSubject.list_prerequisite_subjects.length > 0 &&
          this.addSubject.subject_code !== ""
        ) {
          const { status, message } = await axios.post(
            "/api/v1/mon-kien-quyet/create",
            {
              parent_code: this.addSubject.subject_code.trim(),
              child_subjects: this.addSubject.list_prerequisite_subjects,
            }
          );

          this.resetAddSubject();

          await this.getListPerrequisiteSubjects(
            this.pagination.current_page,
            this.pagination.per_page
          );

          this.setLoading(false);

          if (status === 200) {
            this.$bvToast.toast(message, {
              title: "Cảnh báo",
              autoHideDelay: 5000,
              appendToast: true,
              variant: "success",
            });
          } else {
            this.$bvToast.toast(message, {
              title: "Cảnh báo",
              autoHideDelay: 5000,
              appendToast: true,
              variant: "warning",
            });
          }
        } else {
          this.setLoading(false);

          this.$bvToast.toast(`Vui lòng nhập đầy đủ thông tin`, {
            title: "Cảnh báo",
            autoHideDelay: 5000,
            appendToast: true,
            variant: "warning",
          });

          this.resetAddSubject();
        }
      } catch (error) {
        this.resetAddSubject();
        this.setLoading(false);
      }
    },

    resetAddSubject() {
      this.addSubject = {
        subject_code: "",
        disabled_subject_code: false,
        prerequisite_subject: "",
        list_prerequisite_subjects: [],
      };
    },

    async getPerPage(value) {
      this.pagination.per_page = value;

      this.setLoading(true);

      await this.getListPerrequisiteSubjects(
        this.pagination.current_page,
        value
      );

      this.setLoading(false);
    },

    async getCurrentPage(value) {
      this.pagination.current_page = value;

      this.setLoading(true);

      await this.getListPerrequisiteSubjects(value, this.pagination.per_page);

      this.setLoading(false);
    },

    setLoading(isLoading) {
      this.isLoading = isLoading;
    },
  },
};
</script>

<style lang="scss" scoped>
::v-deep .multiselect__single {
  font-size: 12px !important;
}
.crm-mt-10 {
  margin-top: 10px;
}

.custom-per-page {
  min-width: 200px;
}

.page-prerequisite-subjects {
  table {
    tbody {
      tr {
        td {
          vertical-align: middle;

          .badge {
            font-size: 13px;
          }

          button {
            min-width: 80px;
          }
        }
      }
    }
  }
}

.card .card-body {
  padding: 1rem !important;
}
</style>
