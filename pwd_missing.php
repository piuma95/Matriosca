<?php 

$azione = 'richiesta';
if (isset($_GET['azione'])) { $azione = filter_input (INPUT_GET, 'azione', FILTER_SANITIZE_STRING); }
if (isset($_POST['azione'])) { $azione = filter_input (INPUT_POST, 'azione', FILTER_SANITIZE_STRING); }

$output = '<div style="border: solid; padding: 20px 10px;">';

if ($azione == 'richiesta')
   {
	$output .= '<form method="post" action="?azione=invio">';
	$output .= 'Richiesta nuove credenziali<br>';
	$output .= '<br>';
	$output .= 'Cognome e nome :<br><input type="text" name="nominativo" style="width: 100%;" required>';
	$output .= '<br>';
	$output .= 'e-mail :<br><input type="text" name="email" style="width: 100%;" required>';
	$output .= '<br>';
	$output .= 'Centro :<br><input type="text" name="centro" style="width: 100%;" required>';
	$output .= '<br><br>';
	$output .= '<input type="submit" value="Invia richiesta" style="">';
	$output .= '</form>';
   }	

if ($azione == 'msg_rit')
   {
	$output .= 'Se sei un operatore gi&agrave; registrato riceverai le nuove credenziali nel pi&ugrave; breve tempo possibile.<br>';
	$output .= 'In caso contrario invia una mail a massimo.marighella@gmail.com specificando il Centro di appartenenza.<br>';
	$output .= 'Grazie<br><br>';
	$output .= '<a href="index.php">Torna alla pagina di accesso</a>';
   }
   
if ($azione == 'invio')
   {
	   
	// pwd_missing.php - form "Accesso operatori - Richiesta nuove credenziali" (versione anti-abuso, 2026-11-11, compatibile PHP 5.4+)

	function torna($esito = '') {
		//header('Location: index.php' . ($esito ? '?invio=' . $esito : ''));
		header('Location: ?azione=msg_rit' . ($esito ? '&invio=' . $esito : ''));
		exit;
	}

	if ($_SERVER['REQUEST_METHOD'] !== 'POST') torna();

	// 1) campo trappola: invisibile alle persone, i bot lo compilano
	if (!empty($_POST['sito_web'])) torna('ok');
	
	// 2) campi: lunghezze ragionevoli, niente a capo ne' link, email valida davvero
	$nominativo  = isset($_POST['nominativo'])  ? trim((string)$_POST['nominativo'])  : '';
	if ($nominativo === '' || strlen($nominativo) > 120 || preg_match('/[\r\n]|https?:|www\.|<|>/i', $nominativo)) torna('errore');
	$centro  = isset($_POST['centro'])  ? trim((string)$_POST['centro'])  : '';
	if ($centro === '' || strlen($centro) > 120 || preg_match('/[\r\n]|https?:|www\.|<|>/i', $centro)) torna('errore');
	$email = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
	if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) torna('errore');
	
	// 3) massimo 3 invii all'ora per IP
	$ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
	$dir = is_dir(__DIR__ . '/../tmp') ? __DIR__ . '/../tmp' : sys_get_temp_dir();
	$f = $dir . '/form_coro_' . md5($ip) . '.txt';
	$adesso = time();
	$righe = @file($f);
	$invii = array();
	if ($righe) foreach ($righe as $r) { $t = (int)$r; if ($t > $adesso - 3600) $invii[] = $t; }
	if (count($invii) >= 3) torna('troppi');
	$invii[] = $adesso;
	@file_put_contents($f, implode("\n", $invii), LOCK_EX);
	
	//
	
	// 4) solo notifica interna, nessuna risposta automatica all'indirizzo inserito
	$mitt = 'noreply@caritas.torino.it';
	$messaggio = "Nominativo : $nominativo\r\nCentro : $centro\r\nEMAIL : $email\r\nIP : $ip\r\n";
	$intestazioni = "From: $mitt <$mitt>\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";

	mail('massimo.marighella@gmail.com', 'Richiesta pwd Matriosca', $messaggio, $intestazioni, "-f $mitt"); 
	torna('ok');
   }

   
$output .= '</div>';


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
    <link rel="icon" type="image/png" href="images/favicon.png">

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
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Accesso operatori</h1>
                                    </div>
									<?php echo $output; ?>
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
					    <?php INCLUDE("include/footer.inc.php"); ?>                    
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