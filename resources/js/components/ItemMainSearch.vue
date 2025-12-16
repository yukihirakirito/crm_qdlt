<template>
    <div class="kt-quick-search__item px-3 py-2" @click="selected(itemSearch.link)">
        <div class="kt-quick-search__item-icon">
            <i class="kt-font-primary" v-bind:class="[itemSearch.icon]"></i>
        </div>
        <div class="kt-quick-search__item-wrapper">
            <a :href="itemSearch.link" class="kt-quick-search__item-title">
                {{ itemSearch.title }}
            </a>
            <div class="kt-quick-search__item-desc">
                {{ itemSearch.description }}
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        props: {
            item: {
                type: Object,
            }
        },
        name: "ItemMainSearch",
        data() {
            return {
                itemSearch: this.item
            }
        },
        methods:{
            selected(link){
                window.location.href = link;
            }
        }
    }
</script>

<style scoped>
.kt-quick-search__item{
    cursor: pointer;
}
.kt-quick-search__item:hover{
    box-shadow: 0 0 5px rgb(222, 222, 225);
}
</style>
