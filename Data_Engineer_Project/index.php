<?php
// index.php - الصفحة الرئيسية للوحة التحكم والمراقبة
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>IoT Control Dashboard</title>
  <link rel="stylesheet" href="Assets/Css/Style.css"/>
</head>
<body>
  <main class="dashboard-container">
    <h1 class="main-title">IoT Control</h1>

    <!-- شريط التبديل بين عرض البيانات والتحكم -->
    <nav class="tabs-bar" aria-label="Dashboard Sections">
      <button type="button" id="tabDataBtn" class="tab-btn tab-data" data-section="dataSection">
        IoT Data
      </button>
      <button type="button" id="tabControlBtn" class="tab-btn tab-control active" data-section="controlSection">
        IoT Control
      </button>
    </nav>

    <!-- قسم التحكم (الافتراضي كما في الرسم) -->
    <section id="controlSection" class="section-panel active">
      <div class="control-buttons">
        <button type="button" class="ctrl-btn btn-red" data-command="RED">Red</button>
        <button type="button" class="ctrl-btn btn-green" data-command="GREEN">Green</button>
        <button type="button" class="ctrl-btn btn-blue" data-command="BLUE">Blue</button>
        <button type="button" class="ctrl-btn btn-ai" data-command="AI_PREDICTION">AI<br />Model</button>
      </div>



      <div id="statusBox" class="status-box">
        <strong>Current Status:</strong> <span id="statusText">Ready. Select a control mode.</span>
      </div>
    </section>

    <!-- قسم عرض بيانات الحساسات -->
    <section id="dataSection" class="section-panel">
      <div class="data-placeholder">
        <h3>IoT Data Visualization</h3>
        <p>Sensor readings retrieved from SQL via PHP will be displayed here (charts &amp; live values).</p>
      </div>
    </section>
  </main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="Assets/Js/categoryMapper.js"></script>
<script src="Assets/Js/tabs.js"></script>
<script src="Assets/Js/iot_data.js"></script>
<script src="Assets/Js/iot_control.js"></script>
<script src="Assets/Js/main.js"></script>
</body>
</html>



