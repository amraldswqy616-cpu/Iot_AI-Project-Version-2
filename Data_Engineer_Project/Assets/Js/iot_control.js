// js/iotControl.js - التعامل مع أزرار التحكم داخل #controlSection وإرسال الأمر إلى api/control.php

function initControl() {
  const controlSection = document.getElementById("controlSection");
  if (!controlSection) return;

  const controlButtons = controlSection.querySelectorAll(".control-buttons .ctrl-btn");
  const statusText = document.getElementById("statusText");

  if (!controlButtons.length) return;

  controlButtons.forEach((btn) => {
    btn.addEventListener("click", async () => {
      const command = btn.dataset.command;
      console.log(command)
      if (!command) return;

      controlButtons.forEach((b) => b.classList.remove("selected"));
      btn.classList.add("selected");

      if (statusText) {
        statusText.textContent = `جاري إرسال الأمر (${command})...`;
      }

      try {
        const response = await fetch("APi_EndPoints/control.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify({ command })
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
          if (statusText) {
            statusText.textContent = result.message || "فشل تحديث التحكم.";
          }
          return;
        }

        if (statusText) {
          statusText.textContent = result.message;
        }

        const playGolfEl = document.getElementById("playGolfValue");
        if (playGolfEl && result.state && result.state.AIpred) {
          playGolfEl.textContent = result.state.AIpred;
        }
      } catch (error) {
        if (statusText) {
          statusText.textContent = "حدث خطأ أثناء الاتصال بـ api/control.php.";
        }
      }
    });
  });
}