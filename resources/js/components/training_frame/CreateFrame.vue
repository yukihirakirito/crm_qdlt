<template>
    <div class="page-create-frame">
        <loading :active.sync="isLoading" :can-cancel="true" :is-full-page="true" />

        <div class="row">
            <div class="col">
                <div class="">
                    <div class="item-form form-group ">
                        <label for="input-name">Tên khung đào tạo<span class="kt-font-danger">*</span>:</label>
                        <input
                            v-model="isForm.name"
                            type="text"
                            name="input-name"
                            id="input-name"
                            class="form-control"
                            placeholder="Tên"
                        >
                    </div>
                    <div class="item-form form-group ">
                        <label for="input-name_en">Tên tiếng anh<span class="kt-font-danger">*</span>:</label>
                        <input
                            v-model="isForm.name_en"
                            type="text"
                            name="input-name_en"
                            id="input-name_en"
                            class="form-control"
                            placeholder="Tên"
                        >
                    </div>
                    <div class="item-form form-group ">
                        <label for="input-number-of-period">Tổng số giai đoạn (Học kỳ)<span class="kt-font-danger">*</span>:</label>
                        <input
                            v-model="isForm.number_of_period"
                            type="number"
                            name="input-number-of-period"
                            id="input-number-of-period"
                            class="form-control"
                            min="0"
                        >
                    </div>
                    <div class="item-form form-group ">
                        <label for="input-description">Mô tả:</label>
                        <input
                            v-model="isForm.description"
                            type="text"
                            name="input-description"
                            id="input-description"
                            class="form-control"
                            placeholder="Mô tả"
                        >
                    </div>
                    <div class="item-form form-group ">
                        <label for="select-brand">Mã ngành/chuyên ngành<span class="kt-font-danger">*</span>:</label>
                        <select
                            v-model="isForm.brand_code"
                            name="select-brand"
                            id="select-brand"
                            class="form-control"
                            data-live-search="true"
                        >
                            <option :value="null">Chọn chuyên ngành học</option>
                            <option
                                v-for="(brand, index) in listBrand"
                                :value="brand.code"
                                :key="brand.code + index"
                            >
                                {{ brand.code }} - {{ brand.name }} <template v-if="brand.description"> (Chuyên ngành {{ brand.description }})</template>
                            </option>
                        </select>
                    </div>

                    <div class="item-form form-group">
                        <label for="input-nganh-in-bang">Ngành in bằng VI<span class="kt-font-danger">*</span>:</label>
                        <input
                            v-model="isForm.nganh_in_bang"
                            type="text"
                            name="input-nganh-in-bang"
                            id="input-nganh-in-bang"
                            class="form-control"
                            placeholder="Ngành in bằng VI"
                        >
                    </div>
                    <div class="item-form form-group">
                        <label for="input-nganh-in-bang-en">Ngành in bằng EN<span class="kt-font-danger">*</span>:</label>
                        <input
                            v-model="isForm.nganh_in_bang_en"
                            type="text"
                            name="input-nganh-in-bang-en"
                            id="input-nganh-in-bang-en"
                            class="form-control"
                            placeholder="Ngành in bằng EN"
                        >
                    </div>
                    <div class="item-form form-group">
                        <label for="input-chuyen-nganh-in-bang">Chuyên ngành in bằng VI<span class="kt-font-danger">*</span>:</label>
                        <input
                            v-model="isForm.chuyen_nganh_in_bang"
                            type="text"
                            name="input-chuyen-nganh-in-bang"
                            id="input-chuyen-nganh-in-bang"
                            class="form-control"
                            placeholder="Chuyên ngành in bằng VI"
                        >
                    </div>
                    <div class="item-form form-group">
                        <label for="input-chuyen-nganh-in-bang-en">Chuyên ngành in bằng EN<span class="kt-font-danger">*</span>:</label>
                        <input
                            v-model="isForm.chuyen_nganh_in_bang_en"
                            type="text"
                            name="input-chuyen-nganh-in-bang-en"
                            id="input-chuyen-nganh-in-bang-en"
                            class="form-control"
                            placeholder="Chuyên ngành in bằng EN"
                        >
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="page-create-frame__control">
                            <button
                                class="btn btn-success width-button mt-col"
                                @click="onClickSave()"
                            >
                                Lưu
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";

export default {
    name: 'CreateFrame',
    components: {
        Loading,
    },
    computed: {ctId() {
            return this.isForm.branch_object_id;
        }
    },
    watch: {
        branchObjectId() {
            const BRANCH_OBJECT = this.listBranchObject.find(branch => branch.id === this.isForm.branch_object_id);

            if (BRANCH_OBJECT) {
                this.isForm.branch_object_code = BRANCH_OBJECT.brand_code;
                this.isForm.branch_table_name = BRANCH_OBJECT.chuyen_nganh;
                this.isForm.chuyen_nganh = BRANCH_OBJECT.chuyen_nganh;
            } else {
                this.isForm.branch_object_code = null;
                this.isForm.branch_table_name = '';
                this.isForm.chuyen_nganh = '';
            }
        }
    },
    data() {
        return {
            isLoading: false,

            isForm: {
                name: '',
                name_en: null,
                number_of_period: 0,
                description: '',
                brand_code: null,
                // khoa: '',
                nganh: '',
                chuyen_nganh: '',
                noi_dung: '',
                nganh_in_bang: '',
                nganh_in_bang_en: '',
                chuyen_nganh_in_bang: '',
                chuyen_nganh_in_bang_en: '',
            },

            isFormName: {
                name: 'Tên',
                name_en: 'Tên tiếng anh',
                number_of_period: 'Tổng số giai đoạn',
                // description: 'Mô tả',
                brand_code: 'Chuyên ngành học',
                // khoa: 'Khoá',
                // nganh: 'Tên ngành',
                // chuyen_nganh: 'Tên chuyên ngành',
                // noi_dung: 'Nội dung',
                nganh_in_bang: 'Ngành in bằng VI',
                nganh_in_bang_en: 'Ngành in bằng EN',
                chuyen_nganh_in_bang: 'Chuyên ngành in bằng VI',
                chuyen_nganh_in_bang_en: 'Chuyên ngành in bằng EN',
            },

            listBranch: [],
            listBranchObject: [],
            listBrand: [],
        }
    },
    created () {
        this.initData();
    },
    methods: {
        async initData() {
            this.isLoading = true;
            await this.handleGetListBranch();
            this.isLoading = false;
        },
        async handleGetListBranch() {
            try {
                const listBranch = await axios.get(`/api/v1/brand-list?group_by=0`);

                this.listBranch = listBranch || [];
            } catch (error) {
                console.log(error);
            }
        },
        async handleGetListBranch() {
            try {
                let listBrand = [];
                let _this = this;
                await axios.get(`/api/v1/brand/get-list`, {
                    custom_err: false
                    })
                    .then((response) => {
                        listBrand = response.data;
                        $("select[name='select-brand']").select2({
                            placeholder: 'Chuyên ngành học',
                            width: '100%',
                        }).change(() => {
                            _this.isForm.brand_code = $("select[name='select-brand']").val();
                        });
                    })
                    .catch((error) => {
                        this.is_loading = false;
                        alert('Không thể tải danh sách ngành, vui lòng thử lại');
                    });

                this.listBrand = listBrand || [];
            } catch (error) {
                console.log(error);
            }
        },
        onClickSave() {

            // init data
            const BRANCH_CODE = this.handleGetItemInArr(this.listBranch, 'id', this.isForm.brand_code);
            const BODY = {
                name: this.isForm.name,
                name_en: this.isForm.name_en,
                number_of_period: this.isForm.number_of_period,
                description: this.isForm.description,
                brand_code: this.isForm.brand_code,
                // khoa: this.isForm.khoa,
                nganh: this.isForm.nganh,
                chuyen_nganh: this.isForm.chuyen_nganh,
                noi_dung: this.isForm.noi_dung,
                nganh_in_bang: this.isForm.nganh_in_bang,
                nganh_in_bang_en: this.isForm.nganh_in_bang_en,
                chuyen_nganh_in_bang: this.isForm.chuyen_nganh_in_bang,
                chuyen_nganh_in_bang_en: this.isForm.chuyen_nganh_in_bang_en,
            };

            // validate dữ liệu
            let _validateName = this.isFormName;
            let _validate = false;
            let _validateStr = '';
            Object.keys(BODY).forEach(function(key) {
                if ((BODY[key] == '' || BODY[key] == null) && typeof _validateName[key] != "undefined") {
                    _validateStr += _validateName[key] + ' không được bỏ trống!\n';
                    _validate = true;
                }
            });

            if (_validate == true) {
                alert (_validateStr);
                return false;
            }

            if (this.isForm.number_of_period < 1) {
                alert ("Số giai đoạn không được bé hơn 1");
                return false;
            }

            // call ajax
            this.isLoading = true;
            axios.post(`/admin/curriculum/storage`, BODY, {
                    custom_err: false
                })
                .then(() => {
                    alert('Tạo khung chương trình thành công');
                    window.location.replace(`/admin/training_frame/list_frame`);
                    this.isLoading = false;
                })
                .catch((error) => {
                    alert(error.message);
                    this.isLoading = false;
                })
        },
        handleGetItemInArr(arr, key, value) {
            const ITEM = arr.find(item => item[key] === value);

            return ITEM;
        }
    },
}
</script>

<style lang="scss" scoped>
.page-create-frame {
    &__control {
        text-align: right;

        button {
            min-width: 100px;
        }
    }

    &__form {
        .item-form {
            margin-bottom: 10px;
        }
    }

    .width-button {
        min-width: 100px
    }
}
</style>
