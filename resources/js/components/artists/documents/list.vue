<template>
  <div>
    <h3 class="page-title">Tài liệu</h3>
    <vs-button style="float:right" @click="$router.push({ name: 'addArtDocument' })">Thêm tài liệu</vs-button>
    <vs-input icon="search" placeholder="Tìm tiêu đề" v-model="keyword" @keyup="load" />
    <vs-table :data="list">
      <template slot="thead">
        <vs-th>Tiêu đề</vs-th>
        <vs-th>Danh mục</vs-th>
        <vs-th>Tệp</vs-th>
        <vs-th>Thứ tự</vs-th>
        <vs-th>Trạng thái</vs-th>
        <vs-th></vs-th>
      </template>
      <template slot-scope="{data}">
        <vs-tr v-for="(tr, i) in data" :key="i">
          <vs-td>{{ label(tr.title) }}</vs-td>
          <vs-td>{{ tr.cate ? label(tr.cate.name) : "—" }}</vs-td>
          <vs-td>{{ tr.file_name || "—" }}</vs-td>
          <vs-td>{{ tr.sort }}</vs-td>
          <vs-td>{{ tr.status == 1 ? "Hiện" : "Ẩn" }}</vs-td>
          <vs-td>
            <router-link :to="{ name: 'editArtDocument', params: { id: tr.id } }"><vs-button size="small" color="success" icon="edit"></vs-button></router-link>
            <vs-button size="small" color="danger" icon="delete_forever" @click="remove(tr.id)"></vs-button>
          </vs-td>
        </vs-tr>
      </template>
    </vs-table>
  </div>
</template>
<script>
import { mapActions } from "vuex";
export default {
  data() { return { list: [], keyword: "" }; },
  methods: {
    ...mapActions(["listArtDocuments", "deleteArtDocument", "loadings"]),
    label(raw) { try { return JSON.parse(raw)[0].content; } catch (e) { return raw || ""; } },
    load() {
      this.listArtDocuments({ keyword: this.keyword }).then((res) => { this.list = res.data || []; });
    },
    remove(id) {
      this.deleteArtDocument({ id }).then(() => this.load());
    },
  },
  mounted() { this.load(); },
};
</script>
