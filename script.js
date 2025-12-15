// زر "عرض المباريات"
const viewBtn = document.getElementById("viewMatchesBtn");
if (viewBtn) {
  viewBtn.addEventListener("click", () => {
    window.location.href = "matches.html";
  });
}

// خريطة المقاعد
const seatMap = document.querySelector(".seat-map");
const seatInfo = document.getElementById("seatInfo");
const seatInput = document.getElementById("seat_input");
let selectedSeat = null;

if (seatMap) {
  const rows = 100;
  const cols = 100;
  seatMap.innerHTML = "";

  function getZone(col) {
    if (col <= 33) return { zone: "A", desc: "قريبة من الجهة اليسرى للملعب" };
    if (col <= 66) return { zone: "B", desc: "وسط الملعب - أمام المنصة" };
    return { zone: "C", desc: "قريبة من الجهة اليمنى للملعب" };
  }

  for (let r = 1; r <= rows; r++) {
    for (let c = 1; c <= cols; c++) {
      const seat = document.createElement("div");
      seat.classList.add("seat");
      seat.dataset.row = r;
      seat.dataset.col = c;
      const zone = getZone(c);
      seat.dataset.zone = zone.zone;
      seat.dataset.zoneDesc = zone.desc;
      if (Math.random() < 0.03) seat.classList.add("booked");
      seatMap.appendChild(seat);
    }
  }

  seatMap.addEventListener("click", (e) => {
    const seat = e.target;
    if (!seat.classList.contains("seat") || seat.classList.contains("booked")) return;

    if (selectedSeat) selectedSeat.classList.remove("selected");
    seat.classList.add("selected");
    selectedSeat = seat;

    const { row, col, zone, zoneDesc } = seat.dataset;
    const seatLabel = `منطقة ${zone} (${zoneDesc}) - صف ${row} ، مقعد ${col}`;

    if (seatInfo) seatInfo.textContent = `✅ اخترت ${seatLabel}`;
    if (seatInput) seatInput.value = seatLabel;
  });
}

// معالجة نموذج الحجز
const form = document.getElementById("reserveForm");
if (form) {
  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const name = document.getElementById("username").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const seat = document.getElementById("seat_input").value.trim();

    if (!seat) {
      alert("الرجاء اختيار مقعد قبل تأكيد الحجز 🪑");
      return;
    }

    alert(`🎟️ تم تأكيد الحجز بنجاح!\n\nالاسم: ${name}\nالجوال: ${phone}\n${seat}`);
    form.reset();
    if (seatInput) seatInput.value = "";
    if (seatInfo) seatInfo.textContent = "لم يتم اختيار مقعد بعد";
    if (selectedSeat) selectedSeat.classList.remove("selected");
  });
}

/* ✅ تشغيل فيديو الخلفية تلقائياً */
document.addEventListener("DOMContentLoaded", () => {
  const video = document.querySelector(".hero-video");
  if (video) {
    video.play().catch(() => {
      video.muted = true;
      video.play();
    });
  }
});
