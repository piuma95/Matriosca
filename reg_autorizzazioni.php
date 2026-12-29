<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

$intpagina = 'Elenco autorizzazioni';
$output = '';

// ex Matriosca

$azione = 'elenco';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
$idcentro = $_SESSION['idcentroop'];
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
$idservizio = 0;
if (isset($_GET['idservizio'])) { $idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idservizio'])) { $idservizio = filter_input (INPUT_POST, 'idservizio', FILTER_SANITIZE_NUMBER_INT); }
$anno = date('Y'); $anno_prec = $anno - 1;
$stato_aut = 'A';
if (isset($_POST['stato_aut'])) { $stato_aut = filter_input (INPUT_POST, 'stato_aut', FILTER_SANITIZE_STRING); }
$data1 = $anno.'0101';
if (isset($_POST['data1'])) { $data1 = filter_input (INPUT_POST, 'data1', FILTER_SANITIZE_STRING); }
$data2 = date('Ymd');
if (isset($_POST['data2'])) { $data2 = filter_input (INPUT_POST, 'data2', FILTER_SANITIZE_STRING); }
$attultpass = 'N';
if (isset($_POST['attultpass'])) { $attultpass = 'S'; }
$entro = somma_data('G',date('Ymd'),10);
if (isset($_POST['entro'])) { $entro = amg_new(filter_input (INPUT_POST, 'entro', FILTER_SANITIZE_STRING)); }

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

$astato_aut['T'] = 'Tutte';
$astato_aut['A'] = 'Attive';
$astato_aut['S'] = 'Scadute';
$astato_aut['I'] = 'In scadenza entro il';
//$astato_aut['X'] = 'Sospese';
//$astato_aut['R'] = 'Respinte';
//$astato_aut['Y'] = 'In attesa di decisione';


if ($azione == 'elenco')
   {
	if (isset($_GET['anno'])) 
	   { $anno = filter_input (INPUT_GET, 'anno', FILTER_SANITIZE_NUMBER_INT); }
	if (isset($_POST['anno'])) 
	   { $anno = filter_input (INPUT_POST, 'anno', FILTER_SANITIZE_NUMBER_INT); }
	
	$output .= '<div style="margin-top: 10px; border: solid; padding: 10px 10px 10px 10px; width: 60%; line-height: 1.5em;">';
	$output .= '<form action="?" name="massimo" method="post">';
	$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
	$output .= '<input type="hidden" name="idservizio" value="'.$idservizio.'">';
	for ($a=date('Y')+1;$a>=date('Y')-1;$a--)
		{
		  $str = ''; if ($anno == $a) { $str = 'checked'; }
		  $output .= '<input type="radio" name="anno" value="'.$a.'" '.$str.' onClick="document.massimo.submit()"> '.$a;
		  $output .= '&nbsp;&nbsp;&nbsp;'; 
		}
	$output .= '<hr>';  
	foreach ($astato_aut as $key => $val)
		{
		  $str = ''; if ($key == $stato_aut) { $str = 'checked'; }
		  $output .= '<input type="radio" name="stato_aut" value="'.$key.'" '.$str.' onClick="document.massimo.submit()"> '.$val;
		  $output .= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'; 
		  if ($key == 'I') 
			 { 
			  $output .= '<input type="date" name="entro" value="'.gma_new($entro).'" style="width: 150px;">';
			  $output .= ' <input type="submit" value="Seleziona" style="margin-left: 10px;">';
			 }
		}
	$output .= '<hr>';  
	$output .= '<div style="margin-left: 5px;">';
	$str = ''; if ($attultpass == 'S') { $str = 'checked'; }
	$output .= '<input type="checkbox" name="attultpass" '.$str.' onChange="document.massimo.submit()"> ';
	$output .= 'Ultimo passaggio tra il <input type="date" name="data1" value="'.gma_new($data1).'" min="'.date('Y-01-01').'"> e il <input type="date" name="data2" value="'.gma_new($data2).'" max="'.date('Y-12-31').'">';
	$output .= '<input type="submit" value="Seleziona" style="margin-left: 10px;">';
	$output .= '</div>';  
	$output .= '</form>';  
	$output .= '</div>'; 

	$output .= '<form method="post" action="?azione=preaggiorna" target="_new">';
	$output .= '<input type="hidden" name="idservizio" value="'.$idservizio.'">';
	$output .= '<input type="hidden" name="anno" value="'.$anno.'">';
	$output .= '<input type="submit" value="Estrai elenco" name="estrazione" style="float: right; margin: 0 30px 20px 0;">';
	$output .= '<input type="submit" value="Stampa badge" name="stampa_badge" style="float: right; margin: 0 30px 20px 0;">';
	$output .= '<table border="0" width="98%" cellpadding="4" align="center" style="border-top: solid thin; border-bottom: solid thin; margin-top: 40px;">';
	$output .= '<tr style="background-color: #DDDDDD;">';
	$output .= '<td style="text-align: center; width: 5%; font-weight: bold;">#</td>';
	$output .= '<td style="width: 35%; font-weight: bold;">Nominativo</td>';
	$output .= '<td style="text-align: center; width: 10%; font-weight: bold;"><input type="submit" value="Aggiorna" name="aggiornamento" style="font-size: .8em;"></td>';
	$output .= '<td style="text-align: center; width: 12%; font-weight: bold;">Data inizio</td>';
	$output .= '<td style="text-align: center; width: 12%; font-weight: bold;">Data scadenza</td>';
	$output .= '<td style="text-align: center; width: 10%; font-weight: bold;">Stato</td>';
	$output .= '<td style="text-align: center; width: 14%; font-weight: bold;">Passaggi</td>';
	$output .= '<td style="text-align: center; width: 5%;"><img src="images/cancel_f2.png" style="width: 20px;"></td>';
	$output .= '</tr>';
	// calcolo 30 gg
	$y = date('Y'); $m = date('m'); $d = date('d');
	$dal = date('Ymd', mktime(0, 0, 0, $m, $d-30, $y)); 

	$k = 1; 
	$sql2 = 'SELECT t0.IDNUCLEO, max(t1.IDRIC), max(t2.NOMINATIVO) as nome FROM ca3_nucleo as t0 INNER JOIN ca3_interventi_'.$anno.' as t1 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t0.TIPOFAM like "T" AND t1.IDSERVIZIO = '.$idservizio.' AND t1.DECISIONE like "A" GROUP BY t0.IDNUCLEO ORDER BY nome'; 
	$dati2 = mysqli_query($conn, $sql2); 
	while ($row2 = mysqli_fetch_row($dati2))
	 {
	  // autorizzazione
	  $sql3 = 'SELECT DATADEC, DATASCAD, QTA FROM ca3_interventi_'.$anno.' WHERE IDRIC = '.$row2[1];
	  $dati3 = mysqli_query($conn, $sql3);
	  $row3 = mysqli_fetch_row($dati3);
	  if ($row3[1] >= date('Ymd')) 
		 { 
		  $stato = '<span style="color: blue;">ATTIVA</span>'; 
		  if ($row3[1] == $row3[0]) { $stato .= '<div style="color: red; font-size: .8em;">GIORNALIERO</div>'; }
		 }
	  if ($row3[1] < date('Ymd')) { $stato = '<span style="color: red;">SCADUTA</span>'; }
	  // passaggio
	  $ultpass = ''; 
	  $sql_p = 'SELECT MAX(DATA) FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND IDNUCLEO = '.$row2[0].' AND DATA <= "'.date('Ymd').'"';
	  $dati_p = mysqli_query($conn, $sql_p);
	  if (mysqli_num_rows($dati_p)) { $row_p = mysqli_fetch_row($dati_p); $ultpass = $row_p[0]; }
	  // passaggi nei 30 gg
	  $numpass = 0;
	  $sql_p = 'SELECT count(*) FROM ca3_servizi_gg_'.$anno.' WHERE DATA >= "'.$dal.'" AND IDSERVIZIO = '.$idservizio.' AND IDNUCLEO = '.$row2[0].' AND DATA <= "'.date('Ymd').'"';
	  $dati_p = mysqli_query($conn, $sql_p);
	  if (mysqli_num_rows($dati_p)) { $row_p = mysqli_fetch_row($dati_p); $numpass = $row_p[0]; }
	  // passaggi residui
	  if ($row3[2] > 0)
		 {
		  $respass = 0;
		  $sql_p = 'SELECT count(*) FROM ca3_servizi_gg_'.$anno.' WHERE DATA >= "'.$row3[0].'" AND IDSERVIZIO = '.$idservizio.' AND IDNUCLEO = '.$row2[0].' AND DATA <= "'.date('Ymd').'"';
		  $dati_p = mysqli_query($conn, $sql_p);
		  if (mysqli_num_rows($dati_p)) { $row_p = mysqli_fetch_row($dati_p); $respass = $row_p[0]; }
		 }
	  
	  if ($attultpass == 'S') 
		 { 
		  if ($stato_aut == 'T' AND $ultpass >= amg($data1) AND $ultpass <= amg($data2)) { $sel = 'S'; } else { $sel = 'N'; }
		  if ($row3[1] >= date('Ymd') AND $stato_aut == 'A' AND $ultpass >= amg($data1) AND $ultpass <= amg($data2)) { $sel = 'S'; }
		  if ($row3[1] < date('Ymd') AND $stato_aut == 'S' AND $ultpass >= amg($data1) AND $ultpass <= amg($data2)) { $sel = 'S'; }
		  if ($row3[1] > date('Ymd') AND $row3[1] <= $entro AND $stato_aut == 'I' AND $ultpass >= amg($data1) AND $ultpass <= amg($data2)) { $sel = 'S'; }
		 }
	  else
		 { 
		  if ($stato_aut == 'T') { $sel = 'S'; } else { $sel = 'N'; }
		  if ($row3[1] >= date('Ymd') AND $stato_aut == 'A') { $sel = 'S'; }
		  if ($row3[1] < date('Ymd') AND $stato_aut == 'S') { $sel = 'S'; }
		  if ($row3[1] > date('Ymd') AND $row3[1] <= $entro AND $stato_aut == 'I') { $sel = 'S'; }
		 }

		 
	  if ($sel == 'S')
		 {
		  $output .= '<tr style="background-color: #ffffff;">';
		  $desc_anag = ' ['.strzero($row2[0],6).']';
		  $desc_anag .= '<br>'.ctod($row2[3]).' '.trova_stato($row2[4]); 
		  $bordo = 'border-top: solid thin;';
		  $output .= '<td style="text-align: center; font-weight: bold; '.$bordo.'">'.$k.'</td>';
		  $output .= '<td style=" border-top: solid thin;">';
		  if ($_SESSION['livop'] < 6)
		     {
		      $output .= '<a href="sch_servizi_new.php?idservizio='.$idservizio.'&idnucleo='.$row2[0].'" style="text-decoration: underline;" title="Visualizza calendario" target="_blank">'.$row2[2].'</a>';
			 } else { $output .= $row2[2]; }
		  $output .= $desc_anag.'</td>';
		  $output .= '<td style="text-align: center; '.$bordo.'"><input type="checkbox" name="s_'.strzero($row2[0],6).'"></td>';
		  // per estrazione excel
		  $output .= '<input type="hidden" name="p_'.strzero($row2[0],6).'">';
		  $output .= '<td style="text-align: center; '.$bordo.'">'.ctod($row3[0]).'</td>';
		  $output .= '<td style="text-align: center; '.$bordo.'">';
		  $output .= ctod($row3[1]);
		  if ($row3[2] > 0) { $output .= '<div style="font-size: .8em;">Assegnazione : '.$row3[2].'</div>'; }
		  $output .= '</td>';
		  $output .= '<td style="text-align: center; '.$bordo.'">'.$stato.'</td>';
		  $output .= '<td style="font-size: .8em; text-align: center; '.$bordo.'">';
		  if ($ultpass) { $output .= 'Ultimo '.ctod($ultpass).'<br>'; }
		  if ($row3[2] > 0) { $respass = $row3[2] - $respass; $output .= 'Residui : '.$respass.'<br>'; }
		  if ($numpass) { $output .= '<i>Nei 30gg. : '.$numpass.'</i>'; }
		  $output .= '</td>';
		  $output .= '<td style="text-align: center; '.$bordo.'">';
		  $output .= '<a onClick="return confirm(\'Confermi la cancellazione?\')" href="?azione=cancella&idservizio='.$idservizio.'&idric='.$row2[4].'&anno='.$anno.'"><img src="images/cancel_f2.png" style="width: 20px;" title="Cancella dettaglio"></a>';
		  $output .= '</td>';
		  $k++;
		  $output .= '</tr>';
		 } 
	 }
    $output .= '</table>'; 
	$output .= '</form>'; 
	
	$output .= '<div style="clear: both;"></div>';
	   
   }

if ($azione == 'cancella')
   {
	$idric = filter_input (INPUT_GET, 'idric', FILTER_SANITIZE_NUMBER_INT);   
	$anno = filter_input (INPUT_GET, 'anno', FILTER_SANITIZE_NUMBER_INT);   
	$idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT);   
	
    $isql = 'DELETE FROM ca3_interventi_'.$anno.' WHERE IDRIC = '.$idric;
	mysqli_query($conn, $isql);
	
	header('Location:?idservizio='.$idservizio);
   }

if ($azione == 'preaggiorna' AND isset($_POST['aggiornamento']))
   {
    $specpagina = 'Aggiornamento multiplo autorizzazioni';
	$idservizio = filter_input (INPUT_POST, 'idservizio', FILTER_SANITIZE_NUMBER_INT);   
	$aidnucleo = array();
	foreach ($_POST as $key => $val)
	 { if (substr($key,0,2) == 's_') { $aidnucleo[] = substr($key,2,6) + 0; } }
	$num = count($aidnucleo);
	
	$output .= '<form method="post" action="?azione=salva">';
	$output .= '<input type="hidden" name="idservizio" value="'.$idservizio.'">';
	$output .= '<table border="0" width="98%" cellpadding="8" style="margin: 30px 0 0 10px; border: solid;">';
	$adate_servizio = '';
	$sql2 = 'SELECT * FROM ca3_servizi WHERE IDSERVIZIO = '.$idservizio;
	$dati2=mysqli_query($conn,$sql2);  
	$row2=mysqli_fetch_assoc($dati2);
  
	$output .= '<tr>';
	$output .= '<td valign="top" colspan="2" style="border-bottom: solid 1px;">';
		$output .= '<table border="0" width="100%" cellpadding="4" style="margin: 10px 0 0 0px; border: solid thin blue;">';
		$output .= '<tr bgcolor="#eeeeee">';
		$output .= '<td width="15%" align="center"><b>Data inizio</b></td>';
		$output .= '<td width="15%" align="center"><b>Data fine</b></td>';
		$output .= '<td width="70%" align="center"><b>Nominativi da autorizzare : <span style="color: red;">'.$num.'</span></b></td>';
		$output .= '</tr>';
		$output .= '<tr>';
		$output .= '<td align="center">';
		$output .= '<input type="text" id="datain" name="datain" value="'.date('dmY').'" maxlength="8" style="width: 100px;">';
		$output .= '</td>';
		$output .= '<td align="center">';
		$output .= '<input type="text" id="datafine" name="datafine" value="3112'.date('Y').'" maxlength="8" style="width: 100px;">';
		$output .= '</td>';
		$output .= '<td>';
			$output .= '<table style="width: 100%; margin-top: 5px;">';
			$c = 4;
			foreach ($aidnucleo as $val)
			 {
			  if ($c == 4) { $output .= '<tr>'; $c = 0; }
			  $output .= '<td style="width: 25%;">';
			  $output .= trova_titolare($val);
			  $output .= '</td>';
			  $c++;
			  $output .= '<input type="hidden" name="s_'.strzero($val,6).'" value="X">';
			 }
			$output .= '</table>'; 
		$output .= '</td>';
		$output .= '</tr>';
		$output .= '</table>';	 
	$output .= '</td>';
	$output .= '</tr>';

	$output .= '<tr style="border-bottom: solid; background-color: #dddddd;">';
	$output .= '<td colspan="3" style="text-align: right; padding: 12px 20px 12px 0;">';
	if ($num > 0) { $output .= '<input type="submit" value="Conferma e salva i dati" />'; }
	$output .= '<a href="javascript:window.close()" style="text-decoration: none;"><span style="margin-left: 10px; background: #eee; color: black; border-radius: 4px; padding: 4px; font-size: 15px; font-weight: bold; cursor: pointer; border: solid thin; ">Torna all&rsquo;elenco</span></a>';
	$output .= '</td>'; 
	$output .= '</tr>'; 
	$output .= '</table>';
	$output .= '</form>'; 
   }

if ($azione == 'preaggiorna' AND isset($_POST['estrazione']))
   {
	$idservizio = filter_input (INPUT_POST, 'idservizio', FILTER_SANITIZE_NUMBER_INT);   
	$anno = filter_input (INPUT_POST, 'anno', FILTER_SANITIZE_NUMBER_INT);   
	$aidnucleo = array();
	foreach ($_POST as $key => $val)
	 { if (substr($key,0,2) == 'p_') { $aidnucleo[] = substr($key,2,6) + 0; } }
	$num = count($aidnucleo);
	
	$output .= '<html><body>';
	$output .= '<table style="border: solid;">';
	$output .= '<tr>';
	$output .= '<td style="width: 50px; font-weight: bold; text-align: center; border: solid thin;">N</td>';
	$output .= '<td style="width: 300px; font-weight: bold; text-align: center; border: solid thin; border: solid thin;">Nominativo</td>';
	$output .= '<td style="width: 150px; font-weight: bold; text-align: center; border: solid thin;">Nazionalit&agrave;</td>';
	$output .= '<td style="width: 100px; font-weight: bold; text-align: center; border: solid thin;">Componenti nucleo</td>';
	$output .= '<td style="width: 100px; font-weight: bold; text-align: center; border: solid thin;">Minorenni</td>';
	$output .= '<td style="width: 100px; font-weight: bold; text-align: center; border: solid thin;">Data inizio</td>';
	$output .= '<td style="width: 100px; font-weight: bold; text-align: center; border: solid thin;">Data fine</td>';
	$output .= '<td style="width: 100px; font-weight: bold; text-align: center; border: solid thin;">Passaggi periodo</td>';
	$output .= '</tr>';
	
	$n = 1;
	foreach ($aidnucleo as $idnucleo)
	 {
	  $componenti = 0;
	  $sql = 'SELECT t2.DTNASC, t1.TIPOFAM, t2.NOMINATIVO, t2.CCAT FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.IDNUCLEO = '.$idnucleo.' AND (t1.DATAFINE IS NULL OR t1.DATAFINE like "")'; 
	  $dati = mysqli_query($conn, $sql);  
      $annomin = date('Y') - 18; $datanascmin = $annomin.date('md'); $minori = 0;
	  while ($row = mysqli_fetch_row($dati))
	   {
		$componenti++;
		if ($row[0] AND $row[0] > $datanascmin) { $minori++; }
		if ($row[1] == 'T') 
		   { 
	        $nominativo = $row[2]; 
			$naz = 'ITALIA';
			if (substr($row[3],0,1) == 'Z') { $naz = trova_stato($row[3]); }
		   }
	   }
	  
	  
	  $sql3 = 'SELECT DATADEC, DATASCAD FROM ca3_interventi_'.$anno.' WHERE IDNUCLEO = '.$idnucleo.' AND IDSERVIZIO = '.$idservizio.' ORDER BY DATADEC DESC';
	  $dati3 = mysqli_query($conn, $sql3);
	  $row3 = mysqli_fetch_row($dati3);
	  $data_inizio = $row3[0]; $data_scadenza = $row3[1];
	  
	  $sql3 = 'SELECT count(*) FROM ca3_servizi_gg_'.$anno.' WHERE IDNUCLEO = '.$idnucleo.' AND IDSERVIZIO = '.$idservizio.' AND DATA >= "'.$data_inizio.'" AND DATA <= "'.date('Ymd').'"';
	  $dati3 = mysqli_query($conn, $sql3);
	  $row3 = mysqli_fetch_row($dati3);
	  $passaggi = $row3[0]; 
	  
	  
	  $output .= '<tr>';
	  $output .= '<td style="text-align: center; border: solid thin;">'.$n.'</td>';
	  $output .= '<td style="border: solid thin;">'.$nominativo.'</td>';
	  $output .= '<td style="border: solid thin;">'.$naz.'</td>';
	  $output .= '<td style="text-align: center; border: solid thin;">'.$componenti.'</td>';
	  $output .= '<td style="text-align: center; border: solid thin;">'.$minori.'</td>';
	  $output .= '<td style="text-align: center; border: solid thin;">'.ctod($data_inizio).'</td>';
	  $output .= '<td style="text-align: center; border: solid thin;">'.ctod($data_scadenza).'</td>';
	  $output .= '<td style="text-align: center; border: solid thin;">'.$passaggi.'</td>';
	  $output .= '</tr>';
	  $n++;	 
	 }
	
	$output .= '</table>';
	$output .= '</body></html>';

	$nomefile = 'autorizzati_'.date('Ymd').'.xls'; 
	header('Content-Type: application/ms-excel');
	header('Content-Disposition:  attachment; filename='.$nomefile);

	echo $output;
	exit();
   }

if ($azione == 'preaggiorna' AND isset($_POST['stampa_badge']))
   {
	// PROCEDURA GENERAZIONE BARCODE
	require_once('barcodegen/class/BCGColor.php');
	require_once('barcodegen/class/BCGDrawing.php');
	require_once('barcodegen/class/BCGcode93.barcode.php');
	require_once('barcodegen/class/BCGcode128.barcode.php');

	$colorFront = new BCGColor(0, 0, 0);
	$colorBack = new BCGColor(255, 255, 255);

	// Barcode Part
	//tipo del bar cod

	// procedura stampa PDF
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	$pdf=new FPDF();
	//$pdf = new FPDF('L','mm',array(85,55));
	//$pdf->Open();

	$pdf->SetTopMargin(5); 
	$pdf->SetLeftMargin(5); 
	$pdf->SetRightMargin(5); 

	$pdf->AddPage();

	$aidnucleo = array();
	foreach ($_POST as $key => $val)
	 { if (substr($key,0,2) == 'p_') { $aidnucleo[] = substr($key,2,6) + 0; } }
	
	$i = 0;
	foreach ($aidnucleo as $idnucleo)
	 {
	  $i++;
	  $sql = 'SELECT t1.NOMINATIVO, t1.DTNASC, t1.IDANAG FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.TIPOFAM like "T" AND t2.IDNUCLEO = '.$idnucleo;
	  $dati = mysqli_query($conn, $sql);  
	  $row = mysqli_fetch_row($dati); 
	  $bc_idanag = strzero($row[2],6);
	  $bc_nominativo = trim($row[0]);
	  $bc_dtnasc = $row[1];
	  unlink('barcodegen/codici/'.$bc_idanag.'.png');

		$code = new BCGcode128();
		$code->setScale(2);
		$code->setColor($colorFront, $colorBack);
	  
	  $string = $bc_idanag.'*'.$bc_dtnasc;
	  $code->parse($string);

	  // Drawing Part
	  $drawing = new BCGDrawing('barcodegen/codici/'.$bc_idanag.'.png', $colorBack);
	  $drawing->setBarcode($code);
	  $drawing->draw();
	  // utilizzare  il valore correlato al formato dell'immagine
	  $drawing->finish(BCGDrawing::IMG_FORMAT_PNG);
	  
	  $y = $pdf->GetY()-2;
	  $pdf->Image('images/logo_caritas.jpg',5,$y,15);
	        $pdf->SetFont('arial','',16);
			$pdf->Cell(75,5,'Caritas',0,1,'R');
			$pdf->SetFont('arial','',11);
			$pdf->Cell(75,5,'Badge utilizzo servizi',0,1,'R');
			$pdf->Ln(5);
			$pdf->MultiCell(75,4,utf8_decode(trova_centro($_SESSION['idcentroop'])),0,35);
			$pdf->Ln(3);
			//$pdf->SetY(29);
			$pdf->Cell(75,5,substr($bc_nominativo,0,30),0,1);
		//$pdf->Image('barcodegen/codici/'.$bc_idanag.'.png',8,37,70,15);
		$y = $pdf->GetY()+2;
		$pdf->Image('barcodegen/codici/'.$bc_idanag.'.png',8,$y,70,15);
	    $pdf->Ln(32);
		
		if ($i == 5) { $pdf->AddPage(); $i = 0; }
	 }
	 
	$pdf->Output();
	exit();
   }

   
if ($azione == 'salva')
   {
    $datain = amg($_POST['datain']);
	$anno1 = substr($datain,0,4); $anno_prec = $anno1 - 1;
    $datafine = amg($_POST['datafine']);
	$anno2 = substr($datafine,0,4);
	if ($anno2 != $anno1) { $datafine = $anno1.'1231'; }
	
	// esiste tabella
	$tab_ex = 'N'; $tabella = 'ca3_interventi_'.$anno1; $tabella_prec = 'ca3_interventi_'.$anno_prec;
    $dati = mysqli_query($conn,'SHOW TABLES');
    while ($row = mysqli_fetch_row($dati))
     { if ($row[0] == $tabella) { $tab_ex = 'S'; } }
	if ($tab_ex == 'N') { mysqli_query($conn,'CREATE TABLE '.$tabella.' LIKE '.$tabella_prec); }
	
	foreach ($_POST as $key => $val)
	 { 
	  if (substr($key,0,2) == 's_') 
	     { 
		  $idnucleo = substr($key,2,6) + 0; 
		  $isql = 'INSERT INTO ca3_interventi_'.$anno1.'(IDNUCLEO, IDCENTRO, DATARIC, IDSERVIZIO, DECISIONE, DATADEC, DATASCAD, IDASC, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$_SESSION['idcentroop'].', "'.date('Ymd').'", '.$_POST['idservizio'].', "A", "'.$datain.'", "'.$datafine.'", '.$_SESSION['idop'].', '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		  mysqli_query($conn, $isql); 
		 } 
	 }
   
    header('Location:?');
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