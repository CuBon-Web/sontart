<template>
  <div>
    <h3 class="page-title">Sửa nghệ sĩ</h3>
    <artist-form v-if="ready" :value="form" @save="save" />
  </div>
</template>
<script>
import { mapActions } from "vuex";
import ArtistForm, { emptyArtist } from "./form";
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
  components: { ArtistForm },
  data() { return { form: emptyArtist(), ready: false }; },
  methods: {
    ...mapActions(["detailArtist", "saveArtist", "loadings"]),
    save() {
      this.loadings(true);
      this.saveArtist(this.form).then(() => {
        this.loadings(false);
        this.$success("Đã lưu nghệ sĩ");
        this.$router.push({ name: "listArtists" });
      }).catch(() => { this.loadings(false); this.$error("Lưu thất bại"); });
    },
  },
  mounted() {
    this.loadings(true);
    this.detailArtist({ id: this.$route.params.id }).then((res) => {
      const row = res.data || {};
      const form = emptyArtist();
      form.id = row.id;
      ["name", "hometown", "role_title", "excerpt", "biography", "techniques", "quote"].forEach((key) => {
        form[key] = asLang(row[key]);
      });
      form.slug = row.slug || "";
      form.portrait = row.portrait || "";
      form.cover = row.cover || "";
      form.category = row.category || "";
      form.type_cate = row.type_cate || "";
      form.country = asLang(row.country || "Việt Nam");
      form.birth_year = row.birth_year || "";
      form.death_year = row.death_year || "";
      form.status = String(row.status);
      form.featured = String(row.featured || 0);
      form.shop_visible = String(row.shop_visible || 0);
      form.seo_title = asLang(row.seo_title);
      form.meta_description = asLang(row.meta_description);
      const works = asLang(row.works);
      form.works = Array.isArray(row.works) ? row.works : (JSON.parse(row.works || "[]") || []);
      form.works = form.works.map((work) => ({
        title: asLang(work.title),
        year: work.year || "",
        medium: asLang(work.medium),
        note: asLang(work.note),
        image: work.image || "",
      }));
      if (!form.works.length) form.works = [];
      form.exhibitions = JSON.parse(row.exhibitions || "[]").map((item) => ({ year: item.year || "", title: asLang(item.title) }));
      form.awards = JSON.parse(row.awards || "[]").map((item) => ({ year: item.year || "", title: asLang(item.title) }));
      this.form = form;
      this.ready = true;
      this.loadings(false);
    }).catch(() => this.loadings(false));
  },
};
</script>
