<?php
session_start();

// نحذف كل بيانات الجلسة
session_unset();
session_destroy();

// لو فيه كوكي للسشن نحذفها بعد (احتياطي)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// نحول المستخدم للرئيسية
header("Location: index.php");
exit();
?>
