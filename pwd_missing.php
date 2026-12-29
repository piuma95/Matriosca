<?php 
INCLUDE("include/main.inc.php");
INCLUDE("include/functions.inc.php");

$azione = 'richiesta';
if (isset($_GET['azione'])) { $azione = htmlspecialchars((string)$_GET['azione']); }
if (isset($_POST['azione'])) { $azione = htmlspecialchars((string)$_POST['azione']); }

$output = '<div style="border: solid; padding: 20px 10px;">';

if ($azione == 'richiesta')
   {
	$output .= '<form method="post" action="?azione=invio">';
	$output .= '<b>Recupero password / Richiesta credenziali</b><br>';
	$output .= '<div style="font-size: 0.85em; color: #555; margin: 6px 0 12px 0;">Se la tua e-mail &egrave; registrata su Matriosca riceverai subito in automatico una password provvisoria; altrimenti la richiesta verr&agrave; inoltrata all&rsquo;Amministratore.</div>';
	$output .= '<input type="text" name="sito_web" value="" style="display: none;" tabindex="-1" autocomplete="off">';
	$output .= 'Utente (cognome usato per accedere) o Cognome e Nome :<br><input type="text" name="nominativo" style="width: 100%; margin-bottom: 8px;" required>';
	$output .= '<br>';
	$output .= 'E-mail :<br><input type="email" name="email" style="width: 100%; margin-bottom: 8px;" required>';
	$output .= '<br>';
	$output .= 'Centro di appartenenza :<br><input type="text" name="centro" style="width: 100%; margin-bottom: 12px;" required>';
	$output .= '<br>';
	$output .= '<input type="submit" value="Invia richiesta" class="btn btn-primary btn-sm">';
	$output .= '</form>';
   }	

if ($azione == 'msg_rit')
   {
	$invio = isset($_GET['invio']) ? htmlspecialchars((string)$_GET['invio']) : '';
	if ($invio === 'auto')
	   {
		$output .= '<b style="color: #155724;">Password provvisoria inviata!</b><br><br>';
		$output .= 'Controlla la tua casella e-mail (anche la cartella <b>Spam / Posta indesiderata</b>): troverai il tuo nome utente e la nuova password provvisoria.<br>';
		$output .= 'Al primo accesso il sistema ti chieder&agrave; di scegliere la tua password personale.<br><br>';
	   }
	elseif ($invio === 'bloccato')
	   {
		$output .= '<b style="color: #c82333;">Utenza bloccata (inattivit&agrave; superiore a 6 mesi o account sospeso).</b><br><br>';
		$output .= 'Per ragioni di sicurezza lo sblocco pu&ograve; essere effettuato solo dall&rsquo;Amministratore.<br>';
		$output .= 'La tua richiesta &egrave; gi&agrave; stata inoltrata all&rsquo;assistenza tecnica ('.MATRIOSCA_ADMIN_EMAIL.').<br><br>';
	   }
	elseif ($invio === 'troppi')
	   {
		$output .= '<b style="color: #c82333;">Troppi tentativi ravvicinati.</b><br><br>';
		$output .= 'Hai raggiunto il limite di richieste nell&rsquo;ultima ora. Riprova tra poco oppure scrivi a '.MATRIOSCA_ADMIN_EMAIL.'.<br><br>';
	   }
	elseif ($invio === 'errore')
	   {
		$output .= '<b style="color: #c82333;">Dati non validi.</b><br><br>';
		$output .= 'Controlla di aver inserito correttamente nominativo, e-mail valida e Centro di appartenenza, poi riprova.<br><br>';
	   }
	else
	   {
		$output .= '<b>Richiesta inoltrata all&rsquo;Amministratore.</b><br><br>';
		$output .= 'Non &egrave; stato possibile completare il reset automatico (ad esempio se l&rsquo;indirizzo e-mail non era ancora registrato sulla tua scheda operatore).<br>';
		$output .= 'Riceverai riscontro al pi&ugrave; presto; in caso di urgenza puoi scrivere a <a href="mailto:'.MATRIOSCA_ADMIN_EMAIL.'">'.MATRIOSCA_ADMIN_EMAIL.'</a> specificando il Centro di appartenenza.<br><br>';
	   }
	$output .= '<a href="index.php" style="text-decoration: underline;">Torna alla pagina di accesso</a>';
   }
   
if ($azione == 'invio')
   {
	// pwd_missing.php - recupero password self-service con anti-abuso e rispetto blocco inattivita 6 mesi

	function torna($esito = '') {
		header('Location: ?azione=msg_rit' . ($esito ? '&invio=' . $esito : ''));
		exit;
	}

	if ($_SERVER['REQUEST_METHOD'] !== 'POST') torna();

	// 1) campo trappola anti-bot
	if (!empty($_POST['sito_web'])) torna('auto');
	
	// 2) validazione campi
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

	// 4) ricerca operatore in DB tramite email registrata + riscontro cognome/login
	$email_esc = mysqli_real_escape_string($conn, strtolower($email));
	$sql = 'SELECT * FROM '.$db_main.'.accessi WHERE LOWER(TRIM(EMAIL)) = "'.$email_esc.'" AND LIVELLO > 1';
	$res = mysqli_query($conn, $sql);
	$match = null;
	$nom_norm = preg_replace('/[^a-z0-9]/', '', strtolower($nominativo));
	$candidati = array();
	if ($res && mysqli_num_rows($res) > 0)
	   {
		while ($r = mysqli_fetch_assoc($res))
		   {
			$login_norm = preg_replace('/[^a-z0-9]/', '', strtolower((string)$r['LOGIN']));
			$dbnom_norm = preg_replace('/[^a-z0-9]/', '', strtolower((string)$r['NOMINATIVO']));
			$cognome_db = explode(' ', strtolower(trim((string)$r['NOMINATIVO'])));
			$cogn_norm  = preg_replace('/[^a-z0-9]/', '', $cognome_db[0] ?? '');

			if (($login_norm !== '' && ($nom_norm === $login_norm || strpos($nom_norm, $login_norm) !== false))
			    || ($cogn_norm !== '' && strlen($cogn_norm) >= 3 && strpos($nom_norm, $cogn_norm) !== false)
			    || ($dbnom_norm !== '' && $dbnom_norm === $nom_norm))
			   {
				$candidati[] = $r;
			   }
		   }
		if (count($candidati) === 1)
		   {
			$match = $candidati[0];
		   }
	   }

	$mitt = 'noreply@caritas.torino.it';
	$intestazioni = "From: $mitt <$mitt>\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";

	if ($match !== null)
	   {
		$idop_m = intval($match['IDOP']);
		$inattivo = matriosca_utente_inattivo_6m($match);

		// Se bloccato o inattivo > 6 mesi: NON sbloccare automaticamente, inoltra all'Admin
		if ($match['OPERA'] != 'S' || $inattivo)
		   {
			if ($match['OPERA'] == 'S' && $inattivo)
			   {
				mysqli_query($conn, 'UPDATE '.$db_main.'.accessi SET OPERA = "N" WHERE IDOP = '.$idop_m);
			   }
			$msg_adm = "[BLOCCO UTENZA / INATTIVITA > 6 MESI - SBLOCCO ADMIN RICHIESTO]\r\n"
			         . "IDOP : $idop_m\r\nLOGIN : ".$match['LOGIN']."\r\nNominativo DB : ".$match['NOMINATIVO']."\r\n"
			         . "Ultimo accesso : ".$match['DATAULTACC']."\r\nOPERA : ".$match['OPERA']."\r\n"
			         . "--- Dati inseriti nel form ---\r\nNominativo : $nominativo\r\nCentro : $centro\r\nEMAIL : $email\r\nIP : $ip\r\n";
			@mail(MATRIOSCA_ADMIN_EMAIL, '[Matriosca] Richiesta SBLOCCO utenza inattiva/bloccata', $msg_adm, $intestazioni, "-f $mitt");
			torna('bloccato');
		   }

		// Utente attivo: genera password provvisoria, azzera DATAAGG (cambio obbligatorio al 1° accesso) e invia via mail
		$pwd_provv = matriosca_genera_pwd_provvisoria($conn, $db_main);
		$pwd_esc   = mysqli_real_escape_string($conn, $pwd_provv);
		$pwdcr_new = md5($pwd_provv);
		$upd = 'UPDATE '.$db_main.'.accessi SET PWD = "'.$pwd_esc.'", PWDCR = "'.$pwdcr_new.'", DATAAGG = "" WHERE IDOP = '.$idop_m;
		mysqli_query($conn, $upd);

		$log_sql = 'INSERT INTO '.$db_main.'.ca2_log(IDOP, DATAORA, AZIONE, ARCHIVIO, OGGETTO) VALUES('.$idop_m.', "'.date('YmdHi').'", "pwd_selfreset", "accessi", "selfreset_idop='.$idop_m.'")';
		mysqli_query($conn, $log_sql);

		$inviata = matriosca_invia_email_credenziali($match['EMAIL'], $match['NOMINATIVO'], $match['LOGIN'], $pwd_provv, 'reset');
		if ($inviata)
		   {
			torna('auto');
		   }
		// Se mail() fallisce, avvisa comunque l'Admin
		$msg_err = "[AUTO-RESET: invio mail fallito]\r\nIDOP : $idop_m\r\nLOGIN : ".$match['LOGIN']."\r\nNominativo : $nominativo\r\nCentro : $centro\r\nEMAIL : $email\r\nIP : $ip\r\n";
		@mail(MATRIOSCA_ADMIN_EMAIL, '[Matriosca] Richiesta pwd (invio auto fallito)', $msg_err, $intestazioni, "-f $mitt");
		torna('manuale');
	   }

	// Fallback: email non presente in DB o utente non identificabile univocamente -> inoltro all'Admin
	$messaggio = "[RESET MANUALE NECESSARIO: email non registrata o utente non univoco]\r\nNominativo : $nominativo\r\nCentro : $centro\r\nEMAIL : $email\r\nIP : $ip\r\n";
	@mail(MATRIOSCA_ADMIN_EMAIL, '[Matriosca] Richiesta pwd manuale', $messaggio, $intestazioni, "-f $mitt"); 
	torna('manuale');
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