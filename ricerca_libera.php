<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Ricerca famiglia o persona singola con modalit&agrave; diverse';

$azione = '';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
$codmat = '';
if (!empty($_POST['codmat'])) { $codmat = $_POST['codmat']; }
$codfisc = '';
if (!empty($_POST['codfisc'])) { $codfisc = $_POST['codfisc']; }
$txtric = '';
if (!empty($_POST['txtric'])) { $txtric = $_POST['txtric']; }
$numpra1 = '';
if (!empty($_POST['numpra1'])) { $numpra1 = $_POST['numpra1']; }
$numpra2 = '';
if (!empty($_POST['numpra2'])) { $numpra2 = $_POST['numpra2']; }

$output = '';

$output .= '<div class="card shadow mb-4">';
$output .= '<div class="card-header py-3">';
	$output .= '<div class="card-body">';
	$output .= '<form name="info" action="?azione=codice" method="post">';
	$output .= '<table style="width: 75%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
	$output .= '<tr style="">';
	$output .= '<td style="width: 60%; background-color: #ddd;">Codice nucleo MATRIOSCA o Badge interno*** <span style="font-style: italic;">( es. 013456 o 13456 )</span></td>';
	$output .= '<td style="width: 20%;"><input type="number" name="codmat" value="'.$codmat.'" style="width: 80%;" required></td>'; 
	$output .= '<td style="width: 20%;"><input type="submit" value="Procedi con la ricerca" /></td>'; 
	$output .= '</table>'; 
	$output .= '<div style="margin-top: 5px; font-style: italic; color: red; font-size: .9em;">*** Possibile anche effettuare la lettura del codice a barre presente sul badge stampabile dalla scheda anagrafica</div>';
	$output .= '</form>';
	$output .= '</div>';
	
	$output .= '<div class="card-body">';
	$output .= '<form name="info" action="?azione=fiscale" method="post">';
	$output .= '<table style="width: 65%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
	$output .= '<tr style="">';
	$output .= '<td style="width: 50%; background-color: #ddd;">Codice Fiscale o Tessera Sanitaria***</td>';
	$output .= '<td style="width: 30%;"><input type="text" name="codfisc" value="'.$codfisc.'" style="width: 80%;" required></td>'; 
	$output .= '<td style="width: 20%;"><input type="submit" value="Procedi con la ricerca" /></td>'; 
	$output .= '</table>'; 
	$output .= '<div style="margin-top: 5px; font-style: italic; color: red; font-size: .9em;">*** Possibile anche effettuare la lettura del codice a barre presente sulla tessera sanitaria</div>';
	$output .= '</form>';
	$output .= '</div>';

if ($_SESSION['idcentroop'] > 0) 
   {
	$output .= '<div class="card-body">';
	$output .= '<form name="info" action="?azione=nome" method="post">';
	$output .= '<table style="width: 90%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
	$output .= '<tr style="">';
	$output .= '<td style="width: 35%; background-color: #ddd;">Nominativo (o parte) di persona aiutata dal tuo Centro</td>';
	$output .= '<td style="width: 30%;"><input type="text" name="txtric" value="'.$txtric.'" style="width: 80%;" required></td>'; 
	$output .= '<td style="width: 15%; text-align: center;">';
	$str = ''; if (isset($_POST['iniziale'])) { $str = 'checked'; }
	$output .= '<input type="checkbox" name="iniziale" '.$str.'> Solo iniziale';
	$output .= '</td>'; 
	$output .= '<td style="width: 20%; text-align: right;"><input type="submit" value="Procedi con la ricerca" /></td>'; 
	$output .= '</tr>'; 
	$output .= '</table>'; 
	$output .= '</form>';
	$output .= '</div>';
	
	$output .= '<div class="card-body">';
	$output .= '<form name="info" action="?azione=pratica" method="post">';
	$output .= '<table style="width: 75%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
		$output .= '<tr>'; 
		$output .= '<td style="width: 25%; background-color: #ddd;">Numero pratica del tuo Centro</td>';
		$output .= '<td style="width: 60%;">'; 
		$output .= 'da <input type="number" name="numpra1" value="'.$numpra1.'" style="width: 20%;" required>';
		$output .= ' a <input type="number" name="numpra2" value="'.$numpra2.'" style="width: 20%;" required>';
		$output .= ' <i>( indicare entrambi i numeri )</i>';
		$output .= '</td>'; 
		$output .= '<td style="width: 15%; text-align: right;"><input type="submit" value="Procedi con la ricerca" /></td>'; 
		$output .= '</tr>'; 
	$output .= '</table>'; 
	$output .= '</form>';
	$output .= '</div>';
   }

if ($_SESSION['livop'] == 1) 
   {
	$output .= '<div class="card-body">';
	$output .= '<form name="info" action="?azione=nome_admin" method="post">';
	$output .= '<table style="width: 90%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
	$output .= '<tr style="">';
	$output .= '<td style="width: 35%; background-color: #ddd;">Nominativo (o parte)</td>';
	$output .= '<td style="width: 30%;"><input type="text" name="txtric" value="'.$txtric.'" style="width: 80%;" required></td>'; 
	$output .= '<td style="width: 15%; text-align: center;">';
	$str = ''; if (isset($_POST['iniziale'])) { $str = 'checked'; }
	$output .= '<input type="checkbox" name="iniziale" '.$str.'> Solo iniziale';
	$output .= '</td>'; 
	$output .= '<td style="width: 20%; text-align: right;"><input type="submit" value="Procedi con la ricerca" /></td>'; 
	$output .= '</tr>'; 
	$output .= '</table>'; 
	$output .= '</form>';
	$output .= '</div>';
   }
   
$output .= '</div>';
$output .= '</div>';
   
if ($azione == 'codice')
   {
    $sql = 'SELECT IDNUCLEO FROM ca3_nucleo WHERE IDNUCLEO = '.$codmat;
    $dati = mysqli_query($conn,$sql);    
	if (mysqli_num_rows($dati) == 0)
	   {
		$output .= '<div style="color: red; font-weight: bold;">';
		$output .= 'Il codice richiesto non &egrave; presente nel database';
		$output .= '</div>';
	   }
	else
	   {
		$row = mysqli_fetch_row($dati);
		$idnucleo = $row[0];
		$sql2 = 'SELECT IDNUCLEO FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_SESSION['idcentroop']; 
		$dati2 = mysqli_query($conn,$sql2);    
		if (mysqli_num_rows($dati2) > 0) { header('Location:sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop']); exit; }
		else { header('Location:sch_condivisa.php?idnucleo='.$idnucleo); exit; }
	   }
   }

if ($azione == 'fiscale')
   {
    $sql = 'SELECT t2.IDNUCLEO FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t1.CODFISC like "'.$codfisc.'"';
    $dati = mysqli_query($conn,$sql);    
	if (mysqli_num_rows($dati) == 0)
	   {
		$output .= '<div style="color: red; font-weight: bold;">';
		$output .= 'Il codice fiscale richiesto non &egrave; presente nel database';
		$output .= '</div>';
	   }
	else
	   {
		$row = mysqli_fetch_row($dati);
		$idnucleo = $row[0];
		$sql2 = 'SELECT IDNUCLEO FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_SESSION['idcentroop']; 
		$dati2 = mysqli_query($conn,$sql2);    
		if (mysqli_num_rows($dati2) > 0) { header('Location:sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$_SESSION['idcentroop']); exit; }
		else { header('Location:sch_condivisa.php?idnucleo='.$idnucleo); exit; }
	   }
   }
   
if ($azione == 'nome') 
   {
    $perc = '%'; 
	if (isset($_POST['iniziale'])) { $perc = ''; }
	$sql = 'SELECT t1.IDANAG, t2.IDNUCLEO FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) INNER JOIN ca2_anag_dett as t3 USING(IDNUCLEO) WHERE t1.NOMINATIVO like "'.$perc.$txtric.'%" AND t3.IDCENTRO = '.$_SESSION['idcentroop'].' AND (t3.IN_CARICO_FINE like "" OR t3.IN_CARICO_FINE IS NULL)'; 
    $dati = mysqli_query($conn,$sql);    
	if (mysqli_num_rows($dati) == 0)
	   {
		$output .= '<div style="color: red; font-weight: bold;">';
		$output .= 'La richiesta non ha dato riscontri nel database';
		$output .= '</div>';
	   }
	else
	   {
		$aidnucleo = array();
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[$row[1]] = trova_titolare($row[1]); }
		
		$output .= '<div class="card shadow mb-4">';
		$output .= '<div class="card-header py-3">';
		$output .= '<div class="card-body">';
		$output .= '<div style="margin: 0 12px 0 12px; font-size: .9em;"><b>Persone/famiglie trovate : </b>'.count($aidnucleo).'</div>';
		
		$output .= '<table style="width: 98%; margin: 20px 0 0 12px; font-size: .8em; border-top: solid; border-bottom: solid;" cellpadding="6">';
		$output.='<tr bgcolor="#dddddd">';
		$output.='<th width="25%"><b>NOMINATIVO</b></th>';
		$output.='<th width="3%" style="text-align: center;"><b>GEN</b></th>';
		$output.='<th width="14%"><b>COD. FISCALE</b></th>';
		$output.='<th width="12%"><b>DATA NASCITA</b></th>';
		$output.='<th width="12%"><b>RUOLO</b></th>';
		$output.='<th width="30%"><b>SUPPORTI CdA</b></th>';
		$output.='<th width="5%"></th>';
		$output.='</tr>';
		
		foreach ($aidnucleo as $idnucleo => $nom_tit)
		 {
		  $output .= '<input type="hidden" name="sel_'.strzero($idnucleo,6).'" value="X">';
		  $sql_tit = 'SELECT t1.CODFISC, t1.DTNASC, t1.SESSO, t1.IDANAG FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.TIPOFAM like "T" AND t2.IDNUCLEO = '.$idnucleo;
		  $dati_tit = mysqli_query($conn,$sql_tit);
		  $row_tit = mysqli_fetch_row($dati_tit); $idanag = $row_tit[3];
  	      $output .= '<tr style="border-top: solid;">';
		  $output .= '<td style="font-weight: bold; vertical-align: top;">'.$nom_tit.' ['.strzero($idanag,6).']</td>';
		  $output .= '<td style="font-weight: bold; vertical-align: top; text-align: center;">'.$row_tit[2].'</td>';
		  $output .= '<td style="font-weight: bold; vertical-align: top;">'.$row_tit[0].'</td>';
		  $output .= '<td style="font-weight: bold; vertical-align: top;">'.ctod($row_tit[1]).'</td>';
		  $output .= '<td style="font-weight: bold; vertical-align: top;">TITOLARE</td>';
		  // ULTIMA COLONNA
		  $sql_fam = 'SELECT t2.NOMINATIVO, t2.CODFISC, t2.DTNASC, t1.TIPOFAM, t1.DATAFINE, t2.SESSO, t2.IDANAG FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE IDNUCLEO = '.$idnucleo.' AND TIPOFAM not like "T" ORDER BY t1.TIPOFAM';
		  $dati_fam = mysqli_query($conn,$sql_fam); $nf = mysqli_num_rows($dati_fam); $nf++;
		  
		  $output .= '<td valign="top" rowspan="'.$nf.'">';
		  $sql2 = 'SELECT a1.IDCENTRO, a2.IDDIOCESI, a1.IN_CARICO, a1.IN_CARICO_FINE, a1.NUMPRA, a1.ULTAGG FROM ca2_anag_dett as a1 INNER JOIN ca2_centri as a2 USING(IDCENTRO) WHERE IDNUCLEO = '.$idnucleo.' ORDER BY a2.IDDIOCESI, a1.IDCENTRO';
		  $dati2 = mysqli_query($conn,$sql2);
		  while ($row2 = mysqli_fetch_row($dati2))
		   {
			$idcentro = $row2[0]; $iddiocesi = $row2[1];
			$output .= '<div style="background-color: #eee; padding: 5px; font-size: .9em; margin-bottom: 5px;">';
			$output .= '<b>Diocesi di '.trova_diocesi($iddiocesi).'</b><br>'.trova_centro($idcentro);
			$output .= '<br>Supportato dal '.ctod($row2[2]);
			if ($row2[3]) { $output .= ' al '.ctod($row2[3]); }
			if ($row2[5]) { $output .= '<br>Ultimo aggiornamento : '.ctod($row2[5]); }
			if ($row2[4]) { $output .= '<div style="color: red; font-style: italic;">Pratica '.$row2[4].' - Codice nucleo '.$idnucleo.'</div>'; }
			$output .= '</div>';
		   }
		  $output .= '</td>';
		  $output .= '<td valign="top" rowspan="'.$nf.'">';
  		  $output .= '<a href="sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'" title="Visualizza la scheda del nucleo" target="_blank"><img src="images/arrow_dx.png" height="20" border="0"></a>';
		  $output .= '</td>';
		  $output .= '</tr>';
		  
		  if ($nf > 0)
		     {
			  while ($row_fam = mysqli_fetch_row($dati_fam))
			   {
				  $output .= '<tr style="border-top: solid thin;">';
				  $output .= '<td style="vertical-align: top;">'.$row_fam[0].' ['.$row_fam[6].']';
				  if ($row_fam[4])	 
					 { $output .= '<div style="color: red; font-style: italic;">Lascia il nucleo '.ctod($row_fam[4]).'</div>'; }
				  $output .= '</td>';
				  $output .= '<td style="vertical-align: top; text-align: center;">'.$row_fam[5].'</td>';
				  $output .= '<td style="vertical-align: top;">'.$row_fam[1].'</td>';
				  $output .= '<td style="vertical-align: top;">'.ctod($row_fam[2]).'</td>';
				  $output .= '<td style="vertical-align: top;">'.$atipofam[$row_fam[3]].'</td>';
				  $output .= '</tr>';
			   }
             }			   
		 }
		 
		$output.='</table>';
		$output .= '</div>';
		$output .= '</div>';
		$output .= '</div>';
		
	   }
	   
   }

if ($azione == 'nome_admin') 
   {
    $perc = '%'; 
	if (isset($_POST['iniziale'])) { $perc = ''; }
	$sql = 'SELECT t1.IDANAG, t2.IDNUCLEO FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) INNER JOIN ca2_anag_dett as t3 USING(IDNUCLEO) WHERE t1.NOMINATIVO like "'.$perc.$txtric.'%"'; 
    $dati = mysqli_query($conn,$sql);    
	if (mysqli_num_rows($dati) == 0)
	   {
		$output .= '<div style="color: red; font-weight: bold;">';
		$output .= 'La richiesta non ha dato riscontri nel database';
		$output .= '</div>';
	   }
	else
	   {
		$aidnucleo = array();
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[$row[1]] = trova_titolare($row[1]); }
		
		$output .= '<div class="card shadow mb-4">';
		$output .= '<div class="card-header py-3">';
		$output .= '<div class="card-body">';
		$output .= '<div style="margin: 0 12px 0 12px; font-size: .9em;"><b>Persone/famiglie trovate : </b>'.count($aidnucleo).'</div>';
		
		$output .= '<table style="width: 98%; margin: 20px 0 0 12px; font-size: .8em; border-top: solid; border-bottom: solid;" cellpadding="6">';
		$output.='<tr bgcolor="#dddddd">';
		$output.='<th width="25%"><b>NOMINATIVO</b></th>';
		$output.='<th width="3%" style="text-align: center;"><b>GEN</b></th>';
		$output.='<th width="14%"><b>COD. FISCALE</b></th>';
		$output.='<th width="12%"><b>DATA NASCITA</b></th>';
		$output.='<th width="12%"><b>RUOLO</b></th>';
		$output.='<th width="30%"><b>SUPPORTI CdA</b></th>';
		$output.='<th width="5%"></th>';
		$output.='</tr>';
		
		foreach ($aidnucleo as $idnucleo => $nom_tit)
		 {
		  $output .= '<input type="hidden" name="sel_'.strzero($idnucleo,6).'" value="X">';
		  $sql_tit = 'SELECT t1.CODFISC, t1.DTNASC, t1.SESSO, t1.IDANAG FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.TIPOFAM like "T" AND t2.IDNUCLEO = '.$idnucleo;
		  $dati_tit = mysqli_query($conn,$sql_tit);
		  $row_tit = mysqli_fetch_row($dati_tit); $idanag = $row_tit[3];
  	      $output .= '<tr style="border-top: solid;">';
		  $output .= '<td style="font-weight: bold; vertical-align: top;">'.$nom_tit.' ['.strzero($idanag,6).']</td>';
		  $output .= '<td style="font-weight: bold; vertical-align: top; text-align: center;">'.$row_tit[2].'</td>';
		  $output .= '<td style="font-weight: bold; vertical-align: top;">'.$row_tit[0].'</td>';
		  $output .= '<td style="font-weight: bold; vertical-align: top;">'.ctod($row_tit[1]).'</td>';
		  $output .= '<td style="font-weight: bold; vertical-align: top;">TITOLARE</td>';
		  // ULTIMA COLONNA
		  $sql_fam = 'SELECT t2.NOMINATIVO, t2.CODFISC, t2.DTNASC, t1.TIPOFAM, t1.DATAFINE, t2.SESSO, t2.IDANAG FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE IDNUCLEO = '.$idnucleo.' AND TIPOFAM not like "T" ORDER BY t1.TIPOFAM';
		  $dati_fam = mysqli_query($conn,$sql_fam); $nf = mysqli_num_rows($dati_fam); $nf++;
		  
		  $output .= '<td valign="top" rowspan="'.$nf.'">';
		  $sql2 = 'SELECT a1.IDCENTRO, a2.IDDIOCESI, a1.IN_CARICO, a1.IN_CARICO_FINE, a1.NUMPRA, a1.ULTAGG FROM ca2_anag_dett as a1 INNER JOIN ca2_centri as a2 USING(IDCENTRO) WHERE IDNUCLEO = '.$idnucleo.' ORDER BY a2.IDDIOCESI, a1.IDCENTRO';
		  $dati2 = mysqli_query($conn,$sql2);
		  while ($row2 = mysqli_fetch_row($dati2))
		   {
			$idcentro = $row2[0]; $iddiocesi = $row2[1];
			$output .= '<div style="background-color: #eee; padding: 5px; font-size: .9em; margin-bottom: 5px;">';
			$output .= '<b>Diocesi di '.trova_diocesi($iddiocesi).'</b><br>'.trova_centro($idcentro);
			$output .= '<br>Supportato dal '.ctod($row2[2]);
			if ($row2[3]) { $output .= ' al '.ctod($row2[3]); }
			if ($row2[5]) { $output .= '<br>Ultimo aggiornamento : '.ctod($row2[5]); }
			if ($row2[4]) { $output .= '<div style="color: red; font-style: italic;">Pratica '.$row2[4].' - Codice nucleo '.$idnucleo.'</div>'; }
			$output .= '</div>';
		   }
		  $output .= '</td>';
		  $output .= '<td valign="top" rowspan="'.$nf.'"></td>';
		  $output .= '</tr>';
		  
		  if ($nf > 0)
		     {
			  while ($row_fam = mysqli_fetch_row($dati_fam))
			   {
				  $output .= '<tr style="border-top: solid thin;">';
				  $output .= '<td style="vertical-align: top;">'.$row_fam[0].' ['.$row_fam[6].']';
				  if ($row_fam[4])	 
					 { $output .= '<div style="color: red; font-style: italic;">Lascia il nucleo '.ctod($row_fam[4]).'</div>'; }
				  $output .= '</td>';
				  $output .= '<td style="vertical-align: top; text-align: center;">'.$row_fam[5].'</td>';
				  $output .= '<td style="vertical-align: top;">'.$row_fam[1].'</td>';
				  $output .= '<td style="vertical-align: top;">'.ctod($row_fam[2]).'</td>';
				  $output .= '<td style="vertical-align: top;">'.$atipofam[$row_fam[3]].'</td>';
				  $output .= '</tr>';
			   }
             }			   
		 }
		 
		$output.='</table>';
		$output .= '</div>';
		$output .= '</div>';
		$output .= '</div>';
		
	   }
	   
   }

if ($azione == 'pratica') 
   {
	$sql = 'SELECT t3.IDNUCLEO FROM ca2_anag_dett as t3 WHERE t3.NUMPRA >= '.$_POST['numpra1'].' AND t3.NUMPRA <= '.$_POST['numpra2'].' AND t3.IDCENTRO = '.$_SESSION['idcentroop'].' AND (t3.IN_CARICO_FINE like "" OR t3.IN_CARICO_FINE IS NULL)'; 
    $dati = mysqli_query($conn,$sql);    
	if (mysqli_num_rows($dati) == 0)
	   {
		$output .= '<div style="color: red; font-weight: bold;">';
		$output .= 'La richiesta non ha dato riscontri nel database';
		$output .= '</div>';
	   }
	else
	   {
		$aidnucleo = array();
		while ($row = mysqli_fetch_row($dati)) { $aidnucleo[$row[0]] = trova_titolare($row[0]); }
		
		$output .= '<div class="card shadow mb-4">';
		$output .= '<div class="card-header py-3">';
		$output .= '<div class="card-body">';
		$output .= '<div style="margin: 0 12px 0 12px; font-size: .9em;"><b>Persone/famiglie trovate : </b>'.count($aidnucleo).'</div>';
		
		$output .= '<table style="width: 98%; margin: 20px 0 0 12px; font-size: .8em; border-top: solid; border-bottom: solid;" cellpadding="6">';
		$output.='<tr bgcolor="#dddddd">';
		$output.='<th width="25%"><b>NOMINATIVO</b></th>';
		$output.='<th width="3%" style="text-align: center;"><b>GEN</b></th>';
		$output.='<th width="14%"><b>COD. FISCALE</b></th>';
		$output.='<th width="12%"><b>DATA NASCITA</b></th>';
		$output.='<th width="12%"><b>RUOLO</b></th>';
		$output.='<th width="30%"><b>SUPPORTI CdA</b></th>';
		$output.='<th width="5%"></th>';
		$output.='</tr>';
		
		foreach ($aidnucleo as $idnucleo => $nom_tit)
		 {
		  $output .= '<input type="hidden" name="sel_'.strzero($idnucleo,6).'" value="X">';
		  $sql_tit = 'SELECT t1.CODFISC, t1.DTNASC, t1.SESSO, t1.IDANAG FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.TIPOFAM like "T" AND t2.IDNUCLEO = '.$idnucleo;
		  $dati_tit = mysqli_query($conn,$sql_tit);
		  $row_tit = mysqli_fetch_row($dati_tit); $idanag = $row_tit[3];
  	      $output .= '<tr style="border-top: solid;">';
		  $output .= '<td style="font-weight: bold; vertical-align: top;">'.$nom_tit.' ['.strzero($idanag,6).']</td>';
		  $output .= '<td style="font-weight: bold; vertical-align: top; text-align: center;">'.$row_tit[2].'</td>';
		  $output .= '<td style="font-weight: bold; vertical-align: top;">'.$row_tit[0].'</td>';
		  $output .= '<td style="font-weight: bold; vertical-align: top;">'.ctod($row_tit[1]).'</td>';
		  $output .= '<td style="font-weight: bold; vertical-align: top;">TITOLARE</td>';
		  // ULTIMA COLONNA
		  $sql_fam = 'SELECT t2.NOMINATIVO, t2.CODFISC, t2.DTNASC, t1.TIPOFAM, t1.DATAFINE, t2.SESSO, t2.IDANAG FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE IDNUCLEO = '.$idnucleo.' AND TIPOFAM not like "T" ORDER BY t1.TIPOFAM';
		  $dati_fam = mysqli_query($conn,$sql_fam); $nf = mysqli_num_rows($dati_fam); $nf++;
		  
		  $output .= '<td valign="top" rowspan="'.$nf.'">';
		  $sql2 = 'SELECT a1.IDCENTRO, a2.IDDIOCESI, a1.IN_CARICO, a1.IN_CARICO_FINE, a1.NUMPRA, a1.ULTAGG FROM ca2_anag_dett as a1 INNER JOIN ca2_centri as a2 USING(IDCENTRO) WHERE IDNUCLEO = '.$idnucleo.' ORDER BY a2.IDDIOCESI, a1.IDCENTRO';
		  $dati2 = mysqli_query($conn,$sql2);
		  while ($row2 = mysqli_fetch_row($dati2))
		   {
			$idcentro = $row2[0]; $iddiocesi = $row2[1];
			$output .= '<div style="background-color: #eee; padding: 5px; font-size: .9em; margin-bottom: 5px;">';
			$output .= '<b>Diocesi di '.trova_diocesi($iddiocesi).'</b><br>'.trova_centro($idcentro);
			$output .= '<br>Supportato dal '.ctod($row2[2]);
			if ($row2[3]) { $output .= ' al '.ctod($row2[3]); }
			if ($row2[5]) { $output .= '<br>Ultimo aggiornamento : '.ctod($row2[5]); }
			if ($row2[4]) { $output .= '<div style="color: red; font-style: italic;">Pratica '.$row2[4].' - Codice nucleo '.$idnucleo.'</div>'; }
			$output .= '</div>';
		   }
		  $output .= '</td>';
		  $output .= '<td valign="top" rowspan="'.$nf.'">';
  		  $output .= '<a href="sch_nucleo.php?idnucleo='.$idnucleo.'&idcentro='.$_POST['idcentro'].'" title="Visualizza la scheda del nucleo" target="_blank"><img src="images/arrow_dx.png" height="20" border="0"></a>';
		  $output .= '</td>';
		  $output .= '</tr>';
		  
		  if ($nf > 0)
		     {
			  while ($row_fam = mysqli_fetch_row($dati_fam))
			   {
				  $output .= '<tr style="border-top: solid thin;">';
				  $output .= '<td style="vertical-align: top;">'.$row_fam[0].' ['.$row_fam[6].']';
				  if ($row_fam[4])	 
					 { $output .= '<div style="color: red; font-style: italic;">Lascia il nucleo '.ctod($row_fam[4]).'</div>'; }
				  $output .= '</td>';
				  $output .= '<td style="vertical-align: top; text-align: center;">'.$row_fam[5].'</td>';
				  $output .= '<td style="vertical-align: top;">'.$row_fam[1].'</td>';
				  $output .= '<td style="vertical-align: top;">'.ctod($row_fam[2]).'</td>';
				  $output .= '<td style="vertical-align: top;">'.$atipofam[$row_fam[3]].'</td>';
				  $output .= '</tr>';
			   }
             }			   
		 }
		 
		$output.='</table>';
		$output .= '</div>';
		$output .= '</div>';
		$output .= '</div>';
		
	   }
	   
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

<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.18/jquery-ui.min.js"></script>

    <!-- Bootstrap core JavaScript-->
	<script src="vendor/jquery/jquery.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
	

<script type="text/javascript">
var jq = jQuery.noConflict();
jq(document).ready(function(){
	$('#utente').autocomplete({
		source:'data/nomi_cerca.php',
		minLength:4,
		select:function(event,ui){
			$('#idanag').val(ui.item.id);
			},
		});
	})
</script>

<style>
.ui-widget { background-color: #dddddd; width: 200px; cursor: pointer; }
.ui-menu-item { height: 20px; font-size: 13px; }
.ui-menu-item a:hover { background-color: #F5812A; font-style: italic; }
</style>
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


</body>

</html>