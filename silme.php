<?php
require_once("baglan.php");
$Id=$_REQUEST['id'];
$sql="Delete from bilgi where Id=?";
$stmt=$pdo->prepare($sql);
$stmt->execute([
    $Id,
]);
echo "Kaydınız Silinmiştir.";
//header("location:ogrenci_liste.php");//direkt yönledirme
//header("Refresh:5;url=ogrenci_liste.php");//5 saniye sonra
//yönlendirme yapıyor
// echo "<script>
// alert('Kaydınız Silinmiştir.');
// window.location.href='ogrenci_liste.php';
// </script>";ctrl+k+c gizler ctrl+k+u açar

?>