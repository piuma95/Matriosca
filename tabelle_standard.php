<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/functions.inc.php"); 

$intpagina = 'Tabelle standard';
$specpagina = '';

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

$amesedesc = array();
foreach ($amese as $key => $val) { $amesedesc[$key] = $val; }
krsort($amesedesc);

$azione = 'richiesta';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
$iddiocesi = $_SESSION['iddiocesiop'];
if (isset($_GET['iddiocesi'])) { $iddiocesi = filter_input (INPUT_GET, 'iddiocesi', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['iddiocesi'])) { $iddiocesi = filter_input (INPUT_POST, 'iddiocesi', FILTER_SANITIZE_NUMBER_INT); }
$idcentro = $_SESSION['idcentroop'];;
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
$anno = date('Y');
if (isset($_GET['anno'])) { $anno = filter_input (INPUT_GET, 'anno', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['anno'])) { $anno = filter_input (INPUT_POST, 'anno', FILTER_SANITIZE_NUMBER_INT); }

if ($azione == 'richiesta')
   {
	$output = '';
	$output .= '<form method="post" action="?azione=estrazione" name="info">';
	$output .= '<table cellpadding="8" style="border: solid; width: 80%;">';

	$output .= '<tr style="border-bottom: solid 1px;"><td bgcolor="#DDDDDD" width="20%">'; 
	$output .= '<b>Diocesi : </b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF" width="80%" colspan="2">'; 
	if ($iddiocesi == 0)
	   {
	    $output .= '<select name="iddiocesi">';
		$sql = 'SELECT a1.IDDIOCESI, a1.NOME FROM ca2_diocesi as a1 INNER JOIN ca2_centri as a2 ON a1.IDDIOCESI=a2.IDDIOCESI GROUP BY a1.IDDIOCESI';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati))
		 {
		  $str = '';
		  if ($iddiocesi == $row[0]) { $str = 'selected'; }
		  $output .= '<option value="'.$row[0].'" '.$str.'>'.$row[1].'</option>';
		 }
		$output .= '</select>';
	   }
	else   
	   {
	    $output .= trova_diocesi($iddiocesi);
		$output .= '<input type="hidden" name="iddiocesi" value="'.$iddiocesi.'">';
	   }
	$output .= '</td></tr>'; 
	if ($iddiocesi > 0)
	   {
		$output .= '<tr style="border-bottom: solid 1px;"><td bgcolor="#DDDDDD">'; 
		$output .= '<b>Centro di ascolto : </b>';
		$output .= '</td>'; 
		$output .= '<td bgcolor="#FFFFFF" colspan="3">'; 
		if ($idcentro == 0 OR $idcentro > 0 AND $_SESSION['livop'] == 2)
		   {
			$output .= '<select name="idcentro">';
			$output .= '<option value="0">Tutti i Centri di Ascolto della Diocesi</option>';
			if ($iddiocesi == 1)
			   { 
			    $str_999 = ''; if ($idcentro == 999) { $str_999 = 'selected'; }
		        $output .= '<option value="999" '.$str_999.'>Centri di Ascolto della citt&agrave; di Torino</option>'; 
			   }	
			$sql = 'SELECT IDCENTRO, NOME, CITTA FROM ca2_centri WHERE IDDIOCESI = '.$iddiocesi.' ORDER BY CITTA, NOME';
			$dati = mysqli_query($conn,$sql);
			while ($row = mysqli_fetch_row($dati))
			 {
			  $str = ''; if ($idcentro == $row[0]) { $str = 'selected'; }
			  $output .= '<option value="'.$row[0].'" '.$str.'>'.$row[2].' '.$row[1].'</option>';
			 }
			$output .= '</select>';
		   }
		else   
		   {
			$output .= trova_centro($idcentro);
			$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
		   }
		$output .= '</td></tr>'; 
	   }	

	$output .= '<tr style="border-bottom: solid 1px;">';
	$output .= '<td bgcolor="#DDDDDD"><b>Anno :</b></td>';
	$output .= '<td bgcolor="#ffffff" colspan="2">';
	for ($a=date('Y');$a>=2025;$a--)
	    { 
		 $str = ''; if ($anno == $a) { $str = 'checked'; }
		 $output .= '<input type="radio" name="anno" value="'.$a.'" '.$str.'> '.$a.'&nbsp;&nbsp;&nbsp;'; 
		}
	// seleziona data
	$output .= '</td>';
	$output .= '</tr>';                      
	$output .= '<tr style="border-bottom: solid 1px;">';
	$output .= '<td width="20%" bgcolor="#DDDDDD" rowspan="6" valign="top"><b>Selezione :</b></td>';
	$output .= '</tr>';        
	$output .= '<tr style="border-bottom: solid 1px;">';
	$output .= '<td width="50%" bgcolor="#ffffff">Nuclei familiari incontrati - Dati anagrafici</td>';
	$output .= '<td width="30%" bgcolor="#ffffff" align="center">';
	$output .= '<input type="submit" name="t3t" value="ESTRAI TABELLA" style="font-size: 10px;">';
	$output .= '</td>';
	$output .= '</tr>';                      
	$output .= '<tr style="border-bottom: solid 1px;">';
	$output .= '<td bgcolor="#ffffff">Nuclei familiari incontrati - Condizione alloggiativa</td>';
	$output .= '<td bgcolor="#ffffff" align="center">';
	$output .= '<input type="submit" name="t4t" value="ESTRAI TABELLA" style="font-size: 10px;">';
	$output .= '</td>';
	$output .= '</tr>';                      
	$output .= '<tr style="border-bottom: solid 1px;">';
	$output .= '<td bgcolor="#ffffff">Nuclei familiari incontrati - Lavoro e situazione economica</td>';
	$output .= '<td bgcolor="#ffffff" align="center">';
	$output .= '<input type="submit" name="t2t" value="ESTRAI TABELLA" style="font-size: 10px;">';
	$output .= '</td>';
	$output .= '</tr>';                 
	$output .= '<tr style="border-bottom: solid 1px;">';
	$output .= '<td bgcolor="#ffffff">Nuclei familiari incontrati - Problematiche valutate dal CdA</td>';
	$output .= '<td bgcolor="#ffffff" align="center">';
	$output .= '<input type="submit" name="t6t" value="ESTRAI TABELLA" style="font-size: 10px;">';
	$output .= '</td>';
	$output .= '</tr>';                      
	$output .= '<tr style="border-bottom: solid 1px;">';
	$output .= '<td bgcolor="#ffffff">Richieste e interventi</td>';
	$output .= '<td bgcolor="#ffffff" align="center">';
	$output .= '<input type="submit" name="t5t" value="ESTRAI TABELLA" style="font-size: 10px;">';
	$output .= '</td>';
	$output .= '</tr>';                      

	$output .= '</table>';
	$output .= '</form>';
   }	

if ($azione == 'estrazione')   
   {
   // Tabella INCONTRI ANAGRAFICA 
    if (isset($_POST['t3t']))
	   { 
		// periodo
		$chiave = 'Persone/famiglie incontrate nel '.$anno;
		$astciv = array(); $atitolostudio = array(); $aparrprov = array();
		$ancf = array(); $aeta = array(); $astnasc = array(); $anmf = array();
		$nuclei = 0; $nuovi_n = 0; $componenti = 0; 
		$femmine = 0; $maschi = 0; $nosesso = 0;
	    // centri
		if ($idcentro > 0)
		   { 
	        if ($idcentro < 999)
			   { // centro singolo
			    $nomecentro = trova_centro($idcentro); 

		        // BASE INCONTRI ESCLUSO SOLO SERVIZIO 
				$sql = 'SELECT count(*), SUM(if(a2.IN_CARICO>="'.$anno.'0101" AND a2.IN_CARICO<="'.$anno.'1231",1,0)) FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca2_anag_dett as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) WHERE a1.IDCENTRO = '.$idcentro.' AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS"'; 
				$dati = mysqli_query($conn,$sql);
				$row = mysqli_fetch_row($dati);
				$nuclei = $row[0]; $nuovi_n = $row[1];
				
				// conteggi su base ANAGRAFICA
				$sql = 'SELECT t1.IDNUCLEO, t2.TIPOFAM, t3.SESSO, t3.DTNASC, t3.CCAT FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as t3 USING(IDANAG) WHERE t1.IDCENTRO = '.$idcentro.' AND CONCAT(t1.COLL,t1.DIARIO,t1.INTERV,t1.SERV) not like "NNNS" AND (t2.DATAFINE IS NULL OR t2.DATAFINE like "" OR t2.DATAFINE >= "'.$anno.'0101") ORDER BY t1.IDNUCLEO';
				$dati = mysqli_query($conn,$sql); 
				$componenti = mysqli_num_rows($dati);
				$idnucleo = 0; $nc = 0; $nm = 0;
				while ($row = mysqli_fetch_assoc($dati))
				 {
				  if ($idnucleo != $row['IDNUCLEO'])
				     {
					  if ($idnucleo > 0)
					     { 
					      if ($nc == 1) { $ancf['A']++; }
						  if ($nc == 2) { $ancf['B']++; }
						  if ($nc == 3) { $ancf['C']++; }
						  if ($nc > 3) { $ancf['D']++; }
						  if ($nm == 0) { $anmf['A']++; }
						  if ($nm == 1) { $anmf['B']++; }
						  if ($nm == 2) { $anmf['C']++; }
						  if ($nm > 2) { $anmf['D']++; }
						  $nc = 0; $nm = 0;
					     }
					  $idnucleo = $row['IDNUCLEO'];
					 }
				  $nc++; // somma componenti
			      $eta = 0; if ($row['DTNASC']) { $eta = $anno - intval(substr($row['DTNASC'],0,4)); }
                  if ($eta > 0 AND $eta < 18) { $nm++; } // trova numero minori
				  if ($row['TIPOFAM'] == 'T')
				     {
					  if ($row['SESSO'] == 'F') { $femmine++; } 
					  if ($row['SESSO'] == 'M') { $maschi++; } 
					  if ($eta > 0 AND $eta < 25) { $aeta['A']++; }
					  if ($eta >= 25 AND $eta <= 45) { $aeta['B']++; }
					  if ($eta >= 46 AND $eta <= 60) { $aeta['C']++; }
					  if ($eta >= 61 AND $eta <= 75) { $aeta['D']++; }
					  if ($eta > 75) { $aeta['E']++; }
					  if ($row['CCAT'])
					     {
					      if (substr($row['CCAT'],0,1) != 'Z')
						     { $astnasc['ITALIA']++; }
						  else
						     {
							  $sql3 = 'SELECT CLASSE FROM ca2_estero WHERE CCAT like "'.$row['CCAT'].'"';
							  $dati3 = mysqli_query($conn,$sql3); 
							  $row3 = mysqli_fetch_row($dati3);
							  $astnasc[$row3[0]]++;
							 }
						 }
					 }
				 }
				// ultimo conteggio rottura di codice
			    if ($nc == 1) { $ancf['A']++; }
			    if ($nc == 2) { $ancf['B']++; }
			    if ($nc == 3) { $ancf['C']++; }
			    if ($nc > 3) { $ancf['D']++; }
			    if ($nm == 0) { $anmf['A']++; }
			    if ($nm == 1) { $anmf['B']++; }
			    if ($nm == 2) { $anmf['C']++; }
			    if ($nm > 2) { $anmf['D']++; }
				//
				
				// CALCOLO ULTIMO STATO CIVILE TITOLARE SU BASE
				$sql2 = 'SELECT t1.STATO, count(*) FROM ca3_scheda_main as t1 LEFT JOIN ca3_scheda_main as t2 ON (t1.IDNUCLEO=t2.IDNUCLEO AND t1.IDCENTRO=t2.IDCENTRO AND t1.IDSCHEDA < t2.IDSCHEDA) INNER JOIN ca3_incontri_new_'.$anno.' as t3 ON (t3.IDNUCLEO=t1.IDNUCLEO AND t3.IDCENTRO=t1.IDCENTRO) WHERE CONCAT(t3.COLL,t3.DIARIO,t3.INTERV,t3.SERV) not like "NNNS" AND t1.IDCENTRO = '.$idcentro.' AND t2.IDSCHEDA IS NULL GROUP BY t1.STATO'; 
			    $dati2 = mysqli_query($conn,$sql2);
			    while ($row2 = mysqli_fetch_row($dati2)) { $astciv[$row2[0]] = $row2[1]; }
				
				// CALCOLO ULTIMO TITOLO DI STUDIO TITOLARE SU BASE
				$sql2 = 'SELECT t1.TITSTU, count(*) FROM ca3_incontri_new_'.$anno.' as t3 INNER JOIN ca3_nucleo as t0 USING(IDNUCLEO) INNER JOIN ca3_scheda_skill as t1 USING(IDANAG) LEFT JOIN ca3_scheda_skill as t2 ON (t1.IDANAG=t2.IDANAG AND t1.IDCENTRO=t2.IDCENTRO AND t1.IDSKILL < t2.IDSKILL) WHERE CONCAT(t3.COLL,t3.DIARIO,t3.INTERV,t3.SERV) not like "NNNS" AND t0.TIPOFAM like "T" AND t3.IDCENTRO = '.$idcentro.' AND t1.IDCENTRO = '.$idcentro.' AND t2.IDSKILL IS NULL GROUP BY t1.TITSTU';
			    $dati2 = mysqli_query($conn,$sql2); 
				while ($row2 = mysqli_fetch_row($dati2)) { $atitolostudio[$row2[0]] = $row2[1]; }
				
				// CALCOLO PARROCCHIA PROVENIENZA
				$sql2 = 'SELECT t1.CODICE_P, t4.NOME, count(*) as num FROM ca3_incontri_new_'.$anno.' as t3 INNER JOIN ca3_scheda_contatti as t1 USING(IDNUCLEO) LEFT JOIN ca3_scheda_contatti as t2 ON (t1.IDNUCLEO=t2.IDNUCLEO AND t1.IDCENTRO=t2.IDCENTRO AND t1.IDSCHEDA_CONTATTI < t2.IDSCHEDA_CONTATTI) INNER JOIN ca2_anag_rete as t4 ON t4.CODICE=t1.CODICE_P WHERE t1.CODICE_P IS NOT NULL AND t1.CODICE_P > 0 AND CONCAT(t3.COLL,t3.DIARIO,t3.INTERV,t3.SERV) not like "NNNS" AND t3.IDCENTRO = '.$idcentro.' AND t1.IDCENTRO = '.$idcentro.' AND t2.IDSCHEDA_CONTATTI IS NULL GROUP BY t1.CODICE_P ORDER BY num DESC';
			    $dati2 = mysqli_query($conn,$sql2); 
				while ($row2 = mysqli_fetch_row($dati2)) { $aparrprov[$row2[1]] = $row2[2]; }
			   }	
		    else
			   { // centri città di Torino
				$nomecentro = 'Centri di Torino';
				// BASE INCONTRI ESCLUSO SOLO SERVIZIO 
				$sql = 'SELECT count(distinct(a1.IDNUCLEO)), SUM(if(a2.IN_CARICO>="'.$anno.'0101" AND a2.IN_CARICO<="'.$anno.'1231",1,0)) FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca2_anag_dett as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE t5.IDDIOCESI = 1 AND t5.CITTA like "TORINO%" AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS"'; 
				$dati = mysqli_query($conn,$sql);
				$row = mysqli_fetch_row($dati);
				$nuclei = $row[0]; $nuovi_n = $row[1];
				
				// conteggi su base ANAGRAFICA
				$sql = 'SELECT distinct(t1.IDNUCLEO), t2.TIPOFAM, t3.SESSO, t3.DTNASC, t3.CCAT FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as t3 USING(IDANAG) INNER JOIN ca2_centri as t5 ON t1.IDCENTRO=t5.IDCENTRO WHERE t5.IDDIOCESI = 1 AND t5.CITTA like "TORINO%" AND CONCAT(t1.COLL,t1.DIARIO,t1.INTERV,t1.SERV) not like "NNNS" AND (t2.DATAFINE IS NULL OR t2.DATAFINE like "" OR t2.DATAFINE >= "'.$anno.'0101") ORDER BY t1.IDNUCLEO'; 
				$dati = mysqli_query($conn,$sql); 
				$componenti = mysqli_num_rows($dati);
				$idnucleo = 0; $nc = 0; $nm = 0;
				while ($row = mysqli_fetch_assoc($dati))
				 {
				  if ($idnucleo != $row['IDNUCLEO'])
					 {
					  if ($idnucleo > 0)
						 { 
						  if ($nc == 1) { $ancf['A']++; }
						  if ($nc == 2) { $ancf['B']++; }
						  if ($nc == 3) { $ancf['C']++; }
						  if ($nc > 3) { $ancf['D']++; }
						  if ($nm == 0) { $anmf['A']++; }
						  if ($nm == 1) { $anmf['B']++; }
						  if ($nm == 2) { $anmf['C']++; }
						  if ($nm > 2) { $anmf['D']++; }
						  $nc = 0; $nm = 0;
						 }
					  $idnucleo = $row['IDNUCLEO'];
					 }
				  $nc++; // somma componenti
			      $eta = 0; if ($row['DTNASC']) { $eta = $anno - intval(substr($row['DTNASC'],0,4)); }
                  if ($eta > 0 AND $eta < 18) { $nm++; } // trova numero minori
				  if ($row['TIPOFAM'] == 'T')
					 {
					  if ($row['SESSO'] == 'F') { $femmine++; } 
					  if ($row['SESSO'] == 'M') { $maschi++; } 
					  if ($eta > 0 AND $eta < 25) { $aeta['A']++; }
					  if ($eta >= 25 AND $eta <= 45) { $aeta['B']++; }
					  if ($eta >= 46 AND $eta <= 60) { $aeta['C']++; }
					  if ($eta >= 61 AND $eta <= 75) { $aeta['D']++; }
					  if ($eta > 75) { $aeta['E']++; }
					  if ($row['CCAT'])
						 {
						  if (substr($row['CCAT'],0,1) != 'Z')
							 { $astnasc['ITALIA']++; }
						  else
							 {
							  $sql3 = 'SELECT CLASSE FROM ca2_estero WHERE CCAT like "'.$row['CCAT'].'"';
							  $dati3 = mysqli_query($conn,$sql3); 
							  $row3 = mysqli_fetch_row($dati3);
							  $astnasc[$row3[0]]++;
							 }
						 }
					 }
				 }
				// ultimo conteggio rottura di codice
				if ($nc == 1) { $ancf['A']++; }
				if ($nc == 2) { $ancf['B']++; }
				if ($nc == 3) { $ancf['C']++; }
				if ($nc > 3) { $ancf['D']++; }
				if ($nm == 0) { $anmf['A']++; }
				if ($nm == 1) { $anmf['B']++; }
				if ($nm == 2) { $anmf['C']++; }
				if ($nm > 2) { $anmf['D']++; }
				//
				
				// CALCOLO ULTIMO STATO CIVILE TITOLARE SU BASE
				$sql2 = 'SELECT t1.STATO, count(*) FROM ca3_scheda_main as t1 LEFT JOIN ca3_scheda_main as t2 ON (t1.IDNUCLEO=t2.IDNUCLEO AND t1.IDCENTRO=t2.IDCENTRO AND t1.IDSCHEDA < t2.IDSCHEDA) INNER JOIN ca3_incontri_new_'.$anno.' as t3 ON (t3.IDNUCLEO=t1.IDNUCLEO AND t3.IDCENTRO=t1.IDCENTRO) INNER JOIN ca2_centri as t5 ON t3.IDCENTRO=t5.IDCENTRO WHERE CONCAT(t3.COLL,t3.DIARIO,t3.INTERV,t3.SERV) not like "NNNS" AND t5.IDDIOCESI = 1 AND t5.CITTA like "TORINO%" AND t2.IDSCHEDA IS NULL GROUP BY t1.STATO'; 
				$dati2 = mysqli_query($conn,$sql2);
				while ($row2 = mysqli_fetch_row($dati2)) { $astciv[$row2[0]] = $row2[1]; }
				
				// CALCOLO ULTIMO TITOLO DI STUDIO TITOLARE SU BASE
				$sql2 = 'SELECT t1.TITSTU, count(*) FROM ca3_incontri_new_'.$anno.' as t3 INNER JOIN ca3_nucleo as t0 USING(IDNUCLEO) INNER JOIN ca3_scheda_skill as t1 USING(IDANAG) LEFT JOIN ca3_scheda_skill as t2 ON (t1.IDANAG=t2.IDANAG AND t1.IDCENTRO=t2.IDCENTRO AND t1.IDSKILL < t2.IDSKILL) INNER JOIN ca2_centri as t5 ON t3.IDCENTRO=t5.IDCENTRO WHERE CONCAT(t3.COLL,t3.DIARIO,t3.INTERV,t3.SERV) not like "NNNS" AND t0.TIPOFAM like "T" AND t5.IDDIOCESI = 1 AND t5.CITTA like "TORINO%" AND t2.IDSKILL IS NULL GROUP BY t1.TITSTU';
				$dati2 = mysqli_query($conn,$sql2); 
				while ($row2 = mysqli_fetch_row($dati2)) { $atitolostudio[$row2[0]] = $row2[1]; }
				
				// CALCOLO PARROCCHIA PROVENIENZA
				$sql2 = 'SELECT t1.CODICE_P, t4.NOME, count(*) as num FROM ca3_incontri_new_'.$anno.' as t3 INNER JOIN ca3_scheda_contatti as t1 USING(IDNUCLEO) LEFT JOIN ca3_scheda_contatti as t2 ON (t1.IDNUCLEO=t2.IDNUCLEO AND t1.IDCENTRO=t2.IDCENTRO AND t1.IDSCHEDA_CONTATTI < t2.IDSCHEDA_CONTATTI) INNER JOIN ca2_anag_rete as t4 ON t4.CODICE=t1.CODICE_P INNER JOIN ca2_centri as t5 ON t3.IDCENTRO=t5.IDCENTRO WHERE t1.CODICE_P IS NOT NULL AND t1.CODICE_P > 0 AND CONCAT(t3.COLL,t3.DIARIO,t3.INTERV,t3.SERV) not like "NNNS" AND t5.IDDIOCESI = 1 AND t5.CITTA like "TORINO%" AND t2.IDSCHEDA_CONTATTI IS NULL GROUP BY t1.CODICE_P ORDER BY num DESC';
				$dati2 = mysqli_query($conn,$sql2); 
				while ($row2 = mysqli_fetch_row($dati2)) { $aparrprov[$row2[1]] = $row2[2]; }

			   }	
		   }
		else
		   { // Diocesi
	        $nomecentro = 'Tutti i Centri della Diocesi';
			// BASE INCONTRI ESCLUSO SOLO SERVIZIO 
			$sql = 'SELECT count(distinct(a1.IDNUCLEO)), SUM(if(a2.IN_CARICO>="'.$anno.'0101" AND a2.IN_CARICO<="'.$anno.'1231",1,0)) FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca2_anag_dett as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE t5.IDDIOCESI = '.$iddiocesi.' AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS"'; 
			$dati = mysqli_query($conn,$sql);
			$row = mysqli_fetch_row($dati);
			$nuclei = $row[0]; $nuovi_n = $row[1];
			
			// conteggi su base ANAGRAFICA
			//$sql = 'SELECT distinct(concat(t1.IDNUCLEO,t2.TIPOFAM)) as indice, t2.TIPOFAM, t3.SESSO, t3.DTNASC, t3.CCAT FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as t3 USING(IDANAG) INNER JOIN ca2_centri as t5 ON t1.IDCENTRO=t5.IDCENTRO WHERE t5.IDDIOCESI = '.$iddiocesi.' AND CONCAT(t1.COLL,t1.DIARIO,t1.INTERV,t1.SERV) not like "NNNS" AND (t2.DATAFINE IS NULL OR t2.DATAFINE like "" OR t2.DATAFINE >= "'.$anno.'0101") ORDER BY indice'; 
			$sql = 'SELECT DISTINCT(t1.IDNUCLEO), t2.TIPOFAM, t3.SESSO, t3.DTNASC, t3.CCAT FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as t3 USING(IDANAG) INNER JOIN ca2_centri as t5 ON t1.IDCENTRO=t5.IDCENTRO WHERE t5.IDDIOCESI = '.$iddiocesi.' AND CONCAT(t1.COLL,t1.DIARIO,t1.INTERV,t1.SERV) not like "NNNS" AND (t2.DATAFINE IS NULL OR t2.DATAFINE like "" OR t2.DATAFINE >= "'.$anno.'0101") ORDER BY t1.IDNUCLEO'; 
			$dati = mysqli_query($conn,$sql); 
			$componenti = mysqli_num_rows($dati);
			$idnucleo = 0; $nc = 0; $nm = 0;
			while ($row = mysqli_fetch_assoc($dati))
			 {
			  if ($idnucleo != $row['IDNUCLEO']) 
				 {
				  if ($idnucleo > 0)
					 { 
					  if ($nc == 1) { $ancf['A']++; }
					  if ($nc == 2) { $ancf['B']++; }
					  if ($nc == 3) { $ancf['C']++; }
					  if ($nc > 3) { $ancf['D']++; }
					  if ($nm == 0) { $anmf['A']++; }
					  if ($nm == 1) { $anmf['B']++; }
					  if ($nm == 2) { $anmf['C']++; }
					  if ($nm > 2) { $anmf['D']++; }
					  $nc = 0; $nm = 0;
					 }
				  $idnucleo = $row['IDNUCLEO'];
				 }
			  $nc++; // somma componenti
            
			  $eta = 0; if ($row['DTNASC']) { $eta = $anno - intval(substr($row['DTNASC'],0,4)); }
              if ($eta > 0 AND $eta < 18) { $nm++; } // trova numero minori
			  if ($row['TIPOFAM'] == 'T')
				 {
				  if ($row['SESSO'] == 'F') { $femmine++; } 
				  if ($row['SESSO'] == 'M') { $maschi++; } 
				  if ($eta > 0 AND $eta < 25) { $aeta['A']++; }
				  if ($eta >= 25 AND $eta <= 45) { $aeta['B']++; }
				  if ($eta >= 46 AND $eta <= 60) { $aeta['C']++; }
				  if ($eta >= 61 AND $eta <= 75) { $aeta['D']++; }
				  if ($eta > 75) { $aeta['E']++; }
              
				  if ($row['CCAT'])
					 {
					  if (substr($row['CCAT'],0,1) != 'Z')
						 { $astnasc['ITALIA']++; }
					  else
						 {
						  $sql3 = 'SELECT CLASSE FROM ca2_estero WHERE CCAT like "'.$row['CCAT'].'"';
						  $dati3 = mysqli_query($conn,$sql3); 
						  $row3 = mysqli_fetch_row($dati3);
						  $astnasc[$row3[0]]++;
						 }
					 }
                     
				 }
                 
			 }
			// ultimo conteggio rottura di codice
			if ($nc == 1) { $ancf['A']++; }
			if ($nc == 2) { $ancf['B']++; }
			if ($nc == 3) { $ancf['C']++; }
			if ($nc > 3) { $ancf['D']++; }
			if ($nm == 0) { $anmf['A']++; }
			if ($nm == 1) { $anmf['B']++; }
			if ($nm == 2) { $anmf['C']++; }
			if ($nm > 2) { $anmf['D']++; }
			//
			
			// CALCOLO ULTIMO STATO CIVILE TITOLARE SU BASE
			$sql2 = 'SELECT t1.STATO, count(*) FROM ca3_scheda_main as t1 LEFT JOIN ca3_scheda_main as t2 ON (t1.IDNUCLEO=t2.IDNUCLEO AND t1.IDCENTRO=t2.IDCENTRO AND t1.IDSCHEDA < t2.IDSCHEDA) INNER JOIN ca3_incontri_new_'.$anno.' as t3 ON (t3.IDNUCLEO=t1.IDNUCLEO AND t3.IDCENTRO=t1.IDCENTRO) INNER JOIN ca2_centri as t5 ON t3.IDCENTRO=t5.IDCENTRO WHERE CONCAT(t3.COLL,t3.DIARIO,t3.INTERV,t3.SERV) not like "NNNS" AND t5.IDDIOCESI = '.$iddiocesi.' AND t2.IDSCHEDA IS NULL GROUP BY t1.STATO'; 
			$dati2 = mysqli_query($conn,$sql2);
			while ($row2 = mysqli_fetch_row($dati2)) { $astciv[$row2[0]] = $row2[1]; }
			
			// CALCOLO ULTIMO TITOLO DI STUDIO TITOLARE SU BASE
			$sql2 = 'SELECT t1.TITSTU, count(*) FROM ca3_incontri_new_'.$anno.' as t3 INNER JOIN ca3_nucleo as t0 USING(IDNUCLEO) INNER JOIN ca3_scheda_skill as t1 USING(IDANAG) LEFT JOIN ca3_scheda_skill as t2 ON (t1.IDANAG=t2.IDANAG AND t1.IDCENTRO=t2.IDCENTRO AND t1.IDSKILL < t2.IDSKILL) INNER JOIN ca2_centri as t5 ON t3.IDCENTRO=t5.IDCENTRO WHERE CONCAT(t3.COLL,t3.DIARIO,t3.INTERV,t3.SERV) not like "NNNS" AND t0.TIPOFAM like "T" AND t5.IDDIOCESI = '.$iddiocesi.' AND t2.IDSKILL IS NULL GROUP BY t1.TITSTU';
			$dati2 = mysqli_query($conn,$sql2); 
			while ($row2 = mysqli_fetch_row($dati2)) { $atitolostudio[$row2[0]] = $row2[1]; }
			
			// CALCOLO PARROCCHIA PROVENIENZA
			$sql2 = 'SELECT t1.CODICE_P, t4.NOME, count(*) as num FROM ca3_incontri_new_'.$anno.' as t3 INNER JOIN ca3_scheda_contatti as t1 USING(IDNUCLEO) LEFT JOIN ca3_scheda_contatti as t2 ON (t1.IDNUCLEO=t2.IDNUCLEO AND t1.IDCENTRO=t2.IDCENTRO AND t1.IDSCHEDA_CONTATTI < t2.IDSCHEDA_CONTATTI) INNER JOIN ca2_anag_rete as t4 ON t4.CODICE=t1.CODICE_P INNER JOIN ca2_centri as t5 ON t3.IDCENTRO=t5.IDCENTRO WHERE t1.CODICE_P IS NOT NULL AND t1.CODICE_P > 0 AND CONCAT(t3.COLL,t3.DIARIO,t3.INTERV,t3.SERV) not like "NNNS" AND t5.IDDIOCESI = '.$iddiocesi.' AND t2.IDSCHEDA_CONTATTI IS NULL GROUP BY t1.CODICE_P ORDER BY num DESC';
			$dati2 = mysqli_query($conn,$sql2); 
			while ($row2 = mysqli_fetch_row($dati2)) { $aparrprov[$row2[1]] = $row2[2]; }
		   }	
		//print_r($ancf); exit;
	    $output .= '<html><body>';
		$output .= '<table border="1">';
		$output .= '<tr><td colspan="2">'.$chiave.'</td></tr>';
		$output .= '<tr><td colspan="2">Diocesi di '.trova_diocesi($iddiocesi).'</td></tr>';
		$output .= '<tr><td colspan="2" style="color: red; font-weight: bold;">(sono escluse le persone che hanno usufruito SOLO di servizi)</td></tr>';
		$output .= '<tr><td bgcolor="#dddddd" width="400" ></td>';
		$intest = $nomecentro;
		if ($chiave_extra) { $intest = $chiave_extra; }
		$output .= '<td width="150" align="center">'.$intest.'</td>'; 
		$output .= '</tr>';
		$output .= '<tr><td bgcolor="#dddddd">Totale nuclei familiari incontrati</td>';
		$output .= '<td align="center">'.$nuclei.'</td>'; 
		$output .= '</tr>';
		$output .= '<tr><td bgcolor="#dddddd">Totale componenti</td>';
		$output .= '<td align="center">'.$componenti.'</td>'; 
		$output .= '</tr>';
		$output .= '<tr><td bgcolor="#dddddd">Nuclei familiari incontrati per la prima volta</td>';
		$output .= '<td align="center">'.$nuovi_n.'</td>'; 
		$output .= '</tr>';
		$output .= '<tr><td bgcolor="#dddddd" colspan="2"><b>GENERE TITOLARE</b></td></tr>';
		$output .= '<tr><td bgcolor="#dddddd">Femmine</td>';
		$output .= '<td align="center">'.$femmine.'</td>'; 
		$output .= '</tr>';
		$output .= '<tr><td bgcolor="#dddddd">Maschi</td>';
		$output .= '<td align="center">'.$maschi.'</td>'; 
		$output .= '</tr>';
		$nosesso = $nuclei - $femmine - $maschi;
		$output .= '<tr><td bgcolor="#dddddd">Non indicato</td>';
		$output .= '<td align="center">'.$nosesso.'</td>'; 
		$output .= '</tr>';
		$output .= '<tr><td bgcolor="#dddddd" colspan="2"><b>FASCE DI ETA&rsquo; TITOLARE</b></td></tr>';
		$toteta = 0;
		foreach ($afasce as $key => $val)
		 {
		  $output .= '<tr><td bgcolor="#dddddd">'.$val.'</td>';
		  $output .= '<td align="center">'.$aeta[$key].'</td>'; $toteta = $toteta + $aeta[$key];
		  $output .= '</tr>';
		 }
		$ni = $nuclei - $toteta;
		$output .= '<tr><td bgcolor="#dddddd">Non calcolabile</td>';
		$output .= '<td align="center">'.$ni.'</td>'; 
		$output .= '</tr>';
		$output .= '<tr><td bgcolor="#dddddd" colspan="2"><b>LUOGO DI NASCITA TITOLARE</b></td></tr>';
		$ver_ni = 0; // verifica non indicati
		foreach ($acontinenti as $classe)
		 {
		  $output .= '<tr><td bgcolor="#dddddd">'.$classe.'</td>';
		  $output .= '<td align="center">'.$astnasc[$classe].'</td>'; $ver_ni = $ver_ni + $astnasc[$classe];
		  $output .= '</tr>';
		 }
		if ($ver_ni < $nuclei)
		   {
			$ni = $nuclei - $ver_ni;
		    $output .= '<tr><td bgcolor="#dddddd">Non indicato</td>';
		    $output .= '<td align="center">'.$ni.'</td>'; 
		    $output .= '</tr>';
		   }
	    $output .= '<tr><td bgcolor="#dddddd" colspan="2"><b>NUCLEO FAMILIARE</b></td></tr>';
		$acomponenti['A'] = 'Un componente';
		$acomponenti['B'] = '2 componenti';
		$acomponenti['C'] = '3 componenti';
		$acomponenti['D'] = 'più di 3 componenti';
		$aminori['A'] = 'Nessun minore';
		$aminori['B'] = '1 minore';
		$aminori['C'] = '2 minori';
		$aminori['D'] = 'più di 2 minori';
		foreach ($acomponenti as $key => $val)
		 {
		  $output .= '<tr><td bgcolor="#dddddd">'.$val.'</td>';
		  $output .= '<td align="center">'.$ancf[$key].'</td>'; 
		  $output .= '</tr>';
		 }
		foreach ($aminori as $key => $val)
		 {
		  $output .= '<tr><td bgcolor="#dddddd">'.$val.'</td>';
		  $output .= '<td align="center">'.$anmf[$key].'</td>'; 
		  $output .= '</tr>';
		 }
	    $output .= '<tr><td bgcolor="#dddddd" colspan="2"><b>STATO CIVILE TITOLARE</b></td></tr>';
		$ver_ni = 0; // verifica non indicati
		foreach ($astatociv as $key => $val)
		 {
		  $output .= '<tr><td bgcolor="#dddddd">'.$val.'</td>';
		  $output .= '<td align="center">'.$astciv[$key].'</td>'; $ver_ni = $ver_ni + $astciv[$key];
		  $output .= '</tr>';
		 }
		if ($ver_ni < $nuclei)
		   {
			$ni = $nuclei - $ver_ni;
		    $output .= '<tr><td bgcolor="#dddddd">Non indicato</td>';
		    $output .= '<td align="center">'.$ni.'</td>'; 
		    $output .= '</tr>';
		   }
		$output .= '<tr><td bgcolor="#dddddd" colspan="2"><b>TITOLO DI STUDIO TITOLARE</b></td></tr>';
		$ver_ni = 0; // verifica non indicati
		foreach ($atitstu as $key => $val)
		 {
		  $output .= '<tr><td bgcolor="#dddddd">'.$val.'</td>';
		  $output .= '<td align="center">'.$atitolostudio[$key].'</td>'; $ver_ni = $ver_ni + $atitolostudio[$key];
		  $output .= '</tr>';
		 }
		if ($ver_ni < $nuclei)
		   {
			$ni = $nuclei - $ver_ni;
		    $output .= '<tr><td bgcolor="#dddddd">Non indicato</td>';
		    $output .= '<td align="center">'.$ni.'</td>'; 
		    $output .= '</tr>';
		   }
		$output .= '<tr><td bgcolor="#dddddd" colspan="2"><b>PARROCCHIA DI PROVENIENZA</b></td></tr>';
		$ver_ni = 0; // verifica non indicati
		foreach ($aparrprov as $key => $val)
		 {
		  $output .= '<tr><td bgcolor="#dddddd">'.$key.'</td>';
		  $output .= '<td align="center">'.$val.'</td>'; $ver_ni = $ver_ni + $val;
		  $output .= '</tr>';
		 }
		if ($ver_ni < $nuclei)
		   {
			$ni = $nuclei - $ver_ni;
		    $output .= '<tr><td bgcolor="#dddddd">Non indicato</td>';
		    $output .= '<td align="center">'.$ni.'</td>'; 
		    $output .= '</tr>';
		   }
		$output .= '</table>';
		$output .= '</body></html>';

		$nomefile = 'incontri_anagrafe_'.date('Ymd').'.xls'; 
		header('Content-Type: application/ms-excel');
		header('Content-Disposition:  attachment; filename='.$nomefile);

		echo $output;
		exit();
	   }

   // Tabella INCONTRI CASA 
    if (isset($_POST['t4t']))
	   {
		// periodo
		$chiave = 'Persone/famiglie incontrate nel '.$anno;
		$nuclei = 0; $nuovi_n = 0; $astcasa = array();
	    // centri
		if ($idcentro > 0)
		   { 
	        if ($idcentro < 999)
			   { // centro singolo
			    $nomecentro = trova_centro($idcentro); 
				
		        // BASE INCONTRI ESCLUSO SOLO SERVIZIO 
				$sql = 'SELECT count(*), SUM(if(a2.IN_CARICO>="'.$anno.'0101" AND a2.IN_CARICO<="'.$anno.'1231",1,0)) FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca2_anag_dett as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) WHERE a1.IDCENTRO = '.$idcentro.' AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS"'; 
				$dati = mysqli_query($conn,$sql);
				$row = mysqli_fetch_row($dati);
				$nuclei = $row[0]; $nuovi_n = $row[1];
				
				// conteggi situazione alloggiativa
				$sql2 = 'SELECT a1.ALLOGGIO, count(DISTINCT(a1.IDNUCLEO)) FROM ca3_incontri_new_'.$anno.' as a2 INNER JOIN ca3_scheda_casa as a1 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) LEFT JOIN ca3_scheda_casa as a3 ON (a3.IDNUCLEO=a2.IDNUCLEO AND a3.IDCENTRO=a2.IDCENTRO AND a1.IDSCHEDA_CASA < a3.IDSCHEDA_CASA) WHERE a3.IDSCHEDA_CASA IS NULL AND a2.IDCENTRO = '.$idcentro.' AND CONCAT(a2.COLL,a2.DIARIO,a2.INTERV,a2.SERV) not like "NNNS" GROUP BY a1.ALLOGGIO';
			    $dati2 = mysqli_query($conn,$sql2);
			    while ($row2 = mysqli_fetch_row($dati2)) { $astcasa[$row2[0]] = $row2[1]; }
				
				// conteggio senza dimora
				$nsfd = 0;
				$sql2 = 'SELECT count(*) FROM ca3_incontri_new_'.$anno.' as a2 INNER JOIN ca3_scheda_contatti as a1 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) LEFT JOIN ca3_scheda_contatti as a3 ON (a3.IDNUCLEO=a2.IDNUCLEO AND a3.IDCENTRO=a2.IDCENTRO AND a1.IDSCHEDA_CONTATTI < a3.IDSCHEDA_CONTATTI) WHERE a3.IDSCHEDA_CONTATTI IS NULL AND a2.IDCENTRO = '.$idcentro.' AND CONCAT(a2.COLL,a2.DIARIO,a2.INTERV,a2.SERV) not like "NNNS" AND a1.SFD like "S"';
				$dati2 = mysqli_query($conn,$sql2);
				$row2 = mysqli_fetch_row($dati2); 
				$nsfd = $row2[0];
			   }	
		    else
			   { // centri città di Torino
				$nomecentro = 'Centri della città di Torino';
				$sql = 'SELECT count(distinct(a1.IDNUCLEO)), SUM(if(a2.IN_CARICO>="'.$anno.'0101" AND a2.IN_CARICO<="'.$anno.'1231",1,0)) FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca2_anag_dett as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE t5.IDDIOCESI = 1 AND t5.CITTA like "%TORINO%" AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS"'; 
				$dati = mysqli_query($conn,$sql);
				$row = mysqli_fetch_row($dati);
				$nuclei = $row[0]; $nuovi_n = $row[1];
								
				// conteggi situazione alloggiativa
				$sql2 = 'SELECT a1.ALLOGGIO, count(DISTINCT(a1.IDNUCLEO)) FROM ca3_incontri_new_'.$anno.' as a2 INNER JOIN ca3_scheda_casa as a1 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) LEFT JOIN ca3_scheda_casa as a3 ON (a3.IDNUCLEO=a2.IDNUCLEO AND a3.IDCENTRO=a2.IDCENTRO AND a1.IDSCHEDA_CASA < a3.IDSCHEDA_CASA) INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE a3.IDSCHEDA_CASA IS NULL AND t5.IDDIOCESI = 1 AND t5.CITTA like "%TORINO%" AND CONCAT(a2.COLL,a2.DIARIO,a2.INTERV,a2.SERV) not like "NNNS" GROUP BY a1.ALLOGGIO';
				$dati2 = mysqli_query($conn,$sql2);
				while ($row2 = mysqli_fetch_row($dati2)) { $astcasa[$row2[0]] = $row2[1]; }

				// conteggio senza dimora
				$nsfd = 0;
				$sql2 = 'SELECT count(*) FROM ca3_incontri_new_'.$anno.' as a2 INNER JOIN ca3_scheda_contatti as a1 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) LEFT JOIN ca3_scheda_contatti as a3 ON (a3.IDNUCLEO=a2.IDNUCLEO AND a3.IDCENTRO=a2.IDCENTRO AND a1.IDSCHEDA_CONTATTI < a3.IDSCHEDA_CONTATTI) INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE a3.IDSCHEDA_CONTATTI IS NULL AND t5.IDDIOCESI = 1 AND t5.CITTA like "%TORINO%" AND CONCAT(a2.COLL,a2.DIARIO,a2.INTERV,a2.SERV) not like "NNNS" AND a1.SFD like "S"';
				$dati2 = mysqli_query($conn,$sql2);
				$row2 = mysqli_fetch_row($dati2); 
				$nsfd = $row2[0];
				
			   }	
		   }
		else
		   { // Diocesi
			$nomecentro = 'Tutti i Centri della Diocesi';
			$sql = 'SELECT count(distinct(a1.IDNUCLEO)), SUM(if(a2.IN_CARICO>="'.$anno.'0101" AND a2.IN_CARICO<="'.$anno.'1231",1,0)) FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca2_anag_dett as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE t5.IDDIOCESI = '.$iddiocesi.'  AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS"'; 
			$dati = mysqli_query($conn,$sql);
			$row = mysqli_fetch_row($dati);
			$nuclei = $row[0]; $nuovi_n = $row[1];
							
			// conteggi situazione alloggiativa
			$sql2 = 'SELECT a1.ALLOGGIO, count(DISTINCT(a1.IDNUCLEO)) FROM ca3_incontri_new_'.$anno.' as a2 INNER JOIN ca3_scheda_casa as a1 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) LEFT JOIN ca3_scheda_casa as a3 ON (a3.IDNUCLEO=a2.IDNUCLEO AND a3.IDCENTRO=a2.IDCENTRO AND a1.IDSCHEDA_CASA < a3.IDSCHEDA_CASA) INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE a3.IDSCHEDA_CASA IS NULL AND t5.IDDIOCESI = '.$iddiocesi.' AND CONCAT(a2.COLL,a2.DIARIO,a2.INTERV,a2.SERV) not like "NNNS" GROUP BY a1.ALLOGGIO';
			$dati2 = mysqli_query($conn,$sql2);
			while ($row2 = mysqli_fetch_row($dati2)) { $astcasa[$row2[0]] = $row2[1]; }

			// conteggio senza dimora
			$nsfd = 0;
			$sql2 = 'SELECT count(*) FROM ca3_incontri_new_'.$anno.' as a2 INNER JOIN ca3_scheda_contatti as a1 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) LEFT JOIN ca3_scheda_contatti as a3 ON (a3.IDNUCLEO=a2.IDNUCLEO AND a3.IDCENTRO=a2.IDCENTRO AND a1.IDSCHEDA_CONTATTI < a3.IDSCHEDA_CONTATTI) INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE a3.IDSCHEDA_CONTATTI IS NULL AND t5.IDDIOCESI = '.$iddiocesi.' AND CONCAT(a2.COLL,a2.DIARIO,a2.INTERV,a2.SERV) not like "NNNS" AND a1.SFD like "S"';
			$dati2 = mysqli_query($conn,$sql2);
			$row2 = mysqli_fetch_row($dati2); 
			$nsfd = $row2[0];
           }			
	    $output .= '<html><body>';
		$output .= '<table border="1">';
		$output .= '<tr><td colspan="2">'.$chiave.'</td></tr>';
		$output .= '<tr><td colspan="2">Diocesi di '.trova_diocesi($iddiocesi).'</td></tr>';
		$output .= '<tr><td colspan="2" style="color: red; font-weight: bold;">(sono escluse le persone che hanno usufruito SOLO di servizi)</td></tr>';
		$output .= '<tr><td bgcolor="#dddddd" width="400" ></td>';
		$intest = $nomecentro;
		if ($chiave_extra) { $intest = $chiave_extra; }
		$output .= '<td width="150" align="center">'.$intest.'</td>'; 
		$output .= '</tr>';
		$output .= '<tr><td bgcolor="#dddddd">Totale nuclei familiari incontrati</td>';
		$output .= '<td align="center">'.$nuclei.'</td>'; 
		$output .= '</tr>';
		$output .= '<tr><td bgcolor="#dddddd">Nuclei familiari incontrati per la prima volta</td>';
		$output .= '<td align="center">'.$nuovi_n.'</td>'; 
		$output .= '</tr>';
	    $output .= '<tr><td bgcolor="#dddddd" colspan="2"><b>CONDIZIONE ALLOGGIATIVA</b></td></tr>';
		$tot = 0;
		$output .= '<tr><td bgcolor="#dddddd">SENZA DIMORA</td>';
		$output .= '<td align="center">'.$nsfd.'</td>'; $tot = $tot + $nsfd;
		$output .= '</tr>';
		foreach ($aalloggio as $key => $val)
		 {
		  $output .= '<tr><td bgcolor="#dddddd">'.$val.'</td>';
		  $output .= '<td align="center">'.$astcasa[$key].'</td>'; $tot = $tot + $astcasa[$key];
		  $output .= '</tr>';
		 }
		$stcasa_ni = $nuclei - $tot; if ($stcasa_ni < 0) { $stcasa_ni = ''; }
	    $output .= '<tr><td bgcolor="#dddddd">Non indicato</td>';
	    $output .= '<td align="center">'.$stcasa_ni.'</td>'; 
	    $output .= '</tr>';
		$output .= '</table>';
		$output .= '</body></html>';

		$nomefile = 'incontri_casa_'.date('Ymd').'.xls'; 
		header('Content-Type: application/ms-excel');
		header('Content-Disposition:  attachment; filename='.$nomefile);

		echo $output;
		exit();
	   }

   // Tabella INCONTRI REDDITO E LAVORO 
    if (isset($_POST['t2t']))
	   {
		// periodo
		$chiave = 'Persone/famiglie incontrate nel '.$anno;
		$maggiore_eta = $anno - 18;
		$nuclei = 0; $maggiorenni = 0; 
		$asit[] = array(); $atpr[] = array();

	    // centri
		if ($idcentro > 0)
		   { 
	        if ($idcentro < 999)
			   { // centro singolo
			    $nomecentro = trova_centro($idcentro); 
				
		        // BASE INCONTRI ESCLUSO SOLO SERVIZIO 
				$sql = 'SELECT count(*) FROM ca3_incontri_new_'.$anno.' as a1 WHERE a1.IDCENTRO = '.$idcentro.' AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS"'; 
				$dati = mysqli_query($conn,$sql);
				$row = mysqli_fetch_row($dati);
				$nuclei = $row[0]; 
				
				// CONTEGGIO MAGGIORENNI
				$sql = 'SELECT count(*) as maggiorenni FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca3_nucleo as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO) INNER JOIN ca3_anagrafe as a3 USING(IDANAG) WHERE a1.IDCENTRO = '.$idcentro.' AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS" AND a3.DTNASC <= "'.$maggiore_eta.'0101"'; 
				$dati = mysqli_query($conn,$sql);
				$row = mysqli_fetch_row($dati);
				$maggiorenni = $row[0];
				
				$sql2 = 'SELECT a1.SITLAV, count(a1.IDANAG) FROM ca3_incontri_new_'.$anno.' as a2 INNER JOIN ca3_nucleo as a0 ON (a0.IDNUCLEO=a2.IDNUCLEO) INNER JOIN ca3_scheda_lavoro as a1 ON (a1.IDANAG=a0.IDANAG) LEFT JOIN ca3_scheda_lavoro as a3 ON (a3.IDANAG=a0.IDANAG AND a1.IDLAVORO < a3.IDLAVORO) WHERE a3.IDLAVORO IS NULL AND a2.IDCENTRO = '.$idcentro.' AND a1.IDCENTRO = '.$idcentro.' AND CONCAT(a2.COLL,a2.DIARIO,a2.INTERV,a2.SERV) not like "NNNS" GROUP BY a1.SITLAV';
			    $dati2 = mysqli_query($conn,$sql2);
			    while ($row2 = mysqli_fetch_row($dati2)) { $asit[$row2[0]] = $row2[1]; }
				
				$sql2 = 'SELECT TIPO_REDDITO, count(*)  FROM ca3_bilancio_familiare WHERE IDCENTRO = '.$idcentro.' AND ANNO LIKE '.$anno.' AND TIPO_REDDITO IS NOT NULL AND TIPO_REDDITO not like "" GROUP BY TIPO_REDDITO';
			    $dati2 = mysqli_query($conn,$sql2);
			    while ($row2 = mysqli_fetch_row($dati2)) { $atpr[$row2[0]] = $row2[1]; }
			   }	
		    else
			   { // centri città di Torino
				$nomecentro = 'Centri della città di Torino';
				// BASE INCONTRI ESCLUSO SOLO SERVIZIO 
				$sql = 'SELECT count(DISTINCT(a1.IDNUCLEO)) as nuclei FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE t5.IDDIOCESI = 1 AND t5.CITTA like "%torino%" AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS"'; 
				$dati = mysqli_query($conn,$sql);
				$row = mysqli_fetch_row($dati);
				$nuclei = $row[0]; 
				
				// CONTEGGIO MAGGIORENNI
				$sql = 'SELECT count(*) as maggiorenni FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca3_nucleo as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO) INNER JOIN ca3_anagrafe as a3 USING(IDANAG) INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE t5.IDDIOCESI = 1 AND t5.CITTA like "%torino%" AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS" AND a3.DTNASC <= "'.$maggiore_eta.'0101"'; 
				$dati = mysqli_query($conn,$sql);
				$row = mysqli_fetch_row($dati);
				$maggiorenni = $row[0];
				
				$sql2 = 'SELECT a1.SITLAV, count(a1.IDANAG) FROM ca3_incontri_new_'.$anno.' as a2 INNER JOIN ca3_nucleo as a0 ON (a0.IDNUCLEO=a2.IDNUCLEO) INNER JOIN ca3_scheda_lavoro as a1 ON (a1.IDANAG=a0.IDANAG) LEFT JOIN ca3_scheda_lavoro as a3 ON (a3.IDANAG=a0.IDANAG AND a1.IDLAVORO < a3.IDLAVORO) INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE a3.IDLAVORO IS NULL AND t5.IDDIOCESI = 1 AND t5.CITTA like "%torino%" AND CONCAT(a2.COLL,a2.DIARIO,a2.INTERV,a2.SERV) not like "NNNS" GROUP BY a1.SITLAV';
				$dati2 = mysqli_query($conn,$sql2);
				while ($row2 = mysqli_fetch_row($dati2)) { $asit[$row2[0]] = $row2[1]; }
				
				$sql2 = 'SELECT a1.TIPO_REDDITO, count(*) FROM ca3_bilancio_familiare as a1 INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE t5.IDDIOCESI = 1 AND t5.CITTA like "%torino%" AND a1.ANNO LIKE '.$anno.' AND a1.TIPO_REDDITO IS NOT NULL AND a1.TIPO_REDDITO not like "" GROUP BY a1.TIPO_REDDITO';
				$dati2 = mysqli_query($conn,$sql2);
				while ($row2 = mysqli_fetch_row($dati2)) { $atpr[$row2[0]] = $row2[1]; }
			   }	
		   }
		else
		   { // Diocesi
			$nomecentro = 'Tutti i Centri della Diocesi';
			// BASE INCONTRI ESCLUSO SOLO SERVIZIO 
			$sql = 'SELECT count(DISTINCT(a1.IDNUCLEO)) as nuclei FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE t5.IDDIOCESI = '.$iddiocesi.' AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS"'; 
			$dati = mysqli_query($conn,$sql);
			$row = mysqli_fetch_row($dati);
			$nuclei = $row[0]; 
			
			// CONTEGGIO MAGGIORENNI
			$sql = 'SELECT count(*) as maggiorenni FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca3_nucleo as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO) INNER JOIN ca3_anagrafe as a3 USING(IDANAG) INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE t5.IDDIOCESI = '.$iddiocesi.' AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS" AND a3.DTNASC <= "'.$maggiore_eta.'0101"'; 
			$dati = mysqli_query($conn,$sql);
			$row = mysqli_fetch_row($dati);
			$maggiorenni = $row[0];

			$sql2 = 'SELECT a1.SITLAV, count(a1.IDANAG) FROM ca3_incontri_new_'.$anno.' as a2 INNER JOIN ca3_nucleo as a0 ON (a0.IDNUCLEO=a2.IDNUCLEO) INNER JOIN ca3_scheda_lavoro as a1 ON (a1.IDANAG=a0.IDANAG) LEFT JOIN ca3_scheda_lavoro as a3 ON (a3.IDANAG=a0.IDANAG AND a1.IDLAVORO < a3.IDLAVORO) INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE a3.IDLAVORO IS NULL AND t5.IDDIOCESI = '.$iddiocesi.' AND CONCAT(a2.COLL,a2.DIARIO,a2.INTERV,a2.SERV) not like "NNNS" GROUP BY a1.SITLAV';
			$dati2 = mysqli_query($conn,$sql2);
			while ($row2 = mysqli_fetch_row($dati2)) { $asit[$row2[0]] = $row2[1]; }
			
			$sql2 = 'SELECT a1.TIPO_REDDITO, count(*) FROM ca3_bilancio_familiare as a1 INNER JOIN ca2_centri as t5 ON a1.IDCENTRO=t5.IDCENTRO WHERE t5.IDDIOCESI = '.$iddiocesi.' AND a1.ANNO LIKE '.$anno.' AND a1.TIPO_REDDITO IS NOT NULL AND a1.TIPO_REDDITO not like "" GROUP BY a1.TIPO_REDDITO';
			$dati2 = mysqli_query($conn,$sql2);
			while ($row2 = mysqli_fetch_row($dati2)) { $atpr[$row2[0]] = $row2[1]; }
		   }	

	    $output .= '<html><body>';
		$output .= '<table border="1">';
		$output .= '<tr><td colspan="2">'.$chiave.'</td></tr>';
		$output .= '<tr><td colspan="2">Diocesi di '.trova_diocesi($iddiocesi).'</td></tr>';
		$output .= '<tr><td colspan="2" style="color: red; font-weight: bold;">(sono escluse le persone che hanno usufruito SOLO di servizi)</td></tr>';
		$output .= '<tr><td bgcolor="#dddddd" width="400" ></td>';
		$intest = $nomecentro;
		if ($chiave_extra) { $intest = $chiave_extra; }
		$output .= '<td width="150" align="center">'.$intest.'</td>'; 
		$output .= '</tr>';
		$output .= '<tr><td bgcolor="#dddddd">Nuclei familiari incontrati</td>';
		$output .= '<td align="center">'.$nuclei.'</td>'; 
		$output .= '</tr>';
		$output .= '<tr><td bgcolor="#dddddd">Totale componenti maggiorenni</td>';
		$output .= '<td align="center">'.$maggiorenni.'</td>'; 
		$output .= '</tr>';
	    $output .= '<tr><td bgcolor="#dddddd" colspan="2"><b>SITUAZIONE LAVORATIVA</b></td></tr>';
		$tot_a = 0; $tot_d = 0; $tot_sconusciuta = 0;
		foreach ($asitlav_desc as $key => $val)
		 {
		  if (substr($key,0,1) == 'A')
		     {
		      $output .= '<tr><td bgcolor="#dddddd">'.$val.'</td>';
		      $output .= '<td align="center">'.$asit[$key].'</td>'; $tot_a = $tot_a + $asit[$key];
		      $output .= '</tr>';
			 }
		 } 
		$output .= '<tr><td style="text-align: right;">Totale non occupati</td>';
		$output .= '<td align="center">'.$tot_a.'</td>'; 
		$output .= '</tr>';
		foreach ($asitlav_desc as $key => $val)
		 {
		  if (substr($key,0,1) == 'D')
		     {
		      $output .= '<tr><td bgcolor="#dddddd">'.$val.'</td>';
		      $output .= '<td align="center">'.$asit[$key].'</td>'; $tot_d = $tot_d + $asit[$key];
		      $output .= '</tr>';
			 }
		 } 
		$output .= '<tr><td style="text-align: right;">Totale occupati</td>';
		$output .= '<td align="center">'.$tot_d.'</td>'; 
		$output .= '</tr>';
	    $output .= '<tr><td bgcolor="#dddddd">'.$asitlav_desc['B1'].'</td>';
	    $output .= '<td align="center">'.$asit['B1'].'</td>'; 
	    $output .= '</tr>';
	    $output .= '<tr><td bgcolor="#dddddd">'.$asitlav_desc['C1'].'</td>';
	    $output .= '<td align="center">'.$asit['C1'].'</td>'; 
	    $output .= '</tr>';
		$tot_sconosciuta = $maggiorenni - $tot_a - $tot_d - $asit['B1'] - $asit['C1'];
	    $output .= '<tr><td bgcolor="#dddddd">Situazione non indicata</td>';
	    $output .= '<td align="center">'.$tot_sconosciuta.'</td>'; 
	    $output .= '</tr>';

	    $output .= '<tr><td bgcolor="#dddddd" colspan="2"><b>TIPO REDDITO</b> (un nucleo pu&ograve; avere pi&ugrave; redditi)</td></tr>';
		foreach ($areddito26 as $key => $val)
		 {
		  if (is_numeric($key))
		     {
			  $output .= '<tr><td colspan="2">'.$val.'</td>';
			  $output .= '</tr>';
			 }
		  else
		     {
			  $output .= '<tr><td bgcolor="#dddddd">'.$val.'</td>';
			  $output .= '<td align="center">'.$atpr[$key].'</td>'; 
			  $output .= '</tr>';
			 }
		 }
		$output .= '</table>';
		$output .= '</body></html>';

		$nomefile = 'incontri_lavoro_'.date('Ymd').'.xls'; 
		header('Content-Type: application/ms-excel');
		header('Content-Disposition:  attachment; filename='.$nomefile);

		echo $output;
		exit();
	   }

   // Tabella INCONTRI PROBLEMATICHE 
    if (isset($_POST['t6t']))
	   {
		// periodo
		$chiave = 'Persone/famiglie incontrate nel '.$anno;
		$nuclei = 0; $nuovi_n = 0; $astprob = array();
	    // centri
		if ($idcentro > 0)
		   { 
	        if ($idcentro < 999)
			   { // centro singolo
			    $nomecentro = trova_centro($idcentro); 
		        // BASE INCONTRI ESCLUSO SOLO SERVIZIO 
				$sql = 'SELECT count(distinct(a1.IDNUCLEO)), SUM(if(a2.IN_CARICO>="'.$anno.'0101" AND a2.IN_CARICO<="'.$anno.'1231",1,0)) FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca2_anag_dett as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) WHERE a1.IDCENTRO = '.$idcentro.' AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS"'; 
				$dati = mysqli_query($conn,$sql);
				$row = mysqli_fetch_row($dati);
				$nuclei = $row[0]; $nuovi_n = $row[1];

		        // ANALISI PROBLEMATICHE
				$sql = 'SELECT a2.EL_PROBL FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca2_anag_dett as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) WHERE a1.IDCENTRO = '.$idcentro.' AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS" AND a2.EL_PROBL IS NOT NULL AND a2.EL_PROBL not like ""'; 
				$dati = mysqli_query($conn,$sql); $astprob = array(); $totprob = 0; $apercprob = array();
				while ($row = mysqli_fetch_row($dati))
				 { 
				  foreach ($aproblematiche as $key => $val)
				   {
					if (strstr($row[0],$key.',')) { $astprob[$key]++; $totprob++; }
				   }
				 }
				foreach ($astprob as $key => $val) { $apercprob[$key] = $val / $totprob * 100; }
			   }	
		    else
			   { // centri città di Torino
				$nomecentro = 'Centri della città di Torino';
				//$sql = 'SELECT a1.IDANAG, a1.IN_CARICO, a1.EL_PROBL FROM ca2_anag_dett as a1 INNER JOIN ca2_centri as a2 USING(IDCENTRO) INNER JOIN ca3_incontri_new_'.$anno.' as a3 ON (a1.IDANAG=a3.IDANAG AND a1.IDCENTRO=a3.IDCENTRO) WHERE a2.IDDIOCESI = 1 AND a2.CITTA like "TORINO%" AND CONCAT(a3.COLL,a3.DIARIO,a3.INTERV,a3.SERV) not like "NNNS"'; 
				
				// BASE INCONTRI ESCLUSO SOLO SERVIZIO 
				$sql = 'SELECT count(distinct(a1.IDNUCLEO)), SUM(if(a2.IN_CARICO>="'.$anno.'0101" AND a2.IN_CARICO<="'.$anno.'1231",1,0)) FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca2_anag_dett as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) INNER JOIN ca2_centri as a3 ON a1.IDCENTRO=a3.IDCENTRO WHERE a3.IDDIOCESI = 1 AND a3.CITTA like "%TORINO%" AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS"'; 
				$dati = mysqli_query($conn,$sql);
				$row = mysqli_fetch_row($dati);
				$nuclei = $row[0]; $nuovi_n = $row[1];

				// ANALISI PROBLEMATICHE
				$sql = 'SELECT a2.EL_PROBL FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca2_anag_dett as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) INNER JOIN ca2_centri as a3 ON a1.IDCENTRO=a3.IDCENTRO WHERE a3.IDDIOCESI = 1 AND a3.CITTA like "%TORINO%" AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS" AND a2.EL_PROBL IS NOT NULL AND a2.EL_PROBL not like ""'; 
				$dati = mysqli_query($conn,$sql); $astprob = array(); $totprob = 0; $apercprob = array();
				while ($row = mysqli_fetch_row($dati))
				 { 
				  foreach ($aproblematiche as $key => $val)
				   {
					if (strstr($row[0],$key.',')) { $astprob[$key]++; $totprob++; }
				   }
				 }
				foreach ($astprob as $key => $val) { $apercprob[$key] = $val / $totprob * 100; }
				
			   }	
		   }
		else
		   { // Diocesi
			$nomecentro = 'Tutti i Centri della Diocesi';
			// BASE INCONTRI ESCLUSO SOLO SERVIZIO 
			$sql = 'SELECT count(distinct(a1.IDNUCLEO)), SUM(if(a2.IN_CARICO>="'.$anno.'0101" AND a2.IN_CARICO<="'.$anno.'1231",1,0)) FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca2_anag_dett as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) INNER JOIN ca2_centri as a3 ON a1.IDCENTRO=a3.IDCENTRO WHERE a3.IDDIOCESI = '.$iddiocesi.' AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS"'; 
			$dati = mysqli_query($conn,$sql);
			$row = mysqli_fetch_row($dati);
			$nuclei = $row[0]; $nuovi_n = $row[1];

			// ANALISI PROBLEMATICHE
			$sql = 'SELECT a2.EL_PROBL FROM ca3_incontri_new_'.$anno.' as a1 INNER JOIN ca2_anag_dett as a2 ON (a1.IDNUCLEO=a2.IDNUCLEO AND a1.IDCENTRO=a2.IDCENTRO) INNER JOIN ca2_centri as a3 ON a1.IDCENTRO=a3.IDCENTRO WHERE a3.IDDIOCESI = '.$iddiocesi.' AND CONCAT(a1.COLL,a1.DIARIO,a1.INTERV,a1.SERV) not like "NNNS" AND a2.EL_PROBL IS NOT NULL AND a2.EL_PROBL not like ""'; 
			$dati = mysqli_query($conn,$sql); $astprob = array(); $totprob = 0; $apercprob = array();
			while ($row = mysqli_fetch_row($dati))
			 { 
			  foreach ($aproblematiche as $key => $val)
			   {
				if (strstr($row[0],$key.',')) { $astprob[$key]++; $totprob++; }
			   }
			 }
			foreach ($astprob as $key => $val) { $apercprob[$key] = $val / $totprob * 100; }
		   }	

	    $output .= '<html><body>';
		$output .= '<table border="1">';
		$output .= '<tr><td colspan="2">'.$chiave.'</td></tr>';
		$output .= '<tr><td colspan="2">Diocesi di '.trova_diocesi($iddiocesi).'</td></tr>';
		$output .= '<tr><td colspan="2" style="color: red; font-weight: bold;">(sono escluse le persone che hanno usufruito SOLO di servizi)</td></tr>';
		$output .= '<tr><td bgcolor="#dddddd" width="400" ></td>';
		$intest = $nomecentro;
		if ($chiave_extra) { $intest = $chiave_extra; }
		$output .= '<td width="150" align="center">'.$intest.'</td>'; 
		$output .= '</tr>';
		$output .= '<tr><td bgcolor="#dddddd">Totale nuclei familiari incontrati</td>';
		$output .= '<td align="center">'.$nuclei.'</td>'; 
		$output .= '</tr>';
		$output .= '<tr><td bgcolor="#dddddd">Nuclei familiari incontrati per la prima volta</td>';
		$output .= '<td align="center">'.$nuovi_n.'</td>'; 
		$output .= '</tr>';
	    $output .= '<tr><td bgcolor="#dddddd" colspan="2"><b>PROBLEMATICHE VALUTATE DAL CdA IN BASE AI BISOGNI ESPRESSI</b></td></tr>';
		foreach ($aproblematiche as $key => $val)
		 {
		  $output .= '<tr><td bgcolor="#dddddd">'.$val.'</td>';
		  $output .= '<td align="center">'.number_format($apercprob[$key],2,',','').'%</td>'; 
		  $output .= '</tr>';
		 }
		$output .= '<tr><td colspan="2"></td></tr>'; 
		$output .= '<tr><td colspan="2" style="color: red;">N.B. : si possono indicare più problematiche per famiglia</td></tr>'; 
		$output .= '</table>';
		
		$output .= '</body></html>';

		$nomefile = 'incontri_problematiche_'.date('Ymd').'.xls'; 
		header('Content-Type: application/ms-excel');
		header('Content-Disposition:  attachment; filename='.$nomefile);

		echo $output;
		exit();
	   }

    if (isset($_POST['t5t']) AND $anno < 2026)
	   {
		// periodo
		$data1 = $anno.'0101'; $data2 = $anno.'1231';
		$chiave = 'Richieste/interventi nel '.$anno;
	    // centri
		if ($idcentro > 0)
		   { 
	        if ($idcentro < 999)
			   { 
				$sql = 'SELECT IDINTERVENTO, DECISIONE, count(*), count(DISTINCT(IDNUCLEO)), sum(VALORE) FROM ca3_interventi_'.$anno.' WHERE IDCENTRO = '.$idcentro.' AND DECISIONE not like "X" GROUP BY IDINTERVENTO, DECISIONE';
			    $nomecentro = trova_centro($idcentro); 
			   }	
		    else
			   {
				$sql = 'SELECT a1.IDINTERVENTO, a1.DECISIONE, count(*), count(DISTINCT(a1.IDNUCLEO)), sum(a1.VALORE) FROM ca3_interventi_'.$anno.' as a1 INNER JOIN ca2_centri as a2 USING(IDCENTRO) WHERE a2.IDDIOCESI = 1 AND a2.CITTA like "TORINO%" AND a1.DECISIONE not like "X" GROUP BY a1.IDINTERVENTO, a1.DECISIONE'; 
				$nomecentro = 'Centri della città di Torino';
			   }	
		   }
		else
		   { 
			$sql = 'SELECT a1.IDINTERVENTO, a1.DECISIONE, count(*), count(DISTINCT(a1.IDNUCLEO)), sum(a1.VALORE) FROM ca3_interventi_'.$anno.' as a1 INNER JOIN ca2_centri as a2 USING(IDCENTRO) WHERE a2.IDDIOCESI = '.$iddiocesi.' AND a1.DECISIONE not like "X" GROUP BY a1.IDINTERVENTO, a1.DECISIONE'; 
			$nomecentro = 'Tutti i Centri della Diocesi';
		   }	
	    $dati = mysqli_query($conn,$sql); 
		$row = mysqli_fetch_row($dati);
		$idintervento = $row[0];
		$atab = array(); $nfamiglie = 0; $importo_erogato = 0;
	    $dati = mysqli_query($conn,$sql); 
		while ($row = mysqli_fetch_row($dati)) 
		   { 
		    if ($idintervento != $row[0])
			   { 
			    $atab[$idintervento][0] = trova_intervento($idintervento);
				$atab[$idintervento][4] = $nfamiglie;
				$atab[$idintervento][5] = $importo_erogato;
				$nfamiglie = 0; $importo_erogato = 0;
				$idintervento = $row[0];
			   }
			$nfamiglie = $nfamiglie + $row[3]; 
			if ($row[1] == 'A' OR $row[1] == 'P') { $importo_erogato = $importo_erogato + $row[4]; }
			if ($row[1] == 'A') { $atab[$row[0]][1] = $row[2]; }
			if ($row[1] == 'P') { $atab[$row[0]][2] = $row[2]; }
			if ($row[1] == 'R') { $atab[$row[0]][3] = $row[2]; }
		   }
        $atab[$idintervento][0] = trova_intervento($idintervento);
		$atab[$idintervento][4] = $nfamiglie;
		$atab[$idintervento][5] = $importo_erogato;
		
	    $output .= '<html><body>';
		$output .= '<table border="1">';
		$output .= '<tr><td>Conteggi su richieste/interventi</td></tr>';
		$output .= '<tr><td>'.$chiave.'</td></tr>';
		$output .= '<tr><td>Diocesi di '.trova_diocesi($iddiocesi).'</td></tr>';
		$output .= '<tr><td>&nbsp;</td></tr>';
		$output .= '<tr><td>&nbsp;</td></tr>';
		$output .= '<tr><td bgcolor="#dddddd"><b>CENTRO DI ASCOLTO</b></td>';
		$output .= '<td align="center" colspan="5">'.$nomecentro.'</td>';
		$output .= '</tr>';
		$output .= '<tr><td bgcolor="#dddddd" width="500"><b>Tipo di intervento</b></td>';
		  $output .= '<td width="120" align="center">Accolta</td>'; 
		  $output .= '<td width="120" align="center">Parzialmente accolta</td>'; 
		  $output .= '<td width="120" align="center">Non accolta</td>'; 
		  $output .= '<td width="120" align="center">Famiglie</td>'; 
		  $output .= '<td width="120" align="center">Importo erogato €</td>'; 
		$output .= '</tr>';
	    foreach ($atab as $idintervento => $intervento) 
		 {
		  $output .= '<tr><td>'.$atab[$idintervento][0].'</td>'; 
		  for ($col=1;$col<=4;$col++) 
		   { 
		    $output .= '<td align="center">'.$atab[$idintervento][$col].'</td>'; 
		   }
		  $output .= '<td align="right">'.number_format($atab[$idintervento][5],2,',','').'</td>';  
		  $output .= '</tr>'; 
		 } 
		$output .= '</table>';
		$output .= '</body></html>';

		$nomefile = 'interventi_'.date('Ymd').'.xls'; 
		header('Content-Type: application/ms-excel');
		header('Content-Disposition:  attachment; filename='.$nomefile);

		echo $output;
		exit();
	   }
   
    if (isset($_POST['t5t']) AND $anno >= 2026)
	   {
		// periodo
		$chiave = 'Richieste/interventi nel '.$anno;
	    // centri
		if ($idcentro > 0)
		   { 
	        if ($idcentro < 999)
			   { 
				$sql = 'SELECT SIGLA, DECISIONE, count(*), count(DISTINCT(IDNUCLEO)), sum(VALORE_U), sum(VALORE_E) FROM ca3_interventi_'.$anno.' WHERE IDCENTRO = '.$idcentro.' AND DECISIONE not like "X" GROUP BY SIGLA, DECISIONE'; 
			    $nomecentro = trova_centro($idcentro); 
			   }	
		    else
			   {
				$sql = 'SELECT t1.SIGLA, t1.DECISIONE, count(*), count(DISTINCT(t1.IDNUCLEO)), sum(t1.VALORE_U), sum(t1.VALORE_E) FROM ca3_interventi_'.$anno.' as t1 INNER JOIN ca2_centri as t2 USING(IDCENTRO) WHERE t2.IDDIOCESI = 1 AND t2.CITTA like "%TORINO%" AND t1.DECISIONE not like "X" GROUP BY t1.SIGLA, t1.DECISIONE'; 
				$nomecentro = 'Centri della città di Torino';
			   }	
		   }
		else
		   { 
			$sql = 'SELECT t1.SIGLA, t1.DECISIONE, count(*), count(DISTINCT(t1.IDNUCLEO)), sum(t1.VALORE_U), sum(t1.VALORE_E) FROM ca3_interventi_'.$anno.' as t1 INNER JOIN ca2_centri as t2 USING(IDCENTRO) WHERE t2.IDDIOCESI = '.$iddiocesi.' AND t1.DECISIONE not like "X" GROUP BY t1.SIGLA, t1.DECISIONE'; 
			$nomecentro = 'Tutti i Centri della Diocesi';
		   }	
	    $dati = mysqli_query($conn,$sql); 
		$row = mysqli_fetch_row($dati);
		$sigla = $row[0]; 
		$atab = array(); $nfamiglie = 0; $importo_u = 0; $importo_e = 0; $aelenco_sigle = array();
	    $dati = mysqli_query($conn,$sql); 
		while ($row = mysqli_fetch_row($dati)) 
		   { 
		    if ($sigla != $row[0])
			   { 
		        $aelenco_sigle[] = $sigla;
			    $atab[$sigla][0] = trova_intervento26($sigla);
				$atab[$sigla][4] = $nfamiglie;
				$atab[$sigla][5] = $importo_u;
				$atab[$sigla][6] = $importo_e;
				$nfamiglie = 0; $importo_u = 0; $importo_e = 0;
				$sigla = $row[0];
			   }
			$nfamiglie = $nfamiglie + $row[3]; 
			if (!$row[1] OR $row[1] == 'A' OR $row[1] == 'P') { $importo_u = $importo_u + $row[4]; $importo_e = $importo_e + $row[5]; }
			if (!$row[1] OR $row[1] == 'A') { $atab[$row[0]][1] = $row[2]; }
			if ($row[1] == 'P') { $atab[$row[0]][2] = $row[2]; }
			if ($row[1] == 'R') { $atab[$row[0]][3] = $row[2]; }
		   }
        $atab[$sigla][0] = trova_intervento26($sigla);
		$atab[$sigla][4] = $nfamiglie;
		$atab[$sigla][5] = $importo_u;
		$atab[$sigla][6] = $importo_e;
		
		$output .= '<html><body>';
		$output .= '<table border="1">';
		// differenzia per centro e tutti i centri
		if ($idcentro > 0 AND $idcentro < 999) 
		   {
			$output .= '<tr><td>Conteggi su richieste/interventi</td></tr>';
			$output .= '<tr><td>'.$chiave.'</td></tr>';
			$output .= '<tr><td>Diocesi di '.trova_diocesi($iddiocesi).'</td></tr>';
			$output .= '<tr><td>&nbsp;</td></tr>';
			$output .= '<tr><td bgcolor="#dddddd"><b>CENTRO DI ASCOLTO</b></td>';
			$output .= '<td align="center" colspan="6">'.$nomecentro.'</td>';
			$output .= '</tr>';
			$output .= '<tr><td bgcolor="#dddddd" width="500"><b>Tipo di intervento</b></td>';
			  $output .= '<td width="120" align="center">Richiesta accolta</td>'; 
			  $output .= '<td width="120" align="center">Richiesta accolta parzialmente</td>'; 
			  $output .= '<td width="120" align="center">Richiesta non accolta</td>'; 
			  $output .= '<td width="120" align="center">Numero famiglie</td>'; 
			  $output .= '<td width="120" align="center">Contributo del CdA €</td>'; 
			  $output .= '<td width="120" align="center">Contributo della famiglia €</td>'; 
			$output .= '</tr>';
			
			$sql = 'SELECT t1.SIGLA, t2.SIGLA_P, t2.DESCRIZIONE FROM ca3_interventi_cda as t1 INNER JOIN ca3_elric26 as t2 USING(SIGLA) WHERE t1.IDCENTRO = '.$idcentro.' ORDER BY t2.SIGLA_P, t1.SIGLA';
			$dati = mysqli_query($conn, $sql); $sigla_p = '';
			while ($row = mysqli_fetch_assoc($dati))
			 {
			  if ($sigla_p != $row['SIGLA_P'])
				 {
				  $output .= '<tr><td bgcolor="#dddddd" colspan="7"><b>'.trova_intervento26($row['SIGLA_P']).'</b></td></tr>';
				  $sigla_p = $row['SIGLA_P'];
				 }
			  $output .= '<tr>';
			  $output .= '<td width="500">'.$row['DESCRIZIONE'].'</td>';
			  if (isset($atab[$row['SIGLA']]))
				 {
				  for ($col=1;$col<=4;$col++) 
				   { 
					$output .= '<td align="center">'.$atab[$row['SIGLA']][$col].'</td>'; 
				   }
				  $output .= '<td align="right">'.number_format($atab[$row['SIGLA']][5],2,',','').'</td>';  
				  $output .= '<td align="right">'.number_format($atab[$row['SIGLA']][6],2,',','').'</td>';  
				 }
			  else
				 {
				  $output .= '<td></td>';
				  $output .= '<td></td>';
				  $output .= '<td></td>';
				  $output .= '<td></td>';
				  $output .= '<td></td>';
				  $output .= '<td></td>';
				 }
			  $output .= '</tr>'; 
			 }
		   }
		if ($idcentro == 0 OR $idcentro == 999) 
		   { 
			$output .= '<tr><td>Conteggi su richieste/interventi</td></tr>';
			$output .= '<tr><td>'.$chiave.'</td></tr>';
			$output .= '<tr><td>Diocesi di '.trova_diocesi($iddiocesi).'</td></tr>';
			$output .= '<tr><td>&nbsp;</td></tr>';
			$output .= '<tr><td bgcolor="#dddddd"><b>CENTRO DI ASCOLTO</b></td>';
			$output .= '<td align="center" colspan="4">'.$nomecentro.'</td>';
			$output .= '</tr>';
			$output .= '<tr><td bgcolor="#dddddd" width="670"><b>Tipo di intervento</b></td>';
			  $output .= '<td width="120" align="center">Richiesta accolta</td>'; 
			  $output .= '<td width="120" align="center">Richiesta accolta parzialmente</td>'; 
			  $output .= '<td width="120" align="center">Richiesta non accolta</td>'; 
			  $output .= '<td width="120" align="center">Numero famiglie</td>'; 
			$output .= '</tr>';
			
			$sql = 'SELECT t2.SIGLA, t2.SIGLA_P, t2.DESCRIZIONE FROM ca3_elric26 as t2 ORDER BY t2.SIGLA_P, t2.SIGLA';
			$dati = mysqli_query($conn, $sql); $sigla_p = '';
			while ($row = mysqli_fetch_assoc($dati))
			 {
			  if ($sigla_p != $row['SIGLA_P'])
				 {
				  $output .= '<tr><td bgcolor="#dddddd" colspan="5"><b>'.trova_intervento26($row['SIGLA_P']).'</b></td></tr>';
				  $sigla_p = $row['SIGLA_P'];
				 }
			  if ($row['SIGLA'] != $row['SIGLA_P'])
			     {
				  $output .= '<tr>';
				  $output .= '<td width="500">'.$row['DESCRIZIONE'].'</td>';
				  if (isset($atab[$row['SIGLA']]))
					 {
					  for ($col=1;$col<=4;$col++) 
					   { 
						$output .= '<td align="center">'.$atab[$row['SIGLA']][$col].'</td>'; 
					   }
					 }
				  else
					 {
					  $output .= '<td></td>';
					  $output .= '<td></td>';
					  $output .= '<td></td>';
					  $output .= '<td></td>';
					 }
				  $output .= '</tr>'; 
				 }
			 }
		   }
		
		$output .= '</table>';
		$output .= '</body></html>';

		$nomefile = 'interventi_'.date('Ymd').'.xls'; 
		header('Content-Type: application/ms-excel');
		header('Content-Disposition:  attachment; filename='.$nomefile);

		echo $output;
		exit();
	   }
	   
    header('Location:?anno='.$_POST['anno']);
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

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.css" rel="stylesheet">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>	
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
			$nshow = 6;
			INCLUDE('include/sommario_0'.$_SESSION['livop'].'.inc.php'); 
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