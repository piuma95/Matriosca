<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Gestione Centri';
$output = '';

$azione = 'richiesta';
if (isset($_POST['procedi'])) 
   { $azione = 'elenco'; } 
else 
   { 
	if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
	if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
   }
if (isset($_POST['iddiocesi'])) { $iddiocesi = $_POST['iddiocesi']; } else { $iddiocesi = 1; } 

if ($azione == 'richiesta')
   { 
	$output .= '<form id="info" name="info" action="?" method="post">';
	$output .= '<table width="98%" cellpadding="10" bgcolor="#000000" align="center" style="margin-top: 10px; border: solid;">';
	$output .= '<tr style="border-bottom: solid thin;"><td bgcolor="#ffffff">';
	$output .= '<b>Diocesi</b>';
	$output .= '</td>'; 
	$output .= '<td valign="top" bgcolor="#ffffff">';
	if (!isset($_SESSION['iddiocesiop']))
	   {
		$output .= '<select name="iddiocesi" onChange="document.info.submit()">';
		$sql = 'SELECT IDDIOCESI, NOME FROM ca2_diocesi';
		$dati = mysqli_query($conn, $sql);
		while ($row = mysqli_fetch_row($dati))
		 {
		  $str = ''; if ($iddiocesi == $row[0]) { $str = 'selected'; }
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
	$output .= '</td></tr>'; 
	$output .= '<tr style="border-bottom: solid thin;"><td bgcolor="#ffffff">';
	$output .= '<b>Comune o zona</b>';
	$output .= '</td>'; 
	$output .= '<td valign="top" bgcolor="#ffffff">';
	$output .= '<select name="citta">';
	$output .= '<option value="0">Nessuna selezione</option>';
	$sql = 'SELECT CITTA FROM ca2_centri WHERE IDDIOCESI = '.$iddiocesi.' GROUP BY CITTA';
	$dati = mysqli_query($conn, $sql);
	while ($row = mysqli_fetch_row($dati))
	 {
	  $output .= '<option>'.$row[0].'</option>';
	 }
	$output .= '</select>';
	$output .= '</td></tr>'; 
	$output .= '<tr style="border-bottom: solid thin;"><td bgcolor="#ffffff">';
	$output .= '<b>Nome o indirizzo</b>';
	$output .= '</td>'; 
	$output .= '<td valign="top" bgcolor="#ffffff">';
	$output .= '<input type="text" name="txtric" size="60">';
	$output .= '</td></tr>'; 
	$output .= '<tr style="border-bottom: solid thin;"><td bgcolor="#ffffff">';
	$output .= '<b>Centro attivo</b>';
	$output .= '</td>'; 
	$output .= '<td valign="top" bgcolor="#ffffff">';
	foreach ($asino as $key => $val)
	 { $output .= '<input type="radio" name="attivo" value="'.$key.'">'.$val.'&nbsp;&nbsp;&nbsp;'; }
	$output .= '</td></tr>'; 
	$output .= '<tr bgcolor="#FFFFFF"><td colspan="2">'; 
	$output .= '<input type="submit" value="Procedi" name="procedi" />';
	$output .= '</td></tr>'; 
	$output .= '</table>'; 
	$output .= '</form>'; 
   }	

if ($azione == 'elenco')
   { 
    $chiave = '';
	$sql = 'SELECT * FROM ca2_centri WHERE 1'; 
	
	if (isset($_REQUEST['idcentro']))
	   {
	    $sql .= ' AND IDCENTRO = '.$_REQUEST['idcentro'];
		$chiave .= 'Centro '.trova_centro($_REQUEST['idcentro']).'<br>';
	   }
	if (!empty($_POST['iddiocesi']))
	   {
	    $sql .= ' AND IDDIOCESI = '.$_POST['iddiocesi'];
		$chiave .= 'Diocesi di '.trova_diocesi($_POST['iddiocesi']).'<br>';
	   }
	if (!empty($_POST['txtric']))
	   {
	    $sql .= ' AND (NOME like "%'.$_POST['txtric'].'%" OR INDIRIZZO like "%'.$_POST['txtric'].'%")';
		$chiave .= 'Nome o indirizzo : '.$_POST['txtric'].'<br>';
	   }
	if (!empty($_POST['citta']))
	   {
	    $sql .= ' AND CITTA like "'.$_POST['citta'].'"';
		$chiave .= 'Comune o zona : '.$_POST['citta'].'<br>';
	   }
	if (!empty($_POST['attivo']))
	   {
		if ($_POST['attivo'] == 'N')
		   {
			$sql .= ' AND DATAFINE IS NOT NULL AND DATAFINE not like ""';
			$chiave .= 'Centro non attivo<br>';
		   }
		if ($_POST['attivo'] == 'S')
		   {
			$sql .= ' AND (DATAFINE IS NULL OR DATAFINE like "")';
			$chiave .= 'Centro attivo<br>';
		   }
	   }
	$sql .= ' ORDER BY CITTA, NOME';	
	$dati = mysqli_query($conn, $sql); 
	
	$output .= '<div style="margin: 10px 0 20px 10px; font-size: 11px; font-weight: normal; float: left; width: 40%;"><b>Criteri di selezione</b><br>';
	$output .= $chiave;
	$output .= '</div>';
	
	if ($_SESSION['livop'] == 1 OR $_SESSION['livop'] == 2 AND $_SESSION['iddiocesiop'] == $iddiocesi)
	   {
		$output .= '<div style="float: right; text-align: right; width: 40%; font-weight: normal;">';
		$output .= '<a href="?azione=form&iddiocesi='.$iddiocesi.'" style="text-decoration: underline;">Inserisci nuovo Centro</a>';
		$output .= '</div>';
	   } 

    $output .= '<form method="post" action="?azione=estrazione">';
	$output .= '<table width="98%" cellpadding="8" align="center" bgcolor="#000000" style="border: solid; font-size: .9em;">';
    $output .= '<tr bgcolor="#ffffff" style="border-bottom: solid;">';
    $output .= '<td colspan="4" style="background-color: yellow; padding: 12px; font-weight: bold;">Centri rintracciati : '.mysqli_num_rows($dati);
	$output .= '</td>';
	$output .= '</tr>';
	$output.='<tr bgcolor="#dddddd" style="border-bottom: solid;">';
	$output.='<td width="5%"></td>';
	$output.='<td width="30%"><b>Denominazione</b></td>';
	$output.='<td width="33%"><b>Contatti e informazioni</b></td>';
	$output.='<td width="32%"><b>Attivit&agrave;</b></td>';
	$output.='</tr>';
		
	while ($row = mysqli_fetch_assoc($dati)) 
	     {
		  $idcentro = $row['IDCENTRO'];
		  $output .= '<input type="hidden" name="sel_'.strzero($idcentro,4).'" value="X">';
		  // accessi
		  $ultacc = 'sconosciuta';
		  $sql2 = 'SELECT max(DATAULTACC) FROM '.$db_main.'.accessi WHERE IDCENTRO = '.$idcentro;
		  $dati2 = mysqli_query($conn, $sql2);
		  $row2 = mysqli_fetch_row($dati2); 
		  if ($row2[0] > 0) 
		     { $ultacc = ctod($row2[0]); }
		  else
			 {
			  $sql2 = 'SELECT max(DATAULTACC) FROM '.$db_main.'.alt_accessi_rospo WHERE IDCENTRO = '.$idcentro;
			  $dati2 = mysqli_query($conn, $sql2);
			  $row2 = mysqli_fetch_row($dati2); 
			  if ($row2[0] > 0) { $ultacc = ctod($row2[0]); }
			 }
		  // aggiornamenti
		  $ultagg = 'sconosciuta';
		  $sql2 = 'SELECT max(ULTAGG) FROM ca2_anag_dett WHERE IDCENTRO = '.$idcentro; 
		  $dati2 = mysqli_query($conn, $sql2);
		  if (mysqli_num_rows($dati2) > 0) 
		     { 
			  $row2 = mysqli_fetch_row($dati2); 
		      if ($row2[0]) { $ultagg = ctod(substr($row2[0],0,8)); }
			 }
		  
		  $output .= '<tr bgcolor="#ffffff" style="border-bottom: solid thin;">';
		  $output .= '<td align="center" valign="top">';
		  $output .= '<a href="?azione=form&idcentro='.$row['IDCENTRO'].'"><img src="images/edit_f2.png" border="0" title="Aggiorna la scheda del Centro" height="25"></a><br>';
		  $output .= '<a href="admin_operatori.php?azione=elenco&idcentro='.$row['IDCENTRO'].'"><img src="images/utenti_f2.png" border="0" title="Elenco operatori" height="25"></a>';	 
		  $output .= '</td>';
		  $output .= '<td valign="top">';
		  $output .= $row['NOME'];
		  $output .= '<div style="color: red; font-style: italic; font-size: 0.8em; margin-top: 5px;">';
		  if ($row['DATAIN']) { $output .= 'Data avvio : '.ctod($row['DATAIN']).'<br>'; }
		  $output .= 'Ultimo accesso operatore : '.$ultacc.'<br>';
		  $output .= 'Ultimo aggiornamento dati : '.$ultagg.'<br>';
		  if ($row['DATAFINE']) { $output .= '<b>Data chiusura : '.ctod($row['DATAFINE']).'</b><br>'; }
		  $output .= '</div>';
		  $output .= '</td>';
		  $output .= '<td valign="top">';
		  $output .= $row['CITTA'].'<br>';
		  if ($row['INDIRIZZO']) { $output .= $row['INDIRIZZO'].'<br>'; }
		  if ($row['TEL']) { $output .= $row['TEL'].'<br>'; }
		  if ($row['EMAIL']) { $output .= '<a href="mailto:'.$row['EMAIL'].'">'.$row['EMAIL'].'</a><br>'; }
		  $sql2 = 'SELECT count(*) FROM '.$db_main.'.accessi WHERE IDCENTRO = '.$idcentro;
		  $dati2 = mysqli_query($conn,$sql2);
		  $row2 = mysqli_fetch_row($dati2);
		  $tutti = $row2[0];
		  $output .= '<br>Totale operatori : <b>'.$tutti.'</b>';
		  $output .= '<br><b>Accesso al sistema</b>';
		  $sql2 = 'SELECT LIVELLO, count(*) FROM '.$db_main.'.accessi WHERE OPERA like "S" AND IDCENTRO = '.$idcentro.' GROUP BY LIVELLO';
		  $dati2 = mysqli_query($conn,$sql2);
		  while ($row2 = mysqli_fetch_row($dati2))
		   { 
		    if ($row2[0] == 3) { $output .= '<br>Profilo referente : <b>'.$row2[1].'</b>'; }
		    if ($row2[0] == 4) { $output .= '<br>Profilo operatore : <b>'.$row2[1].'</b>'; }
		    if ($row2[0] == 5) { $output .= '<br>Profilo osservatore : <b>'.$row2[1].'</b>'; }
		   }
		  $sql2 = 'SELECT count(*) FROM '.$db_main.'.alt_accessi_rospo WHERE IDCENTRO = '.$idcentro;
		  $dati2 = mysqli_query($conn,$sql2);
		  $row2 = mysqli_fetch_row($dati2);
		  if ($row2[0] > 0) { $output .= '<br>Operatori esterni : <b>'.$row2[0].'</b>'; }
		  $output .= '</td>';
		  $output .= '<td valign="top">';
		  $in_carico = 0;
		  $sql2 = 'SELECT count(*) FROM ca2_anag_dett WHERE IDCENTRO = '.$idcentro.' AND (IN_CARICO_FINE IS NULL OR IN_CARICO_FINE like "")';
		  $dati2 = mysqli_query($conn,$sql2);
		  $row2 = mysqli_fetch_row($dati2); if ($row2[0] > 0) { $in_carico = $row2[0]; }
		  $output .= 'Titolari/famiglie in carico : <b>'.$in_carico.'</b>';
		  for ($a=date('Y');$a>=date('Y')-1;$a--)
		      {
			   $intinc = 0;
			   $sql2 = 'SELECT count(*) FROM ca3_incontri_'.$a.' WHERE IDCENTRO = '.$idcentro;
			   $dati2 = mysqli_query($conn,$sql2);
			   $row2 = mysqli_fetch_row($dati2); 
			   if ($row2[0] > 0) { $intinc = $row2[0]; }
		       $output .= '<br>Incontri '.$a.' : <b>'.$intinc.'</b>';
			  }
		  for ($a=date('Y');$a>=date('Y')-1;$a--)
		      {
			   $intreg = 0;
			   $sql2 = 'SELECT count(*) FROM ca3_interventi_'.$a.' WHERE IDCENTRO = '.$idcentro;
			   $dati2 = mysqli_query($conn,$sql2);
			   $row2 = mysqli_fetch_row($dati2); 
			   if ($row2[0] > 0) { $intreg = $row2[0]; }
		       $output .= '<br>Interventi registrati '.$a.' : <b>'.$intreg.'</b>';
			  }
		  for ($a=date('Y');$a>=date('Y')-1;$a--)
		      {
			   $servreg = 0;
			   $sql2 = 'SELECT count(*) FROM ca3_servizi_gg_'.$a.' as a1 INNER JOIN ca3_servizi as a2 USING(IDSERVIZIO) WHERE a2.IDCENTRO = '.$idcentro;
			   $dati2 = mysqli_query($conn,$sql2);
			   $row2 = mysqli_fetch_row($dati2); 
			   if ($row2[0] > 0) { $servreg = $row2[0]; }
		       $output .= '<br>Servizi giornalieri registrati '.$a.' : <b>'.$servreg.'</b>';
			  }
		  $output .= '</td>';
		  $output .= '</tr>';
		 }
	$output.='</table>';
	$output.='</form>';
   }

if ($azione == 'form')
   {
	$idcentro = 0; $iddiocesi = 0;
	if (isset($_REQUEST['idcentro'])) 
	   { 
		$idcentro = $_REQUEST['idcentro']; 
		$sql = 'SELECT * FROM ca2_centri WHERE IDCENTRO = '.$idcentro;
		$dati = mysqli_query($conn,$sql);
		$row = mysqli_fetch_assoc($dati);
		$iddiocesi = $row['IDDIOCESI'];
		$legend = 'Aggiornamento dati Centro';
	   }
	else 
	   { 
		$legend = 'Inserimento nuovo Centro'; 
		$iddiocesi = $_REQUEST['iddiocesi'];
	   }   
	
	$output .= '<form id="info" name="info" action="?azione=salva" method="post">';
	$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
	$output .= '<fieldset>';
	$output .= '<legend>'.$legend.'</legend>';
	$output .= '<div style="margin: 20px 0px 0px 15px;">';
	$output .= '<label for="diocesi">Diocesi : </label>';
		$output .= trova_diocesi($iddiocesi);
		$output .= '<input type="hidden" name="iddiocesi" value="'.$iddiocesi.'">';
	$output .= '<br><br>';
	$output .= '<label for="nome">Denominazione</label><br>';
	$output .= '<textarea id="nome" name="nome" style="width: 90%; height: 60px;">'.$row['NOME'].'</textarea>';
	$output .= '<br><br>';
	$output .= '<label for="nome">Collegamento anagrafe rete parrocchie</label> : ';
	$output .= '<select name="codice_p">';
	$output .= '<option></option>';
	$sql2 = 'SELECT * FROM ca2_anag_rete WHERE IDDIOCESI = '.$iddiocesi.' AND TIPO like "P" ORDER BY NOME';
	$dati2 = mysqli_query($conn,$sql2);
	while ($row2 = mysqli_fetch_assoc($dati2))
	 {
	  $str = ''; if ($row2['CODICE'] == $row['CODICE_P']) { $str = 'selected'; }
	  $output .= '<option value="'.$row2['CODICE'].'" '.$str.'>'.$row2['NOME'].'</option>';
	 }
	$output .= '</select>';
	$output .= '<br><br>';
	$output .= '<label for="nome">Comune o zona</label><br>';
	$output .= '<input type="text" name="citta" size="100" value="'.$row['CITTA'].'">';
	$output .= '<br><br>';
	$output .= '<label for="nome">Indirizzo</label><br>';
	$output .= '<textarea name="indirizzo" style="width: 90%; height: 60px;">'.$row['INDIRIZZO'].'</textarea>';
	$output .= '<br><br>';
	$output .= '<label for="telefono">Recapiti telefonici</label> : ';
	$output .= '<input type="text" name="tel" size="50" value="'.$row['TEL'].'">';
	$output .= '<br><br>';
	$output .= '<label for="email">Posta elettronica</label> : ';
	$output .= '<input type="text" name="email" size="70" value="'.$row['EMAIL'].'">';
	$output .= '<br><br>';
	$output .= '<label for="email">Data avvio</label> : ';
	$output .= '<input type="date" name="datain"  value="'.gma_new($row['DATAIN']).'">';
	$output .= '<br><br>';
	if (isset($_REQUEST['idcentro'])) 
	   { 
		$output .= '<label for="email">Data chiusura/sospensione</label> : ';
		$output .= '<input type="date" name="datafine" value="'.gma_new($row['DATAFINE']).'">';
		$output .= '<br><br>';
	   }	
	$output .= '<br><br><hr>';
	$output .= '<input type="submit" value="Salva i dati" />';
	$output .= '</div>';
	$output .= '</fieldset>';
	$output .= '</form>';
   }	 

if ($azione == 'form_rid')
   {
	$idcentro = $_SESSION['idcentroop']; 
	$sql = 'SELECT * FROM ca2_centri WHERE IDCENTRO = '.$idcentro;
	$dati = mysqli_query($conn,$sql);
	$row = mysqli_fetch_assoc($dati);
	$iddiocesi = $row['IDDIOCESI'];
	$legend = 'Aggiornamento dati Centro';
	
	$output .= '<form id="info" name="info" action="?azione=salva_rid" method="post">';
	$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
	$output .= '<fieldset>';
	$output .= '<legend>'.$legend.'</legend>';
	$output .= '<div style="margin: 20px 0px 0px 15px;">';
	$output .= '<label for="diocesi">Diocesi : </label>';
		$output .= trova_diocesi($iddiocesi);
		$output .= '<input type="hidden" name="iddiocesi" value="'.$iddiocesi.'">';
	$output .= '<br><br>';
	$output .= '<label for="nome">Denominazione</label><br>';
	$output .= '<textarea name="nome" style="width: 90%; height: 40px;" required>'.$row['NOME'].'</textarea>';
	$output .= '<br><br>';
	$output .= '<label for="nome">Comune o zona</label><br>';
	$output .= '<input type="text" name="citta" size="100" value="'.$row['CITTA'].'">';
	$output .= '<br><br>';
	$output .= '<label for="nome">Indirizzo</label><br>';
	$output .= '<textarea name="indirizzo" style="width: 90%; height: 40px;">'.$row['INDIRIZZO'].'</textarea>';
	$output .= '<br><br>';
	$output .= '<label for="telefono">Recapiti telefonici</label> : ';
	$output .= '<input type="text" name="tel" size="50" value="'.$row['TEL'].'">';
	$output .= '<br><br>';
	$output .= '<label for="email">Posta elettronica</label> : ';
	$output .= '<input type="text" name="email" size="70" value="'.$row['EMAIL'].'">';
	$output .= '<br><br>';
	$output .= '<label for="note">Note informative sul Centro</label><br>';
	$output .= '<textarea name="note" style="width: 90%; height: 80px;">'.$row['NOTE'].'</textarea>';
	$output .= '<br><br><hr>';
	$output .= '<input type="submit" value="Salva i dati" />';
	$output .= '</div>';
	$output .= '</fieldset>';
	$output .= '</form>';
   }	 

if ($azione == 'salva')
   { 
	$iddiocesi = $_POST['iddiocesi'];
	$nome = $_POST['nome'];
	$indirizzo = $_POST['indirizzo'];
	$citta = $_POST['citta'];
	$tel = $_POST['tel'];
	$email = $_POST['email'];
	$codice_p = 0; if (!empty($_POST['codice_p'])) { $codice_p = $_POST['codice_p']; }
	$datain = amg_new($_POST['datain']);
	$datafine = amg_new($_POST['datafine']);
	 
	if ($_POST['idcentro'] > 0)
	   {
		$idcentro = $_POST['idcentro'];
		$isql = 'UPDATE ca2_centri SET NOME = "'.$nome.'", INDIRIZZO = "'.$indirizzo.'", CITTA = "'.$citta.'", TEL = "'.$tel.'", EMAIL = "'.$email.'", CODICE_P = '.$codice_p.', DATAIN = "'.$datain.'", DATAFINE = "'.$datafine.'" WHERE IDCENTRO = '.$idcentro;
		mysqli_query($conn,$isql); 
	   }
	else	    
	   {
		$isql = 'INSERT INTO ca2_centri(IDDIOCESI, NOME, INDIRIZZO, CITTA, TEL, EMAIL, CODICE_P, DATAIN) VALUES("'.$iddiocesi.'", "'.$nome.'", "'.$indirizzo.'", "'.$citta.'", "'.$tel.'", "'.$email.'", '.$codice_p.', "'.$datain.'")';
		mysqli_query($conn,$isql);
		$idcentro = mysqli_insert_id($conn);
	   }
	   
	agglog($azione,'centri','idcentro='.$idcentro);
	   
	header('Location:?azione=elenco&idcentro='.$idcentro);   
   }	 

if ($azione == 'salva_rid')
   { 
	$nome = $_POST['nome'];
	$indirizzo = $_POST['indirizzo'];
	$citta = $_POST['citta'];
	$tel = $_POST['tel'];
	$email = $_POST['email'];
	$note = $_POST['note'];
	$idcentro = $_SESSION['idcentroop'];
	
	$isql = 'UPDATE ca2_centri SET NOME = "'.$nome.'", INDIRIZZO = "'.$indirizzo.'", CITTA = "'.$citta.'", TEL = "'.$tel.'", EMAIL = "'.$email.'", NOTE = "'.$note.'" WHERE IDCENTRO = '.$idcentro;
	mysqli_query($conn,$isql); 
	   
	agglog($azione,'centri','idcentro='.$idcentro);
	   
	header('Location:?azione=elenco&idcentro='.$idcentro);   
   }	 


if ($azione == 'estrazione_tutti')
   {
    $output = '<table>';
	$output .= '<tr style="">';
	$output .= '<td style="width: 190px; border: solid thin; font-weight: bold; background-color: #dddddd;">DIOCESI</td>';
	$output .= '<td style="width: 500px; border: solid thin; font-weight: bold; background-color: #dddddd;">CENTRO</td>';
	$output .= '<td style="width: 250px; border: solid thin; font-weight: bold; background-color: #dddddd;">COMUNE</td>';
	$output .= '<td style="width: 500px; border: solid thin; font-weight: bold; background-color: #dddddd;">INDIRIZZO</td>';
	$output .= '<td style="width: 160px; border: solid thin; font-weight: bold; background-color: #dddddd;">TELEFONO</td>';
	$output .= '<td style="width: 300px; border: solid thin; font-weight: bold; background-color: #dddddd;">MAIL</td>';
	$output .= '<td style="width: 500px; border: solid thin; font-weight: bold; background-color: #dddddd;">NOTE INFORMATIVE</td>';
	$output .= '</tr>';

    $sql = 'SELECT * FROM ca2_centri WHERE IDDIOCESI > 0 AND (DATAFINE IS NULL OR DATAFINE like "") ORDER BY IDDIOCESI, CITTA, NOME';
	$dati = mysqli_query($conn, $sql);
	while ($row = mysqli_fetch_assoc($dati))
	 { 
	  $output .= '<tr>';
	  $output .= '<td style="border: solid thin;">'.trova_diocesi($row['IDDIOCESI']).'</td>';
	  $output .= '<td style="border: solid thin;">'.utf8_decode($row['NOME']).'</td>';
	  $output .= '<td style="border: solid thin;">'.utf8_decode($row['CITTA']).'</td>';
	  $output .= '<td style="border: solid thin;">'.utf8_decode($row['INDIRIZZO']).'</td>';
	  $output .= '<td style="border: solid thin; text-align: left;">'.$row['TEL'].'</td>';
	  $output .= '<td style="border: solid thin;">'.$row['EMAIL'].'</td>';
	  $output .= '<td style="border: solid thin;">'.nl2br(utf8_decode($row['NOTE'])).'</td>';
	  $output .= '</tr>';
	 }
	
	$output .= '</table>';
	
	$nomefile = 'elenco_centri.xls'; 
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