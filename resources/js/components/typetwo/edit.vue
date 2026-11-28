<template>
  <div>
      <div class="row">
        <div class="col-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <div class="row">
                <div class="col-md-3"><h4 class="card-title">Sửa danh mục cấp 2</h4></div>
                <div class="col-md-6"></div>
                <div class="col-md-3">
                  </div>
              </div>
              
              
              <!-- <p class="card-description">Basic form elements</p> -->
              <form class="forms-sample">
                <div class="form-group">
                  <label>Tên</label>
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
                    <label>Danh mục sản phẩm</label>
                    <vs-select
                      class="selectExample"
                      v-model="objData.cate_id"
                      placeholder="Danh mục"
                      @change="findCategoryType()"
                    >
                    <vs-select-item
                        value="0"
                        text="Không danh mục"
                      />
                      <vs-select-item
                        :value="item.id"
                        :text="langLabel(item.name)"
                        v-for="(item, index) in cate"
                        :key="'f' + index"
                      />
                    </vs-select>
                </div>
                <div class="form-group">
                  <label>Danh mục cấp 1</label>
                  <vs-select
                    class="selectExample"
                    v-model="objData.type_id"
                    placeholder="Loại"
                    :disabled="objData.cate_id == '' || type_cate.length == 0"
                  >
                    <vs-select-item
                      :value="item.id"
                      :text="langLabel(item.name)"
                      v-for="(item, index) in type_cate"
                      :key="'v' + index"
                    />
                  </vs-select>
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
import TinyMce from "../_common/tinymce";
import langFields from "../../core/mixins/langFields";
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
        cate_id:0,
        content: [{ lang_code: "vi", content: "" }],
        avatar: "",
        type_id:0,
        status: 1,
      },
      lang:[],
      img: "",
      errors:[],
      cate:[],
      type_cate:[]
    };
  },
  components: {
    TinyMce,
  },
  methods: {
    ...mapActions(["getInfoTypeTwo","saveTypeTwo","listLanguage", "loadings",'listCate','findTypeCate']),
    nameImage(event) {
      this.objData.avatar = event;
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
      if(this.objData.cate_id == 0) this.errors.push('Danh mục cha không được để trống');
      if(this.objData.type_id == 0) this.errors.push('Thương hiệu không được để trống');
      if (this.errors.length > 0) {
        this.errors.forEach((value, key) => {
          this.$error(value)
        })
        return;
      } else {
        this.loadings(true);
        this.saveTypeTwo(this.objData)
        .then(response => {
            this.loadings(false);
            this.$router.push({ name: "list_type_two" });
            this.$success("Sửa danh mục thành công");
            this.$route.push({ name: "list_type_two" });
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
      this.getInfoTypeTwo(this.objData).then(response => {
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
        }
      }).catch(error => {
        console.log(12);
      });
    },
    findCategoryType() {
      this.findTypeCate(this.objData.cate_id).then((response) => {
        this.type_cate = response.data;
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
    this.listCate().then((response) => {
      this.loadings(false);
      this.cate = response.data;
    });
  }
};
</script>

<style>
</style>