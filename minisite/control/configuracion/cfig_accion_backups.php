<?php
if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "itemBackup") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "itemBackup")){


if(!empty($_POST['tipoList'])){
	
	$id_traduccion = $_POST['id_traduccion'];
	
}else{
	
	$id_traduccion = $_GET['id_traduccion'];
	
}
	
	
if(isset($_GET['accion']) && $_GET['accion'] == "borrar_bkup" && tienePermisos("CONFIGURACION", "backups", 0, "B")){

	unlink("../contenido/backups/" . $_GET['id_item']);
	logs("Eliminó backup " . $_GET['id_item']);
	echo "<VSD_MSGOK><".msg_elemento_eliminado."></VSD_MSGOK>";
	
}
if(isset($_POST['accion_itemBackup']) && $_POST['accion_itemBackup'] == "borrar_bkup" && tienePermisos("CONFIGURACION", "backups", 0, "B")){
	$arrItems = isset($_POST['itemBackup']) ? $_POST['itemBackup'] : "";
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
			unlink("../contenido/backups/" . $arrItems[$i]);
		}
		echo "<VSD_MSGOK><".msg_elementos_eliminados."></VSD_MSGOK>";

	}
	logs("Eliminó grupo de backups");
}


	
	
	$camposr[0]["nombre"] = "nombre";
	$camposr[0]["etiqueta"] = tex_nombre;
	$camposr[0]["etiquetaListado"] = 1;
	
	$camposr[1]["nombre"] = "fecha";
	$camposr[1]["etiqueta"] = tex_fecha;
	$camposr[1]["class"] = "parrafo";
	$camposr[1]["etiquetaListado"] = 1;
	
	if(tienePermisos("CONFIGURACION", "backups", 0, "B")){
		$accionesr["borrar"] = "_bkup";
		$acciones_pier["borrar"] = "_bkup";
	}else{
		$accionesr = array();
		$acciones_pier = array();
	}

	$d = @dir("../contenido/backups/");
	$ca = 0;
	$arrayOrigen = array();
	if ($d) /// si existe el directorio
	{
	  while (false !== ($entry = $d->read())) {
		if (is_file("../contenido/backups/".$entry))
		{
		  
		  $arrayOrigen[$ca]["nombre"] = $entry;
		  $fechaTemp = substr ($entry, 0, 10);
		  $arrayOrigen[$ca]["fecha"] = $rs->UserDate($fechaTemp, formatoFechaMostrar);
		  
		$ca++;
		}
	  }
	  $d->close();
	}
	else
	{
	  //// guardar / mostrar un error porque falta el directorio
	}
	
	
	$consultar["arrayOrigen"] = $arrayOrigen;
	$paramr['identificadorListado'] = "itemBackup";
	$paramr['titulo'] = fra_backups_realizados;
	$paramr['orden'] = "nombre";
	$paramr['ordenTipo'] = "DESC";
	
	listado($consultar, $camposr, $accionesr, $acciones_pier, $paramr);
	

}









if(isset($_POST['crearBackup']) && $_POST['crearBackup'] === "true" && tienePermisos("CONFIGURACION", "backups", 0, "C")){
	
	require("../componentes/phpmysqldump.php");
	$host = host;
	$user = srv_user;
	$pw = srv_pass;
	$db1 = db;

	$bkup = new phpmysqldump($host, $user, $pw, $db1);
	if(!empty($_POST['nombreBackup'])){
		 
		 $file_name = trim($_POST['nombreBackup']);
		 $file_name = ereg_replace(" ", "_", $file_name);
         $file_name = ereg_replace("-", ".", $file_name);
         $file_name = ereg_replace("#", "_", $file_name);
         $file_name = ereg_replace("&", "_", $file_name);
         $file_name = ereg_replace("%20", "_", $file_name);
          
		$file_bkp = date("Y-m-d") . "_" . $file_name . ".sql";
	}else{
		$file_bkp = date("Y-m-d")."_" . $db1 . ".sql";
	}

	///////////////////////////////////////////
	if(isset($_POST['copiaBackup']) && $_POST['copiaBackup'] == 1){ // bajar archivo
		$bkup->fly = 1;
		logs("Generó y descargó el backup " . $file_bkp);
	}
	
	$bkup->backup($file_bkp);
	///////////////////////////////////////////
	
	if(!isset($_POST['copiaBackup']) || $_POST['copiaBackup'] != 1){ // si no bajar archivo
		logs("Generó el backup " . $file_bkp);
		$msg = urlencode (msg_datos_guardados);
		header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg");
		
	}
	exit;
	
	
}
?>