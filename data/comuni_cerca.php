<?php
INCLUDE("../include/main.inc.php"); 

$acomuni = array();
$cerca=trim($_GET['term']); 
$return_array=array();
$sql='SELECT IDCOMUNE, COMUNE FROM caritasto25_main.geo_istat_2025 WHERE TPGEO like "C" AND COMUNE like "'.$cerca.'%"';
$result=mysqli_query($conn,$sql);
while($row=mysqli_fetch_row($result))
 { 
  $acomuni[$row[0]] = $row[1]; 
 }

asort($acomuni);

foreach ($acomuni as $key => $val)
 {
  $row_array['id'] = $key;
  $row_array['value'] = $val;
  array_push($return_array,$row_array);
 }
 
echo json_encode($return_array);
?>