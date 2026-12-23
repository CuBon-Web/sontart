<template>
  <div>
    <h3 class="page-title">Sửa bài viết nghệ sĩ</h3>
    <post-form v-if="ready" :value="form" @save="save" />
  </div>
</template>
<script>
import { mapActions } from "vuex";
import PostForm, { emptyPost } from "./form";
const asLang = (raw) => {
  if (Array.isArray(raw)) return raw.length ? raw : [{ lang_code: "vi", content: "" }];
  try {
    const parsed = JSON.parse(raw);
    return Array.isArray(parsed) ? parsed : [{ lang_code: "vi", content: raw || "" }];
  } catch (e) {
    return [{ lang_code: "vi", content: raw || "" }];
  }
};
export default {
  components: { PostForm },
  data() { return { form: emptyPost(), ready: false }; },
  methods: {
    ...mapActions(["detailArtistPost", "saveArtistPost", "loadings"]),
    save() {
      this.loadings(true);
      this.saveArtistPost(this.form).then(() => {
        this.loadings(false);
        this.$success("Đã lưu bài viết");
        this.$router.push({ name: "listArtistPosts" });
      }).catch(() => { this.loadings(false); this.$error("Lưu thất bại"); });
    },
  },
  mounted() {
    this.loadings(true);
    this.detailArtistPost({ id: this.$route.params.id }).then((res) => {
      const row = res.data || {};
      const form = emptyPost();
      form.id = row.id;
      form.artist_id = Number(row.artist_id || 0);
      ["title", "excerpt", "content"].forEach((key) => { form[key] = asLang(row[key]); });
      form.slug = row.slug || "";
      form.image = row.image || "";
      form.sort = String(row.sort || 0);
      form.status = String(row.status);
      form.seo_title = asLang(row.seo_title);
      form.meta_description = asLang(row.meta_description);
      this.form = form;
      this.ready = true;
      this.loadings(false);
    }).catch(() => this.loadings(false));
  },
};
</script>
