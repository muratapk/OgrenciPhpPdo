<?php
require_once("baglan.php");
$sql="insert into bilgi(adi,soyadi,sinif,numara,dogumtarihi,resim) values (:adi,:soyadi,:sinif,:numara,:dogumtarihi,:resim)";
$stmt=$pdo->prepare($sql);
$stmt->execute([
  ':adi'=>'Zeynep',
  ':soyadi'=>'Zehra',
  ':sinif'=>'10A',
  ':numara'=>917,
  ':dogumtarihi'=>1972-04-30,
  ':resim'=>'zehra.jpg',


]);
echo "Eklenen Kaydın Id Numarası:".$pdo->lastInsertId();
$stmt=$pdo->prepare("select * from bilgi");
$stmt->execute();
$ogrenci=$stmt->fetchAll();//tüm kayıtları dizi formatına getir
foreach($ogrenci as $satir)
    {
        echo "----".$satir['Adi'].$satir['Soyadi'].$satir['sinif']."<br>";
    }

?>