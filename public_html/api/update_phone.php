<?php
session_start();
include("../config/config.php");

// Chỉ admin mới được phép
if(!isset($_SESSION['username']) || $_SESSION['role']!=="admin"){
    echo json_encode(['status'=>'error','message'=>'Không có quyền truy cập']);
    exit();
}

if($_SERVER['REQUEST_METHOD']!=="POST"){
    echo json_encode(['status'=>'error','message'=>'Phương thức không hợp lệ']);
    exit();
}

// Lấy dữ liệu
$oldId = trim($_POST['oldId'] ?? '');
$id = trim($_POST['id'] ?? '');
$ten = trim($_POST['ten'] ?? '');
$hang = trim($_POST['hang'] ?? '');
$ngay = $_POST['ngay'] ?? '';
$gia = intval($_POST['gia'] ?? 0);
$soluong = intval($_POST['soluong'] ?? 0);

// Chi tiết
$manhinh = trim($_POST['manhinh'] ?? '');
$congnghe = trim($_POST['congnghe'] ?? '');
$camera = trim($_POST['camera'] ?? '');
$chip = trim($_POST['chip'] ?? '');
$bonho = trim($_POST['bonho'] ?? '');
$ram = trim($_POST['ram'] ?? '');
$pin = trim($_POST['pin'] ?? '');
$dophangiai = trim($_POST['dophangiai'] ?? '');
$tinhnang = trim($_POST['tinhnang'] ?? '');

// Validate
if($gia < 3000000 || $soluong <=0){
    echo json_encode(['status'=>'error','message'=>'Giá phải >=3,000,000 và số lượng >0']);
    exit();
}

try{
    $conn->begin_transaction();

    // =============================
    // Cập nhật SanPham
    // =============================
    if($oldId === $id){
        // Không đổi Id
        $stmt = $conn->prepare("UPDATE SanPham SET TenSP=?, Hang=?, NgayRaMat=?, Gia=?, SoLuong=? WHERE Id=?");
        $stmt->bind_param("sssiss",$ten,$hang,$ngay,$gia,$soluong,$id);
        $stmt->execute();
        $stmt->close();
    } else {
        // Đổi Id → insert mới + delete cũ
        // 1. Kiểm tra Id mới đã tồn tại chưa
        $stmt = $conn->prepare("SELECT Id FROM SanPham WHERE Id=?");
        $stmt->bind_param("s",$id);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows>0){
            echo json_encode(['status'=>'error','message'=>'Id mới đã tồn tại']);
            $stmt->close();
            $conn->rollback();
            exit();
        }
        $stmt->close();

        // 2. Cập nhật Id trong SanPham
        $stmt = $conn->prepare("UPDATE SanPham SET Id=?, TenSP=?, Hang=?, NgayRaMat=?, Gia=?, SoLuong=? WHERE Id=?");
        $stmt->bind_param("ssssis",$id,$ten,$hang,$ngay,$gia,$soluong,$oldId);
        $stmt->execute();
        $stmt->close();

        // 3. Cập nhật Id trong ChiTietSanPham
        $stmt = $conn->prepare("UPDATE ChiTietSanPham SET Id=? WHERE Id=?");
        $stmt->bind_param("ss",$id,$oldId);
        $stmt->execute();
        $stmt->close();

        // 4. Xử lý ảnh: nếu có file mới, xóa file cũ
        if(isset($_FILES['image']) && $_FILES['image']['error']===0){
            $oldImage = "../images/phones/".$oldId.".jpg";
            if(file_exists($oldImage)) unlink($oldImage);
        }
    }

    // =============================
    // Cập nhật ChiTietSanPham
    // =============================
    $stmt = $conn->prepare("UPDATE ChiTietSanPham SET ManHinh=?, CongNgheManHinh=?, Camera=?, Chip=?, BoNhoTrong=?, Ram=?, Pin=?, DoPhanGiaiManHinh=?, TinhNangManHinh=? WHERE Id=?");
    $stmt->bind_param("ssssssssss",$manhinh,$congnghe,$camera,$chip,$bonho,$ram,$pin,$dophangiai,$tinhnang,$id);
    $stmt->execute();
    $stmt->close();

    // =============================
    // Lưu ảnh mới nếu có
    // =============================
    if(isset($_FILES['image']) && $_FILES['image']['error']===0){
        $targetDir = "../images/phones/";
        if(!is_dir($targetDir)) mkdir($targetDir,0777,true);
        $targetFile = $targetDir . $id . ".jpg";
        move_uploaded_file($_FILES['image']['tmp_name'],$targetFile);
    }

    $conn->commit();
    echo json_encode(['status'=>'success']);

} catch(Exception $e){
    $conn->rollback();
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}

?>