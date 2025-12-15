<?php
session_start();
require 'connect.php';

// التحقق من أن المستخدم مسجل الدخول
if (!isset($_SESSION['user_email'])) {
    echo "الرجاء تسجيل الدخول أولاً.";
    exit;
}

// التحقق من أن المعرف موجود
if (isset($_GET['booking_id'])) {
    $bookingId = (int) $_GET['booking_id'];

    // إعداد الاستعلام لحذف الحجز
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ? AND user_email = ?");
    $stmt->bind_param("is", $bookingId, $_SESSION['user_email']);

    // تنفيذ الاستعلام
    if ($stmt->execute()) {
        echo "تم إلغاء الحجز بنجاح.";
    } else {
        echo "حدث خطأ أثناء إلغاء الحجز.";
    }

    $stmt->close();
} else {
    echo "لم يتم تحديد الحجز.";
}
?>
