<template>
  <div class="kh">
    <div class="kh-head">
      <div>
        <p class="kh-kicker">Bán khóa học</p>
        <h3>Đơn hàng</h3>
        <p>Theo dõi thanh toán online và đơn mở tay. Xác nhận khi đã nhận tiền, hoặc thu hồi quyền học.</p>
      </div>
      <button class="kh-btn kh-btn-primary" type="button" @click="showGrant = !showGrant">{{ showGrant ? "Đóng kích hoạt" : "Kích hoạt thủ công" }}</button>
    </div>

    <form v-if="showGrant" class="kh-panel kh-grant" @submit.prevent="grant">
      <h4>Mở khóa không qua thanh toán</h4>
      <div class="kh-grant-grid">
        <div>
          <label>Tìm học viên</label>
          <input class="kh-input" v-model="keywordCustomer" placeholder="Tên, email hoặc số điện thoại" @input="search" />
          <div v-if="customers.length" class="kh-picks">
            <button v-for="person in customers" :key="person.id" type="button" :class="{ on: form.customer_id === person.id }" @click="form.customer_id = person.id">
              <strong>{{ person.name }}</strong>
              <small>{{ person.email }}</small>
            </button>
          </div>
        </div>
        <div>
          <label>Khóa học</label>
          <select class="kh-input" v-model="form.course_id">
            <option value="">Chọn khóa</option>
            <option v-for="course in courses" :key="course.id" :value="course.id">{{ label(course.name) }}</option>
          </select>
          <label>Ghi chú</label>
          <input class="kh-input" v-model="form.note" placeholder="Chuyển khoản, tặng khóa" />
          <button class="kh-btn kh-btn-primary" type="submit">Kích hoạt</button>
        </div>
      </div>
    </form>

    <div class="kh-panel">
      <div class="kh-filters">
        <button v-for="tab in tabs" :key="tab.value" type="button" :class="{ on: filters.status === tab.value }" @click="filters.status = tab.value; load()">
          {{ tab.label }} <em>{{ counts[tab.count] || 0 }}</em>
        </button>
        <select class="kh-input" v-model="filters.method" @change="load">
          <option value="">Mọi hình thức</option>
          <option value="online">Online</option>
          <option value="manual">Thủ công</option>
        </select>
        <input class="kh-input" v-model="filters.keyword" placeholder="Mã đơn, học viên, khóa học" @keyup.enter="load" />
      </div>
      <p v-if="!orders.length" class="kh-empty">Không có đơn phù hợp.</p>
      <div v-else class="kh-table">
        <div class="kh-table-head">
          <span>Đơn</span>
          <span>Học viên</span>
          <span>Khóa học</span>
          <span>Số tiền</span>
          <span>Trạng thái</span>
          <span></span>
        </div>
        <article v-for="order in orders" :key="order.id" class="kh-table-row">
          <div>
            <strong>{{ order.order_code }}</strong>
            <small>{{ when(order.created_at) }}</small>
          </div>
          <div>
            <strong>{{ order.customer ? order.customer.name : "Học viên đã xóa" }}</strong>
            <small>{{ order.customer ? order.customer.email : "" }}</small>
          </div>
          <div>
            <strong>{{ order.course ? label(order.course.name) : "Khóa đã xóa" }}</strong>
            <small>{{ order.method === "manual" ? "Thủ công" : "Online" }}{{ order.note ? " · " + order.note : "" }}</small>
          </div>
          <div><strong>{{ money(order.amount) }}</strong></div>
          <div>
            <span class="kh-badge" :class="badge(order)">{{ statusText(order.status) }}</span>
            <small v-if="Number(order.status) === 1">{{ Number(order.access) === 1 ? "Đang học" : "Đã thu hồi" }}</small>
          </div>
          <div class="kh-row-actions">
            <button v-if="Number(order.status) === 0" type="button" @click="confirmOrder(order)">Xác nhận đã thu</button>
            <button v-if="Number(order.status) === 0" type="button" class="danger" @click="cancelOrder(order)">Hủy</button>
            <button v-if="Number(order.status) === 1 && Number(order.access) === 1" type="button" class="danger" @click="setAccess(order, 0)">Thu hồi</button>
            <button v-if="Number(order.status) === 1 && Number(order.access) !== 1" type="button" @click="setAccess(order, 1)">Mở lại</button>
          </div>
        </article>
      </div>
    </div>
  </div>
</template>
<script>
import { mapActions } from "vuex";
export default {
  data() {
    return {
      orders: [],
      courses: [],
      customers: [],
      counts: {},
      showGrant: false,
      keywordCustomer: "",
      timer: null,
      filters: { status: "", method: "", keyword: "" },
      form: { customer_id: "", course_id: "", note: "" },
      tabs: [
        { label: "Tất cả", value: "", count: "all" },
        { label: "Chờ thanh toán", value: "0", count: "pending" },
        { label: "Đã thanh toán", value: "1", count: "paid" },
        { label: "Đã hủy", value: "2", count: "cancelled" },
      ],
    };
  },
  methods: {
    ...mapActions(["listCourseOrders", "searchCourseCustomers", "grantCourse", "listCourses", "confirmCourseOrder", "cancelCourseOrder", "setCourseOrderAccess", "loadings"]),
    label(raw) { try { return JSON.parse(raw)[0].content; } catch (e) { return raw || ""; } },
    money(value) {
      const number = Number(value || 0);
      return number ? number.toLocaleString("vi-VN") + " đ" : "0 đ";
    },
    when(value) { return value ? String(value).replace("T", " ").slice(0, 16) : ""; },
    statusText(status) {
      if (Number(status) === 1) return "Đã thanh toán";
      if (Number(status) === 2) return "Đã hủy";
      return "Chờ thanh toán";
    },
    badge(order) {
      if (Number(order.status) === 1) return "ok";
      if (Number(order.status) === 2) return "off";
      return "wait";
    },
    fail(err, fallback) {
      this.loadings(false);
      this.$error((err.response && err.response.data && err.response.data.message) || fallback);
    },
    load() {
      this.listCourseOrders(this.filters).then((res) => {
        this.orders = res.data || [];
        this.counts = res.counts || {};
      });
    },
    search() {
      clearTimeout(this.timer);
      this.timer = setTimeout(() => {
        this.searchCourseCustomers({ keyword: this.keywordCustomer }).then((res) => { this.customers = res.data || []; });
      }, 250);
    },
    grant() {
      if (!this.form.customer_id || !this.form.course_id) {
        this.$error("Chọn học viên và khóa học");
        return;
      }
      this.loadings(true);
      this.grantCourse(this.form).then(() => {
        this.loadings(false);
        this.$success("Đã mở khóa học");
        this.form.note = "";
        this.load();
      }).catch((err) => this.fail(err, "Không mở được"));
    },
    confirmOrder(order) {
      if (!window.confirm("Xác nhận đã nhận tiền và mở khóa cho đơn " + order.order_code + "?")) return;
      this.loadings(true);
      this.confirmCourseOrder({ id: order.id }).then(() => {
        this.loadings(false);
        this.$success("Đã mở khóa");
        this.load();
      }).catch((err) => this.fail(err, "Không xác nhận được"));
    },
    cancelOrder(order) {
      if (!window.confirm("Hủy đơn " + order.order_code + "?")) return;
      this.loadings(true);
      this.cancelCourseOrder({ id: order.id }).then(() => {
        this.loadings(false);
        this.$success("Đã hủy đơn");
        this.load();
      }).catch((err) => this.fail(err, "Không hủy được"));
    },
    setAccess(order, open) {
      const ask = open ? "Mở lại khóa học cho học viên này?" : "Thu hồi quyền học? Học viên sẽ không xem được bài đã khóa.";
      if (!window.confirm(ask)) return;
      this.loadings(true);
      this.setCourseOrderAccess({ id: order.id, open: open }).then(() => {
        this.loadings(false);
        this.$success(open ? "Đã mở lại" : "Đã thu hồi");
        this.load();
      }).catch((err) => this.fail(err, "Không đổi được quyền học"));
    },
  },
  mounted() {
    this.load();
    this.listCourses({}).then((res) => { this.courses = res.data || []; });
  },
};
</script>
<style scoped>
.kh { color: #1a1a1a; }
.kh-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 18px; }
.kh-kicker { margin: 0 0 4px; font-size: 12px; letter-spacing: .08em; text-transform: uppercase; color: #8a8a8a; }
.kh-head h3 { margin: 0; font-size: 28px; font-weight: 500; }
.kh-head p { margin: 6px 0 0; color: #666; max-width: 40rem; }
.kh-panel { background: #fff; border: 1px solid #ececec; border-radius: 16px; padding: 16px; }
.kh-grant { margin-bottom: 16px; }
.kh-grant h4, .kh-panel h4 { margin: 0 0 12px; }
.kh-grant-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.kh-panel label { display: block; margin: 12px 0 6px; font-size: 13px; color: #555; }
.kh-input { width: 100%; height: 42px; padding: 0 12px; border: 1px solid #e4e4e4; border-radius: 10px; background: #fff; }
.kh-filters { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 8px; }
.kh-filters .kh-input { width: auto; min-width: 180px; }
.kh-filters > button { height: 36px; padding: 0 12px; border: 0; border-radius: 999px; background: #f4f4f4; cursor: pointer; }
.kh-filters > button.on { background: #111; color: #fff; }
.kh-filters em { font-style: normal; opacity: .7; }
.kh-picks { display: flex; flex-direction: column; gap: 6px; margin-top: 8px; max-height: 180px; overflow: auto; }
.kh-picks button { text-align: left; border: 1px solid #eee; border-radius: 10px; background: #fafafa; padding: 8px 10px; cursor: pointer; }
.kh-picks button.on { border-color: #111; background: #fff; }
.kh-picks strong, .kh-picks small { display: block; }
.kh-picks small { color: #777; }
.kh-btn { height: 40px; padding: 0 16px; border: 1px solid #ddd; border-radius: 999px; background: #fff; cursor: pointer; }
.kh-btn-primary { border-color: #111; background: #111; color: #fff; }
.kh-grant .kh-btn { margin-top: 14px; }
.kh-table-head, .kh-table-row { display: grid; grid-template-columns: 1.1fr 1.3fr 1.5fr .8fr .9fr 1.1fr; gap: 12px; align-items: center; }
.kh-table-head { padding: 10px 0; color: #888; font-size: 12px; letter-spacing: .04em; text-transform: uppercase; }
.kh-table-row { padding: 12px 0; border-top: 1px solid #f2f2f2; }
.kh-table-row strong, .kh-table-row small { display: block; }
.kh-table-row small { margin-top: 3px; color: #777; }
.kh-badge { display: inline-block; padding: 3px 8px; border-radius: 999px; background: #fff6df; color: #8a5a00; font-size: 12px; }
.kh-badge.ok { background: #e9f8ee; color: #176b32; }
.kh-badge.off { background: #f3f3f3; color: #666; }
.kh-row-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 6px; }
.kh-row-actions button { height: 32px; padding: 0 10px; border: 1px solid #ddd; border-radius: 999px; background: #fff; cursor: pointer; }
.kh-row-actions .danger { color: #a12626; }
.kh-empty { color: #777; margin: 12px 0; }
@media (max-width: 1100px) {
  .kh-table-head { display: none; }
  .kh-table-row, .kh-grant-grid { grid-template-columns: 1fr; }
  .kh-row-actions { justify-content: flex-start; }
}
</style>
