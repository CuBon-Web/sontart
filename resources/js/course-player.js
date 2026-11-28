import Vue from "vue";
import Player from "./components/course-player/Player.vue";

const dataEl = document.getElementById("course-player-data");
const mountEl = document.getElementById("course-player");
if (dataEl && mountEl) {
  const payload = JSON.parse(dataEl.textContent || "{}");
  new Vue({
    render(h) {
      return h(Player, { props: { payload } });
    },
  }).$mount(mountEl);
}
