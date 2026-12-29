<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

$intpagina = 'Nucleo familiare di ';
$output = '';

$azione = 'scheda';
if (isset($_GET['azione'])) { $azione = htmlspecialchars($_GET['azione']); }
if (isset($_POST['azione'])) { $azione = htmlspecialchars($_POST['azione']); }
$idnucleo = 0;
if (isset($_GET['idnucleo'])) { $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idnucleo'])) { $idnucleo = filter_input (INPUT_POST, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }

if ($azione == 'scheda')
   { 
	// nucleo familiare
	$anucleo = array(); $straniero = 'S'; $max_datagg = '20000101'; $ult_centro = 0;
	$sql = 'SELECT t1.IDANAG, t1.TIPOFAM, t2.CCAT, t1.IDCENTRO, t1.DATAAGG FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM like "T" AND t1.IDNUCLEO = '.$idnucleo;
	$dati = mysqli_query($conn,$sql);    
	$row = mysqli_fetch_row($dati); 
	$intpagina .= ' <span style="color: red; font-weight: bold;">'.trova_familiare($row[0]).'</span> ['.strzero($idnucleo,6).'] - Dati condivisi';
	$anucleo[$row[0]] = $row[1]; if (substr($row[2],0,1) != 'Z') { $straniero = 'N'; }
	if ($row[4] > $max_datagg) { $max_datagg = $row[4]; $ult_centro = $row[3]; }	
	$nf = 0;
	$amaggiorenni = array(); $magg_eta = date('Y') - 18;
	$sql = 'SELECT IDANAG, TIPOFAM, IDCENTRO, DATAAGG FROM ca3_nucleo WHERE TIPOFAM not like "T" AND IDNUCLEO = '.$idnucleo.' ORDER BY TIPOFAM';
	$dati = mysqli_query($conn,$sql);    
	if (mysqli_num_rows($dati) > 0)
	   { 
        while ($row = mysqli_fetch_row($dati)) 
		 { 
	      $anucleo[$row[0]] = $row[1]; $nf++; 
		  if ($row[3] > $max_datagg) { $max_datagg = $row[3]; $ult_centro = $row[2]; }	
		 } 
	   }
	$output .= '<div class="card shadow mb-4">';
	$output .= '<div class="card-header py-3">';
	$output .= '<div class="card-body">';
	// prese in carico CDA CARITAS
	$ac_nucleo = array(); $ad_nucleo = array(); $primo_anno = date('Y') - 1;
    $sql = 'SELECT a1.IDCENTRO, a2.IDDIOCESI FROM ca2_anag_dett as a1 INNER JOIN ca2_centri as a2 USING(IDCENTRO) WHERE a1.IDNUCLEO = '.$idnucleo;
    $dati=mysqli_query($conn,$sql); 
	while ($row=mysqli_fetch_row($dati)) { $ac_nucleo[] = $row[0]; $ad_nucleo[] = $row[1]; }
	
	$output .= '<div style="margin-bottom: 20px;">';
	$output .= '<a onClick="return confirm(\'Confermi la cancellazione completa della scheda?\')" href="?azione=cancella&idnucleo='.$idnucleo.'">Cancellazione completa della scheda</a>';
	$output .= '</div>';
	
	$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 10px;" cellpadding="6">';
	$output .= '<tr bgcolor="#dddddd"><td valign="top" colspan="4" style="font-size: 1.1em; font-weight: bold;">';
	$output .= 'Centri che supportano o hanno supportato la persona o il nucleo familiare';
	$output .= '</td></tr>'; 
	if (empty($ac_nucleo)) 
	   { $output .= '<tr><td style="border-top: solid 1px;">Nessuno</td></tr>'; }
	$ad_nucleo_u = array_unique($ad_nucleo); $n = 0;
	foreach ($ad_nucleo_u as $iddiocesi)
	 {
	  $output .= '<tr style="background-color: #ddd; border-top: solid;">';
	  $output .= '<td style="font-weight: bold;  width: 40%;">';
	  $output .= 'DIOCESI DI '.trova_diocesi($iddiocesi);
	  $output .= '</td>'; 
	  $output .= '<td style="font-weight: bold; width: 20%;">';
	  $output .= 'Supporti del CdA';
	  $output .= '</td>'; 
	  $output .= '<td style="font-weight: bold; text-align: center; width: 20%;">';
	  $output .= 'Interventi dal '.$primo_anno;
	  $output .= '</td>'; 
	  $output .= '<td style="font-weight: bold; text-align: center; width: 20%;">';
	  $output .= 'Erogazione servizi dal '.$primo_anno;
	  $output .= '</td>'; 
	  $output .= '</tr>'; 
	  $n++;
	  foreach ($ac_nucleo as $indice => $idcentro)
	   {
		if ($ad_nucleo[$indice] == $iddiocesi)   
		   {
			$sql5 = 'SELECT * FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
			$dati5 = mysqli_query($conn,$sql5);   
			$row5=mysqli_fetch_assoc($dati5);
			  $output .= '<tr style="border-top: solid 1px;"><td style="" valign="top">';
			  $output .= trova_centro($idcentro);
			  if ($idcentro == $_SESSION['idcentroop'])
			     {
					$output .= '<div style="">';
					$output .= '<a href="sch_nucleo.php?idnucleo='.$idnucleo.'" style="text-decoration: underline;">Scheda del nucleo familiare</a>';
					$output .= '</div>';
					//$ceincarico = 'S';
				 }
			  $output .= '</td>';
			  $output .= '<td style="" valign="top">';
			  $output .= 'Dal '.ctod($row5['IN_CARICO']);
			  if ($row5['IN_CARICO_FINE']) { $output .= ' al '.ctod($row5['IN_CARICO_FINE']); }
			  if ($row5['ULTAGG']) 
			     { $output .= '<div style="font-size: 0.8em; font-style: italic; color: red;">Ultimo aggiornamento : '.ctod($row5['ULTAGG']).'</div>'; }
			  $output .= '</td>';
	  		  $output .= '<td style="text-align: center;" valign="top">';
			  // calcolo interventi
			  $ninterventi = 0;
			  for ($anno=date('Y');$anno>=$primo_anno;$anno--)
			   {
				$sql5 = 'SELECT count(*) FROM ca3_interventi_'.$anno.' WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
			    $dati5 = mysqli_query($conn,$sql5);   
			    while ($row5=mysqli_fetch_row($dati5)) { $ninterventi = $ninterventi + $row5[0]; }	
			   }
			  if ($ninterventi > 0) { $output .= $ninterventi; }
			  $output .= '</td>';
	  		  $output .= '<td style="text-align: center;" valign="top">';

			  // calcolo erogazioni
			  $nservizi = 0; $ultserv = '20110101';
			  for ($anno=date('Y');$anno>=$primo_anno;$anno--)
			   {
				$sql5 = 'SELECT max(a1.DATA) FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_servizi as a2 USING(IDSERVIZIO) INNER JOIN ca3_nucleo as a3 USING(IDANAG) WHERE a3.IDNUCLEO = '.$idnucleo.' AND a2.IDCENTRO = '.$idcentro;  
			    $dati5 = mysqli_query($conn,$sql5);   
				while ($row5=mysqli_fetch_row($dati5)) 
				 { if ($row5[0]) { $nservizi++; if ($ultserv < $row5[0]) { $ultserv = $row5[0]; } } }
			   }
			  if ($nservizi > 0) 
			     {  
				  $output .= $nservizi; 
				  if ($ultserv) 
					 { 
					  $output .= '<div style="font-size: 0.8em; font-style: italic; color: red;">ult. '.ctod($ultserv).'</div>';
					 }
				 }
			  $output .= '</td>';
			  $output .= '</tr>'; 
		   }
	   }
	 }
	$output .= '</table>';  
	

	$output .= '<div style="color: black; text-align: center; font-size: .9em; margin: 20px 0 20px 0;">Aggiornato da '.trova_diocesi_centro($ult_centro).' il '.ctod($max_datagg).'</div>';
	foreach ($anucleo as $idanag => $tipofam)
	   {
		$idanag_chr = strzero($idanag,6);
		$sql = 'SELECT t2.NOMINATIVO, t2.SESSO, t2.CODFISC, t2.CCAT, t2.DTNASC, t1.CASA, t1.DATAFINE, t2.EX_CTTD, t2.EX_DTSCAD, t2.EX_DTPRES, t1.NOTEFAM, t2.DOC_ID, t2.NDOC_ID FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.IDANAG = '.$idanag;
		$dati = mysqli_query($conn,$sql);    
		$row = mysqli_fetch_row($dati);
		$nominativo = $row[0]; $sesso = $row[1]; $codfisc = $row[2]; $ccat = $row[3]; $dtnasc = $row[4]; $casa = $row[5];  
		$datafine = $row[6]; $ex_cttd = $row[7]; $ex_dtscad = $row[8]; $ex_dtpres = $row[9]; $notefam = $row[10];
		$doc_id = $row[11]; $ndoc_id = $row[12];
		$lgnasc = ''; $annonasc = intval(substr($dtnasc,0,4));
		// familiari maggiorenni
		if ($tipofam != 'T' AND $annonasc < $magg_eta) { $amaggiorenni[] = $idanag; }
		// presente in altro nucleo?
		if ($codfisc)
		   {
			$aaltri_nuclei = array();
			$sql = 'SELECT t1.IDNUCLEO FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.IDNUCLEO <> '.$idnucleo.' AND t2.CODFISC like "'.$codfisc.'"'; 
			$dati = mysqli_query($conn,$sql);    
			if (mysqli_num_rows($dati) > 0)
			   { while ($row = mysqli_fetch_row($dati)) { $aaltri_nuclei[] = $row[0]; } }
		   }
		//
		
	    $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
		$output .= '<tr style="">';
		$output .= '<td style="width: 10%; background-color: #ddd;">Nominativo</td>';
		$output .= '<td style="width: 35%;">';
		$output .= $nominativo.' ['.$idanag_chr.']';
		if (!empty($aaltri_nuclei) AND $_SESSION['livop'] > 2) 
		   { 
	        $output .= '<span style="float: right;">';
	        foreach ($aaltri_nuclei as $val) 
			 { $output .= '<a href="?idnucleo='.$val.'" style="text-decoration: underline;">Presente in nucleo '.$val.'</a><br>'; } 
			$output .= '</span>';
		   }
		$output .= '</td>';
		$output .= '<td style="width: 10%; background-color: #ddd;">Genere</td>';
		$output .= '<td style="width: 15%;">'.$sesso.'</td>'; 
		$output .= '<td style="width: 15%; background-color: #ddd;">Codice Fiscale</td>'; 
		$output .= '<td style="width: 15%;">'.$codfisc.'</td>'; 
		$output .= '</tr>'; 
		$output .= '<tr style="">';
		$output .= '<td style="background-color: #ddd;">Nazionalit&agrave;</td>';
		$output .= '<td style="">';
		if ($ccat AND substr($ccat,0,1) != 'Z') { $output .= 'ITALIA'; $lgnasc = trova_ccat($ccat); }
		else { $output .= trova_stato($ccat); } 
		$output .= '</td>';
		$output .= '<td style="background-color: #ddd;">Data nascita</td>'; 
		$output .= '<td style="">'.ctod($dtnasc).'</td>'; 
		if (substr($ccat,0,1) != 'Z') 
		   { 
	        $output .= '<td style="background-color: #ddd;">Luogo nascita</td>'; 
			$output .= '<td style="">'.$lgnasc.'</td>'; 
		   }
	    else { $output .= '<td style="background-color: #ddd;" colspan="2"></td>'; }
		$output .= '</tr>'; 
		$output .= '<tr style="">';
		$output .= '<td style="background-color: #ddd;">Ruolo familiare</td>';
		if ($tipofam == 'T') { $output .= '<td style="">TITOLARE</td>'; }
		else { $output .= '<td style="">'.$atipofam[$tipofam].'</td>'; }
		$output .= '<td style="background-color: #ddd;">Vive in casa</td>'; 
		$output .= '<td style="">'.$asino[$casa].'</td>';
		if ($tipofam != 'T' AND $datafine)
		   {
			$output .= '<td style="background-color: #ddd; color: red;">Lascia il nucleo in data</td>';
			$output .= '<td style="color: red;">'.ctod($datafine).'</td>'; 
		   } else { $output .= '<td style="background-color: #ddd;" colspan="2"></td>'; }
		$output .= '</tr>'; 
		$output .= '</table>';
	   }	
	
		// residenza - domicilio se non in carico
		$residenza = 'Sconosciuta'; $domicilio = 'Non presente'; $aggiornamento = '';
		$sql2 = 'SELECT * FROM ca3_scheda_contatti WHERE IDNUCLEO = '.$idnucleo.' ORDER BY DATAAGG DESC'; 
		$dati2=mysqli_query($conn,$sql2);    
		$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 25px;" cellpadding="6">';
		if (mysqli_num_rows($dati2) > 0)
		   {
			$row2=mysqli_fetch_assoc($dati2);
			$aggiornamento = 'Aggiornamento '.ctod($row2['DATAAGG']).' - '.trova_diocesi_centro($row2['IDCENTRO']);
			if ($row2['SFD'] AND $row2['SFD'] != 'N') 
			   { $output .= '<tr><td colspan="4" style="color: red; font-weight: bold; border-bottom: solid 1px black;">Grave esclusione abitativa</td></tr>'; }
			if ($row2['ISTATRES']) { $residenza = trova_comune($row2['ISTATRES'],'S').' - '.$row2['INDRES']; }
			if ($row2['ISTATDOM']) { $domicilio = trova_comune($row2['ISTATDOM'],'S').' - '.$row2['INDDOM']; }
			$output .= '<tr><td style="width: 10%; background-color: #ddd;">';
			$output .= 'Residenza';
			$output .= '</td>'; 
			$output .= '<td style="width: 35%;">'.$residenza.'</td>'; 
			$output .= '<td style="width: 10%; background-color: #ddd;">';
			$output .= 'Domicilio';
			$output .= '</td>'; 
			$output .= '<td style="width: 45%;">'.$domicilio.'</td>'; 
			$output .= '</tr>'; 
			$output .= '<tr><td style="background-color: #ddd; font-style: italic; font-size: .9em; color: red;" colspan="4">'.$aggiornamento.'</td></tr>';
		   }	
		$output .= '</table>'; 
	   
	//
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
   }

if ($azione == 'cancella')   
   { 
    // cancellare diario
	for ($anno=date('Y');$anno>=2016;$anno--)
	    {
		 $isql = 'DELETE FROM ca3_diario_'.$anno.' WHERE IDNUCLEO = '.$idnucleo;
		 mysqli_query($conn,$isql);
		}
	// cancellare interventi
	for ($anno=date('Y');$anno>=2016;$anno--)
	    {
		 $isql = 'DELETE FROM ca3_interventi_'.$anno.' WHERE IDNUCLEO = '.$idnucleo;
		 mysqli_query($conn,$isql);
		}
	// cancellare servizi
	for ($anno=date('Y');$anno>=2020;$anno--)
	    {
		 $isql = 'DELETE FROM ca3_servizi_gg_'.$anno.' WHERE IDNUCLEO = '.$idnucleo;
		 mysqli_query($conn,$isql);
		}
	// cancellare incontri
	for ($anno=date('Y');$anno>=2024;$anno--)
	    {
		 $isql = 'DELETE FROM ca3_incontri_'.$anno.' WHERE IDNUCLEO = '.$idnucleo;
		 mysqli_query($conn,$isql);
		}
	// cancellare incontri new
	for ($anno=date('Y');$anno>=2024;$anno--)
	    {
		 $isql = 'DELETE FROM ca3_incontri_new_'.$anno.' WHERE IDNUCLEO = '.$idnucleo;
		 mysqli_query($conn,$isql);
		}
	// cancellare schede colloquio
	$isql = 'DELETE FROM ca3_ascolti WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_scheda_casa WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_scheda_contatti WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_scheda_lavoro WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_scheda_main WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_scheda_relazioni WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_scheda_rete WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_scheda_salute WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_scheda_skill WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_scheda_vitasociale WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_bilancio_familiare WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_mappe WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM sai_cambiamento WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM '.$db_emp.'.emp_provv WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	// progetti e spese
	$sql = 'SELECT IDPROGETTO FROM sai_progetti WHERE IDNUCLEO = '.$idnucleo;
	$dati = mysqli_query($conn,$sql);   
    if (mysqli_num_rows($dati) > 0)	
	   {
		while ($row = mysqli_fetch_row($dati))
		 {
		  $idprogetto = $row[0];
		  $isql = 'DELETE FROM sai_spese WHERE IDPROGETTO = '.$idprogetto;
		  mysqli_query($conn,$isql);
		 }
	   }
	$isql = 'DELETE FROM sai_progetti WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	// verifica nucleo familiare
	$sql = 'SELECT IDANAG FROM ca3_nucleo WHERE IDNUCLEO = '.$idnucleo;
	$dati = mysqli_query($conn,$sql);    
	while ($row = mysqli_fetch_row($dati))
	 {
	  $idanag = $row[0];
	  $sql2 = 'SELECT ID FROM ca3_nucleo WHERE IDANAG = '.$idanag.' AND IDNUCLEO <> '.$idnucleo;
	  $dati2 = mysqli_query($conn,$sql2);    
	  if (mysqli_num_rows($dati2) == 0)
	     {
		  $isql = 'DELETE FROM ca3_anagrafe WHERE IDANAG = '.$idanag;
		  mysqli_query($conn,$isql);
		  $isql = 'DELETE FROM ca3_foto WHERE IDANAG = '.$idanag;
		  mysqli_query($conn,$isql);
		 }
	 }
	$isql = 'DELETE FROM ca3_nucleo WHERE IDNUCLEO = '.$idnucleo;
	mysqli_query($conn,$isql);
	
	header('Location:intro_admin.php');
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
<link rel="stylesheet" type="text/css" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.7.3/themes/base/jquery-ui.css" />
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.18/jquery-ui.min.js"></script>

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
			$nshow = 1;
			INCLUDE('include/sommario_01.inc.php'); 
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
    
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>