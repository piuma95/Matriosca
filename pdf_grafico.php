<?php  
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$idmappa = filter_input (INPUT_GET, 'idmappa', FILTER_SANITIZE_NUMBER_INT);

$sql = 'SELECT * FROM ca3_mappe WHERE IDMAPPA = '.$idmappa;
$dati = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($dati);
$nominativo = trova_titolare($row['IDNUCLEO']);
$centro = trova_centro($row['IDCENTRO']);
$data = ctod($row['DATA']);

$aassi[1] = 'Risorse economiche';
$aassi[2] = 'Situazione lavorativa';
$aassi[3] = "Istruzione - Abilita'";
$aassi[5] = 'Relazioni familiari';
$aassi[4] = 'Inclusione e partecipazione alla vita sociale';
$aassi[7] = 'Salute e benessere psicofisico';
$aassi[6] = 'Situazione abitativa';
$aassi[8] = 'Diritti fondamentali e di cittadinanza';


$titles=array('RISORSE ECONOMICHE','SITUAZIONE LAVORATIVA','ISTRUZIONE E ABILITA\'','RELAZIONI FAMILIARI','INCLUSIONE E PARTECIPAZIONE ALLA VITA SOCIALE','SALUTE E BENESSERE PSICOFISICO','SITUAZIONE ABITATIVA','DIRITTI FONDAMENTALI E DI CITTADINANZA');
$valori=array($row['INDICE1'], $row['INDICE2'], $row['INDICE3'], $row['INDICE5'], $row['INDICE4'], $row['INDICE7'], $row['INDICE6'], $row['INDICE8']);

// generazione immagine grafico
require_once ('jpgraph/jpgraph.php');
require_once ('jpgraph/jpgraph_radar.php');

$graph = new RadarGraph (800,500);

$graph->title->Set("MAPPA DI VULNERABILITA' SOCIALE DEL SISTEMA FAMILIARE");
//$graph->title->SetFont(FF_VERDANA,FS_NORMAL,12);

$graph->SetTitles($titles);
$graph->SetCenter(0.5,0.5);
$graph->HideTickMarks();
$graph->SetColor('lightgreen@0.5');
$graph->axis->SetColor('darkgray');
$graph->grid->SetColor('darkgray');
$graph->grid->Show();
//$graph->SetScale('lin',0,3,0,3);

//$graph->axis->title->SetFont(FF_ARIAL,FS_NORMAL,10);
$graph->axis->title->SetMargin(5);
$graph->SetGridDepth(DEPTH_BACK);
$graph->SetSize(0.6);

$plot = new RadarPlot($valori);
$plot->SetColor('red@0.2');
$plot->SetLineWeight(1);
$plot->SetFillColor('blue@0.7');

$plot->mark->SetType(MARK_IMG_SBALL,'red');

$graph->Add($plot);
$graph->Stroke('nstft/immagine.png');
// fine generazione immagine grafico

// inizio pdf
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	$pdf=new FPDF();
	//$pdf->Open();

	$pdf->SetFillColor(220,220,220);         
	$pdf->SetTopMargin(20); 
	$pdf->SetLeftMargin(20); 
	$pdf->SetRightMargin(20); 

	$pdf->AddPage();

	$pdf->SetFont('arial','',12);
	$pdf->Cell(0,8,'Persona/famiglia : '.$nominativo,0,1);
	$pdf->MultiCell(0,5,'Centro di Ascolto : '.$centro);
	$pdf->Ln(5);
	
	$pdf->SetFont('arial','',10);

	$pdf->Cell(70,5,'DATA',1,0); $pdf->Cell(30,5,$data,1,1,'C');
	foreach ($aassi as $key => $val) { $pdf->Cell(70,5,$val,1,0); $pdf->Cell(30,5,$row['INDICE'.$key],1,1,'C'); }

	$pdf->Image('nstft/immagine.png',20,95,170);
	
	$pdf->Output();
	exit();

// fine pdf 

?>