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
$idcambiamento = 0;
if (isset($_GET['idcambiamento'])) { $idcambiamento = filter_input (INPUT_GET, 'idcambiamento', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcambiamento'])) { $idcambiamento = filter_input (INPUT_POST, 'idcambiamento', FILTER_SANITIZE_NUMBER_INT); }

$chiusa = 'N';
$sql = 'SELECT IN_CARICO_FINE, IN_CARICO FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro; 
$dati = mysqli_query($conn, $sql);
$row = mysqli_fetch_row($dati);
if ($row[0] AND $row[0] < date('Ymd')) { $chiusa = 'S'; $data_chiusura = $row[0]; }
$intpagina .= ' <span style="color: red; font-weight: bold;">'.trova_titolare($idnucleo).'</span> ['.strzero($idnucleo,6).'] - Progetti di accompagnamento';
if ($chiusa == 'S') 
   { 
	$intpagina .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($data_chiusura).'</span></div>';
   }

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

$arisposta = array(1,2,3,4,5,6,7,8,9,10);

$output = '';


if ($azione != 'form' AND $azione != 'form_camb' AND ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N')
   {  
	$output .= '<table border="0" width="98%" cellpadding="4" align="center" rules="rows" style="margin-top: 20px; border: solid;">';
	$output .= '<tr bgcolor="#dddddd"><td valign="top" style="padding: 12px; font-weight: bold; color: #660000; font-size: 1.2em;">';
	$output .= '<span style="float: right; font-size: .8em; line-height: 1.5em;">';
	$output .= '<a href="?azione=form_camb&idnucleo='.$idnucleo.'&idcentro='.$idcentro.'" style="text-decoration: underline;">Inserisci test di disponibilit&agrave; al cambiamento</a>';
	$output .= '<br>';
	$output .= '<a href="?azione=form&idnucleo='.$idnucleo.'&idcentro='.$idcentro.'" style="text-decoration: underline;">Inserisci progetto</a>';
	$output .= '</span>';
	$output .= '</td></tr>'; 
	$output .= '</table>';
   }
	
if ($azione == 'elenco')
   { 
    $output .= '<table border="0" width="50%" cellpadding="8" rules="rows" style="margin: 20px 0 0 10px; border: solid;">';
	
	$sql = 'SELECT * FROM sai_cambiamento WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAQUEST DESC'; 
	$dati = mysqli_query($conn, $sql); 
	
	if (mysqli_num_rows($dati) == 0) 
	   { 
	    $output .= '<tr><td style="padding: 10px 0 10px 12px;">Nessun test di disponibilit&agrave; al cambiamento presente in archivio</td></tr>'; 
	   }
	else   
	   { 
		$output.='<tr bgcolor="#dddddd">';
		$output.='<td colspan="4"><b>Test di disponibilit&agrave; al cambiamento</b></td>';
		$output.='</tr>';
		$output.='<tr bgcolor="#dddddd">';
		$output.='<td width="35%" align="center"><b>Data test</b></td>';
		$output.='<td width="30%" align="center"><b>Risposte</b></td>';
		$output.='<td width="30%" align="center"><b>Valutazione</b></td>';
		$output.='<td width="5%"></td>';
		$output.='</tr>';
	   }
	   
	while ($row = mysqli_fetch_assoc($dati)) 
	     {
		  $idcambiamento = $row['IDCAMBIAMENTO'];
		  $nrisp = 0;
		  for ($k=1;$k<=6;$k++) { if ($row['ITEM'.$k]) { $nrisp++; } }
		  $output .= '<tr bgcolor="#ffffff">';
		  $output .= '<td align="center">'.ctod($row['DATAQUEST']).'</td>';
		  $output .= '<td align="center">'.$nrisp.' su 6</td>';
		  $output .= '<td align="center">'.$row['RISULTATO'].'</td>';
		  $output .= '<td align="center">';
		  $output .= '<a href="?azione=form_camb&idcambiamento='.$idcambiamento.'&idnucleo='.$idnucleo.'&idcentro='.$idcentro.'"><img src="images/arrow_dx.png" style="width: 20px;" title="Visualizza o aggiorna test cambiamento"></a>';
		  $output .= '</td>';	 
		  $output .= '</tr>';
		 }
	$output.='</table>';
   
    $output .= '<table border="0" width="98%" cellpadding="8" align="center" rules="rows" style="margin-top: 20px; border: solid;">';
	
	$sql = 'SELECT * FROM sai_progetti WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAINIZ DESC'; 
	$dati = mysqli_query($conn, $sql); 
	
	if (mysqli_num_rows($dati) == 0) 
	   { 
	    $output .= '<tr><td colspan="4" style="padding: 10px 0 10px 12px;">Nessun progetto di accompagnamento presente in archivio</td></tr>'; 
	   }
	else   
	   { 
		$output.='<tr bgcolor="#dddddd">';
		$output.='<td width="65%"><b>Breve descrizione</b></td>';
		$output.='<td width="30%" style="border-left: solid thin;"><b>Periodo e stato progetto</b></td>';
		$output.='<td width="5%"></td>';
		$output.='</tr>';
	   }
	   
	while ($row = mysqli_fetch_assoc($dati)) 
	     {
		  $output .= '<tr bgcolor="#ffffff">';
		  $output .= '<td valign="top">'.nl2br($row['ABSTRACT']).'</td>';
		  $output .= '<td valign="top" style="border-left: solid thin;">';
		  //$output .= 'Anno realizzazione : '.$row['ANNOSAI'].'<br>'; 
		  $output .= 'Data avvio : '.ctod($row['DATAINIZ']).'<br>'; 
		  if ($row['DATAFINE']) { $output .= 'Data chiusura : '.ctod($row['DATAFINE']).'<br>'; }
		  $output .= 'Aggiornamento : '.ctod($row['DATAAGG']).'<br>';
		  if ($row['VALUT6']) { $output .= 'Valutazione complessiva : '.$arisval['6'][$row['VALUT6']]; }
		  //$output .= '<b>'.$aapprovato[$row['APPROVATO']].'</b>';
		  $output .= '</td>';
		  $output .= '<td align="center" valign="top">';
		  $output .= '<a href="?azione=form&idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&idprogetto='.$row['IDPROGETTO'].'"><img src="images/arrow_dx.png" border="0" title="Visualizza o aggiorna scheda progetto" height="25"></a>';	 
		  $output .= '</td>';
		  $output .= '</tr>';
		 }
	$output.='</table>';
   }   

if ($azione == 'form')
   { 
	$idprogetto = filter_input (INPUT_GET, 'idprogetto', FILTER_SANITIZE_NUMBER_INT);
	
    $output .= '<form id="info" name="info" action="?azione=salva" method="post">';
    $output .= '<table border="0" width="98%" cellpadding="8" align="center" rules="rows" style="margin-top: 20px; border: solid; line-height: 1.5em;">';
	$storia = ''; $risorse_presenti = ''; $abstract = '';
	$obiettivo1 = ''; $obiettivo2 = ''; $obiettivo3 = ''; 
	$risorse_cda = ''; $risorse_ext = ''; $note = '';
	$progetto_finito = 'N'; 
	if ($idprogetto > 0)
	   {
		$sql='SELECT * FROM sai_progetti WHERE IDPROGETTO = '.$idprogetto;
		$dati=mysqli_query($conn, $sql);
		$row=mysqli_fetch_assoc($dati);
		$idnucleo = $row['IDNUCLEO'];
		$idcentro = $row['IDCENTRO'];
		$datainiz = $row['DATAINIZ'];
		$storia = $row['STORIA']; 
		$risorse_presenti = $row['RISORSE_PRESENTI']; 
		$abstract = $row['ABSTRACT'];
		$obiettivo1 = $row['OBIETTIVO1']; $obiettivo2 = $row['OBIETTIVO2']; $obiettivo3 = $row['OBIETTIVO3']; 
		$risorse_cda = $row['RISORSE_CDA']; 
		$risorse_ext = $row['RISORSE_EXT']; 
		$note = $row['NOTE']; 
		
		if ($row['DATAFINE'] AND $row['DATAFINE'] < date('Ymd')) { $progetto_finito = 'S'; }
		$output .= '<input type="hidden" name="idprogetto" value="'.$idprogetto.'">';
		$output .= '<tr bgcolor="#dddddd"><td style="padding: 12px; font-weight: bold; color: #660000; font-size: 1.2em;">Visualizzazione o aggiornamento progetto';
		$output .= '<span style="float: right;">';
		$output .= '<a href="?azione=stampa&idprogetto='.$row['IDPROGETTO'].'" target="_blank"><img src="images/print_f2.png" style="width: 25px;" title="Stampa progetto"></a>';
		if ($_SESSION['livop'] == 3 AND $progetto_finito == 'N')
		   {
		    $output .= '<a onClick="return confirm(\'Confermi la cancellazione del progetto?\')" href="?azione=cancella&idprogetto='.$row['IDPROGETTO'].'" style="margin-left: 5px;"><img src="images/cancel_f2.png" style="width: 25px;" title="Elimina progetto"></a>';
		   }
		$output .= '</span>';
		$output .= '</td></tr>';
	   }
	else
       {	
		$datainiz = date('Ymd');
		$output .= '<tr bgcolor="#dddddd"><td style="padding: 12px; font-weight: bold; color: #660000; font-size: 1.2em;">Inserimento progetto';
		$output .= '<div style="font-size: 10px; color: red; font-style: italic; font-weight: normal;">ATTENZIONE! Effettuare un <b>Salva i dati e prosegui</b> almeno ogni 15 minuti al fine di non perdere il testo inserito</div>';
		$output .= '</td></tr>';
	   }	
	
	$nominativo = trova_titolare($idnucleo);

	$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';

    $output .= '<tr><td style="background-color: #fff;">';
    $output .= 'Data inizio progetto : ';
	$output .= '<input type="date" id="datainiz" name="datainiz" value="'.gma_new($datainiz).'" style="width: 150px;">';
	if ($idprogetto > 0)
	   {
		$output .= ' - Data fine progetto : ';   
	    $output .= '<input type="date" id="datafine" name="datafine" value="'.gma_new($row['DATAFINE']).'" maxlength="8" style="width: 150px;">';
		$output .= ' - Ultimo aggiornamento : '.ctod($row['DATAAGG']);   
		if ($_SESSION['livop'] == 3 AND $chiusa == 'N' AND $row['DATAFINE'] AND $row['DATAFINE'] < date('Ymd'))
		   {
			$output .= '<span style="float: right;">';
			$output .= '<a href="?azione=riattiva&idprogetto='.$idprogetto.'" style="text-decoration: underline;">Riattiva aggiornamento progetto</a>';
			$output .= '</span>';
		   }
	   }	
    $output .= '</td></tr>'; 
	
    $output .= '<tr><td style="background-color: #ddd; font-weight: bold;">';
    $output .= 'La storia';
    $output .= '</td></tr>'; 
    $output .= '<tr><td style="background-color: #fff;">';
	$output .= '<textarea name="storia" style="width: 98%; height: 250px;">'.$storia.'</textarea>';
    $output .= '</td></tr>'; 
	if ($_SESSION['livop'] == 3 AND $chiusa == 'N' AND $progetto_finito == 'N')
	   {		
		$output .= '<tr bgcolor="#ffffff">';
		$output .= '<td colspan="2" style="border-top: solid thin; border-bottom: solid thin;">';
		$output .= '<input type="submit" name="avanti" value="Salva i dati e prosegui">';
		$output .= '&nbsp;';
		$output .= '<input type="submit" name="fine" value="Salva i dati e concludi">';
		$output .= '</td>';
		$output .= '</tr>';
	   } 	
	
    $output .= '<tr><td style="background-color: #ddd; font-weight: bold;">';
    $output .= 'Capacit&agrave; e risorse iniziali della famiglia o della persona';
    $output .= '</td></tr>'; 
    $output .= '<tr><td style="background-color: #fff;">';
	$output .= '<textarea name="risorse_presenti" style="width: 98%; height: 150px;">'.$risorse_presenti.'</textarea>';
    $output .= '</td></tr>'; 
	if ($_SESSION['livop'] == 3 AND $chiusa == 'N' AND $progetto_finito == 'N')
	   {		
		$output .= '<tr bgcolor="#ffffff">';
		$output .= '<td colspan="2" style="border-top: solid thin; border-bottom: solid thin;">';
		$output .= '<input type="submit" name="avanti" value="Salva i dati e prosegui">';
		$output .= '&nbsp;';
		$output .= '<input type="submit" name="fine" value="Salva i dati e concludi">';
		$output .= '</td>';
		$output .= '</tr>';
	   } 	

    $output .= '<tr><td style="background-color: #ddd; font-weight: bold;">';
    $output .= 'Breve descrizione del progetto';
    $output .= '</td></tr>'; 
    $output .= '<tr><td style="background-color: #fff;">';
	$output .= '<textarea name="abstract" style="width: 98%; height: 250px;">'.$abstract.'</textarea>';
    $output .= '</td></tr>'; 
	if ($_SESSION['livop'] == 3 AND $chiusa == 'N' AND $progetto_finito == 'N')
	   {		
		$output .= '<tr bgcolor="#ffffff">';
		$output .= '<td colspan="2" style="border-top: solid thin; border-bottom: solid thin;">';
		$output .= '<input type="submit" name="avanti" value="Salva i dati e prosegui">';
		$output .= '&nbsp;';
		$output .= '<input type="submit" name="fine" value="Salva i dati e concludi">';
		$output .= '</td>';
		$output .= '</tr>';
	   } 	
	
    $output .= '<tr><td style="background-color: #ddd; font-weight: bold;">';
    $output .= 'Obiettivi da raggiungere e azioni previste/effettuate';
    $output .= '</td></tr>'; 
    $output .= '<tr><td style="background-color: #fff;">';
	$output .= '<div style="font-weight: bold; margin: 0 0 10px 0; font-size: 16px;">#1</div>';
	$output .= '<textarea name="obiettivo1" style="width: 98%; height: 120px;">'.$obiettivo1.'</textarea>';
	$output .= '<div style="font-weight: bold; margin: 10px 0 10px 0; font-size: 16px;">#2</div>';
	$output .= '<textarea name="obiettivo2" style="width: 98%; height: 120px;">'.$obiettivo2.'</textarea>';
	$output .= '<div style="font-weight: bold; margin: 10px 0 10px 0; font-size: 16px;">#3</div>';
	$output .= '<textarea name="obiettivo3" style="width: 98%; height: 120px;">'.$obiettivo3.'</textarea>';
    $output .= '</td></tr>'; 
	if ($_SESSION['livop'] == 3 AND $chiusa == 'N' AND $progetto_finito == 'N')
	   {		
		$output .= '<tr bgcolor="#ffffff">';
		$output .= '<td colspan="2" style="border-top: solid thin; border-bottom: solid thin;">';
		$output .= '<input type="submit" name="avanti" value="Salva i dati e prosegui">';
		$output .= '&nbsp;';
		$output .= '<input type="submit" name="fine" value="Salva i dati e concludi">';
		$output .= '</td>';
		$output .= '</tr>';
	   } 	
	
    $output .= '<tr><td style="background-color: #ddd; font-weight: bold;">';
    $output .= 'Risorse del Centro di Ascolto previste/utilizzate';
    $output .= '</td></tr>'; 
    $output .= '<tr><td style="background-color: #fff;">';
	$output .= '<textarea name="risorse_cda" style="width: 98%; height: 120px;">'.$risorse_cda.'</textarea>';
    $output .= '</td></tr>'; 

    $output .= '<tr><td style="background-color: #ddd; font-weight: bold;">';
    $output .= 'Risorse esterne e soggetti attuatori previsti/utilizzati';
    $output .= '</td></tr>'; 
    $output .= '<tr><td style="background-color: #fff;">';
	$output .= '<textarea name="risorse_ext" style="width: 98%; height: 120px;">'.$risorse_ext.'</textarea>';
    $output .= '</td></tr>'; 

    $output .= '<tr><td style="background-color: #ddd; font-weight: bold;">';
    $output .= 'Annotazioni conclusive';
    $output .= '</td></tr>'; 
    $output .= '<tr><td style="background-color: #fff;">';
	$output .= '<textarea name="note" style="width: 98%; height: 150px;">'.$note.'</textarea>';
    $output .= '</td></tr>'; 
	if ($_SESSION['livop'] == 3 AND $chiusa == 'N' AND $progetto_finito == 'N')
	   {		
		$output .= '<tr bgcolor="#ffffff">';
		$output .= '<td colspan="2" style="border-top: solid thin; border-bottom: solid thin;">';
		$output .= '<input type="submit" name="avanti" value="Salva i dati e prosegui">';
		$output .= '&nbsp;';
		$output .= '<input type="submit" name="fine" value="Salva i dati e concludi">';
		$output .= '</td>';
		$output .= '</tr>';
	   } 	

    $output .= '<tr><td style="background-color: #ddd; font-weight: bold;">';
    $output .= 'Rendicontazione spese';
    $output .= '</td></tr>'; 
    $output .= '<tr><td style="background-color: #fff;">';
		$output .= '<table width="98%" cellpadding="8" align="center" style="border: solid thin red; padding: 5px;">';
        $output .= '<tr style="background-color: #ddd;">';
		$output .= '<td style="text-align: center; width: 15%;">Data</td>';
		$output .= '<td style="text-align: center; width: 70%;">Descrizione</td>';
		$output .= '<td style="text-align: center; width: 15%;">Importo</td>';
		$output .= '</tr>';	
		$k = 1;
		if ($idprogetto > 0)
		   {
			$sql2 = 'SELECT * FROM sai_spese WHERE IDPROGETTO = '.$idprogetto.' ORDER BY IDSPESA';
			$dati2 = mysqli_query($conn, $sql2);
			while ($row2 = mysqli_fetch_assoc($dati2))
			 {
			  $output .= '<tr>';	 
			  $output .= '<td valign="top" style="text-align: center; border-bottom: solid thin red;">';
			  $output .= '<input type="date" id="datareg_'.strzero($k,2).'" name="datareg_'.strzero($k,2).'" value="'.gma_new($row2['DATAREG']).'" style="width: 150px;">';
			  $output .= '</td>';
			  $output .= '<td valign="top" style="border-bottom: solid thin red;">';
			  $output .= '<textarea name="descrizione_'.strzero($k,2).'" style="width: 98%; height: 60px;">'.$row2['DESCRIZIONE'].'</textarea>';
			  $output .= '</td>';
			  $output .= '<td valign="top" style="text-align: center; border-bottom: solid thin red;">';
			  $output .= '<input type="text" name="importo_'.strzero($k,2).'" value="'.$row2['IMPORTO'].'" style="width: 100px; text-align: right;">';
			  $output .= '</td>';
			  $output .= '</tr>';	 
			  $k++;
			 }	
		   }
		for ($j=$k;$j<$k+5;$j++) 
		    {
			  $output .= '<tr>';	 
			  $output .= '<td valign="top" style="text-align: center; border-bottom: solid thin red;">';
			  $output .= '<input type="date" id="datareg_'.strzero($j,2).'" name="datareg_'.strzero($j,2).'" style="width: 150px;" maxlength="8">';
			  $output .= '</td>';
			  $output .= '<td valign="top" style="border-bottom: solid thin red;">';
		      $output .= '<textarea name="descrizione_'.strzero($j,2).'" style="width: 98%; height: 60px;"></textarea>';
			  $output .= '</td>';
			  $output .= '<td valign="top" style="text-align: center; border-bottom: solid thin red;">';
			  $output .= '<input type="text" name="importo_'.strzero($j,2).'" style="width: 100px; text-align: right;">';
			  $output .= '</td>';
			  $output .= '</tr>';	 
			}
	    $output .= '</table>';
    $output .= '</td></tr>'; 
	
	if ($_SESSION['livop'] == 3 AND $chiusa == 'N' AND $progetto_finito == 'N')
	   {		
		$output .= '<tr bgcolor="#ffffff">';
		$output .= '<td colspan="2" style="border-top: solid thin; border-bottom: solid thin;">';
		$output .= '<input type="submit" name="avanti" value="Salva i dati e prosegui">';
		$output .= '&nbsp;';
		$output .= '<input type="submit" name="fine" value="Salva i dati e concludi">';
		$output .= '</td>';
		$output .= '</tr>';
	   } 	

	if ($idprogetto > 0)
	   {
		$output .= '<tr><td style="background-color: #ddd; font-weight: bold;">';
		$output .= 'Domande di autovalutazione';
		$output .= '</td></tr>'; 
		$output .= '<tr><td style="background-color: #fff;">';
			$output .= '<table width="98%" cellpadding="12" align="center">';
			foreach ($adomval as $step => $domanda)
			 {
			  $output .= '<tr>';
			  $output .= '<td width="30%" valign="top" style="border-bottom: solid thin;">'.$domanda.'</td>';
			  $output .= '<td width="70%" valign="top" style="border-bottom: solid thin;">';
			  if ($step < 6)
				 {
				  foreach ($arisval[$step] as $key => $val)
				   {
					$str = ''; if (strstr($row['VALUT'.$step],"$key")) { $str = 'checked'; }
					$output .= '<input type="checkbox" name="valut'.$step.'_'.$key.'" '.$str.'> '.$val;
					$output .= '<br>';
				   }
				 }
			  else 			 
				 {
				  foreach ($arisval[$step] as $key => $val)
				   {
					$str = ''; if ($row['VALUT'.$step] == $key) { $str = 'checked'; }
					$output .= '<input type="radio" name="valut'.$step.'" value="'.$key.'" '.$str.'> '.$val;
					$output .= '<br>';
				   }
				 }
			  $output .= '</td>';
			  $output .= '</tr>';
			 } 
			$output .= '</table>';
		$output .= '</td></tr>'; 

		if ($_SESSION['livop'] == 3 AND $chiusa == 'N' AND $progetto_finito == 'N')
		   {		
			$output .= '<tr bgcolor="#ffffff">';
			$output .= '<td colspan="2" style="border-top: solid thin; border-bottom: solid thin;">';
			$output .= '<input type="submit" name="avanti" value="Salva i dati e prosegui">';
			$output .= '&nbsp;';
			$output .= '<input type="submit" name="fine" value="Salva i dati e concludi">';
			$output .= '</td>';
			$output .= '</tr>';
		   } 	
	   }
    $output .= '</table>'; 
    $output .= '</form>';
   }

if ($azione == 'form_camb')
   {
    // aggiornamento schede test cambiamento
    $output .= '<form id="info" name="info" action="?azione=salva_camb" method="post">';
    $output .= '<table width="100%" cellpadding="8" align="center" style="margin-top: 20px; border: solid; line-height: 1.5em;">';
	$output .= '<tr><td style="padding: 12px; font-weight: bold; color: #660000; font-size: 1.2em; background-color: #ddd; border-bottom: solid black;">Questionario test di disponibilit&agrave; al cambiamento</td></tr>';
	$item1 = ''; $item2 = ''; $item3 = ''; 
	$item4 = ''; $item5 = ''; $item6 = ''; 
	if ($idcambiamento > 0)
	   {
		$sql='SELECT * FROM sai_cambiamento WHERE IDCAMBIAMENTO = '.$idcambiamento;
		$dati=mysqli_query($conn, $sql);
		$row=mysqli_fetch_assoc($dati);
		$idnucleo = $row['IDNUCLEO'];
		$idcentro = $row['IDCENTRO'];
		$dataquest = $row['DATAQUEST'];
		$item1 = $row['ITEM1'];
		$item2 = $row['ITEM2'];
		$item3 = $row['ITEM3'];
		$item4 = $row['ITEM4'];
		$item5 = $row['ITEM5'];
		$item6 = $row['ITEM6'];
		$output .= '<input type="hidden" name="idcambiamento" value="'.$idcambiamento.'">';
	   }
	else
       {	
		$dataquest = date('Ymd');
        $output .= '<tr style="border-bottom: solid;"><td style="background-color: #FFB6C1; padding: 20px; font-style: italic; line-height: 1.8;">';
		$output .= '<b>Prima di iniziare il test</b>';
		$output .= '<ul>';
        $output .= '<li>Il destinatario/I &egrave; stato adeguatamente ascoltato circa lo stato di disagio/difficolt&agrave;?</li>';
		$output .= '<li>Gli &egrave; stato chiesto se disponibile a partecipare attivamente alla progettazione?</li>';
		$output .= '<li>Si sono individuati gli attori che potrebbero assumere un ruolo attivo in merito alle aree problematiche del progetto?</li>';
		$output .= '<li>Si &egrave; tenuto conto di cosa il destinatario non pu&ograve; o non &egrave; in grado di fare?</li>';
		$output .= '<li>Si &egrave; ristrutturato il "problema" in modo chiaro e preciso, tanto da aiutare il destinatario a vedere la possibile trasformazione del problema in opportunit&agrave; e limitarne la sfera di influenza?</li>';
        $output .= '</td></tr>'; 
	   }	
	$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';

    $output .= '<tr style=""><td style="padding: 12px;">';
    $output .= 'Data rilevazione : ';
	$output .= '<input type="date" id="dataquest" name="dataquest" value="'.gma_new($dataquest).'" style="width: 150px;">';
    $output .= '</td></tr>'; 
    $output .= '<tr><td style="">';
	   $output .= '<table width="98%" cellpadding="8" align="center">';
	   foreach ($astep_camb as $key => $val)
	    {
		 $output .= '<tr style="border-top: solid thin;"><td valign="top" style="width: 60%; font-weight: bold;">';	
		 $output .= $val;
		 $output .= '<div style="margin-top: 5px; font-weight: normal; font-style: italic;">'.$astep_camb_h[$key].'</div>';
		 $output .= '</td>';
		 $output .= '<td style="width: 40%; text-align: right; vertical-align: top;">';	
		 foreach ($arisposta as $val2)
		  {
		   $str = ''; if ($val2 == $row['ITEM'.$key]) { $str = 'checked'; }	   
		   $output .= '<input type="radio" name="item'.$key.'" value="'.$val2.'" '.$str.'> '.$val2.'&nbsp;&nbsp;&nbsp;';;	  
		  }
		 $output .= '</td></tr>';
		}
	   $output .= '</table>'; 
    $output .= '</td></tr>'; 
    if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N')
	   {  
		$output .= '<tr style="border-top: solid thin;"><td>'; 
		$output .= '<input type="submit" value="Salva i dati" />';
		$output .= '</td></tr>'; 
	   }	
    $output .= '</table>'; 
    $output .= '</form>';
   }	
   
if ($azione == 'salva')
   {
	$idnucleo = $_POST['idnucleo'];
	$idcentro = $_POST['idcentro'];
	$datainiz = amg_new($_POST['datainiz']);
	$datafine = '';
	if (!empty($_POST['datafine'])) { $datafine = amg_new($_POST['datafine']); }
	$storia = addslashes($_POST['storia']);
	$risorse_presenti = addslashes($_POST['risorse_presenti']);
	$abstract = addslashes($_POST['abstract']);
	$obiettivo1 = addslashes($_POST['obiettivo1']);
	$obiettivo2 = addslashes($_POST['obiettivo2']);
	$obiettivo3 = addslashes($_POST['obiettivo3']);
	$risorse_cda = addslashes($_POST['risorse_cda']);
	$risorse_ext = addslashes($_POST['risorse_ext']);
	$note = addslashes($_POST['note']);
    $idop = $_SESSION['idop'];
    $dataagg = date('Ymd');

    if (isset($_POST['idprogetto']))
	   {
		$idprogetto = $_POST['idprogetto'];
		// autovalutazione
		$avalut = array();
		foreach ($adomval as $step => $domanda)
		 {
		  $avalut[$step] = '';
		  foreach ($arisval[$step] as $key => $val)
		   { 
		    if (isset($_POST['valut'.$step.'_'.$key])) { $avalut[$step] .= $key; } 
		   }
		 }  
		$valut1 = $avalut['1']; $valut2 = $avalut['2']; $valut3 = $avalut['3']; 
		$valut4 = $avalut['4']; $valut5 = $avalut['5']; $valut6 = $_POST['valut6'];  
		
        $isql = 'UPDATE sai_progetti SET DATAINIZ = "'.$datainiz.'", DATAFINE = "'.$datafine.'", STORIA = "'.$storia.'", RISORSE_PRESENTI = "'.$risorse_presenti.'", ABSTRACT = "'.$abstract.'", OBIETTIVO1 = "'.$obiettivo1.'", OBIETTIVO2 = "'.$obiettivo2.'", OBIETTIVO3 = "'.$obiettivo3.'", RISORSE_CDA = "'.$risorse_cda.'", RISORSE_EXT = "'.$risorse_ext.'", NOTE = "'.$note.'", VALUT1 = "'.$valut1.'", VALUT2 = "'.$valut2.'", VALUT3 = "'.$valut3.'", VALUT4 = "'.$valut4.'", VALUT5 = "'.$valut5.'", VALUT6 = "'.$valut6.'", IDOP = '.$idop.', DATAAGG = "'.$dataagg.'" WHERE IDPROGETTO = '.$idprogetto;
        mysqli_query($conn, $isql);
       }   
	else    
	   {
        $isql = 'INSERT INTO sai_progetti(IDNUCLEO, IDCENTRO, DATAINIZ, STORIA, RISORSE_PRESENTI, ABSTRACT, OBIETTIVO1, OBIETTIVO2, OBIETTIVO3, RISORSE_CDA, RISORSE_EXT, NOTE, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$idcentro.', "'.$datainiz.'", "'.$storia.'", "'.$risorse_presenti.'", "'.$abstract.'", "'.$obiettivo1.'", "'.$obiettivo2.'", "'.$obiettivo3.'", "'.$risorse_cda.'", "'.$risorse_ext.'", "'.$note.'", '.$idop.', "'.$dataagg.'")'; 
        mysqli_query($conn, $isql);
		$idprogetto = mysqli_insert_id($conn);
	   }   
	   
	$isql = 'DELETE FROM sai_spese WHERE IDPROGETTO = '.$idprogetto;
	mysqli_query($conn, $isql);
	foreach ($_POST as $key => $val)   
	 {
	  if (substr($key,0,8) == 'datareg_')	 
	     {
		  $indice = substr($key,8,2);
		  if ($_POST['descrizione_'.$indice] AND $_POST['importo_'.$indice])	
		     {
			  $importo = str_replace(',','.',$_POST['importo_'.$indice]);
			  $isql = 'INSERT INTO sai_spese(IDPROGETTO, DESCRIZIONE, DATAREG, IMPORTO) VALUES('.$idprogetto.', "'.addslashes($_POST['descrizione_'.$indice]).'", "'.amg_new($val).'", '.$importo.')';	 
			  mysqli_query($conn, $isql);
			 } 
		 } 
	 }
	 
	agglog($azione,'progetto','idprogetto='.$idprogetto);

	if (isset($_POST['avanti'])) 
	   { header('Location:?azione=form&idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&idprogetto='.$idprogetto); }
	if (isset($_POST['fine'])) 
	   { header('Location:?idnucleo='.$idnucleo.'&idcentro='.$idcentro); }
   }

if ($azione == 'salva_camb')
   {
	$idnucleo = $_POST['idnucleo'];
	$idcentro = $_POST['idcentro'];
	$dataquest = amg_new($_POST['dataquest']);
	$punti = 0;
	$item1 = 'NULL'; if (!empty($_POST['item1'])) { $item1 = $_POST['item1']; $punti = $punti + $item1; }
	$item2 = 'NULL'; if (!empty($_POST['item2'])) { $item2 = $_POST['item2']; $punti = $punti + $item2; }
	$item3 = 'NULL'; if (!empty($_POST['item3'])) { $item3 = $_POST['item3']; $punti = $punti + $item3; }
	$item4 = 'NULL'; if (!empty($_POST['item4'])) { $item4 = $_POST['item4']; $punti = $punti + $item4; }
	$item5 = 'NULL'; if (!empty($_POST['item5'])) { $item5 = $_POST['item5']; $punti = $punti + $item5; }
	$item6 = 'NULL'; if (!empty($_POST['item6'])) { $item6 = $_POST['item6']; $punti = $punti + $item6; }
    $idop = $_SESSION['idop'];
    $dataagg = date('Ymd');

    if (isset($_POST['idcambiamento']))
	   {
		$idcambiamento = $_POST['idcambiamento'];
        $isql = 'UPDATE sai_cambiamento SET DATAQUEST = "'.$dataquest.'", ITEM1 = '.$item1.', ITEM2 = '.$item2.', ITEM3 = '.$item3.', ITEM4 = '.$item4.', ITEM5 = '.$item5.', ITEM6 = '.$item6.', RISULTATO = '.$punti.', IDOP = '.$idop.', DATAAGG = "'.$dataagg.'" WHERE IDCAMBIAMENTO = '.$idcambiamento;
        mysqli_query($conn, $isql);
       }   
	else    
	   {
        $isql = 'INSERT INTO sai_cambiamento(IDNUCLEO, IDCENTRO, DATAQUEST, ITEM1, ITEM2, ITEM3, ITEM4, ITEM5, ITEM6, RISULTATO, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$idcentro.', "'.$dataquest.'", '.$item1.', '.$item2.', '.$item3.', '.$item4.', '.$item5.', '.$item6.', '.$punti.', '.$idop.', "'.$dataagg.'")'; 
        mysqli_query($conn, $isql);
		$idcambiamento = mysqli_insert_id($conn);
	   }   
	   
	agglog($azione,'test_camb','idcambiamento='.$idcambiamento);

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$idcentro);
   }
   
if ($azione == 'stampa')
   {
	$idprogetto = filter_input (INPUT_GET, 'idprogetto', FILTER_SANITIZE_NUMBER_INT);
	//$euro = iconv('UTF-8', 'windows-1252', '€');

    $sql='SELECT * FROM sai_progetti WHERE IDPROGETTO = '.$idprogetto;
	$dati=mysqli_query($conn, $sql);
	$row=mysqli_fetch_assoc($dati);
	$nominativo = trova_titolare($row['IDNUCLEO']);
	
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	
	class PDF extends FPDF
	{
	function Header()
	{ global $nominativo;
	$this->SetFont('arial','I',10);
	$this->SetY(10);
	$this->Cell(0,4,$nominativo.' - Pagina '.$this->PageNo().'/{nb}',0,1,'R');
	$this->Ln(6);
	}

	}

	$pdf = new PDF();
	
	//$pdf->Open();
	$pdf->AliasNbPages();

	$pdf->SetFillColor(220,220,220);         
	$pdf->SetTopMargin(20); 
	$pdf->SetLeftMargin(20); 
	$pdf->SetRightMargin(20); 

	$pdf->AddPage();

	$pdf->SetFont('arial','',12);
	$pdf->Cell(0,6,'PROGETTO DI ACCOMPAGNAMENTO - Scheda',0,1);
	$pdf->Ln(4);
	
	$pdf->SetFont('arial','',10);
	$pdf->Cell(50,6,'Nominativo','T',0,'',1);
	$pdf->SetFont('arial','B',10);
	$pdf->Cell(120,6,$nominativo,'T',1);
	$pdf->SetFont('arial','',10);
	$pdf->Cell(50,6,'Centro di Ascolto','T',0,'',1);
	$pdf->Cell(120,6,utf8_decode(trova_centro($row['IDCENTRO'])),'T',1);
	$pdf->Cell(50,6,'Data inizio progetto','T',0,'',1);
	$pdf->Cell(120,6,ctod($row['DATAINIZ']),'T',1);
	if ($row['DATAFINE']) 
	   {
		$pdf->Cell(50,6,'Data fine progetto','T',0,'',1);
		$pdf->Cell(120,6,ctod($row['DATAFINE']),'T',1);
       }		   
	$pdf->Cell(0,6,'La storia','T',1,'',1);
	$pdf->MultiCell(0,5,utf8_decode($row['STORIA']));
	$pdf->Cell(0,6,'Capacità e risorse iniziali della famiglia o della persona','T',1,'',1);
	$pdf->MultiCell(0,5,utf8_decode($row['RISORSE_PRESENTI']));
	$pdf->Cell(0,6,'Breve descrizione del progetto','T',1,'',1);
	$pdf->MultiCell(0,5,utf8_decode($row['ABSTRACT']));
	$pdf->Cell(0,6,'Obiettivi da raggiungere e azioni previste/effettuate','T',1,'',1);
	$pdf->MultiCell(0,5,utf8_decode($row['OBIETTIVO1']),'B');
	$pdf->MultiCell(0,5,utf8_decode($row['OBIETTIVO2']),'B');
	$pdf->MultiCell(0,5,utf8_decode($row['OBIETTIVO3']),'B');
	$pdf->Cell(0,6,'Risorse del Centro di Ascolto previste/utilizzate','T',1,'',1);
	$pdf->MultiCell(0,5,utf8_decode($row['RISORSE_CDA']));
	$pdf->Cell(0,6,'Risorse esterne e soggetti attuatori previsti/utilizzati','T',1,'',1);
	$pdf->MultiCell(0,5,utf8_decode($row['RISORSE_EXT']));
	$pdf->Cell(0,6,'Annotazioni conclusive','T',1,'',1);
	$pdf->MultiCell(0,5,utf8_decode($row['NOTE']));
	$pdf->SetFont('arial','B',10);
	$pdf->Cell(0,6,'Rendicontazione spese','T',1,'',1);
	$pdf->SetFont('arial','',10); $k = 1;
	$sql2 = 'SELECT * FROM sai_spese WHERE IDPROGETTO = '.$idprogetto.' ORDER BY IDSPESA';
	$dati2 = mysqli_query($conn, $sql2);
	while ($row2 = mysqli_fetch_assoc($dati2))
	 {
	  $pdf->Cell(50,6,'Data #'.$k,'T',0,'',1);
	  $pdf->Cell(120,6,ctod($row2['DATAREG']),'T',1);
	  $pdf->Cell(0,6,'Descrizione','T',1,'',1);
	  $pdf->MultiCell(0,5,utf8_decode($row2['DESCRIZIONE']));
	  $pdf->Cell(50,6,'Importo','T',0,'',1);
	  $pdf->Cell(60,6,'€ '.number_format($row2['IMPORTO'],2,',',''),'T',0);
	  $pdf->Cell(60,6,$acc[$row2['CC']],'T',1);
	  $atot[$row2['CC']] = $atot[$row2['CC']] + $row2['IMPORTO'];
	  $k++;
	 }	
	$pdf->SetFont('arial','B',10);
	$pdf->Cell(0,6,'Totali spese','T',1,'',1);
	$pdf->SetFont('arial','',10); 
	foreach ($acc as $key => $val) 
	 {
	  if ($atot[$key] > 0)	  
		 {
		  $pdf->Cell(50,6,'Totale '.$val,'T',0,'',1);
		  $pdf->Cell(120,6,'€ '.number_format($atot[$key],2,',',''),'T',1);
		 } 
	 }		
	
	$pdf->Output();
	exit();
   }   

if ($azione == 'cancella')
   {
	$idprogetto = filter_input (INPUT_GET, 'idprogetto', FILTER_SANITIZE_NUMBER_INT);
	
	$sql = 'SELECT IDNUCLEO, IDCENTRO FROM sai_progetti WHERE IDPROGETTO = '.$idprogetto;;
	$dati = mysqli_query($conn, $sql);
	$row = mysqli_fetch_row($dati);
	$idnucleo = $row[0]; $idcentro = $row[1];
	
	$isql = 'DELETE FROM sai_spese WHERE IDPROGETTO = '.$idprogetto;
	mysqli_query($conn, $isql);
	$isql = 'DELETE FROM sai_progetti WHERE IDPROGETTO = '.$idprogetto;
	mysqli_query($conn, $isql);
	
	agglog($azione,'progetti','idprogetto='.$idprogetto);

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$idcentro);
   }	

if ($azione == 'riattiva')
   {
	$idprogetto = filter_input (INPUT_GET, 'idprogetto', FILTER_SANITIZE_NUMBER_INT);
	
	$sql = 'SELECT IDNUCLEO, IDCENTRO FROM sai_progetti WHERE IDPROGETTO = '.$idprogetto;
	$dati = mysqli_query($conn, $sql);
	$row = mysqli_fetch_row($dati);
	$idnucleo = $row[0]; $idcentro = $row[1];
	
	$isql = 'UPDATE sai_progetti SET DATAFINE = NULL WHERE IDPROGETTO = '.$idprogetto;
	mysqli_query($conn, $isql);
	
	agglog($azione,'progetti','idprogetto='.$idprogetto);

	header('Location:?azione=form&idprogetto='.$idprogetto.'&idnucleo='.$idnucleo.'&idcentro='.$idcentro);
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