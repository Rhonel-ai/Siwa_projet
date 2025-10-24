<?php
$donnees = array();
$titre = "Liste ";
$btn = '';
$nouv = '';
$photo = '';
 $idenreg=isset($_SESSION['idenreg'])?$_SESSION['idenreg']:'';
switch ($_SESSION['config']) {
    case 'nouveau-categorie':
    case 'modifier-categorie':
        $titre = " Enregistrement d'une catégorie de produit";
        $valider = 'enregistrer-categorie';
        $rekete = "SELECT * FROM categorie WHERE id='" . $idenreg . "'";
        $d = executeSql($rekete);
        $e = (count(value:$d) > 0) ? $d[0] : array();

        break;
    case 'supprimer-categorie':
        $titre = " Suppression d'une catégorie de produit";
        $valider = 'supprimer-categorie';
        $rekete = "DELETE FROM categorie WHERE id='" . $idenreg . "'";
        $d = executeSql($rekete);
        $e = (count(value:$d) > 0) ? $d[0] : array();

        break;

}
?>
<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">

                <!-- general form elements -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><?php echo $titre; ?></h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <!-- <form> -->
                    <div class="row">
                        <!-- left column -->
                        <div class="col-md-6">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="libelle">Libellé (*) </label>
                                    <input type="text" class="form-control" id="libelle" name="libelle"
                                        placeholder="Enter le libellé"
                                        value="<?php echo isset($e['libelle']) ? $e['libelle'] : ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea class="form-control" name="description" id="description" cols="3"
                                        placeholder="Enter la description" value = <?php echo isset($e['description']) ? $e['description'] : ''; ?>><?php echo isset($e['description']) ? $e['description'] : ''; ?></textarea>

                                </div>

                            </div>
                            <!-- /.card-body -->

                        </div>

                        <div class="col-md-2">

                            <div class="form-group">
                                <label><strong>Photo </strong></label>
                                <input type="hidden" id="oldphoto" name="oldphoto" value="<?php echo $photo; ?>">
                                <div class="control-group ">
                                    <div class="fileupload fileupload-new" data-provides="fileupload">
                                        <div class="  fileupload-preview thumbnail "
                                            style="width: 120px; height: 120px;">
                                            <img src="<?php echo $photo; ?>" />
                                        </div>
                                        <div>
                                            <?php if ($photo != '') { ?>
                                                <span class="btn btn-file btn-small btn-warning"><span
                                                        class="fileupload-new"><i
                                                            class="fa fa-camera-fill icon-white"></i></span>
                                                <?php } else { ?>
                                                    <span class="btn btn-file btn-small btn-success" title="Choisir"><span
                                                            class="fileupload-new"><i class="fa fa-camera"></i></span>
                                                    <?php } ?>
                                                    <span class="fileupload-exists btn-small btn-warning"
                                                        title="Changer"><i class="fa fa-camera"></i></span><input
                                                        type="file" name="photo" id="photo"
                                                        value="<?php echo $photo; ?>" /></span>
                                                <span class="btn btn-small btn-danger " data-dismiss="fileupload"
                                                    title="Supprimer"> <i class="fa fa-trash"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- /.card -->
                    </div>
                    <div class="card-footer">
                        <input type="button" class="btn btn-outline-primary" onclick="valider('<?php echo $valider; ?>');" value="Valider">
                         <a href="index.php" class="btn btn-secondary ml-2">Annuler</a>
                         <a href="#" class="btn btn-default ml-2" onclick="retour();">Retour</a>  
                    </div>
                    <!-- </form> -->
                    <!-- /.card -->
                </div>
                <!--/.col (right) -->
            </div>
            <!-- /.row -->
    </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
</div>

<script>
  function retour(){
    document.getElementById('config').value = 'categorie';
    document.getElementById('myform').submit();
  }

</script>
