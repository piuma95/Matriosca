<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

$intpagina = 'Nucleo familiare di ';
$output = '';

$azione = 'scheda';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
$idnucleo = 0;
if (isset($_GET['idnucleo'])) { $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idnucleo'])) { $idnucleo = filter_input (INPUT_POST, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
$idcentro = $_SESSION['idcentroop'];
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
$idservizio = 0;
if (isset($_GET['idservizio'])) { $idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idservizio'])) { $idservizio = filter_input (INPUT_POST, 'idservizio', FILTER_SANITIZE_NUMBER_INT); }
$anno_agg = date('Y');
if (isset($_GET['anno_agg'])) { $anno_agg = filter_input (INPUT_GET, 'anno_agg', FILTER_SANITIZE_NUMBER_INT); }

$descrizione_servizio = '';
$sql2 = 'SELECT * FROM ca3_servizi WHERE IDSERVIZIO = '.$idservizio;
$dati2=mysqli_query($conn,$sql2);  
$row2=mysqli_fetch_assoc($dati2);
$descrizione_servizio .= '<b>'.$atipo_s[$row2['TIPO']].'</b>';
if ($row2['NOME']) { $descrizione_servizio .= ' - '.$row2['NOME']; }
$chiuso = 'N';
if ($row2['DATAFINE'] AND $row2['DATAFINE'] <= date('Ymd')) { $chiuso = 'S'; }
if ($chiuso == 'S') 
   { 
	$descrizione_servizio .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($row2['DATAFINE']).'</span></div>';
   }

//
$chiusa = 'N';
$sql = 'SELECT IN_CARICO_FINE, IN_CARICO FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro; 
$dati = mysqli_query($conn, $sql);
$row = mysqli_fetch_row($dati);
if ($row[0] AND $row[0] < date('Ymd')) { $chiusa = 'S'; $data_chiusura = $row[0]; }
$intpagina .= ' <span style="color: red; font-weight: bold;">'.trova_titolare($idnucleo).'</span> ['.strzero($idnucleo,6).']<br>Calendario passaggi '.$descrizione_servizio;
if ($chiusa == 'S') 
   { 
	$intpagina .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($data_chiusura).'</span></div>';
   }
//   
$primo_anno = 2020;
//   
$avviso = 'Con un clic &egrave; possibile registrare, cancellare o prenotare';

if ($azione == 'scheda')
   { 
    // elenco appunti per anno
	for ($anno=date('Y');$anno>=$primo_anno;$anno--)
	    {
		 if ($anno == $anno_agg) { $show_sn = 'show'; } else { $show_sn = 'hide'; }
		 
		 $sql3 = 'SELECT DATA, TIPO FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND IDNUCLEO = '.$idnucleo.' AND DATA like "'.$anno.'%"';
		 $dati3 = mysqli_query($conn,$sql3);  
		 while ($row3=mysqli_fetch_row($dati3)) { $adate_servizio[] = $row3[0]; $atipo_segno[$row3[0]] = $row3[1]; } 
		 
		 $output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
		 $output .= '<a href="#collapse'.$anno.'" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true"  aria-controls="collapse'.$anno.'">';
		 $output .= '<h5 class="m-0 font-weight-bold text-primary">Registrazione passaggi anno '.$anno.'</h5>';
	     $output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
		 $output .= '</a>';
		 $output .= '<div class="collapse '.$show_sn.'" id="collapse'.$anno.'">';
		 $output .= '<div class="card-body">';
		 if ($na > 0) 
		   { 
	        $output .= '<div style="float: right; margin: -3px 10px 10px 0;"><a href="?azione=stampa_tabella&idnucleo='.$idnucleo.'&anno='.$anno.'" target="_new" style="font-weight: bold; text-decoration: underline; color: black;">Stampa il calendario dei passaggi</a></div>';  
		   }		
		 $output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	     $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="2">';
//
		  $output .= '<tr>';
		  $output .= '<td style="width: auto; border: solid 1px; font-weight: bold; text-align: center; background-color: yellow;">'.$anno.'</td>';
		  for ($giorno=1;$giorno<=31;$giorno++)
				  {
				   $giorno_chr = $giorno; if ($giorno < 10) { $giorno_chr = '0'.$giorno; } 
				   $output .= '<td align="center" style="width: auto; border: solid 1px; font-size: .8em;">'.$giorno_chr.'</td>';
				  }
		  $output .= '</tr>';
		  for ($mese=1;$mese<=12;$mese++)
			 {
			  $mesechr = strzero($mese,2);
			  $output .= '<tr>';
			  $output .= '<td style="border: solid 1px;">';
			  $output .= $amese[$mesechr];
			  $output .= '</td>';
			  for ($giorno=1;$giorno<=31;$giorno++)
				  {
				   $data_servizio = $anno.$mesechr.strzero($giorno,2);
				   $color = '#00FA9A';
				   if ($data_servizio > date('Ymd')) { $tipo_pass = 'prenotazione'; $color = 'yellow'; }
				   if (isset($adate_servizio) AND in_array($data_servizio,$adate_servizio))
					  { 
					   $output .= '<td width="3%" style="border: solid 1px; background-color: '.$color.'; text-align: center; font-size: .8em; font-weight: bold;">';
					   $tipo_segno = '&nbsp;&nbsp;&nbsp;'; 
					   if ($atipo_segno[$data_servizio] == 'P' AND $data_servizio <= date('Ymd') AND $chiuso == 'N') 
					      { 
						   if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4 OR $_SESSION['livop'] == 6) AND $chiusa != 'S')
							  {
							   $output .= '<a href="?azione=metti_x&data='.$data_servizio.'&idnucleo='.$idnucleo.'&idservizio='.$idservizio.'&idcentro='.$idcentro.'" class="'.$class.'" title="Non si presenta il '.ctod($data_servizio).'" style="text-decoration: none;">&nbsp;P&nbsp;</a>';
							  }
						  }
					   if ($atipo_segno[$data_servizio] == 'P' AND $data_servizio > date('Ymd') AND $chiuso == 'N') 
					      { 
						   if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4 OR $_SESSION['livop'] == 6) AND $chiusa != 'S')
							  {
							   $output .= '<a href="?azione=disattiva&data='.$data_servizio.'&idnucleo='.$idnucleo.'&idservizio='.$idservizio.'&idcentro='.$idcentro.'" class="'.$class.'" title="Elimina prenotazione '.ctod($data_servizio).'" style="text-decoration: none;">&nbsp;P&nbsp;</a>';
							  }
						  }
					   if ($atipo_segno[$data_servizio] == 'X' AND $chiuso == 'N') 	  
					      { 
						   if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4 OR $_SESSION['livop'] == 6) AND $chiusa != 'S')
							  {
							   $output .= '<a href="?azione=disattiva&data='.$data_servizio.'&idnucleo='.$idnucleo.'&idservizio='.$idservizio.'&idcentro='.$idcentro.'" class="'.$class.'" title="Elimina prenotazione non utilizzata '.ctod($data_servizio).'" style="text-decoration: none;">&nbsp;X&nbsp;</a>';
							  }
						  }
					   if (empty($atipo_segno[$data_servizio]) AND $chiuso == 'N') 	  
					      { 
						   if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4 OR $_SESSION['livop'] == 6) AND $chiusa != 'S')
							  {
							   $output .= '<a href="?azione=disattiva&data='.$data_servizio.'&idnucleo='.$idnucleo.'&idservizio='.$idservizio.'&idcentro='.$idcentro.'" class="'.$class.'" title="Elimina passaggio '.ctod($data_servizio).'" style="text-decoration: none;">&nbsp;&nbsp;&nbsp;</a>';
							  }
						  }
					   $output .= '</td>'; 
					  }
				   else	  
					  { 
					   $tipo_pass = 'passaggio'; $color = 'green';
					   if ($data_servizio > date('Ymd')) { $tipo_pass = 'prenotazione'; $color = 'yellow'; }
					   $output .= '<td align="center" style="border: solid thin gray;">';
					   if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4 OR $_SESSION['livop'] == 6) AND (empty($data_chiusura) OR $data_chiusura > $data_servizio) AND $chiuso == 'N')
						  {
						   $output .= '<a href="?azione=inserisci&data='.$data_servizio.'&idnucleo='.$idnucleo.'&idservizio='.$idservizio.'&idcentro='.$idcentro.'" class="stcal" title="Inserisci '.$tipo_pass.' '.ctod($data_servizio).'" style="text-decoration: none;">&nbsp;&nbsp;&nbsp;</a>';
						  }
					   $output .= '</td>'; 
					  }
				  }
			  $output .= '</tr>';
			 }

//
		 $output .= '</table>';
		 $output .= '</div>';
		 $output .= '</div>';
		 $output .= '</div>';
		}
   }

if ($azione == 'inserisci')   
   {
    $data = filter_input (INPUT_GET, 'data', FILTER_SANITIZE_NUMBER_INT);	
    $idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT);	
	$anno = substr($data,0,4);
	$tipo = ''; if ($data > date('Ymd')) { $tipo = 'P'; }
	
	$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, TIPO, IDNUCLEO, IDANAG, DATA) VALUES('.$idservizio.', "'.$tipo.'", '.$idnucleo.', '.$idnucleo.', "'.$data.'")';
	mysqli_query($conn,$isql);
    
	agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
	aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
	
	header('Location:?anno_agg='.$anno.'&idnucleo='.$idnucleo.'&idservizio='.$idservizio);
	exit;
   }

if ($azione == 'disattiva')   
   {
    $data = filter_input (INPUT_GET, 'data', FILTER_SANITIZE_NUMBER_INT);	
    $idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT);	
	$anno = substr($data,0,4);
	
	$isql = 'DELETE FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND IDNUCLEO = '.$idnucleo.' AND DATA like "'.$data.'"';
	mysqli_query($conn,$isql);
    
	agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
		
	header('Location:?anno_agg='.$anno.'&idnucleo='.$idnucleo.'&idservizio='.$idservizio);
	exit;
   }

if ($azione == 'metti_x')   
   {
    $data = filter_input (INPUT_GET, 'data', FILTER_SANITIZE_NUMBER_INT);	
    $idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT);	
	$anno = substr($data,0,4);
	
	$isql = 'UPDATE ca3_servizi_gg_'.$anno.' SET TIPO = "X" WHERE IDSERVIZIO = '.$idservizio.' AND IDNUCLEO = '.$idnucleo.' AND DATA like "'.$data.'"';
	mysqli_query($conn,$isql);
    
	agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
		
	header('Location:?anno_agg='.$anno.'&idnucleo='.$idnucleo.'&idservizio='.$idservizio);
	exit;
   }
/*   
if ($azione == 'salva')
   { 
	$idservizio = filter_input (INPUT_POST, 'idservizio', FILTER_SANITIZE_NUMBER_INT);
    $anno = substr($mese,0,4); $mesechr = substr($mese,4,2); $mesenum = $mesechr + 0;
	$isql = 'DELETE FROM ca3_servizi_gg_'.$anno.' WHERE IDANAG = '.$idanag.' AND IDSERVIZIO = '.$idservizio.' AND DATA like "'.$mese.'%"';
	mysqli_query($conn,$isql);
	
	foreach ($_POST as $key => $val)
	 {
	  if (substr($key,0,4) == 'sel_')
	     {
		  $data = substr($key,4,8);
		  $qta = 1; if (!empty($_POST['qta_'.$data])) { $qta = str_replace(",",".",$_POST['qta_'.$data]); };
		  $euro = 0; if (!empty($_POST['euro_'.$data])) { $euro = str_replace(",",".",$_POST['euro_'.$data]); };
		  $note = addslashes($_POST['note_'.$data]);
          $isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDANAG, IDSERVIZIO, DATA, QTA, EURO, NOTE) VALUES("'.$idanag.'", "'.$idservizio.'", "'.$data.'", "'.$qta.'", "'.$euro.'", "'.$note.'")';
		  mysqli_query($conn,$isql); 		 } 
	 }
	 
	agglog($azione,'servizi_ms','idanag='.$idanag);
	aggult_new($idanag,$_SESSION['idcentroop'],'serv',$anno);
	
	header('Location:?azione=mese&idservizio='.$idservizio.'&idanag='.$idanag.'&idcentro='.$idcentro.'&mese='.$mese);
   }
*/
   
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
<style>

.stcal:hover { background-color: red; }
</style>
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
			if ($_SESSION['livop'] == 6)
			   { INCLUDE('include/sommario_nucleo_servizi.inc.php'); }
		    else
			   {
			    $nshow = 4;
			    INCLUDE('include/sommario_nucleo.inc.php'); 
			   }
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

</body>

</html>