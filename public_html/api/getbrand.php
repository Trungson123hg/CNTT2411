<?php
include("../config/config.php");

$popup = isset($_GET['popup']) ? true : false;

// Nếu gọi cho popup, trả về danh sách Hãng
if($popup){
    $res = mysqli_query($conn,"SELECT DISTINCT Hang FROM SanPham ORDER BY Hang ASC");
    $brands = [];
    while($row=mysqli_fetch_assoc($res)){
        $brands[] = $row['Hang'];
    }
    echo json_encode(["status"=>"success","brands"=>$brands]);
    exit();
}

// Ngược lại vẫn trả danh sách điện thoại như trước
$brand = isset($_GET['brand']) ? $_GET['brand'] : '';
$sql = "SELECT Id, TenSP, NgayRaMat FROM SanPham";

if ($brand !== '') {
    $stmt = $conn->prepare("SELECT Id, TenSP, NgayRaMat FROM SanPham WHERE Hang = ?");
    $stmt->bind_param("s", $brand);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = mysqli_query($conn, $sql);
}

$phones = [];
while($row = mysqli_fetch_assoc($result)){
    $phones[] = [
        "id" => $row["Id"],
        "name" => $row["TenSP"],
        "image" => "../images/".$row["Id"].".jpg",
        "date" => date("d/m/Y", strtotime($row["NgayRaMat"]))
    ];
}

echo json_encode($phones);