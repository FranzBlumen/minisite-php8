<?php

//////// EDITOR CSS /////////////////////////////////
$estiloClientes = "editor_style.css";



$len = getIdioma();
if(file_exists("../control/configuracion/idiomas/".$len.".php")){
	require_once("../control/configuracion/idiomas/".$len.".php");
}else{
	require_once("../control/configuracion/idiomas/es.php");
}

$modulos['CONFIGURACION']['nombre'] = modConfiguracion;
$modulos['CONFIGURACION']['descripcion'] = modConfiguracionDescripcion;




/////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////
if (eregi("control/",$_SERVER['PHP_SELF'])) {




if(tienePermisos("CONFIGURACION", "perfil", 0, "V")){
	$paramMenu = array();
	$paramMenu['indice'] = 1;
	$paramMenu['nombre'] = menuPerfilEmpresa;
	$paramMenu['url'] = "configuracion.php?modAccion=CFIG_PERFIL";
	insertarItemMenu($paramMenu);
}

if(tienePermisos("CONFIGURACION", "idiomas", 0, "V")){
	$rs = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE 1");
	if($rs->RecordCount() > 1 || $permisos['level'] == "root"){
		$paramMenu = array();
		$paramMenu['indice'] = 1;
		$paramMenu['nombre'] = menuIdiomas;
		$paramMenu['url'] = "configuracion.php?modAccion=CFIG_IDIOMAS";
		insertarItemMenu($paramMenu);
	}
	$rs->Close();
}

if(tienePermisos("CONFIGURACION", "backups", 0, "V")){
	$paramMenu = array();
	$paramMenu['indice'] = 1;
	$paramMenu['nombre'] = menuBackups;
	$paramMenu['url'] = "configuracion.php?modAccion=CFIG_BACKUPS";
	insertarItemMenu($paramMenu);
}

if(tienePermisos("CONFIGURACION", "usuarios", 0, "V")){
	$paramMenu = array();
	$paramMenu['indice'] = 1;
	$paramMenu['nombre'] = menuUsuarios;
	$paramMenu['url'] = "configuracion.php?modAccion=CFIG_USUARIOS";
	insertarItemMenu($paramMenu);
}

if((NIVEL_PERMISOS == "avanzado" || NIVEL_PERMISOS == "simple") && ($permisos['level'] == "root" || $permisos['level'] == "admin")){

	$paramMenu = array();
	$paramMenu['indice'] = 1;
	$paramMenu['nombre'] = menuPermisos;
	$paramMenu['url'] = "configuracion.php?modAccion=CFIG_PERMISOS";
	insertarItemMenu($paramMenu);
	
}

if((NIVEL_PERMISOS == "avanzado" || NIVEL_PERMISOS == "simple") && ($permisos['level'] == "root" || $permisos['level'] == "admin")){

	$paramMenu = array();
	$paramMenu['indice'] = 1;
	$paramMenu['nombre'] = menuLogs;
	$paramMenu['url'] = "configuracion.php?modAccion=CFIG_LOGS";
	insertarItemMenu($paramMenu);
	
}


}
?>