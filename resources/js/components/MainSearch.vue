<template>
    <div class="kt-quick-search kt-quick-search--offcanvas" id="kt_quick_search_offcanvas">
        <form method="get" action="" class="kt-quick-search__form">
            <div class="form-group">
                <div class="kt-checkbox-inline">
                    <label class="kt-checkbox kt-checkbox--tick kt-checkbox--success">
                        <input type="checkbox" v-model="check_user">Sinh viên
                        <span></span>
                    </label>
                    <label class="kt-checkbox kt-checkbox--tick kt-checkbox--success">
                        <input type="checkbox" v-model="check_course">Khoá học
                        <span></span>
                    </label>
                    <label class="kt-checkbox kt-checkbox--tick kt-checkbox--success">
                        <input type="checkbox" v-model="check_group">Lớp học
                        <span></span>
                    </label>
                    <label class="kt-checkbox kt-checkbox--tick kt-checkbox--success">
                        <input type="checkbox" v-model="check_subject">Môn học
                        <span></span>
                    </label>
                </div>
            </div>
            <div class="input-group div-search">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="flaticon2-search-1"></i></span>
                </div>
                <input v-model="text" type="text" class="form-control" placeholder="Tìm kiếm..." name="query" @keyup.enter="search">
                <div class="input-group-append"><span class="input-group-text"><i class="la la-close kt-quick-search__close"></i></span></div>
                <small>Nhấn enter để tìm kiếm</small>
            </div>
        </form>
        <div class="kt-quick-search__wrapper">
            <div class="kt-quick-search__result">
                <div class="kt-quick-search__category">
                    Kết quả
                </div>
                <div v-for="item in data" class="kt-quick-search__section">
                    <item-search :item="item"></item-search>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import ItemSearch from './ItemMainSearch';
    export default {
        components: {
            ItemSearch
        },
        name: "MainSearch",
        data() {
            return {
                text: '',
                data: [],
                terms: [],
                select_term: '',
                check_user: true,
                check_course: true,
                check_group: true,
                check_subject: true,
            }
        },
        mounted() {
            if (localStorage.check_user) {
                this.check_user = JSON.parse(localStorage.check_user);
            }
            if (localStorage.check_course) {
                this.check_course = JSON.parse(localStorage.check_course);
            }
            if (localStorage.check_group) {
                this.check_group = JSON.parse(localStorage.check_group);
            }
            if (localStorage.check_subject) {
                this.check_subject = JSON.parse(localStorage.check_subject);
            }


        },
        watch: {
            check_user(status) {
                localStorage.check_user = status;
                this.search();
            },
            check_course(status) {
                localStorage.check_course = status;
                this.search();
            },
            check_group(status) {
                localStorage.check_group = status;
                this.search();
            },
            check_subject(status) {
                localStorage.check_subject = status;
                this.search();
            }
        },
        methods: {
            getResultAdvanceSearch() {
                if (!this.text) {
                    return ;
                }
                $('.div-search').addClass('kt-spinner kt-spinner--sm kt-spinner--success kt-spinner--right kt-spinner--input');
                this.data = [];
                axios.post('/api/v1/advance_search', {
                    text: this.text,
                    term_id: this.select_term,
                    check_user: this.check_user,
                    check_course: this.check_course,
                    check_group: this.check_group,
                    check_subject: this.check_subject,
                })
                .then(response => {
                    if (response.data) {
                        response.data.map((v,i) => {
                            this.data.push(v);
                        })
                    }
                })
                .catch(error => {
                    console.log(error)
                })
                .then(() => {
                    $('.div-search').removeClass('kt-spinner kt-spinner--sm kt-spinner--success kt-spinner--right kt-spinner--input');
                })
            },
            search() {
                this.getResultAdvanceSearch()
            },
            selectedTerm() {
                if (!this.text) {
                    return ;
                }
                this.search();
            }
        },
        created() {
        }
    }
</script>

<style scoped>

</style>
