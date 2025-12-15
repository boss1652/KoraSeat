<?php
// تفعيل عرض الأخطاء (مفيد حالياً للتجربة، ممكن تشيلينه بعدين)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require 'connect.php';

// هل المستخدم مسجّل دخول؟
$isLogged  = isset($_SESSION['user_email']);
$userEmail = $isLogged ? $_SESSION['user_email'] : null;

// متغيرات للرسائل
$message = "";
$error   = "";

// جلب الحجز بناءً على معرف الحجز
if (isset($_GET['booking_id'])) {
    $bookingId = $_GET['booking_id'];
    
    // استعلام لجلب بيانات الحجز
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ? AND user_email = ?");
    $stmt->bind_param("is", $bookingId, $userEmail);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $booking = $result->fetch_assoc();
        $match = $booking['match_name']; // المباراة المحجوزة
        $seatLabel = $booking['seat_label']; // المقعد المحجوز
        $username = $booking['username'];
        $phone = $booking['phone'];
    } else {
        $error = "لا يمكن العثور على الحجز.";
    }
} else {
    $error = "معرف الحجز غير موجود.";
}

// معالجة الفورم عند الإرسال
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username   = $_POST['username'] ?? '';
    $phone      = $_POST['phone'] ?? '';
    $seat_label = $_POST['seat_label'] ?? '';
    $match_name = $_POST['match_name'] ?? $match;

    // التحقق من تعبئة الحقول
    if (!$username || !$phone || !$seat_label) {
        $error = "الرجاء تعبئة الاسم والجوال واختيار مقعد.";
    }
    // لو مو مسجل دخول → ما نحفظ ونطّلع له رسالة
    elseif (!$isLogged) {
        $error = "الرجاء تسجيل الدخول قبل تأكيد التعديل.";
    }
    // كل شيء تمام + مسجّل دخول → نحدث في قاعدة البيانات
    else {
        $stmt = $conn->prepare(
            "UPDATE bookings SET match_name = ?, seat_label = ?, username = ?, phone = ? WHERE id = ? AND user_email = ?"
        );
        $stmt->bind_param("ssssds", $match_name, $seat_label, $username, $phone, $bookingId, $userEmail);

        if ($stmt->execute()) {
            // ✅ نجاح التعديل → نوجّه المستخدم مباشرة لصفحة حجوزاتي
            $stmt->close();
            header("Location: mybookings.php");
            exit;
        } else {
            $error = "حدث خطأ أثناء تحديث الحجز في قاعدة البيانات: " . $conn->error;
            $stmt->close();
        }
    }
}

//  نجيب كل المقاعد المحجوزة لهذي المباراة (أيًا كان صاحبها)
$bookedSeats = [];
if ($match !== 'مباراة بدون اسم') {
    $stmtSeats = $conn->prepare("SELECT seat_label FROM bookings WHERE match_name = ?");
    $stmtSeats->bind_param("s", $match);
    $stmtSeats->execute();
    $resSeats = $stmtSeats->get_result();
    while ($row = $resSeats->fetch_assoc()) {
        $bookedSeats[] = $row['seat_label'];
    }
    $stmtSeats->close();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل الحجز | KoraSeat</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
          font-family: 'Cairo', sans-serif;
          background: #0b1020;
          color: #fff;
          margin: 0;
          padding: 0;
          text-align: center;
        }

        h1 {
          font-size: 35px;
          margin-top: 30px;
          color: #ffd54f;
        }

        p {
          font-size: 20px;
          color: #ccc;
          margin-bottom: 20px;
        }

        .booking-container {
          display: flex;
          flex-wrap: wrap;
          justify-content: center;
          gap: 30px;
          margin: 30px auto;
          max-width: 1300px;
          align-items: flex-start;
        }

        .stadium {
          flex: 2;
          background: #10172b;
          padding: 20px;
          border-radius: 15px;
          border: 1px solid #252c3f;
          overflow: auto;
          height: 600px;
          min-width: 700px;
        }

        .seat-map {
          display: grid;
          grid-template-columns: repeat(100, 10px);
          gap: 2px;
          justify-content: center;
        }

        .seat {
          width: 10px;
          height: 10px;
          background-color: #1b2440;
          border-radius: 2px;
          cursor: pointer;
          transition: 0.1s;
        }

        .seat:hover {
          background-color: #ffd54f;
          transform: scale(1.2);
        }

        .seat.selected {
          background-color: #ffb300;
        }

        .seat.booked {
          background-color: #555;
          cursor: not-allowed;
        }

        .booking-form {
          flex: 1;
          background: #10172b;
          border-radius: 15px;
          border: 1px solid #252c3f;
          padding: 25px;
          text-align: right;
          min-width: 300px;
        }

        .booking-form h2 {
                      font-size: 25px;

          color: #ffd54f;
          margin-bottom: 10px;
          text-align: center;
        }

        .notice {
          font-size: 13px;
          color: #cccccc;
          text-align: center;
          margin-bottom: 10px;
        }

        label {
          display: block;
          margin-top: 10px;
          color: #ddd;
        }

        input {
          width: 100%;
          padding: 10px;
          border-radius: 8px;
          border: 1px solid #333;
          background: #0b1020;
          color: #fff;
          margin-top: 5px;
          margin-bottom: 10px;
        }

        button {
          background: linear-gradient(90deg, #ffd54f, #ffb300);
          border: none;
          padding: 12px 30px;
          border-radius: 30px;
          color: #000;
          font-weight: bold;
          cursor: pointer;
          width: 100%;
          transition: 0.3s;
          font-size: 16px;
        }

        button:hover {
          transform: translateY(-2px);
          box-shadow: 0 4px 10px rgba(0,0,0,0.4);
        }

        .legend {
          margin-top: 15px;
          font-size: 14px;
        }

        .legend span {
          display: inline-block;
          width: 15px;
          height: 15px;
          margin-left: 5px;
          vertical-align: middle;
          border-radius: 3px;
        }

        .free { background: #1b2440; }
        .selected-color { background: #ffb300; }
        .booked-color { background: #555; }
    </style>
</head>
<body>

    <!--  الهيدر -->
    <header class="main-header">
      <div class="logo">
        <img src="logo.png" alt="KoraSeat Logo">
      </div>

      <nav class="nav">
        <a href="index.php">الرئيسية</a>
        <a href="matches.php">المباريات</a>
        <a href="mybookings.php">حجوزاتي</a>

        <?php if ($isLogged): ?>
            <a href="logout.php" style="color:#ff8080;">تسجيل الخروج</a>
        <?php else: ?>
        <a href="auth_demo.php">تسجيل الدخول</a>
        <?php endif; ?>
      </nav>
    </header>

    <h1>تعديل حجزك</h1>
    <p>اختر مقعدك المعدل من الخريطة ثم أدخل بياناتك لتأكيد التعديل</p>

    <div class="booking-container">
        <!-- خريطة الاستاد -->
        <div class="stadium">
          <div class="seat-map"></div>
          <p id="seatInfo">لم يتم اختيار مقعد بعد</p>
          <div class="legend">
            <span class="free"></span> متاح
            <span class="selected-color"></span> مقعدك
            <span class="booked-color"></span> محجوز
          </div>
        </div>

        <!-- نموذج الحجز -->
        <div class="booking-form">
          <h2>نموذج تعديل الحجز<br><small><?= htmlspecialchars($match) ?></small></h2>

          <?php if (!$isLogged): ?>
            <p class="notice">
                تقدر تختار مقعدك الحين، لكن لازم
                <a href="login.php" style="color:#ffd54f;">تسجّل دخول</a>
                قبل ما يتأكد التعديل وينربط بحسابك.
            </p>
          <?php endif; ?>

          <?php if ($message): ?>
            <p style="color:#9be47c; text-align:center;"><?= htmlspecialchars($message) ?></p>
          <?php endif; ?>

          <?php if ($error): ?>
            <p style="color:#ff8080; text-align:center;"><?= htmlspecialchars($error) ?></p>
          <?php endif; ?>

          <form id="reserveForm" method="post" action="">
            <!-- نرسل اسم المباراة مع الطلب -->
            <input type="hidden" name="match_name" value="<?= htmlspecialchars($match) ?>">

            <label for="username">الاسم الكامل:</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" required>

            <label for="phone">رقم الجوال:</label>
            <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>" placeholder="05XXXXXXXX" required>

            <label for="seat_input">رقم المقعد:</label>
            <input type="text" id="seat_input" name="seat_label" readonly value="<?= htmlspecialchars($seatLabel) ?>" placeholder="اختر مقعداً من الخريطة">

            <button type="submit">تأكيد التعديل </button>
          </form>
        </div>
    </div>

    <script>
        //  المقاعد المحجوزة جايين من PHP كـ Array
        const bookedSeats = <?= json_encode($bookedSeats, JSON_UNESCAPED_UNICODE) ?>;

        // خريطة المقاعد
        const seatMap   = document.querySelector(".seat-map");
        const seatInfo  = document.getElementById("seatInfo");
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

              // نفس النص اللي نخزنه في قاعدة البيانات
              const seatLabel = `منطقة ${zone.zone} (${zone.desc}) - صف ${r} ، مقعد ${c}`;

              //  لو هذا المقعد موجود في bookedSeats → نخليه محجوز (رمادي)
              if (bookedSeats.includes(seatLabel)) {
                seat.classList.add("booked");
              }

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

            if (seatInfo) seatInfo.textContent = ` اخترت ${seatLabel}`;
            if (seatInput) seatInput.value = seatLabel;
          });
        }

        // التحقق قبل إرسال الفورم (يفكّنا من حجز بدون مقعد)
        const form = document.getElementById("reserveForm");
        if (form) {
          form.addEventListener("submit", (e) => {
            if (!seatInput.value.trim()) {
              e.preventDefault();
              alert("الرجاء اختيار مقعد قبل تأكيد التعديل ");
            }
          });
        }
    </script>

</body>
</html>
