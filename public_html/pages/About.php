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
    <link rel="stylesheet" href="../css/About.css">
</head>
<body>

<header class="navbar">
    <div class="logo">FuturePhone</div>

    <!-- Nút menu mobile -->
    <div class="menu-toggle" id="menuToggle">☰</div>

    <nav id="mainMenu">
        <a id="homeBtn" href="../FuturePhone.php">Home</a>
        <a id="phoneBtn">Danh Sách Điện Thoại ▾</a>
        <ul id="phoneList" style="display:none; list-style:none; padding-left:15px; margin:5px 0;">
            <li data-brand="samsung">SamSung</li>
            <li data-brand="apple">Apple</li>
            <li data-brand="vivo">Vivo</li>
            <li data-brand="oppo">Oppo</li>
            <li data-brand="xiaomi">Xiaomi</li>
        </ul>
        <a href="Cart.php">Giỏ Hàng</a>
        <a href="#" class="active">About</a>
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