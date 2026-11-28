<template>
  <div>
      <div class="row">
        <div class="col-md-8 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <div class="form-group">
                <label>Tên sự kiện</label>
                <vs-input
                  type="text"
                  size="default"
                  placeholder="Tên sự kiện"
                  class="w-100"
                  v-model="objData.title[0].content"
                />
                <button type="button" class="lang-toggle" @click="showSettingLangExist('name')">Đa ngôn ngữ</button>
                <div class="dropLanguage" v-if="showLang.title == true">
                  <div class="form-group" v-for="item,index in lang" :key="index">
                    <label v-if="index != 0">{{item.name}}</label>
                    <input
                      v-if="index != 0"
                      type="text"
                      size="default"
                      placeholder="Tên sản phẩm"
                      class="w-100 inputlang"
                      v-model="objData.title[index].content"
                    />
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label>Nội dung</label>
                <TinyMce
                  v-model="objData.content[0].content"
                  :focus-keyword="seoData.focusKeyword"
                />
                <button type="button" class="lang-toggle" @click="showSettingLangExist('content')">Đa ngôn ngữ</button>
                <div class="dropLanguage" v-if="showLang.content == true">
                    <div class="form-group" v-for="item,index in lang" :key="index">
                        <label v-if="index != 0">{{item.name}}</label>
                        <TinyMce v-if="index != 0" v-model="objData.content[index].content" />
                    </div>
                </div>
              </div>
              <div class="form-group">
                <label>Mô tả ngắn</label>
                <vs-input
                  type="text"
                  size="default"
                  placeholder="Tên sự kiện"
                  class="w-100"
                  v-model="objData.description[0].content"
                />
                <button type="button" class="lang-toggle" @click="showSettingLangExist('description')">Đa ngôn ngữ</button>
                <div class="dropLanguage" v-if="showLang.description == true">
                    <div class="form-group" v-for="item,index in lang" :key="index">
                        <label v-if="index != 0">{{item.name}}</label>
                        <vs-input
                            type="text"
                            size="default"
                            placeholder="Tên sự kiện"
                            class="w-100"
                            v-model="objData.description[index].content"
                          />
                    </div>
                </div>
              </div>
              <div class="form-group">
                <label>Ảnh đại diện</label>
                <image-upload v-model="objData.image" type="avatar" :title="'img'"></image-upload>
              </div>
              <div class="form-group">
                <label>Slug sự kiện</label>
                <vs-input
                  class="w-100"
                  :value="seoData.slug"
                  placeholder="duong-dan-bai-viet"
                  @input="onSlugInput"
                />
              </div>
              <div class="form-group">
                <label>Thẻ tag sự kiện</label>
                <vs-input
                  class="w-100"
                  v-model="tagInput"
                  placeholder="Nhập tag rồi nhấn Enter hoặc dấu phẩy"
                  @keyup.enter.native="addTagFromInput"
                  @keyup.native="onTagInputKeyup"
                  @blur="addTagFromInput"
                />
                <small class="text-muted d-block mt-1">
                  Gợi ý SEO: 3-8 tag liên quan chủ đề, tránh lặp vô nghĩa.
                </small>
                <div v-if="objData.tags.length" class="mt-2 d-flex flex-wrap">
                  <span
                    v-for="(tag, index) in objData.tags"
                    :key="'event-tag-' + index"
                    class="badge badge-pill badge-info mr-2 mb-2 d-inline-flex align-items-center"
                  >
                    #{{ tag }}
                    <button
                      type="button"
                      class="btn btn-link p-0 ml-1 text-white"
                      @click="removeTag(index)"
                    >
                      <i class="fa fa-times"></i>
                    </button>
                  </span>
                </div>
              </div>
            </div>
          </div>
          
        </div>
        <div class="col-md-4 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <div class="form-group">
                <label>Trạng thái</label>
                <vs-select v-model="objData.status"
                  >
                      <vs-select-item  value="1" text="Hiện" />
                      <vs-select-item  value="0" text="Ẩn" />
                    </vs-select>
              </div>
              <div class="form-group">
                <label>Bài viết nổi bật</label>
                <vs-select v-model="objData.home_status">
                  <vs-select-item value="1" text="Nổi bật" />
                  <vs-select-item value="0" text="Bình thường" />
                </vs-select>
              </div>
              <div class="form-group">
                <label>Danh muc</label>
                <vs-select class="selectExample" v-model="objData.category" placeholder="Danh mục" @change="findCategoryType()">
                   <vs-select-item
                    value="0"
                    text="Không danh mục"
                  />
                  <vs-select-item
                    :value="item.slug"
                    :text="JSON.parse(item.name)[0].content"
                    v-for="(item,index) in cate"
                    :key="'f'+index"
                  />
                </vs-select>
                
              </div>
              <div class="form-group">
                <label>Loại danh mục</label>
                <vs-select class="selectExample"
                  v-model="objData.type_cate"
                  placeholder="Danh mục"
                  :disabled="objData.category == '' || type_cate.length == 0">
                   <vs-select-item
                    value="0"
                    text="Không danh mục"
                  />
                  <vs-select-item
                    :value="item.slug"
                    :text="JSON.parse(item.name)[0].content"
                    v-for="(item,index) in type_cate"
                    :key="'f'+index"
                  />
                </vs-select>
              </div>
              <div class="form-group">
              <label>Bài viết liên quan đến danh mục sản phẩm</label>
              <vs-select
                  class="selectExample"
                  v-model="objData.cate_product"
                  placeholder="Danh mục"
                >
                <vs-select-item
                    value="0"
                    text="Không danh mục"
                  />
                  <vs-select-item
                    :value="item.id"
                    :text="JSON.parse(item.name)[0].content"
                    v-for="(item, index) in cate_pro"
                    :key="'f' + index"
                  />
                </vs-select>
            </div>
            <seo-assistant
              :model="seoData"
              :article-title="objData.title[0].content"
              :article-content="objData.content[0].content"
              :article-description="objData.description[0].content"
              @update:model="seoData = $event"
              @auto-optimize="autoOptimizeSeo"
              @insert-keyword="insertKeywordToContent"
            />
            </div>
          </div>
        </div>
        
      </div>
      <div class="row fixxed">
        <div class="col-12">
          <div class="saveButton">
            <vs-button color="primary" @click="addEvents">Cập nhật</vs-button>
          </div>
        </div>
      </div>
    <!-- content-wrapper ends -->
  </div>
</template>


<script>
import { mapActions } from "vuex";
import TinyMce from "../_common/tinymce";
import { required } from "vuelidate/lib/validators";
import SeoAssistant from "../_common/seo_assistant";
export default {
  name: "editEventPage",
  data() {
    return {
      showLang:{
        title:false,
        content:false,
        description:false
      },
      errors:[],
      cate:[],
      cate_pro:[],
      type_cate:[],
      objData: {
        id: this.$route.params.id,
        title: [
          {
            lang_code:'vi',
            content:''
          }
        ],
        content: [
          {
            lang_code:'vi',
            content:''
          }
        ],
        description: [
          {
            lang_code:'vi',
            content:''
          }
        ],
        status: 1,
        image: "",
        author: "",
        category: "",
        home_status:0,
        type_cate:"",
        type_news:"",
        tags: []
      },
      seoData: {
        focusKeyword: "",
        seoTitle: "",
        metaDescription: "",
        slug: ""
      },
      syncPaused: false,
      lang:[],
      tagInput: ""
    };
  },
  components: {
    TinyMce,
    SeoAssistant
  },
  computed: {},
  watch: {
    "objData.title.0.content"(value) {
      if (this.syncPaused) {
        return;
      }
      this.withSyncPause(() => {
        this.seoData.seoTitle = value || "";
        this.seoData.slug = this.slugify(value || "");
      });
    },
    "objData.description.0.content"(value) {
      if (this.syncPaused) {
        return;
      }
      this.withSyncPause(() => {
        this.seoData.metaDescription = (value || "").slice(0, 160);
      });
    },
    "seoData.seoTitle"(value) {
      if (this.syncPaused) {
        return;
      }
      this.withSyncPause(() => {
        this.objData.title[0].content = value || "";
        if (!this.seoData.slug) {
          this.seoData.slug = this.slugify(value || "");
        }
      });
    },
    "seoData.metaDescription"(value) {
      if (this.syncPaused) {
        return;
      }
      this.withSyncPause(() => {
        this.objData.description[0].content = value || "";
      });
    }
  },
  methods: {
    ...mapActions(["addEvent", "loadings","listCateEvent","detailEvent","listLanguage","listTypeEvent","findTypeCateEvent","listCate"]),
    addEvents(){
      this.errors = [];
      if(this.objData.title[0].content == '') this.errors.push('Tên không được để trống');
      if(this.objData.content[0].content == '') this.errors.push('Nội dung không được để trống');
      if(this.objData.description[0].content == '') this.errors.push('Mô tả không được để trống');
      if(this.objData.images == '') this.errors.push('Vui lòng chọn ảnh');
      if(this.objData.category == '') this.errors.push('Chọn danh mục sản phẩm');
      if (this.errors.length > 0) {
        this.errors.forEach((value, key) => {
          this.$error(value)
        })
        return;
      }else{
        this.loadings(true);
        const payload = {
          ...this.objData,
          focus_keyword: this.seoData.focusKeyword,
          seo_title: this.packSeo(this.seoData.seoTitle, this.seoData.seoTitleLang),
          meta_description: this.packSeo(this.seoData.metaDescription, this.seoData.metaDescriptionLang),
          slug: this.seoData.slug || this.slugify(this.objData.title[0].content)
        };
        this.addEvent(payload).then(response => {
          this.loadings(false);
          this.$router.push({name:'listEvents'});
          this.$success('Thêm sự kiện thành công');
        }).catch(error => {
          this.loadings(false);
          this.$error('Thêm sự kiện thất bại');
        })
      }
    },
    showSettingLangExist(value,name = "content"){
      if(value == "name"){
        this.showLang.title = !this.showLang.title
          this.lang.forEach((value, index) => {
              if(!this.objData.title[index] && value.code != this.objData.title[0].lang_code){
                  var oj = {};
                  oj.lang_code = value.code;
                  oj.content = ''
                  this.objData.title.push(oj)
              }
          });
      }
      if(value == "content"){
        this.showLang.content = !this.showLang.content
          this.lang.forEach((value, index) => {
              if(!this.objData.content[index] && value.code != this.objData.content[0].lang_code){
                  var oj = {};
                  oj.lang_code = value.code;
                  oj.content = ''
                  this.objData.content.push(oj)
              }
          });
      }
      if(value == "description"){
        this.showLang.description = !this.showLang.description
          this.lang.forEach((value, index) => {
              if(!this.objData.description[index] && value.code != this.objData.description[0].lang_code){
                  var oj = {};
                  oj.lang_code = value.code;
                  oj.content = ''
                  this.objData.description.push(oj)
              }
          });
      }
      
    },
    listCategory() {
      this.loadings(true);
      this.listCateEvent()
      .then(response => {
          this.loadings(false);
          this.cate = response.data;
        });
    },
    findCategoryType() {
      this.findTypeCateEvent(this.objData.category).then((response) => {
        this.type_cate = response.data;
      });
    },
    editById() {
      this.loadings(true);
      this.detailEvent(this.objData).then(response => {
        this.loadings(false);
        if(response.data == null){
          this.objData ={
                    id: this.$route.params.id,
                    title: [
                      {
                        lang_code:'vi',
                        content:''
                      }
                    ],
                    content: [
                      {
                        lang_code:'vi',
                        content:''
                      }
                    ],
                    description: [
                      {
                        lang_code:'vi',
                        content:''
                      }
                    ],
                    status: "",
                    image: "",
                    author: "",
                    category: "",
                    tags: []
                  }
        }else{
          this.withSyncPause(() => {
            this.objData = response.data;
            this.objData.home_status = String(response.data.home_status == 1 ? 1 : 0);
            this.objData.status = String(response.data.status);
            this.objData.content = JSON.parse(response.data.content);
            this.objData.description = JSON.parse(response.data.description);
            this.objData.title = JSON.parse(response.data.title);
            this.objData.tags = this.parseTags(response.data.tags);
            const seoTitle = this.splitSeo(response.data.seo_title);
            const seoMeta = this.splitSeo(response.data.meta_description);
            this.seoData.seoTitle = seoTitle.primary || this.objData.title[0].content || "";
            this.seoData.seoTitleLang = seoTitle.extra;
            this.seoData.metaDescription = seoMeta.primary || this.objData.description[0].content || "";
            this.seoData.metaDescriptionLang = seoMeta.extra;
            this.seoData.focusKeyword = response.data.focus_keyword || "";
            this.seoData.slug = response.data.slug || this.slugify(this.objData.title[0].content || "");
          });
        }
      }).catch(error => {
        console.log(12);
      });
    },
    listLang(){
      this.listLanguage().then(response => {
        this.lang  = response.data
      }).catch(error => {

      })
    },
    changeLanguage(data){
      this.editById();
    },
    parseTags(rawTags) {
      if (!rawTags) return [];
      if (Array.isArray(rawTags)) return rawTags.filter(Boolean);
      try {
        const decoded = JSON.parse(rawTags);
        return Array.isArray(decoded) ? decoded.filter(Boolean) : [];
      } catch (error) {
        return String(rawTags)
          .split(",")
          .map((item) => item.trim())
          .filter(Boolean);
      }
    },
    slugify(value) {
      return (value || "")
        .toString()
        .toLowerCase()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .replace(/đ/g, "d")
        .replace(/[^a-z0-9\s-]/g, "")
        .trim()
        .replace(/\s+/g, "-")
        .replace(/-+/g, "-");
    },
    onSlugInput(value) {
      this.seoData.slug = this.slugify(value);
    },
    autoOptimizeSeo() {
      const title = (this.objData.title[0].content || "").trim();
      const shortDesc = (this.objData.description[0].content || "").trim();
      this.withSyncPause(() => {
        if (!this.seoData.focusKeyword) {
          this.seoData.focusKeyword = this.slugify(title).replace(/-/g, " ").split(" ").slice(0, 4).join(" ");
        }
        this.seoData.seoTitle = title ? `${title} | CuBon` : this.seoData.seoTitle;
        this.seoData.metaDescription = (shortDesc || "").slice(0, 160);
        this.seoData.slug = this.slugify(title);
        if (this.seoData.focusKeyword) {
          this.pushTag(this.seoData.focusKeyword);
        }
      });
    },
    normalizeTag(value) {
      return (value || "")
        .toString()
        .replace(/[#]+/g, " ")
        .trim()
        .replace(/\s+/g, " ");
    },
    pushTag(value) {
      const normalized = this.normalizeTag(value);
      if (!normalized) return;
      const exists = this.objData.tags.some(
        (tag) => tag.toLowerCase() === normalized.toLowerCase()
      );
      if (exists) return;
      if (this.objData.tags.length >= 20) {
        this.$warning("Tối đa 20 tag cho mỗi sự kiện");
        return;
      }
      this.objData.tags.push(normalized);
    },
    addTagFromInput() {
      const raw = this.tagInput || "";
      if (!raw.trim()) return;
      raw
        .split(",")
        .map((item) => item.trim())
        .filter(Boolean)
        .forEach((item) => this.pushTag(item));
      this.tagInput = "";
    },
    onTagInputKeyup(event) {
      if (event && event.key === ",") {
        this.addTagFromInput();
      }
    },
    removeTag(index) {
      this.objData.tags.splice(index, 1);
    },
    insertKeywordToContent({ target, keyword }) {
      if (!keyword) return;
      this.withSyncPause(() => {
        if (target === "title") {
          if (!this.objData.title[0].content.toLowerCase().includes(keyword.toLowerCase())) {
            this.objData.title[0].content = `${this.objData.title[0].content} ${keyword}`.trim();
          }
        } else if (target === "description") {
          if (!this.objData.description[0].content.toLowerCase().includes(keyword.toLowerCase())) {
            this.objData.description[0].content = `${this.objData.description[0].content} ${keyword}`.trim();
          }
        }
        this.pushTag(keyword);
      });
    },
    withSyncPause(callback) {
      this.syncPaused = true;
      callback();
      this.$nextTick(() => {
        this.syncPaused = false;
      });
    }
  },
  mounted() {
    this.listCategory();
    this.editById();
    this.listLang();
    this.listCate().then((response) => {
      this.loadings(false);
      this.cate_pro = response.data;
    });
  }
};
</script>