<?php
$host = "sql111.infinityfree.com";      // MySQL Host Name
$user = "if0_40393131";                 // MySQL User Name
$pass = "KoraSeat2025";                 // الباسوورد اللي حطيتيه في الصورة
$db   = "if0_40393131_kickseat_db";     // MySQL DB Name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
?>
