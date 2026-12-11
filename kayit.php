<?php
require_once("baglan.php");
$resimAd=$_FILES['resim']['name'];//dosya adını adını al
$tipi=$_FILES['resim']['type'];//dosya tipini al
$boyut=$_FILES['resim']['size'];//dosyanın boyutunu al
$atik=$_FILES['resim']['tmp_name'];//geçici dosya adını al
$yeniad=date("y-m-d-h-s").$resimAd;
$uzanti = pathinfo($resimAd, PATHINFO_EXTENSION);
//.jpg gif png
$yol="uploads/".$yeniad;
if($boyut>5*1024*1024)
  {
    die("Dosya boyutu 5 Mb Büyük Olamaz");
  }
if($uzanti!="images/jpeg" or $uzanti!="images/gif" or $uzanti!="images/png" or $uzanti!="images/jpg")
  {
    die("Dosya Tipi jpg gif png olmalı");
  }
move_uploaded_file($atik,$yol);

$Adi=$_POST["Adi"];
$Soyadi=$_POST["Soyadi"];
$sinif=$_POST["sinif"];
$numara=$_POST["numara"];
$dogumtarihi=$_POST["dogumtarihi"];
$resim=$yol;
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