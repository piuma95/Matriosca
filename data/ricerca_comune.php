<?php
include("../include/main.inc.php");
$setchr = 'set names "utf8"';
mysqli_query($conn,$setchr);

$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = 'SELECT UPPER(COMUNE), PROV FROM caritasto25_main.geo_istat_2025 WHERE TPGEO like "C" ORDER BY COMUNE';
$dati = mysqli_query($conn,$sql);
while ($row = mysqli_fetch_row($dati))
 { $items[] = $row[0]; }

foreach ($items as $value) {
	if (strpos(strtolower($value), $q) !== false) {
		echo "$value\n";
	}
}

?>