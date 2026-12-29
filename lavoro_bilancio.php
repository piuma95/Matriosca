<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Selezione famiglie su lavoro e entrate economiche';
$output = '';

$azione = 'richiesta';
if (isset($_REQUEST['azione'])) { $azione = $_REQUEST['azione']; } 
if (isset($_POST['procedi'])) { $azione = 'elenco'; } 

$asitlav_sel['A'] = 'Disoccupata/o';
$asitlav_sel['A1'] = 'Disoccupata/o da meno di 1 anno';
$asitlav_sel['A2'] = 'Disoccupata/o da 1 - 3 anni';
$asitlav_sel['A3'] = 'Disoccupata/o da oltre 3 anni';
$asitlav_sel['A4'] = 'Cassa integrazione - Mobilit&agrave; e simili';
$asitlav_sel['A5'] = 'Studente a tempo pieno';
$asitlav_sel['A6'] = 'Lavoro non retribuito (es. casalingo)';
$asitlav_sel['B'] = 'Inabile al lavoro';
$asitlav_sel['C'] = 'Pensionata/o';
$asitlav_sel['D'] = 'Occupata/o';
$asitlav_sel['D1'] = 'Occupata/o a tempo indeterminato';
$asitlav_sel['D3'] = 'Lavoro a tempo determinato o a progetto';
$asitlav_sel['D4'] = 'Borsa lavoro, lavoro accessorio, tirocinio';
$asitlav_sel['D2'] = 'Occupata/o senza copertura previdenziale';

$areddito_sel['A'] = 'Reddito da lavoro'; 
$areddito_sel['Q'] = 'Reddito da tirocinio - lavoro accessorio - cantiere';  
$areddito_sel['H'] = 'Assegno di mantenimento da coniuge';
$areddito_sel['W'] = 'Assegno unico figli a carico'; // MANCAVA
$areddito_sel['N'] = 'Sussidio di disoccupazione';
$areddito_sel['O'] = 'Mobilit&agrave;';
$areddito_sel['P'] = 'Cassa integrazione';
$areddito_sel['L'] = 'ADI - Assegno di inclusione';
$areddito_sel['Y'] = 'SFL - Supporto Formazione Lavoro'; // mancava
$areddito_sel['K'] = 'Contributo economico Comune'; // mancava
$areddito_sel['F'] = 'Pensione di invalidit&agrave;';
$areddito_sel['G'] = 'Indennit&agrave; di accompagnamento';
$areddito_sel['I'] = 'Pensione di inabilit&agrave;';
$areddito_sel['B'] = 'Pensione di vecchiaia';
$areddito_sel['C'] = 'Pensione sociale';
$areddito_sel['D'] = 'Pensione di anzianit&agrave;';
$areddito_sel['E'] = 'Pensione di reversibilit&agrave;';
$areddito_sel['J'] = 'Altre pensioni';

$areddito_col['A'] = 'red'; 
$areddito_col['Q'] = 'red';  
$areddito_col['H'] = 'blue';
$areddito_col['W'] = 'blue';
$areddito_col['N'] = 'blue';
$areddito_col['O'] = 'blue';
$areddito_col['P'] = 'blue';
$areddito_col['L'] = 'blue';
$areddito_col['Y'] = 'blue';
$areddito_col['K'] = 'blue';
$areddito_col['F'] = '#008000';
$areddito_col['G'] = '#008000';
$areddito_col['I'] = '#008000';
$areddito_col['B'] = '#000';
$areddito_col['C'] = '#000';
$areddito_col['D'] = '#000';
$areddito_col['E'] = '#000';
$areddito_col['J'] = '#000';

$agg_da = date('Y') - 1; $agg_da .= '0101';

if ($azione == 'richiesta')
   {
	$output = '<form id="info" name="info" action="?" method="post">';
	$output .= '<table border="0" width="98%" cellpadding="8" rules="rows" align="center" style="border: solid;">';
	$output .= '<tr><td bgcolor="#DDDDDD" width="35%">'; 
	$output .= '<b>Diocesi : </b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF" width="65%">'; 
	if ($_SESSION['iddiocesiop'] == 0)
	   {
	    $output .= '<select name="iddiocesi" onChange="document.info.submit()">';
		$sql = 'SELECT IDDIOCESI, NOME FROM ca2_diocesi';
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
	    $output .= trova_diocesi($_SESSION['iddiocesiop']);
		$iddiocesi = $_SESSION['iddiocesiop'];
		$output .= '<input type="hidden" name="iddiocesi" value="'.$iddiocesi.'">';
	   }
	if ($iddiocesi == 0) { $iddiocesi = 1; }
	$output .= '</td></tr>'; 
	$output .= '<tr><td bgcolor="#DDDDDD">'; 
	$output .= '<b>Centro : </b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF">'; 
	if ($_SESSION['idcentroop'] == 0 OR $_SESSION['idcentroop'] > 0 AND $_SESSION['livop'] == 2)
	   {
	    if ($idcentro == 0)
		   {
			$sql = 'SELECT IDCENTRO, NOME FROM ca2_centri WHERE IDDIOCESI = '.$iddiocesi.' ORDER BY IDCENTRO';
			$dati = mysqli_query($conn,$sql);
			$row = mysqli_fetch_row($dati);
			$idcentro = $row[0];
		   }	
	    $output .= '<select name="idcentro">';
		$sql = 'SELECT IDCENTRO, NOME, CITTA FROM ca2_centri WHERE IDDIOCESI = '.$iddiocesi.' ORDER BY CITTA, NOME';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati))
		 {
		  $str = '';
		  if ($idcentro == $row[0]) { $str = 'selected'; }
		  $output .= '<option value="'.$row[0].'" '.$str.'>'.$row[2].' - '.$row[1].'</option>';
		 }
		$output .= '</select>';
	   }
	else   
	   {
	    $output .= trova_centro($_SESSION['idcentroop']);
		$idcentro = $_SESSION['idcentroop'];
		$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
	   }
	$output .= '</td></tr>'; 
	$output .= '<tr><td bgcolor="#DDDDDD">'; 
	$output .= '<b>Situazione lavorativa </b> (dal '.ctod($agg_da).') <b>:</b> ';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF">'; 
	$output .= '<select name="sitlav">';
	$output .= '<option></option>';
	foreach ($asitlav_sel as $key => $val)
	 {
	  if (strlen($key) == 1)
	     { $output .= '<option value="'.$key.'" style="font-weight: bold;">'.$val.'</option>'; }
	  else	 
	     { $output .= '<option value="'.$key.'" style="font-style: italic;">- '.$val.'</option>'; }
	 }
	$output .= '</select>';
	$output .= '</td></tr>'; 
	$output .= '<tr><td bgcolor="#DDDDDD">'; 
	$output .= '<b>Entrate economiche ';
	$output .= '<select name="anno" style="font-size: .8em;">';
	for ($anno=date('Y');$anno>=date('Y')-1;$anno--)
	    {
		 $output .= '<option>'.$anno.'</option>';
		}
	$output .= '</select>';
	$output .= ' : </b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF">'; 
	$output .= '<select name="tipo_reddito">';
	$output .= '<option></option>';
	foreach ($areddito_sel as $key => $val)
	 {
	  $output .= '<option value="'.$key.'" style="color: '.$areddito_col[$key].';">'.$val.'</option>';
	 }
	$output .= '</select>';
	$output .= '</td></tr>'; 
	$output .= '<tr><td bgcolor="#DDDDDD" style="vertical-align: top; padding-top: 15px;">'; 
	$output .= '<b>Lavoro attuale o disponibilit&agrave; : </b>';
	$output .= '<div style="color: red; font-style: italic; font-size: 0.8em; margin-top: 5px;">(digita le prime quattro lettere e seleziona dall&rsquo;elenco)</div>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF">'; 
	$output .= '1. <input type="text" name="lavoro_disp1" id="lavoro_disp1" style="width: 93%; margin: 5px 0 0 0;"><br>';
	$output .= '2. <input type="text" name="lavoro_disp2" id="lavoro_disp2" style="width: 93%; margin: 5px 0 0 0;"><br>';
	$output .= '3. <input type="text" name="lavoro_disp3" id="lavoro_disp3" style="width: 93%; margin: 5px 0 0 0;"><br>';
	$output .= '<div style="margin: 15px 0 0 5px;"><a href="nstrb/mansioni_matriosca.pdf" target="_new" style="text-decoration: underline;">Visualizza elenco selezionabile</a></div>'; 
    $output .= '</td></tr>'; 
	$output .= '<tr bgcolor="#FFFFFF"><td colspan="2">'; 
	$output .= '<input type="submit" value="Procedi con la selezione" name="procedi" /> <input type="reset" value="Ripristina le richieste" />';
	$output .= '<span style="float: right; color: red; font-style: italic;">Obbligatorio impostare almeno una selezione</span>';
	$output .= '</td></tr>'; 
	$output .= '</table>'; 
	$output .= '</form>'; 
   }	

if ($azione == 'elenco')
   {
    $sql_select = ''; $sql_where = ''; $chiave = ''; $nr_lav = 0; $nr_ent = 0; 
	//
	$aidanag_lav = array(); $aidanag_ent = array(); $aidanag = array(); 
	//
    $chiave .= 'Diocesi di '.trova_diocesi($_POST['iddiocesi']).'<br>';
    $chiave .= trova_centro($_POST['idcentro']).'<br>';
	
	if (empty($_POST['sitlav']) AND empty($_POST['lavoro_disp1']) AND empty($_POST['lavoro_disp2']) AND empty($_POST['lavoro_disp3']) AND empty($_POST['tipo_reddito'])) { header('Location:?'); exit; }
	
	if (!empty($_POST['sitlav']) OR !empty($_POST['lavoro_disp1']) OR !empty($_POST['lavoro_disp2']) OR !empty($_POST['lavoro_disp3'])) 
	   { 
		// QUERY lavoro
		$sql_lav = 'SELECT t1.IDANAG FROM ca3_scheda_lavoro as t1 LEFT JOIN ca3_scheda_lavoro as t2 ON (t1.IDANAG=t2.IDANAG AND t1.IDCENTRO=t2.IDCENTRO AND t1.IDLAVORO < t2.IDLAVORO) WHERE t2.IDLAVORO IS NULL AND t1.DATAAGG >= "'.$agg_da.'" AND t1.IDCENTRO = '.$_POST['idcentro'].' '; 
		//$sql_lav = 'SELECT IDANAG FROM ca3_scheda_lavoro WHERE DATAAGG >= "'.$agg_da.'" AND IDCENTRO = '.$_POST['idcentro'].' ';

		if (!empty($_POST['sitlav']))  
		   { 
			$sql_lav .= 'AND t1.SITLAV like "'.$_POST['sitlav'].'%" '; 
			$chiave .= 'Situazione lavorativa aggiornata dal '.ctod($agg_da).' : '.$asitlav_sel[$_POST['sitlav']].'<br>';
		   }
		$str_mans = ''; $qu_disp = '';
		if (!empty($_POST['lavoro_disp1']))  
		   { 
			$lavoro_disp1 = $_POST['lavoro_disp1'];
			$sql2 = 'SELECT CODMANS FROM ca3_mansioni WHERE DESCRIZIONE like "'.$lavoro_disp1.'"';
			$dati2 = mysqli_query($conn,$sql2);    
			$row2 = mysqli_fetch_row($dati2);
			$str_mans .= $row2[0].','; 
			$chiave .= 'Lavoro o disponibilit&agrave; 1 : '.$lavoro_disp1.'<br>';
			$qu_disp .= ' OR t1.DISP_LAV_NEW like "%'.$row2[0].'%"';
		   }
		if (!empty($_POST['lavoro_disp2']))  
		   { 
			$lavoro_disp2 = $_POST['lavoro_disp2'];
			$sql2 = 'SELECT CODMANS FROM ca3_mansioni WHERE DESCRIZIONE like "'.$lavoro_disp2.'"';
			$dati2 = mysqli_query($conn,$sql2);    
			$row2 = mysqli_fetch_row($dati2);
			$mans2 = $row2[0]; $str_mans .= $row2[0].','; 
			$chiave .= 'Lavoro o disponibilit&agrave; 2 : '.$lavoro_disp2.'<br>';
			$qu_disp .= ' OR t1.DISP_LAV_NEW like "%'.$row2[0].'%"';
		   }
		if (!empty($_POST['lavoro_disp3']))  
		   { 
			$lavoro_disp3 = $_POST['lavoro_disp3'];
			$sql2 = 'SELECT CODMANS FROM ca3_mansioni WHERE DESCRIZIONE like "'.$lavoro_disp3.'"';
			$dati2 = mysqli_query($conn,$sql2);    
			$row2 = mysqli_fetch_row($dati2);
			$mans3 = $row2[0]; $str_mans .= $row2[0].','; 
			$chiave .= 'Lavoro o disponibilit&agrave; 3 : '.$lavoro_disp3.'<br>';
			$qu_disp .= ' OR t1.DISP_LAV_NEW like "%'.$row2[0].'%"';
		   }
		if (strlen($str_mans) > 0)
		   { 
			$str_mans = substr($str_mans,0,strlen($str_mans)-1);
			$sql_lav .= 'AND ( FIND_IN_SET(t1.LAVORO_SIGLA,"'.$str_mans.'")'.$qu_disp.' ) ';
		   }
		
		$dati_lav = mysqli_query($conn, $sql_lav); //echo $sql_lav.'<br>'; 
		$nr_lav = mysqli_num_rows($dati_lav);
	   }	
	   
	// QUERY entrate
	if (!empty($_POST['tipo_reddito']))  
	   {
	    $sql_ent .= 'SELECT IDANAG FROM ca3_bilancio_familiare WHERE ANNO like "'.$_POST['anno'].'" AND IDCENTRO = '.$_POST['idcentro'].' AND TIPO_REDDITO like "'.$_POST['tipo_reddito'].'" AND TIPO_SPESA IS NULL';
		$dati_ent = mysqli_query($conn, $sql_ent); //echo $sql_ent.'<br>'; 
		$nr_ent = mysqli_num_rows($dati_ent);
        $chiave .= 'Entrate economiche '.$_POST['anno'].' : '.$areddito_sel[$_POST['tipo_reddito']].'<br>';
	   }	
	
	if ($nr_lav > 0)
	   { //ECHO 'ci passi 1';
	    while ($row_lav = mysqli_fetch_row($dati_lav)) { $aidanag_lav[] = $row_lav[0]; }
	   }	
	if ($nr_ent > 0)
	   { //ECHO 'ci passi 2';
	    while ($row_ent = mysqli_fetch_row($dati_ent)) { $aidanag_ent[] = $row_ent[0]; }
	   }	
	if ($nr_lav > 0 AND $nr_ent == 0)
	   { //ECHO 'ci passi 3';
	    $aidanag = array_unique($aidanag_lav); 
	   }
	if ($nr_ent > 0 AND $nr_lav == 0)
	   { //ECHO 'ci passi 4';
	    $aidanag = array_unique($aidanag_ent); 
	   }
	if ($nr_lav > 0 AND $nr_ent > 0)
	   { //ECHO 'ci passi 5';
	    $aidanag = array_intersect($aidanag_lav,$aidanag_ent); $aidanag = array_unique($aidanag);
	   } 
	   
	$anom = array(); $aidnucleo = array();
	foreach ($aidanag as $idanag) 
	 { 
	  $sql_nom = 'SELECT t1.NOMINATIVO, t2.TIPOFAM, t2.IDNUCLEO FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.IDANAG = '.$idanag;
	  $dati_nom = mysqli_query($conn, $sql_nom);
	  $row_nom = mysqli_fetch_row($dati_nom);
	  $tipofam = 'T'; if ($row_nom[1] != 'T') { $tipofam = 'F'; }
	  $anom[] = $row_nom[0].'_'.$tipofam.'_'.strzero($idanag,6); 
	  $aidnucleo[$idanag] = $row_nom[2];
	 }
	$nr = count($anom);
	sort($anom);
	//exit;
    $output .= '<div style="font-size: 12px; margin-left: 12px;">Richieste :<br /></div>';
    $output .= '<div style="font-size: 12px; font-weight: normal; margin-left: 12px; margin-bottom: 15px;">'.$chiave.'</div>';
	
	$output .= '<form method="post" action="?azione=estrazione">';
	$output .= '<input type="hidden" name="tipo_reddito" value="'.$_POST['tipo_reddito'].'">';
	$output .= '<input type="hidden" name="anno" value="'.$_POST['anno'].'">';
    $output .= '<table border="0" width="98%" cellpadding="5" align="center" style="margin-top: 20px;">';
    $output .= '<tr bgcolor="#dddddd">';
    $output .= '<td>';
    $output .= 'Persone/famiglie trovate : <b>'.$nr.'</b>';
	if ($_SESSION['idcentroop'] > 0)
	   { $output .= '<span style="float: right;"><input type="submit" value="Estrai tabella Excel"></span>'; }
    $output .= '</td></tr>';
    $output .= '</table>';
    $output .= '<br />';
	//print_r($anom); exit;
	if ($nr > 0)
	   {
		$output .= '<table border="0" width="98%" cellpadding="4" align="center" rules="all" style="margin-top: 20px; border: solid; font-size: 11px;">';
		$output.='<tr bgcolor="#dddddd">';
		$output.='<td width="20%" align="center" style=" font-size: 12px;"><b>NOMINATIVO</b></td>';
		$output.='<td width="5%" align="center" style=" font-size: 12px;"><b>TIT<br>FAM</b></td>';
		$output.='<td width="8%" align="center" style=" font-size: 12px;"><b>DATA<br>NASCITA</b></td>';
		$output.='<td width="27%" align="center" style=" font-size: 12px;"><b>SITUAZIONE LAVORATIVA<br>NOTE</b></td>';
		$output.='<td width="25%" align="center" style=" font-size: 12px;"><b>LAVORO<br>DISPONIBILITA&rsquo;</b></td>';
		$output.='<td width="15%" align="center" style=" font-size: 12px;"><b>ENTRATE<br>ECONOMICHE</b></td>';
		$output.='</tr>';

		foreach ($anom as $val)
		 {
		  $lstr = strlen($val); 
		  $titfam = substr($val,$lstr-8,1); 
		  $atr = array(); $adt = array();
		  $idanag = intval(substr($val,$lstr-6,6)); 
		  $idnucleo = $aidnucleo[$idanag];
			  $output .= '<input type="hidden" name="sel_'.strzero($idanag,6).'" value="'.$titfam.'">';
			  $sql3 = 'SELECT DTNASC FROM ca3_anagrafe WHERE IDANAG = '.$idanag;
			  $dati3 = mysqli_query($conn,$sql3);    
			  $row3 = mysqli_fetch_row($dati3);
			  $dtnasc = $row3[0];
			  $sql3 = 'SELECT SITLAV, LAVORO_SIGLA, DISP_LAV_NEW, NOTE FROM ca3_scheda_lavoro WHERE IDCENTRO = '.$_POST['idcentro'].' AND IDANAG = '.$idanag.' ORDER BY DATAAGG DESC, IDLAVORO DESC'; 
			  $dati3 = mysqli_query($conn,$sql3);    
			  $row3 = mysqli_fetch_row($dati3);
			  $sitlav = $row3[0]; $lavoro_sigla = $row3[1]; $disp_lav_new = $row3[2]; $fine_anno = $_POST['anno'].'1231'; $note = $row3[3];
			  $sql3 = 'SELECT TIPO_REDDITO, DATA2, IDBILFAM FROM ca3_bilancio_familiare WHERE IDCENTRO = '.$_POST['idcentro'].' AND IDANAG = '.$idanag.' AND ANNO like "'.$_POST['anno'].'" AND TIPO_SPESA IS NULL ORDER BY DATAAGG DESC';
			  $dati3 = mysqli_query($conn,$sql3);    
			  while ($row3 = mysqli_fetch_row($dati3)) 
			   { 
		        $idbilfam = $row3[2];
			    $atr[$idbilfam] = $row3[0]; 
				if ($row3[1] AND $row3[1] < $fine_anno) { $adt[$idbilfam] = 'fino al '.ctod($row3[1]).'<br>'; } else { $adt[$idbilfam] = ''; }
			   }
		  $nominativo = substr($val,0,$lstr-9);
		  $output .= '<tr bgcolor="#ffffff" style="border-top: solid;">';
		  $output .= '<td style="font-weight: bold; vertical-align: top;">';
		  $output .= '<a href="sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$_POST['idcentro'].'" target="_new" style="text-decoration: underline;">'.$nominativo.'</a>';
		  $output .= '</td>';
		  $output .= '<td style="text-align: center; vertical-align: top;">';
		  $output .= $titfam;
		  $output .= '</td>';
		  $output .= '<td style="text-align: center; vertical-align: top;">';
		  $output .= ctod($dtnasc);
		  $output .= '</td>';
		  $output .= '<td style="vertical-align: top;">';
		  $output .= $asitlav[$sitlav];
          if ($note)
             {
              $output .= '<div style="border-top: solid thin; padding-top: 5px; font-style: italic; color: red;">'.nl2br($note).'</div>';
             }
		  $output .= '</td>';
		  $output .= '<td style="vertical-align: top;">';
		  if ($lavoro_sigla) { $output .= trova_mansione($lavoro_sigla).'<br>'; }
		  if ($disp_lav_new) 
		     { 
			  $als = EXPLODE(",",$disp_lav_new);
			  foreach ($als as $val) { $output .= trova_mansione($val).'<br>'; }
			 }
		  $output .= '</td>';
		  $output .= '<td style="vertical-align: top;">';
		  foreach ($atr as $key => $val) 
		   { $output .= $areddito_sel[$val].'<br>'; if ($adt[$key]) { $output .= '<b>'.$adt[$key].'</b>'; } }
		  $output .= '';
		  $output .= '</td>';
		  $output .= '</tr>';
		 } 
		 
		$output.='</table>';
		$output.='</form>';
	   } 
   }

if ($azione == 'estrazione')
   { 
	$output .= '<html><body>';
	$output .= '<table border="1">';
	$output .= '<tr>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>ID</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Nominativo</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Capofamiglia</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Codice Fiscale</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Genere</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Data nascita</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Luogo nascita</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Stato Nazione nascita</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Date presa in carico</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Numero pratica</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Ultimo aggiornamento</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>ISEE famiglia</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Scadenza ISEE</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Parrocchia</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Residenza</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Telefono</b></td>';
    // tipo reddito selezionato
    if (!empty($_POST['tipo_reddito']))
	   {
	    $output .= '<td align="center" bgcolor="#DDDDDD"><b>'.$areddito_sel[$_POST['tipo_reddito']].'</b></td>';
	    $output .= '<td align="center" bgcolor="#DDDDDD"><b>Data inizio</b></td>';
	    $output .= '<td align="center" bgcolor="#DDDDDD"><b>Data fine</b></td>';
	   }
	$output .= '</tr>';

	foreach ($_POST as $key => $val) 
	 {
	  if (substr($key,0,4) == 'sel_')
	     {
		  // anagrafe
		  $idanag = intval(substr($key,4,6));
		  $sql_anag = 'SELECT t1.*, t2.IDNUCLEO FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t1.IDANAG = '.$idanag;
		  $dati_anag = mysqli_query($conn, $sql_anag); 	
		  $row_anag = mysqli_fetch_assoc($dati_anag);
		  $idnucleo = $row_anag['IDNUCLEO'];
		  $nominativo = $row_anag['NOMINATIVO'];
		  $nominativo_cf = trova_titolare($idnucleo);
  		  $naz = ''; $lgnasc = ''; 
		  if ($row_anag['CCAT'])
		     {
			  $ccat = $row_anag['CCAT'];
			  if (substr($ccat,0,1) != 'Z') { $naz = 'ITALIA'; $lgnasc = trova_ccat($ccat); }
			  else { $naz = trova_stato($ccat); }
			 }
		  // carico
		  $sql_dett = 'SELECT IN_CARICO, IN_CARICO_FINE, NUMPRA, ULTAGG FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_SESSION['idcentroop']; 
		  $dati_dett = mysqli_query($conn, $sql_dett); 	
		  $row_dett = mysqli_fetch_assoc($dati_dett);
		  $in_carico = ctod($row_dett['IN_CARICO']);
		  if ($row_dett['IN_CARICO_FINE']) { $in_carico .= ' - '.ctod($row_dett['IN_CARICO_FINE']); }
		  // _main 
		  $statociv = ''; $isee = ''; $isee_scad = '';
		  $sql_main = 'SELECT STATO, ISEE, ISEE_SCAD FROM ca3_scheda_main WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_SESSION['idcentroop'].' ORDER BY DATAAGG DESC'; 
		  $dati_main = mysqli_query($conn, $sql_main); 	
		  if (mysqli_num_rows($dati_main) > 0)
		     {
			  $row_main = mysqli_fetch_row($dati_main);
			  $statociv = $astatociv[$row_main[0]];
			  if ($row_main[2]) { $isee = number_format($row_main[1],2,',',''); $isee_scad = $row_main[2]; }
			 } 
		  // contatti 
		  $sfd = 'N'; $parrocchia = ''; $residenza = ''; $tel = '';
		  $sql_cont = 'SELECT SFD, CODICE_P, INDRES, ISTATRES, TEL FROM ca3_scheda_contatti WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_SESSION['idcentroop'].' ORDER BY DATAAGG DESC'; 
		  $dati_cont = mysqli_query($conn, $sql_cont); 	
		  if (mysqli_num_rows($dati_cont) > 0)
		     {
			  $row_cont = mysqli_fetch_row($dati_cont);
			  $sfd = 'N';
			  if ($row_cont[0] AND $row_cont[0] != 'N') { $sfd = $asfd[$row_cont[0]]; }
			  if ($row_cont[1]) { $parrocchia = trova_parrocchia($row_cont[1]); }
			  if ($row_cont[2] AND $row_cont[3]) { $residenza = trova_comune($row_cont[3],'S').' '.$row_cont[2]; }
			  if ($row_cont[4]) { $tel = $row_cont[4]; }
			 } 
		  // tipo reddito selezionato
		  if (!empty($_POST['tipo_reddito']))
		     {
			  $sql_red = 'SELECT DATA1, DATA2 FROM ca3_bilancio_familiare WHERE IDANAG = '.$idanag.' AND IDCENTRO = '.$_SESSION['idcentroop'].' AND ANNO like "'.$_POST['anno'].'" AND TIPO_REDDITO like "'.$_POST['tipo_reddito'].'"';
			  $dati_red = mysqli_query($conn, $sql_red); 	
			  if (mysqli_num_rows($dati_red) > 0)
				 {
				  $row_red = mysqli_fetch_row($dati_red);
				  $red = 'SI'; 
				  //$data1 = '20220101'; $data2 = '20221231'; 
				  if ($row_red[0]) { $data1_red = ctod($row_red[0]); } else { $data1_red = ctod($data1); }
				  if ($row_red[1]) 
				     { 
					  $data2_red = ctod($row_red[1]); 
					  if ($row_red[1] < date('Ymd')) { $red = 'Attualmente NO'; }
					 } 
				  else { $data2_red = ctod($data2); }
				 } 
			 }
		  
		  $output .= '<tr bgcolor="#ffffff">';
		  $output .= '<td style="text-align: center;">'.$idanag.'</td>'; 
		  $output .= '<td style="">'.$nominativo.'</td>'; 
		  $output .= '<td style="">'.$nominativo_cf.'</td>'; 
		  $output .= '<td style="text-align: center;">'.$row_anag['CODFISC'].'</td>';
		  $output .= '<td style="text-align: center;">'.$row_anag['SESSO'].'</td>';
		  $output .= '<td style="text-align: center;">'.ctod($row_anag['DTNASC']).'</td>';
		  $output .= '<td style="">'.$lgnasc.'</td>'; 
		  $output .= '<td style="">'.$naz.'</td>'; 
		  $output .= '<td style="text-align: center;">'.$in_carico.'</td>';
		  $output .= '<td style="text-align: center;">'.$row_dett['NUMPRA'].'</td>';
		  $output .= '<td style="text-align: center;">'.ctod($row_dett['ULTAGG']).'</td>';
		  $output .= '<td style="">'.$isee.'</td>';
		  $output .= '<td style="text-align: center;">'.$isee_scad.'</td>';
		  $output .= '<td style="">'.$parrocchia.'</td>';
		  $output .= '<td style="">'.$residenza.'</td>';
		  $output .= '<td style="">'.$tel.'</td>';
		  // tipo reddito selezionato
		  if (!empty($_POST['tipo_reddito']))
		     {
			  $output .= '<td style="text-align: center;">'.$red.'</td>';
			  $output .= '<td style="text-align: center;">'.$data1_red.'</td>';
			  $output .= '<td style="text-align: center;">'.$data2_red.'</td>';
		     }
		  $output .= '</tr>';
		 } 
	 }
	$output .= '</table>';
	$output .= '</body></html>';

	$nomefile = 'elenco_'.date('Ymd').'.xls'; 
	header('Content-Type: ms-excel/application');
	header('Content-Disposition:  attachment; filename='.$nomefile);

	echo $output;
	exit();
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
<link rel="stylesheet" type="text/css" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.7.3/themes/base/jquery-ui.css" />
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.18/jquery-ui.min.js"></script>

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.css" rel="stylesheet">
	
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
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
			$nshow = 2;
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

					<div class="card shadow mb-4"> <!-- opzione 1 pagina introduzione -->	
					    <!--
						<div class="card-header py-3">
							<h6 class="m-0 font-weight-bold text-primary">Condizioni di selezione</h6>
						</div>
						-->
						<div class="card-body">
						<?php echo $output; ?>
						</div>
					</div>

				<!-- opzione 2 pagina introduzione -->	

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