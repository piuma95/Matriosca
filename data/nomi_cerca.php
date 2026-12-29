<?php
INCLUDE("../include/main.inc.php"); 
INCLUDE("../include/functions.inc.php"); 

$cerca=trim($_GET['term']); 
$return_array=array();
//$sql='SELECT IDANAG, NOMINATIVO, CODFISC, DTNASC FROM ca3_anagrafe WHERE NOMINATIVO like "'.$cerca.'%"';
$sql='SELECT t1.IDANAG, t1.NOMINATIVO, t1.CODFISC, t1.DTNASC, t2.TIPOFAM, t2.IDNUCLEO FROM ca3_anagrafe as t1 INNER JOIN ca3_nucleo as t2 USING(IDANAG) WHERE t1.NOMINATIVO like "'.$cerca.'%"';
$result=mysqli_query($conn,$sql);
while($row=mysqli_fetch_row($result))
 { 
  $valore = '';
  if ($row[2]) { $valore .= ' *'.$row[2].'* '; } 
  if ($row[3]) { $valore .= ' *'.ctod($row[3]).'*'; } 
  if ($row[4] != "T") { $valore .= ' (familiare)'; } 
  
  $anomi[strzero($row[0],6).'_'.strzero($row[5],6)] = $row[1].$valore; 
 }

asort($anomi);

foreach ($anomi as $key => $val)
 {
  $row_array['id'] = $key;
  $row_array['value'] = $val;
  array_push($return_array,$row_array);
 }
 
echo json_encode($return_array);
?>