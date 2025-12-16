<template>
<div class="row">
    <div class="modal fade" id="create-newsletter_student" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_1" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel_1" v-if="type == 'CREATE' || type == 'EDIT'">{{ titleModal }} </h5>
                    <h5 class="modal-title" id="exampleModalLabel_1" v-else>{{ row.title }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-sm-12 col-md-12 p-0 model-newsletter_student">
                        <div class="row" v-if="type == 'CREATE' || type == 'EDIT'">
                            <div class="col-sm-4 col-md-4 form-group">
                                <input type="text" name="title" class="form-control" v-model="row.title" placeholder="Tiêu đề" required />
                            </div>
                            <div class="col-sm-4 col-md-4 form-group">
                                <div class="input-group">
                                    <select class="form-control" v-model="row.catid" name="type" id="type">
                                        <option v-for="(category, index) in list_categorys" :value="category.id" :key="index" >{{ category.title }}</option>
                                    </select>
                                    <div class="input-group-append">
                                        <span class="input-group-text">Loại</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 form-group">
                                <div class="input-group">
                                    <select class="form-control" v-model="row.ordering" name="priority" id="priority" required>
                                        <option v-for="ordering in listOrdering" :value="ordering.value">
                                            {{ ordering.text }}
                                       </option>
                                    </select>
                                    <div class="input-group-append">
                                        <span class="input-group-text">Ưu tiên</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 form-group">
                                <div class="input-group">
                                   <select class="form-control" v-model="row.state" name="state" id="state" required>
                                        <option :value="0">Chưa xuất bản</option>
                                        <option :value="1">Xuất bản</option>
                                    </select>
                                    <div class="input-group-append">
                                        <span class="input-group-text">Trạng thái</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 form-group">
                                <div class="input-group">
                                    <input 
                                        type="datetime-local" 
                                        class="form-control" 
                                        v-model="row.start_time" 
                                        name="start_time" 
                                        :disabled="row.state == 1" 
                                        required 
                                    />
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            Xuất bản
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 form-group">
                                <div class="input-group">
                                    <input 
                                        type="datetime-local" 
                                        class="form-control" 
                                        v-model="row.end_time" 
                                        name="end_time" 
                                        required 
                                    />
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            Hết hạn
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-12 form-group">
                                <editor 
                                    :customDisplay="false" 
                                    v-model="row.content" 
                                    :imageToBase64="true"
                                >
                                </editor>
                            </div>
                        </div>
                        <div class="row" v-else>
                            <div v-html="row.content" class="content ql-editor"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary" v-if="type == 'CREATE' || type == 'EDIT'" @click="createEditNewsletterStudent(false)">{{ titleButton }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
</template>

<script>
import VueEditor from '../custom-editor/index.vue';

export default {
    name: 'ModalNewsletter',
    components: {
        editor: VueEditor,
    },
    props: {
        type: {
            type: String,
            require: true,
            default: null,
        },
        row: {
            type: Object,
            require: true,
            default: {},
        },
        list_categorys: {
            type: Array,
            require: true,
            default: [],
        },
        listOrdering: {
            type: Array,
            require: true,
            default: [],
        },
        list_newsletter_students: {
            type: Array,
            require: true,
            default: [],
        },
        indexEdit: {
            type: Number,
            require: true,
            default: -1,
        }
    },
    computed: {
        titleModal() {
            switch (this.type) {
                case 'CREATE': {
                    return 'Tạo mới Bảng Tin'
                }

                case 'EDIT': {
                    return 'Chỉnh sửa Bảng Tin'
                }

                case 'VIEW': {
                    return 'Xem trước của Tin'
                }

                default: {
                    return '';
                }
            }
        },
        titleButton() {
            switch (this.type) {
                case 'CREATE': {
                    return 'Tạo mới'
                }

                case 'EDIT': {
                    return 'Lưu thông tin'
                }

                default: {
                    return '';
                }
            }
        }
    },
    methods: {
        createEditNewsletterStudent(reload) {
            if ( this.row.title == null || this.row.content == null) {
                this.alertStatus('warning', `Các trường chưa được nhập đầy đủ, vui lòng nhập thêm!`, 'model-newsletter_student');
                return;
            }

            // Chuẩn bị dữ liệu để gửi lên server với mapping đúng
            const submitData = {
                id: this.row.id,
                title: this.row.title,
                full_text: this.row.content, // Backend vẫn expect full_text
                start_time: this.row.start_time,
                end_time: this.row.end_time,
                state: this.row.state,
                catid: this.row.catid,
                ordering: this.row.ordering,
                accept_overwrite_top: this.row.accept_overwrite_top
            };
            axios.post('/admin/newsletter_student/createEdit', submitData)
            .then((res) => {
                if (res.error) {
                    $('alert-warning-newsletter_student').remove();
                    if(confirm(res.text_error)) {
                        this.row.accept_overwrite_top = true;
                        this.createEditNewsletterStudent(true);
                    }
                    return;
                }

                if (this.row.id != -1) {
                    // Cập nhật dữ liệu trong list với cấu trúc announcements
                    this.list_newsletter_students[this.indexEdit].title = this.row.title;
                    this.list_newsletter_students[this.indexEdit].content = this.row.content;
                    this.list_newsletter_students[this.indexEdit].published_at = res.start_time;
                    this.list_newsletter_students[this.indexEdit].expires_at = res.end_time;
                    this.list_newsletter_students[this.indexEdit].author = this.row.created_by;
                    this.list_newsletter_students[this.indexEdit].updated_by = res.last_modifier;
                    this.list_newsletter_students[this.indexEdit].type = res.type || this.row.catid;
                    this.list_newsletter_students[this.indexEdit].priority = res.priority;
                    this.list_newsletter_students[this.indexEdit].is_published = this.row.state == 1;
                    this.list_newsletter_students[this.indexEdit].is_featured = res.is_featured;
                    this.list_newsletter_students[this.indexEdit].is_urgent = res.is_urgent;

                    // Giữ lại các trường cũ để tương thích
                    this.list_newsletter_students[this.indexEdit].full_text = this.row.content;
                    this.list_newsletter_students[this.indexEdit].start_time = res.start_time;
                    this.list_newsletter_students[this.indexEdit].end_time = res.end_time;
                    this.list_newsletter_students[this.indexEdit].created_by = this.row.created_by;
                    this.list_newsletter_students[this.indexEdit].last_modifier = res.last_modifier;
                    this.list_newsletter_students[this.indexEdit].state = this.row.state;
                    this.list_newsletter_students[this.indexEdit].catid = this.row.catid;
                    this.list_newsletter_students[this.indexEdit].ordering = this.row.ordering;

                    this.alertStatus('success', `Update Bảng Tin Thành công! Bảng Tin - ${this.row.title}`, 'header-newsletter_students');
                }

                if (this.row.id == -1) {
                    // Cập nhật row với dữ liệu mới từ server
                    this.row.id = res.id;
                    this.row.created_by = res.created_by;
                    this.row.last_modifier = res.last_modifier;
                    this.row.author = res.created_by;
                    this.row.updated_by = res.last_modifier;
                    this.row.type = res.type || this.row.catid;
                    this.row.priority = res.priority;
                    this.row.is_published = this.row.state == 1;
                    this.row.is_featured = res.is_featured;
                    this.row.is_urgent = res.is_urgent;
                    this.row.published_at = res.start_time;
                    this.row.expires_at = res.end_time;

                    this.alertStatus('success', `Created Bảng Tin Thành công! Bảng Tin - ${this.row.title}`, 'header-newsletter_students');
                }
                $('#create-newsletter_student').modal('hide');
                this.$emit('update-list', this.list_newsletter_students);

            })
            .catch((err) => {
                console.log(err);
            });
        },
        // show status of popup
        alertStatus(status, content, text_class) {
            // append a status
            $(`.${text_class}`).prepend(`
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
    }
}
</script>
