<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

	$output = '';
	
	$output .= '<html><body>';
	$output .= '<table border="1">';
	$output .= '<tr>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>ID Matriosca</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Nominativo</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Codice Fiscale</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Genere</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Data nascita</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Luogo nascita</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Stato Nazione nascita</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Data inizio supporto</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Data chiusura supporto</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Provenienza/Invio</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Numero pratica CdA</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Numero pratica FEAD</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Ultimo aggiornamento</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Componenti nucleo</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Numero figli</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Numero minori</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Stato civile</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>ISEE</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Scadenza ISEE</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Senza dimora</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Parrocchia</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Residenza</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Domicilio</b></td>';
	$output .= '<td align="center" bgcolor="#DDDDDD"><b>Telefono</b></td>';
	$output .= '</tr>';

    $sql = 'SELECT t2.IDNUCLEO FROM ca2_anag_dett as t1 INNER JOIN ca3_nucleo as t2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as t3 USING(IDANAG) WHERE t1.IDCENTRO = '.$_SESSION['idcentroop'].' AND t2.TIPOFAM like "T" ORDER BY t3.NOMINATIVO'; 
    $dati = mysqli_query($conn, $sql); 	
	while ($row = mysqli_fetch_row($dati))
	     {
		  $idnucleo = $row[0];
		  $sql_anag = 'SELECT t1.* FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t2.TIPOFAM like "T" AND t2.IDNUCLEO = '.$idnucleo;
		  $dati_anag = mysqli_query($conn, $sql_anag); 	
		  $row_anag = mysqli_fetch_assoc($dati_anag);
		  $naz = ''; $lgnasc = ''; 
		  if ($row_anag['CCAT'])
		     {
			  $ccat = $row_anag['CCAT'];
			  if (substr($ccat,0,1) != 'Z') { $naz = 'ITALIA'; $lgnasc = trova_ccat($ccat); }
			  else { $naz = trova_stato($ccat); }
			 }
		  // carico
		  $sql_dett = 'SELECT IN_CARICO, IN_CARICO_FINE, NUMPRA, ULTAGG, CONSENSO, NUMFEAD FROM ca2_anag_dett WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_SESSION['idcentroop']; 
		  $dati_dett = mysqli_query($conn, $sql_dett); 	
		  $row_dett = mysqli_fetch_assoc($dati_dett);
		  $in_carico = ctod($row_dett['IN_CARICO']); $in_carico_fine = '';
		  if ($row_dett['IN_CARICO_FINE']) { $in_carico_fine .= ctod($row_dett['IN_CARICO_FINE']); }
		  // famiglia
		  $nucleo = 1; $figli = 0; $minori = 0;
		  $sql_fam = 'SELECT t1.TIPOFAM, t2.DTNASC FROM ca3_nucleo as t1 INNER JOIN ca3_anagrafe as t2 USING(IDANAG) WHERE t1.IDNUCLEO = '.$idnucleo.' AND (t1.DATAFINE IS NULL OR t1.DATAFINE like "") AND t1.TIPOFAM not like "T"'; 
		  $dati_fam = mysqli_query($conn, $sql_fam); 	
		  if (mysqli_num_rows($dati_fam) > 0)
		     {
			  while ($row_fam = mysqli_fetch_row($dati_fam))
			   {
				$nucleo++;
				if ($row_fam[0] == 'F') { $figli++; }
				//$annomagg = date('Y') - 18;
				//if ($row_fam[1] AND substr($row_fam[1],0,4) >= $annomagg) { $minori++; }
				if ($row_fam[1] AND datediff("A",$row_fam[1],date('Ymd')) < 18) { $minori++; }
			   }
			 }  
		  // _main 
		  $statociv = ''; $isee = ''; $isee_scad = '';
		  $sql_main = 'SELECT STATO, ISEE, ISEE_SCAD FROM ca3_scheda_main WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_SESSION['idcentroop'].' ORDER BY DATAAGG DESC'; 
		  $dati_main = mysqli_query($conn, $sql_main); 	
		  if (mysqli_num_rows($dati_main) > 0)
		     {
			  $row_main = mysqli_fetch_row($dati_main);
			  if ($row_main[0]) { $statociv = $astatociv[$row_main[0]]; }
			  if ($row_main[2]) { $isee = number_format($row_main[1],2,',',''); $isee_scad = substr($row_main[2],0,4); }
			 } 
		  // contatti 
		  $sfd = 'N'; $parrocchia = ''; $residenza = ''; $domicilio = ''; $tel = '';
		  $sql_cont = 'SELECT SFD, CODICE_P, INDRES, ISTATRES, TEL, SFD_SPEC, INDDOM, ISTATDOM FROM ca3_scheda_contatti WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$_SESSION['idcentroop'].' ORDER BY DATAAGG DESC'; 
		  $dati_cont = mysqli_query($conn, $sql_cont); 	
		  if (mysqli_num_rows($dati_cont) > 0)
		     {
			  $row_cont = mysqli_fetch_row($dati_cont);
			  $sfd = 'N';
			  if ($row_cont[0] AND $row_cont[0] == 'S') { $sfd = $asfd[substr($row_cont[5],0,1)]; }
			  if ($row_cont[1]) { $parrocchia = trova_parrocchia($row_cont[1]); }
			  if ($row_cont[2] AND $row_cont[3]) { $residenza = trova_comune($row_cont[3],'S').' '.$row_cont[2]; }
			  if ($row_cont[6] AND $row_cont[7]) { $domicilio = trova_comune($row_cont[7],'S').' '.$row_cont[6]; }
			  if ($row_cont[4]) { $tel = $row_cont[4]; }
			 } 
		  
		  $output .= '<tr bgcolor="#ffffff">';
		  $output .= '<td style="text-align: center;">'.$idnucleo.'</td>'; 
		  $output .= '<td style="">'.$row_anag['NOMINATIVO'].'</td>'; 
		  $output .= '<td style="text-align: center;">'.$row_anag['CODFISC'].'</td>';
		  $output .= '<td style="text-align: center;">'.$row_anag['SESSO'].'</td>';
		  $output .= '<td style="text-align: center;">'.ctod($row_anag['DTNASC']).'</td>';
		  $output .= '<td style="">'.$lgnasc.'</td>'; 
		  $output .= '<td style="">'.$naz.'</td>'; 
		  $output .= '<td style="text-align: center;">'.$in_carico.'</td>';
		  $output .= '<td style="text-align: center;">'.$in_carico_fine.'</td>';
		  $output .= '<td style="text-align: center;">'.$row_dett['CONSENSO'].'</td>';
		  $output .= '<td style="text-align: center;">'.$row_dett['NUMPRA'].'</td>';
		  $output .= '<td style="text-align: center;">'.$row_dett['NUMFEAD'].'</td>';
		  $output .= '<td style="text-align: center;">'.ctod($row_dett['ULTAGG']).'</td>';
		  $output .= '<td style="text-align: center;">'.$nucleo.'</td>';
		  $output .= '<td style="text-align: center;">'.$figli.'</td>';
		  $output .= '<td style="text-align: center;">'.$minori.'</td>';
		  $output .= '<td style="">'.$statociv.'</td>';
		  $output .= '<td style="">'.$isee.'</td>';
		  $output .= '<td style="text-align: center;">'.$isee_scad.'</td>';
		  $output .= '<td style="text-align: center;">'.$sfd.'</td>';
		  $output .= '<td style="">'.$parrocchia.'</td>';
		  $output .= '<td style="">'.$residenza.'</td>';
		  $output .= '<td style="">'.$domicilio.'</td>';
		  $output .= '<td style="">'.$tel.'</td>';
		  $output .= '</tr>';
		 } 
	$output .= '</table>';
	$output .= '</body></html>';

	$nomefile = 'elenco_'.date('Ymd').'.xls'; 
	header('Content-Type: ms-excel/application');
	header('Content-Disposition:  attachment; filename='.$nomefile);

	echo $output;
	exit();

?>