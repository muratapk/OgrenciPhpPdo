<?php
$host="localhost";
$user="root";
$pass="";
$db="ogrencilerdb";
$charset="utf8mb4";
$dsn="mysql:host=$host;dbname=$db;charset=$charset";
//veritabanı bağlanmak için kullanılacak hosting ve database yolu ve isimlerini
//buraya yazıyor
$options=[
PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,//HATALARI EXCEPTION OLARAK FIRLAT
PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,//VARSAYILAN VERİ ÇEKME YÖNTEMİ
PDO::ATTR_EMULATE_PREPARES=>false,//prepare statment kullan

];
try{
  $pdo=new PDO($dsn,$user,$pass,$options);
}
catch(PDOException $e)
{
   die("Veritabanı Bağlantı Hatası".$e->getMessage());
}

?>