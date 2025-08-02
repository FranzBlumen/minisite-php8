<?
require_once('../clases/class.ODBCmanager.php');
require_once('../clases/classIdioma.php');
require_once('../../survey/clases/class.User.php');
require_once('../includes_FE/FE_inicio.php');
/////////////////////// VALIDACION DE USURARIO /////////////////////////////
if(isset($_POST['accion']) && $_POST['accion']=='logIn'){
	
	
	$oDB=new ODBCmanager($conn);
	$oUser=new User($oDB);
	$n=$oUser->logIn($_POST['user'],$_POST['pass']);
	switch($n){
		case 0:
			header("Location:index.php?msg=".urlencode("Datos Incorrectos"));
			exit();
		break;
		case 1:
			header("Location:index.php?msg=".urlencode("Su cuenta ha sido desactivada"));
			exit();
		break;
		case 2:
		case 3:
			header("Location:../../survey/system/login.php?accion=login&data=".urlencode(base64_encode(serialize(array('user'=>$_POST['user'],'pass'=>$_POST['pass'])))));
			exit();
		break;
	}
	
}
/////////////////////// FIN VALIDACION DE USUARIO /////////////////////////////
?>
