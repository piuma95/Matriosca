<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Gestione conti per interventi';

$azione = 'elenco';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }

$output = '';
$output .= '<div style="font-weight: bold; margin: 10px 0 0 10px; font-size: 20px; color: #660000;"><a name="elenco_schede">'.trova_diocesi_centro($_SESSION['idcentroop']).'</div>';

if ($azione == 'elenco')
   {
	if ($_SESSION['livop'] == 3)
	   {
		$output .= '<div style="text-align: right; font-weight: normal; margin: 0px 15px 20px 0px;">';
		$output .= '<a href="?azione=form" style="text-decoration: underline;">Inserisci nuovo conto</a>';
		$output .= '</div>';
	   }	
	$output .= '<table width="98%" cellpadding="5" align="center" style="margin-bottom: 20px; border: solid;">';
	$output .= '<tr style="border-bottom: solid;">';
	$output .= '<td width="8%" align="center"><b>Conto</b></td>';
	$output .= '<td width="50%"><b>Denominazione</b></td>';
	for ($anno=date('Y');$anno>=date('Y')-1;$anno--)
	    { $output .= '<td width="13%" align="right"><b>Saldo '.$anno.'</b></td>'; }
	$output .= '<td width="8%" align="center"><b>Attivo</b></td>';
	$output .= '<td width="8%"></td>';
	$output .= '</tr>';
	$sql = 'SELECT * FROM ca2_conti WHERE IDCENTRO = '.$_SESSION['idcentroop'].' ORDER BY CONTO';
	$dati = mysqli_query($conn,$sql);
	while ($row = mysqli_fetch_assoc($dati))
	 {
	  $sql2 = 'SELECT IDDIOCESI FROM ca2_centri WHERE IDCENTRO = '.$row['IDCENTRO'];
	  $dati2 = mysqli_query($conn,$sql2);
	  $row2 = mysqli_fetch_row($dati2);
	  $output .= '<tr style="border-bottom: solid 1px;">';
	  $output .= '<td valign="top" align="center">'.$row['CONTO'].'</td>';
	  $output .= '<td valign="top">'.$row['NOME'].'</td>';
	  for ($anno=date('Y');$anno>=date('Y')-1;$anno--)
	      {
		   $campo_int = 'VALORE_U'; if ($anno < 2026) { $campo_int = 'VALORE'; }
		   $sql3 = 'SELECT sum('.$campo_int.') FROM ca3_interventi_'.$anno.' WHERE (DECISIONE like "A" OR DECISIONE like "P") AND IDCENTRO = '.$_SESSION['idcentroop'].' AND IDCONTO = '.$row['IDCONTO'];
		   $dati3 = mysqli_query($conn,$sql3); 
		   $row3 = mysqli_fetch_row($dati3);
	       $output .= '<td valign="top" align="right">&euro; '.number_format($row3[0],2,'.','').'</td>';
		  }
	  $output .= '<td valign="top" align="center">'.$asino[$row['ATTIVO']].'</td>';
	  $output .= '<td align="center">';
	  if ($_SESSION['livop'] == 3)
		 {
		  $output .= '<a href="?azione=form&idconto='.$row['IDCONTO'].'"><img src="images/edit_f2.png" width="20" border="0" title="Aggiorna denominazione conto"></a>';
		  $output .= '&nbsp;&nbsp;';
		  $output .= '<a href="?azione=estrattoconto&idconto='.$row['IDCONTO'].'" title="Visualizza estratto conto"><img src="images/conto_f2.png" width="20" border="0"></a>';
		 }
	  $output .= '</td>';
	  $output .= '</tr>';
	 }  
	$output .= '</table>';
	   
   }

if ($azione == 'form')
   {
	$acurr[6] = 'id="current"';
	$idconto = 0;
	if (isset($_GET['idconto'])) 
	   { 
		$idconto = filter_input (INPUT_GET, 'idconto', FILTER_SANITIZE_NUMBER_INT);
		$sql = 'SELECT * FROM ca2_conti WHERE IDCONTO = '.$idconto;
		$dati = mysqli_query($conn,$sql);
		$row = mysqli_fetch_assoc($dati);
		$conto = $row['CONTO'];
		$legend = 'Aggiornamento dati conto';
	   }
	else 
	   { 
		$sql = 'SELECT CONTO FROM ca2_conti WHERE IDCENTRO = '.$_SESSION['idcentroop'].' ORDER BY CONTO DESC';
		$dati = mysqli_query($conn,$sql);
		$row = mysqli_fetch_assoc($dati);
		$conto = $row['CONTO'] + 1;
		$legend = 'Inserimento nuovo conto'; 
	   }   
	
	$output .= '<form id="info" name="info" action="?azione=salva" method="post">';
	$output .= '<input type="hidden" name="tipo" value="'.$tipo.'">';
	$output .= '<input type="hidden" name="idconto" value="'.$idconto.'">';
	$output .= '<fieldset style="margin-top: 20px;">';
	$output .= '<legend>'.$legend.'</legend>';
	$output .= '<div style="margin: 20px 0px 0px 15px;">';
	$output .= '<label for="nome">Denominazione</label><br>';
	$output .= '<textarea name="nome" rows="2" cols="100">'.$row['NOME'].'</textarea>';
	$output .= '<br><br>';
	$output .= '<label for="attivo">Attivo : ';
	foreach ($asino as $key => $val)
	 {
	  $str = ''; if ($key == $row['ATTIVO']) { $str = 'checked'; }	
	  $output .= '<input type="radio" name="attivo" value="'.$key.'" '.$str.'> '.$val.'&nbsp;&nbsp;&nbsp;';
	 }
	$output .= '</label><br><br>';
	$output .= '<input type="submit" value="Salva i dati" />';
	$output .= '</div>';
	$output .= '</fieldset>';
	$output .= '</form>';
   }

if ($azione == 'salva')
   { 
	$idcentro = $_POST['idcentro'];
	$nome = $_POST['nome'];
	$attivo = $_POST['attivo'];
	
	if ($_POST['idconto'] > 0)
	   {
		$idconto = $_POST['idconto'];
		$isql = 'UPDATE ca2_conti SET NOME = "'.$nome.'", ATTIVO = "'.$attivo.'" WHERE IDCONTO = '.$idconto;
		mysqli_query($conn,$isql); 
	   }
	else	    
	   {
		$sql = 'SELECT max(CONTO) FROM ca2_conti WHERE IDCENTRO = '.$_SESSION['idcentroop'];
		$dati = mysqli_query($conn,$sql);
		$row = mysqli_fetch_row($dati);
		$conto = $row[0] + 1;
		
		$isql = 'INSERT INTO ca2_conti(IDCENTRO, NOME, CONTO) VALUES('.$_SESSION['idcentroop'].', "'.$nome.'", '.$conto.')';
		mysqli_query($conn,$isql); 
	   }
	   
	header('Location:?');   
   }

if ($azione == 'estrattoconto')
   {
	
	if (isset($_GET['idconto'])) { $idconto = filter_input (INPUT_GET, 'idconto', FILTER_SANITIZE_NUMBER_INT); }
	if (isset($_POST['idconto'])) { $idconto = filter_input (INPUT_POST, 'idconto', FILTER_SANITIZE_NUMBER_INT); }
	$annoric = date('Y');
	if (isset($_POST['annoric'])) { $annoric = filter_input (INPUT_POST, 'annoric', FILTER_SANITIZE_NUMBER_INT); }
	
    $sql = 'SELECT NOME, IDCENTRO FROM ca2_conti WHERE IDCONTO = '.$idconto;
	$dati = mysqli_query($conn,$sql);
	$row = mysqli_fetch_row($dati);
	$conto = $row[0];
	$idcentro = $row[1];

    $output .= '<div style="margin: 5px 0 0 12px; font-size: 1.3em;">Estratto conto '.$conto.'</div>';

	$output .= '<form id="info" name="info" action="?azione=estrattoconto" method="post">';
	$output .= '<input type="hidden" name="idconto" value="'.$idconto.'">';
    $output .= '<div style="margin: 20px 0 20px 12px; font-weight: normal;">';	
	for ($anno=date('Y');$anno>=date('Y')-1;$anno--)
	    {
		 $str = ''; if ($annoric == $anno) { $str = 'checked'; }
		 $output .= '<input type="radio" name="annoric" value="'.$anno.'" '.$str.' onClick="document.info.submit()"> '.$anno.'&nbsp;&nbsp;&nbsp;';
		}
	$output .= '</div>';
	$output .= '<input type="hidden" name="idconto" value="'.$idconto.'">';
	
	$output .= '<table width="98%" cellpadding="5" align="center" style="margin-bottom: 20px; border: solid; font-size: 14px;">';
	$output .= '<tr style="border-bottom: solid;">';
	$output .= '<td width="15%" align="center"><b>Data</b></td>';
	$output .= '<td width="30%" ><b>Nominativo</b></td>';
	$output .= '<td width="40%" ><b>Richiesta</b></td>';
	$output .= '<td width="15%" align="right"><b>Valore &euro;</b></td>';
	$output .= '</tr>';

	$totale = 0;
	if ($annoric < 2026)
	   {
		$sql = 'SELECT DATADEC, IDNUCLEO, IDINTERVENTO, VALORE FROM ca3_interventi_'.$annoric.' WHERE (DECISIONE like "A" OR DECISIONE like "P") AND IDCENTRO = '.$idcentro.' AND IDCONTO = '.$idconto.' AND VALORE > 0 ORDER BY DATADEC DESC';
	   }
	else
	   {
		$sql = 'SELECT DATADEC, IDNUCLEO, SIGLA, VALORE_U FROM ca3_interventi_'.$annoric.' WHERE (DECISIONE like "A" OR DECISIONE like "P") AND IDCENTRO = '.$idcentro.' AND IDCONTO = '.$idconto.' AND VALORE_U > 0 ORDER BY DATADEC DESC';
	   }
	$dati = mysqli_query($conn,$sql); 
	while ($row = mysqli_fetch_row($dati))
	 {
		  $output .= '<tr style="border-bottom: solid 1px;">';
		  $output .= '<td align="center" valign="top">';
		  $output .= ctod($row[0]);
		  $output .= '</td>';
		  $output .= '<td valign="top"><a href="sch_intervento.php?idnucleo='.$row[1].'&idcentro='.$idcentro.'" title="Visualizza scheda personale" style="text-decoration: underline;" target="_blank">'.trova_titolare($row[1]).'</a></td>';
		  if ($annoric < 2026)
			 { $output .= '<td valign="top">'.trova_intervento($row[2]).'</td>'; }
		  else
			 { $output .= '<td valign="top">'.trova_intervento26($row[2]).'</td>'; }
		  $output .= '<td align="right" valign="top">'.number_format($row[3],2,'.','').'</td>';
		  $output .= '</tr>';
		  $totale = $totale + $row[3];
		  
	 }
	$output .= '<tr style="border-top: solid;">';
	$output .= '<td colspan="3" align="right"><i>Totale : </i></td>';
	$output .= '<td align="right"><b>'.number_format($totale,2,'.','').'</b></td>';
	$output .= '</tr>';
	/*
	if ($totale > 0)
	   {
		$output .= '<tr bgcolor="#FFFFFF">';
		$output .= '<td colspan="4" align="right">';
		$output .= '<input type="submit" value="Estrai tabella EXCEL" name="estrazione" />';
		$output .= '</td>';
		$output .= '</tr>';
	   }	
    */
	$output .= '</table>';
	$output .= '</form>';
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