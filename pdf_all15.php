<?php  
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

mysqli_select_db($conn, $db_asc);

$idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT);
$sql = 'SELECT t1.* FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.TIPOFAM like "T" AND t2.IDNUCLEO = '.$idnucleo;
$dati = mysqli_query($conn, $sql); 
$row = mysqli_fetch_assoc($dati); 
$nominativo = $row['NOMINATIVO']; $idanag_tit = $row['IDANAG'];
$sm = 0; $sf = 0; $genere = '';
if ($row['SESSO'] == 'M') { $genere = 'Maschile'; }
if ($row['SESSO'] == 'F') { $genere = 'Femminile'; }
//if ($row['LGNASC']) { $lgnasc = $row['LGNASC'].' '; } else { $lgnasc = ''; }
$codfisc = $row['CODFISC'];
if ($row['CODFISC'])
   {
	$cf_ctr = new CodiceFiscale();
	$cf_ctr ->SetCF($row['CODFISC']); 
	$ccat = $cf_ctr->GetComuneNascita();
	if (substr($ccat,0,1) != 'Z')
	   {
		$sql_ctr = 'SELECT COMUNE, PROV FROM '.$db_main.'.geo_istat_2025 WHERE CCAT like "'.$ccat.'"';
		$dati_ctr=mysqli_query($conn,$sql_ctr);
		$row_ctr=mysqli_fetch_row($dati_ctr);
		$lgnasc = $row_ctr[0];
		$prov = $row_ctr[1]; 
		$cittadinanza = 'ITALIANA';
	   }
	else   
	   {
		$sql_ctr = 'SELECT NOME, CLASSE FROM ca2_estero WHERE CCAT like "'.$ccat.'"'; 
		$dati_ctr=mysqli_query($conn,$sql_ctr);
		$row_ctr=mysqli_fetch_row($dati_ctr);
		if (!$lgnasc) { $lgnasc = $row_ctr[0]; }
		$cittadinanza = $row_ctr[0];
		//if ($row_ctr[1] == 'UNIONE EUROPEA') { $ariga3[3] = 1; } else { $ariga3[2] = 1; }
	   }
	if ($cf_ctr->GetAANascita() <= date('y')) 
	   { $anno_nascita_ctr = '20'.$cf_ctr->GetAANascita(); } else { $anno_nascita_ctr = '19'.$cf_ctr->GetAANascita(); }
	$dtnasc_ctr = $anno_nascita_ctr.$cf_ctr->GetMMNascita().$cf_ctr->GetGGNascita();
	$mese_nascita = substr($dtnasc_ctr,4,2); $giorno_nascita = substr($dtnasc_ctr,6,2);     
	$eta = date('Y') - $anno_nascita_ctr;
   }	   
else
   {
	if ($row['DTNASC']) 
	   { 
		 $dtnasc_ctr = $row['DTNASC'];
         $anno_nascita_ctr = substr($row['DTNASC'],0,4); 
		 $mese_nascita = substr($row['DTNASC'],4,2); $giorno_nascita = substr($row['DTNASC'],6,2);   
         $eta = date('Y') - $anno_nascita_ctr; 
	   }     
	if (substr($row['CCAT'],0,1) != 'Z')
	   { $cittadinanza = trova_stato($row['CCAT']); } else { $cittadinanza = 'ITALIANA'; }   
   }
// verifica se si tratta di straniero con cittadinanza ITALIANA
$sql2 = 'SELECT IDANAG FROM ca3_anagrafe WHERE IDANAG = '.$idanag_tit.' AND EX_CTTD like "AA"'; 
$dati2=mysqli_query($conn,$sql2);
if (mysqli_num_rows($dati2) > 0) { $cittadinanza = 'ITALIANA'; }
//   
$ariga2 = array();   

// ISEE
$isee = ''; $stato_civile = ''; 
$sql2 = 'SELECT ISEE, ISEE_SCAD, STATO FROM ca3_scheda_main WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_SESSION['idcentroop'].' ORDER BY DATAAGG DESC';
$dati2=mysqli_query($conn,$sql2);
if (mysqli_num_rows($dati2) > 0)
   {
    $row2=mysqli_fetch_row($dati2);
	if (substr($row2[1],0,4) == date('Y')) { $isee = $row[0]; }
	$stato_civile = $astatociv[$row2[2]];
   }

// ISTRUZIONE
$istruzione = ''; 
$sql2 = 'SELECT TITSTU FROM ca3_scheda_skill WHERE IDANAG = '.$idanag_tit.' AND IDCENTRO = '.$_SESSION['idcentroop'].' ORDER BY DATAAGG DESC';
$dati2=mysqli_query($conn,$sql2);
if (mysqli_num_rows($dati2) > 0)
   {
    $row2=mysqli_fetch_row($dati2);
	$istruzione = $atitstu[$row2[0]];
   }

// LAVORO
$lavoro = ''; 
$sql2 = 'SELECT SITLAV FROM ca3_scheda_lavoro WHERE IDANAG = '.$idanag_tit.' AND IDCENTRO = '.$_SESSION['idcentroop'].' ORDER BY DATAAGG DESC';
$dati2=mysqli_query($conn,$sql2);
if (mysqli_num_rows($dati2) > 0)
   {
    $row2=mysqli_fetch_row($dati2);
	$lavoro = $asitlav[$row2[0]];
   }
   
// CONTATTI
$residenza = ''; $res_prov = ''; $indres = ''; $casa = ''; 
$sql2 = 'SELECT ISTATRES, INDRES, SFD, ISTATDOM, INDDOM, TEL FROM ca3_scheda_contatti WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_SESSION['idcentroop'].' ORDER BY DATAAGG DESC';
$dati2=mysqli_query($conn,$sql2);
if (mysqli_num_rows($dati2) > 0)
   {
    $row2=mysqli_fetch_row($dati2);
	if ($row2[0]) 
	   { 
        $residenza = trova_comune($row2[0],"S"); $res_prov = trova_provincia($row2[0]); 
		$indres = $row2[1];
	   }
	if ($row2[2] == 'S') 
	   { 
        $casa = 'Grave esclusione abitativa'; 
		//$recapiti = trova_comune($row2[3],"S").' '.$row2[4];
		$sfd = 'S';
	   } 
    else 
	   { 
		$sql3 = 'SELECT ALLOGGIO FROM ca3_scheda_casa WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_SESSION['idcentroop'].' ORDER BY DATAAGG DESC';
		$dati3=mysqli_query($conn,$sql3);
		if (mysqli_num_rows($dati3) > 0) { $row3=mysqli_fetch_row($dati3); $casa = $aalloggio[$row3[0]]; }
		$sfd = 'N';
       }
	//$recapiti .= ' '.$row2[5];
   }	
   
// FAMIGLIA
$componenti = 0; 
$sql3 = 'SELECT t2.* FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.IDNUCLEO = '.$idnucleo.' AND (t1.DATAFINE like "" OR t1.DATAFINE IS NULL)';
$dati3=mysqli_query($conn,$sql3);
while ($row3=mysqli_fetch_assoc($dati3))
 {
  $componenti++;
  if ($row3['SESSO'] == 'M') { $sm++; }
  if ($row3['SESSO'] == 'F') { $sf++; }
  $annonasc = substr($row3['DTNASC'],0,4); $eta = date('Y') - $annonasc;
  if ($eta < 18) { $ariga2[1]++; }
  if ($eta >= 18 AND $eta <= 29) { $ariga2[2]++; }
  if ($eta >= 30 AND $eta <= 64) { $ariga2[3]++; }
  if ($eta > 64) { $ariga2[4]++; }
  // straniero
  if (substr($row['CCAT'],0,1) == 'Z') 
     { 
      $sql_cit = 'SELECT CLASSE FROM ca2_estero WHERE CCAT like "'.$row3['CCAT'].'"'; 
	  $dati_cit = mysqli_query($conn,$sql_cit);
	  $row_cit = mysqli_fetch_row($dati_cit);
	  if ($row_cit[0] == 'UNIONE EUROPEA') { $ariga3[3]++; } else { $ariga3[2]++; }
	 }
 }

// SFD
if ($sfd == 'N') { $ariga3[4] = 0; } else { $ariga3[4] = $componenti; }
// disabilita 
$sql4 = 'SELECT COUNT(DISTINCT(IDANAG)) FROM ca3_scheda_salute WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_SESSION['idcentroop'].' AND STATO_INV like "S"';
$dati4=mysqli_query($conn,$sql4);
if (mysqli_num_rows($dati4) > 0) { $row4 = mysqli_fetch_row($dati4); $ariga3[1] = $row4[0]; }


// stampa pdf
define('FPDF_FONTPATH','font/');
require('fpdf.php');
class PDF extends FPDF
{

// Page footer
function Footer()
{
	// Position at 1.5 cm from bottom
	//$this->SetY(-15);
	// Arial italic 8
	//$this->SetFont('Arial','I',10);
	// Page number
	//$this->Cell(0,10,'Pagina '.$this->PageNo().'/{nb}',0,0,'R');
}
}

$pdf = new PDF();
//$pdf->Open();
$pdf->AliasNbPages();

$pdf->SetFillColor(0,0,255);         
$pdf->SetTopMargin(10); 
$pdf->SetLeftMargin(15); 
$pdf->SetRightMargin(15); 
$pdf->SetFont('arial','B',13);

// prima pagina
$pdf->AddPage();
$pdf->Image('images/allegato 15_1.jpg',10,10,190);
$pdf->SetY(104); $pdf->SetX(80); 
$pdf->Cell(0,5,utf8_decode($nominativo),0,1);
$pdf->SetY(114); $pdf->SetX(40); 
$pdf->Cell(0,5,$codfisc,0,1);
$pdf->SetY(124); $pdf->SetX(50); 
$pdf->Cell(0,5,utf8_decode($lgnasc),0,1);
$pdf->SetY(124); $pdf->SetX(140); 
$pdf->Cell(0,5,$prov,0,1);
$pdf->SetY(124); $pdf->SetX(154); 
$pdf->Cell(0,5,$giorno_nascita,0,1);
$pdf->SetY(124); $pdf->SetX(163); 
$pdf->Cell(0,5,$mese_nascita,0,1);
$pdf->SetY(124); $pdf->SetX(172); 
$pdf->Cell(0,5,$anno_nascita_ctr,0,1);
$pdf->SetY(134); $pdf->SetX(50); 
$pdf->Cell(0,5,utf8_decode($residenza),0,1);
$pdf->SetY(134); $pdf->SetX(174); 
$pdf->Cell(0,5,$res_prov,0,1);
$pdf->SetY(144); $pdf->SetX(45); 
$pdf->Cell(0,5,utf8_decode($indres),0,1);
$pdf->SetY(154); $pdf->SetX(55); 
$pdf->Cell(0,5,$cittadinanza,0,1);

$pdf->AddPage();
$pdf->Image('images/allegato 15_2.jpg',10,10,190);
// riga 1
$pdf->SetY(66); $pdf->SetX(75); 
$pdf->Cell(0,5,$sm,0,1);
$pdf->SetY(66); $pdf->SetX(152); 
$pdf->Cell(0,5,$sf,0,1);
//$pdf->SetY(66); $pdf->SetX(168); 
//$pdf->Cell(0,5,$nb,0,1);
// riga 2
$pdf->SetY(89); $pdf->SetX(25); 
$pdf->Cell(0,5,$componenti,0,1);
$pdf->SetY(88); $pdf->SetX(56); 
$pdf->Cell(0,5,$ariga2[1],0,1);
$pdf->SetY(88); $pdf->SetX(96); 
$pdf->Cell(0,5,$ariga2[2],0,1);
$pdf->SetY(88); $pdf->SetX(135); 
$pdf->Cell(0,5,$ariga2[3],0,1);
$pdf->SetY(88); $pdf->SetX(174); 
$pdf->Cell(0,5,$ariga2[4],0,1);
// riga3
$pdf->SetY(123); $pdf->SetX(56); 
$pdf->Cell(0,5,$ariga3[1],0,1);
$pdf->SetY(123); $pdf->SetX(96); 
$pdf->Cell(0,5,$ariga3[2],0,1);
$pdf->SetY(123); $pdf->SetX(135); 
$pdf->Cell(0,5,$ariga3[3],0,1);
$pdf->SetY(123); $pdf->SetX(174); 
$pdf->Cell(0,5,$ariga3[4],0,1);



$pdf->Output();
exit();

function trova_provincia($istat)
 {
  global $conn, $db_main, $db_asc;
  $interr = 'SELECT * FROM '.$db_main.'.geo_istat_2025 WHERE ISTAT like "'.$istat.'" AND TPGEO like "C"';
  $result = mysqli_query($conn,$interr);
  $row=mysqli_fetch_assoc($result);  
  return strtoupper($row['PROV']); 
 }

?> 
