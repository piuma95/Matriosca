<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Elenco richieste e interventi fino al 2025';
$output = '';

$azione = 'richiesta';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
$iddiocesi = $_SESSION['iddiocesiop'];
if (isset($_GET['iddiocesi'])) { $iddiocesi = filter_input (INPUT_GET, 'iddiocesi', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['iddiocesi'])) { $iddiocesi = filter_input (INPUT_POST, 'iddiocesi', FILTER_SANITIZE_NUMBER_INT); }
$idcentro = $_SESSION['idcentroop'];;
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
$anno = 2025;
if (isset($_GET['anno'])) { $anno = filter_input (INPUT_GET, 'anno', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['anno'])) { $anno = filter_input (INPUT_POST, 'anno', FILTER_SANITIZE_NUMBER_INT); }
$data1 = '';
if (isset($_POST['data1'])) { $data1 = $_POST['data1']; }
$data2 = '';
if (isset($_POST['data2'])) { $data2 = $_POST['data2']; }

$afasce['A'] = 'meno di 25 anni';
$afasce['B'] = '25-45 anni';
$afasce['C'] = '46-60 anni';
$afasce['D'] = '61-75 anni';
$afasce['E'] = 'pi&ugrave; di 75 anni';

$aord[1] = 'a1.DATARIC DESC'; $aord[2] = 'a1.IDINTERVENTO, t4.NOMINATIVO'; $aord[3] = 't4.NOMINATIVO, a1.IDINTERVENTO'; 

$atipo_int['M'] = 14;
$atipo_int['D'] = 26;
$atipo_int['V'] = 17;
$atipo_int['A'] = 16;
$atipo_int['O'] = 13;
$atipo_int['B'] = 13;
$atipo_int['S'] = 19;
$atipo_int['E'] = 18;
$atipo_int['H'] = 52;	 

if ($azione == 'richiesta')
   {
	$output = '<form id="info" name="info" action="?azione=elenco" method="post">';
	$output .= '<table border="0" width="98%" cellpadding="8" rules="rows" align="center" style="border: solid; font-size: .9em;">';
	$output .= '<tr><td bgcolor="#DDDDDD" width="25%">'; 
	$output .= '<b>Diocesi : </b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF" width="75%">'; 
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
	$output .= '<b>Periodo intervento : </b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF">'; 
	$output .= '<select name="anno" onChange="document.info.submit()">';
	//$output .= '<option></option>';
	for ($a=2025;$a>=2016;$a--)
	    { 
		 $str = ''; if ($anno == $a) { $str = 'selected'; }
		 $output .= '<option '.$str.'>'.$a.'</option>'; 
		}
	$output .= '</select>';
	$datagma_new1 = $anno.'-01-01'; $datagma_new2 = $anno.'-12-31'; 
	$output .= '<font color="red">&nbsp;o dettagliare periodo&nbsp;</font>';
	$output .= 'dal <input type="date" name="data1" value="'.$datagma_new1.'" style="width: 150px;" min="'.$anno.'-01-01">';
	$output .= ' al <input type="date" name="data2" value="'.$datagma_new2.'" style="width: 150px;" max="'.$anno.'-12-31">';
	$output .= '</td></tr>'; 
	$output .= '<tr><td bgcolor="#DDDDDD">'; 
	$output .= '<b>Operatore colloquio : </b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF">'; 
	$output .= '<select name="idasc" style="width: 40%;">';
	$output .= '<option></option>';
	$sql3 = 'SELECT IDOP, NOME FROM '.$db_main.'.accessi WHERE IDCENTRO = '.$idcentro.' AND ASCOLTA like "S" ORDER BY NOME';
    $dati3=mysqli_query($conn,$sql3);
    while ($row3=mysqli_fetch_row($dati3))
	 {
	  $output .= '<option value="'.$row3[0].'">'.$row3[1].'</option>';
	 }
	$sql3 = 'SELECT t1.IDOP, t1.NOME FROM '.$db_main.'.accessi as t1 INNER JOIN '.$db_main.'.alt_accessi_rospo as t2 USING(IDOP) WHERE t2.IDCENTRO = '.$idcentro.' AND t1.ASCOLTA like "S" ORDER BY t1.NOME';
    $dati3=mysqli_query($conn,$sql3);
    while ($row3=mysqli_fetch_row($dati3))
	 {
	  $output .= '<option value="'.$row3[0].'">'.$row3[1].' (ext)</option>';
	 }
	$output .= '</select>';
	$output .= '</td></tr>'; 
	// aggiunta su dati di base
	$output .= '<tr><td bgcolor="#DDDDDD">'; 
	$output .= '<b>Nazionalit&agrave; titolare : </b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF">'; 
	$output .= '<input type="radio" name="nazio" value="ita"> Italiana';
	$output .= '&nbsp;&nbsp;&nbsp;';
	$output .= '<input type="radio" name="nazio" value="ext"> Straniera';
	$output .= '</td></tr>'; 
	$output .= '<tr><td bgcolor="#DDDDDD">'; 
	$output .= '<b>Fascia di et&agrave; titolare : </b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF">'; 
	foreach ($afasce as $key => $val)
	 {
	  $output .= '<input type="radio" name="fascia" value="'.$key.'"> '.$val.'&nbsp;&nbsp;&nbsp;&nbsp;';
	 }
	$output .= '</td></tr>'; 
	$output .= '<tr><td bgcolor="#DDDDDD">'; 
	$output .= '<b>Persona o famiglia con accompagnamento specifico</b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF">'; 
    $output .= '<input type="checkbox" name="flag">';
	$output .= '</td></tr>'; 
	$output .= '<tr style=""><td bgcolor="#DDDDDD" valign="top">'; 
	$output .= '<b>Stato della richiesta : </b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF">'; 
	foreach ($adecisione as $key => $val)
	 {
	  $output .= '<input type="radio" name="decisione" value="'.$key.'"> '.$val.'<br>';
	 }
	$output .= '</td></tr>'; 
	
	// nuova selezione
	$avettore = array();
	foreach ($acatric as $key => $val)
	 {
	  $avettore[$key] = $val;
	  $sql2 = 'SELECT IDINTERVENTO, DESCRIZIONE FROM ca3_elric WHERE CATRIC like "'.$key.'" ORDER BY IDINTERVENTO';
	  $dati2 = mysqli_query($conn,$sql2);
	  while ($row2 = mysqli_fetch_row($dati2))
		 {
		  $avettore[$key.strzero($row2[0],2)] = $row2[1];
	     }
	 }
	$output .= '<tr style="border-top: solid thin; border-bottom: solid;"><td style="background-color: #ddd; font-weight: bold; vertical-align: top; ">Interventi :</td>'; 
	$output .= '<td bgcolor="#FFFFFF" style="padding-top: 15px;">'; 
	$output .= '<div id="sidetree" style="font-size: 11px; line-height: 0.1;">';
	$output .= '<div class="treeheader">&nbsp;</div>';
	$output .= '<div id="sidetreecontrol" style="margin-bottom: 10px;"><a href="?#" style="text-decoration: underline;">Comprimi la struttura</a> - <a href="?#" style="text-decoration: underline;">Espandi la struttura</a></div>';

	$output .= '<ul id="tree">';
	$livello = 0;
	foreach ($avettore as $codice => $nome)
	 {
	  if (strlen($codice) == 1) { $livello_tab = 2; } else { $livello_tab = 4; }
	  if ($livello == $livello_tab)
	     { $output .= '</li>'; } 
	  if ($livello > $livello_tab)
	     { 
		  $output .= '</ul>'; 
		  $livello = $livello_tab;
		 }
	  if ($livello < $livello_tab)
	     { 
		  $output .= "\r\n".'<ul>';
		  $livello = $livello_tab;
		 }
	  if (strlen($codice) == 1) 
	     { $output .= "\r\n".'<li style="background-color: #FFFFFF;"><input type="checkbox" name="sel_'.$codice.'" checked> '.$nome; }
	  else	 
	     { $output .= "\r\n".'<li style="background-color: #FFFFFF; line-height: 1.5em;"> '.$nome; }
	 }
	$output .= '</ul>';
	$output .= '</div>';
	$output .= '</td></tr>'; 
	
	$output .= '<tr bgcolor="#FFFFFF"><td colspan="2">'; 
	$output .= '<input type="submit" value="Procedi con la selezione" name="procedi" /> <input type="reset" value="Ripristina le richieste" />';
	$output .= '</td></tr>'; 
	$output .= '</table>'; 
	$output .= '</form>'; 
   }	

if ($azione == 'elenco')
   {
	if (!isset($_POST['procedi'])) { header('Location:?anno='.$_POST['anno']); exit; }  
   	$output = '<form id="info" name="info" action="?azione=elenco" method="post">';
	
	// trasferisci parametri
	foreach ($_POST as $key => $val)
	 { if (substr($key,0,4) != 'ord_') { $output .= '<input type="hidden" name="'.$key.'" value="'.$val.'">'; } }
    $sql_select = ''; $sql_where = ''; $chiave = '';
    $chiave .= 'Diocesi di '.trova_diocesi($_POST['iddiocesi']).'<br>';
    $chiave .= trova_centro($_POST['idcentro']).'<br>';
	
	// variabili
	$ord = 1; 
	if (isset($_POST['ord_data'])) { $ord = 1; }
	if (isset($_POST['ord_int'])) { $ord = 2; }
	if (isset($_POST['ord_nome'])) { $ord = 3; }
	$data1 = date('Y').'0101'; 
	if (!empty($_POST['data1'])) 
	   { $data1 = amg_new($_POST['data1']); $anno1 = substr($data1,0,4); }
	$data2 = date('Ymd'); 
	if (!empty($_POST['data2'])) { $data2 = amg_new($_POST['data2']); $anno2 = substr($data2,0,4); }
	$chiave .= 'Intervento richiesto/evaso dal '.ctod($data1).' al '.ctod($data2).'<br>';
	
	$aidric = array(); $nr = 0; $achiave_rip = array();
	for ($anno=$anno1;$anno<=$anno2;$anno++)
	    { 
		 $sql = 'SELECT a1.IDRIC FROM ca3_interventi_'.$anno.' as a1 INNER JOIN ca2_anag_dett as t2 ON (a1.IDNUCLEO=t2.IDNUCLEO AND a1.IDCENTRO=t2.IDCENTRO) INNER JOIN ca3_nucleo as t0 ON t0.IDNUCLEO=a1.IDNUCLEO INNER JOIN ca3_elric as t3 USING(IDINTERVENTO) INNER JOIN ca3_anagrafe as t4 USING(IDANAG) WHERE t0.TIPOFAM like "T" AND a1.IDCENTRO = '.$_POST['idcentro'].' AND (a1.DATARIC >= "'.$data1.'" AND a1.DATARIC <= "'.$data2.'" OR a1.DATADEC >= "'.$data1.'" AND a1.DATADEC <= "'.$data2.'")';
		 // variabili

		 if (!empty($_POST['idasc'])) 
		    { 
			 $sql .= 'AND a1.IDASC = '.$_POST['idasc'].' '; 
			 $achiave_rip[] = 'Operatore colloquio : '.trova_nickoperatore($_POST['idasc']);			
			}
		 $acr_in = array(); $acr_out = array(); $esclusi = 0;
		 foreach ($acatric as $catric => $categoria)
		  {
		   if (isset($_POST['sel_'.$catric])) { $acr_in[] = $catric; } else { $esclusi++; $acr_out[] = $catric; }
		  }
		 if ($esclusi > 0) 
		    {
			 $chiave_cat = 'Escluse le categorie ';
			 foreach ($acr_out as $nocatric) 
			  { $sql .= 'AND t3.CATRIC not like "'.$nocatric.'" '; $chiave_cat .= $acatric[$nocatric].'; '; }
			 $achiave_rip[] = $chiave_cat; 
			}
		 
		 if (!empty($_POST['decisione'])) 
			{ 
			 $sql .= 'AND a1.DECISIONE like "'.$_POST['decisione'].'" '; 
			 $achiave_rip[] = 'Decisione : '.$adecisione[$_POST['decisione']];			
			}
		 if (isset($_POST['flag']))  
		    { 
			 $sql .= 'AND t2.FLAG like "S" '; 
			 $achiave_rip[] = 'Persona o famiglia con accompagnamento specifico';
		    }
		 if ($_POST['nazio'] == 'ita')   
		    { 
			 $sql .= 'AND t4.CCAT not like "Z%" '; 
			 $achiave_rip[] = 'Nazionalit&agrave; titolare italiana';
		    }
		 if ($_POST['nazio'] == 'ext')   
		    { 
			 $sql .= 'AND t4.CCAT like "Z%" '; 
			 $achiave_rip[] = 'Nazionalit&agrave; titolare straniera';
		    }
		if (!empty($_POST['fascia']))   
		   { 
			$fascia = $_POST['fascia'];
			$sql .= 'AND t4.DTNASC not like "" ';
			if ($fascia == 'A')
			   {
				$anno1 = date('Y') - 25;
				$sql .= 'AND t4.DTNASC > "'.$anno1.date('md').'" '; 
			   }
			if ($fascia == 'B')
			   {
				$anno1 = date('Y') - 25; $anno2 = date('Y') - 46;
				$sql .= 'AND t4.DTNASC <= "'.$anno1.date('md').'" AND t4.DTNASC > "'.$anno2.date('md').'" '; 
			   }
			if ($fascia == 'C')
			   {
				$anno1 = date('Y') - 46; $anno2 = date('Y') - 61;
				$sql .= 'AND t4.DTNASC <= "'.$anno1.date('md').'" AND t4.DTNASC > "'.$anno2.date('md').'" '; 
			   }
			if ($fascia == 'D')
			   {
				$anno1 = date('Y') - 61; $anno2 = date('Y') - 75;
				$sql .= 'AND t4.DTNASC <= "'.$anno1.date('md').'" AND t4.DTNASC > "'.$anno2.date('md').'" '; 
			   }
			if ($fascia == 'E')
			   {
				$anno2 = date('Y') - 75;
				$sql .= 'AND t4.DTNASC < "'.$anno2.date('md').'" '; 
			   }
			$achiave_rip[] = 'Fascia di et&agrave; : '.$afasce[$fascia];
		   }
		 
		 $sql .= 'ORDER BY '.$aord[$ord]; 
		 $dati = mysqli_query($conn, $sql);
		 $nr = $nr + mysqli_num_rows($dati);
		 while ($row = mysqli_fetch_row($dati)) { $aidric[$anno][] = $row[0]; }
		} 

		
	$achiave_rip = array_unique($achiave_rip);
	foreach ($achiave_rip as $val) { $chiave .= $val.'<br>'; }
		
    $output .= '<div style="font-size: 12px; margin-left: 12px;">Richieste :<br /></div>';
    $output .= '<div style="font-size: 12px; font-weight: normal; margin-left: 12px; margin-bottom: 15px;">'.$chiave.'</div>';
	
    $output .= '<table border="0" width="98%" cellpadding="5" align="center" style="margin-top: 20px;">';
    $output .= '<tr bgcolor="#dddddd">';
    $output .= '<td>';
    $output .= 'Interventi trovati : <b>'.$nr.'</b>';
    $output .= '</td></tr>';
    $output .= '</table>';

	if ($nr > 0) 
       {	
		$output .= '<table border="0" width="98%" cellpadding="4" align="center" rules="rows" style="margin-top: 20px; border: solid; font-size: .9em;">';
		$output .= '<tr style="background-color: #dddddd;">';
		$output .= '<td style="text-align: center; font-weight: bold; width: 20%;">';
		$output .= '<input type="submit" value="DATE" name="ord_data" />';
		if ($ord == 1) { $output .= '<img src="images/arrow_up.png" style="width: 15px; margin-left: 10px;">'; }
		$output .= '</td>';
		$output .= '<td style="font-weight: bold; width: 45%;">';
		$output .= '<input type="submit" value="INTERVENTI" name="ord_int" />';
		if ($ord == 2) { $output .= '<img src="images/arrow_down.png" style="width: 15px; margin-left: 10px;">'; }
		$output .= '</td>';
		$output .= '<td style="font-weight: bold; width: 35%;">';
		$output .= '<input type="submit" value="TITOLARI - FAMIGLIE" name="ord_nome" />';
		if ($ord == 3) { $output .= '<img src="images/arrow_down.png" style="width: 15px; margin-left: 10px;">'; }
		$output .= '</td>';
		$output .= '</tr>'; 	
		$output .= '</form>'; 	
		
		$output .= '<form id="info" name="info" action="?azione=estrazione" method="post">';
		$ceint = 'N';
		foreach ($aidric as $anno => $val)
		   {
			$output .= '<tr style="background-color: yellow;">';
			$output .= '<td colspan="3" style="padding-left: 12px; font-weight: bold; ">';
			$output .= 'ANNO '.$anno;
			$output .= '</td>'; 
			$output .= '</tr>'; 	
			foreach ($aidric[$anno] as $idric)
				{
				 $output .= '<input type="hidden" name="ric_'.$anno.'_'.strzero($idric,6).'" value="X">';	
				 $sql2 = 'SELECT a1.*, a2.NOMINATIVO FROM ca3_interventi_'.$anno.' as a1 INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 USING(IDANAG)  WHERE a3.TIPOFAM like "T" AND a1.IDRIC = '.$idric;
				 $dati2 = mysqli_query($conn,$sql2); 
				 $row2=mysqli_fetch_assoc($dati2);
				 $sql3 = 'SELECT DESCRIZIONE, DATASCAD FROM ca3_elric WHERE IDINTERVENTO = '.$row2['IDINTERVENTO'];
				 $dati3 = mysqli_query($conn,$sql3); 
				 $row3 = mysqli_fetch_row($dati3);
				 $punti = 0;
				 if ($row2['IDINTERVENTO'] == 18)
				    {
					 $sql_emp = 'SELECT PUNTI FROM '.$db_emp.'.emp_provv WHERE IDRIC_ROSPO = '.$idric.' AND IDCENTRO = '.$_POST['idcentro'];
				     $dati_emp = mysqli_query($conn,$sql_emp); 
				     $row_emp = mysqli_fetch_row($dati_emp);
					 $punti = $row_emp[0];
					}
				 $output .= '<tr>';
				 $output .= '<td style="vertical-align: top; font-size: .9em;">';
				 if (!$row2['DATADEC']) 
				    { $output .= '<span style="font-style: italic;">Richiesta '.ctod($row2['DATARIC']).'</span><br>'; }
				 else
					{
				     if ($row2['DATARIC'] != $row2['DATADEC'])
				        {
						 $output .= '<span style="font-style: italic;">Richiesta '.ctod($row2['DATARIC']).'</span><br>';
						}
					 $output .= 'Decorrenza '.ctod($row2['DATADEC']);	
				    }		
				 if ($row2['DATASCAD'] AND $row3[1] == 'S') { $output .= '<br>Scadenza '.ctod($row2['DATASCAD']); }
				 $output .= '</td>'; 
				 $output .= '<td style="vertical-align: top;">';
				 $output .= $row3[0];
				 if ($row2['IDSERVIZIO']) 
				    { 
					  $sql_serv = 'SELECT NOME FROM ca3_servizi WHERE IDSERVIZIO = '.$row2['IDSERVIZIO'];
					  $dati_serv = mysqli_query($conn,$sql_serv);
					  $row_serv = mysqli_fetch_row($dati_serv);
					  $output .= '<div style="font-style: italic;">'.$row_serv[0].'</div>';
				    }
				 if ($row2['DECISIONE']) 
				    { 
					 $output .= '<div style="color: red; font-style: italic;">';
					 $output .= $adecisione[$row2['DECISIONE']];
					 if ($row2['VALORE'] > 0 AND $row2['IDCONTO'] == 999) { $output .= ' - contributo persona &euro; '.$row2['VALORE']; }
					 if ($row2['VALORE'] > 0 AND $row2['IDCONTO'] < 999) { $output .= ' - contributo CdA &euro; '.$row2['VALORE']; }
					 if ($punti > 0) { $output .= ' - Punti/euro '.$punti; }
					 $output .= '</div>'; 
				    }
				 if ($row2['NOTE']) 
				    { $output .= '<div style="font-size: .9em; color: blue;">'.$row2['NOTE'].'</div>';	}
				 $output .= '<div style="font-style: italic; font-size: .9em;">Operatore '.trova_nickoperatore($row2['IDASC']).'</div>';	
				 $output .= '</td>'; 
				 $output .= '<td style="vertical-align: top;"><a href="sch_intervento.php?idnucleo='.$row2['IDNUCLEO'].'&idcentro='.$_POST['idcentro'].'" style="text-decoration: underline;" target="_new">'.$row2['NOMINATIVO'].'</a> ['.strzero($row2['IDNUCLEO'],6).']</td>';
				 $output .= '</tr>'; 
			    }		
		   } 
		$output .= '</table>';
		$output .= '<input type="submit" value="Estrazione interventi" style="margin: 10px 10px; padding: 5px 25px 5px 25px;" name="interventi" />';
		$output .= '<input type="submit" value="Estrazione anagrafiche" style="margin: 10px 5px; padding: 5px 25px 5px 25px;" name="anagrafe"  />';
		$output .= '</form>'; 	
	   }	
   }

if ( $azione == 'estrazione' AND isset($_POST['interventi']) )
   {
	$output .= '<html><body>';
	$output .= '<table border="1">';
	$output .= '<tr>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>ID</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Decorrenza</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Scadenza</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Famiglia</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Naz titolare</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Intervento</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Stato</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Conto</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Importo</b></td>';
	$output .= '</tr>';

	$tot = 0;
	foreach ($_POST as $key => $val)
	 {
	  if (substr($key,0,4) == 'ric_')
	     {
		  $anno = substr($key,4,4); $idric = substr($key,9,6) + 0;
		  $sql = 'SELECT * FROM ca3_interventi_'.$anno.' WHERE IDRIC = '.$idric;
		  $dati = mysqli_query($conn,$sql);
		  $row = mysqli_fetch_assoc($dati);
		  $sql2 = 'SELECT t1.NOMINATIVO, t1.CCAT FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.TIPOFAM like "T" AND t2.IDNUCLEO = '.$row['IDNUCLEO'];
		  $dati2 = mysqli_query($conn,$sql2);
		  $row2 = mysqli_fetch_row($dati2);
		  $output .= '<tr>';
		  $output .= '<td align="center">'.$row['IDNUCLEO'].'</td>';
		  $output .= '<td align="center">'.ctod($row['DATARIC']).'</td>';
		  $output .= '<td align="center">'.ctod($row['DATASCAD']).'</td>';
		  $output .= '<td>'.$row2[0].'</td>';
		  $output .= '<td>'.trova_stato($row2[1]).'</td>';
		  $output .= '<td>'.trova_intervento($row['IDINTERVENTO']).'</td>';
		  $output .= '<td>'.$adecisione[$row['DECISIONE']].'</td>';
		  $output .= '<td>'.trova_conto($row['IDCONTO'],$row['IDCENTRO']).'</td>';
		  $output .= '<td>'.str_replace('.',',',$row['VALORE']).'</td>'; $tot = $tot + $row['VALORE'];
		  $output .= '</tr>';
		 }  
	 }	 
	$output .= '<tr>';
	$output .= '<td colspan="8" align="right" bgcolor="#DDDDDD"><b>Totale : </b></td>';
	$output .= '<td bgcolor="#DDDDDD"><b>'.str_replace('.',',',$tot).'</b></td>';
	$output .= '</tr>';
	$output .= '</table>';
	$output .= '</body></html>';

	$nomefile = 'elenco_interventi_'.date('Ymd').'.xls'; 
	header('Content-Type: ms-excel/application');
	header('Content-Disposition:  attachment; filename='.$nomefile);

	echo $output;
	exit();
   }

if ( $azione == 'estrazione' AND isset($_POST['anagrafe']) )
   {
    $aidric = array(); $aidnucleo = array();
	foreach ($_POST as $key => $val)
	 {
	  if (substr($key,0,4) == 'ric_')
	     {
		  $anno = substr($key,4,4); $idric = substr($key,9,6) + 0;
		  $sql = 'SELECT IDNUCLEO, DATARIC, IDINTERVENTO, IDCENTRO FROM ca3_interventi_'.$anno.' WHERE IDRIC = '.$idric;
		  $dati = mysqli_query($conn,$sql);
		  $row = mysqli_fetch_row($dati);
		  $aidnucleo[$row[0]] = trova_titolare($row[0]); 
		  $aidric[$row[0]][$row[1].$row[2]] = $row[2];
		  $idcentro = $row[3];
		 }
     }		 
	asort ($aidnucleo); 
	
	$output .= '<html><body>';
	$output .= '<table border="1">';
	$output .= '<tr>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Famiglia</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Et&agrave;</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Componenti nucleo</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Numero figli</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Nazionalit&agrave;</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Scolarit&agrave;</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Lavoro</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Casa</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Data</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Intervento</b></td>';
	$output .= '</tr>';

	foreach ($aidnucleo as $idnucleo => $famiglia)
	 {
	  $eta = ''; $nazionalita = ''; $scolarita = ''; $lavoro = ''; $casa = ''; $nucleo = ''; $figli = '';
	  $sql2 = 'SELECT t1.DTNASC, t2.NOME FROM ca3_nucleo as t0 INNER JOIN ca3_anagrafe as t1 USING(IDANAG) INNER JOIN ca2_estero as t2 USING(CCAT) WHERE t0.TIPOFAM like "T" AND t0.IDNUCLEO = '.$idnucleo;
	  $dati2 = mysqli_query($conn,$sql2);
	  $row2 = mysqli_fetch_row($dati2);
	  if ($row2[0]) { $eta = date('Y') - substr($row2[0],0,4); }
	  if ($row2[1]) { $nazionalita = $row2[1]; }
	  $sql2 = 'SELECT COUNT(*), SUM(IF(TIPOFAM="F",1,0)) FROM ca3_nucleo WHERE IDNUCLEO = '.$idnucleo.' AND (DATAFINE IS NULL OR DATAFINE like "")';
	  $dati2 = mysqli_query($conn,$sql2);
	  $row2 = mysqli_fetch_row($dati2);
	  if ($row2[0]) { $nucleo = $row2[0]; $figli = $row2[1]; }
	  $sql2 = 'SELECT t1.TITSTU FROM ca3_scheda_skill as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) WHERE t1.IDCENTRO = '.$idcentro.' AND t1.IDNUCLEO = '.$idnucleo.' AND t2.TIPOFAM like "T" ORDER BY t1.DATAAGG DESC';
	  $dati2 = mysqli_query($conn,$sql2);
	  $row2 = mysqli_fetch_row($dati2);
	  if ($row2[0]) { $scolarita = $atitstu[$row2[0]]; }
	  $sql2 = 'SELECT t1.OCCUPATO, t1.LAVORO FROM ca3_scheda_lavoro as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) WHERE t1.IDCENTRO = '.$idcentro.' AND t1.IDNUCLEO = '.$idnucleo.' AND t2.TIPOFAM like "T" ORDER BY t1.DATAAGG DESC';
	  $dati2 = mysqli_query($conn,$sql2);
	  $row2 = mysqli_fetch_row($dati2);
	  if ($row2[0] AND $row2[0] == 'N') { $lavoro = 'Non occupata/o'; }
	  if ($row2[0] AND $row2[0] == 'S') { $lavoro = 'Occupata/o'; if ($row2[1]) { $lavoro .= ' - '.$row2[1]; } }
	  $sql2 = 'SELECT SFD FROM ca3_scheda_contatti WHERE IDCENTRO = '.$idcentro.' AND IDNUCLEO = '.$idnucleo.' ORDER BY DATAAGG DESC';
	  $dati2 = mysqli_query($conn,$sql2);
	  $row2 = mysqli_fetch_row($dati2);
	  if ($row2[0] != 'N') 
	     { $casa = 'Grave esclusione abitativa'; }
	  else
	     {
		  $sql2 = 'SELECT ALLOGGIO FROM ca3_scheda_casa WHERE IDCENTRO = '.$idcentro.' AND IDNUCLEO = '.$idnucleo.' ORDER BY DATAAGG DESC';
		  $dati2 = mysqli_query($conn,$sql2);
		  $row2 = mysqli_fetch_row($dati2);
		  if ($row2[0]) { $casa = $aalloggio[$row2[0]]; }
		 }
		 
	  $k = 1;
	  foreach ($aidric[$idnucleo] as $dataric => $idintervento)
	   {
		$output .= '<tr>';
		if ($k == 1)
		   {
			$output .= '<td>'.$famiglia.'</td>';
			$output .= '<td align="center">'.$eta.'</td>';
			$output .= '<td align="center">'.$nucleo.'</td>';
			$output .= '<td align="center">'.$figli.'</td>';
			$output .= '<td>'.$nazionalita.'</td>';
			$output .= '<td>'.$scolarita.'</td>';
			$output .= '<td>'.$lavoro.'</td>';
			$output .= '<td>'.$casa.'</td>';
		   } else { $output .= '<td colspan="8"></td>'; }	
		$output .= '<td>'.ctod(substr($dataric,0,8)).'</td>';
		$output .= '<td>'.trova_intervento($idintervento).'</td>';
		$output .= '</tr>';
		$k++;
	   }	
	 }
	$output .= '</table>';
	$output .= '</body></html>';

	$nomefile = 'elenco_anagrafe_'.date('Ymd').'.xls'; 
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
  <link rel="stylesheet" href="css/jquery.treeview.css" />
    <script src="vendor/jquery/jquery.min.js"></script>
	
  <script type="text/javascript" src="js/jquery.treeview.js"></script>
  <script type="text/javascript">
		$(function() {
			$("#tree").treeview({
				collapsed: true,
				animated: "medium",
				control:"#sidetreecontrol",
				persist: "location"
			});
		})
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