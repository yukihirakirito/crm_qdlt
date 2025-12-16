<template>
<div class="row">
    <loading :active.sync="isLoading" :can-cancel="true" :is-full-page="fullPage"></loading>
    <div class="col-sm-12 pb-4 header-popup-filter">
        <div class="card">
            <div class="card-body">
                <form method="get" @submit.prevent="getListPopup" ref="filterPopup">
                    <div class="col-sm-12 col-md-12 pl-0">
                        <div class="row mt-2 align-items-center">
                            <div class="col-sm-2 col-md-2 form-group m-0">
                                <select class="form-control" name="status" id="status">
                                    <option value="" selected>Trạng Thái</option>
                                    <option v-for="status in listStatus" :value="status.value">
                                        {{ status.text }}
                                    </option>
                                </select>
                            </div>
                            <div class="col-sm-2 col-md-2 form-group m-0">
                                <div class="input-group select_date_popup-start_time">
                                    <input type="datetime-local" class="form-control" name="start_time">
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            Start
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 form-group m-0">
                                <div class="input-group select_date_popup-end_time">
                                    <input type="datetime-local" class="form-control" name="end_time">
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            End
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fa-solid fa-filter mr-2"></i>Lọc dữ liệu
                                </button>
                            </div>
                            <div class="col-sm-2 col-md-2">
                                <button type="button" class="btn btn-success button-create-popup w-100" @click="showModalCreate">
                                    <i class="fa-solid fa-plus mr-2"></i>Tạo thông báo mới
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- table list popup -->
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <table class="table table-striped table-manager-popup" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tiêu đề</th>
                            <th>Nội dung</th>
                            <th>Bắt đầu</th>
                            <th>Kết thúc</th>
                            <th>Người tạo</th>
                            <th>Cập nhật</th>
                            <th class="text-center">Trạng thái</th>
                            <!-- <th class="text-center">Thao tác</th> -->
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(popup, index) in listPopups">
                            <td>{{ index+1 }}</td>
                            <td>{{ popup.title.length >= 50 ? popup.title.slice(0,30) + '...' : popup.title }}</td>
                            <td v-html="popup.content.length >= 50 ? popup.content.slice(0,70) + '...' : popup.content" class="show-content-popup"></td>
                            <td>{{ popup.start_time }}</td>
                            <td>{{ popup.end_time }}</td>
                            <td>{{ popup.created_by }}</td>
                            <td>{{ popup.updated_by }}</td>
                            <td class="text-center">
                                <span v-if="popup.status == 1" class="badge badge-success badge-pill p-2">
                                    Hoạt động
                                </span>
                                <span v-else class="badge badge-danger badge-pill p-2">
                                    Không hoạt động
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="dropdown ml-auto">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                            type="button" :id="'dropdown' + popup.id" 
                                            data-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right" :aria-labelledby="'dropdown' + popup.id">
                                        <a class="dropdown-item" href="#" @click.prevent="previewPopup(index)">
                                            <i class="fas fa-eye"></i> Xem chi tiết
                                        </a>
                                        <a class="dropdown-item" href="#" @click.prevent="getDataEditPopup(popup.id, index)">
                                            <i class="fas fa-edit"></i> Chỉnh sửa
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item text-danger" href="#" @click.prevent="deletePopup(popup.id, index)">
                                            <i class="fas fa-trash"></i> Xóa
                                        </a>
                                    </div>
                                </div>
                                <!-- <button type="button" class="btn btn-primary" @click="previewPopup(index)">
                                    Xem
                                </button>
                                <button type="button" class="btn btn-primary" @click="getDataEditPopup(popup.id, index)">
                                    Sửa
                                </button>
                                <button type="button" class="btn btn-danger" @click="deletePopup(popup.id, index)">
                                    Xóa
                                </button> -->
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- end -->

    <div class="modal fade" id="preview-popup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_1" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel_1">Xem trước Popup</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-sm-12 col-md-12 pl-0">
                        <p class="h3 popup-header text-center mb-4">{{ dataPreviewPopup.title }}</p>
                        <div v-html="dataPreviewPopup.content" class="content ql-editor"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <form @submit.prevent="createdPopup" ref="formCreatePopup" id="formCreatePopup">
        <div class="modal fade" id="create-popup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_1" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel_1">Tạo Mới </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="col-sm-12 col-md-12 pl-0">
                            <div class="row">
                                <div class="col-sm-6 col-md-6 form-group">
                                    <input type="text" name="title" class="form-control" placeholder="Tiêu đề" required />
                                </div>
                                <div class="col-sm-6 col-md-6 form-group">
                                    <select class="form-control" name="status" id="status" required>
                                        <option disabled selected>Trạng Thái</option>
                                        <option v-for="status in listStatus" :value="status.value">
                                            {{ status.text }}
                                        </option>
                                    </select>
                                </div>
                                <div class="col-sm-6 col-md-6 form-group">
                                    <div class="input-group select_date_popup-start_time">
                                        <input type="datetime-local" class="form-control" name="start_time" required />
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                Start
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 form-group">
                                    <div class="input-group end_time_popup select_date_popup-end_time">
                                        <input type="datetime-local" class="form-control" name="end_time" required />
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                End
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-12 form-group">
                                    <editor
                                        :customDisplay="false" 
                                        v-model="dataCreatePopup"
                                        :imageToBase64="true">
                                    </editor>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary">Tạo thông báo mới</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <!-- end -->

    <!-- modal edit popup -->
    <form @submit.prevent="editPopup" ref="formEditPopup" id="formEditPopup">
            <div class="modal fade" id="edit-popup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_2" aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel_2">Chỉnh sửa</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="col-sm-12 col-md-12 pl-0">
                                <div class="row">
                                    <input type="hidden" name="id" class="id-edit-popup" />
                                    <div class="col-sm-6 col-md-6 form-group">
                                        <input type="text" v-model="edit.title" name="title" class="form-control" placeholder="Tiêu đề" required />
                                    </div>
                                    <div class="col-sm-6 col-md-6 form-group">
                                        <select class="form-control" name="status" v-model="edit.status" id="status" required>
                                            <option disabled selected>Trạng Thái</option>
                                            <option v-for="status in listStatus" :value="status.value">
                                                {{ status.text }}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6 col-md-6 form-group">
                                        <div class="input-group select_date_popup-start_time">
                                            <input type="datetime-local" class="form-control" v-model="edit.start_time" name="start_time" required>
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    Start
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 form-group">
                                        <div class="input-group end_time_edit select_date_popup-end_time">
                                            <input type="datetime-local" class="form-control" v-model="edit.end_time" name="end_time" required>
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    End
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-12 form-group">
                                        <editor 
                                            :customDisplay="false" 
                                            v-model="dataEditPopup"
                                            :imageToBase64="true">
                                        </editor>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                            <button type="submit" class="btn btn-primary">Edit</button>
                        </div>
                    </div>
                </div>
            </div>
    </form>
    <!-- end -->
</div>
</template>

<script>
import Loading from 'vue-loading-overlay';
import VueEditor from '../custom-editor/index.vue';
import 'vue-loading-overlay/dist/vue-loading.css';


export default {
    components: {
        Loading,
        editor: VueEditor,
    },
    data() {
        return {
            config: {
                headers: {
                    "Content-Type": "multipart/form-data"
                }
            },
            listStatus: [{
                    text: 'Hoạt động',
                    value: 1
                },
                {
                    text: 'Không hoạt động',
                    value: 0
                },
            ],
            // data edit
            edit: {
                title: '',
                status: 0,
                start_time: '',
                end_time: '',
            },
            listPopups: [],
            dataPreviewPopup: {},
            indexEditListPopups: 0,
            lengthPopups: 0,
            isLoading: false,
            fullPage: true,
            searchTitlePopup: "",
            dataCreatePopup: "",
            dataEditPopup: "",
        };
    },
    methods: {
        // get list popup
        getListPopup() {
            // get data filter 
            var formData_filter = new FormData(this.$refs.filterPopup);

            this.isLoading = true;
            // call to api getListPopup
            axios.get("/admin/popup/getlistPopup", {
                    params: {
                        // data search popup
                        searchTitlePopup: this.searchTitlePopup,
                        // data filter
                        status: formData_filter.get("status"),
                        start_time: formData_filter.get("start_time"),
                        end_time: formData_filter.get("end_time"),
                    }
                })
                .then((res) => {
                    this.listPopups = res.popups;
                    this.lengthPopups = res.lengthPopups;
                    this.isLoading = false;
                })
                .catch((err) => {
                    this.listPopups = [];
                    this.isLoading = false;
                    alert("Thất bại! Có lỗi xảy ra!");
                });
        },

        showModalCreate() {
            if (this.lengthPopups >= 10) {
                this.alertStatus('warning', 'Chỉ cho phép tồn tại 10 Popup cùng một lúc, vui lòng xóa 1 Popup bất kỳ để thêm Popup mới!');
                return;
            }
            $("#create-popup").modal("show");
        },

        previewPopup(index) {
            if (this.listPopups[index] != '' && this.listPopups[index] != null) {
                this.dataPreviewPopup = this.listPopups[index];
                $("#preview-popup").modal("show");
            }
        },

        // create a popup
        createdPopup() {
            // get data from formCreatePopup
            var formData = new FormData(this.$refs.formCreatePopup);
            formData.append('content', this.dataCreatePopup); 

            // call to function sendDataToServer(data, idEdit, contentPopup), send data from server 
            this.sendDataToServer(formData, null, this.dataCreatePopup);
        },

        // edit a popup
        editPopup() {
            // get data from formEditPopup
            var formData = new FormData(this.$refs.formEditPopup);
            formData.append('content', this.dataEditPopup);
            // call to function sendDataToServer(data, idEdit, contentPopup), send data from server 
            this.sendDataToServer(formData, formData.get('id'), this.dataEditPopup);
        },

        // delete a popup
        deletePopup(id, index) {
            // if agree then call to api delete
            if (confirm("Bạn có chắc chắn muốn xóa")) {
                this.isLoading = true;
                axios.delete(`/admin/popup/delete/${id}`)
                    .then((res) => {
                        // not response warning then delete element in array listPopups
                        if (!res.warning) {
                            this.listPopups.splice(index, 1);
                            this.lengthPopups -= 1;
                            this.alertStatus('success', `Delete Thành công! Popup #${index}`);
                        } else {
                            // show warning
                            this.alertStatus('warning', res.warning);
                        }
                        this.isLoading = false;
                    })
                    .catch(erro => {
                        this.isLoading = false;
                        alert("Thất bại! Có lỗi xảy ra!");
                    });
            }
        },

        // get data to edit
        async getDataEditPopup(id, index) {
            this.isLoading = true;
            const popup = this.listPopups[index];
            if (popup) {
                this.edit.title = popup.title;
                this.edit.status = popup.status;
                this.edit.start_time = moment(popup.start_time).format("YYYY-MM-DDTkk:mm");
                this.edit.end_time = moment(popup.end_time).format("YYYY-MM-DDTkk:mm");
                this.indexEditListPopups = index;
                
                $('.id-edit-popup').val(id);
                $("#edit-popup").modal("show");

                // Delay để chờ modal + editor render hoàn tất
                setTimeout(() => {
                    this.isLoading = false;
                    this.dataEditPopup = popup.content;
                }, 500); // hoặc 500ms nếu cần
            }
        },

        // send data from server sendDataToServer(data, idEdit, contentPopup)
        async sendDataToServer(formData, idEdit, content) {
            var start_time = formData.get('start_time');
            var end_time = formData.get('end_time');

            // check time, start_time <= end_time, success then call to api created or edit 
            if (this.checkTimePopup(start_time, end_time) && content != '') {
                this.isLoading = true;
                await axios.post("/admin/popup/create", formData, this.config)
                    .then((res) => {
                        // check data != undefined
                        if (res.popup && res.warning == undefined) {
                            let popup = res.popup;
                            var data = {
                                id: popup.id,
                                title: formData.get('title'),
                                content: this.dataCreatePopup,
                                start_time: moment(start_time).format("YYYY-MM-DD HH:mm:ss"),
                                end_time: moment(end_time).format("YYYY-MM-DD HH:mm:ss"),
                                created_by: popup.created_by,
                                updated_by: popup.updated_by,
                                status: formData.get('status'),
                            };

                            if (idEdit) {
                                // show data edit
                                this.listPopups[this.indexEditListPopups].title = formData.get('title');
                                this.listPopups[this.indexEditListPopups].content = this.dataEditPopup;
                                this.listPopups[this.indexEditListPopups].start_time = moment(start_time).format("YYYY-MM-DD HH:mm:ss");
                                this.listPopups[this.indexEditListPopups].end_time = moment(end_time).format("YYYY-MM-DD HH:mm:ss");
                                this.listPopups[this.indexEditListPopups].status = formData.get('status');
                                this.listPopups[this.indexEditListPopups].updated_by = popup.updated_by;
                                $('#edit-popup').modal('hide');
                                $('#formEditPopup')[0].reset();
                                this.dataEditPopup = "";
                                // show status alertStatus(status, content)
                                this.alertStatus('success', `Update Thành công! Popup - ${formData.get('title')}`);
                            } else {
                                // show data created
                                this.listPopups.unshift(data);
                                this.lengthPopups += 1;
                                $('#create-popup').modal('hide');
                                $('#formCreatePopup')[0].reset();
                                this.dataCreatePopup = "";
                                // show status alertStatus(status, content)
                                this.alertStatus('success', `Create Thành công! Popup - ${formData.get('title')}`);
                            }
                        }

                        // alert warning, server response about for client
                        if (res.warning) {
                            alert(res.warning);
                        }
                        this.isLoading = false;
                    })
                    .catch(erro => {
                        this.isLoading = false;
                        alert("thất bại! Có lỗi xảy ra!");
                    });
            }
        },

        // check time, start_time <= end_time
        checkTimePopup(start_time, end_time) {
            if (start_time != null && end_time != null) {
                if (Date.parse(start_time) <= Date.parse(end_time)) {
                    return true;
                } else {
                    alert("Chú ý: Thời gian BẮT ĐẦU phải lớn hơn hoặc bằng thời gian KẾT THÚC");
                    return false;
                }
            } else {
                return true;
            }
            return false;
        },

        // show status of popup
        alertStatus(status, content) {
            // append a status 
            $(`.header-popup-filter`).prepend(`
                <div class="alert alert-${status} alert-dismissible fade show" role="alert">
                    <strong>${content}</strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            `);

            // set time for popup, 5000 second display none, if status is warning then me not set time
            setTimeout(function () {
                $(`.alert-${status}`).css('display', 'none');
            }, status != 'warning' ? 5000 : 10000);
        },
    },
    created() {
        // get list popup at initialization
        this.getListPopup();
    },
}
</script>
