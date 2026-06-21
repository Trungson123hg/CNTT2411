<?php
session_start();
include("../config/config.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["status"=>"error","message"=>"Unauthorized"]);
    exit();
}

$id = $_POST['id'] ?? '';
$ten = $_POST['ten'] ?? '';
$hang = $_POST['hang'] ?? '';
$ngay = $_POST['ngay'] ?? '';
$gia = intval($_POST['gia'] ?? 0);
$soluong = intval($_POST['soluong'] ?? 0);

$manhinh = $_POST['manhinh'] ?? '';
$congnghe = $_POST['congnghe'] ?? '';
$camera = $_POST['camera'] ?? '';
$chip = $_POST['chip'] ?? '';
$bonho = $_POST['bonho'] ?? '';
$ram = $_POST['ram'] ?? '';
$pin = $_POST['pin'] ?? '';
$dophangiai = $_POST['dophangiai'] ?? '';
$tinhnang = $_POST['tinhnang'] ?? '';

// Kiểm tra Id trùng
$res = mysqli_query($conn,"SELECT * FROM SanPham WHERE Id='$id'");
if(mysqli_num_rows($res) > 0){
    echo json_encode(["status"=>"error","message"=>"Id đã tồn tại"]);
    exit();
}

// Kiểm tra Tên SP trùng
$res = mysqli_query($conn,"SELECT * FROM SanPham WHERE TenSP='$ten'");
if(mysqli_num_rows($res) > 0){
    echo json_encode(["status"=>"error","message"=>"Tên sản phẩm đã tồn tại"]);
    exit();
}

// Kiểm tra Hãng hợp lệ (bắt buộc là hãng có sẵn trong DB)
$res = mysqli_query($conn,"SELECT DISTINCT Hang FROM SanPham WHERE Hang='$hang'");
if(mysqli_num_rows($res) == 0){
    echo json_encode(["status"=>"error","message"=>"Hãng không hợp lệ"]);
    exit();
}

// Lưu SanPham
$res = mysqli_query($conn,"INSERT INTO SanPham(Id,TenSP,Hang,NgayRaMat,Gia,SoLuong)
    VALUES('$id','$ten','$hang','$ngay',$gia,$soluong)");
if(!$res){
    echo json_encode(["status"=>"error","message"=>"Lỗi thêm SanPham"]);
    exit();
}

// Lưu ChiTietSanPham
$res = mysqli_query($conn,"INSERT INTO ChiTietSanPham(Id,ManHinh,CongNgheManHinh,Camera,Chip,BoNhoTrong,Ram,Pin,DoPhanGiaiManHinh,TinhNangManHinh)
    VALUES('$id','$manhinh','$congnghe','$camera','$chip','$bonho','$ram','$pin','$dophangiai','$tinhnang')");
if(!$res){
    echo json_encode(["status"=>"error","message"=>"Lỗi thêm ChiTietSanPham"]);
    exit();
}

// Lưu hình ảnh
if(isset($_FILES['image'])){
    $target = "../images/$id.jpg";
    if(!move_uploaded_file($_FILES['image']['tmp_name'],$target)){
        echo json_encode(["status"=>"error","message"=>"Không lưu được hình ảnh"]);
        exit();
    }
}

// Lưu thao tác vào LichSuThaoTac
$res = mysqli_query($conn,"INSERT INTO LichSuThaoTac(username,ThaoTac,IdSP)
    VALUES('{$_SESSION['username']}','ThemDienThoai','$id')");

echo json_encode(["status"=>"success"]);