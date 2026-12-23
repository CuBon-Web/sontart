<template>
  <div>
    <h3 class="page-title">Bài viết của nghệ sĩ</h3>
    <vs-button style="float:right" @click="$router.push({ name: 'addArtistPost' })">Thêm bài viết</vs-button>
    <div class="row">
      <div class="col-md-4">
        <vs-input icon="search" placeholder="Tìm tiêu đề" v-model="keyword" @keyup="load" />
      </div>
      <div class="col-md-4">
        <vs-select v-model="artistId" class="w-100" @change="load">
          <vs-select-item :value="0" text="Tất cả nghệ sĩ" />
          <vs-select-item v-for="item in artists" :key="item.id" :value="item.id" :text="label(item.name)" />
        </vs-select>
      </div>
    </div>
    <vs-table :data="list">
      <template slot="thead">
        <vs-th>Tiêu đề</vs-th>
        <vs-th>Nghệ sĩ</vs-th>
        <vs-th>Thứ tự</vs-th>
        <vs-th>Trạng thái</vs-th>
        <vs-th></vs-th>
      </template>
      <template slot-scope="{data}">
        <vs-tr v-for="(tr, i) in data" :key="i">
          <vs-td>{{ label(tr.title) }}</vs-td>
          <vs-td>{{ tr.artist ? label(tr.artist.name) : "—" }}</vs-td>
          <vs-td>{{ tr.sort }}</vs-td>
          <vs-td>{{ tr.status == 1 ? "Hiện" : "Ẩn" }}</vs-td>
          <vs-td>
            <router-link :to="{ name: 'editArtistPost', params: { id: tr.id } }"><vs-button size="small" color="success" icon="edit"></vs-button></router-link>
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
  data() { return { list: [], artists: [], keyword: "", artistId: 0 }; },
  methods: {
    ...mapActions(["listArtistPosts", "deleteArtistPost", "listArtists", "loadings"]),
    label(raw) {
      if (Array.isArray(raw)) return raw[0] ? raw[0].content : "";
      try { return JSON.parse(raw)[0].content; } catch (e) { return raw || ""; }
    },
    load() {
      this.listArtistPosts({ keyword: this.keyword, artist_id: this.artistId || "" }).then((res) => {
        this.list = res.data || [];
      });
    },
    remove(id) {
      this.deleteArtistPost({ id }).then(() => this.load());
    },
  },
  mounted() {
    this.listArtists({}).then((res) => { this.artists = res.data || []; });
    this.load();
  },
};
</script>
