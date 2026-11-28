<template>
  <div class="co-admin">
    <div class="co-admin-head">
      <div>
        <router-link to="/collections">← Danh sách</router-link>
        <h3 class="page-title">{{ form.id ? "Sửa bộ sưu tập" : "Thêm bộ sưu tập" }}</h3>
      </div>
      <vs-button color="primary" @click="save">Lưu</vs-button>
    </div>
    <div class="row">
      <div class="col-lg-8">
        <div class="card"><div class="card-body">
          <div class="form-group">
            <label>Tên</label>
            <vs-input v-model="form.name[0].content" class="w-100" placeholder="Ví dụ: Đồ sơn Việt Nam xưa" />
            <button type="button" class="lang-toggle" @click="toggle('name')">Đa ngôn ngữ</button>
            <div v-if="show.name">
              <div v-for="(lg, index) in lang" :key="'n'+index" class="form-group">
                <label v-if="index != 0">{{ lg.name }}</label>
                <vs-input v-if="index != 0" v-model="form.name[index].content" class="w-100" />
              </div>
            </div>
          </div>
          <div class="form-group mb-0">
            <label>Giới thiệu</label>
            <vs-textarea v-model="form.text_primary[0].content" placeholder="Đoạn chữ hiện cạnh tên bộ" />
            <button type="button" class="lang-toggle" @click="toggle('text_primary')">Đa ngôn ngữ</button>
            <div v-if="show.text_primary">
              <div v-for="(lg, index) in lang" :key="'p'+index" class="form-group">
                <label v-if="index != 0">{{ lg.name }}</label>
                <vs-textarea v-if="index != 0" v-model="form.text_primary[index].content" />
              </div>
            </div>
          </div>
        </div></div>
        <div class="card"><div class="card-body">
          <h4>Ảnh</h4>
          <p>Bấm dấu cộng để thêm nhiều ảnh. Kéo để đổi thứ tự. Ảnh đứng đầu là ảnh lớn trên trang.</p>
          <image-multi-upload v-model="form.photos" title="bo-suu-tap"></image-multi-upload>
        </div></div>
      </div>
      <div class="col-lg-4">
        <div class="card co-side"><div class="card-body">
          <h4>Hiển thị</h4>
          <div class="form-group">
            <label>Trạng thái</label>
            <vs-select v-model="form.status" class="w-100">
              <vs-select-item value="1" text="Hiện trên trang" />
              <vs-select-item value="0" text="Ẩn" />
            </vs-select>
          </div>
          <p class="text-muted">Vị trí đổi bằng Lên và Xuống ở danh sách. Mọi ảnh đã tải đều hiện trên trang.</p>
          <vs-button color="primary" class="w-100" @click="save">Lưu bộ sưu tập</vs-button>
        </div></div>
      </div>
    </div>
  </div>
</template>
<script>
import { mapActions } from "vuex";
const langField = () => [{ lang_code: "vi", content: "" }];
const empty = () => ({
  id: "",
  name: langField(),
  slug: "",
  text_primary: langField(),
  sort: 0,
  status: "1",
  photos: [],
});
export default {
  data() { return { form: empty(), lang: [], show: {} }; },
  methods: {
    ...mapActions(["saveCollection", "detailCollection", "listLanguage", "loadings"]),
    parse(raw) {
      try {
        const value = typeof raw === "string" ? JSON.parse(raw) : raw;
        return Array.isArray(value) && value.length ? value : langField();
      } catch (e) {
        return [{ lang_code: "vi", content: raw || "" }];
      }
    },
    align(raw) {
      const rows = this.parse(raw);
      const family = (code) => (String(code || "").indexOf("en") === 0 ? "en" : code || "vi");
      const languages = this.lang.length ? this.lang : [{ code: "vi" }];
      return languages.map((lg) => {
        const found = rows.find((row) => family(row.lang_code) === family(lg.code));
        return { lang_code: lg.code, content: found ? found.content || "" : "" };
      });
    },
    toggle(field) {
      this.$set(this.show, field, !this.show[field]);
      this.lang.forEach((lg, index) => {
        if (!this.form[field][index]) this.form[field].push({ lang_code: lg.code, content: "" });
      });
    },
    load(id) {
      if (!id) {
        this.form = empty();
        return;
      }
      this.loadings(true);
      this.detailCollection({ id }).then((res) => {
        this.loadings(false);
        const row = res.data || {};
        this.form = {
          id: row.id,
          name: this.align(row.name),
          slug: row.slug || "",
          text_primary: this.align(row.text_primary),
          sort: row.sort || 0,
          status: String(row.status == null ? 1 : row.status),
          photos: (row.images || []).map((image) => image.image).filter(Boolean),
        };
      }).catch(() => this.loadings(false));
    },
    save() {
      if (!String(this.form.name[0].content || "").trim()) {
        this.$error("Nhập tên bộ sưu tập");
        return;
      }
      this.loadings(true);
      const payload = {
        ...this.form,
        images: (this.form.photos || []).filter(Boolean).map((image) => ({ image })),
      };
      this.saveCollection(payload).then(() => {
        this.loadings(false);
        this.$success("Đã lưu bộ sưu tập");
        this.$router.push("/collections");
      }).catch(() => {
        this.loadings(false);
        this.$error("Lưu thất bại");
      });
    },
  },
  mounted() {
    this.listLanguage().then((res) => {
      this.lang = res.data || [];
      this.load(this.$route.params.id);
    });
  },
};
</script>
<style scoped>
.co-admin-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 12px; }
.co-admin-head .page-title { margin: 4px 0 0; }
.co-admin-head p, .card-body > p { margin: 0 0 12px; color: #666; }
.co-side { position: sticky; top: 12px; }
</style>
