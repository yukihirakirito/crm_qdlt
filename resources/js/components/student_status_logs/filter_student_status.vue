<template>
<div class="row">
    <div class="col-sm-3 col-md-3 form-group mb-0">
        <label for="">Mã sinh viên</label>
        <input type="text" name="search" class="form-control" v-model="searchData.user_search" placeholder="Tìm kiếm sinh viên / Enter..." style="height: 38px;" />
    </div>
    <div class="col-sm-3 col-md-3 form-group mb-0">
        <label for="">Kỳ học</label>
        <select class="form-control" id="option-status_true" v-model="searchData.term_id" style="height: 38px;">
            <option value="-1" selected>Kỳ học</option>
            <option v-for="term in list_term" :value="term.id">
                {{ term.term_name }}
            </option>
        </select>
    </div>
    <div class="col-sm-3 col-md-3 form-group mb-0">
        <label for="">Trạng thái học</label>
        <select class="form-control" id="option-status_true" v-model="searchData.study_status" style="height: 38px;">
            <option value="null" selected>Trạng thái</option>
            <option v-for="study_status in list_study_status" :value="study_status.uid" v-if="study_status.uid != 'N/A'">
                {{ study_status.value }}
            </option>
        </select>
    </div>
    <div class="col-sm-3 col-md-3 form-group mb-0">
        <label for="">Số bản ghi/trang</label>
        <input v-model="searchData.num_per_page" type="number" class="form-control w-100" placeholder="Số bản ghi/trang" style="height: 38px;">
    </div>
</div>
</template>

<script>
import ItemSearch from '../ItemMainSearch';

export default {
    components: {
        ItemSearch
    },
    name: 'FilterStudent',
    props: {
        searchData: {
            type: Object,
            require: true,
            default: {},
        },
        list_study_status: {
            type: Array,
            require: true,
            default: [],
        },
        list_term: {
            type: Array,
            require: true,
            default: [],
        },
    },
    data() {
        return {
            dataSearch: [],
        }
    },
    methods: {
        searchStudent() {
            if (this.searchData.user_search.length >= 1) {
                axios.post('/api/v1/advance_search', {
                        text: this.searchData.user_search,
                        check_user: this.searchData.check_user,
                        num_per_page: this.searchData.num_per_page,
                    })
                    .then(response => {
                        this.dataSearch = response.data;
                        $('.show-data-search-user').css({
                            "opacity": "1",
                            "padding": "8px",    
                            "height": "35vh",
                            "padding": "12px",
                            "overflow": "scroll",
                            "overflow-x": "hidden",
                        });
                    })
                    .catch(error => {
                        console.log(error)
                    })
            }
        },
        setDataSearchStudent(user_search) {
            this.searchData.user_search = user_search;
            this.clickCloseDataSearch();
        },
        clickCloseDataSearch() {
            $('.show-data-search-user').css({
                "opacity": "0",
                "height": "0",
                "padding": "0 8px",
                "overflow": "hidden",
                "transition": "all .3s ease .15s",
            });
        }
    }
}
</script>

<style>
    .show-data-search-user {
        overflow-y: scroll;
        position: absolute;
        background: white;
        width: 31.5%;
        max-height: 35vh;
        text-align: center;
        margin: 41px 0 0 14px;
        border-radius: 10px;
        padding: 12px;
        z-index: 1;
        box-shadow: rgb(194 194 209) 0px 0px 23px 4px;
        transition: 2s;
        /* hidden */
        opacity:0;
        height: 0;
        padding: 0 8px;
        overflow: hidden;
        transition: all .3s ease .15s;
    }

    .item-data-student {
        padding: 11px;
    }
    .item-data-student:hover {
        cursor:pointer;
        background: #F5F5F5;
        border-radius: 5px;
    }

    .btn-close-data-search {
        float: right;
        position: absolute;
        margin-left: 40.5%;
        border: none;
        border-radius: 29%;
    }
    
    .show-data-search-user::-webkit-scrollbar-track
    {
        background-color: #F5F5F5;
    }

    .show-data-search-user::-webkit-scrollbar
    {
        width: 7px;
        background-color: #F5F5F5;
    }

    .show-data-search-user::-webkit-scrollbar-thumb
    {
        background-color: #ede6e6;
    }
</style>