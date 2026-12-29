<?php 
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/functions.inc.php"); 

$intpagina = 'Documentazione utile';
$specpagina = '';

$output .= '<div style="margin: 20px 0 0 10px; line-height: 1.5em; font-weight: normal;">';

$output .= '<b>Sistema informativo</b>';
$output .= '<ul style="margin: 5px 0 20px 0; text-decoration: underline;">';
$output .= '<li><a href="nstrb/scheda_2026_new.pdf" target="_blank" style="">Facsimile stampabile per raccolta dati</a> (verticale)</li>';
$output .= '<li><a href="nstrb/scheda_2026_grande.pdf" target="_blank" style="">Facsimile stampabile per raccolta dati</a> (orizzontale)</li>';
/*
$output .= '<li><a href="nstrb/nuova_scheda_bn.pdf" target="_blank" style="">Facsimile stampabile per raccolta dati (per stampa in bianco e nero)</a></li>';
*/
$output .= '<li><a href="nstrb/nuova_mappa_vulnerabilita.pdf" target="_blank">Mappa di vulnerabilit&agrave; sociale - Versione cartacea compilabile</a></li>';
$output .= '<li><a href="nstrb/come_funziona_calcolo.pdf" target="_blank">Mappa di vulnerabilit&agrave; sociale - Come funziona il calcolo degli indicatori</a></li>';
$output .= '<li><a href="nstrb/simulazione_calcolo_indicatori.xlsx" target="_blank">Mappa di vulnerabilit&agrave; sociale - Tabella di simulazione del calcolo</a></li>';
$output .= '<li><a href="nstrb/annotazioni_progetto_def.pdf" target="_blank">Progetti di accompagnamento - Annotazioni e esempio compilazione scheda</a></li>';

$output .= '</ul>';

$output .= '<b>Supporti per accompagnamento</b>';
$output .= '<ul style="margin: 5px 0 20px 0; text-decoration: underline;">';
$output .= '<li><a href="nstrb/documento_bonus.pdf" target="_blank">Elenco supporti economici disponibili al 12/10/2026</a></li>';
$output .= '</ul>';

$output .= '<b>Adempimenti PRIVACY</b>';
$output .= '<ul style="margin: 5px 0 20px 0; text-decoration: underline;">';
$output .= '<li><a href="https://drive.google.com/drive/folders/1d91lzObhMtlb4AQKoNkLyuY5k5pyp6KC?usp=sharing" target="_blank">Cartella completa di tutti i documenti utili ai Centri di Ascolto</a></li>';
$output .= '</ul>';


$output .= '</div>';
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

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="images/favicon.png">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>	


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