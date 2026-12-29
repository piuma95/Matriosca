<?php
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 
INCLUDE("include/vettori.inc.php"); 

//$nigol = filter_input (INPUT_POST, 'nigol');
$nigol = mysqli_real_escape_string($conn, $_POST['nigol']);

if ($_POST['dwp'] AND !empty($nigol))
   {
	$pwdcr = md5(mysqli_real_escape_string($conn, $_POST['dwp']));
	
    $interr='SELECT * FROM '.$db_main.'.accessi WHERE LOGIN like "'.$nigol.'" AND PWDCR like "'.$pwdcr.'" AND OPERA like "S"'; 
    $result = mysqli_query($conn, $interr); 
    if (mysqli_num_rows($result)==0)
       {
	    header('Location:error.php?iderr=1'); exit;
       }
    else
       {
        $row=mysqli_fetch_assoc($result);
		// registra ultimo accesso
		$isql = 'UPDATE '.$db_main.'.accessi SET DATAULTACC = "'.date('Ymd').'" WHERE IDOP = '.$row['IDOP'];
		mysqli_query($conn, $isql);
		
		// amministratori
		if ($row['LIVELLO'] == 1)
		   { 
			session_start();
			$_SESSION['sid'] = session_id();
			$_SESSION['idop'] = $row['IDOP'];
			$_SESSION['livop'] = $row['LIVELLO'];
			$_SESSION['nomeop'] = 'Amministratore';
			$_SESSION['intraop'] = $row['INTRANET_NEW'];
			$_SESSION['admin'] = 'S';
			header('Location:main2_admin.php'); exit;
		   }
		
		$datascad = '';
		if ($row['DATAAGG']) 
		   { $dataagg = $row['DATAAGG']; $datascad = somma_data("M",$dataagg,3); }
		$livello = $row['LIVELLO'];
		$intranet = $row['INTRANET_NEW'];

	    // controllo scadenza
		if (!$datascad OR $datascad < date('Ymd'))
		   {
			session_start();
			$_SESSION['sid'] = session_id();
			$_SESSION['idop'] = $row['IDOP'];
			$_SESSION['nomeop'] = $row['NOMINATIVO'];
			
			header('Location:chpwd_unif.php?motivo=scaduta'); exit;
		   }

		// bivio
		if ($livello > 1 AND $intranet != '0')
		   {
			session_start();
			$_SESSION['sid'] = session_id();
			$_SESSION['idop'] = $row['IDOP'];
			$_SESSION['nomeop'] = $row['NOMINATIVO'];
			$_SESSION['livop'] = $row['LIVELLO'];
			$_SESSION['iddiocesiop'] = $row['IDDIOCESI']; $_SESSION['diocesiop'] = trova_diocesi($row['IDDIOCESI']);
			$_SESSION['idcentroop'] = $row['IDCENTRO']; $_SESSION['centroop'] = trova_centro($row['IDCENTRO']);
			$_SESSION['intraop'] = $row['INTRANET_NEW'];
			$_SESSION['bivio'] = 'S';
			
			header('Location:main2_bivio.php'); exit;     
		   }
	   
		// solo intranet
		if ($intranet != '0')
		   { 
			session_start();
			$_SESSION['sid'] = session_id();
			$_SESSION['idop'] = $row['IDOP'];
			$_SESSION['nomeop'] = $row['NOMINATIVO'];
			//$_SESSION['intraop'] = $row['INTRANET'];
			$_SESSION['intraop'] = $row['INTRANET_NEW'];
			
	        header('Location:sis_admin/main2.php'); exit; 
		   }
	    
		// solo ascolti referente Diocesi
		if ($livello == 2)
		   { 
			session_start();
			$_SESSION['sid'] = session_id();
			$_SESSION['idop'] = $row['IDOP'];
			$_SESSION['iddiocesiop'] = $row['IDDIOCESI']; $_SESSION['diocesiop'] = trova_diocesi($row['IDDIOCESI']);
			$_SESSION['livop'] = $row['LIVELLO'];
			$_SESSION['nomeop'] = $row['NOMINATIVO'];
			$_SESSION['emailop'] = $row['EMAIL'];
			
			header('Location:main2_2.php'); } 
	       }	
		   
		
		// solo ascolti referente operatore osservatore e operatore servizi
		if ($livello > 2)
		   { 
			session_start();
			$_SESSION['sid'] = session_id();
			$_SESSION['idop'] = $row['IDOP'];
			$_SESSION['nomeop'] = $row['NOMINATIVO'];
			$_SESSION['emailop'] = $row['EMAIL'];
			
			$sql2 = 'SELECT * FROM '.$db_main.'.alt_accessi_rospo WHERE IDOP = '.$row['IDOP'];
			$dati2 = mysqli_query($conn, $sql2);
			if (mysqli_num_rows($dati2) > 0)
			   { 
			    $_SESSION['multi'] = 'S';
			    header('Location:main2_multicentro.php'); exit; 
			   } // rospo multiplo

		    // verificare che il centro sia attivo
			$sql2 = 'SELECT DATAFINE FROM ca2_centri WHERE IDCENTRO = '.$row['IDCENTRO'];
			$dati2 = mysqli_query($conn, $sql2);
			$row2 = mysqli_fetch_row($dati2);
			if ($row2[0]) { header('Location:error.php?iderr=4'); EXIT; }
			//
			   
			$_SESSION['iddiocesiop'] = $row['IDDIOCESI']; $_SESSION['diocesiop'] = trova_diocesi($row['IDDIOCESI']);
			$_SESSION['livop'] = $row['LIVELLO'];
			$_SESSION['idcentroop'] = $row['IDCENTRO']; $_SESSION['centroop'] = trova_centro($row['IDCENTRO']);

		    // verificare utilizzo emporio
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

			// addetti servizi
			if ($livello == 6)
			   { 
		        $_SESSION['idservop'] = $row['SERVIZI']; 
				
				header('Location:main2_6.php'); exit; 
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
               }				   
			
			header('Location:main2.php'); exit; 
       } 
   }   
else
   {
    header('Location:error.php?iderr=2'); EXIT;
   }

?>


