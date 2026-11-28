<template>
  <div>
    <h3 class="page-title">Danh mục dữ liệu nghệ thuật</h3>
    <p class="text-muted">Cấp 1: khu vực hoặc mạch lớn, ví dụ Châu Á, Việt Nam.</p>
    <div class="row">
      <div class="col-md-5">
        <div class="card"><div class="card-body">
          <div class="form-group">
            <label>Tên</label>
            <vs-input v-model="form.name[0].content" class="w-100" />
            <button type="button" class="lang-toggle" :class="{ 'is-on': show.name }" @click="toggle('name')">Đa ngôn ngữ</button>
            <div v-if="show.name">
              <div v-for="(lg, index) in lang" :key="'n'+index" class="form-group">
                <label v-if="index != 0">{{ lg.name }}</label>
                <vs-input v-if="index != 0" v-model="form.name[index].content" class="w-100" />
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Mô tả</label>
            <vs-textarea v-model="form.description[0].content" />
            <button type="button" class="lang-toggle" :class="{ 'is-on': show.description }" @click="toggle('description')">Đa ngôn ngữ</button>
            <div v-if="show.description">
              <div v-for="(lg, index) in lang" :key="'d'+index" class="form-group">
                <label v-if="index != 0">{{ lg.name }}</label>
                <vs-textarea v-if="index != 0" v-model="form.description[index].content" />
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Chú thích ảnh (mỗi dòng một ý)</label>
            <vs-textarea v-model="form.caption[0].content" />
            <button type="button" class="lang-toggle" :class="{ 'is-on': show.caption }" @click="toggle('caption')">Đa ngôn ngữ</button>
            <div class="lang-panel" v-if="show.caption">
              <div v-for="(lg, index) in lang" :key="'c'+index" v-if="index !== 0" class="form-group">
                <label>{{ lg.name }}</label>
                <vs-textarea v-model="form.caption[index].content" />
              </div>
            </div>
          </div>
          <div class="form-group"><label>Ảnh</label><image-upload type="avatar" v-model="form.image" :title="'artist-cate'"></image-upload></div>
          <div class="form-group"><label>Thứ tự</label><vs-input v-model="form.sort" class="w-100" /></div>
          <div class="form-group">
            <label>Trạng thái</label>
            <vs-select v-model="form.status">
              <vs-select-item value="1" text="Hiện" />
              <vs-select-item value="0" text="Ẩn" />
            </vs-select>
          </div>
          <vs-button color="primary" @click="save">Lưu</vs-button>
          <vs-button color="dark" type="border" @click="reset">Làm mới</vs-button>
        </div></div>
      </div>
      <div class="col-md-7">
        <div class="card"><div class="card-body">
          <vs-table :data="list">
            <template slot="thead"><vs-th>Tên</vs-th><vs-th>Slug</vs-th><vs-th></vs-th></template>
            <template slot-scope="{data}">
              <vs-tr v-for="(tr, i) in data" :key="i">
                <vs-td>{{ label(tr.name) }}</vs-td>
                <vs-td>{{ tr.slug }}</vs-td>
                <vs-td>
                  <vs-button size="small" color="success" @click="edit(tr)">Sửa</vs-button>
                  <vs-button size="small" color="danger" @click="remove(tr.id)">Xóa</vs-button>
                </vs-td>
              </vs-tr>
            </template>
          </vs-table>
        </div></div>
      </div>
    </div>
  </div>
</template>
<script>
import { mapActions } from "vuex";
const langField = () => [{ lang_code: "vi", content: "" }];
const empty = () => ({
  id: "", name: langField(), description: langField(), caption: langField(),
  slug: "", image: "", sort: 0, status: "1",
});
export default {
  data() { return { form: empty(), list: [], lang: [], show: {} }; },
  methods: {
    ...mapActions(["listArtistCategory", "saveArtistCategory", "deleteArtistCategory", "listLanguage", "loadings"]),
    label(raw) { try { return JSON.parse(raw)[0].content; } catch (e) { return raw; } },
    parse(raw) { try { const v = JSON.parse(raw); return Array.isArray(v) ? v : langField(); } catch (e) { return [{ lang_code: "vi", content: raw || "" }]; } },
    toggle(field) {
      this.$set(this.show, field, !this.show[field]);
      this.lang.forEach((lg, index) => {
        if (!this.form[field][index]) this.form[field].push({ lang_code: lg.code, content: "" });
      });
    },
    reset() { this.form = empty(); },
    load() {
      this.listArtistCategory({}).then((res) => { this.list = res.data || []; });
    },
    edit(row) {
      this.form = {
        id: row.id,
        name: this.parse(row.name),
        description: this.parse(row.description),
        caption: this.parse(row.caption),
        slug: row.slug,
        image: row.image || "",
        sort: row.sort || 0,
        status: String(row.status),
      };
    },
    save() {
      this.loadings(true);
      this.saveArtistCategory(this.form).then(() => {
        this.loadings(false);
        this.$success("Đã lưu danh mục");
        this.reset();
        this.load();
      }).catch(() => { this.loadings(false); this.$error("Lưu thất bại"); });
    },
    remove(id) {
      this.deleteArtistCategory({ id }).then(() => this.load());
    },
  },
  mounted() {
    this.listLanguage().then((res) => { this.lang = res.data || []; });
    this.load();
  },
};
</script>
