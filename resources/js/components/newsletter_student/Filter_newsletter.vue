<template>
<div class="row">
    <div class="col-sm-3 col-md-3 form-group mb-0 mt-2">
        <div class="input-group">
            <select class="form-control" v-model="searchData.catid" name="type" id="type">
                <option selected :value="null">Loại thông báo</option>
                <option v-for="(category, index) in list_categorys" :value="category.id" :key="index">{{ category.title }}</option>
            </select>
        </div>
    </div>
    <div class="col-sm-3 col-md-3 form-group mb-0 mt-2">
        <div class="input-group">
            <select class="form-control" v-model="searchData.ordering" name="priority" id="priority">
                <option selected :value="null">Độ ưu tiên</option>
                <option v-for="ordering in listOrdering" :value="ordering.value">
                    {{ ordering.text }}
                </option>
            </select>
        </div>
    </div>
    <div class="col-sm-3 col-md-3 form-group mb-0 mt-2">
        <div class="input-group">
            <input type="datetime-local" class="form-control" v-model="searchData.start_time" name="start_time" />
            <div class="input-group-append">
                <span class="input-group-text">
                    Từ ngày
                </span>
            </div>
        </div>
    </div>
    <div class="col-sm-3 col-md-3 form-group mb-0 mt-2">
        <div class="input-group">
            <input type="datetime-local" class="form-control" v-model="searchData.end_time" name="end_time" />
            <div class="input-group-append">
                <span class="input-group-text">
                    Đến ngày
                </span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-6 form-group mb-0 mt-2">
        <div class="input-group">
            <select class="form-control" v-model="searchData.state" name="state" id="state">
                <option selected :value="null">Trạng thái xuất bản</option>
                <option value="0">Chưa xuất bản</option>
                <option value="1">Đã xuất bản</option>
            </select>
        </div>
    </div>
    <div class="col-sm-6 col-md-6 form-group mb-0 mt-2">
        <div class="input-group">
            <input type="text" name="search" class="form-control" v-model="searchData.search_title" placeholder="Tìm kiếm" />
        </div>
    </div>
</div>
</template>

<script>
export default {
    name: 'FilterNewsletter',
    props: {
        searchData: {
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
    },
    methods: {

    }
}
</script>
