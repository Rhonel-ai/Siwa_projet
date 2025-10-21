<div class="content-wrapper">
    <div class="container-fluid">
        <?php
        $donnees = array();
        $titre = "Liste ";
        $btn = '';
        $nouv = '';
        switch ($_SESSION['config']) {
            case 'categorie':
                $titre = " Liste des catégories de produit";
                $rekete = "SELECT * FROM categorie ORDER BY libelle";
                $donnees = executeSql($rekete);
                $entete = "Libellé|Description|Photo";
                $cols = "libelle|description|photo";
                $btn = 'modifier|supprimer';
                $nouv = 'nouveau-categorie';

                break;
            case 'marque':
                $titre = " Liste des marques de produit";
                $rekete = "SELECT * FROM marque ORDER BY libelle";
                $donnees = executeSql($rekete);
                $entete = "Libellé|Description|Photo";
                $cols = "libelle|description|photo";
                $btn = 'modifier|supprimer';
                $nouv = 'nouveau-marque';

                break;
            case 'produit':
                $titre = " Liste des produits";
                $rekete = "SELECT * FROM produit ORDER BY libelle";
                $donnees = executeSql($rekete);
                $entete = "Libellé|Description|Photo";
                $cols = "libelle|description|photo1";
                $btn = 'modifier|supprimer';
                $nouv = 'nouveau-produit';

                break;

            default:
                # code...
                break;
        }
        ?>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-10">
                                <h3 class="card-title"><?php echo $titre; ?></h3>
                            </div>

                            <div class="col-md-2">
                                 <button type="button" class="btn btn-block btn-outline-primary" onclick="nouveau('<?php echo $nouv; ?>');"><i class="fas fa-plus-circle"></i> Nouveau</button>
                            </div>

                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">

                        <?php
                        // print_r($categories);die();
                        if (count($donnees) > 0)
                            tableau_html($donnees, $entete, $cols,$btn);
                        ?>

                    </div>
                    <!-- /.card-body -->
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
</div>


<script>
   
</script>