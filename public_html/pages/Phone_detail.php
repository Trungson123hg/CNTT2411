<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: Login.php");
    exit();
}

// Phần nội dung GioHang
?>
<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Chi tiết điện thoại</title>

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="../../../bootstrap/css/bootstrap.min.css">

<link rel="stylesheet" href="../css/FuturePhone.css">
<link rel="stylesheet" href="../css/phone_detail.css">

</head>


<body>


<header class="navbar">
    <div class="logo">FuturePhone</div>

    <!-- Nút menu mobile -->
    <div class="menu-toggle" id="menuToggle">☰</div>

    <nav id="mainMenu">
      <a class="nav-item" id="homeBtn" href="../FuturePhone.php">Home</a>
      <div class="phone-dropdown">
        <a class="nav-item" href="#" id="phoneBtn">Danh Sách Điện Thoại ▾</a>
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
          echo '<a class="nav-item" href="Login.php">Login</a>';
        }
        ?>
    </nav>
</header>



<section class="hero">

<div class="hero-content">

<h1>FuturePhone</h1>
<p>Xem trước điện thoại sắp ra mắt</p>

</div>

</section>



<div class="detail-container">

<h1 id="name"></h1>


<div class="detail-top">

<img id="image">

<div class="right-side">

<div class="detail-info">
<p><b>Hãng:</b> <span id="brand"></span></p>
<p><b>Giá dự kiến:</b> <span id="price"></span></p>
<p><b>Ngày ra mắt:</b> <span id="date"></span></p>
</div>


<div class="description">

<h2>Mô Tả</h2>

<ul id="description"></ul>

<p class="quantity">
<b>Số lượng:</b> <span id="quantity"></span>
</p>

</div>

</div>

</div>



<div class="register-box">

<form onsubmit="return false;">

<!-- Số lượng chỉ dùng nút tăng giảm, không nhập tay -->
<div class="quantity-input">
  <button type="button" id="decrease">-</button>
  <input type="number" id="order-quantity" value="0" min="0" readonly>
  <button type="button" id="increase">+</button>
</div>

<button type="button" onclick="registerCustomer()">
Thêm vào giỏ hàng
</button>

</form>

</div>

</div>



<footer>
FuturePhone © 2026. All rights reserved.
</footer>



<script src="../js/phone_detail.js"></script>
<script src="../js/phone_quantity.js"></script>


<script>
// ========================
// MENU NAVIGATION & MOBILE
// ========================
const homeBtn = document.getElementById("homeBtn");
const phoneBtn = document.getElementById("phoneBtn");
const menuToggle = document.getElementById("menuToggle");
const menu = document.getElementById("mainMenu");
const phoneDropdown = document.getElementById("phoneDropdown");
const phoneDropdownWrapper = document.querySelector(".phone-dropdown");

// Chọn Home
homeBtn.onclick = function() {
  homeBtn.classList.add("active");
  phoneBtn.classList.remove("active");
};

// Toggle menu mobile
menuToggle.onclick = function() {
  menu.classList.toggle("show");
};

// DROPDOWN TOGGLE (Danh Sách Điện Thoại)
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

// Hide menu on scroll/wheel/touch
function hideMenuOnInteraction() {
  if (menu && menu.classList.contains('show')) menu.classList.remove('show');
  if (phoneDropdown && phoneDropdown.classList.contains('show')) phoneDropdown.classList.remove('show');
}

document.addEventListener('scroll', hideMenuOnInteraction, { passive: true });
document.addEventListener('wheel', hideMenuOnInteraction, { passive: true });
document.addEventListener('touchmove', hideMenuOnInteraction, { passive: true });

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