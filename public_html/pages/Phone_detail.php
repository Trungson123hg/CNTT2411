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
        <a id="homeBtn" href="../FuturePhone.php">Home</a>
        <a a href="#" class="active" id="phoneBtn">Danh Sách Điện Thoại ▾</a>
        <ul id="phoneList" style="display:none; list-style:none; padding-left:15px; margin:5px 0;">
            <li data-brand="samsung">SamSung</li>
            <li data-brand="apple">Apple</li>
            <li data-brand="vivo">Vivo</li>
            <li data-brand="oppo">Oppo</li>
            <li data-brand="xiaomi">Xiaomi</li>
        </ul>
        <a href="Cart.php">Giỏ Hàng</a>
        <a href="About.php">About</a>
        <a href="Contact.php">Contact</a>
          <?php
        if(isset($_SESSION['username'])) {
            // thêm data-role để JS biết role của user
            echo '<p class="username" data-role="' . $_SESSION['role'] . '">' . $_SESSION['username'] . '</p>';
        } 
        ?>
        <?php
        if(isset($_SESSION['username'])) {
            echo '<a href="Logout.php">Logout</a>';
        } else {
            echo '<a href="Login.php">Login</a>';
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