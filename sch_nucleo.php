<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

$intpagina = 'Nucleo familiare di ';


$output = '';

$ashow_n = array(); $nshow_n = 2;
if (isset($_GET['nshow_n'])) { $nshow_n = filter_input (INPUT_GET, 'nshow_n', FILTER_SANITIZE_NUMBER_INT); }
for ($i=1;$i<=3;$i++) { if ($nshow_n == $i) { $ashow_n[$i] = 'show'; } else { $ashow_n[$i] = 'hide'; } }

$azione = 'scheda';
if (isset($_GET['azione'])) { $azione = htmlspecialchars($_GET['azione']); }
if (isset($_POST['azione'])) { $azione = htmlspecialchars($_POST['azione']); }
$idnucleo = 0;
if (isset($_GET['idnucleo'])) { $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idnucleo'])) { $idnucleo = filter_input (INPUT_POST, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
$idcentro = $_SESSION['idcentroop'];
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }

$vis_allegati .= '<div style="float: left;"><a href="pdf_informativa.php?idnucleo='.$idnucleo.'" target="_blank"><img src="images/privacy.jpg" title="Stampa informativa privacy" style="width: 65px;"></a></div>';
$vis_allegati .= '<div style="float: left; margin-left: 20px; font-size: 10px;">';
$vis_allegati .= '<a href="?azione=badge&idnucleo='.$idnucleo.'" target="_blank"><img src="images/badge.png" title="Stampa badge ad uso interno" style="border: solid thin; width: 60px;"></a>';
$vis_allegati .= '<div style="margin-top: 5px;"><a href="?azione=barcode&idnucleo='.$idnucleo.'" target="_blank">Scarica barcode</a></div>';
$vis_allegati .= '<div style=""><a href="?azione=badge_rid&idnucleo='.$idnucleo.'" target="_blank">Badge ridotto</a></div>';
$vis_allegati .= '</div>';
$vis_allegati .= '<div style="float: left; margin-left: 20px; font-size: 10px; line-height: 1.5em;">';
		$vis_allegati .= '<a href="pdf_all5.php?idnucleo='.$idnucleo.'" target="_blank" style="">FEAD Allegato 5</a><br>';
		$vis_allegati .= '<a href="pdf_all5bis.php?idnucleo='.$idnucleo.'" target="_blank" style="">FEAD Allegato 5bis</a><br>';
		$vis_allegati .= '<a href="pdf_all15.php?idnucleo='.$idnucleo.'" target="_blank" style="">FEAD Allegato 15</a>';
$vis_allegati .= '</div>';

$chiusa = 'N';
$sql = 'SELECT IN_CARICO_FINE, NUMPRA, IN_CARICO FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro; 
$dati = mysqli_query($conn, $sql);
$row = mysqli_fetch_row($dati);
$numpra = ''; if ($row[1]) { $numpra = $row[1]; }
if ($row[0] AND $row[0] < date('Ymd')) { $chiusa = 'S'; $data_chiusura = $row[0]; }
$in_carico = $row[2];

if ($azione == 'scheda')
   { 
    // appuntamenti di ascolto
    $sql = 'SELECT max(t1.DATA) FROM ca3_ascolti as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro;
	$dati = mysqli_query($conn,$sql); 
	$row = mysqli_fetch_row($dati);
	if ($row[0]) { $avviso = 'Ultimo ascolto : '.ctod($row[0]); } else { $avviso = 'Date ascolto non presenti'; }
	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<a href="#collapse01" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse01">';
	$output .= '<h5 class="m-0 font-weight-bold text-primary">Cronologia degli ascolti</h5>';
	$output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
	$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Il calendario delle occasioni nelle quali abbiamo effettuato un colloquio/ascolto con la persona o una/o dei membri del nucleo familiare</div>';
	$output .= '</a>';
	$output .= '<div class="collapse '.$ashow_n[1].'" id="collapse01">';
	$output .= '<div class="card-body">';
		$output .= '<form method="post" action="?azione=salva_ascolto">';
		$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	    $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
		$output .= '<tr style="background-color: #ddd;">';
		$output .= '<td style="width: 10%;">Data</td>';
		$output .= '<td style="width: 32%;">Tipo di ascolto</td>';
		$output .= '<td style="width: 15%;">Operatori</td>';
		$output .= '<td style="width: 38%;">Luogo dell&rsquo;ascolto e note</td>';
		$output .= '<td style="width: 5%;"></td>';
		$output .= '</tr>';
		if ($chiusa != 'S' AND ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4))
		   {
			// record da inserire
			$output .= '<tr>';
			$output .= '<td style="vertical-align: top;">';
			$output .= '<input type="date" name="data_ascolto" style="width: 100%;" max="'.date('Y-m-d').'" required>';
			$output .= '</td>';
			$output .= '<td style="vertical-align: top;">';
			$output .= '<select name="sigla" style="width: 100%;" required>';
			$output .= '<option></option>';
			foreach ($asigla_ascolto as $key => $val)
			 {
			  $output .= '<option value="'.$key.'">'.$val.'</option>';
			 }
			$output .= '</select>';
			$output .= '</td>';
			$output .= '<td style="vertical-align: top;">';
			$output .= '<select name="idasc1" style="width: 90%;" required>';
			$output .= '<option></option>';
			$sql3 = 'SELECT IDOP, NOME FROM '.$db_main.'.accessi WHERE IDCENTRO = '.$_SESSION['idcentroop'].' AND ASCOLTA like "S" ORDER BY NOME';
			$dati3 = mysqli_query($conn,$sql3);
			while ($row3 = mysqli_fetch_row($dati3))
			 {
			  $output .= '<option value="'.$row3[0].'">'.$row3[1].'</option>';
			 }
			$sql3 = 'SELECT t1.IDOP, t1.NOME FROM '.$db_main.'.accessi as t1 INNER JOIN '.$db_main.'.alt_accessi_rospo as t2 USING(IDOP) WHERE t2.IDCENTRO = '.$_SESSION['idcentroop'].' AND t1.ASCOLTA like "S" ORDER BY t1.NOME';
			$dati3 = mysqli_query($conn,$sql3);
			while ($row3 = mysqli_fetch_row($dati3))
			 {
			  $output .= '<option value="'.$row3[0].'">'.$row3[1].'</option>';
			 }
			$output .= '</select>';
			$output .= '<br>';
			$output .= '<select name="idasc2" style="width: 90%;">';
			$output .= '<option></option>';
			$sql3 = 'SELECT IDOP, NOME FROM '.$db_main.'.accessi WHERE IDCENTRO = '.$_SESSION['idcentroop'].' AND ASCOLTA like "S" ORDER BY NOME';
			$dati3 = mysqli_query($conn,$sql3);
			while ($row3 = mysqli_fetch_row($dati3))
			 {
			  $output .= '<option value="'.$row3[0].'">'.$row3[1].'</option>';
			 }
			$sql3 = 'SELECT t1.IDOP, t1.NOME FROM '.$db_main.'.accessi as t1 INNER JOIN '.$db_main.'.alt_accessi_rospo as t2 USING(IDOP) WHERE t2.IDCENTRO = '.$_SESSION['idcentroop'].' AND t1.ASCOLTA like "S" ORDER BY t1.NOME';
			$dati3 = mysqli_query($conn,$sql3);
			while ($row3 = mysqli_fetch_row($dati3))
			 {
			  $output .= '<option value="'.$row3[0].'">'.$row3[1].'</option>';
			 }
			$output .= '</select>';
			$output .= '</td>';
			$output .= '<td style="vertical-align: top;">';
			$output .= '<select name="luogo" style="">';
			foreach ($aluogo as $key => $val)
				 {
				  $output .= '<option value="'.$key.'">'.$val.'</option>';
				 }
			$output .= '</select>';
			$output .= '<input type="text" style="width: 100%;" name="note">';
			$output .= '</td>';
			$output .= '<td style="text-align: center; vertical-align: bottom;"><input type="submit" name="conferma_ascolto" value="Conferma" /></td>';
			$output .= '</tr>';
		   }
		// record presenti
		$sql = 'SELECT DATA, SIGLA, IDASC1, IDASC2, LUOGO, NOTE, IDASCOLTO FROM ca3_ascolti WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATA DESC';
		$dati = mysqli_query($conn,$sql);    
		if (mysqli_num_rows($dati) > 0)
		   {
			while ($row = mysqli_fetch_row($dati))
			 {
				$output .= '<tr style="border-top: solid 1px;">';
				$output .= '<td style="vertical-align: top;">'.ctod($row[0]).'</td>';
				$output .= '<td style="vertical-align: top;">'.$asigla_ascolto[$row[1]].'</td>';
				$output .= '<td style="vertical-align: top;">';
				$output .= trova_nickoperatore($row[2]);
				$output .= '<br>';
				$output .= trova_nickoperatore($row[3]);
				$output .= '</td>';
				$output .= '<td style="vertical-align: top;">';
				$output .= $aluogo[$row[4]];
				$output .= '<br>';
				$output .= $row[5];
				$output .= '</td>';
				$output .= '<td style="text-align: center; vertical-align: top;">';
				if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N')
				   {
					$output.='<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella_ascolto&idascolto='.$row[6].'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
				   } 
				$output .= '</td>';
				$output .= '</tr>';
			 }
		   }
		$output .= '</table>';
		$output .= '</form>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
	 
	// titolare nucleo familiare
	$anucleo = array(); $straniero = 'S'; $max_datagg = '20000101'; $ult_centro = 0;
	$minorenne = date('Y') - 18; 
	$minorenne = $minorenne.date('md');
	$sql = 'SELECT t1.IDANAG, t1.TIPOFAM, t2.CCAT, t1.IDCENTRO, t1.DATAAGG FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM like "T" AND t1.IDNUCLEO = '.$idnucleo;
	$dati = mysqli_query($conn,$sql);    
	$row = mysqli_fetch_row($dati); 
	$max_datagg = $row[4]; $ult_centro = $row[3];
	// intestazione
	$residenza = ''; $domicilio = ''; $telefono = '';
	$sql2 = 'SELECT * FROM ca3_scheda_contatti WHERE IDNUCLEO = '.$idnucleo.' ORDER BY DATAAGG DESC'; 
	$dati2=mysqli_query($conn,$sql2);    
	if (mysqli_num_rows($dati2) > 0)
	   {
		$row2=mysqli_fetch_assoc($dati2);
		if ($row2['ISTATRES']) { $residenza = trova_comune($row2['ISTATRES'],'S').' - '.$row2['INDRES']; }
		if ($row2['ISTATDOM']) { $domicilio = trova_comune($row2['ISTATDOM'],'S').' - '.$row2['INDDOM']; }
		if ($row2['TEL']) { $telefono = $row2['TEL']; }
	   }
	$intpagina .= '<span style="color: red; font-weight: bold;">'.trova_familiare($row[0]).'</span> - Dati di base';
	if ($_SESSION['livop'] < 3)
	   { $intpagina .= '<div style="font-size: .6em;">Supporto del centro '.trova_centro($idcentro).' dal '.ctod($in_carico).'</div>'; }
	$intpagina .= '<div style="font-size: .6em;">ID Matriosca ['.strzero($idnucleo,6).'] ';
	if ($numpra) { $intpagina .= '- Pratica Centro di Ascolto : '.$numpra; }
	if ($domicilio) 
	   { $intpagina .= '<br>Domicilio : '.$domicilio; }
    else
	   { if ($residenza) { $intpagina .= '<br>Residenza : '.$residenza; } }
	if ($telefono) { $intpagina .= ' - Tel. : '.$telefono; }
	$intpagina .= ' [<a href="sch_condivisa.php?idnucleo='.$idnucleo.'">Dati condivisi</a>]';
	$intpagina .= ' [<a href="pdf_scheda_base26.php?idnucleo='.$idnucleo.'" target="_new">Stampa scheda</a>]';
	$intpagina .= '</div>';
	if ($chiusa == 'S') 
	   { 
        $intpagina .= '<div style="font-size: .8em; background-color: yellow;">Il supporto del Centro risulta chiuso in data <span style="color: red;">'.ctod($data_chiusura).'</span></div>';
	   }
	// fine intestazione
	$anucleo[$row[0]] = $row[1]; if (substr($row[2],0,1) != 'Z') { $straniero = 'N'; }
	$nf = 0; $nf_magg = 0; 
	$sql = 'SELECT t1.IDANAG, t1.TIPOFAM, t2.DTNASC, t1.DATAFINE, t1.IDCENTRO, t1.DATAAGG FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM not like "T" AND t1.IDNUCLEO = '.$idnucleo.' ORDER BY t1.DATAFINE, t1.TIPOFAM';
	$dati = mysqli_query($conn,$sql);    
	if (mysqli_num_rows($dati) > 0)
	   { 
        while ($row = mysqli_fetch_row($dati)) 
	     { 
	      $anucleo[$row[0]] = $row[1]; $nf++; 
		  if (intval(substr($row[2],0,4)) < $minorenne AND !$row[3]) { $nf_magg++; }
		  if ($row[5] >= $max_datagg) { $max_datagg = $row[5]; $ult_centro = $row[4]; }
		 } 
	   }
	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<a href="#collapse02" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse02">';
	$output .= '<h5 class="m-0 font-weight-bold text-primary">Capofamiglia e componenti nucleo</h5>';
	$output .= '<div style="font-size: .9em; color: black; font-style: italic;">I dati anagrafici della persona o del nucleo familiare, lo stato di cittadinanza per gli stranieri, i documenti identificativi</div>';
	$output .= '</a>';
	$output .= '<div class="collapse '.$ashow_n[2].'" id="collapse02">';
	$output .= '<div class="card-body">';
	if (!empty($_SESSION['flash_nucleo_err']))
	   {
		$output .= '<div style="margin: 0 0 15px 0; padding: 12px 15px; border: 2px solid #c82333; background-color: #f8d7da; color: #721c24; font-size: .95em;">'.$_SESSION['flash_nucleo_err'].'</div>';
		unset($_SESSION['flash_nucleo_err']);
	   }
	$output .= '<div style="color: red; text-align: center; margin: 0 0 15px 0; font-size: .9em;">I dati anagrafici presenti in questa scheda sono visibili a tutti i Centri di Ascolto che hanno accesso a Matriosca.<br>E&rsquo; quindi necessario averne la massima cura e aggiornarli solo quando si ha la certezza della correttezza, magari testimoniata da documenti ufficiali.<br>E&rsquo; raccomandata soprattutto la presenza del CODICE FISCALE, unico dato identificativo certo.</div>'; 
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
		$lgnasc = '';
		$col_obs = ''; if ($datafine) { $col_obs = 'blue'; }
		// verifica codice Fiscale
		$avviso_cf = ''; $avviso_cf_txt = '';
		$cf_ctr = new CodiceFiscale();
		$cf_ctr ->SetCF($codfisc); 
		if (!$cf_ctr->GetCodiceValido())
		   {
			$avviso_cf = 'background-color: red; color: white;';
			if (trim((string)$codfisc) !== '') { $avviso_cf_txt = '<div style="color: #c82333; font-size: .78em; font-weight: bold; margin-top: 2px;">'.htmlspecialchars((string)$cf_ctr->GetErrore()).'</div>'; }
		   }
		// verifica capofamiglia minorenne
		$avviso_min = ''; 
		if (!$dtnasc OR $tipofam == 'T' AND intval(substr($dtnasc,0,4)) >= $minorenne) { $avviso_min = 'background-color: red; color: white;'; }
		// verifica dati essenziali
		$avviso_sesso = ''; $avviso_naz = '';  
		if (!$sesso) { $avviso_sesso = 'background-color: red; color: white;'; }
		if (!$ccat) { $avviso_naz = 'background-color: red; color: white;'; }
		//
		$output .= '<form method="post" action="?azione=salva_nucleo" enctype="multipart/form-data">';
		$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	    $output .= '<table style="width: 100%; border: solid '.$col_obs.'; font-size: .9em; margin-top: 5px;" cellpadding="6">';
		$output .= '<tr style="">';
		$output .= '<td style="width: 10%; background-color: #ddd;">Nominativo</td>';
		$output .= '<td style="width: 35%;"><input type="text" name="nominativo_'.$idanag_chr.'" value="'.$nominativo.'" style="width: 100%;" required></td>';
		$output .= '<td style="width: 10%; background-color: #ddd;">Genere</td>';
		$output .= '<td style="width: 15%; '.$avviso_sesso.'">';
		$str_m = ''; $str_f = ''; 
		if ($sesso == 'M') { $str_m = 'checked'; }
		if ($sesso == 'F') { $str_f = 'checked'; }
		$output .= '<input type="radio" name="sesso_'.$idanag_chr.'" value="F" '.$str_f.' required>&nbsp;&nbsp;F';
		$output .= '&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" name="sesso_'.$idanag_chr.'" value="M" '.$str_m.'>&nbsp;&nbsp;M';
		$output .= '</td>'; 
		$output .= '<td style="width: 15%; background-color: #ddd;">Codice Fiscale</td>'; 
		$output .= '<td style="width: 15%;"><input type="text" name="codfisc_'.$idanag_chr.'" class="js-cf-check" value="'.$codfisc.'" style="width: 100%; text-transform: uppercase; '.$avviso_cf.'" maxlength="16">'.$avviso_cf_txt.'</td>'; 
		$output .= '</tr>'; 
		$output .= '<tr style="">';
		$output .= '<td style="background-color: #ddd;">Nata/o in</td>';
		$output .= '<td style="">';
		if ($ccat AND substr($ccat,0,1) != 'Z') 
		   { 
	        $output .= 'ITALIA'; 
			$lgnasc = trova_ccat($ccat); 
			$output .= '<input type="hidden" name="ccat_'.$idanag_chr.'" value="'.$ccat.'">';
		   }
		else
		   {
			$output .= '<select name="ccat_'.$idanag_chr.'" style="'.$avviso_naz.'">';
			$output .= '<option></option>';
			$output .= '<option value="A000">ITALIA</option>';
			$interr3 = 'SELECT CCAT, NOME FROM ca2_estero ORDER BY NOME';
			$result3 = mysqli_query($conn,$interr3);    
			while ($row3=mysqli_fetch_assoc($result3))
			 {
			  $str = '';
			  if ($ccat == $row3['CCAT']) { $str = 'selected'; }
			  $output .= '<option value="'.$row3['CCAT'].'" '.$str.'>'.$row3['NOME'].'</option>';
			 }
			$output .= '</select>';
		   } 
		$output .= '</td>';
		$output .= '<td style="background-color: #ddd;">Data nascita</td>'; 
		$output .= '<td style=""><input type="date" name="dtnasc_'.$idanag_chr.'" value="'.gma_new($dtnasc).'" style="width: 100%; '.$avviso_min.'" max="'.date('Y-m-d').'" required></td>'; 
		if (substr($ccat,0,1) != 'Z') 
		   { 
	        $output .= '<td style="background-color: #ddd;">Luogo nascita</td>'; 
			$output .= '<td style="">'.$lgnasc.'</td>'; 
		   }
	    else { $output .= '<td style="background-color: #ddd;" colspan="2"></td>'; }
		
		$output .= '</tr>'; 
		$output .= '<tr style="">';
		$output .= '<td style="background-color: #ddd;">Ruolo familiare</td>';
		$output .= '<td style="">';
		if ($nf > 0)
		   {
			if ($tipofam != 'T')
			   {
				$output .= '<select name="tipofam_'.$idanag_chr.'" style="" required>';
				foreach ($atipofam as $key => $val)
				 {
				  $str = ''; if ($key == $tipofam) { $str = 'selected'; }
				  $output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>';
				 }
				$output .= '</select>';
			   } 
			else 
			   { 
		        $output .= '<b>Capofamiglia - Titolare scheda</b>'; 
				if ($_SESSION['livop'] == 3 AND $chiusa != 'S' AND $nf_magg > 0)
	               {
					$output .= '<span style="float: right; border: solid 1px; background-color: #ddd; padding: 0 5px 0 5px;">'; 
					$output .= '<a href="?azione=cambio_titolare&idnucleo='.$idnucleo.'" style="text-decoration: underline;">Cambio titolare scheda</a>'; 
				    $output .= '</span>'; 
				   }
				$output .= '<input type="hidden" name="tipofam_'.$idanag_chr.'" value="T">';
			   }
		   } else { $output .= '<b>Persona sola</b>'; $output .= '<input type="hidden" name="tipofam_'.$idanag_chr.'" value="T">'; }
		$output .= '</td>';
		$output .= '<td style="background-color: #ddd;">Vive in casa</td>'; 
		$output .= '<td style="">';
		foreach ($asino as $key => $val)
		 {
		  $str = ''; if ($key == $casa) { $str = 'checked'; }
		  $output .= '<input type="radio" name="casa_'.$idanag_chr.'" value="'.$key.'" '.$str.'> '.$val.'&nbsp;&nbsp;&nbsp;&nbsp;';
		 }
		$output .= '</td>';
		if ($tipofam != 'T')
		   {
			$output .= '<td style="background-color: #ddd;">Lascia il nucleo in data</td>';
			$output .= '<td style="background-color: '.$col_obs.';"><input type="date" name="datafine_'.$idanag_chr.'" value="'.gma_new($datafine).'" max="'.date('Y-m-d').'" style="width: 100%;"></td>'; 
		   } else { $output .= '<td style="background-color: #ddd;" colspan="2"></td>'; }
		$output .= '</tr>'; 
		// se titolare straniero
		if ($straniero == 'S')
		   {
			$output .= '<tr style="">';
			$output .= '<td style="background-color: #ddd;">Cittadinanza</td>';
			$output .= '<td style="">';
			  $output .= '<select name="ex_cttd_'.$idanag_chr.'" style="width: 100%;">';
			  $output .= '<option></option>';
			  foreach ($aex_cttd as $key => $val)
				 {
				  $str = ''; if ($key == $ex_cttd) { $str = 'selected'; } if ($key == 'H') { $str = 'disabled'; }
				  $output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>';
				 }
			  $output .= '</select>';
			$output .= '</td>';
			$output .= '<td style="background-color: #ddd;">Data scadenza</td>'; 
			$output .= '<td style=""><input type="date" name="ex_dtscad_'.$idanag_chr.'" value="'.gma_new($ex_dtscad).'" style="width: 100%;"></td>'; 
			$output .= '<td style="background-color: #ddd;">In Italia dal</td>';
			$output .= '<td style=""><input type="date" name="ex_dtpres_'.$idanag_chr.'" value="'.gma_new($ex_dtpres).'" max="'.date('Y-m-d').'" style="width: 100%;"></td>';
			$output .= '</tr>'; 
		   }
		//
		if ($tipofam == 'T')
		   {
			$output .= '<tr style="">';
			$output .= '<td style="background-color: #ddd;">Annotazioni</td>';
			$output .= '<td style="" ><input type="text" name="notefam_'.$idanag_chr.'" value="'.$notefam.'" style="width: 100%;"></td>';
			$output .= '<td style="background-color: #ddd;">Doc. identit&agrave;</td>';
			$output .= '<td style="vertical-align: top;">';
			$output .= '<select name="doc_id_'.$idanag_chr.'" style="">';
			$output .= '<option></option>';
			foreach ($adoc_id as $key => $val)
			 {
			  $str = '';
			  if ($key == $doc_id) { $str = 'selected'; }
			  $output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>';
			 }
			$output .= '</select>';
			$output .= '<td style="vertical-align: top;">Num. <input type="text" name="ndoc_id_'.$idanag_chr.'" value="'.$ndoc_id.'" style="width: 70%;" maxlength="30"></td>';
			$output .= '<td style="vertical-align: top; color: red;">';
			$output .= '['.$idanag_chr.']';
			if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa != 'S')
			   {
				$output .= '<input type="submit" name="salva_'.$idanag_chr.'" value="Salva i dati" style="float: right;" />';
			   }
			$output .= '</td>';
			$output .= '</tr>'; 
			// foto
			$output .= '<tr style="border-top: solid 1px;">';
			$output .= '<td style="vertical-align: top;" colspan="6">';
			if ($chiusa == 'N')
			   {
				$sql2 = 'SELECT * FROM ca3_foto WHERE IDANAG = '.$idanag;
				$dati2 = mysqli_query($conn,$sql2);    
				if (mysqli_num_rows($dati2) == 0)
				   { 
					$comando = '<input type="file" name="foto_id" style="font-size: 0.8em; margin-left: 20px;">';
					$comando .= '<span style="margin-left: 5px;"><input type="submit" value="Salva la fotografia" style="font-size: 0.8em;" /></span>';
					$output .= '<input type="hidden" name="idanag_foto" value="'.$idanag.'">';
				   }
				else   
				   { 
					//$immagine = '<a href="javascript:NuovaFinestra(\'sch_foto.php?idanag='.$idanag.'\')">Visualizza</a>'; 
					$immagine = '<a href="javascript:NuovaFinestra(\'sch_foto.php?idanag='.$idanag.'\')"><img src="nstft/ft_'.strzero($idanag,6).'.jpg" style="height: 70px;"></a>'; 
					$comando = '<br><a onClick="return confirm(\'Confermi eliminazione fotografia?\')" href="?azione=elimina_foto&idanag_foto='.$idanag.'&idnucleo='.$idnucleo.'" style="">Elimina e sostituisci</a>';
				   }
				if ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4)
				   {	
					$output .= '<div style="float: left;">Fotografia <span style="color: red;">(formato .jpg)</span><span style="margin-left: 5px;">'.$comando.'</span></div>';
				   }	
				$output .= '<span style="margin-left: 20px;">'.$immagine.'</span>';
			   }	
			$output .= '</td>';
			$output .= '</tr>'; 
			// fine foto
		   }
		else
		   {
			$output .= '<tr style="">';
			$output .= '<td style="background-color: #ddd;">Annotazioni</td>';
			$output .= '<td style="" colspan="4"><input type="text" name="notefam_'.$idanag_chr.'" value="'.$notefam.'" style="width: 100%;"></td>';
			$output .= '<td style="vertical-align: top; color: red;">';
			$output .= '['.$idanag_chr.']';
			if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa != 'S')
			   {
				$output .= '<input type="submit" name="salva_'.$idanag_chr.'" value="Salva i dati" style="float: right;" />';
			   }
			$output .= '</td>';
			$output .= '</tr>'; 
		   }
		$output .= '</table>';
		$output .= '</form>';
	   }	
		
	if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa != 'S')
	   {
		// aggiunta familiare
		$output .= '<form method="post" action="?azione=salva_nucleo_new">';
		$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
		$output .= '<table style="width: 100%; border: solid red; font-size: .9em; margin-top: 5px;" cellpadding="6">';
		$output .= '<tr style="">';
		$output .= '<td style="width: 10%; background-color: #ddd;">Nominativo</td>';
		$output .= '<td style="width: 35%;"><input type="text" name="nominativo" style="width: 100%;" required placeholder="Nuovo componente nucleo"></td>';
		$output .= '<td style="width: 10%; background-color: #ddd;">Codice Fiscale</td>'; 
		$output .= '<td style="width: 15%;"><input type="text" name="codfisc" class="js-cf-check" style="width: 100%; text-transform: uppercase;" maxlength="16"></td>'; 
		$output .= '<td style="width: 15%; background-color: #ddd;">Ruolo familiare</td>';
		$output .= '<td style="width: 15%;">';
		$output .= '<select name="tipofam" style="" required>';
		$output .= '<option></option>';
		foreach ($atipofam as $key => $val)
		 {
		  $str = ''; if ($key == $tipofam) { $str = 'selected'; }
		  $output .= '<option value="'.$key.'">'.$val.'</option>';
		 }
		$output .= '</select>';
		$output .= '</td>';
		$output .= '</tr>'; 
		$output .= '<tr style="">';
		$output .= '<td style="background-color: #ddd;">Annotazioni</td>';
		$output .= '<td style="" colspan="4"><input type="text" name="notefam" style="width: 100%;"></td>';
		$output .= '<td style="text-align: right; vertical-align: top;">';
		$output .= '<input type="submit" name="salva_nuovo" value="Salva dati" />';
		$output .= '</td>';
		$output .= '</tr>'; 
		$output .= '</table>';
		$output .= '</form>';
		//
	   }
	
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
	
    // presa in carico
	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<a href="#collapse03" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse03">';
	$output .= '<h5 class="m-0 font-weight-bold text-primary">Supporto alla situazione e altri dati relativi</h5>';
	$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Gli estremi del supporto del Centro di Ascolto, i bisogni espressi generali, le annotazioni sulla persona o sul nucleo familiare</div>';
	$output .= '</a>';
	$output .= '<div class="collapse '.$ashow_n[3].'" id="collapse03">';
	$output .= '<div class="card-body">';

	$sql_dett = 'SELECT * FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
    $dati_dett = mysqli_query($conn,$sql_dett);
    $row_dett = mysqli_fetch_assoc($dati_dett);

	$output .= '<form method="post" action="?azione=salva_carico">';
	$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
    $output .= '<tr>';
	$output .= '<td style="width: 15%; background-color: #ddd;">Inizio supporto</td>';
	$output .= '<td style="width: 18%;">';
	$output .= '<input type="date" name="in_carico" value="'.gma_new($row_dett['IN_CARICO']).'" required style="width: 100%;">';
	$output .= '</td>';
	$output .= '<td style="width: 15%; background-color: #ddd;">Chiusura supporto</td>';
	$output .= '<td style="width: 17%;">';
	$output .= '<input type="date" name="in_carico_fine" value="'.gma_new($row_dett['IN_CARICO_FINE']).'" style="width: 100%;">';
    $output .= '</td>'; 
	if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'S') 
	   {
		$output .= '<td style="width: 33%; background-color: #ddd;" colspan="2">';
        $output .= '<input type="submit" value="Riprendi il supporto al nucleo" name="riapertura" style="color: red;" />';
		$output .= '</td>'; 
	   } else { $output .= '<td style="width: 33%; background-color: #ddd;" colspan="2"></td>'; }
	$output .= '</tr>';
    $output .= '<tr>';
	$output .= '<td style="background-color: #ddd;">Famiglia inviata da</td>';
	$output .= '<td style="">';
	$output .= '<select name="enteinv" style="width: 100%;">';
	$output .= '<option></option>';
	foreach ($aenteinv as $key => $val)
	 {
	  $str = ''; if ($row_dett['ENTEINV'] == $key) { $str = 'selected'; }	 
	  $output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>';
	 }
    $output .= '</select>'; 
	$output .= '</td>'; 
	$output .= '<td style="background-color: #ddd;">Pratica Centro Ascolto</td>';
	$output .= '<td style="">';
	$output .= '<input type="text" name="numpra" value="'.$row_dett['NUMPRA'].'" style="width: 100%;">';
	$output .= '</td>'; 
	$output .= '<td style="background-color: #ddd;">Pratica FEAD</td>';
	$output .= '<td style="">';
	$output .= '<input type="text" name="numfead" value="'.$row_dett['NUMFEAD'].'" style="width: 100%;">';
	$output .= '</td>'; 
	$output .= '</tr>';
    $output .= '<tr>';
	$output .= '<td style="font-size: .8em; line-height: 2em; border-top: solid 1px;" colspan="6">';
		$str = ''; if ($row_dett['CONSENSO'] == 'S') { $str = 'checked'; }	 
		$output .= '<input type="checkbox" name="consenso" '.$str.'> ';
		$output .= 'Consenso al trattamento dei dati particolari di cui all&rsquo;art. 9 GDPR, quali (a titolo esemplificativo), lo stato di salute e l&rsquo;orientamento religioso, per le finalit&agrave; indicate alla sezione 2.1 e 2.2 e 2.5 dell&rsquo;informativa';
	$output .= '<br>';
	$str = ''; if ($row_dett['FLAG'] == 'S') { $str = 'checked'; }
	$output .= '<input type="checkbox" name="flag" '.$str.'> Accompagnamento specifico ';
	$output .= '<span style="color: red;"> ( Spuntare se il nucleo fa parte di un gruppo specifico deciso del CdA - es. famiglie che vivono insieme o che usufruiscono di un aiuto particolare )</span>';	
	$output .= '</td>'; 
	$output .= '</tr>';
    $output .= '<tr>';
	$output .= '<td style="border-top: solid 1px;" colspan="6">';
    $output .= 'Sintesi dei bisogni espressi'; 
		$output .= '<table border="0" width="100%" cellpadding="4" align="center" rules="rows" style="border: solid; margin: 10px 0 0 0;">';
		$c = 4;
		foreach ($aproblematiche as $probl => $descrizione)
		 {
		  if ($c == 4) { $output .= '</tr><tr>'; $c = 0; }
			$str = ''; 
			if (strstr($row_dett['EL_PROBL'],$probl)) { $str = 'checked'; }
			$output .= '<td style="width: 25%;"><input type="checkbox" name="probl_'.$probl.'" '.$str.'> '.$descrizione.'</td>';
		  $c++;
		 }
		$output .= '</tr>'; 
		$output .= '</table>';
	$output .= '</td>'; 
	$output .= '</tr>';
    $output .= '<tr>';
	$output .= '<td colspan="6" style="border-top: solid 1px;">';
    $output .= 'Annotazioni di carattere generale sulla persona o sulla famiglia';
	$output .= '<textarea name="incipit" style="width: 100%; height: 60px; margin-top: 7px; font-size: .9em;">'.$row_dett['INCIPIT'].'</textarea>';
    $output .= '</td>'; 
	$output .= '</tr>';
    $output .= '<tr>';
	$output .= '<td colspan="6" style="border-top: solid 1px;">';
    $output .= 'Annotazioni relative alla fruizione dei servizi (Es. Mensa, Dormitorio, Distribuzioni)';
	$output .= '<textarea name="incipit_servizi" style="width: 100%; height: 60px; margin-top: 7px; font-size: .9em;">'.$row_dett['INCIPIT_SERVIZI'].'</textarea>';
    $output .= '</td>'; 
	$output .= '</tr>';

	if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N') 
	   {
		$output .= '<tr><td colspan="6" style="border-top: solid 1px;">';
        $output .= '<input type="submit" name="conferma_carico" value="Conferma e salva i dati" />';
		$output .= '</td>'; 
		$output .= '</tr>'; 
	   }
	$output .= '</table>'; 
	$output .= '</form>'; 


	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
   }

if ($azione == 'cambio_titolare')
   { 
    $minorenne = date('Y') - 18;
	$sql = 'SELECT t1.IDANAG FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM like "T" AND t1.IDNUCLEO = '.$idnucleo;
	$dati = mysqli_query($conn,$sql);    
	$row = mysqli_fetch_row($dati); 
	$intpagina .= ' <span style="color: red; font-weight: bold;">'.trova_familiare($row[0]).'</span> ['.strzero($row[0],6).'] - Cambio titolare scheda';

	$output .= '<form method="post" action="?azione=salva_titolare">';
	$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	$output .= '<table style="width: 70%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
	$output .= '<tr style="">';
	$output .= '<td style="width: 15%; background-color: #ddd; text-align: center;">Nuovo titolare</td>';
	$output .= '<td style="width: 35%; background-color: #ddd;">Nominativo</td>';
	$output .= '<td style="width: 25%; background-color: #ddd;">Ruolo familiare attuale</td>';
	$output .= '<td style="width: 25%; background-color: #ddd;">Ruolo familiare successivo</td>';
	$output .= '</tr>';
	
	$sql = 'SELECT t1.IDANAG, t1.TIPOFAM, t2.NOMINATIVO FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.IDNUCLEO = '.$idnucleo.' AND t2.DTNASC < "'.$minorenne.'0101" AND (DATAFINE like "" OR DATAFINE IS NULL)'; //echo $sql;
	$dati = mysqli_query($conn,$sql);    
	while ($row = mysqli_fetch_row($dati))
	 {
	  if ($row[1] == 'T') 
		 { 
		  $output .= '<tr style="">';
		  $output .= '<td style=""></td>';
		  $output .= '<td style="">'.$row[2].'</td>';
		  $output .= '<td style="">Titolare</td>';
		  $output .= '<td style="">';
		  $output .= '<select name="tipofam_new" style="" required>';
		  $output .= '<option></option>';
		  foreach ($atipofam as $key => $val) { $output .= '<option value="'.$key.'">'.$val.'</option>'; }
		  $output .= '</select>';
		  $output .= '</td>';
		  $output .= '</tr>';
		  $output .= '<input type="hidden" name="ex_titolare" value="'.$row[0].'">';
		 }
	  else
		 { 
		  $output .= '<tr style="">';
		  $output .= '<td style="text-align: center;">';
		  $output .= '<input type="radio" name="titolare_new" value="'.$row[0].'" required>';
		  $output .= '</td>';
		  $output .= '<td style="">'.$row[2].'</td>';
		  $output .= '<td style="">'.$atipofam[$row[1]].'</td>';
		  $output .= '<td style=""></td>';
		  $output .= '</tr>';
	     }
	 }
	$output .= '</table>';
	$output .= '<div style="margin: 20px 0 0 0;"><input type="submit" name="conferma_titolare" value="Salva aggiornamento" /></div>';
	$output .= '</form>';

   }
   
if ($azione == 'cancella_ascolto')   
   {
	$idascolto = filter_input (INPUT_GET, 'idascolto', FILTER_SANITIZE_NUMBER_INT);
	$idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT);
	
	$isql = 'DELETE FROM ca3_ascolti WHERE IDASCOLTO = '.$idascolto;
	mysqli_query($conn,$isql);
	
	agglog($azione,'ascolto','idnucleo='.$idnucleo);
	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=1');
   }	

if ($azione == 'salva_ascolto')
   { 
	if (isset($_POST['conferma_ascolto']))
	   {
		$data_ascolto = amg_new($_POST['data_ascolto']);
		$sigla = $_POST['sigla'];
		$idasc1 = 0; if (!empty($_POST['idasc1'])) { $idasc1 = $_POST['idasc1']; }
		$idasc2 = 0; if (!empty($_POST['idasc2'])) { $idasc2 = $_POST['idasc2']; }
		$luogo = $_POST['luogo'];
		$note = addslashes($_POST['note']);
		
		$isql = 'INSERT INTO ca3_ascolti(IDNUCLEO, IDCENTRO, SIGLA, DATA, LUOGO, NOTE, IDASC1, IDASC2, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$_SESSION['idcentroop'].', "'.$sigla.'", "'.$data_ascolto.'", "'.$luogo.'", "'.$note.'", '.$idasc1.',  '.$idasc2.', '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		mysqli_query($conn,$isql);
		
		agglog($azione,'ascolto','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=1');
   }

if ($azione == 'salva_nucleo')
   { 
	foreach ($_POST as $key => $val)
	 { 
	  if (substr($key,0,6) == 'salva_')
	     {
		  $ind_chr = substr($key,6,6); $idanag = intval($ind_chr); $idnucleo = $_POST['idnucleo'];
		  $nominativo = $_POST['nominativo_'.$ind_chr];
		  // controllo
			$nominativo = strtoupper(str_replace('  ',' ',$nominativo));
			$nominativo = preg_replace('/[0-9\*()]/', '', $nominativo); 
			$nominativo = preg_replace('/XXX/', '', $nominativo); 
			$nominativo = preg_replace('/YYY/', '', $nominativo); 
			$nominativo = trim($nominativo); 
		  //
		    $codfisc_in = strtoupper(trim((string)($_POST['codfisc_'.$ind_chr] ?? '')));
		    if ($codfisc_in !== '')
			   {
			    $codfisc = $codfisc_in;
		        // dati da CF (controllo bloccante: mai sovrascrivere i dati esistenti con valori vuoti se il CF e' errato)
			    $cf_ctr = new CodiceFiscale();
			    $cf_ctr ->SetCF($codfisc); 
				if (!$cf_ctr->GetCodiceValido())
				   {
					$_SESSION['flash_nucleo_err'] = '<b>Salvataggio bloccato per '.htmlspecialchars($nominativo).':</b> il Codice Fiscale <b>'.htmlspecialchars($codfisc).'</b> non &egrave; valido ('.htmlspecialchars((string)$cf_ctr->GetErrore()).'). Controlla eventuali refusi nel codice comune o nell&rsquo;ultima lettera e riprova.';
					header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=2'); exit;
				   }
				$cf_esc = mysqli_real_escape_string($conn, $codfisc);
				// Controllo anti-duplicato CF su altra anagrafica
				$chk_dup = mysqli_query($conn, 'SELECT t1.IDANAG, t1.NOMINATIVO, t2.IDNUCLEO FROM ca3_anagrafe as t1 LEFT JOIN ca3_nucleo as t2 USING(IDANAG) WHERE UPPER(TRIM(t1.CODFISC)) = "'.$cf_esc.'" AND t1.IDANAG != '.$idanag.' LIMIT 1');
				if ($chk_dup && mysqli_num_rows($chk_dup) > 0)
				   {
					$rd = mysqli_fetch_assoc($chk_dup);
					$link_dup = (!empty($rd['IDNUCLEO'])) ? ' (<a href="sch_condivisa.php?idnucleo='.intval($rd['IDNUCLEO']).'" target="_blank" style="text-decoration: underline; font-weight: bold;">apri nucleo ['.strzero(intval($rd['IDNUCLEO']),6).']</a>)' : '';
					$_SESSION['flash_nucleo_err'] = '<b>Salvataggio bloccato (Codice Fiscale duplicato):</b> il Codice Fiscale <b>'.htmlspecialchars($codfisc).'</b> &egrave; gi&agrave; assegnato a <b>'.htmlspecialchars((string)$rd['NOMINATIVO']).'</b>'.$link_dup.'.';
					header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=2'); exit;
				   }
				if ($cf_ctr->GetAANascita() <= date('y')) 
				   { $anno_nascita_ctr = '20'.$cf_ctr->GetAANascita(); } else { $anno_nascita_ctr = '19'.$cf_ctr->GetAANascita(); }
				$dtnasc = $anno_nascita_ctr.$cf_ctr->GetMMNascita().$cf_ctr->GetGGNascita();
				$sesso = $cf_ctr->GetSesso();
				$ccat = $cf_ctr->GetComuneNascita();
			   }
		    else
			   {
				$dtnasc = ''; if (isset($_POST['dtnasc_'.$ind_chr])) { $dtnasc = amg_new($_POST['dtnasc_'.$ind_chr]); }
				$sesso = ''; if (isset($_POST['sesso_'.$ind_chr])) { $sesso = $_POST['sesso_'.$ind_chr]; }
				$ccat = ''; if (isset($_POST['ccat_'.$ind_chr])) { $ccat = $_POST['ccat_'.$ind_chr]; }
				$codfisc = '';
			   }
		  $tipofam = ''; if (isset($_POST['tipofam_'.$ind_chr])) { $tipofam = $_POST['tipofam_'.$ind_chr]; }
		  $casa = ''; if (isset($_POST['casa_'.$ind_chr])) { $casa = $_POST['casa_'.$ind_chr]; }
		  $datafine = ''; if (isset($_POST['datafine_'.$ind_chr])) { $datafine = amg_new($_POST['datafine_'.$ind_chr]); }
		  $ex_cttd = ''; if (isset($_POST['ex_cttd_'.$ind_chr])) { $ex_cttd = $_POST['ex_cttd_'.$ind_chr]; } 
		  $ex_dtscad = ''; if (isset($_POST['ex_dtscad_'.$ind_chr])) { $ex_dtscad = amg_new($_POST['ex_dtscad_'.$ind_chr]); }
		  $ex_dtpres = ''; if (isset($_POST['ex_dtpres_'.$ind_chr])) { $ex_dtpres = amg_new($_POST['ex_dtpres_'.$ind_chr]); }
		  $notefam = ''; if (isset($_POST['notefam_'.$ind_chr])) { $notefam = addslashes($_POST['notefam_'.$ind_chr]); }
		  $doc_id = ''; if (isset($_POST['doc_id_'.$ind_chr])) { $doc_id = $_POST['doc_id_'.$ind_chr]; }
		  $ndoc_id = ''; if (isset($_POST['ndoc_id_'.$ind_chr])) { $ndoc_id = $_POST['ndoc_id_'.$ind_chr]; }
		  
	      $isql = 'UPDATE ca3_anagrafe SET NOMINATIVO = "'.$nominativo.'", SESSO = "'.$sesso.'", DTNASC = "'.$dtnasc.'", CCAT = "'.$ccat.'", CODFISC = "'.$codfisc.'", EX_CTTD = "'.$ex_cttd.'", EX_DTSCAD = "'.$ex_dtscad.'", EX_DTPRES = "'.$ex_dtpres.'", DOC_ID = "'.$doc_id.'", NDOC_ID = "'.$ndoc_id.'", IDOP = '.$_SESSION['idop'].', DATAAGG = "'.date('Ymd').'" WHERE IDANAG = '.$idanag; 
		  mysqli_query($conn,$isql);
		  
	      $isql = 'UPDATE ca3_nucleo SET NOTEFAM = "'.$notefam.'", CASA = "'.$casa.'", TIPOFAM = "'.$tipofam.'", DATAFINE = "'.$datafine.'", IDCENTRO = '.$_SESSION['idcentroop'].', DATAAGG = "'.date('Ymd').'" WHERE IDANAG = '.$idanag.' AND IDNUCLEO = '.$idnucleo; 
		  mysqli_query($conn,$isql);
		 }
	 }
	 
	// upload fotografia
	$upload_dir = 'nstft/'; 
	if (is_uploaded_file($_FILES['foto_id']['tmp_name'])) 
	   { 
		$idanag_foto = $_POST['idanag_foto'];
		move_uploaded_file($_FILES['foto_id']['tmp_name'],$upload_dir.'ft_'.strzero($idanag_foto,6).'.jpg');
		
		$isql = 'INSERT INTO ca3_foto(IDANAG, IDCENTRO, DATAAGG) VALUES('.$idanag_foto.', '.$idcentro.', "'.date('Ymd').'")'; 
		mysqli_query($conn,$isql); 
		
		// Ottengo le informazioni sull'immagine originale 5040*3360
		list($width, $height, $type, $attr) = getimagesize('nstft/ft_'.strzero($idanag_foto,6).'.jpg');
		$proporzioni = $width / $height;
		if ($width >= $height) { $new_width = 500; $new_height = $new_width / $proporzioni; }
		if ($height > $width) { $new_height = 500; $new_width = $new_height * $proporzioni; }
		
		// Creo la versione ridotta dell'immagine (thumbnail)
		$thumb = imagecreatetruecolor($new_width, $new_height);
		$source = imagecreatefromjpeg('nstft/ft_'.strzero($idanag_foto,6).'.jpg');
		imagecopyresized($thumb, $source, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

		// Salvo l'immagine ridimensionata
		imagejpeg($thumb, 'nstft/ft_'.strzero($idanag_foto,6).'.jpg', 75);			
	   }
	 
	agglog($azione,'anagrafe','idnucleo='.$idnucleo);
	aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	
	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=2');
   }

if ($azione == 'salva_nucleo_new')
   { 
    if (isset($_POST['salva_nuovo']))
	   {
		$idanag = 0; $idnucleo = $_POST['idnucleo'];
		$nominativo = $_POST['nominativo'];
		// controllo
			$nominativo = strtoupper(str_replace('  ',' ',$nominativo));
			$nominativo = preg_replace('/[0-9\*()]/', '', $nominativo); 
			$nominativo = preg_replace('/XXX/', '', $nominativo); 
			$nominativo = preg_replace('/YYY/', '', $nominativo); 
			$nominativo = trim($nominativo); 
		//
		$tipofam = $_POST['tipofam'];
		$notefam = addslashes($_POST['notefam']);
		$sesso = ''; $dtnasc = ''; $ccat = ''; $idanag = 0; $codfisc = '';
		$codfisc_in = strtoupper(trim((string)($_POST['codfisc'] ?? '')));
		if ($codfisc_in !== '')
		   {
			$cf_ctr = new CodiceFiscale();
			$cf_ctr ->SetCF($codfisc_in); 
			if (!$cf_ctr->GetCodiceValido())
			   {
				$_SESSION['flash_nucleo_err'] = '<b>Componente NON inserito:</b> il Codice Fiscale <b>'.htmlspecialchars($codfisc_in).'</b> non &egrave; valido ('.htmlspecialchars((string)$cf_ctr->GetErrore()).'). Controlla eventuali refusi nel codice comune o nell&rsquo;ultima lettera e riprova.';
				header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=2'); exit;
			   }
			$codfisc = $codfisc_in;
			$cf_esc  = mysqli_real_escape_string($conn, $codfisc);
			if ($cf_ctr->GetAANascita() <= date('y')) 
			   { $anno_nascita_ctr = '20'.$cf_ctr->GetAANascita(); } else { $anno_nascita_ctr = '19'.$cf_ctr->GetAANascita(); }
			$dtnasc = $anno_nascita_ctr.$cf_ctr->GetMMNascita().$cf_ctr->GetGGNascita();
			$sesso = $cf_ctr->GetSesso();
			$ccat = $cf_ctr->GetComuneNascita();

			// 1) Controllo se questo CF e' gia presente in QUESTO nucleo (blocca doppioni!)
			$chk_this = mysqli_query($conn, 'SELECT t1.IDANAG, t1.NOMINATIVO FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE UPPER(TRIM(t1.CODFISC)) = "'.$cf_esc.'" AND t2.IDNUCLEO = '.intval($idnucleo).' LIMIT 1');
			if ($chk_this && mysqli_num_rows($chk_this) > 0)
			   {
				$rt = mysqli_fetch_assoc($chk_this);
				$_SESSION['flash_nucleo_err'] = '<b>Componente NON inserito (doppione evitato):</b> '.htmlspecialchars((string)$rt['NOMINATIVO']).' (CF <b>'.htmlspecialchars($codfisc).'</b>) &egrave; gi&agrave; presente in questo nucleo familiare.';
				header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=2'); exit;
			   }
			// 2) Controllo se questo CF e' gia presente in un ALTRO nucleo
			$chk_other = mysqli_query($conn, 'SELECT t1.IDANAG, t1.NOMINATIVO, t2.IDNUCLEO FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE UPPER(TRIM(t1.CODFISC)) = "'.$cf_esc.'" AND t2.IDNUCLEO != '.intval($idnucleo).' ORDER BY t2.IDNUCLEO DESC LIMIT 1');
			if ($chk_other && mysqli_num_rows($chk_other) > 0)
			   {
				$ro = mysqli_fetch_assoc($chk_other);
				$idnuc_o = intval($ro['IDNUCLEO']);
				$_SESSION['flash_nucleo_err'] = '<b>Componente NON inserito (Codice Fiscale gi&agrave; registrato):</b> '.htmlspecialchars((string)$ro['NOMINATIVO']).' (CF <b>'.htmlspecialchars($codfisc).'</b>) risulta gi&agrave; presente nel nucleo <b>['.strzero($idnuc_o,6).']</b> (<a href="sch_condivisa.php?idnucleo='.$idnuc_o.'" target="_blank" style="text-decoration: underline; font-weight: bold;">apri scheda condivisa</a>). Per evitare doppioni verifica prima quella scheda o contatta l&rsquo;Amministratore per unire i nuclei.';
				header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=2'); exit;
			   }
			// 3) Verifica eventuale anagrafica orfana senza nucleo
			$sql = 'SELECT IDANAG FROM ca3_anagrafe WHERE UPPER(TRIM(CODFISC)) = "'.$cf_esc.'"';
			$dati = mysqli_query($conn,$sql);    
			if ($dati && mysqli_num_rows($dati) > 0) { $row = mysqli_fetch_row($dati); $idanag = intval($row[0]); } 
		   }
		else
		   {
			// Anche senza CF: blocca doppio inserimento accidentale stesso Nominativo + stesso Ruolo nello stesso nucleo
			$nom_esc_chk = mysqli_real_escape_string($conn, $nominativo);
			$tf_esc_chk  = mysqli_real_escape_string($conn, (string)$tipofam);
			$chk_same = mysqli_query($conn, 'SELECT t1.IDANAG FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.IDNUCLEO = '.intval($idnucleo).' AND UPPER(TRIM(t1.NOMINATIVO)) = "'.$nom_esc_chk.'" AND t2.TIPOFAM = "'.$tf_esc_chk.'" LIMIT 1');
			if ($chk_same && mysqli_num_rows($chk_same) > 0)
			   {
				$_SESSION['flash_nucleo_err'] = '<b>Componente NON inserito (doppione evitato):</b> '.htmlspecialchars($nominativo).' &egrave; gi&agrave; presente in questo nucleo familiare.';
				header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=2'); exit;
			   }
		   } 
		// aggiorna anagrafe
		$nom_esc = mysqli_real_escape_string($conn, $nominativo);
		if ($idanag == 0)
		   {
		    $isql = 'INSERT INTO ca3_anagrafe(NOMINATIVO, SESSO, DTNASC, CCAT, CODFISC, IDOP, DATAAGG) VALUES("'.$nom_esc.'", "'.$sesso.'", "'.$dtnasc.'", "'.$ccat.'", "'.$codfisc.'", '.$_SESSION['idop'].', "'.date('Ymd').'")';
			mysqli_query($conn,$isql);
			$idanag = mysqli_insert_id($conn);
		   }
		else
		   {
		    $isql = 'UPDATE ca3_anagrafe SET NOMINATIVO = "'.$nom_esc.'", SESSO = "'.$sesso.'", DTNASC = "'.$dtnasc.'", CCAT = "'.$ccat.'", CODFISC = "'.$codfisc.'", IDOP = '.$_SESSION['idop'].', DATAAGG = "'.date('Ymd').'" WHERE IDANAG = '.$idanag;
			mysqli_query($conn,$isql);
		   }
		// aggiorna nucleo
		$isql = 'INSERT INTO ca3_nucleo(IDANAG, IDNUCLEO, NOTEFAM, TIPOFAM, IDCENTRO, DATAAGG) VALUES('.$idanag.', '.$idnucleo.', "'.$notefam.'", "'.$tipofam.'", '.$_SESSION['idcentroop'].', "'.date('Ymd').'")';
		mysqli_query($conn,$isql);
	   }	
	   
	agglog($azione,'anagrafe','idnucleo='.$idnucleo);
	aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	
	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=2'); exit;
   }

if ($azione == 'salva_titolare')
   { 
	if (isset($_POST['conferma_titolare']))
	   {
		$idanag_ex_titolare = $_POST['ex_titolare'];
		$tipofam_new = $_POST['tipofam_new'];
		$idanag_titolare = $_POST['titolare_new'];
		
		$isql = 'UPDATE ca3_nucleo SET TIPOFAM = "'.$tipofam_new.'", IDCENTRO = '.$_SESSION['idcentroop'].', DATAAGG = "'.date('Ymd').'" WHERE IDNUCLEO = '.$idnucleo.' AND IDANAG = '.$idanag_ex_titolare;
		mysqli_query($conn,$isql);
		$isql = 'UPDATE ca3_nucleo SET TIPOFAM = "T", IDCENTRO = '.$_SESSION['idcentroop'].', DATAAGG = "'.date('Ymd').'" WHERE IDNUCLEO = '.$idnucleo.' AND IDANAG = '.$idanag_titolare;
		mysqli_query($conn,$isql);

		agglog($azione,'anagrafe','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=2');
   }

if ($azione == 'salva_carico')
   { 
	if (isset($_POST['riapertura']))
	   {
		$isql = 'UPDATE ca2_anag_dett SET IN_CARICO_FINE = "" WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro; 
		mysqli_query($conn,$isql);
		
		agglog($azione,'riapertura','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }
	if (isset($_POST['conferma_carico']))
	   {
		$in_carico = amg_new($_POST['in_carico']);
		$in_carico_fine = '';
		if (!empty($_POST['in_carico_fine'])) { $in_carico_fine = amg_new($_POST['in_carico_fine']); }
		$consenso = 'N'; if (isset($_POST['consenso'])) { $consenso = 'S'; }
		$flag = 'N'; if (isset($_POST['flag'])) { $flag = 'S'; }
		$enteinv = $_POST['enteinv']; $numpra = $_POST['numpra']; $numfead = $_POST['numfead']; 
		$el_probl = '';
		foreach ($aproblematiche as $key => $val) { if (isset($_POST['probl_'.$key])) { $el_probl .= $key.','; } }
		$incipit = addslashes($_POST['incipit']);
		$incipit_servizi = addslashes($_POST['incipit_servizi']);
		
		$isql = 'UPDATE ca2_anag_dett SET IN_CARICO = "'.$in_carico.'", IN_CARICO_FINE = "'.$in_carico_fine.'", INCIPIT = "'.$incipit.'", INCIPIT_SERVIZI = "'.$incipit_servizi.'", FLAG = "'.$flag.'", NUMPRA = "'.$numpra.'", NUMFEAD = "'.$numfead.'", EL_PROBL = "'.$el_probl.'", ENTEINV = "'.$enteinv.'", CONSENSO = "'.$consenso.'" WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro; 
		mysqli_query($conn,$isql);
		   
		agglog($azione,'carico','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=3');
   }

if ($azione == 'elimina_foto')
   {
	$idanag_foto = filter_input (INPUT_GET, 'idanag_foto', FILTER_SANITIZE_NUMBER_INT);
	
    $isql = 'DELETE FROM ca3_foto WHERE IDANAG = '.$idanag_foto;
	mysqli_query($conn,$isql);   
	
	unlink('nstft/ft_'.strzero($idanag_foto,6).'.jpg');
	
	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=2');
   }

if ($azione == 'badge')   
   {
	$sql = 'SELECT t1.NOMINATIVO, t1.DTNASC, t2.NUMPRA, t1.IDANAG FROM ca3_nucleo as t3 INNER JOIN ca3_anagrafe as t1 USING(IDANAG) INNER JOIN ca2_anag_dett as t2 USING(IDNUCLEO) WHERE t3.TIPOFAM like "T" AND t2.IDCENTRO = '.$_SESSION['idcentroop'].' AND t3.IDNUCLEO = '.$idnucleo;   
	$dati = mysqli_query($conn,$sql);
	$row = mysqli_fetch_row($dati);
	
    $idanag_foto = $row[3];
	$bc_idanag = strzero($idnucleo,6);
	$bc_nominativo = trim(utf8_decode($row[0]));
	$bc_dtnasc = $row[1];
	$bc_numpra = $row[2];
	unlink('barcodegen/codici/'.$bc_idanag.'.png');
	
	require_once('barcodegen/class/BCGColor.php');
	require_once('barcodegen/class/BCGDrawing.php');
	require_once('barcodegen/class/BCGcode93.barcode.php');
	require_once('barcodegen/class/BCGcode128.barcode.php');

	$colorFront = new BCGColor(0, 0, 0);
	$colorBack = new BCGColor(255, 255, 255);

	// Barcode Part
	//tipo del bar cod
	$code = new BCGcode128();
	$code->setScale(2);
	$code->setColor($colorFront, $colorBack);

	// questa è la variabile a cui devi passare la stringa con i dati dello scritto

	/*
	if ($_GET['idcentro'] == 94) { $string = $bc_idanag.'*'.substr($bc_nominativo,0,15).'*'.$bc_dtnasc; }
	if ($_GET['idcentro'] == 124) { $string = $bc_idanag.'*'.$bc_dtnasc; }
	*/

	$string = $bc_idanag.'*'.$bc_dtnasc;
	$code->parse($string);

	// Drawing Part
	$drawing = new BCGDrawing('barcodegen/codici/'.$bc_idanag.'.png', $colorBack);
	$drawing->setBarcode($code);
	$drawing->draw();

	// cambiare il formato del immagine se serve
	//header('Content-Type: image/png');
/*
	// procedura per lo scaricamento e il salvataggio del file
		$nomefile = 'barcode_'.$bc_idanag.'.png'; 
		header('Content-Type: image/png');
		header('Content-Disposition: attachment; filename='.$nomefile);
*/

	// utilizzare  il valore correlato al formato dell'immagine
	$drawing->finish(BCGDrawing::IMG_FORMAT_PNG);
	
	// procedura stampa PDF
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	//$pdf=new FPDF();
	$pdf = new FPDF('L','mm',array(85,55));
	//$pdf->Open();

	$pdf->SetTopMargin(5); 
	$pdf->SetLeftMargin(5); 
	$pdf->SetRightMargin(5); 

	$pdf->AddPage();
	$pdf->SetFont('arial','',16);
    $fettcul = 'N';
	if ($_SESSION['idcentroop'] == 100) 
	   { // Eli
        $pdf->Image('images/logo_'.strzero($_SESSION['idcentroop'],4).'.jpg',2,2,60);
	    $pdf->SetFont('arial','',11);
		if (file_exists('nstft/ft_'.strzero($idanag_foto,6).'.jpg'))
		   { $pdf->Image('nstft/ft_'.strzero($idanag_foto,6).'.jpg',65,2,18); }
		$pdf->SetY(23);
		$pdf->Cell(0,5,'Pratica '.$bc_numpra,0,1);
		$pdf->Cell(0,5,substr($bc_nominativo,0,30),0,0);
		$fettcul = 'S';
	   }	   
	if ($_SESSION['idcentroop'] == 341) 
	   { //  Vivirito
        $pdf->Image('images/logo_'.strzero($_SESSION['idcentroop'],4).'.jpg',6,3,16);
	    $pdf->SetFont('arial','',11);
		if (file_exists('nstft/ft_'.strzero($idanag_foto,6).'.jpg'))
		   { $pdf->Image('nstft/ft_'.strzero($idanag_foto,6).'.jpg',65,2,18); }
		$pdf->Cell(22,5,'',0,0);
		$pdf->Cell(30,5,'Caritas',0,1,'L');
		$pdf->SetFont('arial','',10);
		$pdf->Cell(22,5,'',0,0);
		$pdf->Cell(30,5,'Badge utilizzo servizi',0,1,'L');
		$pdf->Ln(7);
		$pdf->MultiCell(60,4,'Banco Alimentare Crocetta Torino',0,35);
		$pdf->SetY(29);
		$pdf->Cell(0,5,substr($bc_nominativo,0,30),0,1);
		$fettcul = 'S';
	   }	   
   
	if ($fettcul == 'N') 
	   {
		$pdf->Image('images/logo_caritas.jpg',5,2,15);
		if (file_exists('nstft/ft_'.strzero($idanag_foto,6).'.jpg'))
		   { 
			$pdf->Image('nstft/ft_'.strzero($idanag_foto,6).'.jpg',65,2,18); 
			$pdf->Cell(22,5,'',0,0);
			$pdf->Cell(30,5,'Caritas',0,1,'L');
			$pdf->SetFont('arial','',10);
			$pdf->Cell(22,5,'',0,0);
			$pdf->Cell(30,5,'Badge utilizzo servizi',0,1,'L');
			$pdf->Ln(5);
			$pdf->MultiCell(50,4,utf8_decode(trova_centro($_SESSION['idcentroop'])),0,35);
			$pdf->SetY(29);
			$pdf->Cell(0,5,substr($bc_nominativo,0,30),0,1);
		   }
		else
		   {	
			//$pdf->Cell(22,5,'',0,0);
			$pdf->Cell(0,5,'Caritas',0,1,'R');
			$pdf->SetFont('arial','',11);
			//$pdf->Cell(22,5,'',0,0);
			$pdf->Cell(0,5,'Badge utilizzo servizi',0,1,'R');
			$pdf->Ln(5);
			$pdf->MultiCell(0,4,utf8_decode(trova_centro($_SESSION['idcentroop'])),0,35);
			$pdf->SetY(29);
			$pdf->Cell(0,5,substr($bc_nominativo,0,30),0,1);
		   }	
	   }	   

	$pdf->Image('barcodegen/codici/'.$bc_idanag.'.png',8,37,70,15);

	$pdf->Output();
	exit();
   }   

if ($azione == 'barcode')   
   {
	$sql = 'SELECT t1.NOMINATIVO, t1.DTNASC, t2.NUMPRA, t1.IDANAG FROM ca3_nucleo as t3 INNER JOIN ca3_anagrafe as t1 USING(IDANAG) INNER JOIN ca2_anag_dett as t2 USING(IDNUCLEO) WHERE t3.TIPOFAM like "T" AND t2.IDCENTRO = '.$_SESSION['idcentroop'].' AND t3.IDNUCLEO = '.$idnucleo;   
	$dati = mysqli_query($conn,$sql);
	$row = mysqli_fetch_row($dati);
	$bc_idanag = strzero($idnucleo,6);
	$bc_nominativo = trim(utf8_decode($row[0]));
	$bc_dtnasc = $row[1];
	
	require_once('barcodegen/class/BCGColor.php');
	require_once('barcodegen/class/BCGDrawing.php');
	require_once('barcodegen/class/BCGcode93.barcode.php');
	require_once('barcodegen/class/BCGcode128.barcode.php');

	$colorFront = new BCGColor(0, 0, 0);
	$colorBack = new BCGColor(255, 255, 255);

	// Barcode Part
	//tipo del bar cod
	$code = new BCGcode128();
	$code->setScale(2);
	$code->setColor($colorFront, $colorBack);

	// questa è la variabile a cui devi passare la stringa con i dati dello scritto

	/*
	if ($_GET['idcentro'] == 94) { $string = $bc_idanag.'*'.substr($bc_nominativo,0,15).'*'.$bc_dtnasc; }
	if ($_GET['idcentro'] == 124) { $string = $bc_idanag.'*'.$bc_dtnasc; }
	*/

	$string = $bc_idanag.'*'.$bc_dtnasc;
	$code->parse($string);

	// Drawing Part
	$drawing = new BCGDrawing('', $colorBack);
	$drawing->setBarcode($code);
	$drawing->draw();

	// cambiare il formato del immagine se serve
	//header('Content-Type: image/png');
	
	// procedura per lo scaricamento e il salvataggio del file
		$nomefile = 'barcode_'.$bc_idanag.'.png'; 
		header('Content-Type: image/png');
		header('Content-Disposition: attachment; filename='.$nomefile);
		
	// utilizzare  il valore correlato al formato dell'immagine
	$drawing->finish(BCGDrawing::IMG_FORMAT_PNG);
   }   

if ($azione == 'badge_rid')   
   {
	$sql = 'SELECT t1.NOMINATIVO, t1.DTNASC, t2.NUMPRA, t1.IDANAG FROM ca3_nucleo as t3 INNER JOIN ca3_anagrafe as t1 USING(IDANAG) INNER JOIN ca2_anag_dett as t2 USING(IDNUCLEO) WHERE t3.TIPOFAM like "T" AND t2.IDCENTRO = '.$_SESSION['idcentroop'].' AND t3.IDNUCLEO = '.$idnucleo;   
	$dati = mysqli_query($conn,$sql);
	$row = mysqli_fetch_row($dati);

	$bc_idanag = strzero($idnucleo,6);
	$bc_nominativo = trim(utf8_decode($row[0]));
	$bc_dtnasc = $row[1];
	$bc_numpra = $row[2];
	unlink('barcodegen/codici/'.$bc_idanag.'.png');
	
	require_once('barcodegen/class/BCGColor.php');
	require_once('barcodegen/class/BCGDrawing.php');
	require_once('barcodegen/class/BCGcode93.barcode.php');
	require_once('barcodegen/class/BCGcode128.barcode.php');

	$colorFront = new BCGColor(0, 0, 0);
	$colorBack = new BCGColor(255, 255, 255);

	// Barcode Part
	//tipo del bar cod
	$code = new BCGcode128();
	$code->setScale(2);
	$code->setColor($colorFront, $colorBack);

	// questa è la variabile a cui devi passare la stringa con i dati dello scritto

	/*
	if ($_GET['idcentro'] == 94) { $string = $bc_idanag.'*'.substr($bc_nominativo,0,15).'*'.$bc_dtnasc; }
	if ($_GET['idcentro'] == 124) { $string = $bc_idanag.'*'.$bc_dtnasc; }
	*/

	$string = $bc_idanag.'*'.$bc_dtnasc;
	$code->parse($string);

	// Drawing Part
	$drawing = new BCGDrawing('barcodegen/codici/'.$bc_idanag.'.png', $colorBack);
	$drawing->setBarcode($code);
	$drawing->draw();

	// cambiare il formato del immagine se serve
	//header('Content-Type: image/png');
/*
	// procedura per lo scaricamento e il salvataggio del file
		$nomefile = 'barcode_'.$bc_idanag.'.png'; 
		header('Content-Type: image/png');
		header('Content-Disposition: attachment; filename='.$nomefile);
*/

	// utilizzare  il valore correlato al formato dell'immagine
	$drawing->finish(BCGDrawing::IMG_FORMAT_PNG);
	
	// procedura stampa PDF
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	//$pdf=new FPDF();
	$pdf = new FPDF('L','mm',array(85,32));
	//$pdf->Open();

	$pdf->SetTopMargin(2); 
	$pdf->SetLeftMargin(5); 
	$pdf->SetRightMargin(5); 

	$pdf->AddPage();
	$pdf->SetFont('arial','',9);
	$pdf->Cell(0,4,utf8_decode(trova_centro($_SESSION['idcentroop'])),0,1,'C');
	//$pdf->Cell(0,4,'prova',0,1,'C');
	$pdf->Cell(0,4,substr($bc_nominativo,0,40),0,1,'C');
	$pdf->Image('barcodegen/codici/'.$bc_idanag.'.png',8,11,70,15);

	$pdf->Output();
	exit();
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
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.css" rel="stylesheet">
 

<!--  <link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" /> -->

<SCRIPT Language="JavaScript">
function NuovaFinestra(fin_url)
{
desktop=window.open(fin_url, "nuova", "toolbar=no, location=no, status=no, menubar=no, scrollbars=yes, width=520, height=520, resizable=no");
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
			$nshow = 1;
			INCLUDE('include/sommario_nucleo.inc.php'); 
			?> 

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
                    <h1 class="h3 mb-4 text-gray-800">
					<div style="float: left; width: 75%;"><?php echo $intpagina; ?></div>
					<div style="float: right; width: 25%;"><?php echo $vis_allegati; ?></div>
					<div style="clear: both;"></div>
					</h1>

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
    <?php echo matriosca_js_validatore_cf(); ?>

</body>

</html>