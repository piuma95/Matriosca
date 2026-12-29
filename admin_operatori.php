<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Gestione Operatori';
$output = '';

$azione = 'richiesta';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
$idcentro = 0;
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
$txtric = '';
if (isset($_GET['txtric'])) { $txtric = filter_input (INPUT_GET, 'txtric', FILTER_SANITIZE_STRING); }
if (isset($_POST['txtric'])) { $txtric = filter_input (INPUT_POST, 'txtric', FILTER_SANITIZE_STRING); }

if ($azione == 'richiesta')
   { 
	$output .= '<form id="info" name="info" action="?azione=elenco" method="post">';
	$output .= '<table width="98%" cellpadding="10" bgcolor="#000000" align="center" style="margin-top: 10px; border: solid;">';
	$output .= '<tr style="border-bottom: solid thin;"><td bgcolor="#ffffff" style="width: 20%;">';
	$output .= '<b>Diocesi</b>';
	$output .= '</td>'; 
	$output .= '<td valign="top" bgcolor="#ffffff" style="width: 80%;">';
	$output .= '<select name="iddiocesi">';
	$output .= '<option></option>';
	$sql = 'SELECT IDDIOCESI, NOME FROM ca2_diocesi';
	$dati = mysqli_query($conn, $sql);
	while ($row = mysqli_fetch_row($dati))
	 {
	  $output .= '<option value="'.$row[0].'">'.$row[1].'</option>';
	 }
	$output .= '</select>';
	$output .= '</td></tr>'; 
	$output .= '<tr style="border-bottom: solid thin;"><td bgcolor="#ffffff">';
	$output .= '<b>Nominativo (o parte)</b>';
	$output .= '</td>'; 
	$output .= '<td valign="top" bgcolor="#ffffff">';
	$output .= '<input type="text" name="txtric" size="60">';
	$output .= '</td></tr>'; 
	$output .= '<tr style="border-bottom: solid thin;"><td bgcolor="#ffffff">';
	$output .= '<b>Effettuazione colloqui</b>';
	$output .= '</td>'; 
	$output .= '<td valign="top" bgcolor="#ffffff">';
	foreach ($asino as $key => $val)
	 { 
	  $output .= '<input type="radio" name="ascolta" value="'.$key.'"> '.$val.'&nbsp;&nbsp;&nbsp;'; 
	 }
	$output .= '</td></tr>'; 
	$output .= '<tr style="border-bottom: solid thin;"><td bgcolor="#ffffff">';
	$output .= '<b>Accesso al sistema</b>';
	$output .= '</td>'; 
	$output .= '<td valign="top" bgcolor="#ffffff">';
	$output .= '<input type="radio" name="livello" value="N"> NO&nbsp;&nbsp;&nbsp;&nbsp;';
	foreach ($alivello as $key => $val)
	 { 
	  if ($key > 1) 
	     { $output .= '<input type="radio" name="livello" value="'.$key.'"> '.$val.'&nbsp;&nbsp;&nbsp;&nbsp;'; }
	 }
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
	$sql = 'SELECT * FROM '.$db_main.'.accessi WHERE 1'; 
	
	if ($idcentro > 0)
	   {
	    $sql .= ' AND IDCENTRO = '.$idcentro;
		$chiave .= 'Centro '.trova_centro($idcentro).'<br>';
	   }
	if (!empty($_POST['iddiocesi']))
	   {
	    $sql .= ' AND IDDIOCESI = '.$_POST['iddiocesi'];
		$chiave .= 'Diocesi di '.trova_diocesi($_POST['iddiocesi']).'<br>';
		$iddiocesi = $_POST['iddiocesi'];
	   }
	if ($txtric)
	   {
	    $sql .= ' AND NOMINATIVO like "%'.$txtric.'%"';
		$chiave .= 'Nominativo (o parte) : '.$txtric.'<br>';
	   }
	if (isset($_POST['livello']))
	   {
		if ($_POST['livello'])
		   {
			if ($_POST['livello'] == 'N')
			   {
				$sql .= ' AND OPERA like "N"';
				$chiave .= 'Accesso al sistema : NO<br>';
			   }
			else
			   {
				$sql .= ' AND LIVELLO like "'.$_POST['livello'].'"';
				$chiave .= 'Accesso al sistema : '.$alivello[$_POST['livello']].'<br>';
			   }
		   }
	   }
	if (isset($_POST['ascolta']))
	   {
	    $sql .= ' AND ASCOLTA like "'.$_POST['ascolta'].'"';
		$chiave .= 'Effettuazione colloqui : '.$_POST['ascolta'].'<br>';
	   }
	$sql .= ' ORDER BY IDCENTRO, NOMINATIVO';	
	$dati = mysqli_query($conn, $sql); 
	
	$output .= '<div style="margin: 10px 0 20px 10px; font-size: 11px; font-weight: normal; float: left; width: 40%;"><b>Criteri di selezione</b><br>';
	$output .= $chiave;
	$output .= '</div>';
	
	if ($idcentro > 0)
	   {
		$output .= '<div style="float: right; text-align: right; width: 40%; font-weight: normal;">';
		$output .= '<a href="?azione=formins&idcentro='.$idcentro.'" style="text-decoration: underline;">Inserisci nuovo Operatore</a>';
		$output .= '</div>';
	   } 

	$output .= '<table width="98%" cellpadding="8" align="center" bgcolor="#000000" style="border: solid; font-size: .9em;">';
    $output .= '<tr bgcolor="#ffffff" style="border-bottom: solid;">';
    $output .= '<td colspan="4" style="background-color: yellow; padding: 12px; font-weight: bold;">Operatori rintracciati : '.mysqli_num_rows($dati).'</td>';
	$output .= '</tr>';
	$output.='<tr bgcolor="#dddddd" style="border-bottom: solid;">';
	$output.='<td width="5%"></td>';
	$output.='<td width="30%"><b>Nominativo</b></td>';
	$output.='<td width="33%"><b>Contatti e informazioni</b></td>';
	$output.='<td width="32%"><b>Attivit&agrave;</b></td>';
	$output.='</tr>';
		
	while ($row = mysqli_fetch_assoc($dati)) 
	     {
		  $idop = $row['IDOP']; $idcentro = $row['IDCENTRO']; $iddiocesi = $row['IDDIOCESI'];
		  $appartenenza = 'Amministrazione';
		  if ($idcentro > 0)
		     { $appartenenza = '<a href="admin_centri.php?azione=elenco&idcentro='.$idcentro.'" style="text-decoration: underline;">'.trova_diocesi_centro($idcentro).'</a>'; }
		  if ($idcentro == 0 AND $iddiocesi > 0)
		     { $appartenenza = 'DIOCESI DI '.trova_diocesi($iddiocesi); }
		  $appartenenza2 = '';	 
		  $sql2 = 'SELECT IDCENTRO, LIVELLO FROM '.$db_main.'.alt_accessi_rospo WHERE IDOP = '.$idop;	 
		  $dati2 = mysqli_query($conn, $sql2); 
		  while ($row2 = mysqli_fetch_row($dati2))
		   { 
		    $appartenenza2 .= '<br>'.trova_diocesi_centro($row2[0]).'<br>';
			$appartenenza2 .= '<font color="red">'.$alivello[$row2[1]].'</font><br>'; 
		   }
		  $attivita = '';
		  $inatt_6m = matriosca_utente_inattivo_6m($row);
		  if ($row['ASCOLTA'] == 'S') { $attivita .= '<br>Effettua colloqui'; }
		  if ($row['OPERA'] == 'S') 
		     { 
			  $attivita .= '<br>'.$alivello[$row['LIVELLO']]; 
			  $attivita .= '<br>LOGIN : '.$row['LOGIN']; 
			  if ($inatt_6m) { $attivita .= '<br><span style="background-color: #c82333; color: #fff; padding: 2px 5px; font-weight: bold;">INATTIVO &gt; 6 MESI (VERR&Agrave; BLOCCATO)</span>'; }
			  elseif (trim((string)$row['DATAAGG']) === '') { $attivita .= '<br><span style="color: #b85c00; font-weight: bold;">In attesa cambio pwd (1&deg; accesso)</span>'; }
			 }
		  elseif ($row['LIVELLO'] != 1 && (!empty($row['DATAULTACC']) || $inatt_6m))
		     {
			  $attivita .= '<br><span style="background-color: #c82333; color: #fff; padding: 2px 5px; font-weight: bold;">UTENZA BLOCCATA / NON ATTIVA</span>';
			 }
			 
		  $output .= '<tr bgcolor="#ffffff" style="border-bottom: solid thin;">';
		  $output .= '<td align="center" valign="top">';
		  $output .= '<a href="?azione=form&idopvar='.$row['IDOP'].'"><img src="images/edit_f2.png" border="0" title="Aggiorna la scheda Operatore" height="25"></a>';
		  $output .= '</td>';
		  $output .= '<td valign="top">';
		  $output .= utf8_encode($row['NOMINATIVO']);
		  $output .= '<div style="color: red; font-style: italic; font-size: 0.8em; margin-top: 5px;">';
		  if ($row['DATAINS']) { $output .= 'Data avvio : '.ctod($row['DATAINS']).'<br>'; }
		  if ($row['DATAAGG']) { $output .= 'Data aggiornamento : '.ctod($row['DATAAGG']).'<br>'; }
		  if ($row['DATAULTACC']) { $output .= 'Data ultimo accesso : '.ctod($row['DATAULTACC']).'<br>'; }
		  $output .= '</div>';
		  $output .= '</td>';
		  $output .= '<td valign="top">';
		  if ($row['NOME']) { $output .= 'Nome ascoltatore : '.$row['NOME'].'<br>'; }
		  if ($row['TEL']) { $output .= 'Tel : '.$row['TEL'].'<br>'; }
		  if ($row['EMAIL']) { $output .= '<a href="mailto:'.$row['EMAIL'].'">'.$row['EMAIL'].'</a><br>'; }
		  $output .= '</td>';
		  $output .= '<td valign="top">';
		  $output .= $appartenenza;
		  $output .= '<span style="color: red;">'.$attivita.'</span>';
		  // operatore servizi
			if ($row['LIVELLO'] == 6)
			   {
				if ($row['SERVIZI'])
				   {
					$liv_abil = EXPLODE(",",$row['SERVIZI']);
					$output .= '<ul>';
					foreach ($liv_abil as $idservizio)
					 {
					  if ($idservizio)
						 {
						  $sql3 = 'SELECT TIPO, NOME FROM ca3_servizi WHERE IDSERVIZIO = '.intval($idservizio);
						  $dati3 = mysqli_query($conn,$sql3);
						  $row3 = mysqli_fetch_assoc($dati3);
						  $output .= '<li>'.$atipo_s[$row3['TIPO']];
						  $output .= ' - '.$row3['NOME'].'</li>';
						 }
					 }	
					$output .= '</ul>';
				   } 
				else 
				   { 
			        $output .= '<div style=""><a href="?azione=form&idopvar='.$idop.'" style="text-decoration: underline;">Indicare i servizi</a> a cui l&rsquo;operatore deve accedere</div>'; 
				   }
			   }
		  //
		  if ($appartenenza2)
		     { $output .= '<div style="margin-top: 10px; font-style: italic;"><b>Altri accessi</b>'.$appartenenza2.'</div>'; }
		  $output .= '</td>';
		  $output .= '</tr>';
		 }
	if (isset($aaltri))	 
	   {
	    foreach ($aaltri as $idop)
		 {
		  $sql3 = 'SELECT * FROM '.$db_main.'.accessi WHERE IDOP = '.$idop;
	      $dati3 = mysqli_query($conn, $sql3); 
		  $row3 = mysqli_fetch_assoc($dati3);
		  $attivita = '<div style="background-color: yellow;">Operatore con accesso a pi&ugrave; centri</div>';
		  if ($row3['ASCOLTA'] == 'S') { $attivita .= '<br>Effettua colloqui'; }
		  if ($row3['OPERA'] == 'S') 
		     { 
			  $attivita .= '<br>'.$alivello[$row3['LIVELLO']]; 
			  $attivita .= '<br>LOGIN : '.$row3['LOGIN']; 
			 }
		  $output .= '<tr bgcolor="#ffffff">';
		  $output .= '<td align="center" valign="top">';
		  $output .= '</td>';
		  $output .= '<td valign="top">';
		  $output .= utf8_encode($row3['NOMINATIVO']);
		  $output .= '<div style="color: red; font-style: italic; font-size: 0.8em; margin-top: 5px;">';
		  if ($row3['DATAINS']) { $output .= 'Data avvio : '.ctod($row3['DATAINS']).'<br>'; }
		  if ($row3['DATAAGG']) { $output .= 'Data aggiornamento : '.ctod($row3['DATAAGG']).'<br>'; }
		  if ($row3['DATAULTACC']) { $output .= 'Data ultimo accesso : '.ctod($row3['DATAULTACC']).'<br>'; }
		  $output .= '</div>';
		  $output .= '</td>';
		  $output .= '<td valign="top">';
		  if ($row3['NOME']) { $output .= 'Nome ascoltatore : '.$row3['NOME'].'<br>'; }
		  if ($row3['TEL']) { $output .= 'Tel : '.$row3['TEL'].'<br>'; }
		  if ($row3['EMAIL']) { $output .= '<a href="mailto:'.$row3['EMAIL'].'">'.$row3['EMAIL'].'</a><br>'; }
		  $output .= '</td>';
		  $output .= '<td valign="top">';
		  $output .= $appartenenza;
		  $output .= '<div style="color: red;">'.$attivita.'</div>';
		  $output .= '</td>';
		  $output .= '</tr>';
		 }
	   }
	$output.='</table>';
   }

if ($azione == 'form')
   {
	$output .= '<form id="info" name="info" action="?azione=salva" method="post">';
	$output .= '<input type="hidden" name="tipo" value="'.$tipo.'">';

	$idopvar = filter_input (INPUT_GET, 'idopvar', FILTER_SANITIZE_NUMBER_INT);
	$sql = 'SELECT * FROM '.$db_main.'.accessi WHERE IDOP = '.$idopvar;
	$dati = mysqli_query($conn,$sql);
	$row = mysqli_fetch_assoc($dati);
	$iddiocesi = $row['IDDIOCESI'];
	$idcentro = $row['IDCENTRO'];
	$livello = $row['LIVELLO'];
	$servizi = $row['SERVIZI'];
	$sql2 = 'SELECT * FROM ca2_centri WHERE IDCENTRO = '.$idcentro;
	$dati2 = mysqli_query($conn,$sql2);
	$row2 = mysqli_fetch_assoc($dati2);
	$legend = 'Aggiornamento dati operatore';
	$output .= '<input type="hidden" name="idopvar" value="'.$idopvar.'">';

	$output .= '<fieldset>';
	$output .= '<legend>'.$legend.'</legend>';
	$output .= '<div style="margin: 20px 0px 0px 15px;">';
	$output .= '<label for="nominativo">Cognome e nome</label> : ';
	$output .= '<input type="text" id="nominativo" name="nominativo" size="70" value="'.$row['NOMINATIVO'].'">';
	$output .= '<br><br>';
	$output .= '<label for="telefono">Recapiti telefonici</label> : ';
	$output .= '<input type="text" name="tel" size="50" value="'.$row['TEL'].'">';
	$output .= '<br><br>';
	$output .= '<label for="email">Posta elettronica</label> : ';
	$output .= '<input type="text" name="email" size="70" value="'.$row['EMAIL'].'">';
	$output .= '<br><br><hr>';
	$output .= '<div style="color: red;">Appartenenza</div>';
	$output .= '<br>';
	$output .= '<label for="diocesi">';
	if ($iddiocesi > 0) { $output .= 'Diocesi di '; }
	$output .= trova_diocesi($iddiocesi);
	$output .= '</label>';
	$output .= '<input type="hidden" name="iddiocesi" value="'.$iddiocesi.'">';
	if ($idcentro > 0)
	   {
		$output .= '<br><br>';
		$output .= '<label for="centro">'.$atipo_centro[$row2['TIPO_CENTRO']].' : </label>';
		$output .= trova_centro($idcentro);
	    $output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
	   }
	$output .= '<br><br>';   
	$output .= '<font color="red">Ascoltatore : </font>';
	foreach ($asino as $key => $val)
	 {
	  $str = ''; if ($key == $row['ASCOLTA']) { $str = 'checked'; }
	  $output .= '<input type="radio" name="ascolta" value="'.$key.'" '.$str.'> '.$val;
	  $output .= '&nbsp;&nbsp;';
	 }
	$output .= '<br><br>'; 
	$output .= '<label for="nome">Pseudonimo o sigla</label> : ';
	$output .= '<input type="text" name="nome" size="70" value="'.$row['NOME'].'">';
	$output .= '<br><br><hr>';
	$output .= '<span style="color: red;">Accede al sistema informativo</span> : ';
	foreach ($asino as $key => $val)
	 {
	  $str = ''; if ($key == $row['OPERA']) { $str = 'checked'; }
	  $output .= '<input type="radio" name="opera" value="'.$key.'" '.$str.'> '.$val;
	  $output .= '&nbsp;&nbsp;';
	 }
	$inattivo_6m = matriosca_utente_inattivo_6m($row);
	if ($row['LIVELLO'] != 1 && ($row['OPERA'] != 'S' || $inattivo_6m))
	   {
		$output .= '<div style="margin-top: 10px; padding: 10px; border: 2px solid #c82333; background-color: #fff3cd;">';
		$output .= '<b style="color: #c82333;">Stato blocco / inattivit&agrave; (6 mesi):</b> ';
		$output .= ($inattivo_6m ? 'Ultimo accesso oltre 6 mesi fa ('.ctod(matriosca_data_rif_attivita($row)).'). ' : 'Utenza attualmente disattivata (OPERA = N). ');
		$output .= '<br><label style="margin-top: 6px; cursor: pointer; font-weight: bold;"><input type="checkbox" name="sblocca_inattivo" value="S"> Sblocca utenza (riattiva accesso e azzera contatore inattivit&agrave; 6 mesi)</label>';
		$output .= '</div>';
	   }
	$output .= '<br><br>';
	$output .= '<label for="livello">Livello di accesso</label> : ';
	$output .= '<select name="livello">';
	foreach ($alivello as $key => $val)
	 {
	  $str = ''; if ($livello == $key) { $str = 'selected'; }
	  $output .= '<option value="'.$key.'" '.$str.'>'.$key.' - '.$val.'</option>';
	 }
	$output .= '</select>';
	// solo per operatore servizi
	if ($livello == 6)
	   {
		$sql3 = 'SELECT IDSERVIZIO, TIPO, NOME, DATAFINE FROM ca3_servizi WHERE IDCENTRO = '.$idcentro;
		$dati3 = mysqli_query($conn,$sql3);
		if (mysqli_num_rows($dati3) > 0)
		   {
			$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
			$output .= '<tr style="border-bottom: solid; background-color: #ddd;">';
			$output .= '<td style="text-align: center; width: 5%;"></td>';
			$output .= '<td style="width: 30%;">TIPO SERVIZIO</td>';
			$output .= '<td style="width: 45%;">DENOMINAZIONE SERVIZIO</td>';
			$output .= '<td style="width: 20%; text-align: center;">DATA CHIUSURA</td>';
		    $output .= '</tr>';
		    while ($row3 = mysqli_fetch_assoc($dati3))
			 {
			  $output .= '<tr style="border-top: solid thin;">';
			  $output .= '<td style="text-align: center;">';
			  $str = ''; if (strstr($servizi,$row3['IDSERVIZIO'])) { $str = 'checked'; }
			  $output .= '<input type="checkbox" name="s_'.strzero($row3['IDSERVIZIO'],3).'" '.$str.'>';
			  $output .= '</td>';
			  $output .= '<td style="">'.$atipo_s[$row3['TIPO']].'</td>';
			  $output .= '<td style="">'.$row3['NOME'].'</td>';
			  $output .= '<td style="text-align: center;">'.ctod($row3['DATAFINE']).'</td>';
			  $output .= '</td>';
			  $output .= '</tr>';
			 }
			$output .= '</table>'; 
		   }	
	   }
	//
	$output .= '<br><br>';
	$output .= '<label for="login">Login</label> : ';
	$output .= '<input type="text" name="login" size="70" value="'.$row['LOGIN'].'">';
	$output .= '<br><br>';
		$output .= '<label for="pwd">Password personale</label> : ';
		$output .= '<input type="password" name="pwd" size="25" maxlength="15" value="'.$row['PWD'].'">';
		$output .= '<div style="color: red; font-size: 10px; font-style: italic;">';
		if (isset($_REQUEST['error'])) { $output .= 'ATTENZIONE! Password non accettata<br>'; }
		$output .= 'Lunghezza da 8 a 15 caratteri - no spazi - almeno due cifre numeriche (maiuscole e minuscole consentite)';
		$output .= '</div>';
	$output .= '<br>';   
	$output .= '<font color="red">Ripristina password provvisoria : </font>';
	foreach ($asino as $key => $val)
	 {
	  $str = ''; if ($key == 'N') { $str = 'checked'; }
	  $output .= '<input type="radio" name="ripristina" value="'.$key.'" '.$str.'> '.$val;
	  $output .= '&nbsp;&nbsp;';
	 }
		$output .= '<br><hr>';
		
		$output .= '<div style="color: red; margin: 20px 0 10px 0;">Altri accessi</div>';
	    $sql2 = 'SELECT * FROM '.$db_main.'.alt_accessi_rospo WHERE IDCENTRO != '.$idcentro.' AND IDOP = '.$idopvar;	 
		$dati2 = mysqli_query($conn, $sql2); $k = 1;
		while ($row2 = mysqli_fetch_assoc($dati2))
		 { 
		  $output .= 'Centro : <select name="idcentro_'.strzero($k,2).'">';
		  $output .= '<option></option>';
		  $sql3 = 'SELECT IDCENTRO, NOME, CITTA FROM ca2_centri WHERE IDDIOCESI = '.$iddiocesi.' ORDER BY CITTA, NOME';
		  $dati3 = mysqli_query($conn, $sql3); 
		  while ($row3 = mysqli_fetch_row($dati3))
		   { 
		    $str = ''; if ($row2['IDCENTRO'] == $row3[0]) { $str = 'selected'; }
			$output .= '<option value="'.$row3[0].'" '.$str.'>'.$row3[2].' '.$row3[1].'</option>';
		   }
		  $output .= '</select>';
		  $output .= '<br>Livello di accesso : ';
		  $output .= '<select name="livello_'.strzero($k,2).'" style="margin-top: 5px;">';
		  foreach ($alivello as $key => $val)
		   {
		    $str = ''; if ($key == $row2['LIVELLO']) { $str = 'selected'; }
		    if ($key > 2) { $output .= '<option value="'.$key.'" '.$str.'>'.$key.' - '.$val.'</option>'; }
		   }
		  $output .= '</select>';
		  $output .= '<hr>';
		  $k++;
		 }
		$output .= 'Centro : <select name="idcentro_'.strzero($k,2).'">';
	    $output .= '<option></option>';
		$sql3 = 'SELECT IDCENTRO, NOME, CITTA FROM ca2_centri WHERE IDDIOCESI = '.$iddiocesi.' ORDER BY CITTA, NOME';
		$dati3 = mysqli_query($conn, $sql3); 
		while ($row3 = mysqli_fetch_row($dati3))
		   { 
			$output .= '<option value="'.$row3[0].'">'.$row3[2].' '.$row3[1].'</option>';
		   }
		$output .= '</select>';
		$output .= '<br>Livello di accesso : ';
		$output .= '<select name="livello_'.strzero($k,2).'" style="margin-top: 5px;">';
	    $output .= '<option></option>';
		foreach ($alivello as $key => $val)
		   {
		    if ($key > 2) { $output .= '<option value="'.$key.'">'.$key.' - '.$val.'</option>'; }
		   }
		$output .= '</select>';
	$output .= '<hr>';
	$output .= '<input type="submit" name="pulsante" value="Salva i dati" />';
	$output .= '</div>';
	$output .= '</fieldset>';
	$output .= '</form>';
   }	 

if ($azione == 'formins')
   {
	$output .= '<form id="info" name="info" action="?azione=salva" method="post">';

	$sql = 'SELECT IDDIOCESI FROM ca2_centri WHERE IDCENTRO = '.$idcentro;
	$dati = mysqli_query($conn,$sql);
	$row = mysqli_fetch_row($dati);
	$iddiocesi = $row[0];

	$legend = 'Inserimento nuovo operatore';

	$output .= '<fieldset>';
	$output .= '<legend>'.$legend.'</legend>';
	$output .= '<div style="margin: 20px 0px 0px 15px;">';
	$output .= '<div style="color: red;">Appartenenza</div>';
	$output .= '<br>';
	$output .= '<label for="diocesi">';
	$output .= 'Diocesi di '.trova_diocesi($iddiocesi); 
	$output .= '<input type="hidden" name="iddiocesi" value="'.$iddiocesi.'">';
	$output .= '</label>';
	$output .= '<br><br>Centro : ';
	$output .= trova_centro($idcentro); 
	$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';

	$output .= '<br><br><hr><br>';
	$output .= '<label for="nominativo">Cognome e nome</label> : ';
	$output .= '<input type="text" id="nominativo" name="nominativo" size="70">';
	$output .= '<br><br>';
	$output .= '<label for="telefono">Recapiti telefonici</label> : ';
	$output .= '<input type="text" name="tel" size="50">';
	$output .= '<br><br>';
	$output .= '<label for="email">Posta elettronica</label> : ';
	$output .= '<input type="text" name="email" size="70">';
	$output .= '<br><br><hr>';
	$output .= '<span style="color: red;">Ascoltatore</span> : ';
	foreach ($asino as $key => $val)
	 {
	  $str = ''; if ($key == 'N') { $str = 'checked'; }
	  $output .= '<input type="radio" name="ascolta" value="'.$key.'"> '.$val;
	  $output .= '&nbsp;&nbsp;';
	 }
	$output .= '<br><br>'; 
	$output .= '<label for="nome">Pseudonimo o sigla</label> : ';
	$output .= '<input type="text" name="nome" size="70">';
	$output .= '<br><br><hr>';
	$output .= '<span style="color: red;">Accede al sistema informativo</span> : ';
	foreach ($asino as $key => $val)
	 {
	  $str = ''; if ($key == 'N') { $str = 'checked'; }
	  $output .= '<input type="radio" name="opera" value="'.$key.'" '.$str.'> '.$val;
	  $output .= '&nbsp;&nbsp;';
	 }
	$output .= '<br><br>';
	$output .= '<label for="livello">Livello di accesso</label> : ';
	$output .= '<select name="livello">';
	foreach ($alivello as $i => $desc)
	 {
	  $output .= '<option value="'.$i.'">'.$i.' - '.$desc.'</option>';
	 }
	$output .= '</select>';
	$output .= '<br><br>';
	$output .= '<label for="pwd">Password personale</label> : ';
	$output .= '<input type="text" name="pwd" size="25" maxlength="15">';
	$output .= '<div style="color: red; font-size: 10px; font-style: italic;">';
	if (isset($_REQUEST['error'])) { $output .= 'ATTENZIONE! Password non accettata<br>'; }
	$output .= 'Lunghezza da 8 a 15 caratteri - no spazi - almeno due cifre numeriche (maiuscole e minuscole consentite; al 1&deg; accesso dovr&agrave; essere personalizzata)';
	$output .= '</div>';
	$output .= '<br><hr>';
	$output .= '<input type="submit" name="pulsante" value="Salva i dati" />';
	$output .= '</div>';
	$output .= '</fieldset>';
	$output .= '</form>';
   }
   
if ($azione == 'salva')
   { 
	if (!isset($_POST['pulsante']))
	   { 
		header('Location:?azione=formins&iddiocesi='.$_POST['iddiocesi'].'&idcentro='.$_POST['idcentro']); 
		exit(); 
	   }
	$nominativo = mysqli_real_escape_string($conn, strtoupper(trim((string)($_POST['nominativo'] ?? ''))));
	$tel = mysqli_real_escape_string($conn, trim((string)($_POST['tel'] ?? '')));
	$email = mysqli_real_escape_string($conn, trim((string)($_POST['email'] ?? '')));
	$ascolta = $_POST['ascolta'] ?? 'N'; $nome = mysqli_real_escape_string($conn, trim((string)($_POST['nome'] ?? '')));
	if ($ascolta == 'S' AND !$nome) { $nome = $nominativo; }
	if ($ascolta == 'N' OR !$ascolta) { $ascolta = 'N'; $nome = ''; }
	$opera = $_POST['opera'] ?? 'N';
	$sblocca_inattivo = (isset($_POST['sblocca_inattivo']) && $_POST['sblocca_inattivo'] == 'S' && intval($_SESSION['livop']) === 1);
	if ($sblocca_inattivo) { $opera = 'S'; }
	$livello = '0'; $login = '';
	if ($opera == 'S')
	   {
		$livello = intval($_POST['livello'] ?? 4);
		$login = mysqli_real_escape_string($conn, trim((string)($_POST['login'] ?? '')));
	   }
	$iddiocesi = intval($_POST['iddiocesi'] ?? 0);
	$idcentro = intval($_POST['idcentro'] ?? 0);
	$ripristina = $_POST['ripristina'] ?? 'N';
	$oggi = date('Ymd');
	$servizi = '';
	foreach ($_POST as $key => $val)
	 {
	  if (substr($key,0,2) == 's_')		  // operatore servizi
	     {
		  $servizi .= substr($key,2,3).',';
		 }
	 }
	$idopvar_post = intval($_POST['idopvar'] ?? 0);
	if ($idopvar_post > 0)
	   { 
		$idopvar = $idopvar_post;
		$old_res = mysqli_query($conn, 'SELECT * FROM '.$db_main.'.accessi WHERE IDOP = '.$idopvar);
		$old_row = $old_res ? mysqli_fetch_assoc($old_res) : array();

		// Se ripristina='S', azzera DATAAGG per forzare il cambio pwd al prossimo accesso; altrimenti conserva DATAAGG esistente
		$dataagg_val = ($ripristina == 'S') ? '' : (string)($old_row['DATAAGG'] ?? '');

		// Se l'Amministratore riattiva/sblocca un utente bloccato o inattivo > 6 mesi, aggiorna DATAULTACC ad oggi
		$was_blocked = (($old_row['OPERA'] ?? '') != 'S') || matriosca_utente_inattivo_6m($old_row);
		$sql_ultacc = '';
		if ($opera == 'S' && ($sblocca_inattivo || $was_blocked))
		   {
			$sql_ultacc = ', DATAULTACC = "'.$oggi.'"';
			agglog('sblocco_inatt', 'operatori', 'sbloccato_idop='.$idopvar);
		   }
		if ($opera == 'S' && $login === '')
		   {
			$login = mysqli_real_escape_string($conn, matriosca_genera_login_univoco($conn, $db_main, (string)($_POST['nominativo'] ?? ''), $idopvar));
		   }

		$isql = 'UPDATE '.$db_main.'.accessi SET NOMINATIVO = "'.$nominativo.'", SERVIZI = "'.$servizi.'", LOGIN = "'.$login.'", TEL = "'.$tel.'", EMAIL = "'.$email.'", NOME = "'.$nome.'", LIVELLO = "'.$livello.'", OPERA = "'.$opera.'", ASCOLTA = "'.$ascolta.'", DATAAGG = "'.$dataagg_val.'"'.$sql_ultacc.' WHERE IDOP = '.$idopvar;
		mysqli_query($conn,$isql); 
	   }
	else	    
	   {
		$login = '';
		if ($opera == 'S')
		   {
			$login = mysqli_real_escape_string($conn, matriosca_genera_login_univoco($conn, $db_main, (string)($_POST['nominativo'] ?? '')));
		   }	
		
		// Nuovo utente: DATAINS = oggi, DATAULTACC = oggi (non inattivo), DATAAGG = "" (cambio password obbligatorio al 1° accesso)
		$isql = 'INSERT INTO '.$db_main.'.accessi(NOMINATIVO, IDCENTRO, IDDIOCESI, SERVIZI, LOGIN, LIVELLO, NOME, TEL, EMAIL, ASCOLTA, OPERA, DATAINS, DATAULTACC, DATAAGG) VALUES("'.$nominativo.'", '.$idcentro.', '.$iddiocesi.', "'.$servizi.'","'.$login.'", "'.$livello.'", "'.$nome.'", "'.$tel.'", "'.$email.'", "'.$ascolta.'", "'.$opera.'", "'.$oggi.'", "'.$oggi.'", "")'; 
		mysqli_query($conn,$isql);
		$idopvar = mysqli_insert_id($conn);
	   }
	   
    // accessi multipli
	$isql = 'DELETE FROM '.$db_main.'.alt_accessi_rospo WHERE IDOP = '.$idopvar; 
	mysqli_query($conn,$isql);
	$k = 0;
	foreach ($_POST as $key => $val)
	 {
	  if (substr($key,0,9) == 'idcentro_' AND $val)
		 {
		  $idcentro_alt = intval($val);
		  $livello_alt = intval($_POST['livello_'.substr($key,9,2)] ?? 4);
		  $isql = 'INSERT INTO '.$db_main.'.alt_accessi_rospo(IDOP, IDCENTRO, IDDIOCESI, LIVELLO) VALUES('.$idopvar.', '.$idcentro_alt.', '.$iddiocesi.', '.$livello_alt.')';
		  mysqli_query($conn,$isql);
		  $k++;
		 }
	 }
	   
	if ($opera == 'S')
	   {
		$pwd = trim((string)($_POST['pwd'] ?? ''));   
		if (okpwd($pwd))
		   { 
			// FIX BUG: case-sensitive md5($pwd) coerente con main1.php e chpwd_unif.php (rimosso strtolower)
			$pwd_esc = mysqli_real_escape_string($conn, $pwd);
			$pwdcr = md5($pwd);
			$isql = 'UPDATE '.$db_main.'.accessi SET PWD = "'.$pwd_esc.'", PWDCR = "'.$pwdcr.'" WHERE IDOP = '.$idopvar;
			mysqli_query($conn,$isql); 
		   }
		else { header('Location:?azione=form&error=S&idopvar='.$idopvar); exit(); }
	   }	
	   
	agglog($azione.($tipo ?? ''),'operatori','idcentro='.intval($_SESSION['idcentroop'] ?? 0));
	header('Location:?azione=elenco&txtric='.urlencode((string)($_POST['nominativo'] ?? ''))); exit();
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