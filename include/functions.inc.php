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
 $y = intval(substr((string)$data1,0,4));
 $m = intval(substr((string)$data1,4,2));
 $d = intval(substr((string)$data1,6,2));
 $ya = 0; $ma = 0; $da = 0;
 if ($tipo == 'A') { $ya = intval($aggiunta); }
 if ($tipo == 'M') { $ma = intval($aggiunta); }
 if ($tipo == 'G') { $da = intval($aggiunta); }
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

// ============================================================================
// PATCH 2026-12: Policy sicurezza password, blocco inattivita 6 mesi,
//                auto-reset, delega Referenti e validatore CF live
// ============================================================================
if (!defined('MATRIOSCA_ADMIN_EMAIL')) {
    define('MATRIOSCA_ADMIN_EMAIL', 'matteo.occhetti.caritas@gmail.com');
}
if (!defined('MATRIOSCA_INATTIVITA_MESI')) {
    define('MATRIOSCA_INATTIVITA_MESI', 6);
}

function matriosca_data_valida_8($d)
{
    $d = trim((string)$d);
    if (!preg_match('/^[0-9]{8}$/', $d)) { return false; }
    if ($d === '00000000') { return false; }
    $y = intval(substr($d, 0, 4));
    $m = intval(substr($d, 4, 2));
    $g = intval(substr($d, 6, 2));
    return checkdate($m, $g, $y);
}

function matriosca_data_rif_attivita($row)
{
    if (!empty($row['DATAULTACC']) && matriosca_data_valida_8($row['DATAULTACC'])) {
        return trim((string)$row['DATAULTACC']);
    }
    if (!empty($row['DATAAGG']) && matriosca_data_valida_8($row['DATAAGG'])) {
        return trim((string)$row['DATAAGG']);
    }
    if (!empty($row['DATAINS']) && matriosca_data_valida_8($row['DATAINS'])) {
        return trim((string)$row['DATAINS']);
    }
    return '';
}

function matriosca_utente_inattivo_6m($row)
{
    // Gli Amministratori (LIVELLO 1) non vengono mai bloccati automaticamente
    if (isset($row['LIVELLO']) && intval($row['LIVELLO']) === 1) {
        return false;
    }
    $rif = matriosca_data_rif_attivita($row);
    if ($rif === '') {
        return false;
    }
    $limite = somma_data('M', $rif, MATRIOSCA_INATTIVITA_MESI);
    return ($limite < date('Ymd'));
}

function matriosca_genera_pwd_provvisoria($conn, $db_main)
{
    // Caratteri facilmente leggibili (esclusi 0, 1, o, l, i) - lunghezza 10 con 4 cifre (conforme a okpwd)
    $lettere = 'abcdefghjkmnpqrstuvwxyz';
    $cifre   = '23456789';
    $maxL = strlen($lettere) - 1;
    $maxC = strlen($cifre) - 1;

    for ($tent = 0; $tent < 30; $tent++) {
        $p = '';
        $p .= $lettere[random_int(0, $maxL)];
        $p .= $lettere[random_int(0, $maxL)];
        $p .= $cifre[random_int(0, $maxC)];
        $p .= $cifre[random_int(0, $maxC)];
        $p .= $lettere[random_int(0, $maxL)];
        $p .= $lettere[random_int(0, $maxL)];
        $p .= $cifre[random_int(0, $maxC)];
        $p .= $cifre[random_int(0, $maxC)];
        $p .= $lettere[random_int(0, $maxL)];
        $p .= $lettere[random_int(0, $maxL)];

        $p_esc = mysqli_real_escape_string($conn, $p);
        $chk = mysqli_query($conn, 'SELECT IDOP FROM '.$db_main.'.accessi WHERE PWD = "'.$p_esc.'"');
        if ($chk && mysqli_num_rows($chk) === 0) {
            return $p;
        }
    }
    return 'matr'.random_int(1000, 9999).'ca';
}

function matriosca_genera_login_univoco($conn, $db_main, $nominativo, $exclude_idop = 0)
{
    $base = strtolower(trim((string)$nominativo));
    $sost = array(
        "'" => '', '’' => '',
        'à' => 'a', 'á' => 'a', 'è' => 'e', 'é' => 'e',
        'ì' => 'i', 'í' => 'i', 'ò' => 'o', 'ó' => 'o',
        'ù' => 'u', 'ú' => 'u'
    );
    $base = strtr($base, $sost);
    $spazio = strpos($base, ' ', 4);
    if ($spazio !== false) {
        $base = substr($base, 0, $spazio);
    }
    $base = preg_replace('/[^a-z0-9]/', '', $base);
    if ($base === '') {
        $base = 'operatore';
    }
    $base = substr($base, 0, 14);

    $candidato = $base;
    $suffix = 2;
    while ($suffix < 100) {
        $c_esc = mysqli_real_escape_string($conn, $candidato);
        $sql = 'SELECT IDOP FROM '.$db_main.'.accessi WHERE LOGIN = "'.$c_esc.'"';
        if (intval($exclude_idop) > 0) {
            $sql .= ' AND IDOP != '.intval($exclude_idop);
        }
        $res = mysqli_query($conn, $sql);
        if (!$res || mysqli_num_rows($res) === 0) {
            return $candidato;
        }
        $candidato = substr($base, 0, 16 - strlen((string)$suffix)).$suffix;
        $suffix++;
    }
    return substr($base, 0, 12).random_int(100, 999);
}

function matriosca_invia_email_credenziali($dest_email, $nominativo, $login, $pwd_provv, $motivo = 'reset')
{
    $dest_email = trim((string)$dest_email);
    if (!filter_var($dest_email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $mitt = 'noreply@caritas.torino.it';
    if ($motivo === 'nuovo') {
        $oggetto = 'Matriosca - Nuove credenziali di accesso';
        $intro   = "Gentile $nominativo,\r\nsono state attivate le tue credenziali di accesso al sistema M.A.T.R.i.OS.CA.";
    } else {
        $oggetto = 'Matriosca - Password provvisoria di accesso';
        $intro   = "Gentile $nominativo,\r\ncome richiesto, e' stata generata una nuova password provvisoria per accedere a M.A.T.R.i.OS.CA.";
    }
    $messaggio = $intro."\r\n\r\n"
        ."Indirizzo: https://www.caritas.torino.it/matriosca26\r\n"
        ."Utente (Login): $login\r\n"
        ."Password provvisoria: $pwd_provv\r\n\r\n"
        ."ISTRUZIONI PER IL PRIMO ACCESSO:\r\n"
        ."1. Apri il link sopra e inserisci Utente e Password provvisoria.\r\n"
        ."2. Il sistema ti chiedera' subito di scegliere una tua password personale (da 8 a 15 caratteri, senza spazi, con almeno 2 cifre numeriche).\r\n"
        ."3. Una volta personalizzata, la password non scadra' piu' ogni 90 giorni. Ricorda pero' che per sicurezza l'utenza viene bloccata automaticamente dopo 6 mesi di mancato utilizzo (sbloccabile solo dall'Amministratore).\r\n\r\n"
        ."Se non hai richiesto questa operazione o hai difficolta', scrivi a ".MATRIOSCA_ADMIN_EMAIL.".\r\n";
    $intestazioni = "From: Matriosca Caritas <$mitt>\r\nReply-To: ".MATRIOSCA_ADMIN_EMAIL."\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    return @mail($dest_email, $oggetto, $messaggio, $intestazioni, "-f $mitt");
}

function matriosca_js_validatore_cf()
{
    return <<<'HTML'
<script type="text/javascript">
(function() {
    var oddMap = {
        '0':1,'1':0,'2':5,'3':7,'4':9,'5':13,'6':15,'7':17,'8':19,'9':21,
        'A':1,'B':0,'C':5,'D':7,'E':9,'F':13,'G':15,'H':17,'I':19,'J':21,
        'K':2,'L':4,'M':18,'N':20,'O':11,'P':3,'Q':6,'R':8,'S':12,'T':14,
        'U':16,'V':10,'W':22,'X':25,'Y':24,'Z':23
    };
    var evenMap = {
        '0':0,'1':1,'2':2,'3':3,'4':4,'5':5,'6':6,'7':7,'8':8,'9':9,
        'A':0,'B':1,'C':2,'D':3,'E':4,'F':5,'G':6,'H':7,'I':8,'J':9,
        'K':10,'L':11,'M':12,'N':13,'O':14,'P':15,'Q':16,'R':17,'S':18,'T':19,
        'U':20,'V':21,'W':22,'X':23,'Y':24,'Z':25
    };
    var omoMap = {'L':'0','M':'1','N':'2','P':'3','Q':'4','R':'5','S':'6','T':'7','U':'8','V':'9'};
    var omoPos = [6,7,9,10,12,13,14];

    function verificaCF(raw) {
        var cf = (raw || '').trim().toUpperCase();
        if (cf === '') return { stato: 'vuoto', msg: '' };
        if (cf.length !== 16) return { stato: 'err', msg: 'Lunghezza errata (' + cf.length + '/16 caratteri)' };
        if (!/^[A-Z0-9]{16}$/.test(cf)) return { stato: 'err', msg: 'Contiene caratteri non validi' };
        var chars = cf.split('');
        for (var k = 0; k < omoPos.length; k++) {
            var c = chars[omoPos[k]];
            if (!/[0-9]/.test(c) && !omoMap[c]) {
                return { stato: 'err', msg: 'Carattere non valido in posizione ' + (omoPos[k] + 1) };
            }
        }
        var sum = 0;
        for (var i = 0; i < 15; i++) {
            sum += (i % 2 === 0) ? oddMap[chars[i]] : evenMap[chars[i]];
        }
        var atteso = String.fromCharCode(65 + (sum % 26));
        if (chars[15] !== atteso) {
            return { stato: 'err', msg: 'Codice Fiscale errato: controlla cifre/comune o ultima lettera (carattere controllo non valido)' };
        }
        return { stato: 'ok', msg: 'Codice Fiscale formalmente valido' };
    }

    function aggiornaCampo(inp) {
        var val = (inp.value || '').trim().toUpperCase();
        if (inp.value !== val && document.activeElement !== inp) {
            inp.value = val;
        }
        var res = verificaCF(val);
        var box = inp.parentNode ? inp.parentNode.querySelector('.js-cf-msg') : null;
        if (!box && inp.parentNode) {
            box = document.createElement('div');
            box.className = 'js-cf-msg';
            box.style.fontSize = '0.8em';
            box.style.marginTop = '3px';
            box.style.fontWeight = 'bold';
            inp.parentNode.appendChild(box);
        }
        if (res.stato === 'vuoto') {
            inp.style.backgroundColor = '';
            inp.style.color = '';
            if (box) box.textContent = '';
        } else if (res.stato === 'ok') {
            inp.style.backgroundColor = '#e6f7ea';
            inp.style.color = '#155724';
            if (box) { box.style.color = '#155724'; box.textContent = res.msg; }
        } else {
            inp.style.backgroundColor = '#f8d7da';
            inp.style.color = '#721c24';
            if (box) { box.style.color = '#c82333'; box.textContent = res.msg; }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var inputs = document.querySelectorAll('.js-cf-check');
        for (var i = 0; i < inputs.length; i++) {
            (function(el) {
                el.addEventListener('input', function() { aggiornaCampo(el); });
                el.addEventListener('blur', function() { aggiornaCampo(el); });
                if (el.value && el.value.trim() !== '') { aggiornaCampo(el); }
            })(inputs[i]);
        }
    });
})();
</script>
HTML;
}

?>