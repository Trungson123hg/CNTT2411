<?php

include("../config/config.php");

$sql = "SELECT Id, TenSP, NgayRaMat FROM SanPham";
$result = mysqli_query($conn,$sql);

$phones = [];

while($row = mysqli_fetch_assoc($result)){

$phones[] = [
"id"=>$row["Id"],
"name"=>$row["TenSP"],
"image"=>"images/".$row["Id"].".jpg",
"date"=>date("d/m/Y",strtotime($row["NgayRaMat"]))
];

}

echo json_encode($phones);

?>