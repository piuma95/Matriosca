<?php
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/vettori.inc.php"); 
INCLUDE("include/functions.inc.php"); 


	$out = '<html><body>'; 
	$out .= '<table>';
	$out .= '<tr>';
	$out .= '<td style="text-align: center; width: 200px; border: solid thin;">Capofamiglia</td>';
	$out .= '<td style="text-align: center; width: 200px; border: solid thin;">Componente</td>';
	$out .= '<td style="text-align: center; width: 200px; border: solid thin;">Legame nucleo</td>';
	$out .= '<td style="text-align: center; width: 180px; border: solid thin;">Codice fiscale</td>';
	$out .= '<td style="text-align: center; width: 80px; border: solid thin;">Genere</td>';
	$out .= '<td style="text-align: center; width: 100px; border: solid thin;">Data nascita</td>';
	$out .= '<td style="text-align: center; width: 100px; border: solid thin;">Età</td>';
	$out .= '<td style="text-align: center; width: 110px; border: solid thin;">Nata/o in</td>';
	$out .= '<td style="text-align: center; width: 110px; border: solid thin;">Comune domicilio</td>';
	$out .= '<td style="text-align: center; width: 110px; border: solid thin;">Telefono</td>';
	$out .= '<td style="text-align: center; width: 110px; border: solid thin;">e-mail</td>';
	$out .= '<td style="text-align: center; width: 80px; border: solid thin;">Disabilità</td>';
	$out .= '<td style="text-align: center; width: 80px; border: solid thin;">% invalidità</td>';
	$out .= '<td style="text-align: center; width: 80px; border: solid thin;">ISEE</td>';
	$out .= '<td style="text-align: center; width: 100px; border: solid thin;">Validità ISEE</td>';
	$out .= '<td style="text-align: center; width: 100px; border: solid thin;">Titolo studio</td>';
	$out .= '<td style="text-align: center; width: 100px; border: solid thin;">Patente guida</td>';
	$out .= '<td style="text-align: center; width: 100px; border: solid thin;">Possesso auto</td>';
	$out .= '<td style="text-align: center; width: 100px; border: solid thin;">Conoscenze informatica</td>';
	$out .= '<td style="text-align: center; width: 100px; border: solid thin;">Situazione lavoro</td>';
	$out .= '<td style="text-align: center; width: 100px; border: solid thin;">Iscrizione CPI</td>';
	$out .= '<td style="text-align: center; width: 100px; border: solid thin;">Soggiorno Italia</td>';
	$out .= '<td style="text-align: center; width: 100px; border: solid thin;">Scadenza PdS</td>';
	$out .= '<td style="text-align: center; width: 100px; border: solid thin;">Rete servizi</td>';
	$out .= '<td style="text-align: center; width: 100px; border: solid thin;">Ammortizzatori sociali</td>';
	$out .= '</tr>';

    $data2 = date('Ymd'); $aidnucleo = array(); $idcentro = $_SESSION['idcentroop'];
	$sql = 'SELECT a1.IDNUCLEO, a2.IDANAG FROM ca2_anag_dett as a1 INNER JOIN ca3_nucleo as a2 USING(IDNUCLEO) INNER JOIN ca3_anagrafe as t3 USING(IDANAG) WHERE a2.TIPOFAM like "T" AND a1.IDCENTRO = '.$idcentro.' AND a1.IN_CARICO <= "'.$data2.'" AND (a1.IN_CARICO_FINE like "" OR a1.IN_CARICO_FINE IS NULL OR a1.IN_CARICO_FINE >= "'.$data2.'") ORDER BY t3.NOMINATIVO'; 
	$dati = mysqli_query($conn,$sql);
	while ($row = mysqli_fetch_row($dati)) { $aidnucleo[$row[0]] = $row[1]; }
	
	foreach ($aidnucleo as $idnucleo => $idanag_tit)
	 {
	  $sql = 'SELECT NOMINATIVO, SESSO, DTNASC, CCAT, CODFISC FROM ca3_anagrafe WHERE IDANAG = '.$idanag_tit;	 
  	  $dati = mysqli_query($conn,$sql);
	  $row = mysqli_fetch_row($dati);
	  $nominativo = $row[0]; $genere = $row[1]; $dtnasc = $row[2]; $eta = calcolo_eta($dtnasc); $legame = 'Capofamiglia'; $codfisc = $row[4];
	  if (!$row[3]) { $naz = 'sconosciuta'; }
	  if (substr($row[3],0,1) != 'Z') { $naz = 'italiana'; }
	  if (substr($row[3],0,1) == 'Z') { $naz = 'straniera'; }
	  //
	  $disabile = ''; $p_inv = 0; $sfd = ''; $isee = ''; $amm_sociali = 'N';
	  // disabilità titolare
	  $sql2 = 'SELECT STATO_INV FROM ca3_scheda_salute WHERE IDANAG = '.$idanag_tit.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
	  $dati2 = mysqli_query($conn,$sql2);
	  if ($dati2)
		 { 
		  $row2 = mysqli_fetch_row($dati2); 
		  if ($row2[0] == 'S') 
			 { 
			  $disabile = 'S';  
			  if ($row2[1]) { $p_inv = $row2[1]; } 
			 }
		 }
	  // fine disabilità titolare   
	  // ISEE famiglia
	  $sql2 = 'SELECT ISEE, ISEE_SCAD FROM ca3_scheda_main WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
	  $dati2 = mysqli_query($conn,$sql2);
	  if ($dati2)
	     { 
	      $row2 = mysqli_fetch_row($dati2); 
		  $isee = $row2[0]; 
		  $isee_scad = $row2[1]; 
		  //if (strstr($row2[2],"P")) { $amm_sociali = 'S'; }
		 }
	  // fine ISEE
	  
	  // domicilio
	  $istat_domicilio = ''; $comune_domicilio = ''; $tel = ''; $email = '';  
	  $sql2 = 'SELECT ISTATRES, ISTATDOM, TEL, EMAIL FROM ca3_scheda_contatti WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
	  $dati2 = mysqli_query($conn,$sql2);
	  if ($dati2)
	     {
		  $row2 = mysqli_fetch_row($dati2); $tel = $row2[2]; $email = strtolower($row2[3]);  
		  if ($row2[1]) 
		     { $istat_domicilio = $row2[1]; }
		  else
		     {
			  if ($row2[0]) { $istat_domicilio = $row2[0]; }
			 }
		  if ($istat_domicilio)
		     {
			  $sql3 = 'SELECT COMUNE, PROV FROM '.$db_main.'.geo_istat_2025 WHERE ISTAT like "'.$istat_domicilio.'"';
			  $dati3 = mysqli_query($conn,$sql3);
			  $row3 = mysqli_fetch_row($dati3);
			  $comune_domicilio = $row3[0].' '.$row3[1];
			 }
	     }
    
	  // skill titolare
	  $titstu = ''; $patente = ''; $office = ''; $auto = '';
	  $sql2 = 'SELECT TITSTU, PATENTE, OFFICE, AUTO, TITSTU_RIC FROM ca3_scheda_skill WHERE IDANAG = '.$idanag_tit.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
	  $dati2 = mysqli_query($conn,$sql2);
	  if ($dati2)
	     { 
	      $row2 = mysqli_fetch_row($dati2); 
		  if ($row2[0]) 
			 { 
			  $titstu = $atitstu[$row2[0]]; 
			  if ($row2[3] == 'S') { $titstu .= ' (RIC)'; }
			 } 
		  if ($row2[1]) { $patente = $row2[1]; } 
		  if ($row2[2]) { $office = $row2[2]; } 
		  if ($row2[3]) { $auto = $row2[3]; } 
		 }
    
	  // lavoro 
	  $sitlav = ''; $cpi = '';
	  $sql2 = 'SELECT SITLAV, ISCR_CPI FROM ca3_scheda_lavoro WHERE IDANAG = '.$idanag_tit.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
	  $dati2 = mysqli_query($conn,$sql2);
	  if ($dati2)
	     { 
	      $row2 = mysqli_fetch_row($dati2); 
		  if ($row2[0]) { $sitlav = $asitlav[$row2[0]]; $cpi = $row2[1]; } 
		 }
    
	  // stato soggiorno 
	  $soggiorno = ''; $scadenza = '';
	  if ($naz == 'straniera') 
	     {
		  $sql2 = 'SELECT EX_CTTD, EX_DTSCAD FROM ca3_anagrafe WHERE IDANAG = '.$idanag_tit;
		  $dati2 = mysqli_query($conn,$sql2);
		  $row2 = mysqli_fetch_row($dati2); 
		  if ($row2[0]) { $soggiorno = $aex_cttd[$row2[0]]; }
		  if ($row2[1]) { $scadenza = ctod($row2[1]); }
	     }
    
	  // servizi pubblici
	  $rete = '';
	  $sql2 = 'SELECT RETE, RETE_STATO FROM ca3_scheda_rete WHERE IDANAG = '.$idanag_tit.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
	  $dati2 = mysqli_query($conn,$sql2);
	  if ($dati2)
		 { 
		  $row2 = mysqli_fetch_row($dati2); 
		  if ($row2[0] AND $row2[1] != "E") { $rete = $arete[$row2[0]]; } 
		 }

	  // ammortizzatori in reddito
	  $sql2 = 'SELECT TIPO_REDDITO FROM ca3_bilancio_familiare WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro.' AND ANNO like "'.date('Y').'" AND (TIPO_REDDITO like "L" OR TIPO_REDDITO like "Y")';
	  $dati2 = mysqli_query($conn,$sql2);
	  if (mysqli_num_rows($dati2) > 0) { $amm_sociali = 'S'; } 
    
// legami familiari
	  $sql4 = 'SELECT a2.NOMINATIVO, a2.SESSO, a2.DTNASC, a2.CCAT, a1.IDANAG, a1.TIPOFAM, a2.CODFISC FROM ca3_nucleo as a1 INNER JOIN ca3_anagrafe as a2 USING(IDANAG) WHERE a1.TIPOFAM not like "T" AND a1.IDNUCLEO = '.$idnucleo.' AND (a1.DATAFINE IS NULL OR a1.DATAFINE like "")';	 
	  $dati4 = mysqli_query($conn,$sql4);
	  if (mysqli_num_rows($dati4) == 0) { $legame = 'Persona sola'; }
    
	  $out .= '<tr>';
	  $out .= '<td style="border: solid thin;">'.$nominativo.'</td>';
	  $out .= '<td style="border: solid thin;">'.$nominativo.'</td>';
	  $out .= '<td style="border: solid thin;">'.$legame.'</td>';
	  $out .= '<td style="border: solid thin; text-align: center;">'.$codfisc.'</td>';
	  $out .= '<td style="border: solid thin; text-align: center;">'.$genere.'</td>';
	  $out .= '<td style="border: solid thin; text-align: center;">'.ctod($dtnasc).'</td>';
	  $out .= '<td style="border: solid thin; text-align: center;">'.$eta.'</td>';
	  $out .= '<td style="border: solid thin; text-align: center;">'.$naz.'</td>';
	  $out .= '<td style="border: solid thin;">'.$comune_domicilio.'</td>';
	  $out .= '<td style="border: solid thin;">'.$tel.'</td>';
	  $out .= '<td style="border: solid thin;">'.$email.'</td>';
	  $out .= '<td style="border: solid thin; text-align: center;">'.$disabile.' </td>';
	  $out .= '<td style="border: solid thin;">'.$p_inv.' </td>';
	  $out .= '<td style="border: solid thin; text-align: right;">'.number_format($isee,2,',','').' </td>';
	  $out .= '<td style="border: solid thin; text-align: center;">'.$isee_scad.' </td>';
	  $out .= '<td style="border: solid thin;">'.$titstu.'</td>';
	  $out .= '<td style="border: solid thin; text-align: center;">'.$patente.'</td>';
	  $out .= '<td style="border: solid thin; text-align: center;">'.$auto.'</td>';
	  $out .= '<td style="border: solid thin; text-align: center;">'.$office.'</td>';
	  $out .= '<td style="border: solid thin;">'.$sitlav.'</td>';
	  $out .= '<td style="border: solid thin; text-align: center;">'.$cpi.'</td>';
	  $out .= '<td style="border: solid thin;">'.$soggiorno.'</td>';
	  $out .= '<td style="border: solid thin; text-align: center;">'.$scadenza.'</td>';
	  $out .= '<td style="border: solid thin;">'.$rete.'</td>';
	  $out .= '<td style="border: solid thin;">'.$amm_sociali.'</td>';
	  $out .= '</tr>';	 
	  	 
	  $dati4 = mysqli_query($conn,$sql4);
	  if (mysqli_num_rows($dati4) > 0) 
	     { 
		  while ($row4 = mysqli_fetch_row($dati4))
		   {
			  $idanag = $row4[4];
			  $nominativo_fam = $row4[0]; $genere = $row4[1]; $dtnasc = $row4[2]; $codfisc = $row4[6]; 
			  $eta = calcolo_eta($dtnasc); $legame = $atipofam[$row4[5]];
			  if (!$row4[3]) { $naz = 'sconosciuta'; }
			  if (substr($row4[3],0,1) != 'Z') { $naz = 'italiana'; }
			  if (substr($row4[3],0,1) == 'Z') { $naz = 'straniera'; }
			  //
			  $disabile = ''; $p_inv = 0; 
			  // disabilità familiare
			  $sql2 = 'SELECT STATO_INV, PERC_INV FROM ca3_scheda_salute WHERE IDANAG = '.$idanag.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
			  $dati2 = mysqli_query($conn,$sql2);
			  if ($dati2)
				 { 
			      $row2 = mysqli_fetch_row($dati2); 
				  if ($row2[0] == 'S') 
				     { 
				      $disabile = 'S';  
				      if ($row2[1]) { $p_inv = $row2[1]; } 
					 }
				 }
			  // skill familiare
			  $titstu = ''; $patente = ''; $office = ''; $auto = ''; 
			  $sql2 = 'SELECT TITSTU, PATENTE, OFFICE, TITSTU_RIC FROM ca3_scheda_skill WHERE IDANAG = '.$idanag.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
			  $dati2 = mysqli_query($conn,$sql2);
			  if ($dati2)
				 { 
				  $row2 = mysqli_fetch_row($dati2); 
				  if ($row2[0]) 
				     { 
				      $titstu = $atitstu[$row2[0]]; 
					  if ($row2[3] == 'S') { $titstu .= ' (RIC)'; }
					 } 
				  if ($row2[1]) { $patente = $row2[1]; } 
				  if ($row2[2]) { $office = $row2[2]; } 
				  if ($row2[3]) { $auto = $row2[3]; } 
				 }
			  // lavoro familiare
			  $sitlav = ''; $cpi = '';
			  $sql2 = 'SELECT SITLAV, ISCR_CPI FROM ca3_scheda_lavoro WHERE IDANAG = '.$idanag.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
			  $dati2 = mysqli_query($conn,$sql2);
			  if ($dati2)
				 { 
				  $row2 = mysqli_fetch_row($dati2); 
				  if ($row2[0]) { $sitlav = $asitlav[$row2[0]]; $cpi = $row2[1]; } 
				 }
			  // stato soggiorno familiare
              $soggiorno = ''; $scadenza = '';
              if ($naz == 'straniera') 
                 {
                  $sql2 = 'SELECT EX_CTTD, EX_DTSCAD FROM ca3_anagrafe WHERE IDANAG = '.$idanag;
                  $dati2 = mysqli_query($conn,$sql2);
                  $row2 = mysqli_fetch_row($dati2); 
                  if ($row2[0]) { $soggiorno = $aex_cttd[$row2[0]]; }
                  if ($row2[1]) { $scadenza = ctod($row2[1]); }
                 }
			  // servizi pubblici familiare
			  $rete = '';
			  $sql2 = 'SELECT RETE, RETE_STATO FROM ca3_scheda_rete WHERE IDANAG = '.$idanag.' AND IDCENTRO = '.$idcentro.' ORDER BY DATAAGG DESC';
			  $dati2 = mysqli_query($conn,$sql2);
			  if ($dati2)
				 { 
				  $row2 = mysqli_fetch_row($dati2); 
				  if ($row2[0] AND $row2[1] != "E") { $rete = $arete[$row2[0]]; } 
				 }
			  $out .= '<tr>';
			  $out .= '<td style="border: solid thin;">'.$nominativo.'</td>';
			  $out .= '<td style="border: solid thin;">'.$nominativo_fam.'</td>';
			  $out .= '<td style="border: solid thin;">'.$legame.'</td>';
			  $out .= '<td style="border: solid thin; text-align: center;">'.$codfisc.'</td>';
			  $out .= '<td style="border: solid thin; text-align: center;">'.$genere.'</td>';
			  $out .= '<td style="border: solid thin; text-align: center;">'.ctod($dtnasc).'</td>';
			  $out .= '<td style="border: solid thin; text-align: center;">'.$eta.'</td>';
			  $out .= '<td style="border: solid thin; text-align: center;">'.$naz.'</td>';
			  $out .= '<td style="border: solid thin;">'.$comune_domicilio.'</td>';
			  $out .= '<td style="border: solid thin;">'.$tel.'</td>';
			  $out .= '<td style="border: solid thin;">'.$email.'</td>';
			  $out .= '<td style="border: solid thin; text-align: center;">'.$disabile.' </td>';
			  $out .= '<td style="border: solid thin;">'.$p_inv.' </td>';
			  $out .= '<td style="border: solid thin; text-align: right;">'.number_format($isee,2,',','').' </td>';
			  $out .= '<td style="border: solid thin; text-align: center;">'.$isee_scad.' </td>';
			  $out .= '<td style="border: solid thin;">'.$titstu.'</td>';
			  $out .= '<td style="border: solid thin; text-align: center;">'.$patente.'</td>';
			  $out .= '<td style="border: solid thin; text-align: center;">'.$auto.'</td>';
			  $out .= '<td style="border: solid thin; text-align: center;">'.$office.'</td>';
			  $out .= '<td style="border: solid thin;">'.$sitlav.'</td>';
			  $out .= '<td style="border: solid thin; text-align: center;">'.$cpi.'</td>';
			  $out .= '<td style="border: solid thin;">'.$soggiorno.'</td>';
			  $out .= '<td style="border: solid thin; text-align: center;">'.$scadenza.'</td>';
			  $out .= '<td style="border: solid thin;">'.$rete.'</td>';
			  $out .= '<td style="border: solid thin;">'.$amm_sociali.'</td>';
			  $out .= '</tr>';	 
		   }
		 } 
	  
	  
	 }
	$out .= '</table>';
	$out .= '</body></html>'; 
	   
	$nomefile = 'estrazione_multipla_'.date('Ymd').'.xls'; 
	header('Content-Type: ms-excel/application');
	header('Content-Disposition:  attachment; filename='.$nomefile);

	echo $out;
	exit();
   
	   
function calcolo_eta($dtnasc)
{
	  // calcolo eta
	  $eta = 'sconosciuta';
	  if ($dtnasc)
	     {
		  $nmesi = datediff('M',$dtnasc,date('Ymd'));
		  if ($nmesi < 12) { $eta = 'Mesi '.$nmesi; } else { $eta = floor($nmesi/12); }
		 }
	  // fine
	return $eta;
}
?>
