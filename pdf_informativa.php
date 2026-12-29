<?php  
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$gdpr_titolare = '_________________________________________';
$indirizzo = '_________________________________________';
$email = '_________________________________________';

$idcentro = $_SESSION['idcentroop'];
$sql = 'SELECT GDPR_TITOLARE, INDIRIZZO, EMAIL, NOME, CITTA FROM ca2_centri WHERE IDCENTRO = '.$idcentro;
$dati = mysqli_query($conn, $sql); 
$row = mysqli_fetch_row($dati); 
if (strlen($row[0]) > 0) { $gdpr_titolare = $row[0]; }
if (strlen($row[1]) > 0) { $indirizzo = $row[4].' '.$row[1]; }
if (strlen($row[2]) > 0) { $email = $row[2]; } 
$nomecentro = $row[3];

$nominativo = '______________________________________________'; $oa = 'o/a';   

    $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT);
	$sql = 'SELECT t1.NOMINATIVO, t1.SESSO FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.TIPOFAM like "T" AND t2.IDNUCLEO = '.$idnucleo;
	$dati = mysqli_query($conn, $sql); 
	$row = mysqli_fetch_row($dati); 
	$nominativo = $row[0];
	if ($row[1] == 'M') { $oa = 'o';}
	if ($row[1] == 'F') { $oa = 'a';}

   
define('FPDF_FONTPATH','font/');
require('fpdf.php');
class PDF extends FPDF
{
// Page header

// Page footer
function Footer()
{
    global $nomecentro;
	//$this->SetLineWidth(0.5);
    //$this->SetDrawColor(243, 175, 111);
    // Position at 1.5 cm from bottom
    $this->SetY(-10);
	// pié pagina
	$this->SetFont('arial','I',9);
	$this->Cell(0,4,$nomecentro.' - Informativa privacy - Pag. '.$this->PageNo().' di {nb}',0,1,'R');
	// fine pié pagina
	
}
}

$pdf = new PDF();
$pdf->AliasNbPages();
//$pdf->Open();

$pdf->SetFillColor(220,220,220);         
$pdf->SetTopMargin(15); 
$pdf->SetLeftMargin(10); 
$pdf->SetRightMargin(10); 
//$pdf->SetAutoPageBreak(on,15);

$pdf->AddPage();
$pdf->SetFont('arial','B',11);

$pdf->MultiCell(0,6,"Informativa sul trattamento dei dati personali ai sensi dell'art. 13 del Regolamento UE 679/2016",0,'C');

$pdf->Ln(5);
$pdf->SetFont('arial','',9);

$capoverso = utf8_decode($gdpr_titolare." in qualità di Titolare del trattamento (d'ora in avanti anche: \"Titolare\") ai sensi del Regolamento UE 679/2016 (d'ora in avanti: \"GDPR\") e del D.lgs. 196/2003 e ss.mm. (d'ora in avanti \"Codice Privacy\"), fornisce la presente informativa agli utenti quale parte integrante del rapporto con il Titolare.");

$pdf->MultiCell(0,4,$capoverso,0,'J');

$capoverso = utf8_decode("Il trattamento dei Suoi dati personali sarà improntato ai principi di correttezza, liceità, trasparenza, limitazione delle finalità e della conservazione, minimizzazione ed esattezza, integrità e riservatezza, in accordo alle disposizioni legislative del GDPR e del Codice Privacy vigenti. 

Per trattamento di dati personali intendiamo qualsiasi operazione o insieme di operazioni, compiute con o senza l'ausilio di processi automatizzati e applicate a dati personali o insiemi di dati personali, come la raccolta, la registrazione, l'organizzazione, la strutturazione, la conservazione, l'adattamento o la modifica, l'estrazione,la consultazione, l'uso, la comunicazione mediante trasmissione, diffusione o qualsiasi altra forma di messa a disposizione, il raffronto o l'interconnessione, la limitazione, la cancellazione o la distruzione, così come definito all'art. 4.2 del GDPR.
");
$pdf->Cell(0,4,"---",0,1,'C');
$pdf->MultiCell(0,4,$capoverso,0,'J');

// pagina 2
$pdf->Ln(2);
$pdf->SetFont('arial','B',9);
$pdf->Cell(0,4,'1. QUALI DATI TRATTIAMO',0,1);
$capoverso = utf8_decode("I dati personali oggetto di trattamento potranno essere costituiti da qualsiasi informazione riguardante la Sua persona idonea a renderla identificata o identificabile, come il nome, un numero di identificazione, dati relativi all'indirizzo, a un identificativo online o a uno o più elementi caratteristici della Sua identità, a seconda del tipo di servizi richiesti, comprese  immagini fotografiche o video e da qualsiasi altra informazione fornita (di seguito solo \"dati personali\"). Inoltre, alla luce dell'attività assistenziale da noi svolta, tratteremo anche i dati relativi alla Sua salute e quelli, più in generale, rientranti nel novero dei Dati Particolari di cui all'articolo 9 del GDPR.");
$pdf->SetFont('arial','',9);
$pdf->MultiCell(0,4,$capoverso,0,'J');

$pdf->Ln(2);
$pdf->Cell(0,4,'I dati personali trattati nel Rapporto assistenziale sono i seguenti:',0,1);
$pdf->SetFont('arial','B',9);
$pdf->Ln(2);
$pdf->Cell(0,4,'a. Dati forniti volontariamente da Lei - Dati Particolari',0,1);
$capoverso = utf8_decode("La presente Informativa si intende resa per il trattamento dei dati personali che La riguardano, dati da Lei direttamente forniti nonché dati occasionalmente provenienti da terzi (ed es. Cessione del quinto dello stipendio, comunicazioni relative ad assegni famigliari e detrazioni fiscali ecc.). Tali dati, potranno comprendere altresì quelli rientranti nel novero delle categorie particolari di dati personali di cui all'art. 9 del GDPR (ad esempio, dati riferiti all'origine razziale o etnica, alle opinioni politiche, alle convinzioni religiose o filosofiche, all'appartenenza sindacale, alla vita/orientamento sessuale nonché dati genetici, dati biometrici o dati relativi al Suo stato di salute) Nello specifico, il Titolare potrà trattare in conformità con il GDPR dati relativi al suo stato di salute, convinzioni religiose, genetici e biometrici se in presenza di una delle condizioni di cui all'art. 9.2 GDPR.

A tal proposito, La invitiamo a fornirci il Suo espresso consenso.

Non verranno trattati dati personali relativi a condanne penali e a reati o a connesse misure di sicurezza in assenza di specifiche autorizzazioni derivanti da una norma di legge o, nei casi previsti dalla legge, di regolamento. Tuttavia in taluni casi per erogare il servizio o la prestazione potrà essere necessario raccogliere e trattare dati che indirettamente potrebbero fornire indicazioni generiche di una situazione di detenzione o di applicazione di una pena (ad es. il domicilio presso un istituto di pena)");
$pdf->SetFont('arial','',9);
$pdf->MultiCell(0,4,$capoverso,0,'J');

$pdf->SetFont('arial','B',9);
$pdf->Ln(2);
$pdf->Cell(0,4,'b. Dati di terzi forniti volontariamente da Lei',0,1);
$capoverso = utf8_decode("Nell'ambito dell'esecuzione del Rapporto assistenziale potrebbe verificarsi un trattamento di dati personali di terzi soggetti,( ad esempio familiari, conviventi, ecc.) da Lei comunicati al Titolare.

In tal caso Lei si assume tutti gli obblighi e le responsabilità di legge quale autonomo titolare del trattamento di tali dati e pertanto espressamente scarica da qualsiasi responsabilità il Centro di Ascolto con riferimento ad eventuali contestazioni o pretese da parte dei soggetti di cui Lei ha comunicato i dati.");
$pdf->SetFont('arial','',9);
$pdf->MultiCell(0,4,$capoverso,0,'J');

$pdf->Ln(2);
$pdf->SetFont('arial','B',9);
$pdf->Cell(0,4,"2. PER QUALE MOTIVO TRATTIAMO I SUOI DATI - FINALITA' DEL TRATTAMENTO",0,1);
$capoverso = utf8_decode("I Suoi dati personali verranno trattati per le seguenti finalità, ove applicabili:

2.1. consentire l'espletamento delle prestazioni e l'erogazione dei servizi forniti dal Titolare;

2.2. riscontrare specifiche richieste rivolte, anche telefonicamente, al Titolare;

2.3. adempiere ad eventuali obblighi previsti dalle leggi vigenti, da regolamenti o dalla normativa comunitaria, o soddisfare richieste provenienti dalle autorità;

2.4. esercitare i diritti del Titolare;

2.5 adempiere ad obblighi contrattuali o precontrattuali derivanti dai rapporti con Lei in essere.

I Suoi dati personali, anche rientranti tra quelli “particolari” (quali, ad esempio, i dati relativi al Suo orientamento religioso o filosofico o al Suo stato di salute), saranno trattati con il supporto di mezzi informatici, cartacei o telematici. Specifiche misure di sicurezza sono osservate per prevenire la perdita dei dati, usi illeciti o non corretti ed accessi non autorizzati.");
$pdf->SetFont('arial','',9);
$pdf->MultiCell(0,4,$capoverso,0,'J');

$pdf->AddPage();
$pdf->Ln(2);
$pdf->SetFont('arial','B',9);
$pdf->Cell(0,4,'3. BASE LEGALE E NATURA OBBLIGATORIA O FACOLTATIVA DEL TRATTAMENTO',0,1);
$capoverso = utf8_decode("La base legale del trattamento di dati personali per le finalità di cui alla sezione 2.1 e 2.2 e 2.5. è la necessità di dare esecuzione ad un contratto di cui l'interessato è parte o all'esecuzione di misure precontrattuali adottate su richiesta dello stesso (art.6,1 lett.b GDPR), in quanto i trattamenti sono necessari all'erogazione dei servizi e delle prestazioni. Il conferimento dei dati personali per queste finalità è facoltativo, ma l'eventuale mancato conferimento comporterebbe l'impossibilità di attivare i servizi richiesti.

La base legale per la finalità di cui alla sezione 2.3 è l'adempimento di un obbligo legale ('art. 6,1 lett.c GDPR) Una volta conferiti i dati personali, infatti, il trattamento è necessario per adempiere ad obblighi di legge a cui il Titolare è soggetto.

La base legale per la finalità di cui alla sezione 2.4 è l' accertamento, l'esercizio o la difesa di un diritto in sede giudiziaria (perseguimento del legittimo interesse del titolare (art. 6,1, lett.f GDPR ). Una volta conferiti i dati personali  tale trattamento è necessario  quando ne ricorra l'esigenza.

Per quanto riguarda il conferimento di Dati Particolari, laddove richiesto, il trattamento ha base giuridica nel Suo consenso ai sensi dell'art. 9,2, lett.a GDPR. Il mancato conferimento di tali dati comporta l'impossibilità di fruire delle prestazioni richieste e una volta conferiti, il trattamento è necessario per adempiere ad obblighi di legge a cui il Titolare fosse soggetto. Il consenso può sempre essere revocato.
");
$pdf->SetFont('arial','',9);
$pdf->MultiCell(0,4,$capoverso,0,'J');

$pdf->Ln(4);
$pdf->SetFont('arial','B',9);
$pdf->Cell(0,4,'4. DESTINATARI DEI DATI PERSONALI',0,1);
$capoverso = utf8_decode("I Suoi dati personali potranno essere condivisi, per le finalità di cui alla sezione 3 della presente Informativa, con:

4.1. soggetti che agiscono tipicamente in qualità di responsabili del trattamento (quali ad esempio: soggetti che prestano attività di assistenza e consulenza in materia contabile, amministrativa, legale, tributaria e finanziaria o altro tipo di consulenza; soggetti delegati a svolgere attività di manutenzione tecnica o informatica, tra gli altri sul sistema gestionale Matriosca)

4.2 soggetti che hanno necessità di accedere ai dati per finalità ausiliare al rapporto di assistenza intercorrente tra il Titolare e gli interessati, nei limiti strettamente necessari per svolgere i compiti ausiliari loro affidati, e che rivestono la qualifica di autonomi titolari del trattamento (quali a titolo puramente esemplificativo: medici, psicologi, ASL, uffici comunali, servizi sociali, pubbliche autorità, parrocchie,fondazioni e/o onlus che collaborano con il Titolare, banche, ecc.);

4.3. soggetti, enti od autorità a cui sia obbligatorio comunicare i Suoi dati personali in forza di disposizioni di legge o di ordini delle autorità;

4.4. persone fisiche autorizzate dal Titolare al trattamento di dati personali, necessario a svolgere attività strettamente correlate all'erogazione dei servizi, che si siano impegnate alla riservatezza o abbiano un adeguato obbligo legale di riservatezza e che garantiscano il trattamento dei dati in conformità al GDPR.");
$pdf->SetFont('arial','',9);
$pdf->MultiCell(0,4,$capoverso,0,'J');

$pdf->Ln(4);
$pdf->SetFont('arial','B',9);
$pdf->Cell(0,4,'5. TRASFERIMENTI DEI DATI PERSONALI',0,1);
$capoverso = utf8_decode("I dati Personali sono conservati su server ubicati all'interno dell'Unione Europea. Resta in ogni caso inteso che il Titolare, ove si rendesse necessario avrà facoltà di spostare i server anche al di fuori dello Spazio Economico Europeo, ma. detto trasferimento avverrà in conformità alla normativa applicabile. Maggiori informazioni sono disponibili inviando una richiesta scritta al Titolare ai recapiti indicati nella sezione \"Contatti\" di questa informativa.");
$pdf->SetFont('arial','',9);
$pdf->MultiCell(0,4,$capoverso,0,'J');

$pdf->Ln(4);
$pdf->SetFont('arial','B',9);
$pdf->Cell(0,4,'6. CONSERVAZIONE DEI DATI PERSONALI',0,1);
$capoverso = utf8_decode("I dati personali trattati per le finalità di cui alla sezione 3 saranno conservati per il tempo strettamente necessario a raggiungere quelle stesse finalità e per tutta la durata dell'erogazione delle prestazioni da parte del Titolare, nonché, trattandosi di trattamenti svolti per la fornitura di servizi, sino al periodo di tempo previsto e ammesso dalla normativa Italiana a tutela degli interessi e del diritto di difesa del Titolare con riferimento ai termini di prescrizione.

Maggiori informazioni in merito possono essere richieste inviando una richiesta scritta al Titolare ai recapiti indicati nella sezione \"Contatti\" di questa informativa.");
$pdf->SetFont('arial','',9);
$pdf->MultiCell(0,4,$capoverso,0,'J'); 

$pdf->Ln(4);
$pdf->SetFont('arial','B',9);
$pdf->Cell(0,4,"7. DIRITTI DELL'INTERESSATO",0,1);
$capoverso = utf8_decode("Nella Sua qualità di Interessato, ai sensi degli artt. 15 e ss. del GDPR, Lei ha il diritto di chiedere al Titolare del trattamento l'accesso ai suoi dati personali e la rettifica o la cancellazione degli stessi o la limitazione del trattamento che la riguarda o di opporsi al loro trattamento, oltre, se applicabile,  al diritto alla portabilità dei dati stessi e al diritto di opporsi al trattamento automatizzato, compresa la profilazione.

Le richieste vanno rivolte per iscritto al Titolare ai recapiti indicati nella sezione \"Contatti\" di questa informativa.

In ogni caso Lei ha sempre diritto di proporre reclamo all'autorità di controllo competente (Garante  per la protezione dei dati personali), ai sensi dell'art. 77 del GDPR, qualora ritenga che il trattamento dei Suoi dati sia contrario alla normativa in vigore.");
$pdf->SetFont('arial','',9);
$pdf->MultiCell(0,4,$capoverso,0,'J'); 

$pdf->AddPage();
$pdf->SetFont('arial','B',11);
$pdf->Cell(0,6,"8. CONTATTI",0,1);
$pdf->SetFont('arial','',11);
$pdf->Cell(0,6,utf8_decode("Per esercitare i diritti di cui sopra o per qualunque altra richiesta può scrivere a:"),0,1);
$pdf->Ln(3);
//$pdf->Cell(0,6,utf8_decode("Titolare del trattamento: ".$gdpr_titolare),0,1);
$pdf->Cell(0,6,"Titolare del trattamento: ",0,1);
$pdf->Cell(0,6,utf8_decode($gdpr_titolare),0,1);
$pdf->Ln(3);
$pdf->Cell(0,6,"Indirizzo: ".$indirizzo,0,1);
$pdf->Ln(3);
$pdf->Cell(0,6,"email: ".$email,0,1);
$pdf->Ln(10);

$pdf->SetFont('arial','B',11);
$pdf->Ln(8);
$pdf->Cell(0,6,"Consenso al trattamento dei dati personali",0,1,'C');
$pdf->Ln(10);
$pdf->SetFont('arial','',11);
$pdf->MultiCell(0,6,utf8_decode("Letta l'Informativa di cui sopra, io sottoscritt".$oa." ".$nominativo.", con riferimento ai dati particolari di cui all'art. 9 GDPR, quali titolo esemplificativo, lo stato di salute e l'orientamento religioso, per le finalità indicate alla sezione 2.1 e 2.2 e 2.5 dell'informativa"),0,1);
$pdf->Ln(7);
$pdf->Cell(0,6,"[  ]  do il consenso     [  ]  nego il consenso",0,1,'C');
$pdf->Ln(7);
$pdf->Cell(0,6,"al trattamento di tali dati.",0,1);
$pdf->Ln(8);
$pdf->Cell(80,5,"Data _____________________________",0,0); 
$pdf->Cell(10,5,"",0,0); 
$pdf->Cell(80,5,"L'Interessato _____________________________",0,1); 

$pdf->Output();
exit();

?> 