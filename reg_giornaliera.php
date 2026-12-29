<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

$intpagina = 'Registrazione giornaliera erogazione servizi';
$output = '';

$azione = 'acquisisci';
if (isset($_GET['azione'])) { $azione = htmlspecialchars($_GET['azione']); }
if (isset($_POST['azione'])) { $azione = htmlspecialchars($_POST['azione']); }
$idcentro = $_SESSION['idcentroop'];
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
$idservizio = 0;
if (isset($_GET['idservizio'])) { $idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idservizio'])) { $idservizio = filter_input (INPUT_POST, 'idservizio', FILTER_SANITIZE_NUMBER_INT); }
$data = date('Ymd');
if (isset($_GET['data'])) { $data = filter_input (INPUT_GET, 'data', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['data'])) { $data = filter_input (INPUT_POST, 'data', FILTER_SANITIZE_NUMBER_INT); }
$anno = substr($data,0,4); $mese = substr($data,4,2); $giorno = substr($data,6,2);
$giornoprima = date("Ymd", mktime(0, 0, 0, $mese, $giorno - 1, $anno));
$giornodopo = date("Ymd", mktime(0, 0, 0, $mese, $giorno + 1, $anno));

$descrizione_servizio = '';
$sql2 = 'SELECT * FROM ca3_servizi WHERE IDSERVIZIO = '.$idservizio; 
$dati2=mysqli_query($conn,$sql2);  
$row2=mysqli_fetch_assoc($dati2);
$descrizione_servizio .= '<b>'.$atipo_s[$row2['TIPO']].'</b>'; $tipo_servizio = $row2['TIPO'];
if ($row2['NOME']) { $descrizione_servizio .= ' - '.$row2['NOME']; }
$chiuso = 'N';
if ($row2['DATAFINE'] AND $row2['DATAFINE'] <= date('Ymd')) { $chiuso = 'S'; }
if ($chiuso == 'S') 
   { 
	$descrizione_servizio .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($row2['DATAFINE']).'</span></div>';
   }

//   
$intpagina .= '<br>'.$descrizione_servizio;

// ex Matriosca

$acf_mese['A'] = '01';
$acf_mese['B'] = '02';
$acf_mese['C'] = '03';
$acf_mese['D'] = '04';
$acf_mese['E'] = '05';
$acf_mese['H'] = '06';
$acf_mese['L'] = '07';
$acf_mese['M'] = '08';
$acf_mese['P'] = '09';
$acf_mese['R'] = '10';
$acf_mese['S'] = '11';
$acf_mese['T'] = '12';


if ($azione == 'acquisisci')
   {
	// tabella sinistra
	$output .= '<div class="col-lg-6">';
    $output .= '<div class="card mb-4">';
    $output .= '<div class="card-body">';
	if ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4 OR $_SESSION['livop'] == 6)
	   {
		// occasionali
		$num_occ = 0;
		$sql_occ = 'SELECT CONTEGGIO FROM ca3_servizi_gg_occ WHERE IDSERVIZIO = '.$idservizio.' AND DATA like "'.$data.'"';
		$dati_occ = mysqli_query($conn,$sql_occ);
		if (mysqli_num_rows($dati_occ) > 0) { $row_occ = mysqli_fetch_row($dati_occ); $num_occ = $row_occ[0]; }
		// fine occasionali
		if ($data == date('Ymd'))    
		   {
			$output .= '<form id="info" name="info" action="?azione=elabora" method="post" style="">';
			$output .= '<input type="hidden" name="idservizio" value="'.$idservizio.'">';
			$output .= '<input type="hidden" name="data" value="'.$data.'">';
			$output .= '<div style="">';
			$output .= 'Scansionare il codice a barre di badge o tessera sanitaria...';
			$output .= '<div style="margin-top: 10px;"><input type="text" name="stringa" style="background-color: yellow; width: 80%;"></div>';
			$output .= '</div>'; 
			$output .= '</form>'; 
			// per chi non ha badge
			$output .= '<form id="info" name="info" action="?azione=elabora_nobadge" method="post">';
			$output .= '<input type="hidden" name="idservizio" value="'.$idservizio.'">';
			$output .= '<input type="hidden" name="data" value="'.$data.'">';
			$output .= '<div style="margin-top: 10px;">';
			$output .= '...oppure digitare le prime lettere del cognome della persona gi&agrave; in carico, selezionare e confermare';
			$output .= '<input type="text" id="utente" name="utente" style="background-color: #dddddd; text-transform: uppercase; width: 70%; margin-top: 10px;">&nbsp;&nbsp;';
			$output .= '<input type="hidden" id="idnucleo" name="idnucleo">';
			$output .= '<input type="submit" value="Conferma">';
			$output .= '</div>'; 
			// passaggi senza identificazione
			$output .= '<div style="margin-top: 10px;">...oppure registrare il passaggio di<br>una persona non identificabile al solo scopo di conteggio : ';
			$output .= '<span style="border: solid black; color: red; font-weight: bold; padding: 10px 0 10px 0;">';
			$output .= '<a href="?azione=salva_anonimo&idservizio='.$idservizio.'&tp=agg&data='.$data.'&num_occ='.$num_occ.'"><img src="images/agg_def.jpg" style="height: 20px; margin: 0 10px 0 10px;" title="Aggiungi"></a>';
			$output .= $num_occ;
			$output .= '<a href="?azione=salva_anonimo&idservizio='.$idservizio.'&tp=dim&data='.$data.'&num_occ='.$num_occ.'"><img src="images/sott_def.jpg" style="height: 20px; margin: 0 10px 0 10px;" title="Sottrai"></a>';
			$output .= '</span>';
			$output .= '</div>';
			//
			$output .= '<div style="color: red; font-size: 0.9em; font-weight: normal; margin-top: 20px; padding-top: 20px; border-top: solid thin;">';
			$output .= 'ATTENZIONE.<br>';
			$output .= 'La registrazione utilizzando <span style="background-color: yellow;">la banda gialla</span> pu&ograve; essere effettuata tramite :<br>';
			$output .= '<ol>';
			$output .= '<li>Tessera Sanitaria</li>';
			$output .= '<li>Badge stampabile dalla scheda personale</li>';
			$output .= '</ol>';
			$output .= '<p style="font-weight: bold;">In caso di malfunzionamenti aprire il BLOCCO NOTE, effettuare una scansione, salvare il documento e inviare agli amministratori via mail.</p>';
			$output .= '</div>';
		   }
		else			   
		   {
			// per giorni precedenti 
			$output .= '<form id="info" name="info" action="?azione=elabora_nobadge" method="post">';
			$output .= '<input type="hidden" name="idservizio" value="'.$idservizio.'">';
			$output .= '<input type="hidden" name="data" value="'.$data.'">';
			$output .= '<div style="margin-top: 10px;">';
			$output .= 'Digitare le prime lettere del cognome della persona gi&agrave; in carico,<br>selezionare e confermare';
			$output .= '<br><input type="text" id="utente" name="utente" style="background-color: #dddddd; text-transform: uppercase; width: 70%; margin-top: 10px;">&nbsp;&nbsp;';
			$output .= '<input type="hidden" id="idnucleo" name="idnucleo">';
			$output .= '<input type="submit" value="Conferma">';
			$output .= '</div>'; 
			$output .= '</form>'; 
			$output .= '<div style="margin-top: 20px; border-top: solid thin; padding: 10px;">';
			$output .= 'Passaggi persone non identificabili al solo scopo di conteggio : <span style="color: red; font-weight: bold;">'.$num_occ.'</span>';
			$output .= '</div>'; 
		   }
	   }
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
	// fine tabella sinistra

    // tabella destra	   
	$output .= '<div class="col-lg-6">';
    $output .= '<div class="card mb-4">';
    $output .= '<div class="card-body">';
	$output .= '<a href="?idservizio='.$idservizio.'&data='.$giornoprima.'"><img src="images/arrow_sx.png" style="margin-right: 20px; width: 20px;" title="Giorno precedente"></a>';
	$output .= 'Passaggi del '.ctod($data);
	if ($data < date('Ymd'))
	   {   
		$output .= '<a href="?idservizio='.$idservizio.'&data='.$giornodopo.'">';
		$output .= '<img src="images/arrow_dx.png" style="margin-left: 20px; width: 20px;" title="Giorno successivo">';
		$output .= '</a>';
	   } 

	// no applicazione emporio   
	//$sql = 'SELECT a1.IDDETT, a2.NOMINATIVO, a2.IDANAG, a1.IDNUCLEO, a1.NOTE FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) WHERE a1.IDSERVIZIO = '.$idservizio.' AND a1.DATA like "'.$data.'" AND (a1.TIPO IS NULL OR a1.TIPO not like "X") ORDER BY a1.IDDETT DESC';
	$sql = 'SELECT a1.IDDETT, a2.NOMINATIVO, a2.IDANAG, a1.IDNUCLEO, a1.NOTE, a2.CODFISC FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_nucleo as a3 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 ON a2.IDANAG=a3.IDANAG WHERE a3.TIPOFAM like "T" AND a1.IDSERVIZIO = '.$idservizio.' AND a1.DATA like "'.$data.'" AND (a1.TIPO IS NULL OR a1.TIPO not like "X") ORDER BY a1.IDDETT DESC';
	$dati = mysqli_query($conn,$sql);
	if (mysqli_num_rows($dati) > 0)
	   {
		$output .= '<span style="float: right;">';
		$output .= '<a href="?azione=elenco&idservizio='.$idservizio.'&data='.$data.'" style="text-decoration: underline;">Estrai elenco</a>';
		$output .= '</span>';
		$output .= '<table cellpadding="10" style="margin-top: 20px; width: 100%;">';
		$k = mysqli_num_rows($dati);
		while ($row = mysqli_fetch_row($dati))
		 {
		  // note servizi
		  $incipit_servizi = '';
		  $sql2 = 'SELECT INCIPIT_SERVIZI FROM ca2_anag_dett WHERE IDNUCLEO = '.$row[3].' AND IDCENTRO = '.$idcentro;
		  $dati2 = mysqli_query($conn,$sql2);
		  if (mysqli_num_rows($dati2) > 0) { $row2 = mysqli_fetch_row($dati2); $incipit_servizi .= $row2[0]; }
		  //
		  $output .= '<tr style="border-top: solid thin;">';
		  $output .= '<td style="width: 5%; text-align: center; vertical-align: top;">'.$k.'</td>';
		  $output .= '<td style="width: 75%; vertical-align: top;">';
		  $output .= '<a href="sch_nucleo.php?idnucleo='.$row[3].'&idcentro='.$idcentro.'" target="_blank">'.$row[1].'</a>';
		  $output .= ' ['.strzero($row[3],6).']';
		  $output .= '<div style="font-size: .8em;">'.nl2br($row[4]);
		  if ($row[5]) { $output .= '<br>C.F. '.$row[5]; } else { $output .= '<br><span style="color: red;">Codice Fiscale mancante</span>'; }
		  if ($incipit_servizi)
		     { $output .= '<div style="color: red; font-size: .8em; font-style: italic;"><b>'.$incipit_servizi.'</b></div>'; }
		  $output .= '</div>';
		  $output .= '</td>';
		  $output .= '<td style="width: 10%; text-align: center; vertical-align: top;">';
		  if (file_exists('nstft/ft_'.strzero($row[2],6).'.jpg'))
			 { $output .= '<a href="javascript:NuovaFinestra(\'sch_foto.php?idanag='.$row[2].'\')"><img src="nstft/ft_'.strzero($row[2],6).'.jpg" style="height: 40px;"></a>';  }
		  else { $output .= '<img src="images/anonimo.jpg" style="height: 40px;">'; }	 
		  $output .= '</td>';
		  $output .= '<td style="width: 10%; text-align: center; vertical-align: top;">';
		  $output .= '<a onClick="return confirm(\'Confermi la cancellazione?\')" href="?azione=cancella&iddett='.$row[0].'&data='.$data.'"><img src="images/cancel_f2.png" style="height: 20px;" title="Cancella la registrazione"></a>';
		  $output .= '</td>';
		  $k--;
		  $output .= '</tr>';
		 }
		$output .= '</table>'; 
	   }
	else { $output .= '<div style="margin-top: 20px; font-weight: bold;">Nessuno</div>'; }   
	//  fine no applicazione emporio
	
	$output .= '</div>'; 
	$output .= '</div>'; 
	$output .= '</div>'; 
   }


   
// ACQUISIZIONE BARCODE badge interno
if ($azione == 'elabora' AND is_numeric(substr($_POST['stringa'],0,6)) AND is_numeric(substr($_POST['stringa'],strlen($_POST['stringa'])-8,8)))    
   { 
    $stringa = strtoupper($_POST['stringa']);
	$idnucleo = intval(substr($stringa,0,6));
	// rintraccia idanag titolare
	$sql = 'SELECT IDANAG FROM ca3_nucleo WHERE IDNUCLEO = '.$idnucleo.' AND TIPOFAM like "T"';
	$dati = mysqli_query($conn,$sql);
	$row = mysqli_fetch_row($dati);
	$idanag = $row[0];
	
    $idservizio = $_POST['idservizio'];

	$sql = 'SELECT a3.DATASCAD, a2.IN_CARICO_FINE FROM ca3_nucleo as a1 INNER JOIN ca2_anag_dett as a2 USING(IDNUCLEO) INNER JOIN ca3_interventi_'.$anno.' as a3 ON (a2.IDNUCLEO=a3.IDNUCLEO AND a2.IDCENTRO=a3.IDCENTRO) WHERE a3.IDSERVIZIO = '.$idservizio.' AND a3.DECISIONE like "A" AND a2.IDNUCLEO = '.$idnucleo.' ORDER BY a3.DATADEC DESC'; 
	$dati = mysqli_query($conn,$sql);
	
	if (mysqli_num_rows($dati) > 0)
	   {
	    $row = mysqli_fetch_row($dati);
		// pratica chiusa?
		if ($row[1] AND $row[1] <= date('Ymd')) { header('Location:?idservizio='.$idservizio.'&data='.$data); exit; }
		
	    if ($row[0] AND $row[0] < date('Ymd')) 
		   { $note = 'Autorizzazione <font color=red><b>SCADUTA</b></font> il '.ctod($row[0]); }
		else 
		   { $note = 'Autorizzazione valida fino al '.ctod($row[0]); }
		// verifica doppio inserimento
		$sql = 'SELECT DATA FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND IDNUCLEO = '.$idnucleo.' ORDER BY DATA DESC';
		$dati = mysqli_query($conn,$sql);	
		if (mysqli_num_rows($dati) > 0) 
		   { 
		    $row = mysqli_fetch_row($dati);
		    $note .= '<br>Ultimo passaggio '.ctod($row[0]); 
			if ($row[0] != date('Ymd'))
			   {	
				$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDNUCLEO, IDANAG, DATA, NOTE) VALUES('.$idservizio.', '.$idnucleo.', '.$idanag.', "'.$data.'", "'.$note.'")'; 
				mysqli_query($conn,$isql);
				
				agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
				aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
			   }	
			else { attenzione('Accesso non regolare.\r\nRisulta un passaggio registrato nella data di oggi'); exit; }  
		   }
		else
           {
			$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDNUCLEO, IDANAG, DATA, NOTE) VALUES('.$idservizio.', '.$idnucleo.', '.$idanag.', "'.$data.'", "'.$note.'")'; 
			mysqli_query($conn,$isql);
			
			agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
			aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
		   }
	   } 	
	else 
	   { 
		// pratica chiusa o esistente?
		$sql = 'SELECT IN_CARICO_FINE FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_SESSION['idcentroop'];
		$dati = mysqli_query($conn,$sql);
		if (mysqli_num_rows($dati) == 0)  { header('Location:?idservizio='.$idservizio.'&data='.$data); exit; }
		else 
		   { 
	        $row = mysqli_fetch_row($dati);
		    if ($row[0] AND $row[0] <= date('Ymd')) { header('Location:?idservizio='.$idservizio.'&data='.$data); exit; }
		   }
		
        $note = 'Autorizzazione <font color=red><b>non presente</b></font>'; 
		// verifica doppio inserimento
		$sql = 'SELECT DATA FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND IDNUCLEO = '.$idnucleo.' ORDER BY DATA DESC';
		$dati = mysqli_query($conn,$sql);	
		if (mysqli_num_rows($dati) > 0) 
		   { 
		    $row = mysqli_fetch_row($dati);
		    $note .= '<br>Ultimo passaggio '.ctod($row[0]); 
			if ($row[0] != date('Ymd'))
			   {	
				$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDNUCLEO, IDANAG, DATA, NOTE) VALUES('.$idservizio.', '.$idnucleo.', '.$idanag.', "'.$data.'", "'.$note.'")'; 
				mysqli_query($conn,$isql);
				
				agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
				aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
			   }	
			else { attenzione('Accesso non regolare.\r\nRisulta un passaggio registrato nella data di oggi'); exit; }  
		   }
		else
           {
			$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDNUCLEO, IDANAG, DATA, NOTE) VALUES('.$idservizio.', '.$idnucleo.', '.$idanag.', "'.$data.'", "'.$note.'")'; 
			mysqli_query($conn,$isql);
			
			agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
			aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
		   }
       }  
	
	header('Location:?idservizio='.$idservizio.'&data='.$data);
	exit;
   }	

// ACQUISIZIONE BARCODE TESSERA SANITARIA   
if ($azione == 'elabora' AND (substr($_POST['stringa'],0,1) == '*' OR trim(strlen($_POST['stringa'])) == 16)) 
   {
    $idservizio = $_POST['idservizio']; 
    $stringa = strtoupper($_POST['stringa']); 
	if (strlen($stringa) > 16) { $codfisc = substr($stringa,1,16); } else { $codfisc = $stringa; }
	$cf_ctr = new CodiceFiscale();
	$cf_ctr ->SetCF($codfisc); 
	if ($cf_ctr->GetAANascita() <= date('y')) 
	   { $anno_nascita_ctr = '20'.$cf_ctr->GetAANascita(); } else { $anno_nascita_ctr = '19'.$cf_ctr->GetAANascita(); }
	$dtnasc_ctr = $anno_nascita_ctr.$cf_ctr->GetMMNascita().$cf_ctr->GetGGNascita();
	$sesso_ctr = $cf_ctr->GetSesso();
	$ccat = $cf_ctr->GetComuneNascita();
	
	// trova codice fiscale titolare
	$sql = 'SELECT * FROM ca3_anagrafe WHERE CODFISC like "'.$codfisc.'"';
	$dati = mysqli_query($conn,$sql);
	if (mysqli_num_rows($dati) > 0)
	   {
	    $row = mysqli_fetch_assoc($dati);
		$idanag = $row['IDANAG'];
		// cerca nucleo
		$sql2 = 'SELECT t1.IDNUCLEO FROM ca3_nucleo as t1 INNER JOIN ca2_anag_dett as t2 USING(IDNUCLEO) WHERE t1.IDANAG = '.$idanag.' AND t2.IDCENTRO = '.$idcentro;
		$dati2 = mysqli_query($conn,$sql2);
		$row2 = mysqli_fetch_row($dati2);
		$idnucleo = $row2[0];
		
		$isql = 'UPDATE ca3_anagrafe SET SESSO = "'.$sesso_ctr.'", DTNASC = "'.$dtnasc_ctr.'", CCAT = "'.$ccat.'", IDOP = "'.$_SESSION['idop'].'", DATAAGG = "'.date('Ymd').'" WHERE IDANAG = '.$idanag;
		mysqli_query($conn,$isql);
		
		$sql = 'SELECT a3.DATASCAD FROM ca3_nucleo as a1 INNER JOIN ca2_anag_dett as a2 USING(IDNUCLEO) INNER JOIN ca3_interventi_'.$anno.' as a3 ON (a2.IDNUCLEO=a3.IDNUCLEO AND a2.IDCENTRO=a3.IDCENTRO) WHERE a3.IDSERVIZIO = '.$idservizio.' AND a3.DECISIONE like "A" AND a1.IDANAG = '.$idanag.' ORDER BY a3.DATADEC DESC'; 
		$dati = mysqli_query($conn,$sql);
		if (mysqli_num_rows($dati) > 0)
		   {
			$row = mysqli_fetch_row($dati);
			if ($row[0] AND $row[0] < date('Ymd')) 
			   { $note = 'Autorizzazione <font color=red><b>SCADUTA</b></font> il '.ctod($row[0]); }
			else 
			   { $note = 'Autorizzazione valida fino al '.ctod($row[0]); }
			// verifica doppio inserimento
			$sql = 'SELECT DATA FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND IDANAG = '.$idanag.' ORDER BY DATA DESC';
			$dati = mysqli_query($conn,$sql);	
			if (mysqli_num_rows($dati) > 0) 
			   { 
				$row = mysqli_fetch_row($dati);
				$note .= '<br>Ultimo passaggio '.ctod($row[0]); 
				if ($row[0] != date('Ymd'))
				   {	
					$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDNUCLEO, IDANAG, DATA, NOTE) VALUES('.$idservizio.', '.$idnucleo.', '.$idanag.', "'.$data.'", "'.$note.'")'; 
					mysqli_query($conn,$isql);
					
					agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
					aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
				   }	
				else { attenzione('Accesso non regolare.\r\nRisulta un passaggio registrato nella data di oggi'); exit; }  
			   }
			else
			   {
				$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDNUCLEO, IDANAG, DATA, NOTE) VALUES('.$idservizio.', '.$idnucleo.', '.$idanag.', "'.$data.'", "'.$note.'")'; 
				mysqli_query($conn,$isql);
				
				agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
				aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
			   }
		   } 	
		else 
		   { 
			$note = 'Autorizzazione <font color=red><b>non presente</b></font>'; 
			// verifica doppio inserimento
			$sql = 'SELECT DATA FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND IDANAG = '.$idanag.' ORDER BY DATA DESC';
			$dati = mysqli_query($conn,$sql);	
			if (mysqli_num_rows($dati) > 0) 
			   { 
				$row = mysqli_fetch_row($dati);
				$note .= '<br>Ultimo passaggio '.ctod($row[0]); 
				if ($row[0] != date('Ymd'))
				   {	
					$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDNUCLEO, IDANAG, DATA, NOTE) VALUES('.$idservizio.', '.$idnucleo.', '.$idanag.', "'.$data.'", "'.$note.'")'; 
					mysqli_query($conn,$isql);
					
					agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
					aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
				   }	
				else { attenzione('Accesso non regolare.\r\nRisulta un passaggio registrato nella data di oggi'); exit; }  
			   }
			else
			   {
				$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDNUCLEO, IDANAG, DATA, NOTE) VALUES('.$idservizio.', '.$idnucleo.', '.$idanag.', "'.$data.'", "'.$note.'")'; 
				mysqli_query($conn,$isql);
				
				agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
				aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
			   }
		   }  
	   }
   }	
/*

// ACQUISIZIONE BARCODE badge servizi Cuneo
if ($azione == 'elabora' AND $_SESSION['idcentroop'] >= 212 AND $_SESSION['idcentroop'] <= 214 AND is_numeric(substr($_POST['stringa'],0,13)))    
   { 
    $stringa = $_POST['stringa'];
	$numpra = substr($stringa,0,4);
    $idservizio = $_POST['idservizio'];
	//$dtnasc = substr($stringa,strlen($stringa)-8,8);
	//$nominativo = substr($stringa,7,strlen($stringa)-16);

	// trova titolare
	$sql = 'SELECT a1.IDANAG FROM ca2_anag_pers as a1 INNER JOIN ca2_anag_dett as a2 USING(IDANAG) WHERE a2.IDCENTRO = '.$_SESSION['idcentroop'].' AND a2.NUMPRA like "'.$numpra.'"'; 
	$dati = mysqli_query($conn,$sql);
	if (mysqli_num_rows($dati) > 0)
	   {
		$row = mysqli_fetch_row($dati);
		$idanag = $row[0];
		// verifica doppio inserimento
		$sql = 'SELECT IDDETT FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND IDANAG = '.$idanag.' AND DATA like "'.$data.'"';
		$dati = mysqli_query($conn,$sql);	
		if (mysqli_num_rows($dati) == 0)
		   {	
			$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDANAG, DATA, QTA, NOTE) VALUES('.$idservizio.', '.$idanag.', "'.$data.'", "1", "Reg. nominativo")'; 
			mysqli_query($conn,$isql);
			
			agglog($azione,'servizi_gg','idanag='.$idanag);
			aggult_new($idanag,$_SESSION['idcentroop'],'serv',$anno);
		   }	
	   } 	
	
	header('Location:?idservizio='.$idservizio.'&data='.$data);
	exit;
   }	

// ACQUISIZIONE BANDA MAGNETICA TESSERA SANITARIA   
if ($azione == 'elabora' AND substr($_POST['stringa'],16,1) == '*') 
   {
    $idservizio = $_POST['idservizio']; $idintervento = $_POST['idintervento']; 
    $stringa = strtoupper($_POST['stringa']);
	$codfisc = substr($stringa,0,16); $nominativo = substr($stringa,17,100);
	$cf_ctr = new CodiceFiscale();
	$cf_ctr ->SetCF($codfisc); 
	if ($cf_ctr->GetAANascita() <= date('y')) 
	   { $anno_nascita_ctr = '20'.$cf_ctr->GetAANascita(); } else { $anno_nascita_ctr = '19'.$cf_ctr->GetAANascita(); }
	$dtnasc_ctr = $anno_nascita_ctr.$cf_ctr->GetMMNascita().$cf_ctr->GetGGNascita();
	$sesso_ctr = $cf_ctr->GetSesso();
	$ccat = $cf_ctr->GetComuneNascita();
	if (substr($ccat,0,1) != 'Z')
	   {
		$sql_ctr = 'SELECT COMUNE, PROV FROM geo_istat WHERE CCAT like "'.$ccat.'"';
		$dati_ctr=mysqli_query($conn,$sql_ctr);
		$row_ctr=mysqli_fetch_row($dati_ctr);
		$lgnasc_ctr = $row_ctr[0]; $prov_ctr = $row_ctr[1]; $estero_ctr = '0890';
	   }
	else   
	   {
		$sql_ctr = 'SELECT IDSE, NOME FROM ca2_estero WHERE CCAT like "'.$ccat.'"';
		$dati_ctr=mysqli_query($conn,$sql_ctr);
		$row_ctr=mysqli_fetch_row($dati_ctr);
		$estero_ctr = $row_ctr[0]; $lgnasc_ctr = $row_ctr[1]; 
	   }
	
	// trova codice fiscale titolare
	$sql = 'SELECT * FROM ca2_anag_pers WHERE CODFISC like "'.$codfisc.'"';
	$dati = mysqli_query($conn,$sql);
	if (mysqli_num_rows($dati) > 0)
	   {
	    $row = mysqli_fetch_assoc($dati);
		$idanag = $row['IDANAG'];
		
		$isql = 'UPDATE ca2_anag_pers SET SESSO = "'.$sesso_ctr.'", DTNASC = "'.$dtnasc_ctr.'", LGNASC = "'.$lgnasc_ctr.'", PROV = "'.$prov_ctr.'", ESTERO = "'.$estero_ctr.'", IDOP = "'.$_SESSION['idop'].'", DATAAGG = "'.date('Ymd').'" WHERE IDANAG = '.$idanag;
		mysqli_query($conn,$isql);
		
		$sql = 'SELECT a3.DATASCAD FROM ca2_anag_pers as a1 INNER JOIN ca2_anag_dett as a2 USING(IDANAG) INNER JOIN ca3_interventi_'.$anno.' as a3 ON (a2.IDANAG=a3.IDANAG AND a2.IDCENTRO=a3.IDCENTRO) WHERE a3.IDINTERVENTO = '.$idintervento.' AND a3.DECISIONE like "A" AND a2.IDCENTRO = '.$_SESSION['idcentroop'].' AND a2.IDANAG = '.$idanag.' ORDER BY a3.DATADEC DESC'; 
		$dati = mysqli_query($conn,$sql);
		if (mysqli_num_rows($dati) > 0)
		   {
			$row = mysqli_fetch_row($dati);
			if ($row[0] AND $row[0] < date('Ymd')) 
			   { $note = 'Autorizzazione <font color=red><b>SCADUTA</b></font> il '.ctod($row[0]); }
			else 
			   { $note = 'Autorizzazione valida fino al '.ctod($row[0]); }
			// verifica doppio inserimento
			$sql = 'SELECT DATA FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND IDANAG = '.$idanag.' ORDER BY DATA DESC';
			$dati = mysqli_query($conn,$sql);	
			if (mysqli_num_rows($dati) > 0) 
			   { 
				$row = mysqli_fetch_row($dati);
				$note .= '<br>Ultimo passaggio '.ctod($row[0]); 
				if ($row[0] != date('Ymd'))
				   {	
					$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDANAG, DATA, QTA, NOTE) VALUES('.$idservizio.', '.$idanag.', "'.$data.'", "1", "'.$note.'")'; 
					mysqli_query($conn,$isql);
					
					agglog($azione,'servizi_gg','idanag='.$idanag);
					aggult_new($idanag,$_SESSION['idcentroop'],'serv',$anno);
				   }	
				else { attenzione('Accesso non regolare.\r\nRisulta un passaggio registrato nella data di oggi'); exit; }  
			   }
			else
			   {
				$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDANAG, DATA, QTA, NOTE) VALUES('.$idservizio.', '.$idanag.', "'.$data.'", "1", "'.$note.'")'; 
				mysqli_query($conn,$isql);
				
				agglog($azione,'servizi_gg','idanag='.$idanag);
				aggult_new($idanag,$_SESSION['idcentroop'],'serv',$anno);
			   }
		   } 	
		else 
		   { 
			$note = 'Autorizzazione <font color=red><b>non presente</b></font>'; 
			// verifica doppio inserimento
			$sql = 'SELECT DATA FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND IDANAG = '.$idanag.' ORDER BY DATA DESC';
			$dati = mysqli_query($conn,$sql);	
			if (mysqli_num_rows($dati) > 0) 
			   { 
				$row = mysqli_fetch_row($dati);
				$note .= '<br>Ultimo passaggio '.ctod($row[0]); 
				if ($row[0] != date('Ymd'))
				   {	
					$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDANAG, DATA, QTA, NOTE) VALUES('.$idservizio.', '.$idanag.', "'.$data.'", "1", "'.$note.'")'; 
					mysqli_query($conn,$isql);
					
					agglog($azione,'servizi_gg','idanag='.$idanag);
					aggult_new($idanag,$_SESSION['idcentroop'],'serv',$anno);
				   }	
				else { attenzione('Accesso non regolare.\r\nRisulta un passaggio registrato nella data di oggi'); exit; }  
			   }
			else
			   {
				$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDANAG, DATA, QTA, NOTE) VALUES('.$idservizio.', '.$idanag.', "'.$data.'", "1", "'.$note.'")'; 
				mysqli_query($conn,$isql);
				
				agglog($azione,'servizi_gg','idanag='.$idanag);
				aggult_new($idanag,$_SESSION['idcentroop'],'serv',$anno);
			   }
		   }  
	   }
	else
	   {
	    header('Location:g_omonimi.php?codfisc='.$codfisc.'&nominativo='.trim($nominativo));
		exit;
	   }
   }	
*/

if ($azione == 'elabora_nobadge') // registrazione senza badge
   {
	if (empty($_POST['idnucleo'])) { header('Location:?idservizio='.$idservizio.'&data='.$data); exit; }
    $idnucleo = $_POST['idnucleo']; 
	// rintraccia idanag titolare
	$sql = 'SELECT IDANAG FROM ca3_nucleo WHERE IDNUCLEO = '.$idnucleo.' AND TIPOFAM like "T"'; 
	$dati = mysqli_query($conn,$sql);
	$row = mysqli_fetch_row($dati);
	$idanag = $row[0]; 
	
	$idservizio = $_POST['idservizio']; 
	
	$sql = 'SELECT a3.DATASCAD FROM ca3_nucleo as a1 INNER JOIN ca2_anag_dett as a2 USING(IDNUCLEO) INNER JOIN ca3_interventi_'.$anno.' as a3 ON (a2.IDNUCLEO=a3.IDNUCLEO AND a2.IDCENTRO=a3.IDCENTRO) WHERE a3.IDSERVIZIO = '.$idservizio.' AND a3.DECISIONE like "A" AND a2.IDNUCLEO = '.$idnucleo.' GROUP BY a3.IDRIC ORDER BY a3.DATADEC DESC'; 
	$dati = mysqli_query($conn,$sql); 
	if (mysqli_num_rows($dati) > 0)
	   {
	    $row = mysqli_fetch_row($dati);
	    if ($row[0] AND $row[0] < date('Ymd')) 
		   { $note = 'Autorizzazione <font color=red><b>SCADUTA</b></font> il '.ctod($row[0]); }
		else 
		   { $note = 'Autorizzazione valida fino al '.ctod($row[0]); }
		// verifica doppio inserimento giorno stesso
		$sql = 'SELECT DATA FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND IDNUCLEO = '.$idnucleo.' ORDER BY DATA DESC';
		$dati = mysqli_query($conn,$sql);	
		if (mysqli_num_rows($dati) > 0) 
		   { 
		    $row = mysqli_fetch_row($dati);
		    $note .= '<br>Ultimo passaggio '.ctod($row[0]); 
			if ($row[0] != date('Ymd'))
			   {	
				$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDNUCLEO, IDANAG, DATA, NOTE) VALUES('.$idservizio.', '.$idnucleo.', '.$idanag.', "'.$data.'", "'.$note.'")'; 
				mysqli_query($conn,$isql); 
				
				agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
				aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
			   }	
			else { attenzione('Accesso non regolare.\r\nRisulta un passaggio registrato nella data di oggi'); exit; }  
		   }
		else
           {
			$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDNUCLEO, IDANAG, DATA, NOTE) VALUES('.$idservizio.', '.$idnucleo.', '.$idanag.', "'.$data.'", "'.$note.'")'; 
			mysqli_query($conn,$isql);
			
			agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
			aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
		   }
	   } 	
	else 
	   { 
        $note = 'Autorizzazione <font color=red><b>non presente</b></font>'; 
		// verifica doppio inserimento
		$sql = 'SELECT DATA FROM ca3_servizi_gg_'.$anno.' WHERE IDSERVIZIO = '.$idservizio.' AND IDNUCLEO = '.$idnucleo.' ORDER BY DATA DESC';
		$dati = mysqli_query($conn,$sql);	
		if (mysqli_num_rows($dati) > 0) 
		   { 
		    $row = mysqli_fetch_row($dati);
		    $note .= '<br>Ultimo passaggio '.ctod($row[0]); 
			if ($row[0] != date('Ymd') OR $data != $row[0])
			   {	
				$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDNUCLEO, IDANAG, DATA, NOTE) VALUES('.$idservizio.', '.$idnucleo.', '.$idanag.', "'.$data.'", "'.$note.'")'; 
				mysqli_query($conn,$isql); 
				
				agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
				aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
			   }	
			else { attenzione('Accesso non regolare.\r\nRisulta un passaggio registrato nella data di oggi'); exit; }  
		   }
		else
           {
			$isql = 'INSERT INTO ca3_servizi_gg_'.$anno.'(IDSERVIZIO, IDNUCLEO, IDANAG, DATA, NOTE) VALUES('.$idservizio.', '.$idnucleo.', '.$idanag.', "'.$data.'", "'.$note.'")'; 
			mysqli_query($conn,$isql);
			
			agglog($azione,'servizi_gg','idnucleo='.$idnucleo);
			aggult_new($idnucleo,$_SESSION['idcentroop'],'serv',$anno);
		   }
       }  
	   
	header('Location:?idservizio='.$idservizio.'&data='.$data);
	exit;
   }	
   
if ($azione == 'cancella')
   {
    $iddett = filter_input (INPUT_GET, 'iddett', FILTER_SANITIZE_NUMBER_INT);
	
	$sql = 'SELECT IDSERVIZIO, IDNUCLEO FROM ca3_servizi_gg_'.$anno.' WHERE IDDETT = '.$iddett;
	$dati = mysqli_query($conn, $sql);
	$row = mysqli_fetch_row($dati);
	$idservizio = $row[0]; $idnucleo = $row[1];
	
    $isql = 'DELETE FROM ca3_servizi_gg_'.$anno.' WHERE IDDETT = '.$iddett;
	mysqli_query($conn,$isql);
	
	agglog($azione,'servizi_gg','idnucleo='.$idnucleo);

	header('Location:?idservizio='.$idservizio.'&data='.$data);
   }

if ($azione == 'elabora') { header('Location:?idservizio='.$_POST['idservizio'].'&data='.$data); exit; }

if ($azione == 'elenco')   
   {
    $idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT);
	$sql = 'SELECT NOME, TIPO FROM ca3_servizi WHERE IDSERVIZIO = '.$idservizio;
	$dati = mysqli_query($conn, $sql); 	
	$row = mysqli_fetch_row($dati);
	$nome_servizio = trova_intervento26($row[1]).' - '.$row[0];

	$output = 'Codice Nucleo'."\t";
	$output .= 'Numero pratica CdA'."\t";
	$output .= 'Nominativo'."\t";
	$output .= "\t\t";
	$output .= $nome_servizio.' '.ctod($data)."\n";
	
		//$sql = 'SELECT a1.IDNUCLEO, a2.NOMINATIVO, a3.NUMPRA FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) INNER JOIN ca2_anag_dett as a3 USING(IDNUCLEO) INNER JOIN ca3_nucleo as a4 ON a1.IDNUCLEO=a4.IDNUCLEO WHERE a1.DATA like "'.$data.'" AND a1.IDSERVIZIO = '.$idservizio.' AND a4.TIPOFAM like "T"  AND a3.IDCENTRO = '.$idcentro.' ORDER BY a2.NOMINATIVO';
		$sql = 'SELECT a1.IDNUCLEO, a2.NOMINATIVO, a3.NUMPRA FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_nucleo as a4 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 ON a2.IDANAG=a4.IDANAG INNER JOIN ca2_anag_dett as a3 ON (a3.IDNUCLEO=a1.IDNUCLEO AND a3.IDCENTRO=a4.IDCENTRO) WHERE a1.DATA like "'.$data.'" AND a1.IDSERVIZIO = '.$idservizio.' AND a4.TIPOFAM like "T" ORDER BY a2.NOMINATIVO';
		$dati = mysqli_query($conn, $sql); 		
		while ($row = mysqli_fetch_row($dati))
		 {
		  $output .= $row[0]."\t";
		  $output .= $row[2]."\t";
		  $output .= utf8_decode($row[1])."\n";
		 }
	 
	$nomefile = 'presenze_'.$data.'.xls'; 
	header("Content-Type: application/ms-excel");
	header('Content-Disposition:  attachment; filename='.$nomefile);

	echo $output;
	exit();
   }

if ($azione == 'salva_anonimo')
   {
	$idservizio = filter_input (INPUT_GET, 'idservizio', FILTER_SANITIZE_NUMBER_INT); 
	$tp = filter_input (INPUT_GET, 'tp', FILTER_SANITIZE_STRING); 
	$data = filter_input (INPUT_GET, 'data', FILTER_SANITIZE_NUMBER_INT); 
	$num_occ = filter_input (INPUT_GET, 'num_occ', FILTER_SANITIZE_NUMBER_INT); 
	
	if ($num_occ == 0)
	   {
		$isql = 'DELETE FROM ca3_servizi_gg_occ WHERE IDSERVIZIO = '.$idservizio.' AND DATA like "'.$data.'"';
		mysqli_query($conn,$isql);
		$isql = 'INSERT INTO ca3_servizi_gg_occ(IDSERVIZIO, DATA, CONTEGGIO) VALUES('.$idservizio.', "'.$data.'", 0)'; 
		mysqli_query($conn,$isql);
	   }
	if ($tp == 'agg') 
	   {	
        $num_occ++;
        $isql = 'UPDATE ca3_servizi_gg_occ SET CONTEGGIO = '.$num_occ.' WHERE IDSERVIZIO = '.$idservizio.' AND DATA like "'.$data.'"'; 
		mysqli_query($conn,$isql);
	   }
	if ($tp == 'dim' AND $num_occ >= 1) 
	   {	
        $num_occ--;
        $isql = 'UPDATE ca3_servizi_gg_occ SET CONTEGGIO = '.$num_occ.' WHERE IDSERVIZIO = '.$idservizio.' AND DATA like "'.$data.'"'; 
		mysqli_query($conn,$isql);
	   }
	
	header('Location:?idservizio='.$idservizio);
   }

// fine ex matriosca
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

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.css" rel="stylesheet">

<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.18/jquery-ui.min.js"></script>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

<script type="text/javascript">
var jq = jQuery.noConflict();
jq(document).ready(function(){
	$('#utente').autocomplete({
		source:'data/incarico_cerca.php',
		minLength:4,
		select:function(event,ui){
			$('#idnucleo').val(ui.item.id);
			},
		});
	})
</script>
<SCRIPT Language="JavaScript">
function NuovaFinestra(fin_url)
{
desktop=window.open(fin_url, "nuova", "toolbar=no, location=no, status=no, menubar=no, scrollbars=yes, width=520, height=520, resizable=no");
}
</script>
<style>
.ui-widget { background-color: #dddddd; width: 200px; cursor: pointer; }
.ui-menu-item { height: 20px; font-size: 11px; }
.ui-menu-item a:hover { background-color: #F5812A; font-style: italic; }

</style>


<!--  <link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" /> -->
<style>

.stcal:hover { background-color: red; }
</style>
<link rel="icon" type="image/png" href="images/favicon.png">
</head>

<body onLoad="document.forms[0].elements[2].focus()">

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
			$nshow = 4;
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
					
                    <div class="row">
						<?php echo $output; ?>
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


</body>

</html>
<?php
function attenzione($msg)
{
 echo '<script language="javascript">alert(\''.$msg.'\')
        history.back()
       </script>'; 
}
function attenzione2($msg)
{
 print("<script language=javascript>alert('".$msg."')
       </script>"); 
}
?>
