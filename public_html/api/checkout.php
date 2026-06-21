<?php
session_start();
include("../config/config.php");

$username = $_SESSION['username'] ?? '';
$address = $_POST['address'] ?? '';

if (!$username || !$address) {
    echo json_encode(["status"=>"error","message"=>"Thông tin chưa đầy đủ"]);
    exit();
}

// Lấy đơn hàng chưa xử lý
$sql_order = $conn->prepare("
    SELECT IdHD FROM DonHang 
    WHERE username=? AND trangthai='ChuaXuLy'
    ORDER BY IdHD DESC LIMIT 1
");
$sql_order->bind_param("s", $username);
$sql_order->execute();
$order = $sql_order->get_result()->fetch_assoc();

if (!$order) {
    echo json_encode(["status"=>"error","message"=>"Không tìm thấy đơn hàng"]);
    exit();
}

$IdHD = $order['IdHD'];

// Lấy chi tiết đơn hàng
$sql_items = $conn->prepare("
    SELECT c.Id, c.SoLuong AS qtyOrdered, s.SoLuong AS stock
    FROM ChiTietDonHang c
    JOIN SanPham s ON c.Id=s.Id
    WHERE c.IdHD=?
");
$sql_items->bind_param("i",$IdHD);
$sql_items->execute();
$res_items = $sql_items->get_result();

// Kiểm tra tồn kho đủ
while($item = $res_items->fetch_assoc()){
    // Tính tồn kho còn lại
    $sql_sold = $conn->prepare("
        SELECT SUM(c.SoLuong) AS sold
        FROM ChiTietDonHang c
        JOIN DonHang d ON c.IdHD=d.IdHD
        WHERE c.Id=? AND d.trangthai='DaThanhToan'
    ");
    $sql_sold->bind_param("s",$item['Id']);
    $sql_sold->execute();
    $sold = intval($sql_sold->get_result()->fetch_assoc()['sold'] ?? 0);
    $available = $item['stock'] - $sold;

    if($item['qtyOrdered'] > $available){
        echo json_encode([
            "status"=>"error",
            "message"=>"Sản phẩm ID {$item['Id']} không đủ tồn kho"
        ]);
        exit();
    }
}

// Trừ kho
$res_items->data_seek(0);
while($item = $res_items->fetch_assoc()){
    $sql_update = $conn->prepare("UPDATE SanPham SET SoLuong = SoLuong - ? WHERE Id=?");
    $sql_update->bind_param("is",$item['qtyOrdered'],$item['Id']);
    $sql_update->execute();
}

// Cập nhật đơn hàng
$sql_update_order = $conn->prepare("
    UPDATE DonHang SET trangthai='DaThanhToan', diachicangiao=? WHERE IdHD=?
");
$sql_update_order->bind_param("si",$address,$IdHD);
$sql_update_order->execute();

// Xóa hoặc giảm số lượng giỏ hàng khác nếu vượt kho
$sql_all_cart = "
    DELETE c FROM ChiTietDonHang c
    JOIN DonHang d ON c.IdHD=d.IdHD
    JOIN SanPham s ON c.Id=s.Id
    WHERE d.trangthai='ChuaXuLy' AND c.Id IN (
        SELECT Id FROM SanPham
        WHERE SoLuong = 0
    )
";
mysqli_query($conn,$sql_all_cart);

echo json_encode(["status"=>"success","message"=>"Thanh toán thành công"]);