<template>
  <div>
    <h3 class="page-title">Trang giới thiệu</h3>
    <p class="text-muted mb-3">
      Nội dung hỗ trợ đa ngôn ngữ. Đội ngũ hiển thị từ menu
      <strong>Founder</strong>.
    </p>
    <div class="row">
      <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h5 class="mb-3">Ảnh nền khối giới thiệu</h5>
            <div class="form-group">
              <label>Ảnh nền</label>
              <image-upload type="avatar" v-model="form.feature_bg_image" :title="'about-feature-bg'"></image-upload>
              <small class="text-muted">Ảnh nền phía sau khung trắng trên trang giới thiệu. Để trống sẽ dùng ảnh mặc định.</small>
            </div>

            <hr />
            <h5 class="mb-3">Tầm nhìn, sứ mệnh &amp; mục tiêu</h5>
            <div class="form-group">
              <label>Câu mở đầu (mission statement)</label>
              <vs-textarea v-model="form.mission_statement[0].content" class="w-100" rows="3" />
              <button type="button" class="lang-toggle" @click="toggleLang('mission_statement')">Đa ngôn ngữ</button>
              <div class="dropLanguage" v-if="showLang.mission_statement">
                <div class="form-group" v-for="(item, index) in lang" :key="'ms-' + index">
                  <label v-if="index != 0">{{ item.name }}</label>
                  <vs-textarea v-if="index != 0" v-model="form.mission_statement[index].content" class="w-100" rows="3" />
                </div>
              </div>
            </div>
            <!-- <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Ảnh chip 1</label>
                  <image-upload type="avatar" v-model="form.chip1_image" :title="'about-chip-1'"></image-upload>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Ảnh chip 2</label>
                  <image-upload type="avatar" v-model="form.chip2_image" :title="'about-chip-2'"></image-upload>
                </div>
              </div>
            </div> -->

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>Nhãn tầm nhìn</label>
                  <vs-input v-model="form.vision_label[0].content" class="w-100" />
                  <button type="button" class="lang-toggle" @click="toggleLang('vision_label')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showLang.vision_label">
                    <div class="form-group" v-for="(item, index) in lang" :key="'vl-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-input v-if="index != 0" v-model="form.vision_label[index].content" class="w-100" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Tầm nhìn (cột trái)</label>
                  <vs-textarea v-model="form.vision_text_1[0].content" class="w-100" rows="3" />
                  <button type="button" class="lang-toggle" @click="toggleLang('vision_text_1')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showLang.vision_text_1">
                    <div class="form-group" v-for="(item, index) in lang" :key="'vt1-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-textarea v-if="index != 0" v-model="form.vision_text_1[index].content" class="w-100" rows="3" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Tầm nhìn (cột phải)</label>
                  <vs-textarea v-model="form.vision_text_2[0].content" class="w-100" rows="3" />
                  <button type="button" class="lang-toggle" @click="toggleLang('vision_text_2')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showLang.vision_text_2">
                    <div class="form-group" v-for="(item, index) in lang" :key="'vt2-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-textarea v-if="index != 0" v-model="form.vision_text_2[index].content" class="w-100" rows="3" />
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>Nhãn sứ mệnh</label>
                  <vs-input v-model="form.purpose_label[0].content" class="w-100" />
                  <button type="button" class="lang-toggle" @click="toggleLang('purpose_label')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showLang.purpose_label">
                    <div class="form-group" v-for="(item, index) in lang" :key="'pl-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-input v-if="index != 0" v-model="form.purpose_label[index].content" class="w-100" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Sứ mệnh (cột trái)</label>
                  <vs-textarea v-model="form.purpose_text_1[0].content" class="w-100" rows="3" />
                  <button type="button" class="lang-toggle" @click="toggleLang('purpose_text_1')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showLang.purpose_text_1">
                    <div class="form-group" v-for="(item, index) in lang" :key="'pt1-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-textarea v-if="index != 0" v-model="form.purpose_text_1[index].content" class="w-100" rows="3" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Sứ mệnh (cột phải)</label>
                  <vs-textarea v-model="form.purpose_text_2[0].content" class="w-100" rows="3" />
                  <button type="button" class="lang-toggle" @click="toggleLang('purpose_text_2')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showLang.purpose_text_2">
                    <div class="form-group" v-for="(item, index) in lang" :key="'pt2-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-textarea v-if="index != 0" v-model="form.purpose_text_2[index].content" class="w-100" rows="3" />
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>Nhãn mục tiêu</label>
                  <vs-input v-model="form.goal_label[0].content" class="w-100" />
                  <button type="button" class="lang-toggle" @click="toggleLang('goal_label')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showLang.goal_label">
                    <div class="form-group" v-for="(item, index) in lang" :key="'gl-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-input v-if="index != 0" v-model="form.goal_label[index].content" class="w-100" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Chữ lớn mục tiêu</label>
                  <vs-input v-model="form.goal_big[0].content" class="w-100" />
                  <button type="button" class="lang-toggle" @click="toggleLang('goal_big')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showLang.goal_big">
                    <div class="form-group" v-for="(item, index) in lang" :key="'gb-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-input v-if="index != 0" v-model="form.goal_big[index].content" class="w-100" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Mô tả mục tiêu</label>
                  <vs-textarea v-model="form.goal_text[0].content" class="w-100" rows="2" />
                  <button type="button" class="lang-toggle" @click="toggleLang('goal_text')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showLang.goal_text">
                    <div class="form-group" v-for="(item, index) in lang" :key="'gt-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-textarea v-if="index != 0" v-model="form.goal_text[index].content" class="w-100" rows="2" />
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <hr />
            <h5 class="mb-3">Gallery slide ảnh</h5>
            <div class="form-group">
              <ImageMulti v-model="form.gallery_images" :title="'about-gallery'" />
            </div>

            <hr />
            <h5 class="mb-3">Người sáng lập</h5>
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>Ảnh</label>
                  <image-upload type="avatar" v-model="form.founder_image" :title="'about-founder'"></image-upload>
                </div>
              </div>
              <div class="col-md-8">
                <div class="form-group">
                  <label>Tên</label>
                  <vs-input v-model="form.founder_name[0].content" class="w-100" />
                  <button type="button" class="lang-toggle" @click="toggleLang('founder_name')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showLang.founder_name">
                    <div class="form-group" v-for="(item, index) in lang" :key="'fn-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-input v-if="index != 0" v-model="form.founder_name[index].content" class="w-100" />
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label>Chức danh</label>
                  <vs-input v-model="form.founder_title[0].content" class="w-100" />
                  <button type="button" class="lang-toggle" @click="toggleLang('founder_title')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showLang.founder_title">
                    <div class="form-group" v-for="(item, index) in lang" :key="'ft-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-input v-if="index != 0" v-model="form.founder_title[index].content" class="w-100" />
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Meta 1</label>
                      <vs-input v-model="form.founder_meta_1[0].content" class="w-100" />
                      <button type="button" class="lang-toggle" @click="toggleLang('founder_meta_1')">Đa ngôn ngữ</button>
                      <div class="dropLanguage" v-if="showLang.founder_meta_1">
                        <div class="form-group" v-for="(item, index) in lang" :key="'fm1-' + index">
                          <label v-if="index != 0">{{ item.name }}</label>
                          <vs-input v-if="index != 0" v-model="form.founder_meta_1[index].content" class="w-100" />
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Meta 2</label>
                      <vs-input v-model="form.founder_meta_2[0].content" class="w-100" />
                      <button type="button" class="lang-toggle" @click="toggleLang('founder_meta_2')">Đa ngôn ngữ</button>
                      <div class="dropLanguage" v-if="showLang.founder_meta_2">
                        <div class="form-group" v-for="(item, index) in lang" :key="'fm2-' + index">
                          <label v-if="index != 0">{{ item.name }}</label>
                          <vs-input v-if="index != 0" v-model="form.founder_meta_2[index].content" class="w-100" />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="form-group" v-for="(line, idx) in form.founder_list" :key="'fl-' + idx">
              <label>Dòng {{ idx + 1 }}</label>
              <div class="d-flex align-items-start">
                <div class="w-100">
                  <vs-input v-model="line[0].content" class="w-100" />
                  <button type="button" class="lang-toggle" @click="toggleListLang(idx)">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showListLang[idx]">
                    <div class="form-group" v-for="(item, index) in lang" :key="'fll-' + idx + '-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-input v-if="index != 0" v-model="line[index].content" class="w-100" />
                    </div>
                  </div>
                </div>
                <vs-button color="danger" type="border" class="ml-2" @click="removeFounderLine(idx)" v-if="form.founder_list.length > 1">Xóa</vs-button>
              </div>
            </div>
            <vs-button color="success" type="border" class="mb-3" @click="addFounderLine">Thêm dòng</vs-button>

            <hr />
            <h5 class="mb-3">Tác phẩm tiêu biểu</h5>
            <div class="form-group">
              <label>Đoạn giới thiệu</label>
              <vs-textarea v-model="form.piece_quote[0].content" class="w-100" rows="3" />
              <button type="button" class="lang-toggle" @click="toggleLang('piece_quote')">Đa ngôn ngữ</button>
              <div class="dropLanguage" v-if="showLang.piece_quote">
                <div class="form-group" v-for="(item, index) in lang" :key="'pq-' + index">
                  <label v-if="index != 0">{{ item.name }}</label>
                  <vs-textarea v-if="index != 0" v-model="form.piece_quote[index].content" class="w-100" rows="3" />
                </div>
              </div>
            </div>
            <div class="row" v-for="(piece, idx) in form.pieces" :key="'piece-' + idx">
              <div class="col-md-3">
                <div class="form-group">
                  <label>Ảnh tác phẩm {{ idx + 1 }}</label>
                  <image-upload type="avatar" v-model="piece.image" :title="'about-piece-' + idx"></image-upload>
                </div>
              </div>
              <div class="col-md-9">
                <div class="form-group">
                  <label>Tên tác phẩm</label>
                  <vs-input v-model="piece.title[0].content" class="w-100" />
                  <button type="button" class="lang-toggle" @click="togglePieceLang(idx, 'title')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showPieceLang[idx] && showPieceLang[idx].title">
                    <div class="form-group" v-for="(item, index) in lang" :key="'pt-' + idx + '-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-input v-if="index != 0" v-model="piece.title[index].content" class="w-100" />
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label>Năm sáng tác</label>
                  <vs-input v-model="piece.year[0].content" class="w-100" />
                  <button type="button" class="lang-toggle" @click="togglePieceLang(idx, 'year')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showPieceLang[idx] && showPieceLang[idx].year">
                    <div class="form-group" v-for="(item, index) in lang" :key="'py-' + idx + '-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-input v-if="index != 0" v-model="piece.year[index].content" class="w-100" />
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label>Ghi chú</label>
                  <vs-input v-model="piece.note[0].content" class="w-100" />
                  <button type="button" class="lang-toggle" @click="togglePieceLang(idx, 'note')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showPieceLang[idx] && showPieceLang[idx].note">
                    <div class="form-group" v-for="(item, index) in lang" :key="'pn-' + idx + '-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-input v-if="index != 0" v-model="piece.note[index].content" class="w-100" />
                    </div>
                  </div>
                </div>
                <vs-button color="danger" type="border" v-if="form.pieces.length > 1" @click="removePiece(idx)">Xóa tác phẩm</vs-button>
              </div>
              <hr style="border: 0.5px solid #04040426; width: 100%;" />
            </div>
            <vs-button color="success" type="border" class="mb-3" @click="addPiece">Thêm tác phẩm</vs-button>

            <hr />
            <h5 class="mb-3">Đội ngũ</h5>
            <p class="text-muted">
              Đội ngũ lấy từ <a href="#/founder">Quản lý Founder</a>. Tại đây chỉ chỉnh tiêu đề/link khối.
            </p>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Tiêu đề</label>
                  <vs-input v-model="form.team_title[0].content" class="w-100" />
                  <button type="button" class="lang-toggle" @click="toggleLang('team_title')">Đa ngôn ngữ</button>
                  <div class="dropLanguage" v-if="showLang.team_title">
                    <div class="form-group" v-for="(item, index) in lang" :key="'tt-' + index">
                      <label v-if="index != 0">{{ item.name }}</label>
                      <vs-input v-if="index != 0" v-model="form.team_title[index].content" class="w-100" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Link “Tìm hiểu thêm”</label>
                  <vs-input v-model="form.team_link" class="w-100" />
                </div>
              </div>
            </div>

            <div class="mt-3">
              <vs-button color="primary" @click="save">Lưu</vs-button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { mapActions } from "vuex";
import ImageMulti from "../_common/upload_image_multi";

const emptyLang = () => [{ lang_code: "vi", content: "" }];
const emptyPiece = () => ({
  title: emptyLang(),
  year: emptyLang(),
  note: emptyLang(),
  image: "",
});

const emptyForm = () => ({
  mission_statement: emptyLang(),
  chip1_image: "",
  chip2_image: "",
  feature_bg_image: "",
  goal_label: [{ lang_code: "vi", content: "Mục tiêu" }],
  goal_big: emptyLang(),
  goal_text: emptyLang(),
  vision_label: [{ lang_code: "vi", content: "Tầm nhìn" }],
  vision_text_1: emptyLang(),
  vision_text_2: emptyLang(),
  purpose_label: [{ lang_code: "vi", content: "Sứ mệnh" }],
  purpose_text_1: emptyLang(),
  purpose_text_2: emptyLang(),
  gallery_images: [],
  founder_image: "",
  founder_name: emptyLang(),
  founder_title: [{ lang_code: "vi", content: "Người sáng lập" }],
  founder_meta_1: emptyLang(),
  founder_meta_2: emptyLang(),
  founder_list: [emptyLang()],
  piece_quote: emptyLang(),
  pieces: [emptyPiece(), emptyPiece()],
  team_title: [{ lang_code: "vi", content: "Đội ngũ" }],
  team_link: "",
});

export default {
  name: "aboutPage",
  components: { ImageMulti },
  data() {
    return {
      form: emptyForm(),
      lang: [],
      showLang: {},
      showListLang: {},
      showPieceLang: {},
    };
  },
  methods: {
    ...mapActions(["getAboutPage", "saveAboutPage", "listLanguage", "loadings"]),
    toggleLang(field) {
      this.$set(this.showLang, field, !this.showLang[field]);
      if (!Array.isArray(this.form[field])) {
        this.$set(this.form, field, emptyLang());
      }
      this.lang.forEach((value, index) => {
        if (!this.form[field][index]) {
          this.form[field].push({ lang_code: value.code, content: "" });
        }
      });
    },
    toggleListLang(idx) {
      this.$set(this.showListLang, idx, !this.showListLang[idx]);
      if (!Array.isArray(this.form.founder_list[idx])) {
        this.$set(this.form.founder_list, idx, emptyLang());
      }
      this.lang.forEach((value, index) => {
        if (!this.form.founder_list[idx][index]) {
          this.form.founder_list[idx].push({ lang_code: value.code, content: "" });
        }
      });
    },
    togglePieceLang(idx, key) {
      if (!this.showPieceLang[idx]) {
        this.$set(this.showPieceLang, idx, {});
      }
      this.$set(this.showPieceLang[idx], key, !this.showPieceLang[idx][key]);
      if (!this.form.pieces[idx][key] || !Array.isArray(this.form.pieces[idx][key])) {
        this.$set(this.form.pieces[idx], key, emptyLang());
      }
      this.lang.forEach((value, index) => {
        if (!this.form.pieces[idx][key][index]) {
          this.form.pieces[idx][key].push({ lang_code: value.code, content: "" });
        }
      });
    },
    addFounderLine() {
      this.form.founder_list.push(emptyLang());
    },
    removeFounderLine(i) {
      this.form.founder_list.splice(i, 1);
    },
    addPiece() {
      this.form.pieces.push(emptyPiece());
    },
    removePiece(i) {
      this.form.pieces.splice(i, 1);
    },
    normalizeLangField(value) {
      if (Array.isArray(value) && value[0] && value[0].lang_code) return value;
      if (typeof value === "string") return [{ lang_code: "vi", content: value }];
      return emptyLang();
    },
    load() {
      this.loadings(true);
      this.getAboutPage()
        .then((res) => {
          this.loadings(false);
          const data = res.data || {};
          const base = emptyForm();
          this.form = {
            ...base,
            ...data,
            mission_statement: this.normalizeLangField(data.mission_statement),
            goal_label: this.normalizeLangField(data.goal_label),
            goal_big: this.normalizeLangField(data.goal_big),
            goal_text: this.normalizeLangField(data.goal_text),
            vision_label: this.normalizeLangField(data.vision_label),
            vision_text_1: this.normalizeLangField(data.vision_text_1),
            vision_text_2: this.normalizeLangField(data.vision_text_2),
            purpose_label: this.normalizeLangField(data.purpose_label),
            purpose_text_1: this.normalizeLangField(data.purpose_text_1),
            purpose_text_2: this.normalizeLangField(data.purpose_text_2),
            feature_bg_image: data.feature_bg_image || "",
            gallery_images: data.gallery_images || [],
            founder_name: this.normalizeLangField(data.founder_name),
            founder_title: this.normalizeLangField(data.founder_title),
            founder_meta_1: this.normalizeLangField(data.founder_meta_1),
            founder_meta_2: this.normalizeLangField(data.founder_meta_2),
            founder_list:
              data.founder_list && data.founder_list.length
                ? data.founder_list.map((line) => this.normalizeLangField(line))
                : [emptyLang()],
            piece_quote: this.normalizeLangField(data.piece_quote),
            pieces:
              data.pieces && data.pieces.length
                ? data.pieces.map((p) => ({
                    title: this.normalizeLangField(p.title),
                    year: this.normalizeLangField(p.year),
                    note: this.normalizeLangField(p.note),
                    image: p.image || "",
                  }))
                : base.pieces,
            team_title: this.normalizeLangField(data.team_title),
            team_link: data.team_link || "",
          };
        })
        .catch(() => {
          this.loadings(false);
        });
    },
    save() {
      this.loadings(true);
      this.saveAboutPage(this.form)
        .then(() => {
          this.loadings(false);
          this.$success("Lưu trang giới thiệu thành công");
        })
        .catch(() => {
          this.loadings(false);
          this.$error("Lưu trang giới thiệu thất bại");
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
    this.load();
  },
};
</script>
