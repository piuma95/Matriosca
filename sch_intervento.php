<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

$intpagina = 'Nucleo familiare di ';
$output = '';

$azione = 'scheda';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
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
//$primo_anno = 2016; // produzione
$primo_anno = 2024; // test


if ($row[0] AND $row[0] < date('Ymd')) { $chiusa = 'S'; $data_chiusura = $row[0]; }
$intpagina .= ' <span style="color: red; font-weight: bold;">'.trova_titolare($idnucleo).'</span> ['.strzero($idnucleo,6).'] - Bisogni, richieste, interventi';
if ($chiusa == 'S') 
   { 
	$intpagina .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($data_chiusura).'</span></div>';
   }
// operatore per colloquio
$aidasc = array();
$sql3 = 'SELECT IDOP, NOME FROM '.$db_main.'.accessi WHERE IDCENTRO = '.$idcentro.' AND ASCOLTA like "S" ORDER BY NOME';
$dati3=mysqli_query($conn,$sql3);
while ($row3=mysqli_fetch_row($dati3)) { $aidasc[$row3[0]] = $row3[1]; }
$sql3 = 'SELECT t1.IDOP, t1.NOME FROM '.$db_main.'.accessi as t1 INNER JOIN '.$db_main.'.alt_accessi_rospo as t2 USING(IDOP) WHERE t2.IDCENTRO = '.$idcentro.' AND t1.ASCOLTA like "S" ORDER BY t1.NOME';
$dati3=mysqli_query($conn,$sql3);
while ($row3=mysqli_fetch_row($dati3)) { $aidasc[$row3[0]] = $row3[1]; }
$aidasc = array_unique($aidasc);

if ($azione == 'scheda')
   { 
    // elenco appunti per anno
	for ($anno=date('Y');$anno>=$primo_anno;$anno--)
	    {
		 if ($anno == date('Y')) { $show_sn = 'show'; } else { $show_sn = 'hide'; }
		 if ($anno >= 2026)
		    { 
		     $sql = 'SELECT t1.IDRIC FROM ca3_interventi_'.$anno.' as t1 INNER JOIN ca3_elric26 as t2 USING(SIGLA) WHERE t2.SIGLA_P not like "SER" AND t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro; 
			}
		 else
		    { 
		     $sql = 'SELECT t1.IDRIC FROM ca3_interventi_'.$anno.' as t1 INNER JOIN ca3_elric as t2 USING(IDINTERVENTO) WHERE t2.CATRIC not like "L" AND t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro; 
			} 
		 $dati = mysqli_query($conn,$sql);    
		 $na = mysqli_num_rows($dati);
		 if ($na > 0) { $avviso = 'Presenti '.$na.' interventi'; } else { $avviso = 'Interventi non presenti'; }
		 $output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
		 $output .= '<a href="#collapse'.$anno.'" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse'.$anno.'">';
		 $output .= '<h5 class="m-0 font-weight-bold text-primary">Interventi anno '.$anno.'</h5>';
	     $output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
		 $output .= '</a>';
		 $output .= '<div class="collapse '.$show_sn.'" id="collapse'.$anno.'">';
		 $output .= '<div class="card-body">';
	     
		 if ($anno == date('Y') AND ($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N')
		    {
			 $output .= '<div class="card shadow mb-12" style="margin-top:0;">';
			 $output .= '<a href="#collapseprova" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapseprova">';
			 $output .= '<h6 class="m-0 font-weight-bold" style="color: black; font-style: italic;"><u>Inserisci nuova richiesta di intervento</u></h6>';
			 $output .= '</a>';
			 $output .= '<div class="collapse hide" id="collapseprova">';
			 $output .= '<div class="card-body">';
			 $output .= '<form method="post" action="?azione=salva">';
			 $output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
			 $output .= '<input type="hidden" name="anno" value="'.$anno.'">';
			 $output .= '<table style="width: 100%; border: solid red; font-size: .9em; margin-top: 5px;" cellpadding="6">';
			 $output .= '<tr style="">';
			 $output .= '<td style="width: 40%;" colspan="4">';
			 $output .= 'Nuova richiesta di intervento del ';
			 $output .= '<input type="date" name="datadec" value="'.gma_new(date('Ymd')).'" style="width: 150px;" required>';
			 $output .= '</td>';
			 $output .= '<td style="width: 30%; border-left: solid 1px;" colspan="3">';
			 $output .= 'Colloquio di '; 
			 $output .= '<select name="idasc" style="">';
			 $output .= '<option value="0"></option>';
			 foreach ($aidasc as $idasc => $nome)
			  { $output .= '<option value="'.$idasc.'">'.$nome.'</option>'; }
			 $output .= '</select>';
			 $output .= '</td>';
			 $output .= '<td style="width: 30%; border-left: solid 1px;" colspan="3">Scadenza (se prevista) : ';
			 $output .= '<input type="date" name="datascad" value="" style="width: 150px;">';
			 $output .= '</td>';
			 $output .= '</tr>';
			 $output .= '<tr style="border-top: solid;">';
			 $output .= '<td style="width: 50%;" colspan="5">';
			 $output .= '<select name="sigla" style="" required>';
			 $output .= '<option value="">Seleziona la richiesta</option>';
			 $sql3 = 'SELECT t1.SIGLA, t1.DESCRIZIONE, t1.SIGLA_P FROM ca3_elric26 as t1 INNER JOIN ca3_interventi_cda as t2 USING(SIGLA) WHERE t2.IDCENTRO = '.$idcentro.' AND t1.SIGLA_P not like "SER" ORDER BY t1.SIGLA_P, t1.SIGLA';
			 $dati3 = mysqli_query($conn,$sql3);
			 while ($row3 = mysqli_fetch_row($dati3))
			  {
			   $output .= '<option value="'.$row3[0].'">'.$row3[2].' - '.$row3[1].'</option>';
			  }
			 $output .= '</select>';
			 $output .= '</td>';
			 $output .= '<td style="width: 50%; border-left: solid 1px;" colspan="5">';
			 foreach ($adecisione as $key => $val)
			  {
			   $str = ''; 
			   if ($key == 'A' AND $idcentro != 1) { $str = 'checked'; }
			   if ($key == 'X' AND $idcentro == 1) { $str = 'checked'; } // speciale DUE TUNICHE
			   $output .= '<input type="radio" name="decisione" value="'.$key.'" '.$str.'> '.$val;
			   $output .= '&nbsp;&nbsp;&nbsp;&nbsp;';
			  }
			 $output .= '</td>';
			 $output .= '</tr>';			 

			 $output .= '<tr style="border-top: solid 1px;">';
			 $output .= '<td style="background-color: #ddd; width: 70%;" colspan="7">Contributo del CdA &euro; ';
			 $output .= '<input type="number" name="valore_u" style="width: 100px; margin: 0 10px 0 10px;" step="any">';
			 $sql3 = 'SELECT * FROM ca2_conti WHERE IDCENTRO = '.$idcentro.' AND ATTIVO like "S" ORDER BY NOME';
			 $dati3=mysqli_query($conn,$sql3);
			 if (mysqli_num_rows($dati3) > 0)
			    {
				 $output .= ' Conto : ';
				 $output .= '<select name="idconto" style="width: 35%; margin: 0 10px 0 10px;">';
				 while ($row3=mysqli_fetch_assoc($dati3))
				  {
				   $output .= '<option value="'.$row3['IDCONTO'].'">'.$row3['NOME'].'</option>';
				  }
				 $output .= '</select>';
			    }
			 $output .= ' Quantit&agrave; : <input type="number" name="qta" style="width: 50px; margin: 0 10px 0 10px;" step="any">';
			 $output .= '</td>';
			 $output .= '<td style="background-color: #ddd; border-left: solid 1px; width: 30%;" colspan="3">Contributo della persona &euro; ';
			 $output .= '<input type="number" name="valore_e" style="width: 100px; margin: 0 10px 0 10px;" step="any">';
			 $output .= '</td>';
			 $output .= '</tr>';
			 $output .= '<tr style="border-top: solid 1px;">';
			 $output .= '<td style="vertical-align: top; width: 10%;" >Annotazioni : </td>';
			 $output .= '<td style="width: 70%;" colspan="7">';
			 $output .= '<textarea name="note" style="width: 100%; height: 50px;"></textarea>';
			 $output .= '</td>';
			 $output .= '<td style="vertical-align: bottom; border-left: solid 1px; width: 20%; text-align: right;" colspan="2">';
			 $output .= '<input type="submit" name="conferma_nuovo" value="Conferma e salva l\'intervento" />'; 
			 $output .= '</td>';
			 $output .= '</tr>';
			 $output .= '</table>';
			 $output .= '</form>';
			 $output .= '</div>';
			 $output .= '</div>';
			 $output .= '</div>';
		    }
		 if ($anno >= 2026)
		    {
			 if ($na > 0)
				{
				 $output .= '<form method="post" action="?azione=salva">';
				 $output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
				 $output .= '<input type="hidden" name="anno" value="'.$anno.'">';
				 $sql = 'SELECT t1.* FROM ca3_interventi_'.$anno.' as t1 INNER JOIN ca3_elric26 as t2 USING(SIGLA) WHERE t2.SIGLA_P not like "SER%" AND t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.DATADEC DESC'; 
				 $dati = mysqli_query($conn,$sql);    
				 while ($row = mysqli_fetch_assoc($dati))
				  {
					$da_agg = 'N';
					if ($row['DECISIONE'] == 'X') 
					   { 
				         $idric = $row['IDRIC']; $indice = strzero($idric,6);
						 $output .= '<table style="width: 100%; border: solid red; font-size: .9em; margin-top: 5px;" cellpadding="6">';
						 $output .= '<tr style="">';
						 $output .= '<td style="width: 40%;" colspan="4">';
						 $output .= 'Decorrenza intervento del ';
						 $output .= '<input type="date" name="datadec_'.$indice.'" value="'.gma_new($row['DATADEC']).'" style="width: 150px;" required>';
						 $output .= '</td>';
						 $output .= '<td style="width: 30%; border-left: solid 1px;" colspan="3">';
						 $output .= 'Colloquio di '; 
						 $output .= '<select name="idasc_'.$indice.'" style="">';
						 $output .= '<option value="0"></option>';
						 foreach ($aidasc as $idasc => $nome)
						  { 
						   $str = ''; if ($idasc == $row['IDASC']) { $str = 'selected'; }
						   $output .= '<option value="'.$idasc.'" '.$str.'>'.$nome.'</option>'; 
						  }
						 $output .= '</select>';
						 $output .= '</td>';
						 $output .= '<td style="width: 30%; border-left: solid 1px;" colspan="3">';
						 if ($row['DATASCAD'])
							{
						     $output .= 'Scadenza (se prevista) : <input type="date" name="datascad_'.$indice.'" value="'.gma_new($row['DATASCAD']).'" style="width: 150px;">';
							}
						 $output .= '</td>';
						 $output .= '</tr>';
						 $output .= '<tr style="border-top: solid 1px;">';
						 $output .= '<td style="width: 50%; font-weight: bold; color: red;" colspan="5">'.trova_intervento26($row['SIGLA']).'</td>';
						 $output .= '<input type="hidden" name="sigla" value="'.$row['SIGLA'].'">';
						 $output .= '<td style="width: 50%; border-left: solid 1px;" colspan="5">';
						 foreach ($adecisione as $key => $val)
						  {
						   $str = ''; if ($key == $row['DECISIONE']) { $str = 'checked'; }
						   $output .= '<input type="radio" name="decisione_'.$indice.'" value="'.$key.'" '.$str.'> '.$val;
						   $output .= '&nbsp;&nbsp;&nbsp;&nbsp;';
						  }
						 $output .= '</td>';
						 $output .= '</tr>';			 

						 $output .= '<tr style="border-top: solid 1px;">';
						 $output .= '<td style="background-color: #ddd; width: 70%;" colspan="7">Contributo del CdA &euro; ';
						 $output .= '<input type="number" name="valore_u_'.$indice.'" value="'.$row['VALORE_U'].'" style="width: 100px; margin: 0 10px 0 10px;" step="any">';
						 $sql3 = 'SELECT * FROM ca2_conti WHERE IDCENTRO = '.$idcentro.' AND ATTIVO like "S" ORDER BY NOME';
						 $dati3=mysqli_query($conn,$sql3);
						 if (mysqli_num_rows($dati3) > 0)
							{
							 $output .= ' Conto : ';
							 $output .= '<select name="idconto_'.$indice.'" style="width: 35%; margin: 0 10px 0 10px;">';
							 while ($row3=mysqli_fetch_assoc($dati3))
							  {
							   $str = ''; if ($row3['IDCONTO'] == $row['IDCONTO']) { $str = 'selected'; }
							   $output .= '<option value="'.$row3['IDCONTO'].'" '.$str.'>'.$row3['NOME'].'</option>';
							  }
							 $output .= '</select>';
							}
						 $output .= ' Quantit&agrave; : <input type="number" name="qta_'.$indice.'" value="'.$row['QTA'].'" style="width: 50px; margin: 0 10px 0 10px;" step="any">';
						 $output .= '</td>';
						 $output .= '<td style="background-color: #ddd; border-left: solid 1px; width: 30%;" colspan="3">Contributo della persona &euro; ';
						 $output .= '<input type="number" name="valore_e_'.$indice.'" value="'.$row['VALORE_E'].'" style="width: 100px; margin: 0 10px 0 10px;" step="any">';
						 $output .= '</td>';
						 $output .= '</tr>';
						 $output .= '<tr style="border-top: solid 1px;">';
						 $output .= '<td style="vertical-align: top; width: 10%;" >Annotazioni : </td>';
						 $output .= '<td style="width: 70%;" colspan="7">';
						 $output .= '<textarea name="note_'.$indice.'" style="width: 100%; height: 50px;">'.$row['NOTE'].'</textarea>';
						 $output .= '</td>';
						 $output .= '<td style="vertical-align: bottom; border-left: solid 1px; width: 20%; text-align: right;" colspan="2">';
						 $output .= '<input type="submit" name="aggiorna_'.$indice.'" value="Salva l\'aggiornamento" />'; 
						 $output .= '</td>';
						 $output .= '</tr>';
						 $output .= '</table>';
					   }
				   else
					   { 
						 $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
						 $output .= '<tr style="">';
						 $output .= '<td style="width: 40%;" colspan="4">';
						 $output .= 'Decorrenza intervento del <b>'.ctod($row['DATADEC']).'</b></td>';
						 $output .= '<td style="width: 30%; border-left: solid 1px;" colspan="3">';
						 if ($row['IDASC']) { $output .= 'Colloquio di '.trova_nickoperatore($row['IDASC']); }
						 $output .= '</td>';
						 $output .= '<td style="width: 30%; border-left: solid 1px;" colspan="3">';
						 if ($row['DATASCAD'])
							{
						     $output .= 'Scadenza : '.ctod($row['DATASCAD']);
							}
						 $output .= '</td>';
						 $output .= '</tr>';
						 $output .= '<tr style="border-top: solid 1px;">';
						 $output .= '<td style="width: 50%; font-weight: bold; color: red;" colspan="5">'.trova_intervento26($row['SIGLA']).'</td>';
						 $output .= '<td style="width: 50%; border-left: solid 1px; font-weight: bold; color: red;" colspan="5">'.$adecisione[$row['DECISIONE']].'</td>';
						 $output .= '</tr>';			 

						 $output .= '<tr style="border-top: solid 1px;">';
						 $output .= '<td style="background-color: #ddd; width: 70%;" colspan="7">Contributo del CdA : &euro; '.$row['VALORE_U'];
						 if ($row['IDCONTO']) { $output .= ' - Conto : '.trova_conto($row['IDCONTO'],$row['IDCENTRO']); }
						 if (!empty($row['QTA'])) { $output .= ' - Quantit&agrave; : '.$row['QTA']; }
						 $output .= '</td>';
						 $output .= '<td style="background-color: #ddd; border-left: solid 1px; width: 30%;" colspan="3">Contributo della persona &euro; '.$row['VALORE_E'].'</td>';
						 $output .= '</tr>';
						 $output .= '<tr style="border-top: solid 1px;">';
						 $output .= '<td style="vertical-align: top; width: 10%;" >Annotazioni : </td>';
						 $output .= '<td style="width: 70%;" colspan="7">'.nl2br($row['NOTE']).'</td>';
						 $output .= '<td style="vertical-align: bottom; border-left: solid 1px; width: 20%; text-align: right;" colspan="2">';
						if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N' AND $anno == date('Y'))	
						   {
							$output .= '<span style="float: right;">';
							$output .= '<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella&idric='.$row['IDRIC'].'&idnucleo='.$idnucleo.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
							$output .= '</span>';
						   }
						 $output .= '</td>';
						 $output .= '</tr>';
						 $output .= '</table>';
					   }
				  }
				 $output .= '</form>';
			   }	 
			}
		 else
		    {
			 if ($na > 0)
				{
				 $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
				 $sql = 'SELECT t1.* FROM ca3_interventi_'.$anno.' as t1 INNER JOIN ca3_elric as t2 USING(IDINTERVENTO) WHERE t2.CATRIC not like "L" AND t1.IDNUCLEO = '.$idnucleo.' AND t1.IDCENTRO = '.$idcentro.' ORDER BY t1.DATADEC DESC';
				 $dati = mysqli_query($conn,$sql);    
				 while ($row = mysqli_fetch_assoc($dati))
				  {
					$output .= '<tr style="border-top: solid;">';
					$output .= '<td style="width: 30%; font-weight: bold; color: red;" colspan="2">'.trova_intervento($row['IDINTERVENTO']).'</td>';
					$output .= '<td style="width: 10%; background-color: #ddd; border-left: solid 1px;">Decorrenza</td>';
					$output .= '<td style="width: 10%;">'.ctod($row['DATADEC']).'</td>';
					$output .= '<td style="width: 10%; background-color: #ddd; border-left: solid 1px;">Scadenza</td>';
					$output .= '<td style="width: 10%;">'.ctod($row['DATASCAD']).'</td>';
					$output .= '<td style="width: 30%; font-weight: bold;">'.$adecisione[$row['DECISIONE']].'</td>';
					$output .= '</tr>';
					$output .= '<tr style="border-top: solid 1px;">';
					$output .= '<td style="width: 30%; background-color: #ddd;" colspan="2">Contributo economico del CdA &euro;</td>';
					$output .= '<td style="width: 10%;">'.number_format($row['VALORE'],2,'.','').'</td>';
					$output .= '<td style="width: 10%; background-color: #ddd;">dal conto</td>';
					$conto = 'Non indicato'; if ($row['IDCONTO'] > 0) { $conto = trova_conto($row['IDCONTO'],$idcentro); }
					$output .= '<td style="width: 10%;">'.$conto.'</td>';
					$output .= '<td style="width: 10%; background-color: #ddd; border-left: solid 1px;">Colloquio di</td>';
					$operatore = 'Non indicato'; if ($row['IDASC'] > 0) { $operatore = trova_nickoperatore($row['IDASC']); }
					$output .= '<td style="width: 30%;">'.$operatore.'</td>';
					$output .= '</tr>';
					$output .= '<tr style="border-top: solid 1px;">';
					$output .= '<td style="width: 10%; vertical-align: top;">Annotazioni</td>';
					$output .= '<td style="width: 90%;" colspan="6">'.nl2br($row['NOTE']).'</td>';
					$output .= '</tr>';
				  }
				 $output .= '</table>';
			   }	 
			}
		 if ($na > 0) 
		    { 
	         $output .= '<div style="float: right; margin: 10px 10px 10px 0;"><a href="?azione=stampa_elenco&idnucleo='.$idnucleo.'&anno='.$anno.'" target="_new" style="font-weight: bold; text-decoration: underline; color: black;">Stampa l\'elenco degli interventi</a></div>';  
		    }		
		
		$output .= '</div>';
		$output .= '</div>';
		$output .= '</div>';
		}
	
   }

if ($azione == 'salva')   
   { 
    if (isset($_POST['conferma_nuovo']))
	   {
		$anno = $_POST['anno'];
		$datadec = amg_new($_POST['datadec']);
		$idasc = $_POST['idasc'];
		$sigla = $_POST['sigla'];
		$decisione = 'A'; if (isset($_POST['decisione'])) { $decisione = $_POST['decisione']; }
		$valore_u = 0; if (!empty($_POST['valore_u'])) { $valore_u = $_POST['valore_u']; }
		$idconto = 0; if (!empty($_POST['idconto'])) { $idconto = $_POST['idconto']; }
		$valore_e = 0; if (!empty($_POST['valore_e'])) { $valore_e = $_POST['valore_e']; }
		$qta = 0; if (!empty($_POST['qta'])) { $qta = $_POST['qta']; }
		$datascad = amg_new($_POST['datascad']);
		$note = addslashes($_POST['note']);
					  
		$isql = 'INSERT INTO ca3_interventi_'.$anno.' (IDNUCLEO, IDCENTRO, SIGLA, DECISIONE, DATADEC, DATASCAD, QTA, VALORE_U, VALORE_E, IDCONTO, NOTE, IDASC, IDOP, DATAAGG) VALUES('.$idnucleo.', '.$idcentro.', "'.$sigla.'", "'.$decisione.'", "'.$datadec.'", "'.$datascad.'", '.$qta.', '.$valore_u.', '.$valore_e.', '.$idconto.', "'.$note.'", '.$idasc.', '.$_SESSION['idop'].', "'.$dataagg.'")'; 
		mysqli_query($conn, $isql); 
		
		if ($valore_e > 0 AND ($decisione == 'A' OR $decisione == 'P'))
		   {
			$isql = 'INSERT INTO ca3_contogen (IDCENTRO, DATA, EURO, DA, NOTE, CAPBIL, IDNUCLEO, IDOP, DATAAGG) VALUES('.$idcentro.', "'.$datadec.'", '.$valore_e.', "I", "'.trova_intervento26($sigla).'", "E04", "'.$idnucleo.'", '.$_SESSION['idop'].', "'.$dataagg.'")'; 
		    mysqli_query($conn, $isql); 
		   }
		
		agglog($azione,'intervento','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$idcentro,'interv',$anno);
	   }
	   
	foreach ($_POST as $key => $val)
	 {
	  if (substr($key,0,9) == 'aggiorna_')
	     {
		  $idric = intval(substr($key,9,6)); $indice = strzero($idric,6);
		  
			$anno = $_POST['anno'];
			$datadec = amg_new($_POST['datadec_'.$indice]);
			$idasc = $_POST['idasc_'.$indice];
			$sigla = $_POST['sigla'];
			$decisione = 'A'; if (isset($_POST['decisione_'.$indice])) { $decisione = $_POST['decisione_'.$indice]; }
			$valore_u = 0; if (!empty($_POST['valore_u_'.$indice])) { $valore_u = $_POST['valore_u_'.$indice]; }
			$idconto = 0; if (!empty($_POST['idconto_'.$indice])) { $idconto = $_POST['idconto_'.$indice]; }
			$valore_e = 0; if (!empty($_POST['valore_e_'.$indice])) { $valore_e = $_POST['valore_e_'.$indice]; }
			$qta = 0; if (!empty($_POST['qta_'.$indice])) { $qta = $_POST['qta_'.$indice]; }
			$datascad = amg_new($_POST['datascad_'.$indice]);
			$note = addslashes($_POST['note_'.$indice]);
						  
			$isql = 'UPDATE ca3_interventi_'.$anno.' SET DECISIONE = "'.$decisione.'", DATADEC = "'.$datadec.'", DATASCAD = "'.$datascad.'", QTA = '.$qta.', VALORE_U = '.$valore_u.', VALORE_E = '.$valore_e.', IDCONTO = '.$idconto.', NOTE = "'.$note.'", IDASC = '.$idasc.', IDOP = '.$_SESSION['idop'].', DATAAGG = "'.$dataagg.'" WHERE IDRIC = '.$idric; 
			mysqli_query($conn, $isql); 

			if ($valore_e > 0 AND ($decisione == 'A' OR $decisione == 'P'))
			   {
				$isql = 'INSERT INTO ca3_contogen (IDCENTRO, DATA, EURO, DA, NOTE, CAPBIL, IDNUCLEO, IDOP, DATAAGG) VALUES('.$idcentro.', "'.$datadec.'", '.$valore_e.', "I", "'.trova_intervento26($sigla).'", "E04", "'.$idnucleo.'", '.$_SESSION['idop'].', "'.$dataagg.'")'; 
				mysqli_query($conn, $isql); 
			   }
			
			agglog($azione,'intervento','idnucleo='.$idnucleo);
			aggult_new($idnucleo,$idcentro,'interv',$anno);
		  
		 }
	 }
	 
	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$idcentro);
   }	

if ($azione == 'cancella')   
   {
	$idric = filter_input (INPUT_GET, 'idric', FILTER_SANITIZE_NUMBER_INT);
    
	$sql = 'SELECT VALORE_E, DATADEC FROM ca3_interventi_'.date('Y').' WHERE IDRIC = '.$idric;
	$dati = mysqli_query($conn, $sql);
	$row = mysqli_fetch_row($dati);
	if ($row[0] > 0) 
	   {
			$isql = 'DELETE FROM ca3_contogen WHERE IDCENTRO = '.$idcentro.' AND IDNUCLEO = '.$idnucleo.' AND DATA like "'.$row[1].'"';
			mysqli_query($conn,$isql);
	   }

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
		  $pdf->Cell(50,5,'Colloquio di '.trova_nickoperatore($row['IDASC']),1,1);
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
		  $pdf->Cell(60,5,'Colloquio di '.trova_nickoperatore($row['IDASC']),1,1);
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
	  $sql = 'SELECT a1.SIGLA, a1.DATADEC, a1.DECISIONE, a1.VALORE_U, a1.VALORE_E, a1.NOTE FROM ca3_interventi_'.$anno.' as a1 INNER JOIN ca3_elric26 as a2 USING(SIGLA) WHERE a1.VALORE_U > 0 AND a1.IDNUCLEO = '.$idnucleo.' AND a1.IDCENTRO = '.$idcentro.' AND (a1.DECISIONE like "A" OR a1.DECISIONE like "P") ORDER BY a2.SIGLA_P, a1.SIGLA, a1.DATADEC DESC'; 
	  $dati=mysqli_query($conn,$sql);
	  while ($row=mysqli_fetch_row($dati))
	   { 
		$acol2n[$row[0]][$row[1]] = $row[2]; $acol3n[$row[0]][$row[1]] = $row[3]; 
		$acol4n[$row[0]][$row[1]] = $row[4]; $acol5n[$row[0]][$row[1]] = $row[5]; 
		$atotanno_u[$anno] = $atotanno_u[$anno] + $row[3];
		$atotanno_e[$anno] = $atotanno_e[$anno] + $row[4];
	   }
	 } 
	for ($anno=2025;$anno>=$primo_anno;$anno--) // 2024 diventa 2011
	 {
	  //if (!isset($atotanno[$anno])) { $atotanno[$anno] = 0; }
	  $sql = 'SELECT a1.IDINTERVENTO, a1.DATADEC, a1.DECISIONE, a1.VALORE, a1.NOTE FROM ca3_interventi_'.$anno.' as a1 INNER JOIN ca3_elric as a2 USING(IDINTERVENTO) WHERE a2.EURO like "S" AND a1.IDNUCLEO = '.$idnucleo.' AND a1.IDCENTRO = '.$idcentro.' AND (a1.DECISIONE like "A" OR a1.DECISIONE like "P") ORDER BY a2.CATRIC, a1.IDINTERVENTO, a1.DATADEC DESC'; 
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
    $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
	$output .= '<tr style=" background-color: #ddd;">';
	$output .= '<td style="font-weight: bold; width: 15%;">DATA<br>DECORRENZA</td>';
	$output .= '<td style="font-weight: bold; width: 10%; vertical-align: top;">DECISIONE</td>';
	$output .= '<td style="font-weight: bold; width: 14%; text-align: right;">CONTRIBUTO<br>CdA &euro;</td>';
	$output .= '<td style="font-weight: bold; width: 16%; text-align: right;">CONTRIBUTO<br>PERSONA &euro;</td>';
	$output .= '<td style="font-weight: bold; width: 45%; vertical-align: top;">ANNOTAZIONI</td>';
	$output .= '</tr>'; 
	$totale_u = 0; $totale_e = 0; $totparz_u = 0; $totparz_e = 0; 
	// post 2026
	foreach ($acol2n as $sigla => $datadec)
	 {
	  $output .= '<tr style="border-top: solid; background-color: #ddd;">';
	  $output .= '<td colspan="5" style="font-weight: bold;">'.trova_intervento26($sigla).'</td>';
	  $output .= '</tr>';
	  $totparz = 0;
	  foreach ($acol2n[$sigla] as $datadec => $decisione)
	   {
	    $output .= '<tr style="border-top: solid 1px; border-bottom: solid 1px;">';
		$output .= '<td style="">'.ctod($datadec).'</td>';
		$output .= '<td style="">'.$adecisione[$decisione].'</td>';
	    $output .= '<td style="text-align: right;">'.number_format($acol3n[$sigla][$datadec],2,'.','').'</td>';
	    $output .= '<td style="text-align: right;">'.number_format($acol4n[$sigla][$datadec],2,'.','').'</td>';
		$output .= '<td style="">'.$acol5n[$sigla][$datadec].'</td>';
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
      $output .= '<td style=""></td>';
	  $output .= '</tr>';
	 }
	// pre 2026
	foreach ($acol2 as $idintervento => $datadec)
	 {
	  $output .= '<tr style="border-top: solid; background-color: #ddd;">';
	  $output .= '<td colspan="5" style="font-weight: bold;">'.trova_intervento($idintervento).'</td>';
	  $output .= '</tr>';
	  $totparz_u = 0;
	  foreach ($acol2[$idintervento] as $datadec => $decisione)
	   {
	    $output .= '<tr style="border-top: solid 1px; border-bottom: solid 1px;">';
		$output .= '<td style="">'.ctod($datadec).'</td>';
		$output .= '<td style="">'.$adecisione[$decisione].'</td>';
	    $output .= '<td style="text-align: right; '.$color.'">'.number_format($acol3[$idintervento][$datadec],2,'.','').'</td>';
	    $output .= '<td style=""></td>';
		$output .= '<td style="">'.$acol4[$idintervento][$datadec].'</td>';
		$totparz_u = $totparz_u + $acol3[$idintervento][$datadec];
		$totale_u = $totale_u + $acol3[$idintervento][$datadec];
	    $output .= '</tr>';
	   }
	  $output .= '<tr style=" background-color: #ddd;">';
	  $output .= '<td colspan="2" style="font-weight: bold; text-align: right;">Totale tipologia : </td>';
      $output .= '<td style="font-weight: bold; text-align: right;">'.number_format($totparz_u,2,'.','').'</td>';
	  $output .= '<td></td>';
	  $output .= '<td></td>';
	  $output .= '</tr>';
	 }
    $output .= '<tr style="background-color: #dddddd; border-top: solid;">';
	$output .= '<td colspan="2" style="font-weight: bold; text-align: right;">TOTALI : </td>';
    $output .= '<td style="font-weight: bold; text-align: right;">'.number_format($totale_u,2,'.','').'</td>';
    $output .= '<td style="font-weight: bold; text-align: right;">'.number_format($totale_e,2,'.','').'</td>';
    $output .= '<td style=""></td>';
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
    <link rel="icon" type="image/png" href="images/favicon.png">
 

<!--  <link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" /> -->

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