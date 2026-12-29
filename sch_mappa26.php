<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

$intpagina = 'Nucleo familiare di ';
$output = '';

$azione = 'elenco';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
$mod = '';
if (isset($_GET['mod'])) { $mod = filter_input (INPUT_GET, 'mod', FILTER_SANITIZE_STRING); }
$idnucleo = 0;
if (isset($_GET['idnucleo'])) { $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idnucleo'])) { $idnucleo = filter_input (INPUT_POST, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
$idcentro = $_SESSION['idcentroop'];
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }

$aassi = array();
$aassi[1] = 'Risorse economiche';
$aassi[2] = 'Situazione lavorativa';
$aassi[3] = 'Istruzione - Abilit&agrave;';
$aassi[4] = 'Inclusione e partecipazione alla vita sociale';
$aassi[5] = 'Relazioni familiari';
$aassi[6] = 'Situazione abitativa';
$aassi[7] = 'Salute e benessere psicofisico';
$aassi[8] = 'Diritti fondamentali e di cittadinanza';

$chiusa = 'N';
$sql = 'SELECT IN_CARICO_FINE, IN_CARICO FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro; 
$dati = mysqli_query($conn, $sql);
$row = mysqli_fetch_row($dati);
$primo_anno = 2020; // produzione
//$primo_anno = 2025; // test


if ($row[0] AND $row[0] < date('Ymd')) { $chiusa = 'S'; $data_chiusura = $row[0]; }
$intpagina .= ' <span style="color: red; font-weight: bold;">'.trova_titolare($idnucleo).'</span> ['.strzero($idnucleo,6).'] - Mappe vulnerabilit&agrave; sociale';
if ($chiusa == 'S') 
   { 
	$intpagina .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($data_chiusura).'</span></div>';
   }

if ($azione == 'elenco')
   { 
	$sql = 'SELECT * FROM ca3_mappe WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATA DESC';
	$dati = mysqli_query($conn, $sql);
	if (mysqli_num_rows($dati) > 0)
	   {
		$output .= '<table border="0" width="98%" cellpadding="10" align="center" rules="rows" style="margin-top: 20px; border: solid;">';
		$output .= '<tr style="background-color: yellow;"><td colspan="10"><b>MAPPE REGISTRATE</b></td></tr>';
		$output .= '<tr style="background-color: yellow; vertical-align: top;">';
		$output .= '<td style="width: 10%; text-align: center; font-size: 0.9em;">DATA</td>';
		foreach ($aassi as $val) { $output .= '<td style="width: 10%; text-align: center; font-size: 0.9em;">'.str_replace("-","",$val).'</td>'; }
		$output .= '<td style="width: 10%; font-size: 0.9em;"></td>';
		$output .= '</tr>';
		while ($row = mysqli_fetch_assoc($dati))
		 {
		  $output .= '<tr>';
		  $output .= '<td style="text-align: center; font-size: 0.9em;">'.ctod($row['DATA']).'</td>';
		  $query_graph = '';
		  foreach ($aassi as $key => $val) 
		   { 
		    $output .= '<td style="text-align: center; font-size: 0.9em;">'.$row['INDICE'.$key].'</td>'; 
			$query_graph .= 'v'.$key.'='.$row['INDICE'.$key].'&';  
		   }
		  $output .= '<td style="text-align: center;"><a href="pdf_grafico.php?idmappa='.$row['IDMAPPA'].'" target="_blank"><img src="images/print_f2.png"></a></td>';
		  $output .= '</tr>';
		 }
		$output .= '</table>';
	   }	
	   
	// calcolo indici //

	$aindice = array(); $achiave = array(); $ace = array(); $query_graph = '';
	
	// risorse finanziarie //////////////////////////////////////////////////////////////////////////
	$sql_main = 'SELECT ISEE, ISEE_SCAD, STATO FROM ca3_scheda_main WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' AND ISEE_SCAD >= "'.date('Y').'" ORDER BY DATAAGG DESC';
	$dati_main = mysqli_query($conn, $sql_main);
	$row_main = mysqli_fetch_row($dati_main);
	//$welfare = $row_main[2]; non c'è più. verifica dove serve
	$statociv = $row_main[2];
	if (is_numeric($row_main[0]))
	   {
		$isee = $row_main[0]; $isee_scad = $row_main[1]; $ace[1] = 'S';
		$lim_max = 25000; $lim_min = 3000; $x = ''; $y = $isee; $m = ($lim_min - $lim_max) / 3; $q = $lim_max;
		if ($y >= $lim_max) { $x = 0; }
		if ($y <= $lim_min) { $x = 3; }
		if (!$x) { $x = ($y - $q) / $m; }
		if ($x < 0) { $x = 0; }
		$aindice[1] = round($x,2); 
		$query_graph = 'v1='.$aindice[1];  
		$achiave[1] = 'ISEE : '.number_format($isee,2,',','').' - Scadenza 31/12/'.$isee_scad;
	   }	
	else   
	   { $ace[1] = 'N'; $achiave[1] = 'Dato mancante'; }	

		// lavoro e istruzione //////////////////////////////////////////////////////////////////////////
		$attivi_lavoro = 0; $ore_lavoro_future = 0; $nero = 0; $titolo_studio = 0; $reddito_familiare = 0; 
		$occupati = 0; $pensionati = 0;
		$ace[2] = 'N';
		//$sql_lavoro = 'SELECT * FROM ca3_scheda_lavoro WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' AND (IDFAM = 0 OR IDFAM IS NULL) ORDER BY DATAAGG DESC'; 
		$sql_lavoro = 'SELECT t2.IDANAG, t2.SITLAV, t2.ORE_LAVORO FROM ca3_scheda_lavoro as t2 LEFT JOIN ca3_scheda_lavoro as t3 ON (t2.IDANAG=t3.IDANAG AND t2.IDCENTRO=t3.IDCENTRO AND t2.IDLAVORO < t3.IDLAVORO) WHERE t3.IDLAVORO IS NULL AND t2.IDCENTRO = '.$idcentro.' AND t2.IDNUCLEO = '.$idnucleo; 
		$dati_lavoro = mysqli_query($conn, $sql_lavoro);
		if (mysqli_num_rows($dati_lavoro) > 0)
		   {	
	        $ace[2] = 'S';
		    while ($row_lavoro = mysqli_fetch_assoc($dati_lavoro))
			 {
			  // titolare o familiare
			  $sql_fam = 'SELECT TIPOFAM FROM ca3_nucleo WHERE IDNUCLEO = '.$idnucleo.' AND IDANAG = '.$row_lavoro['IDANAG'];
			  $dati_fam = mysqli_query($conn, $sql_fam);
			  $row_fam = mysqli_fetch_row($dati_fam);
			  if ($row_fam[0] == 'T') { $titfam = 'Titolare/Persona sola'; } else { $titfam = 'Familiare'; }
			  //
	          $attivi_lavoro++; 
		      $achiave[2] .= '<div><b>#'.$attivi_lavoro.'</b> '.$titfam.' : '.$asitlav[$row_lavoro['SITLAV']].'</div>';   
		      if (substr($row_lavoro['SITLAV'],0,1) == 'D')
		         {
					if ($row_lavoro['ORE_LAVORO'] == 'A') { $ore_lavoro_fam = $ore_lavoro_fam + 6; }  
					if ($row_lavoro['ORE_LAVORO'] == 'B') { $ore_lavoro_fam = $ore_lavoro_fam + 16; }  
					if ($row_lavoro['ORE_LAVORO'] == 'C') { $ore_lavoro_fam = $ore_lavoro_fam + 26; }  
					if ($row_lavoro['ORE_LAVORO'] == 'D') { $ore_lavoro_fam = $ore_lavoro_fam + 36; }  
					$achiave[2] .= 'Ore lavoro settimanali : '.$aore_lavoro[$row_lavoro['ORE_LAVORO']];
					if ($row_lavoro['SITLAV'] == 'D2') { $nero++; }
					$occupati++;
		         }
		      else	 
		         {
				  if ($row_lavoro['SITLAV'] == 'B1' OR $row_lavoro['SITLAV'] == 'C1') { $pensionati++; }
			     } 
			 }
           }		
		$attivi_skill = 0; $ace[3] = 'N'; $titolo_studio = 0; $abilita = 0; $att_form = 0;
		//$sql_skill = 'SELECT * FROM ca3_scheda_skill WHERE IDANAG = '.$idanag.' AND IDCENTRO = '.$idcentro.' AND (IDFAM = 0 OR IDFAM IS NULL) ORDER BY DATAAGG DESC'; // TITOLARE
		$sql_skill = 'SELECT t2.* FROM ca3_scheda_skill as t2 LEFT JOIN ca3_scheda_skill as t3 ON (t2.IDANAG=t3.IDANAG AND t2.IDCENTRO=t3.IDCENTRO AND t2.IDSKILL < t3.IDSKILL) WHERE t3.IDSKILL IS NULL AND t2.IDCENTRO = '.$idcentro.' AND t2.IDNUCLEO = '.$idnucleo; 
		$dati_skill = mysqli_query($conn, $sql_skill);
		if (mysqli_num_rows($dati_skill) > 0)
		   {	
	        $ace[3] = 'S';
		    while ($row_skill = mysqli_fetch_assoc($dati_skill))
			 {
			  // titolare o familiare
			  $sql_fam = 'SELECT TIPOFAM FROM ca3_nucleo WHERE IDNUCLEO = '.$idnucleo.' AND IDANAG = '.$row_skill['IDANAG'];
			  $dati_fam = mysqli_query($conn, $sql_fam);
			  $row_fam = mysqli_fetch_row($dati_fam);
			  if ($row_fam[0] == 'T') { $titfam = 'Titolare/Persona sola'; } else { $titfam = 'Familiare'; }
			  //
				$attivi_skill++; 
				if ($row_skill['TITSTU'] == 'B') { $titolo_studio = $titolo_studio + 3; } 
				if ($row_skill['TITSTU'] == 'C') { $titolo_studio = $titolo_studio + 2.5; } 
				if ($row_skill['TITSTU'] == 'D') { $titolo_studio = $titolo_studio + 2; } 
				if ($row_skill['TITSTU'] == 'E') { $titolo_studio = $titolo_studio + 1.5; } 
				if ($row_skill['TITSTU'] == 'F') { $titolo_studio = $titolo_studio + .75; } 
				$achiave[3] .= '<div><b>#'.$attivi_skill.'</b> '.$titfam.' '.$atitstu[$row_skill['TITSTU']];
				if ($row_skill['PATENTE'] OR $row_skill['AUTO'] == 'S' OR $row_skill['OFFICE'] == 'S' OR $row_skill['LINGUE']) 
				   { $abilita = $abilita + .25; $achiave[3] .= ' in possesso di abilit&agrave;'; } 
				if ($row_skill['FORMAZIONE']) { $att_form = $att_form + .5; $achiave[3] .= ' in possesso di attestato formazione'; } 
				$achiave[3] .= '</div>';   
			 }
		   }

		if ($ace[2] == 'S') 
		   {
			if ($nero > 0) { $ore_lavoro_fam = $ore_lavoro_fam * 0.75; } 
			$lim_max = $attivi_lavoro * 40; $lim_min = 0; $x = ''; $y = $ore_lavoro_fam; $m = ($lim_min - $lim_max) / 3; $q = $lim_max;
			if ($y >= $lim_max) { $x = 0; }
			if ($y <= $lim_min) { $x = 3; }
			if (!$x) { $x = ($y - $q) / $m; }
			$aindice[2] = round($x,2); 
			$aindice[2] = $aindice[2] - $occupati*0.50;
			$aindice[2] = $aindice[2] - $pensionati*0.50;
			if ($aindice[2] > 3) { $aindice[2] = 3; }
			if ($aindice[2] < 0) { $aindice[2] = 0; }
			$query_graph .= '&v2='.$aindice[2];    
		   } else { $achiave[2] = 'Dati mancanti'; }	
		if ($ace[3] == 'S') 
		   {
		    $aindice[3] = round($titolo_studio/$attivi_skill,2); 
			if ($abilita > 0) { $aindice[3] = $aindice[3] - round($abilita/$attivi_skill,2); }
			if ($att_form > 0) { $aindice[3] = $aindice[3] - round($att_form/$attivi_skill,2); }
			if ($aindice[3] < 0) { $aindice[3] = 0; }
			$query_graph .= '&v3='.$aindice[3];  
		   } else { $achiave[3] = 'Dati mancanti'; }	

		// integrazione sociale e famiglia di origine ///////////////////////////////////////////////////////
		$integrazione = 0; $fam_orig = 0; $ace[4] = 'N'; $ace[5] = 'N';
	    $sql_probl = 'SELECT EL_PROBL FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
	    $dati_probl = mysqli_query($conn, $sql_probl);
	    $row_probl = mysqli_fetch_row($dati_probl);
	    if (strstr($row_probl[0],'FAM')) 
		  { $integrazione = $integrazione - 0.5; $achiave[4] .= 'Segnalate problematiche familiari<br>'; }

		$sql_vs = 'SELECT * FROM ca3_scheda_vitasociale WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
		$dati_vs = mysqli_query($conn, $sql_vs);
		if (mysqli_num_rows($dati_vs) > 0)
		  {	
		   $row_vs = mysqli_fetch_assoc($dati_vs); $ace[4] = 'S'; $ace[5] = 'S';
		   		   
		   if ($row_vs['REL_AMICALI'] == 'B') { $integrazione = $integrazione + 1; } 		
		   if ($row_vs['REL_AMICALI'] == 'D') { $integrazione = $integrazione + 2; } 		
		   if ($row_vs['REL_AMICALI'] == 'E') { $integrazione = $integrazione + 3; } 		
		   if ($row_vs['GRUPPI_SOC'] == 'S') { $integrazione = $integrazione + 3; } 		
		   
		   if ($row_vs['REL_AMICALI']) { $achiave[4] .= 'Relazioni amicali : '.$aopz_rel[$row_vs['REL_AMICALI']].'<br>'; }
		   else { $achiave[4] .= 'Relazioni amicali : dato mancante<br>'; $ace[4] = 'N'; }
		   if ($row_vs['GRUPPI_SOC']) { $achiave[4] .= 'Frequentazione gruppi sociali : '.$asinoboh[$row_vs['GRUPPI_SOC']].'<br>'; }
		   else { $achiave[4] .= 'Frequentazione gruppi sociali : dato mancante<br>'; $ace[4] = 'N'; }
		  }
		
		// verifica presenza familiari
		$sql_ver = 'SELECT count(*) FROM ca3_nucleo WHERE IDNUCLEO = '.$idnucleo.' AND (DATAFINE IS NULL OR DATAFINE like "")';
		$dati_ver = mysqli_query($conn, $sql_ver);
		$row_ver = mysqli_fetch_row($dati_ver);
		$persona_sola = 'S'; if ($row_ver[0] > 1) { $persona_sola = 'N'; }
		//
		$sql_rel = 'SELECT * FROM ca3_scheda_relazioni WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
		$dati_rel = mysqli_query($conn, $sql_rel);
		if (mysqli_num_rows($dati_rel) > 0)
		  {	
		   $row_rel = mysqli_fetch_assoc($dati_rel); $ace[4] = 'S'; $ace[5] = 'S';
		   if ($row_rel['REL_FAM'] == 'B') { $integrazione = $integrazione + 1; } 		
		   if ($row_rel['REL_FAM'] == 'D') { $integrazione = $integrazione + 2; } 		
		   if ($row_rel['REL_FAM'] == 'E') { $integrazione = $integrazione + 3; } 		
		   if ($statociv >= 'D' AND $statociv <= 'F') 
		      { $integrazione = $integrazione - 0.5; $achiave[4] .= $astatociv[$statociv].'<br>'; }
		   
		   if ($row_rel['REL_FAM']) 
		      { $achiave[4] .= 'Relazioni familiari : '.$aopz_rel[$row_rel['REL_FAM']].'<br>'; }
		   else 
		      { 
		       if ($persona_sola == 'S') { $achiave[4] .= 'Relazioni familiari : persona sola<br>'; }
		       else { $achiave[4] .= 'Relazioni familiari : dato mancante<br>'; $ace[4] = 'N'; }
			  }
		   $lim_max = 9; $lim_min = 0; $x = ''; $y = $integrazione; $m = ($lim_min - $lim_max) / 3; $q = $lim_max;
		   if ($y >= $lim_max) { $x = 0; }
		   if ($y <= $lim_min) { $x = 3; }
		   if (!$x) { $x = ($y - $q) / $m; }
		   if ($ace[4] == 'S') { $aindice[4] = round($x,2); $query_graph .= '&v4='.$aindice[4]; }   
		   
	       if ($row_rel['REL_FAM_ORIGINE'] == 'B') { $fam_orig = $fam_orig + 1; } 		
	       if ($row_rel['REL_FAM_ORIGINE'] == 'D') { $fam_orig = $fam_orig + 2; } 		
	       if ($row_rel['REL_FAM_ORIGINE'] == 'E') { $fam_orig = $fam_orig + 3; } 		
		   $fam_orig = $fam_orig + $row_rel['AIUTO'] - 1;
		   $fam_orig = $fam_orig + $row_rel['SUPPORTO'] - 1;
		   if ($row_rel['REL_FAM_ORIGINE']) { $achiave[5] .= 'Relazioni famiglia origine : '.$aopz_rel[$row_rel['REL_FAM_ORIGINE']].'<br>'; }
		   else { $achiave[5] .= 'Relazioni famiglia origine : dato mancante<br>'; $ace[5] = 'N'; }
		   if ($row_rel['AIUTO']) { $achiave[5] .= 'Aiuto : '.$asino_multi[$row_rel['AIUTO']].'<br>'; }
		   else { $achiave[5] .= 'Aiuto : dato mancante<br>'; $ace[5] = 'N'; }
		   if ($row_rel['SUPPORTO']) { $achiave[5] .= 'Supporto : '.$asino_multi[$row_rel['SUPPORTO']].'<br>'; }
		   else { $achiave[5] .= 'Supporto : dato mancante<br>'; $ace[5] = 'N'; }

		   $lim_max = 9; $lim_min = 0; $x = ''; $y = $fam_orig; $m = ($lim_min - $lim_max) / 3; $q = $lim_max;
		   if ($y >= $lim_max) { $x = 0; }
		   if ($y <= $lim_min) { $x = 3; }
		   if (!$x) { $x = ($y - $q) / $m; }
		   if ($ace[5] == 'S') { $aindice[5] = round($x,2); $query_graph .= '&v5='.$aindice[5]; }
		  } else { $achiave[4] = 'Dati mancanti'; $achiave[5] = 'Dati mancanti'; }	

		// casa e reddito ///////////////////////////////////////////////////////
		$disagio = 'N'; $ace[6] = 'S';
		$sql_contatti = 'SELECT SFD FROM ca3_scheda_contatti WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
		$dati_contatti = mysqli_query($conn, $sql_contatti);
		if (mysqli_num_rows($dati_contatti) > 0)
		   {
			$row_contatti = mysqli_fetch_row($dati_contatti); 
			if ($row_contatti[0] == 'S') 
			   { $sfd = 'S'; $disagio = 'S'; $achiave[6] .= 'Grave esclusione abitativa'; $aindice[6] = 3; }
		   }	
		$sql_casa = 'SELECT ALLOGGIO, TIPOALL FROM ca3_scheda_casa WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
		$dati_casa = mysqli_query($conn, $sql_casa);
		if (mysqli_num_rows($dati_casa) > 0)
		   {
			$row_casa = mysqli_fetch_assoc($dati_casa); $alloggio = $row_casa['ALLOGGIO'];
			if ($row_casa['ALLOGGIO'] == 'G' OR $row_casa['TIPOALL'])
			   { 
				$aindice[6] = 3; $disagio = 'S';
				foreach ($atipoall as $key => $val) { if (strstr($row_casa['TIPOALL'],$key)) { $achiave[6] .= ' - '.$val; } }
			   }
		   } 
		if ($disagio == 'N')	
		   {
			// bilancio familiare per casa
			$aspese = array(); $ce_reddito = 'N'; 
			$sql_bil = 'SELECT TIPO_REDDITO, TIPO_SPESA, EURO FROM ca3_bilancio_familiare WHERE ANNO like "'.date('Y').'" AND IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
			$dati_bil = mysqli_query($conn, $sql_bil);
			while ($row_bil = mysqli_fetch_row($dati_bil)) 
			 { 
			  if ($row_bil[0]) { $reddito_familiare = $reddito_familiare + $row_bil[2]; $ce_reddito = 'S'; } 
			  if (strstr('ABC',$row_bil[1])) { $aspese[$row_bil[1]] = $aspese[$row_bil[1]] + $row_bil[2]; } 
			 }
			if ($ce_reddito == 'N') 
			   { $ace[6] = 'N'; $achiave[6] .= 'Reddito familiare mancante<br>'; }
			else
			   { $achiave[6] .= 'Reddito/entrate familiari &euro; '.$reddito_familiare.'<br>'; }			
			if (!isset($aspese['A']) OR !isset($aspese['B']) OR !isset($aspese['C'])) 
			   { $ace[6] = 'N'; $achiave[6] .= 'Dettaglio/i di spese abitazione mancanti<br>'; }
			else
			   {
				$achiave[6] .= 'Affitto/Mutuo &euro; '.$aspese['A'].'<br>';
				$achiave[6] .= 'Spese condominio &euro; '.$aspese['B'].'<br>';
				$achiave[6] .= 'Utenze &euro; '.$aspese['C'].'<br>';
			   }	
			// casa	   
			$sql_casa = 'SELECT * FROM ca3_scheda_casa WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
			$dati_casa = mysqli_query($conn, $sql_casa);
			if (mysqli_num_rows($dati_casa) > 0)
			   {
				$row_casa = mysqli_fetch_assoc($dati_casa); 
				$achiave[6] .= $aalloggio[$row_casa['ALLOGGIO']].'<br>';
			   } else { $achiave[6] .= 'Situazione abitativa mancante'; $ace[6] = 'N'; }	
           }			   
		
		if ($ace[6] == 'S')	
		   {
			$num = $aspese['A'] + $aspese['B'] + $aspese['C'];
			$den = $reddito_familiare;
			if ($den > 0 AND $aindice[6] < 3) 
			   { 
				$rapporto = $num / $den * 100;
				if ($rapporto >= 50) { $aindice[6] = 3; $achiave[6] .= 'Rapporto spese/reddito > 50%'; }
				if ($rapporto >= 30 AND $rapporto < 50) { $aindice[6] = 2; $achiave[6] .= 'Rapporto spese/reddito 30% - 50%'; }
				if ($rapporto >= 15 AND $rapporto < 30) { $aindice[6] = 1; $achiave[6] .= 'Rapporto spese/reddito 15% - 30%'; }
				if ($rapporto < 15) { $aindice[6] = 0; $achiave[6] .= 'Rapporto spese/reddito < 15%'; }
				if (strstr('HJKMN',$alloggio) AND $aindice[6] <= 2.5) { $aindice[6] = $aindice[6] + 0.5; } 
				if ($alloggio == 'C' AND $aindice[6] >= 0.5) { $aindice[6] = $aindice[6] - 0.5; } 
			   } else { $aindice[6] = 3; }	
			$query_graph .= '&v6='.$aindice[6]; 
			} else { $aindice[6] = ''; }   
			

		// salute ////////////////////////////////////////////////////////////////
		$ace[7] = 'S'; $indice = 0;
		//$sql_salute = 'SELECT STATO_INV, PERC_INV, TPROB FROM ca3_scheda_salute WHERE IDANAG = '.$idanag.' AND IDCENTRO = '.$idcentro.' AND (IDFAM = 0 OR IDFAM IS NULL) ORDER BY DATAAGG DESC'; // TITOLARE
		$sql_salute = 'SELECT t2.* FROM ca3_scheda_salute as t2 LEFT JOIN ca3_scheda_salute as t3 ON (t2.IDANAG=t3.IDANAG AND t2.IDCENTRO=t3.IDCENTRO AND t2.IDSALUTE < t3.IDSALUTE) WHERE t3.IDSALUTE IS NULL AND t2.IDCENTRO = '.$idcentro.' AND t2.IDNUCLEO = '.$idnucleo; 
		$dati_salute = mysqli_query($conn, $sql_salute);
		if (mysqli_num_rows($dati_salute) > 0)
		   {
			$row_salute = mysqli_fetch_row($dati_salute);
			if ($row_salute[0] == 'S')
			   {
				  // titolare o familiare
				  $sql_fam = 'SELECT TIPOFAM FROM ca3_nucleo WHERE IDNUCLEO = '.$idnucleo.' AND IDANAG = '.$row_skill['IDANAG'];
				  $dati_fam = mysqli_query($conn, $sql_fam);
				  $row_fam = mysqli_fetch_row($dati_fam);
				  if ($row_fam[0] == 'T') { $titfam = 'Titolare/Persona sola'; } else { $titfam = 'Familiare'; }
				  //
			    $achiave[7] .= '<b>#1</b> '.$titfam.' con disabilit&agrave; documentata<br>';
				$perc_inv = 0;
				if ($row_salute[1] >= 33)
				   { $indice = ($row_salute[1] - 33) / 22.33; $perc_inv = $row_salute[1]; }
				$achiave[7] .= 'Invalidit&agrave; '.$perc_inv.'%<br>';
			   }	   
			if ($row_salute[2])
			   {
				$indice = strlen($row_salute[2]);
				foreach ($atprob as $key => $val) 
				 { if (strstr($row_salute[2],$key)) { $achiave[7] .= $val.'<br>'; } }
			   }	   
			
		   }	

		// interventi salute ///////////////////////////////////////////////////////////////////////
		$sql_int = 'SELECT IDRIC FROM ca3_interventi_'.date('Y').' WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' AND SIGLA like "SAN%" AND DECISIONE like "A"';   
		$dati_int = mysqli_query($conn, $sql_int);
		if (mysqli_num_rows($dati_int) > 0) { $indice = $indice + 0.5; $achiave[7] .= 'Interventi salute nell&rsquo;anno'; }
		if ($indice > 3) { $indice = 3; }
		$aindice[7] = round($indice,2); $query_graph .= '&v7='.$aindice[7]; 
		
		// documenti	//////////////////////////////////////////////////////////////
		$indice1 = 0; $indice2 = 0; $ace[8] = 'S'; 
		if ($sfd == 'S') 
		   {
			$indice1 = 2; 
			$achiave[8] .= 'Grave esclusione abitativa<br>';
		   }
		$sql_stranieri = 'SELECT t1.EX_CTTD FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.IDNUCLEO = '.$idnucleo.' AND t2.IDCENTRO = '.$idcentro.' AND t2.TIPOFAM like "T"';  // TITOLARE
		$dati_stranieri = mysqli_query($conn, $sql_stranieri);
		if (mysqli_num_rows($dati_stranieri) > 0)
		   { 
		    $row_stranieri = mysqli_fetch_row($dati_stranieri);
		    $ex_tipo = $row_stranieri[0];
			if (strstr('H',$ex_tipo)) { $indice2 = 2.5; }  
			if ($ex_tipo == 'BB') { $indice2 = 1; }  
			if ($ex_tipo == 'AA') { $indice2 = 0.5; }  
			$achiave[8] .= 'Documento per stranieri : '.$aex_cttd[$ex_tipo].'<br>';   
		   }	   
		$indice = $indice1 + $indice2;

		// problemi burocratici //////////////////////////////////////////////////////
	    $sql_probl = 'SELECT DETT_EL_PROBL FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
	    $dati_probl = mysqli_query($conn, $sql_probl);
	    $row_probl = mysqli_fetch_row($dati_probl);
	    if (strstr($row_probl[0],'IMM03') OR strstr($row_probl[0],'IMM12')) 
		   { $indice = $indice + 0.5; $achiave[8] .= 'Segnalati problemi burocratici<br>'; }
		// interventi orientamento
		$sql_int = 'SELECT IDRIC FROM ca3_interventi_'.date('Y').' WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' AND SIGLA like "ORI%"';   
		$dati_int = mysqli_query($conn, $sql_int);
		if (mysqli_num_rows($dati_int) > 0) { $indice = $indice + 0.5; $achiave[8] .= 'Interventi orientamento<br>'; }

		if ($indice > 3) { $indice = 3; }
		/*
		if ($indice > 0 AND (strstr($welfare,'R') OR strstr($welfare,'P'))) 
		   { $indice = $indice - 0.5; $achiave[8] .= 'Possiede requisiti azioni di welfare'; }
	    */
		$aindice[8] = round($indice,2); $query_graph .= '&v8='.$aindice[8]; 
		
		$mappa = 'S';
		foreach ($ace as $val) { if ($val == 'N') { $mappa = 'N'; } }

		$output .= '<form method="post" action="?azione=salva_mappa">';
		$output .= '<table border="0" width="98%" cellpadding="10" align="center" rules="rows" style="margin-top: 20px; border: solid;">';
		$output .= '<tr style="background-color: yellow;">';
		$output .= '<td colspan="3">';
		$output .= '<b>MAPPA ATTUALE</b>';
		$output .= '<span style="float: right; font-size: 0.8em;">';
		$output .= '<a href="nstrb/come_funziona_calcolo.pdf" target="_blank" style="text-decoration: underline;">Come funziona il calcolo</a>';
		$output .= '<br>';
		$output .= '<a href="nstrb/simulazione_calcolo_indicatori.xlsx" target="_blank" style="text-decoration: underline;">Simulazione del calcolo</a>';
		$output .= '</span>';
		$output .= '</td></tr>';
		$output .= '<tr style="background-color: #ddd;">';
		$output .= '<td style="width: 25%; font-weight: bold;">ASSE</td>';
		$output .= '<td style="width: 55%; font-weight: bold;">DATI UTILIZZATI PER IL CALCOLO</td>';
		$output .= '<td style="width: 20%;  font-weight: bold; text-align: center;">INDICE CALCOLATO</td>';
		$output .= '</tr>';
		foreach ($aassi as $key => $val)
		 {
			$output .= '<tr style="background-color: #fff;">';
			$output .= '<td valign="top" style="font-weight: bold;">'.$val.'</td>';
			$output .= '<td valign="top">'.$achiave[$key].'</td>';
			$output .= '<td valign="top" style="font-weight: bold; color: red; text-align: center;">'.$aindice[$key].'</td>';
			$output .= '</tr>';
			$output .= '<input type="hidden" name="indice'.$key.'" value="'.$aindice[$key].'">';
		 }
		$output .= '<tr style="background-color: #fff;">';
		$output .= '<td colspan="3" valign="top" style="text-align: center;">';
		
		if ($mappa == 'S')
		   { 
			$output .= '<div style="text-align: right; padding: 10px 0 10px 0;">';
			$output .= '<input type="submit" value="Salva la mappa">';
			$output .= '<span style="margin-left: 20px; border: solid thin; padding: 3px 20px 3px 20px; background-color: #660000;"><a href="pdf_grafico_att.php?'.$query_graph.'&idnucleo='.$idnucleo.'&idcentro='.$idcentro.'" style="color: #ffffff; font-size: 11px; font-weight: bold;" target="_blank">Stampa la mappa</a></span>';
			$output .= '</div>';
		    $output .= '<img src="jp_mappa_inclusione.php?'.$query_graph.'" border="0">'; 
		   }
		else    
		   { 
			$output .= '<div style="text-align: center; font-size: 2em;">';
		    $output .= 'La mappa &egrave; tracciabile soltanto con i dati completi'; 
			$output .= '</div>';
		   }
		
		$output .= '</td>';
		$output .= '</tr>';
		$output .= '</table>';   
		$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
		$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
		$output .= '</form>';   
   }	

if ($azione == 'salva_mappa')
   { 
	$indice1 = $_POST['indice1'];
	$indice2 = $_POST['indice2'];
	$indice3 = $_POST['indice3'];
	$indice4 = $_POST['indice4'];
	$indice5 = $_POST['indice5'];
	$indice6 = $_POST['indice6'];
	$indice7 = $_POST['indice7'];
	$indice8 = $_POST['indice8'];
	
	$isql = 'INSERT INTO ca3_mappe(IDNUCLEO, IDCENTRO, DATA, INDICE1, INDICE2, INDICE3, INDICE4, INDICE5, INDICE6, INDICE7, INDICE8) VALUES('.$idnucleo.', '.$idcentro.', "'.date('Ymd').'", '.$indice1.', '.$indice2.', '.$indice3.', '.$indice4.', '.$indice5.', '.$indice6.', '.$indice7.', '.$indice8.')';
	mysqli_query($conn, $isql);
	
	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$idcentro);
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
			$nshow = 5;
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