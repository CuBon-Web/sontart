export default {
  methods: {
    langLabel(raw) {
      if (raw && typeof raw === "object" && !Array.isArray(raw) && raw.name) {
        return this.langLabel(raw.name);
      }
      let rows = raw;
      if (typeof raw === "string") {
        try {
          rows = JSON.parse(raw);
        } catch (e) {
          return raw || "";
        }
      }
      if (!Array.isArray(rows)) {
        return raw || "";
      }
      return rows
        .filter((item) => item && item.content)
        .map((item) => {
          const code = item.lang_code || "";
          const tag = code === "vi" ? "VI" : String(code).indexOf("en") === 0 ? "EN" : code;
          return tag + ": " + item.content;
        })
        .join(" · ");
    },
    parseLangContent(raw) {
      if (Array.isArray(raw) && raw.length && raw[0] && Object.prototype.hasOwnProperty.call(raw[0], "content")) {
        return raw;
      }
      if (typeof raw === "string" && raw.trim().charAt(0) === "[") {
        try {
          const parsed = JSON.parse(raw);
          if (Array.isArray(parsed) && parsed.length && parsed[0] && parsed[0].lang_code) {
            return parsed;
          }
        } catch (e) {}
      }
      return [{ lang_code: "vi", content: raw || "" }];
    },
    toggleLangField(flag, field) {
      this.$set(this.showLang, flag, !this.showLang[flag]);
      this.objData[field] = this.parseLangContent(this.objData[field]);
      this.ensureLangRows(field);
    },
    ensureLangRows(field) {
      if (!this.objData || !Array.isArray(this.objData[field])) {
        return;
      }
      (this.lang || []).forEach((item, index) => {
        if (!this.objData[field][index]) {
          this.objData[field].push({ lang_code: item.code, content: "" });
        }
      });
    },
  },
};
