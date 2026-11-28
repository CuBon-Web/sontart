<template>
  <div>
    <h3 class="page-title">Thêm tài liệu</h3>
    <document-form :value="form" @save="save" />
  </div>
</template>
<script>
import { mapActions } from "vuex";
import DocumentForm, { emptyDocument } from "./form";
export default {
  components: { DocumentForm },
  data() { return { form: emptyDocument() }; },
  methods: {
    ...mapActions(["saveArtDocument", "loadings"]),
    save() {
      this.loadings(true);
      this.saveArtDocument(this.form).then(() => {
        this.loadings(false);
        this.$success("Đã thêm tài liệu");
        this.$router.push({ name: "listArtDocuments" });
      }).catch(() => { this.loadings(false); this.$error("Lưu thất bại"); });
    },
  },
};
</script>
