<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Pagina introduzione';

if ($_SESSION['livop'] > 2 AND $_SESSION['livop'] < 6)
   {
	// elaborazione aiuti
	$anno = date('Y'); if (isset($_POST['anno'])) { $anno = $_POST['anno']; } 
	$anno1 = date('Y'); $anno2 = $anno1 - 1; $idcentro = $_SESSION['idcentroop'];
	$aaiuti = array(); $aaiuti[$anno1] = 0; $aaiuti[$anno2] = 0; 
	$sql = 'SELECT count(*) FROM ca3_incontri_new_'.$anno1.' WHERE IDCENTRO = '.$idcentro; 
	$dati = mysqli_query($conn, $sql);
	if (mysqli_num_rows($dati) > 0) { $row = mysqli_fetch_row($dati); $aaiuti[$anno1] = $row[0]; }
	$sql = 'SELECT count(*) FROM ca3_incontri_new_'.$anno2.' WHERE IDCENTRO = '.$idcentro; 
	$dati = mysqli_query($conn, $sql);
	if (mysqli_num_rows($dati) > 0) { $row = mysqli_fetch_row($dati); $aaiuti[$anno2] = $row[0]; }
	// nazionalità e età
	$stranieri = 0; $italiani = 0; $aeta = array(); $aeta['A'] = 0; $aeta['B'] = 0; $aeta['C'] = 0; $aeta['D'] = 0; $aeta['E'] = 0; 
	$aminori = array(); $minori = 0; $aanziani = array(); $anziani = 0; $femmine = 0; $maschi = 0;
	$sql = 'SELECT t3.CCAT, t3.DTNASC, t2.TIPOFAM, t1.IDNUCLEO, t3.SESSO FROM ca3_incontri_new_'.$anno.' as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as t3 USING(IDANAG) WHERE t1.IDCENTRO = '.$idcentro; 
	$dati = mysqli_query($conn, $sql);
	if (mysqli_num_rows($dati) > 0) 
	   {
        while ($row = mysqli_fetch_row($dati))
		 {
		  if ($row[2] == 'T') // conteggio sul titolare
		     {
			  if ($row[0])
				 {
				  if (substr($row[0],0,1) == 'Z') { $stranieri++; }
				  if (substr($row[0],0,1) != 'Z') { $italiani++; }
				 }
			  if ($row[1])
				 {
				  $annonasc = substr($row[1],0,4); 
				  $eta = $anno - $annonasc;
				  if ($eta < 25) { $aeta['A']++; }
				  if ($eta >= 25 AND $eta <= 45) { $aeta['B']++; }
				  if ($eta >= 46 AND $eta <= 60) { $aeta['C']++; }
				  if ($eta >= 61 AND $eta <= 75) { $aeta['D']++; }
				  if ($eta > 75) { $aeta['E']++; $aanziani[] = $row[3]; }
				 }
			  if ($row[4] == 'F') { $femmine++; }
			  if ($row[4] == 'M') { $maschi++; }
			 }
		  else // conteggio componenti e minori in famiglia
		     {
			  if ($row[1])
				 {
				  $annonasc = substr($row[1],0,4); 
				  $eta = $anno - $annonasc;
				  if ($eta < 18) { $aminori[] = $row[3]; }
				  if ($eta > 75) { $aanziani[] = $row[3]; }
				 }
			  $aminori2 = array_unique($aminori);
			  $minori = count($aminori2);
			  $aanziani2 = array_unique($aanziani);
			  $anziani = count($aanziani2);
			 }
		 }
	   }

	$output2 = '';
	
	$output2 .= '<div class="card shadow mb-4">';
	$output2 .= '<div class="card-header py-3">';
	$output2 .= '<form name="info" action="?" method="post">';
	$output2 .= '<h6 class="m-0 font-weight-bold text-primary">';
	$output2 .= 'Vuoi visualizzare un elenco delle famiglie aiutate dal Centro?';
	for ($a=$anno1;$a>=$anno2;$a--)
	    {
		 $str = ''; if ($a == $anno) { $str = 'checked'; }
		 $output2 .= '<span style="margin-left: 40px;">';
		 $output2 .= '<input type="radio" name="anno" value="'.$a.'" '.$str.' onClick="document.info.submit()">&nbsp;&nbsp;';
		 $output2 .= 'nel '.$a.'<span style="color: red; font-weight: bold;">&nbsp;&nbsp;['.$aaiuti[$a].']';
		 $output2 .= '</span>';
		}
	$output2 .= '</h6>';
	$output2 .= '</form>';
	$output2 .= '</div>';
	$output2 .= '<div class="card-body">';
	$output2 .= '<form action="sel_dati_anagrafici.php?azione=elenco" method="post">';
	$output2 .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
	$output2 .= '<input type="hidden" name="anno" value="'.$anno.'">';

	$output2 .= '<table style="width: 100%; border: solid;" cellpadding="6">';
	$output2 .= '<tr style="border-bottom: solid;">';
	$output2 .= '<td style="width: 20%; border-left: solid; background-color: #ddd;">Nazionalit&agrave; titolare</td>';
		 $output2 .= '<td style="width: 15%;">';
		 $output2 .= '<input type="radio" name="naz" value="straniera">&nbsp;&nbsp;';
		 $output2 .= 'Straniera<span style="color: red; font-weight: bold;">&nbsp;&nbsp;['.$stranieri.']';
		 $output2 .= '</td>';
		 $output2 .= '<td style="width: 15%;">';
		 $output2 .= '<input type="radio" name="naz" value="italiana">&nbsp;&nbsp;';
		 $output2 .= 'Italiana<span style="color: red; font-weight: bold;">&nbsp;&nbsp;['.$italiani.']';
		 $output2 .= '</td>';
	$output2 .= '<td style="width: 20%; border-left: solid; background-color: #ddd;">Genere titolare</td>';
		 $output2 .= '<td style="width: 15%;">';
		 $output2 .= '<input type="radio" name="sesso" value="F">&nbsp;&nbsp;';
		 $output2 .= 'Femmina<span style="color: red; font-weight: bold;">&nbsp;&nbsp;['.$femmine.']';
		 $output2 .= '</td>';
		 $output2 .= '<td style="width: 15%;">';
		 $output2 .= '<input type="radio" name="sesso" value="M">&nbsp;&nbsp;';
		 $output2 .= 'Maschio<span style="color: red; font-weight: bold;">&nbsp;&nbsp;['.$maschi.']';
		 $output2 .= '</td>';
	$output2 .= '</tr>';
	$output2 .= '<tr style="border-bottom: solid;">';
	$output2 .= '<td style=" background-color: #ddd;">Fascia et&agrave; titolare</td>';
	$output2 .= '<td style=""><input type="radio" name="fascia" value="A">&nbsp;&nbsp;18 - 24<span style="color: red; font-weight: bold;">&nbsp;&nbsp;['.$aeta['A'].']</td>';
	$output2 .= '<td style=""><input type="radio" name="fascia" value="B">&nbsp;&nbsp;25 - 45<span style="color: red; font-weight: bold;">&nbsp;&nbsp;['.$aeta['B'].']</td>';
	$output2 .= '<td style=""><input type="radio" name="fascia" value="C">&nbsp;&nbsp;46 - 60<span style="color: red; font-weight: bold;">&nbsp;&nbsp;['.$aeta['C'].']</td>';
	$output2 .= '<td style=""><input type="radio" name="fascia" value="D">&nbsp;&nbsp;61 - 75<span style="color: red; font-weight: bold;">&nbsp;&nbsp;['.$aeta['D'].']</td>';
	$output2 .= '<td style=""><input type="radio" name="fascia" value="E">&nbsp;&nbsp;oltre 75<span style="color: red; font-weight: bold;">&nbsp;&nbsp;['.$aeta['E'].']</td>';
	$output2 .= '</tr>';
	$output2 .= '<tr>';
	$output2 .= '<td style="border-left: solid; background-color: #ddd;">Famiglie con presenza di minori</td>';
	$output2 .= '<td style=""><input type="checkbox" name="minori">&nbsp;&nbsp;<span style="color: red; font-weight: bold;">&nbsp;['.$minori.']</td>';
	$output2 .= '<td style="border-left: solid; background-color: #ddd;" colspan="2">Famiglie con presenza di anziani (oltre 75 anni)</td>';
	$output2 .= '<td style=""><input type="checkbox" name="anziani">&nbsp;&nbsp;<span style="color: red; font-weight: bold;">&nbsp;['.$anziani.']</td>';
	$output2 .= '</tr>';
	$output2 .= '</table>';
	$output2 .= '<hr>';
	$output2 .= '<input type="submit" name="pulsante" value="Procedi" />';
	$output2 .= '<input type="reset" name="reset" value="Elimina le scelte" style="margin-left: 5px;" />';
	$output2 .= '</form>';
	$output2 .= '</div>';
	$output2 .= '</div>';
	
	if (isset($_SESSION['tiposervop'])) 
	   { 
		$output2 .= '<div class="card shadow mb-4">';
		$output2 .= '<div class="card-header py-3">';
		$output2 .= '<h6 class="m-0 font-weight-bold text-primary">';
		$output2 .= 'Vuoi registrare i passaggi di erogazione dei servizi?';
		$output2 .= '</h6>';
		$output2 .= '</div>';
		$output2 .= '<div class="card-body">';
		$output2 .= '<ul>';
		$sql2 = 'SELECT IDSERVIZIO, TIPO, NOME FROM ca3_servizi WHERE IDCENTRO = '.$_SESSION['idcentroop'].' AND (DATAFINE like "" OR DATAFINE IS NULL) ORDER BY TIPO';
		$dati2 = mysqli_query($conn, $sql2);
		if (mysqli_num_rows($dati2) > 0)
		   {
			while ($row2 = mysqli_fetch_row($dati2)) 
			 {
				 $output2 .= '<li><a href="main_servizi.php?idservizio='.$row2[0].'">'.$atipo_s[$row2[1]].' - '.$row2[2].'</a></li>';
			 }
		   }
		$output2 .= '</ul>';
		$output2 .= '</div>';
		$output2 .= '</div>';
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
			$('#indice_an').val(ui.item.id);
			},
		});
	})
</script>

<style>
.ui-widget { background-color: #eee; width: 200px; cursor: pointer; }
.ui-menu-item { height: 25px; font-size: 16px; }
.ui-menu-item a:hover { background-color: yellow; font-style: italic; }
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

					<div class="card shadow mb-4"> <!-- opzione 1 pagina introduzione -->	
						<div class="card-header py-3">
							<h6 class="m-0 font-weight-bold text-primary">Devi cercare la scheda di una famiglia o inserire una nuova pratica?</h6>
						</div>
						<div class="card-body">
						  <form method="post" action="gest_ricerca.php">
						  <input type="text" id="utente" name="utente" minlength="4" required style="background-color: #dddddd; text-transform: uppercase; width: 60%;">
						  <input type="hidden" id="indice_an" name="indice_an">
						  <input type="submit" value="Procedi">
						  </form>
						  <div style="color: red; font-style: italic; font-size: 0.8em; line-height: 1.4em; border-bottom: solid thin; margin-bottom: 10px;">
						  Digitando le prime 4 lettere compare un elenco. <b>Poni attenzione alle tre alternative :</b>
						  <br>1. Se trovi il nominativo selezionalo e clicca su <b>Procedi</b>.
						  <br>2. Se non trovi il nominativo clicca su <b>Procedi</b> per inserire la/il titolare di una nuova pratica. 
						  <br>3. Se hai riscontrato un caso di omonimia <b><a href="sch_nuova.php?azione=newscheda">clicca qui</a></b> per inserire la/il titolare di una nuova pratica.
						  </div>
						</div>
					</div>

					<?php echo $output2; ?>
				<!-- opzione 2 pagina introduzione -->	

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