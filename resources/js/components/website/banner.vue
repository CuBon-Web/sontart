<template>
  <div>
      <h3 class="page-title">Quản lý banner</h3>
      <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <div
                class="row banner-item-row"
                v-for="(item, key) in objData"
                :key="'banner-' + key"
              >
                <div class="col-md-12 mb-3 d-flex align-items-center justify-content-between">
                  <strong>Banner #{{ key + 1 }}</strong>
                  <label
                    v-if="key != 0"
                    style="cursor: pointer; margin: 0"
                    title="Xóa banner"
                    @click="removeObjBanner(key)"
                  >
                    <vs-icon icon="clear"></vs-icon>
                  </label>
                </div>

                <div class="col-md-12">
                  <div class="form-group">
                    <label>Loại banner</label>
                    <vs-select v-model="item.type" class="w-100" @input="onTypeChange(item)">
                      <vs-select-item value="image" text="Ảnh" />
                      <vs-select-item value="youtube" text="Video YouTube" />
                    </vs-select>
                  </div>
                </div>

                <div class="col-md-3" v-if="item.type === 'image'">
                  <div class="form-group">
                    <label>Ảnh banner</label>
                    <image-upload
                      type="avatar"
                      v-model="item.image"
                      :title="'banner-trang-chu'"
                    ></image-upload>
                  </div>
                </div>

                <div class="col-md-3" v-else>
                  <div class="form-group">
                    <label>Ảnh nền (tùy chọn)</label>
                    <p class="text-muted small mb-2">
                      Dùng khi video chưa tải hoặc làm ảnh bìa trên mobile.
                    </p>
                    <image-upload
                      type="avatar"
                      v-model="item.image"
                      :title="'banner-youtube-poster'"
                    ></image-upload>
                  </div>
                </div>

                <div :class="item.type === 'youtube' ? 'col-md-9' : 'col-md-9'">
                  <div class="form-group" v-if="item.type === 'youtube'">
                    <label>Link / ID video YouTube <span class="text-danger">*</span></label>
                    <vs-input
                      type="text"
                      v-model="item.video_url"
                      size="default"
                      placeholder="https://www.youtube.com/watch?v=... hoặc mã video 11 ký tự"
                      class="w-100"
                    />
                    <small class="text-muted" v-if="youtubePreviewId(item)">
                      Xem trước:
                      <a
                        :href="'https://www.youtube.com/watch?v=' + youtubePreviewId(item)"
                        target="_blank"
                        rel="noopener"
                      >
                        youtube.com/watch?v={{ youtubePreviewId(item) }}
                      </a>
                    </small>
                  </div>

                  <div class="form-group">
                    <label>Tiêu đề (Bỏ trống nếu là banner nhỏ)</label>
                    <vs-input
                      type="text"
                      v-model="item.title[0].content"
                      size="default"
                      placeholder="Tiêu đề banner"
                      class="w-100"
                    />
                    <button type="button" class="lang-toggle" :class="{ 'is-on': item.open.title }" @click="toggleLang(item, 'title')">Đa ngôn ngữ</button>
                    <div class="lang-panel" v-if="item.open.title">
                      <div v-for="(lg, index) in lang" :key="'bt' + key + index" v-if="index !== 0" class="form-group">
                        <label>{{ lg.name }}</label>
                        <vs-input type="text" v-model="item.title[index].content" class="w-100" />
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label>Mô tả</label>
                    <TinyMce v-model="item.description[0].content" placeholder="Mô tả banner" class="w-100" />
                    <button type="button" class="lang-toggle" :class="{ 'is-on': item.open.description }" @click="toggleLang(item, 'description')">Đa ngôn ngữ</button>
                    <div class="lang-panel" v-if="item.open.description">
                      <div v-for="(lg, index) in lang" :key="'bd' + key + index" v-if="index !== 0" class="form-group">
                        <label>{{ lg.name }}</label>
                        <TinyMce v-model="item.description[index].content" class="w-100" />
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label>Link nút CTA</label>
                    <vs-input
                      type="text"
                      v-model="item.link"
                      size="default"
                      placeholder="Link banner"
                      class="w-100"
                    />
                  </div>
                  <div class="form-group">
                    <label>Trạng thái</label>
                    <vs-select v-model="item.status">
                      <vs-select-item value="1" text="Hiện" />
                      <vs-select-item value="0" text="Ẩn" />
                      <vs-select-item value="2" text="Banner nhỏ" />
                    </vs-select>
                  </div>
                </div>

                <hr style="border: 0.5px solid #04040426; width: 100%; margin: 24px 0" />
              </div>
              <vs-button color="primary" @click="saveBanners">Lưu</vs-button>
              <vs-button color="success" @click="addObjBanner">Thêm banner</vs-button>
            </div>
          </div>
        </div>
      </div>
  </div>
</template>


<script>
import { mapActions } from "vuex";
import TinyMce from "../_common/tinymce";
const emptyLang = () => [{ lang_code: "vi", content: "" }];
const defaultBanner = () => ({
  image: "",
  type: "image",
  video_url: "",
  status: 1,
  link: "",
  title: emptyLang(),
  description: emptyLang(),
  open: { title: false, description: false },
});

export default {
  name: "banner",
  data() {
    return {
      lang: [],
      objData: [defaultBanner()],
    };
  },
  components: {
    TinyMce,
  },
  methods: {
    ...mapActions(["saveBanner", "loadings", "listBanner", "listLanguage"]),
    parseLang(raw) {
      if (Array.isArray(raw) && raw.length) return raw;
      if (typeof raw === "string" && raw) {
        try {
          const parsed = JSON.parse(raw);
          if (Array.isArray(parsed) && parsed.length) return parsed;
        } catch (e) {}
        return [{ lang_code: "vi", content: raw }];
      }
      return emptyLang();
    },
    align(raw) {
      const rows = this.parseLang(raw);
      const family = (code) => (String(code || "").indexOf("en") === 0 ? "en" : code || "vi");
      const languages = this.lang.length ? this.lang : [{ code: "vi" }];
      return languages.map((lg) => {
        const found = rows.find((row) => family(row.lang_code) === family(lg.code));
        return { lang_code: lg.code, content: found ? found.content || "" : "" };
      });
    },
    toggleLang(item, field) {
      this.$set(item.open, field, !item.open[field]);
      this.lang.forEach((lg, index) => {
        if (!item[field][index]) item[field].push({ lang_code: lg.code, content: "" });
      });
    },
    normalizeBanner(item) {
      return {
        ...defaultBanner(),
        ...item,
        type: item.type === "youtube" ? "youtube" : "image",
        video_url: item.video_url || "",
        title: this.align(item.title),
        description: this.align(item.description),
        open: { title: false, description: false },
        status: String(
          item.status !== undefined && item.status !== null ? item.status : 1
        ),
      };
    },
    youtubePreviewId(item) {
      const url = (item.video_url || "").trim();
      if (!url) return "";
      if (/^[a-zA-Z0-9_-]{11}$/.test(url)) return url;
      const match = url.match(
        /(?:youtube\.com\/(?:[^/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?/\s]{11})/
      );
      return match ? match[1] : "";
    },
    onTypeChange(item) {
      if (item.type === "image") {
        item.video_url = "";
      }
    },
    validateBanners() {
      for (let i = 0; i < this.objData.length; i++) {
        const item = this.objData[i];
        if (item.type === "youtube") {
          if (!this.youtubePreviewId(item)) {
            this.$error(`Banner #${i + 1}: Vui lòng nhập link YouTube hợp lệ.`);
            return false;
          }
        } else if (!item.image) {
          this.$error(`Banner #${i + 1}: Vui lòng tải ảnh banner.`);
          return false;
        }
      }
      return true;
    },
    saveBanners() {
      if (!this.validateBanners()) return;

      this.loadings(true);
      const data = this.objData.map((item) => ({
        image: item.image,
        type: item.type,
        video_url: item.video_url,
        status: item.status,
        link: item.link,
        title: item.title,
        description: item.description,
      }));
      this.saveBanner({ data })
        .then(() => {
          this.loadings(false);
          this.$success("Sửa banner thành công");
          this.listBanners();
        })
        .catch(() => {
          this.loadings(false);
          this.$error("Sửa banner thất bại");
        });
    },
    addObjBanner() {
      this.objData.push(defaultBanner());
    },
    removeObjBanner(i) {
      this.objData.splice(i, 1);
    },
    listBanners() {
      this.loadings(true);
      this.listBanner()
        .then((response) => {
          this.loadings(false);
          const rows = response.data || [];
          this.objData = rows.length
            ? rows.map((row) => this.normalizeBanner(row))
            : [defaultBanner()];
        })
        .catch(() => {
          this.loadings(false);
        });
    },
  },
  mounted() {
    this.listLanguage()
      .then((res) => { this.lang = res.data || []; })
      .catch(() => {})
      .then(() => this.listBanners());
  },
};
</script>

<style scoped>
.banner-item-row {
  margin-bottom: 8px;
}
</style>
