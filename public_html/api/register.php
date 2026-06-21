<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $sdt = trim($_POST['sdt']);
    $diachi = trim($_POST['diachi']);
    $gmail = trim($_POST['gmail']);
    $password = trim($_POST['password']);
    $repassword = trim($_POST['repassword']);

    // 1. Check rỗng
    if (empty($username) || empty($password) || empty($sdt) || empty($diachi) || empty($gmail)) {
        header("Location: ../pages/Register.php?error=empty");
        exit();
    }

    // 2. Check Gmail
    if (substr($gmail, -10) !== "@gmail.com") {
        header("Location: ../pages/Register.php?error=gmail");
        exit();
    }

    // 3. Check số điện thoại 10 số
    if (!preg_match('/^\d{10}$/', $sdt)) {
        header("Location: ../pages/Register.php?error=sdt");
        exit();
    }

    // 4. Check mật khẩu ≥6 ký tự và trùng nhau
    if (strlen($password) < 6 || $password != $repassword) {
        header("Location: ../pages/Register.php?error=password");
        exit();
    }

    // 5a. Check tồn tại username
    $sql = "SELECT username FROM TaiKhoan WHERE username = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Lỗi prepare: " . $conn->error);
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        header("Location: ../pages/Register.php?error=username_exist");
        exit();
    }
    $stmt->close();

    // 5b. Check Gmail đã tồn tại
    $sql_email = "SELECT gmail FROM TaiKhoan WHERE gmail = ?";
    $stmt_email = $conn->prepare($sql_email);
    $stmt_email->bind_param("s", $gmail);
    $stmt_email->execute();
    $stmt_email->store_result();
    if ($stmt_email->num_rows > 0) {
        header("Location: ../pages/Register.php?error=gmail_exist");
        exit();
    }
    $stmt_email->close();

    // 5c. Check số điện thoại đã tồn tại
    $sql_sdt = "SELECT sdt FROM TaiKhoan WHERE sdt = ?";
    $stmt_sdt = $conn->prepare($sql_sdt);
    $stmt_sdt->bind_param("s", $sdt);
    $stmt_sdt->execute();
    $stmt_sdt->store_result();
    if ($stmt_sdt->num_rows > 0) {
        header("Location: ../pages/Register.php?error=sdt_exist");
        exit();
    }
    $stmt_sdt->close();

    // 6. Insert vào cơ sở dữ liệu
    $sql = "INSERT INTO TaiKhoan (username, password, gmail, diachi, sdt, role)
            VALUES (?, SHA2(?,256), ?, ?, ?, 'customer')";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Lỗi prepare: " . $conn->error);
    }
    $stmt->bind_param("sssss", $username, $password, $gmail, $diachi, $sdt);

    if ($stmt->execute()) {
        header("Location: ../pages/Login.php?success=1");
        exit();
    } else {
        echo "SQL ERROR: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>