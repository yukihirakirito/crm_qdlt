<template>
  <div>
    <b-button variant="info" @click="getToken"
      >Đăng nhập vào trang AP</b-button
    >
  </div>
</template>

<script>
export default {
  props: ["user_code"],
  methods: {
    async getToken() {
      console.log(this.user_code);
      try {
        const res = await axios.get(
          `/admin/user/get-token-login?user_code=${this.user_code}`
        );
        if (res.code === 200) {
          this.goToAP(res.data);
        }
      } catch (error) {
        console.log(
          "🚀 ~ file: GetTokenUser.vue:21 ~ getToken ~ error:",
          error
        );
      }
    },
    goToAP(token){
      window.open(`${process.env.MIX_APP_AP_URL}/login-by-token?token=${token}`)
    }
  },
};
</script>

<style>
</style>