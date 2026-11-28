<template>
  <div>
      <h3 class="page-title">Chỉnh sửa trang nội dung</h3>
      <div class="row">
        <div class="col-md-8 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <div class="form-group">
                <label>Tên trang nội dung</label>
                <vs-input class="w-100" v-model="objData.title[0].content" placeholder="Tên bài viết" />
                <button type="button" class="lang-toggle" :class="{ 'is-on': showLang.title }" @click="toggleLangField('title', 'title')">Đa ngôn ngữ</button>
                <div class="lang-panel" v-if="showLang.title">
                  <div class="form-group" v-for="(item, index) in lang" :key="'title'+index" v-if="index !== 0 && objData.title[index]">
                    <label>{{ item.name }}</label>
                    <vs-input class="w-100" v-model="objData.title[index].content" />
                  </div>
                </div>
                <div v-if="submitted && !objData.title[0].content" class="noti-err">Tên không để trống</div>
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
                <div v-if="submitted && !objData.content[0].content" class="noti-err">Nội dung không để trống</div>
              </div>
              <div class="form-group">
                <label>Mô tả ngắn</label>
                <TinyMce v-model="objData.description[0].content" />
                <button type="button" class="lang-toggle" :class="{ 'is-on': showLang.description }" @click="toggleLangField('description', 'description')">Đa ngôn ngữ</button>
                <div class="lang-panel" v-if="showLang.description">
                  <div class="form-group" v-for="(item, index) in lang" :key="'description'+index" v-if="index !== 0 && objData.description[index]">
                    <label>{{ item.name }}</label>
                    <TinyMce v-model="objData.description[index].content" />
                  </div>
                </div>
                <div v-if="submitted && !objData.description[0].content" class="noti-err">Mô tả không để trống</div>
              </div>
              <div class="form-group">
                <label>Ảnh đại diện</label>

                <!-- <before-after-upload
                v-model="objData.image"
                title="trang-noi-dung"
              /> -->
                <ImageMulti v-model="objData.image" :title="'trang-noi-dung'"/> 
              </div>
              <vs-button color="primary" @click="addPagecontent">Lưu</vs-button>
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
                <label>Danh mục</label>
                <vs-select v-model="objData.type"
                  >
                      <vs-select-item  value="ve-chung-toi" text="Về Chúng Tôi" /> 
                      <vs-select-item  value="ho-tro-khanh-hang" text="Hỗ trợ khách hàng" />   
                    </vs-select>
              </div>
              <!-- <div class="form-group">
                <label>Danh muc</label>
                <vs-select class="selectExample" v-model="objData.category" placeholder="Danh mục">
                  <vs-select-item
                    :value="item.id"
                    :text="item.name"
                    v-for="(item,index) in cate"
                    :key="'f'+index"
                  />
                </vs-select>
                <div v-if="submitted && !$v.objData.category.required" class="noti-err">Chọn tối thiểu 1 ảnh</div>
              </div> -->
              
            </div>
          </div>
        </div>
        
      </div>
    <!-- content-wrapper ends -->
  </div>
</template>


<script>
import { mapActions } from "vuex";
import TinyMce from "../_common/tinymce";
import ImageMulti from "../_common/upload_image_multi";
import langFields from "../../core/mixins/langFields";
const langField = () => [{ lang_code: "vi", content: "" }];
export default {
  name: "product",
  mixins: [langFields],
  data() {
    return {
      submitted: false,
      showLang: { title: false, content: false, description: false },
      lang:[],
      objData: {
        quiz_id: this.$route.params.quiz_id,
        title: langField(),
        content: langField(),
        description: langField(),
        status: "1",
        image: [],
        type:'ve-chung-toi'
      }
    };
  },
  components: {
    TinyMce,ImageMulti
  },
  computed: {},
  watch: {},
  methods: {
    ...mapActions(["savePageContent", "loadings","listLanguage","getInfoPagecontent"]),
    sameLanguage(stored, code) {
      const left = String(stored || "");
      const right = String(code || "");
      return left === right || (left.indexOf("en") === 0 && right.indexOf("en") === 0);
    },
    fieldFrom(rows, name) {
      return this.lang.map(item => {
        const row = rows.find(entry => this.sameLanguage(entry.language, item.code));
        return { lang_code: item.code, content: row && row[name] ? row[name] : "" };
      });
    },
    addPagecontent(){
      this.submitted = true;
      if (!this.objData.title[0].content || !this.objData.content[0].content || !this.objData.description[0].content) {
        return;
      }else{
        this.loadings(true);
        this.savePageContent(this.objData).then(response => {
          this.loadings(false);
          this.$router.push({name:'pageContent'});
          this.$success('Thêm trang nội dung thành công');
        }).catch(error => {
          this.loadings(false);
          this.$error('Thêm danh mục thất bại');
        })
      }
    },
    editById() {
      this.loadings(true);
      this.getInfoPagecontent(this.objData).then(response => {
        this.loadings(false);
        const rows = Array.isArray(response.data) ? response.data : [];
        if (!this.lang.length) {
          this.lang = [{ code: "vi", name: "Tiếng Việt" }];
        }
        const base = rows.find(row => row.language === "vi") || rows[0] || {};
        let image = [];
        try {
          image = base.image ? JSON.parse(base.image) : [];
        } catch (e) {
          image = [];
        }
        this.objData = {
          quiz_id: this.$route.params.quiz_id,
          title: this.fieldFrom(rows, "title"),
          content: this.fieldFrom(rows, "content"),
          description: this.fieldFrom(rows, "description"),
          status: base.status == null ? "1" : String(base.status),
          image: Array.isArray(image) ? image : [],
          type: base.type || "ve-chung-toi"
        };
      }).catch(error => {
        this.loadings(false);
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
    }
  },
  mounted() {
    this.listLanguage().then(response => {
      this.lang = response.data || [];
      this.editById();
    }).catch(() => {
      this.editById();
    });
  }
};
</script>