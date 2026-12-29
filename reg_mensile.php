<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

require_once('barcodegen/class/BCGColor.php');
require_once('barcodegen/class/BCGDrawing.php');
require_once('barcodegen/class/BCGcode93.barcode.php');
require_once('barcodegen/class/BCGcode128.barcode.php');

$intpagina = 'Registrazione mensile erogazione servizi';
$output = '';

$azione = 'acquisisci';
if (isset($_GET['azione'])) { $azione = htmlspecialchars($_GET['azione']); }
if (isset($_POST['azione'])) { $azione = htmlspecialchars($_POST['azione']); }
$idcentro = $_SESSION['idcentroop'];
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
$idservizio = 0;
if (isset($_GET['idservizio'])) { $idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idservizio'])) { $idservizio = filter_input (INPUT_POST, 'idservizio', FILTER_SANITIZE_NUMBER_INT); }
$mese = date('Ym');
if (isset($_GET['mese'])) { $mese = filter_input (INPUT_GET, 'mese', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['mese'])) { $mese = filter_input (INPUT_POST, 'mese', FILTER_SANITIZE_NUMBER_INT); }
$anno = substr($mese,0,4);
if (isset($_GET['anno'])) { $anno = filter_input (INPUT_GET, 'anno', FILTER_SANITIZE_NUMBER_INT); }

$descrizione_servizio = '';
$sql2 = 'SELECT * FROM ca3_servizi WHERE IDSERVIZIO = '.$idservizio;
$dati2=mysqli_query($conn,$sql2);  
$row2=mysqli_fetch_assoc($dati2);
$descrizione_servizio .= '<b>'.$atipo_s[$row2['TIPO']].'</b>'; $tipo_servizio = $row2['TIPO'];
if ($row2['NOME']) { $descrizione_servizio .= ' - '.$row2['NOME']; }
$chiuso = 'N';
if ($row2['DATAFINE'] AND $row2['DATAFINE'] <= date('Ymd')) { $chiuso = 'S'; }
if ($chiuso == 'S') 
   { 
	$descrizione_servizio .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($row2['DATAFINE']).'</span></div>';
   }

//   
$intpagina .= '<br>'.$descrizione_servizio;

// ex Matriosca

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

$afm['01'] = 31; 
$afm['02'] = 29;
$afm['03'] = 31;
$afm['04'] = 30;
$afm['05'] = 31;
$afm['06'] = 30;
$afm['07'] = 31;
$afm['08'] = 31;
$afm['09'] = 30;
$afm['10'] = 31;
$afm['11'] = 30;
$afm['12'] = 31;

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

$atipel['A'] = 'Presenti nel mese';
$atipel['B'] = 'Presenti nel mese precedente';
$atipel['C'] = 'Presenti nei 7gg. precedenti';
$atipel['D'] = 'Autorizzazione attiva';
$atipel['E'] = 'Nuova registrazione nei 7gg. precedenti';
$atipel['X'] = 'Tutti i nuclei in carico';

$atipel_rid['A'] = 'Presenti nel mese';
$atipel_rid['D'] = 'Autorizzazione attiva';
$atipel_rid['X'] = 'Tutti i nuclei in carico';

if ($azione == 'acquisisci')
   {
		$tipel_sel = 'A';   
		if (isset($_GET['tipel'])) { $tipel_sel = htmlspecialchars($_GET['tipel']);  } 
		if (isset($_POST['tipel'])) { $tipel_sel = htmlspecialchars($_POST['tipel']); }

		$output .= '<form action="?" name="massimo" method="post">';
		$output .= '<table border="0" cellpadding="1" style="width: 40%; margin: 30px 0 0 0px; border: solid thin;">';
		$output .= '<input type="hidden" name="idservizio" value="'.$idservizio.'">';
		$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
		$output .= '<input type="hidden" name="mese" value="'.$mese.'">';
		$output .= '<tr>';
		$output .= '<td style="vertical-align: top; padding: 10px; font-size: .9em; width: 50%; border: solid thin;">';
		if ($mese == date('Ym'))
		   {
			foreach ($atipel as $tipel => $descrizione)
			 {
			  $str = ''; if ($tipel == $tipel_sel) { $str = 'checked'; }
			  $output .= '<input type="radio" name="tipel" value="'.$tipel.'" '.$str.' onClick="document.massimo.submit()"> '.$descrizione;
			  $output .= '<br>'; 
			 }
		   }
		else
		   {
			foreach ($atipel_rid as $tipel => $descrizione)
			 {
			  $str = ''; if ($tipel == $tipel_sel) { $str = 'checked'; }
			  $output .= '<input type="radio" name="tipel" value="'.$tipel.'" '.$str.' onClick="document.massimo.submit()"> '.$descrizione;
			  $output .= '<br>'; 
			 }
		   }
		$output .= '</form>';  	 
		$output .= '</td>';
/*		
		$output .= '<td style="vertical-align: top; padding: 10px; font-size: .9em; width: 50%; border: solid thin;">';
		$output .= '<form action="?azione=importa" method="post" style="margin-top: 10px;">';
		$output .= '<input type="submit" value="Importare registrazioni multiple da tabella Excel">';
		$output .= '<input type="hidden" name="idservizio" value="'.$idservizio.'">';
		$output .= '</form>';
*/		
		$output .= '</td>';
		$output .= '</tr>';
		$output .= '</table>';  
		

		
		$adate_servizio = array(); $atipo_segno = array();
	    $sql3 = 'SELECT DATA, IDNUCLEO, TIPO FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND DATA like "'.$mese.'%"'; 
	    $dati3=mysqli_query($conn,$sql3);  
	    while ($row3=mysqli_fetch_row($dati3)) 
		 { $adate_servizio[] = $row3[0].strzero($row3[1],6); $atipo_segno[$row3[0]][$row3[1]] = $row3[2]; } 
		$anno = substr($mese,0,4); $mesechr = substr($mese,4,2); $mesenum = $mesechr + 0;
		$meseprima = date("Ym", mktime(0, 0, 0, $mesenum-1, 1, $anno));
		$mesedopo = date("Ym", mktime(0, 0, 0, $mesenum+1, 1, $anno));
		
		$autenti = array();

		  if ($tipel_sel == 'A')
		     {
		      $sql = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 ON a2.IDANAG=a3.IDANAG WHERE a3.TIPOFAM like "T" AND a1.DATA like "'.$mese.'%" AND a1.IDSERVIZIO = '.$idservizio.' ORDER BY a2.NOMINATIVO';
			  $dati = mysqli_query($conn, $sql); $nu = mysqli_num_rows($dati);
			  while ($row=mysqli_fetch_row($dati)) { $autenti[$row[0]] = $row[1]; }
			 } 
		  if ($tipel_sel == 'B')
		     {
		      $sql = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 ON a2.IDANAG=a3.IDANAG WHERE a3.TIPOFAM like "T" AND a1.DATA like "'.$meseprima.'%" AND a1.IDSERVIZIO = '.$idservizio.' ORDER BY a2.NOMINATIVO';
			  $dati = mysqli_query($conn, $sql); $nu = mysqli_num_rows($dati);
			  while ($row=mysqli_fetch_row($dati)) { $autenti[$row[0]] = $row[1]; }
			 } 
		  if ($tipel_sel == 'C')
		     {
			  $giornosette = date('Ymd', mktime(0, 0, 0, date('m'), date('d')-7, date('Y')));
		      $sql = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 ON a2.IDANAG=a3.IDANAG WHERE a3.TIPOFAM like "T" AND a1.DATA >= "'.$giornosette.'" AND a1.DATA <= "'.date('Ymd').'" AND a1.IDSERVIZIO = '.$idservizio.' ORDER BY a2.NOMINATIVO'; 
			  $dati = mysqli_query($conn, $sql); $nu = mysqli_num_rows($dati);
			  while ($row=mysqli_fetch_row($dati)) { $autenti[$row[0]] = $row[1]; }
			 } 
		  if ($tipel_sel == 'D')
		     { 
			  $anno = substr($mese,0,4); $datascad = $mese.'01';
				   $sql = 'SELECT a1.IDNUCLEO, a2.NOMINATIVO FROM ca3_interventi_'.$anno.' as a1 INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 USING(IDANAG) WHERE a3.TIPOFAM like "T" AND a1.IDSERVIZIO = '.$idservizio.' AND a1.DECISIONE like "A" AND a1.DATADEC <= "'.date('Ymd').'" AND (a1.DATASCAD like "" OR a1.DATASCAD >= "'.$datascad.'")';
				   $dati = mysqli_query($conn, $sql); 
				   while ($row=mysqli_fetch_row($dati)) { $autenti[$row[0]] = $row[1]; }
			  $autenti = array_unique($autenti); asort($autenti);	  
			  $nu = count($autenti);
			 } 
		  if ($tipel_sel == 'E')
		     {
			  $giornosette = date('Ymd', mktime(0, 0, 0, date('m'), date('d')-7, date('Y')));
		      $sql = 'SELECT a1.IDNUCLEO, a2.NOMINATIVO, MIN(a1.DATA) FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 ON a2.IDANAG=a3.IDANAG WHERE a3.TIPOFAM like "T" AND a1.IDSERVIZIO = '.$idservizio.' GROUP BY a1.IDNUCLEO ORDER BY a2.NOMINATIVO'; 
			  $dati = mysqli_query($conn, $sql); $nu = mysqli_num_rows($dati);
			  while ($row=mysqli_fetch_row($dati)) 
			   { if ($row[2] >= $giornosette AND $row[2] <= date('Ymd')) { $autenti[$row[0]] = $row[1]; } }
			  $nu = count($autenti); 
			 } 
		  if ($tipel_sel == 'X')
		     {
		      $sql = 'SELECT a1.IDNUCLEO, a3.NOMINATIVO FROM ca2_anag_dett as a1 INNER JOIN ca3_nucleo as a2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a3 ON a3.IDANAG=a2.IDANAG WHERE a1.IDCENTRO = '.$idcentro.' AND a2.TIPOFAM like "T" AND (a1.IN_CARICO_FINE IS NULL OR a1.IN_CARICO_FINE like "" OR a1.IN_CARICO_FINE >= "'.$anno.$mesechr.'01") ORDER BY a3.NOMINATIVO'; 
			  $dati = mysqli_query($conn, $sql); $nu = mysqli_num_rows($dati);
			  while ($row=mysqli_fetch_row($dati)) { $autenti[$row[0]] = $row[1]; }
			 } 

		$output .= '<form action="?azione=importa" method="post" style="margin-top: 10px;">';
		$output .= '<input type="submit" value="Importare registrazioni multiple da tabella Excel">';
		$output .= '<input type="hidden" name="idservizio" value="'.$idservizio.'">';
		$output .= '</form>';

		
		$output .= '<form action="?azione=estrazioni" method="post" target="_blank">';
		$output .= '<div style="margin: 40px 0 0 0;">Persone in elenco : '.$nu;
		if ($nu > 0)
		   {
			$output .= '<span style="float: right; font-size: .8em;">';
			if ($tipel_sel == 'A')
			   {
				$output .= '<input type="submit" name="tabellapresenze" value="Tabella presenze">';
			   }	
			$output .= '&nbsp;&nbsp;';
			$output .= '<input type="submit" name="elencobarcode" value="Elenco barcode 1">';
			$output .= '&nbsp;&nbsp;';
			$output .= '<input type="submit" name="elencobarcode2" value="Elenco barcode 2">';
			$output .= '&nbsp;&nbsp;';
			$output .= '<input type="submit" name="fogliofirme" value="Foglio firme">';
			$output .= '</span>';
		   }	
		$output .= '</div>';
		$output .= '<input type="hidden" name="mese" value="'.$mese.'">';
		$output .= '<input type="hidden" name="meseprima" value="'.$meseprima.'">';
		$output .= '<input type="hidden" name="idservizio" value="'.$idservizio.'">';
		$output .= '<input type="hidden" name="tipel" value="'.$tipel_sel.'">';
		$output .= '</form>';
		
		$output .= '<table border="0" cellpadding="1" style="width: 100%; margin: 20px 0 0 0px; border: solid blue;">';
		
		  $output .= '<tr>';
		  $output .= '<td style="border: solid thin; border-bottom: solid blue; text-align: center; background-color: yellow; font-size: 13px; width: 20%;">';
			$output .= '<a href="?&idservizio='.$idservizio.'&mese='.$meseprima.'&tipel='.$tipel_sel.'"><img src="images/arrow_sx.png" style=" width: 15px; margin-right: 25px;" title="Mese precedente"></a>';
			$output .= $amese[$mesechr].' '.$anno;
			$output .= '<a href="?idservizio='.$idservizio.'&mese='.$mesedopo.'&tipel='.$tipel_sel.'">';
			$output .= '<img src="images/arrow_dx.png" style="width: 15px; margin-left: 25px;" title="Mese successivo">';
			$output .= '</a>';
		  
		  $output .= '</td>';
		  for ($giorno=1;$giorno<=31;$giorno++)
			  {
			   $bg = ''; if ($mese.strzero($giorno,2) == date('Ymd')) { $bg = 'background-color: #bbb;'; }
			   $output .= '<td align="center" style="border: solid thin; border-bottom: solid blue; font-size: 0.8em; '.$bg.' width: 2.5%;">'.$giorno.'</td>';
			  }
		  $output .= '</tr>';
		  //$data_limite = date('Ymd');
		  $annolim = date('Y'); $meselim = date('m') + 0; $giornolim = date('d'); 
		  $data_limite = date("Ymd", mktime(0, 0, 0, $meselim, $giornolim + 10, $annolim));
		  $atotpass = array(); $atotpren = array(); $atotass = array();
		  for ($giorno=1;$giorno<=31;$giorno++)
			  {
			   $data = $anno.$mesechr.strzero($giorno,2); 
			   $atotpass[$data] = 0; $atotpren[$data] = 0; $atotass[$data] = 0;
			  }
		  
		  foreach ($autenti as $idnucleo => $nominativo) // elenco utenti
			 {
			  /*
			  $sql2 = 'SELECT IN_CARICO_FINE FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
			  $dati2 = mysqli_query($conn,$sql2);
			  $row2 = mysqli_fetch_row($dati2);
			  $data_chiusura = ''; if ($row2[0]) { $data_chiusura = $row2[0]; }
			  */
			  $output .= '<tr>';
			  $output .= '<td style="border: solid thin; font-size: 11px; font-weight: bold;">';
			  $output .= '<a name="u'.strzero($idnucleo,6).'">'.$nominativo.'</a>';
			  $output .= '<span style="font-weight: normal; font-style: italic; margin-left: 5px;">['.strzero($idnucleo,6).']</span>';
			  $output .= '</td>';
			  for ($giorno=1;$giorno<=31;$giorno++)
				  {
				   $data = $anno.$mesechr.strzero($giorno,2); 
				   $data_utente = $data.strzero($idnucleo,6);
				   $tipo_pass = 'passaggio'; $class = 'stcal'; $color = '#00FA9A';
				   
				   if ($data > date('Ymd')) { $tipo_pass = 'prenotazione'; $class = 'stcal2'; $color = 'yellow'; }
				   if (in_array($data_utente,$adate_servizio))
					  { 
					   $output .= '<td align="center" style="border: solid thin gray; background-color: '.$color.'; text-align: center; font-size: .8em; font-weight: bold;">';
					   $tipo_segno = '&nbsp;&nbsp;&nbsp;'; 
					   if ($atipo_segno[$data][$idnucleo] == 'P' AND $data <= date('Ymd') AND $chiuso == 'N') 
					      { 
					       $atotpass[$data]++;
						   if ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4 OR $_SESSION['livop'] == 6)
							  {
							   $output .= '<a href="?azione=metti_x&data='.$data.'&idnucleo='.$idnucleo.'&idservizio='.$idservizio.'&tipel='.$tipel_sel.'" class="'.$class.'" title="Non si presenta il '.ctod($data).'" style="text-decoration: none;">&nbsp;P&nbsp;</a>';
							  }
						  }
					   if ($atipo_segno[$data][$idnucleo] == 'P' AND $data > date('Ymd') AND $chiuso == 'N') 
					      { 
					       $atotpren[$data]++;
						   if ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4 OR $_SESSION['livop'] == 6)
							  {
							   $output .= '<a href="?azione=metti_x&data='.$data.'&idnucleo='.$idnucleo.'&idservizio='.$idservizio.'&tipel='.$tipel_sel.'" class="'.$class.'" title="Elimina prenotazione '.ctod($data).'" style="text-decoration: none;">&nbsp;P&nbsp;</a>';
							  }
						  }
					   if ($atipo_segno[$data][$idnucleo] == 'X' AND $chiuso == 'N') 	  
					      { 
					       $atotass[$data]++;
						   if ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4 OR $_SESSION['livop'] == 6)
							  {
							   $output .= '<a href="?azione=disattiva&data='.$data.'&idnucleo='.$idnucleo.'&idservizio='.$idservizio.'&tipel='.$tipel_sel.'" class="'.$class.'" title="Elimina prenotazione non utilizzata '.ctod($data).'" style="text-decoration: none;">&nbsp;X&nbsp;</a>';
							  }
						  }
					   if (empty($atipo_segno[$data][$idnucleo]) AND $chiuso == 'N') 	  
					      { 
					       $atotpass[$data]++;
						   if ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4 OR $_SESSION['livop'] == 6)
							  {
							   $output .= '<a href="?azione=disattiva&data='.$data.'&idnucleo='.$idnucleo.'&idservizio='.$idservizio.'&tipel='.$tipel_sel.'" class="'.$class.'" title="Elimina passaggio '.ctod($data).'" style="text-decoration: none;">&nbsp;&nbsp;&nbsp;</a>';
							  }
						  }
					   $output .= '</td>'; 
					  }
				   else	  
					  { 
					   $output .= '<td align="center" style="border: solid thin gray;">';
					   if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4 OR $_SESSION['livop'] == 6) AND $chiuso == 'N')
						  {
						   $output .= '<a href="?azione=attiva&data='.$data.'&idnucleo='.$idnucleo.'&idservizio='.$idservizio.'&tipel='.$tipel_sel.'" class="stcal" title="Inserisci '.$tipo_pass.' '.ctod($data).'" style="text-decoration: none;">&nbsp;&nbsp;&nbsp;</a>';
						  }
					   $output .= '</td>'; 
					  }
				  }
			  $output .= '</tr>';
			 }
		  /*
		  $output .= '<tr>';
		  $output .= '<td style="border: solid thin; font-size: 11px; background-color: #DDA0DD; ">Attiva tutti i nominativi</td>';
		  for ($giorno=1;$giorno<=31;$giorno++)
			  {
			   $data = $anno.$mesechr.strzero($giorno,2);
			   $output .= '<td align="center" style="border: solid thin gray; width: 18px;">';
			   if ($_SESSION['livop'] < 5 AND $data <= date('Ymd'))
				  {
				   $output .= '<a onClick="return confirm(\'ATTENZIONE! Registrerai il passaggio di tutti i '.$nu.' nominativi per il '.ctod($data).'. Confermi?\')" href="?azione=attiva_tutti&data='.$data.'&idservizio='.$idservizio.'&tipel='.$tipel_sel.'" class="'.$class.'" title="Inserisci tutti i passaggi del '.ctod($data).'" style="text-decoration: none;">&nbsp;&nbsp;&nbsp;</a>';
				  }
			   $output .= '</td>'; 
			  }
		  $output .= '</tr>';
		  */
	      $output .= '<tr>';
	      $output .= '<td style="border: solid thin; border-top: solid blue; font-size: 11px; text-align: right; background-color: #00FA9A; ">Totale passaggi</td>';
		  for ($giorno=1;$giorno<=31;$giorno++)
			  {
			   $data = $anno.$mesechr.strzero($giorno,2); 
			   if (isset($atotpass[$data])) { $totpass = $atotpass[$data]; } else { $totpass = 0; }
			   $output .= '<td align="center" style="border: solid thin; border-top: solid blue; font-size: 0.8em;">'.$totpass.'</td>'; 
			  }
	      $output .= '</tr>';
	      $output .= '<tr>';
	      $output .= '<td style="border: solid thin; font-size: 11px; text-align: right; background-color: yellow; ">Totale prenotazioni</td>';
		  for ($giorno=1;$giorno<=31;$giorno++)
			  {
			   $data = $anno.$mesechr.strzero($giorno,2);
			   if (isset($atotpren[$data])) { $totpren = $atotpren[$data]; } else { $totpren = 0; }
			   $output .= '<td align="center" style="border: solid thin gray; font-size: 0.8em;">'.$totpren.'</td>'; 
			  }
	      $output .= '</tr>';
	      $output .= '<tr>';
	      $output .= '<td style="border: solid thin; font-size: 11px; text-align: right; background-color: yellow; ">Totale prenotati non passati</td>';
		  for ($giorno=1;$giorno<=31;$giorno++)
			  {
			   $data = $anno.$mesechr.strzero($giorno,2);
			   if (isset($atotass[$data])) { $totass = $atotass[$data]; } else { $totass = 0; }
			   $output .= '<td align="center" style="border: solid thin gray; font-size: 0.8em;">'.$totass.'</td>'; 
			  }
	      $output .= '</tr>';
		  // ripete calendario
		  $output .= '<tr>';
		  $output .= '<td style="border: solid thin; border-top: solid blue; text-align: center; font-size: 11px;">';
		  $output .= $amese[$mesechr].' '.$anno;
		  $output .= '</td>';
		  for ($giorno=1;$giorno<=31;$giorno++)
			  {
			   $bg = ''; if ($mese.strzero($giorno,2) == date('Ymd')) { $bg = 'background-color: #bbb;'; }
			   $output .= '<td align="center" style="border: solid thin; border-top: solid blue; font-size: 0.8em; '.$bg.'">'.$giorno.'</td>';
			  }
		  $output .= '</tr>';
		  $output .= '</table>';
   }

if ($azione == 'attiva')   
   {
    $data = filter_input (INPUT_GET, 'data', FILTER_SANITIZE_NUMBER_INT);	
    $idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT);	
    $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT);	
    $tipel = filter_input (INPUT_GET, 'tipel', FILTER_SANITIZE_STRING);	
	$anno = substr($data,0,4);
	$tipo = ''; if ($data > date('Ymd')) { $tipo = 'P'; }
	
	$sql = 'SELECT IDANAG FROM ca3_nucleo WHERE IDNUCLEO = '.$idnucleo.' AND TIPOFAM like "T"';
	$dati = mysqli_query($conn,$sql);
	$row = mysqli_fetch_row($dati);
	$idanag = $row[0];
	
	$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, TIPO, IDNUCLEO, IDANAG, DATA) VALUES('.$idservizio.', "'.$tipo.'", '.$idnucleo.', '.$idanag.', "'.$data.'")';
	mysqli_query($conn,$isql);

	agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
	aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
    
	header('Location:?idservizio='.$idservizio.'&tipel='.$tipel.'&mese='.substr($data,0,6).'#u'.strzero($idnucleo,6));
	exit;
   }
   
if ($azione == 'disattiva')   
   {
    $data = filter_input (INPUT_GET, 'data', FILTER_SANITIZE_NUMBER_INT);	
    $idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT);	
    $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT);	
    $tipel = filter_input (INPUT_GET, 'tipel', FILTER_SANITIZE_STRING);	
	$anno = substr($data,0,4);
	
	$isql = 'DELETE FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND IDNUCLEO = '.$idnucleo.' AND DATA like "'.$data.'"';
	mysqli_query($conn,$isql);
    
	header('Location:?idservizio='.$idservizio.'&tipel='.$tipel.'&mese='.substr($data,0,6).'#u'.strzero($idnucleo,6));
	exit;
   }

if ($azione == 'metti_x')   
   {
    $data = filter_input (INPUT_GET, 'data', FILTER_SANITIZE_NUMBER_INT);	
    $idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT);	
    $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT);	
    $tipel = filter_input (INPUT_GET, 'tipel', FILTER_SANITIZE_STRING);	
	$anno = substr($data,0,4);
	
	$isql = 'UPDATE ca3_servizi_gg_'.$anno.' SET TIPO = "X" WHERE IDSERVIZIO = '.$idservizio.' AND IDNUCLEO = '.$idnucleo.' AND DATA like "'.$data.'"';
	mysqli_query($conn,$isql);
    
	header('Location:?idservizio='.$idservizio.'&tipel='.$tipel.'&mese='.substr($data,0,6).'#u'.strzero($idnucleo,6));
	exit;
   }
/*   
if ($azione == 'attiva_tutti')   
   {
    $data = filter_input (INPUT_GET, 'data', FILTER_SANITIZE_NUMBER_INT);	
    $idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT);	
	$anno = substr($data,0,4);
	
	$isql = 'DELETE FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND DATA like "'.$data.'"';
	mysqli_query($conn,$isql);

    $sql = 'SELECT a1.IDNUCLEO FROM ca2_anag_dett as a1 WHERE a1.IDCENTRO = '.$_SESSION['idcentroop'].' AND (a1.IN_CARICO_FINE IS NULL OR a1.IN_CARICO_FINE like "" OR a1.IN_CARICO_FINE > "'.$anno.$mesechr.'31")';
    $dati = mysqli_query($conn, $sql);
    while ($row=mysqli_fetch_row($dati))  // elenco utenti
	 {
	  $isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDANAG, DATA) VALUES('.$idservizio.', '.$row[0].', "'.$data.'")';
	  mysqli_query($conn,$isql);
	  
	  agglog($azione,'servizi_gg','idanag='.$idanag);
	  aggult_new($idanag,$_SESSION['idcentroop'],'serv',$anno);
	 } 
    
	header('Location:?idservizio='.$idservizio.'&mese='.substr($data,0,6));
	exit;
   }
*/
if ($azione == 'estrazioni')
   { 
    $idservizio = $_POST['idservizio'];
    $tipel_sel = $_POST['tipel'];
    $mese = $_POST['mese'];
	$anno = substr($mese,0,4);
    $meseprima = $_POST['meseprima'];
	$sql = 'SELECT NOME FROM ca3_servizi WHERE IDSERVIZIO = '.$idservizio;
	$dati = mysqli_query($conn, $sql); 	
	$row = mysqli_fetch_row($dati);
	$nome_servizio = $row[0];
	
    if (isset($_POST['fogliofirme']))
	   { 
		$specpagina = 'Elenco utenti '.$nome_servizio.' del ___/___/20___';
		
		define('FPDF_FONTPATH','font/');
		require('fpdf.php');
		$pdf=new FPDF();
		//$pdf->Open();

		$pdf->SetFillColor(220,220,220);         
		$pdf->SetTopMargin(10); 
		$pdf->SetLeftMargin(15); 
		$pdf->SetRightMargin(15); 
			 
		$pdf->AddPage();
		$pdf->SetFont('arial','',16);
		$pdf->Cell(0,20,$specpagina,0,1,'C');

		$pdf->SetFont('arial','B',14);
		$pdf->Cell(20,6,'Pratica',1,0,'C');
		$pdf->Cell(100,6,'Nominativo',1,0,'C');
		$pdf->Cell(60,6,'Firma',1,1,'C');

		$pdf->SetFont('arial','',12);
		  if ($tipel_sel == 'A')
		     {
		      $sql = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) WHERE a3.TIPOFAM like "T" AND a1.DATA like "'.$mese.'%" AND a1.IDSERVIZIO = '.$idservizio.' ORDER BY a2.NOMINATIVO';
			 } 
		  if ($tipel_sel == 'B')
		     {
		      $sql = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) WHERE a3.TIPOFAM like "T" AND a1.DATA like "'.$meseprima.'%" AND a1.IDSERVIZIO = '.$idservizio.' ORDER BY a2.NOMINATIVO';
			 } 
		  if ($tipel_sel == 'C')
		     {
			  $giornosette = date('Ymd', mktime(0, 0, 0, date('m'), date('d')-7, date('Y')));
		      $sql = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) WHERE a3.TIPOFAM like "T" AND a1.DATA >= "'.$giornosette.'" AND a1.IDSERVIZIO = '.$idservizio.' ORDER BY a2.NOMINATIVO'; 
			 } 
		  if ($tipel_sel == 'D')
		     {
		      $sql = 'SELECT t1.IDNUCLEO, t2.NOMINATIVO FROM ca3_interventi_'.$anno.' as t1 INNER JOIN ca3_nucleo as t3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t3.TIPOFAM like "T" AND t1.IDSERVIZIO = '.$idservizio.' AND t1.DECISIONE like "A" AND t1.DATADEC <= "'.date('Ymd').'" AND t1.DATASCAD >= "'.date('Ymd').'" ORDER BY t2.NOMINATIVO';
			 } 
		  if ($tipel_sel == 'E')
		     {
			  $giornosette = date('Ymd', mktime(0, 0, 0, date('m'), date('d')-7, date('Y')));
		      $sql = 'SELECT a1.IDNUCLEO, a2.NOMINATIVO, MIN(a1.DATA) FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) WHERE a3.TIPOFAM like "T" AND a1.IDSERVIZIO = '.$idservizio.' GROUP BY a1.IDNUCLEO ORDER BY a2.NOMINATIVO'; 
			 } 
		  if ($tipel_sel == 'X')
		     {
		      $sql = 'SELECT a1.IDNUCLEO, a2.NOMINATIVO FROM ca2_anag_dett as a1 INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 USING(IDANAG) WHERE a1.IDCENTRO = '.$_SESSION['idcentroop'].' AND a3.TIPOFAM like "T" AND (a1.IN_CARICO_FINE IS NULL OR a1.IN_CARICO_FINE like "" OR a1.IN_CARICO_FINE > "'.$anno.$mesechr.'31") ORDER BY a2.NOMINATIVO';
			 } 
		  $dati = mysqli_query($conn, $sql); 		
		while ($row = mysqli_fetch_row($dati))
		 { 
		  if ($tipel_sel != 'E' OR ($tipel_sel == 'E' AND $row[2] >= $giornosette)) 
		     { 
		      $sql3 = 'SELECT NUMPRA FROM ca2_anag_dett WHERE IDNUCLEO = '.$row[0].' AND IDCENTRO = '.$idcentro;
		      $dati3 = mysqli_query($conn,$sql3);
		      $row3 = mysqli_fetch_row($dati3);
			  $pdf->Cell(20,10,$row3[0],1,0,'C');
			  $pdf->Cell(100,10,$row[1],1,0);
			  $pdf->Cell(60,10,'',1,1);
			 } 
		 }
		 
		$pdf->Output();
		exit();
	   }
		   
    if (isset($_POST['tabellapresenze']))
	   {
	    $atab = array(); $adata = array();
        $sql = 'SELECT a1.IDNUCLEO, a1.DATA FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 ON a2.IDANAG=a3.IDANAG WHERE a3.TIPOFAM like "T" AND a1.DATA like "'.$mese.'%" AND a1.IDSERVIZIO = '.$idservizio.' ORDER BY a2.NOMINATIVO';

    $dati = mysqli_query($conn, $sql); 		
		while ($row = mysqli_fetch_row($dati)) { $atab[$row[0]][$row[1]] = 1; $adata[] = $row[1]; }
		$adata = array_unique($adata); 
		sort ($adata);
		$solomese = substr($mese,4,2);
		 
		$output = '<table>';
		$output .= '<tr><td colspan="6" style="border: solid thin;">'.$nome_servizio.' '.$amese[substr($mese,4,2)].' '.$anno.'</td></tr>';
		$output .= '<tr><td></td></tr>';
		$atotdata = array(); $totale_completo = 0;
		$output .= '<tr>';
	    $output .= '<td style="border: solid thin;">Nominativo</td>';
		for ($g=1;$g<=$afm[$solomese];$g++)
		    {
			 $data = $mese.strzero($g,2);
			 $output .= '<td style="border: solid thin; text-align: center; width: 40px;">'.$g.'</td>';
			}
		//foreach ($adata as $data) { $output .= '<td style="border: solid thin; text-align: center;">'.ctod($data).'</td>'; }
		$output .= '<td style="border: solid thin; text-align: center;">Erogazioni</td>';
		$output .= '<td style="border: solid thin; text-align: center;">Numero componenti</td>';
		$output .= '<td style="border: solid thin; text-align: center;">Totale</td>';
		$output .= '</tr>';
		foreach ($atab as $idnucleo => $val)
		 {
		  $tot = 0;
		  $output .= '<tr>';
		  $output .= '<td style="border: solid thin;">'.trova_titolare($idnucleo).'</td>';
		  for ($g=1;$g<=$afm[$solomese];$g++)
		      {
			   $data = $mese.strzero($g,2);
				if (isset($atab[$idnucleo][$data])) 
				   { $output .= '<td style="border: solid thin; text-align: center;">X</td>'; $tot++; $atotdata[$data]++; } 
				else 
				   { $output .= '<td style="border: solid thin;">&nbsp;</td>'; }
			  }
		  $output .= '<td style="border: solid thin; text-align: center;">'.$tot.'</td>'; 
		  // aggiunta componenti famiglia
		  $sql2 = 'SELECT COUNT(*) FROM ca3_nucleo WHERE IDNUCLEO = '.$idnucleo.' AND (DATAFINE IS NULL OR DATAFINE like "")';
		  $dati2 = mysqli_query($conn, $sql2); 		
		  $row2 = mysqli_fetch_row($dati2);		  
		  $componenti = $row2[0];
		  $output .= '<td style="border: solid thin; text-align: center;">'.$componenti.'</td>'; 
		  $tot_anag = $tot * $componenti;
		  $output .= '<td style="border: solid thin; text-align: center;">'.$tot_anag.'</td>'; 
		  $totale_completo = $totale_completo + $tot_anag;
		  $output .= '</tr>'; 
		 }
		$tottot = 0; 
		$output .= '<tr>';
	    $output .= '<td style="border: solid thin; text-align: right;">Totale</td>';
	    for ($g=1;$g<=$afm[$solomese];$g++)
		    {
		     $data = $mese.strzero($g,2);
		     $output .= '<td style="border: solid thin; text-align: center;">'.$atotdata[$data].'</td>'; 
		     $tottot = $tottot + $atotdata[$data]; 
		    }
		$output .= '<td style="border: solid thin; text-align: center;">'.$tottot.'</td>';
		$output .= '<td style="border: solid thin; text-align: center;"></td>';
		$output .= '<td style="border: solid thin; text-align: center;">'.$totale_completo.'</td>';
		$output .= '</tr>';
		$output .= '</table>';
		
		$nomefile = 'presenze'.$mese.'_'.date('Ymd').'.xls'; 
		header("Content-Type: application/ms-excel");
		header('Content-Disposition:  attachment; filename='.$nomefile);

		echo $output;
		exit();
	   }
	   
    if (isset($_POST['elencobarcode']))
	   {
		// procedura stampa PDF
		define('FPDF_FONTPATH','font/');
		require('fpdf.php');
		$pdf=new FPDF();
		//$pdf = new FPDF('L','mm',array(85,55));
		//$pdf->Open();

		$pdf->SetTopMargin(18); 
		$pdf->SetLeftMargin(5); 
		$pdf->SetRightMargin(5); 

		$pdf->AddPage();

		  if ($tipel_sel == 'A')
		     {
		      $sql = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) WHERE a3.TIPOFAM like "T" AND a1.DATA like "'.$mese.'%" AND a1.IDSERVIZIO = '.$idservizio.' ORDER BY a2.NOMINATIVO';
			 } 
		  if ($tipel_sel == 'B')
		     {
		      $sql = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) WHERE a3.TIPOFAM like "T" AND a1.DATA like "'.$meseprima.'%" AND a1.IDSERVIZIO = '.$idservizio.' ORDER BY a2.NOMINATIVO';
			 } 
		  if ($tipel_sel == 'C')
		     {
			  $giornosette = date('Ymd', mktime(0, 0, 0, date('m'), date('d')-7, date('Y')));
		      $sql = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) WHERE a3.TIPOFAM like "T" AND a1.DATA >= "'.$giornosette.'" AND a1.IDSERVIZIO = '.$idservizio.' ORDER BY a2.NOMINATIVO'; 
			 } 
		  if ($tipel_sel == 'D')
		     {
			  $anno = substr($mese,0,4); $datascad = $mese.'01';
				   $sql = 'SELECT a1.IDNUCLEO, a2.NOMINATIVO FROM ca3_interventi_'.$anno.' as a1 INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 USING(IDANAG) WHERE a3.TIPOFAM like "T" AND a1.IDSERVIZIO = '.$idservizio.' AND a1.DECISIONE like "A" AND a1.DATADEC <= "'.date('Ymd').'" AND (a1.DATASCAD like "" OR a1.DATASCAD >= "'.$datascad.'")';
			 } 
		  if ($tipel_sel == 'E')
		     {
			  $giornosette = date('Ymd', mktime(0, 0, 0, date('m'), date('d')-7, date('Y')));
		      $sql = 'SELECT a1.IDNUCLEO, a2.NOMINATIVO, MIN(a1.DATA) FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) WHERE a3.TIPOFAM like "T" AND a1.IDSERVIZIO = '.$idservizio.' GROUP BY a1.IDNUCLEO ORDER BY a2.NOMINATIVO'; 
			 } 
		  if ($tipel_sel == 'X')
		     {
		      $sql = 'SELECT a1.IDNUCLEO, a3.NOMINATIVO FROM ca2_anag_dett as a1 INNER JOIN ca3_nucleo as a2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a3 USING(IDANAG) WHERE a1.IDCENTRO = '.$idcentro.' AND a2.TIPOFAM like "T" AND (a1.IN_CARICO_FINE IS NULL OR a1.IN_CARICO_FINE like "" OR a1.IN_CARICO_FINE >= "'.$anno.$mesechr.'01") ORDER BY a3.NOMINATIVO'; 
			 } 
		$dati = mysqli_query($conn,$sql); $k = 0; 
		while ($row = mysqli_fetch_row($dati))
		 {
		  if ($tipel_sel != 'E' OR ($tipel_sel == 'E' AND $row[2] >= $giornosette)) 
		     { 
				$idnucleo = $row[0];
			  
				$bc_idanag = strzero($idnucleo,6);
				$bc_nominativo = trim($row[1]);
				$bc_dtnasc = '00000000';
				if ($row[2]) { $bc_dtnasc = $row[2]; }

				$colorFront = new BCGColor(0, 0, 0);
				$colorBack = new BCGColor(255, 255, 255);

				// Barcode Part
				//tipo del bar cod
				$code = new BCGcode128();
				$code->setScale(2);
				$code->setColor($colorFront, $colorBack);

				// questa è la variabile a cui devi passare la stringa con i dati dello scritto

				$string = $bc_idanag.'*'.$bc_dtnasc;
				$code->parse($string);

				// Drawing Part
				$drawing = new BCGDrawing('barcodegen/codici/'.$bc_idanag.'.png', $colorBack);
				$drawing->setBarcode($code);
				$drawing->draw();

				// cambiare il formato del immagine se serve
				//header('Content-Type: image/png');
			/*
				// procedura per lo scaricamento e il salvataggio del file
					$nomefile = 'barcode_'.$bc_idanag.'.png'; 
					header('Content-Type: image/png');
					header('Content-Disposition: attachment; filename='.$nomefile);
			*/

				// utilizzare  il valore correlato al formato dell'immagine
				$drawing->finish(BCGDrawing::IMG_FORMAT_PNG);
				
				$h = 18 * $k + 14;
				$pdf->SetFont('arial','',16);
				$pdf->Image('barcodegen/codici/'.$bc_idanag.'.png',130,$h,70,15);
				
				$pdf->Cell(0,5,substr($bc_nominativo,0,30),0,1);
				
				$pdf->Ln(13);
				
				if ($k == 14) { $k = 0; $pdf->AddPage(); } else { $k++; }
			} 	
		  }
		  
		$pdf->Output();
		exit();
	   }

    if (isset($_POST['elencobarcode2']))
	   {
		// procedura stampa PDF
		define('FPDF_FONTPATH','font/');
		require('fpdf.php');
		$pdf=new FPDF();
		//$pdf = new FPDF('L','mm',array(85,55));
		//$pdf->Open();

		$pdf->SetTopMargin(18); 
		$pdf->SetLeftMargin(5); 
		$pdf->SetRightMargin(5); 

		$pdf->AddPage();

		  if ($tipel_sel == 'A')
		     {
		      $sql = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) WHERE a3.TIPOFAM like "T" AND a1.DATA like "'.$mese.'%" AND a1.IDSERVIZIO = '.$idservizio.' ORDER BY a2.NOMINATIVO';
			 } 
		  if ($tipel_sel == 'B')
		     {
		      $sql = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) WHERE a3.TIPOFAM like "T" AND a1.DATA like "'.$meseprima.'%" AND a1.IDSERVIZIO = '.$idservizio.' ORDER BY a2.NOMINATIVO';
			 } 
		  if ($tipel_sel == 'C')
		     {
			  $giornosette = date('Ymd', mktime(0, 0, 0, date('m'), date('d')-7, date('Y')));
		      $sql = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) WHERE a3.TIPOFAM like "T" AND a1.DATA >= "'.$giornosette.'" AND a1.IDSERVIZIO = '.$idservizio.' ORDER BY a2.NOMINATIVO'; 
			 } 
		  if ($tipel_sel == 'D')
		     {
			  $anno = substr($mese,0,4); $datascad = $mese.'01';
				   $sql = 'SELECT a1.IDNUCLEO, a2.NOMINATIVO FROM ca3_interventi_'.$anno.' as a1 INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 USING(IDANAG) WHERE a3.TIPOFAM like "T" AND a1.IDSERVIZIO = '.$idservizio.' AND a1.DECISIONE like "A" AND a1.DATADEC <= "'.date('Ymd').'" AND (a1.DATASCAD like "" OR a1.DATASCAD >= "'.$datascad.'")';
			 } 
		  if ($tipel_sel == 'E')
		     {
			  $giornosette = date('Ymd', mktime(0, 0, 0, date('m'), date('d')-7, date('Y')));
		      $sql = 'SELECT a1.IDNUCLEO, a2.NOMINATIVO, MIN(a1.DATA) FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) WHERE a3.TIPOFAM like "T" AND a1.IDSERVIZIO = '.$idservizio.' GROUP BY a1.IDNUCLEO ORDER BY a2.NOMINATIVO'; 
			 } 
		  if ($tipel_sel == 'X')
		     {
		      $sql = 'SELECT a1.IDNUCLEO, a3.NOMINATIVO FROM ca2_anag_dett as a1 INNER JOIN ca3_nucleo as a2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a3 USING(IDANAG) WHERE a1.IDCENTRO = '.$idcentro.' AND a2.TIPOFAM like "T" AND (a1.IN_CARICO_FINE IS NULL OR a1.IN_CARICO_FINE like "" OR a1.IN_CARICO_FINE >= "'.$anno.$mesechr.'01") ORDER BY a3.NOMINATIVO'; 
			 } 
		$dati = mysqli_query($conn,$sql); $k = 0; 
		while ($row = mysqli_fetch_row($dati))
		 {
		  if ($tipel_sel != 'E' OR ($tipel_sel == 'E' AND $row[2] >= $giornosette)) 
		     { 
				$idnucleo = $row[0];
			  
				$bc_idanag = strzero($idnucleo,6);
				$bc_nominativo = trim($row[1]);
				$bc_dtnasc = '00000000';
				if ($row[2]) { $bc_dtnasc = $row[2]; }

				$colorFront = new BCGColor(0, 0, 0);
				$colorBack = new BCGColor(255, 255, 255);

				// Barcode Part
				//tipo del bar cod
				$code = new BCGcode128();
				$code->setScale(2);
				$code->setColor($colorFront, $colorBack);

				// questa è la variabile a cui devi passare la stringa con i dati dello scritto

				$string = $bc_idanag.'*'.$bc_dtnasc;
				$code->parse($string);

				// Drawing Part
				$drawing = new BCGDrawing('barcodegen/codici/'.$bc_idanag.'.png', $colorBack);
				$drawing->setBarcode($code);
				$drawing->draw();

				// cambiare il formato del immagine se serve
				//header('Content-Type: image/png');
			/*
				// procedura per lo scaricamento e il salvataggio del file
					$nomefile = 'barcode_'.$bc_idanag.'.png'; 
					header('Content-Type: image/png');
					header('Content-Disposition: attachment; filename='.$nomefile);
			*/

				// utilizzare  il valore correlato al formato dell'immagine
				$drawing->finish(BCGDrawing::IMG_FORMAT_PNG);
				
				$h = 31 * $k + 14;
				$pdf->SetFont('arial','',16);
				$pdf->Image('barcodegen/codici/'.$bc_idanag.'.png',130,$h,70,15);
				
				$pdf->Cell(0,5,substr($bc_nominativo,0,30),0,1);
				
				$pdf->Ln(26);
				
				if ($k == 8) { $k = 0; $pdf->AddPage(); } else { $k++; }
			}	
		  }
		  
		$pdf->Output();
		exit();
	   }
   }   

if ($azione == 'importa')   
   {
    $idservizio = $_POST['idservizio'];
	
	$output .= '<form action="?azione=salva_importazione" method="post">';
	$output .= '<input type="hidden" name="idservizio" value="'.$idservizio.'">';
	$output .= '<table border="0" width="98%" cellpadding="8" style="margin: 30px 0 0 10px; border: solid;">';
	$adate_servizio = '';
	$sql2 = 'SELECT * FROM ca3_servizi WHERE IDSERVIZIO = '.$idservizio;
	$dati2=mysqli_query($conn,$sql2);  
	$row2=mysqli_fetch_assoc($dati2);
  
	$output .= '<tr bgcolor="#dddddd">';
	$output .= '<td valign="top" width="40%" style="border-bottom: solid 1px;">';
	$output .= 'Diocesi di '.trova_diocesi($row2['IDDIOCESI']).'<br>';
	$output .= trova_centro($row2['IDCENTRO']);
	$output .= '</td>';
	$output .= '<td valign="top" width="60%" style="border-bottom: solid 1px;">';
	$output .= '<b>'.$atipo_s[$row2['TIPO']].'</b>';
	if ($row2['NOME']) { $output .= '<br>'.$row2['NOME']; }
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr>';
	$output .= '<td valign="top" colspan="2" style="border-bottom: solid 1px; text-align: center;">';
		
		$output .= '<img src="images/facsimile_excel_2.png" style="width: 40%; padding: 10px; border: solid thin blue;">';
		
	$output .= '</td>';
	$output .= '</tr>';

	$output .= '<tr>';
	$output .= '<td valign="top" colspan="2" style="border-bottom: solid 1px; line-height: 1.3em;">';
	$output .= '<div style="padding: 5px 0 10px 0; font-weight: bold;">Osserva l&rsquo;esempio qui sopra<br>Effettua un copia-incolla della <span style="background-color: yellow;">parte gialla</span> della tabella Excel (senza le intestazioni) e clicca su Procedi</div>';
	$output .= '<textarea name="tabella" style="width: 99%; height: 400px;"></textarea>';	
	$output .= '</td>';
	$output .= '</tr>';
	
	$output .= '<tr style="border-bottom: solid; background-color: #dddddd;">';
	$output .= '<td colspan="2" style="text-align: right; padding: 12px 20px 12px 0;">';
	$output .= '<input type="submit" value="Procedi" />'; 
	$output .= '</td>'; 
	$output .= '</tr>'; 
	$output .= '</table>';
	$output .= '</form>';
   }	   

if ($azione == 'salva_importazione')   
   {
    $idservizio = $_POST['idservizio']; 

	$output .= '<table border="0" width="98%" cellpadding="8" style="margin: 20px 0 0 10px; border: solid;">';
	$sql2 = 'SELECT * FROM ca3_servizi WHERE IDSERVIZIO = '.$idservizio;
	$dati2=mysqli_query($conn,$sql2);  
	$row2=mysqli_fetch_assoc($dati2);
	$idcentro = $row2['IDCENTRO'];
  
	$output .= '<tr bgcolor="#dddddd">';
	$output .= '<td valign="top" width="30%" style="border-bottom: solid 1px;">';
	$output .= 'Diocesi di '.trova_diocesi($row2['IDDIOCESI']).'<br>';
	$output .= trova_centro($row2['IDCENTRO']);
	$output .= '</td>';
	$output .= '<td valign="top" width="70%" style="border-bottom: solid 1px;">';
	$output .= '<b>'.$atipo_s[$row2['TIPO']].'</b>';
	if ($row2['NOME']) { $output .= '<br>'.$row2['NOME']; }
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '</table>';	 
	
	if (!empty($_POST['tabella']))
	   {
		$output .= '<table border="0" width="98%" cellpadding="8" style="margin: 30px 0 0 10px; border: solid;">';
	    $output .= '<tr bgcolor="#eeeeee">';
	    $output .= '<td width="10%" align="center"><b>Pratica</b></td>';
	    $output .= '<td width="25%"><b>Nominativo acquisito</b></td>';
	    $output .= '<td width="25%"><b>Nominativo in archivio</b></td>';
	    $output .= '<td width="15%" align="center"><b>Data passaggio</b></td>';
	    $output .= '<td width="25%"><b>Esito acquisizione</b></td>';
	    $output .= '</tr>'; 
		
		$atabella = EXPLODE("\r\n", trim($_POST['tabella'])); 
		foreach ($atabella as $riga) 
		 {  
		  $ariga = EXPLODE("\t", $riga); 
		  if (!empty($ariga[0]) AND !empty($ariga[1]) AND !empty($ariga[2])) 
		     {
			  $pratica = $ariga[0];
			  $nominativo_acquisito = $ariga[1]; 
			  $data = substr($ariga[2],6,4).substr($ariga[2],3,2).substr($ariga[2],0,2); 
			  $nominativo_database = '';
			  $sql = 'SELECT t1.IDNUCLEO, t3.NOMINATIVO, t3.IDANAG FROM ca3_nucleo as t1 INNER JOIN ca2_anag_dett as t2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as t3 USING(IDANAG) WHERE t1.TIPOFAM like "T" AND t2.NUMPRA like "'.$pratica.'" AND t2.IDCENTRO = '.$idcentro.' AND (t2.IN_CARICO_FINE IS NULL OR t2.IN_CARICO_FINE like "")';
			  $dati = mysqli_query($conn, $sql);
			  if (mysqli_num_rows($dati) == 0) 
				 { $esito = 'Numero pratica inesistente'; }
			  else
				 {
				  $row = mysqli_fetch_row($dati);
				  $idnucleo = $row[0]; $nominativo_database = $row[1]; $idanag = $row[2]; 
				  $anno = substr($data,0,4);
			  
				  $sql_ver = 'SELECT IDDETT FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND IDNUCLEO = '.$idnucleo.' AND DATA like "'.$data.'"';
				  $dati_ver = mysqli_query($conn, $sql_ver);
				  if (mysqli_num_rows($dati_ver) == 0)
					 {
					  $note = 'Importazione massiva';
					  $tipo = ''; if ($data > date('Ymd')) { $tipo = 'P'; }
					  $isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, TIPO, IDNUCLEO, IDANAG, DATA, NOTE) VALUES('.$idservizio.', "'.$tipo.'", '.$idnucleo.', '.$idanag.', "'.$data.'", "'.$note.'")';
					  mysqli_query($conn, $isql);
					  $esito = 'Importazione effettuata';
					 } else { $esito = 'Registrazione gi&agrave; presente'; } 
				  
				  agglog($azione,'servizi_mas','idnucleo='.$idnucleo);
				  aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
				  
				  $output .= '<tr bgcolor="#fff">';
				  $output .= '<td align="center">'.$pratica.'</td>';
				  $output .= '<td >'.$nominativo_acquisito.'</td>';
				  $output .= '<td >'.$nominativo_database.'</td>';
				  $output .= '<td align="center">'.ctod($data).'</td>';
				  if ($esito != 'Importazione effettuata')
					 { $output .= '<td style="color: red;">'.$esito.'</td>'; }
				  else	 
					 { $output .= '<td style="color: blue;">'.$esito.'</td>'; }
				  $output .= '</tr>'; 
				 }
			  }	
		  else 
		      { 
			   $output .= '<tr bgcolor="#fff">';
			   $output .= '<td colspan="4" style="text-align: center;">*** ';
			   $output .= $ariga[0].' '.$ariga[1];
			   $output .= ' ***</td>';
			   $output .= '<td style="color: red;">Dati mancanti</td>'; 
			   $output .= '</tr>'; 
			  }  
		 } 
		$output .= '</table>'; 
	   }	 
	   
	$output .= '<div style="padding: 12px; margin-top: 15px;"><a href="?idservizio='.$idservizio.'" style="background-color: #660000; color: white; padding: 6px; cursor: pointer; font-size: 11px;">Torna al calendario</a></div>'; 
   }	


// fine ex matriosca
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