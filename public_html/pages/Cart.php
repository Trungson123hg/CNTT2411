<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: Login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Giỏ hàng - FuturePhone</title>
<link rel="stylesheet" href="../css/cart.css">
</head>

<body>

<!-- HEADER -->
<header>
    <div class="logo">FuturePhone</div>

    <div class="menu-toggle" id="menuToggle">☰</div>

    <nav id="mainMenu">
        <a class="nav-item" id="homeBtn" href="../FuturePhone.php">Home</a>

        <a class="nav-item" id="phoneBtn">Danh Sách Điện Thoại ▾</a>

        <ul id="phoneList" style="display:none;">
            <li data-brand="samsung">Samsung</li>
            <li data-brand="apple">Apple</li>
            <li data-brand="vivo">Vivo</li>
            <li data-brand="oppo">Oppo</li>
            <li data-brand="xiaomi">Xiaomi</li>
        </ul>

        <a class="nav-item active" href="Cart.php">Giỏ Hàng</a>
        <a class="nav-item" href="About.php">About</a>
        <a class="nav-item" href="Contact.php">Contact</a>

         <?php
        if(isset($_SESSION['username'])) {
            // thêm data-role để JS biết role của user
            echo '<a class="nav-item username" data-role="' . $_SESSION['role'] . '">' . $_SESSION['username'] . '</a>';
        } 
        ?>

        <?php
        echo '<a class="nav-item" href="Logout.php">Logout</a>';
        ?>
    </nav>
</header>

<!-- MAIN -->
<div class="container">

    <div class="cart-box">
        <h2>Giỏ hàng của bạn</h2>

        <table class="cart-table">
            <thead>
                <tr>
                    <th>Tên</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Ngày đặt</th>
                    <th>Xóa</th>
                </tr>
            </thead>

            <!-- ✅ CHỈ ĐỂ ID -->
            <tbody id="cart-body">
            </tbody>
        </table>

        <div class="total">
            Tổng tiền: <span id="total-price"></span>
        </div>

        <div class="shipping">
            <input type="text" id="address" placeholder="Nhập địa chỉ giao hàng">
        </div>

        <button class="btn-pay">Thanh toán</button>
    </div>

</div>

<footer>
    © 2026 FuturePhone
</footer>

<script src="../js/cart.js"></script>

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

// Ẩn menu khi người dùng cuộn hoặc tương tác (wheel/touch)
function hideMenuOnInteraction() {
    if (menu && menu.classList.contains('show')) menu.classList.remove('show');
    if (phoneList && phoneList.style) phoneList.style.display = 'none';
}

document.addEventListener('scroll', hideMenuOnInteraction, { passive: true });
document.addEventListener('wheel', hideMenuOnInteraction, { passive: true });
document.addEventListener('touchmove', hideMenuOnInteraction, { passive: true });

document.querySelectorAll('.cart-box, .container').forEach(el => {
    el.addEventListener('scroll', hideMenuOnInteraction, { passive: true });
});
</script>

</body>
</html>