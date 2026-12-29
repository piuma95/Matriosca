<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

$intpagina = 'Nucleo familiare di ';
$output = '';

$ashow_n = array(); $nshow_n = 1;
if (isset($_GET['nshow_n'])) { $nshow_n = filter_input (INPUT_GET, 'nshow_n', FILTER_SANITIZE_NUMBER_INT); }
for ($i=1;$i<=10;$i++) { if ($nshow_n == $i) { $ashow_n[$i] = 'show'; } else { $ashow_n[$i] = 'hide'; } }

$azione = 'scheda';
if (isset($_GET['azione'])) { $azione = htmlspecialchars($_GET['azione']); }
if (isset($_POST['azione'])) { $azione = htmlspecialchars($_POST['azione']); }
$idnucleo = 0;
if (isset($_GET['idnucleo'])) { $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idnucleo'])) { $idnucleo = filter_input (INPUT_POST, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
$idcentro = $_SESSION['idcentroop'];
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }

// presa in carico e chiusura pratica
$chiusa = 'N';
$sql = 'SELECT IN_CARICO_FINE, NUMPRA, IN_CARICO FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro; 
$dati = mysqli_query($conn, $sql);
$row = mysqli_fetch_row($dati);
$numpra = ''; if ($row[1]) { $numpra = $row[1]; }
if ($row[0] AND $row[0] < date('Ymd')) { $chiusa = 'S'; $data_chiusura = $row[0]; }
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
	$intpagina .= '<span style="color: red; font-weight: bold;">'.trova_titolare($idnucleo).'</span> - Dati di ascolto';
	if ($_SESSION['livop'] < 3)
	   { $intpagina .= '<div style="font-size: .6em;">Supporto del centro '.trova_centro($idcentro).' dal '.ctod($row[2]).'</div>'; }
	$intpagina .= '<div style="font-size: .6em;">ID Matriosca ['.strzero($idnucleo,6).'] ';
	if ($numpra) { $intpagina .= '- Pratica Centro di Ascolto : '.$numpra; }
	if ($domicilio) 
	   { $intpagina .= '<br>Domicilio : '.$domicilio; }
    else
	   { if ($residenza) { $intpagina .= '<br>Residenza : '.$residenza; } }
	if ($telefono) { $intpagina .= ' - Tel. : '.$telefono; }
	$intpagina .= ' [<a href="sch_condivisa.php?idnucleo='.$idnucleo.'">Dati condivisi</a>]';
	$intpagina .= '</div>';
	if ($chiusa == 'S') 
	   { 
        $intpagina .= '<div style="font-size: .8em; background-color: yellow;">Il supporto del Centro risulta chiuso in data <span style="color: red;">'.ctod($data_chiusura).'</span></div>';
	   }
	// fine intestazione
// costituzione nucleo titolare
$anucleo = array(); $amaggiorenni = array(); $adatafine = array(); $minorenne = date('Y') - 18; $aeta = array(); $donna_fc = 'N';
// titolare
$sql = 'SELECT t1.IDANAG, t2.DTNASC, t2.SESSO FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM like "T" AND t1.IDNUCLEO = '.$idnucleo;
$dati = mysqli_query($conn,$sql);    
$row = mysqli_fetch_row($dati); 
$anucleo[$row[0]] = 'T'; $aeta[$row[0]] = datediff("A",$row[1],date('Ymd'));
if ($row[2] == 'F') { $donna_fc = 'S'; }
// familiari
$nf = 0;
$sql = 'SELECT t1.IDANAG, t1.TIPOFAM, t2.DTNASC, t1.DATAFINE, t2.SESSO FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM not like "T" AND t1.IDNUCLEO = '.$idnucleo.' ORDER BY t1.TIPOFAM';
$dati = mysqli_query($conn,$sql); 
if (mysqli_num_rows($dati) > 0)
   { 
	while ($row = mysqli_fetch_row($dati)) 
	 { 
	  $anucleo[$row[0]] = $row[1]; $adatafine[$row[0]] = $row[3]; if (!$row[3]) { $nf++; }
	  if (intval(substr($row[2],0,4)) < $minorenne) 
	     { $amaggiorenni[] = $row[0]; if ($row[4] == 'F') { $donna_fc = 'S'; } }
	  $aeta[$row[0]] = datediff("A",$row[2],date('Ymd'));
	 } 
   }
//   

if ($azione == 'scheda')
   { 
    //// DATI GENERALI
	$dataagg = ''; $statociv = ''; $mamma = ''; $dataparto = ''; $isee_scad = date('Y'); $isee = ''; $patrimonio = 0;
	//$sql = 'SELECT t1.* FROM ca3_scheda_main as t1 LEFT JOIN ca3_scheda_main as t2 ON (t1.IDNUCLEO=t2.IDNUCLEO AND t1.IDCENTRO=t2.IDCENTRO AND t1.IDSCHEDA < t2.IDSCHEDA) WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' AND t2.IDSCHEDA IS NULL';
	$sql = 'SELECT t1.* FROM ca3_scheda_main as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.IDSCHEDA DESC';
	$dati = mysqli_query($conn,$sql); $nr = mysqli_num_rows($dati);
	if ($nr == 0) { $avviso = 'Dati non presenti'; $dataagg = ''; }
	if ($nr > 0)
	   {
		$row = mysqli_fetch_assoc($dati);
		$idscheda = $row['IDSCHEDA']; $dataagg = $row['DATAAGG']; 
		$statociv = $row['STATO']; $mamma = $row['MAMMA']; $dataparto = $row['DATAPARTO']; 
		if ($row['ISEE_SCAD']) { $isee_scad = $row['ISEE_SCAD']; }
		if (isset($row['ISEE'])) { $isee = $row['ISEE']; }
		$patrimonio = $row['PATRIMONIO'];
		$avviso = 'Ultimo aggiornamento il '.ctod($dataagg);
	   }
	//
	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<a href="#collapse01" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse01">';
	$output .= '<h5 class="m-0 font-weight-bold text-primary">Dati generali</h5>';
	// avvisi
	$output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
	$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Stato civile, ISEE e patrimonio, donne in gravidanza</div>';
	//
	$output .= '</a>';
	$output .= '<div class="collapse '.$ashow_n[1].'" id="collapse01">';
	$output .= '<div class="card-body">';
		$output .= '<form method="post" action="?azione=salva_1">';
		$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	    $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
		$output .= '<tr style="">';
		$output .= '<td style="width: 20%; background-color: #ddd;">Stato civile titolare</td>';
		$output .= '<td style="width: 20%;">';
		$output .= '<select name="stato">';
		$output .= '<option></option>';
		foreach ($astatociv as $key => $val)
		 {
		  $str = ''; if ($statociv == $key) { $str = 'selected'; }
		  $output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>';
		 }
		$output .= '</select>';
		$output .= '</td>';
		$output .= '<td style="background-color: #ddd; width: 15%;">ISEE anno ';
		$output .= '<select name="isee_scad">';
		for ($anno=date('Y');$anno>=$isee_scad;$anno--)
		    {
			  $str = ''; if ($anno == $isee_scad) { $str = 'selected'; }
			  $output .= '<option '.$str.'>'.$anno.'</option>';
		    }
		$output .= '</select> €';
		$output .= '</td>';
		$output .= '<td style="width: 18%;">';
		$output .= '<input type="text" name="isee" value="'.$isee.'" style="width: 50%;">';
		$output .= '<span style="color: red; font-size: .9em; margin-left: 10px;">( es. 2536.45 )</span>';
		$output .= '</td>';
		$output .= '<td style="background-color: #ddd; width: 13%;">Patrimonio familiare €</td>';
		$output .= '<td style="width: 14%;">';
		$output .= '<input type="number" name="patrimonio" value="'.$patrimonio.'" style="width: 70%;">';
		$output .= '</td>';
		$output .= '</tr>';
		if ($donna_fc == 'S')
		   {
			$output .= '<tr style="border-top: solid 1px;">'; 
			$output .= '<td style="background-color: #ddd;">Donna in gravidanza nel nucleo</td>';
			$output .= '<td style="">';
			$str = ''; if ($mamma == 'S') { $str = 'checked'; }
			$output .= '<input type="checkbox" name="mamma" '.$str.'>';    
			$output .= '</td>';
			$output .= '<td style="background-color: #ddd;">Data presunta del parto</td>';
			$output .= '<td style=""><input type="date" name="dataparto" value="'.gma_new($dataparto).'" style="width: 80%;"></td>';
			$output .= '<td style="background-color: #ddd;" colspan="2"></td>';
			$output .= '</tr>';
		   }
		$output .= '</table>';
		if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N') 
		   {
			$output .= '<div style="margin-top: 5px;">';
			if ($nr > 1)
			   {
				$output .= '<div style="float: right;">';
				$output .= '<a href="sch_ascolto_storico.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&item=1">Visualizza dati storici</a>';
				$output .= '</div>'; 
			   }
			if ($dataagg == date('Ymd')) 
			   { 
		        $output .= '<input type="submit" name="annulla_1" value="Annulla e ripristina i dati precedenti" style="margin-left: 5px;" />';
				$output .= '<div style="color: red; font-size: .8em; font-style: italic; margin: 5px 0 0 5px; line-height: 1em;">';
				$output .= 'Nel caso avessi sbagliato a digitare, grazie a questo pulsante,<br>e solo nella giornata di oggi, puoi ripristinare la situazione precedente.';
				$output .= '</div>';
				$output .= '<input type="hidden" name="idscheda" value="'.$idscheda.'">';
			   } else { $output .= '<input type="submit" name="conferma_1" value="Conferma e salva i nuovi dati" />'; }
			$output .= '</div>'; 
		   }
		$output .= '</form>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';

	//// ISTRUZIONE ABILITA'
    $sql = 'SELECT max(t1.DATAAGG) FROM ca3_scheda_skill as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro;
	$dati = mysqli_query($conn,$sql); 
	$row = mysqli_fetch_row($dati);
	if ($row[0]) { $avviso = 'Ultimo aggiornamento il '.ctod($row[0]); } else { $avviso = 'Dati non presenti'; }
	// trovato ultimo aggiornamento
	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<a href="#collapse02" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse02">';
	$output .= '<h5 class="m-0 font-weight-bold text-primary">Istruzione e abilit&agrave;</h5>';
	// avvisi
	$output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
	$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Titolo di studio, formazione, patente guida, conoscenza lingue e PC (per titolare e maggiorenni)</div>';
	//
	$output .= '</a>';
	$output .= '<div class="collapse '.$ashow_n[2].'" id="collapse02">';
	$output .= '<div class="card-body">';
	$output .= '<form method="post" action="?azione=salva_2">';
	$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	foreach ($anucleo as $idanag => $tipofam)
	 {
	  if ($tipofam == 'T' OR in_array($idanag,$amaggiorenni))
	     {
		  $avviso = ''; $idanag_chr = strzero($idanag,6);
		  $titstu = ''; $patente = ''; $formazione = ''; $auto = 'N'; $office = 'N'; $lingue = ''; $altro = '';
		  $sql = 'SELECT t1.* FROM ca3_scheda_skill as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDANAG = '.$idanag.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.IDSKILL DESC';
		  $dati = mysqli_query($conn,$sql); $nr = mysqli_num_rows($dati);
		  if ($nr == 0) { $avviso = 'Dati non presenti'; $dataagg = ''; }
		  if ($nr > 0)
			 {
			  $row = mysqli_fetch_assoc($dati);
			  $idskill = $row['IDSKILL']; 
			  $titstu = $row['TITSTU']; $titstu_ric = $row['TITSTU_RIC']; $patente = $row['PATENTE']; $formazione = $row['FORMAZIONE'];
			  $auto = $row['AUTO']; $office = $row['OFFICE']; $lingue = $row['LINGUE']; $altro = $row['ALTRO'];
			  $dataagg = $row['DATAAGG']; $avviso = 'Ultimo aggiornamento il '.ctod($dataagg); 
			 }
		  if ($nr > 1)
			 {
			  $avviso .= ' - <a href="sch_ascolto_storico.php?idanag='.$idanag.'&idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&item=2">Visualizza dati storici</a>';
			 }
		  $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
		  $output .= '<tr bgcolor="#dddddd"><td valign="top" colspan="6" style="font-size: 1.1em; font-weight: bold;">';
		  $output .= trova_familiare($idanag).' - '.$atipoosp[$tipofam];
		  $output .= ' - <span style="color: red;">Anni '.$aeta[$idanag].'</span>';
		  if (!empty($adatafine[$idanag])) 
		     { $output .= ' - <span style="color: red;">Lascia il nucleo il '.ctod($adatafine[$idanag]).'</span>'; }
		  $output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic; font-weight: normal;">'.$avviso.'</span>';
		  $output .= '</td></tr>'; 
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="width: 15%; background-color: #ddd;">Titolo di studio</td>';
			$output .= '<td style="width: 25%;">';
			$output .= '<select name="titstu_'.$idanag_chr.'" style="width: 100%;">';
			$output .= '<option></option>';
			foreach ($atitstu as $key => $val)
			 {
			  $str = ''; if ($titstu == $key) { $str = 'selected'; }
			  $output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>';
			 }
			$output .= '</select>';
			$output .= '</td>';
			$output .= '<td style="" colspan="2">';
			$str = ''; if ($titstu_ric == 'N') { $str = 'checked'; }
			$output .= '<input type="checkbox" name="titstu_ric_'.$idanag_chr.'" '.$str.' style="margin-right: 10px;">';
			$output .= 'titolo <span style="color: red;"><b>NON</b></span> riconosciuto in Italia';
			$output .= '</td>';
			$output .= '<td style="background-color: #ddd; width: 15%;">Conoscenza PC/Office</td>';
			$output .= '<td style="width: 20%;">';
			foreach ($asino as $key => $val)
			 {
			  $str = ''; if ($key == $office) { $str = 'checked'; }
			  $output .= '<input type="radio" name="office_'.$idanag_chr.'" value="'.$key.'" '.$str.'> '.$val.'&nbsp;&nbsp;&nbsp;&nbsp;';
			 }
			$output .= '</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="background-color: #ddd; width: 15%;">Altra formazione</td>';
			$output .= '<td style="width: 35%;" colspan="2">';
			$output .= '<input type="text" name="formazione_'.$idanag_chr.'" value="'.$formazione.'" style="width: 100%;">';
			$output .= '</td>';
			$output .= '<td style="background-color: #ddd; width: 15%;">Conoscenza lingue</td>';
			$output .= '<td style="width: 35%;" colspan="2">';
			$output .= '<input type="text" name="lingue_'.$idanag_chr.'" value="'.$lingue.'" style="width: 100%;">';
			$output .= '</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="background-color: #ddd;">Possesso auto</td>';
			$output .= '<td style="">';
			foreach ($asino as $key => $val)
			 {
			  $str = ''; if ($key == $auto) { $str = 'checked'; }
			  $output .= '<input type="radio" name="auto_'.$idanag_chr.'" value="'.$key.'" '.$str.'> '.$val.'&nbsp;&nbsp;&nbsp;&nbsp;';
			 }
			$output .= '</td>';
			$output .= '<td style="width: 15%; background-color: #ddd;">Patente di guida</td>';
			$output .= '<td style="">';
			$output .= '<select name="patente_'.$idanag_chr.'">';
			$output .= '<option></option>';
			foreach ($apatente as $val)
			 {
			  $str = ''; if ($patente == $val) { $str = 'selected'; }
			  $output .= '<option '.$str.'>'.$val.'</option>';
			 }
			$output .= '</select>';
			$output .= '</td>';
			$output .= '<td style="background-color: #ddd;" colspan="2"></td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="background-color: #ddd; vertical-align: top;" colspan="6">';
			$output .= 'Altre abilit&agrave;';
			$output .= '<span style="color: blue; margin-left: 5px; font-style: italic;">( es. saper cucinare, fare lavoretti sartoriali e/o di rammendo, arrangiarsi nelle manutenzioni ordinarie casalinghe, lavorare il legno, decorare le pareti, ecc. )</span>';
			$output .= '</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="" colspan="6">';
			$output .= '<textarea name="altro_'.$idanag_chr.'" style="width: 100%; height: 50px;">'.$altro.'</textarea>';
			$output .= '</td>';
			$output .= '</tr>';
		  $output .= '</table>'; 
		  
		$output .= '<div style="margin-top: 5px; border-bottom: solid red; padding-bottom: 10px; ">';
		if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N' AND empty($adatafine[$idanag])) 
		   {
			if ($dataagg == date('Ymd')) 
			   { 
		        $output .= '<input type="submit" name="annulla_2" value="Annulla e ripristina i dati precedenti" style="margin-left: 5px;" />';
				$output .= '<div style="color: red; font-size: .8em; font-style: italic; margin: 5px 0 0 5px; line-height: 1em;">';
				$output .= 'Nel caso avessi sbagliato a digitare, grazie a questo pulsante,<br>e solo nella giornata di oggi, puoi ripristinare la situazione precedente.';
				$output .= '</div>';
				$output .= '<input type="hidden" name="idskill" value="'.$idskill.'">';
			   } else { $output .= '<input type="submit" name="conferma_2_'.$idanag_chr.'" value="Conferma e salva i nuovi dati" />'; }
		   }
		$output .= '</div>'; 
		 }
	 }
	$output .= '</form>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
	
	//// SITUAZIONE LAVORATIVA
    $sql = 'SELECT max(t1.DATAAGG) FROM ca3_scheda_lavoro as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro;
	$dati = mysqli_query($conn,$sql); 
	$row = mysqli_fetch_row($dati);
	if ($row[0]) { $avviso = 'Ultimo aggiornamento il '.ctod($row[0]); } else { $avviso = 'Dati non presenti'; }
	// trovato ultimo aggiornamento
	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<a href="#collapse03" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse03">';
	$output .= '<h5 class="m-0 font-weight-bold text-primary">Situazione lavorativa</h5>';
	// avvisi
	$output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
	$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Occupazione, disoccupazione, fine carriera, inabilit&agrave; al lavoro (per titolare e maggiorenni)</div>';
	//
	$output .= '</a>';
	$output .= '<div class="collapse '.$ashow_n[3].'" id="collapse03">';
	$output .= '<div class="card-body">';
	$output .= '<form method="post" action="?azione=salva_3">';
	$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	foreach ($anucleo as $idanag => $tipofam)
	 {
	  if ($tipofam == 'T' OR in_array($idanag,$amaggiorenni))
	     {
		  $avviso = ''; $idanag_chr = strzero($idanag,6);
		  $sitlav = ''; $lavoro_sigla = ''; $ore_lavoro = ''; $note = '';
		  $sql = 'SELECT t1.* FROM ca3_scheda_lavoro as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDANAG = '.$idanag.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.IDLAVORO DESC';
		  $dati = mysqli_query($conn,$sql); $nr = mysqli_num_rows($dati);
		  if ($nr == 0) { $avviso = 'Dati non presenti'; $dataagg = ''; }
		  if ($nr > 0)
			 {
			  $row = mysqli_fetch_assoc($dati);
			  $idlavoro = $row['IDLAVORO']; 
			  $sitlav = $row['SITLAV']; $lavoro_sigla = $row['LAVORO_SIGLA']; $ore_lavoro = $row['ORE_LAVORO']; $note = $row['NOTE'];
			  $dataagg = $row['DATAAGG']; $avviso = 'Ultimo aggiornamento il '.ctod($dataagg); 
			 }
		  if ($nr > 1)
			 {
			  $avviso .= ' - <a href="sch_ascolto_storico.php?idanag='.$idanag.'&idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&item=3">Visualizza dati storici</a>';
			 }
		  $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
		  $output .= '<tr bgcolor="#dddddd"><td valign="top" colspan="6" style="font-size: 1.1em; font-weight: bold;">';
		  $output .= trova_familiare($idanag).' - '.$atipoosp[$tipofam];
		  $output .= ' - <span style="color: red;">Anni '.$aeta[$idanag].'</span>';
		  if (!empty($adatafine[$idanag])) 
		     { $output .= ' - <span style="color: red;">Lascia il nucleo il '.ctod($adatafine[$idanag]).'</span>'; }
		  $output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic; font-weight: normal;">'.$avviso.'</span>';
		  $output .= '</td></tr>'; 
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="width: 33%; vertical-align: top;" colspan="2">';
			foreach ($asitlav as $key => $val)
			 {
			  if (substr($key,0,1) == 'D')
			     {
			      $str = ''; if ($sitlav == $key) { $str = 'checked'; }
			      $output .= '<input type="radio" name="sitlav_'.$idanag_chr.'" value="'.$key.'" '.$str.'> '.$val.'<br>';
				 }
			 }
			if (substr($sitlav,0,1) == 'A' or substr($sitlav,0,1) == 'D')
			   {
				$output .= '<div style="margin-top: 20px;">';
				$output .= '<a href="sch_ascolto_lavoro.php?idlavoro='.$idlavoro.'">Approfondimento situazione lavorativa</a>';
				$output .= '</div>';
			   }
			$output .= '</td>';
			$output .= '<td style="width: 33%; vertical-align: top;">';
			foreach ($asitlav as $key => $val)
			 {
			  if (substr($key,0,1) == 'A')
			     {
			      $str = ''; if ($sitlav == $key) { $str = 'checked'; }
			      $output .= '<input type="radio" name="sitlav_'.$idanag_chr.'" value="'.$key.'" '.$str.'> '.$val.'<br>';
				 }
			 }
			$output .= '</td>';
			$output .= '<td style="width: 33%; vertical-align: top;">';
			foreach ($asitlav as $key => $val)
			 {
			  if (substr($key,0,1) == 'B' or substr($key,0,1) == 'C')
			     {
			      $str = ''; if ($sitlav == $key) { $str = 'checked'; }
			      $output .= '<input type="radio" name="sitlav_'.$idanag_chr.'" value="'.$key.'" '.$str.'> '.$val.'<br>';
				 }
			 }
			$output .= '</td>';
			$output .= '</tr>';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="background-color: #ddd; width: 15%;">Annotazioni</td>';
			$output .= '<td colspan="3">';
			$output .= '<textarea name="note_'.$idanag_chr.'" style="width: 100%; height: 50px;">'.$note.'</textarea>';
			$output .= '</td>';
			$output .= '</tr>';
		  $output .= '</table>'; 
		  
		$output .= '<div style="margin-top: 5px; border-bottom: solid red; padding-bottom: 10px; ">';
		if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N' AND empty($adatafine[$idanag])) 
		   {
			if ($dataagg == date('Ymd')) 
			   { 
		        $output .= '<input type="submit" name="annulla_3" value="Annulla e ripristina i dati precedenti" style="margin-left: 5px;" />';
				$output .= '<div style="color: red; font-size: .8em; font-style: italic; margin: 5px 0 0 5px; line-height: 1em;">';
				$output .= 'Nel caso avessi sbagliato a digitare, grazie a questo pulsante,<br>e solo nella giornata di oggi, puoi ripristinare la situazione precedente.';
				$output .= '</div>';
				$output .= '<input type="hidden" name="idlavoro" value="'.$idlavoro.'">';
			   } else { $output .= '<input type="submit" name="conferma_3_'.$idanag_chr.'" value="Conferma e salva i nuovi dati" />'; }
		   }
		$output .= '</div>'; 
		 }
	 }
	$output .= '</form>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
	
	//// CITTADINANZA
    $sql = 'SELECT max(t1.DATAAGG) FROM ca3_scheda_rete as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro;
	$dati = mysqli_query($conn,$sql); 
	$row = mysqli_fetch_row($dati);
	if ($row[0]) { $avviso = 'Ultimo aggiornamento il '.ctod($row[0]); } else { $avviso = 'Dati non presenti'; }
	// trovato ultimo aggiornamento
	$output .= '<a name="pos4"></a>';
	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<a href="#collapse04" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse04">';
	$output .= '<h5 class="m-0 font-weight-bold text-primary">Diritti fondamentali e di cittadinanza</h5>';
	// avvisi
	$output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
	$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Rete di aiuti pubblici e del privato sociale, progetti di accompagnamento</div>';
	//
	$output .= '</a>';
	$output .= '<div class="collapse '.$ashow_n[4].'" id="collapse04">';
	$output .= '<div class="card-body">';
	$output .= '<form method="post" action="?azione=salva_4">';
	$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	foreach ($anucleo as $idanag => $tipofam)
	 {
	  $avviso = ''; $idanag_chr = strzero($idanag,6);
	  $rete = ''; $rete_alt = ''; $rete_stato = ''; $rete_progetto = ''; $note = '';
	  $sql = 'SELECT t1.* FROM ca3_scheda_rete as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDANAG = '.$idanag.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY RETE DESC';
	  $dati = mysqli_query($conn,$sql); $nr = mysqli_num_rows($dati);
	  $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
	  $output .= '<tr bgcolor="#dddddd"><td valign="top" colspan="6" style="font-size: 1.1em; font-weight: bold;">';
	  $output .= trova_familiare($idanag).' - '.$atipoosp[$tipofam];
	  $output .= ' - <span style="color: red;">Anni '.$aeta[$idanag].'</span>';
	  if (!empty($adatafine[$idanag])) 
		 { $output .= ' - <span style="color: red;">Lascia il nucleo il '.ctod($adatafine[$idanag]).'</span>'; }
	  $output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic; font-weight: normal;">'.$avviso.'</span>';
	  $output .= '</td></tr>'; 
	  if ($nr > 0) 
		 {
		  while ($row = mysqli_fetch_assoc($dati))
		   {
		    $idscheda_rete = $row['IDSCHEDA_RETE']; $rete = $row['RETE']; 
		    $rete_alt = $row['RETE_ALT']; $rete_stato = $row['RETE_STATO'];
		    $rete_progetto = $row['RETE_PROGETTO']; $note = $row['NOTE']; 
		    $dataagg = $row['DATAAGG']; $avviso = 'Ultimo aggiornamento il '.ctod($dataagg); 
			$output .= '<input type="hidden" name="rete_'.$idanag_chr.'" value="'.$rete.'">';
			$output .= '<tr style="border-top: solid;">';
			$output .= '<td style="width: 25%; background-color: #ddd; font-weight: bold;">'.$arete[$rete].'</td>';
			if ($rete == 'ALT')
			   { 
       			$output .= '<td style="width: 25%;">';
				$output .= '<input type="text" name="rete_alt_'.$idanag_chr.'" value="'.$rete_alt.'" style="width: 100%;">'; 
				$output .= '</td>';
				$output .= '<td style="width: 25%;">';
				$output .= '<select name="rete_stato_'.$idanag_chr.'" style="width: 100%;">';
				$output .= '<option></option>';
				foreach ($arete_stato as $key => $val)
				 {
				  $str = ''; if ($rete_stato == $key) { $str = 'selected'; }
				  $output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>';
				 }
				$output .= '</select>';
				$output .= '</td>';
				$output .= '<td style="width: 20%;">';
				$output .= '<input type="text" name="note_'.$idanag_chr.'" value="'.$note.'" style="width: 100%;">';
				$output .= '</td>';
		       }
			if ($rete == 'ACC')
			   { 
       			$output .= '<td style="width: 25%;">';
		        $output .= '<input type="text" name="rete_progetto_'.$idanag_chr.'" value="'.$rete_progetto.'" style="width: 100%;">'; 
				$output .= '</td>';
				$output .= '<td style="width: 25%;">';
				$output .= '<select name="rete_stato_'.$idanag_chr.'" style="width: 100%;">';
				$output .= '<option></option>';
				foreach ($arete_stato as $key => $val)
				 {
				  $str = ''; if ($rete_stato == $key) { $str = 'selected'; }
				  $output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>';
				 }
				$output .= '</select>';
				$output .= '</td>';
				$output .= '<td style="width: 20%;">';
				$output .= '<input type="text" name="note_'.$idanag_chr.'" value="'.$note.'" style="width: 100%;">';
				$output .= '</td>';
			   }
			if (strlen($rete) == 1)
			   { 
				$output .= '<td style="width: 25%;">';
				$output .= '<select name="rete_stato_'.$idanag_chr.'" style="width: 100%;">';
				$output .= '<option></option>';
				foreach ($arete_stato as $key => $val)
				 {
				  $str = ''; if ($rete_stato == $key) { $str = 'selected'; }
				  $output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>';
				 }
				$output .= '</select>';
				$output .= '</td>';
				$output .= '<td style="width: 45%;" colspan="2">';
				$output .= '<input type="text" name="note_'.$idanag_chr.'" value="'.$note.'" style="width: 100%;">';
				$output .= '</td>';
			   }
			$output .= '<td style="width: 5%;">';
			$output.='<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella_4&idscheda_rete='.$idscheda_rete.'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
			$output .= '</td>';
			$output .= '</tr>';
		   }
		 }
	  if (empty($adatafine[$idanag])) 
	     {
		  $output .= '<tr style="border-top: solid;">'; 
		  $output .= '<td style="width: 25%; background-color: #ddd;">';
		  $output .= '<select name="new_rete_'.$idanag_chr.'" style="width: 100%;">';
		  $output .= '<option></option>';
		  foreach ($arete as $key => $val)
		   { $output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>'; }
		  $output .= '</select>';
		  $output .= '</td>';
		  $output .= '<td style="width: 25%;">';
		  $output .= '<select name="new_rete_stato_'.$idanag_chr.'" style="width: 100%;">';
		  $output .= '<option></option>';
		  foreach ($arete_stato as $key => $val)
			 {
			  $output .= '<option value="'.$key.'">'.$val.'</option>';
			 }
		  $output .= '</select>';
		  $output .= '</td>';
		  $output .= '<td style="width: 50%;" colspan="2">';
		  $output .= '<input type="text" name="new_note_'.$idanag_chr.'" style="width: 100%;">';
		  $output .= '</td>';
		  $output .= '</tr>';
		 }
	  $output .= '</table>'; 

	  $output .= '<div style="margin-top: 5px; border-bottom: solid red; padding-bottom: 10px; ">';
	  if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N' AND empty($adatafine[$idanag])) 
		   {
			$output .= '<input type="submit" name="conferma_4_'.$idanag_chr.'" value="Conferma e salva i nuovi dati" />';
		   }
	  $output .= '</div>'; 
	 }
	$output .= '</form>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
	
	//// RISORSE ECONOMICHE
    $sql = 'SELECT max(t1.DATAAGG), t1.ANNO FROM ca3_bilancio_familiare as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' GROUP BY ANNO';
	$dati = mysqli_query($conn,$sql); $nr = mysqli_num_rows($dati); $aannobil = array();
	if ($nr == 0) { $avviso = 'Dati non presenti'; }
	if ($nr > 0) 
	   { 
        while ($row = mysqli_fetch_row($dati))
		 {
		  $avviso = 'Ultimo aggiornamento il '.ctod($row[0]);
		  $aannobil[] = $row[1];
		 }
		rsort($aannobil);
	   }
	// trovato ultimo aggiornamento e elenco anni
	$output .= '<a name="pos5"></a>';
	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<a href="#collapse05" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse05">';
	$output .= '<h5 class="m-0 font-weight-bold text-primary">Risorse economiche</h5>';
	// avvisi
	$output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
	$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Bilancio familiare, stima annuale di entrate e uscite economiche, sussidi e welfare</div>';
	//
	$output .= '</a>';
	$output .= '<div class="collapse '.$ashow_n[5].'" id="collapse05">';
	$output .= '<div class="card-body">';
	// anno corrente
	$anno = date('Y');
	$output .= '<div class="card shadow mb-12" style="margin-top:5px;">';
	$output .= '<a href="#collapse_'.$anno.'" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse_'.$anno.'" style="font-weight: bold; color: red;">';
	$output .= 'Stima anno '.$anno;
	$output .= '</a>';
	$output .= '<div class="collapse show" id="collapse_'.$anno.'">';
	$output .= '<div class="card-body">';
	$output .= '<form method="post" action="?azione=salva_5">';
	$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	$output .= '<input type="hidden" name="anno" value="'.$anno.'">';
	$output .= '<div style="float: left; width: 64%;">'; // tabella sinistra entrate
	$sql = 'SELECT TIPO_REDDITO, EURO, DATA1, DATA2, IDANAG, IDBILFAM FROM ca3_bilancio_familiare WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' AND ANNO like "'.$anno.'" AND TIPO_REDDITO IS NOT NULL';
	$dati = mysqli_query($conn,$sql); $nr = mysqli_num_rows($dati);
	$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin: 0 0 15px 0;" cellpadding="6">';
	$output .= '<tr><td style="width: 100%; font-weight: bold; background-color: #ddd;" colspan="4">Entrate</td></tr>';
	$e = 0;
	if ($nr > 0)
	   {
		while ($row = mysqli_fetch_row($dati))
		 {
		  $e++;
		  $idbilfam = $row[5]; $idbilfam_chr = strzero($idbilfam,6);
		  $output .= '<tr style="border-top: solid 1px;">';
		  $output .= '<td style="width: 35%; vertical-align: top;">';
		  $output .= '<select name="tipo_reddito_'.$idbilfam_chr.'" style="width: 100%;">';
		  $output .= '<option></option>';
		  foreach ($areddito26 as $key => $val)
		   { 
			$str = ''; if ($key == $row[0]) { $str = 'selected'; }
	        $color = ''; if (is_numeric($key)) { $str = 'disabled'; $color = 'background-color: #FFDAB9; font-weight: bold;'; }
			$output .= '<option value="'.$key.'" '.$str.' style="'.$color.'">'.$val.'</option>'; 
		   }
		  $output .= '</select>';
		  $output .= '</td>';
		  $output .= '<td style="width: 15%; vertical-align: top;">';
		  $output .= '&euro; <input type="text" name="euro_e_'.$idbilfam_chr.'" value="'.$row[1].'" style="width: 70%;">';
		  $output .= '</td>';
		  $output .= '<td style="width: 20%;">';
		  if (!$row[2]) { $data1 = $anno.'0101'; } else { $data1 = $row[2]; }
		  if (!$row[3]) { $data2 = $anno.'1231'; } else { $data2 = $row[3]; }
		  $output .= '<input type="date" name="data1_'.$idbilfam_chr.'" value="'.gma_new($data1).'" style="width: 100%;">';
		  $output .= '<br>';
		  $output .= '<input type="date" name="data2_'.$idbilfam_chr.'" value="'.gma_new($data2).'" style="width: 100%;">';
		  $output .= '</td>';
		  $output .= '<td style="width: 30%; vertical-align: top; text-align: right;">';
		  $output .= '<select name="idanag_'.$idbilfam_chr.'" style="width: 100%;">';
		  foreach ($anucleo as $idanag => $val)
		   { 
			$str = ''; if ($idanag == $row[4]) { $str = 'selected'; }
			$output .= '<option value="'.$idanag.'" '.$str.'>'.trova_familiare($idanag).'</option>'; 
		   }
		  $output .= '</select>';
			if ($_SESSION['livop'] == 3 AND $chiusa == 'N')
			   {
				$output .= '<div style="margin-top: 5px;">';
				$output .= '<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella_5&idbilfam='.$idbilfam.'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
				$output .= '</div>';
			   } 
		  $output .= '</td>';
		  $output .= '</tr>';
		 }
	   }
	// nuovi
	$output .= '<tr style="border-top: solid 1px;">';
	$output .= '<td style="width: 35%; vertical-align: top;">';
	$output .= '<select name="new_tipo_reddito" style="width: 100%;">';
	$output .= '<option></option>';
	foreach ($areddito26 as $key => $val)
	   { 
		$str = ''; $color = ''; if (is_numeric($key)) { $str = 'disabled'; $color = 'background-color: #FFDAB9; font-weight: bold;'; }
		$output .= '<option style="'.$color.'" value="'.$key.'" '.$str.'>'.$val.'</option>'; 
	   }
	$output .= '</select>';
	$output .= '</td>';
	$output .= '<td style="width: 15%; vertical-align: top;">';
	$output .= '&euro; <input type="text" name="euro_e_new" style="width: 70%;">';
	$output .= '</td>';
	$output .= '<td style="width: 20%;">';
	$data1 = $anno.'0101'; $data2 = $anno.'1231'; 
	$output .= '<input type="date" name="data1_new" value="'.gma_new($data1).'" style="width: 100%;">';
	$output .= '<br>';
	$output .= '<input type="date" name="data2_new" value="'.gma_new($data2).'" style="width: 100%;">';
	$output .= '</td>';
	$output .= '<td style="width: 30%; vertical-align: top;">'; 
	$output .= '<select name="idanag_new" style="width: 100%;">';
	foreach ($anucleo as $idanag => $val)
	   { 
		$output .= '<option value="'.$idanag.'">'.trova_familiare($idanag).'</option>'; 
	   }
	$output .= '</select>';
	$output .= '</td>';
	$output .= '</tr>';
	// fine nuovi
	$output .= '</table>';
	$output .= '</div>';
	$output .= '<div style="float: right; width: 35%;">'; // tabella destra uscite
	$sql = 'SELECT TIPO_SPESA, EURO, IDBILFAM FROM ca3_bilancio_familiare WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' AND ANNO like "'.$anno.'" AND TIPO_SPESA IS NOT NULL';
	$dati = mysqli_query($conn,$sql); $nr = mysqli_num_rows($dati);
	$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin: 0 0 15px 0;" cellpadding="6">';
	$output .= '<tr><td style="width: 100%; font-weight: bold; background-color: #ddd;" colspan="4">Uscite MENSILI</td></tr>';
	$u = 0; $notazione = '';
	if ($nr > 0)
	   {
		while ($row = mysqli_fetch_row($dati))
		 {
		  if ($row[1] > 1000) 
		     { 
		      $eccesso = 'background-color: red;'; 
			  $notazione = '<div style="color: red;">*** in rosso le cifre da verificare</div>'; 
			 } else { $eccesso = ''; }
		  $u++;
		  $idbilfam = $row[2]; $idbilfam_chr = strzero($idbilfam,6);
		  $output .= '<tr style="border-top: solid 1px;">';
		  $output .= '<td style="width: 70%; vertical-align: top;">';
		  $output .= '<select name="tipo_spesa_'.$idbilfam_chr.'" style="width: 100%;">';
		  $output .= '<option></option>';
		  foreach ($atipo_spesa as $key => $val)
		   { 
			$str = ''; if ($key == $row[0]) { $str = 'selected'; }
			$output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>'; 
		   }
		  $output .= '</select>';
		  $output .= '</td>';
		  $output .= '<td style="width: 25%; vertical-align: top;">';
		  $output .= '&euro; <input type="text" name="euro_u_'.$idbilfam_chr.'" value="'.$row[1].'" style="width: 70%; '.$eccesso.'">';
		  $output .= '</td>';
		  $output .= '<td style="width: 5%; vertical-align: top;">';
			if ($_SESSION['livop'] == 3 AND $chiusa == 'N')
			   {
				$output .= '<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella_5&idbilfam='.$idbilfam.'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
			   } 

		  $output .= '</td>';
		  $output .= '</tr>';
		 }
	   }
	// nuovi
	for ($i=$u;$i<=8;$i++)
	   {
		$output .= '<tr style="border-top: solid 1px;">';
		$output .= '<td style="width: 75%; vertical-align: top;">';
		$output .= '<select name="new_tipo_spesa_'.$i.'" style="width: 100%;">';
		$output .= '<option></option>';
		foreach ($atipo_spesa as $key => $val)
		   { 
			$output .= '<option value="'.$key.'">'.$val.'</option>'; 
		   }
		$output .= '</select>';
		$output .= '</td>';
		$output .= '<td style="width: 25%; vertical-align: top;">';
		$output .= '&euro; <input type="text" name="new_euro_u_'.$i.'" style="width: 70%;">';
		$output .= '</td>';
		$output .= '</tr>';
	   }
	// fine nuovi
	$output .= '</table>';
	if ($notazione) { $output .= $notazione; }
	$output .= '</div>';
	  $output .= '<div style="margin-top: 5px; clear: both;">';
	  if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N') 
		   {
			$output .= '<input type="submit" name="conferma_5" value="Conferma e salva i nuovi dati" />';
		   }
	  $output .= '</div>'; 
	$output .= '</form>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
	// anni fino al 2022
	foreach ($aannobil as $anno)
	    {
		 if ($anno != date('Y'))
		   {
			$output .= '<div class="card shadow mb-12" style="margin-top:5px;">';
			$output .= '<a href="#collapse_'.$anno.'" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse_'.$anno.'" style="font-weight: bold; color: red;">';
			$output .= 'Stima anno '.$anno;
			$output .= '</a>';
			$output .= '<div class="collapse hide" id="collapse_'.$anno.'">';
			$output .= '<div class="card-body">';
			$output .= '<div style="float: left; width: 64%;">'; // tabella sinistra entrate
			$sql = 'SELECT TIPO_REDDITO, EURO, DATA1, DATA2, IDANAG FROM ca3_bilancio_familiare WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' AND ANNO like "'.$anno.'" AND TIPO_REDDITO IS NOT NULL';
			$dati = mysqli_query($conn,$sql); $nr = mysqli_num_rows($dati);
			$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin: 0 0 15px 0;" cellpadding="6">';
			$output .= '<tr><td style="width: 100%; font-weight: bold; background-color: #ddd;" colspan="4">Entrate</td></tr>';
			if ($nr > 0)
			   {
				while ($row = mysqli_fetch_row($dati))
				 {
				  $output .= '<tr style="border-top: solid 1px;">';
				  $output .= '<td style="width: 35%; vertical-align: top;">'.$areddito26[$row[0]].'</td>';
				  $output .= '<td style="width: 15%; vertical-align: top;">&euro; '.$row[1].'</td>';
				  if (!$row[2]) { $data1 = $anno.'0101'; } else { $data1 = $row[2]; }
				  if (!$row[3]) { $data2 = $anno.'1231'; } else { $data2 = $row[3]; }
				  $output .= '<td style="width: 20%;">'.ctod($data1).'<br>'.ctod($data2).'</td>';
				  $output .= '<td style="width: 30%; vertical-align: top;">'.trova_familiare($row[4]).'</td>';
				  $output .= '</tr>';
				 }
			   }
			$output .= '</table>';
			$output .= '</div>';
			$output .= '<div style="float: right; width: 35%;">'; // tabella destra uscite
			$sql = 'SELECT TIPO_SPESA, EURO FROM ca3_bilancio_familiare WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' AND ANNO like "'.$anno.'" AND TIPO_SPESA IS NOT NULL';
			$dati = mysqli_query($conn,$sql); $nr = mysqli_num_rows($dati);
			$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin: 0 0 15px 0;" cellpadding="6">';
			$output .= '<tr><td style="width: 100%; font-weight: bold; background-color: #ddd;" colspan="4">Uscite</td></tr>';
			if ($nr > 0)
			   {
				while ($row = mysqli_fetch_row($dati))
				 {
				  $output .= '<tr style="border-top: solid 1px;">';
				  $output .= '<td style="width: 75%; vertical-align: top;">'.$atipo_spesa[$row[0]].'</td>';
				  $output .= '<td style="width: 25%; vertical-align: top;">&euro; '.$row[1].'</td>';
				  $output .= '</tr>';
				 }
			   }
			
			$output .= '</table>';
			$output .= '</div>';
			$output .= '</form>';
			$output .= '</div>';
			$output .= '</div>';
			$output .= '</div>';
           }
		}
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
	
	//// SALUTE BENESSERE PSICOFISICO
    $sql = 'SELECT max(t1.DATAAGG) FROM ca3_scheda_salute as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro; 
	$dati = mysqli_query($conn,$sql); 
	$row = mysqli_fetch_row($dati);
	if ($row[0]) { $avviso = 'Ultimo aggiornamento il '.ctod($row[0]); } else { $avviso = 'Dati non presenti'; }
	// trovato ultimo aggiornamento
	$output .= '<a name="pos6"></a>';
	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<a href="#collapse06" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse06">';
	$output .= '<h5 class="m-0 font-weight-bold text-primary">Salute e benessere psicofisico</h5>';
	// avvisi
	$output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
	$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Disabilit&agrave; documentata e problematiche di salute certificate</div>';
	//
	$output .= '</a>';
	$output .= '<div class="collapse '.$ashow_n[6].'" id="collapse06">';
	$output .= '<div class="card-body">';
	$output .= '<form method="post" action="?azione=salva_6">';
	$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	foreach ($anucleo as $idanag => $tipofam)
	 {
	  $avviso = ''; $idanag_chr = strzero($idanag,6);
	  $stato_inv = 'N'; $perc_inv = 0; $tprob = ''; $note = '';
	  $sql = 'SELECT t1.* FROM ca3_scheda_salute as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDANAG = '.$idanag.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.IDSALUTE DESC';
	  $dati = mysqli_query($conn,$sql); $nr = mysqli_num_rows($dati);
	  if ($nr == 0) { $avviso = 'Dati non presenti'; $dataagg = ''; }
	  if ($nr > 0)
		 {
		  $row = mysqli_fetch_assoc($dati);
		  $idsalute = $row['IDSALUTE']; 
		  $stato_inv = $row['STATO_INV']; $perc_inv = $row['PERC_INV']; $tprob = $row['TPROB']; $note = $row['NOTE']; 
		  $dataagg = $row['DATAAGG']; $avviso = 'Ultimo aggiornamento il '.ctod($dataagg); 
		 }
	  if ($nr > 1)
		 {
		  $avviso .= ' - <a href="sch_ascolto_storico.php?idanag='.$idanag.'&idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&item=6">Visualizza dati storici</a>';
		 }
	  $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
	  $output .= '<tr bgcolor="#dddddd"><td valign="top" colspan="6" style="font-size: 1.1em; font-weight: bold;">';
	  $output .= trova_familiare($idanag).' - '.$atipoosp[$tipofam];
	  $output .= ' - <span style="color: red;">Anni '.$aeta[$idanag].'</span>';
	  if (!empty($adatafine[$idanag])) 
		 { $output .= ' - <span style="color: red;">Lascia il nucleo il '.ctod($adatafine[$idanag]).'</span>'; }
	  $output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic; font-weight: normal;">'.$avviso.'</span>';
	  $output .= '</td></tr>'; 
		$output .= '<tr style="border-top: solid;">';
		$output .= '<td style="width: 25%; background-color: #ddd;">Stato di disabilit&agrave; documentata</td>';
		$output .= '<td style="width: 10%;">';
		foreach ($asino as $key => $val)
		 {
		  $str = ''; if ($key == $stato_inv) { $str = 'checked'; }
		  $output .= '<input type="radio" name="stato_inv_'.$idanag_chr.'" value="'.$key.'" '.$str.'> '.$val.'&nbsp;&nbsp;&nbsp;&nbsp;';
		 }
		$output .= '</td>';
		$output .= '<td style="width: 15%; background-color: #ddd;">Percentuale di invalidit&agrave;</td>';
		$output .= '<td style="width: 10%;">';
		$output .= '<input type="number" name="perc_inv_'.$idanag_chr.'" value="'.$perc_inv.'" style="width: 80%;">';
		$output .= '</td>';
		$output .= '<td style="width: 40%; background-color: #ddd;"></td>';
		$output .= '</tr>';
		$output .= '<tr style="border-top: solid;">';
		$output .= '<td style="background-color: #ddd; vertical-align: top;">Problematiche certificate</td>';
		$output .= '<td style=""colspan="4">';
			$output .= '<table style="width: 100%; margin-top: 5px;">';
			$c = 3;
			foreach ($atprob as $key => $val)
			 {
			  if ($c == 3) { $output .= '<tr>'; $c = 0; }
			  $str = ''; $bg = '#ffffff'; 
			  if (strstr($tprob,$key)) { $str = 'checked'; $bg = 'yellow'; }
			  $output .= '<td style="width: 33%; background-color: '.$bg.';">';
			  $output .= '<input type="checkbox" name="tprob_'.$idanag_chr.'_'.$key.'" '.$str.'> '.$val;
			  $output .= '</td>';
			  $c++;
			 }
			$output .= '</table>'; 
		$output .= '</td>';
		$output .= '</tr>';
		$output .= '<tr style="border-top: solid;">';
		$output .= '<td style="background-color: #ddd; vertical-align: top;">Annotazioni</td>';
		$output .= '<td style="" colspan="4">';
		$output .= '<textarea name="note_'.$idanag_chr.'" style="width: 100%; height: 50px;">'.$note.'</textarea>';
		$output .= '</td>';
		$output .= '</tr>';
	  $output .= '</table>'; 
	  
	  $output .= '<div style="margin-top: 5px; border-bottom: solid red; padding-bottom: 10px; ">';
	  if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N' AND empty($adatafine[$idanag])) 
		 {
		  if ($dataagg == date('Ymd')) 
			 { 
			  $output .= '<input type="submit" name="annulla_6" value="Annulla e ripristina i dati precedenti" style="margin-left: 5px;" />';
				$output .= '<div style="color: red; font-size: .8em; font-style: italic; margin: 5px 0 0 5px; line-height: 1em;">';
				$output .= 'Nel caso avessi sbagliato a digitare, grazie a questo pulsante,<br>e solo nella giornata di oggi, puoi ripristinare la situazione precedente.';
				$output .= '</div>';
			  $output .= '<input type="hidden" name="idsalute" value="'.$idsalute.'">';
			 } else { $output .= '<input type="submit" name="conferma_6_'.$idanag_chr.'" value="Conferma e salva i nuovi dati" />'; }
		 }
	  $output .= '</div>'; 
	 }
	$output .= '</form>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
	
	//// SITUAZIONE ABITATIVA
    $sql = 'SELECT max(t1.DATAAGG) FROM ca3_scheda_casa as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro; 
	$dati = mysqli_query($conn,$sql); 
	$row = mysqli_fetch_row($dati);
	if ($row[0]) { $avviso = 'Ultimo aggiornamento il '.ctod($row[0]); } else { $avviso = 'Dati non presenti'; }
	// trovato ultimo aggiornamento
	// verifica senza Dimora
	$sfd = 'N'; $sfd_spec = '';
	$sql2 = 'SELECT SFD, SFD_SPEC, DATAAGG FROM ca3_scheda_contatti WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC'; 
	$dati2 = mysqli_query($conn,$sql2);    
	if (mysqli_num_rows($dati2) > 0)
	   {
		$row2=mysqli_fetch_row($dati2);
		if ($row2[0] == 'S') 
		   { $avviso = 'Ultimo aggiornamento il '.ctod($row2[2]); $sfd = 'S'; $sfd_spec = $row2[1]; }
	   }
	//
	$output .= '<a name="pos7"></a>';
	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<a href="#collapse07" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse07">';
	$output .= '<h5 class="m-0 font-weight-bold text-primary">Situazione abitativa</h5>';
	// avvisi
	$output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
	$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Dimora abituale della persona o nucleo familiare e eventuali problematiche</div>';
	//
	$output .= '</a>';
	$output .= '<div class="collapse '.$ashow_n[7].'" id="collapse07">';
	$output .= '<div class="card-body">';
	$output .= '<form method="post" action="?azione=salva_7">';
	$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	$alloggio = ''; $note = ''; $tipoall = '';
	$sql = 'SELECT t1.* FROM ca3_scheda_casa as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.IDSCHEDA_CASA DESC';
	$dati = mysqli_query($conn,$sql); $nr = mysqli_num_rows($dati);
	if ($nr == 0) { $avviso = 'Dati non presenti'; $dataagg = ''; }
	if ($nr > 0)
		 {
		  $row = mysqli_fetch_assoc($dati);
		  $idscheda_casa = $row['IDSCHEDA_CASA']; 
		  $alloggio = $row['ALLOGGIO']; $note = $row['NOTE']; $tipoall = $row['TIPOALL']; 
		  $dataagg = $row['DATAAGG']; 
		 }
	$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
	if ($sfd == 'N')
	   {
		$output .= '<tr style="border-top: solid;">';
		$output .= '<td style="width: 20%; background-color: #ddd; vertical-align: top;">Situazione alloggiativa attuale</td>';
		$output .= '<td style="width: 30%; vertical-align: top;">';
		$output .= '<select name="alloggio" style="width: 100%;">';
		$output .= '<option></option>';
		foreach ($aalloggio as $key => $val)
		   { 
			$str = ''; if ($key == $alloggio) { $str = 'selected'; }
			$output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>'; 
		   }
		$output .= '</select>';
		$output .= '</td>';
		$output .= '<td style="width: 15%; background-color: #ddd; vertical-align: top;">Altri particolari</td>';
		$output .= '<td style="width: 35%;">';
		foreach ($atipoall as $key => $val)
		 {
		  $str = ''; 
		  if (strstr($tipoall,$key)) { $str = 'checked'; }
		  $output .= '<input type="checkbox" name="tipoall_'.$key.'" '.$str.'> '.$val;
		  $output .= '<br>';
		 }
		$output .= '</td>';
		$output .= '</tr>';
	   }
	else
	   {
		$output .= '<tr style="border-top: solid;">';
		$output .= '<td style="width: 20%; color: red; font-weight: bold; border-bottom: solid 1px black;">Grave esclusione abitativa</td>';
		$output .= '<td style="width: 80%; border-left: solid 1px;" colspan="3">'.$asfd_spec[substr($sfd_spec,0,1)][substr($sfd_spec,1,1)].'</td>';
		$output .= '</tr>';
	   }
	$output .= '<tr style="border-top: solid;">';
	$output .= '<td style="background-color: #ddd; vertical-align: top;">Annotazioni</td>';
	$output .= '<td style="" colspan="3">';
	$output .= '<textarea name="note" style="width: 100%; height: 50px;">'.$note.'</textarea>';
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '</table>';
	  $output .= '<div style="margin-top: 5px; border-bottom: solid red; padding-bottom: 10px; ">';
	  if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N') 
		 {
 		  if ($nr > 1)
			   {
				$output .= '<div style="float: right;">';
				$output .= '<a href="sch_ascolto_storico.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&item=7">Visualizza dati storici</a>';
				$output .= '</div>'; 
			   }
		  if ($dataagg == date('Ymd')) 
			 { 
			  $output .= '<input type="submit" name="annulla_7" value="Annulla e ripristina i dati precedenti" style="margin-left: 5px;" />';
				$output .= '<div style="color: red; font-size: .8em; font-style: italic; margin: 5px 0 0 5px; line-height: 1em;">';
				$output .= 'Nel caso avessi sbagliato a digitare, grazie a questo pulsante,<br>e solo nella giornata di oggi, puoi ripristinare la situazione precedente.';
				$output .= '</div>';
			  $output .= '<input type="hidden" name="idscheda_casa" value="'.$idscheda_casa.'">';
			 } else { $output .= '<input type="submit" name="conferma_7" value="Conferma e salva se hai inserito nuovi dati" />'; }
		 }
	  $output .= '</div>'; 
	$output .= '</form>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
	
	//// RELAZIONI FAMILIARI
    $sql = 'SELECT max(t1.DATAAGG) FROM ca3_scheda_relazioni as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro; 
	$dati = mysqli_query($conn,$sql); 
	$row = mysqli_fetch_row($dati);
	if ($row[0]) { $avviso = 'Ultimo aggiornamento il '.ctod($row[0]); } else { $avviso = 'Dati non presenti'; }
	// trovato ultimo aggiornamento
	$output .= '<a name="pos8"></a>';
	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<a href="#collapse08" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse08">';
	$output .= '<h5 class="m-0 font-weight-bold text-primary">Relazioni con i familiari</h5>';
	// avvisi
	$output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
	$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Familiari conviventi e famiglie di origine</div>';
	//
	$output .= '</a>';
	$output .= '<div class="collapse '.$ashow_n[8].'" id="collapse08">';
	$output .= '<div class="card-body">';
	$output .= '<form method="post" action="?azione=salva_8">';
	$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	$rel_fam = ''; $rel_fam_origine = ''; $aiuto = ''; $supporto = ''; $note = '';
	$sql = 'SELECT t1.* FROM ca3_scheda_relazioni as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.IDSCHEDA_REL DESC';
	$dati = mysqli_query($conn,$sql); $nr = mysqli_num_rows($dati);
	if ($nr == 0) { $avviso = 'Dati non presenti'; $dataagg = ''; }
	if ($nr > 0)
		 {
		  $row = mysqli_fetch_assoc($dati);
		  $idscheda_rel = $row['IDSCHEDA_REL']; 
		  $rel_fam = $row['REL_FAM']; $rel_fam_origine = $row['REL_FAM_ORIGINE']; $aiuto = $row['AIUTO']; $supporto = $row['SUPPORTO']; 
		  $note = $row['NOTE']; $dataagg = $row['DATAAGG']; 
		 }
	$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
	if ($nf > 0)
	   {
		$output .= '<tr style="border-top: solid;">';
		$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Relazioni tra i familiari conviventi</td>';
		$output .= '<td style="width: 70%;" colspan="3">';
		foreach ($aopz_rel as $key => $val)
		 {
		  $str = ''; if ($rel_fam == $key) { $str = 'checked'; }
		  $output .= '<input type="radio" name="rel_fam" value="'.$key.'" '.$str.' style="margin: 0 3px 0 25px;"> '.$val;
		 }
		$output .= '</td>';
		$output .= '</tr>';
	   }
	$output .= '<tr style="border-top: solid;">';
	$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Relazioni con le famiglie di origine</td>';
	$output .= '<td style="width: 70%;" colspan="3">';
	foreach ($aopz_rel as $key => $val)
	 {
	  $str = ''; if ($rel_fam_origine == $key) { $str = 'checked'; }
	  $output .= '<input type="radio" name="rel_fam_origine" value="'.$key.'" '.$str.' style="margin: 0 3px 0 25px;"> '.$val;
	 }
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr style="border-top: solid;">';
	$output .= '<td style="background-color: #ddd; vertical-align: top; width: 45%;" colspan="2">Le famiglie di origine intervengono economicamente in aiuto?</td>';
	$output .= '<td style="width: 55%;" colspan="2">';
	foreach ($asino_multi as $key => $val)
	 {
	  $str = ''; if ($aiuto == $key) { $str = 'checked'; }
	  $output .= '<input type="radio" name="aiuto" value="'.$key.'" '.$str.' style="margin: 0 3px 0 25px;"> '.$val;
	 }
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr style="border-top: solid;">';
	$output .= '<td style="background-color: #ddd; vertical-align: top; width: 45%;" colspan="2">Le famiglie di origine danno supporto con azioni di aiuto nella vita quotidiana?</td>';
	$output .= '<td style="width: 55%;" colspan="2">';
	foreach ($asino_multi as $key => $val)
	 {
	  $str = ''; if ($supporto == $key) { $str = 'checked'; }
	  $output .= '<input type="radio" name="supporto" value="'.$key.'" '.$str.' style="margin: 0 3px 0 25px;"> '.$val;
	 }
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr style="border-top: solid;">';
	$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Annotazioni</td>';
	$output .= '<td style="width: 70%;" colspan="3">';
	$output .= '<textarea name="note" style="width: 100%; height: 50px;">'.$note.'</textarea>';
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '</table>';
	  $output .= '<div style="margin-top: 5px; border-bottom: solid red; padding-bottom: 10px; ">';
	  if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N') 
		 {
 		  if ($nr > 1)
			   {
				$output .= '<div style="float: right;">';
				$output .= '<a href="sch_ascolto_storico.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&item=8">Visualizza dati storici</a>';
				$output .= '</div>'; 
			   }
		  if ($dataagg == date('Ymd')) 
			 { 
			  $output .= '<input type="submit" name="annulla_8" value="Annulla e ripristina i dati precedenti" style="margin-left: 5px;" />';
				$output .= '<div style="color: red; font-size: .8em; font-style: italic; margin: 5px 0 0 5px; line-height: 1em;">';
				$output .= 'Nel caso avessi sbagliato a digitare, grazie a questo pulsante,<br>e solo nella giornata di oggi, puoi ripristinare la situazione precedente.';
				$output .= '</div>';
			  $output .= '<input type="hidden" name="idscheda_rel" value="'.$idscheda_rel.'">';
			 } else { $output .= '<input type="submit" name="conferma_8" value="Conferma e salva se hai inserito nuovi dati" />'; }
		 }
	  $output .= '</div>'; 
	$output .= '</form>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';

	//// VITA SOCIALE
    $sql = 'SELECT max(t1.DATAAGG) FROM ca3_scheda_vitasociale as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro; 
	$dati = mysqli_query($conn,$sql); 
	$row = mysqli_fetch_row($dati);
	if ($row[0]) { $avviso = 'Ultimo aggiornamento il '.ctod($row[0]); } else { $avviso = 'Dati non presenti'; }
	// trovato ultimo aggiornamento
	$output .= '<a name="pos9"></a>';
	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<a href="#collapse09" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse09">';
	$output .= '<h5 class="m-0 font-weight-bold text-primary">Partecipazione alla vita sociale</h5>';
	// avvisi
	$output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
	$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Analisi delle relazioni amicali e fattori inclusivi</div>';
	//
	$output .= '</a>';
	$output .= '<div class="collapse '.$ashow_n[9].'" id="collapse09">';
	$output .= '<div class="card-body">';
	$output .= '<form method="post" action="?azione=salva_9">';
	$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	// dati titolare
	$rel_amicali = ''; $gruppi_soc = ''; $solitudine = ''; $note = ''; $interessi = ''; $desideri = ''; 
	$sql = 'SELECT t1.* FROM ca3_scheda_vitasociale as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' AND t1.T_F like "T" ORDER BY t1.IDSCHEDA_VS DESC';
	$dati = mysqli_query($conn,$sql); $nr = mysqli_num_rows($dati);
	if ($nr == 0) { $avviso_t = 'Dati non presenti'; $dataagg = ''; }
	if ($nr > 0)
		 {
		  $row = mysqli_fetch_assoc($dati);
		  $idscheda_vs = $row['IDSCHEDA_VS']; 
		  $rel_amicali = $row['REL_AMICALI']; 
		  $gruppi_soc = $row['GRUPPI_SOC']; 
		  $solitudine = $row['SOLITUDINE']; 
		  $interessi = $row['INTERESSI']; 
		  $desideri = $row['DESIDERI']; 
		  $note = $row['NOTE']; 
		  $dataagg = $row['DATAAGG']; 
		  $avviso_t = 'Ultimo aggiornamento il '.ctod($dataagg);
		 }
	// dati familiari
	$rel_amicali_f = ''; $gruppi_soc_f = ''; $solitudine_f = ''; $note_f = ''; $interessi_f = ''; $desideri_f = ''; 
	$sql = 'SELECT t1.* FROM ca3_scheda_vitasociale as t1 WHERE t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' AND t1.T_F like "F" ORDER BY t1.IDSCHEDA_VS DESC';
	$dati = mysqli_query($conn,$sql); $nrf = mysqli_num_rows($dati);
	if ($nrf == 0) { $avviso_f = 'Dati non presenti'; $dataagg_f = ''; }
	if ($nrf > 0)
		 {
		  $row = mysqli_fetch_assoc($dati);
		  $idscheda_vsf = $row['IDSCHEDA_VS']; 
		  $rel_amicali_f = $row['REL_AMICALI']; 
		  $gruppi_soc_f = $row['GRUPPI_SOC']; 
		  $solitudine_f = $row['SOLITUDINE']; 
		  $interessi_f = $row['INTERESSI']; 
		  $desideri_f = $row['DESIDERI']; 
		  $note_f = $row['NOTE']; 
		  $dataagg_f = $row['DATAAGG']; 
		  $avviso_f = 'Ultimo aggiornamento il '.ctod($dataagg_f);
		 }
	$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
	if ($nf > 0)
	   {
		$output .= '<tr style="border-top: solid;">';
		$output .= '<td style="font-weight: bold; color: red; background-color: #ddd;" colspan="4">';
		$output .= 'DATI RIFERITI AL TITOLARE';
		$output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic; font-weight: normal;">'.$avviso_t.'</span>';
		$output .= '</td>';
		$output .= '</tr>';
	   }
	$output .= '<tr style="border-top: solid;">';
	$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Relazioni con persone o famiglie extra nucleo</td>';
	$output .= '<td style="width: 70%;" colspan="3">';
	foreach ($aopz_rel as $key => $val)
	 {
	  $str = ''; if ($rel_amicali == $key) { $str = 'checked'; }
	  $output .= '<input type="radio" name="rel_amicali" value="'.$key.'" '.$str.' style="margin: 0 3px 0 25px;"> '.$val;
	 }
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr style="border-top: solid;">';
	$output .= '<td style="background-color: #ddd; vertical-align: top; width: 45%;" colspan="2">Frequenza con gruppi di socializzazione (sportivi, ricreativi, di volontariato)</td>';
	$output .= '<td style="width: 55%;" colspan="2">';
	foreach ($asino as $key => $val)
	 {
	  $str = ''; if ($gruppi_soc == $key) { $str = 'checked'; }
	  $output .= '<input type="radio" name="gruppi_soc" value="'.$key.'" '.$str.' style="margin: 0 3px 0 25px;"> '.$val;
	 }
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr style="border-top: solid;">';
	$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Solitudine o stato emotivo negativo</td>';
	$output .= '<td style="width: 70%;" colspan="3">';
	foreach ($asolitudine as $key => $val)
	 {
	  $str = ''; if ($solitudine == $key) { $str = 'checked'; }
	  $output .= '<input type="radio" name="solitudine" value="'.$key.'" '.$str.' style="margin: 0 3px 0 25px;"> '.$val;
	  $output .= '<br>';
	 }
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr style="border-top: solid;">';
	$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Interessi e passioni';
	$output .= '<div style="color: blue; font-style: italic;">( es. musica, cinema, politica, natura, giochi di ruolo...)</div>';
	$output .= '</td>';
	$output .= '<td style="width: 70%;" colspan="3">';
	$output .= '<textarea name="interessi" style="width: 100%; height: 50px;">'.$interessi.'</textarea>';
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr style="border-top: solid;">';
	$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Desideri e aspirazioni</td>';
	$output .= '<td style="width: 70%;" colspan="3">';
	$output .= '<textarea name="desideri" style="width: 100%; height: 50px;">'.$desideri.'</textarea>';
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr style="border-top: solid;">';
	$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Annotazioni</td>';
	$output .= '<td style="width: 70%;" colspan="3">';
	$output .= '<textarea name="note" style="width: 100%; height: 50px;">'.$note.'</textarea>';
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '</table>';
	  $output .= '<div style="margin-top: 5px; border-bottom: solid red; padding-bottom: 10px; ">';
	  if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N') 
		 {
 		  if ($nr > 1)
			   {
				$output .= '<div style="float: right;">';
				$output .= '<a href="sch_ascolto_storico.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&item=9">Visualizza dati storici</a>';
				$output .= '</div>'; 
			   }
		  if ($dataagg == date('Ymd')) 
			 { 
			  $output .= '<input type="submit" name="annulla_9t" value="Annulla e ripristina i dati precedenti" style="margin-left: 5px;" />';
				$output .= '<div style="color: red; font-size: .8em; font-style: italic; margin: 5px 0 0 5px; line-height: 1em;">';
				$output .= 'Nel caso avessi sbagliato a digitare, grazie a questo pulsante,<br>e solo nella giornata di oggi, puoi ripristinare la situazione precedente.';
				$output .= '</div>';
			  $output .= '<input type="hidden" name="idscheda_vst" value="'.$idscheda_vs.'">';
			 } else { $output .= '<input type="submit" name="conferma_9t" value="Conferma e salva se hai inserito nuovi dati" />'; }
		 }
	  $output .= '</div>'; 
	
	if ($nf > 0)
	   {
		$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 15px;" cellpadding="6">';
		$output .= '<tr style="border-top: solid;">';
		$output .= '<td style="font-weight: bold; color: red; background-color: #ddd;" colspan="4">';
		$output .= 'DATI RIFERITI A UNO O PIU&rsquo; FAMILIARI';
		$output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic; font-weight: normal;">'.$avviso_f.'</span>';
		$output .= '</td>';
		$output .= '</tr>';
		$output .= '<tr style="border-top: solid;">';
		$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Relazioni con persone o famiglie extra nucleo</td>';
		$output .= '<td style="width: 70%;" colspan="3">';
		foreach ($aopz_rel as $key => $val)
		 {
		  $str = ''; if ($rel_amicali_f == $key) { $str = 'checked'; }
		  $output .= '<input type="radio" name="rel_amicali_f" value="'.$key.'" '.$str.' style="margin: 0 3px 0 25px;"> '.$val;
		 }
		$output .= '</td>';
		$output .= '</tr>';
		$output .= '<tr style="border-top: solid;">';
		$output .= '<td style="background-color: #ddd; vertical-align: top; width: 45%;" colspan="2">Frequenza con gruppi di socializzazione (sportivi, ricreativi, di volontariato)</td>';
		$output .= '<td style="width: 55%;" colspan="2">';
		foreach ($asino as $key => $val)
		 {
		  $str = ''; if ($gruppi_soc_f == $key) { $str = 'checked'; }
		  $output .= '<input type="radio" name="gruppi_soc_f" value="'.$key.'" '.$str.' style="margin: 0 3px 0 25px;"> '.$val;
		 }
		$output .= '</td>';
		$output .= '</tr>';
		$output .= '<tr style="border-top: solid;">';
		$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Solitudine o stato emotivo negativo</td>';
		$output .= '<td style="width: 70%;" colspan="3">';
		foreach ($asolitudine as $key => $val)
		 {
		  $str = ''; if ($solitudine_f == $key) { $str = 'checked'; }
		  $output .= '<input type="radio" name="solitudine_f" value="'.$key.'" '.$str.' style="margin: 0 3px 0 25px;"> '.$val;
		  $output .= '<br>';
		 }
		$output .= '</td>';
		$output .= '</tr>';
		$output .= '<tr style="border-top: solid;">';
		$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Interessi e passioni';
		$output .= '<div style="color: blue; font-style: italic;">( es. musica, cinema, politica, natura, giochi di ruolo... )</div>';
		$output .= '</td>';
		$output .= '<td style="width: 70%;" colspan="3">';
		$output .= '<textarea name="interessi_f" style="width: 100%; height: 50px;">'.$interessi_f.'</textarea>';
		$output .= '</td>';
		$output .= '</tr>';
		$output .= '<tr style="border-top: solid;">';
		$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Desideri e aspirazioni</td>';
		$output .= '<td style="width: 70%;" colspan="3">';
		$output .= '<textarea name="desideri_f" style="width: 100%; height: 50px;">'.$desideri_f.'</textarea>';
		$output .= '</td>';
		$output .= '</tr>';
		$output .= '<tr style="border-top: solid;">';
		$output .= '<td style="width: 30%; background-color: #ddd; vertical-align: top;">Annotazioni</td>';
		$output .= '<td style="width: 70%;" colspan="3">';
		$output .= '<textarea name="note_f" style="width: 100%; height: 50px;">'.$note_f.'</textarea>';
		$output .= '</td>';
		$output .= '</tr>';
		$output .= '</table>';
	  $output .= '<div style="margin-top: 5px; border-bottom: solid red; padding-bottom: 10px; ">';
	  if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N') 
		 {
 		  if ($nrf > 1)
			   {
				$output .= '<div style="float: right;">';
				$output .= '<a href="sch_ascolto_storico.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&item=9">Visualizza dati storici</a>';
				$output .= '</div>'; 
			   }
		  if ($dataagg_f == date('Ymd')) 
			 { 
			  $output .= '<input type="submit" name="annulla_9f" value="Annulla e ripristina i dati precedenti" style="margin-left: 5px;" />';
				$output .= '<div style="color: red; font-size: .8em; font-style: italic; margin: 5px 0 0 5px; line-height: 1em;">';
				$output .= 'Nel caso avessi sbagliato a digitare, grazie a questo pulsante,<br>e solo nella giornata di oggi, puoi ripristinare la situazione precedente.';
				$output .= '</div>';
			  $output .= '<input type="hidden" name="idscheda_vsf" value="'.$idscheda_vsf.'">';
			 } else { $output .= '<input type="submit" name="conferma_9f" value="Conferma e salva se hai inserito nuovi dati" />'; }
		 }
	  $output .= '</div>'; 
	   }
	   
	$output .= '</form>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';

	//// DETTAGLIO PROBLEMATICHE
	$output .= '<a name="pos10"></a>';
	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<a href="#collapse10" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse10">';
	$output .= '<h5 class="m-0 font-weight-bold text-primary">Dettaglio problematiche</h5>';
	// avvisi
	$output .= '<div style="font-size: .9em; color: black; font-style: italic;">Valutazioni approfondite derivanti dagli ascolti</div>';
	//
	$output .= '</a>';
	$output .= '<div class="collapse '.$ashow_n[10].'" id="collapse10">';
	$output .= '<div class="card-body">';
	$output .= '<form method="post" action="?azione=salva_10">';
	$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';

	$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 15px;" cellpadding="6">';
	$ce_salva = 'S';
	$sql_prob = 'SELECT EL_PROBL, DETT_EL_PROBL FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' AND EL_PROBL not like "" AND EL_PROBL IS NOT NULL'; 
	$dati_prob = mysqli_query($conn,$sql_prob);    
	if (mysqli_num_rows($dati_prob) == 0)
	   { 
        $output .= '<tr><td style="padding: 12px;">Nella scheda di base non sono stati indicati in sintesi i bisogni espressi</td></tr>'; 
		$ce_salva = 'N';
	   }
	else
	   {		
		$row_prob = mysqli_fetch_row($dati_prob);
		foreach ($aproblematiche as $key => $val)
		 {
		  if (strstr($row_prob[0],$key))
			 { 
			  $output .= '<tr><td style="padding: 12px; background-color: #dddddd; font-weight: bold;" colspan="2">'.$val.'</td></tr>'; 
			  $lato = '';
			  $sql_dett = 'SELECT * FROM ca3_elprob WHERE COD_OSPO like "'.$key.'%"';
			  $dati_dett = mysqli_query($conn,$sql_dett);   
			  while ($row_dett = mysqli_fetch_assoc($dati_dett))
			   {
				if (!$lato) { $output .= '<tr>'; $lato = 'sx'; }
				if ($lato == 'sx') { $output .= '</tr><tr>'; }
				$str = ''; $bgcolor = '#ffffff'; 
				if (strstr($row_prob[1],$row_dett['COD_OSPO'])) { $str = 'checked'; $bgcolor = 'yellow'; }
				$output .= '<td style="width: 50%; background-color: '.$bgcolor.';">';
				$output .= '<input type="checkbox" name="dett_probl_'.$row_dett['COD_OSPO'].'" '.$str.'> ';
				if ($row_dett['HELP'])
				   {
					$output .= '<u><a title="'.$row_dett['HELP'].'" onmouseover="return false;" style="cursor: pointer;">'.$row_dett['DESCRIZIONE'].'</a></u>';
				   } else { $output .= $row_dett['DESCRIZIONE']; }	
				$output .= '</td>';
				if ($lato == 'sx') { $lato = 'dx'; } else { if ($lato == 'dx') { $lato = 'sx'; } }
			   } 
			  $output .= '</tr>'; 
			 }
		 }
	   }
      $output .= '</table>'; 

	  $output .= '<div style="margin-top: 5px; border-bottom: solid red; padding-bottom: 10px; ">';
	  if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N' AND $ce_salva == 'S') 
		 {
		  $output .= '<input type="submit" name="conferma_10" value="Conferma e salva se hai inserito nuovi dati" />'; 
		 }
	  $output .= '</div>'; 
	$output .= '</form>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
	
   }

if ($azione == 'salva_1')
   { 
	if (isset($_POST['annulla_1']))
	   {
		$idscheda = $_POST['idscheda']; 
		$isql = 'DELETE FROM ca3_scheda_main WHERE IDSCHEDA = '.$idscheda; 
		mysqli_query($conn,$isql);

		agglog($azione,'datigen_del','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }
	   
	if (isset($_POST['conferma_1']))
	   {
		$stato = $_POST['stato']; 
		$mamma = 'N'; if (isset($_POST['mamma'])) { $mamma = 'S'; }
		$dataparto = ''; if (!empty($_POST['dataparto'])) { $dataparto = amg_new($_POST['dataparto']); }
		$isee = 'NULL'; if (!empty($_POST['isee'])) { $isee = str_replace(",",".",$_POST['isee']); }
		$isee_scad = $_POST['isee_scad'];
		$patrimonio = 0; if (!empty($_POST['patrimonio'])) { $patrimonio = $_POST['patrimonio']; }	
		
		$isql = 'INSERT INTO ca3_scheda_main(IDNUCLEO, IDCENTRO, STATO, MAMMA, DATAPARTO, ISEE, ISEE_SCAD, PATRIMONIO, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$_SESSION['idcentroop'].', "'.$stato.'", "'.$mamma.'", "'.$dataparto.'", '.$isee.', "'.$isee_scad.'", '.$patrimonio.', '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		mysqli_query($conn,$isql);

		agglog($azione,'datigen','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=1');
   }

if ($azione == 'salva_2')
   { 
	if (isset($_POST['annulla_2']))
	   {
		$idskill = $_POST['idskill']; 
		$isql = 'DELETE FROM ca3_scheda_skill WHERE IDSKILL = '.$idskill; 
		mysqli_query($conn,$isql);
		
	    agglog($azione,'skill_del','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }
	$idnucleo = $_POST['idnucleo'];   
	foreach ($_POST as $key => $val)
	 {
	  if (substr($key,0,11) == 'conferma_2_')
	     {
		  $idanag_chr = substr($key,11,6); $idanag = intval($idanag_chr);
		  $titstu = $_POST['titstu_'.$idanag_chr];
		  $titstu_ric = 'S'; if (isset($_POST['titstu_ric_'.$idanag_chr])) { $titstu_ric = 'N'; }
		  $formazione = $_POST['formazione_'.$idanag_chr];
		  $patente = $_POST['patente_'.$idanag_chr];
		  $auto = $_POST['auto_'.$idanag_chr];
		  $office = $_POST['office_'.$idanag_chr];
		  $lingue = $_POST['lingue_'.$idanag_chr];
		  $altro = addslashes($_POST['altro_'.$idanag_chr]);
		  
		  $isql = 'INSERT INTO ca3_scheda_skill(IDNUCLEO, IDANAG, IDCENTRO, TITSTU, TITSTU_RIC, FORMAZIONE, PATENTE, AUTO, OFFICE, LINGUE, ALTRO, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$idanag.', '.$_SESSION['idcentroop'].', "'.$titstu.'", "'.$titstu_ric.'", "'.$formazione.'", "'.$patente.'", "'.$auto.'", "'.$office.'", "'.$lingue.'", "'.$altro.'", '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		  mysqli_query($conn,$isql);

		  agglog($azione,'skill','idanag='.$idanag);
		  aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
		 } 
	   }
	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=2');
   }
   
if ($azione == 'salva_3')
   { 
	if (isset($_POST['annulla_3']))
	   {
		$idlavoro = $_POST['idlavoro']; 
		$isql = 'DELETE FROM ca3_scheda_lavoro WHERE IDLAVORO = '.$idlavoro; 
		mysqli_query($conn,$isql);
		
	    agglog($azione,'lavoro_del','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }
	$idnucleo = $_POST['idnucleo']; 
	foreach ($_POST as $key => $val)
	 {
	  if (substr($key,0,11) == 'conferma_3_')
	     {
		  $idanag_chr = substr($key,11,6); $idanag = intval($idanag_chr);
		  $sitlav = $_POST['sitlav_'.$idanag_chr];
		  $note = addslashes($_POST['note_'.$idanag_chr]);
		  
		  $isql = 'INSERT INTO ca3_scheda_lavoro(IDNUCLEO, IDANAG, IDCENTRO, SITLAV, NOTE, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$idanag.', '.$_SESSION['idcentroop'].', "'.$sitlav.'", "'.$note.'", '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		  mysqli_query($conn,$isql);

		  agglog($azione,'lavoro','idanag='.$idanag);
		  aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
		 } 
	   }

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=3');
   }

if ($azione == 'salva_4')
   { 
	$idnucleo = $_POST['idnucleo']; 
	foreach ($_POST as $key => $val)
	 {
	  if (substr($key,0,11) == 'conferma_4_')
	     {
		  $idanag_chr = substr($key,11,6); $idanag = intval($idanag_chr);
		  // per aggiornamento
		  $rete = ''; if (isset($_POST['rete_'.$idanag_chr])) { $rete = $_POST['rete_'.$idanag_chr]; }
		  $rete_alt = ''; if (isset($_POST['rete_alt_'.$idanag_chr])) { $rete_alt = addslashes($_POST['rete_alt_'.$idanag_chr]); }
		  $rete_stato = ''; if (isset($_POST['rete_stato_'.$idanag_chr])) { $rete_stato = $_POST['rete_stato_'.$idanag_chr]; }
		  $rete_progetto = ''; if (isset($_POST['rete_progetto_'.$idanag_chr])) { $rete_progetto = $_POST['rete_progetto_'.$idanag_chr]; }
		  $note = ''; if (isset($_POST['note_'.$idanag_chr])) { $note = addslashes($_POST['note_'.$idanag_chr]); }
		  $isql = 'UPDATE ca3_scheda_rete SET RETE = "'.$rete.'", RETE_ALT = "'.$rete_alt.'", RETE_STATO = "'.$rete_stato.'", RETE_PROGETTO = "'.$rete_progetto.'", NOTE = "'.$note.'", IDOP = '.$_SESSION['idop'].', DATAAGG = "'.date('Ymd').'" WHERE IDANAG = '.$idanag.' AND IDCENTRO = '.$_SESSION['idcentroop'].' AND IDNUCLEO = '.$idnucleo;
		  mysqli_query($conn,$isql);
		  
		  // per nuovo inserimento
		  if (!empty($_POST['new_rete_'.$idanag_chr]))
		     {
			  $rete = ''; if (isset($_POST['new_rete_'.$idanag_chr])) { $rete = $_POST['new_rete_'.$idanag_chr]; }
			  $rete_stato = ''; if (isset($_POST['new_rete_stato_'.$idanag_chr])) { $rete_stato = $_POST['new_rete_stato_'.$idanag_chr]; }
		      $note = ''; if (isset($_POST['new_note_'.$idanag_chr])) { $note = addslashes($_POST['new_note_'.$idanag_chr]); }
			  $isql = 'INSERT INTO ca3_scheda_rete(IDNUCLEO, IDANAG, IDCENTRO, RETE, RETE_ALT, RETE_STATO, RETE_PROGETTO, NOTE, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$idanag.', '.$_SESSION['idcentroop'].', "'.$rete.'", "'.$rete_alt.'", "'.$rete_stato.'", "'.$rete_progetto.'", "'.$note.'", '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
			  mysqli_query($conn,$isql);
			 }
		  
		  agglog($azione,'rete','idanag='.$idanag);
		  aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
		 } 
	   }

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=4#pos4');
   }

if ($azione == 'cancella_4')
   { 
	$idscheda_rete = filter_input (INPUT_GET, 'idscheda_rete', FILTER_SANITIZE_NUMBER_INT);
	
	$isql = 'DELETE FROM ca3_scheda_rete WHERE IDSCHEDA_RETE = '.$idscheda_rete;
	mysqli_query($conn,$isql);
	
    agglog($azione,'rete','idnucleo='.$idnucleo);

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=4#pos4');
   }

if ($azione == 'salva_5')
   { //print_r($_POST); EXIT;
	$idnucleo = $_POST['idnucleo']; $anno = $_POST['anno']; 
	if (isset($_POST['conferma_5']))
	   {
	    foreach ($_POST as $key => $val)
	     {
		  if (substr($key,0,13) == 'tipo_reddito_')
		     {
		      $idbilfam_chr = substr($key,13,6); $idbilfam = intval($idbilfam_chr);
			  // per aggiornamento
			  $tipo_reddito = $val;
			  $euro = 0; if (!empty($_POST['euro_e_'.$idbilfam_chr])) { $euro = $_POST['euro_e_'.$idbilfam_chr]; }
			  $data1 = amg_new($_POST['data1_'.$idbilfam_chr]);
			  $data2 = amg_new($_POST['data2_'.$idbilfam_chr]);
			  $idanag = $_POST['idanag_'.$idbilfam_chr]; 
		      $isql = 'UPDATE ca3_bilancio_familiare SET TIPO_REDDITO = "'.$tipo_reddito.'", EURO = '.$euro.', DATA1 = "'.$data1.'", DATA2 = "'.$data2.'", IDANAG = '.$idanag.', IDOP = '.$_SESSION['idop'].', DATAAGG = "'.date('Ymd').'" WHERE IDBILFAM = '.$idbilfam;
		      mysqli_query($conn,$isql);  
			 }
		  if (substr($key,0,11) == 'tipo_spesa_')
		     {
		      $idbilfam_chr = substr($key,11,6); $idbilfam = intval($idbilfam_chr);
			  // per aggiornamento
			  $tipo_spesa = $val;
			  $euro = 0; if (!empty($_POST['euro_u_'.$idbilfam_chr])) { $euro = $_POST['euro_u_'.$idbilfam_chr]; }
		      $isql = 'UPDATE ca3_bilancio_familiare SET TIPO_SPESA = "'.$tipo_spesa.'", EURO = '.$euro.', IDOP = '.$_SESSION['idop'].', DATAAGG = "'.date('Ymd').'" WHERE IDBILFAM = '.$idbilfam;
		      mysqli_query($conn,$isql);
			 }
		  if (substr($key,0,15) == 'new_tipo_spesa_')
		     {
				$indice = intval(substr($key,15,1));
				if (!empty($_POST['new_tipo_spesa_'.$indice]))
				   {
					$tipo_spesa_new = $_POST['new_tipo_spesa_'.$indice];
					$euro_new = $_POST['new_euro_u_'.$indice];
				  
					$isql = 'INSERT INTO ca3_bilancio_familiare(IDNUCLEO, IDCENTRO, ANNO, TIPO_SPESA, EURO, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$_SESSION['idcentroop'].', "'.$anno.'", "'.$tipo_spesa_new.'", '.$euro_new.', '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
					mysqli_query($conn,$isql);
				   }
			 }
		 }	 
	    // per nuovo inserimento reddito
	    if (!empty($_POST['new_tipo_reddito']))
		   {
		    $tipo_reddito = $_POST['new_tipo_reddito'];
			$euro = 0; if (!empty($_POST['euro_e_new'])) { $euro = $_POST['euro_e_new']; }
		    $data1 = amg_new($_POST['data1_new']);
		    $data2 = amg_new($_POST['data2_new']);
		    $idanag = $_POST['idanag_new'];
		  
		    $isql = 'INSERT INTO ca3_bilancio_familiare(IDNUCLEO, IDANAG, IDCENTRO, ANNO, TIPO_REDDITO, EURO, DATA1, DATA2, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$idanag.', '.$_SESSION['idcentroop'].', "'.$anno.'", "'.$tipo_reddito.'", '.$euro.', "'.$data1.'", "'.$data2.'", '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		    mysqli_query($conn,$isql);
		   }
		  
	    agglog($azione,'bilancio','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=5#pos5');
   }

if ($azione == 'cancella_5')
   { 
	$idbilfam = filter_input (INPUT_GET, 'idbilfam', FILTER_SANITIZE_NUMBER_INT);
	
	$isql = 'DELETE FROM ca3_bilancio_familiare WHERE IDBILFAM = '.$idbilfam;
	mysqli_query($conn,$isql);
	
    agglog($azione,'bilancio','idnucleo='.$idnucleo);

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=5#pos5');
   }

if ($azione == 'salva_6')
   { 
	if (isset($_POST['annulla_6']))
	   {
		$idsalute = $_POST['idsalute']; 
		$isql = 'DELETE FROM ca3_scheda_salute WHERE IDSALUTE = '.$idsalute; 
		mysqli_query($conn,$isql);

        agglog($azione,'salute_del','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }
	$idnucleo = $_POST['idnucleo'];   
	foreach ($_POST as $key => $val)
	 {
	  if (substr($key,0,11) == 'conferma_6_')
	     {
		  $idanag_chr = substr($key,11,6); $idanag = intval($idanag_chr);
		  $stato_inv = $_POST['stato_inv_'.$idanag_chr];
		  $perc_inv = 0; if (!empty($_POST['perc_inv_'.$idanag_chr])) { $perc_inv = $_POST['perc_inv_'.$idanag_chr]; }
		  $tprob = '';
		  foreach ($atprob as $key => $val) 
		   { if (isset($_POST['tprob_'.$idanag_chr.'_'.$key])) { $tprob .= $key; } }
		  $note = ''; if (!empty($_POST['note_'.$idanag_chr])) { $note = addslashes($_POST['note_'.$idanag_chr]); }
		  
		  $isql = 'INSERT INTO ca3_scheda_salute(IDNUCLEO, IDANAG, IDCENTRO, STATO_INV, PERC_INV, TPROB, NOTE, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$idanag.', '.$_SESSION['idcentroop'].', "'.$stato_inv.'", '.$perc_inv.', "'.$tprob.'", "'.$note.'", '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		  mysqli_query($conn,$isql);

	      agglog($azione,'salute','idanag='.$idanag);
		  aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
		 } 
	   }

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=6#pos6');
   }

if ($azione == 'salva_7')
   { 
	if (isset($_POST['annulla_7']))
	   {
		$idscheda_casa = $_POST['idscheda_casa']; 
		$isql = 'DELETE FROM ca3_scheda_casa WHERE IDSCHEDA_CASA = '.$idscheda_casa; 
		mysqli_query($conn,$isql);

	    agglog($azione,'casa_del','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }
	$idnucleo = $_POST['idnucleo'];   
	  if (isset($_POST['conferma_7']))
	     {
		  $alloggio = $_POST['alloggio'];
		  $tipoall = '';
		  foreach ($atipoall as $key => $val) 
		   { if (isset($_POST['tipoall_'.$key])) { $tipoall .= $key; } }
		  $note = addslashes($_POST['note']);
		  
		  $isql = 'INSERT INTO ca3_scheda_casa(IDNUCLEO, IDCENTRO, ALLOGGIO, TIPOALL, NOTE, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$_SESSION['idcentroop'].', "'.$alloggio.'", "'.$tipoall.'", "'.$note.'", '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		  mysqli_query($conn,$isql);

	      agglog($azione,'casa','idnucleo='.$idnucleo);
		  aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
		 } 

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=7#pos7');
   }

if ($azione == 'salva_8')
   { 
	if (isset($_POST['annulla_8']))
	   {
		$idscheda_rel = $_POST['idscheda_rel']; 
		$isql = 'DELETE FROM ca3_scheda_relazioni WHERE IDSCHEDA_REL = '.$idscheda_rel; 
		mysqli_query($conn,$isql);
		
	    agglog($azione,'relazioni_del','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }
	$idnucleo = $_POST['idnucleo'];   
	  if (isset($_POST['conferma_8']))
	     {
		  $rel_fam = ''; if (isset($_POST['rel_fam'])) { $rel_fam = $_POST['rel_fam']; }
		  $rel_fam_origine = ''; if (isset($_POST['rel_fam_origine'])) { $rel_fam_origine = $_POST['rel_fam_origine']; }
		  $aiuto = ''; if (isset($_POST['aiuto'])) { $aiuto = $_POST['aiuto']; }
		  $supporto = ''; if (isset($_POST['supporto'])) { $supporto = $_POST['supporto']; }
		  $note = ''; if (isset($_POST['note'])) { $note = addslashes($_POST['note']); }
		  
		  $isql = 'INSERT INTO ca3_scheda_relazioni(IDNUCLEO, IDCENTRO, REL_FAM, REL_FAM_ORIGINE, AIUTO, SUPPORTO, NOTE, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$_SESSION['idcentroop'].', "'.$rel_fam.'", "'.$rel_fam_origine.'", "'.$aiuto.'", "'.$supporto.'", "'.$note.'", '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		  mysqli_query($conn,$isql);

	      agglog($azione,'relazioni','idnucleo='.$idnucleo);
		  aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
		 } 

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=8#pos8');
   }

if ($azione == 'salva_9')
   { 
	if (isset($_POST['annulla_9t']))
	   {
		$idscheda_vs = $_POST['idscheda_vst']; 
		$isql = 'DELETE FROM ca3_scheda_vitasociale WHERE IDSCHEDA_VS = '.$idscheda_vs; 
		mysqli_query($conn,$isql);
		
        agglog($azione,'socialita_del','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }
	if (isset($_POST['annulla_9f']))
	   {
		$idscheda_vs = $_POST['idscheda_vsf']; 
		$isql = 'DELETE FROM ca3_scheda_vitasociale WHERE IDSCHEDA_VS = '.$idscheda_vs; 
		mysqli_query($conn,$isql);
		
        agglog($azione,'socialita_del','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
	   }
	$idnucleo = $_POST['idnucleo'];   
	  if (isset($_POST['conferma_9t']))
	     {
		  $rel_amicali = $_POST['rel_amicali'];
		  $gruppi_soc = $_POST['gruppi_soc'];
		  $solitudine = $_POST['solitudine'];
		  $interessi = addslashes($_POST['interessi']);
		  $desideri = addslashes($_POST['desideri']);
		  $note = addslashes($_POST['note']);
		  $isql = 'INSERT INTO ca3_scheda_vitasociale(IDNUCLEO, IDCENTRO, REL_AMICALI, GRUPPI_SOC, SOLITUDINE, INTERESSI, DESIDERI, T_F, NOTE, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$_SESSION['idcentroop'].', "'.$rel_amicali.'", "'.$gruppi_soc.'", "'.$solitudine.'", "'.$interessi.'", "'.$desideri.'", "T", "'.$note.'", '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		  mysqli_query($conn,$isql);
		  
	      agglog($azione,'socialita','idnucleo='.$idnucleo);
		  aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
		 } 

	  if (isset($_POST['conferma_9f']))
	     {
		  $rel_amicali_f = $_POST['rel_amicali_f'];
		  $gruppi_soc_f = $_POST['gruppi_soc_f'];
		  $solitudine_f = $_POST['solitudine_f'];
		  $interessi_f = addslashes($_POST['interessi_f']);
		  $desideri_f = addslashes($_POST['desideri_f']);
		  $note_f = addslashes($_POST['note_f']);
		  $isql = 'INSERT INTO ca3_scheda_vitasociale(IDNUCLEO, IDCENTRO, REL_AMICALI, GRUPPI_SOC, SOLITUDINE, INTERESSI, DESIDERI, T_F, NOTE, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$_SESSION['idcentroop'].', "'.$rel_amicali_f.'", "'.$gruppi_soc_f.'", "'.$solitudine_f.'", "'.$interessi_f.'", "'.$desideri_f.'", "F", "'.$note_f.'", '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		  mysqli_query($conn,$isql);

	      agglog($azione,'socialita','idnucleo='.$idnucleo);
		  aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));
		 } 

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=9#pos9');
   }
   
if ($azione == 'salva_10')   
   { 
	$idnucleo = $_POST['idnucleo'];   
    if (isset($_POST['conferma_10']))
	   {
		$dett_probl = '';
		foreach ($_POST as $key => $val)
		 {
		  if (substr($key,0,11) == 'dett_probl_') { $dett_probl .= substr($key,11,5).','; }
		 }
		$isql = 'UPDATE ca2_anag_dett SET DETT_EL_PROBL = "'.$dett_probl.'" WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
		mysqli_query($conn, $isql); 
	   }
	
	agglog($azione,'dettprobl','idnucleo='.$idnucleo);
	aggult_new($idnucleo,$_SESSION['idcentroop'],'coll',date('Y'));

	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=10#pos10');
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

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.css" rel="stylesheet">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>	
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