<?php 
INCLUDE("include/ctr.inc.php"); 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 

$amsg['1'] = 'La password attuale non &egrave; corretta';
$amsg['2'] = 'La nuova password &egrave; identica alla precedente';
$amsg['3'] = 'Non hai digitato la nuova password';
$amsg['4'] = 'La nuova password &egrave; troppo corta';
$amsg['5'] = 'Hai ridigitato una password diversa';
$amsg['6'] = 'La nuova password non contiene almeno 2 caratteri numerici';
$amsg['7'] = 'La nuova password viene gi&agrave; utilizzata da un altro operatore';

$intpagina = 'Cambio password di accesso';
$motivo = isset($_GET['motivo']) ? htmlspecialchars((string)$_GET['motivo']) : '';
if ($motivo === 'primo_accesso') { $intpagina = 'Impostazione password personale (primo accesso)'; }
elseif ($motivo !== '') { $intpagina .= ' provvisoria'; }
$azione = 'form';
if (isset($_GET['azione'])) { $azione = htmlspecialchars($_GET['azione']); }
$risultato = '';
if (isset($_GET['risultato'])) { $risultato = htmlspecialchars($_GET['risultato']); }
$contenuto = '';


//****************funzioni senza output
switch($azione){
	case 'salva':
		$risultato = salva(); 
		if ($risultato == 'ok')
		   { Header('Location:index.php'); exit; }
		else   
		   { Header('Location:?risultato='.$risultato.($motivo ? '&motivo='.$motivo : '')); exit; }
        break;
	}
//****************funzioni con output
switch($azione){
	case 'form':
		$contenuto=crea_form();
		break;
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

    <title>Caritas Sistema Matriosca - Login</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
							<div class="col-lg-12 d-none d-lg-block" style="text-align: center;">
							<img src="images/nuovo_logo_matriosca.png" style="width: 100%; padding: 20px;">
							</div>
						</div>
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block" style="text-align: center;">
							<img src="images/forum_ridotta.jpg" style="width: 80%;">
							<div style="margin-top: 20px; color: black; font-size: 1.2em;">
							Osservatorio delle povert&agrave; e delle risorse<br>Delegazione Regionale<br>Piemonte Valle d&rsquo;Aosta
						    </div>	
							</div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center" style="margin-top: -30px;">
                                        <h1 class="h4 text-gray-900 mb-4"><?php echo $intpagina; ?></h1>
                                    </div>
									<?php echo $contenuto; ?>
									<!--
                                    <form class="user" action="main1.php" method="post">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user"
                                                name="nigol" placeholder="Inserisci il tuo cognome">
                                        </div>
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user"
                                                name="dwp" placeholder="Inserisci la tua password">
                                        </div>
										<input type="submit" class="btn btn-primary btn-user btn-block" value="Procedi">
                                    </form>
                                    <hr>
                                    <div class="text-center">
                                        <a class="small" href="forgot-password.php">Hai dimenticato la password?</a>
                                    </div>
									-->
                                </div>
								
                            </div>
                        </div>
						<hr>
						<div style="text-align: center; font-size: .7em; padding-bottom: 20px;">
						Responsabile : Antonella Di Fabio <a href="mailto:osservatorio@diocesi.to.it">osservatorio@diocesi.to.it</a> - <a href="mailto:antonella.difabio@hotmail.it">a.difabio@diocesi.to.it</a>
						<br>Sviluppo e aiuto tecnico : Massimo Marighella <a href="mailto:massimo.marighella@gmail.com">massimo.marighella@gmail.com</a>
						</div>
                    </div>
                </div>

            </div>

        </div>

    </div>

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
function crea_form()
   {
    global $risultato, $amsg, $conn, $db_main;
    $idop = $_SESSION['idop'];
    $sql = 'SELECT * FROM '.$db_main.'.accessi WHERE IDOP = '.$idop;
    $dati = mysqli_query($conn, $sql);
    $row=mysqli_fetch_assoc($dati);   
	$output = '';

	if ($risultato)
	   {
	    $output .= '<div style="text-align: center; color: red; margin: 20px 0 20px 0; font-size: .8em;">'.$amsg[$risultato].'. Ripeti la procedura.</div>';
	   }
	$output .= '<div style="border: solid; padding: 15px 10px; font-size: .8em; margin-bottom: -20px;">';
	$output .= '<form id="info" name="info" action="?azione=salva" method="post">';
	$output .= '<div style="font-weight: bold; font-size: 1.2em; margin-bottom: 10px;">';
	$output .= trova_nomeoperatore($idop);
	$output .= '</div>'; 
	$output .= '<div style="margin-bottom: 5px;">Digita la password attuale (o provvisoria) : ';
	$output .= '<input type="password" class="js-pwd-field" name="pwdop1" style="width: 100%;" maxlength="15" required></div>';
	$output .= '<div style="margin-bottom: 5px;">Digita la nuova password : ';
	$output .= '<input type="password" class="js-pwd-field" name="pwdop2" style="width: 100%;" maxlength="15" required><br><font size="1" color="red">( da 8 a 15 caratteri, senza spazi, con obbligo di almeno 2 cifre numeriche )</font></div>';
	$output .= '<div style="margin-bottom: 8px;">Ridigita la nuova password : ';
	$output .= '<input type="password" class="js-pwd-field" name="pwdop3" style="width: 100%;" maxlength="15" required></div>';
	$output .= '<div style="margin-bottom: 10px;"><label style="cursor: pointer;"><input type="checkbox" onclick="var f=document.querySelectorAll(\'.js-pwd-field\'); for(var i=0;i<f.length;i++){f[i].type=this.checked?\'text\':\'password\';}"> Mostra password</label></div>';
	$output .= '<div style="margin-bottom: 5px;"><input type="submit" value="Procedi all&rsquo;aggiornamento" /></div>';
	$output .= '</form>';
	$output .= '</div>';
	return($output);
   }
function salva()
   {
	global $conn, $db_main;
	//******************lettura variabili da form
    $idop = intval($_SESSION['idop']);
	$pwdop1 = trim((string)($_POST['pwdop1'] ?? ''));
	$pwdop2 = trim((string)($_POST['pwdop2'] ?? ''));
	$pwdop3 = trim((string)($_POST['pwdop3'] ?? ''));

    $sql = 'SELECT * FROM '.$db_main.'.accessi WHERE IDOP = '.$idop;
    $dati = mysqli_query($conn, $sql);
    $row=mysqli_fetch_assoc($dati);   

	$risultato = array();
    if (md5($pwdop1) !== $row['PWDCR'] && $pwdop1 <> $row['PWD']) 
       { $risultato[] = '1'; } 

    if ($pwdop2 == $row['PWD'] || md5($pwdop2) === $row['PWDCR']) 
       { $risultato[] = '2'; }

    if (!$pwdop2 || strstr($pwdop2, ' ')) { $risultato[] = '3'; }

    if (strlen($pwdop2)<8 || strlen($pwdop2)>15) { $risultato[] = '4'; }   

    if ($pwdop2<>$pwdop3) { $risultato[] = '5'; }

    $chn=0;
    for ($j=0;$j<strlen($pwdop2);$j++)
     { if (strstr('0123456789',substr($pwdop2,$j,1))) { $chn++; } }

    if ($chn<2) 
       { $risultato[] = '6'; }   
   
    $pwdop2_esc = mysqli_real_escape_string($conn, $pwdop2);
    $pwdcr = md5($pwdop2);
    $sql = 'SELECT IDOP FROM '.$db_main.'.accessi WHERE (PWD = "'.$pwdop2_esc.'" OR PWDCR = "'.$pwdcr.'") AND IDOP != '.$idop;
    $dati = mysqli_query($conn, $sql);
    if (mysqli_num_rows($dati)>0)
      { $risultato[] = '7'; }  

    if (empty($risultato))
	   {
        $oggi=date('Ymd');
        $isql = 'UPDATE '.$db_main.'.accessi SET PWD="'.$pwdop2_esc.'", PWDCR="'.$pwdcr.'", DATAAGG="'.$oggi.'", DATAULTACC="'.$oggi.'" WHERE IDOP = '.$idop; 
        mysqli_query($conn, $isql);
		$risultato = 'ok';
	   }	
	else { $risultato = $risultato[0]; }   

	return($risultato);
   }
?>
