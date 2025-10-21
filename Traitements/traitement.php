<?php 
//   print_r($_POST);
//  die();
include_once ("fonctionglobales.php");
if(!isset($_SESSION))  session_start();
$_SESSION['config']= isset($_POST['config'])?$_POST['config']:"accueil";
$_SESSION['idenreg'] = isset($_POST['idenreg']) ? $_POST['idenreg'] : "";
// info($_SESSION['config']);

switch ($_SESSION['config']) {

        case 'enregistrer-categorie':
           //Controle Doublon  champs obligatoires
         if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
            $rekdoublon="SELECT * FROM categorie WHERE libelle='".$_POST['libelle']." AND id!= '" . $_POST['idenreg'] . "' ";
       } else {
            $rekdoublon="SELECT * FROM categorie WHERE libelle='".$_POST['libelle']."' ";
        }
        $doub = doublon($rekdoublon);
        if (intval($doub) == 0) {

          $namefile='photo'; 
            // print_r($_POST);
            $repertoire=dirname(__FILE__).DIRECTORY_SEPARATOR."Photos".DIRECTORY_SEPARATOR."categories".DIRECTORY_SEPARATOR;
            $extension_autorisee=array("jpg","png","jpeg");
            $oldphoto = $_POST['oldphoto'];
            $photo=saveImport($namefile, $repertoire, $extension_autorisee);
            

          if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
            if($photo =='') $photo = $oldphoto;
            $rekete = " UPDATE categorie SET  libelle = '" . $_POST['libelle'] . "',description='" . $_POST['description'] . "',photo='" . $photo. "' ";
            $rekete .= " WHERE id = '" . $_SESSION['idenreg'] . "' ";
          } else {
            $rekete = " INSERT INTO `categorie`(`libelle`, `description`, `photo`) VALUES ";
            $rekete .= "('".$_POST['libelle']."','".$_POST['description']."','".$photo."') ";
           
          }

          executeSQL($rekete);
          $_SESSION['config'] = 'categorie';
    
        } else {
          info("Doublon d'information");
          if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
              $_SESSION['config'] = 'modif-categorie';        
          } else {        
              $_SESSION['config'] = 'nouveau-categorie';
          }
          ?>
          <script> window.history.back(); </script>
          <?php
        }
        break;
        case 'SUPPRclients':
          supprEnreg('client', $_POST['idenreg']);           
          $_SESSION['config'] = 'clients';
        break;
        
        case 'validerDemande':
            //Controle Doublon  champs obligatoires
            if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
                $rekdoublon="SELECT * FROM demande WHERE objet='".$_POST['objet']."'AND datedemande='".$_POST['datedemande']."'AND idclient='".$_POST['idclient']."' AND id!= '" . $_POST['idenreg'] . "'";
           } else {
                $rekdoublon="SELECT * FROM demande WHERE objet='".$_POST['objet']."'AND datedemande='".$_POST['datedemande']."'AND idclient='".$_POST['idclient']."'";
            }
            $doub = doublon($rekdoublon);
            if (intval($doub) == 0) {
              if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
                $rekete = " UPDATE demande SET  objet = '" . $_POST['objet'] . "',datedemande='" . $_POST['datedemande'] . "',idtype='" . $_POST['idtype'] . "',idclient='" . $_POST['idclient'] . "' ";
                $rekete .= " WHERE id = '" . $_SESSION['idenreg'] . "' ";
              } else {
                $rekete = " INSERT INTO `demande`(`objet`, `datedemande`, `idtype`, `idclient`) VALUES ";
                $rekete .= "('".$_POST['objet']."','".$_POST['datedemande']."','".$_POST['idtype']."','".$_POST['idclient']."') ";
               
              }

              executeSQL($rekete);
              $_SESSION['config'] = 'demandes';
        
            } else {
              info("Doublon d'information");
              if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
                  $_SESSION['config'] = 'MODIFdemande';        
              } else {        
                  $_SESSION['config'] = 'AddDemande';
              }
              ?>
              <script> window.history.back(); </script>
              <?php
            }
          break;
          case 'SUPPRdemandes':
            supprEnreg('demande', $_POST['idenreg']);           
            $_SESSION['config'] = 'demandes';
          break;
    
          case 'validerLeve':
            $namefile='croquis'; 
            // print_r($_POST);
            $repertoire=dirname(__FILE__).DIRECTORY_SEPARATOR."leves".DIRECTORY_SEPARATOR;
            $extension_autorisee=array("pdf");
            $croquisold = $_POST['croquisold'];
            $croquis=saveImport($namefile, $repertoire, $extension_autorisee);
            //Controle Doublon  champs obligatoires
            if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
              if($croquis == '')$croquis = $croquisold;
                $rekdoublon="SELECT * FROM leve WHERE dateleve='".$_POST['dateleve']."' AND idclient = '".$_POST['idclient']."' AND libelleleve = '".$_POST['libelleleve']."'";
           } else {
                $rekdoublon="SELECT * FROM leve WHERE dateleve='".$_POST['dateleve']."' AND '".$_POST['idutilisateur']."' AND '".$_POST['idclient']."'";
            }
                $doub = doublon($rekdoublon);
            if (intval($doub) == 0) {
              if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
                $rekete = " UPDATE leve SET  dateleve = '" . $_POST['dateleve'] . "',libelleleve = '".$_POST['libelleleve']."',croquis='" . $croquis . "',idutilisateur='" . $_POST['idutilisateur'] . "',idclient='" . $_POST['idclient'] . "' ";
                $rekete .= " WHERE id = '" . $_SESSION['idenreg'] . "' ";
              } else {
            $rekete = " INSERT INTO `leve`(`dateleve`,`libelleleve`,`croquis`, `idutilisateur`, `idclient`) VALUES ";
            $rekete .= "('".$_POST['dateleve']."','".$_POST['libelleleve']."','".$croquis."','".$_POST['idutilisateur']."','".$_POST['idclient']."') ";
              }

              executeSQL($rekete);
              $_SESSION['config'] = 'leves';
              // die($croquis);
        
            } else {
              info("Doublon d'information");
              if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
                  $_SESSION['config'] = 'MODIFleves';        
              } else {        
                  $_SESSION['config'] = 'addleve';
                  // die($croquis);
              }
              ?>
              <script> window.history.back(); </script>
              <?php
            }
            // die($croquis);
          break;
          case 'SUPPRleves':
            supprEnreg('leve', $_POST['idenreg']);           
            $_SESSION['config'] = 'leves';
          break;

          case 'validerProces':
            $namefile='resume'; 
            // print_r($_POST);
            $repertoire=dirname(__FILE__).DIRECTORY_SEPARATOR."resumes".DIRECTORY_SEPARATOR;
            $extension_autorisee=array("pdf");
            $resumeold = $_POST['resumeold'];
            $resume=saveImport($namefile, $repertoire, $extension_autorisee);
            //Controle Doublon  champs obligatoires
            if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
              if($resume == '')$resume = $resumeold;
                $rekdoublon="SELECT * FROM proces_verbal WHERE datepv='".$_POST['datepv']."' AND resume = '".$resume."'";
           } else {
                $rekdoublon="SELECT * FROM proces_verbal WHERE datepv='".$_POST['datepv']."' AND resume='".$resume."' AND idleve='".$_POST['idleve']."'";
            }
                $doub = doublon($rekdoublon);
            if (intval($doub) == 0) {
              if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
                $rekete = " UPDATE proces_verbal SET  datepv = '" . $_POST['datepv'] . "',resume='" . $resume . "',idleve='" . $_POST['idleve'] . "' ";
                $rekete .= " WHERE id = '" . $_SESSION['idenreg'] . "' ";
              } else {
            $rekete = " INSERT INTO `proces_verbal`(`datepv`, `resume`, `idleve`) VALUES ";
            $rekete .= "('".$_POST['datepv']."','".$resume."','".$_POST['idleve']."') ";
              }

              executeSQL($rekete);
              $_SESSION['config'] = 'proces';
                     
            } else {
              info("Doublon d'information");
              if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
                  $_SESSION['config'] = 'MODIFproces';        
              } else {        
                  $_SESSION['config'] = 'addproces';
                 
              }
              ?>
              <script> window.history.back(); </script>
              <?php
            }
          break;
          case 'SUPPRproces':
            supprEnreg('proces_verbal', $_POST['idenreg']);           
            $_SESSION['config'] = 'proces';
          break;

        case 'validerUtilisateur':
           //Controle Doublon  champs obligatoires
         if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
            $rekdoublon="SELECT * FROM utilisateur WHERE nomutilisateur='".$_POST['nomutilisateur']."'AND prenomutilisateur='".$_POST['prenomutilisateur']."' AND telephone='".$_POST['telephone']."' AND id!= '" . $_POST['idenreg'] . "'";
       } else {
            $rekdoublon="SELECT * FROM client WHERE nomutilisateur='".$_POST['nomutilisateur']."'AND prenomutilisateur='".$_POST['prenomutilisateur']."' AND telephone='".$_POST['telephone']."'";
        }
        $doub = doublon($rekdoublon);
        if (intval($doub) == 0) {
          if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
            $rekete = " UPDATE utilisateur SET  nomutilisateur = '" . $_POST['nomutilisateur'] . "',prenomutilisateur='" . $_POST['prenomutilisateur'] . "',telephone='" . $_POST['telephone'] . "' ";
            $rekete .= " WHERE id = '" . $_SESSION['idenreg'] . "' ";
          } else {
            $rekete = " INSERT INTO `utilisateur`(`nomutilisateur`, `prenomutilisateur`, `telephone`) VALUES ";
            $rekete .= "('".$_POST['nomutilisateur']."','".$_POST['prenomutilisateur']."','".$_POST['telephone']."') ";
           
          }

          executeSQL($rekete);
          $_SESSION['config'] = 'utilisateurs';
    
        } else {
          info("Doublon d'information");
          if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
              $_SESSION['config'] = 'MODIFutilisateurs';        
          } else {        
              $_SESSION['config'] = 'addutilisateur';
          }
          ?>
          <script> window.history.back(); </script>
          <?php
        }
        break;
        case 'SUPPRutilisateur':
          supprEnreg('utilisateur', $_POST['idenreg']);           
          $_SESSION['config'] = 'utilisateurs';
        break;
    
    default:
        # code...
        break;
}

?>

<script>
    document.location.href="../index.php";
</script>