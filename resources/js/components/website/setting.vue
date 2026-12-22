<template>
  <div>
      <h3 class="page-title">Cài đặt chung</h3>
      <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body" >
                <div class="form-group">
                  <label>Tên doanh nghiệp</label>
                  <vs-input type="text" size="default" class="w-100" v-model="objData.company[0].content" />
                  <button type="button" class="lang-toggle" :class="{ 'is-on': showLang.company }" @click="toggleLang('company')">Đa ngôn ngữ</button>
                  <div class="lang-panel" v-if="showLang.company">
                    <div v-for="(lg, index) in lang" :key="'company' + index" v-if="index !== 0" class="form-group">
                      <label>{{ lg.name }}</label>
                      <vs-input type="text" size="default" class="w-100" v-model="objData.company[index].content" />
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label>Tên website</label>
                  <vs-input type="text" size="default" class="w-100" v-model="objData.webname[0].content" />
                  <button type="button" class="lang-toggle" :class="{ 'is-on': showLang.webname }" @click="toggleLang('webname')">Đa ngôn ngữ</button>
                  <div class="lang-panel" v-if="showLang.webname">
                    <div v-for="(lg, index) in lang" :key="'webname' + index" v-if="index !== 0" class="form-group">
                      <label>{{ lg.name }}</label>
                      <vs-input type="text" size="default" class="w-100" v-model="objData.webname[index].content" />
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label>Văn phòng đại diện</label>
                  <vs-input type="text" size="default" class="w-100" v-model="objData.address1[0].content" />
                  <button type="button" class="lang-toggle" :class="{ 'is-on': showLang.address1 }" @click="toggleLang('address1')">Đa ngôn ngữ</button>
                  <div class="lang-panel" v-if="showLang.address1">
                    <div v-for="(lg, index) in lang" :key="'address1' + index" v-if="index !== 0" class="form-group">
                      <label>{{ lg.name }}</label>
                      <vs-input type="text" size="default" class="w-100" v-model="objData.address1[index].content" />
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label>Địa chỉ</label>
                  <vs-input type="text" size="default" class="w-100" v-model="objData.address2[0].content" />
                  <button type="button" class="lang-toggle" :class="{ 'is-on': showLang.address2 }" @click="toggleLang('address2')">Đa ngôn ngữ</button>
                  <div class="lang-panel" v-if="showLang.address2">
                    <div v-for="(lg, index) in lang" :key="'address2' + index" v-if="index !== 0" class="form-group">
                      <label>{{ lg.name }}</label>
                      <vs-input type="text" size="default" class="w-100" v-model="objData.address2[index].content" />
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label>Số điện thoại 1</label>
                  <vs-input
                    type="text"
                    size="default"
                    class="w-100"
                    v-model="objData.phone1"
                  />
                </div>
                <div class="form-group">
                  <label>Số điện thoại 2</label>
                  <vs-input
                    type="text"
                    size="default"
                    class="w-100"
                    v-model="objData.phone2"
                  />
                </div>
                <div class="form-group">
                  <label>Link video giới thiệu</label>
                  <vs-input
                    type="text"
                    size="default"
                    class="w-100"
                    v-model="objData.fax"
                  />
                </div>
                <div class="form-group">
                  <label>Email</label>
                  <vs-input
                    type="text"
                    size="default"
                    class="w-100"
                    v-model="objData.email"
                  />
                </div>
                <div class="form-group">
                  <label>Facebook</label>
                  <vs-input
                    type="text"
                    size="default"
                    class="w-100"
                    v-model="objData.facebook"
                  />
                </div>
                <div class="form-group">
                  <label>Tiktok</label>
                  <vs-input
                    type="text"
                    size="default"
                    class="w-100"
                    v-model="objData.google"
                  />
                </div>
                <div class="form-group">
                  <label>Instagram</label>
                  <vs-input
                    type="text"
                    size="default"
                    class="w-100"
                    v-model="objData.fbPixel"
                  />
                </div>
                <div class="form-group">
                  <label>Code Google analytics</label>
                  <vs-input
                    type="text"
                    size="default"
                    class="w-100"
                    v-model="objData.GA"
                  />
                </div>
                <div class="form-group">
                  <label>Iframe GG map</label>
                  <vs-input
                    type="text"
                    size="default"
                    class="w-100"
                    v-model="objData.iframe_map"
                  />
                </div>
                <div class="form-group">
                  <label>Link Tải Profile</label>
                  <vs-input
                    type="text"
                    size="default"
                    class="w-100"
                    v-model="objData.linkpopup"
                  />
                </div>
                <div class="form-group">
                  <label>Chế độ tag sản phẩm</label>
                  <vs-select v-model="objData.use_global_tags">
                    <vs-select-item :value="1" text="Global (dùng chung toàn bộ)" />
                    <vs-select-item :value="0" text="Theo danh mục sản phẩm" />
                  </vs-select>
                </div>
                <div class="form-group">
                  <label>Favicon</label>
                  <image-upload type="avatar" v-model="objData.favicon" :title="'favicon'"></image-upload>
                </div>
                <div class="form-group">
                  <label>Logo</label>
                  <image-upload type="avatar" v-model="objData.logo" :title="'logo'"></image-upload>
                </div>
                <div class="form-group">
                  <label>Logo white</label>
                  <image-upload type="avatar" v-model="objData.logo_footer" :title="'logo'"></image-upload>
                </div>
                <div class="form-group">
                  <label>Ảnh bìa dữ liệu nghệ thuật</label>
                  <image-upload type="avatar" v-model="objData.art_hero" :title="'art-hero'"></image-upload>
                </div>
                <div class="form-group">
                  <label>Tỷ giá USD (1 USD = bao nhiêu VND)</label>
                  <vs-input type="number" size="default" class="w-100" v-model="objData.usd_rate" />
                  <p class="card-description">Giá sản phẩm, phí ship và học phí vẫn nhập bằng VND. Tiếng Anh trên website quy đổi theo tỷ giá này. PayOS vẫn thu VND.</p>
                </div>
                <div class="form-group">
                  <label>Ảnh dữ liệu nghệ thuật trên trang chủ</label>
                  <image-upload type="avatar" v-model="objData.art_data_image" :title="'art-data-home'"></image-upload>
                </div>
                <!-- <div class="form-group">
                  <label>Bảng giá</label>
                  <tiny-mce v-model="objData.footer_content"></tiny-mce>
                </div> -->
              <vs-button color="primary" @click="saveSetting">Lưu</vs-button>
            </div>
          </div>
        </div>
      </div>
    <!-- content-wrapper ends -->
  </div>
</template>


<script>
import { mapActions } from "vuex";
import { required } from "vuelidate/lib/validators";
import TinyMce from "../_common/tinymce";
export default {
  name: "setting",
  data() {
    return {
      lang: [],
      showLang: { company: false, webname: false, address1: false, address2: false },
      objData:
        {
            webname : [{ lang_code: "vi", content: "" }],
            company : [{ lang_code: "vi", content: "" }],
            address1: [{ lang_code: "vi", content: "" }],
            address2 : [{ lang_code: "vi", content: "" }],
            phone1 : "",
            phone2 : "",
            fax : "",
            email : "",
            facebook : "",
            google : "",
            GA : "",
            fbPixel : "",
            iframe_map : "",
            favicon : "",
            logo : "",
            logo_mobi : "",
            logo_footer: "",
            footer_content:"",
            popupimage:"",
            statusPopup:0,
            linkpopup:"",
            statusImgHeader:0,
            imgHeader:"",
            linkImgHeader:"",
            use_global_tags: 1,
            art_hero: "",
            art_data_image: "",
            usd_rate: 25000
        }
    };
  },
  components: {
    TinyMce
  },
  computed: {},
  watch: {},
  methods: {
    ...mapActions(["postSetting", "loadings","getSetting", "listLanguage"]),
    parseLang(raw) {
      if (Array.isArray(raw) && raw.length) {
        return raw;
      }
      if (typeof raw === "string" && raw) {
        try {
          const parsed = JSON.parse(raw);
          if (Array.isArray(parsed) && parsed.length) {
            return parsed;
          }
        } catch (e) {}
        return [{ lang_code: "vi", content: raw }];
      }
      return [{ lang_code: "vi", content: "" }];
    },
    toggleLang(field) {
      this.$set(this.showLang, field, !this.showLang[field]);
      this.lang.forEach((item, index) => {
        if (!this.objData[field][index]) {
          this.objData[field].push({ lang_code: item.code, content: "" });
        }
      });
    },
    saveSetting(){
      this.loadings(true);
      this.postSetting(this.objData).then(response => {
        this.loadings(false);
        this.$success('Cài đặt thành công');
      }).catch(error => {
        this.loadings(false);
        this.$error('Cài đặt thất bại');
      })
    },
    listSettings(){
      this.loadings(true);
      this.getSetting().then(response => {
        this.loadings(false);
        const data = response.data || {};
        this.objData = {
          ...this.objData,
          ...data,
          company: this.parseLang(data.company),
          webname: this.parseLang(data.webname),
          address1: this.parseLang(data.address1),
          address2: this.parseLang(data.address2),
          use_global_tags: data.use_global_tags !== undefined
            ? Number(data.use_global_tags)
            : 1
        };
      }).catch(error => {
        this.loadings(false);;
      })
    }
  },
  mounted() {
    this.listLanguage().then((res) => { this.lang = res.data || []; });
    this.listSettings();
  }
};
</script>