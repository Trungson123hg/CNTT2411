<?php
include("../config/config.php");

$sql = "SELECT 
SanPham.Id,
TenSP,
Hang,
Gia,
NgayRaMat,
SoLuong,
ManHinh,
CongNgheManHinh,
Camera,
Chip,
BoNhoTrong,
Ram,
Pin,
DoPhanGiaiManHinh,
TinhNangManHinh
FROM SanPham
JOIN ChiTietSanPham ON SanPham.Id = ChiTietSanPham.Id";

$result = mysqli_query($conn,$sql);

$phonedetail = [];

while ($row = mysqli_fetch_assoc($result)){

$phonedetail[] = [
"id"=>$row["Id"],
"name"=>$row["TenSP"],
"brand"=>$row["Hang"],
"price"=>$row["Gia"],
"date"=>$row["NgayRaMat"],
"soluong"=>$row["SoLuong"],
"image"=>"../images/".$row["Id"].".jpg",

"screen"=>$row["ManHinh"],
"screenTech"=>$row["CongNgheManHinh"],
"camera"=>$row["Camera"],
"chip"=>$row["Chip"],
"storage"=>$row["BoNhoTrong"],
"ram"=>$row["Ram"],
"battery"=>$row["Pin"],
"screenRes"=>$row["DoPhanGiaiManHinh"],
"screenFeatures"=>$row["TinhNangManHinh"]
];

}

echo json_encode($phonedetail);
?>