<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard.js"></script>


<!-- DataTables  & Plugins -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="plugins/jszip/jszip.min.js"></script>
<script src="plugins/pdfmake/pdfmake.min.js"></script>
<script src="plugins/pdfmake/vfs_fonts.js"></script>
<script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>


<script src="dist/js/bootstrap-fileupload.js"></script>


<script>
  function typenumerique(X) {
    result = "";

    for (I = X.value.length - 1; I >= 0; I--) {
      character = X.value.charAt(I);
      if (!/[0-9]/.test(character))
        continue;
      result = character + result;
      //            cpt++;
      //            if (cpt % 3 === 0 && I > 0)
      //                result = " " + result;
    }
    X.value = result;
  }
  function typemontant(X) {
    result = "";
    cpt = 0;
    for (I = X.value.length - 1; I >= 0; I--) {
      character = X.value.charAt(I);
      if (!/[0-9]/.test(character))
        continue;
      result = character + result;
      cpt++;
      if (cpt % 3 === 0 && I > 0)
        result = " " + result;
    }
    X.value = result;
  }

  function typetelephone(X) { //alert(X.name);


    result = "";
    cpt = 0;

    //       if(X.value.length-1 < 10){
    for (I = X.value.length - 1; I >= 0; I--) {
      character = X.value.charAt(I);
      if (!/[0-9]/.test(character))
        continue;
      result = character + result;
      cpt++;

      if (cpt % 2 === 0 && I > 0)
        result = " " + result;
    }
    //       }
    X.value = result;
  }


  function sansEspace(chaine) {
    return chaine.replace(/\s/g, "");
  }


  function enMajuscule(idchamp, nbCar = 0) {
    var m = document.getElementById(idchamp).value;
    //var t= parseInt(m.length);
    if (parseInt(nbCar) > 0) {
      if (parseInt(m.length) <= parseInt(nbCar))
        document.getElementById(idchamp).value = document.getElementById(idchamp).value.toUpperCase();
    } else {
      document.getElementById(idchamp).value = document.getElementById(idchamp).value.toUpperCase();
    }
  }
  function enMinuscule(idchamp, nbCar = 0) {
    var m = document.getElementById(idchamp).value;
    //var t= parseInt(m.length);
    if (parseInt(nbCar) > 0) {
      if (parseInt(m.length) <= parseInt(nbCar))
        document.getElementById(idchamp).value = document.getElementById(idchamp).value.toLowerCase();
    } else {
      document.getElementById(idchamp).value = document.getElementById(idchamp).value.toLowerCase();
    }
  }
  function afficher(cas) {
    document.getElementById('config').value = cas;
    document.forms['myform'].submit();
  }

  function nouveau(cas) {

    document.getElementById('idenreg').value = null;
    document.getElementById('config').value = cas;
    document.forms['myform'].submit();
  }

  function modifier(cas,idenreg) {

    document.getElementById('idenreg').value = idenreg;
    document.getElementById('config').value = cas;
    document.forms['myform'].submit();
  }
  function supprimer(cas,idenreg) {

    document.getElementById('idenreg').value = idenreg;
    document.getElementById('config').value = cas;
    document.forms['myform'].submit();
  }


  function valider(cas) {
    let chp = '';
    let labels = '';
switch (cas) {
  case 'enregistrer-categorie':
    chp = 'libelle';
    labels = 'le libellé';
    break;
}

    if (controleVide(chp, labels) === true) {
      document.getElementById('config').value = cas;
      document.forms['myform'].submit();
    }
  }

  function appliqueDatatable() {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  }
  function appliqueClassDatatable() {
    $(".tableDT").DataTable({
      "responsive": true, "lengthChange": true, "autoWidth": true,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('.tableDT_wrapper .col-md-6:eq(0)');

  }

  function controleVide(champs, labels) {
    var tch = champs.split('|');
    var tlab = labels.split('|');
    if (tch.length !== tlab.length) {
      alert("Les paramètres ne concordent pas");
    } else {
      var n = tch.length;
      for (let i = 0; i < n; i++) {
        if (document.getElementById(tch[i]).value === '' | document.getElementById(tch[i]).value === '0') {
          alert(tlab[i] + " ne peut pas être vide");
          document.getElementById(tch[i]).focus();
          return false;
        }
      }
    }
    return true;
  }


  appliqueClassDatatable();
  // appliqueDatatable();

  // $('.select2').select2();

</script>
