<?php
session_start(); // PHẢI ở đầu file
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FuturePhone - Contact</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../../../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/FuturePhone.css">
    <link rel="stylesheet" href="../css/Contact.css">
</head>
<body>

<header>
  <div class="logo">FuturePhone</div>

  <nav id="mainMenu">
    <div class="menu-toggle" id="menuToggle">☰</div>
    
    <a class="nav-item" id="homeBtn" href="../FuturePhone.php">Home</a>

    <!-- DANH SÁCH ĐIỆN THOẠI -->
    <div class="phone-dropdown">
      <a id="phoneBtn" class="nav-item">Danh Sách Điện Thoại ▾</a>
      <div id="phoneDropdown" class="phone-dropdown-menu">
        <a href="Brands.php?brand=samsung">SamSung</a>
        <a href="Brands.php?brand=apple">Apple</a>
        <a href="Brands.php?brand=vivo">Vivo</a>
        <a href="Brands.php?brand=oppo">Oppo</a>
        <a href="Brands.php?brand=xiaomi">Xiaomi</a>
      </div>
    </div>

    <a class="nav-item" href="Cart.php">Giỏ Hàng</a>
    <a class="nav-item" href="About.php">About</a>
    <a class="nav-item active" href="Contact.php">Contact</a>

    <?php
    if(isset($_SESSION['username'])) {
        echo '<a class="nav-item username" data-role="' . $_SESSION['role'] . '">' . $_SESSION['username'] . '</a>';
    } else {
        echo '<a class="nav-item" href="Login.php">Login</a>';
    }
    ?>

    <?php
    if(isset($_SESSION['username'])) {
        echo '<a class="nav-item" href="Logout.php">Logout</a>';
    }
    ?>
  </nav>
</header>

<main class="container">
    <section class="content-card">
        <h1>Liên Hệ FuturePhone</h1>
        <hr class="divider">
        
        <div class="text-content">
            <p>Email: support@futurephone.com</p>
            <p>Điện thoại: 0123 456 789</p>
            <p>Địa chỉ: 123 Đường Công Nghệ, Quận 1, TP. HCM</p>
        </div>

        <div class="contact-form">
            <h2>Gửi tin nhắn cho chúng tôi</h2>
            <form action="#" method="POST">
                <input type="text" name="name" placeholder="Họ và tên" required>
                <input type="email" name="email" placeholder="Email" required>
                <textarea name="message" placeholder="Nội dung" rows="5" required></textarea>
                <button type="submit">Gửi</button>
            </form>
        </div>
    </section>
</main>

<footer>
    © 2026 FuturePhone
</footer>

<script>
// ========================
// MENU NAVIGATION & MOBILE
// ========================
const homeBtn = document.getElementById("homeBtn");
const phoneBtn = document.getElementById("phoneBtn");
const phoneList = document.getElementById("phoneList");
const menuToggle = document.getElementById("menuToggle");
const menu = document.getElementById("mainMenu");

// Chọn Home
homeBtn.onclick = function() {
  homeBtn.classList.add("active");
  phoneBtn.classList.remove("active");
};

// Toggle menu mobile
menuToggle.onclick = function() {
  menu.classList.toggle("show");
};

// Click Danh Sách Điện Thoại
phoneBtn.addEventListener("click", function() {
  phoneList.style.display = (phoneList.style.display === "none") ? "block" : "none";
  phoneBtn.classList.add("active");
  homeBtn.classList.remove("active");
});

// Chọn hãng điện thoại chuyển trang
const phoneItems = document.querySelectorAll("#phoneList li");
phoneItems.forEach(item => {
  item.addEventListener("click", function() {
    const brand = item.getAttribute("data-brand");
    window.location.href = `Brands.php?brand=${brand}`;
  });
});

// CLICK VÀO USERNAME
const usernameEl = document.querySelector('#mainMenu p.username');

if(usernameEl) {
    usernameEl.style.cursor = "pointer"; // hiển thị con trỏ tay khi hover
    usernameEl.addEventListener("click", () => {
        const role = usernameEl.dataset.role;
        if(role === "admin") {
            window.location.href = "Admin.php";
        }
        // nếu customer thì không làm gì
    });
}
</script>

<!-- Bootstrap JS -->
<script src="../../../bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>