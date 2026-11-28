<template>
  <div class="co-admin">
    <div class="co-admin-head">
      <div>
        <router-link to="/collections">← Danh sách bộ</router-link>
        <h3 class="page-title">Đầu trang</h3>
        <p>Phần nền đen trên cùng: nhãn, tiêu đề lớn, chú thích và các ảnh khách bấm để đổi.</p>
      </div>
      <vs-button color="primary" @click="save">Lưu đầu trang</vs-button>
    </div>
    <div class="row">
      <div class="col-lg-7">
        <div class="card"><div class="card-body">
          <div class="form-group">
            <label>Nhãn nhỏ</label>
            <vs-input v-model="form.label[0].content" class="w-100" placeholder="Bộ sưu tập" />
            <button type="button" class="lang-toggle" @click="toggle('label')">Đa ngôn ngữ</button>
            <div v-if="show.label">
              <div v-for="(lg, index) in lang" :key="'l'+index" class="form-group">
                <label v-if="index != 0">{{ lg.name }}</label>
                <vs-input v-if="index != 0" v-model="form.label[index].content" class="w-100" />
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Tiêu đề lớn</label>
            <vs-textarea v-model="form.title[0].content" />
            <button type="button" class="lang-toggle" @click="toggle('title')">Đa ngôn ngữ</button>
            <div v-if="show.title">
              <div v-for="(lg, index) in lang" :key="'t'+index" class="form-group">
                <label v-if="index != 0">{{ lg.name }}</label>
                <vs-textarea v-if="index != 0" v-model="form.title[index].content" />
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Chú thích góc trái</label>
            <vs-textarea v-model="form.note[0].content" />
            <button type="button" class="lang-toggle" @click="toggle('note')">Đa ngôn ngữ</button>
            <div v-if="show.note">
              <div v-for="(lg, index) in lang" :key="'n'+index" class="form-group">
                <label v-if="index != 0">{{ lg.name }}</label>
                <vs-textarea v-if="index != 0" v-model="form.note[index].content" />
              </div>
            </div>
          </div>
          <div class="form-group mb-0">
            <label>Trạng thái</label>
            <vs-select v-model="form.status">
              <vs-select-item value="1" text="Hiện đầu trang" />
              <vs-select-item value="0" text="Ẩn chữ đầu trang" />
            </vs-select>
          </div>
        </div></div>
      </div>
      <div class="col-lg-5">
        <div class="card"><div class="card-body">
          <h4>Ảnh đổi</h4>
          <p>Ảnh đầu tiên đang hiện khi mở trang. Kéo thả để đổi thứ tự.</p>
          <image-multi-upload v-model="form.photos" title="bo-suu-tap-dau-trang"></image-multi-upload>
        </div></div>
      </div>
    </div>
  </div>
</template>
<script>
import { mapActions } from "vuex";
const langField = () => [{ lang_code: "vi", content: "" }];
const empty = () => ({
  label: langField(),
  title: langField(),
  note: langField(),
  status: "1",
  photos: [],
});
export default {
  data() { return { form: empty(), lang: [], show: {} }; },
  methods: {
    ...mapActions(["showCollectionPage", "saveCollectionPage", "listLanguage", "loadings"]),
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
    load() {
      this.showCollectionPage().then((res) => {
        const row = res.data;
        if (!row) return;
        const photos = (row.slides || []).map((slide) => slide.image).filter(Boolean);
        this.form = {
          label: this.align(row.label),
          title: this.align(row.title),
          note: this.align(row.note),
          status: String(row.status == null ? 1 : row.status),
          photos,
        };
      });
    },
    save() {
      this.loadings(true);
      const payload = {
        ...this.form,
        slides: (this.form.photos || []).filter(Boolean).map((image) => ({ image })),
      };
      this.saveCollectionPage(payload).then(() => {
        this.loadings(false);
        this.$success("Đã lưu đầu trang");
        this.load();
      }).catch(() => {
        this.loadings(false);
        this.$error("Lưu thất bại");
      });
    },
  },
  mounted() {
    this.listLanguage().then((res) => {
      this.lang = res.data || [];
      this.load();
    });
  },
};
</script>
<style scoped>
.co-admin-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 12px; }
.co-admin-head .page-title { margin: 4px 0 0; }
.co-admin-head p { margin: 6px 0 0; color: #666; max-width: 36rem; }
</style>
