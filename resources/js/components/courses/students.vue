<template>
  <div class="kh">
    <div class="kh-head">
      <div>
        <p class="kh-kicker">Bán khóa học</p>
        <h3>Học viên</h3>
        <p>Người đã mua, được mở tay hoặc đang học khóa miễn phí, kèm tiến độ.</p>
      </div>
    </div>
    <div class="kh-panel">
      <div class="kh-filters">
        <input class="kh-input" v-model="keyword" placeholder="Tên, email hoặc khóa học" @keyup.enter="load" />
        <select class="kh-input" v-model="status" @change="load">
          <option value="">Mọi quyền học</option>
          <option value="1">Đang học</option>
          <option value="0">Đã thu hồi</option>
        </select>
      </div>
      <p v-if="!rows.length" class="kh-empty">Chưa có học viên.</p>
      <div v-else class="kh-table">
        <div class="kh-table-head">
          <span>Học viên</span>
          <span>Khóa</span>
          <span>Tiến độ</span>
          <span>Bài gần nhất</span>
          <span>Quyền</span>
        </div>
        <article v-for="row in rows" :key="row.id" class="kh-table-row">
          <div>
            <strong>{{ row.customer ? row.customer.name : "Học viên đã xóa" }}</strong>
            <small>{{ row.customer ? row.customer.email : "" }}</small>
          </div>
          <div>
            <strong>{{ row.course }}</strong>
            <small>{{ sourceText(row.source) }} · {{ row.created_at }}</small>
          </div>
          <div>
            <strong>{{ row.done }}/{{ row.total }} · {{ row.percent }}%</strong>
          </div>
          <div>
            <strong>{{ row.last_lesson || "Chưa học" }}</strong>
            <small>{{ row.last_at }}</small>
          </div>
          <div>
            <span class="kh-badge" :class="row.status === 1 ? 'ok' : 'off'">{{ row.status === 1 ? "Đang mở" : "Đã thu hồi" }}</span>
          </div>
        </article>
      </div>
    </div>
  </div>
</template>
<script>
import { mapActions } from "vuex";
export default {
  data() { return { rows: [], keyword: "", status: "" }; },
  methods: {
    ...mapActions(["listCourseStudents"]),
    sourceText(source) {
      if (source === "manual") return "Thủ công";
      if (source === "free") return "Miễn phí";
      return "Online";
    },
    load() {
      this.listCourseStudents({ keyword: this.keyword, status: this.status }).then((res) => {
        this.rows = res.data || [];
      });
    },
  },
  mounted() { this.load(); },
};
</script>
<style scoped>
.kh { color: #1a1a1a; }
.kh-head { margin-bottom: 16px; }
.kh-kicker { margin: 0 0 4px; font-size: 12px; letter-spacing: .08em; text-transform: uppercase; color: #8a8a8a; }
.kh-head h3 { margin: 0; font-size: 28px; font-weight: 500; }
.kh-head p { margin: 6px 0 0; color: #666; }
.kh-panel { background: #fff; border: 1px solid #ececec; border-radius: 16px; padding: 16px; }
.kh-filters { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 8px; }
.kh-input { height: 42px; padding: 0 12px; border: 1px solid #e4e4e4; border-radius: 10px; background: #fff; }
.kh-table-head, .kh-table-row { display: grid; grid-template-columns: 1.2fr 1.3fr .7fr 1.2fr .6fr; gap: 12px; align-items: center; }
.kh-table-head { padding: 10px 0; color: #888; font-size: 12px; letter-spacing: .04em; text-transform: uppercase; }
.kh-table-row { padding: 12px 0; border-top: 1px solid #f2f2f2; }
.kh-table-row strong, .kh-table-row small { display: block; }
.kh-table-row small { margin-top: 3px; color: #777; }
.kh-badge { display: inline-block; padding: 3px 8px; border-radius: 999px; background: #f3f3f3; color: #666; font-size: 12px; }
.kh-badge.ok { background: #e9f8ee; color: #176b32; }
.kh-empty { color: #777; }
@media (max-width: 1000px) {
  .kh-table-head { display: none; }
  .kh-table-row { grid-template-columns: 1fr; }
}
</style>
