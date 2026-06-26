<?php
require __DIR__ . '/vendor/autoload.php';
//require('phpMQTT.php');
$server = '192.168.1.155'; // MQTT Server
$port = 1883; // Port
$username = 'mqttuser'; // username
$password = 'Veronika99'; // password
$client_id = 'phpMQTT-publisher'; // make sure this is unique for connecting to sever - you could use uniqid()
$mqtt = new Bluerhinos\phpMQTT($server, $port, $client_id);
$url ='http://pvserver:Veronika99@192.168.1.28';
// Verbindung zur Webseite herstellen und Daten auslesen
$ch = curl_init();
$leer = false;
$remove = array('<','/','d','t','>');
$timeout = 10; // 10 Sekunden Timeout für die Webseite
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
if ($response === false) {
    echo "Fehler: Konnte keine Verbindung zur Webseite herstellen. " . curl_error($ch) . "<br />";
} else {
    echo "Erfolg: Verbindung zur Webseite hergestellt.<br />";
}
curl_close($ch);

// Verbindung zum MQTT-Broker herstellen und Daten veröffentlichen
$mqtt_timeout = 10; // 10 Sekunden Timeout für den MQTT-Broker
if ($mqtt->connect(true, NULL, $username, $password, $mqtt_timeout)) {
    echo "Erfolg: Verbindung zum MQTT-Broker hergestellt.<br />";
    // MQTT-Nachrichten veröffentlichen...
    $mqtt->close();
} else {
    echo "Fehler: Konnte keine Verbindung zum MQTT-Broker herstellen.<br />";
}

// Weitere Verarbeitung und Datei schreiben...

$response = str_replace(array("\r\n", "\r", " "), "", $response);
//Aktuell
$start = strpos ( $response, 'aktuell');
$temp = substr ( $response , $start,100);
$start = strpos ( $temp, 'FF">')+4;
$temp = substr($temp,$start,4);
if (str_contains($temp,'x')) {
echo "Es keine Daten da<br/p>";
$leer = true;
$daten = "0";
}
else {
echo "Es ist Leistung da.<br/p>";
$leer = false;
$daten = "1";
}
// Energie
$start = strpos ( $response, "Gesamtenergie");
$stop = strpos ( $response, "Einspeisen");
$stop = $stop - $start;
$temp = substr ( $response , $start,$stop);

//Gesamtenergie
$start = strpos ( $temp, 'FF"')+4;
$totalwatt = intval(substr ( $temp ,$start,8));
$stop = strlen($temp);
$temp = substr ( $temp ,$start+3,$stop);

//Tagesenergie
$start = strpos ( $temp, 'F">')+3;
$tagwatt = str_replace($remove,"",substr ( $temp ,$start,5));
$stop = strlen($temp);
$temp = substr ( $temp ,$start+3,$stop);

//L1
$start = strpos ( $response, "L1");
$stop = strpos ( $response, "L2");
$stop = $stop - $start - 2;
$temp = substr ( $response , $start,$stop);
//Volt String1
$start = strpos ( $temp, 'F">')+3;
$voltstring1 = intval(substr ( $temp ,$start,3));
if ($leer == 1) {
    $voltstring1 = 0;
}
$stop = strlen($temp);
$temp = substr ( $temp ,$start+3,$stop);
//Volt Phase 1
$start = strpos ( $temp, 'F">')+3;
$voltphase1 = intval(substr ( $temp ,$start,3));
if ($leer == 1) {
    $voltphase1 = 0;
}
$stop = strlen($temp);
$temp = substr ( $temp ,$start+3,$stop);
//Stromstring 1
$start = strpos ( $temp, 'F">')+3;
$stromstring1 = str_replace($remove,"",substr ( $temp ,$start,4));
if ($leer == 1) {
    $stromstring1 = 0;
}
$stop = strlen($temp);
$temp = substr ( $temp ,$start+4,$stop);
//Leistung Phase 1
$start = strpos ( $temp, 'F">')+3;
$leistungphase1 = str_replace($remove,"",substr ($temp ,$start,4));
if ($leer == 1) {
    $leistungphase1 = 0;
}
$stop = strlen($temp);
$stop."<br/p>"; $temp = substr ( $temp ,$start+4,$stop);

// L2
$start = strpos ( $response, "L2");
$stop = strpos ( $response, "L3");
$stop = $stop - $start - 2;
$temp = substr ( $response , $start,$stop);
//Volt String 2
$start = strpos ( $temp, 'F">')+3;
$voltstring2 = intval(substr ( $temp ,$start,3));
if ($leer == 1) {
    $voltstring2 = 0;
}
$stop = strlen($temp);
$temp = substr ( $temp ,$start+3,$stop);
//Volt Phase 2
$start = strpos ( $temp, 'F">')+3;
$voltphase2 = intval(substr ( $temp ,$start,3));
if ($leer == 1) {
    $voltsphase2 = 0;
}
$stop = strlen($temp);
$temp = substr ( $temp ,$start+3,$stop);
//Strom String 2
$start = strpos ( $temp, 'F">')+3;
print
$stromstring2 = str_replace($remove,"",substr ( $temp ,$start,4));
if ($leer == 1) {
    $stromstring2 = 0;
}
$stop = strlen($temp);
$temp = substr ( $temp ,$start+4,$stop);
//Leistung Phase 2
$start = strpos ( $temp, 'F">')+3;
$leistungphase2 = str_replace($remove,"",substr ($temp ,$start,4));
if ($leer == 1) {
    $leistungphase2 = 0;
}
$stop = strlen($temp);
$temp = substr ( $temp ,$start+4,$stop);
//L3
$start = strpos ( $response, "L3");
$stop = strlen($response)-$start;
$temp = substr ( $response , $start,$stop);
//Volt Phase 3
$start = strpos ( $temp, 'F">')+3;
$voltphase3 = intval(substr ( $temp ,$start,3));
if ($leer == 1) {
    $voltphase3 = 0;
}
$stop = strlen($temp);
$temp = substr ( $temp ,$start+3,$stop);
//Leistung Phase 3
$start = strpos ( $temp, 'F">')+3;
$leistungphase3 = str_replace($remove,"",substr ($temp ,$start,4));
if ($leer == 1) {
    $leistungphase3 = 0;
}
$stop = strlen($temp);
$temp = substr ( $temp ,$start+4,$stop);
$aktuellwatt = intval($leistungphase1) + intval($leistungphase2) + intval($leistungphase3);

$stromstring1 = str_replace(".","",$stromstring1);
$stromstring2 = str_replace(".","",$stromstring2);

if ($mqtt->connect(true, NULL, $username, $password)) {
    $mqtt->publish('103-Solarview/KostalA/Volt-String-A/set',$voltstring1,0,false);
  echo "Kostal A Volt-String A " . $voltstring1."<br/p>";
  $mqtt->publish('103-Solarview/KostalA/Strom-String-A/set',$stromstring1,0,false);
  echo "Kostal A Strom-String A " . $stromstring1."<br/p>";
  $mqtt->publish('103-Solarview/KostalA/Volt-String-B/set',$voltstring2,0,false);
  echo "Kostal A Volt-String B " . $voltstring2."<br/p>";
  $mqtt->publish('103-Solarview/KostalA/Strom-String-B/set',$stromstring2,0,false);
  echo "Kostal A Strom-String B " . $stromstring2."<br/p>";
 
  $mqtt->publish('103-Solarview/KostalB/Leistung-Phase-A/set',$leistungphase1,0,false);
  echo "Kostal B Leistung-Phase A " .  $leistungphase1."<br/p>";
  $mqtt->publish('103-Solarview/KostalB/Leistung-Phase-B/set',$leistungphase2,0,false);
  echo "Kostal B Leistung-Phase B " .   $leistungphase2."<br/p>";
  $mqtt->publish('103-Solarview/KostalB/Leistung-Phase-C/set',$leistungphase3,0,false);
  echo "Kostal B Leistung-Phase C " .   $leistungphase3."<br/p>";
  $mqtt->publish('103-Solarview/KostalB/Wechselrichter/set',$aktuellwatt,0,false);
  echo "Kostal B Wechselrichter " .   $aktuellwatt."<br/p>";
 
  $mqtt->publish('103-Solarview/Kostal/Summe-erzeugt/set',$totalwatt,0,false);
  echo "Kostal Summe-erzeugt " .   $totalwatt."<br/p>";
  $mqtt->publish('103-Solarview/Kostal/Tag-erzeugt/set',$tagwatt,0,false);
  echo "Kostal Tag-erzeugt " .   $tagwatt."<br/p>";
 
    $mqtt->close();
} else {
    echo "Time out!\n";
}

if ($aktuellwatt > 0) {
    $filename = date("Y-M ")."Kostal.txt";
    $heute = date("d.m-H:i");
    $inhalt = $heute.";".$totalwatt.";".$tagwatt.";".$aktuellwatt."\r\n";
    $filestatus = file_put_contents($filename,$inhalt,FILE_APPEND);
   
}

?>
