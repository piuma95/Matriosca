<?php 
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/functions.inc.php"); 

$intpagina = 'Recupero dati anagrafici e di supporto di pratiche chiuse prima del 31/12/2023';
$specpagina = '';

$azione = 'elenco';
if (isset($_GET['azione'])) { $azione = htmlspecialchars($_GET['azione']); }
if (isset($_POST['azione'])) { $azione = htmlspecialchars($_POST['azione']); }

if ($azione == 'elenco')
   { 
	$output .= '<div class="table-responsive">';
	$output .= '<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0" style="font-size: .9em;">';
	$output .= '<thead>';
	$output .= '<tr>';
	$output .= '<th>Nominativo</th>';
	$output .= '<th>Pratica</th>';
	$output .= '<th>Data apertura</th>';
	$output .= '<th>Data chiusura</th>';
	$output .= '<th>Ultimo aggiornamento</th>';
	$output .= '<th>Note</th>';
	$output .= '<th></th>';
	$output .= '</tr>';
	$output .= '</thead>';
	$output .= '<tbody>';
	$sql = 'SELECT t1.NOMINATIVO, t2.* FROM old_anag_pers as t1 INNER JOIN old_anag_dett as t2 USING(IDANAG) WHERE t2.IDCENTRO = '.$_SESSION['idcentroop'].' AND t2.REC like "N" ORDER BY t1.NOMINATIVO';
	$dati = mysqli_query($conn, $sql); 
	while ($row = mysqli_fetch_assoc($dati))
	   {
		$output .= '<td>'.$row['NOMINATIVO'].'</td>';
		$output .= '<td>'.$row['NUMPRA'].'</td>';
		$output .= '<td>'.ctod($row['IN_CARICO']).'</td>';
		$output .= '<td>'.ctod($row['IN_CARICO_FINE']).'</td>';
		$output .= '<td>'.ctod($row['ULTAGG']).'</td>';
		$output .= '<td>'.$row['INCIPIT'].'</td>';
		$output .= '<td><a onClick="return confirm(\'Sei sicura/o di voler effettuare il recupero?\')" href="?azione=recupera&idanag='.$row['IDANAG'].'"><img src="images/trasf_f2.png" style="height: 20px;" title="Effettua il recupero"></a></td>';
		$output .= '</tr>';
	   }
	$output .= '</tbody>';
	$output .= '</table>';
	$output .= '</div>';
   }
   
if ($azione == 'recupera')
   { 
    $idanag_old = filter_input (INPUT_GET, 'idanag', FILTER_SANITIZE_NUMBER_INT);
	
	// trasferimento anagrafe
    $isql = 'INSERT INTO ca3_anagrafe(NOMINATIVO, SESSO, DTNASC, CCAT, CODFISC, DOC_ID, NDOC_ID) SELECT NOMINATIVO, SESSO, DTNASC, substring(CODFISC,12,4), CODFISC, DOC_ID, NDOC_ID FROM old_anag_pers WHERE IDANAG = '.$idanag_old;
	mysqli_query($conn,$isql);
	$idanag = mysqli_insert_id($conn);
	$isql = 'UPDATE ca3_anagrafe SET IDOP = '.$_SESSION['idop'].', DATAAGG = "'.date('Ymd').'" WHERE IDANAG = '.$idanag;
	mysqli_query($conn,$isql);
	
	// creazione nucleo
	// ultimo idnucleo
	$sql_last = 'SELECT max(IDNUCLEO) FROM ca3_nucleo';
	$dati_last = mysqli_query($conn,$sql_last);
	$row_last = mysqli_fetch_row($dati_last);
	$idnucleo = $row_last[0] + 1;
	// aggiorna nucleo
	$isql = 'INSERT INTO ca3_nucleo(IDANAG, IDNUCLEO, CASA, TIPOFAM, IN_STATO, IDCENTRO, DATAAGG) VALUES('.$idanag.', '.$idnucleo.', "S", "T", "S", '.$_SESSION['idcentroop'].', "'.date('Ymd').'")';
	mysqli_query($conn,$isql);
	// copia presa in carico
	$isql = 'INSERT INTO ca2_anag_dett(IDCENTRO, IN_CARICO, IN_CARICO_FINE, ULTAGG, INCIPIT, NUMPRA, NUMFEAD, EL_PROBL, ALT_PROBL, ENTEINV, ENTEINV_ALT, DETT_EL_PROBL, CONSENSO) SELECT IDCENTRO, IN_CARICO, IN_CARICO_FINE, ULTAGG, INCIPIT, NUMPRA, NUMFEAD, EL_PROBL, ALT_PROBL, ENTEINV, ENTEINV_ALT, DETT_EL_PROBL, CONSENSO FROM old_anag_dett WHERE IDANAG = '.$idanag_old.' AND IDCENTRO = '.$_SESSION['idcentroop'];
	mysqli_query($conn,$isql);
	$idanag_dett = mysqli_insert_id($conn);
	// aggiorna nucleo
	$isql = 'UPDATE ca2_anag_dett SET IDNUCLEO = '.$idnucleo.' WHERE IDANAG_DETT = '.$idanag_dett;
	mysqli_query($conn,$isql);
	
	agglog($azione,'recupero','idnucleo='.$idnucleo);
	aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));

	header('Location:sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop']);
   }

   
?>
<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Caritas Sistema Matriosca</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.css" rel="stylesheet">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>	
    <link rel="icon" type="image/png" href="images/favicon.png">


</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-text mx-3"><img src="images/logo_caritas_2019.jpg" style="width: 80%;"></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">
			
			<?php 
			$nshow = 6;
			INCLUDE('include/sommario_0'.$_SESSION['livop'].'.inc.php'); 
			?> 

            <!-- Divider 
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) 
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
			-->
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow" style="height: auto;">

                    <!-- Sidebar Toggle (Topbar) -->
					<img src="images/solo_matriosca.png" style="padding-left: 10px;"><span style="margin-left: 20px; font-size: 1.2em; color: black;"><b>M</b>odello di <b>A</b>scolto <b>T</b>elematico <b>R</b>eg<b>I</b>onale <b>OS</b>servatorio <b>CA</b>ritas - Piemonte Valle d&rsquo;Aosta</span>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Alerts -->
						<?php INCLUDE("include/messaggi.inc.php"); ?>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600" style="font-size: .7em;">
								<?php 
								echo '<b>'.$_SESSION['nomeop'].'</b>';
								if (isset($_SESSION['diocesiop'])) { echo '<br>Diocesi di '.$_SESSION['diocesiop']; }
								if (isset($_SESSION['centroop'])) { echo '<br>'.$_SESSION['centroop']; }
								echo '<br>'.$alivello[$_SESSION['livop']];
								?>
								</span>
                            </a>
                            <!-- Dropdown - User Information -->
							<?php INCLUDE("include/menu_profilo.inc.php"); ?>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800"><?php echo $intpagina; ?></h1>

						<?php echo $output; ?>

                </div> 
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
					<?php INCLUDE("include/footer.inc.php"); ?>                    
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Bootstrap core JavaScript-->
	<script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/datatables-demo.js"></script>

</body>

</html>