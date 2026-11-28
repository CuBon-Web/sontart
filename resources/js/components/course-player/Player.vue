<template>
  <div class="learn" v-if="current">
    <header class="learn-top">
      <div>
        <p class="learn-kicker">
          <a :href="payload.backUrl">{{ payload.title }}</a>
          <a :href="payload.listUrl">Khóa của tôi</a>
        </p>
        <h1>{{ current.title }}</h1>
        <p class="learn-meta">{{ current.chapter }}</p>
      </div>
      <div class="learn-progress">
        <span>{{ doneCount }}/{{ flat.length }} bài</span>
        <i><b :style="{ width: percent + '%' }"></b></i>
      </div>
    </header>
    <div class="learn-grid">
      <section class="learn-stage">
        <div class="learn-screen">
          <iframe
            v-if="current.playback"
            :key="current.id + '-' + startToken"
            ref="frame"
            :src="frameSrc"
            allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture"
            allowfullscreen
            @load="bindPlayer"
          ></iframe>
          <div v-else-if="current.has_video" class="learn-novideo">
            <p>{{ notice || "Đang mở video" }}</p>
          </div>
          <div v-else class="learn-novideo">
            <p>Bài này chưa có video.</p>
            <span>Bạn vẫn đọc được phần mô tả và đánh dấu đã học.</span>
          </div>
          <div v-if="finished" class="learn-next">
            <p>Đã xem xong bài này</p>
            <button v-if="nextLesson" type="button" @click="open(nextLesson)">Học tiếp: {{ nextLesson.title }}</button>
            <button v-else type="button" @click="finished = false">Xem lại</button>
          </div>
        </div>
        <div class="learn-tools">
          <button type="button" :disabled="!prevLesson" @click="open(prevLesson)">Bài trước</button>
          <button type="button" :disabled="!nextLesson" @click="open(nextLesson)">Bài sau</button>
          <div v-if="current.playback" class="learn-speed">
            <button v-for="rate in speeds" :key="rate" type="button" :class="{ on: speed === rate }" @click="setSpeed(rate)">{{ rate }}×</button>
          </div>
          <button type="button" class="learn-done" :class="{ on: current.completed }" @click="toggleDone">
            {{ current.completed ? "Đã học" : "Đánh dấu đã học" }}
          </button>
          <span class="learn-time">{{ clock(shownPosition) }}<template v-if="knownDuration"> / {{ clock(knownDuration) }}</template></span>
        </div>
        <p v-if="current.description" class="learn-copy">{{ current.description }}</p>
      </section>
      <aside class="learn-syllabus">
        <h2>Nội dung</h2>
        <details v-for="(chapter, index) in payload.chapters" :key="chapter.title + index" :open="chapterHasCurrent(chapter)">
          <summary>{{ chapter.title }}</summary>
          <button
            v-for="lesson in chapter.lessons"
            :key="lesson.id"
            type="button"
            :class="{ on: lesson.id === current.id, done: lesson.completed }"
            @click="open(lesson)"
          >
            <i></i>
            <span>{{ lesson.title }}</span>
            <em v-if="lesson.position && !lesson.completed">{{ clock(lesson.position) }}</em>
          </button>
        </details>
      </aside>
    </div>
  </div>
  <p v-else class="learn-empty">Khóa này chưa có bài học.</p>
</template>
<script>
export default {
  props: { payload: { type: Object, required: true } },
  data() {
    return {
      currentId: this.payload.currentId,
      startToken: 0,
      startAt: 0,
      shownPosition: 0,
      speed: 1,
      speeds: [1, 1.25, 1.5, 2],
      finished: false,
      notice: "",
      player: null,
      timer: null,
      lastSent: "",
    };
  },
  computed: {
    flat() {
      const list = [];
      (this.payload.chapters || []).forEach((chapter) => {
        (chapter.lessons || []).forEach((lesson) => list.push(lesson));
      });
      return list;
    },
    index() {
      return this.flat.findIndex((lesson) => lesson.id === this.currentId);
    },
    current() {
      return this.index >= 0 ? this.flat[this.index] : null;
    },
    prevLesson() {
      return this.index > 0 ? this.flat[this.index - 1] : null;
    },
    nextLesson() {
      return this.index >= 0 && this.index < this.flat.length - 1 ? this.flat[this.index + 1] : null;
    },
    doneCount() {
      return this.flat.filter((lesson) => lesson.completed).length;
    },
    percent() {
      if (!this.flat.length) return 0;
      return Math.round((this.doneCount / this.flat.length) * 100);
    },
    knownDuration() {
      if (!this.current) return 0;
      return this.current.watched || this.current.duration || 0;
    },
    frameSrc() {
      if (!this.current || !this.current.playback) return "";
      const start = this.startAt > 1 ? "?startTime=" + Math.floor(this.startAt) : "";
      return "https://iframe.videodelivery.net/" + this.current.playback + start;
    },
  },
  methods: {
    clock(value) {
      const total = Math.max(0, Math.floor(Number(value) || 0));
      const minutes = Math.floor(total / 60);
      const seconds = total % 60;
      return minutes + ":" + String(seconds).padStart(2, "0");
    },
    chapterHasCurrent(chapter) {
      return chapter.lessons.some((lesson) => lesson.id === this.currentId);
    },
    resumeAt(lesson) {
      const nearEnd = lesson.watched > 0 && lesson.position >= lesson.watched - 3;
      if (lesson.completed && nearEnd) return 0;
      return lesson.position || 0;
    },
    open(lesson) {
      if (!lesson || lesson.id === this.currentId) return;
      this.flush(false);
      const start = () => {
        this.currentId = lesson.id;
        this.startAt = this.resumeAt(lesson);
        this.shownPosition = this.startAt;
        this.finished = false;
        this.startToken += 1;
        this.player = null;
        const url = new URL(window.location.href);
        url.searchParams.set("bai", lesson.id);
        window.history.replaceState({}, "", url);
        this.flush(false);
      };
      if (!lesson.has_video) {
        start();
        return;
      }
      this.fetchToken(lesson).then(() => { this.notice = ""; start(); }).catch((error) => {
        this.notice = error.message || "Không mở được video";
        start();
      });
    },
    fetchToken(lesson) {
      const token = (document.querySelector('meta[name="csrf-token"]') || {}).content || "";
      return window.fetch(this.payload.tokenUrl, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          "X-CSRF-TOKEN": token,
          "X-Requested-With": "XMLHttpRequest",
        },
        body: JSON.stringify({ lesson_id: lesson.id }),
      }).then((response) => response.json().then((data) => {
        if (!response.ok || !data.token) throw new Error(data.message || "Không mở được video");
        lesson.playback = data.token;
      }));
    },
    bindPlayer() {
      const frame = this.$refs.frame;
      if (!frame || !window.Stream) return;
      this.player = window.Stream(frame);
      this.player.playbackRate = this.speed;
      this.player.addEventListener("timeupdate", this.onTime);
      this.player.addEventListener("pause", () => this.flush(false));
      this.player.addEventListener("ended", this.onEnded);
    },
    onTime() {
      if (!this.player || !this.current) return;
      const position = Math.floor(this.player.currentTime || 0);
      const duration = Math.floor(this.player.duration || 0);
      this.shownPosition = position;
      this.current.position = position;
      if (duration > 0) this.current.watched = duration;
      if (duration >= 20 && position >= Math.floor(duration * 0.9)) this.current.completed = true;
    },
    onEnded() {
      if (this.current) this.current.completed = true;
      this.finished = true;
      this.flush(false);
    },
    setSpeed(rate) {
      this.speed = rate;
      if (this.player) this.player.playbackRate = rate;
    },
    toggleDone() {
      if (!this.current) return;
      this.current.completed = !this.current.completed;
      this.flush(false, true);
    },
    snapshot(manual) {
      const lesson = this.current;
      if (!lesson) return null;
      return {
        lesson_id: lesson.id,
        position_seconds: Math.floor(lesson.position || 0),
        duration_seconds: Math.floor(lesson.watched || lesson.duration || 0),
        completed: lesson.completed ? 1 : 0,
        manual: manual ? 1 : 0,
      };
    },
    flush(force, manual) {
      const body = this.snapshot(manual);
      if (!body) return;
      const key = JSON.stringify(body);
      if (!force && key === this.lastSent) return;
      this.lastSent = key;
      const token = (document.querySelector('meta[name="csrf-token"]') || {}).content || "";
      if (force && navigator.sendBeacon) {
        const form = new FormData();
        form.append("_token", token);
        Object.keys(body).forEach((name) => form.append(name, body[name]));
        navigator.sendBeacon(this.payload.saveUrl, form);
        return;
      }
      window.fetch(this.payload.saveUrl, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          "X-CSRF-TOKEN": token,
          "X-Requested-With": "XMLHttpRequest",
        },
        body: JSON.stringify(body),
      }).then((response) => response.json()).then((data) => {
        if (!this.current || data.completed === undefined) return;
        if (this.current.id === body.lesson_id) this.current.completed = !!data.completed;
      }).catch(() => {});
    },
  },
  created() {
    if (!this.current) return;
    this.startAt = this.resumeAt(this.current);
    this.shownPosition = this.startAt;
  },
  mounted() {
    if (!this.current) return;
    this.timer = window.setInterval(() => this.flush(false), 8000);
    this.onHide = () => { if (document.hidden) this.flush(true); };
    document.addEventListener("visibilitychange", this.onHide);
    window.addEventListener("pagehide", () => this.flush(true));
  },
  beforeDestroy() {
    window.clearInterval(this.timer);
    document.removeEventListener("visibilitychange", this.onHide);
    this.flush(true);
  },
};
</script>
<style scoped>
.learn { padding: 1.5rem var(--gutter) 3rem; color: #161616; }
.learn-top { display: flex; justify-content: space-between; gap: 1.5rem; align-items: flex-end; margin-bottom: 1.2rem; }
.learn-kicker { display: flex; gap: 1rem; margin: 0 0 .4rem; font-size: .72rem; letter-spacing: .08em; text-transform: uppercase; }
.learn-kicker a { color: #777; }
.learn-top h1 { margin: 0; font-family: var(--font-display); font-weight: 400; font-size: clamp(1.8rem, 3vw, 2.8rem); line-height: 1.1; }
.learn-meta { margin: .35rem 0 0; color: #666; }
.learn-progress { min-width: 9rem; text-align: right; }
.learn-progress span { font-size: .8rem; color: #555; }
.learn-progress i { display: block; height: 3px; margin-top: .45rem; background: #ececec; }
.learn-progress b { display: block; height: 100%; background: #111; }
.learn-grid { display: grid; grid-template-columns: minmax(0, 1.7fr) minmax(16rem, .8fr); gap: 1.5rem; align-items: start; }
.learn-screen { position: relative; background: #111; aspect-ratio: 16 / 9; }
.learn-screen iframe, .learn-novideo { width: 100%; height: 100%; border: 0; }
.learn-novideo { display: flex; flex-direction: column; justify-content: center; align-items: center; color: #fff; text-align: center; padding: 1rem; }
.learn-novideo p { margin: 0; font-family: var(--font-display); font-size: 1.6rem; }
.learn-novideo span { margin-top: .4rem; color: rgba(255,255,255,.72); }
.learn-next { position: absolute; inset: 0; display: flex; flex-direction: column; justify-content: center; align-items: center; gap: .8rem; background: rgba(0,0,0,.72); color: #fff; }
.learn-next p { margin: 0; }
.learn-next button, .learn-tools button { height: 2.4rem; padding: 0 .9rem; border: 1px solid #d8d8d8; background: #fff; cursor: pointer; }
.learn-next button { border: 0; background: #fff; color: #111; }
.learn-tools { display: flex; flex-wrap: wrap; gap: .5rem; align-items: center; margin-top: .8rem; }
.learn-tools button:disabled { opacity: .4; cursor: default; }
.learn-speed { display: flex; }
.learn-speed button { min-width: 3rem; }
.learn-speed button.on, .learn-done.on { background: #111; color: #fff; border-color: #111; }
.learn-time { margin-left: auto; font-variant-numeric: tabular-nums; color: #555; }
.learn-copy { max-width: 42rem; white-space: pre-wrap; line-height: 1.6; color: #333; }
.learn-syllabus { border-top: 1px solid #ececec; }
.learn-syllabus h2 { margin: .8rem 0; font-size: .78rem; letter-spacing: .08em; text-transform: uppercase; font-weight: 500; }
.learn-syllabus details { border-bottom: 1px solid #f0f0f0; }
.learn-syllabus summary { padding: .7rem 0; cursor: pointer; }
.learn-syllabus button { display: grid; grid-template-columns: .7rem minmax(0, 1fr) auto; gap: .55rem; align-items: center; width: 100%; padding: .55rem 0 .55rem .2rem; border: 0; background: transparent; text-align: left; cursor: pointer; }
.learn-syllabus button.on { font-weight: 600; }
.learn-syllabus i { width: .55rem; height: .55rem; border: 1px solid #bbb; border-radius: 50%; }
.learn-syllabus button.done i { background: #111; border-color: #111; }
.learn-syllabus em { color: #888; font-style: normal; font-size: .75rem; }
.learn-empty { padding: 3rem var(--gutter); }
@media (max-width: 900px) {
  .learn-top, .learn-grid { display: block; }
  .learn-progress { text-align: left; margin-top: .8rem; }
  .learn-syllabus { margin-top: 1.4rem; }
  .learn-time { margin-left: 0; }
}
</style>
