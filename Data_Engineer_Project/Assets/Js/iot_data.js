// js/iotData.js - عرض التصنيفات ورسم Wind Speed و Temperature لآخر 20 قراءة

let windChartInstance = null;
let tempChartInstance = null;

function formatShortTime(dateString) {
  if (!dateString) return "";
  const parts = String(dateString).split(" ");
  return parts[1] ? parts[1] : dateString;
}

async function loadIoTData() {
  const dataSection = document.getElementById("dataSection");
  if (!dataSection) return;

  dataSection.innerHTML = `<p style="text-align:center; padding:16px;">جاري تحميل البيانات ورسم المخططات...</p>`;

  try {
    const [response, controlResponse] = await Promise.all([
      fetch("APi_EndPoints/get_data.php"),
      fetch("APi_EndPoints/control.php").catch(() => null)
    ]);
    const result = await response.json();
    const controlResult = controlResponse && controlResponse.ok ? await controlResponse.json().catch(() => null) : null;

    if (!response.ok || !result.success) {
      dataSection.innerHTML = `<p style="color:#b00020; text-align:center;">${result.message || "تعذر جلب البيانات"}</p>`;
      return;
    }

    const latestFirstRows = result.data || [];

    if (latestFirstRows.length === 0) {
      dataSection.innerHTML = `<p style="text-align:center; padding:16px;">لا توجد بيانات في قاعدة البيانات لعرضها.</p>`;
      return;
    }

    const newestRow = latestFirstRows[0];
    const categories = mapSensorRowToCategories(newestRow);
    if (controlResult && controlResult.success && controlResult.state && controlResult.state.AIpred) {
      categories.playGolf = controlResult.state.AIpred;
    }

    // عكس الترتيب ليصبح الوقت من الأقدم للأحدث من اليسار لليمين
    const chartRows = [...latestFirstRows].reverse();
    const labels = chartRows.map((r) => formatShortTime(r.MyTime));
    const windValues = chartRows.map((r) => Number(r.Wind ?? 0));
    const tempValues = chartRows.map((r) => Number(r.Temp ?? 0));

    dataSection.innerHTML = `
      <div style="display:flex; flex-wrap:wrap; gap:22px; align-items:flex-start; margin-bottom:28px;">
        <div style="text-align:center;">
          <div style="font-weight:700; font-size:15px;">Outlook</div>
          <div style="font-size:14px; color:#222;">${categories.outlook}</div>
        </div>
        <div style="text-align:center;">
          <div style="font-weight:700; font-size:15px;">Temperature</div>
          <div style="font-size:14px; color:#222;">${categories.temperature}</div>
        </div>
        <div style="text-align:center;">
          <div style="font-weight:700; font-size:15px;">Humidity</div>
          <div style="font-size:14px; color:#222;">${categories.humidity}</div>
        </div>
        <div style="text-align:center;">
          <div style="font-weight:700; font-size:15px;">Windy</div>
          <div style="font-size:14px; color:#222;">${categories.windy}</div>
        </div>
        <div style="text-align:center;">
          <div style="font-weight:700; font-size:15px;">Play Golf</div>
          <div id="playGolfValue" style="font-size:14px; color:#222; min-height:18px;">${categories.playGolf}</div>
        </div>
      </div>

      <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(290px, 1fr)); gap:24px;">
        <div>
          <h4 style="text-align:center; margin-bottom:10px; font-weight:600;">Wind Speed</h4>
          <canvas id="windSpeedChart" height="130"></canvas>
        </div>
        <div>
          <h4 style="text-align:center; margin-bottom:10px; font-weight:600;">Temperature</h4>
          <canvas id="temperatureChart" height="130"></canvas>
        </div>
      </div>
    `;

    if (windChartInstance) windChartInstance.destroy();
    if (tempChartInstance) tempChartInstance.destroy();

    const windCtx = document.getElementById("windSpeedChart").getContext("2d");
    windChartInstance = new Chart(windCtx, {
      type: "line",
      data: {
        labels,
        datasets: [
          {
            label: "Speed",
            data: windValues,
            borderColor: "#1f77b4",
            borderWidth: 2,
            pointRadius: 1.5,
            fill: false,
            tension: 0.1
          }
        ]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
          x: { title: { display: true, text: "Time" } },
          y: { title: { display: true, text: "Speed" }, beginAtZero: true }
        }
      }
    });

    const tempCtx = document.getElementById("temperatureChart").getContext("2d");
    tempChartInstance = new Chart(tempCtx, {
      type: "line",
      data: {
        labels,
        datasets: [
          {
            label: "Celsius (°C)",
            data: tempValues,
            borderColor: "#1f77b4",
            borderWidth: 2,
            pointRadius: 1.5,
            fill: false,
            tension: 0.1
          }
        ]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
          x: { title: { display: true, text: "Time" } },
          y: { title: { display: true, text: "Celsius (°C)" } }
        }
      }
    });
  } catch (error) {
    dataSection.innerHTML = `<p style="color:#b00020; text-align:center;">حدث خطأ أثناء تحميل بيانات IoT Data</p>`;
  }
}