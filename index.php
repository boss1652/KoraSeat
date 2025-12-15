<?php
session_start();
$isLogged = isset($_SESSION['user_email']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>KickSeat - حجز مقاعد المباريات</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- الهيدر -->
   <header class="main-header">
      <div class="logo">
        <img src="logo.png" alt="KoraSeat Logo">
      </div>

      <nav class="nav">
        <a href="index.php" class="active">الرئيسية</a>
        <a href="matches.php">المباريات</a>
        <a href="mybookings.php">حجوزاتي</a>

        <?php if ($isLogged): ?>
            <a href="logout.php" style="color:#ff8080;">تسجيل الخروج</a>
        <?php else: ?>
        <a href="auth_demo.php">تسجيل الدخول</a>
        <?php endif; ?>
      </nav>
    </header>

    <main>
        <!-- قسم الهيرو (هنا الفيديو الخلفية) -->
        <section class="hero">
            <video 
                class="hero-video"
                autoplay
                muted
                loop
                playsinline   <!-- مهم للجوال وللسماح بالتشغيل التلقائي -->
            >
                <source src="video.mp4" type="video/mp4">
                متصفحك لا يدعم تشغيل الفيديو.
            </video>

            <div class="hero-content">
                <h1>احجز مقعدك وشجّع فريقك المفضل </h1>
                <p>
                    موقع بسيط لحجز مقاعد مباريات كرة القدم.
                    اختر المباراة، اختر الكرسي، واطبع تذكرتك بكل سهولة.
                </p>
                <a href="matches.php" class="primary-btn">عرض المباريات</a>
            </div>
        </section>

        <!-- قسم المميزات -->
        <section class="features">
            <h2>ليش نستخدم موقعنا؟</h2>
            <div class="features-grid">
                <div class="feature-box">
                    <h3>واجهة بسيطة</h3>
                    <p>واجهة سهلة وسريعة تخليك تحجز بثواني بدون أي تعقيد!</p>
                </div>
                <div class="feature-box">
                    <h3>حجز المقاعد</h3>
                    <p>نظام حجز ذكي يتيح لك اختيار مقعدك بدقة قبل بدء المباراة.</p>
                </div>
                <div class="feature-box">
                    <h3>إدارة الحجوزات</h3>
                    <p>تحكّم بكل حجوزاتك بسهولة — أضف، عدّل، أو احذف بضغطة زر!</p>
                </div>
            </div>
        </section>
    </main>

    <!-- الفوتر -->
    

    <script src="script.js"></script>

    <!-- سكربت بسيط للتأكد من تشغيل الفيديو تلقائياً -->
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const vid = document.querySelector('.hero-video');
        if (vid) {
          vid.muted = true; // تأكيد كتم الصوت
          const playPromise = vid.play();
          if (playPromise !== undefined) {
            playPromise.catch(function (err) {
              console.log('المتصفح منع التشغيل التلقائي:', err);
            });
          }
        }
      });
    </script>

</body>
</html>
