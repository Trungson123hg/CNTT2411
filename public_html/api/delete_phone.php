<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['username']) || $_SESSION['role']!=='admin'){
    echo json_encode(["status"=>"error","message"=>"Unauthorized"]);
    exit();
}

$id = $_POST['id'] ?? '';
if(!$id){
    echo json_encode(["status"=>"error","message"=>"ID không hợp lệ"]);
    exit();
}

// Kiểm tra số lượng
$res = mysqli_query($conn, "SELECT SoLuong FROM SanPham WHERE Id='$id'");
if(!$res || mysqli_num_rows($res) === 0){
    echo json_encode(["status"=>"error","message"=>"Sản phẩm không tồn tại"]);
    exit();
}

$row = mysqli_fetch_assoc($res);
if($row['SoLuong'] > 0){
    echo json_encode(["status"=>"error","message"=>"Số lượng > 0, không thể xóa"]);
    exit();
}

// Xóa ảnh
$imgPath = "../images/$id.jpg";
if(file_exists($imgPath)){
    unlink($imgPath);
}

// Xóa DB
mysqli_query($conn, "DELETE FROM ChiTietSanPham WHERE Id='$id'");
mysqli_query($conn, "DELETE FROM SanPham WHERE Id='$id'");

// Lưu lịch sử thao tác
$user = $_SESSION['username'];
mysqli_query($conn, "INSERT INTO LichSuThaoTac(username,ThaoTac,IdSP) VALUES('$user','XoaDienThoai','$id')");

echo json_encode(["status"=>"success"]);