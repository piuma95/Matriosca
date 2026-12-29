<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/cf.class.php"); 

$intpagina = 'Nucleo familiare di ';
$output = '';

$azione = 'scheda';
if (isset($_GET['azione'])) { $azione = htmlspecialchars($_GET['azione']); }
if (isset($_POST['azione'])) { $azione = htmlspecialchars($_POST['azione']); }
$idnucleo = 0;
if (isset($_GET['idnucleo'])) { $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idnucleo'])) { $idnucleo = filter_input (INPUT_POST, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
$idcentro = $_SESSION['idcentroop'];
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
// identificazione emporio
$idcentroemp = 0;
if (isset($_GET['idcentroemp'])) { $idcentroemp = filter_input (INPUT_GET, 'idcentroemp', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentroemp'])) { $idcentroemp = filter_input (INPUT_POST, 'idcentroemp', FILTER_SANITIZE_NUMBER_INT); }
$sql = 'SELECT NOME, TIPO_CENTRO FROM '.$db_emp.'.emp_centri WHERE IDCENTRO = '.$idcentroemp; 
$dati = mysqli_query($conn, $sql);
$row = mysqli_fetch_row($dati);
$nome_emporio = $row[0]; $tipo_emporio = $row[1];
//
$chiusa = 'N';
$sql = 'SELECT IN_CARICO_FINE, IN_CARICO FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro; 
$dati = mysqli_query($conn, $sql);
$row = mysqli_fetch_row($dati);
//$primo_anno = intval(substr($row[1],0,4)); if ($primo_anno < 2011) { $primo_anno = 2011; }
$primo_anno = 2024; // test
if ($row[0] AND $row[0] < date('Ymd')) { $chiusa = 'S'; $data_chiusura = $row[0]; }
$intpagina .= ' <span style="color: red; font-weight: bold;">'.trova_titolare($idnucleo).'</span> ['.strzero($idnucleo,6).'] - Autorizzazione per accesso emporio';
$intpagina .= '<div style="background-color: #7bdaae;">'.$nome_emporio.'</div>';
if ($chiusa == 'S') 
   { 
	$intpagina .= '<div style="font-size: .8em;">Il supporto risulta chiuso in data <span style="color: red;">'.ctod($data_chiusura).'</span></div>';
   }

if ($azione == 'scheda')
   { 
    // elenco appunti per anno
	for ($anno=date('Y');$anno>=$primo_anno;$anno--)
	    {
		 if ($anno == date('Y')) { $show_sn = 'show'; } else { $show_sn = 'hide'; }
	     $sql = 'SELECT IDPROVV FROM '.$db_emp.'.emp_provv WHERE DATA1 like "'.$anno.'%" AND IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' AND TIPO_CENTRO = '.$tipo_emporio; 
		 $dati = mysqli_query($conn,$sql);    
		 $na = mysqli_num_rows($dati);
		 if ($na > 0) { $avviso = 'Presenti '.$na.' autorizzazioni'; } else { $avviso = 'Autorizzazioni non presenti'; }
		 $output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
		 $output .= '<a href="#collapse'.$anno.'" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse'.$anno.'">';
		 $output .= '<h5 class="m-0 font-weight-bold text-primary">Autorizzazioni anno '.$anno.'</h5>';
	     $output .= '<span style="float: right; font-size: .9em; color: red; font-style: italic;">'.$avviso.'</span>';
		 $output .= '</a>';
		 $output .= '<div class="collapse '.$show_sn.'" id="collapse'.$anno.'">';
		 $output .= '<div class="card-body">';
		 $output .= '<form method="post" action="?azione=salva">';
		 $output .= '<input type="hidden" name="idnucleo" value="'.$idnucleo.'">';
		 $output .= '<input type="hidden" name="idcentroemp" value="'.$idcentroemp.'">';
		 $output .= '<input type="hidden" name="anno" value="'.$anno.'">';
	     
		 if ($anno == date('Y'))
		    {
			 // nuova richiesta
			 $output .= '<table style="width: 100%; border: solid red; font-size: .9em; margin-top: 5px;" cellpadding="6">';
			 $output .= '<tr style="background-color: #ddd; ">';
			 $output .= '<td style="" colspan="7">Nuova autorizzazione</td>';
			 $output .= '</tr>';
				$output .= '<tr style="border-top: solid;">';
				$output .= '<td style="background-color: #ddd;width: 10%; border-left: solid 1px;">Periodo : </td>'; 
				$output .= '<td style="width: 13%;">';
			    $output .= '<input type="date" name="data1" value="'.gma_new(date('Ymd')).'" style="width: 90%;" min="'.date('Y-01-01').'" required>';
				$output .= '</td>';
				$output .= '<td style="width: 13%;">';
				$output .= '<input type="date" name="data2" value="'.gma_new(date('Y').'1231').'" style="width: 90%;" max="'.date('Y-12-31').'" required>';
				$output .= '</td>';
				$output .= '<td style="background-color: #ddd; border-left: solid 1px; width: 20%;">Passaggi previsti nel periodo : </td>';
				$output .= '<td style="width: 10%;">';
				$output .= '<input type="number" name="passaggi" style="width: 60%; margin: 0 10px 0 10px;" step="any">';
				$output .= '</td>';
				$output .= '<td style="background-color: #ddd; border-left: solid 1px; width: 20%;">Contributo della persona &euro;</td>';
				$output .= '<td style="width: 10%;">';
				$output .= '<input type="number" name="contributo" style="width: 60%; margin: 0 10px 0 10px;" step="any">';
				$output .= '</td>';
				$output .= '</tr>';
				$output .= '<tr style="border-top: solid;">';
				$output .= '<td style="background-color: #ddd; border-left: solid 1px;" colspan="2">Punteggio max per singolo passaggio :</td>'; 
				$output .= '<td style="">';
			    $output .= '<input type="number" name="punti" style="width: 60%; margin: 0 10px 0 10px;" step="any">';
				$output .= '</td>';
				$output .= '<td style="background-color: #ddd; border-left: solid 1px;">Punteggio max mensile : </td>';
				$output .= '<td style="">';
				$output .= '<input type="number" name="puntim" style="width: 60%; margin: 0 10px 0 10px;" step="any">';
				$output .= '</td>';
				$output .= '<td style="background-color: #ddd; border-left: solid 1px;">Punteggio max nel periodo indicato : </td>';
				$output .= '<td style="">';
				$output .= '<input type="number" name="puntip" style="width: 60%; margin: 0 10px 0 10px;" step="any">';
				$output .= '</td>';
				$output .= '</tr>';
			 $output .= '<tr style="border-top: solid 1px;">';
			 $output .= '<td style="vertical-align: top;" colspan="5">Annotazioni : ';
			 $output .= '<textarea name="note" style="width: 100%; height: 40px;"></textarea>';
			 $output .= '</td>';
			 $output .= '<td style="vertical-align: bottom; border-left: solid 1px;" colspan="2">';
			 if (($_SESSION['livop'] == 3 OR $_SESSION['livop'] == 4) AND $chiusa == 'N') 
				{
				 $output .= '<span style="float: right;">';
				 $output .= '<input type="submit" name="conferma" value="Conferma e salva l\'autorizzazione" />'; 
				 $output .= '</span>'; 
				}
			 $output .= '</td>';
			 $output .= '</tr>';
					
			 $output .= '</table>';
		    }
		 if ($na > 0)
			{
			 $output .= '<table style="width: 100%; border: solid; font-size: .9em; margin-top: 5px;" cellpadding="6">';
			 $sql = 'SELECT * FROM '.$db_emp.'.emp_provv WHERE DATA1 like "'.$anno.'%" AND IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' AND TIPO_CENTRO = '.$tipo_emporio.' ORDER BY DATA1 DESC'; 
			 $dati = mysqli_query($conn,$sql);    
			 while ($row = mysqli_fetch_assoc($dati))
			  {
				$output .= '<tr style="border-top: solid;">';
				$output .= '<td style="background-color: #ddd;width: 10%; border-left: solid 1px;">Periodo : </td>'; 
				$output .= '<td style="width: 13%;">'.ctod($row['DATA1']).'</td>';
				$output .= '<td style="width: 13%;">'.ctod($row['DATA2']).'</td>';
				$output .= '<td style="background-color: #ddd; border-left: solid 1px; width: 20%;">Passaggi previsti nel periodo : </td>';
				$output .= '<td style="width: 10%;">'.$row['PASSAGGI'].'</td>';
				$output .= '<td style="background-color: #ddd; border-left: solid 1px; width: 20%;">Contributo della persona &euro;</td>';
				$output .= '<td style="width: 10%;">'.$row['CONTRIBUTO'].'</td>';
				$output .= '</tr>';
				$output .= '<tr style="border-top: solid;">';
				$output .= '<td style="background-color: #ddd; border-left: solid 1px;" colspan="2">Punteggio max per singolo passaggio :</td>'; 
				$output .= '<td style="">'.$row['PUNTI'].'</td>';
				$output .= '<td style="background-color: #ddd; border-left: solid 1px;">Punteggio max mensile : </td>';
				$output .= '<td style="">'.$row['PUNTIM'].'</td>';
				$output .= '<td style="background-color: #ddd; border-left: solid 1px;">Punteggio max nel periodo indicato : </td>';
				$output .= '<td style="">'.$row['PUNTIP'].'</td>';
				$output .= '</tr>';
			 $output .= '<tr style="border-top: solid 1px;">';
			 $output .= '<td style="vertical-align: top;" colspan="5">Annotazioni : ';
			 $output .= nl2br($row['NOTE']);
			 $output .= '</td>';
			 $output .= '<td style="vertical-align: bottom; border-left: solid 1px;" colspan="2">';
			 if ($anno == date('Y'))
				{
				 $output .= '<span style="float: right;">';
				 $output .= '<a onClick="return confirm(\'Confermi la cancellazione del dettaglio?\')" href="?azione=cancella&idprovv='.$row['IDPROVV'].'&idcentroemp='.$idcentroemp.'" title="Cancella il dettaglio"><img src="images/cancel_f2.png" border="0" height="20"></a>'; 
				 $output .= '</span>';
				}
			 $output .= '</td>';
			 $output .= '</tr>';
			  }
			 $output .= '</table>';
		    }	 
		
		$output .= '</form>';
		$output .= '</div>';
		$output .= '</div>';
		$output .= '</div>';
		}
   }

if ($azione == 'salva')   
   { 
    if (isset($_POST['conferma']))
	   {
		$anno = $_POST['anno']; $idcentroemp = $_POST['idcentroemp'];
		$data1 = amg_new($_POST['data1']);
		$data2 = amg_new($_POST['data2']);
		$passaggi = 0; if (!empty($_POST['passaggi'])) { $passaggi = $_POST['passaggi']; }
		$contributo = 0; if (!empty($_POST['contributo'])) { $contributo = $_POST['contributo']; }
		$punti = 0; if (!empty($_POST['punti'])) { $punti = $_POST['punti']; }
		$puntim = 0; if (!empty($_POST['puntim'])) { $puntim = $_POST['puntim']; }
		$puntip = 0; if (!empty($_POST['puntip'])) { $puntip = $_POST['puntip']; }
		$note = addslashes($_POST['note']);
					  
		$isql = 'INSERT INTO '.$db_emp.'.emp_provv (IDCENTRO, IDNUCLEO, TIPO_CENTRO, DATA1, DATA2, PASSAGGI, CONTRIBUTO, PUNTI, PUNTIM, PUNTIP, NOTE, IDOP, DATAAGG) VALUES('.$idcentro.', '.$idnucleo.', "'.$tipo_emporio.'", "'.$data1.'", "'.$data2.'", '.$passaggi.', '.$contributo.', '.$punti.', '.$puntim.', '.$puntip.', "'.$note.'", '.$_SESSION['idop'].', "'.date('Ymd').'")'; 
		mysqli_query($conn, $isql); 
		
		agglog($azione,'accessoemp','idnucleo='.$idnucleo);
		aggult_new($idnucleo,$idcentro,'interv',$anno);
	   }
	   
	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&idcentroemp='.$idcentroemp);
   }	

if ($azione == 'cancella')   
   {
	$idprovv = filter_input (INPUT_GET, 'idprovv', FILTER_SANITIZE_NUMBER_INT);
	$idcentroemp = filter_input (INPUT_GET, 'idcentroemp', FILTER_SANITIZE_NUMBER_INT);

	$sql = 'SELECT IDNUCLEO, IDCENTRO FROM '.$db_emp.'.emp_provv WHERE IDPROVV = '.$idprovv; 
	$dati = mysqli_query($conn,$sql);    
	$row = mysqli_fetch_row($dati);
	$idnucleo = $row[0]; $idcentro = $row[1]; 
    
	$isql = 'DELETE FROM '.$db_emp.'.emp_provv WHERE IDPROVV = '.$idprovv;
	mysqli_query($conn,$isql);
	
	agglog($azione,'accessoemp','idnucleo='.$idnucleo);
	
	header('Location:?idnucleo='.$idnucleo.'&idcentro='.$idcentro.'&idcentroemp='.$idcentroemp);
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
			INCLUDE('include/sommario_nucleo.inc.php'); 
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