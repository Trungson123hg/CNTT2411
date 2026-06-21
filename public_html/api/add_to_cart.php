<?php
session_start();
include("../config/config.php");

$username = $_SESSION['username'];
$productId = $_POST['productId'] ?? '';
$quantity = intval($_POST['quantity'] ?? 1);

if (!$productId || $quantity < 1) {
    echo json_encode(['status'=>'error','message'=>'Dữ liệu không hợp lệ']);
    exit();
}

// 1. Lấy tồn kho thật
$sql = $conn->prepare("SELECT SoLuong FROM SanPham WHERE Id=?");
$sql->bind_param("s", $productId);
$sql->execute();
$result = $sql->get_result();
if ($result->num_rows == 0) {
    echo json_encode(['status'=>'error','message'=>'Sản phẩm không tồn tại']);
    exit();
}
$row = $result->fetch_assoc();
$realStock = $row['SoLuong'];

// 2. Tính tổng số đã thanh toán của sản phẩm này (từ tất cả user)
$sql_paid = $conn->prepare("
    SELECT SUM(c.SoLuong) AS sold
    FROM ChiTietDonHang c
    JOIN DonHang d ON c.IdHD=d.IdHD
    WHERE c.Id=? AND d.trangthai='DaThanhToan'
");
$sql_paid->bind_param("s", $productId);
$sql_paid->execute();
$res_paid = $sql_paid->get_result()->fetch_assoc();
$sold = intval($res_paid['sold'] ?? 0);

// 3. Tồn kho còn lại có thể thêm
$available = $realStock - $sold;

// 4. Kiểm tra giỏ hàng user này
$sql_cart = $conn->prepare("
    SELECT SoLuong FROM ChiTietDonHang
    WHERE IdHD IN (SELECT IdHD FROM DonHang WHERE username=? AND trangthai='ChuaXuLy')
    AND Id=?
");
$sql_cart->bind_param("ss", $username, $productId);
$sql_cart->execute();
$res_cart = $sql_cart->get_result();
$alreadyInCart = $res_cart->num_rows > 0 ? intval($res_cart->fetch_assoc()['SoLuong']) : 0;

// 5. Kiểm tra số lượng thêm có vượt
if ($quantity + $alreadyInCart > $available) {
    echo json_encode(['status'=>'error','message'=>"Số lượng tối đa có thể thêm: ".($available - $alreadyInCart)]);
    exit();
}

// 6. Lấy hoặc tạo đơn hàng chưa xử lý
$sql_find = $conn->prepare("SELECT IdHD FROM DonHang WHERE username=? AND trangthai='ChuaXuLy' LIMIT 1");
$sql_find->bind_param("s", $username);
$sql_find->execute();
$res_find = $sql_find->get_result();

if ($res_find->num_rows > 0) {
    $order = $res_find->fetch_assoc();
    $orderId = $order['IdHD'];
} else {
    $sql_create = $conn->prepare("INSERT INTO DonHang (username,trangthai,ngaydat) VALUES (?, 'ChuaXuLy', NOW())");
    $sql_create->bind_param("s", $username);
    $sql_create->execute();
    $orderId = $conn->insert_id;
}

// 7. Thêm/Update chi tiết đơn hàng
$sql_check = $conn->prepare("SELECT SoLuong FROM ChiTietDonHang WHERE IdHD=? AND Id=?");
$sql_check->bind_param("is", $orderId, $productId);
$sql_check->execute();
$res_check = $sql_check->get_result();

if ($res_check->num_rows > 0) {
    $row_check = $res_check->fetch_assoc();
    $newQty = $row_check['SoLuong'] + $quantity;
    $sql_update = $conn->prepare("UPDATE ChiTietDonHang SET SoLuong=? WHERE IdHD=? AND Id=?");
    $sql_update->bind_param("iis", $newQty, $orderId, $productId);
    $sql_update->execute();
} else {
    $sql_insert = $conn->prepare("INSERT INTO ChiTietDonHang (IdHD,Id,SoLuong) VALUES (?,?,?)");
    $sql_insert->bind_param("isi", $orderId, $productId, $quantity);
    $sql_insert->execute();
}

// Trả về remaining
echo json_encode([
    'status'=>'success',
    'message'=>'Đã thêm vào giỏ hàng',
    'remaining'=>$available - ($alreadyInCart + $quantity),
    'orderId'=>$orderId
]);