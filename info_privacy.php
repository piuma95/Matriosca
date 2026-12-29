<?php 
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

$azione = 'form';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
$idcentro = $_SESSION['idcentroop'];

if ($azione == 'form')
   { 
    $output = '';
	
	$output .= '<div style="font-weight: bold; margin: 30px 0 0 10px; font-size: 20px; color: #660000;"><a name="elenco_schede">'.trova_diocesi_centro($idcentro).'</div>';
	
    $output .= '<table border="0" width="98%" cellpadding="8" align="center" style="margin-top: 20px; border: solid;">';
	$output .= '<tr bgcolor="#dddddd"><td colspan="4" style="padding: 12px; font-weight: bold; color: #660000; font-size: 1.2em;">';
	$output .= 'Impostazione elementi per informativa privacy';
	$output .= '</td>'; 
	$output .= '</tr>'; 
	$output .= '<form method="post" action="?azione=salva">';
    $sql2 = 'SELECT GDPR_TITOLARE, INDIRIZZO, CITTA, EMAIL FROM ca2_centri WHERE IDCENTRO = '.$_SESSION['idcentroop'];
    $dati2 = mysqli_query($conn,$sql2);
	$row2 = mysqli_fetch_assoc($dati2);
		$output .= '<tr>';
		$output .= '<td style="padding-left: 12px; width: 20%; border-bottom: solid thin;">Titolare del trattamento</td>'; 
		$output .= '<td style="width: 80%; border-bottom: solid thin;">';
		$output .= '<input type="text" name="gdpr_titolare" value="'.$row2['GDPR_TITOLARE'].'" style="width: 90%;">';
		$output .= '</td>'; 
		$output .= '</tr>'; 
		$output .= '<tr>';
		$output .= '<td style="padding-left: 12px; border-bottom: solid thin;">Indirizzo del Centro</td>'; 
		$output .= '<td style="border-bottom: solid thin;">';
		$output .= '<input type="text" name="citta" value="'.$row2['CITTA'].'" style="width: 20%;">&nbsp;';
		$output .= '<input type="text" name="indirizzo" value="'.$row2['INDIRIZZO'].'" style="width: 68%;">';
		$output .= '</td>'; 
		$output .= '</tr>'; 
		$output .= '<tr>';
		$output .= '<td style="padding-left: 12px;">e-mail del Centro</td>'; 
		$output .= '<td>';
		$output .= '<input type="text" name="email" value="'.$row2['EMAIL'].'" style="width: 90%;">';
		$output .= '</td>'; 
		$output .= '</tr>'; 
		/* vecchia
		$output .= '<tr>';
		$output .= '<td style="padding-left: 12px;" colspan="2">Elenco Soggetti che devono comparire nell&rsquo;elenco di cui al punto 5.1'; 
			$output .= '<table border="0" width="98%" cellpadding="4" align="center" style="margin-top: 20px; border: solid thin;">';
			foreach ($agdpr_soggetti as $key => $val)
			 {
			  $output .= '<tr>';
			  $output .= '<td style="width: 5%; border-bottom: solid thin; text-align: center; vertical-align: top;">';
			  $str = ''; if (strstr($row2['GDPR_SOGGETTI'],$key)) { $str = 'checked'; }
			  $output .= '<input type="checkbox" name="sogg_'.$key.'" '.$str.'>';
			  $output .= '</td>';
			  $output .= '<td style="width: 95%; border-bottom: solid thin;">'.utf8_encode($val).'</td>';
			  $output .= '</tr>';
			 }
			$output .= '</table>'; 
		$output .= '</td></tr>'; 
		*/
		$output .= '<tr><td colspan="2" style="text-align: right; padding-right: 12px; border-top: solid thin;">';   
		$output .= '<span style="margin-left: 20px;"><input type="submit" value="Conferma e salva i dati" /></span>'; 
		$output .= '</td></tr>'; 
	$output .= '</table>'; 
	$output .= '</form>'; 
	
   }	
   
if ($azione == 'salva')   
   {
    $gdpr_titolare = $_POST['gdpr_titolare'];
    $indirizzo = $_POST['indirizzo'];
    $citta = $_POST['citta'];
    $email = $_POST['email'];
	 
	$isql = 'UPDATE ca2_centri SET GDPR_TITOLARE = "'.$gdpr_titolare.'", INDIRIZZO = "'.$indirizzo.'", CITTA = "'.$citta.'", EMAIL = "'.$email.'" WHERE IDCENTRO = '.$_SESSION['idcentroop']; 
	mysqli_query($conn, $isql);
	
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