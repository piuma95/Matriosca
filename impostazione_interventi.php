<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Impostazione interventi effettuati dal Centro';

$output = ''; $output2 = '';

$azione = 'form';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }

if ($azione == 'form')
   {
	$idcentro = $_SESSION['idcentroop']; 
	$sql = 'SELECT * FROM ca2_centri WHERE IDCENTRO = '.$idcentro;
	$dati = mysqli_query($conn,$sql);
	$row = mysqli_fetch_assoc($dati);
	$iddiocesi = $row['IDDIOCESI'];
	$chiuso = 'N'; if ($row['DATAFINE']) { $chiuso = 'S'; }
	
	$output .= '<table style="width: 100%;" cellpadding="6">';
	$output .= '<tr><td style="width: 15%;">Diocesi</td>';
	$output .= '<td style="width: 85%;">'.trova_diocesi($iddiocesi).'</td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Denominazione</td>';
	$output .= '<td style="">'.$row['NOME'].'</td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Comune o zona</td>';
	$output .= '<td style="">'.$row['CITTA'].'</td>';
	$output .= '</tr>';
	$output .= '</table>';
    $output .= '<hr>';

    // trova categorie
	$acatric = array();
	$sql = 'SELECT SIGLA_P, DESCRIZIONE FROM ca3_elric26 WHERE LENGTH(SIGLA) = 3 GROUP BY SIGLA_P, DESCRIZIONE';
	$dati = mysqli_query($conn,$sql);
	while ($row = mysqli_fetch_row($dati)) { $acatric[$row[0]] = $row[1]; }
	// trova impostazioni
	$asigla_imp = array();
	$sql = 'SELECT SIGLA FROM ca3_interventi_cda WHERE IDCENTRO = '.$idcentro;
	$dati = mysqli_query($conn,$sql);
	while ($row = mysqli_fetch_row($dati)) { $asigla_imp[] = $row[0]; }
	//
	$output .= '<form id="info" name="info" action="?azione=salva" method="post">';
	$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';

	$output .= '<table style="width: 100%; border: solid; margin-top: 10px;" cellpadding="6">';
	foreach ($acatric as $catric => $descrizione)
	 {
	  $output .= '<tr style="border-top: solid;"><td colspan="2" style="font-weight: bold; background-color: #ddd; border: solid 1px;">'.$descrizione.'</td></tr>';
	  $lato = '';
	  $sql2 = 'SELECT * FROM ca3_elric26 WHERE SIGLA_P like "'.$catric.'" AND LENGTH(SIGLA) > 3 ORDER BY SIGLA';
	  $dati2 = mysqli_query($conn,$sql2);
	  while ($row2 = mysqli_fetch_assoc($dati2))
	   {
		if (!$lato) { $output .= '<tr>'; $lato = 'sx'; }
		if ($lato == 'sx') { $output .= '</tr><tr>'; }
		$str = ''; $bgcolor = '#ffffff'; 
		if (in_array($row2['SIGLA'],$asigla_imp)) { $str = 'checked'; $bgcolor = 'yellow'; }
		$output .= '<td style="width: 50%; background-color: '.$bgcolor.'; border: solid 1px;">';
		$output .= '<input type="checkbox" name="ric_'.$row2['SIGLA'].'" '.$str.'> ';
		$output .= $row2['DESCRIZIONE'];
		$output .= '</td>';
		if ($lato == 'sx') { $lato = 'dx'; } else { if ($lato == 'dx') { $lato = 'sx'; } }
	   }
	 } 
	if ($_SESSION['livop'] == 3 AND $chiuso != 'S') 
	   { 
		$output .= '<tr style="border-bottom: solid; background-color: #dddddd;">';
		$output .= '<td colspan="2" style="text-align: right; padding: 12px;">';
        $output .= '<input type="submit" value="Conferma e salva i dati" />'; 
		$output .= '</td>'; 
		$output .= '</tr>'; 
	   }

	$output .= '</table>';

	$output .= '</form>';
	
	
   }	 

if ($azione == 'salva')   
   {
    $isql = 'DELETE FROM ca3_interventi_cda WHERE IDCENTRO = '.$_SESSION['idcentroop'];
	mysqli_query($conn, $isql);
	
	$sql = 'SELECT SIGLA FROM ca3_elric26 WHERE LENGTH(SIGLA) > 3';
    $dati = mysqli_query($conn,$sql);
    while ($row = mysqli_fetch_row($dati))
     {
	  if (isset($_POST['ric_'.$row[0]])) 
	     {
		  $isql = 'INSERT INTO ca3_interventi_cda(IDCENTRO, SIGLA) VALUES('.$_SESSION['idcentroop'].', "'.$row[0].'")';
		  mysqli_query($conn, $isql);
		 }
	 }
	
	agglog($azione,'imp_interventi','idcentro='.$_SESSION['idcentroop']);

	header('Location:?');
   }	

?>
<!DOCTYPE html>
<html lang="en">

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
			$nshow = 5;
			INCLUDE('include/sommario_0'.$_SESSION['livop'].'.inc.php'); 
			?> 

            <!-- Nav Item - logout -->
            <li class="nav-item">
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-fw fa-sign-out-alt"></i>
                    <span>Esci dal programma</span></a>
            </li>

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

					<div class="card shadow mb-4">
						<div class="card-body">
						<?php echo $output; ?>
						</div>
					</div>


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

</body>

</html>