<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/functions.inc.php"); 

$acsv_ba = array("CodiceFascicolo", "ReferenteEsentato", "DataPresaInCarico", "DataRiferimentoModifica", "NomeReferenteNucleoFamiliare", "CognomeReferenteNucleoFamiliare", "CodiceFiscaleReferenteNucleo",	"PaeseDiNascitaReferenteNucleoFamiliare",	"ComuneDiNascitaReferenteNucleoFamiliare",	"DataDiNascitaReferenteNucleoFamiliare",	"SessoReferenteNucleoFamiliare",	"CentenarioReferenteNucleoFamiliare",	"TipologiaDiSupporto",	"TotaleDonne", "TotaleUomini", "TotaleMinore18", "Totale18-29", "Totale30-64", "TotaleMaggiore64", "TotaleStranieriMinoranze", "TotaleDisabili", "TotaleCittadiniPaesiTerzi", "TotaleSenzaTetto", "CondizioniPresaincaricoFascicoloSociale", "StatoFascicolo", "Motivazione", "Import");

$idcentro = $_SESSION['idcentroop'];

$aidnucleo = array(); $tipologia_supporto = '';
$out = '<html><body>'; 
$out .= '<table>';
$out .= '<tr>';
foreach ($acsv_ba as $val)
 { $out .= '<td style="font-weight: bold; border: solid thin;">'.$val.'</td>'; }
$out .= '</tr>';

$sql = 'SELECT a1.IDNUCLEO FROM ca2_anag_dett as a1 INNER JOIN ca3_nucleo as a2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a3 USING(IDANAG) WHERE a1.IDCENTRO = '.$idcentro.' AND a2.TIPOFAM like "T" AND a1.IN_CARICO <= "'.date('Ymd').'" AND (a1.IN_CARICO_FINE like "" OR a1.IN_CARICO_FINE IS NULL OR a1.IN_CARICO_FINE >= "'.date('Ymd').'") ORDER BY a3.NOMINATIVO'; 
$dati = mysqli_query($conn,$sql);
while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; }
	   
//print_r($aidanag_cf); exit;
	foreach ($aidnucleo as $idnucleo)
	 {
	  $sql2 = 'SELECT IN_CARICO, NUMFEAD FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
	  $dati2 = mysqli_query($conn,$sql2);
	  $row2 = mysqli_fetch_row($dati2);
	  $in_carico = ctod($row2[0]);
	  if ($row2[1]) { $codice_fascicolo = $row2[1]; } else { $codice_fascicolo = $idnucleo; }

	  $totf = 0; $totm = 0; $totu18 = 0; $tot1829 = 0; $tot3064 = 0; $toto64 = 0; $totmig = 0; $totpt = 0; $totdis = 0; $totsd = 0;
	  $sql = 'SELECT t1.NOMINATIVO, t1.CODFISC, t1.CCAT, t1.DTNASC, t1.SESSO, t2.IDANAG FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.IDNUCLEO = '.$idnucleo.' AND t2.TIPOFAM like "T"';
	  $dati = mysqli_query($conn,$sql);
	  $row = mysqli_fetch_row($dati);
	  $nominativo = $row[0]; $codfisc = $row[1]; $data_nascita = $row[3]; $idanag_cf = $row[5];
	  $paese_nascita = ''; $comune_nascita = '';
	  if (substr($row[2],0,1) != 'Z') 
	     { $paese_nascita = 'ITALIA'; $comune_nascita = trova_ccat($row[2]); }
	  if (substr($row[2],0,1) == 'Z') 
	     { $paese_nascita = trova_stato($row[2]); }
	  $sesso = '';
	  if ($row[4] == 'M') { $sesso = 'Maschile'; $totm++; }
	  if ($row[4] == 'F') { $sesso = 'Femminile'; $totf++; }
	  if ($data_nascita)
	     {
	      $anno_nascita = substr($data_nascita,0,4); $anno_att = date('Y'); $eta = $anno_att - $anno_nascita;
		  if ($eta < 18) { $totu18++; }
		  if ($eta >= 18 AND $eta <= 29) { $tot1829++; }
		  if ($eta >= 30 AND $eta <= 64) { $tot3064++; }
		  if ($eta > 64) { $toto64++; }
		 } 
	  // straniero o paese terzo
	  $migranti = 'N'; $paese_terzo = 'N';
	  if (substr($row[2],0,1) == 'Z') 
		 { 
		  $sql_cit = 'SELECT CLASSE FROM ca2_estero WHERE CCAT like "'.$row[2].'"'; 
		  $dati_cit = mysqli_query($conn,$sql_cit);
		  $row_cit = mysqli_fetch_row($dati_cit);
		  if ($row_cit[0] == 'UNIONE EUROPEA') { $totpt++; $paese_terzo = 'S'; } else { $totmig++; $migranti = 'S'; }
		 }
	  $sd = 'N';
	  // senza dimora
	  $sql2 = 'SELECT SFD FROM ca3_scheda_contatti WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
	  $dati2 = mysqli_query($conn,$sql2);
	  if ($dati2)
		 { $row2 = mysqli_fetch_row($dati2); if ($row2[0] AND $row2[0] != 'N') { $sd = 'S'; $totsd++; } }
	  // fine senza dimora 
	  
      $sql_fam = 'SELECT t2.DTNASC, t2.SESSO, t1.IDANAG FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.IDNUCLEO = '.$idnucleo.' AND (t1.DATAFINE like "" OR t1.DATAFINE IS NULL) AND t1.TIPOFAM not like "T"';
	  $dati_fam = mysqli_query($conn,$sql_fam);
	  while ($row_fam = mysqli_fetch_row($dati_fam))
	   {
	    $idanag = $row_fam[2];
		  if ($row_fam[1] == 'M') { $totm++; }
		  if ($row_fam[1] == 'F') { $totf++; }
		  if ($row_fam[0])
			 {
			  $anno_nascita = substr($row_fam[0],0,4); $anno_att = date('Y'); $eta = $anno_att - $anno_nascita;
			  if ($eta < 18) { $totu18++; }
			  if ($eta >= 18 AND $eta <= 29) { $tot1829++; }
			  if ($eta >= 30 AND $eta <= 64) { $tot3064++; }
			  if ($eta > 64) { $toto64++; }
			 } 
	      if ($migranti == 'S') { $totmig++; }	 
	      if ($paese_terzo == 'S') { $totpt++; }	 
	      if ($sd == 'S') { $totsd++; }	 
		  // disabilità familiare
		  $sql2 = 'SELECT STATO_INV FROM ca3_scheda_salute WHERE IDANAG = '.$idanag.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
		  $dati2 = mysqli_query($conn,$sql2);
		  if ($dati2)
			 { $row2 = mysqli_fetch_row($dati2); if ($row2[0] == 'S') { $totdis++; } }
		  // fine disabilità familiare   
	   }

	  // disabilità titolare
	  $sql2 = 'SELECT STATO_INV FROM ca3_scheda_salute WHERE IDANAG = '.$idanag_cf.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
	  $dati2 = mysqli_query($conn,$sql2);
	  if ($dati2)
	     { $row2 = mysqli_fetch_row($dati2); if ($row2[0] == 'S') { $totdis++; } }
	  // fine disabilità titolare   
	  
	  $out .= '<tr>';
	  $out .= '<td style="border: solid thin;">'.$codice_fascicolo.'</td>'; // codice fascicolo
	  $out .= '<td style="border: solid thin;">No</td>'; // referente esentato
	  $out .= '<td style="border: solid thin;">'.$in_carico.'</td>'; // data presa in carico
	  $out .= '<td style="border: solid thin;"></td>'; // riferimento modifica
	  $anom = separa_nome_cognome($nominativo);
	  $out .= '<td style="border: solid thin;">'.$anom[0].'</td>'; // nome titolare
	  $out .= '<td style="border: solid thin;">'.$anom[1].'</td>'; // cognome titolare
	  $out .= '<td style="border: solid thin;">'.$codfisc.'</td>'; // codice fiscale
	  $out .= '<td style="border: solid thin;">'.$paese_nascita.'</td>'; // nazionalita
	  $out .= '<td style="border: solid thin;">'.$comune_nascita.'</td>'; // comune nascita per italiani
	  $out .= '<td style="border: solid thin;">'.ctod($data_nascita).'</td>'; // data nasc
	  $out .= '<td style="border: solid thin;">'.$sesso.'</td>'; // sesso
	  $out .= '<td style="border: solid thin;">No</td>'; // centenario FISSO
	  $out .= '<td style="border: solid thin;">E</td>'; // TIPOLOGIA FISSA
	  $totcomp = $totf + $totm;
	  $out .= '<td style="border: solid thin;">'.$totf.'</td>'; // femmine
	  $out .= '<td style="border: solid thin;">'.$totm.'</td>'; // maschi
	  $out .= '<td style="border: solid thin;">'.$totu18.'</td>'; // under 18
	  $out .= '<td style="border: solid thin;">'.$tot1829.'</td>'; // 18 - 29
	  $out .= '<td style="border: solid thin;">'.$tot3064.'</td>'; // 30 - 64
	  $out .= '<td style="border: solid thin;">'.$toto64.'</td>'; // over 64
	  $out .= '<td style="border: solid thin;">'.$totmig.'</td>'; // stranieri
	  $out .= '<td style="border: solid thin;">'.$totdis.'</td>'; // disabili
	  $out .= '<td style="border: solid thin;">'.$totpt.'</td>'; // paesi terzi
	  $out .= '<td style="border: solid thin;">'.$totsd.'</td>'; // senza dimora
	  $out .= '<td style="border: solid thin;"></td>'; 
	  $out .= '<td style="border: solid thin;"></td>'; 
	  $out .= '<td style="border: solid thin;"></td>'; 
	  $out .= '<td style="border: solid thin;"></td>'; 
	  $out .= '</tr>';	 
	 } 
	$out .= '</table>';
	$out .= '</body></html>'; 
	   
	$nomefile = 'banco_alimentare_'.date('Ymd').'.xls'; 
	header('Content-Type: ms-excel/application');
	header('Content-Disposition:  attachment; filename='.$nomefile);

	echo $out;
	exit();
   
	   
// $cognome_nome contiene il nome che dobbiamo dividere
function separa_nome_cognome($cognome_nome)
{
$ret_nom = array();
$name_parts = explode(" ", $cognome_nome); // dividiamo la stringa in un array con ogni parola divisa da un altra tramite lo spazio
if (count($name_parts) == 2) // contiamo gli elementi dell’array se sono due la soluzione è facile il primo elemento è il cognome e il secondo il nome
   { $cognome = $name_parts[0]; $nome = $name_parts[1]; } 
else
   {
    // inizializzo questa variabile a 0, non è strettamente necessario farlo ma inizializzare non fa mai male.
    // Uso questa variabile come indice perché se avrò più di un nome dovrò concatenarli tutti alla fine.
    $starting_part = 0;
    if (strlen($name_parts[0]) < 4) // se il primo elemento ha meno di 4 caratteri la consideriamo una particella da mettere prima del cognome
       {
        $cognome = $name_parts[0]." ".$name_parts[1];
        $starting_part = 2;
       }        
    else 
	   {
	    if ($name_parts[0][0] == "D" && strlen($name_parts[0]) < 6) // se il primo elemento ha meno di 6 caratteri e comincia con D la consideriamo una particella da mettere prima del cognome
           {
            $cognome = $name_parts[0]." ".$name_parts[1];
            $starting_part = 2;
           }
        else // altrimenti vuol dire che c’è un cognome e tutti gli altri sono nomi
           {
            $cognome = $name_parts[0];
            $starting_part = 1;
           }
       }
	for ($i=$starting_part; $i < count($name_parts); $i++) //concateno tutti i nomi
		{
		 $nome .= $name_parts[$i]." ";
		}

	$nome = trim($nome); // faccio il trim perché se ho più di un nome avrò sempre uno spazio in più a destra
   }
   $ret_nom[] = $nome; $ret_nom[] = $cognome; 
   
   return $ret_nom;
}   
?>
