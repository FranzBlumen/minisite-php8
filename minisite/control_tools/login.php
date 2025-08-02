<?php
include('../includes/config_conexion.php');
	
	/*$ADODB_SESSION_DRIVER=DATABASE_DRIVER;
    $ADODB_SESSION_CONNECT=host;
    $ADODB_SESSION_USER =srv_user;
    $ADODB_SESSION_PWD =srv_pass;
    $ADODB_SESSION_DB =db;
	$ADODB_SESSION_TBL = preDB.'sessions';
	include('../connections/session/adodb-session.php');
	session_start();
	*/
	
	include_once("../connections/session/adodb-session2.php");
	$options['table'] = preDB.'sessions2';
	ADOdb_Session::config(DATABASE_DRIVER, host, srv_user, srv_pass, db, $options);
	session_start();
	
	
include_once ("../includes/config.php");

$user = trim ($_POST["user"]);
$pass = trim ($_POST["pass"]);
$passwd = md5($pass);

//if($conn->MetaColumnNames(preDB . "usuarios")){
$sql_user = "SELECT * FROM " . preDB . "usuarios WHERE user='$user' AND pass='$passwd' AND activa = 1";
$row_user = $conn->Execute($sql_user);
if ($row_user->RecordCount() > 0){

	$_SESSION['sess_user'] = trim ($_POST["user"]);
	$_SESSION['sess_mail_user'] = $row_user->fields["email"];
	$_SESSION['sess_id_usuario'] = $row_user->fields["id_usuario"];
	$_SESSION['sess_nivel'] = $row_user->fields["level"];
	$_SESSION['sess_idioma'] = $row_user->fields["idioma"];

	$rs = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE id_idioma = " . $row_user->fields["idioma"]);
	if($rs->RecordCount() > 0){
		$_SESSION['sess_idioma_diccionario'] = $rs->fields["diccionario"];
	}
	$rs->Close();

	$msg =  urlencode (login_bienvenido);
    $onLogin = "inicio.php";
	header("location:$onLogin");

}else{
	
	$msg = urlencode (login_errorLog);
    header("location:index.php?msg=$msg");
	
}
/*}else{
	$msg = urlencode (login_error);
    header("location:index.php?msg=$msg");
}*/
?>