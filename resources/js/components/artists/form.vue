<template>
  <div class="row">
    <div class="col-md-8">
      <div class="card"><div class="card-body">
        <div class="form-group">
          <label>Tên nghệ sĩ</label>
          <vs-input v-model="value.name[0].content" class="w-100" />
          <button type="button" class="lang-toggle" @click="toggle('name')">Đa ngôn ngữ</button>
          <div v-if="show.name">
            <div v-for="(lg, index) in lang" :key="'name'+index" class="form-group">
              <label v-if="index != 0">{{ lg.name }}</label>
              <vs-input v-if="index != 0" v-model="value.name[index].content" class="w-100" />
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4"><div class="form-group"><label>Năm sinh</label><vs-input v-model="value.birth_year" class="w-100" /></div></div>
          <div class="col-md-4"><div class="form-group"><label>Năm mất</label><vs-input v-model="value.death_year" class="w-100" /></div></div>
          <div class="col-md-4">
            <div class="form-group">
              <label>Quốc gia</label>
              <vs-input v-model="value.country[0].content" class="w-100" />
              <button type="button" class="lang-toggle" :class="{ 'is-on': show.country }" @click="toggle('country')">Đa ngôn ngữ</button>
              <div class="lang-panel" v-if="show.country">
                <div v-for="(lg, index) in lang" :key="'country'+index" v-if="index !== 0" class="form-group">
                  <label>{{ lg.name }}</label>
                  <vs-input v-model="value.country[index].content" class="w-100" />
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label>Quê quán / nơi hoạt động</label>
          <vs-input v-model="value.hometown[0].content" class="w-100" />
          <button type="button" class="lang-toggle" @click="toggle('hometown')">Đa ngôn ngữ</button>
          <div v-if="show.hometown">
            <div v-for="(lg, index) in lang" :key="'ht'+index" class="form-group">
              <label v-if="index != 0">{{ lg.name }}</label>
              <vs-input v-if="index != 0" v-model="value.hometown[index].content" class="w-100" />
            </div>
          </div>
        </div>
        <div class="form-group">
          <label>Danh xưng</label>
          <vs-input v-model="value.role_title[0].content" class="w-100" placeholder="Họa sĩ sơn mài" />
          <button type="button" class="lang-toggle" @click="toggle('role_title')">Đa ngôn ngữ</button>
          <div v-if="show.role_title">
            <div v-for="(lg, index) in lang" :key="'role'+index" class="form-group">
              <label v-if="index != 0">{{ lg.name }}</label>
              <vs-input v-if="index != 0" v-model="value.role_title[index].content" class="w-100" />
            </div>
          </div>
        </div>
        <div class="form-group">
          <label>Giới thiệu ngắn</label>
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
          <label>Tiểu sử</label>
          <TinyMce v-model="value.biography[0].content" />
          <button type="button" class="lang-toggle" @click="toggle('biography')">Đa ngôn ngữ</button>
          <div v-if="show.biography">
            <div v-for="(lg, index) in lang" :key="'bio'+index" class="form-group">
              <label v-if="index != 0">{{ lg.name }}</label>
              <TinyMce v-if="index != 0" v-model="value.biography[index].content" />
            </div>
          </div>
        </div>
        <div class="form-group">
          <label>Kỹ thuật và chất liệu</label>
          <vs-textarea v-model="value.techniques[0].content" placeholder="Sơn ta, thếp vàng, son, then..." />
          <button type="button" class="lang-toggle" @click="toggle('techniques')">Đa ngôn ngữ</button>
          <div v-if="show.techniques">
            <div v-for="(lg, index) in lang" :key="'tech'+index" class="form-group">
              <label v-if="index != 0">{{ lg.name }}</label>
              <vs-textarea v-if="index != 0" v-model="value.techniques[index].content" />
            </div>
          </div>
        </div>
        <div class="form-group">
          <label>Câu trích</label>
          <vs-textarea v-model="value.quote[0].content" />
          <button type="button" class="lang-toggle" :class="{ 'is-on': show.quote }" @click="toggle('quote')">Đa ngôn ngữ</button>
          <div class="lang-panel" v-if="show.quote">
            <div v-for="(lg, index) in lang" :key="'quote'+index" v-if="index !== 0" class="form-group">
              <label>{{ lg.name }}</label>
              <vs-textarea v-model="value.quote[index].content" />
            </div>
          </div>
        </div>
        <h5>Tác phẩm tiêu biểu</h5>
        <p v-if="String(value.shop_visible) === '1'" class="text-muted">Tác phẩm lấy từ sản phẩm Tranh sơn mài đã chọn họa sĩ này, kể cả sản phẩm ẩn. Thêm hoặc sửa tranh trong mục Sản phẩm.</p>
        <template v-if="String(value.shop_visible) !== '1'">
        <div v-for="(work, i) in value.works" :key="'w'+i" class="border p-2 mb-2">
          <div class="form-group">
            <label>Tên tác phẩm</label>
            <vs-input v-model="work.title[0].content" class="w-100" />
            <button type="button" class="lang-toggle" :class="{ 'is-on': show['w'+i+'title'] }" @click="toggleItem(work, 'title', 'w'+i)">Đa ngôn ngữ</button>
            <div class="lang-panel" v-if="show['w'+i+'title']">
              <div v-for="(lg, index) in lang" :key="'wt'+i+index" v-if="index !== 0" class="form-group">
                <label>{{ lg.name }}</label>
                <vs-input v-model="work.title[index].content" class="w-100" />
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4"><div class="form-group"><label>Năm</label><vs-input v-model="work.year" class="w-100" /></div></div>
            <div class="col-md-8">
              <div class="form-group">
                <label>Chất liệu / kích thước</label>
                <vs-input v-model="work.medium[0].content" class="w-100" />
                <button type="button" class="lang-toggle" :class="{ 'is-on': show['w'+i+'medium'] }" @click="toggleItem(work, 'medium', 'w'+i)">Đa ngôn ngữ</button>
                <div class="lang-panel" v-if="show['w'+i+'medium']">
                  <div v-for="(lg, index) in lang" :key="'wm'+i+index" v-if="index !== 0" class="form-group">
                    <label>{{ lg.name }}</label>
                    <vs-input v-model="work.medium[index].content" class="w-100" />
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Ghi chú</label>
            <vs-input v-model="work.note[0].content" class="w-100" />
            <button type="button" class="lang-toggle" :class="{ 'is-on': show['w'+i+'note'] }" @click="toggleItem(work, 'note', 'w'+i)">Đa ngôn ngữ</button>
            <div class="lang-panel" v-if="show['w'+i+'note']">
              <div v-for="(lg, index) in lang" :key="'wn'+i+index" v-if="index !== 0" class="form-group">
                <label>{{ lg.name }}</label>
                <vs-input v-model="work.note[index].content" class="w-100" />
              </div>
            </div>
          </div>
          <image-upload type="avatar" v-model="work.image" :title="'artist-work'"></image-upload>
          <vs-button size="small" color="danger" type="border" @click="value.works.splice(i, 1)">Xóa tác phẩm</vs-button>
        </div>
        <vs-button size="small" color="success" type="border" class="mb-3" @click="addWork">Thêm tác phẩm</vs-button>
        </template>
        <h5>Triển lãm</h5>
        <div v-for="(item, i) in value.exhibitions" :key="'e'+i" class="border p-2 mb-2">
          <div class="d-flex mb-2">
            <vs-input v-model="item.year" placeholder="Năm" class="mr-2" style="width:120px" />
            <vs-input v-model="item.title[0].content" placeholder="Tên triển lãm" class="w-100" />
            <vs-button color="danger" type="border" class="ml-2" @click="value.exhibitions.splice(i, 1)">Xóa</vs-button>
          </div>
          <button type="button" class="lang-toggle" :class="{ 'is-on': show['e'+i+'title'] }" @click="toggleItem(item, 'title', 'e'+i)">Đa ngôn ngữ</button>
          <div class="lang-panel" v-if="show['e'+i+'title']">
            <div v-for="(lg, index) in lang" :key="'et'+i+index" v-if="index !== 0" class="form-group">
              <label>{{ lg.name }}</label>
              <vs-input v-model="item.title[index].content" class="w-100" />
            </div>
          </div>
        </div>
        <vs-button size="small" color="success" type="border" class="mb-3" @click="addShow">Thêm triển lãm</vs-button>
        <h5>Giải thưởng</h5>
        <div v-for="(item, i) in value.awards" :key="'a'+i" class="border p-2 mb-2">
          <div class="d-flex mb-2">
            <vs-input v-model="item.year" placeholder="Năm" class="mr-2" style="width:120px" />
            <vs-input v-model="item.title[0].content" placeholder="Giải thưởng" class="w-100" />
            <vs-button color="danger" type="border" class="ml-2" @click="value.awards.splice(i, 1)">Xóa</vs-button>
          </div>
          <button type="button" class="lang-toggle" :class="{ 'is-on': show['a'+i+'title'] }" @click="toggleItem(item, 'title', 'a'+i)">Đa ngôn ngữ</button>
          <div class="lang-panel" v-if="show['a'+i+'title']">
            <div v-for="(lg, index) in lang" :key="'at'+i+index" v-if="index !== 0" class="form-group">
              <label>{{ lg.name }}</label>
              <vs-input v-model="item.title[index].content" class="w-100" />
            </div>
          </div>
        </div>
        <vs-button size="small" color="success" type="border" class="mb-3" @click="addAward">Thêm giải thưởng</vs-button>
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
      </div></div>
    </div>
    <div class="col-md-4">
      <div class="card"><div class="card-body">
        <div class="form-group"><label>Chân dung</label><image-upload type="avatar" v-model="value.portrait" :title="'artist-portrait'"></image-upload></div>
        <div class="form-group"><label>Ảnh bìa</label><image-upload type="avatar" v-model="value.cover" :title="'artist-cover'"></image-upload></div>
        <div class="form-group">
          <label>Danh mục</label>
          <vs-select v-model="value.category">
            <vs-select-item value="" text="Chọn danh mục" />
            <vs-select-item v-for="item in categories" :key="item.id" :value="item.slug" :text="label(item.name)" />
          </vs-select>
        </div>
        <div class="form-group">
          <label>Nhóm</label>
          <vs-select v-model="value.type_cate">
            <vs-select-item value="" text="Chọn nhóm" />
            <vs-select-item v-for="item in types" :key="item.id" :value="item.slug" :text="label(item.name)" />
          </vs-select>
        </div>
        <div class="form-group">
          <label>Trạng thái</label>
          <vs-select v-model="value.status">
            <vs-select-item value="1" text="Hiện" />
            <vs-select-item value="0" text="Ẩn" />
          </vs-select>
        </div>
        <div class="form-group">
          <label>Nổi bật</label>
          <vs-select v-model="value.featured">
            <vs-select-item value="1" text="Nổi bật" />
            <vs-select-item value="0" text="Bình thường" />
          </vs-select>
        </div>
        <div class="form-group">
          <label>Hiện trong Tranh sơn mài</label>
          <vs-select v-model="value.shop_visible">
            <vs-select-item value="1" text="Hiện" />
            <vs-select-item value="0" text="Không" />
          </vs-select>
        </div>
        <vs-button color="primary" @click="$emit('save')">Lưu</vs-button>
      </div></div>
    </div>
  </div>
</template>
<script>
import { mapActions } from "vuex";
import TinyMce from "../_common/tinymce";
const langField = (text) => [{ lang_code: "vi", content: text || "" }];
export function emptyArtist() {
  return {
    id: "",
    name: langField(),
    slug: "",
    portrait: "",
    cover: "",
    category: "",
    type_cate: "",
    country: langField("Việt Nam"),
    birth_year: "",
    death_year: "",
    hometown: langField(),
    role_title: langField("Họa sĩ sơn mài"),
    excerpt: langField(),
    biography: langField(),
    techniques: langField(),
    quote: langField(),
    works: [],
    exhibitions: [],
    awards: [],
    status: "1",
    featured: "0",
    shop_visible: "0",
    seo_title: langField(),
    meta_description: langField(),
  };
}
export function emptyWork() {
  return { title: langField(), year: "", medium: langField(), note: langField(), image: "" };
}
export default {
  components: { TinyMce },
  props: { value: { type: Object, required: true } },
  data() { return { lang: [], categories: [], types: [], show: {} }; },
  watch: {
    "value.category"() { this.loadTypes(); },
  },
  methods: {
    ...mapActions(["listLanguage", "listArtistCategory", "findArtistType"]),
    label(raw) {
      if (Array.isArray(raw)) return raw[0] ? raw[0].content : "";
      try { return JSON.parse(raw)[0].content; } catch (e) { return raw || ""; }
    },
    toggle(field) {
      this.$set(this.show, field, !this.show[field]);
      this.ensure(this.value, field);
    },
    toggleItem(target, field, key) {
      const flag = key + field;
      this.$set(this.show, flag, !this.show[flag]);
      this.ensure(target, field);
    },
    ensure(target, field) {
      this.lang.forEach((lg, index) => {
        if (!target[field][index]) target[field].push({ lang_code: lg.code, content: "" });
      });
    },
    addWork() { this.value.works.push(emptyWork()); },
    addShow() { this.value.exhibitions.push({ year: "", title: langField() }); },
    addAward() { this.value.awards.push({ year: "", title: langField() }); },
    loadTypes() {
      if (!this.value.category) { this.types = []; return; }
      this.findArtistType(this.value.category).then((res) => { this.types = res.data || []; });
    },
  },
  mounted() {
    this.listLanguage().then((res) => { this.lang = res.data || []; });
    this.listArtistCategory({}).then((res) => { this.categories = res.data || []; });
    if (this.value.category) this.loadTypes();
  },
};
</script>
