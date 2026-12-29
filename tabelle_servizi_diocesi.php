<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$iddiocesi = $_SESSION['iddiocesiop'];

$intpagina = 'Diocesi di '.trova_diocesi($iddiocesi).' - Erogazione di servizi';
$specpagina = 'Elenchi e tabelle di sintesi';

$azione = 'acquisisci';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
$idcentro = 0;
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
$anno = date('Y');
if (isset($_GET['anno'])) { $anno = filter_input (INPUT_GET, 'anno', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['anno'])) { $anno = filter_input (INPUT_POST, 'anno', FILTER_SANITIZE_NUMBER_INT); }

$amese['01'] = 'Gennaio';
$amese['02'] = 'Febbraio';
$amese['03'] = 'Marzo';
$amese['04'] = 'Aprile';
$amese['05'] = 'Maggio';
$amese['06'] = 'Giugno';
$amese['07'] = 'Luglio';
$amese['08'] = 'Agosto';
$amese['09'] = 'Settembre';
$amese['10'] = 'Ottobre';
$amese['11'] = 'Novembre';
$amese['12'] = 'Dicembre';

$acf_mese['A'] = '01';
$acf_mese['B'] = '02';
$acf_mese['C'] = '03';
$acf_mese['D'] = '04';
$acf_mese['E'] = '05';
$acf_mese['H'] = '06';
$acf_mese['L'] = '07';
$acf_mese['M'] = '08';
$acf_mese['P'] = '09';
$acf_mese['R'] = '10';
$acf_mese['S'] = '11';
$acf_mese['T'] = '12';

if ($azione == 'acquisisci')
   {
	$output .= '<form action="?" name="massimo" method="post">';
	$output .= 'Seleziona anno : <select name="anno">';
	//$output .= '<option></option>';
	for ($a=date('Y');$a>=date('Y')-1;$a--)
		{ 
		 $str = ''; if ($anno == $a) { $str = 'selected'; }
		 $output .= '<option '.$str.'>'.$a.'</option>'; 
		}
	$output .= '</select>';
	$output .= '<table border="0" cellpadding="1" style="width: 100%; margin: 30px 0 0 0px; border: solid thin;">';
	$output .= '<tr>';
	$output .= '<td style="vertical-align: top; padding: 10px;">';
	foreach ($atipo_s as $tipo => $desctipo)
	 {
	  $sql = 'SELECT * FROM ca3_servizi WHERE IDDIOCESI = '.$iddiocesi.' AND TIPO like "'.$tipo.'" ORDER BY IDCENTRO, NOME';
	  $dati = mysqli_query($conn, $sql);
	  if (mysqli_num_rows($dati) > 0)
		 {
		  $output .= '<div style="background-color: #ddd; font-weight: bold; padding: 10px; border-top: solid;">';
		  $str = ''; if ($tipo == $_POST['tipo']) { $str = 'checked'; }
		  $output .= $desctipo;
		  $output .= '</div>';
		  while ($row=mysqli_fetch_assoc($dati)) 
		   { 
			$bgcolor = ''; $avviso = '';
			if ($row['DATAFINE']) 
			   { 
		        $bgcolor = 'yellow'; 
				$avviso = '<span style="float: right; color: red;">Chiusura il '.ctod($row['DATAFINE']).'</span>'; 
			   }
			$output .= '<div style="background-color: '.$bgcolor.'; padding: 3px 0 3px 25px;">';
			$output .= '<input type="radio" name="idservizio" value="'.$row['IDSERVIZIO'].'" '.$str.' required> ';
			$output .= trova_centro($row['IDCENTRO']).' - '.$row['NOME'];
			$output .= $avviso;
			$output .= '</div>'; 
		   }
		 }
	 }
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr>';
	$output .= '<td colspan="2" style="vertical-align: top; padding: 10px; border-top: solid thin;">';
	$output .= '<input type="submit" name="elenco" value="ELENCO FRUITORI" style="font-size: 10px;">';
	$output .= '&nbsp;&nbsp;';
	$output .= '<input type="submit" name="tabella" value="TABELLA DI SINTESI" style="font-size: 10px;">';
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '</table>';  
	$output .= '</form>';  
   }

if (isset($_POST['elenco']))
   {
	$idservizio = $_POST['idservizio']; 
	$anno = $_POST['anno']; 
	$chiave = 'Servizi erogati anno '.$anno;
	$sql = 'SELECT * FROM ca3_servizi WHERE IDSERVIZIO = '.$idservizio;
	$dati = mysqli_query($conn,$sql);  
	$row = mysqli_fetch_assoc($dati);
	$tipo = $row['TIPO']; $nome_servizio = $row['NOME']; $idcentro = $row['IDCENTRO'];
	$output .= '<html><body>';
	$output .= '<table border="1">';
	$output .= '<tr><td colspan="3">'.$atipo_s[$tipo].'</td></tr>';
	$output .= '<tr><td colspan="3">'.$chiave.'</td></tr>';
	$output .= '<tr><td colspan="3">Diocesi di '.trova_diocesi($iddiocesi).'</td></tr>';
	$output .= '<tr><td colspan="3">'.trova_centro($idcentro).'</td></tr>';
	$output .= '<tr><td colspan="3">&nbsp;</td></tr>';
	$output .= '<tr>';
	$output .= '<td width="300" bgcolor="#dddddd">Nominativo</td>';
	$output .= '<td width="80" align="center" bgcolor="#dddddd">Genere</td>';
	$output .= '<td width="160" bgcolor="#dddddd">'.utf8_decode('Nazionalità').'</td>';
	$output .= '<td width="160" align="center" bgcolor="#dddddd">'.utf8_decode('Fascia età').'</td>';
	$output .= '</tr>'; 

	$sql = 'SELECT a2.IDNUCLEO FROM ca3_nucleo as a1 INNER JOIN ca3_servizi_gg_'.$anno.' as a2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a3 ON a1.IDANAG=a3.IDANAG WHERE a2.IDSERVIZIO = '.$idservizio.' GROUP BY a2.IDNUCLEO ORDER BY max(a3.NOMINATIVO)';
	//echo $sql; exit;
	$dati = mysqli_query($conn,$sql); 
	while ($row=mysqli_fetch_row($dati)) 
	 { 
      $sql2 = 'SELECT t1.DTNASC, t1.SESSO, t1.CCAT, t1.NOMINATIVO FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.TIPOFAM like "T" AND t2.IDNUCLEO = '.$row[0];
	  $dati2 = mysqli_query($conn,$sql2); 
	  $row2 = mysqli_fetch_row($dati2);
      // fascia età
	  $fascia = '?'; 
	  if ($row2[0]) 
		 {
		  $annonasc = substr($row2[0],0,4) + 0; 
		  $eta = $anno - $annonasc;
		  if ($eta < 25) { $fascia = $afasce['A']; }
		  if ($eta >= 25 AND $eta <= 45) { $fascia = $afasce['B']; }
		  if ($eta >= 46 AND $eta <= 60) { $fascia = $afasce['C']; }
		  if ($eta >= 61 AND $eta <= 75) { $fascia = $afasce['D']; }
		  if ($eta > 75) { $fascia = $afasce['E']; }
		 }
	  // fine fascia età
	  $output .= '<tr><td>'.$row2[3].'</td>';
	  $output .= '<td align="center">'.$row2[1].'</td>';
	  if (!empty($row2[2]))
	     { 
	      if (substr($row2[2],0,1) == 'Z') { $output .= '<td>'.trova_stato($row2[2]).'</td>'; } else { $output .= '<td>ITALIA</td>'; }
		 }
	  else
	     { $output .= '<td>Sconosciuta</td>'; }
	  $output .= '<td align="center">'.$fascia.'</td>';
	  $output .= '</tr>'; 
	 } 

	$output .= '</table>';
	$output .= '</body></html>';

	$nomefile = 'servizi_elenco_'.date('Ymd').'.xls'; 
	header('Content-Type: application/ms-excel');
	header('Content-Disposition:  attachment; filename='.$nomefile);

	echo $output;
	exit();
   }	
	   
if (isset($_POST['tabella']))
   {
	$idservizio = $_POST['idservizio']; 
	$anno = $_POST['anno']; $m1 = 1; $m2 = 12;
	$chiave = 'Servizi erogati anno '.$anno;
	$sql = 'SELECT * FROM ca3_servizi WHERE IDSERVIZIO = '.$idservizio;
	$dati = mysqli_query($conn,$sql);  
	$row = mysqli_fetch_assoc($dati);
	$tipo = $row['TIPO']; $nome_servizio = $row['NOME']; $idcentro = $row['IDCENTRO'];
	
	$atab_q = array(); 
	// servizi giornalieri
	$sql = 'SELECT SUBSTRING(DATA,1,6) as ANNOMESE, count(*) FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' GROUP BY ANNOMESE'; 
	$dati = mysqli_query($conn,$sql);    
	while ($row=mysqli_fetch_row($dati)) { $atab_q[$row[0]] = $row[1]; }
	
	$output .= '<html><body>';
	$output .= '<table border="1">';
	$output .= '<tr><td colspan="2">'.$atipo_s[$tipo].'</td></tr>';
	$output .= '<tr><td colspan="2">'.$chiave.'</td></tr>';
	$output .= '<tr><td colspan="2">Diocesi di '.trova_diocesi($iddiocesi).'</td></tr>';
	$output .= '<tr><td colspan="2">'.trova_centro($idcentro).'</td></tr>';
	$output .= '<tr><td colspan="2">&nbsp;</td></tr>';
	$output .= '<tr>';
	$output .= '<td width="150" align="center" bgcolor="#dddddd">Mese</td>';
	$output .= '<td width="150" align="center" bgcolor="#dddddd"><b>'.$nome_servizio.'</b></td>';
	$output .= '</tr>'; 
	$tot_serv = 0;
	for ($m=$m1;$m<=$m2;$m++)
	    {
		 $tot_mese = 0; 
		 $annomese = $anno.strzero($m,2);
	     $str_annomese = $amese[strzero($m,2)].' '.$anno;
		 $output .= '<tr><td align="center">'.$str_annomese.'</td>';
	     $output .= '<td align="center">'.$atab_q[$annomese].'</td>';
		 $tot_serv = $tot_serv + $atab_q[$annomese];
	     $output .= '</tr>'; 
	    }	 
	$output .= '<tr>';
	$output .= '<td align="center" bgcolor="#dddddd"><b>Totale</b></td>';
    $output .= '<td style="text-align: center;" bgcolor="#dddddd"><b>'.$tot_serv.'</b></td>'; 
	$output .= '</tr>'; 

	$output .= '</table>';
	$output .= '</body></html>';
	
	$nomefile = 'servizi_sintesi_'.date('Ymd').'.xls'; 
	header('Content-Type: application/ms-excel');
	header('Content-Disposition:  attachment; filename='.$nomefile);

	echo $output;
	exit();
	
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
			$nshow = 4;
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

					<div class="card shadow mb-4"> <!-- opzione 1 pagina introduzione -->	
					    <!--
						<div class="card-header py-3">
							<h6 class="m-0 font-weight-bold text-primary">Condizioni di selezione</h6>
						</div>
						-->
						<div class="card-body">
						<?php echo $output; ?>
						</div>
					</div>

				<!-- opzione 2 pagina introduzione -->	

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