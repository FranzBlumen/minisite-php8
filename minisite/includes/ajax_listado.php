<?
header ('Content-Type: text/html; charset=iso-8859-1');
set_time_limit(180);

require_once("../includes/session.php");
require_once("../includes/config.php");
require_once("../includes/listado.php");
require_once("../includes/ajax_paging.php");



//if(!empty($_GET['urlOrigen'])){
	//$_SERVER["PHP_SELF"] = $_GET['urlOrigen'];
//}
if(!empty($_GET['urlModulo'])){
	require_once($_GET['urlModulo']);
}else if(!empty($_POST['urlModulo'])){
	require_once($_POST['urlModulo']);
}

///////////////////////////////////////////////////
///////////////////////////////////////////////////
if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "mostrarEditorHTML") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "mostrarEditorHTML")){


include("../editor_fck/fckeditor.php");


$args = array();
if(!empty($_POST['tipoList'])){
	
	$args['nombreCampo'] = $_POST['nombreCampo'];
	$args['idioma'] = $_POST['idioma'];
	$args['tipoEditor'] = $_POST['tipoEditor'];
	$args['altura'] = $_POST['altura'];
	$args['estiloEditor'] = $_POST['estiloEditor'];
	$args['contenido'] = urldecode(stripslashes($_POST['contenido']));
	
}else{
	
	$args['nombreCampo'] = $_GET['nombreCampo'];
	$args['idioma'] = $_GET['idioma'];
	$args['tipoEditor'] = $_GET['tipoEditor'];
	$args['altura'] = $_GET['altura'];
	$args['estiloEditor'] = $_GET['estiloEditor'];
	$args['contenido'] = urldecode(stripslashes($_GET['contenido']));
	
}
	
		
	$sBasePath = BASEURLEDITOR . "editor_fck/";
	$oFCKeditor = new FCKeditor($args['nombreCampo']) ;
	$oFCKeditor->BasePath	= $sBasePath ;
	$oFCKeditor->Config['EditorAreaCSS']		= "../../style/" . $args['estiloEditor'];
	$oFCKeditor->Value		= $args['contenido'];
	$oFCKeditor->Height		= $args['altura'];
	$oFCKeditor->ToolbarSet		= $args['tipoEditor'];
	$oFCKeditor->Create() ;
	
		
	
}

?>