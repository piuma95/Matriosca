<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
//print_r($_POST); EXIT;

$indice_an = '';
if (isset($_POST['indice_an'])) { $indice_an = $_POST['indice_an']; }
if (isset($_GET['indice_an'])) { $indice_an = filter_input (INPUT_GET, 'indice_an', FILTER_SANITIZE_STRING); }
$utente = '';
if (isset($_POST['utente'])) { $utente = trim($_POST['utente']); }
if (isset($_GET['utente'])) { $utente = trim(filter_input (INPUT_GET, 'utente', FILTER_SANITIZE_STRING)); }


if (empty($indice_an))
   { 
	// verifica esistenza utente in anagrafica e ripeti la procedura
	$sql = 'SELECT t2.IDANAG, t2.IDNUCLEO FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t1.NOMINATIVO like "'.$utente.'"';
	$dati=mysqli_query($conn,$sql);
    if (mysqli_num_rows($dati) > 0) 
	   { 
        $row=mysqli_fetch_row($dati);
        $indice_an = strzero($row[0],6).'_'.strzero($row[1],6);
		
        header('Location:?utente='.$utente.'&indice_an='.$indice_an); exit; 
	   }
	//
	$output .= '<div style="margin-left: 10px; font-weight: normal; height: 250px;">';
	$output .= 'Il nominativo <b>'.strtoupper($utente).'</b> non &egrave; presente in anagrafica.';
	if ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4)
	   {
		$output .= '<br><br>Puoi procedere in due diversi modi :';
		$output .= '<ol style="line-height: 2em;">';
		$output .= '<li>Hai digitato il nominativo o premuto il pulsante <b>per errore</b>. <a href="main2.php" style="text-decoration: underline;">Rinuncia e torna alla pagina Introduzione</a>.</li>';
		$output .= '<li>Sei <b>certa/o</b> di voler inserire il nuovo titolare di scheda e iniziare il supporto del CdA.';
		$output .= '<form method="post" action="sch_nuova.php?azione=newscheda">';
		$output .= '<input type="hidden" name="nominativo" value="'.strtoupper($utente).'">';
		$output .= '<div>Nominativo : '.strtoupper($utente).'</div>';
		$output .= '<div>Codice fiscale : <input type="text" name="codfisc" style="width: 180px;" maxlength="16"> (non obbligatorio)</div>';
		$output .= '<div style="margin-top: 10px;"><input type="submit" value="Prosegui nella procedura"></div>';
		$output .= '</form>';
		$output .= '</li>';
		$output .= '</ol>';
	   }
	else 
	   { 
		$output .= '<br><br><a href="main2.php" style="text-decoration: underline;">Torna alla pagina Introduzione</a>';
	   }
	$output .= '</div>';
   }
else   
   { 
	$idanag = intval(substr($indice_an,0,6)); $idnucleo = intval(substr($indice_an,7,6)); 
	// trova il nucleo
	$sql='SELECT t1.TIPOFAM, t2.NOMINATIVO, t2.CODFISC, t2.DTNASC FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.IDANAG = '.$idanag.' AND t1.IDNUCLEO = '.$idnucleo; 
	$dati=mysqli_query($conn,$sql);
	$row=mysqli_fetch_row($dati);
	
	$tipofam = $row[0]; $nominativo = $row[1]; $codfisc = $row[2];
	$maggiorenne = 'N'; if (datediff('A',$row[3],date('Ymd')) >= 18) { $maggiorenne = 'S'; }
	$intpagina = 'Richiesta accesso scheda per '.$nominativo;

	// verifica se è in carico
	$in_carico = 'N';
	$sql2 = 'SELECT IDCENTRO FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_SESSION['idcentroop'];
	$dati2 = mysqli_query($conn,$sql2);
	if (mysqli_num_rows($dati2) > 0) { $in_carico = 'S'; }
	// fine
	if ($in_carico == 'S')
	   { // nominativo in carico
		if ($tipofam == 'T')
		   { header('Location:sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop']); }
	    else
	       { 
			// trova il titolare del nucleo
			$sql='SELECT t2.NOMINATIVO FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.TIPOFAM like "T"';
			$dati=mysqli_query($conn,$sql);
			$row=mysqli_fetch_row($dati);
			$titolare = $row[0];
			// verifica che il familiare non sia già titolare
			$gia_titolare = 'N';
			$sql='SELECT t1.IDANAG FROM ca3_nucleo as t1 WHERE t1.IDANAG = '.$idanag.' AND t1.TIPOFAM like "T"';
			$dati=mysqli_query($conn,$sql);
			if (mysqli_num_rows($dati) > 0) { $gia_titolare = 'S'; }
			$output = '<div style="margin-left: 10px; font-weight: normal; height: 250px;">';
			$output .= '<b>'.$nominativo.'</b> &egrave; registrata/o nel nucleo familiare di <b>'.$titolare.'</b> che &egrave; TITOLARE della scheda.';
			//if ($in_carico == 'N') { $output .= '<br>Inoltre il nucleo familiare non risulta in carico al tuo Centro'; }
			$output .= '<br><br>Puoi procedere con le seguenti modalit&agrave; :';
			$output .= '<ol style="line-height: 2em;">';
			if ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4)
			   {
				$output .= '<li><a href="sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'" style="text-decoration: underline;">Utilizzare la scheda personale</a> di <b>'.$titolare.'</b> per registrare dati sul familiare</li>';
				if ($maggiorenne == 'S' AND $gia_titolare == 'N')
				   {
				    $output .= '<li><a href="sch_nuova.php?nominativo='.$nominativo.'&codfisc='.$codfisc.'&newtit=S" style="text-decoration: underline;">Inserire una nuova scheda</a> di cui <b>'.$nominativo.'</b> sar&agrave; TITOLARE e iniziare il supporto del CdA</li>';				
				   }
			   }
			else			  
			   {
				$output .= '<li><a href="sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'" style="text-decoration: underline;">Visualizzare la scheda del nucleo familiare</a> di <b>'.$titolare.'</b></li>';
			   }
			$output .= '</ol>';
			$output .= '</div>';
		   }
       }
	else
	   { // nominativo NON in carico
		header('Location:sch_condivisa.php?idnucleo='.$idnucleo); exit; 
	   }		   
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
		<!-- js specifici -->
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.css" rel="stylesheet">
 

<!--  <link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" /> -->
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
			$nshow = 1;
			//INCLUDE('include/sommario_nucleo.inc.php'); 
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
    <!-- <script src="vendor/jquery/jquery.min.js"></script> -->
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>