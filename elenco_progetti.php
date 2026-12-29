<?php 
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Elenco progetti di accompagnamento';
$specpagina = '';

$azione = 'richiesta';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }
$iddiocesi = $_SESSION['iddiocesiop'];
if (isset($_GET['iddiocesi'])) { $iddiocesi = filter_input (INPUT_GET, 'iddiocesi', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['iddiocesi'])) { $iddiocesi = filter_input (INPUT_POST, 'iddiocesi', FILTER_SANITIZE_NUMBER_INT); }
$idcentro = $_SESSION['idcentroop'];
if (isset($_GET['idcentro'])) { $idcentro = filter_input (INPUT_GET, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idcentro'])) { $idcentro = filter_input (INPUT_POST, 'idcentro', FILTER_SANITIZE_NUMBER_INT); }
if ($idcentro > 0) { $azione = 'elenco'; }
//$anno = date('Y');
if (isset($_GET['anno'])) { $anno = filter_input (INPUT_GET, 'anno', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['anno'])) { $anno = filter_input (INPUT_POST, 'anno', FILTER_SANITIZE_NUMBER_INT); }


if ($azione == 'richiesta')
   {
	$output = '<form id="info" name="info" action="?azione=elenco" method="post">';
	$output .= '<table border="0" width="98%" cellpadding="8" rules="rows" align="center" style="border: solid;">';
	$output .= '<tr><td bgcolor="#DDDDDD" width="25%">'; 
	$output .= '<b>Diocesi : </b>';
	$output .= '</td>'; 
	$output .= '<td bgcolor="#FFFFFF" width="75%" colspan="3">'; 
	if ($iddiocesi == 0)
	   {
	    $output .= '<select name="iddiocesi" onChange="document.info.submit()">';
		$output .= '<option></option>';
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
		$output .= '<tr>'; 
		$output .= '<td bgcolor="#FFFFFF" colspan="4">'; 
		if ($idcentro == 0 OR $idcentro > 0 AND $_SESSION['livop'] == 2)
		   {
		    $output .= '<table border="0" width="98%" cellpadding="8" rules="rows" align="center" style="border: solid;">';
		    $output .= '<tr style="background-color: #ddd;"><td style="width: 50%; font-weight: bold;">Centro</td>'; 
		    for ($a=date('Y');$a>date('Y')-5;$a--)
			   { $output .= '<td style="width: 10%; text-align: center; border-left: solid thin; font-weight: bold;">'.$a.'</td>'; }
			$output .= '</tr>';     
		    // tabella per referente diocesi
			$atab = array();
			$sql = 'SELECT t1.IDCENTRO, SUBSTRING(t1.DATAINIZ,1,4) AS ANNO, COUNT(*) FROM sai_progetti as t1 INNER JOIN ca2_centri as t2 USING(IDCENTRO) WHERE t2.IDDIOCESI = '.$iddiocesi.' GROUP BY t1.IDCENTRO, ANNO ORDER BY t2.CITTA';
			$dati = mysqli_query($conn,$sql);
			while ($row = mysqli_fetch_row($dati)) { $atab[$row[0]][$row[1]] = $row[2]; }
			foreach ($atab as $idcentro => $val)
			 {
			  $output .= '<tr><td style="">';
			  $output .= '<a href="?azione=elenco&idcentro='.$idcentro.'" style="text-decoration: underline;">'.trova_centro($idcentro).'</a>'; 
			  $output .= '</td>'; 
			  for ($a=date('Y');$a>date('Y')-5;$a--)
			   {
			    $output .= '<td style="text-align: center; border-left: solid thin;">';
				if ($atab[$idcentro][$a] > 0) { $output .= $atab[$idcentro][$a]; }	
				$output .= '</td>'; 
			   }
			  $output .= '</tr>';  
			 }
			$output .= '</table>'; 
		   }
		else   
		   {
			$output .= trova_centro($idcentro);
			$output .= '<input type="hidden" name="idcentro" value="'.$idcentro.'">';
		   }
		$output .= '</td></tr>'; 
	   }	
	$output .= '</table>'; 
	$output .= '</form>'; 
   }	

if ($azione == 'elenco')
   { 
	$sql2 = 'SELECT SUBSTRING(t1.DATAINIZ,1,4) AS ANNO FROM sai_progetti as t1 INNER JOIN ca2_centri as t2 USING(IDCENTRO) WHERE 1'; 
	if ($idcentro > 0)
	   {
	    if ($idcentro == 999)
		   {
			$sql2 .= ' AND t2.CITTA like "TORINO" ORDER BY ANNO DESC';		
			$chiave .= 'Centri della città di Torino<br>';
		   }
        else		   
		   {
			$sql2 .= ' AND t1.IDCENTRO = '.$idcentro.' ORDER BY ANNO DESC';		
			$chiave .= 'Centro '.trova_centro($idcentro).'<br>';
		   }
	   }
	else   
	   {
		$sql2 .= ' AND t2.IDDIOCESI = '.$_POST['iddiocesi'].' ORDER BY ANNO DESC';	
		$chiave .= 'Tutti i Centri della Diocesi<br>';
	   }
	$dati2 = mysqli_query($conn, $sql2); $aanni_progetti = array(); //echo $sql2;
	while ($row2 = mysqli_fetch_assoc($dati2)) { $aanni_progetti[] = $row2['ANNO']; }
	$aanni_progetti = array_unique($aanni_progetti); 
	
	$output .= '<div style="margin: 10px 0 20px 10px; font-weight: normal;"><b>Criterio di selezione</b><br>';
	$output .= $chiave;
    $output .= '<br>Progetti rintracciati : '.mysqli_num_rows($dati2);
	$output .= '</div>';

	foreach ($aanni_progetti as $anno)
	   {
		$sql = 'SELECT t1.*, SUBSTRING(t1.DATAINIZ,1,4) AS ANNO FROM sai_progetti as t1 INNER JOIN ca2_centri as t2 USING(IDCENTRO) WHERE t1.DATAINIZ like "'.$anno.'%"'; 
		if ($idcentro > 0)
		   {
			if ($idcentro == 999)
			   {
				$sql .= ' AND t2.CITTA like "TORINO" ORDER BY ANNO DESC'; 
			   }
			else		   
			   {
				$sql .= ' AND t1.IDCENTRO = '.$idcentro.' ORDER BY ANNO DESC'; 	
			   }
		   }
		else   
		   {
			$sql .= ' AND t2.IDDIOCESI = '.$_POST['iddiocesi'].' ORDER BY t1.IDCENTRO, ANNO DESC';	
		   }
		$dati = mysqli_query($conn, $sql);
		
		$output .= '<div class="card shadow mb-12" style="margin-top:1em;">';
		$output .= '<a href="#collapse'.$anno.'" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse'.$anno.'">';
		$output .= '<h5 class="m-0 font-weight-bold text-primary">Progetti iniziati nel '.$anno.' : <span style="color: red;">'.mysqli_num_rows($dati).'</span></h5>';
		$output .= '</a>';
		$output .= '<div class="collapse hide" id="collapse'.$anno.'">';
		$output .= '<div class="card-body">'; 
	
		$output .= '<table cellpadding="8" style="border: solid; width: 100%;">';
		$output .= '<tr style="background-color: #ddd;">';
		$output .= '<td width="35%"><b>Titolare e periodo</b></td>';
		$output .= '<td width="60%" style="border-left: solid thin;"><b>Compilazione</b></td>';
		$output .= '<td width="5%"></td>';
		$output .= '</tr>';
		$idcentrorc = 0;
		 //echo $sql;
		while ($row = mysqli_fetch_assoc($dati)) 
			 {
			  if ($idcentrorc != $row['IDCENTRO'] AND (!$idcentro or $idcentro == 999))
				 {
				  $output .= '<tr bgcolor="yellow"><td colspan="3" style="font-weight: bold;">'.trova_centro($row['IDCENTRO']).'</td></tr>'; $idcentrorc = $row['IDCENTRO'];
				 }
			  $output .= '<tr style="border-top: solid;">';
			  $output .= '<td valign="top" style="border-left: solid thin;">';
			  $output .= '<b>'.trova_titolare($row['IDNUCLEO']).'</b>'; 
			  $output .= '<div style="margin-top: 3px;">';
			  $output .= 'Data avvio : '.ctod($row['DATAINIZ']).'<br>'; 
			  if ($row['DATAFINE']) { $output .= 'Data chiusura : '.ctod($row['DATAFINE']); }
			  $output .= '</div>';
			  $output .= '<div style="font-style: italic; font-size: 0.9em; margin-top: 5px; padding: 5px; background-color: #ddd;">'.puntini($row['ABSTRACT'],400).'</div>'; 
			  $output .= '<div style="font-style: italic; font-size: 0.9em; margin-top: 5px;">Ultimo aggiornamento : '.ctod($row['DATAAGG']).'</div>'; 
			  $output .= '</td>';
			  $output .= '<td valign="top" style="border-left: solid thin;">';
				  $output .= '<table style="width: 100%;">';
				  $output .= '<tr><td style="width: 5%;">';
				  if ($row['STORIA']) { $okno = 'ok'; } else { $okno = 'no'; }
				  $output .= '<img src="images/rating_star_'.$okno.'.png" style="width: 10px;">';
				  $output .= '</td>';
				  $output .= '<td style="width: 95%;">La storia</td></tr>';
				  
				  $output .= '<tr><td style="">';
				  if ($row['RISORSE_PRESENTI']) { $okno = 'ok'; } else { $okno = 'no'; }
				  $output .= '<img src="images/rating_star_'.$okno.'.png" style="width: 10px;">';
				  $output .= '</td>';
				  $output .= '<td style="">Capacit&agrave; e risorse iniziali della famiglia o della persona</td></tr>';
				  
				  $output .= '<tr><td style="">';
				  if ($row['ABSTRACT']) { $okno = 'ok'; } else { $okno = 'no'; }
				  $output .= '<img src="images/rating_star_'.$okno.'.png" style="width: 10px;">';
				  $output .= '</td>';
				  $output .= '<td style="">Breve descrizione del progetto</td></tr>';
				  
				  $output .= '<tr><td style="">';
				  if ($row['OBIETTIVO1'] OR $row['OBIETTIVO2'] OR $row['OBIETTIVO3']) { $okno = 'ok'; } else { $okno = 'no'; }
				  $output .= '<img src="images/rating_star_'.$okno.'.png" style="width: 10px;">';
				  $output .= '</td>';
				  $output .= '<td style="">Obiettivi da raggiungere e azioni previste/effettuate</td></tr>';
				  
				  $output .= '<tr><td style="">';
				  if ($row['RISORSE_CDA']) { $okno = 'ok'; } else { $okno = 'no'; }
				  $output .= '<img src="images/rating_star_'.$okno.'.png" style="width: 10px;">';
				  $output .= '</td>';
				  $output .= '<td style="">Risorse del Centro di Ascolto previste/utilizzate</td></tr>';
				  
				  $output .= '<tr><td style="">';
				  if ($row['RISORSE_EXT']) { $okno = 'ok'; } else { $okno = 'no'; }
				  $output .= '<img src="images/rating_star_'.$okno.'.png" style="width: 10px;">';
				  $output .= '</td>';
				  $output .= '<td style="">Risorse esterne e soggetti attuatori previsti/utilizzati</td></tr>';
				  
				  $output .= '<tr><td style="">';
				  if ($row['NOTE']) { $okno = 'ok'; } else { $okno = 'no'; }
				  $output .= '<img src="images/rating_star_'.$okno.'.png" style="width: 10px;">';
				  $output .= '</td>';
				  $output .= '<td style="">Annotazioni conclusive</td></tr>';
				  
				  $output .= '<tr><td style="">';
				  $sql2 = 'SELECT IDSPESA FROM sai_spese WHERE IDPROGETTO = '.$row['IDPROGETTO'];
				  $dati2 = mysqli_query($conn, $sql2); 
				  if (mysqli_num_rows($dati2) > 0) { $okno = 'ok'; } else { $okno = 'no'; }
				  $output .= '<img src="images/rating_star_'.$okno.'.png" style="width: 10px;">';
				  $output .= '</td>';
				  $output .= '<td style="">Rendicontazione spese</td></tr>';
				  
				  $output .= '<tr><td style="">';
				  if ($row['VALUT1'] AND $row['VALUT2'] AND $row['VALUT3'] AND $row['VALUT4'] AND $row['VALUT5'] AND $row['VALUT6']) 
					 { $okno = 'ok'; } else { $okno = 'no'; }
				  $output .= '<img src="images/rating_star_'.$okno.'.png" style="width: 10px;">';
				  $output .= '</td>';
				  $output .= '<td style="">Domande di autovalutazione</td></tr>';
				  
				  $output .= '</table>';
			  $output .= '</td>';
			  $output .= '<td align="center" valign="top">';
			  if ($_SESSION['idcentroop'] == $row['IDCENTRO'])
				 {
				  $output .= '<a href="progetti_accompagnamento.php?azione=form&idnucleo='.$row['IDNUCLEO'].'&idcentro='.$row['IDCENTRO'].'&idprogetto='.$row['IDPROGETTO'].'" target="_blank"><img src="images/arrow_dx.png" border="0" title="Visualizza scheda progetto" height="25"></a>';
				 }
			  else			 
				 {
				  $output .= '<a href="progetti_accompagnamento.php?azione=stampa&idprogetto='.$row['IDPROGETTO'].'" target="_blank"><img src="images/print_f2.png" border="0" title="Visualizza scheda progetto" height="25"></a>';
				 }
			  $output .= '</td>';
			  $output .= '</tr>';
			 }
		$output.='</table>';
		$output.='</div>';
		$output.='</div>';
		$output.='</div>';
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
