<?php
/*
$fp=fopen("test.txt",'w');
$cadena="";
$cadena.="GET\r\n";
foreach($_GET as $var => $item){
	
	$cadena.="$var:$item\r\n";
}
$cadena.="POST\r\n";
foreach($_POST as $var => $item){
	
	$cadena.="$var:$item\r\n";
}
$cadena.="FILES\r\n";
foreach($_FILES as $var => $item){
	$cadena.="$var:\r\n";
	foreach($item as $var2=> $item2){
		$cadena.="$var2:$item2\r\n";
	}
}
fwrite($fp,$cadena);
fclose($fp);
*/
require_once('classSwfUploadManager.php');
swfUploadManager::uploadFiles(); 
?>