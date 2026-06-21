<?php
session_start(); // PHẢI ở đầu file
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FuturePhone - About</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../../../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/FuturePhone.css">
    <link rel="stylesheet" href="../css/About.css">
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
    <a class="nav-item active" href="About.php">About</a>
    <a class="nav-item" href="Contact.php">Contact</a>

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
    <section class="about-card">
        <h1>Giới thiệu FuturePhone</h1>
        <hr class="line-break">
        
        <div class="content-text">
            <p>FuturePhone là website cung cấp thông tin mới nhất về các mẫu điện thoại sắp ra mắt.</p>
            <p>Người dùng có thể xem trước cấu hình, hình ảnh và ngày phát hành của các siêu phẩm công nghệ.</p>
            <p>Chúng tôi hướng đến việc xây dựng một nền tảng giúp người dùng cập nhật nhanh nhất các xu hướng smartphone mới trên thị trường.</p>
            <p>Website được phát triển nhằm phục vụ mục đích học tập và nghiên cứu môn lập trình web.</p>
        </div>
    </section>
</main>

<footer>
    <p>© 2026 FuturePhone</p>
</footer>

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

// USERNAME CLICK - Go to admin page if admin
const usernameEl = document.querySelector('.username');
if (usernameEl) {
  usernameEl.style.cursor = "pointer";
  usernameEl.addEventListener("click", function(e) {
    e.preventDefault();
    const role = usernameEl.getAttribute("data-role");
    if (role === "admin") {
      window.location.href = "Admin.php";
    }
  });
}
</script>

<!-- Bootstrap JS -->
<script src="../../../bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>