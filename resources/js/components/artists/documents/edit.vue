<template>
  <div>
    <h3 class="page-title">Sửa tài liệu</h3>
    <document-form v-if="ready" :value="form" @save="save" />
  </div>
</template>
<script>
import { mapActions } from "vuex";
import DocumentForm, { emptyDocument } from "./form";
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
  components: { DocumentForm },
  data() { return { form: emptyDocument(), ready: false }; },
  methods: {
    ...mapActions(["detailArtDocument", "saveArtDocument", "loadings"]),
    save() {
      this.loadings(true);
      this.saveArtDocument(this.form).then(() => {
        this.loadings(false);
        this.$success("Đã lưu tài liệu");
        this.$router.push({ name: "listArtDocuments" });
      }).catch(() => { this.loadings(false); this.$error("Lưu thất bại"); });
    },
  },
  mounted() {
    this.loadings(true);
    this.detailArtDocument({ id: this.$route.params.id }).then((res) => {
      const row = res.data || {};
      const form = emptyDocument();
      form.id = row.id;
      ["title", "excerpt", "content"].forEach((key) => { form[key] = asLang(row[key]); });
      form.slug = row.slug || "";
      form.cover = row.cover || "";
      form.category = row.category || "";
      form.file_path = row.file_path || "";
      form.file_name = row.file_name || "";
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
