<?php

//require_once("../includes/session.php");
//require_once("../includes/config.php");
if(file_exists("../idiomas/es.php")){
	include("../idiomas/es.php");
}else if(file_exists("../idiomas/en.php")){
	include("../idiomas/en.php");
}
include("../componentes/fileup.php");

$id_ficha = (isset($_GET['id_ficha'])) ? (int) $_GET['id_ficha'] : 0;
$id_campo = (isset($_GET['id_campo'])) ? (int) $_GET['id_campo'] : 0;
$Upload_dir = (isset($_GET['dir'])) ? $_GET['dir'] : "../contenido/categorias";
	
if(isset($_FILES["SWFU_campo_" . $id_ficha . "_" . $id_campo])){
	
	
	$up_archivo = new fileupload;
	
	$Arr_ext_accept = array(".gif", ".mov", ".jpg", ".jpeg",".png", ".swf", ".flv", ".asf", ".asx", ".avi", ".mpeg", ".mpa", ".mpe", ".mpg", ".wav", ".wmv", ".mov", ".mp3", ".mp4", ".qt", ".ra", ".ram", ".rm");
	if($up_archivo->upload($_FILES["SWFU_campo_" . $id_ficha . "_" . $id_campo], $Upload_dir, $Arr_ext_accept)){
		echo $up_archivo->uploaded_file_name;
	}else{
		echo ' ';
	}
		

}else{
	echo ' ';
}

?>