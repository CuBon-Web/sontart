<template>
  <div>
    <h3 class="page-title">Thêm bài viết nghệ sĩ</h3>
    <post-form :value="form" @save="save" />
  </div>
</template>
<script>
import { mapActions } from "vuex";
import PostForm, { emptyPost } from "./form";
export default {
  components: { PostForm },
  data() { return { form: emptyPost() }; },
  methods: {
    ...mapActions(["saveArtistPost", "loadings"]),
    save() {
      this.loadings(true);
      this.saveArtistPost(this.form).then(() => {
        this.loadings(false);
        this.$success("Đã thêm bài viết");
        this.$router.push({ name: "listArtistPosts" });
      }).catch(() => { this.loadings(false); this.$error("Lưu thất bại"); });
    },
  },
};
</script>
