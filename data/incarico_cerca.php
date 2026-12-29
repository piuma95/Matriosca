<?php
INCLUDE("../include/ctr.inc.php"); 
INCLUDE("../include/main.inc.php"); 

$cerca=trim($_GET['term']);
$return_array=array();
$sql='SELECT a1.IDNUCLEO, a2.NOMINATIVO FROM '.$db_asc.'.ca3_nucleo as a1 INNER JOIN '.$db_asc.'.ca3_anagrafe as a2 USING(IDANAG) INNER JOIN '.$db_asc.'.ca2_anag_dett as a3 USING(IDNUCLEO) WHERE a2.NOMINATIVO like "'.$cerca.'%" AND a1.TIPOFAM like "T" AND a3.IDCENTRO = '.$_SESSION['idcentroop'].' AND (a3.IN_CARICO_FINE IS NULL OR a3.IN_CARICO_FINE like "" OR a3.IN_CARICO_FINE >= "'.date('Ymd').'")';
$result=mysqli_query($conn, $sql);
while($row=mysqli_fetch_row($result))
 { $anomi[$row[0]] = $row[1]; }

asort($anomi);

foreach ($anomi as $key => $val)
 {
  $row_array['id'] = $key;
  $row_array['value'] = $val;
  array_push($return_array,$row_array);
 }
 
echo json_encode($return_array);
?>