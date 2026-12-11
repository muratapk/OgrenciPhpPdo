<?php
session_start();
require_once("baglan.php");
echo $user=$_POST['user'];
echo $pass=$_POST['pass'];
if($_SERVER["REQUEST_METHOD"]==="POST")
    {
        $user=trim($user);
        $pass=trim($pass);
        $sql="select * from users where user=:user and pass=:pass";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([
          ':user'=>$user,
          ':pass'=>$pass,
        ]);
        $data=$stmt->fetch();
        if($data)
            {
                $_SESSION['user']=$user;
                $_SESSION['pass']=$pass;
                session_regenerate_id(true);
                //echo "Giriş Başarılı";
               echo "<script>
                 alert('Giriş Başarılı');
                 window.location.href='index.php';
               
               </script>";
            }
            else
            {
                 echo "<script>
                 alert('Giriş Başarısız');
                 window.location.href='login.php';
               
               </script>";
            }
    }


?>