<template>
  <b-container fluid>
    <b-row class="mb-3">
        <b-col sm="3" md="3" xl="3" >
            <label for="term-select">Học kỳ</label>
            <b-form-select id="term-select" v-model="selected" :options="options"></b-form-select>
        </b-col>
        <b-col sm="3" md="3" xl="3" >
            <label for="select-department">Bộ môn</label>
            <b-form-select id="term-department" v-model="selected" :options="options"></b-form-select>
        </b-col>
        <b-col sm="3" md="3" xl="3" >
            <label for="btn-filter" class="w-100">Lọc dữ liệu</label>
            <b-button id="btn-filter" class="w-100" variant="primary">Lọc dữ liệu</b-button>
        </b-col>
        <b-col sm="3" md="3" xl="3" class="w-100">
            <label for="btn-add" class="w-100">Thêm mới khóa học</label>
            <b-button variant="success" id="btn-add" class="w-100">Thêm khóa học mới </b-button>
        </b-col>
    </b-row>
    <b-row>
    </b-row>
  </b-container>
</template>

<script>
export default {
}
</script>

<style>

</style>
