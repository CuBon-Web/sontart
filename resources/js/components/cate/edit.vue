<template>
  <div>
      <div class="row">
        <div class="col-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <div class="row">
                <div class="col-md-3"><h4 class="card-title">Sửa danh mục sản phẩm</h4></div>
                <div class="col-md-6"></div>
                <div class="col-md-3">
                  </div>
              </div>
              
              
              <!-- <p class="card-description">Basic form elements</p> -->
              <form class="forms-sample">
                <div class="form-group">
                  <label>Tên</label>
                  <vs-input class="w-100" v-model="objData.name[0].content" :disabled="nameLocked" />
                  <p v-if="nameLocked" class="text-muted mb-0">Tên danh mục Tranh sơn mài đã được khóa để giữ nguyên đường dẫn trên website.</p>
                  <button type="button" class="lang-toggle" :class="{ 'is-on': showLang.title }" @click="showSettingLangExist('name')">Đa ngôn ngữ</button>
                  <div class="lang-panel" v-if="showLang.title">
                    <div class="form-group" v-for="(item, index) in lang" :key="'name'+index" v-if="index !== 0 && objData.name[index]">
                      <label>{{ item.name }}</label>
                      <vs-input class="w-100" v-model="objData.name[index].content" :disabled="nameLocked" />
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label>Icon</label>
                  <image-upload
                    v-model="objData.avatar"
                    type="avatar"
                    :title="'danh-muc'"
                  ></image-upload>
                </div>
                <div class="form-group">
                  <label>Ảnh đại diện</label>
                  <ImageMulti v-model="objData.imagehome" :title="'trang-chu'" />
                </div>
                <div class="form-group">
                <label>Nội dung</label>
                 <TinyMce v-model="objData.content[0].content" />
                 <button type="button" class="lang-toggle" :class="{ 'is-on': showLang.content }" @click="toggleLangField('content', 'content')">Đa ngôn ngữ</button>
                 <div class="lang-panel" v-if="showLang.content">
                   <div class="form-group" v-for="(item, index) in lang" :key="'content'+index" v-if="index !== 0 && objData.content[index]">
                     <label>{{ item.name }}</label>
                     <TinyMce v-model="objData.content[index].content" />
                   </div>
                 </div>
                </div>
                <div class="form-group">
                  <label for="exampleInputName1">Trạng thái</label>
                  <vs-select v-model="objData.status"
                  >
                      <vs-select-item  value="1" text="Hiện" />
                      <vs-select-item  value="0" text="Ẩn" />
                    </vs-select>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <div class="row fixxed">
        <div class="col-12">
          <div class="saveButton">
            <vs-button color="primary" @click="saveEdit()">Cập nhật</vs-button>
          </div>
        </div>
      </div>
    <!-- content-wrapper ends -->
  </div>
</template>

<script>
import { mapActions } from "vuex";
import langFields from "../../core/mixins/langFields";
import TinyMce from "../_common/tinymce";
import ImageMulti from "../_common/upload_image_multi";
export default {
  mixins: [langFields],
  data() {
    return {
      showLang:{
        title:false,
        content:false
      },
      objData: {
        id:this.$route.params.id,
        name: [
          {
            lang_code:'vi',
            content:''
          }
        ],
        content: [{ lang_code: "vi", content: "" }],
        avatar: "",
        imagehome: [],
        status: "",
      },
      lang:[],
      img: "",
      errors:[]
    };
  },
  components: {
    TinyMce,
    ImageMulti,
  },
  computed: {
    nameLocked() {
      return this.objData.slug === "tranh-son-mai";
    },
  },
  methods: {
    ...mapActions(["getInfoCate","saveCategory","listLanguage", "loadings"]),
    nameImage(event) {
      this.objData.avatar = event;
    },
    parseImageForUpload(image) {
      if (!image) {
        return [];
      }
      if (Array.isArray(image)) {
        return image.filter(url => typeof url === "string" && url.trim() !== "");
      }
      try {
        const parsed = JSON.parse(image);
        return Array.isArray(parsed)
          ? parsed.filter(url => typeof url === "string" && url.trim() !== "")
          : (typeof image === "string" && image ? [image] : []);
      } catch (e) {
        return typeof image === "string" && image ? [image] : [];
      }
    },
    showSettingLangExist(value){
        this.showLang.title = !this.showLang.title
          this.lang.forEach((value, index) => {
              if(!this.objData.name[index] && value.code != this.objData.name[0].lang_code){
                  var oj = {};
                  oj.lang_code = value.code;
                  oj.content = ''
                  this.objData.name.push(oj)
              }
          });
    },
    saveEdit() {
      this.errors = [];
      if(this.objData.name[0].content == '') this.errors.push('Tên danh mục không được để trống');
      if (this.errors.length > 0) {
        this.errors.forEach((value, key) => {
          this.$error(value)
        })
        return;
      } else {
        this.loadings(true);
        this.saveCategory(this.objData)
        .then(response => {
            this.loadings(false);
            this.$router.push({ name: "list_category" });
            this.$success("Sửa danh mục thành công");
            this.$route.push({ name: "list_category" });
          })
          .catch(error => {
            this.loadings(false);
            // this.$error('Sửa danh mục thất bại');
          });
      }
    },
    listLang(){
      this.listLanguage().then(response => {
        this.loadings(false);
        this.lang  = response.data
        this.ensureLangRows('name');
      }).catch(error => {

      })
    },
    getInfoCates(){
      this.loadings(true);
      this.getInfoCate(this.objData).then(response => {
        this.loadings(false);
        if(response.data == null){
          this.objData ={
            id:this.$route.params.id,
            name: "",
            path: "",
            avatar: "",
            status: "",
          }
        }else{
          this.objData = response.data;
          this.objData.name = JSON.parse(response.data.name);
          this.objData.content = this.parseLangContent(response.data.content);
          this.ensureLangRows('name');
          this.ensureLangRows('content');
          this.objData.imagehome = this.parseImageForUpload(response.data.imagehome);
        }
      }).catch(error => {
        console.log(12);
      });
    },
    changeLanguage(data){
      this.getInfoCates();
    }
  },
  mounted() {
    this.loadings(true);
    this.getInfoCates();
    this.listLang();
  }
};
</script>

<style>
</style>