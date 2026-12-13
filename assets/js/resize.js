(function () {
  window.addEventListener("message", function (event) {
    if (event.origin !== "https://monsiquote.com") {
      return;
    }
    var data = event.data;
    if (!data || typeof data !== "object") {
      return;
    }
    var h = Number(data.height || data.monsiquoteHeight);
    if (!Number.isFinite(h) || h < 240 || h > 4000) {
      return;
    }
    var frames = document.querySelectorAll("iframe.monsiquote-iframe");
    for (var i = 0; i < frames.length; i++) {
      if (frames[i].contentWindow === event.source) {
        frames[i].style.height = Math.ceil(h) + "px";
        break;
      }
    }
  });
})();
