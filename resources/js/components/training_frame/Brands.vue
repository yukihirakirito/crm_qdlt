<template>
    <div class="w-100">
        <loading :active.sync="is_loading" :can-cancel="false" :is-full-page="true">
        </loading>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-3">
                    <label for="input-education_system">Chọn hệ đào tạo</label>
                    <select 
                        class="form-control" 
                        name="input-education_system" 
                        id="input-education_system" 
                        v-model="searchData.education_system"
                        @change="getListBrand()"
                    >
                        <option :value="null">--- Tất cả ---</option>
                        <option v-for="(education_system, index) in education_systems" :key="index" :value="education_system.code">
                            {{ education_system.name }}
                        </option>
                    </select>
                </div>
                <div class="col-sm-3">
                    <label for="input-brand">Chọn khoa</label>
                    <select 
                        class="form-control" 
                        name="input-brand" 
                        id="input-brand" 
                        v-model="searchData.major"
                        @change="getListBrand()"
                    >
                        <option :value="null">--- Tất cả ---</option>
                        <option v-for="(brand, index) in brands" :key="index" :value="brand.ma_nganh">
                            {{ brand.nganh }} ({{ brand.ma_nganh }})
                        </option>
                    </select>
                </div>
                <div class="col-sm-3 d-flex align-items-end">
                    <button
                        data-toggle="modal" data-target="#createBrandModal"
                        class="w-100 btn btn-success"
                    >
                        Tạo dữ liệu ngành
                    </button>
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
                                <th>#</th>
                                <th>Mã ghép</th>
                                <th>Hệ đào tạo</th>
                                <th>Mã khoa</th>
                                <th>Tên khoa</th>
                                <th>Mã ngành</th>
                                <th>Tên ngành</th>
                                <th>Mã chuyên ngành</th>
                                <th>Tên chuyên ngành</th>
                                <th class="text-center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(sub_specialized, index) in list_sub_specialized" :key="index">
                                <td>{{ index + 1 }}</td>
                                <td>{{ sub_specialized.code }}</td>
                                <td>{{ sub_specialized.education_system }}</td>
                                <td>{{ sub_specialized.ma_nganh }}</td>
                                <td>{{ sub_specialized.nganh }}</td>
                                <td>{{ sub_specialized.ma_chuyen_nganh }}</td>
                                <td>{{ sub_specialized.chuyen_nganh }}</td>
                                <td>{{ sub_specialized.ma_chuyen_nganh_hep }}</td>
                                <td>{{ sub_specialized.chuyen_nganh_hep }}</td>
                                <td class="d-flex justify-content-center border-0">
                                    <button class="btn btn-danger btn-sm ml-2" @click="deleteBrand(sub_specialized.id)">Xóa</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Create Modal -->
        <div class="modal fade" id="createBrandModal" tabindex="-1" role="dialog" aria-labelledby="createBrandModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Tạo dữ liệu ngành</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="form-group">
                                <label for="select_education_system">Chọn hệ đào tạo <small class="text-danger">*</small></label>
                                <select 
                                    id="select_education_system" 
                                    class="form-control" 
                                    v-model="createData.education_system"
                                    @change="onClickChangeEducationSystem()"
                                >
                                    <option :value="null">Chọn hệ đào tạo</option>
                                    <option v-for="(education_system, index) in education_systems" :key="index" :value="education_system.code">
                                        {{ education_system.name }} ({{ education_system.code }})
                                    </option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="select_brand">Chọn khoa <small class="text-danger">*</small></label>
                                <select 
                                    id="select_brand" 
                                    class="form-control" 
                                    v-model="createData.major"
                                    @change="onClickChangeMajor()"
                                >
                                    <option :value="null">Tạo khoa mới</option>
                                    <option v-for="(brand, index) in brandByEducationSystem(createData.education_system)" :key="index" :value="brand.ma_nganh">
                                        {{ brand.nganh }} ({{ brand.ma_nganh }})
                                    </option>
                                </select>
                            </div>
                            <div class="form-group" v-if="!createData.major">
                                <label for="new_brand_code">Mã khoa <small class="text-danger">*</small></label>
                                <input type="text" id="new_brand_code" class="form-control" v-model="createData.new_major">
                            </div>
                            <div class="form-group" v-if="!createData.major">
                                <label for="new_brand_name">Tên khoa <small class="text-danger">*</small></label>
                                <input type="text" id="new_brand_name" class="form-control" v-model="createData.new_major_name">
                            </div>
                            <div class="form-group" v-if="createData.major">
                                <label for="select_new_specialized">Chọn ngành <small class="text-danger">*</small></label>
                                <select 
                                    id="select_brand" 
                                    class="form-control" 
                                    v-model="createData.specialized" 
                                    @change="onClickChangeSpecialized()"
                                >
                                    <option :value="null">Tạo ngành mới</option>
                                    <option 
                                        :key="index" 
                                        :value="specialized.ma_chuyen_nganh"
                                        v-for="(specialized, index) in appropriateSpecialized(createData.major, createData.education_system)" 
                                    >
                                        {{ specialized.chuyen_nganh }} ({{ specialized.ma_chuyen_nganh }})
                                    </option>
                                </select>
                            </div>
                            <div class="form-group" v-if="!createData.major || (createData.major && !createData.specialized)">
                                <label for="new_specialized_code">Mã ngành <small class="text-danger">*</small></label>
                                <input type="text" id="new_specialized_code" class="form-control" v-model="createData.new_specialized">
                            </div>
                            <div class="form-group" v-if="!createData.major || (createData.major && !createData.specialized)">
                                <label for="new_specialized_name">Tên ngành <small class="text-danger">*</small></label>
                                <input type="text" id="new_specialized_name" class="form-control" v-model="createData.new_specialized_name">
                            </div>
                            <div class="form-group">
                                <label for="new_sub_specialized_code">Mã chuyên ngành</label>
                                <input type="text" id="new_sub_specialized_code" class="form-control" v-model="createData.new_sub_specialized">
                            </div>
                            <div class="form-group">
                                <label for="new_sub_specialized_name">Tên chuyên ngành</label>
                                <input type="text" id="new_sub_specialized_name" class="form-control" v-model="createData.new_sub_specialized_name">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-primary" @click="onSubmitCreateBrand()">Lưu</button>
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
            education_systems: [],
            brands: [],
            list_specialized: [],
            list_sub_specialized: [],
            searchData : {
                education_system: null,
                major: null,
                specialized: null,
                sub_specialized: null
            },
            createData: {
                education_system: null,
                major: null,
                major_name: "",
                specialized: null,
                specialized_name: "",

                new_major: null,
                new_major_name: "",
                new_specialized: null,
                new_specialized_name: "",
                new_sub_specialized: null,
                new_sub_specialized_name: "",
            },
            editData: {
                id: null,
                major: "",
                major_name: "",
                specialized: "",
                specialized_name: "",
                sub_specialized: "",
                sub_specialized_name: ""
            },
            is_loading: false,
        }
    },
    created() {
        this.getListBrand();
    },
    methods: {
        brandByEducationSystem(education_system) {
            console.log(education_system);
            if (!education_system) return [];
            return this.brands.filter((brand) => brand.education_system === education_system);
        },
        appropriateSpecialized(brand_code, education_system) {
            if (!education_system) return [];
            if (!brand_code) return [];
            return this.list_specialized.filter((specialized) => specialized.ma_nganh === brand_code && specialized.education_system === education_system);
        },
        getListBrand() {
            axios
                .get("/api/v1/brand/list", { params: this.searchData })
                .then((res) => {
                    this.education_systems = res.data.education_systems;
                    this.brands = res.data.list_brand;
                    this.list_specialized = res.data.list_specialized;
                    this.list_sub_specialized = res.data.list_sub_specialized;
                    this.is_loading = false;
                })
                .catch((err) => {
                    console.log(err);
                    this.brands = [];
                    this.list_specialized = [];
                    this.list_sub_specialized = [];
                    alert("Thất bại! Có lỗi xảy ra!");
                    this.is_loading = false;
                });
        },
        deleteBrand(id) {
            if (confirm("Bạn có chắc chắn muốn xóa không?")) {
                this.is_loading = true;
                axios
                    .delete("/api/v1/brand/delete/" + id)
                    .then((res) => {
                        this.is_loading = false;
                        this.getListBrand();
                        alert("Xóa thành công!");
                    })
                    .catch((err) => {
                        this.is_loading = false;
                        if (err.message) {
                            // Hiển thị thông báo lỗi trực tiếp từ server
                            alert(err.message);
                        } else {
                            alert("Xóa thất bại! Có lỗi xảy ra.");
                        }
                    });
            }
        },
        onSubmitCreateBrand() {
            this.is_loading = true;
            if (!this.createData.new_major) {
                this.createData.new_major = this.createData.major;
                this.createData.new_major_name = this.createData.major_name;
            }

            if (!this.createData.new_specialized) {
                this.createData.new_specialized = this.createData.specialized;
                this.createData.new_specialized_name = this.createData.specialized_name;
            }

            let BODY = {
                education_system: this.createData.education_system,
                major: this.createData.new_major,
                major_name: this.createData.new_major_name,
                specialized: this.createData.new_specialized,
                specialized_name: this.createData.new_specialized_name,
                sub_specialized: this.createData.new_sub_specialized,
                sub_specialized_name: this.createData.new_sub_specialized_name,
            };
            axios
                .post("/api/v1/brand/create", BODY)
                .then((res) => {
                    this.is_loading = false;
                    this.getListBrand();
                    this.resetCreateData();
                    alert("Tạo thành công!");
                    $("#createBrandModal").modal("hide");
                })
                .catch((err) => {
                    alert(err.message);
                    this.is_loading = false;
                });
        },
        resetCreateData() {
            this.createData = {
                major: null,
                major_name: "",
                specialized: null,
                specialized_name: "",
                sub_specialized: null,
                sub_specialized_name: ""
            };
        },
        onClickChangeEducationSystem() {
            this.createData.major = null;
            this.createData.specialized = null;
            this.createData.new_major = null;
            this.createData.new_specialized = null;
            this.createData.new_sub_specialized = null;
        },
        onClickChangeMajor() {
            let brand = this.list_sub_specialized.find(
                (brand) => brand.ma_nganh === this.createData.major
            );
            this.createData.major_name = brand ? brand.nganh : "";
            this.createData.code = brand.code ?? "";
        },
        onClickChangeSpecialized() {
            let specialized = this.list_specialized.find(
                (specialized) => specialized.ma_chuyen_nganh === this.createData.specialized
            );  
            this.createData.specialized_name = specialized ? specialized.chuyen_nganh : "";
        },
    }
}

</script>