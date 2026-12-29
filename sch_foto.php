<?php 
INCLUDE("include/ctr.inc.php"); 

$idanag = filter_input (INPUT_GET, 'idanag', FILTER_SANITIZE_NUMBER_INT);

echo '<img src="nstft/ft_'.strzero($idanag,6).'.jpg">';

function strzero($num,$zeri)
{
 $ris = '';
 $lungh = strlen($num);
 for ($i=1;$i<=$zeri-$lungh;$i++) { $ris = $ris."0"; }
 $ris = $ris.$num;
 return $ris;
}

?>