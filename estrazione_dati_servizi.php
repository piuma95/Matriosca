<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Elenchi e tabelle di sintesi';
$specpagina = '';

$azione = 'acquisisci';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
$iddiocesi = $_SESSION['iddiocesiop'];
$idcentro = $_SESSION['idcentroop'];
$anno = date('Y');
if (isset($_GET['anno'])) { $anno = filter_input (INPUT_GET, 'anno', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['anno'])) { $anno = filter_input (INPUT_POST, 'anno', FILTER_SANITIZE_NUMBER_INT); }
$data1 = '';
if (isset($_POST['data1'])) { $data1 = $_POST['data1']; }
$data2 = '';
if (isset($_POST['data2'])) { $data2 = $_POST['data2']; }
$idservizio = 0;
if (isset($_GET['idservizio'])) { $idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idservizio'])) { $idservizio = filter_input (INPUT_POST, 'idservizio', FILTER_SANITIZE_NUMBER_INT); }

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

$descrizione_servizio = '';
$sql2 = 'SELECT * FROM ca3_servizi WHERE IDSERVIZIO = '.$idservizio; 
$dati2=mysqli_query($conn,$sql2);  
$row2=mysqli_fetch_assoc($dati2);
$descrizione_servizio .= '<b>'.$atipo_s[$row2['TIPO']].'</b>'; $tipo_servizio = $row2['TIPO']; $nome_servizio = $row2['NOME'];
if ($row2['NOME']) { $descrizione_servizio .= ' - '.$row2['NOME']; }
$chiuso = 'N';
if ($row2['DATAFINE'] AND $row2['DATAFINE'] <= date('Ymd')) { $chiuso = 'S'; }
if ($chiuso == 'S') 
   { 
	$descrizione_servizio .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($row2['DATAFINE']).'</span></div>';
   }

//   
$intpagina .= '<br>'.$descrizione_servizio;

if ($azione == 'acquisisci')
   {
	$output .= '<form action="?" name="massimo" method="post">';
	$output .= '<input type="hidden" name="idservizio" value="'.$idservizio.'">';
	$output .= 'Anno ';
	$output .= '<select name="anno" onChange="document.massimo.submit()">';
	//$output .= '<option></option>';
	for ($a=date('Y');$a>=2020;$a--)
		{ 
		 $str = ''; if ($anno == $a) { $str = 'selected'; }
		 $output .= '<option '.$str.'>'.$a.'</option>'; 
		}
	$output .= '</select>';
	$datagma1 = $anno.'0101'; $datagma2 = $anno.'1231';
	$output .= '<font color="red">&nbsp;o dettagliare periodo&nbsp;</font>';
	$output .= 'dal <input type="date" name="data1"  value="'.gma_new($datagma1).'" min="'.date($anno.'-01-01').'" style="width: 150px;">';
	$output .= ' al <input type="date" name="data2"  value="'.gma_new($datagma2).'" style="width: 150px;">';
	$output .= '<div style="margin-top: 25px;">';
	$output .= '<input type="submit" name="elenco" value="ELENCO FRUITORI" style="padding: 0 20px 0 20px;">';
	$output .= '&nbsp;&nbsp;';
	$output .= '<input type="submit" name="tabella" value="TABELLA DI SINTESI" style="padding: 0 20px 0 20px;">';
	$output .= '</div>';
	
	$output .= '</form>';  
   }

if (isset($_POST['elenco']))
   {
	$tipo = $_POST['tipo']; 
	if (!$data2) { $data2=date('Ymd'); } else { $data2=amg_new($data2); }
	if ($data1) { $data1=amg_new($data1); }	else { $data1 = substr($data2,0,4).'0101'; }
	$anno = substr($data1,0,4);
	$chiave = 'Servizio erogato dal '.ctod($data1).' al '.ctod($data2);

	$output .= '<html><body>';
	$output .= '<table border="1">';
	$output .= '<tr><td colspan="3">'.$nome_servizio.'</td></tr>';
	$output .= '<tr><td colspan="3">'.$chiave.'</td></tr>';
	$output .= '<tr><td colspan="3">Diocesi di '.trova_diocesi($iddiocesi).'</td></tr>';
	$output .= '<tr><td colspan="3">'.trova_centro($idcentro).'</td></tr>';
	$output .= '<tr><td colspan="3">&nbsp;</td></tr>';
	$output .= '<tr>';
	$output .= '<td width="300" bgcolor="#dddddd">Nominativo</td>';
	$output .= '<td width="80" align="center" bgcolor="#dddddd">Genere</td>';
	$output .= '<td width="160" bgcolor="#dddddd">Stato Nazione nascita</td>';
	$output .= '<td width="80" align="center" bgcolor="#dddddd">'.utf8_decode('Età').'</td>';
	$output .= '<td width="160" align="center" bgcolor="#dddddd">'.utf8_decode('Fascia età').'</td>';
    $output .= '<td width="100" align="center" bgcolor="#dddddd">'.utf8_decode('Quantità erogata').'</td>';
	$output .= '</tr>'; 
	$tot_q = 0; 
	// servizi registrati giornalmente
	$sql = 'SELECT a3.NOMINATIVO, a2.IDNUCLEO, count(*) FROM ca3_servizi_gg_'.$anno.' as a2 INNER JOIN ca3_nucleo as a1 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a3 ON a3.IDANAG=a1.IDANAG WHERE a1.TIPOFAM like "T" AND a2.IDSERVIZIO = '.$idservizio;
	$sql .= ' AND a2.DATA >= "'.$data1.'" AND a2.DATA <= "'.$data2.'"'; 
	$sql .= ' GROUP BY a3.NOMINATIVO, a2.IDNUCLEO'; 
	$dati = mysqli_query($conn,$sql);    
	while ($row=mysqli_fetch_row($dati)) 
	 { 
	  $idnucleo = $row[1];
	  $sql2 = 'SELECT a1.SESSO, a1.DTNASC, a1.CCAT FROM ca3_anagrafe as a1 INNER JOIN ca3_nucleo as a2 USING(IDANAG) WHERE a2.IDNUCLEO = '.$idnucleo.' AND a2.TIPOFAM like "T"';
	  $dati2 = mysqli_query($conn,$sql2);    
	  $row2 = mysqli_fetch_row($dati2);
	  if ($row2[1]) 
		 {
		  $annonasc = intval(substr($row2[1],0,4)); $annoric = intval(substr($data1,0,4));
		  $eta = $annoric - $annonasc;
		  if ($eta < 25) { $fascia = $afasce['A']; }
		  if ($eta >= 25 AND $eta <= 45) { $fascia = $afasce['B']; }
		  if ($eta >= 46 AND $eta <= 60) { $fascia = $afasce['C']; }
		  if ($eta >= 61 AND $eta <= 75) { $fascia = $afasce['D']; }
		  if ($eta > 75) { $fascia = $afasce['E']; }
		 }
	  
	  //
	  $output .= '<tr><td>'.$row[0].'</td>';
	  $output .= '<td align="center">'.$row2[0].'</td>';
	  if (!empty($row2[2]))
	     { 
	      if (substr($row2[2],0,1) == 'Z') 
		     { $output .= '<td>'.trova_stato($row2[2]).'</td>'; } else { $output .= '<td>ITALIA</td>'; }
		 }
	  else
	     { $output .= '<td>Sconosciuta</td>'; }
	  $output .= '<td align="center">'.$eta.'</td>';
	  $output .= '<td align="center">'.$fascia.'</td>';
	  $output .= '<td align="center">'.$row[2].'</td>'; $tot_q = $tot_q + $row[2];
	  $output .= '</tr>'; 
	 } 
	$output .= '<tr>';
	$output .= '<td align="right" bgcolor="#dddddd" colspan="5"><b>Totale</b></td>';
    $output .= '<td align="center" bgcolor="#dddddd"><b>'.$tot_q.'</b></td>';
	$output .= '</tr>'; 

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
	$tipo = $_POST['tipo']; 
	if (!$data2) { $data2=date('Ymd'); } else { $data2=amg_new($data2); }
	if ($data1) { $data1=amg_new($data1); }	else { $data1 = substr($data2,0,4).'0101'; }
	$anno = substr($data1,0,4); $m1 = intval(substr($data1,4,2)); $m2 = intval(substr($data2,4,2)); 
	$chiave = 'Servizi erogati dal '.ctod($data1).' al '.ctod($data2);
	
	$atab_q = array(); 
	// servizi giornalieri
		$sql = 'SELECT SUBSTRING(DATA,1,6) as ANNOMESE, count(*) FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio;
		$sql .= ' AND DATA >= "'.$data1.'" AND DATA <= "'.$data2.'"'; 
		$sql .= ' GROUP BY ANNOMESE'; 
		$dati = mysqli_query($conn,$sql);    
		while ($row=mysqli_fetch_row($dati)) { $atab_q[$row[0]] = $row[1]; }
	$output .= '<html><body>';
	$output .= '<table border="1">';
	$output .= '<tr><td colspan="2">'.$nome_servizio.'</td></tr>';
	$output .= '<tr><td colspan="2">'.$chiave.'</td></tr>';
	$output .= '<tr><td colspan="2">Diocesi di '.trova_diocesi($iddiocesi).'</td></tr>';
	$output .= '<tr><td colspan="2">'.trova_centro($idcentro).'</td></tr>';
	$output .= '<tr><td colspan="2">&nbsp;</td></tr>';
	$output .= '<tr>';
	$output .= '<td width="175" align="center" bgcolor="#dddddd">Mese</td>';
	$output .= '<td width="175" align="center" bgcolor="#dddddd">Erogazioni</td>';
	$output .= '</tr>'; 
	$tot_serv = 0;
	for ($m=$m1;$m<=$m2;$m++)
	    {
		 $annomese = $anno.strzero($m,2);
	     $str_annomese = $amese[strzero($m,2)].' '.$anno;
		 $output .= '<tr><td align="center">'.$str_annomese.'</td>';
		   $output .= '<td align="center">'.$atab_q[$annomese].'</td>';
		   $tot_serv = $tot_serv + $atab_q[$annomese];
	     $output .= '</tr>'; 
	    }	 
	$output .= '<tr>';
	$output .= '<td align="center" bgcolor="#dddddd"><b>Totale</b></td>';
	  $output .= '<td align="center" bgcolor="#dddddd"><b>'.$tot_serv.'</b></td>';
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
    <link rel="icon" type="image/png" href="images/favicon.png">
 

<!--  <link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" /> -->
<style>

.stcal:hover { background-color: red; }
</style>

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

</body>

</html>