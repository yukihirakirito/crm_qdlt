<template>
    <div class="kt-container kt-container--fluid px-3" id="fast-search-wrapper">
        <div class="kt-header__topbar-item">
            <div class="kt-header__topbar-wrapper tooltip-container" id="kt_offcanvas_toolbar_search_toggler_btn" style="font-size: 18px;">
                <span class="kt-header__topbar-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                        class="lucide lucide-search-icon lucide-search search-icon"
                        style="color: #AAAAAA;">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.3-4.3"/>
                    </svg>
                </span>
            </div>  
            <div id="fast-search" class="kt-quick-search align-items-center align-self-center position-relative" style="width: 300px;">
                <input v-model="text" type="search" autocomplete="off" id="search" placeholder="Nhập mã sinh viên..." name="query" @keyup.enter="search" />
                <div id="result-search-box" class="kt-quick-search__wrapper bg-light position-absolute result-search-box p-0" >
                    <div class="kt-quick-search__result">
                        <div v-for="item in data" class="kt-quick-search__section">
                            <item-search :item="item"></item-search>
                        </div>
                    </div>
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
        name: "FastSearch",
        data (){
            return {
                text: '',
                data: [],
                check_user : true,
            }
        },
        methods:{
            getResultAdvanceSearch() {
                if (!this.text) {
                    return ;
                }
                this.data = [];
                axios.post('/api/v1/advance_search', {
                    text: this.text,
                    check_user: this.check_user,
                })
                .then(response => {
                    console.log(response);
                    if (response.data) {
                        response.data.map((v,i) => {
                            this.data.push(v);
                        })
                    }
                })
                .catch(error => {
                    console.log(error)
                })

            },
            search() {
                if(this.data.length == 0){
                    this.getResultAdvanceSearch()
                }else{
                    let userSelected = this.data[0];
                    window.location.href = userSelected.link;
                }
            },
        },
        watch: {
            text(){
                if(this.text === ""){
                    this.data = [];
                }
            }
        }
    }
</script>

<style>
    #fast-search-wrapper{
        border: 1px solid #e4e5ed;
        border-radius: 6px;
    }
    input[type="search" i] {
        padding: 0px;
        border: none;
        outline: none;
    }
    input[type="search"]::-webkit-search-cancel-button {
        -webkit-appearance: none;
        appearance: none;
        display: none;
    }
    
    input#search{
        width: 100%;
        height: 100%;
        font-size: 1.1rem;
        border: none;
        padding: 5px;
        -webkit-transition: width .55s ease;
        -moz-transition: width .55s ease;
        -ms-transition: width .55s ease;
        -o-transition: width .55s ease;
        transition: width .55s ease;
    }
    .tooltip-container {
        position: relative;
        display: inline-block;
        cursor: pointer;
    }

    .result-search-box{
        display: none;
        width: 300px;
        padding: 0px 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        top: 135%;
    }

    .kt-header__topbar-item:focus-within .result-search-box{
        display: block;
    }
    .result-search-box:active{
        display: block;
    }
    #fast-search .kt-quick-search__result .kt-quick-search__section{
        margin-bottom: 0px;
    }
</style>
