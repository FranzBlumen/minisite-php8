<?php

// +--------------------------------------------------------------------------------+
// |	VERSADO Content Management System											|
// +--------------------------------------------------------------------------------+
// |	AUTOR: Miguel Braidot														|
// |	http://www.miguelbraidot.com.ar - info@miguelbraidot.com.ar					|
// +--------------------------------------------------------------------------------+
// |	Codigo bajo licencia Atribucion-CompartirDerivadasIgual 2.5 Argentina		|
// |	CREATIVE COMMONS: http://creativecommons.org/licenses/by-sa/2.5/ar/			|
// +--------------------------------------------------------------------------------+


if (eregi("config.php",$_SERVER['PHP_SELF'])) {
    header("location:../control/logout.php");
    die();
}
if(empty($id_traduccion)){
	$id_traduccion = 1;
}

// incluye el archivo diccionario segun el idioma del usuario
$diccionario = (!empty($_SESSION['sess_idioma_diccionario']) && file_exists("../idiomas/" . $_SESSION['sess_idioma_diccionario'])) ? $_SESSION['sess_idioma_diccionario'] : "es.php";
include("../idiomas/$diccionario");

include("../componentes/funciones.php");




////////  DEFINICION DE PERMISOS PARA EL USUARIO ///////////////////////////
////////////////////////////////////////////////////////////////////////////
//////////////// Manejo de PERMISOS //////////////////////
define("NIVEL_PERMISOS", "avanzado"); // simple / avanzado
///////////////////////////////////////////////////////////



if (eregi("ajax_listado",$_SERVER['PHP_SELF']) || eregi("control/",$_SERVER['PHP_SELF']) || eregi("control_tools/",$_SERVER['PHP_SELF'])) {

$nombre_pagina = basename($_SERVER['PHP_SELF']); // script actual sin el path

$permisos['level'] = (!empty($_SESSION['sess_nivel'])) ? $_SESSION['sess_nivel'] : "";

if(($permisos['level'] != "root" || $permisos['level'] != "admin") && ($nombre_pagina != "index.php" && $nombre_pagina != "login.php") && !empty($_SESSION['sess_id_usuario'])){

if(NIVEL_PERMISOS == "simple"){
	$QUERYPERMISOS = "SELECT * FROM " . preDB . "usuarios_permisos WHERE id_usuario = " . $_SESSION['sess_id_usuario'];
}else{
	$QUERYPERMISOS = "SELECT * FROM " . preDB . "usuarios_perfiles_asignacion, " . preDB . "usuarios_perfiles, " . preDB . "usuarios_permisos WHERE " . preDB . "usuarios_perfiles_asignacion.usuarios_perfiles_asignacion_id_perfil =  " . preDB . "usuarios_perfiles.usuarios_perfiles_id AND " . preDB . "usuarios_perfiles.usuarios_perfiles_id = " . preDB . "usuarios_permisos.id_perfil AND " . preDB . "usuarios_perfiles_asignacion.usuarios_perfiles_asignacion_id_usuario = " . $_SESSION['sess_id_usuario'];
}

	$rs = $conn->Execute($QUERYPERMISOS);
	if($rs->RecordCount() > 0){
		while(!$rs->EOF){
		
			/*if(NIVEL_PERMISOS == "simple"){
				$permisos[$rs->fields['modulo']] = 1;
			}else{*/
				$permisos[$rs->fields['modulo']][$rs->fields['tipo']][$rs->fields['ID']] = $rs->fields['permiso'];
			//}
		
		$rs->MoveNext();
		}
	}
$rs->Close();
}

function tienePermisos($modulo, $tipo = NULL, $id = NULL, $permiso = NULL){
	global $permisos;

	if(!isset($tipo) &&  !isset($id) &&  !isset($permiso)){
		if(!empty($permisos[$modulo]) || $permisos['level'] == "root" || $permisos['level'] == "admin"){
			return true;
		}
	//}else if((NIVEL_PERMISOS == "simple" && !empty($permisos[$modulo])) || (isset($permisos[$modulo][$tipo][$id]) && eregi("$permiso",$permisos[$modulo][$tipo][$id])) || $permisos['level'] == "root" || $permisos['level'] == "admin"){
	}else if((isset($permisos[$modulo][$tipo][$id]) && eregi("$permiso",$permisos[$modulo][$tipo][$id])) || $permisos['level'] == "root" || $permisos['level'] == "admin"){
		return true;
	}else{
		return false;
	}
}

}
///////////////////////// MENU ////////////////////////////
///////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////
$menu = array();
$menu[1]['indice'] = 0;
$menu[1]['nombre'] = menuInicio; // Inicio
$menu[1]['url'] = "inicio.php";
$menu[1]['icono'] = "../control_images/menu_inicio.gif";

function insertarItemMenu($param){
	
	global $menu;
	$m = count($menu) + 1;
	
	$menu[$m]['indice'] = isset($param['indice']) ? $param['indice'] : 0;
	$menu[$m]['nombre'] = !empty($param['nombre']) ? $param['nombre'] : "MENU";
	if(isset($param['url']) && !empty($param['url'])){
		$menu[$m]['url'] = $param['url'];
	}else{
		$menu[$m]['url'] = "";
	}
	if(!empty($param['icono'])){
		$menu[$m]['icono'] = $param['icono'];
	}
	return $m;
	
}
///////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////




//////////////////////// MODULOS //////////////////////////
///////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////
if(is_file("../control/configuracion/config.php")){
	require_once("../control/configuracion/config.php");
}
if(is_file("../control/clientes/config.php")){
	require_once("../control/clientes/config.php");
}

if(is_file("../control/contenido/config.php")){
	require_once("../control/contenido/config.php");
}
if(is_file("../control/registracion/config.php")){
	require_once("../control/registracion/config.php");
}
if(is_file("../control/ecommerce/config.php")){
	require_once("../control/ecommerce/config.php");
}
if(is_file("../control/newsletter/config.php")){
	require_once("../control/newsletter/config.php");
}
/*if(is_file("../control/mod_usuario/config.php")){
	require_once("../control/mod_usuario/config.php");
}*/

///////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////













define("login_titLogin", "Login");
define("login_user", "Usuario");
define("login_pass", "Contraseña");
define("login_enter", "Entrar");
define("login_bienvenido", "Bienvenido, ya puede comenzar a usar el administrador.  <br><br>  Welcome, you can start using this Administration tool.");
define("login_errorLog", "Los datos ingresados no corresponden a un usuario habilitado, intentelo de nuevo.<br><br>Data placed are wrong, please try again.");
define("login_error", "Ocurrió un error interno, contáctese con el Administrador.<br><br>Internal Error, please contact to Administrator.");





////////////// Controlar que exista usuario root y un idioma ////////////////
if (eregi("control/index.php",$_SERVER['PHP_SELF'])) {

$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE level = 'root'");
if($rs->RecordCount() < 1){
	$conn->Execute("INSERT INTO " . preDB . "usuarios (nombre,apellido,user,pass,email,idioma,activa,level) values ('Miguel','Braidot','root','d4e013883966ceb543f9fa1378d12b10','info@miguelbraidot.com.ar',1,1,'root')");
}
$rs->Close();

$rs = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE 1");
if($rs->RecordCount() < 1){
	$rsu = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE id_idioma = -1");
    $array_add = array();
		$array_add["nombre"] = "Español";
		$array_add["diccionario"] = "es.php";
		$array_add["activa"] = 1;
    $insertSQL = $conn->GetInsertSQL($rsu, $array_add,get_magic_quotes_gpc());
    $conn->Execute($insertSQL);
    $rsu->Close();
}
$rs->Close();
}

/////////////////////////////////////////////////////////////////////////////






////////// Sistema ///////////////////
$rs = $conn->Execute("SELECT * FROM " . preDB . "system WHERE 1");
if($rs->RecordCount() > 0){
	
	
	define("tit_pagina", $rs->fields['page_title']);
	define("description", $rs->fields['description']);
	define("keywords", $rs->fields['keywords']);

	define("sys_url", $rs->fields['url']);
	define("sys_calle", $rs->fields['calle']);
	define("sys_nro", $rs->fields['nro']);
	define("sys_piso", $rs->fields['piso']);
	define("sys_depto", $rs->fields['depto']);
	define("sys_ciudad", $rs->fields['ciudad']);
	define("sys_codpostal", $rs->fields['codpostal']);
	define("sys_provincia", $rs->fields['provincia']);
	define("sys_pais", $rs->fields['pais']);
	define("sys_telefono", $rs->fields['telefono']);
	define("sys_telefono2", $rs->fields['telefono2']);
	
	define("sys_power", $rs->fields['power']);
	define("sys_power_web", $rs->fields['power_web']);
	define("sys_power_mail", $rs->fields['power_mail']);
	
	define("emailSistema", $rs->fields['email']);
	define("userEmailSistema", $rs->fields['email_user']);
	define("passEmailSistema", $rs->fields['email_pass']);
	
}else{
	define("tit_pagina", "VERSADO");
}
$rs->Close();
///////////////////////////////////////





//// Configuracion de titulo e id de menu segun pagina actual ////////

$tit_modulo = (!empty($_SESSION['sess_tit_modulo'])) ? $_SESSION['sess_tit_modulo'] : $menu[1]["nombre"];
//$subtit_modulo = (!empty($_SESSION['sess_subtit_modulo'])) ? $_SESSION['sess_subtit_modulo'] : "";
if(!empty($_SESSION['sess_id_menu'])){
	$id_menu = (!empty($_SESSION['sess_id_menu'])) ? $_SESSION['sess_id_menu'] : 1;
	$id_smenu = (!empty($_SESSION['sess_id_smenu'])) ? $_SESSION['sess_id_smenu'] : 0;
	$id_ssmenu = (!empty($_SESSION['sess_id_ssmenu'])) ? $_SESSION['sess_id_ssmenu'] : 0;
}else if (eregi("/control",$_SERVER['PHP_SELF']) && !eregi("/control/index.php",$_SERVER['PHP_SELF']) && !eregi("/control/login.php",$_SERVER['PHP_SELF']) && !eregi("/control/inicio.php",$_SERVER['PHP_SELF'])) {
	header("location:inicio.php?idm=1");
}


if(isset($_GET['idm'])){
	if(isset($menu[$_GET['idm']]) && is_array($menu[$_GET['idm']])){
		
		if($menu[$_GET['idm']]['indice'] == 0){ // si es elemento de nivel principal
			$id_menu = $_SESSION['sess_id_menu'] = $_GET['idm'];
			//setcookie( "versado[sess_id_menu]", $id_menu, time()+2592000 );
			$id_smenu = $id_ssmenu = 0;
			$tit_modulo = $_SESSION['sess_tit_modulo'] = (!empty($menu[$id_menu]["nombre"])) ? $menu[$id_menu]["nombre"] : "";
			//setcookie( "versado[sess_tit_modulo]", $tit_modulo, time()+2592000 );
		}else if($menu[$menu[$_GET['idm']]['indice']]['indice'] == 0){
			$id_menu = $_SESSION['sess_id_menu'] = $menu[$_GET['idm']]['indice'];
			//setcookie( "versado[sess_id_menu]", $id_menu, time()+2592000 );
			$id_smenu = $_SESSION['sess_id_smenu'] = $_GET['idm'];
			//setcookie( "versado[sess_id_smenu]", $id_smenu, time()+2592000 );
			$id_ssmenu = 0;
			$tit_modulo = $_SESSION['sess_tit_modulo'] = (!empty($menu[$id_menu]["nombre"])) ? $menu[$id_menu]["nombre"] : "";
			//setcookie( "versado[sess_tit_modulo]", $tit_modulo, time()+2592000 );
		}else if($menu[$menu[$menu[$_GET['idm']]['indice']]['indice']]['indice'] == 0){
			$id_menu = $_SESSION['sess_id_menu'] = $menu[$menu[$_GET['idm']]['indice']]['indice'];
			//setcookie( "versado[sess_id_menu]", $id_menu, time()+2592000 );
			$id_smenu = $_SESSION['sess_id_smenu'] = $menu[$_GET['idm']]['indice'];
			//setcookie( "versado[sess_id_smenu]", $id_smenu, time()+2592000 );
			$id_ssmenu = $_SESSION['sess_id_ssmenu'] = $_GET['idm'];
			//setcookie( "versado[sess_id_ssmenu]", $id_ssmenu, time()+2592000 );
			$tit_modulo = $_SESSION['sess_tit_modulo'] = (!empty($menu[$id_menu]["nombre"])) ? $menu[$id_menu]["nombre"] : "";
			//setcookie( "versado[sess_tit_modulo]", $tit_modulo, time()+2592000 );
		}

	}
}

///////////////////////////////////////////////////////////////

//echo dirname($_SERVER['PHP_SELF']) . " directorio actual<br>";
//echo $nombre_pagina = basename($_SERVER['PHP_SELF']);
?>
