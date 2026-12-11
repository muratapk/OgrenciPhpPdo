<?php
session_start();

session_destroy();
unset($_SESSION['user']);
unset($_SESSION['pass']);
echo "<script>
  alert('Sistemden Çıktıız');
  window.location.href='login.php';
</script>";

?>