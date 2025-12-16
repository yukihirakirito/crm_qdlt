<template>
    <div class="w-100">
        <loading :active.sync="is_loading" :can-cancel="true" :is-full-page="true"></loading>

        <div class="card">
            <div class="card-body mt-3">
                <div class="row">
                    <div class="col-sm-2 pr-0">
                        <div class="input-group">
                            <input type="text" v-model="keyword" class="form-control" placeholder="Nhập từ khoá">
                        </div>
                    </div>
                    <div class="col-sm-2 d-flex">
                        <button type="button" class="btn btn-primary w-100" @click="getListDepartments()">
                            <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
                        </button>
                    </div>
                    <div class="col-sm-8 pr-0">
                        <div class="row w-100 d-flex">
                            <div class="col-3 ml-auto pr-0">
                                <button data-toggle="modal" data-target="#createDepartmentModal" class="btn btn-success w-100">
                                    <i class="fa-solid fa-plus"></i> Tạo bộ môn mới
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr class="table-primary">
                                <th>#ID</th>
                                <th>Hệ đào tạo</th>
                                <th>Tên bộ môn</th>
                                <th>Chủ nhiệm bộ môn</th>
                                <th>Phó chủ nhiệm bộ môn</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(department, index) in departments" :key="index">
                                <td>{{ department.id }}</td>
                                <td>{{ department.education_system }}</td>
                                <td>{{ department.department_name }}</td>
                                <td>
                                    <div class="d-flex form-group">
                                        <input type="text" class="form-control" :value="department.dean" disabled>
                                        <button
                                            class="btn btn-info btn-sm ml-2"
                                            @click="editDean(department.id)"
                                            style="min-width: 70px;"
                                        >Cập nhật</button>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex form-group">
                                        <input type="text" class="form-control" :value="department.associate_dean" disabled>
                                        <button
                                            class="btn btn-info btn-sm ml-2"
                                            @click="editAssociateDean(department.id)"
                                            style="min-width: 70px;"
                                        >Cập nhật</button>
                                    </div>
                                </td>
                                <td class="d-flex justify-content-start border-0">
                                    <button
                                        class="btn btn-warning btn w-50"
                                        @click="editDepartment(department.id)"
                                    >Sửa</button>
                                    <button
                                        class="btn btn-danger btn w-50 ml-2"
                                        @click="deleteDepartment(department.id)"
                                    >Xóa</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Create Modal -->
        <div class="modal fade" id="createDepartmentModal" tabindex="-1" role="dialog" aria-labelledby="createDepartmentModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Tạo bộ môn mới</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="form-group">
                                <label for="create_education_system">Hệ đào tạo</label>
                                <select id="create_education_system" class="form-control" v-model="createData.education_system">
                                    <option v-for="system in education_systems" :key="system.code" :value="system.code">{{ system.name }}</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="department_name">Tên bộ môn <small class="text-danger">*</small></label>
                                <input type="text" id="department_name" class="form-control" v-model="createData.department_name" maxlength="255" placeholder="Nhập tên bộ môn (tối đa 255 ký tự)">
                                <small class="text-muted">{{ createData.department_name ? createData.department_name.length : 0 }}/255 ký tự</small>
                            </div>
                            <div class="form-group">
                                <label for="dean">Chủ nhiệm bộ môn</label>
                                <input type="text" id="dean" class="form-control" v-model="createData.dean" maxlength="255" placeholder="Nhập tên chủ nhiệm bộ môn">
                            </div>
                            <div class="form-group">
                                <label for="associate_dean">Phó chủ nhiệm bộ môn</label>
                                <input type="text" id="associate_dean" class="form-control" v-model="createData.associate_dean" maxlength="255" placeholder="Nhập tên phó chủ nhiệm bộ môn">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-primary" @click="onSubmitCreateDepartment()">Lưu</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Edit Modal -->
        <div class="modal fade" id="editDepartmentModal" tabindex="-1" role="dialog" aria-labelledby="editDepartmentModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Chỉnh sửa bộ môn</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="form-group">
                                <label for="edit_education_system">Hệ đào tạo</label>
                                <select id="edit_education_system" class="form-control" v-model="editData.education_system" disabled>
                                    <option v-for="system in education_systems" :key="system.code" :value="system.code">{{ system.name }}</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="edit_department_name">Tên bộ môn <small class="text-danger">*</small></label>
                                <input type="text" id="edit_department_name" class="form-control" v-model="editData.department_name" maxlength="255" placeholder="Nhập tên bộ môn (tối đa 255 ký tự)">
                                <small class="text-muted">{{ editData.department_name ? editData.department_name.length : 0 }}/255 ký tự</small>
                            </div>
                            <div class="form-group">
                                <label for="edit_dean">Chủ nhiệm bộ môn</label>
                                <input type="text" id="edit_dean" class="form-control" v-model="editData.dean">
                            </div>
                            <div class="form-group">
                                <label for="edit_associate_dean">Phó chủ nhiệm bộ môn</label>
                                <input type="text" id="edit_associate_dean" class="form-control" v-model="editData.associate_dean">
                            </div>
                            <input type="hidden" v-model="editData.id">
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-primary" @click="onSubmitEditDepartment()">Lưu</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Edit Dean Modal -->
        <div class="modal fade" id="editDeanModal" tabindex="-1" role="dialog" aria-labelledby="editDeanModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Cập nhật chủ nhiệm bộ môn</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="form-group">
                                <label for="update_dean">Chủ nhiệm bộ môn <small class="text-danger">*</small></label>
                                <input type="text" id="update_dean" class="form-control" v-model="deanData.dean">
                            </div>
                            <input type="hidden" v-model="deanData.id">
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-primary" @click="onSubmitUpdateDean()">Lưu</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Edit Associate Dean Modal -->
        <div class="modal fade" id="editAssociateDeanModal" tabindex="-1" role="dialog" aria-labelledby="editAssociateDeanModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Cập nhật phó chủ nhiệm bộ môn</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="form-group">
                                <label for="update_associate_dean">Phó chủ nhiệm bộ môn <small class="text-danger">*</small></label>
                                <input type="text" id="update_associate_dean" class="form-control" v-model="associateDeanData.associate_dean">
                            </div>
                            <input type="hidden" v-model="associateDeanData.id">
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-primary" @click="onSubmitUpdateAssociateDean()">Lưu</button>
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
            education_systems: [],
            departments: [],
            createData: {
                education_system: "",
                department_name: "",
                dean: "",
                associate_dean: "",
            },
            editData: {
                id: null,
                education_system: "",
                department_name: "",
                dean: "",
                associate_dean: "",
            },
            deanData: {
                id: null,
                dean: ""
            },
            associateDeanData: {
                id: null,
                associate_dean: ""
            },
            keyword: ""
        };
    },
    created() {
        this.getListDepartments();
    },
    methods: {
        getListDepartments() {
            this.is_loading = true;
            axios.get("/api/v1/department/list", { params: { keyword: this.keyword } })
                .then(response => {
                    this.education_systems = response.data.education_systems;
                    this.departments = response.data.departments;
                    this.is_loading = false;
                })
                .catch(error => {
                    alert(error.message);
                    this.is_loading = false;
                });
        },
        editDepartment(id) {
            const department = this.departments.find(item => item.id === id);
            if (department) {
                this.editData = { ...department };
                $("#editDepartmentModal").modal("show");
            }
        },
        editDean(id) {
            const department = this.departments.find(item => item.id === id);
            if (department) {
                this.deanData = {
                    id: department.id,
                    dean: department.dean || ""
                };
                $("#editDeanModal").modal("show");
            }
        },
        editAssociateDean(id) {
            const department = this.departments.find(item => item.id === id);
            if (department) {
                this.associateDeanData = {
                    id: department.id,
                    associate_dean: department.associate_dean || ""
                };
                $("#editAssociateDeanModal").modal("show");
            }
        },
        deleteDepartment(id) {
            const department = this.departments.find(item => item.id === id);
            if (!department) return;

            if (confirm(`Bạn có chắc chắn muốn xóa bộ môn "${department.department_name}"?`)) {
                this.is_loading = true;
                axios.delete(`/api/v1/department/delete/${id}`)
                    .then(response => {
                        if (response.status) {
                            alert("Xóa bộ môn thành công");
                            this.getListDepartments();
                        } else {
                            alert("Lỗi xóa bộ môn");
                        }
                        this.is_loading = false;
                    })
                    .catch(error => {
                        alert("Lỗi xóa bộ môn");
                        console.log(error);
                        this.is_loading = false;
                    });
            }
        },
        onSubmitCreateDepartment() {
            if (!this.createData.department_name) {
                alert("Vui lòng nhập tên bộ môn");
                return;
            }
            console.log(this.createData);
            
            this.is_loading = true;
            axios.post("/api/v1/department/create", this.createData)
                .then(response => {
                    if (response.status) {
                        alert("Tạo bộ môn thành công");
                        this.resetCreateData();
                        $("#createDepartmentModal").modal("hide");
                        this.getListDepartments();
                    } else {
                        alert("Có lỗi xảy ra! Vui lòng thử lại.");
                    }
                    this.is_loading = false;
                })
                .catch(error => {
                    alert("Có lỗi xảy ra! Vui lòng thử lại.");
                    console.log(error);
                    this.is_loading = false;
                });
        },
        resetCreateData() {
            this.createData = {
                department_name: "",
                dean: "",
                associate_dean: ""
            };
        },
        onSubmitEditDepartment() {
            if (!this.editData.department_name) {
                alert("Vui lòng nhập tên bộ môn");
                return;
            }

            this.is_loading = true;
            axios.put(`/api/v1/department/update/${this.editData.id}`, this.editData)
                .then(response => {
                    if (response.status) {
                        alert("Cập nhật bộ môn thành công");
                        $("#editDepartmentModal").modal("hide");
                        this.getListDepartments();
                    } else {
                        alert("Lỗi cập nhật bộ môn");
                    }
                    this.is_loading = false;
                })
                .catch(error => {
                    alert("Lỗi cập nhật bộ môn");
                    console.log(error);
                    this.is_loading = false;
                });
        },
        onSubmitUpdateDean() {
            if (!this.deanData.dean) {
                alert("Vui lòng nhập tên chủ nhiệm bộ môn");
                return;
            }

            this.is_loading = true;
            axios.put(`/api/v1/department/update-dean/${this.deanData.id}`, this.deanData)
                .then(response => {
                    if (response.status) {
                        alert("Cập nhật chủ nhiệm bộ môn thành công");
                        $("#editDeanModal").modal("hide");
                        this.getListDepartments();
                    } else {
                        alert("Lỗi cập nhật chủ nhiệm bộ môn");
                    }
                    this.is_loading = false;
                })
                .catch(error => {
                    alert("Lỗi cập nhật chủ nhiệm bộ môn");
                    console.log(error);
                    this.is_loading = false;
                });
        },
        onSubmitUpdateAssociateDean() {
            if (!this.associateDeanData.associate_dean) {
                alert("Vui lòng nhập tên phó chủ nhiệm bộ môn");
                return;
            }

            this.is_loading = true;
            axios.put(`/api/v1/department/update-associate-dean/${this.associateDeanData.id}`, this.associateDeanData)
                .then(response => {
                    if (response.status) {
                        alert("Cập nhật phó chủ nhiệm bộ môn thành công");
                        $("#editAssociateDeanModal").modal("hide");
                        this.getListDepartments();
                    } else {
                        alert("Lỗi cập nhật phó chủ nhiệm bộ môn");
                    }
                    this.is_loading = false;
                })
                .catch(error => {
                    alert("Lỗi cập nhật phó chủ nhiệm bộ môn");
                    console.log(error);
                    this.is_loading = false;
                });
        }
    }
}
</script>
