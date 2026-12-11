<template>
  <div>
      <div class="row">
        <div class="col-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title">Sửa danh mục cấp 3</h4>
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
                    <label>Danh mục chính</label>
                    <vs-select class="selectExample" v-model="objData.cate_id" placeholder="Danh mục" @change="findCategoryType()">
                      <vs-select-item value="0" text="Không danh mục" />
                      <vs-select-item :value="item.id" :text="langLabel(item.name)" v-for="(item, index) in cate" :key="'f' + index" />
                    </vs-select>
                </div>
                <div class="form-group">
                  <label>Danh mục cấp 1</label>
                  <vs-select class="selectExample" v-model="objData.type_id" placeholder="Loại" :disabled="!objData.cate_id || type_cate.length == 0" @change="findCategoryTypeTwo()">
                    <vs-select-item :value="item.id" :text="langLabel(item.name)" v-for="(item, index) in type_cate" :key="'v' + index" />
                  </vs-select>
                </div>
                <div class="form-group">
                  <label>Danh mục cấp 2</label>
                  <vs-select class="selectExample" v-model="objData.type_two_id" placeholder="Cấp 2" :disabled="!objData.type_id || type_two.length == 0">
                    <vs-select-item :value="item.id" :text="langLabel(item.name)" v-for="(item, index) in type_two" :key="'t' + index" />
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
                  <label>Trạng thái</label>
                  <vs-select v-model="objData.status">
                      <vs-select-item value="1" text="Hiện" />
                      <vs-select-item value="0" text="Ẩn" />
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
      showLang:{ title:false, content:false },
      objData: {
        id:this.$route.params.id,
        name: [{ lang_code:'vi', content:'' }],
        cate_id:0,
        content: [{ lang_code: "vi", content: "" }],
        avatar: "",
        type_id:0,
        type_two_id:0,
        status: 1,
      },
      lang:[],
      errors:[],
      cate:[],
      type_cate:[],
      type_two:[]
    };
  },
  components: { TinyMce },
  methods: {
    ...mapActions(["getInfoTypeThree","saveTypeThree","listLanguage", "loadings",'listCate','findTypeCate','findTypeCateTwo']),
    showSettingLangExist(){
        this.showLang.title = !this.showLang.title
        this.lang.forEach((value, index) => {
            if(!this.objData.name[index] && value.code != this.objData.name[0].lang_code){
                this.objData.name.push({ lang_code: value.code, content: '' })
            }
        });
    },
    saveEdit() {
      this.errors = [];
      if(this.objData.name[0].content == '') this.errors.push('Tên danh mục không được để trống');
      if(this.objData.cate_id == 0) this.errors.push('Danh mục chính không được để trống');
      if(this.objData.type_id == 0) this.errors.push('Danh mục cấp 1 không được để trống');
      if(this.objData.type_two_id == 0) this.errors.push('Danh mục cấp 2 không được để trống');
      if (this.errors.length > 0) {
        this.errors.forEach((value) => { this.$error(value) })
        return;
      }
      this.loadings(true);
      this.saveTypeThree(this.objData)
      .then(() => {
          this.loadings(false);
          this.$success("Sửa danh mục thành công");
          this.$router.push({ name: "list_type_three" });
        })
        .catch(() => { this.loadings(false); });
    },
    listLang(){
      this.listLanguage().then(response => {
        this.lang  = response.data
        this.ensureLangRows('name');
      })
    },
    loadParents(){
      if(this.objData.cate_id){
        this.findTypeCate(this.objData.cate_id).then((response) => {
          this.type_cate = response.data || [];
        });
      }
      if(this.objData.type_id){
        this.findTypeCateTwo(this.objData.type_id).then((response) => {
          this.type_two = response.data || [];
        });
      }
    },
    getInfoCates(){
      this.loadings(true);
      this.getInfoTypeThree(this.objData).then(response => {
        this.loadings(false);
        this.objData = response.data;
        this.objData.name = JSON.parse(response.data.name);
        this.objData.content = this.parseLangContent(response.data.content);
        this.ensureLangRows('name');
        this.ensureLangRows('content');
        this.loadParents();
      });
    },
    findCategoryType() {
      this.objData.type_id = 0;
      this.objData.type_two_id = 0;
      this.type_two = [];
      this.findTypeCate(this.objData.cate_id).then((response) => {
        this.type_cate = response.data;
      });
    },
    findCategoryTypeTwo() {
      this.objData.type_two_id = 0;
      this.findTypeCateTwo(this.objData.type_id).then((response) => {
        this.type_two = response.data;
      });
    }
  },
  mounted() {
    this.listLang();
    this.listCate().then((response) => {
      this.cate = response.data;
    });
    this.getInfoCates();
  }
};
</script>
