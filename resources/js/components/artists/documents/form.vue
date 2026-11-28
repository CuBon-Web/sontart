<template>
  <div class="row">
    <div class="col-md-8">
      <div class="card"><div class="card-body">
        <div class="form-group">
          <label>Tiêu đề</label>
          <vs-input v-model="value.title[0].content" class="w-100" />
          <button type="button" class="lang-toggle" @click="toggle('title')">Đa ngôn ngữ</button>
          <div v-if="show.title">
            <div v-for="(lg, index) in lang" :key="'title'+index" class="form-group">
              <label v-if="index != 0">{{ lg.name }}</label>
              <vs-input v-if="index != 0" v-model="value.title[index].content" class="w-100" />
            </div>
          </div>
        </div>
        <div class="form-group">
          <label>Tóm tắt</label>
          <vs-textarea v-model="value.excerpt[0].content" />
          <button type="button" class="lang-toggle" @click="toggle('excerpt')">Đa ngôn ngữ</button>
          <div v-if="show.excerpt">
            <div v-for="(lg, index) in lang" :key="'ex'+index" class="form-group">
              <label v-if="index != 0">{{ lg.name }}</label>
              <vs-textarea v-if="index != 0" v-model="value.excerpt[index].content" />
            </div>
          </div>
        </div>
        <div class="form-group">
          <label>Nội dung</label>
          <TinyMce v-model="value.content[0].content" />
          <button type="button" class="lang-toggle" @click="toggle('content')">Đa ngôn ngữ</button>
          <div v-if="show.content">
            <div v-for="(lg, index) in lang" :key="'ct'+index" class="form-group">
              <label v-if="index != 0">{{ lg.name }}</label>
              <TinyMce v-if="index != 0" v-model="value.content[index].content" />
            </div>
          </div>
        </div>
        <div class="form-group">
          <label>Tiêu đề SEO</label>
          <vs-input v-model="value.seo_title[0].content" class="w-100" />
          <button type="button" class="lang-toggle" :class="{ 'is-on': show.seo_title }" @click="toggle('seo_title')">Đa ngôn ngữ</button>
          <div class="lang-panel" v-if="show.seo_title">
            <div v-for="(lg, index) in lang" :key="'seo'+index" v-if="index !== 0" class="form-group">
              <label>{{ lg.name }}</label>
              <vs-input v-model="value.seo_title[index].content" class="w-100" />
            </div>
          </div>
        </div>
        <div class="form-group">
          <label>Mô tả SEO</label>
          <vs-textarea v-model="value.meta_description[0].content" />
          <button type="button" class="lang-toggle" :class="{ 'is-on': show.meta_description }" @click="toggle('meta_description')">Đa ngôn ngữ</button>
          <div class="lang-panel" v-if="show.meta_description">
            <div v-for="(lg, index) in lang" :key="'meta'+index" v-if="index !== 0" class="form-group">
              <label>{{ lg.name }}</label>
              <vs-textarea v-model="value.meta_description[index].content" />
            </div>
          </div>
        </div>
        <div class="form-group">
          <label>Tệp tài liệu</label>
          <input type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.txt" @change="onFile" />
          <p v-if="value.file_name" class="mt-2 mb-0">Đang dùng: {{ value.file_name }}</p>
          <small class="text-muted">PDF, Word, PowerPoint, Excel, ZIP hoặc TXT. Chỉ khách đã đăng nhập mới tải được.</small>
        </div>
      </div></div>
    </div>
    <div class="col-md-4">
      <div class="card"><div class="card-body">
        <div class="form-group">
          <label>Danh mục</label>
          <vs-select v-model="value.category">
            <vs-select-item value="" text="Chọn danh mục" />
            <vs-select-item v-for="item in categories" :key="item.id" :value="item.slug" :text="label(item.name)" />
          </vs-select>
        </div>
        <div class="form-group"><label>Ảnh bìa</label><image-upload type="avatar" v-model="value.cover" :title="'art-document'"></image-upload></div>
        <div class="form-group"><label>Thứ tự</label><vs-input v-model="value.sort" class="w-100" /></div>
        <div class="form-group">
          <label>Trạng thái</label>
          <vs-select v-model="value.status">
            <vs-select-item value="1" text="Hiện" />
            <vs-select-item value="0" text="Ẩn" />
          </vs-select>
        </div>
        <vs-button color="primary" @click="$emit('save')">Lưu</vs-button>
      </div></div>
    </div>
  </div>
</template>
<script>
import { mapActions } from "vuex";
import TinyMce from "../../_common/tinymce";
const langField = (text) => [{ lang_code: "vi", content: text || "" }];
export function emptyDocument() {
  return {
    id: "",
    title: langField(),
    slug: "",
    excerpt: langField(),
    content: langField(),
    cover: "",
    category: "",
    file_path: "",
    file_name: "",
    sort: "0",
    status: "1",
    seo_title: langField(),
    meta_description: langField(),
  };
}
export default {
  components: { TinyMce },
  props: { value: { type: Object, required: true } },
  data() { return { lang: [], categories: [], show: {} }; },
  methods: {
    ...mapActions(["listLanguage", "listArtDocumentCategory", "uploadArtDocument", "loadings"]),
    label(raw) {
      if (Array.isArray(raw)) return raw[0] ? raw[0].content : "";
      try { return JSON.parse(raw)[0].content; } catch (e) { return raw || ""; }
    },
    toggle(field) {
      this.$set(this.show, field, !this.show[field]);
      this.lang.forEach((lg, index) => {
        if (!this.value[field][index]) this.value[field].push({ lang_code: lg.code, content: "" });
      });
    },
    onFile(event) {
      const file = event.target.files && event.target.files[0];
      if (!file) return;
      const body = new FormData();
      body.append("file", file);
      this.loadings(true);
      this.uploadArtDocument(body).then((res) => {
        this.value.file_path = res.path;
        this.value.file_name = res.name;
        this.loadings(false);
      }).catch(() => {
        this.loadings(false);
        this.$error("Tải tệp thất bại");
      });
    },
  },
  mounted() {
    this.listLanguage().then((res) => { this.lang = res.data || []; });
    this.listArtDocumentCategory().then((res) => { this.categories = res.data || []; });
  },
};
</script>
