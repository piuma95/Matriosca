<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Impostazione servizi con passaggi registrati dal Centro';

$output = ''; $output2 = '';

$azione = 'form';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }

if ($azione == 'form')
   {
	$idcentro = $_SESSION['idcentroop']; 
	$sql = 'SELECT * FROM ca2_centri WHERE IDCENTRO = '.$idcentro;
	$dati = mysqli_query($conn,$sql);
	$row = mysqli_fetch_assoc($dati);
	$iddiocesi = $row['IDDIOCESI'];
	$chiuso = 'N'; if ($row['DATAFINE']) { $chiuso = 'S'; }
	//
	$output .= '<table style="width: 100%;" cellpadding="6">';
	$output .= '<tr><td style="width: 15%;">Diocesi</td>';
	$output .= '<td style="width: 85%;">'.trova_diocesi($iddiocesi).'</td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Denominazione</td>';
	$output .= '<td style="">'.$row['NOME'].'</td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Comune o zona</td>';
	$output .= '<td style="">'.$row['CITTA'].'</td>';
	$output .= '</tr>';
	$output .= '</table>';
    $output .= '<hr>';

	$output .= '<form method="post" action="?azione=salva">';
	$output .= '<table style="width: 100%; border: solid; margin-top: 10px;" cellpadding="6">';
	//
    $sql = 'SELECT * FROM ca3_servizi WHERE IDCENTRO = '.$idcentro;
    $dati = mysqli_query($conn,$sql);
	if (mysqli_num_rows($dati) == 0)
		{ $output .= '<tr><td style="padding: 12px;">Nessun servizio attualmente registrato</td></tr>'; }
	else
	    {
		 $output .= '<tr style="border-top: solid; background-color: #dddddd;">';
		 $output .= '<td style="width: 30%; font-weight: bold;">TIPOLOGIA</td>';
		 $output .= '<td style="width: 30%; font-weight: bold;">DENOMINAZIONE</td>';
		 $output .= '<td style="width: 15%; text-align: center; font-weight: bold;">DATA AVVIO</td>';
		 $output .= '<td style="width: 15%; text-align: center; font-weight: bold;">DATA CHIUSURA</td>';
		 $output .= '<td style="width: 10%;"></td>';
		 $output .= '</tr>'; 
			while ($row = mysqli_fetch_assoc($dati))
			 {
			  $indice = strzero($row['IDSERVIZIO'],4);
			  $bgcolor = '#ffffff'; if ($row['DATAFINE'] AND $row['DATAFINE'] <= date('Ymd')) { $bgcolor = 'yellow'; }
			  $output .= '<tr style="border-top: solid 1px; background-color: '.$bgcolor.';">';
			  $output .= '<td style="font-weight: bold;">'.$atipo_s[$row['TIPO']].'</td>'; 
			  $output .= '<td>';
			  $output .= '<input type="text" name="nome_'.$indice.'" value="'.$row['NOME'].'" style="width: 90%;">';
			  $output .= '</td>'; 
			  $output .= '<td style="text-align: center;">'.ctod($row['DATAIN']).'</td>'; 
			  $output .= '<td style="text-align: center;">';
			  $output .= '<input type="date" name="datafine_'.$indice.'" value="'.gma_new($row['DATAFINE']).'" size="8" maxlength="8">';
			  $output .= '</td>'; 
			  $output .= '<td style="text-align: center;">';
			  if ($_SESSION['livop'] == 3 AND $chiuso != 'S') 
				   { 
					$output .= '<input type="submit" name="aggiorna_'.$indice.'" value="Aggiorna i dati" />'; 
				   }
			  $output .= '</td>'; 
			  $output .= '</tr>'; 
			 }	   
		 $output .= '<tr style="background-color: #ddd; border-top: solid 1px;"><td colspan="5">&nbsp;</td></tr>';
		}
	$output .= '</form>';

	$output .= '<form method="post" action="?azione=salva_new">';
	$output .= '<tr style="border-top: solid 1px;">';
	$output .= '<td>';
	$output .= '<select name="tipo" style="width: 90%;" required>';
	$output .= '<option value="">Imposta nuovo servizio</option>';
	foreach ($atipo_s as $key => $val)
	 { $output .= '<option value="'.$key.'">'.$val.'</option>'; }
	$output .= '</select>'; 
	$output .= '</td>'; 
	$output .= '<td>';
	$output .= '<input type="text" name="nome" style="width: 90%;" required>';
	$output .= '</td>'; 
	$output .= '<td style="text-align: center;">';
	$output .= '<input type="date" name="datain" value="'.gma_new(date('Ymd')).'" style="width: 90%;" required>';
	$output .= '</td>'; 
	$output .= '<td style="text-align: right;" colspan="2">';
	if ($_SESSION['livop'] == 3 AND $chiuso != 'S') 
	   { 
		$output .= '<input type="submit" name="conferma" value="Conferma il nuovo servizio" />'; 
	   }
	$output .= '</td>'; 
	$output .= '</tr>'; 
	$output .= '</table>';
	$output .= '<div style="color: red; font-style: italic; margin-top: 15px;">Attenzione. Dopo avere aggiornato questa pagina &egrave; necessario uscire dal programma e accedere nuovamente con utente e password</div>';
	$output .= '</form>';
   }	 

if ($azione == 'salva')   
   {
	foreach ($_POST as $key => $val)
	 {
	  if (substr($key,0,9) == 'aggiorna_')
	     {
		  $idservizio = intval(substr($key,9,4));
		  $isql = 'UPDATE ca3_servizi SET NOME = "'.$_POST['nome_'.substr($key,9,4)].'", DATAFINE = "'.amg_new($_POST['datafine_'.substr($key,9,4)]).'" WHERE IDSERVIZIO = '.$idservizio;
		  mysqli_query($conn, $isql);
		 }
	 }
	 
	agglog($azione,'imp_servizi','idcentro='.$_SESSION['idcentroop']);

	header('Location:?');
   }	

if ($azione == 'salva_new')   
   {
	if (isset($_POST['conferma']))
	 {
	  $tipo = $_POST['tipo'];
	  $nome = addslashes($_POST['nome']);
	  $datain = amg_new($_POST['datain']);
		
	  $isql = 'INSERT INTO ca3_servizi(IDDIOCESI, IDCENTRO, TIPO, NOME, DATAIN) VALUES('.$_SESSION['iddiocesiop'].', '.$_SESSION['idcentroop'].', "'.$tipo.'", "'.$nome.'", "'.$datain.'")'; 
	  mysqli_query($conn, $isql); 
	  
	  agglog($azione,'imp_servizi','idcentro='.$_SESSION['idcentroop']);
	 }

	header('Location:?');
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
			$nshow = 5;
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

					<div class="card shadow mb-4">
						<div class="card-body">
						<?php echo $output; ?>
						</div>
					</div>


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