<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>FuturePhone - Đăng ký</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../../../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/Register.css">
</head>
<body>

<header>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <div class="logo">FuturePhone</div>
    <nav>
        <a href="../FuturePhone.php">Home</a>
    </nav>
</header>

<div class="container">
    <div class="form-box">
        <h2>Đăng ký tài khoản</h2>

            <?php if(isset($_GET['error'])): ?>
            <p style="color:red; text-align:center; margin-bottom:10px;">
                <?php
                    if($_GET['error']=="exist") echo "Tên tài khoản đã tồn tại";
                    if($_GET['error']=="password") echo "Mật khẩu không hợp lệ hoặc không khớp (≥6 ký tự)";
                    if($_GET['error']=="empty") echo "Vui lòng nhập đầy đủ thông tin";
                    if($_GET['error']=="gmail") echo "Gmail phải kết thúc bằng @gmail.com";
                    if($_GET['error']=="sdt") echo "Số điện thoại phải đủ 10 số";
                ?>
            </p>
            <?php endif; ?>

        <!-- FORM -->
        <form action="../api/register.php" method="POST">

            <label>Tên đăng nhập</label>
            <input type="text" name="username" required>

            <label>Số điện thoại</label>
            <input type="text" name="sdt" required>

            <label>Địa chỉ</label>
            <input type="text" name="diachi" required>

            <label>Gmail</label>
            <input type="text" name="gmail" required>

            <label>Mật khẩu</label>
            <input type="password" name="password" required>

            <label>Nhập lại mật khẩu</label>
            <input type="password" name="repassword" required>

            <button type="submit">Đăng ký</button>

        </form>
    </div>
</div>

<footer>
    © 2026 FuturePhone
</footer>

<!-- Bootstrap JS -->
<script src="../../../bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>