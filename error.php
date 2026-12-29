<?php 
INCLUDE("include/main.inc.php"); 
INCLUDE("include/functions.inc.php"); 

$iderr = intval(filter_input(INPUT_GET, 'iderr', FILTER_SANITIZE_NUMBER_INT));

$output = '<div style="border: solid; padding: 20px 10px;">';
if ($iderr === 99)
   {
	$output .= '<b style="color: #c82333;">Utenza bloccata per inattivit&agrave; superiore a 6 mesi.</b><br><br>';
	$output .= 'Per ragioni di sicurezza e tutela dei dati, le utenze non utilizzate per oltre 6 mesi vengono sospese automaticamente.<br>';
	$output .= 'Lo sblocco pu&ograve; essere effettuato <b>esclusivamente dall&rsquo;Amministratore di sistema</b>.';
	$output .= '<ul style="margin: 15px 0 0 -10px;">';
	$output .= '<li><a href="pwd_missing.php" style="text-decoration: underline;">Richiedi lo sblocco all&rsquo;Amministratore</a></li>';
	$output .= '<li><a href="index.php" style="text-decoration: underline;">Torna alla pagina di accesso</a></li>';
	$output .= '</ul>';
   }
elseif ($iderr === 98)
   {
	$output .= '<b style="color: #c82333;">Utenza non attiva o bloccata.</b><br><br>';
	$output .= 'Il tuo account non risulta attualmente abilitato all&rsquo;accesso. Contatta il Referente del tuo Centro oppure l&rsquo;Amministratore di sistema.';
	$output .= '<ul style="margin: 15px 0 0 -10px;">';
	$output .= '<li><a href="pwd_missing.php" style="text-decoration: underline;">Contatta l&rsquo;Amministratore</a></li>';
	$output .= '<li><a href="index.php" style="text-decoration: underline;">Torna alla pagina di accesso</a></li>';
	$output .= '</ul>';
   }
else
   {
	$sql = 'SELECT * FROM '.$db_main.'.ca3_errori WHERE IDERR = '.$iderr;
	$dati = mysqli_query($conn, $sql);
	$row = $dati ? mysqli_fetch_assoc($dati) : null;
	$msg = ($row && !empty($row['MSG'])) ? $row['MSG'] : 'Si &egrave; verificato un errore durante l&rsquo;accesso.';
	$dest = ($row && !empty($row['DEST'])) ? $row['DEST'] : 'index.php';
	$output .= $msg;
	$output .= '<ul style="margin: 10px 0 0 -10px;">';
	if ($iderr == 1) { $output .= '<li><a href="'.$dest.'" style="text-decoration: underline;">Riprova ad accedere</a></li>'; }
	$output .= '<li><a href="pwd_missing.php" style="text-decoration: underline;">Recupera password / Contatta l&rsquo;Amministratore</a></li>';
	$output .= '</ul>';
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
						Responsabile : Antonella Di Fabio <a href="mailto:a.difabio@diocesi.to.it">a.difabio@diocesi.to.it</a> - <a href="mailto:osservatorio@diocesi.to.it">osservatorio@diocesi.to.it</a>
						<br>Assistenza tecnica : <a href="mailto:<?php echo MATRIOSCA_ADMIN_EMAIL; ?>"><?php echo MATRIOSCA_ADMIN_EMAIL; ?></a>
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