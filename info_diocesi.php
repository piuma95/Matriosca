<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Gestione Centro e Operatori';

$output = ''; $output2 = '';

$azione = 'form';
if (isset($_GET['azione'])) { $azione = htmlspecialchars($_GET['azione']); }
if (isset($_POST['azione'])) { $azione = htmlspecialchars($_POST['azione']); }
$idcentro = 0;
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }

if ($azione == 'form')
   {
	$iddiocesi = $_SESSION['iddiocesiop']; 
	
	$output .= '<table style="width: 100%;" cellpadding="6">';
	$output .= '<tr><td style="width: 10%;">Diocesi</td>';
	$output .= '<td style="width: 90%;">'.trova_diocesi($iddiocesi).'</td>';
	$output .= '</tr>';
	$output .= '</table>';
	
	$output .= '<div style="">';
	$output2 .= '<form method="post" name="info" action="?">';
	    $output2 .= '<select name="idcentro" style="font-size: .9em;" onChange="document.info.submit()">';
		$output2 .= '<option value="">Seleziona il centro</option>';
		$sql = 'SELECT IDCENTRO, NOME, CITTA FROM ca2_centri WHERE IDDIOCESI = '.$iddiocesi.' ORDER BY CITTA, NOME';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati))
		 {
		  $str = ''; if ($idcentro == $row[0]) { $str = 'selected'; }
		  $output2 .= '<option value="'.$row[0].'" '.$str.'>'.$row[2].' - '.$row[1].'</option>';
		 }
		$output2 .= '</select>';
		$output2 .= '</form>';
	$output .= '</div>';
	
	if ($idcentro > 0)
	   {
		  // elaborazioni
		  $sql2 = 'SELECT DATAIN FROM ca2_centri WHERE IDCENTRO = '.$idcentro;
		  $dati2 = mysqli_query($conn, $sql2);
		  $row2 = mysqli_fetch_row($dati2);
		  $data_avvio = $row2[0];
		  // accessi
		  $ultacc = 'sconosciuta';
		  $sql2 = 'SELECT max(DATAULTACC) FROM '.$db_main.'.accessi WHERE IDCENTRO = '.$idcentro;
		  $dati2 = mysqli_query($conn, $sql2);
		  if (mysqli_num_rows($dati2) > 0) 
			 { $row2 = mysqli_fetch_row($dati2); $ultacc = ctod($row2[0]); }
		  else
			 {
			  $sql2 = 'SELECT max(DATAULTACC) FROM '.$db_main.'.alt_accessi_rospo WHERE IDCENTRO = '.$idcentro;
			  $dati2 = mysqli_query($conn, $sql2);
			  if (mysqli_num_rows($dati2) > 0) { $row2 = mysqli_fetch_row($dati2); $ultacc = ctod($row2[0]); }
			 }
		  // aggiornamenti
		  $ultagg = 'sconosciuto';
		  $sql2 = 'SELECT max(ULTAGG) FROM ca2_anag_dett WHERE IDCENTRO = '.$idcentro; 
		  $dati2 = mysqli_query($conn, $sql2);
		  if (mysqli_num_rows($dati2) > 0) 
			 { 
			  $row2 = mysqli_fetch_row($dati2); 
			  if ($row2[0]) { $ultagg = ctod(substr($row2[0],0,8)); }
			 }
		  $sql2 = 'SELECT count(*) FROM '.$db_main.'.accessi WHERE IDCENTRO = '.$idcentro;
		  $dati2 = mysqli_query($conn,$sql2);
		  $row2 = mysqli_fetch_row($dati2);
		  $tutti = $row2[0];
		  // operatori
		  $alivcentro = array(); for ($i=3;$i<=6;$i++) { $alivcentro[$i] = 0; }
		  $sql2 = 'SELECT LIVELLO, count(*) FROM '.$db_main.'.accessi WHERE OPERA like "S" AND IDCENTRO = '.$idcentro.' GROUP BY LIVELLO';
		  $dati2 = mysqli_query($conn,$sql2);
		  while ($row2 = mysqli_fetch_row($dati2)) { $alivcentro[$row2[0]] = $row2[1]; }
		  $sql2 = 'SELECT OPERA FROM '.$db_main.'.accessi WHERE OPERA like "N" AND IDCENTRO = '.$idcentro;
		  $dati2 = mysqli_query($conn,$sql2);
		  $noacc = mysqli_num_rows($dati2);
		  $sql2 = 'SELECT ASCOLTA FROM '.$db_main.'.accessi WHERE OPERA like "N" AND ASCOLTA like "N" AND IDCENTRO = '.$idcentro;
		  $dati2 = mysqli_query($conn,$sql2);
		  $noatt = mysqli_num_rows($dati2);
		  //
		  $in_carico = 0;
		  $sql2 = 'SELECT count(*) FROM ca2_anag_dett WHERE IDCENTRO = '.$idcentro.' AND (IN_CARICO_FINE IS NULL OR IN_CARICO_FINE like "")';
		  $dati2 = mysqli_query($conn,$sql2);
		  if (mysqli_num_rows($dati2) > 0) { $row2 = mysqli_fetch_row($dati2); $in_carico = $row2[0]; }
		  $aintinc = array(); $aintreg = array(); $aservreg = array(); $anno1 = date('Y'); $anno2 = date('Y') - 1; 
		  for ($a=date('Y');$a>=date('Y')-1;$a--) { $aintinc[$a] = 0; $aintreg[$a] = 0; $aservreg[$a] = 0; }
		  for ($a=date('Y');$a>=date('Y')-1;$a--)
			  {
			   $sql2 = 'SELECT count(*) FROM ca3_incontri_'.$a.' WHERE IDCENTRO = '.$idcentro;
			   $dati2 = mysqli_query($conn,$sql2);
			   if (mysqli_num_rows($dati2) > 0) { $row2 = mysqli_fetch_row($dati2); $aintinc[$a] = $row2[0]; }
			  }
		  for ($a=date('Y');$a>=date('Y')-1;$a--)
			  {
			   $sql2 = 'SELECT count(*) FROM ca3_interventi_'.$a.' WHERE IDCENTRO = '.$idcentro;
			   $dati2 = mysqli_query($conn,$sql2);
			   if (mysqli_num_rows($dati2) > 0) { $row2 = mysqli_fetch_row($dati2); $aintreg[$a] = $row2[0]; }
			  }
		  for ($a=date('Y');$a>=date('Y')-1;$a--)
			  {
			   $sql2 = 'SELECT count(*) FROM ca3_servizi_gg_'.$a.' as a1 INNER JOIN ca3_servizi as a2 USING(IDSERVIZIO) WHERE a2.IDCENTRO = '.$idcentro;
			   $dati2 = mysqli_query($conn,$sql2);
			   if (mysqli_num_rows($dati2) > 0) { $row2 = mysqli_fetch_row($dati2); $aservreg[$a] = $row2[0]; }
			  }

		//
		$output2 .= '<table style="width: 100%; border: solid; margin-top: 20px;" cellpadding="6">';
		$output2 .= '<tr><td style="width: 25%; font-weight: bold; border: solid 1px;">Data avvio</td>';
		$output2 .= '<td style="width: 25%; border: solid 1px;">'.ctod($data_avvio).'</td>';
		$output2 .= '<td style="width: 25%; font-weight: bold; border: solid 1px;">Titolari/Famiglie supportati/e</td>';
		$output2 .= '<td style="width: 25%; border: solid 1px;">'.$in_carico.'</td>';
		$output2 .= '</tr>';
		$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Ultimo accesso operatore</td>';
		$output2 .= '<td style="border: solid 1px;">'.$ultacc.'</td>';
		$output2 .= '<td style="font-weight: bold; border: solid 1px;">Incontri '.$anno1.'</td>';
		$output2 .= '<td style="border: solid 1px;">'.$aintinc[$anno1].'</td>';
		$output2 .= '</tr>';
		$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Ultimo aggiornamento dati</td>';
		$output2 .= '<td style="border: solid 1px;">'.$ultagg.'</td>';
		$output2 .= '<td style="font-weight: bold; border: solid 1px;">Incontri '.$anno2.'</td>';
		$output2 .= '<td style="border: solid 1px;">'.$aintinc[$anno2].'</td>';
		$output2 .= '</tr>';
		$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Numero operatori centro</td>';
		$output2 .= '<td style="border: solid 1px;">'.$tutti.'</td>';
		$output2 .= '<td style="font-weight: bold; border: solid 1px;">Interventi registrati '.$anno1.'</td>';
		$output2 .= '<td style="border: solid 1px;">'.$aintreg[$anno1].'</td>';
		$output2 .= '</tr>';
		$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Accessi profilo Referente</td>';
		$output2 .= '<td style="border: solid 1px;">'.$alivcentro[3].'</td>';
		$output2 .= '<td style="font-weight: bold; border: solid 1px;">Interventi registrati '.$anno2.'</td>';
		$output2 .= '<td style="border: solid 1px;">'.$aintreg[$anno2].'</td>';
		$output2 .= '</tr>';
		$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Accessi profilo Operatore</td>';
		$output2 .= '<td style="border: solid 1px;">'.$alivcentro[4].'</td>';
		$output2 .= '<td style="font-weight: bold; border: solid 1px;">Servizi giornalieri registrati '.$anno1.'</td>';
		$output2 .= '<td style="border: solid 1px;">'.$aservreg[$anno1].'</td>';
		$output2 .= '</tr>';
		$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Accessi profilo Osservatore</td>';
		$output2 .= '<td style="border: solid 1px;">'.$alivcentro[5].'</td>';
		$output2 .= '<td style="font-weight: bold; border: solid 1px;">Servizi giornalieri registrati '.$anno2.'</td>';
		$output2 .= '<td style="border: solid 1px;">'.$aservreg[$anno2].'</td>';
		$output2 .= '</tr>';
		$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Accessi profilo Servizi</td>';
		$output2 .= '<td style="border: solid 1px;">'.$alivcentro[6].'</td>';
		$output2 .= '<td style="font-weight: bold; border: solid 1px;"></td>';
		$output2 .= '<td style="border: solid 1px;"></td>';
		$output2 .= '</tr>';
		$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Non accedono al sistema</td>';
		$output2 .= '<td style="border: solid 1px;">'.$noacc.'</td>';
		$output2 .= '<td style="font-weight: bold; border: solid 1px;"></td>';
		$output2 .= '<td style="border: solid 1px;"></td>';
		$output2 .= '</tr>';
		$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Non sono attivi</td>';
		$output2 .= '<td style="border: solid 1px;">'.$noatt.'</td>';
		$output2 .= '<td style="font-weight: bold; border: solid 1px;"></td>';
		$output2 .= '<td style="border: solid 1px;"></td>';
		$output2 .= '</tr>';
		$output2 .= '</table>';

		// elenco operatori
		$output2 .= '<a name="operatori"></a>';
		$output2 .= '<table style="width: 100%; border: solid; margin-top: 20px;" cellpadding="6">';
		$output2 .= '<tr>';
		$output2 .= '<td style="border: solid 1px;" width="35%" align="center"><b>Nominativo</b></td>';
		$output2 .= '<td style="border: solid 1px;" width="33%" align="center"><b>Informazioni e contatti</b></td>';
		$output2 .= '<td style="border: solid 1px;" width="32%" align="center"><b>Attivit&agrave;</b></td>';
		$output2 .= '</tr>';
		$sql = 'SELECT * FROM '.$db_main.'.accessi WHERE IDCENTRO = '.$idcentro.' ORDER BY NOMINATIVO'; 
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_assoc($dati))
		 {
			  $attivita = '';
			  if ($row['ASCOLTA'] == 'S') { $attivita .= '<div>Effettua colloqui</div>'; }
			  if ($row['OPERA'] == 'S') 
				 { 
				  $attivita .= '<div>'.$alivello[$row['LIVELLO']].' - UTENTE : '.$row['LOGIN']; 
				  $attivita .= '</div>';
				 }
			  if (empty($attivita)) { $attivita .= '<span style="color: red;">Operatore non pi&ugrave; attivo</span>'; }
			  $output2 .= '<tr>';
			  $output2 .= '<td valign="top" style="border: solid 1px;">';
			  $output2 .= utf8_decode($row['NOMINATIVO']);
			  $output2 .= '<div style="color: red; font-style: italic; font-size: 0.7em;">';
			  if ($row['DATAINS']) { $output2 .= 'Data avvio : '.ctod($row['DATAINS']).'<br>'; }
			  if ($row['DATAAGG']) { $output2 .= 'Data aggiornamento : '.ctod($row['DATAAGG']).'<br>'; }
			  if ($row['DATAULTACC']) { $output2 .= 'Data ultimo accesso : '.ctod($row['DATAULTACC']).'<br>'; }
			  $output2 .= '</div>';
			  $output2 .= '</td>';
			  $output2 .= '<td valign="top" style="border: solid 1px;">';
			  if ($row['NOME']) { $output2 .= 'Nome ascoltatore : '.$row['NOME'].'<br>'; }
			  if ($row['TEL']) { $output2 .= 'Tel : '.$row['TEL'].'<br>'; }
			  if ($row['EMAIL']) { $output2 .= '<a href="mailto:'.$row['EMAIL'].'">'.$row['EMAIL'].'</a><br>'; }
			  $output2 .= '</td>';
			  $output2 .= '<td valign="top" style="border: solid 1px;">'.$attivita.'</td>';
			  $output2 .= '</tr>';
		 }
		$output2 .= '</table>';
	   }
	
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
					<div class="card shadow mb-4">
						<div class="card-body">
						<?php echo $output2; ?>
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