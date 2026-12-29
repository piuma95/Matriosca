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

$chiusa = 'N';
$sql = 'SELECT IN_CARICO_FINE, IN_CARICO FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro; 
$dati = mysqli_query($conn, $sql);
$row = mysqli_fetch_row($dati);
//$primo_anno = intval(substr($row[1],0,4)); if ($primo_anno < 2011) { $primo_anno = 2011; }
$primo_anno = 2024; // test
if ($row[0] AND $row[0] < date('Ymd')) { $chiusa = 'S'; $data_chiusura = $row[0]; }
$intpagina .= ' <span style="color: red; font-weight: bold;">'.trova_titolare($idnucleo).'</span> ['.strzero($idnucleo,6).'] - Autorizzazione per accesso ai servizi';
if ($chiusa == 'S') 
   { 
	$intpagina .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($data_chiusura).'</span></div>';
   }

if ($azione == 'scheda')
   { 
    // elenco appunti per anno
	for ($anno=date('Y');$anno>=$primo_anno;$anno--)
	    {
		 if ($anno == date('Y')) { $show_sn = 'show'; } else { $show_sn = 'hide'; }
		 if ($anno >= 2026)
		    { 
		     $sql = 'SELECT t1.IDRIC FROM ca3_interventi_'.$anno.' as t1 INNER JOIN ca3_elric26 as t2 USING(SIGLA) WHERE t2.SIGLA_P like "SER" AND t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro;
			}
		 else
		    { 
		     $sql = 'SELECT t1.IDRIC FROM ca3_interventi_'.$anno.' as t1 INNER JOIN ca3_elric as t2 USING(IDINTERVENTO) WHERE t2.CATRIC like "L" AND t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro; 
			} 
		 $dati = mysqli_query($conn,$sql);    
		 $na = mysqli_num_rows($dati);
		 if ($na > 0) { $avviso = 'Presenti '.$na.' autorizzazioni'; } else { $avviso = 'Autorizzazioni non presenti'; }
		 $output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
		 $output .= '<a href="#collapse'.$anno.'" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse'.$anno.'">';
		 $output .= '<h5 class="m-0 font-weight-bold text-primary">Autorizzazioni anno '.$anno.'</h5>';
	     $output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
		 $output .= '</a>';
		 $output .= '<div class="collapse '.$show_sn.'" id="collapse'.$anno.'">';
		 $output .= '<div class="card-body">';
		 if ($na > 0) 
		    { 
	         $output .= '<div style="float: right; margin: -3px 10px 10px 0;"><a href="?azione=stampa_elenco&idnucleo='.$idnucleo.'&anno='.$anno.'" target="_new" style="font-weight: bold; text-decoration: underline; color: black;">Stampa l\'elenco delle autorizzazioni</a></div>';  
		    }		
		 $output .= '<form method="post" action="?azione=salva">';
		 $output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
		 $output .= '<input type="hidden" name="anno" value="'.$anno.'">';
	     
		 if ($anno == date('Y') AND ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N')
		    {
			 // nuova richiesta
			 $output .= '<table style="width: 100%; border: solid red; font-size: .9em; margin-top: 5px;" cellpadding="6">';
			 $output .= '<tr style="background-color: #ddd; ">';
			 $output .= '<td style="" colspan="3">Nuova autorizzazione</td>';
			 $output .= '</tr>';
				$output .= '<tr style="border-top: solid;">';
				$output .= '<td style="width: 65%;" colspan="2">';
				$output .= '<select name="sigla" style="width: 100%;" required>';
				$output .= '<option value="">Seleziona il servizio</option>';
			    foreach ($atipo_s as $sigla => $servizio)
				 {
				  $sql = 'SELECT ID FROM ca3_interventi_cda WHERE IDCENTRO = '.$idcentro.' AND SIGLA like "'.$sigla.'"';
				  $dati = mysqli_query($conn,$sql);
				  if (mysqli_num_rows($dati) > 0) 
				     {
					  $sql2 = 'SELECT IDSERVIZIO, NOME FROM ca3_servizi WHERE IDCENTRO = '.$idcentro.' AND (DATAFINE IS NULL OR DATAFINE like "") AND TIPO like "'.$sigla.'"';
					  $dati2 = mysqli_query($conn,$sql2);
					  if (mysqli_num_rows($dati2) > 0) 
						 { 
						  while ($row2 = mysqli_fetch_row($dati2))
						   {
							$sigla2 = $sigla.strzero($row2[0],3);
							$servizio2 = $servizio.' - '.$row2[1];
							$output .= '<option value="'.$sigla2.'">'.$servizio2.'</option>';
						   }
						 }
					  else { $output .= '<option value="'.$sigla.'">'.$servizio.'</option>'; } 
					 }
				 }
				$output .= '</select>';
				$output .= '</td>';
				$output .= '<td style="width: 35%; border-left: solid 1px;">Periodo : ';
			    $output .= '<input type="date" name="datadec" value="'.gma_new(date('Ymd')).'" style="width: 40%;" min="'.date('Y-01-01').'" required>';
				$output .= '<input type="date" name="datascad" value="'.gma_new(date('Y').'1231').'" style="width: 40%;" max="'.date('Y-12-31').'" required>';
				$output .= '</td>';
				$output .= '</tr>';
				$output .= '<tr style="border-top: solid 1px;">';
				$output .= '<td style="background-color: #ddd; width: 40%;">Contributo CdA &euro; ';
				$output .= '<input type="number" name="valore_u" style="width: 15%; margin: 0 10px 0 10px;" step="any">';
				$sql3 = 'SELECT * FROM ca2_conti WHERE IDCENTRO = '.$idcentro.' AND ATTIVO like "S" ORDER BY NOME';
				$dati3=mysqli_query($conn,$sql3);
				if (mysqli_num_rows($dati3) > 0)
				   {
					$output .= ' Conto : ';
					$output .= '<select name="idconto" style="width: 35%; margin: 0 0 0 10px; font-size: .9em;">';
					$output .= '<option></option>';
					while ($row3=mysqli_fetch_assoc($dati3))
					 {
					  $output .= '<option value="'.$row3['IDCONTO'].'">'.$row3['NOME'].'</option>';
					 }
					$output .= '</select>';
				   }
				$output .= '</td>';
				$output .= '<td style="background-color: #ddd; border-left: solid 1px; width: 25%;">Contributo della persona &euro; ';
				$output .= '<input type="number" name="valore_e" style="width: 20%; margin: 0 10px 0 10px;" step="any">';
				$output .= '</td>';
				$output .= '<td style="background-color: #ddd; border-left: solid 1px;">Numero passaggi previsti nel periodo : ';
				$output .= '<input type="number" name="qta" style="width: 20%; margin: 0 10px 0 10px;" step="any">';
				$output .= '</td>';
				$output .= '</tr>';
			 $output .= '<tr style="border-top: solid 1px;">';
			 $output .= '<td style="vertical-align: top;" colspan="2">Annotazioni : ';
			 $output .= '<textarea name="note" style="width: 100%; height: 40px;"></textarea>';
			 $output .= '</td>';
			 $output .= '<td style="vertical-align: bottom; border-left: solid 1px;">';
			 if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N') 
				{
				 $output .= '<span style="float: right;">';
				 $output .= '<input type="submit" name="conferma" value="Conferma e salva l\'autorizzazione" />'; 
				 $output .= '</span>'; 
				}
			 $output .= '</td>';
			 $output .= '</tr>';
					
			 $output .= '</table>';
		    }
		 if ($anno >= 2026)
		    {
			 if ($na > 0)
				{
				 $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
				 $sql = 'SELECT t1.* FROM ca3_interventi_'.$anno.' as t1 INNER JOIN ca3_elric26 as t2 USING(SIGLA) WHERE t2.SIGLA_P like "SER%" AND t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.DATADEC DESC';
				 $dati = mysqli_query($conn,$sql);    
				 while ($row = mysqli_fetch_assoc($dati))
				  {
					$output .= '<tr style="border-top: solid;">';
					$descrizione_servizio = trova_intervento26($row['SIGLA']);
					if ($row['IDSERVIZIO'] > 0) { $descrizione_servizio = trova_servizio($row['IDSERVIZIO']); }
					$output .= '<td style="width: 30%; font-weight: bold; color: red;">'.$descrizione_servizio.'</td>';
					$output .= '<td style="width: 10%; background-color: #ddd; border-left: solid 1px;">Decorrenza</td>';
					$output .= '<td style="width: 10%;">'.ctod($row['DATADEC']).'</td>';
					$output .= '<td style="width: 10%; background-color: #ddd; border-left: solid 1px;">Scadenza</td>';
					$output .= '<td style="width: 10%;">'.ctod($row['DATASCAD']).'</td>';
					$output .= '<td style="width: 30%; font-weight: bold;">'.$adecisione[$row['DECISIONE']];
				    if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N')	
					   {
						$output .= '<span style="float: right;">';
						$output .= '<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella&idric='.$row['IDRIC'].'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
						$output .= '</span>';
					   }
					$output .= '</td>';
					$output .= '</tr>';
					$output .= '<tr style="border-top: solid 1px;">';
					$output .= '<td style="background-color: #ddd;" colspan="3">Contributo del CdA &euro; ';
					$output .= '<b>'.number_format($row['VALORE_U'],2,'.','').'</b>';
					$conto = 'No'; if ($row['IDCONTO'] > 0) { $conto = trova_conto($row['IDCONTO'],$idcentro); }
					$output .= ' - Conto : '.$conto;
					$output .= '</td>';
					$output .= '<td style="background-color: #ddd; border-left: solid 1px;" colspan="2">Contributo della persona &euro; ';
					$output .= '<b>'.number_format($row['VALORE_E'],2,'.','').'</b>';
					$output .= '</td>';
					$output .= '<td style="width: 10%; background-color: #ddd; border-left: solid 1px;">Operatore : ';
					$operatore = 'Non indicato'; if ($row['IDASC'] > 0) { $operatore = trova_nickoperatore($row['IDASC']); }
					$output .= $operatore.'</td>';
					$output .= '</tr>';
					$output .= '<tr style="border-top: solid 1px;">';
					$output .= '<td style="width: 90%;" colspan="6">Annotazioni : '.nl2br($row['NOTE']).'</td>';
					$output .= '</tr>';
				  }
				 $output .= '</table>';
			   }	 
			}
		 else
		    {
			 if ($na > 0)
				{
				 $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
				 $sql = 'SELECT t1.* FROM ca3_interventi_'.$anno.' as t1 INNER JOIN ca3_elric as t2 USING(IDINTERVENTO) WHERE t2.CATRIC like "L" AND t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.DATADEC DESC';
				 $dati = mysqli_query($conn,$sql);    
				 while ($row = mysqli_fetch_assoc($dati))
				  {
					$output .= '<tr style="border-top: solid;">';
					$output .= '<td style="width: 30%; font-weight: bold; color: red;" colspan="2">'.trova_intervento($row['IDINTERVENTO']).'</td>';
					$output .= '<td style="width: 10%; background-color: #ddd; border-left: solid 1px;">Decorrenza</td>';
					$output .= '<td style="width: 10%;">'.ctod($row['DATADEC']).'</td>';
					$output .= '<td style="width: 10%; background-color: #ddd; border-left: solid 1px;">Scadenza</td>';
					$output .= '<td style="width: 10%;">'.ctod($row['DATASCAD']).'</td>';
					$output .= '<td style="width: 30%; font-weight: bold; border-left: solid 1px;">'.$adecisione[$row['DECISIONE']].'</td>';
					$output .= '</tr>';
					$output .= '<tr style="border-top: solid 1px;">';
					$output .= '<td style="width: 30%; background-color: #ddd;" colspan="2">Contributo economico del CdA &euro;</td>';
					$output .= '<td style="width: 10%;">'.number_format($row['VALORE'],2,'.','').'</td>';
					$output .= '<td style="width: 10%; background-color: #ddd;">dal conto</td>';
					$conto = 'No'; if ($row['IDCONTO'] > 0) { $conto = trova_conto($row['IDCONTO'],$idcentro); }
					$output .= '<td style="" colspan="2">'.$conto.'</td>';
					$output .= '<td style="width: 30%; border-left: solid 1px;">Passaggi previsti : '.$row['QTA'].'</td>';
					$output .= '</tr>';
					$output .= '<tr style="border-top: solid 1px;">';
					$output .= '<td style="width: 10%; vertical-align: top;">Annotazioni</td>';
					$output .= '<td style="width: 90%;" colspan="6">'.nl2br($row['NOTE']).'</td>';
					$output .= '</tr>';
				  }
				 $output .= '</table>';
			   }	 
			}
		
		$output .= '</form>';
		$output .= '</div>';
		$output .= '</div>';
		$output .= '</div>';
		}
   }

if ($azione == 'salva')   
   { 
    if (isset($_POST['conferma']))
	   {
		$anno = $_POST['anno'];
		$datadec = amg_new($_POST['datadec']);
		//$idasc = $_POST['idasc']; chi compila autorizza
		$idservizio = 0;
		if (strlen($_POST['sigla']) > 5) 
		   { $sigla = substr($_POST['sigla'],0,5); $idservizio = intval(substr($_POST['sigla'],5,3)); } 
	    else 
		   { $sigla = $_POST['sigla']; }
		$decisione = 'A'; if (isset($_POST['decisione'])) { $decisione = $_POST['decisione']; }
		$valore_u = 0; if (!empty($_POST['valore_u'])) { $valore_u = $_POST['valore_u']; }
		$idconto = 0; if (!empty($_POST['idconto'])) { $idconto = $_POST['idconto']; }
		$valore_e = 0; if (!empty($_POST['valore_e'])) { $valore_e = $_POST['valore_e']; }
		$qta = 0; if (!empty($_POST['qta'])) { $qta = $_POST['qta']; }
		$datascad = amg_new($_POST['datascad']);
		$note = addslashes($_POST['note']);
					  
		$isql = 'INSERT INTO ca3_interventi_'.$anno.' (IDNUCLEO, IDCENTRO, SIGLA, IDSERVIZIO, DECISIONE, DATADEC, DATASCAD, QTA, VALORE_U, VALORE_E, IDCONTO, NOTE, IDASC, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$idcentro.', "'.$sigla.'", '.$idservizio.', "'.$decisione.'", "'.$datadec.'", "'.$datascad.'", '.$qta.', '.$valore_u.', '.$valore_e.', '.$idconto.', "'.$note.'", '.$_SESSION['idop'].', '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		mysqli_query($conn, $isql); 
		
		agglog($azione,'intervento','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$idcentro,'interv',$anno);
	   }
	   
	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$idcentro);
   }	

if ($azione == 'cancella')   
   {
	$idric = filter_input (INPUT_GET, 'idric', FILTER_SANITIZE_NUMBER_INT);
    
	$isql = 'DELETE FROM ca3_interventi_'.date('Y').' WHERE IDRIC = '.$idric;
	mysqli_query($conn,$isql);
	
	agglog($azione,'interventi','idnucleo='.$idnucleo);
	
	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$idcentro);
   }	

if ($azione == 'stampa_elenco')   
   {
	$anno = filter_input (INPUT_GET, 'anno', FILTER_SANITIZE_NUMBER_INT);
	
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	$pdf=new FPDF();
	//$pdf->Open();
	$euro = iconv('UTF-8', 'windows-1252', '€');
	$pdf->SetFillColor(220,220,220);         
	$pdf->SetTopMargin(20); 
	$pdf->SetLeftMargin(20); 
	$pdf->SetRightMargin(20); 

	$pdf->AddPage();

	$pdf->SetFont('arial','',12);
	$pdf->Cell(0,6,trova_titolare($idnucleo),'',1);
	$pdf->Cell(0,6,trova_centro($idcentro),'',1);
	$pdf->Cell(0,6,'Richieste e interventi anno '.$anno,'',1);
	//$pdf->Cell(0,3,'','B',1);
	$pdf->Ln(5);
    $interr = 'SELECT * FROM ca3_interventi_'.$anno.' WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATADEC DESC';
    $result = mysqli_query($conn,$interr);    
    while ($row = mysqli_fetch_assoc($result))
	 {
	  
	  if ($anno >= 2026) 
	     { 
	      $pdf->SetFont('arial','B',11);
	      $pdf->Cell(0,6,trova_intervento26($row['SIGLA']),0,1); 
		  $pdf->SetFont('arial','',10);
		  $pdf->Cell(60,5,'Decorrenza : '.ctod($row['DATADEC']),1,0);
		  $pdf->Cell(60,5,'Scadenza : '.ctod($row['DATASCAD']),1,0);
		  $pdf->Cell(50,5,'Richiesta '.$adecisione[$row['DECISIONE']],1,1);
		  $pdf->Cell(60,5,'Contributo CdA '.$euro.' '.number_format($row['VALORE_U'],2,'.',''),1,0);
		  $pdf->Cell(60,5,'Contributo persona '.$euro.'  '.number_format($row['VALORE_E'],2,'.',''),1,0);
		  $pdf->Cell(50,5,'Operatore '.trova_nickoperatore($row['IDASC']),1,1);
		  $pdf->MultiCell(0,5,$row['NOTE'],1);
		  $pdf->Ln(5);
		 }
	  else 
	     { 
	      $pdf->SetFont('arial','B',11);
	      $pdf->Cell(0,6,trova_intervento($row['IDINTERVENTO']),0,1); 
		  $pdf->SetFont('arial','',10);
		  $pdf->Cell(60,5,'Decorrenza : '.ctod($row['DATADEC']),1,0);
		  $pdf->Cell(60,5,'Scadenza : '.ctod($row['DATASCAD']),1,0);
		  $pdf->Cell(50,5,'Richiesta '.$adecisione[$row['DECISIONE']],1,1);
		  $pdf->Cell(60,5,'Contributo CdA '.$euro.' '.number_format($row['VALORE'],2,'.',''),1,);
		  $pdf->Cell(60,5,'Operatore '.trova_nickoperatore($row['IDASC']),1,1);
		  $pdf->MultiCell(0,5,$row['NOTE'],1);
		  $pdf->Ln(5);
		 }
	 }

	$pdf->Ln(5);
	$pdf->Cell(0,6,'Stampa elenco del '.date('d/m/Y'),'T',1,'R');

	$pdf->Output();
	exit();
   }

if ($azione == 'sintesi')
   { 
    $output = '';
	
	// elaborazione
	$acol2n = array(); $acol3n = array(); $acol4n = array(); $acol5n = array(); $atotanno_u = array(); $atotanno_e = array();
	for ($anno=date('Y');$anno>=2026;$anno--)
	 {
	  //if (!isset($atotanno[$anno])) { $atotanno[$anno] = 0; }
	  $sql = 'SELECT a1.SIGLA, a1.DATADEC, a1.DECISIONE, a1.VALORE_U, a1.VALORE_E FROM ca3_interventi_'.$anno.' as a1 INNER JOIN ca3_elric26 as a2 USING(SIGLA) WHERE a1.VALORE_U > 0 AND a1.IDNUCLEO = '.$idnucleo.' AND a1.IDCENTRO = '.$idcentro.' AND (a1.DECISIONE like "A" OR a1.DECISIONE like "P") AND IDCONTO <> 999 ORDER BY a2.SIGLA_P, a1.SIGLA, a1.DATADEC'; 
	  $dati=mysqli_query($conn,$sql);
	  while ($row=mysqli_fetch_row($dati))
	   { 
		$acol2n[$row[0]][$row[1]] = $row[2]; $acol3n[$row[0]][$row[1]] = $row[3]; 
		$acol4n[$row[0]][$row[1]] = $row[4]; 
		$atotanno_u[$anno] = $atotanno_u[$anno] + $row[3];
		$atotanno_e[$anno] = $atotanno_e[$anno] + $row[4];
	   }
	 } 
	for ($anno=2025;$anno>=2024;$anno--) // 2024 diventa 2011
	 {
	  //if (!isset($atotanno[$anno])) { $atotanno[$anno] = 0; }
	  $sql = 'SELECT a1.IDINTERVENTO, a1.DATADEC, a1.DECISIONE, a1.VALORE, a1.NOTE FROM ca3_interventi_'.$anno.' as a1 INNER JOIN ca3_elric as a2 USING(IDINTERVENTO) WHERE a2.EURO like "S" AND a1.IDNUCLEO = '.$idnucleo.' AND a1.IDCENTRO = '.$idcentro.' AND (a1.DECISIONE like "A" OR a1.DECISIONE like "P") AND IDCONTO <> 999 ORDER BY a2.CATRIC, a1.IDINTERVENTO, a1.DATADEC'; 
	  $dati=mysqli_query($conn,$sql);
	  while ($row=mysqli_fetch_row($dati))
	   { 
		$acol2[$row[0]][$row[1]] = $row[2]; $acol3[$row[0]][$row[1]] = $row[3]; 
		$acol4[$row[0]][$row[1]] = $row[4]; 
		$atotanno_u[$anno] = $atotanno_u[$anno] + $row[3];
	   }
	 } 
	// fine elaborazione
	
	$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
	$output .= '<div class="d-block card-header py-3">';
    $output .= '<h5 class="m-0 font-weight-bold text-primary">Sintesi economica</h5>';
	$output .= '</div>';
    $output .= '<div class="card-body">';
    $output .= '<table style="width: 60%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
	$output .= '<tr style=" background-color: #ddd;">';
	$output .= '<td style="font-weight: bold; width: 25%;">DATA DECORRENZA</td>';
	$output .= '<td style="font-weight: bold; width: 19%;">DECISIONE</td>';
	$output .= '<td style="font-weight: bold; width: 28%; text-align: right;">CONTRIBUTO CdA &euro;</td>';
	$output .= '<td style="font-weight: bold; width: 28%; text-align: right;">CONTRIBUTO PERSONA &euro;</td>';
	$output .= '</tr>'; 
	$totale_u = 0; $totale_e = 0; $totparz_u = 0; $totparz_e = 0; 
	// post 2026
	foreach ($acol2n as $sigla => $datadec)
	 {
	  $output .= '<tr style="border-top: solid; background-color: #ddd;">';
	  $output .= '<td colspan="4" style="font-weight: bold;">'.trova_intervento26($sigla).'</td>';
	  $output .= '</tr>';
	  $totparz = 0;
	  foreach ($acol2n[$sigla] as $datadec => $decisione)
	   {
	    $output .= '<tr style="border-top: solid 1px; border-bottom: solid 1px;">';
		$output .= '<td style="">'.ctod($datadec).'</td>';
		$output .= '<td style="">'.$adecisione[$decisione].'</td>';
	    $output .= '<td style="text-align: right;">'.number_format($acol3n[$sigla][$datadec],2,'.','').'</td>';
	    $output .= '<td style="text-align: right;">'.number_format($acol4n[$sigla][$datadec],2,'.','').'</td>';
		$totparz_u = $totparz_u + $acol3n[$sigla][$datadec];
		$totale_u = $totale_u + $acol3n[$sigla][$datadec];
		$totparz_e = $totparz_e + $acol4n[$sigla][$datadec];
		$totale_e = $totale_e + $acol4n[$sigla][$datadec];
	    $output .= '</tr>';
	   }
	  $output .= '<tr style="background-color: #ddd;">';
	  $output .= '<td colspan="2" style="font-weight: bold; text-align: right;">Totale tipologia : </td>';
      $output .= '<td style="font-weight: bold; text-align: right;">'.number_format($totparz_u,2,'.','').'</td>';
      $output .= '<td style="font-weight: bold; text-align: right;">'.number_format($totparz_e,2,'.','').'</td>';
	  $output .= '</tr>';
	 }
	// pre 2026
	foreach ($acol2 as $idintervento => $datadec)
	 {
	  $output .= '<tr style="border-top: solid; background-color: #ddd;">';
	  $output .= '<td colspan="4" style="font-weight: bold;">'.trova_intervento($idintervento).'</td>';
	  $output .= '</tr>';
	  $totparz_u = 0;
	  foreach ($acol2[$idintervento] as $datadec => $decisione)
	   {
	    $output .= '<tr style="border-top: solid 1px; border-bottom: solid 1px;">';
		$output .= '<td style="">'.ctod($datadec).'</td>';
		$output .= '<td style="">'.$adecisione[$decisione].'</td>';
	    $output .= '<td style="text-align: right; '.$color.'">'.number_format($acol3[$idintervento][$datadec],2,'.','').'</td>';
	    //$output .= '<td style="">'.nl2br($acol4[$idintervento][$datadec]).'</td>';
		$totparz_u = $totparz_u + $acol3[$idintervento][$datadec];
		$totale_u = $totale_u + $acol3[$idintervento][$datadec];
	    $output .= '</tr>';
	   }
	  $output .= '<tr style=" background-color: #ddd;">';
	  $output .= '<td colspan="2" style="font-weight: bold; text-align: right;">Totale tipologia : </td>';
      $output .= '<td style="font-weight: bold; text-align: right;">'.number_format($totparz_u,2,'.','').'</td>';
	  $output .= '<td></td>';
	  $output .= '</tr>';
	 }
    $output .= '<tr style="background-color: #dddddd; border-top: solid;">';
	$output .= '<td colspan="2" style="font-weight: bold; text-align: right;">TOTALI : </td>';
    $output .= '<td style="font-weight: bold; text-align: right;">'.number_format($totale_u,2,'.','').'</td>';
    $output .= '<td style="font-weight: bold; text-align: right;">'.number_format($totale_e,2,'.','').'</td>';
	$output .= '</tr>';
	$output .= '</table>';

    $output .= '<table style="width: 45%; border: solid; font-size: .9em; margin-top: 15px;" cellpadding="6">';
	$output .= '<tr style="background-color: #ddd; border-top: solid 1px;">';
	$output .= '<td style="font-weight: bold; text-align: center; width: 17%;">ANNO</td>';
	$output .= '<td style="font-weight: bold; text-align: right; width: 40%;">CONTRIBUTO CdA &euro;</td>';
	$output .= '<td style="font-weight: bold; text-align: right; width: 43%;">CONTRIBUTO PERSONA &euro;</td>';
	$output .= '</tr>'; 
	$totsint_u = 0; $totsint_e = 0;
	foreach ($atotanno_u as $anno => $valore)
	 {
	    $output .= '<tr style=" border-top: solid 1px;">';
	    $output .= '<td style="text-align: center;">'.$anno.'</td>';
	    $output .= '<td style="text-align: right;">'.number_format($valore,2,'.','').'</td>';
	    $output .= '<td style="text-align: right;">'.number_format($atotanno_e[$anno],2,'.','').'</td>';
		$totsint_u = $totsint_u + $valore; $totsint_e = $totsint_e + $atotanno_e[$anno];
	    $output .= '</tr>';
	 }
	$output .= '<tr style="background-color: #dddddd;  border-top: solid 1px;">';
	$output .= '<td style="text-align: right; font-weight: bold;">TOTALE : </td>';
	$output .= '<td style="text-align: right; font-weight: bold;">'.number_format($totsint_u,2,'.','').'</td>';
	$output .= '<td style="text-align: right; font-weight: bold;">'.number_format($totsint_e,2,'.','').'</td>';
	$output .= '</tr>';
	$output .= '</table>';
	$output .= '</div>';
	$output .= '</div>';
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
<?php
function trova_servizio($idservizio)
{
	global $conn, $atipo_s;
	
	$sql = 'SELECT TIPO, NOME FROM ca3_servizi WHERE IDSERVIZIO = '.intval($idservizio);
	$dati = mysqli_query($conn, $sql);
	$row = mysqli_fetch_row($dati);
	
	$stringa = $atipo_s[$row[0]].' '.$row[1];
	
	return $stringa;
}
?>