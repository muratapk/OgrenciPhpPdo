<?php
require_once("baglan.php");
$Id=$_REQUEST['id'];
$sql="select * from bilgi where Id=:Id";
$stmt=$pdo->prepare($sql);
$stmt->execute([
    ':Id'=>$Id,
]);
$data=$stmt->fetch();



?>

<form method="post" action="save.php">
<input type="hidden" name="Id" value="<?=$data['Id'];?>">
<input type="text" name="Adi" value="<?= $data['Adi'];?>" placeholder="Adınızı Girin :"/>
<br>
<input type="text" name="Soyadi" value="<?= $data['Soyadi'];?>" placeholder="Soyadını Girin :" />
<br>
<input type="text" name="sinif" value="<?= $data['sinif'];?>" placeholder="Sınıf Girin:"id="">
<br>
<input type="number" name="numara" value="<?= $data['numara'];?>" placeholder="Numaranızı Girin: " id="">
<br>
<input type="date" name="dogumtarihi" value="<?= $data['dogumtarihi'];?>" placeholder="Doğum Tarihini Girin:" id="">
<br>
<input type="text" name="resim" value="<?= $data['resim'];?>" placeholder="Resim Yükleyin" id="">
<input type="submit" value="Düzelt">
</form>