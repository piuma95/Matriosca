<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/functions.inc.php"); 

$azione = 'richiesta';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
$item = '1';
if (isset($_POST['item'])) { $item = filter_input (INPUT_POST, 'item', FILTER_SANITIZE_NUMBER_INT); }
$anno = date('Y');
if (isset($_GET['anno'])) { $anno = filter_input (INPUT_GET, 'anno', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['anno'])) { $anno = filter_input (INPUT_POST, 'anno', FILTER_SANITIZE_NUMBER_INT); }

$intpagina = 'FSE Elenco fascicoli';

$idcentro = $_SESSION['idcentroop'];

$aitem = array();
$aitem['1'] = 'Tutti i titolari di scheda in carico al CdA';
// verifica utilizzo applicazione Emporio
$sql = 'SELECT IDCENTRO FROM '.$db_emp.'.emp_centri_rospo WHERE IDROSPO_ASCOLTO = '.$idcentro;
$dati = mysqli_query($conn, $sql);
if (mysqli_num_rows($dati) > 0)
   { $aitem['2'] = 'Passaggi Emporio Alimentare'; }
// verifica servizi Matriosca
$sql = 'SELECT IDSERVIZIO, NOME FROM ca3_servizi WHERE IDCENTRO = '.$idcentro.' AND TIPO like "BEN13"';
$dati = mysqli_query($conn, $sql);
if (mysqli_num_rows($dati) > 0)
   { while ($row = mysqli_fetch_row($dati)) { $aitem[$row[0]] = 'Passaggi '.$row[1]; } }
$sql = 'SELECT IDSERVIZIO, NOME FROM ca3_servizi WHERE IDCENTRO = '.$idcentro.' AND TIPO like "BEN11"';
$dati = mysqli_query($conn, $sql);
if (mysqli_num_rows($dati) > 0)
   { while ($row = mysqli_fetch_row($dati)) { $aitem[$row[0]] = 'Passaggi '.$row[1]; } }
$sql = 'SELECT IDSERVIZIO, NOME FROM ca3_servizi WHERE IDCENTRO = '.$idcentro.' AND TIPO like "BEN07"';
$dati = mysqli_query($conn, $sql);
if (mysqli_num_rows($dati) > 0)
   { while ($row = mysqli_fetch_row($dati)) { $aitem[$row[0]] = 'Passaggi '.$row[1]; } }


if ($azione == 'richiesta')
   {
	$output = '';
	$output .= '<form method="post" action="?azione=estrazione" name="info" target="_new">';
	$output .= '<table border="0" cellpadding="8" width="70%" style="border: solid;">';

	$output .= '<tr>';
	$output .= '<td style="width: 25%; border: solid thin; background-color: #ddd; vertical-align: top;"><b>Tipo selezione :</b></td>';
	$output .= '<td style="width: 75%; border: solid thin;">';
	foreach ($aitem as $key => $val)
	 {
	  $str = ''; if ($key == '1') { $str = 'checked'; }
	  $output .= '<input type="radio" name="item" value="'.$key.'" '.$str.'> '.$val.'<br>';
	 }
	$output .= '</td>';
	$output .= '</tr>';                      

	$output .= '<tr>';
	$output .= '<td style="border: solid thin; background-color: #ddd;"><b>Periodo :</b></td>';
	$output .= '<td style="border: solid thin;">anno ';
	$output .= '<select name="anno" onChange="document.info.submit()">';
	//$output .= '<option></option>';
	for ($a=date('Y');$a>=date('Y')-1;$a--)
	    { 
		 $str = ''; if ($anno == $a) { $str = 'selected'; }
		 $output .= '<option '.$str.'>'.$a.'</option>'; 
		}
	$output .= '</select>';
	$output .= '</td>';
	$output .= '</tr>';                     

	$output .= '<tr>';
	$output .= '<td style="border: solid thin;" colspan="2">';
	$output .= '<input type="submit" value="Procedi" name="procedi">';
	$output .= '</td>';
	$output .= '</tr>';                      

	$output .= '</table>';
	$output .= '</form>';
   }	

if ($azione == 'estrazione')
   {

	$acsv_ba = array("CodiceFascicolo", "ReferenteEsentato", "DataPresaInCarico", "DataRiferimentoModifica", "NomeReferenteNucleoFamiliare", "CognomeReferenteNucleoFamiliare", "CodiceFiscaleReferenteNucleo",	"PaeseDiNascitaReferenteNucleoFamiliare",	"ComuneDiNascitaReferenteNucleoFamiliare",	"DataDiNascitaReferenteNucleoFamiliare",	"SessoReferenteNucleoFamiliare",	"CentenarioReferenteNucleoFamiliare",	"TipologiaDiSupporto",	"TotaleDonne", "TotaleUomini", "TotaleMinore18", "Totale18-29", "Totale30-64", "TotaleMaggiore64", "TotaleStranieriMinoranze", "TotaleDisabili", "TotaleCittadiniPaesiTerzi", "TotaleSenzaTetto", "CondizioniPresaincaricoFascicoloSociale", "StatoFascicolo", "Motivazione", "Import", "DataFinePresaInCarico");

	$aidnucleo = array(); $tipologia_supporto = '';
	$out = '<html><body>'; 
	$out .= '<table>';
	$out .= '<tr>';
	foreach ($acsv_ba as $val)
	 { $out .= '<td style="font-weight: bold; border: solid thin;">'.$val.'</td>'; }
	$out .= '</tr>';

    if ($item == 1) // TUTTI I TITOLARI IN CARICO
	   {
		$sql = 'SELECT a1.IDNUCLEO FROM ca2_anag_dett as a1 INNER JOIN ca3_nucleo as a2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a3 USING(IDANAG) WHERE a1.IDCENTRO = '.$idcentro.' AND a2.TIPOFAM like "T" AND a1.IN_CARICO <= "'.$anno.'1231" AND (a1.IN_CARICO_FINE like "" OR a1.IN_CARICO_FINE IS NULL OR a1.IN_CARICO_FINE >= "'.$anno.'1231") ORDER BY a3.NOMINATIVO'; 
	   }
    if ($item == 2) // APPLICAZIONE EMPORIO
	   {
		$sql = 'SELECT DISTINCT(t1.IDNUCLEO), a3.NOMINATIVO FROM '.$db_emp.'.emp_spese as t1 INNER JOIN '.$db_emp.'.emp_centri_rospo as t2 USING(IDCENTRO) INNER JOIN '.$db_asc.'.ca3_nucleo as a2 USING(IDNUCLEO) INNER JOIN '.$db_asc.'.ca3_anagrafe as a3 USING(IDANAG) WHERE t2.IDROSPO_ASCOLTO = '.$idcentro.' AND t1.DATA like "'.$anno.'%" AND a2.TIPOFAM like "T" ORDER BY a3.NOMINATIVO'; 
	   }
    if ($item > 2) // servizi Matriosca
	   {
		$sql = 'SELECT DISTINCT(a1.IDNUCLEO), a3.NOMINATIVO FROM ca3_servizi_gg_'.$anno.' as a1 INNER JOIN ca3_nucleo as a2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a3 ON a2.IDANAG=a3.IDANAG WHERE a1.IDSERVIZIO = '.$item.' AND a2.TIPOFAM like "T" AND a1.DATA like "'.$anno.'%" ORDER BY a3.NOMINATIVO'; 
	   }

	$dati = mysqli_query($conn,$sql);
	while ($row = mysqli_fetch_row($dati)) { $aidnucleo[] = $row[0]; }
		   
	//print_r($aidanag_cf); exit;
	foreach ($aidnucleo as $idnucleo)
	 {
	  $sql2 = 'SELECT IN_CARICO, NUMFEAD, IN_CARICO_FINE FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
	  $dati2 = mysqli_query($conn,$sql2);
	  $row2 = mysqli_fetch_row($dati2);
	  $in_carico = ctod($row2[0]); $in_carico_fine = ''; if ($row2[2]) { $in_carico_fine = ctod($row2[2]); }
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
	  $out .= '<td style="border: solid thin;">'.$in_carico_fine.'</td>'; // data fine presa in carico
	  $out .= '</tr>';	 
	 } 
	$out .= '</table>';
	$out .= '</body></html>'; 
	   
	$nomefile = 'banco_alimentare_'.date('Ymd').'.xls'; 
	header('Content-Type: ms-excel/application');
	header('Content-Disposition:  attachment; filename='.$nomefile);

	echo $out;
	exit();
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
			$nshow = 6;
			INCLUDE('include/sommario_0'.$_SESSION['livop'].'.inc.php'); 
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
                        <span>
						Copyright &copy; Osservatorio Regionale Caritas 2026
						<br>Responsabile : Antonella Di Fabio <a href="mailto:antonella.difabio@hotmail.it">antonella.difabio@hotmail.it</a>
						<br>Sviluppo e aiuto tecnico : Massimo Marighella <a href="mailto:massimo.marighella@gmail.com">massimo.marighella@gmail.com</a>
						</span>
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