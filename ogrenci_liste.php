<?php
require_once("baglan.php");
$sql="Select * from bilgi";
$stmt=$pdo->prepare($sql);
$stmt->execute();
$data=$stmt->fetchAll();

?>
<a href="index.php?page=ogrenci_ekle" class="btn btn-primary">Ekle</a>
<table border="1" class="table table-hover">
<thea>
    <tr>
    <th>Adı</th><th>Soyadı</th><th>Numarası</th>
    <th>Sınıfı</th><th>Doğum Tarihi</th><th>Resim</th>
    <th>Düzelt</th><th>Silme</th>
    </tr>
    <tbody>
    <?php
       foreach($data as $satir):
        ?> 
      <tr>
      <td><?= $satir["Adi"];?></td>
      <td><?= $satir["Soyadi"];?></td> 
      <td><?= $satir["numara"];?></td>
      <td><?= $satir["sinif"];?></td>
      <td><?= $satir["dogumtarihi"];?></td>
      <td><?= $satir["resim"];?></td>
      <td><a class="btn btn-danger" href="index.php?page=ogrenci_duzelt&id=<?=$satir["Id"];?>">Düzelt</a></td>
      <td><a class="btn btn-warning" href="index.php?page=ogrenci_silme&id=<?=$satir["Id"];?>">Silme</a></td>
       </tr>
       <?php 
       endforeach;
    ?>
    </tbody>

</table>