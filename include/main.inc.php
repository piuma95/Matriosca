<?php 
$host = "localhost";

$user = "caritasto25" ;
$pwd = "hjxw9UezSiOtoGDY";

$db_main = "caritasto25_main";
$db_asc = "caritasto25_ascolti";
$db_emp = "caritasto25_emporio";
 
$conn = mysqli_connect($host,$user,$pwd,$db_asc) or die("Errore durante la connessione a MySql");
mysqli_set_charset ( $conn , 'utf8' )

?>