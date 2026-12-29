<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

$azione = '';
if (isset($_GET['azione'])) { $azione = htmlspecialchars($_GET['azione']); }
if (isset($_POST['azione'])) { $azione = htmlspecialchars($_POST['azione']); }
$idnucleo = 0;
if (isset($_GET['idnucleo'])) { $idnucleo = filter_input (INPUT_GET, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }
if (isset($_POST['idnucleo'])) { $idnucleo = filter_input (INPUT_POST, 'idnucleo', FILTER_SANITIZE_NUMBER_INT); }

$abgcolor = array('#FAEBD7', '#ACE1AF', '#F4C430', '#CADABA', '#E5E4E2', );   

$output = '';

if ($azione == 'elenco_interventi')
   { 
    $output .= '<table border="0" width="98%" cellpadding="4" align="center" rules="rows" style="margin-top: 20px; border: solid; font-size: .9em;">';
	$output .= '<tr bgcolor="#dddddd"><td valign="top" colspan="3" style="padding: 12px; font-weight: bold; color: #660000; ">';
	$output .= '<b>Elenco richieste ricevute e interventi effettuati per la persona o per la famiglia</b>';
	$output .= '</td></tr>'; 
	$output .= '<tr style="background-color: #dddddd;">';
	$output .= '<td style="font-weight: bold; width: 15%; padding-left: 12px;">DATA</td>';
	$output .= '<td style="font-weight: bold; width: 50%;">INTERVENTO</td>';
	$output .= '<td style="font-weight: bold; width: 35%;">CENTRO DI ASCOLTO</td>';
	$output .= '</tr>'; 	
	$ceint = 'N'; 
    for ($anno=date('Y');$anno>=2026;$anno--) // gestione SIGLA
        {
		 $n = 0; 
	     $sql2 = 'SELECT IDCENTRO, SIGLA, DATADEC, DATASCAD, DECISIONE FROM ca3_interventi_'.$anno.' WHERE IDNUCLEO = '.$idnucleo.' ORDER BY DATADEC DESC';
		 $dati2 = mysqli_query($conn,$sql2); 
		 if (mysqli_num_rows($dati2) > 0)
		    {
			 $ceint = 'S';	
			 $output .= '<tr style="background-color: '.$abgcolor[$n].';">';
			 $output .= '<td colspan="5" style="padding-left: 12px; font-weight: bold; ">';
			 $output .= 'ANNO '.$anno;
			 $output .= '</td>'; 
			 $output .= '</tr>'; 	
		     while ($row2=mysqli_fetch_assoc($dati2))
			  {
			   $output .= '<tr>';
			   $output .= '<td style="padding-left: 12px; vertical-align: top;">';
			   $output .= ctod($row2['DATADEC']);
			   if ($row2['DATASCAD']) { $output .= '<br>'.ctod($row2['DATASCAD']); }
			   $output .= '</td>'; 
			   $output .= '<td style="vertical-align: top;">';
			   $output .= trova_intervento26($row2['SIGLA']);
			   if ($row2['DECISIONE']) 
			      { $output .= '<span style="color: red; margin-left: 5px; font-style: italic;">('.$adecisione[$row2['DECISIONE']].')</span>'; }
			   $output .= '</td>'; 
			   $output .= '<td style="vertical-align: top;">'.trova_diocesi_centro($row2['IDCENTRO']).'</td>';
			   $output .= '</tr>'; 
			  }
			}
		} 
	$anno = 2025;	// gestione IDINTERVENTO
	 $n = 0; 
	 $sql2 = 'SELECT IDCENTRO, IDINTERVENTO, DATARIC, DATASCAD, DECISIONE FROM ca3_interventi_'.$anno.' WHERE IDNUCLEO = '.$idnucleo.' ORDER BY DATARIC DESC';
	 $dati2 = mysqli_query($conn,$sql2); 
	 if (mysqli_num_rows($dati2) > 0)
		{
		 $ceint = 'S';	
		 $output .= '<tr style="background-color: '.$abgcolor[$n].';">';
		 $output .= '<td colspan="5" style="padding-left: 12px; font-weight: bold; ">';
		 $output .= 'ANNO '.$anno;
		 $output .= '</td>'; 
		 $output .= '</tr>'; 	
		 while ($row2=mysqli_fetch_assoc($dati2))
		  {
		   $output .= '<tr>';
		   $output .= '<td style="padding-left: 12px; vertical-align: top;">';
		   $output .= ctod($row2['DATARIC']);
		   if ($row2['DATASCAD']) { $output .= '<br>'.ctod($row2['DATASCAD']); }
		   $output .= '</td>'; 
		   $output .= '<td style="vertical-align: top;">';
		   $output .= trova_intervento($row2['IDINTERVENTO']);
		   if ($row2['DECISIONE']) 
			  { $output .= '<span style="color: red; margin-left: 5px; font-style: italic;">('.$adecisione[$row2['DECISIONE']].')</span>'; }
		   $output .= '</td>'; 
		   $output .= '<td style="vertical-align: top;">'.trova_diocesi_centro($row2['IDCENTRO']).'</td>';
		   $output .= '</tr>'; 
		  }
		}
	if ($ceint == 'N') { $output .= '<tr><td colspan="5" style="padding: 10px 0 10px 12px;">Nessun intervento presente in archivio</td></tr>'; }
	$output .= '</table>';
   }   

if ($azione == 'elenco_servizi')
   { 
    $output .= '<table border="0" width="98%" cellpadding="4" align="center" rules="rows" style="margin-top: 20px; border: solid; font-size: .9em;">';
	$output .= '<tr bgcolor="#dddddd"><td valign="top" colspan="3" style="padding: 12px; font-weight: bold; color: #660000;">';
	$output .= '<b>Elenco e quantit&agrave; di servizi fruiti dalla persona</b>';
	$output .= '</td></tr>'; 
	$output .= '<tr style="background-color: #dddddd;">';
	$output .= '<td style="padding-left: 12px; font-weight: bold; width: 65%;">CENTRO EROGATORE</td>';
	$output .= '<td style="font-weight: bold; width: 25%;">TIPO SERVIZIO</td>';
	$output .= '<td style="text-align: center; font-weight: bold; width: 10%;">PASSAGGI</td>';
	$output .= '</tr>'; 	
	$ceserv = 'N';
    for ($anno=date('Y');$anno>=2025;$anno--)
        {
		 $n = 0; $aqta = array(); $ceanno = 'N';
	     $sql2 = 'SELECT IDSERVIZIO, count(*) FROM ca3_servizi_gg_'.$anno.' WHERE IDNUCLEO = '.$idnucleo.' GROUP BY IDSERVIZIO';
		 $dati2 = mysqli_query($conn,$sql2); 
		 while ($row2 = mysqli_fetch_row($dati2)) { $aqta[$row2[0]] = $row2[1]; $ceanno = 'S'; }
		 
		 if ($ceanno == 'S')
		    {
			 $ceserv = 'S';
			 $output .= '<tr style="background-color: '.$abgcolor[$n].';">';
			 $output .= '<td colspan="3" style="padding-left: 12px; font-weight: bold; ">';
			 $output .= 'ANNO '.$anno;
			 $output .= '</td>'; 
			 $output .= '</tr>'; 	
		     foreach ($aqta as $idservizio => $qta)
			  {
			   $sql3 = 'SELECT * FROM ca3_servizi WHERE IDSERVIZIO = '.$idservizio;	  
			   $dati3 = mysqli_query($conn,$sql3); 
			   $row3 = mysqli_fetch_assoc($dati3);
			   $output .= '<tr>';
			   $output .= '<td style="padding-left: 12px;">';
			   $output .= trova_diocesi_centro($row3['IDCENTRO']);
			   if ($row3['NOME']) { $output .= ' '.$row3['NOME']; }
			   $output .= '</td>'; 
			   $output .= '<td style="">';
			   $output .= $atipo_s[$row3['TIPO']]; 
			   $output .= '</td>'; 
			   $output .= '<td style="text-align: center;">';
			   $output .= $qta; 
			   $output .= '</td>'; 
			   $output .= '</tr>'; 	
			  }
			}
		} 
	if ($ceserv == 'N') { $output .= '<tr><td colspan="3" style="padding: 10px 0 10px 12px;">Nessun servizio erogato presente in archivio</td></tr>'; }
	$output .= '</table>';
	
   }   

?>
<!DOCTYPE html>
<html>

<head>
    <title>Caritas Sistema Matriosca</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
		<!-- js specifici -->

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="images/favicon.png">

</head>

<body><?php echo $output; ?></body>

</html>