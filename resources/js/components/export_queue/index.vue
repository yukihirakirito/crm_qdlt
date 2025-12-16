<template>
  <div class="section-export-excel">
    <!-- <b-button variant="outline-dark" block @click="openPopupListFileDownload()">
      <svg
        xmlns="http://www.w3.org/2000/svg"
        x="0px"
        y="0px"
        width="20"
        height="20"
        viewBox="0 0 48 48"
      >
        <path
          fill="#4CAF50"
          d="M41,10H25v28h16c0.553,0,1-0.447,1-1V11C42,10.447,41.553,10,41,10z"
        ></path>
        <path
          fill="#FFF"
          d="M32 15H39V18H32zM32 25H39V28H32zM32 30H39V33H32zM32 20H39V23H32zM25 15H30V18H25zM25 25H30V28H25zM25 30H30V33H25zM25 20H30V23H25z"
        ></path>
        <path fill="#2E7D32" d="M27 42L6 38 6 10 27 6z"></path>
        <path
          fill="#FFF"
          d="M19.129,31l-2.411-4.561c-0.092-0.171-0.186-0.483-0.284-0.938h-0.037c-0.046,0.215-0.154,0.541-0.324,0.979L13.652,31H9.895l4.462-7.001L10.274,17h3.837l2.001,4.196c0.156,0.331,0.296,0.725,0.42,1.179h0.04c0.078-0.271,0.224-0.68,0.439-1.22L19.237,17h3.515l-4.199,6.939l4.316,7.059h-3.74V31z"
        ></path>
      </svg>
      Danh sách file excel đã tải
    </b-button> -->

    <!-- modal -->
    <b-modal
      ref="list-file-export"
      hide-footer
      title="Danh sách file excel đã tạo"
    >
      <div>
         <h4 class="my-2"><b-badge variant="info" v-if="notice">Hiện tại đang có file chuẩn bị export</b-badge></h4>
        <b-list-group v-for="(item, index) in listFileExported" :key="index">
          <b-list-group-item
            class="flex-column align-items-start mb-2"
          >
            <div class="d-flex w-100 justify-content-between">
              <b-icon icon="file-earmark-spreadsheet"></b-icon>
              <h5 class="mb-1">{{ item.file_name }}</h5>
            </div>

            <p class="mb-1">
              {{ item.user_login }} -
              {{ item.date_time }}
            </p>

            <div>
              <b-button variant="success" @click="downloadFile(item)"
                >Tải về</b-button
              >
            </div>
          </b-list-group-item>
        </b-list-group>
      </div>
    </b-modal>
  </div>
</template>

<script>
export default {
  data() {
    return {
      listFileExported: [],
      notice: ""
    };
  },
  methods: {
    async openPopupListFileDownload() {
      this.notice = "";
      const res = await axios.get(
        "/api/v1/thieuNoMon/getListExistedFileThieuNoMon"
      );
      this.listFileExported = res.exist_proactive;
      this.notice = res.has_queue_export;
      this.$refs["list-file-export"].show();
    },
     downloadFile(file) {
       var href = "/api/v1/thieuNoMon/getDownloadExistedFileThieuNoMon?";
      href += `file_name=${encodeURIComponent(file.file_name)}`;

      window.open(href, "_blank");
      console.log('res',res)
    }
  },
};
</script>

<style scoped>
.section-export-excel {
  margin-top: 5px;
}
::v-deep .modal .modal-content .modal-header .close:before {
  content: "" !important;
}
.modal-content-file {
  display: flex;
  justify-content: space-between;
  flex-wrap: nowrap;
  align-items: center;
}
</style>

