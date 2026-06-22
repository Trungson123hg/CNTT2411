<?php
session_start(); // PHẢI ở đầu file
?>
<!DOCTYPE html>
<html lang="vi">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FuturePhone - Thương hiệu</title>
<!-- Bootstrap CSS -->
<link rel="stylesheet" href="../../../bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../css/Brands.css">
</head>

<body>

<header>

<div class="logo">FuturePhone</div>

<!-- NÚT MENU MOBILE -->
<div class="menu-toggle" id="menuToggle">☰</div>
<nav id="mainMenu">
  <a class="nav-item" id="homeBtn" href="../FuturePhone.php">Home</a>

  <!-- DANH SÁCH ĐIỆN THOẠI -->
  <a class="nav-item" id="phoneBtn">Danh Sách Điện Thoại ▾</a>
  <ul class="active" id="phoneList" style="display:none; list-style:none; padding-left:15px; margin:5px 0;">
      <li data-brand="samsung">Samsung</li>
      <li data-brand="apple">Apple</li>
      <li data-brand="vivo">Vivo</li>
      <li data-brand="oppo">Oppo</li>
      <li data-brand="xiaomi">Xiaomi</li>
  </ul>

  <a class="nav-item" href="Cart.php">Giỏ Hàng</a>
  <a class="nav-item" href="About.php">About</a>
  <a class="nav-item" href="Contact.php">Contact</a>

  <?php
    if(isset($_SESSION['username'])) {
      // thêm data-role để JS biết role của user
      echo '<a class="nav-item username" data-role="' . $_SESSION['role'] . '">' . $_SESSION['username'] . '</a>';
    } 
  ?>

  <?php
  if(isset($_SESSION['username'])) {
      
      echo '<a class="nav-item" href="Logout.php">Logout</a>';
  } else {
      echo '<a href="Login.php">Login</a>';
  }
  ?>
</nav>

</header>

<!-- NỘI DUNG CHÍNH -->
<div id="mainContent">

<section class="hero">
  <div class="hero-content">
    <h1>FuturePhone</h1>
    <p>Xem trước điện thoại sắp ra mắt</p>
  </div>
</section>

<section class="products">
  <h2>Điện Thoại Sắp Ra Mắt</h2>

  <div class="slider">
    <button class="arrow left" onclick="prevSlide()">❮</button>
    <div id="productContainer" class="product-container"></div>
    <button class="arrow right" onclick="nextSlide()">❯</button>
  </div>

  <div class="dots" id="dotsContainer">
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
  </div>
</section>

<section class="info">
  <div class="info-box">
    <h3>Giới Thiệu</h3>
    <p>FuturePhone cung cấp thông tin mới nhất về các mẫu điện thoại sắp ra mắt. Hãy đăng nhập để xem chi tiết!</p>
  </div>
  <div class="info-box">
    <h3>Đăng Ký Thông Tin</h3>
    <p>Đăng ký tài khoản để nhận thông tin sớm nhất và đầy đủ về các siêu phẩm mới!</p>
  </div>
  <div class="info-box">
    <h3>Liên Hệ</h3>
    <p>Cần hỗ trợ? Hãy liên hệ với chúng tôi qua email hoặc điện thoại ngay!</p>
  </div>
</section>

</div>

<footer>
FuturePhone © 2026. All rights reserved.
</footer>

<script src="../js/brands.js"></script>
<script>
// MENU NAVIGATION
const homeBtn = document.getElementById("homeBtn");
const phoneBtn = document.getElementById("phoneBtn");
const phoneList = document.getElementById("phoneList");

// Click Home → active
homeBtn.onclick = function() {
  homeBtn.classList.add("active");
  phoneBtn.classList.remove("active");
  phoneList.style.display = "none";
};

// MENU MOBILE
const menuToggle = document.getElementById("menuToggle");
const menu = document.getElementById("mainMenu");
menuToggle.onclick = function() {
  menu.classList.toggle("show");
};

// Toggle danh sách điện thoại
phoneBtn.addEventListener("click", function() {
  phoneList.style.display = (phoneList.style.display === "block") ? "none" : "block";
  phoneBtn.classList.add("active");
  homeBtn.classList.remove("active");
});

// Click vào hãng → chuyển trang
document.querySelectorAll("#phoneList li").forEach(item => {
  item.addEventListener("click", function() {
    const brand = item.getAttribute("data-brand");
    window.location.href = `Brands.php?brand=${brand}`;
  });
});

// CLICK VÀO USERNAME
const usernameEl = document.querySelector('#mainMenu .username');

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