<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Gestione Centro e Operatori';

$output = ''; $output2 = '';

$azione = 'form';
if (isset($_GET['azione'])) { $azione = htmlspecialchars($_GET['azione']); }
if (isset($_POST['azione'])) { $azione = htmlspecialchars($_POST['azione']); }

if ($azione == 'form')
   {
	$idcentro = $_SESSION['idcentroop']; 
	$sql = 'SELECT * FROM ca2_centri WHERE IDCENTRO = '.$idcentro;
	$dati = mysqli_query($conn,$sql);
	$row = mysqli_fetch_assoc($dati);
	$iddiocesi = $row['IDDIOCESI'];
	
	$output .= '<form id="info" name="info" action="?azione=salva_rid" method="post">';
	$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
	$output .= '<input type="hidden" name="iddiocesi" value="'.$iddiocesi.'">';
	$output .= '<table style="width: 100%;" cellpadding="6">';
	$output .= '<tr><td style="width: 15%;">Diocesi</td>';
	$output .= '<td style="width: 85%;">'.trova_diocesi($iddiocesi).'</td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Denominazione</td>';
	$output .= '<td style=""><input style="width: 100%;" type="text" name="nome" value="'.$row['NOME'].'" required></td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Comune o zona</td>';
	$output .= '<td style=""><input style="width: 100%;" type="text" name="citta" value="'.$row['CITTA'].'" required></td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Indirizzo</td>';
	$output .= '<td style=""><input style="width: 100%;" type="text" name="indirizzo" value="'.$row['INDIRIZZO'].'"></td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Recapiti telefonici</td>';
	$output .= '<td style=""><input style="width: 100%;" type="text" name="tel" value="'.$row['TEL'].'"></td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Posta elettronica</td>';
	$output .= '<td style=""><input style="width: 100%;" type="text" name="email" value="'.$row['EMAIL'].'"></td>';
	$output .= '</tr>';

	$output .= '</table>';
	$output .= '<hr>';
	$output .= '<input type="submit" name="pulsante" value="Salva i dati" />';
	$output .= '</form>';
	
	// elaborazioni
	  // accessi
	  $ultacc = 'sconosciuta';
	  $sql2 = 'SELECT max(DATAULTACC) FROM '.$db_main.'.accessi WHERE IDCENTRO = '.$idcentro;
	  $dati2 = mysqli_query($conn, $sql2);
	  
	  if (mysqli_num_rows($dati2) > 0) 
		 { $row2 = mysqli_fetch_row($dati2); $ultacc = ctod($row2[0]); }
	  else
		 {
		  $sql2 = 'SELECT max(DATAULTACC) FROM '.$db_main.'.alt_accessi_rospo WHERE IDCENTRO = '.$idcentro;
		  $dati2 = mysqli_query($conn, $sql2);
		  if (mysqli_num_rows($dati2) > 0) { $row2 = mysqli_fetch_row($dati2); $ultacc = ctod($row2[0]); }
		 }
	  // aggiornamenti
	  $ultagg = 'sconosciuto';
	  $sql2 = 'SELECT max(ULTAGG) FROM ca2_anag_dett WHERE IDCENTRO = '.$idcentro; 
	  $dati2 = mysqli_query($conn, $sql2);
	  if (mysqli_num_rows($dati2) > 0) 
		 { 
		  $row2 = mysqli_fetch_row($dati2); 
		  if ($row2[0]) { $ultagg = ctod(substr($row2[0],0,8)); }
		 }
	  $sql2 = 'SELECT count(*) FROM '.$db_main.'.accessi WHERE IDCENTRO = '.$idcentro;
	  $dati2 = mysqli_query($conn,$sql2);
	  $row2 = mysqli_fetch_row($dati2);
	  $tutti = $row2[0];
	  // operatori
	  $alivcentro = array(); for ($i=3;$i<=6;$i++) { $alivcentro[$i] = 0; }
	  $sql2 = 'SELECT LIVELLO, count(*) FROM '.$db_main.'.accessi WHERE OPERA like "S" AND IDCENTRO = '.$idcentro.' GROUP BY LIVELLO';
	  $dati2 = mysqli_query($conn,$sql2);
	  while ($row2 = mysqli_fetch_row($dati2)) { $alivcentro[$row2[0]] = $row2[1]; }
	  $sql2 = 'SELECT OPERA FROM '.$db_main.'.accessi WHERE OPERA like "N" AND IDCENTRO = '.$idcentro;
	  $dati2 = mysqli_query($conn,$sql2);
	  $noacc = mysqli_num_rows($dati2);
	  $sql2 = 'SELECT ASCOLTA FROM '.$db_main.'.accessi WHERE OPERA like "N" AND ASCOLTA like "N" AND IDCENTRO = '.$idcentro;
	  $dati2 = mysqli_query($conn,$sql2);
	  $noatt = mysqli_num_rows($dati2);
	  //
	  $in_carico = 0;
	  $sql2 = 'SELECT count(*) FROM ca2_anag_dett WHERE IDCENTRO = '.$idcentro.' AND (IN_CARICO_FINE IS NULL OR IN_CARICO_FINE like "")';
	  $dati2 = mysqli_query($conn,$sql2);
	  if (mysqli_num_rows($dati2) > 0) { $row2 = mysqli_fetch_row($dati2); $in_carico = $row2[0]; }
	  $aintinc = array(); $aintreg = array(); $aservreg = array(); $anno1 = date('Y'); $anno2 = date('Y') - 1; 
	  for ($a=date('Y');$a>=date('Y')-1;$a--) { $aintinc[$a] = 0; $aintreg[$a] = 0; $aservreg[$a] = 0; }
	  for ($a=date('Y');$a>=date('Y')-1;$a--)
		  {
		   $sql2 = 'SELECT count(*) FROM ca3_incontri_'.$a.' WHERE IDCENTRO = '.$idcentro;
		   $dati2 = mysqli_query($conn,$sql2);
		   if (mysqli_num_rows($dati2) > 0) { $row2 = mysqli_fetch_row($dati2); $aintinc[$a] = $row2[0]; }
		  }
	  for ($a=date('Y');$a>=date('Y')-1;$a--)
		  {
		   $sql2 = 'SELECT count(*) FROM ca3_interventi_'.$a.' WHERE IDCENTRO = '.$idcentro;
		   $dati2 = mysqli_query($conn,$sql2);
		   if (mysqli_num_rows($dati2) > 0) { $row2 = mysqli_fetch_row($dati2); $aintreg[$a] = $row2[0]; }
		  }
	  for ($a=date('Y');$a>=date('Y')-1;$a--)
		  {
		   $sql2 = 'SELECT count(*) FROM ca3_servizi_gg_'.$a.' as a1 INNER JOIN ca3_servizi as a2 USING(IDSERVIZIO) WHERE a2.IDCENTRO = '.$idcentro;
		   $dati2 = mysqli_query($conn,$sql2);
		   if (mysqli_num_rows($dati2) > 0) { $row2 = mysqli_fetch_row($dati2); $aservreg[$a] = $row2[0]; }
		  }

	//
	$output2 .= '<table style="width: 100%; border: solid;" cellpadding="6">';
	$output2 .= '<tr><td style="width: 25%; font-weight: bold; border: solid 1px;">Data avvio</td>';
	$output2 .= '<td style="width: 25%; border: solid 1px;">'.ctod($row['DATAIN']).'</td>';
	$output2 .= '<td style="width: 25%; font-weight: bold; border: solid 1px;">Titolari/Famiglie supportati/e</td>';
	$output2 .= '<td style="width: 25%; border: solid 1px;">'.$in_carico.'</td>';
	$output2 .= '</tr>';
	$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Ultimo accesso operatore</td>';
	$output2 .= '<td style="border: solid 1px;">'.$ultacc.'</td>';
	$output2 .= '<td style="font-weight: bold; border: solid 1px;">Incontri '.$anno1.'</td>';
	$output2 .= '<td style="border: solid 1px;">'.$aintinc[$anno1].'</td>';
	$output2 .= '</tr>';
	$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Ultimo aggiornamento dati</td>';
	$output2 .= '<td style="border: solid 1px;">'.$ultagg.'</td>';
	$output2 .= '<td style="font-weight: bold; border: solid 1px;">Incontri '.$anno2.'</td>';
	$output2 .= '<td style="border: solid 1px;">'.$aintinc[$anno2].'</td>';
	$output2 .= '</tr>';
	$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Numero operatori centro</td>';
	$output2 .= '<td style="border: solid 1px;">'.$tutti.'</td>';
	$output2 .= '<td style="font-weight: bold; border: solid 1px;">Interventi registrati '.$anno1.'</td>';
	$output2 .= '<td style="border: solid 1px;">'.$aintreg[$anno1].'</td>';
	$output2 .= '</tr>';
	$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Accessi profilo Referente</td>';
	$output2 .= '<td style="border: solid 1px;">'.$alivcentro[3].'</td>';
	$output2 .= '<td style="font-weight: bold; border: solid 1px;">Interventi registrati '.$anno2.'</td>';
	$output2 .= '<td style="border: solid 1px;">'.$aintreg[$anno2].'</td>';
	$output2 .= '</tr>';
	$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Accessi profilo Operatore</td>';
	$output2 .= '<td style="border: solid 1px;">'.$alivcentro[4].'</td>';
	$output2 .= '<td style="font-weight: bold; border: solid 1px;">Servizi giornalieri registrati '.$anno1.'</td>';
	$output2 .= '<td style="border: solid 1px;">'.$aservreg[$anno1].'</td>';
	$output2 .= '</tr>';
	$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Accessi profilo Osservatore</td>';
	$output2 .= '<td style="border: solid 1px;">'.$alivcentro[5].'</td>';
	$output2 .= '<td style="font-weight: bold; border: solid 1px;">Servizi giornalieri registrati '.$anno2.'</td>';
	$output2 .= '<td style="border: solid 1px;">'.$aservreg[$anno2].'</td>';
	$output2 .= '</tr>';
	$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Accessi profilo Servizi</td>';
	$output2 .= '<td style="border: solid 1px;">'.$alivcentro[6].'</td>';
	$output2 .= '<td style="font-weight: bold; border: solid 1px;"></td>';
	$output2 .= '<td style="border: solid 1px;"></td>';
	$output2 .= '</tr>';
	$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Non accedono al sistema</td>';
	$output2 .= '<td style="border: solid 1px;">'.$noacc.'</td>';
	$output2 .= '<td style="font-weight: bold; border: solid 1px;"></td>';
	$output2 .= '<td style="border: solid 1px;"></td>';
	$output2 .= '</tr>';
	$output2 .= '<tr><td style="font-weight: bold; border: solid 1px;">Non sono attivi</td>';
	$output2 .= '<td style="border: solid 1px;">'.$noatt.'</td>';
	$output2 .= '<td style="font-weight: bold; border: solid 1px;"></td>';
	$output2 .= '<td style="border: solid 1px;"></td>';
	$output2 .= '</tr>';
	$output2 .= '</table>';

	if ($_SESSION['livop'] == 3)
	   {
		$output2 .= '<div style="float: right; text-align: right; width: 40%; font-weight: normal; margin: 20px 20px;">';
		$output2 .= '<a href="?azione=formins" style="text-decoration: underline;">Inserisci nuovo Operatore</a>';
		$output2 .= '</div>';
	   } 
    // elenco operatori
	$output2 .= '<a name="operatori"></a>';
	if (!empty($_SESSION['flash_pwd_box']))
	   {
		$output2 .= '<div style="margin: 15px 0; padding: 14px; border: 2px solid #155724; background-color: #d4edda; color: #155724; font-size: .95em;">'.$_SESSION['flash_pwd_box'].'</div>';
		unset($_SESSION['flash_pwd_box']);
	   }
	if (!empty($_SESSION['flash_info_err']))
	   {
		$output2 .= '<div style="margin: 15px 0; padding: 14px; border: 2px solid #c82333; background-color: #f8d7da; color: #721c24; font-size: .95em;">'.$_SESSION['flash_info_err'].'</div>';
		unset($_SESSION['flash_info_err']);
	   }
	$output2 .= '<table style="width: 100%; border: solid; margin-top: 20px;" cellpadding="6">';
	$output2 .= '<tr>';
	$output2 .= '<td style="border: solid 1px;" width="5%"></td>';
	$output2 .= '<td style="border: solid 1px;" width="30%" align="center"><b>Nominativo</b></td>';
	$output2 .= '<td style="border: solid 1px;" width="33%" align="center"><b>Informazioni e contatti</b></td>';
	$output2 .= '<td style="border: solid 1px;" width="32%" align="center"><b>Attivit&agrave;</b></td>';
	$output2 .= '</tr>';
	$sql = 'SELECT * FROM '.$db_main.'.accessi WHERE IDCENTRO = '.$idcentro.' ORDER BY NOMINATIVO'; 
	$dati = mysqli_query($conn,$sql);
	while ($row = mysqli_fetch_assoc($dati))
	 {
		  $attivita = '';
		  $inattivo_6m = matriosca_utente_inattivo_6m($row);
		  $bloccato_inatt = ($row['LIVELLO'] != 1 && ($inattivo_6m || ($row['OPERA'] == 'N' && !empty($row['DATAULTACC']))));
		  if ($row['ASCOLTA'] == 'S') { $attivita .= '<div>Effettua colloqui</div>'; }
		  if ($row['OPERA'] == 'S') 
		     { 
			  $attivita .= '<div>'.$alivello[$row['LIVELLO']].' - UTENTE : <b>'.$row['LOGIN'].'</b></div>';
			  if ($inattivo_6m)
			     {
				  $attivita .= '<div style="color: #c82333; font-weight: bold; font-size: .85em;">Bloccato per inattivit&agrave; (&gt;6 mesi) &mdash; sblocco solo da Amministratore</div>';
				 }
			  else
			     {
				  if (trim((string)$row['DATAAGG']) === '')
				     { $attivita .= '<div style="color: #b85c00; font-size: .85em;">In attesa cambio password (1&deg; accesso)</div>'; }
				  if (intval($_SESSION['livop']) === 3 && intval($row['LIVELLO']) >= 4)
				     {
					  $attivita .= '<div style="margin-top: 6px;"><a onclick="return confirm(\'Generare una nuova password provvisoria per questo operatore? Al primo accesso dovr&agrave; personalizzarla.\')" href="?azione=reset_pwd_op&idopvar='.$row['IDOP'].'" style="display: inline-block; padding: 3px 8px; background-color: #f0ad4e; color: #000; border: 1px solid #c6861e; border-radius: 3px; font-size: .85em; text-decoration: none; font-weight: bold;">Genera pwd provvisoria</a></div>';
					 }
				 }
			 }
		  elseif ($bloccato_inatt)
		     {
			  $attivita .= '<div style="color: #c82333; font-weight: bold; font-size: .85em;">Utenza bloccata (inattivit&agrave; / sospesa) &mdash; sblocco riservato all&rsquo;Amministratore</div>';
			 }
		  if (empty($attivita)) { $attivita .= '<span style="color: red;">Operatore non pi&ugrave; attivo</span>'; }
		  $output2 .= '<tr>';
		  $output2 .= '<td align="center" valign="top" style="border: solid 1px;">';
	      $output2 .= '<a href="?azione=formop&idopvar='.$row['IDOP'].'"><img src="images/edit_f2.png" border="0" title="Aggiorna la scheda Operatore" height="25"></a>';
		  $output2 .= '</td>';
		  $output2 .= '<td valign="top" style="border: solid 1px;">';
		  $output2 .= utf8_decode($row['NOMINATIVO']);
		  $output2 .= '<div style="color: red; font-style: italic; font-size: 0.7em;">';
		  if ($row['DATAINS']) { $output2 .= 'Data avvio : '.ctod($row['DATAINS']).'<br>'; }
		  if ($row['DATAAGG']) { $output2 .= 'Data aggiornamento : '.ctod($row['DATAAGG']).'<br>'; }
		  if ($row['DATAULTACC']) { $output2 .= 'Data ultimo accesso : '.ctod($row['DATAULTACC']).'<br>'; }
		  $output2 .= '</div>';
		  $output2 .= '</td>';
		  $output2 .= '<td valign="top" style="border: solid 1px;">';
		  if ($row['NOME']) { $output2 .= 'Nome ascoltatore : '.$row['NOME'].'<br>'; }
		  if ($row['TEL']) { $output2 .= 'Tel : '.$row['TEL'].'<br>'; }
		  if ($row['EMAIL']) { $output2 .= '<a href="mailto:'.$row['EMAIL'].'">'.$row['EMAIL'].'</a><br>'; }
		  $output2 .= '</td>';
		  $output2 .= '<td valign="top" style="border: solid 1px;">'.$attivita.'</td>';
		  $output2 .= '</tr>';
	 }
	$output2 .= '</table>';
	
   }	 

if ($azione == 'formop')
   {
	$intpagina .= '<div style="font-size: .8em;">Aggiornamento operatore</div>';
	$idopvar = intval(filter_input(INPUT_GET, 'idopvar', FILTER_SANITIZE_NUMBER_INT));
	$sql = 'SELECT * FROM '.$db_main.'.accessi WHERE IDOP = '.$idopvar.' AND IDCENTRO = '.intval($_SESSION['idcentroop']);
	$dati = mysqli_query($conn,$sql);
	$row = $dati ? mysqli_fetch_assoc($dati) : null;
	if (!$row)
	   {
		$_SESSION['flash_info_err'] = 'Operatore non trovato o non appartenente al tuo Centro.';
		header('Location:?#operatori'); exit;
	   }
	$output .= '<form id="info" name="info" action="?azione=salvaop" method="post">';
	$iddiocesi = $row['IDDIOCESI'];
	$idcentro = $row['IDCENTRO'];
	$livello = $row['LIVELLO'];
	$inattivo_6m = matriosca_utente_inattivo_6m($row);
	$bloccato_inatt = ($row['LIVELLO'] != 1 && ($inattivo_6m || ($row['OPERA'] == 'N' && !empty($row['DATAULTACC']))));
	$sql2 = 'SELECT * FROM ca2_centri WHERE IDCENTRO = '.$idcentro;
	$dati2 = mysqli_query($conn,$sql2);
	$row2 = mysqli_fetch_assoc($dati2);
	$output .= '<input type="hidden" name="idopvar" value="'.$idopvar.'">';

	$output .= '<table style="width: 100%;" cellpadding="6">';
	$output .= '<tr><td style="width: 15%;">Cognome e nome</td>';
	$output .= '<td style="width: 85%;"><input style="width: 50%;" type="text" name="nominativo" value="'.$row['NOMINATIVO'].'" required></td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Recapiti telefonici</td>';
	$output .= '<td style=""><input style="width: 50%;" type="text" name="tel" value="'.$row['TEL'].'"></td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Posta elettronica</td>';
	$output .= '<td style=""><input style="width: 50%;" type="text" name="email" value="'.$row['EMAIL'].'"></td>';
	$output .= '</tr>';
	$output .= '<tr><td colspan="2">';
	if ($iddiocesi > 0) { $output .= 'Diocesi di '; }
	$output .= trova_diocesi($iddiocesi);
	$output .= '<input type="hidden" name="iddiocesi" value="'.$iddiocesi.'">';
	if ($idcentro > 0)
	   {
		$output .= ' - ';
		$output .= $atipo_centro[$row2['TIPO_CENTRO']].' : ';
		$output .= trova_centro($idcentro);
	    $output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
	   }
	$output .= '</td></tr>';

	$output .= '<tr><td colspan="2" style="color: red;">Attivit&agrave;</td></tr>';
	$output .= '<tr><td style="">Effettua colloqui/ascolti</td>';
	$output .= '<td style="">';
	foreach ($asino as $key => $val)
	 {
	  $str = ''; if ($key == $row['ASCOLTA']) { $str = 'checked'; }
	  $output .= '<input type="radio" name="ascolta" value="'.$key.'" '.$str.'> '.$val;
	  $output .= '&nbsp;&nbsp;&nbsp;&nbsp;';
	 }
	$output .= '</td></tr>'; 
	$output .= '<tr><td style="">Pseudonimo o sigla</td>';
	$output .= '<td style=""><input type="text" name="nome" style="width: 50%;" value="'.$row['NOME'].'"></td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Accesso a Matriosca</td>';
	$output .= '<td style="">';
	if ($bloccato_inatt && intval($_SESSION['livop']) !== 1)
	   {
		$output .= '<span style="color: #c82333; font-weight: bold;">Utenza bloccata per inattivit&agrave; (&gt;6 mesi) o sospesa: solo l&rsquo;Amministratore pu&ograve; riattivarla.</span>';
		$output .= '<input type="hidden" name="opera" value="N">';
	   }
	else
	   {
		foreach ($asino as $key => $val)
		 {
		  $str = ''; if ($key == $row['OPERA']) { $str = 'checked'; }
		  $output .= '<input type="radio" name="opera" value="'.$key.'" '.$str.'> '.$val;
		  $output .= '&nbsp;&nbsp;&nbsp;&nbsp;';
		 }
	   }
	$output .= '</td></tr>'; 
	$output .= '<tr><td style="">Livello di accesso</td>';
	$output .= '<td style="">';
	if ($_SESSION['livop'] < $livello OR !$livello)
	   {
		$min_liv = $_SESSION['livop']+1;
		if ($idcentro > 0 AND $min_liv < 3) { $min_liv = 3; }
		if ($iddiocesi == 0)  { $min_liv = 5; }
		$al = array();
		for ($i=$min_liv;$i<=6;$i++ )
		 { 
		  if ($idcentro > 0) { $al[] = $i; } else { if ($i<3 OR $i>4) { $al[] = $i; } }
		 }
		$output .= '<select name="livello">';
		foreach ($al as $i)
		 {
		  $str = ''; if ($livello == $i) { $str = 'selected'; }
		  $output .= '<option value="'.$i.'" '.$str.'>'.$i.' - '.$alivello[$i].'</option>';
		 }
		$output .= '</select>';
	   }
	else 
	   { 
		$output .= $alivello[$livello]; 
		$output .= '<input type="hidden" name="livello" value="'.$livello.'">';
	   }		   
	$output .= '</td></tr>'; 
	$output .= '<tr><td style="">Utente</td>';
	$output .= '<td style="">';
	$output .= '<input type="text" name="login" style="width: 50%;" value="'.$row['LOGIN'].'">';
	$output .= '</td></tr>'; 
	if (intval($_SESSION['livop']) === 3 && $row['OPERA'] == 'S' && !$bloccato_inatt && intval($livello) >= 4)
	   {
		$output .= '<tr><td style="">Password provvisoria</td>';
		$output .= '<td style=""><a onclick="return confirm(\'Generare una nuova password provvisoria per questo operatore? Al primo accesso dovr&agrave; personalizzarla.\')" href="?azione=reset_pwd_op&idopvar='.$idopvar.'" style="display: inline-block; padding: 5px 12px; background-color: #f0ad4e; color: #000; border: 1px solid #c6861e; border-radius: 4px; text-decoration: none; font-weight: bold;">Genera e invia nuova password provvisoria</a></td></tr>';
	   }
	$output .= '</table>';
	$output .= '<hr>';
	$output .= '<input type="submit" name="pulsante" value="Salva i dati" />';
	$output .= '</form>';
   }	 

if ($azione == 'formins')
   {
	$intpagina .= '<div style="font-size: .8em;">Inserimento nuovo operatore</div>';
	$output .= '<form id="info" name="info" action="?azione=salvaop" method="post">';
    $idcentro = intval($_SESSION['idcentroop']); $iddiocesi = intval($_SESSION['iddiocesiop']);
    $sql2 = 'SELECT * FROM ca2_centri WHERE IDCENTRO = '.$idcentro;
    $dati2 = mysqli_query($conn,$sql2);
    $row2 = $dati2 ? mysqli_fetch_assoc($dati2) : array('TIPO_CENTRO' => 'A');
    $livello = 0;
	$output .= '<table style="width: 100%;" cellpadding="6">';
	$output .= '<tr><td style="width: 15%;">Cognome e nome</td>';
	$output .= '<td style="width: 85%;"><input style="width: 50%;" type="text" name="nominativo" value="" required></td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Recapiti telefonici</td>';
	$output .= '<td style=""><input style="width: 50%;" type="text" name="tel" value=""></td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Posta elettronica</td>';
	$output .= '<td style=""><input style="width: 50%;" type="email" name="email" value=""> <span style="font-size: .85em; color: #555;">(consigliata: permette l&rsquo;invio automatico delle credenziali e il recupero password autonomo)</span></td>';
	$output .= '</tr>';
	$output .= '<tr><td colspan="2">';
	if ($iddiocesi > 0) { $output .= 'Diocesi di '; }
	$output .= trova_diocesi($iddiocesi);
	$output .= '<input type="hidden" name="iddiocesi" value="'.$iddiocesi.'">';
	if ($idcentro > 0)
	   {
		$output .= ' - ';
		$output .= ($atipo_centro[$row2['TIPO_CENTRO']] ?? 'Centro').' : ';
		$output .= trova_centro($idcentro);
	    $output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
	   }
	$output .= '</td></tr>';

	$output .= '<tr><td colspan="2" style="color: red;">Attivit&agrave;</td></tr>';
	$output .= '<tr><td style="">Effettua colloqui/ascolti</td>';
	$output .= '<td style="">';
	foreach ($asino as $key => $val)
	 {
	  $output .= '<input type="radio" name="ascolta" value="'.$key.'" required> '.$val;
	  $output .= '&nbsp;&nbsp;&nbsp;&nbsp;';
	 }
	$output .= '</td></tr>'; 
	$output .= '<tr><td style="">Pseudonimo o sigla</td>';
	$output .= '<td style=""><input type="text" name="nome" style="width: 50%;" value="" required></td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Accesso a Matriosca</td>';
	$output .= '<td style="">';
	foreach ($asino as $key => $val)
	 {
	  $output .= '<input type="radio" name="opera" value="'.$key.'" required> '.$val;
	  $output .= '&nbsp;&nbsp;&nbsp;&nbsp;';
	 }
	$output .= '<div style="font-size: .85em; color: #155724; margin-top: 4px;">Se abilitato (S&igrave;), il sistema genera automaticamente nome utente e <b>password provvisoria</b> (da cambiare al 1&deg; accesso).</div>';
	$output .= '</td></tr>'; 
	$output .= '<tr><td style="">Livello di accesso</td>';
	$output .= '<td style="">';
	if ($_SESSION['livop'] < $livello OR !$livello)
	   {
		$min_liv = $_SESSION['livop']+1;
		if ($idcentro > 0 AND $min_liv < 3) { $min_liv = 3; }
		if ($iddiocesi == 0)  { $min_liv = 5; }
		$al = array();
		for ($i=$min_liv;$i<=6;$i++ )
		 { 
		  if ($idcentro > 0) { $al[] = $i; } else { if ($i<3 OR $i>4) { $al[] = $i; } }
		 }
		$output .= '<select name="livello">';
		foreach ($al as $i)
		 {
		  $str = ''; if ($livello == $i) { $str = 'selected'; }
		  $output .= '<option value="'.$i.'" '.$str.'>'.$i.' - '.$alivello[$i].'</option>';
		 }
		$output .= '</select>';
	   }
	else 
	   { 
		$output .= $alivello[$livello]; 
		$output .= '<input type="hidden" name="livello" value="'.$livello.'">';
	   }		   
	$output .= '</td></tr>'; 
	$output .= '<tr><td style="">Utente (opzionale)</td>';
	$output .= '<td style=""><input type="text" name="login" style="width: 50%;" value="" maxlength="16" placeholder="Lascia vuoto per generarlo dal cognome"></td>';
	$output .= '</tr>';
	$output .= '</table>';
	$output .= '<hr>';
	$output .= '<input type="submit" name="pulsante" value="Salva i dati" />';
	$output .= '</form>';
   }	 

if ($azione == 'salva_rid')
   { 
	$nome = addslashes($_POST['nome']);
	$citta = addslashes($_POST['citta']);
	$indirizzo = addslashes($_POST['indirizzo']);
	$tel = $_POST['tel']; $email = $_POST['email'];
	
	$isql = 'UPDATE ca2_centri SET NOME = "'.$nome.'", INDIRIZZO = "'.$indirizzo.'", CITTA = "'.$citta.'", TEL = "'.$tel.'", EMAIL = "'.$email.'" WHERE IDCENTRO = '.$_SESSION['idcentroop'];
	mysqli_query($conn,$isql); 
		
	agglog($azione,'centri','idcentro='.$_SESSION['idcentroop']);
	header('Location:?');   
   }


if ($azione == 'salvaop')
   { 
	$idcentro_sess = intval($_SESSION['idcentroop']);
	$iddiocesi_sess = intval($_SESSION['iddiocesiop']);
	$livop_sess = intval($_SESSION['livop']);

	$nominativo_raw = strtoupper(trim((string)($_POST['nominativo'] ?? '')));
	$nominativo = mysqli_real_escape_string($conn, $nominativo_raw);
	$tel = mysqli_real_escape_string($conn, trim((string)($_POST['tel'] ?? '')));
	$email_raw = trim((string)($_POST['email'] ?? ''));
	$email = mysqli_real_escape_string($conn, $email_raw);
	$ascolta = (($_POST['ascolta'] ?? 'N') === 'S') ? 'S' : 'N';
	$nome = mysqli_real_escape_string($conn, trim((string)($_POST['nome'] ?? '')));
	if ($ascolta == 'S' AND !$nome) { $nome = $nominativo; }
	if ($ascolta == 'N') { $nome = ''; }
	$opera = (($_POST['opera'] ?? 'N') === 'S') ? 'S' : 'N';
	$livello = 0; $login_raw = '';
	if ($opera == 'S')
	   {
		$livello = intval($_POST['livello'] ?? 4);
		// Il Referente di Centro (Liv. 3) non puo attribuire privilegi <= 3 su altri utenti
		if ($livop_sess === 3 && $livello < 4) { $livello = 4; }
		$login_raw = strtolower(trim((string)($_POST['login'] ?? '')));
	   }
	$oggi = date('Ymd');
	
	if (isset($_POST['idopvar']) && intval($_POST['idopvar']) > 0)
	   {
		$idopvar = intval($_POST['idopvar']);
		$old_res = mysqli_query($conn, 'SELECT * FROM '.$db_main.'.accessi WHERE IDOP = '.$idopvar.' AND IDCENTRO = '.$idcentro_sess);
		$old_row = $old_res ? mysqli_fetch_assoc($old_res) : null;
		if (!$old_row)
		   {
			$_SESSION['flash_info_err'] = 'Operazione non consentita: operatore non appartenente al tuo Centro.';
			header('Location:?#operatori'); exit;
		   }
		// Se modifica se stesso (Referente), mantiene il proprio livello
		if (intval($old_row['LIVELLO']) <= $livop_sess) { $livello = intval($old_row['LIVELLO']); }

		// Impedisci al Referente di sbloccare un utente bloccato per inattivita (>6 mesi) o gia sospeso dopo aver lavorato
		$era_bloccato = ($old_row['LIVELLO'] != 1 && (matriosca_utente_inattivo_6m($old_row) || ($old_row['OPERA'] == 'N' && !empty($old_row['DATAULTACC']))));
		if ($era_bloccato && $livop_sess !== 1 && $opera === 'S')
		   {
			$opera = 'N';
			$_SESSION['flash_info_err'] = 'Questa utenza risulta bloccata per inattivit&agrave; (&gt;6 mesi) o sospesa: solo l&rsquo;Amministratore pu&ograve; sbloccarla.';
		   }

		// Se e' un operatore che non aveva mai avuto credenziali e viene abilitato per la 1a volta dal Referente
		$credenziali_sql = '';
		if ($opera === 'S' && empty($old_row['PWDCR']) && !$era_bloccato)
		   {
			if ($login_raw === '') { $login_raw = matriosca_genera_login_univoco($conn, $db_main, $nominativo_raw, $idopvar); }
			$pwd_provv = matriosca_genera_pwd_provvisoria($conn, $db_main);
			$pwd_esc   = mysqli_real_escape_string($conn, $pwd_provv);
			$credenziali_sql = ', PWD = "'.$pwd_esc.'", PWDCR = "'.md5($pwd_provv).'", DATAAGG = "", DATAULTACC = "'.$oggi.'"';
			$mail_ok = matriosca_invia_email_credenziali($email_raw, $nominativo_raw, $login_raw, $pwd_provv, 'nuovo');
			$_SESSION['flash_pwd_box'] = '<b>Credenziali provvisorie attivate per '.htmlspecialchars($nominativo_raw).'</b><br>'
				.'Utente: <b>'.htmlspecialchars($login_raw).'</b> &nbsp;|&nbsp; Password provvisoria: <b>'.htmlspecialchars($pwd_provv).'</b><br>'
				.($mail_ok ? 'Credenziali inviate anche via e-mail a '.htmlspecialchars($email_raw).'. ' : 'Comunica queste credenziali all&rsquo;operatore. ')
				.'Al primo accesso dovr&agrave; personalizzare la password.';
		   }
		elseif ($opera === 'S' && $login_raw === '')
		   {
			$login_raw = (string)$old_row['LOGIN'];
		   }

		$login = mysqli_real_escape_string($conn, $login_raw);
		$isql = 'UPDATE '.$db_main.'.accessi SET NOMINATIVO = "'.$nominativo.'", LOGIN = "'.$login.'", TEL = "'.$tel.'", EMAIL = "'.$email.'", NOME = "'.$nome.'", LIVELLO = "'.$livello.'", OPERA = "'.$opera.'", ASCOLTA = "'.$ascolta.'"'.$credenziali_sql.' WHERE IDOP = '.$idopvar.' AND IDCENTRO = '.$idcentro_sess;
		mysqli_query($conn,$isql); 
	   }
	else
	   {
		$login = ''; $pwd_esc = ''; $pwdcr = ''; $datault = '';
		if ($opera === 'S')
		   {
			if ($login_raw === '') { $login_raw = matriosca_genera_login_univoco($conn, $db_main, $nominativo_raw); }
			$login = mysqli_real_escape_string($conn, $login_raw);
			$pwd_provv = matriosca_genera_pwd_provvisoria($conn, $db_main);
			$pwd_esc   = mysqli_real_escape_string($conn, $pwd_provv);
			$pwdcr     = md5($pwd_provv);
			$datault   = $oggi;
			$mail_ok = matriosca_invia_email_credenziali($email_raw, $nominativo_raw, $login_raw, $pwd_provv, 'nuovo');
			$_SESSION['flash_pwd_box'] = '<b>Nuovo operatore creato: '.htmlspecialchars($nominativo_raw).'</b><br>'
				.'Utente: <b>'.htmlspecialchars($login_raw).'</b> &nbsp;|&nbsp; Password provvisoria: <b>'.htmlspecialchars($pwd_provv).'</b><br>'
				.($mail_ok ? 'Credenziali inviate anche via e-mail a '.htmlspecialchars($email_raw).'. ' : 'Annota e comunica queste credenziali all&rsquo;operatore. ')
				.'Al primo accesso il sistema chieder&agrave; di impostare una password personale.';
		   }
		// DATAAGG lasciato vuoto "" per forzare cambio password obbligatorio al 1° accesso
		$isql = 'INSERT INTO '.$db_main.'.accessi(NOMINATIVO, IDCENTRO, IDDIOCESI, LOGIN, PWD, PWDCR, TEL, EMAIL, NOME, LIVELLO, OPERA, ASCOLTA, DATAINS, DATAULTACC, DATAAGG) VALUES("'.$nominativo.'", '.$idcentro_sess.', '.$iddiocesi_sess.', "'.$login.'", "'.$pwd_esc.'", "'.$pwdcr.'", "'.$tel.'", "'.$email.'", "'.$nome.'", "'.$livello.'", "'.$opera.'", "'.$ascolta.'", "'.$oggi.'", "'.$datault.'", "")';
		mysqli_query($conn,$isql); 
	   }
		
	agglog($azione,'operatori','idcentro='.$idcentro_sess);
	header('Location:?#operatori'); exit;
   }

if ($azione == 'reset_pwd_op')
   {
	$idopvar = intval(filter_input(INPUT_GET, 'idopvar', FILTER_SANITIZE_NUMBER_INT));
	$idcentro_sess = intval($_SESSION['idcentroop']);
	if (intval($_SESSION['livop']) !== 3 || $idopvar <= 0)
	   {
		$_SESSION['flash_info_err'] = 'Operazione non consentita.';
		header('Location:?#operatori'); exit;
	   }
	$res = mysqli_query($conn, 'SELECT * FROM '.$db_main.'.accessi WHERE IDOP = '.$idopvar.' AND IDCENTRO = '.$idcentro_sess);
	$row = $res ? mysqli_fetch_assoc($res) : null;
	if (!$row || intval($row['LIVELLO']) < 4)
	   {
		$_SESSION['flash_info_err'] = 'Puoi rigenerare la password provvisoria solo per operatori (livelli 4-6) del tuo Centro.';
		header('Location:?#operatori'); exit;
	   }
	if ($row['OPERA'] != 'S' || matriosca_utente_inattivo_6m($row))
	   {
		$_SESSION['flash_info_err'] = 'Impossibile rigenerare la password: l&rsquo;utenza risulta bloccata per inattivit&agrave; (&gt;6 mesi) o sospesa. Contatta l&rsquo;Amministratore per lo sblocco.';
		header('Location:?#operatori'); exit;
	   }
	$pwd_provv = matriosca_genera_pwd_provvisoria($conn, $db_main);
	$pwd_esc   = mysqli_real_escape_string($conn, $pwd_provv);
	$pwdcr     = md5($pwd_provv);
	mysqli_query($conn, 'UPDATE '.$db_main.'.accessi SET PWD = "'.$pwd_esc.'", PWDCR = "'.$pwdcr.'", DATAAGG = "" WHERE IDOP = '.$idopvar.' AND IDCENTRO = '.$idcentro_sess);
	agglog('reset_pwd_ref', 'operatori', 'idop='.$idopvar.'_centro='.$idcentro_sess);

	$mail_ok = matriosca_invia_email_credenziali((string)$row['EMAIL'], (string)$row['NOMINATIVO'], (string)$row['LOGIN'], $pwd_provv, 'reset');
	$_SESSION['flash_pwd_box'] = '<b>Nuova password provvisoria generata per '.htmlspecialchars((string)$row['NOMINATIVO']).'</b><br>'
		.'Utente: <b>'.htmlspecialchars((string)$row['LOGIN']).'</b> &nbsp;|&nbsp; Password provvisoria: <b>'.htmlspecialchars($pwd_provv).'</b><br>'
		.($mail_ok ? 'Inviata automaticamente via e-mail a '.htmlspecialchars((string)$row['EMAIL']).'. ' : 'Nessuna e-mail valida in scheda: comunica direttamente la password all&rsquo;operatore. ')
		.'Al prossimo accesso dovr&agrave; scegliere la propria password personale.';
	header('Location:?#operatori'); exit;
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
					<div class="card shadow mb-4">
						<div class="card-body">
						<?php echo $output2; ?>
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