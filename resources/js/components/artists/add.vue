<template>
  <div>
    <h3 class="page-title">Thêm nghệ sĩ</h3>
    <artist-form :value="form" @save="save" />
  </div>
</template>
<script>
import { mapActions } from "vuex";
import ArtistForm, { emptyArtist } from "./form";
export default {
  components: { ArtistForm },
  data() { return { form: emptyArtist() }; },
  methods: {
    ...mapActions(["saveArtist", "loadings"]),
    save() {
      this.loadings(true);
      this.saveArtist(this.form).then(() => {
        this.loadings(false);
        this.$success("Đã thêm nghệ sĩ");
        this.$router.push({ name: "listArtists" });
      }).catch(() => { this.loadings(false); this.$error("Lưu thất bại"); });
    },
  },
};
</script>
