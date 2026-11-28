<template>
  <div>
      <h3 class="page-title">Quản lý Founder</h3>
      <p class="text-muted mb-3">Đội ngũ trang Giới thiệu lấy từ danh sách này (trạng thái Hiện).</p>
      <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body" >
              <div class="row" v-for="(item, key) in objData" :key="'founder-' + key">
                <div class="col-md-3">
                  <div class="form-group">
                    <image-upload type="avatar" v-model="item.image" :title="'thanh-vien-'"></image-upload>
                  </div>
                </div>
                <div class="col-md-9">
                  <div class="form-group">
                    <label>Tên</label>
                    <label style="float: right;cursor: pointer" title="Xóa founder" v-if="key != 0" @click="removeObjBanner(key)">
                      <vs-icon icon="clear"></vs-icon>
                    </label>
                    <vs-input
                      type="text"
                      v-model="item.name[0].content"
                      size="default"
                      placeholder="Tên Founder"
                      class="w-100"
                    />
                    <button type="button" class="lang-toggle" @click="toggleLang(key, 'name')">Đa ngôn ngữ</button>
                    <div class="dropLanguage" v-if="showLang[key] && showLang[key].name">
                      <div class="form-group" v-for="(lg, index) in lang" :key="'fn-' + key + '-' + index">
                        <label v-if="index != 0">{{ lg.name }}</label>
                        <vs-input v-if="index != 0" v-model="item.name[index].content" class="w-100" />
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label>Chức Vụ</label>
                    <vs-input
                      type="text"
                      v-model="item.position[0].content"
                      size="default"
                      placeholder="Chức vụ"
                      class="w-100"
                    />
                    <button type="button" class="lang-toggle" @click="toggleLang(key, 'position')">Đa ngôn ngữ</button>
                    <div class="dropLanguage" v-if="showLang[key] && showLang[key].position">
                      <div class="form-group" v-for="(lg, index) in lang" :key="'fp-' + key + '-' + index">
                        <label v-if="index != 0">{{ lg.name }}</label>
                        <vs-input v-if="index != 0" v-model="item.position[index].content" class="w-100" />
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label>Trạng thái</label>
                    <vs-select v-model="item.status">
                      <vs-select-item  value="1" text="Hiện" />
                      <vs-select-item  value="0" text="Ẩn" />
                    </vs-select>
                  </div>
                </div>
                <hr style="border: 0.5px solid #04040426; width: 100%;">
              </div>
              <vs-button color="primary" @click="saveFounders">Lưu</vs-button>
              <vs-button color="success" @click="addObjBanner">Thêm Founder</vs-button>
            </div>
          </div>
        </div>
      </div>
  </div>
</template>


<script>
import { mapActions } from "vuex";

const emptyLang = () => [{ lang_code: "vi", content: "" }];
const emptyItem = () => ({
  image: "",
  status: 1,
  name: emptyLang(),
  position: emptyLang(),
});

export default {
  name: "founder",
  data() {
    return {
      objData: [emptyItem()],
      lang: [],
      showLang: {},
    };
  },
  methods: {
    ...mapActions(["saveFounder", "loadings", "listFounder", "listLanguage"]),
    normalizeLang(value) {
      if (Array.isArray(value) && value[0] && value[0].lang_code) return value;
      if (typeof value === "string") return [{ lang_code: "vi", content: value }];
      return emptyLang();
    },
    toggleLang(key, field) {
      if (!this.showLang[key]) {
        this.$set(this.showLang, key, {});
      }
      this.$set(this.showLang[key], field, !this.showLang[key][field]);
      if (!Array.isArray(this.objData[key][field])) {
        this.$set(this.objData[key], field, emptyLang());
      }
      this.lang.forEach((value, index) => {
        if (!this.objData[key][field][index]) {
          this.objData[key][field].push({ lang_code: value.code, content: "" });
        }
      });
    },
    saveFounders() {
      this.loadings(true);
      this.saveFounder({ data: this.objData })
        .then(() => {
          this.loadings(false);
          this.$success("Sửa Founder thành công");
        })
        .catch(() => {
          this.loadings(false);
          this.$error("Sửa Founder thất bại");
        });
    },
    addObjBanner() {
      this.objData.push(emptyItem());
    },
    removeObjBanner(i) {
      this.objData.splice(i, 1);
    },
    listFounders() {
      this.loadings(true);
      this.listFounder()
        .then((response) => {
          this.loadings(false);
          const rows = response.data || [];
          this.objData = rows.length
            ? rows.map((item) => ({
                image: item.image || "",
                status: item.status,
                name: this.normalizeLang(item.name),
                position: this.normalizeLang(item.position),
              }))
            : [emptyItem()];
        })
        .catch(() => {
          this.loadings(false);
        });
    },
    listLang() {
      this.listLanguage().then((response) => {
        this.lang = response.data || [];
      });
    },
  },
  mounted() {
    this.listLang();
    this.listFounders();
  },
};
</script>
