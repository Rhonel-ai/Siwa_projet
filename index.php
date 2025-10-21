<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Dashboard</title>
  <?php include_once('includes/css.php') ?>

  <?php
  if (!isset($_SESSION))
    session_start();
  $config = isset($_SESSION['config']) ? $_SESSION['config'] : "accueil";
  $idenreg = isset($_SESSION['idenreg']) ? $_SESSION['idenreg'] : null;
  include_once('Traitements/fonctionglobales.php');
  ?>

</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <!-- Preloader -->
    <?php include_once('includes/preloader.php') ?>

    <!-- Navbar -->
    <?php include_once('includes/navbar.php') ?>

    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <?php include_once('includes/sidebar.php') ?>

    <!-- Content Wrapper. Contains page content -->
    <form id="myform" name="myform" action="Traitements/traitement.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" id="config" name="config" value="<?php echo $config; ?>" style="display:none" />
      <input type="hidden" id="idenreg" name="idenreg" value="<?php echo $idenreg; ?>" style="display:none" />

                <?php
                  switch ($config) {
                    case "accueil":
                      include_once('includes/corps.php');
                      break;
                    case "categorie":
                    case "marque":
                    case "produit":
                      include_once('Traitements/Listes/parametre.php');
                      break;
                    case "nouveau-categorie":
                    case "modifier-categorie":
                    // case "supprimer-categorie":
                      include_once('Traitements/Formulaires/formParametre.php');
                      break;

                  }
                ?>

    </form>

    <!-- /.content-wrapper -->
    <?php include_once('includes/footer.php') ?>

    <!-- Control Sidebar -->

    <!-- /.control-sidebar -->
  </div>
  <!-- ./wrapper -->
  <?php include_once('includes/js.php') ?>
</body>

</html>
