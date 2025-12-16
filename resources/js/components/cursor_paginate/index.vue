<template>
  <div class="wrapper">
    <div class="d-flex align-items-center justify-content-between">
      <nav>
        <select class="form-control text-dark" 
          v-model="numberPerPage"
          :on-change="changePerPage()"
        >
          <option :value="10" >10</option>
          <option :value="20" >20</option>
          <option :value="50" >50</option>
          <option :value="100" >100</option>
        </select>
      </nav>
      <nav aria-label="Page navigation example">
        <ul class="pagination">
          <li class="page-item ml-2">
            <button 
              class="page-link btn-lg text-dark" 
              :disabled="currentPage < 2" 
              @click="handleClick(prevPageUrl, -1)"
            >
              <i class="fa fa-chevron-left" />
            </button>
          </li>
          <li class="page-item ml-2">
            <button class="page-link btn-lg text-dark">
              {{ currentPage }} of {{ totalPage }}
            </button>
          </li>
          <li class="page-item ml-2">
            <button 
              class="page-link btn-lg text-dark" 
              :disabled="currentPage > totalPage - 1" 
              @click="handleClick(nextPageUrl, 1)"
            >
              <i class="fa fa-chevron-right" />
            </button>
          </li>
        </ul>
      </nav>
    </div>
    <!-- <div class="controls">
      <div style="margin: auto; width: fit-content">
        <button class="btn-wrapper prev" @click="handleClick(prevPageUrl, -1)">
          <i class="fa fa-chevron-left"></i>
        </button>
        <div class="right">
          <div class="nextContainer">
            <div class="page">
              <span class="current" :data-current="currentPage">{{ currentPage }}</span>
              &nbsp;of&nbsp;
              <span class="total" :data-total="totalPage">{{ totalPage }}</span>
            </div>
            <button class="btn-wrapper next" @click="handleClick(nextPageUrl, 1)">
              <i class="fa fa-chevron-right"></i>
            </button>
          </div>
        </div>
      </div>
    </div> -->
  </div>
</template>
<script>
export default {
  props: ["perPage", "nextPageUrl", "prevPageUrl", "totalPage"],
  data() {
    return {
      currentPage: 1,
      options : [
        { value : 20, text : "10"},
        { value : 10, text : "20"},
        { value : 30, text : "30"},
        { value : 40, text : "40"},
        { value : 50, text : "50"},
      ],
      numberPerPage : 0
    }
  },
  created(){
    this.numberPerPage = this.perPage
  },
  methods: {
    handleClick(pageUrl, number) {
      if (pageUrl) {
        this.$emit('change-page', pageUrl);
        this.currentPage = this.currentPage + number;
      }
    },
    changePerPage(){
      this.$emit('changePerPage', this.numberPerPage);
    }
  }
}
</script>
<style lang="css"> 
@import url(https://fonts.googleapis.com/css?family=Lato:300|Gentium+Book+Basic:400italic|Open+Sans:700);

 .wrapper {
   user-select: none;
   margin-top: 10px;
   margin-bottom: 50px;
 }

 .controls * {
   margin: 0;
   box-sizing: border-box;
 }

 .controls {
   position: relative;
   font-family: 'Lato', sans-serif;
   color: #585858;
   margin: auto;
   transition: all 0.3s ease;
 }

 .controls .left{
   position: absolute;
 }

 .controls .right {
   display: inline-block;
   left: 40px;
 }

 .controls button {
   width: 34px;
   height: 34px;
   line-height: 34px;
   border: 1px solid #dfdfdf;
   border-radius: 35px;
   font-size: 14px;
   color: #585858 !important;
 }

 .controls button:hover {
   border: 2px solid #585858;
   background-color: #585858;
   color: #00ccff !important;
 }

 .controls .prev {
   float: left;
 }

 .controls .next {
   float: right;
 }

 .controls i {
   position: relative;
 }

 .controls .page {
   float: left;
   text-align: center;
   width: fit-content;
   margin: 0 5px 0 5px;
   padding: 0 15px;
   height: 35px;
   font-size: 14px;
   font-weight: bold;
   line-height: 30px;
   border: 1px solid #dfdfdf;
   border-radius: 35px;
   text-shadow: 0 1px 1px #585858;
   overflow: hidden;
 }

 .btn-wrapper {
   background: none;
   border: none;
   text-align: center;
   display: inline-block;
   margin: 0px;
   padding: 0px;
 }
 .text-dark {
  font-weight: 600;
  color: #6c6c6c !important;

 }
 ul {
  margin: 0px;
  padding: 0px;
 }
</style>