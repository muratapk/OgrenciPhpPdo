<?php include_once("header.php");?>
<?php
session_start();
if(!isset($_SESSION['user']))
    {
       echo "<script>
        alert('Yetkisiz Giriş Denemesi');
        window.location.href='login.php';
       
       </script>";
    }

?>
    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include_once("sidebar.php");?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include_once("menu.php");?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <?php include_once("blank.php");?>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
  <?php include_once("footer.php");?>