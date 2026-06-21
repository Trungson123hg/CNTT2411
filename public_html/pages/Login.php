<!DOCTYPE html>
<html lang="vi">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FuturePhone Login</title>
<!-- Bootstrap CSS -->
<link rel="stylesheet" href="../../../bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../css/Login.css">
</head>

<?php
session_start();
include("../config/config.php");

if (isset($_GET['success'])) {
    echo "<script>alert('Đăng ký thành công!');</script>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    // Dùng prepared statement + SHA2
    $sql = "SELECT * FROM TaiKhoan 
            WHERE username = ? AND password = SHA2(?, 256)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        // Lưu session
        $_SESSION["username"] = $row["username"];
        $_SESSION["role"] = $row["role"];

        // Phân quyền
        if ($row["role"] == "admin") {
            header("Location: Admin.php");
        } else {
            header("Location: ../FuturePhone.php");
        }
        exit();

    } else {
        echo "<script>alert('Sai username hoặc password');</script>";
    }
}
?>

<body>

<div class="login-box">

    <h1>FuturePhone</h1>
    <p>Đăng nhập tài khoản</p>

    <form method="POST" autocomplete="off">

        <div class="input-box">
            <input type="text" name="username" placeholder="Tên đăng nhập" required>
        </div>

        <div class="input-box">
            <input type="password" name="password" placeholder="Mật khẩu" required>
        </div>

        <button class="login" type="submit">ĐĂNG NHẬP</button>
    </form>

    <a href="Register.php" class="register">ĐĂNG KÝ TÀI KHOẢN</a>

    <hr>
    <span>FuturePhone © 2026</span>

</div>

<!-- Bootstrap JS -->
<script src="../../../bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>