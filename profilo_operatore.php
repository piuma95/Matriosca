<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Profilo operatore';

$output = '';

$azione = 'form';
if (isset($_GET['azione'])) { $azione = htmlspecialchars($_GET['azione']); }
if (isset($_POST['azione'])) { $azione = htmlspecialchars($_POST['azione']); }

if ($azione == 'form')
   {
	$output .= '<form id="info" name="info" action="?azione=salva" method="post">';
	$idopvar = $_SESSION['idop'];
	$sql = 'SELECT * FROM '.$db_main.'.accessi WHERE IDOP = '.$idopvar;
	$dati = mysqli_query($conn,$sql);
	$row = mysqli_fetch_assoc($dati);
	$iddiocesi = $row['IDDIOCESI'];
	$idcentro = $row['IDCENTRO'];
	$livello = $row['LIVELLO'];
	$sql2 = 'SELECT * FROM ca2_centri WHERE IDCENTRO = '.$idcentro;
	$dati2 = mysqli_query($conn,$sql2);
	$row2 = mysqli_fetch_assoc($dati2);
	$output .= '<input type="hidden" name="idopvar" value="'.$idopvar.'">';

	$output .= '<table style="width: 100%;" cellpadding="6">';
	$output .= '<tr><td style="width: 15%;">Cognome e nome</td>';
	$output .= '<td style="width: 85%;"><input style="width: 50%;" type="text" name="nominativo" value="'.$row['NOMINATIVO'].'" required></td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Recapiti telefonici</td>';
	$output .= '<td style=""><input style="width: 50%;" type="text" name="tel" value="'.$row['TEL'].'"></td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Posta elettronica</td>';
	$output .= '<td style=""><input style="width: 50%;" type="text" name="email" value="'.$row['EMAIL'].'"></td>';
	$output .= '</tr>';
	$output .= '<tr><td colspan="2">';
	if ($iddiocesi > 0) { $output .= 'Diocesi di '; }
	$output .= trova_diocesi($iddiocesi);
	$output .= '<input type="hidden" name="iddiocesi" value="'.$iddiocesi.'">';
	if ($idcentro > 0)
	   {
		$output .= ' - ';
		$output .= $atipo_centro[$row2['TIPO_CENTRO']].' : ';
		$output .= trova_centro($idcentro);
	    $output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
	   }
	$output .= '</td></tr>';

	$output .= '<tr><td colspan="2" style="color: red;">Attivit&agrave;</td></tr>';
	$output .= '<tr><td style="">Effettua colloqui/ascolti</td>';
	$output .= '<td style="">';
	foreach ($asino as $key => $val)
	 {
	  $str = ''; if ($key == $row['ASCOLTA']) { $str = 'checked'; }
	  $output .= '<input type="radio" name="ascolta" value="'.$key.'" '.$str.'> '.$val;
	  $output .= '&nbsp;&nbsp;&nbsp;&nbsp;';
	 }
	$output .= '</td></tr>'; 
	$output .= '<tr><td style="">Pseudonimo o sigla</td>';
	$output .= '<td style=""><input type="text" name="nome" style="width: 50%;" value="'.$row['NOME'].'"></td>';
	$output .= '</tr>';
	$output .= '<tr><td style="">Accesso a Matriosca</td>';
	$output .= '<td style="">';
	foreach ($asino as $key => $val)
	 {
	  $str = ''; if ($key == $row['OPERA']) { $str = 'checked'; }
	  $output .= '<input type="radio" name="opera" value="'.$key.'" '.$str.'> '.$val;
	  $output .= '&nbsp;&nbsp;&nbsp;&nbsp;';
	 }
	$output .= '</td></tr>'; 
	$output .= '<tr><td style="">Livello di accesso</td>';
	$output .= '<td style="">';
	if ($_SESSION['livop'] < $livello OR !$livello)
	   {
		$min_liv = $_SESSION['livop']+1;
		if ($idcentro > 0 AND $min_liv < 3) { $min_liv = 3; }
		if ($iddiocesi == 0)  { $min_liv = 5; }
		for ($i=$min_liv;$i<=5;$i++ )
		 { 
		  if ($idcentro > 0) { $al[] = $i; } else { if ($i<3 OR $i>4) { $al[] = $i; } }
		 }
		$output .= '<select name="livello">';
		foreach ($al as $i)
		 {
		  $str = ''; if ($livello == $i) { $str = 'selected'; }
		  $output .= '<option value="'.$i.'" '.$str.'>'.$i.' - '.$alivello[$i].'</option>';
		 }
		$output .= '</select>';
	   }
	else 
	   { 
		$output .= $alivello[$livello]; 
		$output .= '<input type="hidden" name="livello" value="'.$livello.'">';
	   }		   
	$output .= '</td></tr>'; 
	$output .= '<tr><td style="">Utente</td>';
	$output .= '<td style="">';
	$output .= '<input type="text" name="login" style="width: 50%;" value="'.$row['LOGIN'].'">';
	$output .= '</td></tr>'; 
	$output .= '</table>';
	$output .= '<hr>';
	$output .= '<input type="submit" name="pulsante" value="Salva i dati" />';
	$output .= '</form>';
   }	 

if ($azione == 'salva')
   { 
	$nominativo = strtoupper($_POST['nominativo']);
	$tel = $_POST['tel'];
	$email = $_POST['email'];
	$ascolta = $_POST['ascolta']; $nome = $_POST['nome'];
	if ($ascolta == 'S' AND !$nome) { $nome = $nominativo; }
	if ($ascolta == 'N' OR !$ascolta) { $ascolta = 'N'; $nome = ''; }
	$opera = $_POST['opera'];
	if ($opera == 'S') { $livello = $_POST['livello']; $login = $_POST['login']; }
	if ($opera == 'N') { $livello = '0'; $login = ''; }
	$dataagg = date('Ymd');
	$iddiocesi = $_POST['iddiocesi'];
	$idcentro = $_POST['idcentro'];
	
	$idopvar = $_POST['idopvar'];
	$isql = 'UPDATE '.$db_main.'.accessi SET NOMINATIVO = "'.$nominativo.'", LOGIN = "'.$login.'", TEL = "'.$tel.'", EMAIL = "'.$email.'", NOME = "'.$nome.'", LIVELLO = "'.$livello.'", OPERA = "'.$opera.'", ASCOLTA = "'.$ascolta.'", DATAAGG = "'.$dataagg.'" WHERE IDOP = '.$idopvar;
	mysqli_query($conn,$isql); 
		
	agglog($azione,'operatori','idcentro='.$_SESSION['idcentroop']);
	header('Location:main2.php');   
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
			$nshow = 0;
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