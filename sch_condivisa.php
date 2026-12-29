<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

$intpagina = 'Nucleo familiare di ';
$output = '';

$azione = 'scheda';
if (isset($_GET['azione'])) { $azione = htmlspecialchars($_GET['azione']); }
if (isset($_POST['azione'])) { $azione = htmlspecialchars($_POST['azione']); }
$idnucleo = 0;
if (isset($_GET['idnucleo'])) { $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idnucleo'])) { $idnucleo = filter_input (INPUT_POST, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
$idcentro = $_SESSION['idcentroop'];
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }

$chiusa = 'N'; $ceincarico = 'N';
$sql = 'SELECT IN_CARICO_FINE FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro; 
$dati = mysqli_query($conn, $sql);
if (mysqli_num_rows($dati) > 0)
   {
	$ceincarico = 'S'; 
    $row = mysqli_fetch_row($dati);
    if ($row[0] AND $row[0] < date('Ymd')) { $chiusa = 'S'; }
   } 

if ($azione == 'scheda')
   { 
	// nucleo familiare
	$anucleo = array(); $straniero = 'S'; $max_datagg = '20000101'; $ult_centro = 0;
	$sql = 'SELECT t1.IDANAG, t1.TIPOFAM, t2.CCAT, t1.IDCENTRO, t1.DATAAGG FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM like "T" AND t1.IDNUCLEO = '.$idnucleo;
	$dati = mysqli_query($conn,$sql);    
	$row = mysqli_fetch_row($dati); 
	$intpagina .= ' <span style="color: red; font-weight: bold;">'.trova_familiare($row[0]).'</span> ['.strzero($idnucleo,6).'] - Dati condivisi';
	$anucleo[$row[0]] = $row[1]; if (substr($row[2],0,1) != 'Z') { $straniero = 'N'; }
	if ($row[4] > $max_datagg) { $max_datagg = $row[4]; $ult_centro = $row[3]; }	
	$nf = 0;
	$amaggiorenni = array(); $magg_eta = date('Y') - 18;
	$sql = 'SELECT IDANAG, TIPOFAM, IDCENTRO, DATAAGG FROM ca3_nucleo WHERE TIPOFAM not like "T" AND IDNUCLEO = '.$idnucleo.' ORDER BY TIPOFAM';
	$dati = mysqli_query($conn,$sql);    
	if (mysqli_num_rows($dati) > 0)
	   { 
        while ($row = mysqli_fetch_row($dati)) 
		 { 
	      $anucleo[$row[0]] = $row[1]; $nf++; 
		  if ($row[3] > $max_datagg) { $max_datagg = $row[3]; $ult_centro = $row[2]; }	
		 } 
	   }
	$output .= '<div class="card shadow mb-4">';
	$output .= '<div class="card-header py-3">';
	$output .= '<div class="card-body">';
	// prese in carico CDA CARITAS
	$ac_nucleo = array(); $ad_nucleo = array(); $primo_anno = date('Y') - 1;
    $sql = 'SELECT a1.IDCENTRO, a2.IDDIOCESI FROM ca2_anag_dett as a1 INNER JOIN ca2_centri as a2 USING(IDCENTRO) WHERE a1.IDNUCLEO = '.$idnucleo;
    $dati=mysqli_query($conn,$sql); 
	while ($row=mysqli_fetch_row($dati)) { $ac_nucleo[] = $row[0]; $ad_nucleo[] = $row[1]; }
	
	$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 10px;" cellpadding="6">';
	$output .= '<tr bgcolor="#dddddd"><td valign="top" colspan="4" style="font-size: 1.1em; font-weight: bold;">';
	$output .= 'Centri che supportano o hanno supportato la persona o il nucleo familiare';
	$output .= '</td></tr>'; 
	if (empty($ac_nucleo)) 
	   { $output .= '<tr><td style="border-top: solid 1px;">Nessuno</td></tr>'; }
	$ad_nucleo_u = array_unique($ad_nucleo); $n = 0;
	foreach ($ad_nucleo_u as $iddiocesi)
	 {
	  $output .= '<tr style="background-color: #ddd; border-top: solid;">';
	  $output .= '<td style="font-weight: bold;  width: 40%;">';
	  $output .= 'DIOCESI DI '.trova_diocesi($iddiocesi);
	  $output .= '</td>'; 
	  $output .= '<td style="font-weight: bold; width: 20%;">';
	  $output .= 'Supporti del CdA';
	  $output .= '</td>'; 
	  $output .= '<td style="font-weight: bold; text-align: center; width: 20%;">';
	  //$output .= 'Interventi dal '.$primo_anno;
	  $output .= '<a href="javascript:NuovaFinestra(\'popup_condivisi.php?azione=elenco_interventi&idnucleo='.$idnucleo.'\')" style="text-decoration: underline;">Interventi dal '.$primo_anno.'</a>';
	  $output .= '</td>'; 
	  $output .= '<td style="font-weight: bold; text-align: center; width: 20%;">';
	  //$output .= 'Erogazione servizi dal '.$primo_anno;
	  $output .= '<a href="javascript:NuovaFinestra(\'popup_condivisi.php?azione=elenco_servizi&idnucleo='.$idnucleo.'\')" style="text-decoration: underline;">Erogazione servizi dal '.$primo_anno.'</a>';
	  $output .= '</td>'; 
	  $output .= '</tr>'; 
	  $n++;
	  foreach ($ac_nucleo as $indice => $idcentro)
	   {
		if ($ad_nucleo[$indice] == $iddiocesi)   
		   {
			$sql5 = 'SELECT * FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
			$dati5 = mysqli_query($conn,$sql5);   
			$row5=mysqli_fetch_assoc($dati5);
			  $output .= '<tr style="border-top: solid 1px;"><td style="" valign="top">';
			  $output .= trova_centro($idcentro);
			  if ($idcentro == $_SESSION['idcentroop'])
			     {
					$output .= '<div style="">';
					$output .= '<a href="sch_nucleo.php?idnucleo='.$idnucleo.'" style="text-decoration: underline;">Scheda del nucleo familiare</a>';
					$output .= '</div>';
					//$ceincarico = 'S';
				 }
			  $output .= '</td>';
			  $output .= '<td style="" valign="top">';
			  $output .= 'Dal '.ctod($row5['IN_CARICO']);
			  if ($row5['IN_CARICO_FINE']) { $output .= ' al '.ctod($row5['IN_CARICO_FINE']); }
			  if ($row5['ULTAGG']) 
			     { $output .= '<div style="font-size: 0.8em; font-style: italic; color: red;">Ultimo aggiornamento : '.ctod($row5['ULTAGG']).'</div>'; }
			  $output .= '</td>';
	  		  $output .= '<td style="text-align: center;" valign="top">';
			  // calcolo interventi
			  $ninterventi = 0;
			  for ($anno=date('Y');$anno>=$primo_anno;$anno--)
			   {
				$sql5 = 'SELECT count(*) FROM ca3_interventi_'.$anno.' WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
			    $dati5 = mysqli_query($conn,$sql5);   
			    while ($row5=mysqli_fetch_row($dati5)) { $ninterventi = $ninterventi + $row5[0]; }	
			   }
			  if ($ninterventi > 0) { $output .= $ninterventi; }
			  $output .= '</td>';
	  		  $output .= '<td style="text-align: center;" valign="top">';

			  // calcolo erogazioni
			  $nservizi = 0; $ultserv = '20110101';
			  for ($anno=date('Y');$anno>=$primo_anno;$anno--)
			   {
				$sql5 = 'SELECT max(a1.DATA) FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_servizi as a2 USING(IDSERVIZIO) INNER JOIN ca3_nucleo as a3 USING(IDANAG) WHERE a3.IDNUCLEO = '.$idnucleo.' AND a2.IDCENTRO = '.$idcentro;  
			    $dati5 = mysqli_query($conn,$sql5);   
				while ($row5=mysqli_fetch_row($dati5)) 
				 { if ($row5[0]) { $nservizi++; if ($ultserv < $row5[0]) { $ultserv = $row5[0]; } } }
			   }
			  if ($nservizi > 0) 
			     {  
				  $output .= $nservizi; 
				  if ($ultserv) 
					 { 
					  $output .= '<div style="font-size: 0.8em; font-style: italic; color: red;">ult. '.ctod($ultserv).'</div>';
					 }
				 }
			  $output .= '</td>';
			  $output .= '</tr>'; 
		   }
	   }
	 }
	$output .= '</table>';  
	
	// nuove prese in carico da parte del centro
	if ($ceincarico == 'N' AND ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4))
		{
			$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 25px;" cellpadding="6">';
			$output .= '<tr bgcolor="#dddddd"><td valign="top" style="font-size: 1.1em; font-weight: bold;">';
			$output .= trova_diocesi_centro($_SESSION['idcentroop']);
			$output .= '</td></tr>'; 
			$output .= '<tr><td valign="top" style="">';
			$output .= '1. <a href="sch_nuova.php?azione=newcarico&idnucleo='.$idnucleo.'" style="text-decoration: underline;">Iniziare il supporto del nucleo familiare attuale</a>';
			$output .= '</td></tr>'; 
			$i = 2;
			if (!empty($amaggiorenni))
			   {
				$output .= '<tr><td valign="top" style="">';
				foreach ($amaggiorenni as $idanag)
				 {
				  // verifica se è già titolare
				  $sql = 'SELECT ID FROM ca3_nucleo WHERE IDANAG = '.$idanag.' AND TIPOFAM like "T"';
				  $dati = mysqli_query($conn,$sql);   
				  if (mysqli_num_rows($dati) == 0)
				     {
				      $output .= $i.'. <a href="sch_nuova.php?azione=newcarico&idanag='.$idanag.'" style="text-decoration: underline;">Creare un nuovo nucleo familiare con titolare '.trova_familiare($idanag).'</a><br>';
					  $i++;
					 }
				 }
				$output .= '</td></tr>'; 
			   }
			$output .= '</table>';  
			
		}



	$output .= '<div style="color: red; text-align: center; margin: 20px 0 15px 0;">I dati presenti in questa scheda sono visibili a tutti i Centri di Ascolto che hanno accesso a Matriosca.<br>E&rsquo; quindi necessario averne la massima cura e aggiornarli solo quando si ha la certezza della correttezza.</div>';
	$output .= '<div style="color: black; text-align: center; font-size: .9em;">Aggiornato da '.trova_diocesi_centro($ult_centro).' il '.ctod($max_datagg).'</div>';
	foreach ($anucleo as $idanag => $tipofam)
	   {
		$idanag_chr = strzero($idanag,6);
		$sql = 'SELECT t2.NOMINATIVO, t2.SESSO, t2.CODFISC, t2.CCAT, t2.DTNASC, t1.CASA, t1.DATAFINE, t2.EX_CTTD, t2.EX_DTSCAD, t2.EX_DTPRES, t1.NOTEFAM, t2.DOC_ID, t2.NDOC_ID FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.IDANAG = '.$idanag;
		$dati = mysqli_query($conn,$sql);    
		$row = mysqli_fetch_row($dati);
		$nominativo = $row[0]; $sesso = $row[1]; $codfisc = $row[2]; $ccat = $row[3]; $dtnasc = $row[4]; $casa = $row[5];  
		$datafine = $row[6]; $ex_cttd = $row[7]; $ex_dtscad = $row[8]; $ex_dtpres = $row[9]; $notefam = $row[10];
		$doc_id = $row[11]; $ndoc_id = $row[12];
		$lgnasc = ''; $annonasc = intval(substr($dtnasc,0,4));
		// familiari maggiorenni
		if ($tipofam != 'T' AND $annonasc < $magg_eta) { $amaggiorenni[] = $idanag; }
		// presente in altro nucleo?
		if ($codfisc)
		   {
			$aaltri_nuclei = array();
			$sql = 'SELECT t1.IDNUCLEO FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.IDNUCLEO <> '.$idnucleo.' AND t2.CODFISC like "'.$codfisc.'"'; 
			$dati = mysqli_query($conn,$sql);    
			if (mysqli_num_rows($dati) > 0)
			   { while ($row = mysqli_fetch_row($dati)) { $aaltri_nuclei[] = $row[0]; } }
		   }
		//
		
	    $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
		$output .= '<tr style="">';
		$output .= '<td style="width: 10%; background-color: #ddd;">Nominativo</td>';
		$output .= '<td style="width: 35%;">';
		$output .= $nominativo.' ['.$idanag_chr.']';
		if (!empty($aaltri_nuclei) AND $_SESSION['livop'] > 2) 
		   { 
	        $output .= '<span style="float: right;">';
	        foreach ($aaltri_nuclei as $val) 
			 { $output .= '<a href="?idnucleo='.$val.'" style="text-decoration: underline;">Presente in nucleo '.$val.'</a><br>'; } 
			$output .= '</span>';
		   }
		$output .= '</td>';
		$output .= '<td style="width: 10%; background-color: #ddd;">Genere</td>';
		$output .= '<td style="width: 15%;">'.$sesso.'</td>'; 
		$output .= '<td style="width: 15%; background-color: #ddd;">Codice Fiscale</td>'; 
		$output .= '<td style="width: 15%;">'.$codfisc.'</td>'; 
		$output .= '</tr>'; 
		$output .= '<tr style="">';
		$output .= '<td style="background-color: #ddd;">Nazionalit&agrave;</td>';
		$output .= '<td style="">';
		if ($ccat AND substr($ccat,0,1) != 'Z') { $output .= 'ITALIA'; $lgnasc = trova_ccat($ccat); }
		else { $output .= trova_stato($ccat); } 
		$output .= '</td>';
		$output .= '<td style="background-color: #ddd;">Data nascita</td>'; 
		$output .= '<td style="">'.ctod($dtnasc).'</td>'; 
		if (substr($ccat,0,1) != 'Z') 
		   { 
	        $output .= '<td style="background-color: #ddd;">Luogo nascita</td>'; 
			$output .= '<td style="">'.$lgnasc.'</td>'; 
		   }
	    else { $output .= '<td style="background-color: #ddd;" colspan="2"></td>'; }
		$output .= '</tr>'; 
		$output .= '<tr style="">';
		$output .= '<td style="background-color: #ddd;">Ruolo familiare</td>';
		if ($tipofam == 'T') { $output .= '<td style="">TITOLARE</td>'; }
		else { $output .= '<td style="">'.$atipofam[$tipofam].'</td>'; }
		$output .= '<td style="background-color: #ddd;">Vive in casa</td>'; 
		$output .= '<td style="">'.$asino[$casa].'</td>';
		if ($tipofam != 'T' AND $datafine)
		   {
			$output .= '<td style="background-color: #ddd; color: red;">Lascia il nucleo in data</td>';
			$output .= '<td style="color: red;">'.ctod($datafine).'</td>'; 
		   } else { $output .= '<td style="background-color: #ddd;" colspan="2"></td>'; }
		$output .= '</tr>'; 
		$output .= '</table>';
	   }	
	
	if ($ceincarico == 'N')
	   {
		// residenza - domicilio se non in carico
		$residenza = 'Sconosciuta'; $domicilio = 'Non presente'; $aggiornamento = '';
		$sql2 = 'SELECT * FROM ca3_scheda_contatti WHERE IDNUCLEO = '.$idnucleo.' ORDER BY DATAAGG DESC'; 
		$dati2=mysqli_query($conn,$sql2);    
		$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 25px;" cellpadding="6">';
		if (mysqli_num_rows($dati2) > 0)
		   {
			$row2=mysqli_fetch_assoc($dati2);
			$aggiornamento = 'Aggiornamento '.ctod($row2['DATAAGG']).' - '.trova_diocesi_centro($row2['IDCENTRO']);
			if ($row2['SFD'] AND $row2['SFD'] != 'N') 
			   { $output .= '<tr><td colspan="4" style="color: red; font-weight: bold; border-bottom: solid 1px black;">Grave esclusione abitativa</td></tr>'; }
			if ($row2['ISTATRES']) { $residenza = trova_comune($row2['ISTATRES'],'S').' - '.$row2['INDRES']; }
			if ($row2['ISTATDOM']) { $domicilio = trova_comune($row2['ISTATDOM'],'S').' - '.$row2['INDDOM']; }
			$output .= '<tr><td style="width: 10%; background-color: #ddd;">';
			$output .= 'Residenza';
			$output .= '</td>'; 
			$output .= '<td style="width: 35%;">'.$residenza.'</td>'; 
			$output .= '<td style="width: 10%; background-color: #ddd;">';
			$output .= 'Domicilio';
			$output .= '</td>'; 
			$output .= '<td style="width: 45%;">'.$domicilio.'</td>'; 
			$output .= '</tr>'; 
			$output .= '<tr><td style="background-color: #ddd; font-style: italic; font-size: .9em; color: red;" colspan="4">'.$aggiornamento.'</td></tr>';
		   }	
		$output .= '</table>'; 
	   }
	if ($ceincarico == 'S')
	   {
		//// RESIDENZA CONTATTI RIFERIMENTI
		// ricerca parrocchia di default
		$codice_p_op = '';
		$sql = 'SELECT CODICE_P FROM ca2_centri WHERE IDCENTRO = '.$idcentro;
		$dati = mysqli_query($conn, $sql);
		$row = mysqli_fetch_row($dati);
		$codice_p_op = $row[0];
		//
		$sfd = ''; $sfd_spec = ''; $tipores = ''; $indres = ''; $istatres = ''; $capres = ''; 
		$inddom = ''; $istatdom = ''; $capdom = ''; 
		$tel = ''; $email = ''; $codice_p = ''; $refente = ''; 
		$sql = 'SELECT t1.* FROM ca3_scheda_contatti as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$_SESSION['idcentroop'].' ORDER BY t1.IDSCHEDA_CONTATTI DESC';
		$dati = mysqli_query($conn,$sql); $nr = mysqli_num_rows($dati);
		if ($nr == 0) { $avviso = 'Dati non presenti'; }
		if ($nr > 0)
		   {
			$row = mysqli_fetch_assoc($dati);
			$idscheda = $row['IDSCHEDA_CONTATTI']; $dataagg = $row['DATAAGG']; $idcentro_agg = $row['IDCENTRO']; 
			$sfd = $row['SFD']; $sfd_spec = $row['SFD_SPEC']; $tipores = $row['TIPORES']; 
			$indres = $row['INDRES']; $istatres = $row['ISTATRES']; $capres = $row['CAPRES']; 
			$inddom = $row['INDDOM']; $istatdom = $row['ISTATDOM']; $capdom = $row['CAPDOM']; 
			$tel = $row['TEL']; $email = $row['EMAIL']; $codice_p = $row['CODICE_P']; $refente = $row['REFENTE']; 
			$avviso = 'Aggiornato da '.trova_diocesi_centro($idcentro_agg).' il '.ctod($dataagg);
		   }
		//		
		$output .= '<form method="post" action="?azione=salva_10">';
		$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
		$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 25px;" cellpadding="6">';
		$output .= '<tr bgcolor="#dddddd"><td valign="top" colspan="4" style="font-size: 1.1em; font-weight: bold;">';
		$output .= 'Residenza, contatti, riferimenti';
		$output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic; font-weight: normal;">'.$avviso.'</span>';
		$output .= '</td></tr>'; 
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="width: 20%; background-color: #ddd;">Grave esclusione abitativa</td>';
			$output .= '<td style="width: 10%;">';
			foreach ($asino as $key => $val)
			 {
				$str = ''; if ($sfd == $key) { $str = 'checked'; }
				$output .= '<input type="radio" name="sfd" value="'.$key.'" '.$str.'> '.$val;
				$output .= '&nbsp;&nbsp;&nbsp;';
			 }
			$output .= '</td>';
			$output .= '<td style="width: 10%; background-color: #ddd;">Specifica</td>';
			$output .= '<td style="width: 60%;">';
			$output .= '<select name="sfd_spec" style="">';
			$output .= '<option></option>';
			foreach ($asfd as $key => $val)
			 {
			  $output .= '<option disabled style="font-weight: bold; background-color: #FFDEAD;">'.$val.'</option>';
			  foreach ($asfd_spec[$key] as $key2 => $val2)
			   {
				$sfd_dato = $key.$key2;
				$str2  = ''; if ($sfd_spec == $sfd_dato) { $str2 = 'selected'; }
				$output .= '<option value="'.$sfd_dato.'" '.$str2.'>'.$val2.'</option>';
			   }
			 }
			$output .= '</select>';
			$output .= '</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid 1px;">';
			$output .= '<td style="background-color: #ddd; width: 20%;">Residenza anagrafica</td>';
			$output .= '<td colspan="5">';
			foreach ($atipores as $key => $val)
			 {
				$str = ''; if ($tipores == $key) { $str = 'checked'; }
				$output .= '<input type="radio" name="tipores" value="'.$key.'" '.$str.'> '.$val;
				$output .= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
			 }
			$output .= '</td>';
			$output .= '</tr>';
		$output .= '</table>';
		$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';		
			$output .= '<tr style="">';
			$output .= '<td style="background-color: #ddd; font-weight: bold;" colspan="6">RESIDENZA</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid 1px">';
			$output .= '<td style="background-color: #ddd; width: 10%;">Comune</td>';
			$output .= '<td style="width: 25%;">';
			$output .= '<input type="text" name="comuneres" id="comuneres" value="'.trova_comune($istatres,"S").'" style="width: 100%;">';
			$output .= '</td>';
			$output .= '<td style="background-color: #ddd; width: 10%;">Indirizzo</td>';
			$output .= '<td style=" width: 38%;"><input type="text" name="indres" value="'.$indres.'" style="width: 100%;"></td>';
			$output .= '<td style="background-color: #ddd; width: 10%;">CAP urbano</td>';
			$output .= '<td style=" width: 7%;"><input type="text" name="capres" value="'.$capres.'" style="width: 100%;"></td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid">';
			$output .= '<td style="background-color: #ddd; font-weight: bold;" colspan="6">DOMICILIO (se diverso dalla residenza)</td>';
			$output .= '</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid 1px">';
			$output .= '<td style="background-color: #ddd; width: 10%;">Comune</td>';
			$output .= '<td style="width: 25%;">';
			$output .= '<input type="text" name="comunedom" id="comunedom" value="'.trova_comune($istatdom,"S").'" style="width: 100%;">';
			$output .= '</td>';
			$output .= '<td style="background-color: #ddd; width: 10%;">Indirizzo</td>';
			$output .= '<td style=" width: 38%;"><input type="text" name="inddom" value="'.$inddom.'" style="width: 100%;"></td>';
			$output .= '<td style="background-color: #ddd; width: 10%;">CAP urbano</td>';
			$output .= '<td style=" width: 7%;"><input type="text" name="capdom" value="'.$capdom.'" style="width: 100%;"></td>';
			$output .= '</tr>';
		$output .= '</table>';
		$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';		
			$output .= '<tr style="">';
			$output .= '<td style="background-color: #ddd; width: 15%;">Recapiti telefonici</td>';
			$output .= '<td style=" width: 30%;"><input type="text" name="tel" value="'.$tel.'" style="width: 100%;"></td>';
			$output .= '<td style="background-color: #ddd; width: 15%;">Indirizzo e-mail</td>';
			$output .= '<td style=" width: 40%;"><input type="email" name="email" value="'.$email.'" style="width: 100%;"></td>';
			$output .= '</tr>';
			$output .= '<tr style="">';
			$output .= '<td style="background-color: #ddd; width: 15%; vertical-align: top;">Parrocchia provenienza</td>';
			$output .= '<td style=" width: 25%; vertical-align: top;">';
			$output .= '<select name="codice_p" style="width: 100%;">';
			$output .= '<option></option>';
			$sql3 = 'SELECT * FROM ca2_anag_rete WHERE IDDIOCESI = '.$_SESSION['iddiocesiop'].' AND TIPO like "P" ORDER BY NOME';
			$dati3=mysqli_query($conn,$sql3);
			while ($row3=mysqli_fetch_assoc($dati3))
			 {
			  $str = ''; if ($row3['CODICE'] == $codice_p OR $row3['CODICE'] == $codice_p_op) { $str = 'selected'; }
			  $output .= '<option value="'.$row3['CODICE'].'" '.$str.'>'.$row3['NOME'].'</option>';
			 }
			$output .= '</select>';
			$output .= '</td>';
			$output .= '<td style="background-color: #ddd; width: 15%; vertical-align: top;">Altri riferimenti</td>';
			$output .= '<td style=" width: 45%;"><textarea name="refente" style="width: 100%; height: 60px;">'.$refente.'</textarea></td>';
			$output .= '</tr>';
		$output .= '</table>';
		if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N') 
		   {
			$output .= '<div style="margin-top: 5px;">';
			$output .= '<input type="submit" name="conferma_10" value="Conferma e salva i nuovi dati" />';
			if ($dataagg == date('Ymd')) 
			   { 
				$output .= '<input type="submit" name="annulla_10" value="Annulla e ripristina i dati precedenti" style="margin-left: 5px;" />';
				$output .= '<input type="hidden" name="idscheda_contatti" value="'.$idscheda.'">';
			   }
			if ($nr > 1)
			   {
				$output .= '<div style="float: right;">';
				$output .= '<a href="sch_ascolto_storico.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&item=10">Visualizza dati storici</a>';
				$output .= '</div>'; 
			   }
			$output .= '</div>'; 
		   }

		$output .= '</form>';
	   }
	   
	//
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
   }

if ($azione == 'salva_10')
   { 
	if (isset($_POST['annulla_10']))
	   {
		$idscheda = $_POST['idscheda_contatti']; 
		$isql = 'DELETE FROM ca3_scheda_contatti WHERE IDSCHEDA_CONTATTI = '.$idscheda; 
		mysqli_query($conn,$isql);
		
		agglog($azione,'contatti_del','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }
	   
	if (isset($_POST['conferma_10']))
	   {
		$sfd = $_POST['sfd']; $sfd_spec = '';
		if ($sfd == 'S') { $sfd_spec = $_POST['sfd_spec']; }
		$tipores = $_POST['tipores']; 
		$indres = $_POST['indres']; $capres = $_POST['capres']; 
		$inddom = $_POST['inddom']; $capdom = $_POST['capdom']; 
		$tel = $_POST['tel']; $email = $_POST['email']; $refente = $_POST['refente']; 
		$codice_p = 0; if (!empty($_POST['codice_p'])) { $codice_p = $_POST['codice_p']; }
		$istatres = '';
		if (!empty($_POST['comuneres']))
		   {
			$sql = 'SELECT ISTAT FROM '.$db_main.'.geo_istat_2025 WHERE TPGEO like "C" AND COMUNE like "'.$_POST['comuneres'].'"';
			$dati = mysqli_query($conn,$sql);
			$row = mysqli_fetch_row($dati);
			$istatres = $row[0];
		   }
		$istatdom = '';
		if (!empty($_POST['comunedom']))
		   {
			$sql = 'SELECT ISTAT FROM '.$db_main.'.geo_istat_2025 WHERE TPGEO like "C" AND COMUNE like "'.$_POST['comunedom'].'"'; 
			$dati = mysqli_query($conn,$sql);
			$row = mysqli_fetch_row($dati);
			$istatdom = $row[0];
		   }
		
		$isql = 'INSERT INTO ca3_scheda_contatti(IDNUCLEO, IDCENTRO, CODICE_P, TIPORES, INDRES, ISTATRES, CAPRES, INDDOM, ISTATDOM, CAPDOM, TEL, EMAIL, REFENTE, SFD, SFD_SPEC, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$_SESSION['idcentroop'].', '.$codice_p.', "'.$tipores.'", "'.$indres.'", "'.$istatres.'", "'.$capres.'", "'.$inddom.'", "'.$istatdom.'", "'.$capdom.'", "'.$tel.'", "'.$email.'", "'.$refente.'", "'.$sfd.'", "'.$sfd_spec.'", '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		mysqli_query($conn,$isql);
		
		agglog($azione,'contatti','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }

	header('Location:?idnucleo='.$idnucleo);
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
<link rel="stylesheet" type="text/css" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.7.3/themes/base/jquery-ui.css" />
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.18/jquery-ui.min.js"></script>

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.css" rel="stylesheet">
 

<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<script type="text/javascript">
$().ready(function() {
	$("#comuneres").autocomplete("data/ricerca_comune.php", {
		width: 260,
		selectFirst: true,
		minChars: 2,
		matchContains: false
	});
});
</script>
<script type="text/javascript">
$().ready(function() {
	$("#comunedom").autocomplete("data/ricerca_comune.php", {
		width: 260,
		selectFirst: true,
		minChars: 2,
		matchContains: false
	});
});
</script>
<SCRIPT Language="JavaScript">
function NuovaFinestra(fin_url)
{
desktop=window.open(fin_url, "nuova", "toolbar=no, location=no, status=no, menubar=no, scrollbars=yes, width=1200, height=600, resizable=no");
}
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
    
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>