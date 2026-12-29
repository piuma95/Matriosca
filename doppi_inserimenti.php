<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Gestione doppi inserimenti';
$output = '';

$azione = 'elenco';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
$idnucleo = 0;
if (isset($_GET['idnucleo'])) { $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idnucleo'])) { $idnucleo = filter_input (INPUT_POST, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }

$atab_caritas1 = array('ca2_anag_dett', 'ca3_ascolti', 'ca3_bilancio_familiare', 'ca3_mappe', 'ca3_scheda_casa', 'ca3_scheda_contatti', 'ca3_scheda_lavoro', 'ca3_scheda_main', 'ca3_scheda_relazioni', 'ca3_scheda_rete', 'ca3_scheda_salute', 'ca3_scheda_skill', 'ca3_scheda_vitasociale', 'sai_cambiamento', 'sai_progetti'); // IDNUCLEO
for ($a=date('Y');$a>=2016;$a--) // 2016
    { $atab_caritas1[] = 'ca3_diario_'.$a; $atab_caritas1[] = 'ca3_interventi_'.$a; }
for ($a=date('Y');$a>=2020;$a--) // 2020
    { $atab_caritas1[] = 'ca3_servizi_gg_'.$a; }
for ($a=date('Y');$a>=2024;$a--) // 2024
    { $atab_caritas1[] = 'ca3_incontri_'.$a; $atab_caritas1[] = 'ca3_incontri_new_'.$a; }
//$atab_caritas1[] = '.$db_emp.'.emp_provv;

if ($azione == 'elenco') 
   {
	$acf = array(); $ainiz = array();    
	//$sql = 'SELECT CODFISC, COUNT(*) AS NUM FROM ca2_anag_pers WHERE CODFISC not like "" AND LENGTH(CODFISC) = 16 GROUP BY CODFISC ORDER BY NUM DESC';
	$sql = 'SELECT t1.CODFISC, COUNT(*) AS NUM FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.TIPOFAM like "T" AND t1.CODFISC not like "" AND LENGTH(t1.CODFISC) = 16 GROUP BY t1.CODFISC ORDER BY NUM DESC';
	$dati = mysqli_query($conn,$sql);
	while ($row = mysqli_fetch_row($dati)) { if ($row[1] > 1) { $acf[] = strtoupper($row[0]); $ainiz[] = substr(strtoupper($row[0]),0,1); } else { break; } }
	$ainiz = array_unique($ainiz);
	sort ($ainiz);

	$output .= '<div style="padding: 10px; font-size: 14px;">';
	$output .= 'Numero Codici Fiscali duplicati : '.count($acf);
	$output .= '</div>';
	
	$output .= '<div style="text-align: center; padding: 10px; font-size: 18px;">';
	foreach ($ainiz as $iniz)
	 {
	  $output .= '<a href="?iniz='.$iniz.'" style="text-decoration: none;">'.$iniz.'</a>';	 
	  $output .= '&nbsp;&nbsp;&nbsp;';
	 }
	$output .= '</div>';
	
	if ($_GET['iniz'])
	   {
		$iniz = filter_input (INPUT_GET, 'iniz', FILTER_SANITIZE_STRING);
		$output.='<table border="0" width="98%" cellpadding="8" align="center" bgcolor="#000000">';
		foreach ($acf as $codfisc)   
		 {
		  if (substr($codfisc,0,1) == $iniz)	  
		     {
			  $output .= '<tr bgcolor="#ffffff">';	 
			  $output .= '<td valign="top" width="20%"><a href="?azione=confronto&codfisc='.$codfisc.'" title="Confronta dati">'.$codfisc.'</a></td>';	 
			  $output .= '<td valign="top" width="80%">';
			  $sql = 'SELECT t2.IDNUCLEO, t1.NOMINATIVO, t2.IDCENTRO, t2.DATAAGG FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.TIPOFAM like "T" AND t1.CODFISC like "'.$codfisc.'" ORDER BY t1.NOMINATIVO'; 
			  $dati = mysqli_query($conn,$sql);
			  while ($row = mysqli_fetch_assoc($dati))
			   {
				$output .= '<div>';
				$output .= $row['IDNUCLEO'].' <a href="sch_condivisa_admin.php?idnucleo='.$row['IDNUCLEO'].'" target="_blank" title="Scheda personale">'.$row['NOMINATIVO'].'</a>';
				$aggiornamento = 'Non noto';
			    if ($row['IDCENTRO'] > 0) { $aggiornamento = trova_centro($row['IDCENTRO']); }
				$aggiornamento .= ' '.ctod($row['DATAAGG']);
				$output .= ' - Agg. : '.$aggiornamento;
				$output .= '</div>';
			   }	  
			  $output .= '</td>';
			  $output .= '</tr>';	 
			 } 
		 }
		$output.='</table>'; 
	   }	 
   }

if ($azione == 'confronto') 
   {
	$output .= '<form method="post" action="?azione=spostamento">';
	$codfisc = filter_input (INPUT_GET, 'codfisc', FILTER_SANITIZE_STRING);
	$sql = 'SELECT t1.IDNUCLEO FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM like "T" AND t2.CODFISC like "'.$codfisc.'" LIMIT 0,2';
	$dati = mysqli_query($conn,$sql);
	while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; }
	$idnucleo_sx = $aidnucleo[0]; $idnucleo_dx = $aidnucleo[1]; 
	$output .= '<input type="hidden" name="idnucleo_sx" value="'.$idnucleo_sx.'">';
	$output .= '<input type="hidden" name="idnucleo_dx" value="'.$idnucleo_dx.'">';
	$output .= '<input type="hidden" name="codfisc" value="'.$codfisc.'">';
	
	$output .= '<table border="0" width="98%" cellpadding="8" align="center" bgcolor="#000000" style="font-size: .8em;">';
	$output .= '<tr style="background-color: yellow;"><td colspan="3"><b>'.$codfisc.'</b></td></tr>';
	$sql = 'SELECT t2.* FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM like "T" AND t1.IDNUCLEO = '.$idnucleo_sx;
	$dati = mysqli_query($conn,$sql);
	$row_sx = mysqli_fetch_assoc($dati);
	$sql = 'SELECT t2.* FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM like "T" AND t1.IDNUCLEO = '.$idnucleo_dx;
	$dati = mysqli_query($conn,$sql);
	$row_dx = mysqli_fetch_assoc($dati);
	// dati anagrafici
	$output .= '<tr style="background-color: #ffffff;">';
	$output .= '<td width="48%">';
	$output .= $idnucleo_sx;
	$output .= '<br>';
	$output .= '<b><a href="sch_condivisa_admin.php?idnucleo='.$idnucleo_sx.'" target="_blank">'.$row_sx['NOMINATIVO'].'</a></b>';
	$output .= '<br>';
	$output .= 'Sesso : '.$row_sx['SESSO'];
	$output .= '<br>';
	$output .= 'Data nascita : '.ctod($row_sx['DTNASC']);
	if ($row_sx['CCAT'])
	   {
		if (strstr($row_sx['CCAT'],'Z'))
		   {
			$output .= '<br>';
			$output .= 'Nazionalit&agrave; : '.trova_stato($row_sx['CCAT']);
		   }
		else
		   {
			$output .= '<br>';
			$output .= 'Nazionalit&agrave; : ITALIA';
			$output .= '<br>';
			$output .= 'Luogo nascita : '.trova_ccat($row_sx['CCAT']);
		   }
	   }
	$output .= '</td>';
	$output .= '<td width="4%" style="background-color: #DDDDDD;"></td>';
	$output .= '<td width="48%">';
	$output .= $idnucleo_dx;
	$output .= '<br>';
	$output .= '<b><a href="sch_condivisa_admin.php?idnucleo='.$idnucleo_dx.'" target="_blank">'.$row_dx['NOMINATIVO'].'</a></b>';
	$output .= '<br>';
	$output .= 'Sesso : '.$row_dx['SESSO'];
	$output .= '<br>';
	$output .= 'Data nascita : '.ctod($row_dx['DTNASC']);
	if ($row_dx['CCAT'])
	   {
		if (strstr($row_dx['CCAT'],'Z'))
		   {
			$output .= '<br>';
			$output .= 'Nazionalit&agrave; : '.trova_stato($row_dx['CCAT']);
		   }
		else
		   {
			$output .= '<br>';
			$output .= 'Nazionalit&agrave; : ITALIA';
			$output .= '<br>';
			$output .= 'Luogo nascita : '.trova_ccat($row_dx['CCAT']);
		   }
	   }
	$output .= '</td>';
	$output .= '</tr>';
	// famiglia
	$output .= '<tr style="background-color: #eeeeee;"><td colspan="3" style="text-align: center; font-weight: bold;">Nucleo familiare</td></tr>';
	$sql = 'SELECT t1.ID, t2.* FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM not like "T" AND t1.IDNUCLEO = '.$idnucleo_sx.' ORDER BY t2.NOMINATIVO';
	$dati = mysqli_query($conn,$sql);
	$output .= '<tr style="background-color: #ffffff;">';
	$output .= '<td width="48%" valign="top">';
	while ($row_sx = mysqli_fetch_assoc($dati))
	 {
	  $output .= $row_sx['NOMINATIVO'];
	  if ($row_sx['CODFISC']) { $output .= ' - '.$row_sx['CODFISC']; }
	  $output .= '&nbsp;<a onClick="return confirm(\'Confermi la cancellazione?\')" href="?azione=cancella_familiare&idanag='.$row_sx['IDANAG'].'&idnucleo_del='.$idnucleo_sx.'&codfisc='.$codfisc.'"><img src="images/cancel_f2.png" style="width: 15px; height: 15px;" title="Cancella familiare"></a>';
	  $output .= '&nbsp;<a href="?azione=sposta_familiare&idnucleo_new='.$idnucleo_dx.'&id='.$row_sx['ID'].'&codfisc='.$codfisc.'"><img src="images/arrow_dx.png" style="width: 15px; height: 15px;" title="Sposta familiare da sinistra a destra"></a>';
	  $output .= '<br>';
	 }	 
	$output .= '</td>';
	$output .= '<td width="4%" style="background-color: #DDDDDD;"></td>';
	$output .= '<td width="48%" valign="top">';
	$sql = 'SELECT t1.ID, t2.* FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM not like "T" AND t1.IDNUCLEO = '.$idnucleo_dx.' ORDER BY t2.NOMINATIVO';
	$dati = mysqli_query($conn,$sql);
	while ($row_dx = mysqli_fetch_assoc($dati))
	 {
	  $output .= '<a href="?azione=sposta_familiare&idnucleo_new='.$idnucleo_sx.'&id='.$row_dx['ID'].'&codfisc='.$codfisc.'"><img src="images/arrow_sx.png" style="width: 15px; height: 15px;" title="Sposta familiare da destra a sinistra"></a>&nbsp;';
	  $output .= '<a onClick="return confirm(\'Confermi la cancellazione?\')" href="?azione=cancella_familiare&idanag='.$row_dx['IDANAG'].'&idnucleo_del='.$idnucleo_dx.'&codfisc='.$codfisc.'"><img src="images/cancel_f2.png" style="width: 15px; height: 15px;" title="Cancella familiare"></a>&nbsp;';
	  $output .= $row_dx['NOMINATIVO'];
	  if ($row_dx['CODFISC']) { $output .= ' - '.$row_dx['CODFISC']; }
	  $output .= '<br>';
	 }	 
	$output .= '</td>';
	$output .= '</tr>';
	// prese in carico
	$output .= '<tr style="background-color: #eeeeee;"><td colspan="3" style="text-align: center; font-weight: bold;">';
	$output .= 'Prese in carico';
	$output .= '<div><input type="submit" style="background: url(images/arrow_dx.png) no-repeat; background-position: center; width: 25px; height: 25px; font-size: 0; border: none;" name="sposta_carico_sd" title="Sposta dati da sinistra a destra"></div>';
	$output .= '<div><input type="submit" style="background: url(images/arrow_sx.png) no-repeat; background-position: center; width: 25px; height: 25px; font-size: 0; border: none;" name="sposta_carico_ds" title="Sposta dati da destra a sinistra"></div>';
	$output .= '</td></tr>';
	$output .= '<tr style="background-color: #ffffff;">';
	$output .= '<td width="48%" valign="top">';
	$carico_caritas = 'N';
	$sql = 'SELECT * FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo_sx;
	$dati = mysqli_query($conn,$sql);
	if (mysqli_num_rows($dati) == 0) { $output .= 'Caritas : nessuna'; }
	while ($row_sx = mysqli_fetch_assoc($dati))
	 {
	  $carico_caritas = 'S';
	  $idcentro = $row_sx['IDCENTRO']; $ultagg = $row_sx['ULTAGG'];	    
	  $output .= trova_diocesi_centro($row_sx['IDCENTRO']).' ';
	  $output .= ctod($row_sx['IN_CARICO']).' ';
	  if ($row_sx['IN_CARICO_FINE']) { $output .= ctod($row_sx['IN_CARICO_FINE']); }
	  // censimento attività
	  $totint = 0; $totapp = 0; $totserv = 0; $totinc = 0; 
	  for ($a=date('Y');$a>=2025;$a--) 
	      { 
	       $sql3 = 'SELECT count(*) FROM ca3_interventi_'.$a.' WHERE IDCENTRO = '.$idcentro.' AND IDNUCLEO = '.$idnucleo_sx;
		   $dati3 = mysqli_query($conn,$sql3);
		   $row3 = mysqli_fetch_row($dati3);
		   $totint = $totint + $row3[0];
	       $sql3 = 'SELECT count(*) FROM ca3_diario_'.$a.' WHERE IDCENTRO = '.$idcentro.' AND IDNUCLEO = '.$idnucleo_sx;
		   $dati3 = mysqli_query($conn,$sql3);
		   $row3 = mysqli_fetch_row($dati3);
		   $totapp = $totapp + $row3[0];
	       $sql3 = 'SELECT count(*) FROM ca3_servizi_gg_'.$a.' as a1 INNER JOIN ca3_servizi as a2 USING(IDSERVIZIO) WHERE a2.IDCENTRO = '.$idcentro.' AND a1.IDNUCLEO = '.$idnucleo_sx;
		   $dati3 = mysqli_query($conn,$sql3);
		   $row3 = mysqli_fetch_row($dati3);
		   $totserv = $totserv + $row3[0];
	       $sql3 = 'SELECT count(*) FROM ca3_incontri_'.$a.' WHERE IDCENTRO = '.$idcentro.' AND IDNUCLEO = '.$idnucleo_sx;
		   $dati3 = mysqli_query($conn,$sql3);
		   $row3 = mysqli_fetch_row($dati3);
		   $totinc = $totinc + $row3[0];
     	  }
	  $output .= '<br>&raquo; Incontri : '.$totinc;	  
	  $output .= '<br>&raquo; Interventi : '.$totint;	  
	  $output .= '<br>&raquo; Appunti di diario : '.$totapp;	  
	  $output .= '<br>&raquo; Servizi fruiti : '.$totserv;	  
	  $output .= '<br>&raquo; Ultimo aggiornamento : '.ctod($ultagg);	  
	  $output .= '<hr>';
     }
	$output .= '</td>';
	$output .= '<td width="4%" style="background-color: #DDDDDD;"></td>';
	$output .= '<td width="48%" valign="top">';
	$sql2 = 'SELECT * FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo_dx;
	$dati2 = mysqli_query($conn,$sql2);
	if (mysqli_num_rows($dati2) == 0) { $output .= 'Caritas : nessuna'; }
	while ($row_dx = mysqli_fetch_assoc($dati2))
	 {
	  $carico_caritas = 'S';
	  $idcentro = $row_dx['IDCENTRO']; $ultagg = $row_dx['ULTAGG'];	    	  
	  $output .= trova_diocesi_centro($row_dx['IDCENTRO']).' ';
	  $output .= ctod($row_dx['IN_CARICO']).' ';
	  if ($row_dx['IN_CARICO_FINE']) { $output .= ctod($row_dx['IN_CARICO_FINE']); }
	  // censimento attività
	  $totint = 0; $totapp = 0; $totserv = 0; $totinc = 0; 
	  for ($a=date('Y');$a>=2025;$a--) 
	      { 
	       $sql3 = 'SELECT count(*) FROM ca3_interventi_'.$a.' WHERE IDCENTRO = '.$idcentro.' AND IDNUCLEO = '.$idnucleo_dx;
		   $dati3 = mysqli_query($conn,$sql3);
		   $row3 = mysqli_fetch_row($dati3);
		   $totint = $totint + $row3[0];
	       $sql3 = 'SELECT count(*) FROM ca3_diario_'.$a.' WHERE IDCENTRO = '.$idcentro.' AND IDNUCLEO = '.$idnucleo_dx;
		   $dati3 = mysqli_query($conn,$sql3);
		   $row3 = mysqli_fetch_row($dati3);
		   $totapp = $totapp + $row3[0];
	       $sql3 = 'SELECT count(*) FROM ca3_servizi_gg_'.$a.' as a1 INNER JOIN ca3_servizi as a2 USING(IDSERVIZIO) WHERE a2.IDCENTRO = '.$idcentro.' AND a1.IDNUCLEO = '.$idnucleo_dx;
		   $dati3 = mysqli_query($conn,$sql3);
		   $row3 = mysqli_fetch_row($dati3);
		   $totserv = $totserv + $row3[0];
	       $sql3 = 'SELECT count(*) FROM ca3_incontri_'.$a.' WHERE IDCENTRO = '.$idcentro.' AND IDNUCLEO = '.$idnucleo_dx;
		   $dati3 = mysqli_query($conn,$sql3);
		   $row3 = mysqli_fetch_row($dati3);
		   $totinc = $totinc + $row3[0];
     	  }
	  $output .= '<br>&raquo; Incontri : '.$totinc;	  
	  $output .= '<br>&raquo; Interventi : '.$totint;	  
	  $output .= '<br>&raquo; Appunti di diario : '.$totapp;	  
	  $output .= '<br>&raquo; Servizi fruiti : '.$totserv;	  
	  $output .= '<br>&raquo; Ultimo aggiornamento : '.ctod($ultagg);	  
	  $output .= '<hr>';
	 }
	$output .= '<hr>';
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<input type="hidden" name="carico_caritas" value="'.$carico_caritas.'">';
	$output .= '</table>'; 
	$output .= '</form>'; 
   }	   
   
if ($azione == 'spostamento') 
   { 
	if (isset($_POST['sposta_carico_sd'])) { $idnucleo_old = $_POST['idnucleo_sx']; $idnucleo_new = $_POST['idnucleo_dx'];  }
	if (isset($_POST['sposta_carico_ds'])) { $idnucleo_old = $_POST['idnucleo_dx']; $idnucleo_new = $_POST['idnucleo_sx'];  }
	
	if ($_POST['carico_caritas'] == 'S')
	   {
		foreach ($atab_caritas1 as $tabella)
		 {
		  $isql = 'UPDATE '.$tabella.' SET IDNUCLEO = '.$idnucleo_new.' WHERE IDNUCLEO = '.$idnucleo_old;	
		  mysqli_query($conn,$isql);
		 }
		 
		// verifica doppia presa in carico
		$aidcentro = array();
		$sql = 'SELECT count(*), IDCENTRO FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo_new.' GROUP BY IDCENTRO';	
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati)) { if ($row[0] > 1) { $aidcentro[] = $row[1]; } } 
		
		foreach ($aidcentro as $idcentro)
		 { 
		  $in_carico = ''; $in_carico_fine = ''; $incipit = ''; $flag = 'N'; $numpra = ''; 
		  $el_probl = ''; $alt_probl = ''; $enteinv = ''; $enteinv_alt = ''; $dett_el_probl = '';	  
		  $sql = 'SELECT * FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo_new.' AND IDCENTRO = '.$idcentro;	 
		  $dati = mysqli_query($conn,$sql);
		  while ($row = mysqli_fetch_assoc($dati))
		   {
			if ($row['IN_CARICO'] < $in_carico OR !$in_carico) { $in_carico = $row['IN_CARICO']; }
			if ($row['IN_CARICO_FINE'] > $in_carico_fine OR !$in_carico_fine) { $in_carico_fine = $row['IN_CARICO_FINE']; }
			$incipit .= $row['INCIPIT'].' ';
			if ($row['FLAG'] == 'S') { $flag = 'S'; }
			if ($row['NUMPRA']) { $numpra = $row['NUMPRA']; }
			$el_probl .= $row['EL_PROBL'];
			$alt_probl .= $row['ALT_PROBL'].' ';
			$enteinv = $row['ENTEINV'];
			$enteinv_alt .= $row['ENTEINV_ALT'].' ';
			$dett_el_probl .= $row['DETT_EL_PROBL'].' ';
		   }	   
		  $isql = 'DELETE FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo_new.' AND IDCENTRO = '.$idcentro; 
		  mysqli_query($conn,$isql);
		  $isql = 'INSERT INTO ca2_anag_dett(IDNUCLEO, IDCENTRO, IN_CARICO, IN_CARICO_FINE, INCIPIT, FLAG, NUMPRA, EL_PROBL, ALT_PROBL, ENTEINV, ENTEINV_ALT, DETT_EL_PROBL) VALUES('.$idnucleo_new.', '.$idcentro.', "'.$in_carico.'", "'.$in_carico_fine.'", "'.$incipit.'", "'.$flag.'", "'.$numpra.'", "'.$el_probl.'", "'.$alt_probl.'", "'.$enteinv.'", "'.$enteinv_alt.'", "'.$dett_el_probl.'")';
		  mysqli_query($conn,$isql);
		 }
			
	   }	
	   
	header('Location:?azione=confronto&codfisc='.$_POST['codfisc']);
   }

if ($azione == 'sposta_familiare') 
   { 
    $id = filter_input (INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
    $idnucleo_new = filter_input (INPUT_GET, 'idnucleo_new', FILTER_SANITIZE_NUMBER_INT);
	$codfisc = filter_input (INPUT_GET, 'codfisc', FILTER_SANITIZE_STRING);

	$isql = 'UPDATE ca3_nucleo SET IDNUCLEO = '.$idnucleo_new.' WHERE ID = '.$id;
	mysqli_query($conn,$isql);
	
	header('Location:?azione=confronto&codfisc='.$codfisc);
   }

if ($azione == 'cancella_familiare') 
   { 
    $idnucleo_del = filter_input (INPUT_GET, 'idnucleo_del', FILTER_SANITIZE_NUMBER_INT);
    $idanag = filter_input (INPUT_GET, 'idanag', FILTER_SANITIZE_NUMBER_INT);
	$codfisc = filter_input (INPUT_GET, 'codfisc', FILTER_SANITIZE_STRING);
	
	$isql = 'DELETE FROM ca3_scheda_lavoro WHERE IDNUCLEO = '.$idnucleo_del.' AND IDANAG = '.$idanag;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_scheda_salute WHERE IDNUCLEO = '.$idnucleo_del.' AND IDANAG = '.$idanag;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_scheda_skill WHERE IDNUCLEO = '.$idnucleo_del.' AND IDANAG = '.$idanag;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_scheda_rete WHERE IDNUCLEO = '.$idnucleo_del.' AND IDANAG = '.$idanag;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_bilancio_familiare WHERE IDNUCLEO = '.$idnucleo_del.' AND IDANAG = '.$idanag;
	mysqli_query($conn,$isql);
	$isql = 'DELETE FROM ca3_nucleo WHERE IDNUCLEO = '.$idnucleo_del.' AND IDANAG = '.$idanag;
	mysqli_query($conn,$isql);
	
	// verificare la necessità di cancellare in ca3_anagrafe
	 
	
	
	
	
	
	header('Location:?azione=confronto&codfisc='.$codfisc);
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