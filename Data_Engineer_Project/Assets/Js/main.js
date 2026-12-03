// js/main.js - نقطة البداية لتشغيل التبويبات والتحكم

document.addEventListener("DOMContentLoaded", () => {
  initTabs(() => {
    loadIoTData();
  });

  initControl();
});