<template>
  <div>
      <div class="row">
        <div class="col-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <div class="row">
                <div class="col-md-12">
                  <h4 class="card-title">Sửa loại danh mục</h4>
                </div>
              </div>

              <!-- <p class="card-description">Basic form elements</p> -->
              <form class="forms-sample">
                <div class="form-group">
                  <label>Tên loại sản phẩm</label>
                  <vs-input class="w-100" v-model="objData.name[0].content" />
                  <button type="button" class="lang-toggle" :class="{ 'is-on': showLang.title }" @click="showSettingLangExist('name')">Đa ngôn ngữ</button>
                  <div class="lang-panel" v-if="showLang.title">
                    <div class="form-group" v-for="(item, index) in lang" :key="'name'+index" v-if="index !== 0 && objData.name[index]">
                      <label>{{ item.name }}</label>
                      <vs-input class="w-100" v-model="objData.name[index].content" />
                    </div>
                  </div>
                </div>
                <div class="form-group">
                <label for="exampleInputName1">Danh mục cha</label>
                  <vs-select class="selectExample" v-model="objData.cate_id" placeholder="Danh mục">
                  <vs-select-item
                    :value="0"
                    text="Danh mục cha"
                  />
                  <vs-select-item
                    :value="item.id"
                    :text="langLabel(item.name)"
                    v-for="(item,index) in categoryList"
                    :key="'f'+index"
                  />
                </vs-select>
                </div>
                <div class="form-group">
                  <label>Ảnh đại diện</label>
                  <image-upload
                    v-model="objData.avatar"
                    type="avatar"
                    :title="'danh-muc'"
                  ></image-upload>
                </div>
                <div class="form-group">
                  <label for="exampleInputName1">Nội dung</label>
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
                <vs-button
                  color="success"
                  type="gradient"
                  class="mr-left-45"
                  @click="saveEdit()"
                >Lưu lại</vs-button>
              </form>
            </div>
          </div>
        </div>
      </div>
    <!-- content-wrapper ends -->
  </div>
</template>

<script>
import { mapActions } from "vuex";
import langFields from "../../core/mixins/langFields";
import { required } from "vuelidate/lib/validators";
import TinyMce from "../_common/tinymce";
export default {
  mixins: [langFields],
  data() {
    return {
      showLang: { title: false, content: false },
      objData: {
        language: this.$route.params.language,
        id:this.$route.params.id,
        name: [
          {
            lang_code:'vi',
            content:''
          }
        ],
        content: [{ lang_code: "vi", content: "" }],
        avatar: "",
        status: "",
        cate_id:"",
      },
      categoryList:[],
      lang: [],
      img: "",
      submitted: false
    };
  },
  components: {
    TinyMce,
  },
  validations: {
    objData: {
      name: { required },
      cate_id: { required }
    }
  },
  methods: {
    ...mapActions([
      "getInfoTypeCate",
      "saveTypeCate",
      "listLanguage",
      "loadings","listCate"
    ]),
    nameImage(event) {
      this.objData.avatar = event;
    },
    showSettingLangExist() {
      this.showLang.title = !this.showLang.title;
      this.ensureLangRows('name');
    },
    listCategory() {
      this.loadings(true);
      this.listCate()
      .then(response => {
          this.loadings(false);
          this.categoryList = response.data;
        });
    },
    saveEdit() {
      this.errors = [];
      if(this.objData.name[0].content == '') this.errors.push('Tên loại không được để trống');
      if(this.objData.cate_id == '') this.errors.push('Danh mục cha không được để trống');
      if (this.errors.length > 0) {
        this.errors.forEach((value, key) => {
          this.$error(value)
        })
        return;
      } else {
        this.loadings(true);
        this.saveTypeCate(this.objData)
          .then(response => {
            this.$router.push({ name: "list_type_cate" });
            this.$success("Thêm loại sản phẩm thành công");
            this.$router.push({ name: "list_type_cate" });
          })
          .catch(error => {
            this.loadings(false);
            this.$error("Sửa danh mục thất bại");
          });
      }
    },
    listLang() {
      this.listLanguage()
        .then(response => {
          this.loadings(false);
          this.lang = response.data;
          this.ensureLangRows('name');
        })
        .catch(error => {});
    },
    getInfoCates() {
      this.loadings(true);
      this.getInfoTypeCate(this.objData)
        .then(response => {
          this.loadings(false);
          if (response.data == null) {
            this.objData = {
              id: this.$route.params.id,
              name: "",
              path: "",
              avatar: "",
              status: ""
            };
          } else {
            this.objData = response.data;
             this.objData.name = JSON.parse(response.data.name);
             this.objData.content = this.parseLangContent(response.data.content);
             this.ensureLangRows('name');
             this.ensureLangRows('content');
          }
        })
        .catch(error => {
          console.log(12);
        });
    },
    changeLanguage(data) {
      this.getInfoCates();
    }
  },
  mounted() {
    this.loadings(true);
    this.getInfoCates();
    this.listLang();
    this.listCategory();
  }
};
</script>

<style>
</style>