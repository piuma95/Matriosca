<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Elenco famiglie aiutate';
$output = '';

$azione = 'richiesta';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }

if ($azione == 'richiesta')
   {
	// elaborazione aiuti
	$anno = date('Y'); if (isset($_POST['anno'])) { $anno = $_POST['anno']; } 
	$anno1 = date('Y'); $anno2 = $anno1 - 1; $idcentro = $_SESSION['idcentroop'];
	$aaiuti = array(); $aaiuti[$anno1] = 0; $aaiuti[$anno2] = 0; 
	$sql = 'SELECT count(*) FROM ca3_incontri_new_'.$anno1.' WHERE IDCENTRO = '.$idcentro; 
	$dati = mysqli_query($conn, $sql);
	if (mysqli_num_rows($dati) > 0) { $row = mysqli_fetch_row($dati); $aaiuti[$anno1] = $row[0]; }
	$sql = 'SELECT count(*) FROM ca3_incontri_new_'.$anno2.' WHERE IDCENTRO = '.$idcentro; 
	$dati = mysqli_query($conn, $sql);
	if (mysqli_num_rows($dati) > 0) { $row = mysqli_fetch_row($dati); $aaiuti[$anno2] = $row[0]; }

	$output .= '<div class="card shadow mb-4">';
	$output .= '<div class="card-header py-3">';
	$output .= '<form action="?azione=elenco" method="post">';
	$output .= '<h6 class="m-0 font-weight-bold text-primary">';
	$output .= 'Persone o nuclei familiari aiutati ';
	for ($a=$anno1;$a>=$anno2;$a--)
	    {
		 $str = ''; if ($a == $anno) { $str = 'checked'; }
		 $output .= '<span style="margin-left: 40px;">';
		 $output .= '<input type="radio" name="anno" value="'.$a.'" '.$str.'>&nbsp;&nbsp;';
		 $output .= 'nel '.$a.'<span style="color: red; font-weight: bold;">&nbsp;&nbsp;['.$aaiuti[$a].']';
		 $output .= '</span>';
		}
	//$output .= '<span style="float: right;">PAGINA IN COSTRUZIONE</span>';		
	$output .= '</h6>'; 
	$output .= '</div>';
	$output .= '<div class="card-body">';
	$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';

	$output .= '<table style="width: 100%; border: solid;" cellpadding="8">';
	$output .= '<tr style="border-bottom: solid;">';
	$output .= '<td style="width: 22%; border-left: solid; background-color: #ddd;">Nascita titolare</td>';
		 $output .= '<td style="width: 11%;">';
		 $output .= '<input type="radio" name="naz" value="straniera">&nbsp;&nbsp;';
		 $output .= 'Straniera';
		 $output .= '</td>';
		 $output .= '<td style="width: 11%;">';
		 $output .= '<input type="radio" name="naz" value="italiana">&nbsp;&nbsp;';
		 $output .= 'Italiana';
		 $output .= '</td>';
	$output .= '<td style="width: 11%; border-left: solid; background-color: #ddd;">Et&agrave;</td>';
		 $output .= '<td style="width: 44%;" colspan="4">';
		 $output .= 'da&nbsp;&nbsp;<input type="number" name="eta1" value="0" style="width: 70px;" required>&nbsp;&nbsp;';
		 $output .= 'a&nbsp;&nbsp;<input type="number" name="eta2" value="100" style="width: 70px;" required>&nbsp;&nbsp;';
		 $output .= ' di genere &nbsp;&nbsp;';
		 $output .= '<input type="radio" name="sesso" value="F">&nbsp;&nbsp;';
		 $output .= 'femminile&nbsp;&nbsp;';
		 $output .= '<input type="radio" name="sesso" value="M">&nbsp;&nbsp;';
		 $output .= 'maschile';
		 $output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr style="border-bottom: solid;">';
	$output .= '<td style="background-color: #ddd;">Cittadinanza stranieri</td>';
	$output .= '<td style="" colspan="3">';
	  $output .= '<select name="ex_cttd" style="width: 100%;">';
	  $output .= '<option></option>';
	  foreach ($aex_cttd as $key => $val)
		 {
		  $str = ''; if ($key == $ex_cttd) { $str = 'selected'; } if ($key == 'H') { $str = 'disabled'; }
		  $output .= '<option value="'.$key.'" '.$str.'>'.$val.'</option>';
		 }
	  $output .= '</select>';
	$output .= '</td>';
	$output .= '<td style="background-color: #ddd; border-left: solid;" colspan="2">Stato civile titolare</td>';
	$output .= '<td style="" colspan="2">';
	$output .= '<select name="stato" style="width: 100%;">';
	$output .= '<option></option>';
	foreach ($astatociv as $key => $val)
	 {
	  $output .= '<option value="'.$key.'">'.$val.'</option>';
	 }
	$output .= '</select>';
	$output .= '</td>';
	$output .= '</tr>';

	$output .= '<tr style="border-bottom: solid;">';
	$output .= '<td style="background-color: #ddd;">ISEE anno ';
	$output .= '<select name="isee_scad">';
	for ($a=$anno1;$a>=$anno2;$a--)
		{
		  $output .= '<option>'.$a.'</option>';
		}
	$output .= '</select> minore di';
	$output .= '</td>';
	$output .= '<td style="">';
	$output .= '<input type="number" name="isee" value="" style="width: 100%;">';
	$output .= '</td>';
	$output .= '<td style="background-color: #ddd; border-left: solid;">Titolo studio</td>';
	$output .= '<td style="width: 22%;" colspan="2">';
	$output .= '<select name="titstu" style="width: 100%;">';
	$output .= '<option></option>';
	foreach ($atitstu as $key => $val)
	 {
	  $output .= '<option value="'.$key.'">'.$val.'</option>';
	 }
	$output .= '</select>';
	$output .= '</td>';
	$output .= '<td style="background-color: #ddd; border-left: solid; width: 22%;" colspan="2">Conoscenza PC/Office</td>';
	$output .= '<td style="">';
    $output .= '<input type="checkbox" name="office">';
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr style="border-bottom: solid;">';
	$output .= '<td style="background-color: #ddd;">Possesso patente di guida</td>';
	$output .= '<td style="">';
	$output .= '<select name="patente">';
	$output .= '<option></option>';
	foreach ($apatente as $val)
	 {
	  $output .= '<option>'.$val.'</option>';
	 }
	$output .= '</select>';
	$output .= '</td>';
	$output .= '<td style="background-color: #ddd; border-left: solid;" colspan="2">Possesso auto</td>';
	$output .= '<td style="">';
    $output .= '<input type="checkbox" name="auto">';
	$output .= '</td>';
	$output .= '<td style="background-color: #ddd; border-left: solid;" colspan="2">Invalidit&agrave; documentata</td>';
	$output .= '<td style="">';
    $output .= '<input type="checkbox" name="stato_inv">';
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr style="border-bottom: solid;">';
	$output .= '<td style="background-color: #ddd; border-left: solid;">Situazione lavorativa</td>';
	$output .= '<td style="" colspan="3">';
	$output .= '<select name="sitlav" style="width: 100%;">';
	$output .= '<option></option>';
	foreach ($asitlav as $key => $val)
	 {
	  $output .= '<option value="'.$key.'">'.$val.'</option>';
	 }
	$output .= '</select>';
	$output .= '</td>';
	$output .= '<td style="background-color: #ddd; border-left: solid;" colspan="2">Situazione abitativa</td>';
	$output .= '<td style="" colspan="3">';
	$output .= '<select name="alloggio" style="width: 100%;">';
	$output .= '<option></option>';
	foreach ($aalloggio as $key => $val)
	 {
	  $output .= '<option value="'.$key.'">'.$val.'</option>';
	 }
	$output .= '</select>';
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '<tr style="border-bottom: solid;">';
	$output .= '<td style="background-color: #ddd; border-left: solid;">Grave esclusione abitativa</td>';
	$output .= '<td style="">';
    $output .= '<input type="checkbox" name="sfd">';
	$output .= '</td>';
	$output .= '<td style="background-color: #ddd; border-left: solid;" colspan="2">Persona sola</td>';
	$output .= '<td style="">';
    $output .= '<input type="checkbox" name="monocomponente">';
	$output .= '</td>';
	$output .= '<td style="background-color: #ddd; border-left: solid;" colspan="2">Accompagnamento specifico</td>';
	$output .= '<td style="">';
    $output .= '<input type="checkbox" name="accompagnamento">';
	$output .= '</td>';
	$output .= '</tr>';
	$output .= '</table>';
	$output .= '<hr>';
	$output .= '<input type="submit" name="pulsante" value="Procedi" />';
	$output .= '<input type="reset" name="reset" value="Elimina le scelte" style="margin-left: 5px;" />';
	$output .= '</form>';
	$output .= '</div>';
	$output .= '</div>';
   }

if ($azione == 'elenco')
   {
	// variabili
	$idcentro = $_POST['idcentro']; $chiave .= trova_diocesi_centro($idcentro).'<br>';
    $anno = $_POST['anno']; $chiave .= 'Aiutate nel '.$anno.'<br>'; 

	// assemblaggio tabelle interessate
	$sql = 'SELECT DISTINCT(t1.IDNUCLEO) FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as t3 USING(IDANAG) WHERE t1.IDCENTRO = '.$idcentro.' AND (t2.DATAFINE IS NULL OR t2.DATAFINE like "")'; 
	// aggiunta query età
	$eta1 = $_POST['eta1']; $eta2 = $_POST['eta2']; 
	if ($eta1 > 0 AND $eta1 <= $eta2) 
	   { 
        $dtnasc1 = date('Y') - $eta1; $dtnasc1 .= date('md');
        $sql .= ' AND t3.DTNASC <= "'.$dtnasc1.'"';
		$chiave .= 'Componenti maggiori di '.$eta1.' anni<br>'; 
	   }
	if ($eta2 < 100 AND $eta2 >= $eta1) 
	   { 
        $dtnasc2 = date('Y') - $eta2; $dtnasc2 .= date('md');
        $sql .= ' AND t3.DTNASC >= "'.$dtnasc2.'"';
		$chiave .= 'Componenti minori di '.$eta2.' anni<br>'; 
	   }
	// genere
	if (isset($_POST['sesso']))
	   {
		$sql .= ' AND t3.SESSO like "'.$_POST['sesso'].'"'; 
		$chiave .= 'Genere '.$asesso[$_POST['sesso']].'<br>'; 
	   }
	$dati = mysqli_query($conn, $sql); $nr = mysqli_num_rows($dati); 
	if ($nr > 0) // popolare il vettore disordinato con indice e nominativo titolare
	   { 
	    $aidnucleo = array(); $aidev = array();
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[$row[0]] = trova_titolare($row[0]); } 
		
		// successive selezioni
		// naz titolare
		if (isset($_POST['naz']))
		   {
			$chiave .= 'Nascita titolare : '.$_POST['naz'].'<br>'; 
			if ($_POST['naz'] == 'italiana') { $query_naz = 'AND t3.CCAT not like "Z%"'; }
			if ($_POST['naz'] == 'straniera') { $query_naz = 'AND t3.CCAT like "Z%"'; }
			$aidtemp = array();
			$sql = 'SELECT t1.IDNUCLEO, t3.NOMINATIVO FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as t3 USING(IDANAG) WHERE t1.IDCENTRO = '.$idcentro.' AND t2.TIPOFAM like "T" '.$query_naz;
			$dati = mysqli_query($conn, $sql);
			while ($row = mysqli_fetch_row($dati)) { $aidtemp[$row[0]] = $row[1]; }
			$aidnucleo = array_intersect_key($aidnucleo, $aidtemp); $nr = count($aidnucleo);
		   }
		// stato soggiorno stranieri
		if (!empty($_POST['ex_cttd']))
		   {
			$chiave .= 'Cittadinanza stranieri : '.$aex_cttd[$_POST['ex_cttd']].'<br>'; 
			$aidtemp = array();
			$sql = 'SELECT t1.IDNUCLEO, t3.NOMINATIVO FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as t3 USING(IDANAG) WHERE t1.IDCENTRO = '.$idcentro.' AND t3.EX_CTTD like "'.$_POST['ex_cttd'].'%" AND (t2.DATAFINE IS NULL OR t2.DATAFINE like "")';
			$dati = mysqli_query($conn, $sql);
			while ($row = mysqli_fetch_row($dati)) { $aidtemp[$row[0]] = $row[1]; }
			$aidnucleo = array_intersect_key($aidnucleo, $aidtemp); $nr = count($aidnucleo);
		   }
		// stato civile titolare
		if (!empty($_POST['stato']))
		   {
			$chiave .= 'Stato civile del titolare : '.$astatociv[$_POST['stato']].'<br>'; 
			$aidtemp = array();
			$sql = 'SELECT t1.IDNUCLEO FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_scheda_main as t2 USING(IDNUCLEO) LEFT JOIN ca3_scheda_main as t3 ON (t2.IDNUCLEO=t3.IDNUCLEO AND t2.IDCENTRO=t3.IDCENTRO AND t2.IDSCHEDA < t3.IDSCHEDA) WHERE t3.IDSCHEDA IS NULL AND t2.IDCENTRO = '.$idcentro.' AND t2.STATO like "'.$_POST['stato'].'"';
			$dati = mysqli_query($conn, $sql);
			while ($row = mysqli_fetch_row($dati)) { $aidtemp[$row[0]] = trova_titolare($row[0]); }
			$aidnucleo = array_intersect_key($aidnucleo, $aidtemp); $nr = count($aidnucleo);
		   }
		// ISEE + anno
		if (!empty($_POST['isee']))
		   {
			$chiave .= 'ISEE anno '.$_POST['isee_scad'].' minore di '.$_POST['isee'].'<br>'; 
			$aidtemp = array();
			$sql = 'SELECT t1.IDNUCLEO FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_scheda_main as t2 USING(IDNUCLEO) WHERE t2.IDCENTRO = '.$idcentro.' AND t2.ISEE <= "'.$_POST['isee'].'" AND t2.ISEE_SCAD like "'.$_POST['isee_scad'].'"';
			$dati = mysqli_query($conn, $sql);
			while ($row = mysqli_fetch_row($dati)) { $aidtemp[$row[0]] = trova_titolare($row[0]); }
			$aidnucleo = array_intersect_key($aidnucleo, $aidtemp); $nr = count($aidnucleo);
		   }
		// titolo di studio
		if (!empty($_POST['titstu']))
		   {
			$chiave .= 'Titolo di studio nel nucleo familiare : <span style="background-color: yellow;">'.$atitstu[$_POST['titstu']].'</span><br>'; 
			$aidtemp = array(); 
			$sql = 'SELECT DISTINCT(t1.IDNUCLEO), t2.IDANAG FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_scheda_skill as t2 USING(IDNUCLEO) LEFT JOIN ca3_scheda_skill as t3 ON (t2.IDANAG=t3.IDANAG AND t2.IDCENTRO=t3.IDCENTRO AND t2.IDSKILL < t3.IDSKILL) WHERE t3.IDSKILL IS NULL AND t2.IDCENTRO = '.$idcentro.' AND t2.TITSTU like "'.$_POST['titstu'].'"'; 
			$dati = mysqli_query($conn, $sql);
			while ($row = mysqli_fetch_row($dati)) 
			 { 
		      $sql2 = 'SELECT DATAFINE FROM ca3_nucleo WHERE IDANAG = '.$row[1]; 
			  $dati2 = mysqli_query($conn, $sql2);
			  $row2 = mysqli_fetch_row($dati2);
			  if (!$row2[0]) { $aidtemp[$row[0]] = trova_titolare($row[0]); $aidev[] = $row[1]; }
			 }
			$aidnucleo = array_intersect_key($aidnucleo, $aidtemp); $nr = count($aidnucleo);
		   }
		// conoscenza PC/Office
		if (isset($_POST['office']))
		   {
			$chiave .= '<span style="background-color: yellow;">Conoscenze di informatica nel nucleo familiare</span><br>'; 
			$aidtemp = array();
			$sql = 'SELECT DISTINCT(t1.IDNUCLEO), t2.IDANAG FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) INNER JOIN ca3_scheda_skill as t3 USING(IDANAG) WHERE t3.IDCENTRO = '.$idcentro.' AND t3.OFFICE like "S" AND (t2.DATAFINE IS NULL OR t2.DATAFINE like "")'; 
			$dati = mysqli_query($conn, $sql);
			while ($row = mysqli_fetch_row($dati)) { $aidtemp[$row[0]] = trova_titolare($row[0]); $aidev[] = $row[1]; }
			$aidnucleo = array_intersect_key($aidnucleo, $aidtemp); $nr = count($aidnucleo);
		   }
		// patente
		if (!empty($_POST['patente']))
		   {
			$chiave .= '<span style="background-color: yellow;">Possesso patente di guida '.$_POST['patente'].'</span><br>'; 
			$aidtemp = array();
			$sql = 'SELECT DISTINCT(t1.IDNUCLEO), t2.IDANAG FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) INNER JOIN ca3_scheda_skill as t3 USING(IDANAG) WHERE t3.IDCENTRO = '.$idcentro.' AND t3.PATENTE like "'.$_POST['patente'].'" AND (t2.DATAFINE IS NULL OR t2.DATAFINE like "")'; 
			$dati = mysqli_query($conn, $sql);
			while ($row = mysqli_fetch_row($dati)) { $aidtemp[$row[0]] = trova_titolare($row[0]); $aidev[] = $row[1]; }
			$aidnucleo = array_intersect_key($aidnucleo, $aidtemp); $nr = count($aidnucleo);
		   }
		// possesso auto
		if (isset($_POST['auto']))
		   {
			$chiave .= '<span style="background-color: yellow;">Possesso auto</span><br>'; 
			$aidtemp = array();
			$sql = 'SELECT DISTINCT(t1.IDNUCLEO), t2.IDANAG FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_scheda_skill as t2 USING(IDNUCLEO) LEFT JOIN ca3_scheda_skill as t3 ON (t2.IDANAG=t3.IDANAG AND t2.IDCENTRO=t3.IDCENTRO AND t2.IDSKILL < t3.IDSKILL) WHERE t3.IDSKILL IS NULL AND t2.IDCENTRO = '.$idcentro.' AND t2.AUTO like "S"'; 
			$dati = mysqli_query($conn, $sql);
			while ($row = mysqli_fetch_row($dati)) 
			 { 
		      $sql2 = 'SELECT DATAFINE FROM ca3_nucleo WHERE IDANAG = '.$row[1]; 
			  $dati2 = mysqli_query($conn, $sql2);
			  $row2 = mysqli_fetch_row($dati2);
			  if (!$row2[0]) { $aidtemp[$row[0]] = trova_titolare($row[0]); $aidev[] = $row[1]; }
			 }
			$aidnucleo = array_intersect_key($aidnucleo, $aidtemp); $nr = count($aidnucleo);
		   }
		// invalidità
		if (isset($_POST['stato_inv']))
		   {
			$chiave .= '<span style="background-color: yellow;">Invalidit&agrave; documentata</span><br>'; 
			$aidtemp = array();
			$sql = 'SELECT DISTINCT(t1.IDNUCLEO), t2.IDANAG FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) INNER JOIN ca3_scheda_salute as t3 USING(IDANAG) WHERE t3.IDCENTRO = '.$idcentro.' AND t3.STATO_INV like "S" AND (t2.DATAFINE IS NULL OR t2.DATAFINE like "")'; 
			$dati = mysqli_query($conn, $sql);
			while ($row = mysqli_fetch_row($dati)) { $aidtemp[$row[0]] = trova_titolare($row[0]); $aidev[] = $row[1]; }
			$aidnucleo = array_intersect_key($aidnucleo, $aidtemp); $nr = count($aidnucleo);
		   }
		// lavoro
		if (!empty($_POST['sitlav']))
		   {
			$chiave .= 'Situazione lavorativa nel nucleo familiare : <span style="background-color: yellow;">'.$asitlav[$_POST['sitlav']].'</span><br>'; 
			$aidtemp = array(); 
			$sql = 'SELECT DISTINCT(t1.IDNUCLEO), t2.IDANAG FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_scheda_lavoro as t2 USING(IDNUCLEO) LEFT JOIN ca3_scheda_lavoro as t3 ON (t2.IDANAG=t3.IDANAG AND t2.IDCENTRO=t3.IDCENTRO AND t2.IDLAVORO < t3.IDLAVORO) WHERE t3.IDLAVORO IS NULL AND t2.IDCENTRO = '.$idcentro.' AND t2.SITLAV like "'.$_POST['sitlav'].'"'; 
			$dati = mysqli_query($conn, $sql);
			while ($row = mysqli_fetch_row($dati)) 
			 { 
		      $sql2 = 'SELECT DATAFINE FROM ca3_nucleo WHERE IDANAG = '.$row[1]; 
			  $dati2 = mysqli_query($conn, $sql2);
			  $row2 = mysqli_fetch_row($dati2);
			  if (!$row2[0]) { $aidtemp[$row[0]] = trova_titolare($row[0]); $aidev[] = $row[1]; }
			 }
			$aidnucleo = array_intersect_key($aidnucleo, $aidtemp); $nr = count($aidnucleo);
		   }
		// casa
		if (!empty($_POST['alloggio']))
		   {
			$chiave .= 'Situazione abitativa del nucleo familiare : '.$aalloggio[$_POST['alloggio']].'<br>'; 
			$aidtemp = array();
			$sql = 'SELECT t1.IDNUCLEO FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_scheda_casa as t2 USING(IDNUCLEO) LEFT JOIN ca3_scheda_casa as t3 ON (t2.IDNUCLEO=t3.IDNUCLEO AND t2.IDCENTRO=t3.IDCENTRO AND t2.IDSCHEDA_CASA < t3.IDSCHEDA_CASA) WHERE t3.IDSCHEDA_CASA IS NULL AND t2.IDCENTRO = '.$idcentro.' AND t2.ALLOGGIO like "'.$_POST['alloggio'].'"';
			$dati = mysqli_query($conn, $sql);
			while ($row = mysqli_fetch_row($dati)) { $aidtemp[$row[0]] = trova_titolare($row[0]); }
			$aidnucleo = array_intersect_key($aidnucleo, $aidtemp); $nr = count($aidnucleo);
		   }
		// sfd
		if (isset($_POST['sfd']))
		   {
			$chiave .= 'Grave esclusione abitativa<br>'; 
			$aidtemp = array();
			$sql = 'SELECT t1.IDNUCLEO FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_scheda_contatti as t2 USING(IDNUCLEO) LEFT JOIN ca3_scheda_contatti as t3 ON (t2.IDNUCLEO=t3.IDNUCLEO AND t2.IDCENTRO=t3.IDCENTRO AND t2.IDSCHEDA_CONTATTI < t3.IDSCHEDA_CONTATTI) WHERE t3.IDSCHEDA_CONTATTI IS NULL AND t2.IDCENTRO = '.$idcentro.' AND t2.SFD like "S"';
			$dati = mysqli_query($conn, $sql);
			while ($row = mysqli_fetch_row($dati)) { $aidtemp[$row[0]] = trova_titolare($row[0]); }
			$aidnucleo = array_intersect_key($aidnucleo, $aidtemp); $nr = count($aidnucleo);
		   }
		// mono componente
		if (isset($_POST['monocomponente']))
		   {
			$chiave .= 'Persona sola<br>'; 
			$aidtemp = array();
			$sql = 'SELECT t1.IDNUCLEO, count(*) as FAM FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) WHERE t1.IDCENTRO = '.$idcentro.' GROUP BY t1.IDNUCLEO HAVING FAM = 1';
			$dati = mysqli_query($conn, $sql);
			while ($row = mysqli_fetch_row($dati)) { $aidtemp[$row[0]] = trova_titolare($row[0]); }
			$aidnucleo = array_intersect_key($aidnucleo, $aidtemp); $nr = count($aidnucleo);
		   }
		// accompagnamento specifico
		if (isset($_POST['accompagnamento']))
		   {
			$chiave .= 'Accompagnamento specifico<br>'; 
			$aidtemp = array();
			$sql = 'SELECT t1.IDNUCLEO FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca2_anag_dett as t2 USING(IDNUCLEO) WHERE t2.IDCENTRO = '.$idcentro.' AND t2.FLAG like "S"'; 
			$dati = mysqli_query($conn, $sql);
			while ($row = mysqli_fetch_row($dati)) { $aidtemp[$row[0]] = trova_titolare($row[0]); }
			$aidnucleo = array_intersect_key($aidnucleo, $aidtemp); $nr = count($aidnucleo);
		   }
		asort($aidnucleo);
	   }

	$output .= '<form method="post" action="?azione=estrazione">';
    $output .= '<div style="margin-left: 12px; font-weight: bold; font-size: .9em;">Condizioni di selezione :<br /></div>';
    $output .= '<div style="margin-left: 12px; margin-bottom: 15px; font-size: .9em;">'.$chiave.'</div>';
	$output .= '<div style="margin: 0 12px 0 12px; font-size: .9em;"><b>Persone/famiglie trovate : </b>'.$nr;
    if ($nr > 0) { $output .= '<span style="float: right;"><input type="submit" value="Estrai tabella Excel"></span>'; }
	$output .= '<input type="hidden" name="idcentro" value="'.$_POST['idcentro'].'">';
	$output .= '</div>';
	
	if ($nr > 0)
	   {
		$output .= '<table style="width: 98%; margin: 20px 0 0 12px; font-size: .8em; border-top: solid; border-bottom: solid;" cellpadding="6">';
		$output.='<tr bgcolor="#dddddd">';
		$output.='<th width="67%">';
		$output .= '<div style="float: left; width: 40%; font-weight: bold;">NOMINATIVO</div>';
		$output .= '<div style="float: left; width: 6%; font-weight: bold;">MF</div>';
		$output .= '<div style="float: left; width: 21%; font-weight: bold;">COD. FISCALE</div>';
		$output .= '<div style="float: left; width: 16%; font-weight: bold;">DATA NASCITA</div>';
		$output .= '<div style="float: left; width: 17%; font-weight: bold;">RUOLO</div>';
		$output.='</th>';
		$output.='<th width="30%" style="font-weight: bold;">SUPPORTO CdA</th>';
		$output.='<th width="3%"></th>';
		$output.='</tr>';
		
		foreach ($aidnucleo as $idnucleo => $nom_tit)
		 {
		  $output .= '<input type="hidden" name="sel_'.strzero($idnucleo,6).'" value="X">';
		  $sql_tit = 'SELECT t1.CODFISC, t1.DTNASC, t1.SESSO, t1.IDANAG FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.TIPOFAM like "T" AND t2.IDNUCLEO = '.$idnucleo;
		  $dati_tit = mysqli_query($conn,$sql_tit);
		  $row_tit = mysqli_fetch_row($dati_tit); $idanag = $row_tit[3];
  	      $output .= '<tr style="border-top: solid;">';
		  $ev_color = '';
		  if (in_array($idanag,$aidev)) { $ev_color = 'background-color: yellow;'; } 
		  $output .= '<td style="vertical-align: top; ">';
		  $output .= '<div style="float: left; width: 40%; font-weight: bold;"><span style="'.$ev_color.'">'.$nom_tit.'</span> ['.strzero($idanag,6).']</div>';
		  $output .= '<div style="float: left; width: 6%; font-weight: bold;">'.$row_tit[2].'</div>';
		  $output .= '<div style="float: left; width: 21%; font-weight: bold;">'.$row_tit[0].'</div>';
		  $output .= '<div style="float: left; width: 16%; font-weight: bold;">'.ctod($row_tit[1]).'</div>';
		  $output .= '<div style="float: left; width: 17%; font-weight: bold; padding-bottom: 5px;">TITOLARE</div>';
		  $sql_fam = 'SELECT t2.NOMINATIVO, t2.CODFISC, t2.DTNASC, t1.TIPOFAM, t1.DATAFINE, t2.SESSO, t2.IDANAG FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE IDNUCLEO = '.$idnucleo.' AND TIPOFAM not like "T" ORDER BY t1.TIPOFAM';
		  $dati_fam = mysqli_query($conn,$sql_fam); $nf = mysqli_num_rows($dati_fam); 
		  if ($nf > 0)
		     {
			  while ($row_fam = mysqli_fetch_row($dati_fam))
			   {
				  $ev_color = '';
				  if (in_array($row_fam[6],$aidev)) { $ev_color = 'background-color: yellow;'; } 
				  $output .= '<div style="clear: both; border-top: solid 1px;"></div>';
				  $output .= '<div style="float: left; width: 40%; padding: 5px 0 5px 0;"><span style="'.$ev_color.'">'.$row_fam[0].'</span> ['.$row_fam[6].']';
				  if ($row_fam[4])	 
					 { $output .= '<div style="color: red; font-style: italic;">Lascia il nucleo '.ctod($row_fam[4]).'</div>'; }
				  $output .= '</div>';
				  $output .= '<div style="float: left; width: 6%; padding: 5px 0 5px 0;">'.$row_fam[5].'</div>';
				  $output .= '<div style="float: left; width: 21%; padding: 5px 0 5px 0;">'.$row_fam[1].'</div>';
				  $output .= '<div style="float: left; width: 16%; padding: 5px 0 5px 0;">'.ctod($row_fam[2]).'</div>';
				  $output .= '<div style="float: left; width: 17%; padding: 5px 0 5px 0;">'.$atipofam[$row_fam[3]].'</div>';
			   }
             }			   
		  $output .= '<td valign="top" style="">';
		  $output .= '<div style="color: red; font-style: italic; padding: 0 0 5px 5px;">Codice nucleo '.$idnucleo.'</div>';
		  $sql2 = 'SELECT a1.IDCENTRO, a2.IDDIOCESI, a1.IN_CARICO, a1.IN_CARICO_FINE, a1.NUMPRA, a1.ULTAGG FROM ca2_anag_dett as a1 INNER JOIN ca2_centri as a2 USING(IDCENTRO) WHERE IDNUCLEO = '.$idnucleo.' ORDER BY a2.IDDIOCESI, a1.IDCENTRO';
		  $dati2 = mysqli_query($conn,$sql2);
		  while ($row2 = mysqli_fetch_row($dati2))
		   {
			$idcentro = $row2[0]; $iddiocesi = $row2[1];
			$output .= '<div style="background-color: #eee; padding: 5px; font-size: .9em; margin-bottom: 5px;">';
			$output .= '<b>Diocesi di '.trova_diocesi($iddiocesi).'</b><br>'.trova_centro($idcentro);
			$output .= '<br>Supportato dal '.ctod($row2[2]);
			if ($row2[3]) { $output .= '<span style="background-color: yellow;"> al '.ctod($row2[3]).'</span>'; }
			if ($row2[5]) { $output .= '<br>Ultimo aggiornamento : '.ctod($row2[5]); }
			if ($row2[4]) { $output .= '<div style="color: red; font-style: italic;">Pratica '.$row2[4].'</div>'; }
			$output .= '</div>';
		   }
		  $output .= '</td>';
		  $output .= '<td valign="top" style="">';
  		  $output .= '<a href="sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$_POST['idcentro'].'" title="Visualizza la scheda del nucleo" target="_blank"><img src="images/arrow_dx.png" height="20" border="0"></a>';
		  $output .= '</td>';
		  $output .= '</tr>';
		 }
		$output.='</table>';
	   }	
	$output.='</form>';
   }

if ($azione == 'estrazione')
   { 
	$output .= '<html><body>';
	$output .= '<table border="1">';
	$output .= '<tr>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>ID Matriosca</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Nominativo</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Codice Fiscale</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Genere</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Data nascita</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Luogo nascita</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Stato/Nazione nascita</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Date supporto</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Consenso trattamento dati</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Numero pratica</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Ultimo aggiornamento</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Componenti nucleo</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Numero figli</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Numero minori</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Stato civile</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>ISEE</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Scadenza ISEE</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Senza dimora</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Parrocchia</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Residenza</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Telefono</b></td>';
	$output .= '</tr>';

	foreach ($_POST as $key => $val) 
	 {
	  if (substr($key,0,4) == 'sel_')
	     {
		  $idnucleo = intval(substr($key,4,6));
		  $sql_anag = 'SELECT t1.* FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.TIPOFAM like "T" AND t2.IDNUCLEO = '.$idnucleo;
		  $dati_anag = mysqli_query($conn, $sql_anag); 	
		  $row_anag = mysqli_fetch_assoc($dati_anag);
		  $ccat = $row_anag['CCAT'];
		  if ($ccat AND substr($ccat,0,1) != 'Z') { $naz = 'ITALIA'; $lgnasc = trova_ccat($ccat); }
		  else { $lgnasc = ''; $naz = trova_stato($ccat); }
		  // carico
		  $sql_dett = 'SELECT IN_CARICO, IN_CARICO_FINE, NUMPRA, ULTAGG, CONSENSO FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_POST['idcentro']; 
		  $dati_dett = mysqli_query($conn, $sql_dett); 	
		  $row_dett = mysqli_fetch_assoc($dati_dett);
		  $in_carico = ctod($row_dett['IN_CARICO']);
		  if ($row_dett['IN_CARICO_FINE']) { $in_carico .= ' - '.ctod($row_dett['IN_CARICO_FINE']); }
		  // famiglia
		  $nucleo = 1; $figli = 0; $minori = 0;
		  $sql_fam = 'SELECT t1.TIPOFAM, t2.DTNASC FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.IDNUCLEO = '.$idnucleo.' AND (t1.DATAFINE IS NULL OR t1.DATAFINE like "") AND t1.TIPOFAM not like "T"'; 
		  $dati_fam = mysqli_query($conn, $sql_fam); 	
		  if (mysqli_num_rows($dati_fam) > 0)
		     {
			  while ($row_fam = mysqli_fetch_row($dati_fam))
			   {
				$nucleo++;
				if ($row_fam[0] == 'F') { $figli++; }
				//$annomagg = date('Y') - 18;
				//if ($row_fam[1] AND substr($row_fam[1],0,4) >= $annomagg) { $minori++; }
				if ($row_fam[1] AND datediff("A",$row_fam[1],date('Ymd')) < 18) { $minori++; }
			   }
			 }  
		  // _main 
		  $statociv = ''; $isee = ''; $isee_scad = '';
		  $sql_main = 'SELECT STATO, ISEE, ISEE_SCAD FROM ca3_scheda_main WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_POST['idcentro'].' ORDER BY DATAAGG DESC'; 
		  $dati_main = mysqli_query($conn, $sql_main); 	
		  if (mysqli_num_rows($dati_main) > 0)
		     {
			  $row_main = mysqli_fetch_row($dati_main);
			  $statociv = $astatociv[$row_main[0]];
			  if ($row_main[2]) { $isee = number_format($row_main[1],2,',',''); $isee_scad = ctod($row_main[2]); }
			 } 
		  // contatti 
		  $sfd = 'N'; $parrocchia = ''; $residenza = ''; $tel = '';
		  $sql_cont = 'SELECT SFD, CODICE_P, INDRES, ISTATRES, TEL FROM ca3_scheda_contatti WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_POST['idcentro'].' ORDER BY DATAAGG DESC'; 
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
		  
		  $output .= '<tr bgcolor="#ffffff">';
		  $output .= '<td style="text-align: center;">'.$idnucleo.'</td>'; 
		  $output .= '<td style="">'.$row_anag['NOMINATIVO'].'</td>'; 
		  $output .= '<td style="text-align: center;">'.$row_anag['CODFISC'].'</td>';
		  $output .= '<td style="text-align: center;">'.$row_anag['SESSO'].'</td>';
		  $output .= '<td style="text-align: center;">'.ctod($row_anag['DTNASC']).'</td>';
		  $output .= '<td style="">'.$lgnasc.'</td>'; 
		  $output .= '<td style="">'.$naz.'</td>'; 
		  $output .= '<td style="text-align: center;">'.$in_carico.'</td>';
		  $output .= '<td style="text-align: center;">'.$row_dett['CONSENSO'].'</td>';
		  $output .= '<td style="text-align: center;">'.$row_dett['NUMPRA'].'</td>';
		  $output .= '<td style="text-align: center;">'.ctod($row_dett['ULTAGG']).'</td>';
		  $output .= '<td style="text-align: center;">'.$nucleo.'</td>';
		  $output .= '<td style="text-align: center;">'.$figli.'</td>';
		  $output .= '<td style="text-align: center;">'.$minori.'</td>';
		  $output .= '<td style="">'.$statociv.'</td>';
		  $output .= '<td style="">'.$isee.'</td>';
		  $output .= '<td style="text-align: center;">'.$isee_scad.'</td>';
		  $output .= '<td style="text-align: center;">'.$sfd.'</td>';
		  $output .= '<td style="">'.$parrocchia.'</td>';
		  $output .= '<td style="">'.$residenza.'</td>';
		  $output .= '<td style="">'.$tel.'</td>';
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