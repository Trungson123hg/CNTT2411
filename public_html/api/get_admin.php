<?php
session_start();
include("../config/config.php");

// Kiểm tra đăng nhập admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit();
}

// ====================
// 1. LẤY DANH SÁCH ĐIỆN THOẠI
// ====================
$phones = [];
$res = mysqli_query($conn, "SELECT * FROM SanPham ORDER BY NgayRaMat DESC");
if(!$res){
    echo json_encode(["status"=>"error","message"=>"Lỗi truy vấn SanPham: ".mysqli_error($conn)]);
    exit();
}
while ($row = mysqli_fetch_assoc($res)) {
    $phones[] = [
        "id" => $row['Id'],
        "ten" => $row['TenSP'],
        "hang" => $row['Hang'],
        "nam" => $row['NgayRaMat'],
        "gia" => $row['Gia'],
        "soluong" => $row['SoLuong']
    ];
}

// ====================
// 2. LẤY CHI TIẾT ĐIỆN THOẠI
// ====================
$details = [];
$res = mysqli_query($conn, "SELECT * FROM ChiTietSanPham");
if(!$res){
    echo json_encode(["status"=>"error","message"=>"Lỗi truy vấn ChiTietSanPham: ".mysqli_error($conn)]);
    exit();
}
while ($row = mysqli_fetch_assoc($res)) {
    $details[] = [
        "id" => $row['Id'],
        "manhinh" => $row['ManHinh'],
        "congnghe" => $row['CongNgheManHinh'],
        "camera" => $row['Camera'],
        "chip" => $row['Chip'],
        "bonho" => $row['BoNhoTrong'],
        "ram" => $row['Ram'],
        "pin" => $row['Pin'],
        "dophangiai" => $row['DoPhanGiaiManHinh'],
        "tinhnang" => $row['TinhNangManHinh']
    ];
}

// ====================
// 3. LẤY DANH SÁCH ĐƠN HÀNG ĐÃ THANH TOÁN
// ====================
$orders = [];
$sql = "
SELECT 
    d.IdHD,
    d.username,
    t.sdt,
    d.diachicangiao AS diachi,
    d.ngaydat
FROM DonHang d
JOIN TaiKhoan t ON d.username = t.username
WHERE d.trangthai = 'DaThanhToan'
ORDER BY d.IdHD DESC
";
$res = mysqli_query($conn, $sql);
if(!$res){
    echo json_encode(["status"=>"error","message"=>"Lỗi truy vấn DonHang: ".mysqli_error($conn)]);
    exit();
}
while ($row = mysqli_fetch_assoc($res)) {
    $orders[] = [
        "idhd" => $row['IdHD'],
        "username" => $row['username'],
        "sdt" => $row['sdt'],
        "diachi" => $row['diachi'],
        "ngaydat" => $row['ngaydat']
    ];
}

// ====================
// 4. Trả về JSON
// ====================
echo json_encode([
    "status" => "success",
    "phones" => $phones,
    "details" => $details,
    "orders" => $orders
]);