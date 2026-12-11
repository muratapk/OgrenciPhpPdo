 <div class="container-fluid">

                    <!-- Page Heading -->
                   <?php
                   if(isset($_REQUEST['page']))
                     {
                        $page=$_REQUEST['page'];
                        switch($page)
                        {
                            case "ogrenci_liste":
                            require_once("ogrenci_liste.php");
                            break;
                            case "ogrenci_ekle":
                                require_once("ogrenci.php");
                                break;
                            case "ogrenci_duzelt":
                                require_once("duzelt.php");
                                break;
                            case "ogrenci_silme":
                                require_once("silme.php");
                                break;
                            case "guvenli_cikis":
                                require_once("guvenli_cikis.php");
                                break;
                            default:
                            echo "Aradığınız Sayfa bulunamadı";
                            break;

                        }
                     }

                   ?>

</div>