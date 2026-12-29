<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Accesso operatori'; 
$output = '';

$azione = 'main';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }

if ($azione == 'main')
   {
    if ($_SESSION['intraop']) { $output .= '<a href="passaggio_intranet.php" style="text-decoration: underline;">Intranet Caritas Diocesana</a><br><br>'; }
    if ($_SESSION['idop'] == 1) { $output .= '<a href="intro_admin.php" style="text-decoration: underline;">Sistema informativo Matriosca - Amministratore</a><br><br>'; }
    $output .= 'Sistema informativo Matriosca - Referente di Diocesi o di Centro';
    $output .= '<form method="post" action="?azione=scelta" name="info">';

	$iddiocesi = 0;
	$sql_vett = 'SELECT a2.IDDIOCESI, a2.NOME FROM '.$db_asc.'.ca2_centri as a1 INNER JOIN '.$db_asc.'.ca2_diocesi as a2 USING(IDDIOCESI) GROUP BY a2.IDDIOCESI';
	$dati_vett = mysqli_query($conn, $sql_vett);
	while ($row_vett=mysqli_fetch_row($dati_vett))
	 {
		$iddiocesi = $row_vett[0]; $diocesi = trova_diocesi($iddiocesi);
		$output .= '<div class="card shadow mb-1">';
			
			$output .= '<a href="#collapse'.strzero($iddiocesi,2).'" class="d-block card-header py-3" data-toggle="collapse"
				role="button" aria-expanded="true" aria-controls="collapse'.strzero($iddiocesi,2).'">';
				$output .= '<h6 class="m-0 font-weight-bold text-primary">Diocesi di '.$diocesi.'</h6>';
			$output .= '</a>';
			
			$output .= '<div class="collapse" id="collapse'.strzero($iddiocesi,2).'">';
				$output .= '<div class="card-body">';
					$output .= '<div class="table-responsive">';
					    $output .= '<div style="padding-bottom: 20px; font-weight: bold;"><input type="radio" name="codice" value="'.strzero($iddiocesi,2).'" onClick="document.info.submit()"> Referente di Diocesi</div>';
						$output .= '<table class="table table-bordered" width="100%" cellspacing="0">';
							$output .= '<thead>';
								$output .= '<tr>';
									$output .= '<th style="width: 3%;"></th>';
									$output .= '<th style="width: 25%;">Comune</th>';
									$output .= '<th style="width: 50%;">Centro</th>';
									$output .= '<th style="width: 22%;">Note</th>';
								$output .= '</tr>';
							$output .= '</thead>';
							$output .= '<tbody>';
							$sql = 'SELECT CITTA, NOME, TIPO_CENTRO, DATAFINE, IDCENTRO FROM '.$db_asc.'.ca2_centri WHERE IDDIOCESI = '.$iddiocesi.' ORDER BY CITTA, NOME';
							$dati = mysqli_query($conn, $sql);
							while ($row=mysqli_fetch_row($dati))
							 {
								$codice = strzero($iddiocesi,2).strzero($row[4],4).$row[2];
								$note = '';
								if (!empty($row[3])) { $note .= 'Centro non attivo dal '.ctod($row[3]).'<br>'; }
								if ($row[2] != 'A') { $note .= '<span style="color: red;">Centro Servizi</span>'; }
								$output .= '<tr>';
									$output .= '<td style="text-align: center;"><input type="radio" name="codice" value="'.$codice.'" onClick="document.info.submit()"></td>';
									$output .= '<td>'.$row[0].'</td>';
									$output .= '<td>'.$row[1].'</td>';
									$output .= '<td>'.$note.'</td>';
								$output .= '</tr>';
							 }	
							$output .= '</tbody>';
						$output .= '</table>';
					$output .= '</div>';
				$output .= '</div>';
			$output .= '</div>';
		$output .= '</div>';
	 }
	$output .= '</form>';
   }	

if ($azione == 'scelta')
   {
	if (strlen($_POST['codice']) == 2)
	   {
		// accesso come referente diocesi
		$iddiocesi = intval($_POST['codice']);
		$_SESSION['iddiocesiop'] = $iddiocesi; $_SESSION['diocesiop'] = trova_diocesi($iddiocesi);
		$_SESSION['livop'] = 2;
		$_SESSION['nomeop'] = 'Simulazione Referente Diocesi';
		
		header('Location:main2_2.php');
		exit;
	   }
	else
	   {
		// accesso come referente centro
		$iddiocesi = intval(substr($_POST['codice'],0,2));
		$idcentro = intval(substr($_POST['codice'],2,4));
		$tipocentroop = substr($_POST['codice'],6,1);
		$_SESSION['iddiocesiop'] = $iddiocesi; $_SESSION['diocesiop'] = trova_diocesi($iddiocesi);
		$_SESSION['idcentroop'] = $idcentro; $_SESSION['centroop'] = trova_centro($idcentro);
		$_SESSION['tipocentroop'] = $tipocentroop;
		$_SESSION['nomeop'] = 'Simulazione Referente Centro';
		$_SESSION['livop'] = 3;

		$sql2 = 'SELECT TIPO FROM '.$db_asc.'.ca3_servizi WHERE IDCENTRO = '.$idcentro;
		$dati2 = mysqli_query($conn, $sql2);
		if (mysqli_num_rows($dati2) > 0)
		   {
			$ase_se = array();
			while ($row2 = mysqli_fetch_row($dati2)) { $ase_se[] = $row2[0]; }
			$_SESSION['tiposervop'] = array_unique($ase_se);
		   }

		// accesso servizi
		$sql2 = 'SELECT IDSERVIZIO, TIPO, NOME, DATAFINE FROM ca3_servizi WHERE IDCENTRO = '.$idcentro.' ORDER BY TIPO';
		$dati2 = mysqli_query($conn, $sql2);
		if (mysqli_num_rows($dati2) > 0)
		   {
			$ase_se = array(); $ase_close = array();
			while ($row2 = mysqli_fetch_row($dati2)) 
			 { 
			  $ase_se[$row2[0]] = $atipo_s[$row2[1]].'<br>'.$row2[2]; 
			  $ase_close[$row2[0]] = 'N';
			  if ($row2[3] AND $row2[3] <= date('Ymd')) { $ase_close[$row2[0]] = 'S'; }
			 }
			$_SESSION['tiposervop'] = $ase_se; $_SESSION['closeservop'] = $ase_close;
		   }
	    //

		// verificare utilizzo emporio
		$sql2 = 'SELECT t1.IDCENTRO, t2.TIPO_CENTRO FROM '.$db_emp.'.emp_centri_rospo as t1 INNER JOIN '.$db_emp.'.emp_centri as t2 USING(IDCENTRO) WHERE t1.IDROSPO_ASCOLTO = '.$idcentro; 
		$dati2 = mysqli_query($conn, $sql2);
		if (mysqli_num_rows($dati2) > 0) 
		   { 
			while ($row2 = mysqli_fetch_row($dati2))
			 {
			  if ($row2[1] == 18) { $_SESSION['idcentroemp_a'] = $row2[0]; }
			  if ($row2[1] == 16) { $_SESSION['idcentroemp_t'] = $row2[0]; }
			 }
		   }
		//
		
		header('Location:main2.php'); exit; 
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

    <title>Caritas Sistema Matriosca - Modello</title>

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


                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800"><?php echo $intpagina; ?></h1>
					<p class="mb-4"><?php echo $output; ?></p>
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