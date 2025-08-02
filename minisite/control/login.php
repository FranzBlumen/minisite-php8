<?php
include('../includes/config_conexion.php');
	
	include_once("../connections/session/adodb-session2.php");
	$options['table'] = preDB.'sessions2';
	ADOdb_Session::config(DATABASE_DRIVER, host, srv_user, srv_pass, db, $options);
	ADOdb_Session::lifetime(14400); // 4 horas
	session_start();
	
	
include_once ("../includes/config.php");

$user = addslashes(trim ($_POST["user"]));
$pass = addslashes(trim ($_POST["pass"]));
$passwd = md5($pass);


$sql_user = "SELECT * FROM " . preDB . "usuarios WHERE user='$user' AND pass='$passwd' AND activa = 1 AND id_tipo = 0";
$row_user = $conn->Execute($sql_user);
if(!($row_user->RecordCount() > 0)){
	$row_user->Close();
	$row_user = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE user='$user' AND pass='$pass' AND activa = 1 AND id_tipo = 0");
}
if ($row_user->RecordCount() > 0){

	
	/*setcookie( "versado[sess_user]", trim ($_POST["user"]), time()+2592000 , "/");
	setcookie( "versado[sess_mail_user]", $row_user->fields["email"], time()+2592000 , "/");
	setcookie( "versado[sess_id_usuario]", $row_user->fields["id_usuario"], time()+2592000 , "/");
	setcookie( "versado[sess_nivel]", $row_user->fields["level"], time()+2592000 , "/");
	setcookie( "versado[sess_idioma]", $row_user->fields["idioma"], time()+2592000 , "/");
	*/
	$_SESSION['sess_user'] = trim ($_POST["user"]);
	$_SESSION['sess_mail_user'] = $row_user->fields["email"];
	$_SESSION['sess_id_usuario'] = $row_user->fields["id_usuario"];
	$_SESSION['sess_nivel'] = $row_user->fields["level"];
	$_SESSION['sess_idioma'] = $row_user->fields["idioma"];

	$rs = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE id_idioma = " . $row_user->fields["idioma"]);
	if($rs->RecordCount() > 0){
		
		//setcookie( "versado[sess_idioma_diccionario]", $rs->fields["diccionario"], time()+2592000 , "/");
		$_SESSION['sess_idioma_diccionario'] = $rs->fields["diccionario"];
		
	}
	$rs->Close();

	$msg =  urlencode (login_bienvenido);
    $onLogin = "inicio.php?idm=1";
	header("location:".$onLogin."&msgx=".$msg);
	exit;

}else{
	
	$msg = urlencode (login_errorLog);
    header("location:index.php?msg=".$msg);
	exit;
	
}
$row_user->Close();
?>