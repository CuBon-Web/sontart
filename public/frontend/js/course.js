document.querySelectorAll(".kh-play").forEach(function (button) {
  button.addEventListener("click", function () {
    var box = button.nextElementSibling;
    if (!box) return;
    if (!box.querySelector("iframe")) {
      var frame = document.createElement("iframe");
      frame.src = "https://iframe.videodelivery.net/" + button.getAttribute("data-token");
      frame.allow = "accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture; fullscreen";
      frame.allowFullscreen = true;
      frame.title = "Video bài học";
      box.appendChild(frame);
    }
    var open = box.hidden;
    box.hidden = !open;
    button.textContent = open ? "Ẩn video" : "Xem thử";
  });
});
