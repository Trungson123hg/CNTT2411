<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin'){
    header("Location: Login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - FuturePhone</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../../../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>

<header class="navbar">
    <div class="logo">FuturePhone</div>

    <!-- Nút menu mobile -->
    <div class="menu-toggle" id="menuToggle">☰</div>

    <nav id="mainMenu">
        <a class="nav-item" id="homeBtn" href="../FuturePhone.php">Home</a>
        <a class="nav-item" id="phoneBtn">Danh Sách Điện Thoại ▾</a>
        <ul id="phoneList" style="display:none; list-style:none; padding-left:15px; margin:5px 0;">
            <li data-brand="samsung">SamSung</li>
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
            echo '<a class="nav-item username">' . $_SESSION['username'] . '</a>';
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

<body>

<div class="container">

<h2>Điện Thoại Sắp Ra Mắt</h2>
<div class="btn-group">
    <button class="btn-add" id="btnAddPhone">+ Thêm Điện Thoại</button>
    <button class="btn-edit">Sửa</button>
</div>
<div class="table-box">
<table>
<thead>
<tr>
<th>ID</th>
<th>Tên Sản Phẩm</th>
<th>Hãng</th>
<th>Ngày Ra Mắt</th>
<th>Giá</th>
<th>Số Lượng</th>
<th>Thao Tác</th>
</tr>
</thead>
<tbody id="phoneTable"></tbody>
</table>
</div>

<h2>Chi Tiết Sản Phẩm</h2>
<div class="table-box">
<table>
<thead>
<tr>
<th>ID</th>
<th>Màn Hình</th>
<th>Công Nghệ</th>
<th>Camera</th>
<th>Chip</th>
<th>Bộ Nhớ Trong</th>
<th>RAM</th>
<th>Pin</th>
<th>Độ Phân Giải</th>
<th>Tính Năng</th>
</tr>
</thead>
<tbody id="detailTable"></tbody>
</table>
</div>

<h2>Đơn Hàng Đã Thanh Toán</h2>
<div class="table-box">
<table>
<thead>
<tr>
<th>ID Đơn Hàng</th>
<th>Tài Khoản</th>
<th>SĐT</th>
<th>Địa Chỉ</th>
<th>Ngày Đặt</th>
</tr>
</thead>
<tbody id="orderTable"></tbody>
</table>
</div>

</div>

<!-- POPUP THÊM ĐIỆN THOẠI -->
<div id="addPhoneOverlay" class="popup-overlay">
    <div class="popup">
        <h3>Thêm Điện Thoại Mới</h3>
        <form id="addPhoneForm">
            <label>Id:</label>
            <input type="text" name="id" required>
            <label>Tên Sản Phẩm:</label>
            <input type="text" name="ten" required>
            <label>Hãng:</label>
            <select name="hang" id="brandSelect" required>
                <option value="">-- Chọn Hãng --</option>
            </select>
            <label>Ngày Ra Mắt:</label>
            <input type="date" name="ngay" required>
            <label>Giá:</label>
            <input type="number" name="gia" required>
            <label>Số Lượng:</label>
            <input type="number" name="soluong" required>

            <hr>
            <label>Màn Hình:</label>
            <input type="text" name="manhinh" required>
            <label>Công Nghệ Màn Hình:</label>
            <input type="text" name="congnghe" required>
            <label>Camera:</label>
            <input type="text" name="camera" required>
            <label>Chip:</label>
            <input type="text" name="chip" required>
            <label>Bộ Nhớ Trong:</label>
            <input type="text" name="bonho" required>
            <label>RAM:</label>
            <input type="text" name="ram" required>
            <label>Pin:</label>
            <input type="text" name="pin" required>
            <label>Độ Phân Giải:</label>
            <input type="text" name="dophangiai" required>
            <label>Tính Năng:</label>
            <input type="text" name="tinhnang" required>

            <label>Hình Ảnh:</label>
            <input type="file" name="image" accept=".jpg" required>

            <div class="popup-btns">
                <button type="submit">Xác Nhận Thêm</button>
                <button type="button" onclick="closeAddPopup()">Hủy</button>
            </div>
        </form>
    </div>
</div>

<script src="../js/admin.js"></script>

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
// Ẩn menu khi người dùng lướt/trượt trang để không che nội dung
window.addEventListener('scroll', function() {
    if (menu && menu.classList.contains('show')) menu.classList.remove('show');
    if (phoneList && phoneList.style) phoneList.style.display = 'none';
});

// Mobile touch move
window.addEventListener('touchmove', function() {
    if (menu && menu.classList.contains('show')) menu.classList.remove('show');
    if (phoneList && phoneList.style) phoneList.style.display = 'none';
});

// Hide menu on wheel (mouse scroll) anywhere
function hideMenuOnInteraction() {
    if (menu && menu.classList.contains('show')) menu.classList.remove('show');
    if (phoneList && phoneList.style) phoneList.style.display = 'none';
}

document.addEventListener('wheel', hideMenuOnInteraction, { passive: true });
document.addEventListener('touchmove', hideMenuOnInteraction, { passive: true });

// Also listen for scroll on any scrollable containers like table-box
document.querySelectorAll('.table-box, .product-container, .popup, #mainContent').forEach(el => {
    el.addEventListener('scroll', hideMenuOnInteraction, { passive: true });
});
</script>

<!-- Bootstrap JS -->
<script src="../../../bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>