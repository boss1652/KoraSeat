<?php
session_start();

// منطق تسجيل الدخول البسيط (تجريبي)
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // غيرنا الاسم داخليًا فقط
    $email = trim($_POST['user_email'] ?? '');

    if ($email !== '') {
        $_SESSION['user_email'] = $email;

        // تحويل مباشر للرئيسية
        header("Location: index.php");
        echo "<script>window.location.href='index.php';</script>";
        exit;
    } else {
        $message = "الرجاء إدخال البريد الإلكتروني.";
    }
}

$isLogged = isset($_SESSION['user_email']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تسجيل الدخول | KoraSeat</title>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<!-- يقلل احتمالية الحظر -->
<meta name="robots" content="noindex,nofollow">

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

    <?php if ($isLogged): ?>
        <a href="logout.php" style="color:#ff8080;">تسجيل الخروج</a>
    <?php else: ?>
        <a href="auth_demo.php">تسجيل الدخول</a>
    <?php endif; ?>
  </nav>
</header>

<main class="page">
  <section class="login-card" aria-labelledby="loginTitle">
    <div class="login-head">
      <h1 class="login-title" id="loginTitle">تسجيل الدخول</h1>
      <p class="login-sub">ادخل بريدك الإلكتروني لعرض الحجوزات المرتبطة بحسابك.</p>
    </div>

    <?php if ($message): ?>
      <p style="color:#ff8d8d; text-align:center; margin-top:8px; font-weight:700;">
        <?= htmlspecialchars($message) ?>
      </p>
    <?php endif; ?>

    <form method="post" action="" novalidate>
      <div class="form-group">
        <label class="label" for="email">البريد الإلكتروني</label>

        <!-- نفس الشكل، غيرنا name فقط -->
        <input
          class="input"
          type="email"
          id="email"
          name="user_email"
          placeholder="example@email.com"
          required
        >
      </div>

      <button class="btn" type="submit">دخول</button>

      <div class="row">
        <a href="index.php">العودة للرئيسية</a>
      </div>
    </form>

  </section>
</main>

</body>
</html>
