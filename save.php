<?php
require_once("baglan.php");
$Adi=$_POST["Adi"];
$Soyadi=$_POST["Soyadi"];
$sinif=$_POST["sinif"];
$numara=$_POST["numara"];
$dogumtarihi=$_POST["dogumtarihi"];
$resim=$_POST["resim"];
$Id=$_POST['Id'];
$sql="Update bilgi set Adi=:Adi,Soyadi=:Soyadi,numara=:numara,sinif=:sinif,
dogumtarihi=:dogumtarihi,resim=:resim where Id=:Id";
$stmt=$pdo->prepare($sql);
$stmt->execute([
 ':Adi'=>$Adi,
  ':Soyadi'=>$Soyadi,
  ':sinif'=>$sinif,
  ':numara'=>(int)$numara,
  ':dogumtarihi'=>$dogumtarihi,
  ':resim'=>$resim,
  ':Id'=>$Id,
]);
echo "Kaydınız Düzeltilmiştir...";

?>