<template>
  <div class="keyword-page">
    <div class="card">
      <div class="card-body">
        <div class="keyword-head">
          <div>
            <h4 class="card-title">Từ khóa</h4>
            <p class="card-description">Danh sách xếp theo A–Z. Tìm theo mã từ khóa hoặc nội dung dịch.</p>
          </div>
          <div class="keyword-head-actions">
            <vs-button type="gradient" @click="popupActivo=true">Thêm từ khóa</vs-button>
            <vs-button color="success" type="filled" @click="editLanguageStaticByLang">Lưu</vs-button>
          </div>
        </div>

        <div class="keyword-toolbar">
          <vs-input
            class="keyword-search"
            icon="search"
            placeholder="Tìm mã, tiếng Việt, tiếng Anh..."
            v-model="keyword"
            @keyup.esc="clearFilters"
          />
          <vs-button
            v-if="hasFilter"
            type="border"
            size="small"
            @click="clearFilters"
          >Xóa lọc</vs-button>
          <span class="keyword-count">{{ resultLabel }}</span>
        </div>

        <div class="keyword-letters">
          <button
            type="button"
            class="keyword-letter"
            :class="{ 'is-on': letter === '' }"
            @click="letter = ''"
          >Tất cả</button>
          <button
            v-for="item in letters"
            :key="item"
            type="button"
            class="keyword-letter"
            :class="{ 'is-on': letter === item, 'is-empty': !letterCounts[item] }"
            :disabled="!letterCounts[item]"
            @click="letter = item"
          >{{ item }}</button>
        </div>

        <div class="keyword-table">
          <vs-table stripe :data="filteredKeywords" max-items="20" pagination>
            <template slot="thead">
              <vs-th>STT</vs-th>
              <vs-th>Từ khóa</vs-th>
              <vs-th v-for="lang in list" :key="lang.code">{{ lang.name }}</vs-th>
              <vs-th>Thao tác</vs-th>
            </template>
            <template slot-scope="{data}">
              <vs-tr v-for="item in data" :key="item.info.languageKey">
                <vs-td>{{ rowNumber(item) }}</vs-td>
                <vs-td>
                  <span class="keyword-key">{{ item.info.languageKey }}</span>
                </vs-td>
                <vs-td v-for="lang in list" :key="lang.code">
                  <vs-input v-model="item.lang[lang.code]" />
                </vs-td>
                <vs-td>
                  <vs-button vs-type="gradient" size="small" color="danger" icon="delete_forever" @click="confirmDestroy(item.info.languageKey)"></vs-button>
                </vs-td>
              </vs-tr>
            </template>
          </vs-table>
          <p v-if="!filteredKeywords.length" class="keyword-empty">Không tìm thấy từ khóa phù hợp.</p>
        </div>
      </div>
    </div>
    <vs-popup class="keyword-popup" title="Thêm từ khóa" :active.sync="popupActivo">
      <AddKeyword @closePopup="closePop($event)" />
    </vs-popup>
  </div>
</template>

<script>
import { mapActions } from "vuex";
import AddKeyword from "../../components/layouts/modal/language/keyword";

function foldText(value) {
  return String(value || "")
    .toLowerCase()
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "")
    .replace(/đ/g, "d")
    .replace(/Đ/g, "d");
}

function splitKey(value) {
  return String(value || "")
    .replace(/([a-z])([A-Z])/g, "$1 $2")
    .replace(/([A-Z]+)([A-Z][a-z])/g, "$1 $2")
    .replace(/[_\-.]+/g, " ");
}

function keywordLetter(key) {
  var first = foldText(key).charAt(0).toUpperCase();
  return first >= "A" && first <= "Z" ? first : "#";
}

export default {
  data() {
    return {
      list: [],
      keyword: "",
      letter: "",
      id_item: "",
      popupActivo: false,
      languageStatic: [],
      letters: ["#"].concat("ABCDEFGHIJKLMNOPQRSTUVWXYZ".split("")),
    };
  },
  components: { AddKeyword },
  computed: {
    sortedKeywords() {
      return this.languageStatic.slice().sort(function (a, b) {
        return foldText(a.info.languageKey).localeCompare(foldText(b.info.languageKey), "en");
      });
    },
    letterCounts() {
      var counts = {};
      this.sortedKeywords.forEach(function (item) {
        var key = keywordLetter(item.info.languageKey);
        counts[key] = (counts[key] || 0) + 1;
      });
      return counts;
    },
    filteredKeywords() {
      var query = foldText(this.keyword).trim();
      var tokens = query.split(/\s+/).filter(Boolean);
      var letter = this.letter;
      return this.sortedKeywords.filter(function (item) {
        if (letter && keywordLetter(item.info.languageKey) !== letter) {
          return false;
        }
        if (!tokens.length) {
          return true;
        }
        var langText = Object.keys(item.lang || {})
          .map(function (code) {
            return item.lang[code];
          })
          .join(" ");
        var haystack = foldText(
          [
            item.info.languageKey,
            splitKey(item.info.languageKey),
            item.info.languageDefaultValue,
            langText,
          ].join(" ")
        );
        var compact = haystack.replace(/\s+/g, "");
        return tokens.every(function (token) {
          return haystack.indexOf(token) !== -1 || compact.indexOf(token) !== -1;
        });
      });
    },
    hasFilter() {
      return this.keyword.trim() !== "" || this.letter !== "";
    },
    resultLabel() {
      if (!this.languageStatic.length) {
        return "0 từ khóa";
      }
      if (!this.hasFilter) {
        return this.languageStatic.length + " từ khóa";
      }
      return this.filteredKeywords.length + " / " + this.languageStatic.length + " từ khóa";
    },
  },
  methods: {
    ...mapActions(["loadings", "listLanguage", "getListLanguageStatic", "saveLanguageStaticByLang", "deleteLanguageStatic"]),
    closePop(event) {
      this.getListLanguageStatics();
      this.popupActivo = event;
    },
    clearFilters() {
      this.keyword = "";
      this.letter = "";
    },
    rowNumber(item) {
      var index = this.filteredKeywords.indexOf(item);
      return index === -1 ? "" : index + 1;
    },
    normalizeRows(rows) {
      return (rows || []).map(function (item) {
        if (!item.lang || typeof item.lang !== "object") {
          item.lang = {};
        }
        return item;
      });
    },
    listLanguages() {
      this.loadings(true);
      this.listLanguage()
        .then((response) => {
          this.loadings(false);
          this.list = response.data || [];
        })
        .catch((err) => {
          this.loadings(false);
          this.list = (err && err.data) || [];
        });
    },
    getListLanguageStatics() {
      this.loadings(true);
      this.getListLanguageStatic()
        .then((response) => {
          this.loadings(false);
          this.languageStatic = this.normalizeRows(response.data);
        })
        .catch(() => {
          this.loadings(false);
        });
    },
    editLanguageStaticByLang() {
      this.loadings(true);
      this.saveLanguageStaticByLang(JSON.stringify(this.languageStatic))
        .then((response) => {
          this.loadings(false);
          if (response.success) {
            this.$success("Lưu từ khóa thành công");
            this.getListLanguageStatics();
          }
        })
        .catch(() => {
          this.loadings(false);
          this.$error("Lưu từ khóa thất bại");
        });
    },
    destroy() {
      this.loadings(true);
      this.deleteLanguageStatic(this.id_item)
        .then(() => {
          this.loadings(false);
          this.$success("Xóa từ khóa thành công");
          this.getListLanguageStatics();
        })
        .catch(() => {
          this.loadings(false);
          this.$error("Xóa từ khóa thất bại");
        });
    },
    confirmDestroy(key) {
      this.id_item = key;
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Bạn có chắc chắn",
        text: "Xóa từ khóa này",
        accept: this.destroy,
      });
    },
  },
  mounted() {
    this.listLanguages();
    this.getListLanguageStatics();
  },
};
</script>

<style scoped>
.keyword-page {
  width: 100%;
  max-width: 100%;
}
.keyword-head {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 16px;
}
.keyword-head .card-title,
.keyword-head .card-description {
  margin-bottom: 0;
}
.keyword-head-actions {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-shrink: 0;
}
.keyword-toolbar {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
  margin-bottom: 12px;
}
.keyword-search {
  display: block;
  width: 360px;
  max-width: 100%;
}
.keyword-count {
  margin-left: auto;
  color: #6b6b6b;
  font-size: 13px;
}
.keyword-letters {
  display: flex;
  flex-wrap: wrap;
  gap: 4px;
  margin-bottom: 14px;
}
.keyword-letter {
  min-width: 28px;
  height: 28px;
  padding: 0 7px;
  border: 1px solid #e4e4e4;
  background: #fff;
  color: #333;
  font-size: 12px;
  line-height: 26px;
  cursor: pointer;
}
.keyword-letter.is-on {
  border-color: #1f1f1f;
  background: #1f1f1f;
  color: #fff;
}
.keyword-letter.is-empty,
.keyword-letter:disabled {
  opacity: 0.35;
  cursor: default;
}
.keyword-table {
  width: 100%;
  overflow-x: auto;
}
.keyword-key {
  font-family: Consolas, "Courier New", monospace;
  font-size: 12px;
}
.keyword-empty {
  margin: 12px 0 0;
  color: #6b6b6b;
}
@media (max-width: 640px) {
  .keyword-head {
    flex-direction: column;
    align-items: stretch;
  }
  .keyword-search {
    width: 100%;
  }
  .keyword-count {
    margin-left: 0;
  }
}
</style>

<style>
.keyword-popup .vs-popup {
  width: 520px;
  max-width: calc(100vw - 32px);
}
.keyword-popup .vs-popup--content {
  padding: 8px 16px 16px;
}
.keyword-popup .card-body {
  padding: 0;
}
</style>
