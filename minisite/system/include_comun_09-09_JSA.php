<?
require_once('../clases/funciones.php');
require_once('../clases/class.ODBCmanager.php');
require_once('../clases/classIdioma.php'); 
require_once('../clases/classContenidoVSD.php');
require_once('../includes_FE/FE_inicio.php');
$oCont=new ContenidoVSD($conn);

$aMenuIdioma=array(
	array('link'=>$_SERVER['PHP_SELF'].'?idioma=1','texto'=>strtoupper(tex_espanol)),
	array('link'=>$_SERVER['PHP_SELF'].'?idioma=2','texto'=>strtoupper(tex_ingles)),
);

$aMenu=array(
	array('link'=>'index.php','texto'=>strtoupper(tex_home)),
	array('link'=>'institucional.php','texto'=>strtoupper(tex_quienes)),
	/*array('link'=>'download.php','texto'=>strtoupper(tex_downloads)),*/
	array('link'=>'registracion.php','texto'=>strtoupper(tex_register)),
	array('link'=>'contacto.php','texto'=>strtoupper(tex_contactenos))
);

if (!empty ($_SESSION['sess_id_usuario_FE'])){
	$aMenu[]=array('link'=>'logout.php?accion=out','texto'=>'SIGN OUT');
}

$idIdioma=$_SESSION['CONTROL']['IDIOMA'];
?>