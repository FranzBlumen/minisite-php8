<?
require_once('../clases/class.ODBCmanager.php');
require_once('../clases/classIdioma.php');
require_once('../../survey/clases/class.User.php');
require_once('../includes_FE/FE_inicio.php');
//////////////////////// LOGOUT DE USUARIO //////////////////////////////////
if(isset($_GET['accion']) && $_GET['accion'] == "out"){
	
	$oDB=new ODBCmanager($conn);
	$oUser=new User($oDB);
	$oUser->logOut();
              
	header("location:index.php");
	exit();
}
//////////////////////// FIN LOGOUT DE USUARIO //////////////////////////////////
?>