// js/tabs.js - مسؤول عن التبديل بين IoT Data و IoT Control

function initTabs(onDataTabOpen) {
  const tabButtons = document.querySelectorAll(".tab-btn");
  const panels = document.querySelectorAll(".section-panel");

  tabButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const targetId = btn.dataset.section;

      // تفعيل الزر المضغوط وإلغاء التفعيل عن الباقي
      tabButtons.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");

      // إظهار القسم المطلوب وإخفاء باقي الأقسام
      panels.forEach((panel) => {
        panel.classList.toggle("active", panel.id === targetId);
      });

      // إذا فتح المستخدم قسم IoT Data، نجلب البيانات من السيرفر
      if (targetId === "dataSection" && typeof onDataTabOpen === "function") {
        onDataTabOpen();
      }
    });
  });
}