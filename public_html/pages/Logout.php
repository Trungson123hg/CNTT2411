<?php
session_start();
session_destroy(); // Xóa session
header("Location: ../FuturePhone.php"); // Nếu Logout.php trong pages/
exit();
?>