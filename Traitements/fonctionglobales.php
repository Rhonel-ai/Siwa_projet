<?php

// function seconnecter(){
        // Informations de connexion

        $host = 'localhost';        
        $dbname = 'siwabd';
        $username = 'root';
        $password = '';

        try {

            // Connexion à la base de données avec PDO
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // echo "Connexion réussie" . "<br></br>";

        } catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage();
        }

// }

           // Fonction pour exécuter une requête SQL sécurisée

           function executeSql($sql, $params = []) {
            global $pdo;
            try {
                
                if($sql ==""){
                    info("La requete est vide");
                }else{
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($params);
                    // Vérifier si la requête est un SELECT
                    if(stripos(strtolower($sql),'select')===0){
                            return   $stmt->fetchAll(PDO::FETCH_ASSOC);
                    } else {
                        return true; // Pour INSERT, UPDATE, DELETE
                    }
                }
            } catch (PDOException $e) {
                die("Erreur SQL : Une erreur est survenue lors du traitement. ".$e);
            }
        }

        // Fonction de validation et nettoyage des entrées utilisateur

    function nettoyer_input($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    function tableau_html($t,$liste_entete,$liste_colonne,$btn = "",$num = true,$class = ""){

        $config = isset($_SESSION['config'])? $_SESSION['config']:'accueil';
        $cfmodif = 'modifier-' .$config;
        $cfsuppr = 'supprimer-' .$config;
        

        $th = explode('|',$liste_entete);
        $tc = explode('|',$liste_colonne);

        if (count($th)!=count($tc)){
            ?>
            <script >alert("Le nombre de colonne d'entete doit etre egal au nombre de colonne de donner!")</script>
            <?php
        }else{
            echo '<div class="card-body">';
            echo '<table  class="table table-bordered table-striped tableDT">';
            // echo "<table $class id='example1'>";
                echo '<thead>';
                    echo "<tr>";
                        if ($num==true) {
                            echo "<th style= 'width:20px;'>N°</th>";
                        }
                        foreach ($th as $e ) {
                            echo "<th>".$e."</th>";
                        }
                        if ($btn!='') {
                            echo "<th>Boutons</th>";
                        }
                    echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";

                    foreach ($t as $i => $v ) {

                        echo "<tr>";                          
                            if ($num==true) {
                                echo "<td>".($i+1)."</td>";
                            }
                            foreach ($tc as $e ) {
                                echo "<td> $v[$e] </td>";
                            }
                            if ($btn!='') {
                                echo "<td>";

                                if(strpos($btn,'modifier')!==false){
                                    ?>
                                     <a href="#" class="btn btn-warning"  onclick="modifier('<?php echo $cfmodif ?>','<?php echo $v['id'] ?>');" style="margin-right: 2px; margin-left: 2px;" title="Modifier"><i class="fa fa-edit"></i></a>
                                    <?php
                                }
                                if(strpos($btn,'supprimer')!==false){
                                    ?>
                                    <a href="#" class="btn btn-danger"  onclick="supprimer('<?php echo $cfsuppr ?>','<?php echo $v['id'] ?>');" style="margin-right: 2px; margin-left: 2px;" title="Supprimer"><i class="fas fa fa-remove-format"></i></a>
                                    <?php
                                }
                                 echo "</td>";
                            }
                        echo "</tr>";

                    }

            echo "</tbody>";
            echo "</table>";
            echo "</div>";

        }

    }


    function doublon($sql){
        $result= executeSQL($sql);
       
        $n = count($result);
        //  die(count($result));
        if ($n>0) {
            return 1;
        } else {           
            return 0;
        }
    }
    
    function info($msg){
        ?>
         <script>alert('<?php echo addslashes($msg) ?>');</script>
        <?php
    }

    function saveImport($namefile, $repertoire, $extension_autorisee){
  
        // print_r($_FILES[$namefile]); 
       if(isset($_FILES[$namefile])&& $_FILES[$namefile]['error']==0){
           //verifions si le fichier n'est pas trop lourd 
           if($_FILES[$namefile]["size"]<=8000000){
               $infosfichier=pathinfo($_FILES[$namefile]["name"]);
               $extension= strtolower($infosfichier["extension"]);
               $basename=$infosfichier["basename"];
               if(in_array($extension, $extension_autorisee)){
                   if(move_uploaded_file($_FILES[$namefile]["tmp_name"],$repertoire.$basename)){
            // info('Merci déplacement'); die();
            return $basename;
        } else{ return '';
        }
    }
}else{
    info("le fichier est trop lourd"); return '';
}
       }
    }

    
    function chargerCombo($rekete, $idtable, $colonne, $idcombo, $choixdefaut = "Choisir...", $largeur = "210", $onchange = "", $idencours = "", $multiple = "", $idtabloRet = "") {
        $affich = "";    
        $onch = "";
        $largeur = ($largeur == '') ? '100%' : $largeur . 'px';

        if ($onchange != '')
            $onch = "onchange =" . $onchange; //."'";
        if ($multiple == "") {
            $affich .= "<select class='form-control select2' id='" . $idcombo . "' name='" . $idcombo . "' " . $onch . " style=' width:" . $largeur . ";' >";
        } else {
            $affich .= "<select class='form-control select2' multiple='" . $multiple . "' id='" . $idcombo . "'  name='" . $idtabloRet . "' " . $onch . " style='height: 30px; width: " . $largeur . "px;' >";
        }
        $affich .= "<option value='0'>--" . $choixdefaut . "--</option>";
        $result = executeSQL($rekete);
        if ($result) {
            foreach ($result as $list) {
                # code...
            // }
            // while ($list = $result->fetch()) {
                $depinit = "";
                if ($multiple == "") {
                    if ($list[$idtable] == $idencours) {
                        $depinit = 'selected=selected';
                    }
                } else {
                    if (in_array($list[$idtable], $idencours)) {
                        $depinit = 'selected=selected';
                    }
                }


                $affich .= "<option " . $depinit . " value=" . $list[$idtable] . ">";
                $affich .= $list[$colonne] . "</option>";
            }
            $affich .= "</select>";
        }
//$affich .= '</div>';
        return $affich;
    }

    
    function chargerComboa($rekete, $idtable, $colonne, $idcombo, $choixdefaut = "Choisir...", $largeur = "210", $onchange = "", $idencours = "", $multiple = "", $idtabloRet = "") {
        $affich = "";    // Functions::afficheBoiteMsg($onchange);
        $onch = "";
        $largeur = ($largeur == '') ? '100%' : $largeur . 'px';
//        $affich .= '<div class="form-group">';
        if ($onchange != '')
            $onch = "onchange =" . $onchange; //."'";
        if ($multiple == "") {
            $affich .= "<select class='form-control select2' id='" . $idcombo . "' name='" . $idcombo . "' " . $onch . " style=' width:" . $largeur . ";' >";
        } else {
            $affich .= "<select class='form-control select2' multiple='" . $multiple . "' id='" . $idcombo . "'  name='" . $idtabloRet . "' " . $onch . " style='height: 30px; width: " . $largeur . "px;' >";
        }
        $affich .= "<option value='0'>--" . $choixdefaut . "--</option>";
        $result = executeSql($rekete);
        if ($result) {
            foreach ($result as $list) {
            //     # code...
            // }
            // while ($list = $result->fetch()) {
                $depinit = "";
                if ($multiple == "") {
                    if ($list[$idtable] == $idencours) {
                        $depinit = 'selected=selected';
                    }
                } else {
                    if (in_array($list[$idtable], $idencours)) {
                        $depinit = 'selected=selected';
                    }
                }


                $affich .= "<option " . $depinit . " value=" . $list[$idtable] . ">";
                $affich .= $list[$colonne] . "</option>";
            }
            $affich .= "</select>";
        }
//$affich .= '</div>';
        return $affich;
    }


    function supprEnreg($table, $id){
     $rekete = " DELETE FROM ".$table." WHERE id = '" .$id . "' ";
        executeSQL($rekete);
    }

    
function onchangeCombo($confchange)
{
    $conf = 'Acceuil';
    switch ($confchange) {
        case 'changeAnnescoPaiement':
            $conf = 'paiement';
            $_SESSION['valChang']['idannesco'] = $_POST['idannesco'];
            $_SESSION['valChang']['idclasseannesco'] = $_POST['idclasseannesco'];
            break;
        case 'changeRolePermission':
            $conf = 'rolepermission';
            $_SESSION['valChang']['idprofil'] = $_POST['idprofil'];            
            break;
        case 'changeRolePermissions':
            $conf = 'rolepermissionMaj';
            $_SESSION['valChang']['idprofil'] = $_POST['idprofil'];            
            break;
    }
    return $conf;
}

?>