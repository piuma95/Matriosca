<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

$intpagina = 'Nucleo familiare di ';
$output = '';

$ashow_n = array(); $nshow_n = 1;
if (isset($_GET['nshow_n'])) { $nshow_n = filter_input (INPUT_GET, 'nshow_n', FILTER_SANITIZE_NUMBER_INT); }
for ($i=1;$i<=3;$i++) { if ($nshow_n == $i) { $ashow_n[$i] = 'show'; } else { $ashow_n[$i] = 'hide'; } }

$azione = 'scheda';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
$idnucleo = 0;
if (isset($_GET['idnucleo'])) { $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idnucleo'])) { $idnucleo = filter_input (INPUT_POST, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
$idcentro = $_SESSION['idcentroop'];
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
$idanag = 0;
if (isset($_GET['idanag'])) { $idanag = filter_input (INPUT_GET, 'idanag', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idanag'])) { $idanag = filter_input (INPUT_POST, 'idanag', FILTER_SANITIZE_NUMBER_INT); }

$item = filter_input (INPUT_GET, 'item', FILTER_SANITIZE_NUMBER_INT); 

// presa in carico e chiusura pratica
$chiusa = 'N';
$sql = 'SELECT IN_CARICO_FINE FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro; 
$dati = mysqli_query($conn, $sql);
$row = mysqli_fetch_row($dati);
if ($row[0] AND $row[0] < date('Ymd')) { $chiusa = 'S'; $data_chiusura = $row[0]; }
$intpagina .= ' <span style="color: red; font-weight: bold;">'.trova_titolare($idnucleo).'</span> ['.strzero($idnucleo,6).'] - Dati di ascolto STORICI';
if ($chiusa == 'S') 
   { 
	$intpagina .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($data_chiusura).'</span></div>';
   }
// costituzione nucleo
$donna_fc = 'N';
$anucleo = array(); $amaggiorenni = array(); $adatafine = array(); $minorenne = date('Y') - 18; $fc1 = date('Y') - 14; $fc2 = date('Y') - 50;
// titolare
$sql = 'SELECT t2.SESSO FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM like "T" AND t1.IDNUCLEO = '.$idnucleo;
$dati = mysqli_query($conn,$sql);    
$row = mysqli_fetch_row($dati); 
if ($row[0] == 'F') { $donna_fc = 'S'; }
// familiari
$sql = 'SELECT t1.IDANAG, t1.TIPOFAM, t2.DTNASC, t1.DATAFINE, t2.SESSO FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM not like "T" AND t1.IDNUCLEO = '.$idnucleo.' ORDER BY t1.TIPOFAM';
$dati = mysqli_query($conn,$sql);    
if (mysqli_num_rows($dati) > 0)
   { 
	while ($row = mysqli_fetch_row($dati)) 
	 { 
	  $anucleo[$row[0]] = $row[1]; $adatafine[$row[0]] = $row[3]; 
	  if (intval(substr($row[2],0,4)) < $minorenne AND !$row[3]) { $amaggiorenni[] = $row[0]; }
	  if ($row[4] == 'F')
	     { if (intval(substr($row[2],0,4)) < $fc1 AND intval(substr($row[2],0,4)) > $fc2 AND !$row[3]) { $donna_fc = 'S'; } }
	 } 
   }
//   

if ($azione == 'scheda')
   { 
    if ($item == 1)
	   {
		//// DATI GENERALI
		$sql = 'SELECT t1.* FROM ca3_scheda_main as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.IDSCHEDA DESC LIMIT 1, 100';
		$dati = mysqli_query($conn,$sql); 
		if (mysqli_num_rows($dati) == 0) 
		   { header('Location:sch_ascolto.php?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop']); exit; }
		//
		$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
		$output .= '<div class="d-block card-header py-3">';
		$output .= '<h5 class="m-0 font-weight-bold text-primary">Dati generali</h5>';
		// avvisi
		$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Stato civile, ISEE e patrimonio, donne in gravidanza</div>';
		//
		$output .= '</div>';
		$output .= '<div class="card-body">';
		while ($row = mysqli_fetch_assoc($dati))
		   {
			$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
			$output .= '<tr style="">';
			$output .= '<td style="width: 20%; background-color: #ddd;">Stato civile titolare</td>';
			$output .= '<td style="width: 20%;">'.$astatociv[$row['STATO']].'</td>';
			$output .= '<td style="background-color: #ddd; width: 15%;">ISEE anno '.$row['ISEE_SCAD'].' €';
			$output .= '</td>';
			$output .= '<td style="width: 18%;">'.$row['ISEE'].'</td>';
			$output .= '<td style="background-color: #ddd; width: 13%;">Patrimonio familiare €</td>';
			$output .= '<td style="width: 14%;">'.$row['PATRIMONIO'].'</td>';
			$output .= '</tr>';
			$output .= '<tr style="">'; 
			$output .= '<td style="background-color: #ddd;">Donna in gravidanza nel nucleo</td>';
			$output .= '<td style="">'.$row['MAMMA'].'</td>';
			$output .= '<td style="background-color: #ddd;">Data presunta del parto</td>';
			$output .= '<td style="">'.ctod($row['DATAPARTO']).'</td>';
			$output .= '<td style="background-color: #ddd;color: red; font-style: italic;" colspan="2">';
			$output .= 'Dati aggiornati il '.ctod($row['DATAAGG']);
			if ($_SESSION['livop'] == 3 AND $chiusa == 'N') 
			   {
				$output .= '<div style="float: right;">';
				$output.='<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella_1&idscheda='.$row['IDSCHEDA'].'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
				$output .= '</div>'; 
			   }
			$output .= '</td>';
			$output .= '</tr>';
			$output .= '</table>';
           }			
		$output .= '<div style="margin-top: 10px;"><a href="sch_ascolto.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&n_show=1">Torna ai dati attuali</a></div>';
		$output .= '</div>';
		$output .= '</div>';
	   }
	   
    if ($item == 10)
	   {
		//// RESIDENZA CONTATTI RIFERIMENTI
		$sql = 'SELECT t1.* FROM ca3_scheda_contatti as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.IDSCHEDA_CONTATTI DESC LIMIT 1, 100';
		$dati = mysqli_query($conn,$sql); 
		$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
		$output .= '<div class="d-block card-header py-3">';
		$output .= '<h5 class="m-0 font-weight-bold text-primary">Residenza, contatti, riferimenti</h5>';
		// avvisi
		//$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Stato civile, ISEE e patrimonio, donne in gravidanza</div>';
		//
		$output .= '</div>';
		$output .= '<div class="card-body">';
		while ($row = mysqli_fetch_assoc($dati))
		   {
			$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 25px;" cellpadding="6">';
				$output .= '<tr style="border-top: solid;">';
				$output .= '<td style="width: 20%; background-color: #ddd;">Grave esclusione abitativa</td>';
				$output .= '<td style="width: 10%;">'.$asino[$row['SFD']].'</td>';
				$output .= '<td style="width: 10%; background-color: #ddd;">Specifica</td>';
				$output .= '<td style="width: 60%;">'.$asfd_spec[$row['SFD_SPEC']].'</td>';
				$output .= '</tr>';
				$output .= '<tr style="border-top: solid 1px;">';
				$output .= '<td style="background-color: #ddd; width: 20%;">Residenza anagrafica</td>';
				$output .= '<td colspan="5">'.$atipores[$row['TIPORES']].'</td>';
				$output .= '</tr>';
			$output .= '</table>';
			$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';		
				$output .= '<tr style="">';
				$output .= '<td style="background-color: #ddd; font-weight: bold;" colspan="6">RESIDENZA</td>';
				$output .= '</tr>';
				$output .= '<tr style="border-top: solid 1px">';
				$output .= '<td style="background-color: #ddd; width: 10%;">Comune</td>';
				$output .= '<td style="width: 25%;">'.trova_comune($row['ISTATRES'],"S").'</td>';
				$output .= '<td style="background-color: #ddd; width: 10%;">Indirizzo</td>';
				$output .= '<td style=" width: 38%;">'.$row['INDRES'].'</td>';
				$output .= '<td style="background-color: #ddd; width: 10%;">CAP urbano</td>';
				$output .= '<td style=" width: 7%;">'.$row['CAPRES'].'</td>';
				$output .= '</tr>';
				if ($row['ISTATDOM'])
				   {
					$output .= '<tr style="">';
					$output .= '<td style="background-color: #ddd; font-weight: bold; border: solid 1px;" colspan="6">DOMICILIO</td>';
					$output .= '</tr>';
					$output .= '<tr style="border-top: solid 1px">';
					$output .= '<td style="background-color: #ddd; width: 10%;">Comune</td>';
					$output .= '<td style="width: 25%;">'.trova_comune($row['ISTATDOM'],"S").'</td>';
					$output .= '<td style="background-color: #ddd; width: 10%;">Indirizzo</td>';
					$output .= '<td style=" width: 38%;">'.$row['INDDOM'].'</td>';
					$output .= '<td style="background-color: #ddd; width: 10%;">CAP urbano</td>';
					$output .= '<td style=" width: 7%;">'.$row['CAPDOM'].'</td>'; 
					$output .= '</tr>';
				   }
			$output .= '</table>';
			$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';		
				$output .= '<tr style="">';
				$output .= '<td style="background-color: #ddd; width: 15%;">Recapiti telefonici</td>';
				$output .= '<td style=" width: 30%;"><input type="text" name="tel" value="'.$tel.'" style="width: 100%;"></td>';
				$output .= '<td style="background-color: #ddd; width: 15%;">Indirizzo e-mail</td>';
				$output .= '<td style=" width: 40%;">'.$row['EMAIL'].'</td>';
				$output .= '</tr>';
				$output .= '<tr style="">';
				$output .= '<td style="background-color: #ddd; width: 15%; vertical-align: top;">Parrocchia provenienza</td>';
				$output .= '<td style=" width: 25%; vertical-align: top;">';
				if ($row['CODICE_P']) { $output .= trova_parrocchia($row['CODICE_P']); }
				$output .= '</td>';
				$output .= '<td style="background-color: #ddd; width: 15%; vertical-align: top;">Altri riferimenti</td>';
				$output .= '<td style=" width: 45%;">'.$row['REFENTE'].'</td>';
				$output .= '</tr>';
			$output .= '<tr style="">';	
			$output .= '<td style="background-color: #ddd;color: red; font-style: italic;" colspan="6">';
			$output .= 'Dati aggiornati il '.ctod($row['DATAAGG']);
			if ($_SESSION['livop'] == 3 AND $chiusa == 'N') 
			   {
				$output .= '<div style="float: right;">';
				$output.='<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella_10&idscheda_contatti='.$row['IDSCHEDA_CONTATTI'].'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
				$output .= '</div>'; 
			   }
			$output .= '</td>';
			$output .= '</tr>';
			$output .= '</table>';
           }			
		$output .= '<div style="margin-top: 10px;"><a href="sch_condivisa.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&item=10">Torna ai dati attuali</a></div>';
		$output .= '</div>';
		$output .= '</div>';
	   }

    if ($item == 2)
	   {
		$intpagina = '';
		$intpagina .= ' <span style="color: red; font-weight: bold;">'.trova_familiare($idanag).'</span> ['.strzero($idanag,6).'] - Dati di ascolto STORICI';
		if ($chiusa == 'S') 
		   { 
			$intpagina .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($data_chiusura).'</span></div>';
		   }
		$sql = 'SELECT t1.* FROM ca3_scheda_skill as t1 WHERE t1.IDANAG = '.$idanag.' AND t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.IDSKILL DESC LIMIT 1, 100'; 
		$dati = mysqli_query($conn,$sql); 
		//// ISTRUZIONE ABILITA'
		
		$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
		$output .= '<div class="d-block card-header py-3">';
		$output .= '<h5 class="m-0 font-weight-bold text-primary">Istruzione e abilit&agrave;</h5>';
		$output .= '</div>';
		$output .= '<div class="card-body">';
		while ($row = mysqli_fetch_assoc($dati))
		   {
			$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="width: 15%; background-color: #ddd;">Titolo di studio</td>';
			$output .= '<td style="width: 25%;">'.$atitstu[$row['TITSTU']].'</td>';
			$output .= '<td style="" colspan="2">';
			if ($row['TITSTU_RIC'] == 'N') 
			   { $output .= 'titolo <span style="color: red;"><b>NON</b></span> riconosciuto in Italia'; }
			$output .= '</td>';
			$output .= '<td style="background-color: #ddd; width: 15%;">Conoscenza PC/Office</td>';
			$output .= '<td style="width: 20%;">'.$asino[$row['OFFICE']].'</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="background-color: #ddd; width: 15%;">Altra formazione</td>';
			$output .= '<td style="width: 35%;" colspan="2">'.$row['FORMAZIONE'].'</td>';
			$output .= '<td style="background-color: #ddd; width: 15%;">Conoscenza lingue</td>';
			$output .= '<td style="width: 35%;" colspan="2">'.$row['LINGUE'].'</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="background-color: #ddd;">Possesso auto</td>';
			$output .= '<td style="">'.$asino[$row['AUTO']].'</td>';
			$output .= '<td style="width: 15%; background-color: #ddd;">Patente di guida</td>';
			$output .= '<td style="">'.$apatente[$row['PATENTE']].'</td>';
			$output .= '<td style="background-color: #ddd;" colspan="2"></td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="background-color: #ddd; vertical-align: top;">Altre abilit&agrave;<br>Annotazioni</td>';
			$output .= '<td style="" colspan="4">'.nl2br($row['ALTRO']).'</td>';
			$output .= '<td style="background-color: #ddd; color: red; font-style: italic; vertical-align: top;">';
			$output .= 'Dati aggiornati il '.ctod($row['DATAAGG']);
			if ($_SESSION['livop'] == 3 AND $chiusa == 'N') 
			   {
				$output .= '<div style="float: right;">';
				$output.='<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella_2&idskill='.$row['IDSKILL'].'&idanag='.$idanag.'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
				$output .= '</div>'; 
			   }
			$output .= '</td>';
			$output .= '</tr>';
			$output .= '</table>';
		   }
		$output .= '<div style="margin-top: 10px;"><a href="sch_ascolto.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&nshow_n=2">Torna ai dati attuali</a></div>';
		$output .= '</div>';
		$output .= '</div>';
	   }
	
    if ($item == 3)
	   {
		$intpagina = '';
		$intpagina .= ' <span style="color: red; font-weight: bold;">'.trova_familiare($idanag).'</span> ['.strzero($idanag,6).'] - Dati di ascolto STORICI';
		if ($chiusa == 'S') 
		   { 
			$intpagina .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($data_chiusura).'</span></div>';
		   }
		$sql = 'SELECT t1.* FROM ca3_scheda_lavoro as t1 WHERE t1.IDANAG = '.$idanag.' AND t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.IDLAVORO DESC LIMIT 1, 100'; 
		$dati = mysqli_query($conn,$sql); 
		//// SITUAZIONE LAVORATIVA
		
		$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
		$output .= '<div class="d-block card-header py-3">';
		$output .= '<h5 class="m-0 font-weight-bold text-primary">Situazione lavorativa</h5>';
		$output .= '</div>';
		$output .= '<div class="card-body">';
		while ($row = mysqli_fetch_assoc($dati))
		   {
			$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
			$output .= '<tr style="border-top: solid; border-bottom: solid;">';
			$output .= '<td style="font-weight: bold;" colspan="6">'.$asitlav_desc[$row['SITLAV']].'</td>';
			$output .= '<td style="color: red; font-style: italic; vertical-align: top;" colspan="2">';
			$output .= 'Dati aggiornati il '.ctod($row['DATAAGG']);
			if ($_SESSION['livop'] == 3 AND $chiusa == 'N') 
			   {
				$output .= '<div style="float: right;">';
				$output.='<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella_3&idlavoro='.$row['IDLAVORO'].'&idanag='.$idanag.'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
				$output .= '</div>'; 
			   }
			$output .= '</td>';
			$output .= '</tr>';
			if (substr($row['SITLAV'],0,1) == 'D')
			   {
				$output .= '<tr style="border-top: solid 1px;">';
				$output .= '<td style="background-color: #ddd; width: 22%;">Ore lavoro settimanali</td>';
				$output .= '<td style="width: 13%;">'.$aore_lavoro[$row['ORE_LAVORO']].'</td>';
				$output .= '<td style="background-color: #ddd; width: 20%;" colspan="2">Lavoro svolto attualmente</td>';
				$output .= '<td style="width: 45%;" colspan="4">'.trova_mansione($row['LAVORO_SIGLA']).'</td>';
				$output .= '</tr>';
			   }
			$output .= '<tr style="border-top: solid 1px;">';
			$output .= '<td style="background-color: #ddd; width: 22%;">Richiede impegno settimanale</td>';
			$output .= '<td style="width: 13%;">'.$aore_lavoro[$row['ORE_LAVORO_FUTURO']].'</td>';
			$output .= '<td style="background-color: #ddd; width: 10%;">Iscrizione CPI</td>';
			$output .= '<td style="width: 10%;">'.$asino[$row['ISCR_CPI']].'</td>';
			$output .= '<td style="background-color: #ddd; width: 15%;">Iscr. Agenzia Interinale</td>';
			$output .= '<td style="width: 10%;">'.$asino[$row['ISCR_AI']].'</td>';
			$output .= '<td style="background-color: #ddd; width: 10%;">Iscrizione SIIL</td>';
			$output .= '<td style="width: 10%;">'.$asino[$row['ISCR_SIIL']].'</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid 1px;">';
			$output .= '<td style="background-color: #ddd; vertical-align: top;" colspan="2">Disponibilt&agrave; per i seguenti lavori';
			$output .= '</td>';
			$output .= '<td style="" colspan="6">';
			if ($row['DISP_LAV_NEW']) 
			   {
				$alavoro_disp = EXPLODE(",",$row['DISP_LAV_NEW']);
				if (isset($alavoro_disp[0])) { $output .= '1. '.trova_mansione($alavoro_disp[0]).'<br>'; }
				if (isset($alavoro_disp[1])) { $output .= '2. '.trova_mansione($alavoro_disp[1]).'<br>'; }
				if (isset($alavoro_disp[2])) { $output .= '3. '.trova_mansione($alavoro_disp[2]); }
			   }
			$output .= '</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid 1px;">';
			$output .= '<td style="background-color: #ddd; width: 15%;">Annotazioni</td>';
			$output .= '<td colspan="7">'.nl2br($row['NOTE']).'</td>';
			$output .= '</tr>';
			$output .= '</table>';
		   }
		$output .= '<div style="margin-top: 10px;"><a href="sch_ascolto.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&nshow_n=3#pos3">Torna ai dati attuali</a></div>';
		$output .= '</div>';
		$output .= '</div>';
	   }

    if ($item == 6)
	   {
		$intpagina = '';
		$intpagina .= ' <span style="color: red; font-weight: bold;">'.trova_familiare($idanag).'</span> ['.strzero($idanag,6).'] - Dati di ascolto STORICI';
		if ($chiusa == 'S') 
		   { 
			$intpagina .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($data_chiusura).'</span></div>';
		   }
		$sql = 'SELECT t1.* FROM ca3_scheda_salute as t1 WHERE t1.IDANAG = '.$idanag.' AND t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.IDSALUTE DESC LIMIT 1, 100'; 
		$dati = mysqli_query($conn,$sql); 
		//// SALUTE
		$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
		$output .= '<div class="d-block card-header py-3">';
		$output .= '<h5 class="m-0 font-weight-bold text-primary">Salute e benessere psicofisico</h5>';
		$output .= '</div>';
		$output .= '<div class="card-body">';
		while ($row = mysqli_fetch_assoc($dati))
		   {
			  $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
				$output .= '<tr style="border-top: solid;">';
				$output .= '<td style="width: 25%; background-color: #ddd;">Stato di invalidit&agrave; documentata</td>';
				$output .= '<td style="width: 10%;">'.$asino[$row['STATO_INV']].'</td>';
				$output .= '<td style="width: 15%; background-color: #ddd;">Percentuale di invalidit&agrave;</td>';
				$output .= '<td style="width: 10%;">'.$row['PERC_INV'].'</td>';
				$output .= '<td style="width: 40%; color: red; background-color: #ddd;">';
				$output .= 'Dati aggiornati il '.ctod($row['DATAAGG']);
				if ($_SESSION['livop'] == 3 AND $chiusa == 'N') 
				   {
					$output .= '<div style="float: right;">';
					$output.='<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella_6&idsalute='.$row['IDSALUTE'].'&idanag='.$idanag.'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
					$output .= '</div>'; 
				   }
				$output .= '</td>';
				$output .= '</tr>';
				$output .= '<tr style="border-top: solid;">';
				$output .= '<td style="background-color: #ddd; vertical-align: top;">Problematiche specifiche e documentate</td>';
				$output .= '<td style=""colspan="4">';
					foreach ($atprob as $key => $val)
					 {
					  if (strstr($row['TPROB'],$key)) { $output .= $val.'<br>'; }
					 }
				$output .= '</td>';
				$output .= '</tr>';
				$output .= '<tr style="border-top: solid;">';
				$output .= '<td style="background-color: #ddd; vertical-align: top;">Annotazioni</td>';
				$output .= '<td style="" colspan="4">'.nl2br($row['NOTE']).'</textarea>';
				$output .= '</td>';
				$output .= '</tr>';
			  $output .= '</table>'; 
		   }
		$output .= '<div style="margin-top: 10px;"><a href="sch_ascolto.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&nshow_n=6#pos6">Torna ai dati attuali</a></div>';
		$output .= '</div>';
		$output .= '</div>';
	   }

    if ($item == 7)
	   {
		//// CASA
		$sql = 'SELECT t1.* FROM ca3_scheda_casa as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.IDSCHEDA_CASA DESC LIMIT 1, 100';
		$dati = mysqli_query($conn,$sql); 
		if (mysqli_num_rows($dati) == 0) 
		   { header('Location:sch_ascolto.php?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=7#pos7'); exit; }
		//
		$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
		$output .= '<div class="d-block card-header py-3">';
		$output .= '<h5 class="m-0 font-weight-bold text-primary">Situazione abitativa</h5>';
		$output .= '</div>';
		$output .= '<div class="card-body">';
		while ($row = mysqli_fetch_assoc($dati))
		   {
			$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="width: 20%; background-color: #ddd; vertical-align: top;">Situazione alloggiativa attuale</td>';
			$output .= '<td style="width: 20%; vertical-align: top;">'.$aalloggio[$row['ALLOGGIO']].'</td>';
			$output .= '<td style="width: 15%; background-color: #ddd; vertical-align: top;">Altri particolari</td>';
			$output .= '<td style="width: 25%;">';
			foreach ($atipoall as $key => $val)
			 {
			  if (strstr($row['TIPOALL'],$key)) { $output .= $val; $output .= '<br>'; }
			 }
			$output .= '</td>';
			$output .= '<td style="width: 20%; color: red; text-align: right; background-color: #ddd;">';
			$output .= 'Dati aggiornati il '.ctod($row['DATAAGG']);
			if ($_SESSION['livop'] == 3 AND $chiusa == 'N') 
			   {
				$output .= '<div style="margin-top: 5px;">';
				$output.='<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella_7&idscheda_casa='.$row['IDSCHEDA_CASA'].'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
				$output .= '</div>'; 
			   }
			$output .= '</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="background-color: #ddd; vertical-align: top;">Annotazioni</td>';
			$output .= '<td style="" colspan="4">'.nl2br($row['NOTE']).'</textarea>';
			$output .= '</td>';
			$output .= '</tr>';
			$output .= '</table>';
           }			
		$output .= '<div style="margin-top: 10px;"><a href="sch_ascolto.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&nshow_n=7#pos7">Torna ai dati attuali</a></div>';
		$output .= '</div>';
		$output .= '</div>';
	   }

    if ($item == 8)
	   {
		//// inclusione
		$sql = 'SELECT t1.* FROM ca3_scheda_relazioni as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.IDSCHEDA_REL DESC LIMIT 1, 100';
		$dati = mysqli_query($conn,$sql); 
		if (mysqli_num_rows($dati) == 0) 
		   { header('Location:sch_ascolto.php?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=8#pos8'); exit; }
		//
		$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
		$output .= '<div class="d-block card-header py-3">';
		$output .= '<h5 class="m-0 font-weight-bold text-primary">Relazioni con i familiari</h5>';
		$output .= '</div>';
		$output .= '<div class="card-body">';
		while ($row = mysqli_fetch_assoc($dati))
		   {
			$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
			$output .= '<tr>';
			$output .= '<td style="color: red; text-align: right; background-color: #ddd;" colspan="4">';
			$output .= 'Dati aggiornati il '.ctod($row['DATAAGG']);
			if ($_SESSION['livop'] == 3 AND $chiusa == 'N') 
			   {
				$output .= '<span style="margin-left: 35px;">';
				$output.='<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella_8&idscheda_rel='.$row['IDSCHEDA_REL'].'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
				$output .= '</span>'; 
			   }
			$output .= '</td>';
			$output .= '</tr>';
				$output .= '<tr style="border-top: solid;">';
				$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Relazioni tra i familiari conviventi</td>';
				$output .= '<td style="width: 70%;" colspan="3">'.$aopz_rel[$row['REL_FAM']].'</td>';
				$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Relazioni con le famiglie di origine</td>';
			$output .= '<td style="width: 70%;" colspan="3">'.$aopz_rel[$row['REL_FAM_ORIGINE']].'</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="background-color: #ddd; vertical-align: top; width: 45%;" colspan="2">Le famiglie di origine intervengono economicamente in aiuto?</td>';
			$output .= '<td style="width: 55%;" colspan="2">'.$asino_multi[$row['AIUTO']].'</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="background-color: #ddd; vertical-align: top; width: 45%;" colspan="2">Le famiglie di origine danno supporto con azioni di aiuto nella vita quotidiana?</td>';
			$output .= '<td style="width: 55%;" colspan="2">'.$asino_multi[$row['SUPPORTO']].'</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Annotazioni</td>';
			$output .= '<td style="width: 70%;" colspan="3">'.nl2br($row['NOTE']).'</td>';
			$output .= '</tr>';
			$output .= '</table>';
           }			
		$output .= '<div style="margin-top: 10px;"><a href="sch_ascolto.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&nshow_n=8#pos8">Torna ai dati attuali</a></div>';
		$output .= '</div>';
		$output .= '</div>';
	   }

    if ($item == 9)
	   {
		//// partecipazione
		$sql = 'SELECT t1.* FROM ca3_scheda_vitasociale as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.IDSCHEDA_VS DESC LIMIT 1, 100';
		$dati = mysqli_query($conn,$sql); 
		if (mysqli_num_rows($dati) == 0) 
		   { header('Location:sch_ascolto.php?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=8#pos8'); exit; }
		//
		$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
		$output .= '<div class="d-block card-header py-3">';
		$output .= '<h5 class="m-0 font-weight-bold text-primary">Inserimento nella vita sociale</h5>';
		$output .= '</div>';
		$output .= '<div class="card-body">';
		while ($row = mysqli_fetch_assoc($dati))
		   {
			$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
			$output .= '<tr>';
			$output .= '<td style="color: red; text-align: right; background-color: #ddd;" colspan="4">';
			$output .= 'Dati aggiornati il '.ctod($row['DATAAGG']);
			if ($_SESSION['livop'] == 3 AND $chiusa == 'N') 
			   {
				$output .= '<span style="margin-left: 35px;">';
				$output.='<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella_8&idscheda_vs='.$row['IDSCHEDA_VS'].'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
				$output .= '</span>'; 
			   }
			$output .= '</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Relazioni con persone o famiglie extra nucleo</td>';
			$output .= '<td style="width: 70%;" colspan="3">'.$aopz_rel[$row['REL_AMICALI']].'</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="background-color: #ddd; vertical-align: top; width: 45%;" colspan="2">Frequenza con gruppi di socializzazione (sportivi, ricreativi, di volontariato)</td>';
			$output .= '<td style="width: 55%;" colspan="2">'.$asino[$row['GRUPPI_SOC']].'</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Solitudine o stato emotivo negativo</td>';
			$output .= '<td style="width: 70%;" colspan="3">'.$asolitudine[$row['SOLITUDINE']].'</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Interessi e passioni</td>';
			$output .= '<td style="width: 70%;" colspan="3">'.nl2br($row['INTERESSI']).'</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Desideri e aspirazioni</td>';
			$output .= '<td style="width: 70%;" colspan="3">'.nl2br($row['DESIDERI']).'</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Annotazioni</td>';
			$output .= '<td style="width: 70%;" colspan="3">'.nl2br($row['NOTE']).'</td>';
			$output .= '</tr>';
			$output .= '</table>';
           }			
		$output .= '<div style="margin-top: 10px;"><a href="sch_ascolto.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&nshow_n=9#pos9">Torna ai dati attuali</a></div>';
		$output .= '</div>';
		$output .= '</div>';
	   }

   }

if ($azione == 'cancella_1')
   { 
	$idscheda = filter_input (INPUT_GET, 'idscheda', FILTER_SANITIZE_NUMBER_INT);
	
	$isql = 'DELETE FROM ca3_scheda_main WHERE IDSCHEDA = '.$idscheda; 
	mysqli_query($conn,$isql);
	/*
	agglog($azione,'datiprinc','idanag='.$idanag);
	aggult($idanag,$idcentro,$azione,'datiprinc');
	aggult_new($idanag,$idcentro,'coll',date('Y'));
	*/

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&item=1');
   }

if ($azione == 'cancella_10')
   { 
	$idscheda_contatti = filter_input (INPUT_GET, 'idscheda_contatti', FILTER_SANITIZE_NUMBER_INT);
	
	$isql = 'DELETE FROM ca3_scheda_contatti WHERE IDSCHEDA_CONTATTI = '.$idscheda_contatti; 
	mysqli_query($conn,$isql);
	/*
	agglog($azione,'datiprinc','idanag='.$idanag);
	aggult($idanag,$idcentro,$azione,'datiprinc');
	aggult_new($idanag,$idcentro,'coll',date('Y'));
	*/

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&item=10');
   }

if ($azione == 'cancella_2')
   { 
	$idskill = filter_input (INPUT_GET, 'idskill', FILTER_SANITIZE_NUMBER_INT);
	
	$isql = 'DELETE FROM ca3_scheda_skill WHERE IDSKILL = '.$idskill; 
	mysqli_query($conn,$isql);
	/*
	agglog($azione,'datiprinc','idanag='.$idanag);
	aggult($idanag,$idcentro,$azione,'datiprinc');
	aggult_new($idanag,$idcentro,'coll',date('Y'));
	*/

	header('Location:?idanag='.$idanag.'&idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&item=2');
   }

if ($azione == 'cancella_3')
   { 
	$idlavoro = filter_input (INPUT_GET, 'idlavoro', FILTER_SANITIZE_NUMBER_INT);
	
	$isql = 'DELETE FROM ca3_scheda_lavoro WHERE IDLAVORO = '.$idlavoro; 
	mysqli_query($conn,$isql);
	/*
	agglog($azione,'datiprinc','idanag='.$idanag);
	aggult($idanag,$idcentro,$azione,'datiprinc');
	aggult_new($idanag,$idcentro,'coll',date('Y'));
	*/

	header('Location:?idanag='.$idanag.'&idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&item=3');
   }

if ($azione == 'cancella_6')
   { 
	$idsalute = filter_input (INPUT_GET, 'idsalute', FILTER_SANITIZE_NUMBER_INT);
	
	$isql = 'DELETE FROM ca3_scheda_salute WHERE IDSALUTE = '.$idsalute; 
	mysqli_query($conn,$isql);
	/*
	agglog($azione,'datiprinc','idanag='.$idanag);
	aggult($idanag,$idcentro,$azione,'datiprinc');
	aggult_new($idanag,$idcentro,'coll',date('Y'));
	*/

	header('Location:?idanag='.$idanag.'&idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&item=6');
   }

if ($azione == 'cancella_7')
   { 
	$idscheda_casa = filter_input (INPUT_GET, 'idscheda_casa', FILTER_SANITIZE_NUMBER_INT);
	
	$isql = 'DELETE FROM ca3_scheda_casa WHERE IDSCHEDA_CASA = '.$idscheda_casa; 
	mysqli_query($conn,$isql);
	/*
	agglog($azione,'datiprinc','idanag='.$idanag);
	aggult($idanag,$idcentro,$azione,'datiprinc');
	aggult_new($idanag,$idcentro,'coll',date('Y'));
	*/

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&item=7');
   }

if ($azione == 'cancella_8')
   { 
	$idscheda_rel = filter_input (INPUT_GET, 'idscheda_rel', FILTER_SANITIZE_NUMBER_INT);
	
	$isql = 'DELETE FROM ca3_scheda_relazioni WHERE IDSCHEDA_REL = '.$idscheda_rel; 
	mysqli_query($conn,$isql);
	/*
	agglog($azione,'datiprinc','idanag='.$idanag);
	aggult($idanag,$idcentro,$azione,'datiprinc');
	aggult_new($idanag,$idcentro,'coll',date('Y'));
	*/

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&item=8');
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