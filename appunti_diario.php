<?php 
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Ricerca appunti di diario';
$specpagina = '';

$azione = 'richiesta';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }

$aord[1] = 'a1.DATAAGG DESC'; $aord[2] = 'a2.NOMINATIVO'; 

if ($azione == 'richiesta')
   {
	$output = '<form id="info" name="info" action="?azione=elenco" method="post">';
	$output .= '<table style="width: 100%; border: solid;" cellpadding="10">';
	$output .= '<tr style="border-bottom: solid 1px;"><td style="width: 25%; background-color: #ddd;">'; 
	$output .= '<b>Diocesi : </b>';
	$output .= '</td>'; 
	$output .= '<td style="width: 75%;">'; 
	if ($_SESSION['iddiocesiop'] == 0)
	   {
	    $output .= '<select name="iddiocesi" onChange="document.info.submit()">';
		$sql = 'SELECT IDDIOCESI, NOME FROM ca2_diocesi';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati))
		 {
		  $str = '';
		  if ($iddiocesi == $row[0]) { $str = 'selected'; }
		  $output .= '<option value="'.$row[0].'" '.$str.'>'.$row[1].'</option>';
		 }
		$output .= '</select>';
	   }
	else   
	   {
	    $output .= trova_diocesi($_SESSION['iddiocesiop']);
		$iddiocesi = $_SESSION['iddiocesiop'];
		$output .= '<input type="hidden" name="iddiocesi" value="'.$iddiocesi.'">';
	   }
	if ($iddiocesi == 0) { $iddiocesi = 1; }
	$output .= '</td></tr>'; 
	$output .= '<tr style="border-bottom: solid 1px;"><td style="background-color: #ddd;">'; 
	$output .= '<b>Centro di ascolto : </b>';
	$output .= '</td>'; 
	$output .= '<td>'; 
	if ($_SESSION['idcentroop'] == 0 OR $_SESSION['idcentroop'] > 0 AND $_SESSION['livop'] == 2)
	   {
	    if ($idcentro == 0)
		   {
			$sql = 'SELECT IDCENTRO, NOME FROM ca2_centri WHERE IDDIOCESI = '.$iddiocesi.' ORDER BY IDCENTRO';
			$dati = mysqli_query($conn,$sql);
			$row = mysqli_fetch_row($dati);
			$idcentro = $row[0];
		   }	
	    $output .= '<select name="idcentro">';
		$sql = 'SELECT IDCENTRO, NOME, CITTA FROM ca2_centri WHERE IDDIOCESI = '.$iddiocesi.' ORDER BY CITTA';
		$dati = mysqli_query($conn,$sql);
		while ($row = mysqli_fetch_row($dati))
		 {
		  $str = '';
		  if ($idcentro == $row[0]) { $str = 'selected'; }
		  $output .= '<option value="'.$row[0].'" '.$str.'>'.$row[2].' - '.$row[1].'</option>';
		 }
		$output .= '</select>';
	   }
	else   
	   {
	    $output .= trova_centro($_SESSION['idcentroop']);
		$idcentro = $_SESSION['idcentroop'];
		$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
	   }
	$output .= '</td></tr>'; 
	$output .= '<tr style="border-bottom: solid 1px;"><td style="background-color: #ddd;">'; 
	$output .= '<b>Periodo di annotazione : </b>';
	$output .= '</td>'; 
	$output .= '<td>'; 
	$data1 = date('Y').'-01-01'; $data2 = date('Y-m-d');
	$output .= 'dal <input type="date" name="data1" value="'.$data1.'" style="width: 150px;">';
	$output .= ' al <input type="date" name="data2" value="'.$data2.'" style="width: 150px;">';
	//$output .= '<span style="color: red; font-style: italic; margin-left: 20px; font-size: .9em;">N.B. : effettuare la ricerca su un solo anno solare</span>';
	$output .= '</td></tr>'; 
	$output .= '<tr style="border-bottom: solid 1px;"><td style="background-color: #ddd;">'; 
	$output .= '<b>Compilatore : </b>';
	$output .= '</td>'; 
	$output .= '<td>'; 
	$output .= '<select name="idasc" style="width: 40%;">';
	$output .= '<option></option>';
	$sql3 = 'SELECT IDOP, NOME FROM '.$db_main.'.accessi WHERE IDCENTRO = '.$idcentro.' AND ASCOLTA like "S" AND NOME not like "" ORDER BY NOME';
	$dati3=mysqli_query($conn,$sql3);
	while ($row3=mysqli_fetch_assoc($dati3))
	 {
	  $output .= '<option value="'.$row3['IDOP'].'">'.$row3['NOME'].'</option>';
	 }
	$sql3 = 'SELECT t1.IDOP, t1.NOME FROM '.$db_main.'.accessi as t1 INNER JOIN '.$db_main.'.alt_accessi_rospo as t2 USING(IDOP) WHERE t2.IDCENTRO = '.$idcentro.' AND t1.ASCOLTA like "S" ORDER BY t1.NOME';
    $dati3=mysqli_query($conn,$sql3);
    while ($row3=mysqli_fetch_row($dati3))
	 {
	  $output .= '<option value="'.$row3[0].'">'.$row3[1].' (ext)</option>';
	 }
	$output .= '</select>';
	$output .= '</td></tr>'; 
	$output .= '<tr><td colspan="2">'; 
	$output .= '<input type="submit" value="Procedi" name="procedi" />';
	$output .= '</td></tr>'; 
	$output .= '</table>'; 
	$output .= '</form>'; 
   }	

if ($azione == 'elenco')
   {
   	$output = '<form id="info" name="info" action="?azione=elenco" method="post">';
	
	// trasferisci parametri
	foreach ($_POST as $key => $val)
	 { if (substr($key,0,4) != 'ord_') { $output .= '<input type="hidden" name="'.$key.'" value="'.$val.'">'; } }
    $sql_select = ''; $sql_where = ''; $chiave = '';
    $chiave .= 'Diocesi di '.trova_diocesi($_POST['iddiocesi']).'<br>';
    $chiave .= trova_centro($_POST['idcentro']).'<br>';
	
	// variabili
	$ord = 1; 
	if (isset($_POST['ord_data'])) { $ord = 1; }
	if (isset($_POST['ord_nome'])) { $ord = 2; }
	$data1 = date('Y').'0101'; 
	if (!empty($_POST['data1'])) 
	   { $data1 = amg_new($_POST['data1']); $anno1 = substr($data1,0,4); }
	$data2 = date('Ymd'); 
	if (!empty($_POST['data2'])) { $data2 = amg_new($_POST['data2']); $anno2 = substr($data2,0,4); }
	$chiave .= 'Appunto registrato dal '.ctod($data1).' al '.ctod($data2).'<br>';
	
	$aidric = array(); $nr = 0;
	for ($anno=$anno1;$anno<=$anno2;$anno++)
	    { 
		 $sql = 'SELECT DISTINCT(a1.IDAPP) FROM ca3_diario_'.$anno.' as a1 INNER JOIN ca3_nucleo as a0 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 USING(IDANAG) WHERE a1.IDCENTRO = '.$_POST['idcentro'].' AND a1.DATAAGG >= "'.$data1.'" AND a1.DATAAGG <= "'.$data2.'" ';
		 // variabili

		 if (!empty($_POST['idasc'])) 
		    { 
			 $sql .= 'AND a1.IDASC = '.$_POST['idasc'].' '; 
			 $chiave .= 'Operatore colloquio : '.trova_nickoperatore($_POST['idasc']).'<br>';			
			}
		 
		 $sql .= 'ORDER BY '.$aord[$ord]; //echo $sql;
		 $dati = mysqli_query($conn, $sql); 
		 $nr = $nr + mysqli_num_rows($dati);
		 while ($row = mysqli_fetch_row($dati)) { $aidapp[$anno][] = $row[0]; }
		} 

    $output .= '<div style="font-size: 12px; margin-left: 12px;">Richieste :<br /></div>';
    $output .= '<div style="font-size: 12px; font-weight: normal; margin-left: 12px; margin-bottom: 15px;">'.$chiave.'</div>';
	
    $output .= '<table border="0" width="98%" cellpadding="5" align="center" style="margin-top: 20px;">';
    $output .= '<tr bgcolor="#dddddd">';
    $output .= '<td>';
    $output .= 'Appunti trovati : <b>'.$nr.'</b>';
    $output .= '</td></tr>';
    $output .= '</table>';

	if ($nr > 0) 
       {	
		$output .= '<table border="0" width="98%" cellpadding="4" align="center" rules="rows" style="margin-top: 20px; border: solid;">';
		$output .= '<tr style="background-color: #dddddd;">';
		$output .= '<td style="text-align: center; font-weight: bold; width: 15%;">';
		$output .= '<input type="submit" value="DATE" name="ord_data" />';
		if ($ord == 1) { $output .= '<img src="images/arrow_up.png" style="width: 15px; margin-left: 10px;">'; }
		$output .= '</td>';
		$output .= '<td style="font-weight: bold; width: 25%;">';
		$output .= '<input type="submit" value="TITOLARI - FAMIGLIE" name="ord_nome" />';
		if ($ord == 2) { $output .= '<img src="images/arrow_down.png" style="width: 15px; margin-left: 10px;">'; }
		$output .= '</td>';
		$output .= '<td style="font-weight: bold; width: 60%;">APPUNTI</td>';
		$output .= '</tr>'; 	
		$ceint = 'N';
		foreach ($aidapp as $anno => $val)
		   {
			$output .= '<tr style="background-color: yellow;">';
			$output .= '<td colspan="3" style="padding-left: 12px; font-weight: bold; ">';
			$output .= 'ANNO '.$anno;
			$output .= '</td>'; 
			$output .= '</tr>'; 	
			foreach ($aidapp[$anno] as $idapp)
				{
				 $sql2 = 'SELECT a1.*, a2.NOMINATIVO FROM ca3_diario_'.$anno.' as a1 INNER JOIN ca3_nucleo as a0 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as a2 USING(IDANAG) WHERE a0.TIPOFAM like "T" AND a1.IDAPP = '.$idapp;
				 $dati2 = mysqli_query($conn,$sql2); 
				 $row2=mysqli_fetch_assoc($dati2);
				   $output .= '<tr>';
				   $output .= '<td style="text-align: center; vertical-align: top;">';
				   $output .= ctod($row2['DATAAGG']);
				   $output .= '</td>'; 
				   $output .= '<td style="vertical-align: top;">'.$row2['NOMINATIVO'].'</td>';
				   $output .= '<td>';
				   $output .= nl2br($row2['TESTO']);
				   $output .= '<div style="color: red; font-size: .9em;">'.trova_nickoperatore($row2['IDASC']).' - '.ctod($row2['DATAAGG']).'</div>';
				   $output .= '</td>'; 
				   $output .= '</tr>'; 
			    }		
		   } 
		$output .= '</table>';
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
			$nshow = 2;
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
					    <!--
						<div class="card-header py-3">
							<h6 class="m-0 font-weight-bold text-primary">Condizioni di selezione</h6>
						</div>
						-->
						<div class="card-body">
						<?php echo $output; ?>
						</div>
					</div>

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

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>