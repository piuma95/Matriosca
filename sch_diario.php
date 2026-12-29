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

$chiusa = 'N';
$sql = 'SELECT IN_CARICO_FINE, IN_CARICO FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro; 
$dati = mysqli_query($conn, $sql);
$row = mysqli_fetch_row($dati);
//$primo_anno = intval(substr($row[1],0,4)); if ($primo_anno < 2011) { $primo_anno = 2011; }
$primo_anno = 2016; // DEF
if ($row[0] AND $row[0] < date('Ymd')) { $chiusa = 'S'; $data_chiusura = $row[0]; }
$intpagina .= ' <span style="color: red; font-weight: bold;">'.trova_titolare($idnucleo).'</span> ['.strzero($idnucleo,6).'] - Appunti di diario';
if ($chiusa == 'S') 
   { 
	$intpagina .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($data_chiusura).'</span></div>';
   }
// operatore per colloquio
$aidasc = array();
$sql3 = 'SELECT IDOP, NOME FROM '.$db_main.'.accessi WHERE IDCENTRO = '.$idcentro.' AND ASCOLTA like "S" ORDER BY NOME';
$dati3=mysqli_query($conn,$sql3);
while ($row3=mysqli_fetch_row($dati3)) { $aidasc[$row3[0]] = $row3[1]; }
$sql3 = 'SELECT t1.IDOP, t1.NOME FROM '.$db_main.'.accessi as t1 INNER JOIN '.$db_main.'.alt_accessi_rospo as t2 USING(IDOP) WHERE t2.IDCENTRO = '.$idcentro.' AND t1.ASCOLTA like "S" ORDER BY t1.NOME';
$dati3=mysqli_query($conn,$sql3);
while ($row3=mysqli_fetch_row($dati3)) { $aidasc[$row3[0]] = $row3[1]; }
$aidasc = array_unique($aidasc);

if ($azione == 'scheda')
   { 
    // elenco appunti per anno
	for ($anno=date('Y');$anno>=$primo_anno;$anno--)
	    {
		 //if ($anno == date('Y')) { $show_sn = 'show'; } else { $show_sn = 'hide'; }
		$sql = 'SELECT IDAPP FROM ca3_diario_'.$anno.' WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro; 
		$dati = mysqli_query($conn,$sql);    
		$na = mysqli_num_rows($dati);
		if ($na > 0) 
           { $avviso = 'Presenti '.$na.' appunti'; $show_sn = 'show'; } 
        else 
           { $avviso = 'Appunti non presenti'; $show_sn = 'hide'; }
		$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
		$output .= '<a href="#collapse'.$anno.'" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse'.$anno.'">';
		$output .= '<h5 class="m-0 font-weight-bold text-primary">Diario anno '.$anno.'</h5>';
	    $output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
		$output .= '</a>';
		$output .= '<div class="collapse '.$show_sn.'" id="collapse'.$anno.'">';
		$output .= '<div class="card-body">';
		if ($na > 0) 
		   { 
	        $output .= '<div style="float: right; margin: -3px 10px 10px 0;"><a href="?azione=stampa_elenco&idnucleo='.$idnucleo.'&anno='.$anno.'" target="_new" style="font-weight: bold; text-decoration: underline; color: black;">Stampa l\'elenco degli appunti</a></div>';  
		   }		
		$output .= '<form method="post" action="?azione=salva">';
		$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	    $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
		if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N' AND $anno == date('Y'))
		   {
			$output .= '<tr style="background-color: #ddd; border-top: solid;">';
			$output .= '<td style="">';
			$output .= 'Nuovo appunto del ';
			$output .= '<input type="date" name="dataagg" value="'.gma_new(date('Ymd')).'" style="width: 15%;" required>';
			$output .= ' - Colloquio di '; 
			$output .= '<select name="idasc" style="">';
			$output .= '<option value="0"></option>';
			foreach ($aidasc as $idasc => $nome)
			 { $output .= '<option value="'.$idasc.'">'.$nome.'</option>'; }
			$output .= '</select>';
			if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N') 
			   {
				$output .= '<span style="float: right;">';
				$output .= '<input type="submit" name="conferma" value="Conferma e salva l\'appunto" />'; 
				$output .= '</span>'; 
			   }
			$output .= '</td>';
			$output .= '</tr>';
			$output .= '<tr style="">';
			$output .= '<td style="">';
			$output .= '<textarea name="testo" style="width: 100%; height: 100px;"></textarea>';
			$output .= '</td>';
			$output .= '</tr>';
		   }
		$sql = 'SELECT IDAPP, IDASC, DATAAGG, TESTO FROM ca3_diario_'.$anno.' WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
		$dati = mysqli_query($conn,$sql);    
		if ($na > 0)
		   {
			while ($row = mysqli_fetch_row($dati))
			 {
				$output .= '<tr style="background-color: #ddd; border-top: solid;">';
				$output .= '<td style="">';
				$output .= 'Appunto del '.ctod($row[2]);
				if ($row[1] > 0) { $output .= ' - Colloquio di '.trova_nickoperatore($row[1]); }
				if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N' AND $anno == date('Y')) 
				   {
					$output .= '<span style="float: right;">';
					$output.='<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella&idapp='.$row[0].'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="25"></a>'; 
					$output .= '</span>'; 
				   }
				$output .= '</td>';
				$output .= '</tr>';
				$output .= '<tr style="">';
				$output .= '<td style="">';
				$output .= nl2br($row[3]);
				$output .= '</td>';
				$output .= '</tr>';
			 }
		   }	 
		$output .= '</table>';
		$output .= '</form>';
		$output .= '</div>';
		$output .= '</div>';
		$output .= '</div>';
		}
   }

if ($azione == 'salva')   
   { 
    if (isset($_POST['conferma']))
	   {
		$dataagg = amg_new($_POST['dataagg']); 
		$anno = substr($dataagg,0,4);
		$idasc = $_POST['idasc'];
		$testo = addslashes($_POST['testo']);
					  
		$isql = 'INSERT INTO ca3_diario_'.$anno.' (IDNUCLEO, IDCENTRO, IDASC, TESTO, IDOP, DATAAGG) VALUES('.$idnucleo.','.$idcentro.', '.$idasc.', "'.$testo.'", '.$_SESSION['idop'].', "'.$dataagg.'")'; 
		mysqli_query($conn, $isql); 
		
		agglog($azione,'diario','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$idcentro,'diario',$anno);
	   }
	   
	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$idcentro);
   }	

if ($azione == 'cancella')   
   {
	$idapp = filter_input (INPUT_GET, 'idapp', FILTER_SANITIZE_NUMBER_INT);
    
	$isql = 'DELETE FROM ca3_diario_'.date('Y').' WHERE IDAPP = '.$idapp;
	mysqli_query($conn,$isql);
	
	agglog($azione,'diario','idnucleo='.$idnucleo);
	
	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$idcentro);
   }	

if ($azione == 'stampa_elenco')   
   {
	$anno = filter_input (INPUT_GET, 'anno', FILTER_SANITIZE_NUMBER_INT);
	
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	$pdf=new FPDF();
	//$pdf->Open();

	$pdf->SetFillColor(220,220,220);         
	$pdf->SetTopMargin(20); 
	$pdf->SetLeftMargin(20); 
	$pdf->SetRightMargin(20); 

	$pdf->AddPage();

	$pdf->SetFont('arial','',12);
	$pdf->Cell(0,6,trova_titolare($idnucleo),'',1);
	$pdf->Cell(0,6,trova_centro($idcentro),'',1);
	//$pdf->Cell(0,3,'','B',1);
	$pdf->Ln(5);
    $pdf->SetFont('arial','',10);
	
    $interr2 = 'SELECT TESTO, DATAAGG FROM ca3_diario_'.$anno.' WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
    $result2 = mysqli_query($conn,$interr2);    
    while ($row2 = mysqli_fetch_row($result2))
	 {
		  $pdf->Cell(0,6,ctod($row2[1]),'T',1);
		  $pdf->MultiCell(0,5,utf8_decode($row2[0]),0,1);
		  $pdf->Cell(0,3,'',0,1);
	 }

	$pdf->Ln(5);
	$pdf->Cell(0,6,'Stampa elenco del '.date('d/m/Y'),'T',1,'R');

	$pdf->Output();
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
			$nshow = 3;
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
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>