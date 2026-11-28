<template>
  <div class="kh">
    <div class="kh-head">
      <div>
        <router-link to="/courses" class="kh-back">← Các khóa</router-link>
        <h3>Danh mục</h3>
        <p>Dùng danh mục để nhóm khóa trên trang bán.</p>
      </div>
    </div>
    <div class="kh-split">
      <div class="kh-panel">
        <input class="kh-search" v-model="keyword" placeholder="Tìm danh mục" @keyup="load" />
        <p v-if="!list.length" class="kh-empty">Chưa có danh mục.</p>
        <div v-for="(tr, i) in list" :key="tr.id" class="kh-cat" :class="{ on: form.id === tr.id }" @click="edit(tr.id)">
          <span class="kh-cover" :style="cover(tr.image)"></span>
          <span class="kh-main">
            <strong>{{ label(tr.name) || "Chưa đặt tên" }}</strong>
            <small>{{ tr.courses_count || 0 }} khóa · {{ Number(tr.status) === 1 ? "Đang hiện" : "Đang ẩn" }}</small>
          </span>
          <span class="kh-row-actions" @click.stop>
            <button type="button" :disabled="!!keyword || i === 0" @click="move(i, -1)">↑</button>
            <button type="button" :disabled="!!keyword || i === list.length - 1" @click="move(i, 1)">↓</button>
            <button type="button" class="danger" @click="remove(tr)">Xóa</button>
          </span>
        </div>
      </div>
      <form class="kh-panel kh-editor" @submit.prevent="save">
        <h4>{{ form.id ? "Sửa danh mục" : "Danh mục mới" }}</h4>
        <label>Tên</label>
        <input class="kh-input" v-model="form.name[0].content" placeholder="Ví dụ: Sơn mài căn bản" />
        <button type="button" class="kh-text" @click="toggle('name')">Thêm ngôn ngữ</button>
        <div v-if="show.name">
          <div v-for="(lg, index) in lang" :key="'n'+index">
            <label v-if="index != 0">{{ lg.name }}</label>
            <input v-if="index != 0" class="kh-input" v-model="form.name[index].content" />
          </div>
        </div>
        <label>Mô tả</label>
        <textarea class="kh-input kh-area" v-model="form.description[0].content" rows="3"></textarea>
        <button type="button" class="kh-text" @click="toggle('description')">Thêm ngôn ngữ</button>
        <div v-if="show.description">
          <div v-for="(lg, index) in lang" :key="'d'+index">
            <label v-if="index != 0">{{ lg.name }}</label>
            <textarea v-if="index != 0" class="kh-input kh-area" v-model="form.description[index].content" rows="3"></textarea>
          </div>
        </div>
        <label>Ảnh</label>
        <image-upload type="avatar" v-model="form.image" title="danh-muc-khoa-hoc"></image-upload>
        <div class="kh-seg">
          <button type="button" :class="{ on: form.status === '1' }" @click="form.status = '1'">Hiện</button>
          <button type="button" :class="{ on: form.status === '0' }" @click="form.status = '0'">Ẩn</button>
        </div>
        <div class="kh-actions">
          <button type="submit" class="kh-btn kh-btn-primary">Lưu danh mục</button>
          <button v-if="form.id" type="button" class="kh-btn" @click="reset">Tạo mới</button>
        </div>
      </form>
    </div>
  </div>
</template>
<script>
import { mapActions } from "vuex";
const langField = () => [{ lang_code: "vi", content: "" }];
const empty = () => ({ id: "", name: langField(), description: langField(), image: "", sort: 0, status: "1" });
export default {
  data() { return { list: [], keyword: "", form: empty(), lang: [], show: {} }; },
  methods: {
    ...mapActions(["listCourseCategories", "saveCourseCategory", "detailCourseCategory", "deleteCourseCategory", "reorderCourseCategories", "listLanguage", "loadings"]),
    label(raw) { try { return JSON.parse(raw)[0].content; } catch (e) { return raw; } },
    cover(image) { return image ? { backgroundImage: "url('" + image + "')" } : {}; },
    parse(raw) {
      try {
        const value = typeof raw === "string" ? JSON.parse(raw) : raw;
        return Array.isArray(value) && value.length ? value : langField();
      } catch (e) {
        return [{ lang_code: "vi", content: raw || "" }];
      }
    },
    toggle(field) {
      this.$set(this.show, field, !this.show[field]);
      this.lang.forEach((lg, index) => {
        if (!this.form[field][index]) this.form[field].push({ lang_code: lg.code, content: "" });
      });
    },
    load() {
      this.listCourseCategories({ keyword: this.keyword }).then((res) => { this.list = res.data || []; });
    },
    reset() { this.form = empty(); this.show = {}; },
    edit(id) {
      this.detailCourseCategory({ id }).then((res) => {
        const row = res.data || {};
        this.form = {
          id: row.id,
          name: this.parse(row.name),
          description: this.parse(row.description),
          image: row.image || "",
          sort: row.sort || 0,
          status: String(row.status == null ? 1 : row.status),
        };
      });
    },
    save() {
      if (!String(this.form.name[0].content || "").trim()) {
        this.$error("Nhập tên danh mục");
        return;
      }
      this.loadings(true);
      this.saveCourseCategory(this.form).then(() => {
        this.loadings(false);
        this.$success("Đã lưu danh mục");
        this.reset();
        this.load();
      }).catch((err) => {
        this.loadings(false);
        this.$error((err.response && err.response.data && err.response.data.message) || "Lưu thất bại");
      });
    },
    move(index, dir) {
      const next = index + dir;
      if (next < 0 || next >= this.list.length) return;
      const copy = this.list.slice();
      const row = copy.splice(index, 1)[0];
      copy.splice(next, 0, row);
      this.list = copy;
      this.reorderCourseCategories({ items: copy.map((item, i) => ({ id: item.id, sort: i + 1 })) })
        .catch(() => this.$error("Không đổi được vị trí"));
    },
    remove(row) {
      if (!window.confirm("Xóa danh mục " + (this.label(row.name) || "") + "?")) return;
      this.deleteCourseCategory({ id: row.id }).then(() => {
        this.$success("Đã xóa");
        if (this.form.id === row.id) this.reset();
        this.load();
      }).catch((err) => {
        this.$error((err.response && err.response.data && err.response.data.message) || "Không xóa được");
      });
    },
  },
  mounted() {
    this.listLanguage().then((res) => { this.lang = res.data || []; });
    this.load();
  },
};
</script>
<style scoped>
.kh { color: #1a1a1a; }
.kh-back { color: #666; text-decoration: none; font-size: 13px; }
.kh h3 { margin: 4px 0 0; font-size: 28px; font-weight: 500; }
.kh-head p { margin: 6px 0 0; color: #666; }
.kh-split { display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(280px, .8fr); gap: 16px; margin-top: 16px; align-items: start; }
.kh-panel { background: #fff; border: 1px solid #ececec; border-radius: 16px; padding: 16px; }
.kh-editor { position: sticky; top: 12px; }
.kh-editor h4 { margin: 0 0 14px; font-weight: 600; }
.kh-editor label { display: block; margin: 12px 0 6px; font-size: 13px; color: #555; }
.kh-search, .kh-input { width: 100%; height: 42px; padding: 0 12px; border: 1px solid #e4e4e4; border-radius: 10px; background: #fff; }
.kh-area { height: auto; padding: 10px 12px; }
.kh-text { margin-top: 6px; padding: 0; border: 0; background: none; color: #666; font-size: 12px; cursor: pointer; }
.kh-empty { color: #777; text-align: center; }
.kh-cat { display: flex; width: 100%; gap: 12px; align-items: center; padding: 10px; margin-top: 8px; border: 1px solid transparent; border-radius: 12px; background: #fafafa; text-align: left; cursor: pointer; }
.kh-cat.on { border-color: #111; background: #fff; }
.kh-cover { width: 54px; height: 40px; flex: 0 0 54px; border-radius: 8px; background: #eee center/cover no-repeat; }
.kh-main { flex: 1; min-width: 0; }
.kh-main strong, .kh-main small { display: block; }
.kh-main small { color: #777; margin-top: 2px; }
.kh-row-actions { display: flex; gap: 4px; }
.kh-row-actions button { height: 28px; padding: 0 8px; border: 1px solid #e5e5e5; border-radius: 7px; background: #fff; cursor: pointer; }
.kh-row-actions button:disabled { opacity: .35; }
.kh-row-actions .danger { color: #b42318; }
.kh-seg { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin: 14px 0; }
.kh-seg button { height: 38px; border: 1px solid #e4e4e4; border-radius: 10px; background: #fff; cursor: pointer; }
.kh-seg button.on { background: #111; color: #fff; border-color: #111; }
.kh-actions { display: flex; gap: 8px; }
.kh-btn { height: 40px; padding: 0 16px; border-radius: 999px; border: 1px solid #ddd; background: #fff; cursor: pointer; }
.kh-btn-primary { background: #111; color: #fff; border-color: #111; }
@media (max-width: 900px) { .kh-split { grid-template-columns: 1fr; } .kh-editor { position: static; } }
</style>
