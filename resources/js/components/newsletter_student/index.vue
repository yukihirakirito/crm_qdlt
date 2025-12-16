<template>
<div class="row">
    <loading :active.sync="is_loading" :can-cancel="true" :is-full-page="full_page"></loading>
    <div class="col-sm-12 pb-4 header-newsletter_students">
        <div class="card">
            <div class="card-body">
                <div class="col-sm-12 col-md-12 p-0">
                    <FilterNewsletter :searchData="searchData" :list_categorys="list_categorys" :listOrdering="listOrdering" />
                    <div class="row mt-2 d-flex">
                        <div class="col-sm-4 col-md-6">
                            <button type="submit" class="btn btn-primary btn-block" @click="onClickFilter()">Lọc dữ liệu - Thông báo</button>
                        </div>
                        <div class="col-sm-4 col-md-6">
                            <button type="button" class="btn btn-success btn-block" @click="showModelNewsletterStudent('CREATE')">Tạo mới bảng tin</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <div class="col-sm-12 col-md-12 p-0">
                    <table class="table table-striped table-hover table-newsletter_student" style="width:100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tiêu đề</th>
                                <th>Loại</th>
                                <th>Độ ưu tiên</th>
                                <th>Xuất bản</th>
                                <th>Hết hạn</th>
                                <th>Tác giả</th>
                                <th>Cập nhật</th>
                                <th>Trạng thái</th>
                                <th>Nổi bật</th>
                                <th class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(newsletter_student, index) in list_newsletter_students" :key="index">
                                <td>{{ newsletter_student.id }}</td>
                                <td>{{ newsletter_student.title.length >= 40 ? newsletter_student.title.slice(0,50) + '...' : newsletter_student.title }}</td>
                                <td>
                                    <span class="badge" :class="getTypeBadgeClass(newsletter_student.type)">
                                        {{ getTypeLabel(newsletter_student.type) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge" :class="getPriorityBadgeClass(newsletter_student.priority)">
                                        {{ getPriorityLabel(newsletter_student.priority) }}
                                    </span>
                                </td>
                                <td>{{ formatDateTime(newsletter_student.published_at) }}</td>
                                <td>{{ formatDateTime(newsletter_student.expires_at) || 'Không giới hạn' }}</td>
                                <td>{{ newsletter_student.author || newsletter_student.created_by }}</td>
                                <td>{{ newsletter_student.updated_by || newsletter_student.last_modifier || '-' }}</td>
                                <td>
                                    <span v-if="newsletter_student.is_published" class="badge badge-success">
                                        <b-icon icon="check-lg" aria-hidden="true"></b-icon> Đã xuất bản
                                    </span>
                                    <span v-else class="badge badge-secondary">
                                        <b-icon icon="x-lg" aria-hidden="true"></b-icon> Chưa xuất bản
                                    </span>
                                </td>
                                <td>
                                    <span v-if="newsletter_student.is_featured" class="badge badge-warning">
                                        <b-icon icon="star-fill" aria-hidden="true"></b-icon> Nổi bật
                                    </span>
                                    <span v-if="newsletter_student.is_urgent" class="badge badge-danger ml-1">
                                        <b-icon icon="exclamation-triangle-fill" aria-hidden="true"></b-icon> Khẩn cấp
                                    </span>
                                </td>
                                <td class="d-flex">
                                    <button type="button" class="btn btn-primary mr-2" @click="showModelNewsletterStudent('VIEW', index)">
                                        <b-icon icon="eye" aria-hidden="true"></b-icon>
                                    </button>
                                    <button type="button" class="btn btn-warning mr-2" @click="showModelNewsletterStudent('EDIT', index)">
                                        <b-icon icon="pencil" aria-hidden="true"></b-icon>
                                    </button>
                                    <button type="button" class="btn btn-danger" @click="deleteNewsletterStudent(newsletter_student.id)">
                                        <b-icon icon="trash" aria-hidden="true"></b-icon>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="w-100 mt-2">
                    <pagination :total-pages="pagination.total_page" :total="pagination.total" :per-page="pagination.per_page" :current-page="pagination.current_page" @pagechanged="onPageChange" />
                </div>
            </div>
        </div>
    </div>
    <ModalNewsletter 
        :type="typeModal" 
        :row="row" 
        :list_categorys="list_categorys" 
        :listOrdering="listOrdering" 
        :list_newsletter_students="list_newsletter_students" 
        :indexEdit="indexEdit" 
        @update-list="updateList()"
    />
</div>
</template>

<script>
import Pagination from "../paginate/index.vue";
import Loading from "vue-loading-overlay";
import FilterNewsletter from "./Filter_newsletter.vue";
import ModalNewsletter from './Modal_newsletter.vue';
import "vue-loading-overlay/dist/vue-loading.css";

export default {
    components: {
        Pagination: Pagination,
        FilterNewsletter,
        ModalNewsletter,
        Loading,
    },
    data() {
        return {
            is_loading: false,
            full_page: true,
            searchData: {
                search_title: null,
                start_time: null,
                end_time: null,
                state: null,
                catid: null, // Sẽ là type (academic, finance, etc.)
                ordering: null, // Sẽ là priority (urgent, high, medium, low)
                page: 1,
            },
            pagination: {
                path: "",
                total: 0,
                current_page: 0,
                per_page: 0,
                total_page: 0,
            },
            row: {
                id: -1,
                title: null,
                full_text: null, // Sẽ là content
                excerpt: null, // Thêm excerpt
                start_time: null, // Sẽ là published_at
                end_time: null, // Sẽ là expires_at
                created_by: null, // Sẽ là author
                last_modifier: null, // Sẽ là updated_by
                type: 'academic', // Thay thế category
                state: 1, // Sẽ là is_published
                catid: 'academic', // Mapping sang type
                ordering: 4, // Mapping sang priority
                priority: 'low', // Thêm priority trực tiếp
                is_featured: false,
                is_urgent: false,
                accept_overwrite_top: false,
            },
            listOrdering: [
                {
                    text: 'Khẩn cấp (Top 1)',
                    value: 1,
                    priority: 'urgent'
                },
                {
                    text: 'Cao (Top 2)',
                    value: 2,
                    priority: 'high'
                },
                {
                    text: 'Trung bình (Top 3)',
                    value: 3,
                    priority: 'medium'
                },
                {
                    text: 'Thấp (Không ghim)',
                    value: 4,
                    priority: 'low'
                },
            ],
            list_newsletter_students: [],
            list_categorys: [],
            indexEdit: -1,
            typeModal: 'CREATE',
        }
    },
    created() {
        this.getListNewsletterStudent();
    },
    methods: {
        getListNewsletterStudent() {
            this.is_loading = true;
            axios.get('/api/v1/getListNewsletterStudent', {
                    params: this.searchData
                })
                .then((res) => {
                    this.list_newsletter_students = res.list_newsletter_students.data;
                    this.list_categorys = res.list_categorys;

                    let url_from = new URL(res.list_newsletter_students.first_page_url);
                    let url_to = new URL(res.list_newsletter_students.last_page_url);
                    var total_page =
                        parseInt(url_to.searchParams.get("page")) -
                        parseInt(url_from.searchParams.get("page")) +
                        1;
                    this.pagination = {
                        path: res.list_newsletter_students.path,
                        total: res.list_newsletter_students.total,
                        current_page: res.list_newsletter_students.current_page,
                        per_page: parseInt(res.list_newsletter_students.per_page),
                        total_page: total_page,
                    };
                    this.is_loading = false;
                })
                .catch((err) => {
                    console.log(err);
                    this.is_loading = false;
                });
        },
        onClickFilter() {
            this.searchData.page = 1;
            this.getListNewsletterStudent();
        },
        showModelNewsletterStudent(type, index) {
            this.typeModal = type;
            $('.alert-warning-newsletter_student').remove();

            if (type == 'CREATE') {
                this.row = {
                    id: -1,
                    title: null,
                    content: null, // Thay đổi từ full_text
                    excerpt: null,
                    start_time: null, // Sẽ là published_at
                    end_time: null, // Sẽ là expires_at
                    created_by: null, // Sẽ là author
                    last_modifier: null, // Sẽ là updated_by
                    type: 'academic', // Thay đổi từ category
                    state: 1, // Sẽ là is_published
                    catid: 'academic', // Mapping sang type
                    ordering: 4, // Mapping sang priority
                    priority: 'low',
                    is_featured: false,
                    is_urgent: false,
                    accept_overwrite_top: false,
                };
            }
            if (type == 'EDIT' || type == 'VIEW') {
                const row_newsletter = this.list_newsletter_students[index];
                this.row = {
                    id: row_newsletter.id,
                    title: row_newsletter.title,
                    content: row_newsletter.content || row_newsletter.full_text, // Hỗ trợ cả 2 trường
                    excerpt: row_newsletter.excerpt,
                    start_time: row_newsletter.published_at ? moment(row_newsletter.published_at).format("YYYY-MM-DDTkk:mm") : null,
                    end_time: row_newsletter.expires_at ? moment(row_newsletter.expires_at).format("YYYY-MM-DDTkk:mm") : null,
                    created_by: row_newsletter.author || row_newsletter.created_by,
                    last_modifier: row_newsletter.updated_by || row_newsletter.last_modifier,
                    state: row_newsletter.is_published ? 1 : 0,
                    catid: row_newsletter.type || row_newsletter.catid,
                    ordering: this.getPriorityToOrdering(row_newsletter.priority) || row_newsletter.ordering || 4,
                    priority: row_newsletter.priority,
                    is_featured: row_newsletter.is_featured,
                    is_urgent: row_newsletter.is_urgent,
                    accept_overwrite_top: false,
                };
                if (type == 'EDIT') {
                    this.indexEdit = index;
                }
            }
            window.$('#create-newsletter_student').modal('show');
        },
        deleteNewsletterStudent(id) {
            // if agree then call to api delete
            if (confirm("Bạn có chắc chắn muốn xóa")) {
                this.isLoading = true;
                axios.delete(`/admin/newsletter_student/delete/${id}`)
                    .then((res) => {
                        alert("Xóa bảng tin thành công!");
                        this.isLoading = false;
                        this.getListNewsletterStudent();
                    })
                    .catch(erro => {
                        this.isLoading = false;
                        console.log("Thất bại! Có lỗi xảy ra!");
                    });
            }
        },
        updateStateNewsletterStudent(id, index) {
            this.isLoading = true;
            axios.put(`/admin/newsletter_student/updatestate/${id}`)
            .then((res) => {
                this.isLoading = false;
                if (res.state == 0) {
                    this.list_newsletter_students[index].start_time = '0000-00-00 00:00:00';
                    this.list_newsletter_students[index].end_time = null;
                    this.list_newsletter_students[index].state = res.state;
                    this.list_newsletter_students[index].last_modifier = res.last_modifier;
                } else {
                    this.list_newsletter_students[index].state = res.state;
                    this.list_newsletter_students[index].start_time = res.start_time;
                    this.list_newsletter_students[index].end_time = res.end_time;
                    this.list_newsletter_students[index].last_modifier = res.last_modifier;
                }

                $(`.header-newsletter_students`).prepend(`
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Cập nhật trạng thái Thành công! Bảng Tin - ${this.list_newsletter_students[index].title}</strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                `);
                // set time for popup, 5000 second display none, if status is warning then me not set time
                setTimeout(function () {
                    $(`.alert-success`).css('display', 'none');
                }, 5000);
            })
            .catch(erro => {
                this.isLoading = false;
                console.log("Thất bại! Có lỗi xảy ra!");
            });
        },
        //  check status notification
        showStatus(end_time, status){
            var date= moment(new Date()).format("YYYY-MM-DDTkk:mm")
            if ((end_time == null && status == 1) || (end_time == "0000-00-00 00:00:00" && status == 1)|| (end_time >= date && status == 1)) {
                return 1;
            }
            else if (end_time >= date && status == 0) {
                return 0;
            }
            else if((end_time < date && status == 1) || (end_time < date && status == 0)){
                return 0;
            }
            else {
                return 0;
            }
        },
        onPageChange(page) {
            this.searchData.page = page;
            this.getListNewsletterStudent();
            this.pagination.pagination = page;
        },

        // Helper methods cho announcements
        getTypeLabel(type) {
            const typeLabels = {
                'academic': 'Học vụ',
                'finance': 'Tài chính',
                'event': 'Sự kiện',
                'regulation': 'Quy định',
                'opportunity': 'Cơ hội',
                'emergency': 'Khẩn cấp'
            };
            return typeLabels[type] || type;
        },

        getTypeBadgeClass(type) {
            const typeClasses = {
                'academic': 'badge-primary',
                'finance': 'badge-success',
                'event': 'badge-info',
                'regulation': 'badge-warning',
                'opportunity': 'badge-secondary',
                'emergency': 'badge-danger'
            };
            return typeClasses[type] || 'badge-light';
        },

        getPriorityLabel(priority) {
            const priorityLabels = {
                'urgent': 'Khẩn cấp',
                'high': 'Cao',
                'medium': 'Trung bình',
                'low': 'Thấp'
            };
            return priorityLabels[priority] || priority;
        },

        getPriorityBadgeClass(priority) {
            const priorityClasses = {
                'urgent': 'badge-danger',
                'high': 'badge-warning',
                'medium': 'badge-info',
                'low': 'badge-secondary'
            };
            return priorityClasses[priority] || 'badge-light';
        },

        formatDateTime(datetime) {
            if (!datetime) return null;
            return moment(datetime).format('DD/MM/YYYY HH:mm');
        },

        // Convert priority sang ordering để tương thích với form cũ
        getPriorityToOrdering(priority) {
            const priorityToOrderingMap = {
                'urgent': 1,
                'high': 2,
                'medium': 3,
                'low': 4
            };
            return priorityToOrderingMap[priority] || 4;
        },
        updateList(list) {
            console.log("Reload Data!");
            this.getListNewsletterStudent();
        }
    }
}
</script>

<style>
.table-newsletter_student td {
    vertical-align: middle;
}
</style>
