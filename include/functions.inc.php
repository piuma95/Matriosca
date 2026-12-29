<?php
function trova_titolare($id)
 {
  global $conn, $db_main, $db_asc;
  $interr2 = 'SELECT t1.NOMINATIVO FROM '.$db_asc.'.ca3_anagrafe as t1 INNER JOIN '.$db_asc.'.ca3_nucleo as t2 USING(IDANAG) WHERE t2.TIPOFAM like "T" AND t2.IDNUCLEO = '.$id;
  $result2 = mysqli_query($conn,$interr2);
  $row2=mysqli_fetch_row($result2);  
  return $row2[0];
 }

function trova_familiare($id)
 {
  global $conn, $db_main, $db_asc;
  $interr2 = 'SELECT NOMINATIVO FROM '.$db_asc.'.ca3_anagrafe WHERE IDANAG = '.$id;
  $result2 = mysqli_query($conn,$interr2);
  $row2=mysqli_fetch_row($result2);  
  return $row2[0];
 }

function trova_ccat($ccat)
 {
  global $conn, $db_main, $db_asc;
  $interr2 = 'SELECT COMUNE FROM '.$db_main.'.geo_istat_2025 WHERE CCAT like "'.$ccat.'"';
  $result2 = mysqli_query($conn,$interr2);
  $row2=mysqli_fetch_row($result2);  
  return $row2[0];
 }

function trova_intervento($id)
 {
  global $conn, $db_main, $db_asc;
  $interr2 = 'SELECT DESCRIZIONE FROM '.$db_asc.'.ca3_elric WHERE IDINTERVENTO like "'.$id.'"';
  $result2 = mysqli_query($conn,$interr2);
  if (mysqli_num_rows($result2) > 0)
     { 
	  $row2=mysqli_fetch_row($result2); 
	  $stringa = $row2[0];
	 }
  else	 
     { 
	  $stringa = 'Intervento non classificato';
	 }
  return $stringa;
 }

function trova_intervento26($id)
 {
  global $conn, $db_main, $db_asc;
  $interr2 = 'SELECT DESCRIZIONE FROM '.$db_asc.'.ca3_elric26 WHERE SIGLA like "'.$id.'"';
  $result2 = mysqli_query($conn,$interr2);
  $row2=mysqli_fetch_row($result2); 
  $stringa = $row2[0];

  return $stringa;
 }

function trova_nickoperatore($id)
 { 
  global $conn, $db_main, $db_asc;
  if ($id)
     {
	  $interr = 'SELECT NOME, NOMINATIVO FROM '.$db_main.'.accessi WHERE IDOP = '.$id; 
	  $result = mysqli_query($conn,$interr);
	  $row=mysqli_fetch_row($result);  
	  if ($row[0]) { return $row[0]; } else { return $row[1]; }
	 } else { return ''; }
 }

function trova_stato($ccat)
 {
  global $conn;
  $interr = 'SELECT NOME FROM ca2_estero WHERE CCAT like "'.$ccat.'"';
  $result = mysqli_query($conn,$interr);
  $row=mysqli_fetch_row($result);  
  return $row[0];
 }

function trova_diocesi_centro($id)
 {
  global $conn, $db_main, $db_asc;
  $interr2 = 'SELECT NOME, IDDIOCESI, CITTA FROM ca2_centri WHERE IDCENTRO = '.$id;
  $result2 = mysqli_query($conn,$interr2);
  $row2=mysqli_fetch_row($result2);  
  return 'DIOCESI DI '.trova_diocesi($row2[1]).' - '.$row2[2].' - '.$row2[0];
 }

function trova_comune($istat, $tipo)
 {
  global $conn, $db_main, $db_asc;
  $interr = 'SELECT * FROM '.$db_main.'.geo_istat_2025 WHERE ISTAT like "'.$istat.'" AND TPGEO like "C"';
  $result = mysqli_query($conn,$interr);
  $row=mysqli_fetch_assoc($result);  
  if ($tipo == 'S') { return strtoupper($row['COMUNE']); }
  if ($tipo == 'E') { return strtoupper($row['CAP'].' '.$row['COMUNE'].' '.$row['PROV']); }
 }

function trova_diocesi($id)
 {
  global $conn, $db_main, $db_asc;
  if ($id == 0)
     { $stringa = 'Regione Ecclesiale'; }
  else
     {	 
      $interr2 = 'SELECT NOME FROM ca2_diocesi WHERE IDDIOCESI = '.$id;
      $result2 = mysqli_query($conn,$interr2);
      $row2=mysqli_fetch_row($result2);  
      $stringa = $row2[0];
	 } 
  return $stringa;
 }

function trova_parrocchia($id)
 {
  global $conn, $db_main, $db_asc;
  $stringa = '';
  
  $interr2 = 'SELECT NOME FROM '.$db_asc.'.ca2_anag_rete WHERE CODICE = '.$id;
  $result2 = mysqli_query($conn,$interr2);
  if (mysqli_num_rows($result2) > 0) {
  $row2=mysqli_fetch_row($result2);  
  $stringa = $row2[0];
  }
  
  return $stringa;
 }
 
/// VECCHI 
function trova_operatore($id)
 {
  global $conn, $db_main, $db_asc;
  $stringa = '';
  $interr = 'SELECT NOMINATIVO, IDDIOCESI FROM '.$db_main.'.accessi WHERE IDOP = '.$id; 
  $result = mysqli_query($conn,$interr);
  $row=mysqli_fetch_row($result);  
  $stringa .= $row[0];
  if ($row[1])
     {
      $interr2 = 'SELECT NOME FROM '.$db_asc.'.ca2_diocesi WHERE IDDIOCESI = '.$row[1];
      $result2 = mysqli_query($conn,$interr2);
      $row2=mysqli_fetch_row($result2);  
      $stringa .= ' ( Diocesi di '.$row2[0].' )';
	 } 
  return $stringa;
 }


function trova_centro($id)
 {
  global $conn, $db_main, $db_asc;
  $interr2 = 'SELECT NOME, CITTA FROM '.$db_asc.'.ca2_centri WHERE IDCENTRO = '.$id;
  $result2 = mysqli_query($conn,$interr2);
  $row2=mysqli_fetch_row($result2);  
  return $row2[1].' '.$row2[0];
 }

 

function trova_richiesta($id)
 {
  global $conn, $db_main, $db_asc;
  $interr2 = 'SELECT DESCRIZIONE FROM '.$db_asc.'.ca2_elric_new WHERE RICHIESTA like "'.$id.'"';
  $result2 = mysqli_query($conn,$interr2);
  if (mysqli_num_rows($result2) > 0)
     { 
	  $row2=mysqli_fetch_row($result2); 
	  $stringa = $row2[0];
	 }
  else	 
     { 
	  $stringa = 'Richiesta non classificata';
	 }
  return $stringa;
 }

 
function trova_nomeoperatore($id)
 { 
  global $conn, $db_main, $db_asc;
  $interr = 'SELECT NOMINATIVO FROM '.$db_main.'.accessi WHERE IDOP = '.$id; 
  $result = mysqli_query($conn,$interr);
  $row=mysqli_fetch_row($result);  
  return $row[0];
 }

 

function trova_conto($id, $idcentro)
 {
  global $conn, $db_main, $db_asc;
  $interr = 'SELECT NOME FROM '.$db_asc.'.ca2_conti WHERE IDCONTO = '.$id.' AND IDCENTRO = '.$idcentro;
  $result = mysqli_query($conn,$interr);
  $row=mysqli_fetch_row($result);  
  return $row[0];
 }
 
 
function trova_catric($id)
 {
  global $conn, $db_main, $db_asc;
  $interr = 'SELECT CATRIC FROM '.$db_asc.'.ca3_elric WHERE IDINTERVENTO like "'.$id.'"';
  $result = mysqli_query($conn,$interr);
  $row=mysqli_fetch_row($result);  
  return $row[0];
 }

function trova_mansione($codice)
 {
  global $conn, $db_main, $db_asc;
  $interr = 'SELECT DESCRIZIONE FROM '.$db_asc.'.ca3_mansioni WHERE CODMANS like "'.$codice.'"';
  $result = mysqli_query($conn,$interr);
  $row=mysqli_fetch_row($result);  
  return $row[0];
 }
 
function ctod($data)
{
 if ($data) { return substr($data,6,2)."/".substr($data,4,2)."/".substr($data,0,4); }
}                                                    

function ctom($data)
{
 if ($data) { return substr($data,2,2)."/".substr($data,0,2); }
}                                                    

function ctoh($ora)
{
 if ($ora) { return substr($ora,0,2).".".substr($ora,2,2); }
}                                                    

function amg($datagma)
{
 return substr($datagma,4,4).substr($datagma,2,2).substr($datagma,0,2);  
} 
/*
function gma($dataamg)
{
 return substr($dataamg,6,2).substr($dataamg,4,2).substr($dataamg,0,4);  
} 
*/

// nuove funzioni di conversione data per input="date"
function amg_new($data)
{ if ($data) { return str_replace("-","",$data); } else { return ''; } }


function gma_new($data)
{
 if ($data) 
    { return substr($data,0,4).'-'.substr($data,4,2).'-'.substr($data,6,2); } else { return ''; }
} 
//

function strzero($num,$zeri)
{
 $ris = '';
 $lungh = strlen($num);
 for ($i=1;$i<=$zeri-$lungh;$i++) { $ris = $ris."0"; }
 $ris = $ris.$num;
 return $ris;
}

function delvirg($str)
{
$strnew=str_replace('"','',$str);
return $strnew;
}

function replicate($str,$num)
{
 $str2='';
 for ($i=1;$i<=$num;$i++)
  { $str2=$str2.$str; }
 return $str2;
}

function count_array_inizio($array,$stringa)
{ 
 $n = 0;
 foreach ($array as $ref)
  { if (substr($ref,0,1)==$stringa) { $n++; } } 
 return $n; 
} 

function okpwd($pwd)
{
 if (strstr($pwd,' ')) { return FALSE; }
 if (strlen($pwd) < 8) { return FALSE; }
 $chrnum = 0;
 for ($k=0;$k<strlen($pwd);$k++)
  {
   if (strstr('0123456789',substr($pwd,$k,1))) { $chrnum++; }
  }
 if ($chrnum < 2) { return FALSE; }
 return TRUE;
}

function somma_data($tipo,$data1,$aggiunta)
{
 $y = substr($data1,0,4); $m = substr($data1,4,2); $d = substr($data1,6,2);
 $ya = 0; $ma = 0; $da = 0;
 if ($tipo == 'A') { $ya = $aggiunta; }
 if ($tipo == 'M') { $ma = $aggiunta; }
 if ($tipo == 'G') { $da = $aggiunta; }
 $data2 = date('Ymd', mktime(0, 0, 0, $m+$ma, $d+$da, $y+$ya)); 
 return $data2;
}

function datediff($tipo, $partenza, $fine)
    {
        switch ($tipo)
        {
            case "A" : $tipo = 365;
            break;
            case "M" : $tipo = (365 / 12);
            break;
            case "S" : $tipo = (365 / 52);
            break;
            case "G" : $tipo = 1;
            break;
        }
        $partenza_gg = intval(substr($partenza,6,2));
        $partenza_mm = intval(substr($partenza,4,2));
        $partenza_aa = intval(substr($partenza,0,4));
        $fine_gg = intval(substr($fine,6,2));
        $fine_mm = intval(substr($fine,4,2));
        $fine_aa = intval(substr($fine,0,4));
        $date_diff = mktime(12, 0, 0, $fine_mm, $fine_gg, $fine_aa) - mktime(12, 0, 0, $partenza_mm, $partenza_gg, $partenza_aa);
        $date_diff  = floor(($date_diff / 60 / 60 / 24) / $tipo);
        return $date_diff;
    }
	
function agglog($azione,$archivio,$oggetto)
{
  global $conn, $db_main, $db_asc;
  
  $isql = 'INSERT INTO '.$db_main.'.ca2_log(IDOP, DATAORA, AZIONE, ARCHIVIO, OGGETTO) VALUES("'.$_SESSION['idop'].'", "'.date('YmdHi').'", "'.$azione.'", "'.$archivio.'", "'.$oggetto.'")';
  mysqli_query($conn,$isql);
}	

function aggult_new($idnucleo,$idcentro,$ambito,$anno)
{
  global $conn, $db_asc;
  
  if ($idnucleo AND $idcentro)
     {
	  $ultagg = date('Ymd');
	  if ($anno < date('Y')) { $ultagg = $anno.'1231'; }
	  $sql = 'SELECT ID FROM '.$db_asc.'.ca3_incontri_new_'.$anno.' WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
	  $dati = mysqli_query($conn, $sql); 
	  if (mysqli_num_rows($dati) == 0)
	     {
		  if ($ambito == 'coll') { $coll = 'S'; } else { $coll = 'N'; }
		  if ($ambito == 'diario') { $diario = 'S'; } else { $diario = 'N'; }
		  if ($ambito == 'interv') { $interv = 'S'; } else { $interv = 'N'; }
		  if ($ambito == 'serv') { $serv = 'S'; } else { $serv = 'N'; }
		  $isql = 'INSERT INTO '.$db_asc.'.ca3_incontri_new_'.$anno.'(IDNUCLEO, IDCENTRO, COLL, DIARIO, INTERV, SERV, ULTAGG) VALUES('.$idnucleo.', '.$idcentro.', "'.$coll.'", "'.$diario.'", "'.$interv.'", "'.$serv.'", "'.$ultagg.'")';
		  mysqli_query($conn,$isql); 
		 }
      else		 
	     {
		  if ($ambito == 'coll') { $uquery = 'COLL = "S"'; } 
		  if ($ambito == 'diario') { $uquery = 'DIARIO = "S"'; } 
		  if ($ambito == 'interv') { $uquery = 'INTERV = "S"'; } 
		  if ($ambito == 'serv') { $uquery = 'SERV = "S"'; } 
		  $isql = 'UPDATE '.$db_asc.'.ca3_incontri_new_'.$anno.' SET '.$uquery.', ULTAGG = "'.$ultagg.'" WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
		  mysqli_query($conn,$isql);
		 }
	  // per la conservazione dello storico	 
	  $isql = 'UPDATE '.$db_asc.'.ca2_anag_dett SET ULTAGG = "'.date('Ymd').'" WHERE IDNUCLEO = '.$idnucleo.' AND IDCENTRO = '.$idcentro;
	  mysqli_query($conn,$isql);

	  // per tracciamento continuo ca3_incontri_xxxx	 
	  $isql = 'INSERT INTO '.$db_asc.'.ca3_incontri_'.$anno.'(IDNUCLEO, IDCENTRO, DATA, AMBITO) VALUES('.$idnucleo.', '.$idcentro.', "'.$ultagg.'", "'.$ambito.'")';
	  mysqli_query($conn,$isql);
	 } 
}	

?>