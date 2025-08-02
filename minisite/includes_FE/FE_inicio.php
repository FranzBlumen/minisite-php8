<?php
include('../includes/config_conexion.php');
	
	include_once("../connections/session/adodb-session2.php");
	$options['table'] = preDB.'sessions2';
	ADOdb_Session::config(DATABASE_DRIVER, host, srv_user, srv_pass, db, $options);
	//ADOdb_Session::lifetime(14400); // 4 horas
	
	@session_start();
	$oIdioma=new Idioma();

//// CONFIGURACION DE CONEXION A BASE DE DATOS //////////
/////////////////////////////////////////////////////////
//include('../includes/config_conexion.php');
/////////////////////////////////////////////////////////
include("../componentes/funciones.php");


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



//// definir id_cat /////////////////////////////////////
if(isset($_GET['id_cat'])){
	$id_cat = $_SESSION['sess_id_cat'] = $_GET['id_cat'];
}else{
	$id_cat = $_SESSION['sess_id_cat'] = 0;
}

/// definir idioma //////////////////////////////////////
if(isset($_GET['id_traduccion'])){
	$id_traduccion = $_SESSION['sess_id_traduccion'] = $_GET['id_traduccion'];
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE id_idioma = " . $id_traduccion . " AND activa = 1");
	if($rs->RecordCount() > 0){
		$_SESSION['sess_idioma_diccionario'] = $rs->fields["diccionario"];
	}
	$rs->Close();
	
	$usrIdioma = stripURL("id_traduccion");
	header("location:" . $_SERVER['PHP_SELF'] . urlConcat($usrIdioma) . $usrIdioma);
	
}else if(isset($_SESSION['sess_id_traduccion'])){
	$id_traduccion = $_SESSION['sess_id_traduccion'];
}else{
	$id_traduccion = $_SESSION['sess_id_traduccion'] = 1;
}
/////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////
$diccionario = (!empty($_SESSION['sess_idioma_diccionario']) && file_exists("../idiomas/" . $_SESSION['sess_idioma_diccionario'])) ? $_SESSION['sess_idioma_diccionario'] : "es.php";
include("../idiomas/$diccionario");



/////////////////////////////////////////////////////////
include("../componentes/categorias.php");
include("../componentes/mailer.php");
include("../componentes/fileup.php");
include("../componentes/contenido.php");
include("../componentes/objetos.php");
include("../componentes/calc.php");
include("../componentes/buscador.php");


//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////  CONTENIDO  ////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////
if(is_file("../control/contenido/config.php")){

	include("../control/contenido/config.php");
	include("../includes_FE/FE_idioma.php");
	include("../includes_FE/FE_CTDO_categorias_menu.php");
	include("../includes_FE/FE_CTDO_categorias_topint.php");
	include("../includes_FE/FE_CTDO_contenido.php");
	include("../includes_FE/FE_CTDO_formularios.php");
	include("../includes_FE/FE_CTDO_buscador.php");
	include("../includes_FE/FE_CTDO_objetos.php");
	include("../includes_FE/FE_CTDO_categorias_listado.php");
	include("../includes_FE/FE_CTDO_vidriera.php");
	include("../includes_FE/FE_CTDO_resultados.php");
	include("../includes_FE/FE_OBJ_detalle.php");
	include("../includes_FE/FE_OBJ_downloads.php");
	include("../includes_FE/FE_CTDO_downloads.php");
	include("../includes_FE/FE_CTDO_relacionado.php");
	include("../includes_FE/FE_CTDO_pie.php");
	include("../includes_FE/FE_CTDO_banners.php");
	include("../includes_FE/FE_CTDO_encuestas.php");

}


//////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////  CONFIGURACION  /////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////
if(is_file("../control/configuracion/config.php")){
	
	include("../control/configuracion/config.php");
	
}

//////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////  CLIENTES  ///////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////
if(is_file("../control/clientes/config.php")){
	
	include("../control/clientes/config.php");
	include("../includes_FE/FE_CFIG_login.php");
	
}


//////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////  ECOMMERCE  ////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////
if(is_file("../control/ecommerce/config.php")){

	include("../control/ecommerce/config.php");
	include("../includes_FE/FE_ECOM_carro.php");
	include("../includes_FE/FE_ECOM_carro_listado.php");
	include("../includes_FE/FE_ECOM_checkout.php");

}





//////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////






//include("../componentes/categorias.php"); ya se incluye en config.php
/////////////////////////////////////////////////////////
?>