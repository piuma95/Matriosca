<?php 
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$idcentro = $_SESSION['idcentroop']; 
$idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT);

$aposx = array(); $aposy = array(); 
$aposx['CAS'] = 22;
$aposx['DEN'] = 85;
$aposx['DIP'] = 149;
$aposx['FAM'] = 213;
$aposx['HAN'] = 22;
$aposx['IMM'] = 85;
$aposx['IST'] = 149;
$aposx['OCC'] = 213;
$aposx['POV'] = 22;
$aposx['SAL'] = 85;
$aposx['PRO'] = 149;

$aposy['CAS'] = 83;
$aposy['DEN'] = 83;
$aposy['DIP'] = 83;
$aposy['FAM'] = 83;
$aposy['HAN'] = 90;
$aposy['IMM'] = 90;
$aposy['IST'] = 90;
$aposy['OCC'] = 90;
$aposy['POV'] = 96;
$aposy['SAL'] = 96;
$aposy['PRO'] = 96;

define('FPDF_FONTPATH','font/');
require('fpdf.php');
	class PDF extends FPDF
	{
	function Header()
	{ 
	    global $idnucleo, $idcentro;
		// Position at 1.5 cm from top
		$this->SetY(10);
		$this->SetFont('arial','',12);
		$this->Cell(0,4,trova_centro($idcentro),0,1,'C');
		$this->Ln(3);
		$this->SetFont('arial','',14);
		$this->Cell(0,4,'Nucleo familiare di '.trova_titolare($idnucleo).' ['.strzero($idnucleo,6).']',0,1,'C');
	}

	// Page footer
	function Footer()
	{
		// Position at 1.5 cm from bottom
		$this->SetY(-15);
		// Arial italic 8
		$this->SetFont('Arial','I',10);
		// Page number
		$this->Cell(0,10,'Pagina '.$this->PageNo().'/{nb}',0,0,'R');
	}
	}

	$pdf = new PDF();

	//$pdf->Open();
	$pdf->AliasNbPages();

$pdf->SetFillColor(220,220,220);         
$pdf->SetTopMargin(15); 
$pdf->SetLeftMargin(15); 
$pdf->SetRightMargin(15); 

// pagina 1
// dati nucleo 

$pdf->AddPage('L');

// TITOLARE
$sql = 'SELECT t2.*, t1.* FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM like "T" AND t1.IDNUCLEO = '.$idnucleo;
$dati = mysqli_query($conn,$sql);    
$row = mysqli_fetch_assoc($dati); 
if (substr($row['CCAT'],0,1) == 'Z')
   {
	$straniero = 'S';
    $pdf->Image('images/form/anagrafe_tit_str.png',18,27,260);
	$pdf->SetFont('arial','',9);
	$pdf->text(46,34,$row['NOMINATIVO']);
	if ($row['SESSO'] == 'F') { $pdf->text(162,34,'X'); }
	if ($row['SESSO'] == 'M') { $pdf->text(171,34,'X'); }
	$pdf->text(240,34,$row['CODFISC']);
	$pdf->text(46,42,trova_stato($row['CCAT']));
	$pdf->text(162,42,ctod($row['DTNASC']));
	if ($row['CASA'] == 'S') { $pdf->text(162,50,'X'); }
	if ($row['CASA'] == 'N') { $pdf->text(171,50,'X'); }
	$pdf->text(46,58,$aex_cttd[$row['EX_CTTD']]);
	$pdf->text(162,58,ctod($row['EX_DTSCAD']));
	$pdf->text(240,58,ctod($row['EX_DTPRES']));
	$pdf->text(46,66,substr($row['NOTEFAM'],0,45));
	$pdf->text(162,66,utf8_decode(str_replace("&agrave;","à",$adoc_id[$row['DOC_ID']])));
	$pdf->text(240,66,$row['NDOC_ID']);
   }
else   
   {
	$straniero = 'N';
    $pdf->Image('images/form/anagrafe_tit_it.png',18,28,260);
	$pdf->SetFont('arial','',9);
	$pdf->text(46,34,$row['NOMINATIVO']);
	if ($row['SESSO'] == 'F') { $pdf->text(162,34,'X'); }
	if ($row['SESSO'] == 'M') { $pdf->text(171,34,'X'); }
	$pdf->text(240,34,$row['CODFISC']);
	$pdf->text(162,42,ctod($row['DTNASC']));
	$pdf->text(240,42,trova_ccat($row['CCAT']));
	if ($row['CASA'] == 'S') { $pdf->text(162,50,'X'); }
	if ($row['CASA'] == 'N') { $pdf->text(171,50,'X'); }
	$pdf->text(46,58,substr($row['NOTEFAM'],0,45));
	$pdf->text(162,58,utf8_decode(str_replace("&agrave;","à",$adoc_id[$row['DOC_ID']])));
	$pdf->text(240,58,$row['NDOC_ID']);
   }
// NUCLEO FAMILIARE   
$ys = 0; $yi = 0; $nfam = 0;
$sql = 'SELECT t2.*, t1.* FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.TIPOFAM not like "T" AND t1.IDNUCLEO = '.$idnucleo.' ORDER BY TIPOFAM';
$dati = mysqli_query($conn,$sql);   
if (mysqli_num_rows($dati) > 0)
   {	
    while ($row = mysqli_fetch_assoc($dati))
	 { 
	  if ($straniero == 'S')
	     {
			$ys = $ys + 43; $nfam++; if ($nfam > 3) { $pdf->AddPage('L'); $nfam = 0; $ys = 0; }
			$pdf->Image('images/form/anagrafe_fam_str.png',18,27+$ys,260);
			$pdf->SetFont('arial','',9);
			$pdf->text(46,34+$ys,$row['NOMINATIVO']);
			if ($row['SESSO'] == 'F') { $pdf->text(162,34+$ys,'X'); }
			if ($row['SESSO'] == 'M') { $pdf->text(171,34+$ys,'X'); }
			$pdf->text(240,34+$ys,$row['CODFISC']);
			if (substr($row['CCAT'],0,1) == 'Z') { $pdf->text(46,42+$ys,trova_stato($row['CCAT'])); }
			if (substr($row['CCAT'],0,1) != 'Z') { $pdf->text(46,42+$ys,'ITALIA'); }
			$pdf->text(162,42+$ys,ctod($row['DTNASC']));
			$pdf->text(46,50+$ys,$atipofam[$row['TIPOFAM']]);
			if ($row['CASA'] == 'S') { $pdf->text(162,50+$ys,'X'); }
			if ($row['CASA'] == 'N') { $pdf->text(171,50+$ys,'X'); }
			if ($row['DATAFINE']) { $pdf->text(240,50+$ys,ctod($row['DATAFINE'])); }
			$pdf->text(46,58+$ys,utf8_decode(str_replace("&agrave;","à",$aex_cttd[$row['EX_CTTD']])));
			$pdf->text(162,58+$ys,ctod($row['EX_DTSCAD']));
			$pdf->text(240,58+$ys,ctod($row['EX_DTPRES']));
			$pdf->text(46,66+$ys,substr($row['NOTEFAM'],0,140));
		 }
	  else
	     {
			$yi = $yi + 34; $nfam++; if ($nfam > 4) { $pdf->AddPage('L'); $nfam = 0; $yi = 0; }
			$pdf->Image('images/form/anagrafe_fam_it.png',18,28+$yi,260);
			$pdf->SetFont('arial','',9);
			$pdf->text(46,34+$yi,$row['NOMINATIVO']);
			if ($row['SESSO'] == 'F') { $pdf->text(162,34+$yi,'X'); }
			if ($row['SESSO'] == 'M') { $pdf->text(171,34+$yi,'X'); }
			$pdf->text(240,34+$yi,$row['CODFISC']);
			if (substr($row['CCAT'],0,1) == 'Z') { $pdf->text(46,42+$yi,trova_stato($row['CCAT'])); }
			if (substr($row['CCAT'],0,1) != 'Z') { $pdf->text(46,42+$yi,'ITALIA'); $pdf->text(240,42+$yi,trova_ccat($row['CCAT'])); }
			$pdf->text(162,42+$yi,ctod($row['DTNASC']));
			$pdf->text(46,50+$yi,$atipofam[$row['TIPOFAM']]);
			if ($row['CASA'] == 'S') { $pdf->text(162,50+$yi,'X'); }
			if ($row['CASA'] == 'N') { $pdf->text(171,50+$yi,'X'); }
			if ($row['DATAFINE']) { $pdf->text(240,50+$yi,ctod($row['DATAFINE'])); }
			$pdf->text(46,58+$yi,substr($row['NOTEFAM'],0,140));
		 }
	 }
   }	 

// contatti
$pdf->AddPage('L');
$pdf->SetFont('arial','',12);
$pdf->text(18,34,'Residenza - Contatti - Riferimenti');
$sql = 'SELECT * FROM ca3_scheda_contatti WHERE IDCENTRO = '.$idcentro.' AND IDNUCLEO = '.$idnucleo.' ORDER BY DATAAGG DESC';
$dati = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($dati);
$pdf->SetFont('arial','',10);
$pdf->Image('images/form/contatti.png',18,40,260);
if ($row['SFD'] == 'S') 
   { $pdf->text(72,55,'X'); $pdf->text(125,55,$asfd_spec[substr($row['SFD_SPEC'],0,1)][substr($row['SFD_SPEC'],1,1)]); } 
else { $pdf->text(81,55,'X'); }
if ($row['TIPORES'] == 'N') { $pdf->text(72,62,'X'); }
if ($row['TIPORES'] == 'A') { $pdf->text(116,62,'X'); }
if ($row['TIPORES'] == 'B') { $pdf->text(158,62,'X'); }
if ($row['TIPORES'] == 'C') { $pdf->text(201,62,'X'); }
if ($row['ISTATRES']) { $pdf->text(47,80,trova_comune($row['ISTATRES'],'S')); }
$pdf->text(138,80,$row['INDRES']); $pdf->text(262,80,$row['CAPRES']); 
if ($row['ISTATDOM']) { $pdf->text(47,97,trova_comune($row['ISTATDOM'],'S')); }
$pdf->text(138,97,$row['INDDOM']); $pdf->text(262,97,$row['CAPDOM']); 
$pdf->text(60,108,$row['TEL']); $pdf->text(177,107,$row['EMAIL']); 
if ($row['CODICE_P']) { $pdf->text(60,115,trova_parrocchia($row['CODICE_P'])); }
$pdf->SetY(112); $pdf->SetX(176); 
$pdf->MultiCell(0,5,$row['REFENTE']); 

// presa in carico
$pdf->AddPage('L');
$pdf->SetFont('arial','',12);
$pdf->text(18,34,'Supporto alla situazione e altri dati relativi');
$pdf->SetFont('arial','',10);
$pdf->Image('images/form/presa_carico2.png',18,40,260);
$sql = 'SELECT * FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
$dati = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($dati);
$pdf->text(61,46,ctod($row['IN_CARICO']));
if ($row['IN_CARICO_FINE']) { $pdf->text(148,46,ctod($row['IN_CARICO_FINE'])); }
$pdf->text(61,55,$aenteinv[$row['ENTEINV']]);
$pdf->text(148,55,$row['NUMPRA']);
$pdf->text(221,55,$row['NUMFEAD']);
if ($row['CONSENSO'] == 'S') { $pdf->text(21,62,'X'); }
if ($row['FLAG'] == 'S') { $pdf->text(21,67,'X'); }
foreach ($aproblematiche as $key => $val)
 {
  if (strstr($row['EL_PROBL'],$key)) { $pdf->text($aposx[$key],$aposy[$key],'X'); }
 }
//$pdf->text(22,112,$row['INCIPIT']);
$pdf->SetY(110); $pdf->SetX(22); 
$pdf->MultiCell(0,5,$row['INCIPIT']); 
$pdf->SetY(151); $pdf->SetX(22); 
$pdf->MultiCell(0,5,$row['INCIPIT_SERVIZI']); 












//$pdf->Image('images/form/scsh_carico.png',15,102,180);
//$pdf->Image('images/form/scsh_base01.png',15,210,180);

/*
$pdf->SetFont('arial','',8);
$pdf->Ln(17); $pdf->Cell(38,4,'',0,0); $pdf->Cell(150,4,trova_titolare($idanag),0,1);
$pdf->Ln(2); $pdf->Cell(38,4,'',0,0); $pdf->Cell(150,4,$row['CODFISC'],0,1);
$pdf->Ln(2); $pdf->Cell(38,4,'',0,0); $pdf->Cell(150,4,$row['SESSO'],0,1);
$pdf->Ln(2); $pdf->Cell(38,4,'',0,0); $pdf->Cell(150,4,gma($row['DTNASC']),0,1);
$pdf->Ln(2); $pdf->Cell(38,4,'',0,0); $pdf->Cell(150,4,$row['LGNASC'],0,1);
$pdf->Ln(2); $pdf->Cell(52,4,'',0,0); $pdf->Cell(150,4,$row['PROV'],0,1);
$pdf->Ln(2); $pdf->Cell(38,4,'',0,0); $pdf->Cell(150,4,trova_stato($row['ESTERO']),0,1);
$pdf->Ln(2); $pdf->Cell(38,4,'',0,0); $pdf->Cell(150,4,utf8_decode($adoc_id_pdf[$row['DOC_ID']]),0,1);
$pdf->Ln(2); $pdf->Cell(38,4,'',0,0); $pdf->Cell(150,4,$row['NDOC_ID'],0,1);
$pdf->Ln(1); $pdf->Cell(3.5,4,'',0,0); $pdf->Cell(34,4,utf8_decode('Disabilità documentata'),0,0);
$pdf->Cell(15,4,$stato_inv,0,1);

$pdf->Ln(18); $pdf->Cell(30,4,'',0,0); 
$pdf->Cell(54,4,$aenteinv[$row2['ENTEINV']],0,0); $pdf->Cell(80,4,$row2['ENTEINV_ALT'],0,1);
$pdf->Ln(3); $pdf->Cell(28,4,'',0,0); 
$pdf->Cell(19,4,gma($row2['IN_CARICO']),0,0); $pdf->Cell(39,4,gma($row2['IN_CARICO_FINE']),0,0);
$pdf->Cell(42,4,$row2['NUMPRA'],0,0); $flag = ''; if ($row2['FLAG'] == 'S') { $flag = 'X'; }
$pdf->Cell(40,4,$flag,0,1);
$pdf->Ln(8); $rt = 'sx';
foreach ($aproblematiche as $key => $val)
 {
  $sn = ''; if (strstr($row2['EL_PROBL'],$key)) { $sn = 'X'; }
  if ($rt == 'sx') { $pdf->Cell(6,5,'',0,0); $pdf->Cell(84,5,$sn,0,0); $rt = 'dx'; }
  else { $pdf->Cell(84,5,$sn,0,1); $rt = 'sx'; }
 }
$pdf->Ln(9); $pdf->Cell(17,4,'',0,0); $pdf->Cell(150,4,$row2['ALT_PROBL'],0,1);
$pdf->Ln(12); $pdf->Cell(6,4,'',0,0); $pdf->MultiCell(0,3,$row2['INCIPIT']); 

$pdf->SetY(232); $pdf->Cell(47,4,'',0,0); 
$pdf->Cell(40,4,$astatociv[$row3['STATO']],0,0); $pdf->Cell(80,4,$gravidanza,0,1);
$pdf->SetY(238); $pdf->Cell(47,4,'',0,0); $pdf->Cell(80,4,$row3['SINGLE'],0,1);
$pdf->SetY(244); $pdf->Cell(47,4,'',0,0); 
$pdf->Cell(37,4,$row3['ISEE'],0,0); $pdf->Cell(19,4,ctod($row3['ISEE_SCAD']),0,1);
$pdf->SetY(250.5); $pdf->Cell(34,4,'',0,0); 
$pdf->Cell(45,4,trova_nickoperatore($row3['IDASC']),0,0); $pdf->Cell(19,4,ctod($row3['DATAINC']),0,1);

 
// pagina 2
// dati
$sql_contatti = 'SELECT * FROM ca3_scheda_contatti WHERE IDCENTRO = '.$idcentro.' AND IDANAG = '.$idanag.' ORDER BY DATAAGG DESC';
$dati_contatti = mysqli_query($conn,$sql_contatti);
$row_contatti = mysqli_fetch_assoc($dati_contatti);
$sfd = ''; 
if ($row_contatti['SFD'] == 'S') 
   { 
    $sfd = 'GRAVE ESCLUSIONE ABITATIVA - '; 
	$sfd .= $asfd_spec[substr($row_contatti['SFD_SPEC'],0,1)][substr($row_contatti['SFD_SPEC'],1,1)];
   }
$pdf->AddPage();

$pdf->Image('images/form/scsh_base02.png',15,27,180);

$pdf->SetXY(18,37.5); $pdf->Cell(10,4,$sfd,0,1);
$pdf->SetXY(61,48.5); $pdf->Cell(10,4,trova_comune($row_contatti['ISTATRES'],'S'),0,1);
$pdf->SetXY(173,48.5); $pdf->Cell(10,4,$row_contatti['CAPRES'],0,1);
$pdf->SetXY(61,55); $pdf->Cell(10,4,$row_contatti['INDRES'],0,1);
$pdf->SetXY(61,66.5); $pdf->Cell(10,4,trova_comune($row_contatti['ISTATDOM'],'S'),0,1);
$pdf->SetXY(173,66.5); $pdf->Cell(10,4,$row_contatti['CAPDOM'],0,1);
$pdf->SetXY(61,73); $pdf->Cell(10,4,$row_contatti['INDDOM'],0,1);
$pdf->SetXY(61,79.5); $pdf->Cell(10,4,$row_contatti['TEL'],0,1);
$pdf->SetXY(61,85.5); $pdf->Cell(10,4,$row_contatti['EMAIL'],0,1);
$pdf->SetXY(61,92); $pdf->Cell(10,4,trova_parrocchia($row_contatti['CODICE_P']),0,1);
$pdf->SetXY(61,99); $pdf->MultiCell(0,3,$row_contatti['REFENTE']); 

$sql_fam = 'SELECT * FROM ca3_famiglia WHERE IDANAG_CF = '.$idanag;
$dati_fam = mysqli_query($conn,$sql_fam);
$nf = mysqli_num_rows($dati_fam);
$posiniz_image = 63; $posiniz_text = 73.5; 
for ($k=1;$k<=3;$k++)
    { $kpos = $posiniz_image + 50 * $k; $pdf->Image('images/form/scsh_famiglia.png',15,$kpos,179);	}
$sql_fam = 'SELECT a1.*, a2.* FROM ca3_famiglia as a1 INNER JOIN ca3_anag_familiari as a2 USING(IDFAM) WHERE a1.IDANAG_CF = '.$idanag.' ORDER BY a1.TIPOFAM, a2.DTNASC LIMIT 0,3';
$dati_fam = mysqli_query($conn,$sql_fam); $j = 1;
while ($row_fam = mysqli_fetch_assoc($dati_fam))
 {
  $disabilita = 'N';
  $sql4 = 'SELECT STATO_INV FROM ca3_scheda_salute WHERE IDCENTRO = '.$idcentro.' AND IDFAM = '.$row_fam['IDFAM'].' ORDER BY DATAAGG DESC LIMIT 0,3';
  $dati4 = mysqli_query($conn,$sql4);
  $row4 = mysqli_fetch_row($dati4); 
  if ($row4[0] == 'S') { $disabilita = 'S'; }
  
  $tpos = $posiniz_text + 50 * $j;
  $pdf->SetXY(52,$tpos); $pdf->Cell(80,4,$row_fam['NOME'],0,1);
  $pdf->SetXY(162.5,$tpos); $pdf->Cell(80,4,$row_fam['CODFISC'],0,1);
  $tpos = $tpos + 6.5;
  $pdf->SetXY(52,$tpos); $pdf->Cell(10,4,$row_fam['SESSO'],0,1);
  $pdf->SetXY(74,$tpos); $pdf->Cell(10,4,$atipofam[$row_fam['TIPOFAM']],0,1);
  $pdf->SetXY(162.5,$tpos); $pdf->Cell(80,4,gma($row_fam['DTNASC']),0,1);
  $tpos = $tpos + 6.5;
  $pdf->SetXY(52,$tpos); $pdf->Cell(60,4,trova_stato($row_fam['ESTERO']),0,1);
  $pdf->SetXY(112,$tpos); $pdf->Cell(80,4,$row_fam['LGNASC'],0,1);
  $tpos = $tpos + 6;
  $pdf->SetXY(52,$tpos); $pdf->Cell(60,4,$disabilita,0,1);
  if ($row_fam['DATAFINE'])
     {
	  $pdf->SetXY(122,$tpos); $pdf->Cell(60,4,'Lascia il nucleo familiare '.ctod($row_fam['DATAFINE']),0,1);
	 }
  $tpos = $tpos + 5;
  $pdf->SetXY(52,$tpos); $pdf->Cell(60,4,$row_fam['CASA'],0,1);
  $pdf->SetXY(162.5,$tpos); $pdf->Cell(80,4,$row_fam['IN_STATO'],0,1);
  $tpos = $tpos + 5.5;
  $pdf->SetXY(52,$tpos); $pdf->Cell(60,4,$row_fam['NOTEFAM'],0,1);
  $j++;
 }

// pagina 3 FAMIGLIA
// dati

$posiniz_image = 30; 
if ($nf > 3) 
   { 
    $posiniz_text = 40.5; $pdf->AddPage(); 
	for ($k=0;$k<=4;$k++)
		{ $kpos = $posiniz_image + 50 * $k; $pdf->Image('images/form/scsh_famiglia.png',15,$kpos,179);	}
	$sql_fam = 'SELECT a1.*, a2.* FROM ca3_famiglia as a1 INNER JOIN ca3_anag_familiari as a2 USING(IDFAM) WHERE a1.IDANAG_CF = '.$idanag.' ORDER BY a1.TIPOFAM, a2.DTNASC LIMIT 3, 5';
	$dati_fam = mysqli_query($conn,$sql_fam); $j = 0;
	while ($row_fam = mysqli_fetch_assoc($dati_fam))
	 {
	  $disabilita = 'N';
	  $sql4 = 'SELECT STATO_INV FROM ca3_scheda_salute WHERE IDCENTRO = '.$idcentro.' AND IDFAM = '.$row_fam['IDFAM'].' ORDER BY DATAAGG DESC';
	  $dati4 = mysqli_query($conn,$sql4);
	  $row4 = mysqli_fetch_row($dati4);
	  if ($row4[0] == 'S') { $disabilita = 'S'; }
	  
	  $tpos = $posiniz_text + 50 * $j;
	  $pdf->SetXY(52,$tpos); $pdf->Cell(80,4,$row_fam['NOME'],0,1);
	  $pdf->SetXY(162.5,$tpos); $pdf->Cell(80,4,$row_fam['CODFISC'],0,1);
	  $tpos = $tpos + 6.5;
	  $pdf->SetXY(52,$tpos); $pdf->Cell(10,4,$row_fam['SESSO'],0,1);
	  $pdf->SetXY(74,$tpos); $pdf->Cell(10,4,$atipofam[$row_fam['TIPOFAM']],0,1);
	  $pdf->SetXY(162.5,$tpos); $pdf->Cell(80,4,gma($row_fam['DTNASC']),0,1);
	  $tpos = $tpos + 6.5;
	  $pdf->SetXY(52,$tpos); $pdf->Cell(60,4,trova_stato($row_fam['ESTERO']),0,1);
	  $pdf->SetXY(112,$tpos); $pdf->Cell(80,4,$row_fam['LGNASC'],0,1);
	  $tpos = $tpos + 6;
	  $pdf->SetXY(52,$tpos); $pdf->Cell(60,4,$disabilita,0,1);
	  if ($row_fam['DATAFINE'])
		 {
		  $pdf->SetXY(122,$tpos); $pdf->Cell(60,4,'Lascia il nucleo familiare '.ctod($row_fam['DATAFINE']),0,1);
		 }
	  $tpos = $tpos + 5;
	  $pdf->SetXY(52,$tpos); $pdf->Cell(60,4,$row_fam['CASA'],0,1);
	  $pdf->SetXY(162.5,$tpos); $pdf->Cell(80,4,$row_fam['IN_STATO'],0,1);
	  $tpos = $tpos + 5.5;
	  $pdf->SetXY(52,$tpos); $pdf->Cell(60,4,$row_fam['NOTEFAM'],0,1);
	  $j++;
	 }
   }
// pagina 4 FAMIGLIA
// dati

$posiniz_image = 30; 
if ($nf > 8) 
   { 
    $posiniz_text = 40.5; $pdf->AddPage(); 
	for ($k=0;$k<=4;$k++)
		{ $kpos = $posiniz_image + 50 * $k; $pdf->Image('images/form/scsh_famiglia.png',15,$kpos,179);	}
	$sql_fam = 'SELECT a1.*, a2.* FROM ca3_famiglia as a1 INNER JOIN ca3_anag_familiari as a2 USING(IDFAM) WHERE a1.IDANAG_CF = '.$idanag.' ORDER BY a1.TIPOFAM, a2.DTNASC LIMIT 8, 5';
	$dati_fam = mysqli_query($conn,$sql_fam); $j = 0;
	while ($row_fam = mysqli_fetch_assoc($dati_fam))
	 {
	  $disabilita = 'N';
	  $sql4 = 'SELECT STATO_INV FROM ca3_scheda_salute WHERE IDCENTRO = '.$idcentro.' AND IDFAM = '.$row_fam['IDFAM'].' ORDER BY DATAAGG DESC';
	  $dati4 = mysqli_query($conn,$sql4);
	  $row4 = mysqli_fetch_row($dati4);
	  if ($row4[0] == 'S') { $disabilita = 'S'; }
	  
	  $tpos = $posiniz_text + 50 * $j;
	  $pdf->SetXY(52,$tpos); $pdf->Cell(80,4,$row_fam['NOME'],0,1);
	  $pdf->SetXY(162.5,$tpos); $pdf->Cell(80,4,$row_fam['CODFISC'],0,1);
	  $tpos = $tpos + 6.5;
	  $pdf->SetXY(52,$tpos); $pdf->Cell(10,4,$row_fam['SESSO'],0,1);
	  $pdf->SetXY(74,$tpos); $pdf->Cell(10,4,$atipofam[$row_fam['TIPOFAM']],0,1);
	  $pdf->SetXY(162.5,$tpos); $pdf->Cell(80,4,gma($row_fam['DTNASC']),0,1);
	  $tpos = $tpos + 6.5;
	  $pdf->SetXY(52,$tpos); $pdf->Cell(60,4,trova_stato($row_fam['ESTERO']),0,1);
	  $pdf->SetXY(112,$tpos); $pdf->Cell(80,4,$row_fam['LGNASC'],0,1);
	  $tpos = $tpos + 6;
	  $pdf->SetXY(52,$tpos); $pdf->Cell(60,4,$disabilita,0,1);
	  if ($row_fam['DATAFINE'])
		 {
		  $pdf->SetXY(122,$tpos); $pdf->Cell(60,4,'Lascia il nucleo familiare '.ctod($row_fam['DATAFINE']),0,1);
		 }
	  $tpos = $tpos + 5;
	  $pdf->SetXY(52,$tpos); $pdf->Cell(60,4,$row_fam['CASA'],0,1);
	  $pdf->SetXY(162.5,$tpos); $pdf->Cell(80,4,$row_fam['IN_STATO'],0,1);
	  $tpos = $tpos + 5.5;
	  $pdf->SetXY(52,$tpos); $pdf->Cell(60,4,$row_fam['NOTEFAM'],0,1);
	  $j++;
	 }
   }
 */
$pdf->Output();
exit();

?>
