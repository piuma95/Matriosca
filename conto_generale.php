<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Gestione Conto Generale CdA e restituzione contributi';

$azione = 'estrattoconto';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
$iddett = 0;
if (isset($_GET['iddett'])) { $iddett = filter_input (INPUT_GET, 'iddett', FILTER_SANITIZE_NUMBER_INT); } 
if (isset($_POST['iddett'])) { $iddett = filter_input (INPUT_POST, 'iddett', FILTER_SANITIZE_NUMBER_INT); } 
$idcentro = $_SESSION['idcentroop'];

$output = '';
$output .= '<div style="font-weight: bold; margin: 10px 0 0 10px; font-size: 20px; color: #660000;"><a name="elenco_schede">'.trova_diocesi_centro($_SESSION['idcentroop']).'</div>';

if ($azione == 'estrattoconto' AND !isset($_POST['estrazione']))
   {
	$data1 = '';
	if (isset($_GET['data1'])) { $data1 = filter_input (INPUT_GET, 'data1', FILTER_SANITIZE_NUMBER_INT); } 
	if (isset($_POST['data1'])) { $data1 = filter_input (INPUT_POST, 'data1', FILTER_SANITIZE_NUMBER_INT); } 
	if (!$data1) { $data1 = date('Y').'-01-01'; }
	$data2 = '';
	if (isset($_GET['data2'])) { $data2 = filter_input (INPUT_GET, 'data2', FILTER_SANITIZE_NUMBER_INT); } 
	if (isset($_POST['data2'])) { $data2 = filter_input (INPUT_POST, 'data2', FILTER_SANITIZE_NUMBER_INT); } 
	if (!$data2) { $data2 = date('Y-m-d'); }
    $da = 'T'; 
	if (isset($_GET['da'])) { $da = filter_input (INPUT_GET, 'da', FILTER_SANITIZE_STRING); }
	if (isset($_POST['da'])) { $da = filter_input (INPUT_POST, 'da', FILTER_SANITIZE_STRING); }
	$capbil = '';
	if (isset($_GET['capbil'])) { $capbil = filter_input (INPUT_GET, 'capbil', FILTER_SANITIZE_STRING); }
	if (isset($_POST['capbil'])) { $capbil = filter_input (INPUT_POST, 'capbil', FILTER_SANITIZE_STRING); }
	$idnucleo = 0;
	if (isset($_GET['idnucleo'])) { $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); } 
	if (isset($_POST['idnucleo'])) { $idnucleo = filter_input (INPUT_POST, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); } 
	
	
	$output .= '<form id="info" name="info" action="?" method="post">';
    $output .= '<table border="0" width="98%" align="center" style="margin-top: 20px; border-top: solid thin; border-bottom: solid thin;">';
	$output .= '<tr>';
	$output .= '<td style="width: 60%; padding: 10px;">';	
    $str_e = ''; if ($da == 'E') { $str_e = 'checked'; }
	$output .= '<input type="radio" name="da" value="E" '.$str_e.'> Entrate';
	$output .= '&nbsp;&nbsp;';
    $str_u = ''; if ($da == 'U') { $str_u = 'checked'; }
	$output .= '<input type="radio" name="da" value="U" '.$str_u.'> Uscite';
	$output .= '&nbsp;&nbsp;';
    $str_t = ''; if ($da == 'T') { $str_t = 'checked'; }
	$output .= '<input type="radio" name="da" value="T" '.$str_t.'> Tutti';
	$output .= '&nbsp;&nbsp;&nbsp;';
	$output .= 'dal <input type="date" name="data1" value="'.$data1.'" style="width: 150px;">';
	$output .= ' al <input type="date" name="data2" value="'.$data2.'" style="width: 150px;">';
	
	/*
	$output .= 'dal&nbsp;&nbsp;<input type="text" name="data1" id="data1" size="8" maxlength="8" value="'.$data1.'">';
	$output .= '&nbsp;&nbsp;al&nbsp;&nbsp;';
	$output .= '<input type="text" name="data2" id="data2" size="8" maxlength="8" value="'.$data2.'">';
	*/
	$output .= '<br><br>';
	$output .= 'Capitolo voce : ';
	$output .= '<select name="capbil" style="">';
	$output .= '<option></option>';
    $output .= '<optgroup label="ENTRATE">';
	foreach ($acapbil as $key => $val)
	 {
	  if (substr($key,0,1) == 'E')
	     {
	      $str = ''; if ($capbil == $key) { $str = 'selected'; }
	      $output .= '<option value="'.$key.'" '.$str.'>'.$key.' - '.$val.'</option>';
		 } 
	 }
	$output .= '</optgroup>'; 
    $output .= '<optgroup label="USCITE">';
	foreach ($acapbil as $key => $val)
	 {
	  if (substr($key,0,1) == 'U')
	     {
	      $str = ''; if ($capbil == $key) { $str = 'selected'; }
	      $output .= '<option value="'.$key.'" '.$str.'>'.$key.' - '.$val.'</option>';
		 } 
	 }
	$output .= '</optgroup>'; 
	$output .= '</select>'; 
	$output .= '<br><br>';
	$output .= '&nbsp;Titolare - Famiglia : ';
	$output .= '<select name="idnucleo" style="">';
	$output .= '<option></option>';
	$sql = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca3_contogen as a1 INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 USING(IDANAG) WHERE a3.TIPOFAM like "T" AND a1.IDCENTRO = '.$idcentro.' ORDER BY a2.NOMINATIVO'; 
	$dati = mysqli_query($conn,$sql);
	while ($row = mysqli_fetch_row($dati))
	 {
	  $str = ''; if ($idnucleo == $row[0]) { $str = 'selected'; }
	  $output .= '<option value="'.$row[0].'" '.$str.'>'.$row[1].'</option>';
	 }
	$output .= '</select>'; 
	$output .= '</td>';
	$output .= '<td style="width: 40%; padding: 15px; vertical-align: bottom; text-align: left;">';	
	$output .= '<input type="submit" value="Ricalcola conto" name="procedi" />';
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '</table>';
	$output .= '</form>';

    $output .= '<div style="font-size: 14px; font-weight: normal; text-align: right; margin: 15px 10px 20px 0px;">';
    $output .= '<a href="?azione=form" style="text-decoration: underline;">Inserisci nuovo dettaglio di conto</a>';
    $output .= '&nbsp;</div>';
	
	$output .= '<form id="info" name="info" action="?azione=estrazione" method="post">';
	$output .= '<table width="98%" cellpadding="5" align="center" style="margin-bottom: 20px; border: solid;">';
	$output .= '<tr style="border-bottom: solid;">';
	$output .= '<td width="12%" align="center"><b>Data</b></td>';
	$output .= '<td width="52%" ><b>Descrizione</b></td>';
	$output .= '<td width="12%" align="right"><b>&euro; entrate</b></td>';
	$output .= '<td width="12%" align="right"><b>&euro; uscite</b></td>';
	$output .= '<td width="12%"></td>';
	$output .= '</tr>';

	$tot_e = 0; $tot_u = 0; $anno = substr($data1,0,4);
	// sintesi conto interventi come da richiesta Cuneo
    $output .= '<input type="hidden" name="data1" value="'.$data1.'">';
    $output .= '<input type="hidden" name="data2" value="'.$data2.'">';

	$sql = 'SELECT * FROM ca2_conti WHERE IDCENTRO = '.$idcentro.' ORDER BY CONTO';
	$dati = mysqli_query($conn,$sql);
	while ($row = mysqli_fetch_assoc($dati))
	 {
	  /*
	  $output .= '<tr style="border-bottom: solid 1px;">';
	  $output .= '<td valign="top" align="center">'.$row['CONTO'].'</td>';
	  $output .= '<td valign="top">'.$row['NOME'].'</td>';
	  for ($anno=date('Y');$anno>=date('Y')-1;$anno--)
	      {
		   $campo_int = 'VALORE_U'; if ($anno < 2026) { $campo_int = 'VALORE'; }
		   $sql3 = 'SELECT sum('.$campo_int.') FROM ca3_interventi_'.$anno.' WHERE (DECISIONE like "A" OR DECISIONE like "P") AND IDCENTRO = '.$_SESSION['idcentroop'].' AND IDCONTO = '.$row['IDCONTO'];
		   $dati3 = mysqli_query($conn,$sql3); 
		   $row3 = mysqli_fetch_row($dati3);
	       $output .= '<td valign="top" align="right">&euro; '.number_format($row3[0],2,'.','').'</td>';
		  }
	  $output .= '</tr>';
	  */
	  $campo_int = 'VALORE_U'; if ($anno < 2026) { $campo_int = 'VALORE'; }
      $sql3 = 'SELECT sum('.$campo_int.') FROM ca3_interventi_'.$anno.' WHERE DATADEC >= "'.amg_new($data1).'" AND DATADEC <= "'.amg_new($data2).'" AND (DECISIONE like "A" OR DECISIONE like "P") AND IDCENTRO = '.$_SESSION['idcentroop'].' AND IDCONTO = '.$row['IDCONTO'];
      $dati3 = mysqli_query($conn,$sql3); 
      $row3 = mysqli_fetch_row($dati3);
	  if ($row3[0] > 0)
	     {
		  $descrizione = 'Saldo conto interventi &laquo;'.$row['NOME'].'&raquo;';
		  $output .= '<tr style="border-bottom: solid 1px; background-color: #ddd;">';
		  $output .= '<td align="center" valign="top">'.ctod(amg_new($data1)).'<br>'.ctod(amg_new($data2)).'</td>';
		  $output .= '<td style="vertical-align: top;">'.$descrizione.'</td>';
		  $output .= '<td></td>'; // entrate
		  $output .= '<td valign="top" align="right">&euro; '.number_format($row3[0],2,'.','').'</td>';
		  $output .= '<td></td>'; // note
		  $output .= '</tr>';
		  $tot_u = $tot_u + $row3[0];
		 }
	 }  
	 
	// conteggio per conto generale
    $sql = 'SELECT * FROM ca3_contogen WHERE IDCENTRO = '.$_SESSION['idcentroop'].' AND DATA >= "'.amg_new($data1).'" AND DATA <= "'.amg_new($data2).'"';
	if ($da == 'E') { $sql .= ' AND CAPBIL like "E%"'; }
	if ($da == 'U') { $sql .= ' AND CAPBIL like "U%"'; }
	if ($capbil) { $sql .= ' AND CAPBIL like "'.$capbil.'"'; }
	if ($idnucleo) { $sql .= ' AND IDNUCLEO = '.$idnucleo; }
	$sql .= ' ORDER BY DATA';
	$dati = mysqli_query($conn,$sql);
	$dettagli = mysqli_num_rows($dati);
	while ($row = mysqli_fetch_assoc($dati))
	 {
	  $output .= '<tr style="border-bottom: solid 1px;">';
	  $output .= '<td align="center" valign="top">'.ctod($row['DATA']).'</td>';
	  $output .= '<td style="vertical-align: top; line-height: 1.5em;">';
	  if (substr($row['CAPBIL'],1,2) != '99') 
	     { 
		  $output .= '<div style="color: red; font-style: italic;">';
		  $output .= $acapbil[$row['CAPBIL']]; 
		  if ($row['IDNUCLEO'] > 0) 
		     { 
			  $output .= ' <a href="sch_nucleo.php?idcentro='.$_SESSION['idcentroop'].'&idnucleo='.$row['IDNUCLEO'].'" target="_blank" title="Visualizza scheda persona" style="text-decoration: underline;">'.trova_titolare($row['IDNUCLEO']).'</a>'; 
			 }
		  $output .= '</div>';
		 }
	  $output .= $row['NOTE'];
	  $output .= '</td>';
	  $euro_e = ''; 
	  if ($row['EURO'] > 0 AND substr($row['CAPBIL'],0,1) == 'E') 
	     { $euro_e = number_format($row['EURO'],2,'.',''); $tot_e = $tot_e + $row['EURO']; }
	  $output .= '<td valign="top" align="right">'.$euro_e.'</td>';
	  $euro_u = ''; 
	  if ($row['EURO'] > 0 AND substr($row['CAPBIL'],0,1) == 'U') 
	     { $euro_u = number_format($row['EURO'],2,'.',''); $tot_u = $tot_u + $row['EURO']; }
	  $output .= '<td valign="top" align="right">'.$euro_u.'</td>';
	  $output .= '<td valign="top" align="center">';
	  if ($row['DA'] == 'L')
	     {
		  $output .= '<a href="?azione=form&iddett='.$row['IDDETT'].'"><img src="images/edit_f2.png" width="20" border="0" title="Aggiorna dettaglio di conto"></a>';
		  $output .= '&nbsp;';
		  $output .= '<a onClick="return confirm(\'Confermi eliminazione?\')" href="?azione=elimina&iddett='.$row['IDDETT'].'"><img src="images/cancel_f2.png" border="0" width="20" title="Elimina il dettaglio di conto"></a>'; 
		 } else { $output .= '<a href="sch_intervento.php?idcentro='.$_SESSION['idcentroop'].'&idnucleo='.$row['IDNUCLEO'].'" target="_blank"  style="text-decoration: underline;">Vedi intervento</a>'; }
	  $output .= '</td>';
	  $output .= '</tr>';
	  $output .= '<input type="hidden" name="d_'.strzero($row['IDDETT'],5).'">';
	 }  
	$output .= '<tr bgcolor="#DDDDDD">';
	$output .= '<td colspan="2" align="right"><b>Totali : </b></td>';
	$output .= '<td align="right"><b>'.number_format($tot_e,2,'.','').'</b></td>';
	$output .= '<td align="right"><b>'.number_format($tot_u,2,'.','').'</b></td>';
    $output .= '<td></td>';
	$output .= '</tr>';
	if ($tot_e > 0 OR $tot_u > 0)
	   {
	    $saldo = $tot_e - $tot_u;
		$output .= '<tr bgcolor="#DDDDDD">';
		$output .= '<td colspan="4" align="right"><b>Saldo del periodo &euro; </b></td>';
		$output .= '<td align="right"><b>'.number_format($saldo,2,'.','').'</b></td>';
		$output .= '</tr>';
	   }	
	if ($dettagli > 0)
	   {
		$output .= '<tr bgcolor="#FFFFFF">';
		$output .= '<td colspan="5" align="right">';
		$output .= '<input type="submit" value="Estrai tabella EXCEL" name="estrazione" />';
		$output .= '</td>';
		$output .= '</tr>';
	   }	

	$output .= '</table>';
	$output .= '</form>';
   }

if ($azione == 'form')
   {
	if ($iddett > 0) 
	   { 
		$sql = 'SELECT * FROM ca3_contogen WHERE IDDETT = '.$iddett;
		$dati = mysqli_query($conn,$sql);
		$row = mysqli_fetch_assoc($dati);
		$data = $row['DATA'];
		$legend = 'Aggiornamento dettaglio';
	   }
	else 
	   { 
		$legend = 'Inserimento dettaglio'; 
		$data = date('Ymd');
	   }   
	
	$output .= '<div style="margin: 20px 0 10px 0; font-size: 1.2em;">'.$legend.'</div>';
	$output .= '<form id="info" name="info" action="?azione=salva" method="post">';
	$output .= '<input type="hidden" name="iddett" value="'.$iddett.'">';
	
	$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
	$output .= '<tr style="">';
	$output .= '<td style="width: 15%; background-color: #ddd;">Data</td>';
	$output .= '<td style="width: 15%;">';
	$output .= '<input type="date" name="data" value="'.gma_new($data).'">';
	$output .= '</td>';
	$output .= '<td style="background-color: #ddd; width: 15%; border-left: solid 1px;">Importo in &euro; : </td>';
	$output .= '<td style="width: 15%;">';
	$output .= '<input type="number" name="euro" value="'.$row['EURO'].'" style="width: 80px;" required>';
	$output .= '<span style="color: red; font-size: .9em; margin-left: 10px;">( es. 25.5 )</span>';
	$output .= '</td>';
	$output .= '<td style="background-color: #ddd; width: 10%; border-left: solid 1px;">Capitolo voce : </td>';
	$output .= '<td style="width: 30%;">';
	$output .= '<select name="capbil" style="font-size: 12px; width: 100%;" required>';
	$output .= '<option></option>';
	$output .= '<optgroup label="ENTRATE">';
	foreach ($acapbil as $key => $val)
	 {
	  if (substr($key,0,1) == 'E')
		 {
		  $str = ''; if ($row['CAPBIL'] == $key) { $str = 'selected'; }
		  $output .= '<option value="'.$key.'" '.$str.'>'.$key.' - '.$val.'</option>';
		 } 
	 }
	$output .= '</optgroup>'; 
	$output .= '<optgroup label="USCITE">';
	foreach ($acapbil as $key => $val)
	 {
	  if (substr($key,0,1) == 'U')
		 {
		  $str = ''; if ($row['CAPBIL'] == $key) { $str = 'selected'; }
		  $output .= '<option value="'.$key.'" '.$str.'>'.$key.' - '.$val.'</option>';
		 } 
	 }
	$output .= '</optgroup>'; 
	$output .= '</select>'; 
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr style="border-top: solid 1px;">';
	$output .= '<td style="background-color: #ddd; width: 10%; vertical-align: top;">Nucleo familiare</td>';
	$output .= '<td style=" vertical-align: top;" colspan="2">';
	$output .= '<select name="idnucleo" style="font-size: 12px; width: 100%;">';
	$output .= '<option></option>';
	//$sql2 = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca3_contogen as a1 INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 USING(IDANAG) WHERE a3.TIPOFAM like "T" AND a1.IDCENTRO = '.$idcentro.' ORDER BY a2.NOMINATIVO'; 
	$sql2 = 'SELECT DISTINCT(a1.IDNUCLEO), a2.NOMINATIVO FROM ca2_anag_dett as a1 INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 USING(IDANAG) WHERE a3.TIPOFAM like "T" AND a1.IDCENTRO = '.$idcentro.' ORDER BY a2.NOMINATIVO'; 
	$dati2 = mysqli_query($conn,$sql2);
	while ($row2 = mysqli_fetch_row($dati2))
	 {
	  $str = ''; if ($row['IDNUCLEO'] == $row2[0]) { $str = 'selected'; }
	  $output .= '<option value="'.$row2[0].'" '.$str.'>'.$row2[1].'</option>';
	 }
	$output .= '</select>'; 
	$output .= '</td>';
	$output .= '<td style="background-color: #ddd; vertical-align: top; border-left: solid 1px;">Descrizione</td>';
	$output .= '<td style="" colspan="2">';
	$output .= '<textarea name="note" style="width: 100%; height: 50px;">'.$row['NOTE'].'</textarea>';
	$output .= '</td>';
	$output .= '</tr>';
	
	$output .= '</table>';
	$output .= '<div style="margin-top: 10px;">';
	$output .= '<input type="submit" value="Conferma e salva i dati" />';
	$output .= '</div>';

	$output .= '</form>';
   }

if ($azione == 'salva')
   { 
	$idcentro = $_SESSION['idcentroop'];
	$note = addslashes($_POST['note']);
	$capbil = $_POST['capbil'];
	$data = amg_new($_POST['data']);
	$euro = 0;
	if (!empty($_POST['euro'])) { $euro = str_replace(',','.',$_POST['euro']); }
	$idnucleo = 0;
	if (!empty($_POST['idnucleo'])) { $idnucleo = $_POST['idnucleo']; }
	
	if ($iddett > 0)
	   {
		$iddett = $_POST['iddett'];
		$isql = 'UPDATE ca3_contogen SET DATA = "'.$data.'", EURO = '.$euro.', NOTE = "'.$note.'", CAPBIL = "'.$capbil.'", IDNUCLEO = '.$idnucleo.', IDOP = '.$_SESSION['idop'].', DATAAGG = "'.date('Ymd').'" WHERE IDDETT = '.$iddett; 
		mysqli_query($conn,$isql); 
	   }
	else	    
	   { 
		$isql = 'INSERT INTO ca3_contogen(IDCENTRO, DATA, EURO, NOTE, CAPBIL, IDNUCLEO, IDOP, DATAAGG) VALUES("'.$idcentro.'", "'.$data.'", '.$euro.', "'.$note.'", "'.$capbil.'", '.$idnucleo.', '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		mysqli_query($conn,$isql);
		$iddett = mysqli_insert_id($conn);
	   }
	   
	agglog($azione,'contogen','iddett='.$iddett);
	   
	header('Location:?data1='.gma_new($data));   
   }

if ($azione == 'estrazione')
   {
	$output .= '<html><body>';
	$output .= '<table border="1">';
	$output .= '<tr>';
	$output .= '<td align="center" bgcolor="#DDDDDD" style="width: 100px;"><b>Data</b></td>';
	$output .= '<td bgcolor="#DDDDDD" style="width: 400px;"><b>Capitolo voce</b></td>';
	$output .= '<td bgcolor="#DDDDDD" style="width: 400px;"><b>Descrizione</b></td>';
	$output .= '<td bgcolor="#DDDDDD" style="width: 400px;"><b>Titolare - Famiglia</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD" style="width: 110px;"><b>entrate EURO</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD" style="width: 110px;"><b>uscite EURO</b></td>';
	$output .= '</tr>';

	$tot_e = 0; $tot_u = 0;
	foreach ($_POST as $key => $val)
	 {
	  if (substr($key,0,2) == 'd_')
	     {
		  $iddett = substr($key,2,5) + 0;
			$sql = 'SELECT * FROM ca3_contogen WHERE IDDETT = '.$iddett;
			$dati = mysqli_query($conn,$sql);
			$row = mysqli_fetch_assoc($dati);
			$output .= '<tr>';
			$output .= '<td align="center">'.ctod($row['DATA']).'</td>';
			$output .= '<td>'.$acapbil[$row['CAPBIL']].'</td>';
			$output .= '<td>'.$row['NOTE'].'</td>';
			if ($row['IDNUCLEO'] > 0) 
			   { $output .= '<td>'.trova_titolare($row['IDNUCLEO']).'</td>'; } else { $output .= '<td></td>'; }
			$euro_e = ''; 
			if ($row['EURO'] > 0 AND substr($row['CAPBIL'],0,1) == 'E') 
			   { 
		        $euro_e = $row['EURO']; $tot_e = $tot_e + $row['EURO']; 
				$output .= '<td>'.str_replace('.',',',$euro_e).'</td>';
			   } else { $output .= '<td></td>'; }
			$euro_u = ''; 
			if ($row['EURO'] > 0 AND substr($row['CAPBIL'],0,1) == 'U') 
			   { 
		        $euro_u = $row['EURO']; $tot_u = $tot_u + $row['EURO']; 
				$output .= '<td>'.str_replace('.',',',$euro_u).'</td>';
			   } else { $output .= '<td></td>'; }
			$output .= '</tr>';
		 }  
	 }	 
	$output .= '<tr>';
	$output .= '<td colspan="4" align="right" bgcolor="#DDDDDD"><b>Totali : </b></td>';
	$output .= '<td bgcolor="#DDDDDD"><b>'.str_replace('.',',',$tot_e).'</b></td>';
	$output .= '<td bgcolor="#DDDDDD"><b>'.str_replace('.',',',$tot_u).'</b></td>';
	$output .= '</tr>';
	// aggiunta conto interventi richiesta Cuneo
    $anno = substr($_POST['data1'],0,4);
	$campo_int = 'VALORE_U'; if ($anno < 2026) { $campo_int = 'VALORE'; }
	$sql = 'SELECT * FROM ca2_conti WHERE IDCENTRO = '.$_SESSION['idcentroop'].' ORDER BY CONTO';
	$dati = mysqli_query($conn,$sql);
	while ($row = mysqli_fetch_assoc($dati))
	 {
      $sql3 = 'SELECT sum('.$campo_int.') FROM ca3_interventi_'.$anno.' WHERE DATADEC >= "'.amg_new($_POST['data1']).'" AND DATADEC <= "'.amg_new($_POST['data2']).'" AND (DECISIONE like "A" OR DECISIONE like "P") AND IDCENTRO = '.$_SESSION['idcentroop'].' AND IDCONTO = '.$row['IDCONTO'];
      $dati3 = mysqli_query($conn,$sql3); 
      $row3 = mysqli_fetch_row($dati3);
	  if ($row3[0] > 0)
	     {
			$output .= '<tr>';
			$output .= '<td colspan="3" align="right">'.ctod(amg_new($_POST['data1'])).' - '.ctod(amg_new($_POST['data2'])).'</td>';
			$output .= '<td colspan="2">Saldo conto interventi "'.$row['NOME'].'"</td>';
			$output .= '<td>'.str_replace('.',',',$row3[0]).'</td>';
			$output .= '</tr>';
			$tot_u = $tot_u + $row3[0];
		 }
	 }	 
	//
	if ($tot_e > 0 OR $tot_u > 0)
	   {
	    $saldo = $tot_e - $tot_u;
		$output .= '<tr>';
		$output .= '<td colspan="5" align="right" bgcolor="#DDDDDD"><b>Saldo del periodo :</b></td>';
		$output .= '<td bgcolor="#DDDDDD"><b>'.str_replace('.',',',$saldo).'</b></td>';
		$output .= '</tr>';
	   }	
	$output .= '</table>';
	$output .= '</body></html>';

	$nomefile = 'estrattoconto_generale_'.date('Ymd').'.xls'; 
	header('Content-Type: ms-excel/application');
	header('Content-Disposition:  attachment; filename='.$nomefile);

	echo $output;
	exit();
   }

if ($azione == 'elimina')
   { 
	$iddett = filter_input (INPUT_GET, 'iddett', FILTER_SANITIZE_NUMBER_INT);

	$isql = 'DELETE FROM ca3_contogen WHERE IDDETT = '.$iddett;
	mysqli_query($conn,$isql);
	
	agglog($azione,'contogen','idcentro='.$_SESSION['idcentroop']);
	   
	header('Location:?');   
   }

?>
<!DOCTYPE html>
<html lang="en">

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

					<div class="card shadow mb-4">
						<div class="card-body">
						<?php echo $output; ?>
						</div>
					</div>


                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>
						Copyright &copy; Osservatorio Regionale Caritas 2026
						<br>Responsabile : Antonella Di Fabio <a href="mailto:antonella.difabio@hotmail.it">antonella.difabio@hotmail.it</a>
						<br>Sviluppo e aiuto tecnico : Massimo Marighella <a href="mailto:massimo.marighella@gmail.com">massimo.marighella@gmail.com</a>
						</span>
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