<template>
  <div>
    <h3 class="page-title">Nghệ sĩ sơn mài</h3>
    <vs-button style="float:right" @click="$router.push({ name: 'addArtist' })">Thêm nghệ sĩ</vs-button>
    <vs-input icon="search" placeholder="Tìm tên" v-model="keyword" @keyup="load" />
    <vs-table :data="list">
      <template slot="thead">
        <vs-th>Tên</vs-th>
        <vs-th>Danh mục</vs-th>
        <vs-th>Nhóm</vs-th>
        <vs-th>Năm</vs-th>
        <vs-th>Nổi bật</vs-th>
        <vs-th>Trạng thái</vs-th>
        <vs-th></vs-th>
      </template>
      <template slot-scope="{data}">
        <vs-tr v-for="(tr, i) in data" :key="i">
          <vs-td>{{ label(tr.name) }}</vs-td>
          <vs-td>{{ tr.cate ? label(tr.cate.name) : "—" }}</vs-td>
          <vs-td>{{ tr.type_cate ? label(tr.type_cate.name) : "—" }}</vs-td>
          <vs-td>{{ tr.birth_year }}<span v-if="tr.death_year"> – {{ tr.death_year }}</span></vs-td>
          <vs-td>{{ tr.featured == 1 ? "Nổi bật" : "—" }}</vs-td>
          <vs-td>{{ tr.status == 1 ? "Hiện" : "Ẩn" }}</vs-td>
          <vs-td>
            <router-link :to="{ name: 'editArtist', params: { id: tr.id } }"><vs-button size="small" color="success" icon="edit"></vs-button></router-link>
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
    ...mapActions(["listArtists", "deleteArtist", "loadings"]),
    label(raw) { try { return JSON.parse(raw)[0].content; } catch (e) { return raw || ""; } },
    load() {
      this.listArtists({ keyword: this.keyword }).then((res) => { this.list = res.data || []; });
    },
    remove(id) {
      this.deleteArtist({ id }).then(() => this.load());
    },
  },
  mounted() { this.load(); },
};
</script>
