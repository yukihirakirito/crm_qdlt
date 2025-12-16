<template>
  <div>
    <div>
        <b-modal id="modal-check-status" hide-footer>
            <template #modal-title>Thông báo</template>
            <div class="d-block text-center">
            <p class="fs-4 fw-550">Người dùng không có quyền truy cập, vui lòng quay lại!</p>
            </div>
            <b-button class="mt-3" block @click="$bvModal.hide('modal-check-status')">Quay lại</b-button>
        </b-modal>
      </div>
  </div>
</template>

<script>
import {EventBus} from '../../app';
export default {
  name:'modal-check-status',
  mounted() {
    EventBus.$on('show-modal', () => {
      this.$bvModal.show('modal-check-status');
    });
  },
}
</script>

<style scoped>
::v-deep .modal .modal-content .modal-header .close:before {
  display: none;
}
</style>