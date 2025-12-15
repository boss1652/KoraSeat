<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require 'connect.php';

// التحقق من تسجيل الدخول
$isLogged = isset($_SESSION['user_email']);
$userEmail = $isLogged ? $_SESSION['user_email'] : null;

// جلب اسم المباراة من الرابط
$match = $_GET['match'] ?? 'مباراة بدون اسم';
$message = $error = "";

// معالجة البيانات عند إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $seat_label = $_POST['seat_label'] ?? '';
    $match_name = $_POST['match_name'] ?? $match;

    if (!$username || !$phone || !$seat_label) {
        $error = "الرجاء تعبئة الاسم والجوال واختيار مقعد.";
    } elseif (!$isLogged) {
        $error = "الرجاء تسجيل الدخول قبل تأكيد الحجز.";
    } else {
        $stmt = $conn->prepare("INSERT INTO bookings (match_name, seat_label, username, phone, user_email) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $match_name, $seat_label, $username, $phone, $userEmail);

        if ($stmt->execute()) {
            header("Location: mybookings.php");
            exit;
        } else {
            $error = "خطأ أثناء الحفظ في قاعدة البيانات.";
        }
        $stmt->close();
    }
}

// جلب المقاعد المحجوزة للمباراة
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
    <title>حجز مقعد المباراة | KoraSeat</title>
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

        h1 { margin-top: 30px; color: #ffd54f;
                  font-size: 35px;
}
        p { color: #ccc; margin-bottom: 20px; 
                  font-size: 20px;
}

        .booking-container {
          display: flex;
          justify-content: center;
          gap: 30px;
          margin: 30px auto;
          max-width: 1300px;
          align-items: flex-start;
        }

        .stadium, .booking-form {
          background: #10172b;
          padding: 20px;
          border-radius: 15px;
          border: 1px solid #252c3f;
        }

        .stadium {
          flex: 2;
          height: 600px;
          min-width: 700px;
          overflow: auto;
        }

        .booking-form {
          flex: 1;
          min-width: 300px;
          text-align: right;
          padding: 25px;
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

        .seat:hover { background-color: #ffd54f; transform: scale(1.2); }
        .seat.selected { background-color: #ffb300; }
        .seat.booked { background-color: #555; cursor: not-allowed; }

        label { color: #ddd; display: block; margin-top: 10px; }

        input {
          display: block;
          width: 100%;
          padding: 10px;
          border-radius: 8px;
          background: #0b1020;
          border: 1px solid #333;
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

        button:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.4); }

        .legend { margin-top: 15px; font-size: 14px; }
        .legend span { width: 15px; height: 15px; display: inline-block; margin-left: 5px; border-radius: 3px; vertical-align: middle; }
        .free { background: #1b2440; }
        .selected-color { background: #ffb300; }
        .booked-color { background: #555; }

        .notice {
          font-size: 13px;
          color: #cccccc;
          text-align: center;
          margin-bottom: 10px;
        }
    </style>
</head>
<body>

<!-- ✅ الهيدر صار نفس صفحة تعديل الحجز -->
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

<h1>احجز مكانك وكن جزءًا من أجواء المباراة!</h1>
<p>اختر مقعدك من الخريطة ثم أدخل بياناتك لتأكيد الحجز</p>

<div class="booking-container">
    <div class="stadium">
        <div class="seat-map"></div>
        <p id="seatInfo">لم يتم اختيار مقعد بعد</p>
        <div class="legend">
            <span class="free"></span> متاح
            <span class="selected-color"></span> مقعدك
            <span class="booked-color"></span> محجوز
        </div>
    </div>

    <div class="booking-form">
        <h2>نموذج تأكيد الحجز<br><small><?= htmlspecialchars($match) ?></small></h2>

        <?php if (!$isLogged): ?>
          <p class="notice">
            تقدر تختار مقعدك الحين، لكن لازم
            <a href="auth_demo.php" style="color:#ffd54f;">تسجّل دخول</a>
            قبل تأكيد الحجز.
          </p>
        <?php endif; ?>

        <?php if ($message): ?>
          <p style="color:#9be47c; text-align:center;"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
          <p style="color:#ff8080; text-align:center;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form id="reserveForm" method="post">
            <input type="hidden" name="match_name" value="<?= htmlspecialchars($match) ?>">

            <label for="username">الاسم الكامل:</label>
            <input type="text" id="username" name="username" required>

            <label for="phone">رقم الجوال:</label>
            <input type="tel" id="phone" name="phone" placeholder="05XXXXXXXX" required>

            <label for="seat_input">رقم المقعد:</label>
            <input type="text" id="seat_input" name="seat_label" readonly placeholder="اختر مقعداً من الخريطة">

            <button type="submit">تأكيد الحجز</button>
        </form>
    </div>
</div>

<script>
    const bookedSeats = <?= json_encode($bookedSeats, JSON_UNESCAPED_UNICODE) ?>;
    const seatMap = document.querySelector(".seat-map");
    const seatInfo = document.getElementById("seatInfo");
    const seatInput = document.getElementById("seat_input");
    let selectedSeat = null;

    if (seatMap) {
        const rows = 100, cols = 100;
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

                const seatLabel = `منطقة ${zone.zone} (${zone.desc}) - صف ${r} ، مقعد ${c}`;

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

            seatInfo.textContent = `اخترت ${seatLabel}`;
            seatInput.value = seatLabel;
        });
    }

    const form = document.getElementById("reserveForm");
    if (form) {
        form.addEventListener("submit", (e) => {
            if (!seatInput.value.trim()) {
                e.preventDefault();
                alert("الرجاء اختيار مقعد قبل تأكيد الحجز");
            }
        });
    }
</script>

</body>
</html>
