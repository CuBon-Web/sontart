<template>
  <div class="kh">
    <div class="kh-head">
      <div>
        <router-link to="/courses" class="kh-back">← Các khóa</router-link>
        <h3>{{ form.id ? "Sửa khóa học" : "Khóa học mới" }}</h3>
      </div>
      <button type="button" class="kh-btn kh-btn-primary" @click="save">Lưu khóa</button>
    </div>
    <div class="kh-split">
      <div>
        <section class="kh-panel">
          <label>Tên khóa</label>
          <input class="kh-input kh-title-input" v-model="form.name[0].content" placeholder="Ví dụ: Sơn mài cơ bản" />
          <button type="button" class="kh-text" @click="toggle('name')">Thêm ngôn ngữ</button>
          <div v-if="show.name">
            <div v-for="(lg, index) in lang" :key="'n'+index">
              <label v-if="index != 0">{{ lg.name }}</label>
              <input v-if="index != 0" class="kh-input" v-model="form.name[index].content" />
            </div>
          </div>
          <button type="button" class="kh-text" @click="showIntro = !showIntro">{{ showIntro ? "Ẩn phần giới thiệu" : "Giới thiệu khóa" }}</button>
          <div v-if="showIntro">
            <label>Tóm tắt</label>
            <textarea class="kh-input kh-area" rows="3" v-model="form.summary[0].content"></textarea>
            <button type="button" class="kh-text" @click="toggle('summary')">Thêm ngôn ngữ</button>
            <div v-if="show.summary">
              <div v-for="(lg, index) in lang" :key="'s'+index">
                <label v-if="index != 0">{{ lg.name }}</label>
                <textarea v-if="index != 0" class="kh-input kh-area" rows="3" v-model="form.summary[index].content"></textarea>
              </div>
            </div>
            <label>Nội dung</label>
            <textarea class="kh-input kh-area" rows="5" v-model="form.content[0].content"></textarea>
            <button type="button" class="kh-text" @click="toggle('content')">Thêm ngôn ngữ</button>
            <div v-if="show.content">
              <div v-for="(lg, index) in lang" :key="'c'+index">
                <label v-if="index != 0">{{ lg.name }}</label>
                <textarea v-if="index != 0" class="kh-input kh-area" rows="4" v-model="form.content[index].content"></textarea>
              </div>
            </div>
          </div>
        </section>

        <section class="kh-panel">
          <div class="kh-block-head">
            <div>
              <h4>Nội dung học</h4>
              <p>{{ stats.chapters }} chương · {{ stats.lessons }} bài<span v-if="stats.seconds"> · {{ clock(stats.seconds) }}</span></p>
            </div>
            <button type="button" class="kh-btn" @click="addChapter">Thêm chương</button>
          </div>
          <button v-if="!form.chapters.length" type="button" class="kh-empty-add" @click="addChapter">Thêm chương đầu tiên</button>
          <article v-for="(chapter, ci) in form.chapters" :key="'ch'+ci" class="kh-chapter" :class="{ open: openChapter === ci }">
            <header>
              <button type="button" class="kh-num" @click="openChapter = openChapter === ci ? -1 : ci">{{ ci + 1 }}</button>
              <input v-model="chapter.name[0].content" placeholder="Tên chương" @focus="openChapter = ci" />
              <button type="button" class="kh-text" @click="toggleItem(chapter, 'name', 'ch'+ci)">Thêm ngôn ngữ</button>
              <span class="kh-count">{{ chapter.lessons.length }} bài</span>
              <button type="button" :disabled="ci === 0" @click="moveChapter(ci, -1)">↑</button>
              <button type="button" :disabled="ci === form.chapters.length - 1" @click="moveChapter(ci, 1)">↓</button>
              <button type="button" class="danger" @click="removeChapter(ci)">Xóa</button>
            </header>
            <div v-if="show['ch'+ci+'name']" class="kh-lang">
              <div v-for="(lg, index) in lang" :key="'chn'+ci+index" v-if="index !== 0">
                <label>{{ lg.name }}</label>
                <input class="kh-input" v-model="chapter.name[index].content" />
              </div>
            </div>
            <div v-show="openChapter === ci" class="kh-lessons">
              <div v-for="(lesson, li) in chapter.lessons" :key="'ls'+ci+'-'+li" class="kh-lesson" :class="{ open: openLesson === ci + '-' + li }">
                <div class="kh-lesson-row">
                  <span>{{ li + 1 }}</span>
                  <input v-model="lesson.name[0].content" placeholder="Tên bài học" />
                  <button type="button" class="kh-text" @click="toggleItem(lesson, 'name', 'ls'+ci+'-'+li)">Ngôn ngữ</button>
                  <button type="button" class="kh-pill" :class="{ on: lesson.is_preview }" @click="lesson.is_preview = !lesson.is_preview">Xem thử</button>
                  <button type="button" class="kh-pill" :class="{ on: !!lesson.stream_uid }" @click="pickFile(ci, li)">
                    {{ lesson._uploading ? (lesson._progress || 0) + "%" : (lesson.stream_uid ? (lesson.duration_seconds ? clock(lesson.duration_seconds) : "Đã gắn") : "Thêm video") }}
                  </button>
                  <button type="button" @click="openLesson = openLesson === ci + '-' + li ? '' : ci + '-' + li">Chi tiết</button>
                  <button type="button" :disabled="li === 0" @click="moveLesson(chapter, li, -1)">↑</button>
                  <button type="button" :disabled="li === chapter.lessons.length - 1" @click="moveLesson(chapter, li, 1)">↓</button>
                  <button type="button" class="danger" @click="chapter.lessons.splice(li, 1)">Xóa</button>
                  <input class="kh-file" :ref="'video-' + ci + '-' + li" type="file" accept="video/mp4,video/webm,video/quicktime" @change="onFile(lesson, $event)" />
                </div>
                <div v-if="lesson._uploading" class="kh-bar"><span :style="{ width: (lesson._progress || 0) + '%' }"></span></div>
                <div v-show="openLesson === ci + '-' + li" class="kh-detail">
                  <div v-if="show['ls'+ci+'-'+li+'name']">
                    <div v-for="(lg, index) in lang" :key="'lsn'+ci+li+index" v-if="index !== 0">
                      <label>{{ lg.name }}</label>
                      <input class="kh-input" v-model="lesson.name[index].content" />
                    </div>
                  </div>
                  <label>Mô tả ngắn</label>
                  <textarea class="kh-input kh-area" rows="2" v-model="lesson.description[0].content"></textarea>
                  <button type="button" class="kh-text" @click="toggleItem(lesson, 'description', 'ld'+ci+'-'+li)">Thêm ngôn ngữ</button>
                  <div v-if="show['ld'+ci+'-'+li+'description']">
                    <div v-for="(lg, index) in lang" :key="'lsd'+ci+li+index" v-if="index !== 0">
                      <label>{{ lg.name }}</label>
                      <textarea class="kh-input kh-area" rows="2" v-model="lesson.description[index].content"></textarea>
                    </div>
                  </div>
                  <div class="kh-video">
                    <span v-if="lesson.thumbnail" class="kh-thumb" :style="{ backgroundImage: 'url(' + lesson.thumbnail + ')' }"></span>
                    <div>
                      <strong>{{ lesson.stream_uid ? stateLabel(lesson._state) : "Chưa có video" }}</strong>
                      <p>Chọn file mp4, webm hoặc mov. Video tải thẳng lên Cloudflare. Bấm Lưu sau khi tải xong.</p>
                      <button v-if="lesson.stream_uid" type="button" class="kh-text" @click="clearVideo(lesson)">Gỡ video</button>
                    </div>
                  </div>
                </div>
              </div>
              <button type="button" class="kh-add-lesson" @click="addLesson(chapter, ci)">Thêm bài</button>
            </div>
          </article>
        </section>
      </div>
      <aside class="kh-panel kh-side">
        <h4>Đăng bán</h4>
        <label>Danh mục</label>
        <select class="kh-input" v-model="form.category_id">
          <option value="">Chưa chọn</option>
          <option v-for="item in categories" :key="item.id" :value="item.id">{{ label(item.name) }}</option>
        </select>
        <label>Ảnh bìa</label>
        <image-upload type="avatar" v-model="form.image" title="khoa-hoc"></image-upload>
        <div class="kh-price-row">
          <div>
            <label>Giá (đ)</label>
            <input class="kh-input" type="number" min="0" v-model="form.price" />
          </div>
          <div>
            <label>Giá giảm</label>
            <input class="kh-input" type="number" min="0" v-model="form.sale_price" placeholder="Không giảm" />
          </div>
        </div>
        <div class="kh-seg">
          <button type="button" :class="{ on: form.is_free !== '1' }" @click="form.is_free = '0'">Có phí</button>
          <button type="button" :class="{ on: form.is_free === '1' }" @click="form.is_free = '1'">Miễn phí</button>
        </div>
        <p class="kh-sale" v-if="form.is_free === '1'">Ai cũng học được, không cần thanh toán.</p>
        <p class="kh-sale" v-else>Học viên thấy {{ money(form.sale_price !== "" && form.sale_price != null ? form.sale_price : form.price) }}</p>
        <div class="kh-seg">
          <button type="button" :class="{ on: form.status === '1' }" @click="form.status = '1'">Hiện</button>
          <button type="button" :class="{ on: form.status === '0' }" @click="form.status = '0'">Ẩn</button>
        </div>
        <ul class="kh-outline">
          <li v-for="(chapter, ci) in form.chapters" :key="'o'+ci">
            <button type="button" @click="openChapter = ci">{{ ci + 1 }}. {{ chapter.name[0].content || "Chương chưa đặt tên" }}</button>
          </li>
        </ul>
        <button type="button" class="kh-btn kh-btn-primary kh-save" @click="save">Lưu khóa học</button>
      </aside>
    </div>
  </div>
</template>
<script>
import { mapActions } from "vuex";
const langField = () => [{ lang_code: "vi", content: "" }];
const lesson = () => ({
  id: "",
  name: langField(),
  description: langField(),
  stream_uid: "",
  duration_seconds: 0,
  thumbnail: "",
  is_preview: false,
  status: 1,
  _uploading: false,
  _progress: 0,
  _state: "",
});
const chapter = () => ({ id: "", name: langField(), status: 1, lessons: [] });
const empty = () => ({
  id: "",
  category_id: "",
  name: langField(),
  slug: "",
  summary: langField(),
  content: langField(),
  image: "",
  price: 0,
  sale_price: "",
  is_free: "0",
  sort: 0,
  status: "1",
  chapters: [],
});
export default {
  data() { return { form: empty(), categories: [], lang: [], show: {}, showIntro: false, openChapter: -1, openLesson: "" }; },
  computed: {
    stats() {
      const lessons = this.form.chapters.reduce((sum, item) => sum + item.lessons.length, 0);
      const seconds = this.form.chapters.reduce((sum, item) => sum + item.lessons.reduce((inner, row) => inner + (Number(row.duration_seconds) || 0), 0), 0);
      return { chapters: this.form.chapters.length, lessons, seconds };
    },
  },
  methods: {
    ...mapActions(["saveCourse", "detailCourse", "listCourseCategories", "listLanguage", "loadings", "directUploadCourseVideo", "statusCourseVideo"]),
    label(raw) { try { const value = typeof raw === "string" ? JSON.parse(raw) : raw; return (value[0] && value[0].content) || ""; } catch (e) { return raw || ""; } },
    money(value) {
      const number = Number(value || 0);
      return number ? number.toLocaleString("vi-VN") + " đ" : "Miễn phí";
    },
    parse(raw) {
      try {
        const value = typeof raw === "string" ? JSON.parse(raw) : raw;
        return Array.isArray(value) && value.length ? value : langField();
      } catch (e) {
        return [{ lang_code: "vi", content: raw || "" }];
      }
    },
    toggle(field) {
      this.$set(this.show, field, !this.show[field]);
      this.lang.forEach((lg, index) => {
        if (!this.form[field][index]) this.form[field].push({ lang_code: lg.code, content: "" });
      });
    },
    toggleItem(target, field, key) {
      const flag = key + field;
      this.$set(this.show, flag, !this.show[flag]);
      this.lang.forEach((lg, index) => {
        if (!target[field][index]) target[field].push({ lang_code: lg.code, content: "" });
      });
    },
    addChapter() {
      this.form.chapters.push(chapter());
      this.openChapter = this.form.chapters.length - 1;
    },
    addLesson(row, ci) {
      row.lessons.push(lesson());
      this.openChapter = ci;
      this.openLesson = ci + "-" + (row.lessons.length - 1);
    },
    removeChapter(index) {
      const row = this.form.chapters[index];
      if (row.lessons.length && !window.confirm("Xóa chương này và các bài bên trong?")) return;
      this.form.chapters.splice(index, 1);
      this.openChapter = Math.min(this.openChapter, this.form.chapters.length - 1);
    },
    moveChapter(index, dir) {
      const next = index + dir;
      const copy = this.form.chapters.slice();
      const row = copy.splice(index, 1)[0];
      copy.splice(next, 0, row);
      this.form.chapters = copy;
      this.openChapter = next;
    },
    moveLesson(row, index, dir) {
      const next = index + dir;
      const copy = row.lessons.slice();
      const item = copy.splice(index, 1)[0];
      copy.splice(next, 0, item);
      row.lessons = copy;
      this.openLesson = "";
    },
    pickFile(ci, li) {
      const ref = this.$refs["video-" + ci + "-" + li];
      const el = Array.isArray(ref) ? ref[0] : ref;
      if (el) el.click();
    },
    clock(seconds) {
      const value = Number(seconds) || 0;
      const h = Math.floor(value / 3600);
      const m = Math.floor((value % 3600) / 60);
      const s = value % 60;
      const mm = (m < 10 && h ? "0" : "") + m;
      const ss = (s < 10 ? "0" : "") + s;
      return h ? h + ":" + mm + ":" + ss : mm + ":" + ss;
    },
    stateLabel(state) {
      if (state === "ready") return "Sẵn sàng phát";
      if (state === "error") return "Lỗi xử lý";
      if (state) return "Đang xử lý";
      return "Đã lưu";
    },
    clearVideo(row) {
      row.stream_uid = "";
      row.duration_seconds = 0;
      row.thumbnail = "";
      row._state = "";
    },
    onFile(row, event) {
      const file = event.target.files && event.target.files[0];
      event.target.value = "";
      if (!file) return;
      this.upload(row, file);
    },
    upload(row, file) {
      if (row._uploading) return;
      row._uploading = true;
      row._progress = 0;
      const title = (row.name[0] && row.name[0].content) || file.name;
      this.directUploadCourseVideo({ name: title, max_duration: 7200 }).then((res) => {
        const info = res.data || {};
        const xhr = new XMLHttpRequest();
        xhr.open("POST", info.uploadURL);
        xhr.upload.onprogress = (e) => {
          if (e.lengthComputable) row._progress = Math.round((e.loaded / e.total) * 100);
        };
        xhr.onload = () => {
          row._uploading = false;
          if (xhr.status >= 200 && xhr.status < 300) {
            row.stream_uid = info.uid;
            row._state = "processing";
            this.poll(row, 0);
          } else {
            this.$error("Tải video không thành công");
          }
        };
        xhr.onerror = () => {
          row._uploading = false;
          this.$error("Tải video không thành công");
        };
        const body = new FormData();
        body.append("file", file);
        xhr.send(body);
      }).catch((err) => {
        row._uploading = false;
        const message = err && err.response && err.response.data && err.response.data.message;
        this.$error(message || "Không tạo được link upload");
      });
    },
    poll(row, attempt) {
      if (!row.stream_uid || attempt > 8) return;
      this.statusCourseVideo({ uid: row.stream_uid }).then((res) => {
        const data = res.data || {};
        if (data.duration) row.duration_seconds = data.duration;
        if (data.thumbnail) row.thumbnail = data.thumbnail;
        row._state = data.ready ? "ready" : (data.state || "processing");
        if (!data.ready && data.state !== "error") {
          setTimeout(() => this.poll(row, attempt + 1), 3000);
        }
      }).catch(() => {});
    },
    mapLesson(row) {
      return {
        id: row.id,
        name: this.parse(row.name),
        description: this.parse(row.description),
        stream_uid: row.stream_uid || "",
        duration_seconds: row.duration_seconds || 0,
        thumbnail: row.thumbnail || "",
        is_preview: !!row.is_preview,
        status: row.status == null ? 1 : row.status,
        _uploading: false,
        _progress: 0,
        _state: row.stream_uid ? "ready" : "",
      };
    },
    load(id) {
      if (!id) {
        this.form = empty();
        this.openChapter = -1;
        return;
      }
      this.loadings(true);
      this.detailCourse({ id }).then((res) => {
        this.loadings(false);
        const row = res.data || {};
        this.form = {
          id: row.id,
          category_id: row.category_id || "",
          name: this.parse(row.name),
          slug: row.slug || "",
          summary: this.parse(row.summary),
          content: this.parse(row.content),
          image: row.image || "",
          price: row.price || 0,
          sale_price: row.sale_price == null ? "" : row.sale_price,
          is_free: String(Number(row.is_free) === 1 ? 1 : 0),
          sort: row.sort || 0,
          status: String(row.status == null ? 1 : row.status),
          chapters: (row.chapters || []).map((item) => ({
            id: item.id,
            name: this.parse(item.name),
            status: item.status == null ? 1 : item.status,
            lessons: (item.lessons || []).map((lessonRow) => this.mapLesson(lessonRow)),
          })),
        };
        this.showIntro = !!(this.label(row.summary) || this.label(row.content));
        this.openChapter = this.form.chapters.length ? 0 : -1;
        this.form.chapters.forEach((item) => item.lessons.forEach((lessonRow) => {
          if (lessonRow.stream_uid) this.poll(lessonRow, 6);
        }));
      }).catch(() => this.loadings(false));
    },
    save() {
      if (!String(this.form.name[0].content || "").trim()) {
        this.$error("Nhập tên khóa học");
        return;
      }
      if (this.form.chapters.some((item) => item.lessons.some((lessonRow) => lessonRow._uploading))) {
        this.$error("Đợi video tải xong rồi hãy lưu");
        return;
      }
      this.loadings(true);
      const payload = {
        id: this.form.id,
        category_id: this.form.category_id,
        name: this.form.name,
        slug: this.form.slug,
        summary: this.form.summary,
        content: this.form.content,
        image: this.form.image,
        price: this.form.price || 0,
        sale_price: this.form.sale_price === "" ? "" : this.form.sale_price,
        is_free: this.form.is_free,
        sort: this.form.sort,
        status: this.form.status,
        chapters: this.form.chapters.map((item) => ({
          id: item.id,
          name: item.name,
          status: item.status,
          lessons: item.lessons.map((lessonRow) => ({
            id: lessonRow.id,
            name: lessonRow.name,
            description: lessonRow.description,
            stream_uid: lessonRow.stream_uid,
            duration_seconds: lessonRow.duration_seconds,
            thumbnail: lessonRow.thumbnail,
            is_preview: lessonRow.is_preview ? 1 : 0,
            status: lessonRow.status,
          })),
        })),
      };
      this.saveCourse(payload).then(() => {
        this.loadings(false);
        this.$success("Đã lưu khóa học");
        this.$router.push("/courses");
      }).catch((err) => {
        this.loadings(false);
        this.$error((err.response && err.response.data && err.response.data.message) || "Lưu thất bại");
      });
    },
  },
  mounted() {
    this.listLanguage().then((res) => { this.lang = res.data || []; });
    this.listCourseCategories({}).then((res) => { this.categories = res.data || []; });
    this.load(this.$route.params.id);
  },
};
</script>
<style scoped>
.kh { color: #1a1a1a; }
.kh-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 16px; }
.kh-back { color: #666; text-decoration: none; font-size: 13px; }
.kh h3 { margin: 4px 0 0; font-size: 28px; font-weight: 500; }
.kh-split { display: grid; grid-template-columns: minmax(0, 1fr) 300px; gap: 16px; align-items: start; }
.kh-panel { background: #fff; border: 1px solid #ececec; border-radius: 16px; padding: 16px; margin-bottom: 16px; }
.kh-panel label { display: block; margin: 12px 0 6px; font-size: 13px; color: #555; }
.kh-input, .kh-chapter header input, .kh-lesson-row input { width: 100%; border: 1px solid #e4e4e4; border-radius: 10px; background: #fff; }
.kh-input { height: 42px; padding: 0 12px; }
.kh-title-input { height: 48px; font-size: 18px; }
.kh-area { height: auto; padding: 10px 12px; }
.kh-text { margin: 6px 0; padding: 0; border: 0; background: none; color: #666; font-size: 12px; cursor: pointer; }
.kh-btn { height: 40px; padding: 0 16px; border-radius: 999px; border: 1px solid #ddd; background: #fff; cursor: pointer; }
.kh-btn-primary { background: #111; color: #fff; border-color: #111; }
.kh-block-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; }
.kh-block-head h4 { margin: 0; font-size: 18px; }
.kh-block-head p, .kh-sale, .kh-video p { margin: 4px 0 0; color: #777; font-size: 13px; }
.kh-empty-add { width: 100%; margin-top: 12px; padding: 28px; border: 1px dashed #ccc; border-radius: 12px; background: #fafafa; cursor: pointer; }
.kh-chapter { margin-top: 10px; border: 1px solid #eee; border-radius: 12px; overflow: hidden; }
.kh-chapter.open { border-color: #111; }
.kh-chapter header, .kh-lesson-row { display: flex; align-items: center; gap: 8px; }
.kh-chapter header { padding: 10px; background: #fafafa; }
.kh-chapter header input, .kh-lesson-row input { flex: 1; height: 36px; padding: 0 10px; min-width: 0; }
.kh-num, .kh-lesson-row > span { width: 28px; height: 28px; border-radius: 50%; border: 0; background: #111; color: #fff; font-size: 12px; }
.kh-count { color: #777; font-size: 12px; white-space: nowrap; }
.kh-chapter header button, .kh-lesson-row button { height: 32px; padding: 0 8px; border: 1px solid #e5e5e5; border-radius: 8px; background: #fff; cursor: pointer; white-space: nowrap; }
.kh-chapter header button:disabled, .kh-lesson-row button:disabled { opacity: .35; }
.danger { color: #b42318; }
.kh-lessons { padding: 8px; }
.kh-lesson { margin-bottom: 8px; border-radius: 10px; background: #fff; }
.kh-lesson.open { background: #fafafa; }
.kh-lesson-row { padding: 8px; }
.kh-pill.on { background: #111; color: #fff; border-color: #111; }
.kh-file { display: none; }
.kh-bar { height: 4px; margin: 0 8px 8px; background: #eee; border-radius: 99px; overflow: hidden; }
.kh-bar span { display: block; height: 100%; background: #111; }
.kh-detail { padding: 0 8px 10px 44px; }
.kh-video { display: flex; gap: 12px; align-items: center; margin-top: 8px; }
.kh-thumb { width: 96px; height: 54px; flex: 0 0 96px; border-radius: 8px; background: #eee center/cover no-repeat; }
.kh-side { position: sticky; top: 12px; }
.kh-side h4 { margin: 0; }
.kh-price-row { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
.kh-seg { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin: 12px 0; }
.kh-seg button { height: 38px; border: 1px solid #e4e4e4; border-radius: 10px; background: #fff; cursor: pointer; }
.kh-seg button.on { background: #111; color: #fff; border-color: #111; }
.kh-outline { list-style: none; margin: 0 0 12px; padding: 0; }
.kh-outline button { width: 100%; padding: 6px 0; border: 0; background: none; text-align: left; color: #444; cursor: pointer; }
.kh-save { width: 100%; }
.kh-add-lesson { width: 100%; height: 36px; border: 1px dashed #ccc; border-radius: 8px; background: #fff; cursor: pointer; }
@media (max-width: 980px) {
  .kh-split { grid-template-columns: 1fr; }
  .kh-side { position: static; }
  .kh-lesson-row { flex-wrap: wrap; }
}
</style>
