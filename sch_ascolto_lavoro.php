<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

$intpagina = '';
$output = '';
$nshow = 1;
$azione = 'scheda';
if (isset($_GET['azione'])) { $azione = htmlspecialchars($_GET['azione']); }
if (isset($_POST['azione'])) { $azione = htmlspecialchars($_POST['azione']); }
if (isset($_GET['idlavoro'])) 
   { $idlavoro = filter_input (INPUT_GET, 'idlavoro', FILTER_SANITIZE_NUMBER_INT); }

if ($azione == 'scheda')
   { 
	  $ore_lavoro = ''; $note = '';
	  $sql = 'SELECT t1.* FROM ca3_scheda_lavoro as t1 WHERE t1.IDLAVORO = '.$idlavoro;
	  $dati = mysqli_query($conn,$sql); 
	  $row = mysqli_fetch_assoc($dati);
	  $idnucleo = $row['IDNUCLEO']; $idanag = $row['IDANAG']; $idcentro = $row['IDCENTRO']; $sitlav = $row['SITLAV']; 
	  $ore_lavoro = $row['ORE_LAVORO']; $note = $row['NOTE']; $ore_lavoro_futuro = $row['ORE_LAVORO_FUTURO']; $lavoro_sigla = $row['LAVORO_SIGLA'];
	  $iscr_cpi = $row['ISCR_CPI']; $iscr_ai = $row['ISCR_AI']; $iscr_siil = $row['ISCR_SIIL']; $disp_lav_new = $row['DISP_LAV_NEW'];  
	  $dataagg = $row['DATAAGG']; $avviso = 'Dati aggiornati il '.ctod($dataagg); 

	$chiusa = 'N';
	$sql = 'SELECT IN_CARICO_FINE FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro; 
	$dati = mysqli_query($conn, $sql);
	$row = mysqli_fetch_row($dati);
	if ($row[0] AND $row[0] < date('Ymd')) { $chiusa = 'S'; $data_chiusura = $row[0]; }
	$intpagina = '<span style="color: red; font-weight: bold;">'.trova_familiare($idanag).'</span> ['.strzero($idanag,6).']';

	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<div class="d-block card-header py-3">';
	$output .= '<h5 class="m-0 font-weight-bold text-primary">Approfondimento situazione lavorativa</h5>';
	// avvisi
	$output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
	$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Lavoro attuale, ricerca lavoro, disponibilit&agrave;, aiuti</div>';
	//
	$output .= '</div>';
	$output .= '<div class="card-body">';
		$output .= '<form method="post" action="?azione=salva">';
		$output .= '<input type="hidden" name="idlavoro" value="'.$idlavoro.'">';
		$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
		$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
	    $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
		$output .= '<tr style="border-top: solid; border-bottom: solid;">';
		$output .= '<td style="font-weight: bold;" colspan="4">'.$asitlav[$sitlav].'</td>';
		$output .= '</tr>';
		if (substr($sitlav,0,1) == 'D')
		   {
			$output .= '<tr style="border-top: solid 1px;">';
			$output .= '<td style="background-color: #ddd; width: 22%;">Ore lavoro settimanali</td>';
			$output .= '<td style="width: 13%;">';
			$output .= '<select name="ore_lavoro">';
			$output .= '<option></option>';
			foreach ($aore_lavoro as $key => $val)
			 {
		      $str = ''; if ($ore_lavoro == $key) { $str = 'selected'; }
		      $output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>';
			 }
			$output .= '</select>';
			$output .= '</td>';
			$output .= '<td style="background-color: #ddd; width: 20%;" colspan="2">Lavoro svolto attualmente<span style="color: red;">***</span></td>';
			$output .= '<td style="width: 45%;" colspan="4">';
			$mansione_attuale = ''; if ($lavoro_sigla) { $mansione_attuale = trova_mansione($lavoro_sigla); }
			$output .= '<input type="text" name="lavoro_desc" id="lavoro_desc" style="width: 100%;" value="'.$mansione_attuale.'">';
			$output .= '</td>';
			$output .= '</tr>';
		   }
		$output .= '<tr style="border-top: solid 1px;">';
		$output .= '<td style="background-color: #ddd; width: 22%;">Richiede impegno settimanale</td>';
		$output .= '<td style="width: 13%;">';
		$output .= '<select name="ore_lavoro_futuro">';
		$output .= '<option></option>';
		foreach ($aore_lavoro as $key => $val)
		 {
		  $str = ''; if ($ore_lavoro_futuro == $key) { $str = 'selected'; }
		  $output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>';
		 }
		$output .= '</select>';
		$output .= '</td>';
		$output .= '<td style="background-color: #ddd; width: 10%;">Iscrizione CPI</td>';
		$output .= '<td style="width: 10%;">';
		foreach ($asino as $key => $val)
		 {
		  $str = ''; if ($key == $iscr_cpi) { $str = 'checked'; }
		  $output .= '<input type="radio" name="iscr_cpi" value="'.$key.'" '.$str.'> '.$val.'&nbsp;&nbsp;&nbsp;&nbsp;';
		 }
		$output .= '</td>';
		$output .= '<td style="background-color: #ddd; width: 15%;">Iscr. Agenzia Interinale</td>';
		$output .= '<td style="width: 10%;">';
		foreach ($asino as $key => $val)
		 {
		  $str = ''; if ($key == $iscr_ai) { $str = 'checked'; }
		  $output .= '<input type="radio" name="iscr_ai" value="'.$key.'" '.$str.'> '.$val.'&nbsp;&nbsp;&nbsp;&nbsp;';
		 }
		$output .= '</td>';
		$output .= '<td style="background-color: #ddd; width: 10%;">Iscrizione SIIL</td>';
		$output .= '<td style="width: 10%;">';
		foreach ($asino as $key => $val)
		 {
		  $str = ''; if ($key == $iscr_siil) { $str = 'checked'; }
		  $output .= '<input type="radio" name="iscr_siil" value="'.$key.'" '.$str.'> '.$val.'&nbsp;&nbsp;&nbsp;&nbsp;';
		 }
		$output .= '</td>';
		$output .= '</tr>';
		$output .= '<tr style="border-top: solid 1px;">';
		$output .= '<td style="background-color: #ddd; vertical-align: top;" colspan="2">Disponibilt&agrave; per i seguenti lavori<span style="color: red;">***</span>';
		$output .= '<div style="color: red; font-style: italic; font-size: 0.8em; margin-top: 50px;">*** Digita le prime quattro lettere e seleziona dall&rsquo;elenco</div>';
		$output .= '</td>';
		$output .= '<td style="" colspan="6">';
		$alavoro_disp = array('', '', ''); $disp0 = ''; $disp1 = ''; $disp2 = ''; 
		if ($disp_lav_new) 
		   { 
	        $alavoro_disp = EXPLODE(",",$disp_lav_new); 
			if (isset($alavoro_disp[0])) { $disp0 = trova_mansione($alavoro_disp[0]); }
			if (isset($alavoro_disp[1])) { $disp1 = trova_mansione($alavoro_disp[1]); }
			if (isset($alavoro_disp[2])) { $disp2 = trova_mansione($alavoro_disp[2]); }
		   }
		$output .= '1. <input type="text" name="lavoro_disp1" id="lavoro_disp1" style="width: 93%; margin: 0 0 0 0;" value="'.$disp0.'"><br>';
		$output .= '2. <input type="text" name="lavoro_disp2" id="lavoro_disp2" style="width: 93%; margin: 5px 0 0 0;" value="'.$disp1.'"><br>';
		$output .= '3. <input type="text" name="lavoro_disp3" id="lavoro_disp3" style="width: 93%; margin: 5px 0 0 0;" value="'.$disp2.'"><br>';
		$output .= '</td>';
		$output .= '</tr>';
		$output .= '</table>';
		if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N') 
		   {
			$output .= '<div style="margin-top: 10px; padding-bottom: 10px; ">';
			$output .= '<input type="submit" name="conferma" value="Conferma e salva i dati" />';
			$output .= '<input type="submit" name="ritorna" value="Torna alla scheda ascolto" style="margin-left: 10px;" />';
			$output .= '</div>'; 
		   }
		$output .= '</form>';
	$output .= '</div>';
	$output .= '</div>';
   }

if ($azione == 'salva')
   { 
    $idnucleo = $_POST['idnucleo'];
    $idcentro = $_POST['idcentro'];
	if (isset($_POST['conferma']))
	   {
		$idlavoro = $_POST['idlavoro'];
		$ore_lavoro = ''; if (!empty($_POST['ore_lavoro'])) { $ore_lavoro = $_POST['ore_lavoro']; }
		$lavoro_sigla = '';
		if (!empty($_POST['lavoro_desc']))
		   {
			$lavoro_desc = $_POST['lavoro_desc'];
			$sql2 = 'SELECT CODMANS FROM ca3_mansioni WHERE DESCRIZIONE like "'.$lavoro_desc.'"';
			$dati2 = mysqli_query($conn,$sql2);    
			$row2 = mysqli_fetch_row($dati2);
			$lavoro_sigla = $row2[0];
		   }	
		$ore_lavoro_futuro = ''; if (!empty($_POST['ore_lavoro_futuro'])) { $ore_lavoro_futuro = $_POST['ore_lavoro_futuro']; }
		$iscr_cpi = $_POST['iscr_cpi'];
		$iscr_ai = $_POST['iscr_ai'];
		$iscr_siil = $_POST['iscr_siil'];
		//$disp_lav = addslashes($_POST['disp_lav']);
		$disp_lav_new = '';
		if (!empty($_POST['lavoro_disp1']))
		   {
			$lavoro_disp1 = $_POST['lavoro_disp1'];
			$sql2 = 'SELECT CODMANS FROM ca3_mansioni WHERE DESCRIZIONE like "'.$lavoro_disp1.'"';
			$dati2 = mysqli_query($conn,$sql2);    
			$row2 = mysqli_fetch_row($dati2);
			$disp_lav_new .= $row2[0].',';
		   }	
		if (!empty($_POST['lavoro_disp2']))
		   {
			$lavoro_disp2 = $_POST['lavoro_disp2'];
			$sql2 = 'SELECT CODMANS FROM ca3_mansioni WHERE DESCRIZIONE like "'.$lavoro_disp2.'"';
			$dati2 = mysqli_query($conn,$sql2);    
			$row2 = mysqli_fetch_row($dati2);
			$disp_lav_new .= $row2[0].',';
		   }	
		if (!empty($_POST['lavoro_disp3']))
		   {
			$lavoro_disp3 = $_POST['lavoro_disp3'];
			$sql2 = 'SELECT CODMANS FROM ca3_mansioni WHERE DESCRIZIONE like "'.$lavoro_disp3.'"';
			$dati2 = mysqli_query($conn,$sql2);    
			$row2 = mysqli_fetch_row($dati2);
			$disp_lav_new .= $row2[0].',';
		   }	
	   
		$isql = 'UPDATE ca3_scheda_lavoro SET LAVORO_SIGLA = "'.$lavoro_sigla.'", ORE_LAVORO = "'.$ore_lavoro.'", ORE_LAVORO_FUTURO = "'.$ore_lavoro_futuro.'", ISCR_CPI = "'.$iscr_cpi.'", ISCR_AI = "'.$iscr_ai.'", ISCR_SIIL = "'.$iscr_siil.'", DISP_LAV_NEW = "'.$disp_lav_new.'", IDOP = '.$_SESSION['idop'].', DATAAGG = "'.date('Ymd').'" WHERE IDLAVORO = '.$idlavoro;   
		mysqli_query($conn, $isql);
	   }
/*	
	agglog($azione,'lavoro_app','idanag='.$idanag);
	aggult($idanag,$idcentro,$azione,'lavoro_app');
	aggult_new($idanag,$idcentro,'coll',date('Y'));
*/
	if (isset($_POST['ritorna'])) 
	   { header('Location:sch_ascolto.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&nshow_n=3'); }
	if (isset($_POST['conferma'])) 
	   { header('Location:?idlavoro='.$idlavoro); }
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
  <link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<link rel="stylesheet" type="text/css" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.7.3/themes/base/jquery-ui.css" />
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.18/jquery-ui.min.js"></script>

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.css" rel="stylesheet">
 
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<script type="text/javascript">
$().ready(function() {
	$("#lavoro_desc").autocomplete("data/ricerca3.php", {
		width: 500,
		selectFirst: true,
		minChars: 4,
		matchContains: false
	});
});
</script>
<script type="text/javascript">
$().ready(function() {
	$("#lavoro_disp1").autocomplete("data/ricerca3.php", {
		width: 500,
		selectFirst: true,
		minChars: 4,
		matchContains: false
	});
});
</script>
<script type="text/javascript">
$().ready(function() {
	$("#lavoro_disp2").autocomplete("data/ricerca3.php", {
		width: 500,
		selectFirst: true,
		minChars: 4,
		matchContains: false
	});
});
</script>
<script type="text/javascript">
$().ready(function() {
	$("#lavoro_disp3").autocomplete("data/ricerca3.php", {
		width: 500,
		selectFirst: true,
		minChars: 4,
		matchContains: false
	});
});
</script>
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
			INCLUDE('include/sommario_nucleo.inc.php'); 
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
    
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>