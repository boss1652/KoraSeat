<?php
session_start();
$isLogged = isset($_SESSION['user_email']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المباريات القادمة | KoraSeat</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: #0b1020;
            color: #fff;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        .main-header {
            position: sticky;
            top: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            background: #050814;
            border-bottom: 1px solid #20263a;
            flex-direction: row-reverse;
        }
        .logo img {
            height: 45px;
        }
        .nav a:hover, .nav a.active {
            color: #ffd54f;
        }
        .hero-trophy img {
            width: 100px;
            margin: 3rem auto 1rem;
        }
        .section-title {
            font-size: 2rem;
            color: #ffd54f;
            margin-bottom: 1rem;
        }
        .matches-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 2rem;
            padding: 0 1rem 4rem;
        }
        .match-card {
            background: #10172b;
            border-radius: 12px;
            overflow: hidden;
            width: 20rem;
            transition: transform .2s, box-shadow .2s;
        }
        .match-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,.4);
        }
        .match-image img {
            width: 100%;
            max-height: 230px;
            object-fit: contain;
        }
        .match-info {
            padding: 1rem;
        }
        .match-info h2 {
            font-size: 1.25rem;
            color: #ffd54f;
            margin-bottom: 1rem;
        }
        .detail-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            margin-bottom: .5rem;
            font-size: 1rem;
            color: #ddd;
        }
        .small-icon {
            width: 1.375rem;
            height: 1.375rem;
        }
        .primary-btn {
            display: inline-block;
            padding: .5rem 1.5rem;
            background: linear-gradient(90deg, #ffd54f, #ffb300);
            color: #000;
            font-weight: bold;
            border-radius: 999px;
            text-decoration: none;
            transition: transform .1s, box-shadow .1s;
            margin-top: 1rem;
        }
        .primary-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,.4);
        }
        footer {
            background: #050814;
            border-top: 1px solid #20263a;
            color: #999;
            font-size: 1rem;
            padding: 1rem;
        }
    </style>
</head>
<body>

<header class="main-header">
    <div class="logo">
        <img src="logo.png" alt="KoraSeat Logo">
    </div>
    <nav class="nav">
        <a href="index.php">الرئيسية</a>
        <a href="matches.php" class="active">المباريات</a>
        <a href="mybookings.php">حجوزاتي</a>
        <?php if ($isLogged): ?>
            <a href="logout.php" style="color:#ff8080;">تسجيل الخروج</a>
        <?php else: ?>
        <a href="auth_demo.php">تسجيل الدخول</a>
        <?php endif; ?>
    </nav>
</header>

<div class="hero-trophy">
    <img src="trophy.png" alt="كأس البطولة">
</div>

<h1 class="section-title">المباريات القادمة</h1>
<p class="subtitle">اختَر من بين أقوى المباريات الأوروبية واستعد لتعيش أجواء كرة القدم العالمية</p>

<div class="matches-container">

    <!-- بطاقة مباراة 1 -->
    <div class="match-card">
        <div class="match-image">
            <img src="real-vs-barca.jpg" alt="ريال مدريد ضد برشلونة">
        </div>
        <div class="match-info">
            <h2>ريال مدريد vs برشلونة</h2>
            <div class="detail-row">
                <span>الدوري الإسباني</span>
                <img src="trophys.png" class="small-icon" alt="بطولة">
            </div>
            <div class="detail-row">
                <span>الأحد - 17 نوفمبر</span>
                <img src="calendar.png" class="small-icon" alt="التاريخ">
            </div>
            <div class="detail-row">
                <span>ملعب سانتياغو برنابيو - مدريد</span>
                <img src="location.png" class="small-icon" alt="الموقع">
            </div>
            <a href="reserve.php?match=ريال مدريد vs برشلونة" class="primary-btn">احجز الآن</a>
        </div>
    </div>

    <!-- بطاقة مباراة 2 -->
    <div class="match-card">
        <div class="match-image">
            <img src="city-vs-liverpool.jpg" alt="مانشستر سيتي ضد ليفربول">
        </div>
        <div class="match-info">
            <h2>مانشستر سيتي vs ليفربول</h2>
            <div class="detail-row">
                <span>الدوري الإنجليزي الممتاز</span>
                <img src="trophys.png" class="small-icon" alt="بطولة">
            </div>
            <div class="detail-row">
                <span>السبت - 16 نوفمبر</span>
                <img src="calendar.png" class="small-icon" alt="التاريخ">
            </div>
            <div class="detail-row">
                <span>ملعب الاتحاد - مانشستر</span>
                <img src="location.png" class="small-icon" alt="الموقع">
            </div>
            <a href="reserve.php?match=مانشستر سيتي vs ليفربول" class="primary-btn">احجز الآن</a>
        </div>
    </div>

    <!-- بطاقة مباراة 3 -->
    <div class="match-card">
        <div class="match-image">
            <img src="bayern-vs-psg.jpg" alt="بايرن ميونخ ضد باريس سان جيرمان">
        </div>
        <div class="match-info">
            <h2>بايرن ميونخ vs باريس سان جيرمان</h2>
            <div class="detail-row">
                <span>دوري أبطال أوروبا</span>
                <img src="trophys.png" class="small-icon" alt="بطولة">
            </div>
            <div class="detail-row">
                <span>الأربعاء - 20 نوفمبر</span>
                <img src="calendar.png" class="small-icon" alt="التاريخ">
            </div>
            <div class="detail-row">
                <span>ملعب أليانز أرينا - ميونخ</span>
                <img src="location.png" class="small-icon" alt="الموقع">
            </div>
            <a href="reserve.php?match=بايرن ميونخ vs باريس سان جيرمان" class="primary-btn">احجز الآن</a>
        </div>
    </div>

</div>



<script src="script.js"></script>
</body>
</html>
