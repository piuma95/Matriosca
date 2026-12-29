<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$alivello['1'] = 'Amministratore di sistema';
$alivello['2'] = 'Referente di Diocesi';
$alivello['3'] = 'Referente Centro';
$alivello['4'] = 'Operatore Centro';
$alivello['5'] = 'Osservatore';

$intpagina = 'Accesso operatori';
$output = '';

if (isset($_POST['idalt_accesso']))
   {
    $isql = 'UPDATE '.$db_main.'.alt_accessi_rospo SET DATAULTACC = "'.date('Ymd').'" WHERE IDALT_ACCESSO = '.$_POST['idalt_accesso'];
	mysqli_query($conn, $isql);
	
	$sql = 'SELECT * FROM '.$db_main.'.alt_accessi_rospo WHERE IDALT_ACCESSO = '.$_POST['idalt_accesso'];
	$dati = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($dati);
	
	$_SESSION['idcentroop'] = $row['IDCENTRO']; $_SESSION['centroop'] = trova_centro($row['IDCENTRO']);
	$_SESSION['iddiocesiop'] = $row['IDDIOCESI']; $_SESSION['diocesiop'] = trova_diocesi($row['IDDIOCESI']);
	$_SESSION['livop'] = $row['LIVELLO'];

	// addetti servizi
	if ($_SESSION['livop'] == 6)
	   { 
        $_SESSION['idservop'] = $row['SERVIZI']; 
		
		header('Location:reg_autorizzazioni.php'); exit; 
	   }
	else
	   {
		$sql2 = 'SELECT IDSERVIZIO, TIPO, NOME, DATAFINE FROM ca3_servizi WHERE IDCENTRO = '.$row['IDCENTRO'].' ORDER BY TIPO';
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
		else { unset($_SESSION['tiposervop']); unset($_SESSION['closeservop']); }
	   }				   
	   
	// verificare utilizzo emporio
	unset($_SESSION['idcentroemp_a']); unset($_SESSION['idcentroemp_t']);
	$sql2 = 'SELECT t1.IDCENTRO, t2.TIPO_CENTRO FROM '.$db_emp.'.emp_centri_rospo as t1 INNER JOIN '.$db_emp.'.emp_centri as t2 USING(IDCENTRO) WHERE t1.IDROSPO_ASCOLTO = '.$_SESSION['idcentroop']; 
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

if (isset($_POST['idaccesso']))
   {
	$sql = 'SELECT * FROM '.$db_main.'.accessi WHERE IDOP = '.$_POST['idaccesso'];
	$dati = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($dati);
	
	$_SESSION['idcentroop'] = $row['IDCENTRO']; $_SESSION['centroop'] = trova_centro($row['IDCENTRO']);
	$_SESSION['iddiocesiop'] = $row['IDDIOCESI']; $_SESSION['diocesiop'] = trova_diocesi($row['IDDIOCESI']);
	$_SESSION['livop'] = $row['LIVELLO'];

	// addetti servizi
	if ($_SESSION['livop'] == 6)
	   { 
        $_SESSION['idservop'] = $row['SERVIZI']; 
		
		header('Location:reg_autorizzazioni.php'); exit; 
	   }
	else
	   {
		$sql2 = 'SELECT IDSERVIZIO, TIPO, NOME, DATAFINE FROM ca3_servizi WHERE IDCENTRO = '.$row['IDCENTRO'].' ORDER BY TIPO';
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
		else { unset($_SESSION['tiposervop']); unset($_SESSION['closeservop']); }
	   }				   
	   
	// verificare utilizzo emporio
	unset($_SESSION['idcentroemp_a']); unset($_SESSION['idcentroemp_t']);
	$sql2 = 'SELECT t1.IDCENTRO, t2.TIPO_CENTRO FROM '.$db_emp.'.emp_centri_rospo as t1 INNER JOIN '.$db_emp.'.emp_centri as t2 USING(IDCENTRO) WHERE t1.IDROSPO_ASCOLTO = '.$_SESSION['idcentroop']; 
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
   
$output .= '<form method="post" action="?" name="info">';
$sql2 = 'SELECT * FROM '.$db_main.'.accessi WHERE IDOP = '.$_SESSION['idop'];
$dati2 = mysqli_query($conn, $sql2);
while ($row2 = mysqli_fetch_assoc($dati2))
 {
  $output .= '<div style="margin: 5px;">';
  $output .= '<input type="radio" name="idaccesso" value="'.$row2['IDOP'].'" onClick="document.info.submit()"> '.utf8_encode(trova_centro($row2['IDCENTRO']));
  $output .= '&nbsp;( '.$alivello[$row2['LIVELLO']].' )';
  $output .= '</div>';	
 }
$sql2 = 'SELECT * FROM '.$db_main.'.alt_accessi_rospo WHERE IDOP = '.$_SESSION['idop'].' ORDER BY LIVELLO';
$dati2 = mysqli_query($conn, $sql2);
while ($row2 = mysqli_fetch_assoc($dati2))
 {
  $output .= '<div style="margin: 5px;">';
  $output .= '<input type="radio" name="idalt_accesso" value="'.$row2['IDALT_ACCESSO'].'" onClick="document.info.submit()"> '.utf8_encode(trova_centro($row2['IDCENTRO']));
  $output .= '&nbsp;( '.$alivello[$row2['LIVELLO']].' )';
  $output .= '</div>';	
 }
$output .= '</form>';   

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