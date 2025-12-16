<template>
    <div class="w-100 list-student-frame">
        <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="true" />

        <div class="list-student-frame__filter">
            <div class="card w-100">
                <div class="card-body">
                    <div class="row">
                        <div class="col-3">
                            <label for="select-frame">Khung chương trình</label>
                            <select
                                v-model="isFilter.frame"
                                name="select-frame"
                                id="select-frame"
                                class="form-control"
                            >
                                <option value="all" selected>--- Tất cả ---</option>
                                <option
                                    v-for="(slcFrame, idxSlcFrame) in isFilter.listFrame"
                                    :key="idxSlcFrame"
                                    :value="slcFrame.id"
                                >
                                    {{ slcFrame.name }}
                                </option>
                            </select>
                        </div>

                        <div class="col-3">
                            <label for="select-study-status">Trạng thái học</label>
                            <select
                                v-model="isFilter.study_status"
                                name="select-study-status"
                                id="select-study-status"
                                class="form-control"
                            >
                                <option :value="null">
                                    Lựa chọn trạng thái học
                                </option>
                                <option
                                    v-for="(slcStudyStatus, idxSlcStudyStatus) in isFilter.listStudyStatus"
                                    :key="idxSlcStudyStatus"
                                    :value="slcStudyStatus.value"
                                >
                                    {{ slcStudyStatus.text }}
                                </option>
                            </select>
                        </div>

                        <div class="col-3">
                            <button
                                class="btn btn-primary w-100 mt-25"
                                @click="handleClickSearch()"
                            >
                                Tìm kiếm
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="list-student-frame__table mt-4">
            <div class="table-responsive ">
                <table class="table table-bordered table-striped" id="table-frames">
                    <thead>
                        <tr class="kTableHeader table-primary">
                            <th>STT</th>
                            <th>Mã sinh viên</th>
                            <th>Họ và tên</th>
                            <th>Kỳ thứ</th>
                            <th>Khung chương trình học</th>
                            <th>Khoá</th>
                            <th>Khoá nhập học</th>
                            <th>Chuyên ngành</th>
                            <th>Chuyên ngành hẹp</th>
                            <th>Trạng thái học</th>
                            <!-- <th>Thao tác</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <template v-if="items.length > 0">
                            <tr
                                v-for="(item, idx) in items"
                                :key="idx"
                            >
                                <td>{{ idx + 1 }}</td>
                                <td>{{ item.user_code }}</td>
                                <td>{{ item.user_surname }} {{ item.user_middlename }} {{ item.user_givenname }}</td>
                                <td>{{ item.kithu }}</td>
                                <td>{{ item.curriculum_name }}</td>
                                <td>{{ item.khoa }}</td>
                                <td>{{ item.grade_create }}</td>
                                <td>{{ item.chuyen_nganh }}</td>
                                <td>{{ item.noi_dung }}</td>
                                <td>{{ mapCodeTrangThaiDiHoc(item.study_status) }}</td>
                                <!-- <td>
                                    <button class="btn btn-primary btn-control">
                                        <i class="fa fa-edit" />
                                    </button>
                                    <button class="btn btn-danger btn-control">
                                        <i class="fa fa-trash" />
                                    </button>
                                </td> -->
                            </tr>
                        </template>

                        <template v-else>
                            <tr>
                                <td colspan="11">
                                    Không có dữ liệu
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="w-100">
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
</template>

<script>
import pagination from "../paginate";
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";

export default {
    name: 'ListStudentFrame',
    components: {
        Loading,
        pagination
    },
    data() {
        return {
            isLoading: false,

            isFilter: {
                frame: "all",
                listFrame: [],
                study_status: null,
                listStudyStatus: [
                    {
                        "value": "0",
                        "text": "Không xác định"
                    },
                    {
                        "value" : "1",
                        "text" : "Đang học (DH)"
                    },
                    {
                        "value" : "2",
                        "text" : "Học lại (HL)"
                    },
                    {
                        "value" : "3",
                        "text" : "Tạm nghỉ (TN)"
                    },
                    {
                        "value" : "4",
                        "text" : "Bỏ học (BH)"
                    },
                    {
                        "value" : "5",
                        "text" : "Chờ xếp lớp (CXL)"
                    },
                    {
                        "value" : "6",
                        "text" : "Chờ tốt nghiệp (CTN)"
                    },
                    {
                        "value" : "7",
                        "text" : "Đã tốt nghiệp (TNG)"
                    }
                ]
            },
            items: [],
            pagination: {
                path: "",
                total: 0,
                current_page: 0,
                per_page: 0,
                total_page: 0,
            },
        }
    },

    created () {
        this.initData();
    },
    methods: {
        async initData() {
            this.isLoading = true;

            await this.getListFrame();
            await this.getListFrameStudent();

            this.isLoading = false;
        },

        async getListFrame() {
            try {
                const URL = "/api/v1/attendance-management/select-data";
                const { curriculum } = await axios.get(URL);


                if (Array.isArray(curriculum)) {
                    if (curriculum.length > 0) {
                        this.isFilter.listFrame = curriculum;
                    }
                }
            } catch (error) {
                console.log(`[Có lỗi khi lấy danh sách option cho select khung chương trình]`);
            }
        },
        onPageChange(page) {
            this.isFilter.page = page;
            this.getListFrameStudent();
            this.pagination.pagination = page;
        },

        async getListFrameStudent() {
            try {
                this.items.length = 0;

                const URL = "/api/v1/training-frame/list-student";
                const PARAM = {}

                if (this.isFilter.frame) {
                    PARAM.curriculum = this.isFilter.frame;
                }

                if (this.isFilter.study_status) {
                    PARAM.study_status = this.isFilter.study_status;
                }

                if (this.isFilter.page) {
                    PARAM.page = this.isFilter.page;
                } else {
                    PARAM.page = 1;
                }

                const res = await axios.get(URL, { params: PARAM });

                if (res.status === 1) {
                    this.items = res.data.data;
                    this.pagination.path = res.data.path;
                    this.pagination.total = res.data.total;
                    this.pagination.current_page = res.data.current_page;
                    this.pagination.per_page = parseInt(res.data.per_page);
                    this.pagination.total_page = res.data.last_page;
                } else {
                    this.items = [];
                }
            } catch (error) {
                console.log(error);
                alert(`[Có lỗi khi lấy danh sách sinh viên theo khung]`);
            }
        },

        async handleClickSearch() {
            try {
                this.isLoading = true;

                await this.getListFrameStudent();

                this.isLoading = false;
            } catch (error) {
                this.items.length = 0;
                this.isLoading = false;
                console.log(`[Có lỗi khi xử lý event click nút tìm kiếm]`);
                console.log(error);
            }
        },

        mapCodeTrangThaiDiHoc(code) {
            if (code) {
                const LIB = {
                    0: "Không xác định",
                    1 : "DH (Đang học)",
                    2 : "HL (Học lại)",
                    3 : "TN (Tạm nghỉ)",
                    4 : "BH (Bỏ học)",
                    5 : "CXL (Chờ xếp lớp)",
                    6 : "CTN (Chờ tốt nghiệp)",
                    7 : "TNG (Đã tốt nghiệp)",
                };

                return LIB[code];
            }

            return "";
        }
    },
}
</script>

<style lang="scss" scoped>
    .card .card-body {
        padding-top: 1.25rem !important;
    }

    .mt-15 {
        margin-top: 15px;
    }

    .mt-25 {
        margin-top: 25px;
    }

    .zone-table {
        overflow: auto;
        height: calc(100vh - 450px);

        table {
            thead {
                tr {
                    th {
                        text-align: center;
                        vertical-align: middle;

                        position: sticky;
                        top: 0;
                    }
                }
            }

            tbody {
                tr {
                    td {
                        text-align: center;
                        vertical-align: middle;
                    }

                    td .btn-control i {
                        padding-right: 0;
                    }
                }
            }
        }
    }
</style>
