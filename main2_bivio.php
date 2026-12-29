<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$intpagina = 'Accesso operatori'; 
$output = '';

	$output .= '<img src="images/rating_star.png">&nbsp;<a href="sis_admin/main2.php" style="text-decoration: underline;">Intranet Caritas Diocesana</a><br><br>'; 
	
	$suf = '';
	$sql2 = 'SELECT * FROM alt_accessi_rospo WHERE IDOP = '.$_SESSION['idop'];
	$dati2 = mysqli_query($conn, $sql2);
	if (mysqli_num_rows($dati2) > 0)
	   { 
		$_SESSION['multi'] = 'S';
		$suf = '_multicentro';
	   } // rospo multiplo
    $output .= '<img src="images/rating_star.png">&nbsp;<a href="main2'.$suf.'.php" style="text-decoration: underline;">Sistema informativo R.Ospo</a><br><br>';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Osservatorio Caritas Torino e Delegazione Regionale Piemonte VdA | Sistema informativo</title>
  <link href="css/style.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="css/jquery.treeview.css" />
<link rel="stylesheet" type="text/css" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.7.3/themes/base/jquery-ui.css" />
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.18/jquery-ui.min.js"></script>
  <script type="text/javascript" src="js/jquery.treeview.js"></script>
  <script type="text/javascript">
		$(function() {
			$("#tree").treeview({
				collapsed: true,
				animated: "medium",
				control:"#sidetreecontrol",
				persist: "location"
			});
		})
  </script>
<link rel="icon" type="image/png" href="images/favicon.png">
</head>

<body>

<!-- begin #container -->
<div id="container">
<!-- begin #header -->
<div id="header">
<div class="headerBackground">
<div class="headerBackground"><?php include('include/header.inc.php'); ?></div>
</div>
</div>
<div id="corpo">
<!-- inizio corpo pagina -->
<h1><?php echo $intpagina; ?></h1>
<table border="0" width="100%" cellpadding="8" style="margin-top: 20px;">
<tr>
<td>
<?php echo $output; ?>
</td> 
</tr>
<tr>
<td>
<img src="images/rating_star.png">&nbsp;<a href="logout.php" style="text-decoration: underline;">Uscita dal programma</a>
</td> 
</tr>
</table>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<!-- fine corpo pagina -->
</div>
<!-- begin #footer -->
<div id="footer"><?php include('include/footer.inc.php'); ?></div>
<!-- end #header -->
</div>
<!-- end #container -->

</body>
</html>
