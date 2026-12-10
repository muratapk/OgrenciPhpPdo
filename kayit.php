<?php
require_once("baglan.php");
$Adi=$_POST["Adi"];
$Soyadi=$_POST["Soyadi"];
$sinif=$_POST["sinif"];
$numara=$_POST["numara"];
$dogumtarihi=$_POST["dogumtarihi"];
$resim=$_POST["resim"];
$sql="insert into bilgi(adi,soyadi,sinif,numara,dogumtarihi,resim) values (:adi,:soyadi,:sinif,:numara,:dogumtarihi,:resim)";
$stmt=$pdo->prepare($sql);
$stmt->execute([
  ':adi'=>$Adi,
  ':soyadi'=>$Soyadi,
  ':sinif'=>$sinif,
  ':numara'=>(int)$numara,
  ':dogumtarihi'=>$dogumtarihi,
  ':resim'=>$resim,


]);
echo "Eklenen Kaydın Id Numarası:".$pdo->lastInsertId();

?>