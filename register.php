<?php
require_once("baglan.php");
if($_SERVER["REQUEST_METHOD"]==="POST")
    {
        $user=$_POST['user'];
        $pass=$_POST['pass'];
        $sql="insert into users(user,pass) values (:user,:pass)";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([
         ':user'=>$user,
         ':pass'=>$pass,

        ]);
        echo "<script>
            alert('Kayıt Başarılı');
            window.location.href='login.php';
        </script>";
    }


?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
  </head>
  <body>

  <div class="container">
    <div class="row my-5">
        <div class="col-md-6">
<form method="post" >
        <div class="input-group">
  <span class="input-group-text"  id="basic-addon1">@</span>
  <input type="text" class="form-control" name="user" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1">
</div>

<div class="input-group">
  <input type="password" class="form-control" name="pass" placeholder="Recipient’s username" aria-label="Recipient’s username" aria-describedby="basic-addon2">
  <span class="input-group-text" id="basic-addon2">@example.com</span>
</div>  
<br>
<input type="submit" value="Gönder" class="btn btn-success">
</form>


        </div>
    </div>
  </div>



    


    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
  </body>
</html>