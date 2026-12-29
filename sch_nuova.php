<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

$output = '';

$azione = 'newscheda';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
$idnucleo = 0;
if (isset($_GET['idnucleo'])) { $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idnucleo'])) { $idnucleo = filter_input (INPUT_POST, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
$idcentro = $_SESSION['idcentroop'];
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
$nominativo = '';
if (isset($_GET['nominativo'])) { $nominativo = filter_input (INPUT_GET, 'nominativo', FILTER_SANITIZE_STRING); }
if (isset($_POST['nominativo'])) { $nominativo = filter_input (INPUT_POST, 'nominativo', FILTER_SANITIZE_STRING); }
$codfisc = '';
if (isset($_GET['codfisc'])) { $codfisc = filter_input (INPUT_GET, 'codfisc', FILTER_SANITIZE_STRING); }
if (isset($_POST['codfisc'])) { $codfisc = filter_input (INPUT_POST, 'codfisc', FILTER_SANITIZE_STRING); }
$newtit = 'N';
if (isset($_GET['newtit'])) { $newtit = filter_input (INPUT_GET, 'newtit', FILTER_SANITIZE_STRING); }

if ($azione == 'newscheda')
   { 
    // verifica doppio inserimento codice fiscale
	if (trim($codfisc) AND $newtit == 'N')
	   {
		$sql = 'SELECT t2.IDNUCLEO FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t1.CODFISC like "'.$codfisc.'"';
		$dati = mysqli_query($conn,$sql);
		if (mysqli_num_rows($dati) > 0)
		   {
		    $row=mysqli_fetch_row($dati);
			$idnucleo = $row[0];
			$sql2 = 'SELECT IDANAG_DETT FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
			$dati2 = mysqli_query($conn,$sql2);
			if (mysqli_num_rows($dati2) > 0)
			   { header('Location:sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro); exit; }
		    else
			   { header('Location:sch_condivisa.php?idnucleo='.$idnucleo); exit; }
		   }
	   }
	//
	
	$intpagina = 'Nuova scheda anagrafica e inizio supporto';
	
	$dtnasc_ctr = ''; $sesso_ctr = ''; $ccat = ''; $lgnasc_ctr = '';
	$minorenne = date('Y') - 18; 
	$minorenne = $minorenne.date('-m-d');
	if ($codfisc)
	   {
		// verifica codice Fiscale
		$cf_ctr = new CodiceFiscale();
		$cf_ctr ->SetCF($codfisc); 
		if ($cf_ctr->GetCodiceValido()) 
		   { 
			if ($cf_ctr->GetAANascita() <= date('y')) 
			   { $anno_nascita_ctr = '20'.$cf_ctr->GetAANascita(); } else { $anno_nascita_ctr = '19'.$cf_ctr->GetAANascita(); }
			$dtnasc_ctr = $anno_nascita_ctr.$cf_ctr->GetMMNascita().$cf_ctr->GetGGNascita();
			$sesso_ctr = $cf_ctr->GetSesso();
			$ccat = $cf_ctr->GetComuneNascita();
			if (substr($ccat,0,1) != 'Z')
			   {
				$sql_ctr = 'SELECT COMUNE, PROV FROM '.$db_main.'.geo_istat_2025 WHERE CCAT like "'.$ccat.'"';
				$dati_ctr=mysqli_query($conn,$sql_ctr);
				$row_ctr=mysqli_fetch_row($dati_ctr);
				$lgnasc_ctr = $row_ctr[0].' '.$row_ctr[1]; 
			   }
 	       }
	   }	   

	// progressivo pratica centro
	$sql='SELECT MAX(NUMPRA+0) FROM ca2_anag_dett WHERE IDCENTRO = '.$idcentro;
    $dati=mysqli_query($conn,$sql);
    $row=mysqli_fetch_row($dati);
	$numpra_new = $row[0] + 1;
	
	$output .= '<div class="card shadow mb-4">';
	$output .= '<div class="card-header py-3">';
	$output .= '<div class="card-body">';
	
		$output .= '<form method="post" action="?azione=salva_newscheda">';
		$output .= '<input type="hidden" name="newtit" value="'.$newtit.'">';
		// nuova scheda anagrafica
	    $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
		$output .= '<tr style="">';
		$output .= '<td style="width: 10%; background-color: #ddd;">Nominativo</td>';
		$output .= '<td style="width: 30%;"><input type="text" name="nominativo" value="'.$nominativo.'" style="width: 100%;" required></td>';
		$output .= '<td style="width: 12%; background-color: #ddd;">Genere</td>';
		$output .= '<td style="width: 20%;">';
		$str_m = ''; $str_f = ''; 
		if ($sesso_ctr == 'M') { $str_m = 'checked'; }
		if ($sesso_ctr == 'F') { $str_f = 'checked'; }
		$output .= '<input type="radio" name="sesso" value="F" '.$str_f.' required>&nbsp;&nbsp;F';
		$output .= '&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" name="sesso" value="M" '.$str_m.'>&nbsp;&nbsp;M';
		$output .= '</td>'; 
		$output .= '<td style="width: 13%; background-color: #ddd;">Codice Fiscale</td>'; 
		$output .= '<td style="width: 15%;"><input type="text" name="codfisc" class="js-cf-check" value="'.$codfisc.'" style="width: 100%; text-transform: uppercase;" maxlength="16"></td>'; 
		$output .= '</tr>'; 
		$output .= '<tr style="">';
		$output .= '<td style="background-color: #ddd;">Nata/o in</td>';
		$output .= '<td style="">';
		if ($ccat AND substr($ccat,0,1) != 'Z') { $output .= 'ITALIA'; }
		else
		   {
			$output .= '<select name="ccat">';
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
        $output .= '<td style="background-color: #ddd;">Luogo nascita (IT)</td>'; 
		if (!$lgnasc_ctr) 
		   { 
			$output .= '<td style="">';
			$output .= '<input type="text" id="comune" name="comune" style="background-color: #dddddd; text-transform: uppercase; width: 100%;">';
			$output .= '</td>'; 
		   }
	    else 
		   { $output .= '<td style="">'.$lgnasc_ctr.'</td>'; }
		$output .= '<td style="background-color: #ddd;">Data nascita</td>'; 
		$output .= '<td style=""><input type="date" name="dtnasc" value="'.gma_new($dtnasc_ctr).'" style="width: 100%;" max="'.$minorenne.'" required></td>'; 
		$output .= '</tr>'; 
		$output .= '<tr style="">';
		$output .= '<td style="background-color: #ddd;">Ruolo familiare</td>';
		$output .= '<td style="">Persona sola o Capofamiglia - Titolare scheda</td>';
		$output .= '<input type="hidden" name="tipofam" value="T">';
		$output .= '</tr>'; 
			$output .= '<tr style="">';
			$output .= '<td style="background-color: #ddd;">Annotazioni</td>';
			$output .= '<td style="" ><input type="text" name="notefam"  style="width: 100%;"></td>';
			$output .= '<td style="background-color: #ddd;">Doc. identit&agrave;</td>';
			$output .= '<td style="vertical-align: top;">';
			$output .= '<select name="doc_id" style="">';
			$output .= '<option></option>';
			foreach ($adoc_id as $key => $val)
			 {
			  $output .= '<option value="'.$key.'">'.$val.'</option>';
			 }
			$output .= '</select>';
			$output .= '<td style="vertical-align: top;">Num. <input type="text" name="ndoc_id" style="width: 70%;" maxlength="30"></td>';
			$output .= '</td>';
			$output .= '<td style="text-align: right; vertical-align: top;">';
			$output .= '</td>';
			$output .= '</tr>'; 
		$output .= '</table>';
		
		// nuova presa in carico
		$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
		$output .= '<tr>';
		$output .= '<td style="width: 15%; background-color: #ddd;">Inizio supporto</td>';
		$output .= '<td style="width: 18%;">';
		$output .= '<input type="date" name="in_carico" value="'.date('Y-m-d').'" required style="width: 100%;">';
		$output .= '</td>';
		$output .= '<td style="width: 15%; background-color: #ddd;"></td>';
		$output .= '<td style="width: 17%;"></td>'; 
		$output .= '<td style="width: 33%; background-color: #ddd;" colspan="2"></td>';
		$output .= '</tr>';
		$output .= '<tr>';
		$output .= '<td style="background-color: #ddd;">Famiglia inviata da</td>';
		$output .= '<td style="">';
		$output .= '<select name="enteinv" style="width: 100%;">';
		$output .= '<option></option>';
		foreach ($aenteinv as $key => $val)
		 {
		  $output .= '<option value="'.$key.'">'.$val.'</option>';
		 }
		$output .= '</select>'; 
		$output .= '</td>'; 
		$output .= '<td style="background-color: #ddd;">Pratica Centro Ascolto</td>';
		$output .= '<td style="">';
		$output .= '<input type="text" name="numpra" value="'.$numpra_new.'" style="width: 100%;">';
		$output .= '</td>'; 
		$output .= '<td style="background-color: #ddd;">Pratica FEAD</td>';
		$output .= '<td style="">';
		$output .= '<input type="text" name="numfead" value="" style="width: 100%;">';
		$output .= '</td>'; 
		$output .= '</tr>';
		$output .= '<tr>';
		$output .= '<td style="font-size: .8em; line-height: 2em; border-top: solid 1px;" colspan="6">';
			$output .= '<input type="checkbox" name="consenso"> ';
			$output .= 'Consenso al trattamento dei dati particolari di cui all&rsquo;art. 9 GDPR, quali (a titolo esemplificativo), lo stato di salute e l&rsquo;orientamento religioso, per le finalit&agrave; indicate alla sezione 2.1 e 2.2 e 2.5 dell&rsquo;informativa';
		$output .= '<br>';
		$output .= '<input type="checkbox" name="flag"> Accompagnamento specifico';
		$output .= '</td>'; 
		$output .= '</tr>';
		$output .= '<tr>';
		$output .= '<td style="border-top: solid 1px;" colspan="6">';
		$output .= 'Sintesi delle problematiche evidenziate'; 
			$output .= '<table border="0" width="100%" cellpadding="4" align="center" rules="rows" style="border: solid; margin: 10px 0 0 0;">';
			$c = 4;
			foreach ($aproblematiche as $probl => $descrizione)
			 {
			  if ($c == 4) { $output .= '</tr><tr>'; $c = 0; }
				$output .= '<td style="width: 25%; background-color: '.$bgcolor.';"><input type="checkbox" name="probl_'.$probl.'"> '.$descrizione.'</td>';
			  $c++;
			 }
			$output .= '</tr>'; 
			$output .= '</table>';
		$output .= '</td>'; 
		$output .= '</tr>';
		$output .= '<tr>';
		$output .= '<td colspan="6" style="border-top: solid 1px;">';
		$output .= 'Annotazioni di carattere generale sulla persona o sulla famiglia';
		$output .= '<textarea name="incipit" style="width: 100%; height: 60px; margin-top: 7px; font-size: .9em;"></textarea>';
		$output .= '</td>'; 
		$output .= '</tr>';
		$output .= '<tr>';
		$output .= '<td colspan="6" style="border-top: solid 1px;">';
		$output .= 'Annotazioni relative alla fruizione dei servizi (Es. Mensa, Dormitorio, Distribuzioni)';
		$output .= '<textarea name="incipit_servizi" style="width: 100%; height: 60px; margin-top: 7px; font-size: .9em;"></textarea>';
		$output .= '</td>'; 
		$output .= '</tr>';

		if ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) 
		   {
			$output .= '<tr><td colspan="6" style="border-top: solid 1px;">';
			$output .= '<input type="submit" name="conferma_newscheda" value="Conferma e salva i dati" />';
			$output .= '</td>'; 
			$output .= '</tr>'; 
		   }
		$output .= '</table>'; 
		$output .= '</form>';

	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
   }

if ($azione == 'salva_newscheda')
   { 
    $blocco_salva = false;
    if (isset($_POST['conferma_newscheda']))
	   {
		// INSERIMENTO ANAGRAFICA
		$nominativo = (string)($_POST['nominativo'] ?? ''); $dtnasc = amg_new($_POST['dtnasc'] ?? ''); $newtit = $_POST['newtit'] ?? 'N';
		// controllo nominativo e doppio inserimento nominativo con confronto anche su data nascita
		$nominativo = strtoupper(str_replace('  ',' ',$nominativo));
		$nominativo = preg_replace('/[0-9\*()]/', '', $nominativo); 
		$nominativo = preg_replace('/XXX/', '', $nominativo); 
		$nominativo = preg_replace('/YYY/', '', $nominativo); 
		$nominativo = trim($nominativo); 

		// 1) Controllo bloccante su CODICE FISCALE (validita formale + anti-duplicato PRIMA di creare un nuovo nucleo)
		$codfisc_in = strtoupper(trim((string)($_POST['codfisc'] ?? '')));
		$idanag = 0; $sesso = ''; $ccat = ''; $codfisc = '';
		if ($codfisc_in !== '')
		   {
			$cf_ctr = new CodiceFiscale();
			$cf_ctr->SetCF($codfisc_in);
			if (!$cf_ctr->GetCodiceValido())
			   {
				$blocco_salva = true;
				$intpagina = 'Salvataggio bloccato: Codice Fiscale non valido';
				$output .= '<div class="card shadow mb-4" style="border: 2px solid #c82333;"><div class="card-body">';
				$output .= '<h5 style="color: #c82333; font-weight: bold;">Attenzione: il Codice Fiscale inserito non &egrave; valido</h5>';
				$output .= '<p>Hai inserito: <b>'.htmlspecialchars($codfisc_in).'</b><br>';
				$output .= 'Motivo rilevato: <b style="color: #c82333;">'.htmlspecialchars((string)$cf_ctr->GetErrore()).'</b></p>';
				$output .= '<p>La scheda <b>non &egrave; stata creata</b> per evitare errori e doppioni. Controlla eventuali refusi (ad esempio il codice del comune di nascita o l&rsquo;ultima lettera di controllo).</p>';
				$output .= '<button type="button" class="btn btn-primary" onclick="window.history.back();">Torna indietro e correggi</button>';
				$output .= '</div></div>';
			   }
			else
			   {
				$codfisc = $codfisc_in;
				$cf_esc = mysqli_real_escape_string($conn, $codfisc);
				// Verifica se esiste gia un nucleo con questo Codice Fiscale
				if ($newtit == 'N')
				   {
					$sql_dup = 'SELECT t1.IDANAG, t1.NOMINATIVO, t2.IDNUCLEO FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE UPPER(TRIM(t1.CODFISC)) = "'.$cf_esc.'" ORDER BY t2.IDNUCLEO DESC LIMIT 1';
					$dati_dup = mysqli_query($conn, $sql_dup);
					if ($dati_dup && mysqli_num_rows($dati_dup) > 0)
					   {
						$row_dup = mysqli_fetch_assoc($dati_dup);
						$idnuc_es = intval($row_dup['IDNUCLEO']);
						$sql_c = 'SELECT IDANAG_DETT FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnuc_es.' AND IDCENTRO = '.intval($idcentro);
						$dati_c = mysqli_query($conn, $sql_c);
						$url_es = ($dati_c && mysqli_num_rows($dati_c) > 0)
						        ? 'sch_nucleo.php?idnucleo='.$idnuc_es.'&idcentro='.intval($idcentro)
						        : 'sch_condivisa.php?idnucleo='.$idnuc_es;
						$blocco_salva = true;
						$intpagina = 'Salvataggio bloccato: Codice Fiscale gi&agrave; registrato';
						$output .= '<div class="card shadow mb-4" style="border: 2px solid #d39e00; background-color: #fff3cd;"><div class="card-body">';
						$output .= '<h5 style="color: #856404; font-weight: bold;">Persona gi&agrave; presente in Matriosca (evitato doppione)</h5>';
						$output .= '<p>Il Codice Fiscale <b>'.htmlspecialchars($codfisc).'</b> &egrave; gi&agrave; associato a <b>'.htmlspecialchars((string)$row_dup['NOMINATIVO']).'</b> nel nucleo <b>['.strzero($idnuc_es,6).']</b>.</p>';
						$output .= '<p>Per evitare schede duplicate, apri direttamente la scheda esistente (da l&igrave; potrai prendere in carico il nucleo presso il tuo Centro se appartiene a un altro Centro).</p>';
						$output .= '<a href="'.$url_es.'" class="btn btn-primary">Apri la scheda esistente ['.strzero($idnuc_es,6).']</a> ';
						$output .= '<button type="button" class="btn btn-secondary" onclick="window.history.back();">Torna indietro</button>';
						$output .= '</div></div>';
					   }
				   }
				if (!$blocco_salva)
				   {
					if ($cf_ctr->GetAANascita() <= date('y')) 
					   { $anno_nascita_ctr = '20'.$cf_ctr->GetAANascita(); } else { $anno_nascita_ctr = '19'.$cf_ctr->GetAANascita(); }
					$dtnasc = $anno_nascita_ctr.$cf_ctr->GetMMNascita().$cf_ctr->GetGGNascita();
					$sesso = $cf_ctr->GetSesso();
					$ccat = $cf_ctr->GetComuneNascita();
					// verifica presenza in anagrafe (senza nucleo)
					$sql = 'SELECT IDANAG FROM ca3_anagrafe WHERE UPPER(TRIM(CODFISC)) = "'.$cf_esc.'"';
					$dati = mysqli_query($conn,$sql);    
					if ($dati && mysqli_num_rows($dati) > 0) { $row = mysqli_fetch_row($dati); $idanag = intval($row[0]); }
				   }
			   }
		   }

		if (!$blocco_salva)
		   {
			$nom_esc = mysqli_real_escape_string($conn, $nominativo);
			$sql = 'SELECT t2.IDNUCLEO FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t1.NOMINATIVO like "'.$nom_esc.'" AND t1.DTNASC like "'.$dtnasc.'"';
			$dati = mysqli_query($conn,$sql);
			if ($dati && mysqli_num_rows($dati) > 0 AND $newtit == 'N')
			   {
				$row=mysqli_fetch_row($dati);
				$idnucleo = $row[0];
				$sql2 = 'SELECT IDANAG_DETT FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
				$dati2 = mysqli_query($conn,$sql2);
				if (mysqli_num_rows($dati2) > 0)
				   { header('Location:sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro); exit; }
				else
				   { header('Location:sch_condivisa.php?idnucleo='.$idnucleo); exit; }
			   }

			$tipofam = $_POST['tipofam'] ?? 'T';
			$notefam = addslashes((string)($_POST['notefam'] ?? ''));
			$doc_id = $_POST['doc_id'] ?? '';
			$ndoc_id = $_POST['ndoc_id'] ?? '';
			if ($codfisc === '')
			   {
				$sesso = $_POST['sesso'] ?? '';
				$dtnasc = amg_new($_POST['dtnasc'] ?? '');
				$ccat = $_POST['ccat'] ?? '';
				if (!empty($_POST['comune']))
				   {
					$com_esc = mysqli_real_escape_string($conn, trim((string)$_POST['comune']));
					$sql_com = 'SELECT CCAT FROM '.$db_main.'.geo_istat_2025 WHERE COMUNE like "'.$com_esc.'" AND TPGEO like "C"';
					$dati_com = mysqli_query($conn,$sql_com);    
					if ($dati_com && mysqli_num_rows($dati_com) > 0) { $row_com = mysqli_fetch_row($dati_com); $ccat = $row_com[0]; }
				   }
			   }
			// aggiorna anagrafe
			if ($idanag == 0)
			   {
			    $isql = 'INSERT INTO ca3_anagrafe(NOMINATIVO, SESSO, DTNASC, CCAT, CODFISC, IDOP, DOC_ID, NDOC_ID, DATAAGG) VALUES("'.$nom_esc.'", "'.$sesso.'", "'.$dtnasc.'", "'.$ccat.'", "'.$codfisc.'", '.$_SESSION['idop'].', "'.$doc_id.'", "'.$ndoc_id.'", "'.date('Ymd').'")';
				mysqli_query($conn,$isql);
				$idanag = mysqli_insert_id($conn);
			   }
			else
			   {
			    $isql = 'UPDATE ca3_anagrafe SET NOMINATIVO = "'.$nom_esc.'", SESSO = "'.$sesso.'", DTNASC = "'.$dtnasc.'", CCAT = "'.$ccat.'", CODFISC = "'.$codfisc.'", IDOP = '.$_SESSION['idop'].', DOC_ID = "'.$doc_id.'", NDOC_ID = "'.$ndoc_id.'", DATAAGG = "'.date('Ymd').'" WHERE IDANAG = '.$idanag;
				mysqli_query($conn,$isql);
			   }
			// ultimo idnucleo
			$sql_last = 'SELECT max(IDNUCLEO) FROM ca3_nucleo';
			$dati_last = mysqli_query($conn,$sql_last);
			$row_last = mysqli_fetch_row($dati_last);
			$idnucleo = $row_last[0] + 1;
			// aggiorna nucleo
			$isql = 'INSERT INTO ca3_nucleo(IDANAG, IDNUCLEO, NOTEFAM, TIPOFAM, IDCENTRO, DATAAGG) VALUES('.$idanag.', '.$idnucleo.', "'.$notefam.'", "'.$tipofam.'", '.$_SESSION['idcentroop'].', "'.date('Ymd').'")';
			mysqli_query($conn,$isql);
			
			// INSERIMENTO PRESA IN carico
			$in_carico = amg_new($_POST['in_carico'] ?? '');
			$consenso = 'N'; if (isset($_POST['consenso'])) { $consenso = 'S'; }
			$flag = 'N'; if (isset($_POST['flag'])) { $flag = 'S'; }
			$enteinv = $_POST['enteinv'] ?? ''; $numpra = $_POST['numpra'] ?? ''; $numfead = $_POST['numfead'] ?? ''; 
			$el_probl = '';
			foreach ($aproblematiche as $key => $val) { if (isset($_POST['probl_'.$key])) { $el_probl .= $key.','; } }
			$incipit = addslashes((string)($_POST['incipit'] ?? ''));
			$incipit_servizi = addslashes((string)($_POST['incipit_servizi'] ?? ''));
			
			$isql = 'INSERT INTO ca2_anag_dett(IDNUCLEO, IDCENTRO, IN_CARICO, INCIPIT, INCIPIT_SERVIZI, FLAG, NUMPRA, NUMFEAD, EL_PROBL, ENTEINV, CONSENSO) VALUES('.$idnucleo.', '.$idcentro.', "'.$in_carico.'", "'.$incipit.'", "'.$incipit_servizi.'", "'.$flag.'", "'.$numpra.'", "'.$numfead.'", "'.$el_probl.'", "'.$enteinv.'", "'.$consenso.'")';
			mysqli_query($conn,$isql);
		   }
	   }	
	   
	if (!$blocco_salva)
	   {
		//agglog($azione,'ascolti','idnucleo='.$idnucleo);
		header('Location:sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=2'); exit;
	   }
   }

if ($azione == 'newcarico')
   { 
    $idanag = 0;
    if ($idnucleo > 0)
	   {
	    $intpagina = 'Nuovo sostegno al nucleo <span style="color: red; font-weight: bold;">'.trova_titolare($idnucleo).'</span> ['.strzero($idnucleo,6).']';
	   }
	else
	   {
		if (isset($_GET['idanag']))
		   {
			$idanag = filter_input (INPUT_GET, 'idanag', FILTER_SANITIZE_NUMBER_INT);
			$intpagina = 'Nuovo nucleo familiare con titolare <span style="color: red; font-weight: bold;">'.trova_familiare($idanag).'</span>';
		   }
		else
		   {
			header('Location:main2.php'); exit;
		   }
	   }

	// progressivo pratica centro
	$sql='SELECT MAX(NUMPRA+0) FROM ca2_anag_dett WHERE IDCENTRO = '.$idcentro;
    $dati=mysqli_query($conn,$sql);
    $row=mysqli_fetch_row($dati);
	$numpra_new = $row[0] + 1;

	$output .= '<div class="card shadow mb-4">';
	$output .= '<div class="card-header py-3">';
	$output .= '<div class="card-body">';
	
	$output .= '<form method="post" action="?azione=salva_newcarico">';
	$output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
	$output .= '<input type="hidden" name="idanag" value="'.$idanag.'">';
	// nuova presa in carico
	$output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
	$output .= '<tr>';
	$output .= '<td style="width: 15%; background-color: #ddd;">Inizio supporto</td>';
	$output .= '<td style="width: 18%;">';
	$output .= '<input type="date" name="in_carico" value="'.date('Y-m-d').'" required style="width: 100%;">';
	$output .= '</td>';
	$output .= '<td style="width: 15%; background-color: #ddd;"></td>';
	$output .= '<td style="width: 17%;"></td>'; 
	$output .= '<td style="width: 33%; background-color: #ddd;" colspan="2"></td>';
	$output .= '</tr>';
	$output .= '<tr>';
	$output .= '<td style="background-color: #ddd;">Famiglia inviata da</td>';
	$output .= '<td style="">';
	$output .= '<select name="enteinv" style="width: 100%;">';
	$output .= '<option></option>';
	foreach ($aenteinv as $key => $val)
	 {
	  $output .= '<option value="'.$key.'">'.$val.'</option>';
	 }
	$output .= '</select>'; 
	$output .= '</td>'; 
	$output .= '<td style="background-color: #ddd;">Pratica Centro Ascolto</td>';
	$output .= '<td style="">';
	$output .= '<input type="text" name="numpra" value="'.$numpra_new.'" style="width: 100%;">';
	$output .= '</td>'; 
	$output .= '<td style="background-color: #ddd;">Pratica FEAD</td>';
	$output .= '<td style="">';
	$output .= '<input type="text" name="numfead" value="" style="width: 100%;">';
	$output .= '</td>'; 
	$output .= '</tr>';
	$output .= '<tr>';
	$output .= '<td style="font-size: .8em; line-height: 2em; border-top: solid 1px;" colspan="6">';
		$output .= '<input type="checkbox" name="consenso"> ';
		$output .= 'Consenso al trattamento dei dati particolari di cui all&rsquo;art. 9 GDPR, quali (a titolo esemplificativo), lo stato di salute e l&rsquo;orientamento religioso, per le finalit&agrave; indicate alla sezione 2.1 e 2.2 e 2.5 dell&rsquo;informativa';
	$output .= '<br>';
	$output .= '<input type="checkbox" name="flag"> Accompagnamento specifico';
	$output .= '</td>'; 
	$output .= '</tr>';
	$output .= '<tr>';
	$output .= '<td style="border-top: solid 1px;" colspan="6">';
	$output .= 'Sintesi delle problematiche evidenziate'; 
		$output .= '<table border="0" width="100%" cellpadding="4" align="center" rules="rows" style="border: solid; margin: 10px 0 0 0;">';
		$c = 4;
		foreach ($aproblematiche as $probl => $descrizione)
		 {
		  if ($c == 4) { $output .= '</tr><tr>'; $c = 0; }
			$output .= '<td style="width: 25%; background-color: '.$bgcolor.';"><input type="checkbox" name="probl_'.$probl.'"> '.$descrizione.'</td>';
		  $c++;
		 }
		$output .= '</tr>'; 
		$output .= '</table>';
	$output .= '</td>'; 
	$output .= '</tr>';
	$output .= '<tr>';
	$output .= '<td colspan="6" style="border-top: solid 1px;">';
	$output .= 'Annotazioni di carattere generale sulla persona o sulla famiglia';
	$output .= '<textarea name="incipit" style="width: 100%; height: 60px; margin-top: 7px; font-size: .9em;"></textarea>';
	$output .= '</td>'; 
	$output .= '</tr>';
	$output .= '<tr>';
	$output .= '<td colspan="6" style="border-top: solid 1px;">';
	$output .= 'Annotazioni relative alla fruizione dei servizi (Es. Mensa, Dormitorio, Distribuzioni)';
	$output .= '<textarea name="incipit_servizi" style="width: 100%; height: 60px; margin-top: 7px; font-size: .9em;"></textarea>';
	$output .= '</td>'; 
	$output .= '</tr>';

	if ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) 
	   {
		$output .= '<tr><td colspan="6" style="border-top: solid 1px;">';
		$output .= '<input type="submit" name="conferma_newcarico" value="Conferma e salva i dati" />';
		$output .= '</td>'; 
		$output .= '</tr>'; 
	   }
	$output .= '</table>'; 
	$output .= '</form>';

	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
   }

if ($azione == 'salva_newcarico')
   { 
    if (isset($_POST['conferma_newcarico']))
	   {
		if ($_POST['idanag'] > 0)
		   {
			$idanag = $_POST['idanag'];
			// ultimo idnucleo
			$sql_last = 'SELECT max(IDNUCLEO) FROM ca3_nucleo';
			$dati_last = mysqli_query($conn,$sql_last);
			$row_last = mysqli_fetch_row($dati_last);
			$idnucleo = $row_last[0] + 1;
			// aggiorna nucleo
			$isql = 'INSERT INTO ca3_nucleo(IDANAG, IDNUCLEO, NOTEFAM, TIPOFAM, IDCENTRO, DATAAGG) VALUES('.$idanag.', '.$idnucleo.', "'.$notefam.'", "T", '.$_SESSION['idcentroop'].', "'.date('Ymd').'")';
			mysqli_query($conn,$isql);
		   }
		
		// INSERIMENTO PRESA IN carico
		$in_carico = amg_new($_POST['in_carico']);
		$consenso = 'N'; if (isset($_POST['consenso'])) { $consenso = 'S'; }
		$flag = 'N'; if (isset($_POST['flag'])) { $flag = 'S'; }
		$enteinv = $_POST['enteinv']; $numpra = $_POST['numpra']; $numfead = $_POST['numfead']; 
		$el_probl = '';
		foreach ($aproblematiche as $key => $val) { if (isset($_POST['probl_'.$key])) { $el_probl .= $key.','; } }
		$incipit = addslashes($_POST['incipit']);
		$incipit_servizi = addslashes($_POST['incipit_servizi']);
		
		$isql = 'INSERT INTO ca2_anag_dett(IDNUCLEO, IDCENTRO, IN_CARICO, INCIPIT, INCIPIT_SERVIZI, FLAG, NUMPRA, NUMFEAD, EL_PROBL, ENTEINV, CONSENSO) VALUES('.$idnucleo.', '.$idcentro.', "'.$in_carico.'", "'.$incipit.'", "'.$incipit_servizi.'", "'.$flag.'", "'.$numpra.'", "'.$numfead.'", "'.$el_probl.'", "'.$enteinv.'", "'.$consenso.'")';
		mysqli_query($conn,$isql);
		
	   }	
	   
	//agglog($azione,'ascolti','idnucleo='.$idnucleo);
	header('Location:sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop'].'&nshow_n=2');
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

  <link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
	
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.18/jquery-ui.min.js"></script>


<script type='text/javascript' src='js/jquery.autocomplete.js'></script> 
<script type="text/javascript">
$().ready(function() {
	$("#comune").autocomplete("data/ricerca_comune.php", {
		width: 260,
		selectFirst: true,
		minChars: 2,
		matchContains: false
	});
});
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
			INCLUDE('include/sommario_base.inc.php'); 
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
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
    <?php echo matriosca_js_validatore_cf(); ?>

</body>

</html>