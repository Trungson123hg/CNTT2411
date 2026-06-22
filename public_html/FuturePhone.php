<?php
session_start(); // PHẢI ở đầu file
?>
<!DOCTYPE html>
<html lang="vi">

<head>
<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>FuturePhone</title>

<link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">

<link rel="stylesheet" href="css/FuturePhone.css">

</head>

<body>

<header>
  <div class="logo">FuturePhone</div>
  
  <div class="search-box">
    <input type="search" id="productSearch" placeholder="Tìm điện thoại"> 
    <div id="searchSuggestions" class="search-suggestions"></div>
  </div>
  <div class="menu-toggle" id="menuToggle">☰</div>

  <nav id="mainMenu">
    <a class="nav-item active" id="homeBtn">Home</a>

    <div class="phone-dropdown">
      <a id="phoneBtn" class="nav-item">Danh Sách Điện Thoại ▾</a>
      <div id="phoneDropdown" class="phone-dropdown-menu">
        <a href="pages/Brands.php?brand=samsung">SamSung</a>
        <a href="pages/Brands.php?brand=apple">Apple</a>
        <a href="pages/Brands.php?brand=vivo">Vivo</a>
        <a href="pages/Brands.php?brand=oppo">Oppo</a>
        <a href="pages/Brands.php?brand=xiaomi">Xiaomi</a>
      </div>
    </div>

    <a class="nav-item" href="pages/Cart.php">Giỏ Hàng</a>
    <a class="nav-item" href="pages/About.php">About</a>
    <a class="nav-item" href="pages/Contact.php">Contact</a>

    <?php
    if(isset($_SESSION['username'])) {
        echo '<a class="nav-item username" data-role="' . $_SESSION['role'] . '">' . $_SESSION['username'] . '</a>';
    } 
    ?>

    <?php
    if(isset($_SESSION['username'])) {
        echo '<a class="nav-item" href="pages/Logout.php">Logout</a>';
    } else {
        echo '<a class="nav-item" href="pages/Login.php">Login</a>';
    }
    ?>
  </nav>
</header>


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

<div class="dots">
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


<script src="js/FuturePhone.js"></script>

<script src="../../bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
// MENU TOGGLE (Mobile)
const menuToggle = document.getElementById("menuToggle");
const mainMenu = document.getElementById("mainMenu");

menuToggle.addEventListener("click", function(e) {
  e.stopPropagation();
  mainMenu.classList.toggle("show");
});

// DROPDOWN TOGGLE
const phoneBtn = document.getElementById("phoneBtn");
const phoneDropdown = document.getElementById("phoneDropdown");
const phoneDropdownWrapper = document.querySelector(".phone-dropdown");

phoneBtn.addEventListener("click", function(e) {
  e.preventDefault();
  e.stopPropagation();
  phoneDropdown.classList.toggle("show");
});

// Close dropdown when clicking outside
document.addEventListener("click", function(e) {
  if (phoneDropdownWrapper && !phoneDropdownWrapper.contains(e.target)) {
    phoneDropdown.classList.remove("show");
  }
});

// HOME BUTTON
const homeBtn = document.getElementById("homeBtn");
homeBtn.addEventListener("click", function(e) {
  e.preventDefault();
  homeBtn.classList.add("active");
  mainMenu.classList.remove("show");
  phoneDropdown.classList.remove("show");
});

// USERNAME CLICK - Go to admin page if admin
const usernameEl = document.querySelector('.username');
if (usernameEl) {
  usernameEl.style.cursor = "pointer";
  usernameEl.addEventListener("click", function(e) {
    e.preventDefault();
    const role = usernameEl.getAttribute("data-role");
    if (role === "admin") {
      window.location.href = "pages/Admin.php";
    }
  });
}
</script>

</body>
</html>