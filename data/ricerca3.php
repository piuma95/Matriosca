<?php
include("../include/main.inc.php");
$setchr = 'set names "utf8"';
mysqli_query($conn, $setchr);

$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = 'SELECT DESCRIZIONE FROM ca3_mansioni WHERE LENGTH(CODMANS) = 3';
$dati = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_row($dati))
 { $items[] = $row[0]; }

foreach ($items as $value) {
	if (strpos(strtolower($value), $q) !== false) {
		echo "$value\n";
	}
}

?>