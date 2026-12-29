<?php // content="text/plain; charset=utf-8"
require_once ('jpgraph/jpgraph.php');
require_once ('jpgraph/jpgraph_radar.php');

/*
$titles=array('RISORSE FINANZIARIE','LAVORO','ISTRUZIONE','INTEGRAZIONE SOCIALE','FAMIGLIA DI ORIGINE','SITUAZIONE ABITATIVA','SALUTE','DIRITTI DI CITTADINANZA');
$data=array($_GET['v1'], $_GET['v2'], $_GET['v3'], $_GET['v4'], $_GET['v5'], $_GET['v6'], $_GET['v7'], $_GET['v8']);
*/
$titles=array('RISORSE ECONOMICHE','SITUAZIONE LAVORATIVA','ISTRUZIONE E ABILITA\'','RELAZIONI FAMILIARI','INCLUSIONE E PARTECIPAZIONE ALLA VITA SOCIALE','SALUTE E BENESSERE PSICOFISICO','SITUAZIONE ABITATIVA','DIRITTI FONDAMENTALI E DI CITTADINANZA');
$data=array($_GET['v1'], $_GET['v2'], $_GET['v3'], $_GET['v5'], $_GET['v4'], $_GET['v7'], $_GET['v6'], $_GET['v8']);
$graph = new RadarGraph (700,500);

$graph->title->Set("MAPPA DI VULNERABILITA' SOCIALE DEL SISTEMA FAMILIARE");
//$graph->title->SetFont(FF_VERDANA,FS_NORMAL,12);

$graph->SetTitles($titles);
$graph->SetCenter(0.5,0.5);
$graph->HideTickMarks();
$graph->SetColor('lightgreen@0.5');
$graph->axis->SetColor('darkgray');
$graph->grid->SetColor('darkgray');
$graph->grid->Show();

//$graph->axis->title->SetFont(FF_ARIAL,FS_NORMAL,10);
$graph->axis->title->SetMargin(5);
$graph->SetGridDepth(DEPTH_BACK);
$graph->SetSize(0.6);

$plot = new RadarPlot($data);
$plot->SetColor('red@0.2');
$plot->SetLineWeight(1);
$plot->SetFillColor('blue@0.7');

$plot->mark->SetType(MARK_IMG_SBALL,'red');

$graph->Add($plot);
$graph->Stroke();

// Default is PNG so use ".png" as suffix
//$fileName = "/tmp/imagefile.png";
//$graph->img->Stream($fileName);

?>

