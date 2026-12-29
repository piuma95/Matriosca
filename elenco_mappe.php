<?php 
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Mappe di vulnerabilit&agrave; sociale del sistema familiare';
$specpagina = '';

$azione = 'richiesta';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
$iddiocesi = $_SESSION['iddiocesiop'];
if (isset($_GET['iddiocesi'])) { $iddiocesi = filter_input (INPUT_GET, 'iddiocesi', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['iddiocesi'])) { $iddiocesi = filter_input (INPUT_POST, 'iddiocesi', FILTER_SANITIZE_NUMBER_INT); }
$idcentro = $_SESSION['idcentroop'];;
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
$anno = date('Y');
if (isset($_GET['anno'])) { $anno = filter_input (INPUT_GET, 'anno', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['anno'])) { $anno = filter_input (INPUT_POST, 'anno', FILTER_SANITIZE_NUMBER_INT); }


if ($azione == 'richiesta')
   {
	$output = '<form id="info" name="info" action="?azione=elenco" method="post">';
	$output .= '<table border="0" width="98%" cellpadding="8" rules="rows" align="center" style="border: solid;">';
	$output .= '<tr><td bgcolor="#DDDDDD">'; 
	$output .= '<b>Anno registrazione mappa : </b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF">'; 
	  for ($a=date('Y');$a>=2024;$a--)
		  { 
		   $str = ''; if ($a == date('Y')) { $str = 'checked'; }
		   $output .= '<input type="radio" name="anno" value="'.$a.'" '.$str.'> '.$a.'&nbsp;&nbsp;&nbsp;'; 
		  }
	$output .= '</td></tr>'; 
	$output .= '<tr><td bgcolor="#DDDDDD" width="25%">'; 
	$output .= '<b>Diocesi : </b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF" width="75%" colspan="3">'; 
	if ($iddiocesi == 0)
	   {
	    $output .= '<select name="iddiocesi">';
		$sql = 'SELECT a1.IDDIOCESI, a1.NOME FROM ca2_diocesi as a1 INNER JOIN ca2_centri as a2 ON a1.IDDIOCESI=a2.IDDIOCESI GROUP BY a1.IDDIOCESI';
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
	    $output .= trova_diocesi($iddiocesi);
		$output .= '<input type="hidden" name="iddiocesi" value="'.$iddiocesi.'">';
	   }
	$output .= '</td></tr>'; 
	if ($iddiocesi > 0)
	   {
		$output .= '<tr><td bgcolor="#DDDDDD">'; 
		$output .= '<b>Centro di ascolto : </b>';
		$output .= '</td>'; 
		$output .= '<td bgcolor="#FFFFFF" colspan="3">'; 
		if ($idcentro == 0 OR $idcentro > 0 AND $_SESSION['livop'] == 2)
		   {
			$output .= '<select name="idcentro">';
			$output .= '<option value="0">Tutti i Centri della Diocesi</option>';
			$sql = 'SELECT IDCENTRO, NOME, CITTA FROM ca2_centri WHERE IDDIOCESI = '.$iddiocesi.' ORDER BY CITTA, NOME';
			$dati = mysqli_query($conn,$sql);
			while ($row = mysqli_fetch_row($dati))
			 {
			  $str = ''; if ($idcentro == $row[0]) { $str = 'selected'; }
			  $output .= '<option value="'.$row[0].'" '.$str.'>'.$row[2].' '.$row[1].'</option>';
			 }
			$output .= '</select>';
		   }
		else   
		   {
			$output .= trova_centro($idcentro);
			$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
		   }
		$output .= '</td></tr>'; 
	   }	
	$output .= '<tr bgcolor="#FFFFFF"><td colspan="2">'; 
	$output .= '<input type="submit" value="Procedi con la selezione" name="procedi" />';
	$output .= '</td></tr>'; 
	$output .= '</table>'; 
	$output .= '</form>'; 
   }	

if ($azione == 'elenco')
   { 
	$sql = 'SELECT t1.* FROM ca3_mappe as t1 INNER JOIN ca2_centri as t2 USING(IDCENTRO) WHERE 1'; 
	
	if (!empty($_POST['idcentro']))
	   {
	    $sql .= ' AND t1.IDCENTRO = '.$_POST['idcentro'];
		$chiave .= 'Centro '.trova_centro($_POST['idcentro']).'<br>';
	   }
	else   
	   {
	    $sql .= ' AND t2.IDDIOCESI = '.$_POST['iddiocesi'];
		$chiave .= 'Tutti i Centri della Diocesi<br>';
	   }
	   
	if (!empty($_POST['anno']))
	   {
	    $sql .= ' AND t1.DATA like "'.$_POST['anno'].'%"';
		$chiave .= 'Anno di registrazione : '.$_POST['anno'].'<br>';
	   }
	$sql .= ' ORDER BY t1.IDCENTRO, t1.DATA DESC';	
	$dati = mysqli_query($conn, $sql); 
	
	$output .= '<div style="margin: 10px 0 20px 10px; font-weight: normal;"><b>Criterio di selezione</b><br>';
	$output .= $chiave;
	$output .= '</div>';
	
	$output .= '<table cellpadding="8" style="border: solid; width: 90%;">';
	$output .= '<tr style="background-color: #ddd;">';
    $output .= '<td colspan="4" style="background-color: yellow; padding: 12px; font-weight: bold;">Mappe registrate : '.mysqli_num_rows($dati).'</td>';
	$output .= '</tr>';
	$output.='<tr bgcolor="#dddddd" style="border-top: solid thin;">';
	$output.='<td width="35%"><b>Titolare/Famiglia</b></td>';
	$output.='<td width="20%" align="center"><b>Data registrazione</b></td>';
	$output.='<td width="40%"><b>Centro di Ascolto</b></td>';
	$output.='<td width="5%"></td>';
	$output.='</tr>';
		
	while ($row = mysqli_fetch_assoc($dati)) 
	     {
		  $output .= '<tr style="border-top: solid thin;">';
		  $output .= '<td valign="top" style="border-left: solid thin;">';
		  $output .= trova_titolare($row['IDNUCLEO']); 
		  $output .= '</td>';
		  $output .= '<td valign="top" style="text-align: center; border-left: solid thin;">';
		  $output .= ctod($row['DATA']);
		  $output .= '</td>';
		  $output .= '<td valign="top" style="border-left: solid thin;">';
		  $output .= trova_centro($row['IDCENTRO']);
		  $output .= '</td>';
		  $output .= '<td align="center" valign="top" style="border-left: solid thin;">';
		  $output .= '<a href="pdf_grafico.php?idmappa='.$row['IDMAPPA'].'" target="_blank"><img src="images/print_f2.png" border="0" title="Stampa mappa" height="25"></a>';
		  $output .= '</td>';
		  $output .= '</tr>';
		 }
	$output.='</table>';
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
<?php
function puntini($str,$num)
{
 $str2 = $str;
 if (strlen($str) > $num)
    {
	 $str2 = '';
	 for ($i=$num;$i>0;$i--)
	  { if (substr($str,$i,1) == " ") { $str2 = substr($str,0,$i).'...'; break; } }
	}  
 return $str2;
}
?>
