<?php
session_start();
require 'connect.php';

$result = null;

if (isset($_SESSION['user_email'])) {
    $userEmail = $_SESSION['user_email'];

    // استعلام لاسترجاع الحجوزات المرتبطة بالمستخدم
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE user_email = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $userEmail);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حجوزاتي | KoraSeat</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* وضع الـ CSS هنا كما هو */
    </style>
</head>
<body>

<header class="main-header">
    <div class="logo">
        <img src="logo.png" alt="KoraSeat Logo">
    </div>
    <nav class="nav">
        <a href="index.php">الرئيسية</a>
        <a href="matches.php">المباريات</a>
        <a href="mybookings.php">حجوزاتي</a>
        <?php if (isset($_SESSION['user_email'])): ?>
            <a href="logout.php" style="color:#ff8080;">تسجيل الخروج</a>
        <?php else: ?>
        <a href="auth_demo.php">تسجيل الدخول</a>
        <?php endif; ?>
    </nav>
</header>

<section class="bookings-page">
    <h1>جاهز للمباراة؟ </h1>
    <p>شوف حجوزاتك، وتأكد من مكانك قبل صافرة البداية!</p>

    <div class="booking-filters">
        <button class="filter-btn active" data-filter="all">الكل</button>
        <button class="filter-btn" data-filter="paid">حجوزات مدفوعة</button>
        <button class="filter-btn" data-filter="pending">طلبات بانتظار التأكيد</button>
    </div>

    <?php if (!isset($_SESSION['user_email'])): ?>
        <p style="color:#ccc; margin-top:20px;">
            الرجاء <a href="auth_demo.php" style="color:#ffd54f;">تسجيل الدخول</a> لمشاهدة حجوزاتك.
        </p>
    <?php else: ?>
        <div class="bookings-grid">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <?php $status = $row['status'] ?: 'paid'; ?>
                    <div class="booking-card" data-status="<?= htmlspecialchars($status) ?>">
                        <h2><?= htmlspecialchars($row['match_name']) ?></h2>
                        <div class="booking-meta">
                            <span> الاسم: <?= htmlspecialchars($row['username']) ?></span>
                            <span> الجوال: <?= htmlspecialchars($row['phone']) ?></span>
                            <span> المقعد: <?= htmlspecialchars($row['seat_label']) ?></span>
                            <span> تاريخ الحجز: <?= htmlspecialchars($row['created_at']) ?></span>
                        </div>

                        <span class="booking-status <?= $status === 'pending' ? 'status-pending' : 'status-paid' ?>">
                            <?= $status === 'pending' ? '⏳ بانتظار التأكيد' : '✅ مدفوع ومؤكد' ?>
                        </span>

                        <div class="booking-actions">
                            <!-- تعديل الحجز - تغيير الرابط إلى edit_booking.php مع معرف الحجز -->
                            <a href="edit_booking.php?booking_id=<?= htmlspecialchars($row['id']) ?>" class="btn-edit">تعديل الحجز</a>
                            <button class="btn-cancel" data-booking-id="<?= htmlspecialchars($row['id']) ?>">إلغاء الحجز</button>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="grid-column:1 / -1; color:#ccc;">لا توجد حجوزات حالياً.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<script>
    // جافا سكربت لمعالجة الفلاتر
    const filterButtons = document.querySelectorAll(".filter-btn");
    const bookingCards = document.querySelectorAll(".booking-card");

    filterButtons.forEach(btn => {
        btn.addEventListener("click", () => {
            const filter = btn.dataset.filter;

            filterButtons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            bookingCards.forEach(card => {
                const status = card.dataset.status;
                card.style.display = (filter === "all" || status === filter) ? "block" : "none";
            });
        });
    });

    // إضافة وظيفة إلغاء الحجز عبر الزر
    document.querySelectorAll('.btn-cancel').forEach(button => {
        button.addEventListener('click', function() {
            const bookingId = this.getAttribute('data-booking-id');
            const bookingCard = this.closest('.booking-card'); // العنصر الذي يحتوي على الحجز

            // إرسال طلب AJAX لحذف الحجز
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'cancel_booking.php?booking_id=' + bookingId, true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    // إذا تمت عملية الحذف بنجاح، إزالة البطاقة من الواجهة
                    bookingCard.remove();
                } else {
                    alert("حدث خطأ أثناء إلغاء الحجز.");
                }
            };
            xhr.send();
        });
    });
</script>

</body>
</html>
