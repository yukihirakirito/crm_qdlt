<template>
  <div>
    <div v-if="fix_table_data.length == 0" class="text-center" style="height:60vh" >
      <div class="card-text">
        <h4>Không có kết quả nào</h4>
      </div>
    </div>
    <div class="card text-center" v-else>
      <div class="card-header">
        <h5 class="card-text">{{ fix_table_data.length }} Kết quả <small class="text-danger"> ({{ count_reviewed }} kết quả đã được đánh giá)</small> </h5>
      </div>
      <div class="card-header">
        <div class="form-row d-none">
          <div class="col-md-3">
            <label for="inputSemester">Môn học</label>
            <select
              name="inputSubject"
              id="inputSubject"
              class="form-control"
              multiple
              v-model="choosenObject"
              @change="filterBy()"
              data-live-search="true"
            >
              <option value="" selected>Chọn môn học</option>
              <option
                v-for="(object, index) in listObject"
                :key="index"
                :value="object"
              >
                {{ object }}
              </option>
            </select>
          </div>
          <div class="col-md-3" style="height: 50px">
            <label for="inputSemester">Lớp học </label>
            <select
              @change="filterBy()"
              class="form-control"
              v-model="choosenGroup"
              multiple
              data-live-search="true"
            >
              <option value="" selected>Chọn lớp học</option>
              <option
                v-for="(group, index) in listGroup"
                :key="index"
                :value="group"
              >
                {{ group }}
              </option>
            </select>
          </div>
          <!--<div class="input-group col-md-3">
            <div class="input-group-prepend" id="filter_reviewed">
              <div class="input-group-text">
                <label class="form-group-label active"
                  ><input
                    v-model="filter_is_reviewed"
                    @click="resetData()"
                    type="radio"
                    value="0"
                  />All</label
                >
              </div>
              <div class="input-group-text">
                <label
                  ><input
                    v-model="filter_is_reviewed"
                    type="radio"
                    name="gender"
                    @click="resetData()"
                    value="1"
                  />Đã đánh giá</label
                >
              </div>
              <div class="input-group-text">
                <label
                  ><input
                    v-model="filter_is_reviewed"
                    type="radio"
                    name="gender"
                    @click="resetData()"
                    value="2"
                  />Chưa đánh giá</label
                >
              </div>
            </div>
          </div>
          -->
          <!-- <div class="col-md-2" style="height: 50px"> -->
            <!-- <button
              class="form-control btn-warning"
              @click="resetData()"
              value="ExportExcel"
            >
              Reset Filter
            </button> -->
          <!-- </div> -->
          <div class="col-md-3">
            <button
              class="form-control btn-success"
              @click="exportExcel()"
              value="ExportExcel"
            >
              Export Excel theo filter lớp + môn
            </button>
          </div>
        </div>
      </div>

      <div class="card-body table-scroll">
        <table class="table">
          <thead class="thead-light">
            <tr>
              <th scope="col">STT</th>
              <th scope="col">Mã SV</th>
              <th scope="col">Kỳ học</th>
              <th scope="col">Học phần</th>
              <th scope="col">Khoa</th>
              <th scope="col">Mã môn học</th>
              <th scope="col">Tên môn học</th>
              <th scope="col">Lớp</th>
              <th scope="col">Ngày bắt đầu</th>
              <th scope="col">Ngày kết thúc</th>
              <th scope="col">Tên GV</th>
              <th scope="col">Tiêu chí đánh giá</th>
              <th scope="col">Nhận xét của GV</th>
              <th scope="col">Thời gian đánh giá</th>
              <th scope="col">Ghi chú</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(row, index) in table_data" :key="index">
              <th>{{ index + 1 }}</th>
              <td>{{ row.student_user_code }}</td>
              <td>{{ row.term_name }}</td>
              <td>{{ row.block_name }}</td>
              <td>{{ row.department_name }}</td>
              <td>{{ row.subject_code }}</td>
              <td>{{ row.subject_name }}</td>
              <td>{{ row.group_name }}</td>
              <td>{{ row.start_date }}</td>
              <td>{{ row.end_date }}</td>
              <td> 
                {{ toTeacherName(row.teacher_surname, row.teacher_middlename, row.teacher_givenname) }}
              </td>
              <td>
                <div v-if="row.is_reviewed == 1 || row.is_reviewed == 2">
                  <p
                    v-if="
                      row.evaluation_norm === '0' || row.evaluation_norm === 0
                    "
                  >
                    A
                  </p>
                  <p
                    v-else-if="
                      row.evaluation_norm === '1' || row.evaluation_norm === 1
                    "
                  >
                    B
                  </p>
                  <p
                    v-else-if="
                      row.evaluation_norm === '2' || row.evaluation_norm === 2
                    "
                  >
                    A&B
                  </p>
                  <p v-else></p>
                </div>
                <div v-else>
                  <!-- {{ row.evaluation_norm + "__"+typeof(row.evaluation_norm) }} -->
                  <p style="color: red">Chưa được đánh giá</p>
                </div>
              </td>
              <td>{{ row.evaluation_note  }}</td>
              <td>{{ row.time_evaluate == '0000-00-00' ? "" : row.time_evaluate }}</td>
              <td>{{ row.note }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import exportToCsv from "../../plugins/export2Csv";
export default {
  name: "GroupComponent",
  props: ["fix_table_data"],
  created() {
    this.fix_table_data = JSON.parse(this.fix_table_data);
    this.table_data = this.fix_table_data;
  },
  mounted() {
    this.count_reviewed = this.fix_table_data.filter(
      (obj) => obj.is_reviewed !== 0
    ).length;
    this.listObject = Array.from(
      new Set(this.fix_table_data.map((item) => item.subject_code))
    );
    this.listGroup = Array.from(
      new Set(this.fix_table_data.map((item) => item.group_name))
    );
  },
  watch: {
    filter_is_reviewed: {
      handler: function (val, oldVal) {
        this.filterBy();
      },
    },
  },
  data() {
    return {
      filter_is_reviewed: 0,
      table_data: [],
      count_reviewed: 0,
      choosenObject: [],
      choosenGroup: [],
      listObject: [],
      listGroup: [],
    };
  },
  methods: {
    toTeacherName(teacher_surname, teacher_middlename, teacher_givenname){
      teacher_surname = teacher_surname == null ? "":teacher_surname;
      teacher_middlename = teacher_middlename == null ? "":teacher_middlename;
      teacher_givenname = teacher_givenname == null ? "":teacher_givenname;
      return teacher_surname + " " + teacher_middlename + " " + teacher_givenname;
    },
    filterBy() {
      var filter = {
        group_name: this.choosenGroup,
        subject_code: this.choosenObject,
        is_reviewed: [null, 0, "", 1, 2],
      };
      switch (this.filter_is_reviewed) {
        case "0":
          filter.is_reviewed = [null, 0, "", 1, 2];
          break;
        case "1":
          filter.is_reviewed = [1, 2];
          break;
        case "2":
          filter.is_reviewed = [null, 0, ""];
          break;
        default:
          filter.is_reviewed = [null, 0, "", 1, 2];
          break;
      }
      if (
        this.choosenGroup == "" ||
        this.choosenGroup == null ||
        this.choosenGroup.length == 0
      ) {
        filter.group_name = this.listGroup;
      }
      if (
        this.choosenObject == "" ||
        this.choosenObject == null ||
        this.choosenObject.length == 0
      ) {
        filter.subject_code = this.listObject;
      }
      this.table_data = this.fix_table_data.filter(function (item) {
        for (var key in filter) {
          if (
            item[key] === undefined ||
            // item[key] === "" ||
            !filter[key].includes(item[key])
          ) {
            return false;
          }
        }
        return true;
      });
    },
    resetData() {
      this.table_data = this.fix_table_data;
      this.count_reviewed = this.fix_table_data.filter(
        (obj) => obj.is_reviewed !== 0
      ).length;
      this.listObject = Array.from(
        new Set(this.fix_table_data.map((item) => item.subject_code))
      );
      this.listGroup = Array.from(
        new Set(this.fix_table_data.map((item) => item.group_name))
      );
    },
    exportExcel() {
      let filename = "excel.csv";
      let rows = [];
      rows.push([
        "Mã SV",
        "Ngành đào tạo",
        "Mã môn học",
        "Tên môn học",
        "Lớp",
        "Block",
        "Ngày bắt đầu",
        "Ngày kết thúc",
        "Tên GV",
        "Tiêu chí đánh giá",
        "Nhận xét của GV",
        "Thời gian đánh giá",
        "Ghi chú",
      ]);
      this.table_data.forEach((row) => {
        rows.push([
          row.student_user_code,
          row.department_name,
          row.subject_code,
          row.subject_name,
          row.group_name,
          row.block_name,
          row.start_date,
          row.end_date,

          row.teacher_surname +
            " " +
            row.teacher_middlename +
            " " +
            row.teacher_givenname,

          row.is_reviewed == 0
            ? "Chưa được đánh giá"
            : [
                (row.evaluation_norm === 0 || row.evaluation_norm === '0')
                  ? "A"
                  : [(row.evaluation_norm === 1 || row.evaluation_norm === '1') ? "B" : ""],
              ],
          row.evaluation_note,
          row.time_evaluate,
          row.note,
        ]);
      });
      exportToCsv(filename, rows);
    },
  },
};
</script>

<style>
.table-scroll {
  height: 80vh;
  overflow-y: auto;
}
</style>