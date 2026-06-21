<?php
session_start();
include("../config/config.php");

$username = $_SESSION['username'];

/* =========================
   XÓA CHI TIẾT ĐƠN HÀNG
   (không tác động kho)
========================= */
if(isset($_POST['action']) && $_POST['action']=='delete'){
    $idCTDH = $_POST['idCTDH'];
    mysqli_query($conn,"DELETE FROM ChiTietDonHang WHERE IdCTDH='$idCTDH'");
    echo json_encode(["status"=>"success"]);
    exit();
}

/* =========================
   LẤY GIỎ HÀNG
========================= */
// Lấy đơn hàng chưa xử lý của user
$sql_order = "
    SELECT IdHD FROM DonHang 
    WHERE username='$username' AND trangthai='ChuaXuLy'
    ORDER BY IdHD DESC LIMIT 1
";
$res_order = mysqli_query($conn,$sql_order);
$order = mysqli_fetch_assoc($res_order);

if(!$order){
    echo json_encode(["status"=>"empty","data"=>[],"total"=>0]);
    exit();
}

$IdHD = $order['IdHD'];

// Lấy chi tiết đơn hàng + thông tin sản phẩm
$sql_items = "
    SELECT c.IdCTDH, s.TenSP, s.Gia, c.SoLuong AS qtyUser, s.SoLuong AS stock, s.Id AS productId, c.NgayDat
    FROM ChiTietDonHang c
    JOIN SanPham s ON c.Id=s.Id
    WHERE c.IdHD='$IdHD'
";
$res_items = mysqli_query($conn,$sql_items);

$cart = [];
$total = 0;

while($row = mysqli_fetch_assoc($res_items)){
    $productId = $row['productId'];
    $userQty = intval($row['qtyUser']);
    $stock = intval($row['stock']);

    // Tính tổng đã bán (ĐãThanhToan)
    $stmt_sold = $conn->prepare("
        SELECT SUM(c.SoLuong) AS sold
        FROM ChiTietDonHang c
        JOIN DonHang d ON c.IdHD=d.IdHD
        WHERE c.Id=? AND d.trangthai='DaThanhToan'
    ");
    $stmt_sold->bind_param("s",$productId);
    $stmt_sold->execute();
    $sold = intval($stmt_sold->get_result()->fetch_assoc()['sold'] ?? 0);

    // Tồn kho thực tế còn có thể đặt
    $available = $stock - $sold;

    // Nếu đã hết kho thực sự → xóa chi tiết
    if($available <= 0){
        mysqli_query($conn,"DELETE FROM ChiTietDonHang WHERE IdCTDH=".$row['IdCTDH']);
        continue;
    }

    // Nếu user đặt vượt tồn kho → giảm số lượng còn lại
    if($userQty > $available){
        $userQty = $available;
        mysqli_query($conn,"UPDATE ChiTietDonHang SET SoLuong=$available WHERE IdCTDH=".$row['IdCTDH']);
    }

    $cart[] = [
    "IdCTDH"=>$row['IdCTDH'],
    "TenSP"=>$row['TenSP'],
    "Gia"=>$row['Gia'],
    "SoLuong"=>$userQty,
    "NgayDat"=>$row['NgayDat']
];

    $total += $row['Gia'] * $userQty;
}

if(count($cart)==0){
    echo json_encode(["status"=>"empty","data"=>[],"total"=>0]);
    exit();
}

echo json_encode([
    "status"=>"success",
    "data"=>$cart,
    "total"=>$total
]);