<?php


$len = getIdioma();
if(file_exists("../control/mod_usuario/idiomas/".$len.".php")){
	require_once("../control/mod_usuario/idiomas/".$len.".php");
}else{
	require_once("../control/mod_usuario/idiomas/es.php");
}

$modulos['USUARIO']['nombre'] = modUsuario;
$modulos['USUARIO']['descripcion'] = modUsuarioDesc;





if(tienePermisos("USUARIO", "usuario", 0, "V")){

$paramMenu = array();
$paramMenu['indice'] = 0;
$paramMenu['nombre'] = "Usuarios";
//$paramMenu['url'] = "basedatos.php?modAccion=BD_LISTA";
$indice_subSubMenu = insertarItemMenu($paramMenu);

$paramMenu = array();
$paramMenu['indice'] = $indice_subSubMenu;
$paramMenu['nombre'] = "Usuarios";
$paramMenu['url'] = "mod_usuario.php?accion=verListado";
$indice_subSubMenu = insertarItemMenu($paramMenu);



$paramMenu = array();
$paramMenu['indice'] = $indice_subSubMenu;
$paramMenu['nombre'] = "Crear nuevo Usuario";
$paramMenu['url'] = "mod_usuario.php?accion=nuevoUsuario";
$indice_subSubMenu =insertarItemMenu($paramMenu);


}

?>