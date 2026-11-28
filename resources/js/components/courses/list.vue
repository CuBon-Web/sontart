<template>
  <div class="kh">
    <div class="kh-head">
      <div>
        <p class="kh-kicker">Bán khóa học</p>
        <h3>Các khóa</h3>
        <p>Sắp thứ tự hiển thị, vào từng khóa để thêm chương và video.</p>
      </div>
      <div class="kh-actions">
        <router-link to="/course/category" class="kh-btn">Danh mục</router-link>
        <router-link to="/course/add" class="kh-btn kh-btn-primary">Thêm khóa</router-link>
      </div>
    </div>
    <div class="kh-panel">
      <input class="kh-search" v-model="keyword" placeholder="Tìm theo tên khóa" @keyup="load" />
      <p v-if="!list.length" class="kh-empty">Chưa có khóa học. Bấm Thêm khóa để tạo khóa đầu tiên.</p>
      <article v-for="(tr, i) in list" :key="tr.id" class="kh-row">
        <div class="kh-cover" :style="cover(tr.image)"></div>
        <div class="kh-main">
          <router-link :to="'/course/edit/' + tr.id" class="kh-name">{{ label(tr.name) || "Chưa đặt tên" }}</router-link>
          <p>{{ tr.category ? label(tr.category.name) : "Chưa có danh mục" }} · {{ tr.chapters_count || 0 }} chương · {{ tr.lessons_count || 0 }} bài</p>
        </div>
        <div class="kh-price">
          <strong>{{ Number(tr.is_free) === 1 ? "Miễn phí" : money(tr.sale_price != null ? tr.sale_price : tr.price) }}</strong>
          <span v-if="Number(tr.is_free) !== 1 && tr.sale_price != null">{{ money(tr.price) }}</span>
        </div>
        <span class="kh-badge" :class="{ off: Number(tr.status) !== 1 }">{{ Number(tr.status) === 1 ? "Đang hiện" : "Đang ẩn" }}</span>
        <div class="kh-row-actions">
          <button type="button" :disabled="!!keyword || i === 0" @click="move(i, -1)" title="Lên">↑</button>
          <button type="button" :disabled="!!keyword || i === list.length - 1" @click="move(i, 1)" title="Xuống">↓</button>
          <router-link :to="'/course/edit/' + tr.id">Sửa</router-link>
          <button type="button" class="danger" @click="remove(tr)">Xóa</button>
        </div>
      </article>
    </div>
  </div>
</template>
<script>
import { mapActions } from "vuex";
export default {
  data() { return { list: [], keyword: "" }; },
  methods: {
    ...mapActions(["listCourses", "deleteCourse", "reorderCourses"]),
    label(raw) { try { return JSON.parse(raw)[0].content; } catch (e) { return raw || ""; } },
    money(value) {
      const number = Number(value || 0);
      return number ? number.toLocaleString("vi-VN") + " đ" : "Miễn phí";
    },
    cover(image) {
      return image ? { backgroundImage: "url('" + image + "')" } : {};
    },
    load() {
      this.listCourses({ keyword: this.keyword }).then((res) => { this.list = res.data || []; });
    },
    move(index, dir) {
      const next = index + dir;
      if (next < 0 || next >= this.list.length) return;
      const copy = this.list.slice();
      const row = copy.splice(index, 1)[0];
      copy.splice(next, 0, row);
      this.list = copy;
      this.reorderCourses({ items: copy.map((item, i) => ({ id: item.id, sort: i + 1 })) })
        .catch(() => this.$error("Không đổi được vị trí"));
    },
    remove(row) {
      const name = this.label(row.name) || "khóa này";
      if (!window.confirm("Xóa " + name + "? Video của các bài cũng bị xóa trên Cloudflare.")) return;
      this.deleteCourse({ id: row.id }).then(() => {
        this.$success("Đã xóa");
        this.load();
      });
    },
  },
  mounted() { this.load(); },
};
</script>
<style scoped>
.kh { color: #1a1a1a; }
.kh-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 18px; }
.kh-kicker { margin: 0 0 4px; font-size: 12px; letter-spacing: .08em; text-transform: uppercase; color: #8a8a8a; }
.kh h3 { margin: 0; font-size: 28px; font-weight: 500; }
.kh-head p:last-child { margin: 6px 0 0; color: #666; max-width: 34rem; }
.kh-actions { display: flex; gap: 8px; }
.kh-btn { display: inline-flex; align-items: center; height: 40px; padding: 0 16px; border-radius: 999px; border: 1px solid #ddd; background: #fff; color: #222; text-decoration: none; }
.kh-btn-primary { background: #111; color: #fff; border-color: #111; }
.kh-panel { background: #fff; border: 1px solid #ececec; border-radius: 16px; padding: 16px; }
.kh-search { width: 100%; height: 42px; margin-bottom: 12px; padding: 0 14px; border: 1px solid #e4e4e4; border-radius: 10px; }
.kh-empty { margin: 24px 0; color: #777; text-align: center; }
.kh-row { display: grid; grid-template-columns: 72px minmax(0, 1fr) auto auto auto; gap: 14px; align-items: center; padding: 12px 4px; border-top: 1px solid #f1f1f1; }
.kh-cover { width: 72px; height: 52px; border-radius: 8px; background: #f3f3f3 center/cover no-repeat; }
.kh-name { color: #111; font-size: 16px; font-weight: 600; text-decoration: none; }
.kh-main p { margin: 4px 0 0; color: #777; font-size: 13px; }
.kh-price { text-align: right; }
.kh-price strong { display: block; }
.kh-price span { color: #999; font-size: 12px; text-decoration: line-through; }
.kh-badge { padding: 4px 10px; border-radius: 999px; background: #e9f8ee; color: #1d7a3a; font-size: 12px; }
.kh-badge.off { background: #f4f4f4; color: #777; }
.kh-row-actions { display: flex; gap: 6px; align-items: center; }
.kh-row-actions button, .kh-row-actions a { height: 32px; padding: 0 10px; border: 1px solid #e5e5e5; border-radius: 8px; background: #fff; color: #222; text-decoration: none; cursor: pointer; }
.kh-row-actions button:disabled { opacity: .35; cursor: default; }
.kh-row-actions .danger { color: #b42318; }
@media (max-width: 900px) {
  .kh-head, .kh-row { display: flex; flex-wrap: wrap; }
  .kh-price { text-align: left; }
}
</style>
