<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Elenco incontri o ascolti';
$output = '';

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
$data1 = '';
if (isset($_POST['data1'])) { $data1 = $_POST['data1']; }
$data2 = '';
if (isset($_POST['data2'])) { $data2 = $_POST['data2']; }

//$acol[1] = 'TITOLARE';
$acol[2] = 'FAMIGLIA E DATI DI BASE';
$acol[3] = 'DIARIO';
$acol[4] = 'INTERV.';
$acol[5] = 'SERVIZI';
$acol[6] = 'CONTATTI';
$acol[7] = 'ISTRUZ. ABILITA\'';
$acol[8] = 'SALUTE';
$acol[9] = 'ALLOGGIO';
$acol[10] = 'LAVORO';
$acol[11] = 'REDDITO E SPESE';
$acol[12] = 'RELAZIONI';
$acol[13] = 'VITA SOCIALE';
$acol[14] = 'RETE';

$acol2[2] = 'AGGIORNAMENTO SCHEDE B-I-A';
$acol2[3] = 'AGGIORNAMENTO DIARIO';
$acol2[4] = 'REGISTRAZIONE INTERVENTI';
$acol2[5] = 'REGISTRAZIONE SERVIZI';

if ($azione == 'richiesta')
   {
	$output = '';
	$output .= '<form method="post" action="?azione=elenco" name="info">';
	$output .= '<table cellpadding="8" width="98%" align="center">';

	$output .= '<tr style="border: solid;">';
	$output .= '<td bgcolor="#DDDDDD"><b>Periodo aggiornamento :</b></td>';
	$output .= '<td bgcolor="#ffffff" colspan="3">anno ';
	$output .= '<select name="anno" onChange="document.info.submit()">';
	//$output .= '<option></option>';
	for ($a=date('Y');$a>=date('Y')-2;$a--)
	    { 
		 $str = ''; if ($anno == $a) { $str = 'selected'; }
		 $output .= '<option '.$str.'>'.$a.'</option>'; 
		}
	$output .= '</select>';
	$datagma_new1 = $anno.'-01-01'; $datagma_new2 = $anno.'-12-31'; 
	$output .= '<font color="red">&nbsp;o dettagliare periodo&nbsp;</font>';
	$output .= 'dal <input type="date" name="data1" value="'.$datagma_new1.'" style="width: 150px;" min="'.$anno.'-01-01">';
	$output .= ' al <input type="date" name="data2" value="'.$datagma_new2.'" style="width: 150px;" max="'.$anno.'-12-31">';
	$output .= '</td>';
	$output .= '</tr>';                     
	
	$output .= '<tr style="border: solid;"><td bgcolor="#DDDDDD" width="25%">'; 
	$output .= '<b>Diocesi : </b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF" width="75%" colspan="3">'; 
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
		$output .= '<tr style="border: solid;"><td bgcolor="#DDDDDD">'; 
		$output .= '<b>Centro di ascolto : </b>';
		$output .= '</td>'; 
		$output .= '<td bgcolor="#FFFFFF" colspan="3">'; 
		if ($idcentro == 0 OR $idcentro > 0 AND $_SESSION['livop'] == 2)
		   {
			$output .= '<select name="idcentro">';
			$output .= '<option value="0">Tutti i Centri della Diocesi</option>';
			if ($iddiocesi == 1)
			   { 
			    $str_999 = ''; if ($idcentro == 999) { $str_999 = 'selected'; }
		        $output .= '<option value="999" '.$str_999.'>Centri della citt&agrave; di Torino</option>'; 
			   }	
			$sql = 'SELECT IDCENTRO, NOME FROM ca2_centri WHERE IDDIOCESI = '.$iddiocesi;
			$dati = mysqli_query($conn,$sql);
			while ($row = mysqli_fetch_row($dati))
			 {
			  $str = ''; if ($idcentro == $row[0]) { $str = 'selected'; }
			  $output .= '<option value="'.$row[0].'" '.$str.'>'.$row[1].'</option>';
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

	$output .= '<tr style="border: solid;"><td colspan="2">'; 
	$output .= '<input type="submit" value="Procedi con la selezione" name="procedi" /> <input type="reset" value="Ripristina le richieste" />';
	$output .= '</td></tr>'; 

	$output .= '</table>';
	$output .= '</form>';
   }	

if ($azione == 'elenco')
   {
	if (!isset($_POST['procedi'])) { header('Location:?anno='.$_POST['anno']); exit; }  
   	// variabili
    $chiave = ''; $ce_centro = 'S';
    $chiave .= 'Diocesi di '.trova_diocesi($_POST['iddiocesi']).'<br>';
	if ($_POST['idcentro'] == 0) { $chiave .= 'Tutti i centri della Diocesi<br>'; $ce_centro = 'N'; }
	if ($_POST['idcentro'] == 999) { $chiave .= 'Centri della citt&agrave; di Torino<br>'; $ce_centro = 'N'; }
    if ($ce_centro == 'S') { $chiave .= trova_centro($_POST['idcentro']).'<br>'; }
	if (!$data2) { $data2=date('Ymd'); } else { $data2=amg_new($data2); }
	if ($data1) { $data1=amg_new($data1); }	else { $data1 = substr($data2,0,4).'0101'; }
	$anno = substr($data1,0,4);
	$chiave .= 'Persone/famiglie incontrate dal '.ctod($data1).' al '.ctod($data2);

	if ($ce_centro == 'S') 
	   { 
		// elaborazione
		$aidnucleo = array(); $aidnucleo_coll = array(); $aidnucleo_serv = array(); $aqta = array();
		
		// col2
		/*
		$sql = 'SELECT IDANAG_CF FROM ca3_famiglia WHERE IDCENTRO = '.$_POST['idcentro'].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO_CF';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; $aidnucleo_coll[] = $row[0]; $aqta[2][$row[0]] = 'S'; } 
		*/
		
		$sql = 'SELECT IDNUCLEO FROM ca3_scheda_main WHERE IDCENTRO = '.$_POST['idcentro'].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; $aidnucleo_coll[] = $row[0]; $aqta[2][$row[0]] = 'S'; }
		
		// col3
		$sql = 'SELECT IDNUCLEO, count(*) FROM ca3_diario_'.$anno.' WHERE IDCENTRO = '.$_POST['idcentro'].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; $aidnucleo_coll[] = $row[0]; $aqta[3][$row[0]] = $row[1]; }
		
		// col4
		$sql = 'SELECT IDNUCLEO, count(*) FROM ca3_interventi_'.$anno.' WHERE IDCENTRO = '.$_POST['idcentro'].' AND DATADEC >= "'.$data1.'" AND DATADEC <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; $aidnucleo_coll[] = $row[0]; $aqta[4][$row[0]] = $row[1]; }
		
		// col5
		$sql = 'SELECT a1.IDNUCLEO, count(*) FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_servizi as a2 USING(IDSERVIZIO) WHERE a2.IDCENTRO = '.$_POST['idcentro'].' AND a1.DATA >= "'.$data1.'" AND a1.DATA <= "'.$data2.'" GROUP BY a1.IDNUCLEO';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; $aqta[5][$row[0]] = $row[1]; }
				
		// col6
		$sql = 'SELECT IDNUCLEO FROM ca3_scheda_contatti WHERE IDCENTRO = '.$_POST['idcentro'].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; $aidnucleo_coll[] = $row[0]; $aqta[6][$row[0]] = 'S'; }
		
		// col7
		$sql = 'SELECT IDNUCLEO FROM ca3_scheda_skill WHERE IDCENTRO = '.$_POST['idcentro'].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" AND (IDFAM = 0 OR IDFAM IS NULL) GROUP BY IDNUCLEO';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; $aidnucleo_coll[] = $row[0]; $aqta[7][$row[0]] = 'S'; }
				
		// col8
		$sql = 'SELECT IDNUCLEO FROM ca3_scheda_salute WHERE IDCENTRO = '.$_POST['idcentro'].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" AND (IDFAM = 0 OR IDFAM IS NULL) GROUP BY IDNUCLEO';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; $aidnucleo_coll[] = $row[0]; $aqta[8][$row[0]] = 'S'; }
		
		// col9
		$sql = 'SELECT IDNUCLEO FROM ca3_scheda_casa WHERE IDCENTRO = '.$_POST['idcentro'].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; $aidnucleo_coll[] = $row[0]; $aqta[9][$row[0]] = 'S'; }
		
		// col10
		$sql = 'SELECT IDNUCLEO FROM ca3_scheda_lavoro WHERE IDCENTRO = '.$_POST['idcentro'].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" AND (IDFAM = 0 OR IDFAM IS NULL) GROUP BY IDNUCLEO';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; $aidnucleo_coll[] = $row[0]; $aqta[10][$row[0]] = 'S'; }
			
		// col11
		$sql = 'SELECT IDNUCLEO FROM ca3_bilancio_familiare WHERE IDCENTRO = '.$_POST['idcentro'].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; $aidnucleo_coll[] = $row[0]; $aqta[11][$row[0]] = 'S'; }
		
		// col12
		$sql = 'SELECT IDNUCLEO FROM ca3_scheda_relazioni WHERE IDCENTRO = '.$_POST['idcentro'].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; $aidnucleo_coll[] = $row[0]; $aqta[12][$row[0]] = 'S'; }
		
		// col13
		$sql = 'SELECT IDNUCLEO FROM ca3_scheda_vitasociale WHERE IDCENTRO = '.$_POST['idcentro'].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; $aidnucleo_coll[] = $row[0]; $aqta[13][$row[0]] = 'S'; }

		// col14
		$sql = 'SELECT IDNUCLEO FROM ca3_scheda_rete WHERE IDCENTRO = '.$_POST['idcentro'].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; $aidnucleo_coll[] = $row[0]; $aqta[14][$row[0]] = 'S'; }
		
		$aidnucleo = array_unique($aidnucleo); 
		$aidnucleo_coll = array_unique($aidnucleo_coll); 
		//$aidanag_serv = array_unique($aidanag_serv); 
		$nr = count($aidnucleo); $nrc = count($aidnucleo_coll); $nrs = $nr - $nrc;
		$anomi = array();
		foreach ($aidnucleo as $idnucleo) { $anomi[$idnucleo] = trova_titolare($idnucleo);  }
		asort($anomi);
		// tabella
		
		$output .= '<div style="font-size: 12px; margin-left: 12px;">Richieste :<br /></div>';
		$output .= '<div style="font-size: 12px; font-weight: normal; margin-left: 12px; margin-bottom: 15px;">'.$chiave.'</div>';
		
		$output .= '<table border="0" width="98%" cellpadding="5" align="center" style="margin-top: 20px;">';
		$output .= '<tr bgcolor="#dddddd">';
		$output .= '<td>';
		$output .= 'Persone/famiglie incontrate totali : <b>'.$nr.'</b><br>';
		$output .= 'Persone/famiglie incontrate per colloquio (e eventualmente servizio) : <b>'.$nrc.'</b><br>';
		$output .= 'Persone/famiglie incontrate solo per servizio : <b>'.$nrs.'</b>';
		$output .= '</td></tr>';
		$output .= '</table>';

		$output .= '<form method="post" action="?azione=estrazione">'; $atab = array(); 
		$output .= '<table width="98%" cellpadding="8" align="center" rules="all" style="margin-top: 20px; border: solid thin;">';
		$output .= '<tr bgcolor="#eee" style="">';
		$output .= '<td bgcolor="#eee"><input type="submit" value="Estrai tabella"></td>';
		$output .= '<td bgcolor="#eee"></td>';
		$output .= '<td bgcolor="#eee" colspan="13" style="text-align: center; font-size: 9px;">AGGIORNAMENTI</td>';
		$output .= '</tr>';
		$output .= '<tr bgcolor="#eee" style="">';
		$output .= '<td style="text-align: center; width: 22%; font-size: 9px;">TITOLARE</td>';
		foreach ($acol as $intest)
		 { $output .= '<td style="text-align: center; width: 6%; font-size: 9px;">'.$intest.'</td>'; }
		$output .= '</tr>';
		
		$riga = 0; $atotcol = array();
		foreach ($anomi as $idnucleo => $nominativo)
		 {
		  $riga++; $stringa = $idnucleo.','.$nominativo.',';
		  // ultimo aggiornamento
		  $sql2 = 'SELECT ULTAGG, NUMPRA FROM ca2_anag_dett WHERE IDCENTRO = '.$_POST['idcentro'].' AND IDNUCLEO = '.$idnucleo;
		  $dati2 = mysqli_query($conn,$sql2); 
		  $row2 = mysqli_fetch_row($dati2);
		  $dtultagg = $row2[0];
			$output .= '<tr bgcolor="#fff">';
			$output .= '<td style=" font-size: 10px;"><a href="sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$_POST['idcentro'].'" style="text-decoration: underline;" target="_blank">'.$nominativo.'</a>';
		    $output .= '<div style="color: red; font-style: italic;">Ult. agg. : '.ctod($dtultagg).'</div>';
			if ($row2[1]) { $output .= '<div style="color: red; font-style: italic;">Pratica '.$row2[1].'</div>'; }
			$output .= '</td>';
			foreach ($acol as $col => $intest)
			 { 
			  $val = ''; $sn = 'N';	 
			  if (is_numeric($aqta[$col][$idnucleo])) 
			     { 
				  $val = $aqta[$col][$idnucleo]; $atotcol[$col] = $atotcol[$col] + $val;
				  if ($val > 0) { $sn = $val; }
				  //$output .= '<input type="hidden" name="atab['.$riga.']['.$col.']" value="'.$sn.'">'; // per excel 	
				  $stringa .= $sn.',';
				 }
			  else
                 {			  
				  if ($aqta[$col][$idnucleo] == 'S') 
				     { $val = '<img src="images/rating_star_ok.png">'; $sn = 'S'; $atotcol[$col]++; }
				  //$output .= '<input type="hidden" name="atab['.$riga.']['.$col.']" value="'.$sn.'">'; // per excel 	
				  $stringa .= $sn.',';	
				 }	 
			  $output .= '<td style="text-align: center; font-size: 10px;">'.$val.'</td>'; 
			  /*
			  if ($col == 4)
			     {
			      //$output .= '<input type="hidden" name="atab['.$riga.']['.$col.']" value="'.$val.'">'; // per excel
				  $stringa .= $val.',';	
				 } 
			  if ($col == 5)
			     {
			      //$output .= '<input type="hidden" name="atab['.$riga.']['.$col.']" value="'.$val.'">'; // per excel
				  $stringa .= $val.',';	
				 } 
			  */	 
			 }
			$output .= '</tr>';
		  $output .= '<input type="hidden" name="atab['.$riga.']" value="'.$stringa.'">';	// per excel	 
		 }
		$output .= '<tr bgcolor="#eee">'; 
		$output .= '<td style="text-align: right; font-size: 10px;">TOTALI</td>';
			foreach ($acol as $col => $intest)
			 { $output .= '<td style="text-align: center; font-size: 10px;">'.$atotcol[$col].'</td>'; }
		$output .= '</tr>';
		$output .= '</table>';
		$output .= '</form>';
	   }	

	if ($_POST['idcentro'] == 0) // tutta la Diocesi
	   {
		$output .= '<form method="post" action="?azione=estrazione2">';
		$output .= '<div style="font-size: 12px; margin-left: 12px;">Richieste :<br /></div>';
		$output .= '<div style="font-size: 12px; font-weight: normal; margin-left: 12px; margin-bottom: 15px;">';
		$output .= $chiave;
		$output .= '<span style="float: right; margin-right: 10px;"><input type="submit" value="Estrazione tabella Excel"></span>';
		$output .= '</div>';
		
		$output .= '<table width="98%" cellpadding="8" align="center" rules="all" style="margin-top: 20px; border: solid thin;">';
		$output .= '<tr bgcolor="#eee" style="">';
		$output .= '<td style="width: 40%;"></td>';
		$output .= '<td style="text-align: center; width: 20%; font-size: 9px;" colspan="2">FAMIGLIE INCONTRATE</td>';
		$output .= '<td style="width: 40%;" colspan="4"></td>';
		$output .= '</tr>';
		$output .= '<tr bgcolor="#eee" style="">';
		$output .= '<td style="text-align: center; width: 40%; font-size: 9px;">CENTRO</td>';
		$output .= '<td style="text-align: center; width: 10%; font-size: 9px;">ASCOLTO<br>E SERVIZI</td>';
		$output .= '<td style="text-align: center; width: 10%; font-size: 9px;">SOLO SERVIZI</td>';
		foreach ($acol2 as $intest)
		 { $output .= '<td style="text-align: center; width: 10%; font-size: 9px;">'.$intest.'</td>'; }
		$output .= '</tr>';
		
		$riga = 1;
		$sql = 'SELECT IDCENTRO, NOME, CITTA FROM ca2_centri WHERE IDDIOCESI = '.$_POST['iddiocesi'].' AND (DATAFINE IS NULL OR DATAFINE like "") ORDER BY CITTA, NOME';
		//$sql = 'SELECT IDCENTRO, NOME, CITTA FROM ca2_centri WHERE IDCENTRO = 14 ORDER BY CITTA, NOME';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) 
		 { 
	      $atab = array(); $aidnucleo = array(); $aidnucleo_coll = array(); $aidnucleo_serv = array(); $atot = 0;
		  // elaborazione
		  $sql2 = 'SELECT IDNUCLEO FROM ca3_nucleo WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		  $dati2 = mysqli_query($conn,$sql2);
		  while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		  $sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_main WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		  $dati2 = mysqli_query($conn,$sql2); 
		  while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		  $sql2 = 'SELECT IDNUCLEO FROM ca3_diario_'.$anno.' WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		  $dati2 = mysqli_query($conn,$sql2); $atab[3] = mysqli_num_rows($dati2);
		  while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; }
		
		  $sql2 = 'SELECT IDNUCLEO FROM ca3_interventi_'.$anno.' WHERE IDCENTRO = '.$row[0].' AND DATADEC >= "'.$data1.'" AND DATADEC <= "'.$data2.'" GROUP BY IDNUCLEO';
		  $dati2 = mysqli_query($conn,$sql2); $atab[4] = mysqli_num_rows($dati2);
		  while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; }
		
		  $sql2 = 'SELECT a1.IDNUCLEO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_servizi as a2 USING(IDSERVIZIO) WHERE a2.IDCENTRO = '.$row[0].' AND a1.DATA >= "'.$data1.'" AND a1.DATA <= "'.$data2.'" GROUP BY a1.IDNUCLEO';
		  $dati2 = mysqli_query($conn,$sql2); 
		  while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo_serv[] = $row2[0]; }
		
		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_contatti WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_skill WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" AND (IDFAM = 0 OR IDFAM IS NULL) GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_salute WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" AND (IDFAM = 0 OR IDFAM IS NULL) GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_lavoro WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" AND (IDFAM = 0 OR IDFAM IS NULL) GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_casa WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }

		$sql2 = 'SELECT IDNUCLEO FROM ca3_bilancio_familiare WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_relazioni WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }

		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_vitasociale WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_rete WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		  
		  // provvisorio
		  // ultimo aggiornamento
		  $sql2 = 'SELECT MAX(ULTAGG) FROM ca2_anag_dett WHERE IDCENTRO = '.$row[0];
		  $dati2 = mysqli_query($conn,$sql2); 
		  $row2 = mysqli_fetch_row($dati2);
		  $dtultagg = $row2[0];
		  
		  $aidnucleo2 = array_unique($aidnucleo); $atot = count($aidnucleo2); 
		  $aidnucleo2_coll = array_unique($aidnucleo_coll); $atab[2] = count($aidnucleo2_coll);
		  $aidnucleo2_serv = array_unique($aidnucleo_serv); $atab[5] = count($aidnucleo2_serv);
		  $atab[6] = 0;
		  foreach ($aidnucleo2_serv as $idnucleo) { if (!in_array($idnucleo,$aidnucleo2)) { $atab[6]++; } }
		  // fine
		  $output .= '<input type="hidden" name="atab['.$riga.'][0]" value="'.strtoupper($row[2]).' '.$row[1].'">';
		  $output .= '<tr bgcolor="#fff">';
	      $output .= '<td>'.strtoupper($row[2]).'<br>'.$row[1];
		  $output .= '<div style="color: red; font-style: italic; font-size: 0.8em; margin-top: 5px;">Ultimo aggiornamento : '.ctod($dtultagg).'</div>';
		  $output .= '</td>';
		  $output .= '<td style="text-align: center; width: 10%; font-weight: bold;">'.$atot.'</td>';
		  $output .= '<input type="hidden" name="atab['.$riga.'][1]" value="'.$atot.'">';
		  $output .= '<td style="text-align: center; width: 10%; font-weight: bold;">'.$atab[6].'</td>';
		  foreach ($acol2 as $col => $intest)
		   { 
		    $output .= '<td style="text-align: center; width: 10%;">'.$atab[$col].'</td>'; 
		    $output .= '<input type="hidden" name="atab['.$riga.']['.$col.']" value="'.$atab[$col].'">';
		   }
		  $output .= '<input type="hidden" name="atab['.$riga.'][6]" value="'.$dtultagg.'">';
		  $output .= '<input type="hidden" name="atab['.$riga.'][7]" value="'.$atab[6].'">';
		  $output .= '</tr>';
		  $riga++;
  	     }
		$output .= '</table>';
		$output .= '</form>';
       }
	   
	if ($_POST['idcentro'] == 999) // tutta TORINO
	   {
		$output .= '<form method="post" action="?azione=estrazione2">';
		$output .= '<div style="font-size: 12px; margin-left: 12px;">Richieste :<br /></div>';
		$output .= '<div style="font-size: 12px; font-weight: normal; margin-left: 12px; margin-bottom: 15px;">';
		$output .= $chiave;
		$output .= '<span style="float: right; margin-right: 10px;"><input type="submit" value="Estrazione tabella Excel"></span>';
		$output .= '</div>';
		
		$output .= '<table width="98%" cellpadding="8" align="center" rules="all" style="margin-top: 20px; border: solid thin;">';
		$output .= '<tr bgcolor="#eee" style="">';
		$output .= '<td style="width: 40%;"></td>';
		$output .= '<td style="text-align: center; width: 20%; font-size: 9px;" colspan="2">FAMIGLIE INCONTRATE</td>';
		$output .= '<td style="width: 40%;" colspan="4"></td>';
		$output .= '</tr>';
		$output .= '<tr bgcolor="#eee" style="">';
		$output .= '<td style="text-align: center; width: 40%; font-size: 9px;">CENTRO</td>';
		$output .= '<td style="text-align: center; width: 10%; font-size: 9px;">ASCOLTO<br>E SERVIZI</td>';
		$output .= '<td style="text-align: center; width: 10%; font-size: 9px;">SOLO SERVIZI</td>';
		foreach ($acol2 as $intest)
		 { $output .= '<td style="text-align: center; width: 10%; font-size: 9px;">'.$intest.'</td>'; }
		$output .= '</tr>';
		
		$riga = 1;
		$sql = 'SELECT IDCENTRO, NOME, CITTA FROM ca2_centri WHERE IDDIOCESI = 1 AND CITTA like "%torino%" AND (DATAFINE IS NULL OR DATAFINE like "") ORDER BY CITTA, NOME';
		//$sql = 'SELECT IDCENTRO, NOME, CITTA FROM ca2_centri WHERE IDCENTRO = 14 ORDER BY CITTA, NOME';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) 
		 { 
	      $atab = array(); $aidnucleo = array(); $aidnucleo_coll = array(); $aidnucleo_serv = array(); $atot = 0;
		  // elaborazione
		  $sql2 = 'SELECT IDNUCLEO FROM ca3_nucleo WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		  $dati2 = mysqli_query($conn,$sql2);
		  while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		  $sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_main WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		  $dati2 = mysqli_query($conn,$sql2); 
		  while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		  $sql2 = 'SELECT IDNUCLEO FROM ca3_diario_'.$anno.' WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		  $dati2 = mysqli_query($conn,$sql2); $atab[3] = mysqli_num_rows($dati2);
		  while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; }
		
		  $sql2 = 'SELECT IDNUCLEO FROM ca3_interventi_'.$anno.' WHERE IDCENTRO = '.$row[0].' AND DATADEC >= "'.$data1.'" AND DATADEC <= "'.$data2.'" GROUP BY IDNUCLEO';
		  $dati2 = mysqli_query($conn,$sql2); $atab[4] = mysqli_num_rows($dati2);
		  while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; }
		
		  $sql2 = 'SELECT a1.IDNUCLEO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_servizi as a2 USING(IDSERVIZIO) WHERE a2.IDCENTRO = '.$row[0].' AND a1.DATA >= "'.$data1.'" AND a1.DATA <= "'.$data2.'" GROUP BY a1.IDNUCLEO';
		  $dati2 = mysqli_query($conn,$sql2); 
		  while ($row2 = mysqli_fetch_row($dati2)) { $aidanag_serv[] = $row2[0]; }
		
		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_contatti WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_skill WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" AND (IDFAM = 0 OR IDFAM IS NULL) GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_salute WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" AND (IDFAM = 0 OR IDFAM IS NULL) GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_lavoro WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" AND (IDFAM = 0 OR IDFAM IS NULL) GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_casa WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }

		$sql2 = 'SELECT IDNUCLEO FROM ca3_bilancio_familiare WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_relazioni WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }

		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_vitasociale WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		$sql2 = 'SELECT IDNUCLEO FROM ca3_scheda_rete WHERE IDCENTRO = '.$row[0].' AND DATAAGG >= "'.$data1.'" AND DATAAGG <= "'.$data2.'" GROUP BY IDNUCLEO';
		$dati2 = mysqli_query($conn,$sql2); 
		while ($row2 = mysqli_fetch_row($dati2)) { $aidnucleo[] = $row2[0]; $aidnucleo_coll[] = $row2[0]; }
		
		  
		  // provvisorio
		  // ultimo aggiornamento
		  $sql2 = 'SELECT MAX(ULTAGG) FROM ca2_anag_dett WHERE IDCENTRO = '.$row[0];
		  $dati2 = mysqli_query($conn,$sql2); 
		  $row2 = mysqli_fetch_row($dati2);
		  $dtultagg = $row2[0];
		  
		  $aidnucleo2 = array_unique($aidnucleo); $atot = count($aidnucleo2); 
		  $aidnucleo2_coll = array_unique($aidnucleo_coll); $atab[2] = count($aidnucleo2_coll);
		  $aidnucleo2_serv = array_unique($aidnucleo_serv); $atab[5] = count($aidnucleo2_serv);
		  $atab[6] = 0;
		  foreach ($aidnucleo2_serv as $idnucleo) { if (!in_array($idnucleo,$aidnucleo2)) { $atab[6]++; } }
		  $output .= '<input type="hidden" name="atab['.$riga.'][0]" value="'.strtoupper($row[2]).' '.$row[1].'">';
		  $output .= '<tr bgcolor="#fff">';
	      $output .= '<td>'.strtoupper($row[2]).'<br>'.$row[1];
		  $output .= '<div style="color: red; font-style: italic; font-size: 0.8em; margin-top: 5px;">Ultimo aggiornamento : '.ctod($dtultagg).'</div>';
		  $output .= '</td>';
		  $output .= '<td style="text-align: center; width: 10%; font-weight: bold;">'.$atot.'</td>';
		  $output .= '<input type="hidden" name="atab['.$riga.'][1]" value="'.$atot.'">';
		  $output .= '<td style="text-align: center; width: 10%; font-weight: bold;">'.$atab[6].'</td>';
		  foreach ($acol2 as $col => $intest)
		   { 
		    $output .= '<td style="text-align: center; width: 10%;">'.$atab[$col].'</td>'; 
		    $output .= '<input type="hidden" name="atab['.$riga.']['.$col.']" value="'.$atab[$col].'">';
		   }
		  $output .= '<input type="hidden" name="atab['.$riga.'][6]" value="'.$dtultagg.'">';
		  $output .= '<input type="hidden" name="atab['.$riga.'][7]" value="'.$atab[6].'">';
		  $output .= '</tr>';
		  $riga++;
  	     }
		$output .= '</table>';
       }
	   
   }	

if ($azione == 'estrazione')   // singolo centro
   { //print_r($_POST); EXIT;
    $output = '<table>';
	$output .= '<tr style="">';
	$output .= '<td style="border: solid thin; font-weight: bold; background-color: #dddddd; text-align: center;">ID</td>';
	$output .= '<td style="border: solid thin; font-weight: bold; background-color: #dddddd;">NOMINATIVO</td>';
	foreach ($acol as $intest) 
	 { $output .= '<td style="border: solid thin; font-weight: bold; width: 115px; text-align: center; background-color: #dddddd;">'.$intest.'</td>'; }
	$output .= '</tr>';

	foreach ($_POST['atab'] as $riga => $stringa)
	 { 
	  $output .= '<tr>';
		//foreach ($_POST['atab'][$riga] as $val) { $output .= $val."\t"; }
		$stringa = substr($stringa,0,strlen($stringa)-1);
		$acolonne = EXPLODE(",",$stringa);
		$c = 1;
		foreach ($acolonne as $val) 
		 { 
		  if ($c == 2) { $align = 'left'; } else { $align = 'center'; }
		  if ($val == 'N') { $val_chr = '-'; } else { $val_chr = $val; }
		  $output .= '<td style="border: solid thin; text-align: '.$align.';">'.$val_chr.'</td>';	 
		  $c++;	 
		 }
	  $output .= '</tr>';
	 }
	
	$output .= '</table>';
	
	$nomefile = 'incontri_'.date('Ymd').'.xls'; 
	header('Content-Type: ms-excel/application');
	header('Content-Disposition:  attachment; filename='.$nomefile);

	echo $output;
	exit();
	
   }

if ($azione == 'estrazione2')   // diocesi
   { 
    $output = '';
	$output .= 'CENTRO'."\t";
	$output .= 'INCONTRI ASCOLTO E SERVIZI'."\t";
	foreach ($acol2 as $intest) { $output .= $intest."\t"; }
	$output .= 'ULTIMO AGGIORNAMENTO'."\t";
	$output .= 'INCONTRI SOLO SERVIZI'."\t";
	$output .= "\n";

	foreach ($_POST['atab'] as $riga => $valno)
	 { 
		foreach ($_POST['atab'][$riga] as $val) { $output .= $val."\t"; }
		$output .= "\n";
	 }
	 
	$nomefile = 'incontri_'.date('Ymd').'.xls'; 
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
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>