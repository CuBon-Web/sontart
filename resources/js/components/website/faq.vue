<template>
  <div>
    <h3 class="page-title">Quản lý FAQ (Câu hỏi thường gặp)</h3>
    <p class="text-muted mb-3">Hiển thị tại trang chủ và trang FAQ. Kéo thả thứ tự bằng số "Thứ tự".</p>
    <div class="row">
      <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <div
              v-for="(item, key) in objData"
              :key="'faq-' + key"
              class="faq-admin-item"
            >
              <div class="faq-admin-item__head">
                <strong>Câu hỏi #{{ key + 1 }}</strong>
                <label
                  v-if="objData.length > 1"
                  class="faq-admin-item__remove"
                  title="Xóa"
                  @click="removeItem(key)"
                >
                  <vs-icon icon="clear"></vs-icon>
                </label>
              </div>

              <div class="form-group">
                <label>Câu hỏi <span class="text-danger">*</span></label>
                <vs-input class="w-100" v-model="item.question[0].content" placeholder="VD: Xăm hình có đau không?" />
                <button type="button" class="lang-toggle" :class="{ 'is-on': item.open.question }" @click="toggleLang(item, 'question')">Đa ngôn ngữ</button>
                <div class="lang-panel" v-if="item.open.question">
                  <div v-for="(lg, index) in lang" :key="'q' + key + index" v-if="index !== 0" class="form-group">
                    <label>{{ lg.name }}</label>
                    <vs-input class="w-100" v-model="item.question[index].content" />
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label>Câu trả lời</label>
                <vs-textarea v-model="item.answer[0].content" rows="4" placeholder="Nội dung trả lời..." />
                <button type="button" class="lang-toggle" :class="{ 'is-on': item.open.answer }" @click="toggleLang(item, 'answer')">Đa ngôn ngữ</button>
                <div class="lang-panel" v-if="item.open.answer">
                  <div v-for="(lg, index) in lang" :key="'a' + key + index" v-if="index !== 0" class="form-group">
                    <label>{{ lg.name }}</label>
                    <vs-textarea v-model="item.answer[index].content" rows="4" />
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Thứ tự</label>
                    <vs-input type="number" v-model="item.sort" class="w-100" />
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Trạng thái</label>
                    <vs-select v-model="item.status">
                      <vs-select-item value="1" text="Hiện" />
                      <vs-select-item value="0" text="Ẩn" />
                    </vs-select>
                  </div>
                </div>
              </div>
            </div>

            <vs-button color="success" type="border" @click="addItem">
              <vs-icon icon="add"></vs-icon> Thêm câu hỏi
            </vs-button>
          </div>
        </div>
      </div>
    </div>

    <div class="row fixxed">
      <div class="col-12">
        <div class="saveButton">
          <vs-button color="primary" @click="save">Lưu FAQ</vs-button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { mapActions } from "vuex";

export default {
  name: "faqAdmin",
  data() {
    return {
      lang: [],
      objData: [this.defaultItem()],
    };
  },
  methods: {
    ...mapActions(["saveFaq", "listFaq", "loadings", "listLanguage"]),

    emptyLang() {
      return [{ lang_code: "vi", content: "" }];
    },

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
      return this.emptyLang();
    },

    toggleLang(item, field) {
      this.$set(item.open, field, !item.open[field]);
      this.lang.forEach((lg, index) => {
        if (!item[field][index]) {
          item[field].push({ lang_code: lg.code, content: "" });
        }
      });
    },

    defaultItem() {
      return {
        question: this.emptyLang(),
        answer: this.emptyLang(),
        sort: 0,
        status: "1",
        open: { question: false, answer: false },
      };
    },

    addItem() {
      const next = this.defaultItem();
      next.sort = this.objData.length;
      this.objData.push(next);
    },

    removeItem(index) {
      this.objData.splice(index, 1);
    },

    load() {
      this.loadings(true);
      this.listFaq()
        .then((response) => {
          this.loadings(false);
          const data = response.data || [];
          if (data.length) {
            this.objData = data.map((d) => ({
              question: this.parseLang(d.question),
              answer: this.parseLang(d.answer),
              sort: d.sort != null ? String(d.sort) : "0",
              status: d.status != null ? String(d.status) : "1",
              open: { question: false, answer: false },
            }));
          }
        })
        .catch(() => {
          this.loadings(false);
        });
    },

    save() {
      const invalid = this.objData.some((item) => !((item.question[0] && item.question[0].content) || "").trim());
      if (invalid) {
        this.$error("Câu hỏi không được để trống");
        return;
      }

      const items = this.objData.map((item) => ({
        question: item.question,
        answer: item.answer,
        sort: item.sort,
        status: item.status,
      }));

      this.loadings(true);
      this.saveFaq({ items })
        .then(() => {
          this.loadings(false);
          this.$success("Lưu FAQ thành công");
          this.load();
        })
        .catch(() => {
          this.loadings(false);
          this.$error("Lưu FAQ thất bại");
        });
    },
  },
  mounted() {
    this.listLanguage().then((res) => { this.lang = res.data || []; });
    this.load();
  },
};
</script>

<style scoped>
.faq-admin-item {
  border: 1px solid #eee;
  border-radius: 8px;
  padding: 16px;
  margin-bottom: 16px;
  background: #fafafa;
}
.faq-admin-item__head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px;
}
.faq-admin-item__remove {
  cursor: pointer;
  margin: 0;
  color: #e55;
}
</style>
