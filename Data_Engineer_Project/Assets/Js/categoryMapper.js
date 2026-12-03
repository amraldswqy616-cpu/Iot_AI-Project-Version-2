// js/categoryMapper.js - تحويل قيم الحساسات إلى Categories

function mapSensorRowToCategories(row) {
  const ldr = String(row.LDR ?? "").toUpperCase();
  const rain = Number(row.Rain ?? 9999);
  const tm = Number(row.Temp ?? 0);
  const hum = Number(row.Humidity ?? 0);
  const wind = Number(row.Wind ?? 0);

  // 1. Outlook (لو LDR قريب من 0 أو LOW اعتبره Sunny حسب منطقك، وعدّل الشرط لو أردت)
  let outlook = "";
  if (ldr === "0" || ldr === "LOW") {
    outlook = "Sunny";
  } else if (rain < 3000) {
    outlook = "Rainy";
  } else {
    outlook = "Overcast";
  }

  // 2. Temperature
  let temperature = "";
  if (tm <= 5) {
    temperature = "Cool";
  } else if (tm <= 35) {
    temperature = "Mild";
  } else {
    temperature = "Hot";
  }

  // 3. Humidity
  let humidity = "";
  if (hum <= 60) {
    humidity = "Normal";
  } else {
    humidity = "High";
  }

  // 4. Windy
  let windy = "";
  if (wind <= 1500) {
    windy = "False";
  } else {
    windy = "True";
  }

  // 5. Play Golf (تبقى فارغة حتى إضافة نموذج Naive Bayes)
  const playGolf = "";

  return {
    outlook,
    temperature,
    humidity,
    windy,
    playGolf
  };
}