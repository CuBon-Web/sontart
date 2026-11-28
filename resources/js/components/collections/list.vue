<template>
  <div class="co-admin">
    <div class="co-admin-head">
      <div>
        <h3 class="page-title">Bộ sưu tập</h3>
        <p>Mỗi dòng là một khối trên trang công khai. Đổi vị trí bằng mũi tên, nội dung thì vào Sửa.</p>
      </div>
      <div class="co-admin-actions">
        <router-link to="/collection/page"><vs-button color="dark" type="border">Đầu trang</vs-button></router-link>
        <router-link to="/collection/add"><vs-button color="primary">Thêm bộ</vs-button></router-link>
      </div>
    </div>
    <div class="card"><div class="card-body">
      <vs-input class="mb-3" icon="search" placeholder="Tìm theo tên" v-model="keyword" @keyup="load" />
      <p v-if="!list.length" class="text-muted mb-0">Chưa có bộ sưu tập.</p>
      <vs-table v-else :data="list">
        <template slot="thead">
          <vs-th>Tên</vs-th>
          <vs-th>Ảnh</vs-th>
          <vs-th>Trạng thái</vs-th>
          <vs-th>Vị trí</vs-th>
          <vs-th></vs-th>
        </template>
        <template slot-scope="{data}">
          <vs-tr v-for="(tr, i) in data" :key="tr.id">
            <vs-td>
              <router-link :to="'/collection/edit/' + tr.id">{{ label(tr.name) }}</router-link>
            </vs-td>
            <vs-td>{{ (tr.images || []).length }}</vs-td>
            <vs-td>{{ Number(tr.status) === 1 ? "Đang hiện" : "Đang ẩn" }}</vs-td>
            <vs-td>
              <template v-if="!keyword">
                <vs-button size="small" type="border" :disabled="i === 0" @click="move(i, -1)">Lên</vs-button>
                <vs-button size="small" type="border" :disabled="i === data.length - 1" @click="move(i, 1)">Xuống</vs-button>
              </template>
            </vs-td>
            <vs-td>
              <a v-if="tr.slug" :href="'/bo-suu-tap/' + tr.slug + '.html'" target="_blank" rel="noopener">Xem</a>
              <router-link :to="'/collection/edit/' + tr.id"><vs-button size="small" color="success">Sửa</vs-button></router-link>
              <vs-button size="small" color="danger" @click="remove(tr)">Xóa</vs-button>
            </vs-td>
          </vs-tr>
        </template>
      </vs-table>
    </div></div>
  </div>
</template>
<script>
import { mapActions } from "vuex";
export default {
  data() { return { list: [], keyword: "" }; },
  methods: {
    ...mapActions(["listCollections", "deleteCollection", "reorderCollections"]),
    label(raw) { try { return JSON.parse(raw)[0].content; } catch (e) { return raw; } },
    load() {
      this.listCollections({ keyword: this.keyword }).then((res) => { this.list = res.data || []; });
    },
    move(index, dir) {
      const next = index + dir;
      if (next < 0 || next >= this.list.length) return;
      const copy = this.list.slice();
      const row = copy.splice(index, 1)[0];
      copy.splice(next, 0, row);
      this.list = copy;
      this.reorderCollections({
        items: copy.map((item, i) => ({ id: item.id, sort: i + 1 })),
      }).catch(() => this.$error("Không đổi được vị trí"));
    },
    remove(row) {
      const name = this.label(row.name) || "bộ này";
      if (!window.confirm("Xóa " + name + "?")) return;
      this.deleteCollection({ id: row.id }).then(() => {
        this.$success("Đã xóa");
        this.load();
      });
    },
  },
  mounted() { this.load(); },
};
</script>
<style scoped>
.co-admin-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 16px; }
.co-admin-head .page-title { margin-bottom: 4px; }
.co-admin-head p { margin: 0; color: #666; max-width: 36rem; }
.co-admin-actions { display: flex; gap: 8px; flex-shrink: 0; }
</style>
